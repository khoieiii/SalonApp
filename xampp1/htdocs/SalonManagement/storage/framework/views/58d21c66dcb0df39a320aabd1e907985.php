<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Salon Store'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --salon: #630478; }
        body { background: #f8f5ff; scroll-behavior: smooth; }
        .navbar-brand { color: var(--salon) !important; font-size: 1.3rem; }
        .nav-link:hover { color: var(--salon) !important; }
        .btn-salon { background: var(--salon); color: #fff; border: none; }
        .btn-salon:hover { background: #4a0359; color: #fff; }
        .btn-outline-salon { border-color: var(--salon); color: var(--salon); }
        .btn-outline-salon:hover { background: var(--salon); color: #fff; }
        .store-toast-wrap { position: fixed; top: 20px; right: 20px; z-index: 1080; }
        .store-toast { min-width: 260px; border: 0; border-radius: 14px; box-shadow: 0 10px 30px rgba(99,4,120,.18); background: var(--salon); color: #fff; }
        .store-toast .toast-body { padding: .9rem 1rem; }
        .client-sidebar .list-group-item.active {
            background-color: var(--salon);
            border-color: var(--salon);
            color: #fff;
        }
        .client-sidebar .list-group-item-action:hover:not(.active) {
            background-color: #f3e8ff;
            color: var(--salon);
        }
        .fab-phone {
            position: fixed; bottom: 28px; right: 28px; z-index: 1050;
            display: flex; align-items: center; justify-content: center;
            width: 56px; height: 56px; background: var(--salon); color: #fff;
            border-radius: 50%; text-decoration: none;
            box-shadow: 0 4px 20px rgba(99,4,120,.35); font-size: 1.25rem;
        }
        .fab-phone:hover { background: #4a0359; color: #fff; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<?php if(session('success')): ?>
    <div class="store-toast-wrap">
        <div id="storeSuccessToast" class="toast store-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
            <div class="toast-body"><?php echo e(session('success')); ?></div>
        </div>
    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="container pt-3">
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('store.home')); ?>">
            <i class="bi bi-scissors me-1" style="color:var(--salon)"></i>Salon Store
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#clientMainNav" aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="clientMainNav">
            <ul class="navbar-nav me-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.products')); ?>">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>#contact">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if(auth()->guard('customer')->check()): ?>
                    <a href="<?php echo e(route('customer.cart')); ?>" class="btn btn-sm btn-salon rounded-pill position-relative">
                        <i class="bi bi-cart3 me-1"></i>Giỏ hàng
                        <?php $cartCount = Auth::guard('customer')->user()->cartItems()->sum('quantity'); ?>
                        <?php if($cartCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.65rem;"><?php echo e($cartCount > 99 ? '99+' : $cartCount); ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?php echo e(route('customer.profile')); ?>" class="btn btn-sm btn-outline-salon rounded-pill">
                        <i class="bi bi-person-circle me-1"></i><?php echo e(Auth::guard('customer')->user()->name); ?>

                    </a>
                    <a href="<?php echo e(route('store.book')); ?>" class="btn btn-sm btn-outline-salon rounded-pill d-none d-sm-inline-flex">
                        <i class="bi bi-plus-circle me-1"></i>Đặt lịch
                    </a>
                    <form method="POST" action="<?php echo e(route('customer.logout')); ?>" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">
                            <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login', ['source' => 'customer'])); ?>" class="btn btn-sm btn-outline-salon rounded-pill">Đăng nhập</a>
                    <a href="<?php echo e(route('customer.register')); ?>" class="btn btn-sm btn-salon rounded-pill">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="py-3 mt-5 text-center text-muted small border-top bg-white">
    © <?php echo e(date('Y')); ?> OG Salon Store. All rights reserved.
</footer>

<a href="tel:0703590420" class="fab-phone" title="Gọi ngay"><i class="bi bi-telephone-fill"></i></a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const storeSuccessToast = document.getElementById('storeSuccessToast');
    if (storeSuccessToast) bootstrap.Toast.getOrCreateInstance(storeSuccessToast).show();
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/layouts/client.blade.php ENDPATH**/ ?>