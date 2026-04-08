<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử sử dụng dịch vụ – OG Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --salon: #630478; }
        body { background: #f8f5ff; scroll-behavior: smooth; }
        .btn-salon { background: var(--salon); color: #fff; }
        .btn-salon:hover { background: #4a0359; color: #fff; }
        .btn-outline-salon { border-color: var(--salon); color: var(--salon); }
        .btn-outline-salon:hover { background: var(--salon); color: #fff; }
        .navbar-brand { color: var(--salon) !important; font-size: 1.3rem; }
        .nav-link:hover { color: var(--salon) !important; }
        .store-toast-wrap { position: fixed; top: 20px; right: 20px; z-index: 1080; }
        .store-toast { min-width: 260px; border: 0; border-radius: 14px; box-shadow: 0 10px 30px rgba(99,4,120,.18); background: var(--salon); color: #fff; }
        .store-toast .toast-body { padding: .9rem 1rem; }
        .history-card { border-radius: 16px; box-shadow: 0 4px 20px rgba(99,4,120,.08); transition: transform .2s; }
        .history-card:hover { transform: translateY(-2px); }
        .status-badge { font-size: .8rem; padding: .35em .75em; }
        .fab-phone { position: fixed; bottom: 28px; right: 28px; z-index: 1050; display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; background: var(--salon); color: #fff; border-radius: 50%; text-decoration: none; box-shadow: 0 4px 20px rgba(99,4,120,.35); font-size: 1.25rem; }
        .fab-phone:hover { background: #4a0359; color: #fff; }
    </style>
</head>
<body>

<?php if(session('success')): ?>
    <div class="store-toast-wrap">
        <div id="storeSuccessToast" class="toast store-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
            <div class="toast-body"><?php echo e(session('success')); ?></div>
        </div>
    </div>
<?php endif; ?>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('store.home')); ?>">
            <i class="bi bi-scissors me-1" style="color:var(--salon)"></i>Salon Store
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>#services">Services</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <a href="<?php echo e(route('customer.profile')); ?>" class="btn btn-sm btn-outline-salon rounded-pill">
                    <i class="bi bi-person-circle me-1"></i><?php echo e($customer->name); ?>

                </a>
                <a href="<?php echo e(route('store.book')); ?>" class="btn btn-sm btn-outline-salon rounded-pill">
                    <i class="bi bi-plus-circle me-1"></i>Đặt lịch mới
                </a>
                <form method="POST" action="<?php echo e(route('customer.logout')); ?>" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="mb-4">
        <a href="<?php echo e(route('customer.profile')); ?>" class="btn btn-sm btn-outline-secondary rounded-pill mb-3">
            <i class="bi bi-arrow-left me-1"></i>Về trang tài khoản
        </a>
        <h2 class="fw-bold mb-1"><i class="bi bi-clock-history me-2" style="color:var(--salon)"></i>Lịch sử sử dụng dịch vụ</h2>
        <p class="text-muted">Xem lại các cuộc hẹn và hình ảnh kết quả của bạn</p>
    </div>

    <!-- Filter -->
    <div class="card border-0 mb-4" style="border-radius:16px; box-shadow:0 4px 20px rgba(99,4,120,.06);">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="">-- Tất cả --</option>
                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Đang chờ</option>
                        <option value="confirmed" <?php echo e(request('status') == 'confirmed' ? 'selected' : ''); ?>>Đã xác nhận</option>
                        <option value="in_progress" <?php echo e(request('status') == 'in_progress' ? 'selected' : ''); ?>>Đang thực hiện</option>
                        <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Hoàn thành</option>
                        <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>Đã hủy</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-salon w-100 rounded-pill">
                        <i class="bi bi-filter me-1"></i>Lọc
                    </button>
                </div>
                <div class="col-md-6 text-end">
                    <a href="<?php echo e(route('store.book')); ?>" class="btn btn-outline-salon rounded-pill">
                        <i class="bi bi-plus-circle me-1"></i>Đặt lịch mới
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Appointments List -->
    <?php if($appointments->count() > 0): ?>
        <div class="row g-4">
            <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6">
                    <div class="history-card card border-0 bg-white h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><?php echo e($appointment->service->name ?? 'Dịch vụ'); ?></h5>
                                    <p class="text-muted small mb-0">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <?php echo e($appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A'); ?>

                                        lúc <?php echo e(substr((string)$appointment->appointment_time, 0, 5)); ?>

                                    </p>
                                </div>
                                <?php
                                    $statusConfig = [
                                        'pending' => ['class' => 'bg-warning text-dark', 'label' => 'Đang chờ'],
                                        'confirmed' => ['class' => 'bg-info', 'label' => 'Đã xác nhận'],
                                        'in_progress' => ['class' => 'bg-primary', 'label' => 'Đang thực hiện'],
                                        'completed' => ['class' => 'bg-success', 'label' => 'Hoàn thành'],
                                        'cancelled' => ['class' => 'bg-secondary', 'label' => 'Đã hủy'],
                                    ];
                                    $status = $statusConfig[$appointment->status] ?? ['class' => 'bg-secondary', 'label' => $appointment->status];
                                ?>
                                <span class="badge <?php echo e($status['class']); ?> status-badge"><?php echo e($status['label']); ?></span>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Nhân viên</small>
                                    <strong><?php echo e($appointment->staff->name ?? 'N/A'); ?></strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Thời lượng</small>
                                    <strong><?php echo e((int)($appointment->duration ?? 0)); ?> phút</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Tổng tiền</small>
                                    <strong class="text-danger"><?php echo e(number_format($appointment->amount ?? 0, 0, ',', '.')); ?>đ</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Thanh toán</small>
                                    <?php
                                        $paymentStatus = [
                                            'paid' => ['class' => 'text-success', 'label' => 'Đã thanh toán'],
                                            'partial' => ['class' => 'text-warning', 'label' => 'Thanh toán một phần'],
                                            'unpaid' => ['class' => 'text-danger', 'label' => 'Chưa thanh toán'],
                                        ];
                                        $payment = $paymentStatus[$appointment->payment_status] ?? ['class' => 'text-muted', 'label' => $appointment->payment_status];
                                    ?>
                                    <strong class="<?php echo e($payment['class']); ?>"><?php echo e($payment['label']); ?></strong>
                                </div>
                            </div>

                            <!-- Images Preview -->
                            <?php if($appointment->images->count() > 0): ?>
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-2">
                                        <i class="bi bi-images me-1"></i>Hình ảnh (<?php echo e($appointment->images->count()); ?>)
                                    </small>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <?php $__currentLoopData = $appointment->images->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e($image->url); ?>" target="_blank" data-bs-toggle="lightbox">
                                                <img src="<?php echo e($image->url); ?>" alt="<?php echo e($image->caption ?? 'Hình ảnh'); ?>"
                                                     class="rounded" style="width:70px;height:70px;object-fit:cover;">
                                            </a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($appointment->images->count() > 4): ?>
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center" style="width:70px;height:70px;">
                                                <span class="text-muted fw-bold">+<?php echo e($appointment->images->count() - 4); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('customer.history.detail', $appointment)); ?>" class="btn btn-outline-salon btn-sm rounded-pill flex-grow-1">
                                    <i class="bi bi-eye me-1"></i>Chi tiết
                                </a>
                                <?php if(in_array($appointment->status, ['completed', 'checked_out'])): ?>
                                    <a href="<?php echo e(route('customer.history.detail', $appointment)); ?>#upload" class="btn btn-salon btn-sm rounded-pill">
                                        <i class="bi bi-camera me-1"></i>Upload ảnh
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            <?php echo e($appointments->withQueryString()->links('pagination::bootstrap-5')); ?>

        </div>

    <?php else: ?>
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-calendar-x fs-1" style="color:var(--salon)"></i>
            </div>
            <h5 class="mb-3">Chưa có lịch hẹn nào</h5>
            <p class="text-muted mb-4">Hãy đặt lịch để trải nghiệm dịch vụ của chúng tôi.</p>
            <a href="<?php echo e(route('store.book')); ?>" class="btn btn-salon rounded-pill px-4">
                <i class="bi bi-calendar-check me-1"></i>Đặt lịch ngay
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="py-3 text-center text-muted small border-top mt-5">© <?php echo e(date('Y')); ?> OG Salon Store. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.min.css"></script>
<script>
    const storeSuccessToast = document.getElementById('storeSuccessToast');
    if (storeSuccessToast) bootstrap.Toast.getOrCreateInstance(storeSuccessToast).show();
</script>

<a href="tel:0703590420" class="fab-phone" title="Gọi ngay: 0703 590 420">
    <i class="bi bi-telephone-fill"></i>
</a>

</body>
</html>
<?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/customer/history.blade.php ENDPATH**/ ?>