<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\OTPService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CustomerAuthController extends Controller
{
    protected OTPService $otpService;

    public function __construct(OTPService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Hiển thị form đăng ký
     */
    public function showRegisterForm()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('store.home');
        }
        return view('store.auth.register');
    }

    /**
     * Bước 1: Đăng ký - gửi OTP
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:customers,email',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'      => 'Vui lòng nhập họ tên.',
            'email.required'     => 'Vui lòng nhập email.',
            'email.unique'       => 'Email này đã được đăng ký.',
            'phone.required'     => 'Vui lòng nhập số điện thoại.',
            'password.required'  => 'Vui lòng nhập mật khẩu.',
            'password.min'       => 'Mật khẩu tối thiểu 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        // Tạo customer tạm thời (chưa verified)
        $customer = Customer::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => $data['password'],
            'is_verified' => false,
        ]);

        // Generate OTP and send
        $otp = $this->otpService->generate($customer);

        // Try to send email, fallback to debug mode
        try {
            $customer->notify(new \App\Notifications\OTPVerificationNotification($otp));
        } catch (\Exception $e) {
            Log::warning('Could not send OTP email: ' . $e->getMessage());
        }

        // Store customer_id in session for verification step
        Session::put('register_customer_id', $customer->id);
        Session::put('register_otp_expires', $customer->otp_expires_at->timestamp);

        // In debug mode, show OTP for testing
        $debugOtp = config('app.debug') ? $otp : null;

        return redirect()->route('customer.verify-otp')
            ->with('success', 'Mã OTP đã được gửi đến email của bạn.' . ($debugOtp ? " [DEV: {$debugOtp}]" : ''));
    }

    /**
     * Hiển thị form xác thực OTP
     */
    public function showVerifyForm()
    {
        $customerId = Session::get('register_customer_id');

        if (!$customerId) {
            return redirect()->route('customer.register')
                ->with('error', 'Phiên đăng ký đã hết hạn. Vui lòng đăng ký lại.');
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return redirect()->route('customer.register')
                ->with('error', 'Không tìm thấy thông tin đăng ký.');
        }

        // If already verified, redirect to login
        if ($customer->is_verified) {
            Session::forget(['register_customer_id', 'register_otp_expires']);
            return redirect()->route('customer.login')
                ->with('success', 'Tài khoản đã được xác thực. Vui lòng đăng nhập.');
        }

        $expiresAt = Session::get('register_otp_expires');
        $remainingSeconds = $expiresAt ? max(0, $expiresAt - time()) : 0;

        return view('store.auth.verify-otp', [
            'customer' => $customer,
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    /**
     * Xác thực OTP
     */
    public function verifyOtp(Request $request)
    {
        $customerId = Session::get('register_customer_id');

        if (!$customerId) {
            return redirect()->route('customer.register')
                ->with('error', 'Phiên đăng ký đã hết hạn. Vui lòng đăng ký lại.');
        }

        $request->validate([
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => 'Vui lòng nhập mã OTP.',
            'otp.size' => 'Mã OTP phải có 6 chữ số.',
        ]);

        $customer = Customer::find($customerId);

        if (!$customer) {
            return redirect()->route('customer.register')
                ->with('error', 'Không tìm thấy thông tin đăng ký.');
        }

        if ($customer->is_verified) {
            Session::forget(['register_customer_id', 'register_otp_expires']);
            return redirect()->route('customer.login')
                ->with('success', 'Tài khoản đã được xác thực. Vui lòng đăng nhập.');
        }

        // Verify OTP
        $result = $this->otpService->verify($customer, $request->otp);

        if (!$result['success']) {
            return back()->with('error', $result['message'])
                        ->with('remaining_attempts', $this->otpService->getRemainingAttempts($customer));
        }

        // Mark as verified
        $customer->update([
            'is_verified' => true,
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        // Clear session
        Session::forget(['register_customer_id', 'register_otp_expires']);

        // Auto login
        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->intended(route('store.home'))
            ->with('success', 'Xác thực thành công! Chào mừng ' . $customer->name . '.');
    }

    /**
     * Gửi lại OTP
     */
    public function resendOtp(Request $request)
    {
        $customerId = Session::get('register_customer_id');

        if (!$customerId) {
            return response()->json([
                'success' => false,
                'message' => 'Phiên đăng ký đã hết hạn. Vui lòng đăng ký lại.',
            ]);
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin đăng ký.',
            ]);
        }

        $result = $this->otpService->resend($customer);

        if ($result['success']) {
            Session::put('register_otp_expires', $customer->otp_expires_at->timestamp);

            // Return OTP in debug mode
            if (isset($result['otp']) && config('app.debug')) {
                $result['otp'] = $result['otp'];
            }
        }

        return response()->json($result);
    }

    /**
     * Hiển thị form đăng nhập
     */
    public function showLoginForm()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('store.home');
        }
        return view('store.auth.login');
    }

    /**
     * Đăng nhập
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Vui lòng nhập email.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $customer = Customer::where('email', $credentials['email'])->first();

        // Check if account exists and is Google account (no password)
        if ($customer && empty($customer->password)) {
            return back()->with('error', 'Tài khoản này đăng nhập bằng Google. Vui lòng sử dụng "Đăng nhập với Google".')
                        ->withInput(['email' => $credentials['email']]);
        }

        // Check if not verified
        if ($customer && !$customer->is_verified) {
            // Generate new OTP
            $otp = $this->otpService->generate($customer);
            try {
                $customer->notify(new \App\Notifications\OTPVerificationNotification($otp));
            } catch (\Exception $e) {
                Log::warning('Could not send OTP email: ' . $e->getMessage());
            }

            Session::put('register_customer_id', $customer->id);
            Session::put('register_otp_expires', $customer->otp_expires_at->timestamp);

            return redirect()->route('customer.verify-otp')
                ->with('warning', 'Tài khoản chưa được xác thực. Vui lòng nhập mã OTP đã gửi đến email.');
        }

        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('store.home'))
                ->with('success', 'Đăng nhập thành công!');
        }

        return back()->with('error', 'Email hoặc mật khẩu không đúng.')
                    ->withInput(['email' => $credentials['email']]);
    }

    /**
     * Đăng xuất
     */
    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('store.home')
            ->with('success', 'Đã đăng xuất thành công.');
    }
}
