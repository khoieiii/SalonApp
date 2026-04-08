<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'OG Salon Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #630478; color: white; }
        .sidebar .nav-link { color: rgba(255,255,255,.75); }
        .sidebar .nav-link:hover { color: white; }
        .sidebar .nav-link.active { color: white; background-color: #57025d; }
        .main-content { padding: 20px; }
        .content-topbar { display: flex; justify-content: flex-end; margin-bottom: 16px; }
        .logout-btn { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container-fluid">
    <div class="row">
        <nav class="sidebar col-md-2 col-lg-2 d-none d-md-block">
            <div class="pt-3">
                <h5 class="text-center py-3">OG Salon</h5>
                @php
                    $staffNav = auth()->guard('staff')->user();
                    $staffRole = $staffNav ? strtolower(trim((string) ($staffNav->role ?? ''))) : '';
                    $navIsAdmin = $staffRole === 'admin';
                    $navCanSchedule = in_array($staffRole, ['admin', 'general', 'manager'], true);
                    $navCanManage = $navIsAdmin;
                    $navStaffCrudActive = request()->routeIs('staff.index', 'staff.create', 'staff.show', 'staff.edit');
                @endphp
                <ul class="nav flex-column" data-staff-role="{{ $staffRole }}">
                    @if($staffNav && $navIsAdmin)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door"></i> Dashboard
                        </a>
                    </li>
                    @endif
                    @if($staffNav && $navCanManage)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">
                            <i class="bi bi-scissors"></i> Services
                        </a>
                    </li>
                    @endif
                    @if($staffNav)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('clients.index') ? 'active' : '' }}" href="{{ route('clients.index') }}">
                            <i class="bi bi-people"></i> Clients
                        </a>
                    </li>
                    @endif
                    @if($staffNav && $navCanManage)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="bi bi-bag"></i> Products
                        </a>
                    </li>
                    @endif
                    @if($staffNav && $navCanManage)
                    <li class="nav-item">
                        <a class="nav-link {{ $navStaffCrudActive ? 'active' : '' }}" href="{{ route('staff.index') }}">
                            <i class="bi bi-person-badge"></i> Employees
                        </a>
                    </li>
                    @endif
                    @if($staffNav && $navCanSchedule)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('schedule.index') ? 'active' : '' }}" href="{{ route('schedule.index') }}">
                            <i class="bi bi-calendar"></i> Schedule
                        </a>
                    </li>
                    @endif
                    @if($staffNav && in_array($staffRole, ['employee', 'general'], true))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('staff.my-schedule') ? 'active' : '' }}" href="{{ route('staff.my-schedule') }}">
                            <i class="bi bi-calendar-week"></i> Lịch của tôi
                        </a>
                    </li>
                    @endif
                    @if($staffNav)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('settings.index') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </nav>

        <main class="col-md-10 col-lg-10 main-content">
            @if(auth()->guard('staff')->check())
                <div class="content-topbar">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm logout-btn">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
