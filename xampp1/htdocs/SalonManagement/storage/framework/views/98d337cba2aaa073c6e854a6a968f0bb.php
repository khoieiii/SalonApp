<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký – Salon Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f5ff; }
        .auth-card { max-width: 480px; border-radius: 16px; box-shadow: 0 4px 24px rgba(99,4,120,.10); }
        .brand-bar { background: #630478; color: white; border-radius: 16px 16px 0 0; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100 py-4">
<div class="container">
    <div class="auth-card card mx-auto border-0 overflow-hidden">
        <div class="brand-bar p-4 text-center">
            <h4 class="mb-0 fw-bold">Salon Store</h4>
            <small class="opacity-75">Tạo tài khoản khách hàng</small>
        </div>
        <div class="card-body p-4">
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                </div>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('customer.register')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="redirect" value="<?php echo e(request('redirect')); ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                    <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu" required>
                </div>
                <button type="submit" class="btn w-100 text-white fw-semibold" style="background:#630478">Tạo tài khoản</button>
                <small class="d-block text-center mt-2 text-muted">
                    <i class="bi bi-shield-check me-1"></i>
                    Mã OTP sẽ được gửi đến email để xác thực tài khoản
                </small>
            </form>
            <hr class="my-3">
            <a href="<?php echo e(route('google.redirect')); ?>" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2 fw-semibold">
                <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Đăng ký với Google
            </a>
            <hr class="my-3">
            <p class="text-center mb-0 small">Đã có tài khoản? <a href="<?php echo e(route('login', ['source' => 'customer'])); ?>" class="fw-semibold" style="color:#630478">Đăng nhập</a></p>
            <p class="text-center mt-2 mb-0 small"><a href="<?php echo e(route('store.home')); ?>" class="text-muted">← Quay về trang chủ</a></p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/store/auth/register.blade.php ENDPATH**/ ?>