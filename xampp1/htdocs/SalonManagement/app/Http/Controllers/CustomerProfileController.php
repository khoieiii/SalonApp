<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\OTPService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class CustomerProfileController extends Controller
{
    protected OTPService $otpService;

    public function __construct(OTPService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Hiển thị trang profile
     */
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return redirect()->route('customer.login')
                ->with('error', 'Vui lòng đăng nhập.');
        }

        $customer->load('appointments');

        return view('store.profile.index', compact('customer'));
    }

    /**
     * Cập nhật thông tin cá nhân
     */
    public function updateProfile(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return redirect()->route('customer.login')
                ->with('error', 'Vui lòng đăng nhập.');
        }

        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
        ]);

        $customer->update([
            'name'  => $data['name'],
            'phone' => $data['phone'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }

    /**
     * Hiển thị form đổi mật khẩu
     */
    public function showChangePassword()
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return redirect()->route('customer.login')
                ->with('error', 'Vui lòng đăng nhập.');
        }

        // Nếu không có mật khẩu (Google account), cho phép đặt mật khẩu mới
        $isGoogleAccount = empty($customer->password);

        return view('store.profile.change-password', compact('customer', 'isGoogleAccount'));
    }

    /**
     * Gửi yêu cầu đổi mật khẩu (bước 1: gửi OTP)
     */
    public function sendChangePasswordOtp(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập.',
            ]);
        }

        $otp = $this->otpService->generate($customer);

        $emailSent = false;
        $errorMessage = null;

        try {
            Mail::to($customer->email)->send(
                new \App\Mail\OTPVerificationMail($otp, $customer, 'đổi mật khẩu')
            );
            $emailSent = true;
            Log::info("OTP email sent to {$customer->email}");
        } catch (\Exception $e) {
            Log::error("Failed to send OTP email to {$customer->email}: " . $e->getMessage());
            $errorMessage = $e->getMessage();
        }

        Session::put('change_password_customer_id', $customer->id);
        Session::put('change_password_otp_expires', $customer->otp_expires_at->timestamp);

        if (!$emailSent) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi email OTP. Kiểm tra cấu hình email trong .env.',
                'error' => $errorMessage,
            ], 500);
        }

        $response = [
            'success' => true,
            'message' => 'Mã OTP đã được gửi đến email của bạn.',
        ];

        // In debug mode, return OTP
        if (config('app.debug')) {
            $response['otp'] = $otp;
        }

        return response()->json($response);
    }

    /**
     * Xác thực OTP và hiển thị form đặt mật khẩu mới
     */
    public function verifyChangePasswordOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => 'Vui lòng nhập mã OTP.',
            'otp.size' => 'Mã OTP phải có 6 chữ số.',
        ]);

        $customerId = Session::get('change_password_customer_id');

        if (!$customerId) {
            return redirect()->route('customer.profile.change-password')
                ->with('error', 'Phiên đã hết hạn. Vui lòng thử lại.');
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return redirect()->route('customer.profile.change-password')
                ->with('error', 'Không tìm thấy tài khoản.');
        }

        // Verify OTP
        $result = $this->otpService->verify($customer, $request->otp);

        if (!$result['success']) {
            return redirect()->back()
                ->with('error', $result['message'])
                ->withInput();
        }

        // OTP verified - mark in session
        Session::put('change_password_verified', true);

        return redirect()->route('customer.profile.change-password')
            ->with('success', 'Mã OTP xác thực thành công. Vui lòng nhập mật khẩu mới.');
    }

    /**
     * Đặt lại mật khẩu mới (sau khi đã xác thực OTP)
     */
    public function resetPassword(Request $request)
    {
        $customerId = Session::get('change_password_customer_id');
        $isVerified = Session::get('change_password_verified');

        if (!$customerId || !$isVerified) {
            return redirect()->route('customer.profile.change-password')
                ->with('error', 'Vui lòng xác thực OTP trước.');
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return redirect()->route('customer.profile.change-password')
                ->with('error', 'Không tìm thấy tài khoản.');
        }

        $data = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required'  => 'Vui lòng nhập mật khẩu mới.',
            'password.min'       => 'Mật khẩu tối thiểu 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        // Update password
        $customer->update([
            'password' => Hash::make($data['password']),
        ]);

        // Clear session
        Session::forget(['change_password_customer_id', 'change_password_otp_expires', 'change_password_verified']);

        return redirect()->route('customer.profile')
            ->with('success', 'Đổi mật khẩu thành công!');
    }

    /**
     * Gửi lại OTP đổi mật khẩu
     */
    public function resendChangePasswordOtp()
    {
        $customerId = Session::get('change_password_customer_id');

        if (!$customerId) {
            return response()->json([
                'success' => false,
                'message' => 'Phiên đã hết hạn. Vui lòng thử lại.',
            ]);
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản.',
            ]);
        }

        $otp = $this->otpService->generate($customer);

        try {
            Mail::to($customer->email)->send(
                new \App\Mail\OTPVerificationMail($otp, $customer, 'đổi mật khẩu')
            );
            Log::info("OTP resent to {$customer->email}");

            return response()->json([
                'success' => true,
                'message' => 'Mã OTP mới đã được gửi đến email của bạn.',
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to resend OTP to {$customer->email}: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi email OTP. Kiểm tra cấu hình email trong .env.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
