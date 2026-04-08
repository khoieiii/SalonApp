<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureStaffRole
{
    /**
     * Handle an incoming request with role-based access control.
     *
     * Role permissions:
     *   admin     -> full access (all routes)
     *   general   -> can view all appointments/schedule, create appointments,
     *               view clients, but CANNOT manage services/staffs or edit/delete appointments
     *   employee -> can ONLY view/edit own appointment status via /staff/appointments
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  allowed roles for this route (e.g. 'admin', 'general', 'employee')
     */
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = Auth::guard('staff')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $userRole = $user->role !== null && $user->role !== ''
            ? strtolower(trim((string) $user->role))
            : '';
        $allowed = array_map(static fn (string $r) => strtolower(trim($r)), $roles);

        if (!empty($allowed) && !in_array($userRole, $allowed, true)) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}
