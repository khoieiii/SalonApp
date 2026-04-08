<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        // Staff guard - redirect if already logged in
        if (Auth::guard('staff')->check()) {
            $user = Auth::guard('staff')->user();
            if ($user && $user->role === 'admin') {
                return redirect()->route('dashboard');
            }
            return redirect()->route('staff.my-schedule');
        }

        // Customer guard - redirect if already logged in
        if (Auth::guard('customer')->check()) {
            return redirect()->route('store.home');
        }

        // Detect customer login context
        $previousPath = parse_url(url()->previous(), PHP_URL_PATH) ?? '';
        $isCustomerLogin = $request->query('source') === 'customer'
            || $request->filled('redirect')
            || Str::startsWith($previousPath, '/register')
            || Str::startsWith($previousPath, '/book');

        return $isCustomerLogin
            ? view('store.auth.login')
            : view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('staff')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::guard('staff')->user();
            if (!$user) {
                Auth::guard('staff')->logout();
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => 'Đăng nhập thất bại.']);
            }
            if ($user->role === 'admin' || $user->role === 'manager') {
                return redirect()->route('dashboard')->with('success', 'Chao mung ' . $user->name . '!');
            }
            return redirect()->route('staff.my-schedule')->with('success', 'Dang nhap thanh cong!');
        }

        if (Auth::guard('customer')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $redir = $request->input('redirect');
            if (is_string($redir) && $redir !== '') {
                if (str_starts_with($redir, '/') && ! str_starts_with($redir, '//')) {
                    return redirect()->to($redir)->with('success', 'Đăng nhập thành công!');
                }
                $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
                $targetHost = parse_url($redir, PHP_URL_HOST);
                if ($appHost && $targetHost && strcasecmp($targetHost, $appHost) === 0) {
                    return redirect()->to($redir)->with('success', 'Đăng nhập thành công!');
                }
            }

            return redirect()->intended(route('store.home'))->with('success', 'Đăng nhập thành công!');
        }

        return back()->withInput($request->only('email'))->withErrors([
            'email' => 'Email hoặc mật khẩu không chính xác.',
        ]);
    }

    public function dashboard()
    {
        $user = Auth::guard('staff')->user();
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Chỉ tài khoản admin mới được phép truy cập.');
        }

        return view('dashboard.staff.dashboard');
    }

    public function logout(Request $request)
    {
        // Capture guard BEFORE logging out (to know where to redirect)
        $wasStaff = Auth::guard('staff')->check();

        // Logout staff guard if logged in
        try {
            Auth::guard('staff')->logout();
        } catch (\Throwable $e) {
            // Ignore guard logout errors
        }

        // Logout customer guard if logged in
        try {
            Auth::guard('customer')->logout();
        } catch (\Throwable $e) {
            // Ignore guard logout errors
        }

        // Invalidate session
        try {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        } catch (\Throwable $e) {
            // If session fails, just continue
        }

        // Redirect based on previous guard
        if ($wasStaff) {
            return redirect()->route('login')->with('success', 'Da dang xuat thanh cong.');
        }

        return redirect()->route('store.home')->with('success', 'Da dang xuat thanh cong.');
    }
}
