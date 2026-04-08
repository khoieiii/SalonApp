<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;

class GoogleAuthController extends Controller
{
    /**
     * Redirect sang Google
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Google callback — tạo / đăng nhập customer
     */
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login', ['source' => 'customer'])
                ->with('error', 'Đăng nhập Google thất bại. Vui lòng thử lại.');
        }

        $email = strtolower(trim($googleUser->getEmail()));

        // Tìm customer theo google_id hoặc email
        $customer = Customer::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if (!$customer) {
            // Tạo tài khoản mới
            $customer = Customer::create([
                'name'      => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Khách hàng',
                'email'     => $email,
                'google_id' => $googleUser->getId(),
                'password'  => bcrypt(Str::random(32)),
                'phone'     => null,
            ]);
        } elseif (!$customer->google_id) {
            // Đã có tài khoản email, liên kết google_id
            $customer->update(['google_id' => $googleUser->getId()]);
        }

        Auth::guard('customer')->login($customer, true);
        $request->session()->regenerate();

        // Quay về trang trước đó hoặc trang chủ
        $redirect = session('url.intended', route('store.home'));
        return redirect($redirect);
    }

    /**
     * Đăng xuất Google (chỉ cần đăng xuất khỏi app)
     */
    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('store.home');
    }
}
