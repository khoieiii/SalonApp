<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureStaffIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('staff')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role === 'admin') {
            return $next($request);
        }

        // Không phải admin: chuyển đúng trang theo quyền (tránh employee bị đẩy vào /schedule → 403)
        $role = strtolower(trim((string) ($user->role ?? '')));

        if (in_array($role, ['general', 'manager'], true)) {
            return redirect()->route('schedule.index');
        }

        return redirect()->route('staff.my-schedule');
    }
}
