<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lịch – OG Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --salon: #630478; }
        body { background: #f8f5ff; scroll-behavior: smooth; }
        .btn-salon { background: var(--salon); color: #fff; }
        .btn-salon:hover { background: #4a0359; color: #fff; }
        .btn-outline-salon { border-color: var(--salon); color: var(--salon); }
        .btn-outline-salon:hover { background: var(--salon); color: #fff; }
        .store-toast-wrap { position: fixed; top: 20px; right: 20px; z-index: 1080; }
        .store-toast { min-width: 260px; border: 0; border-radius: 14px; box-shadow: 0 10px 30px rgba(99,4,120,.18); background: var(--salon); color: #fff; }
        .store-toast .toast-body { padding: .9rem 1rem; }
        .navbar-brand { color: var(--salon) !important; font-size: 1.3rem; }
        .nav-link:hover { color: var(--salon) !important; }
        .book-hero { background: linear-gradient(135deg, #f8f5ff 60%, #ede0f8 100%); border-radius: 24px; }
        .form-control:focus, .form-select:focus { border-color: var(--salon); box-shadow: 0 0 0 .2rem rgba(99,4,120,.15); }
        .service-check-card { transition: all .2s; cursor: pointer; }
        .service-check-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99,4,120,.1); }
        .service-check-card.selected { border-color: var(--salon) !important; background: #f8f0ff; }
        .service-check-card.selected .service-check-icon { background: var(--salon); color: #fff; }
        .service-check-icon { width: 36px; height: 36px; border-radius: 50%; background: #f0e8f4; display: flex; align-items: center; justify-content: center; transition: all .2s; }
        .book-card { border-radius: 20px; box-shadow: 0 8px 32px rgba(99,4,120,.1); }
        .brand-bar { background: var(--salon); color: white; border-radius: 20px 20px 0 0; }
        section { scroll-margin-top: 70px; }
        .modal-header { background: var(--salon); color: white; border-radius: 12px 12px 0 0; }
        .modal-header .btn-close { filter: invert(1); }
        .price-badge { background: var(--salon); color: white; border-radius: 20px; padding: 4px 12px; font-size: 0.85rem; }
        .summary-card { background: linear-gradient(135deg, var(--salon), #8b2faf); color: white; border-radius: 16px; }
        .fab-phone { position: fixed; bottom: 28px; right: 28px; z-index: 1050; display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; background: var(--salon); color: #fff; border-radius: 50%; text-decoration: none; box-shadow: 0 4px 20px rgba(99,4,120,.35); font-size: 1.25rem; }
        .fab-phone:hover { background: #4a0359; color: #fff; }
    </style>
</head>
<body>

<?php if(session('success')): ?>
    <div class="store-toast-wrap">
        <div id="storeBookSuccessToast" class="toast store-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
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
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.home')); ?>#contact">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if(auth()->guard('customer')->check()): ?>
                    <span class="text-muted small me-1">
                        <i class="bi bi-person-circle"></i>
                        <?php echo e(Auth::guard('customer')->user()->name); ?>

                    </span>
                    <a href="<?php echo e(route('customer.history')); ?>" class="btn btn-sm btn-outline-salon rounded-pill">
                        <i class="bi bi-clock-history me-1"></i>Lịch sử
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-sm btn-outline-secondary rounded-pill">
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

<!-- Hero Section -->
<section class="book-hero py-5">
    <div class="container py-4">
        <div class="text-center mb-4">
            <h1 class="display-6 fw-bold mb-2">Đặt lịch hẹn</h1>
            <p class="text-muted">Chọn dịch vụ và thời gian phù hợp với bạn</p>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container pb-5">
    <div class="row g-4">
        <!-- Form đặt lịch -->
        <div class="col-lg-8">
            <div class="book-card card border-0 overflow-hidden">
                <div class="brand-bar p-4 text-center">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-calendar-check me-2"></i>Thông tin đặt lịch</h4>
                </div>
                <div class="card-body p-4">
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <script type="application/json" id="appointmentsData"><?php echo json_encode($appointments); ?></script>

                    <?php if(auth()->guard('customer')->check()): ?>
                        <?php $customer = Auth::guard('customer')->user(); ?>
                        <p class="text-muted mb-4">Xin chào <strong><?php echo e($customer->name); ?></strong>! Điền thông tin bên dưới để đặt lịch.</p>
                        <form method="POST" action="<?php echo e(route('store.book.submit')); ?>" class="store-book-form" id="bookingForm">
                            <?php echo csrf_field(); ?>
                            <div class="row g-3">
                                <!-- Thông tin khách hàng -->
                                <div class="col-12">
                                    <h6 class="fw-bold mb-3"><i class="bi bi-person me-2" style="color:var(--salon)"></i>Thông tin của bạn</h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Họ tên</label>
                                    <input type="text" class="form-control" value="<?php echo e($customer->name); ?>" name="name" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Số điện thoại</label>
                                    <input type="text" class="form-control" value="<?php echo e($customer->phone); ?>" name="phone" readonly>
                                </div>

                                <!-- Chọn dịch vụ -->
                                <div class="col-12">
                                    <h6 class="fw-bold mb-3 mt-2"><i class="bi bi-scissors me-2" style="color:var(--salon)"></i>Chọn dịch vụ <span class="text-danger">*</span></h6>
                                    <div class="row g-3" id="serviceSelection">
                                        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="service-check-card border rounded-3 p-3 bg-white h-100"
                                                 onclick="toggleService(this, <?php echo e($service->id); ?>, <?php echo e($service->duration); ?>, <?php echo e($service->price); ?>)">
                                                <div class="d-flex align-items-start gap-3">
                                                    <div class="service-check-icon flex-shrink-0">
                                                        <i class="bi bi-check-lg"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1 fw-bold"><?php echo e($service->name); ?></h6>
                                                        <p class="text-muted small mb-2"><?php echo e($service->duration); ?> phút</p>
                                                        <span class="price-badge"><?php echo e(number_format($service->price, 0, ',', '.')); ?>đ</span>
                                                    </div>
                                                </div>
                                                <input type="checkbox" name="service_ids[]" value="<?php echo e($service->id); ?>"
                                                       id="svc-cust-<?php echo e($service->id); ?>"
                                                       data-duration="<?php echo e($service->duration); ?>"
                                                       data-price="<?php echo e($service->price); ?>"
                                                       class="service-cb d-none"
                                                       <?php echo e(is_array(old('service_ids')) && in_array($service->id, old('service_ids')) ? 'checked' : ''); ?>>
                                            </div>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <div class="small text-muted mt-2">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Tổng thời lượng: <strong class="book-total-dur text-dark">0</strong> phút ·
                                        Tổng tiền: <strong class="book-total-price text-dark">0</strong>đ
                                    </div>
                                </div>

                                <!-- Chọn nhân viên -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold"><i class="bi bi-person-badge me-1" style="color:var(--salon)"></i>Nhân viên</label>
                                    <select class="form-select staff-select" name="staff_id">
                                        <option value="">-- Bất kỳ --</option>
                                        <?php $__currentLoopData = $staffMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($staff->id); ?>" data-services="<?php echo e($staff->services->pluck('id')->implode(',')); ?>" <?php echo e(old('staff_id') == $staff->id ? 'selected' : ''); ?>>
                                                <?php echo e($staff->name); ?><?php echo e($staff->specialty ? ' - ' . $staff->specialty : ''); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Ngày hẹn -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold"><i class="bi bi-calendar-event me-1" style="color:var(--salon)"></i>Ngày hẹn <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control appointment-date" name="appointment_date" value="<?php echo e(old('appointment_date')); ?>" min="<?php echo e(now()->format('Y-m-d')); ?>" required>
                                </div>

                                <!-- Giờ hẹn -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold"><i class="bi bi-clock me-1" style="color:var(--salon)"></i>Giờ hẹn <span class="text-danger">*</span></label>
                                    <select class="form-select time-select" name="appointment_time" required>
                                        <option value="">-- Chọn giờ hẹn --</option>
                                        <?php $__currentLoopData = $timeSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $timeSlot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($timeSlot); ?>" data-time="<?php echo e($timeSlot); ?>" <?php echo e(old('appointment_time') === $timeSlot ? 'selected' : ''); ?>><?php echo e($timeSlot); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Ghi chú -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold"><i class="bi bi-chat-left-text me-1" style="color:var(--salon)"></i>Ghi chú</label>
                                    <textarea class="form-control" name="note" rows="2" placeholder="Yêu cầu đặc biệt, dị ứng,..."><?php echo e(old('note')); ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                <a href="<?php echo e(route('store.home')); ?>" class="btn btn-outline-secondary rounded-pill">
                                    <i class="bi bi-arrow-left me-1"></i> Quay về
                                </a>
                                <button type="submit" class="btn btn-salon rounded-pill px-4 fw-semibold" id="submitBtn" disabled>
                                    <i class="bi bi-check-circle me-1"></i>Xác nhận đặt lịch
                                </button>
                            </div>
                        </form>

                    <?php elseif(request('guest') == '1'): ?>
                        <p class="text-muted mb-4">Đặt lịch không cần tài khoản. Vui lòng điền thông tin liên hệ.</p>
                        <form method="POST" action="<?php echo e(route('store.book.submit')); ?>" class="store-book-form" id="bookingForm">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="is_guest" value="1">
                            <div class="row g-3">
                                <!-- Thông tin khách hàng -->
                                <div class="col-12">
                                    <h6 class="fw-bold mb-3"><i class="bi bi-person me-2" style="color:var(--salon)"></i>Thông tin của bạn</h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Họ tên <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" value="<?php echo e(old('name')); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="phone" value="<?php echo e(old('phone')); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email <span class="text-muted small">(tuỳ chọn)</span></label>
                                    <input type="email" class="form-control" name="email" value="<?php echo e(old('email')); ?>" placeholder="email@example.com">
                                </div>

                                <!-- Chọn dịch vụ -->
                                <div class="col-12">
                                    <h6 class="fw-bold mb-3 mt-2"><i class="bi bi-scissors me-2" style="color:var(--salon)"></i>Chọn dịch vụ <span class="text-danger">*</span></h6>
                                    <div class="row g-3" id="serviceSelectionGuest">
                                        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="service-check-card border rounded-3 p-3 bg-white h-100"
                                                 onclick="toggleService(this, <?php echo e($service->id); ?>, <?php echo e($service->duration); ?>, <?php echo e($service->price); ?>)">
                                                <div class="d-flex align-items-start gap-3">
                                                    <div class="service-check-icon flex-shrink-0">
                                                        <i class="bi bi-check-lg"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1 fw-bold"><?php echo e($service->name); ?></h6>
                                                        <p class="text-muted small mb-2"><?php echo e($service->duration); ?> phút</p>
                                                        <span class="price-badge"><?php echo e(number_format($service->price, 0, ',', '.')); ?>đ</span>
                                                    </div>
                                                </div>
                                                <input type="checkbox" name="service_ids[]" value="<?php echo e($service->id); ?>"
                                                       id="svc-guest-<?php echo e($service->id); ?>"
                                                       data-duration="<?php echo e($service->duration); ?>"
                                                       data-price="<?php echo e($service->price); ?>"
                                                       class="service-cb d-none"
                                                       <?php echo e(is_array(old('service_ids')) && in_array($service->id, old('service_ids')) ? 'checked' : ''); ?>>
                                            </div>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <div class="small text-muted mt-2">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Tổng thời lượng: <strong class="book-total-dur text-dark">0</strong> phút ·
                                        Tổng tiền: <strong class="book-total-price text-dark">0</strong>đ
                                    </div>
                                </div>

                                <!-- Chọn nhân viên -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold"><i class="bi bi-person-badge me-1" style="color:var(--salon)"></i>Nhân viên</label>
                                    <select class="form-select staff-select" name="staff_id">
                                        <option value="">-- Bất kỳ --</option>
                                        <?php $__currentLoopData = $staffMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($staff->id); ?>" data-services="<?php echo e($staff->services->pluck('id')->implode(',')); ?>" <?php echo e(old('staff_id') == $staff->id ? 'selected' : ''); ?>>
                                                <?php echo e($staff->name); ?><?php echo e($staff->specialty ? ' - ' . $staff->specialty : ''); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Ngày hẹn -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold"><i class="bi bi-calendar-event me-1" style="color:var(--salon)"></i>Ngày hẹn <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control appointment-date" name="appointment_date" value="<?php echo e(old('appointment_date')); ?>" min="<?php echo e(now()->format('Y-m-d')); ?>" required>
                                </div>

                                <!-- Giờ hẹn -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold"><i class="bi bi-clock me-1" style="color:var(--salon)"></i>Giờ hẹn <span class="text-danger">*</span></label>
                                    <select class="form-select time-select" name="appointment_time" required>
                                        <option value="">-- Chọn giờ hẹn --</option>
                                        <?php $__currentLoopData = $timeSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $timeSlot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($timeSlot); ?>" data-time="<?php echo e($timeSlot); ?>" <?php echo e(old('appointment_time') === $timeSlot ? 'selected' : ''); ?>><?php echo e($timeSlot); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Ghi chú -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold"><i class="bi bi-chat-left-text me-1" style="color:var(--salon)"></i>Ghi chú</label>
                                    <textarea class="form-control" name="note" rows="2" placeholder="Yêu cầu đặc biệt, dị ứng,..."><?php echo e(old('note')); ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                <a href="<?php echo e(route('store.home')); ?>" class="btn btn-outline-secondary rounded-pill">
                                    <i class="bi bi-arrow-left me-1"></i> Quay về
                                </a>
                                <button type="submit" class="btn btn-salon rounded-pill px-4 fw-semibold" id="submitBtnGuest" disabled>
                                    <i class="bi bi-check-circle me-1"></i>Xác nhận đặt lịch
                                </button>
                            </div>
                        </form>

                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="bi bi-calendar-x fs-1" style="color:var(--salon)"></i>
                            </div>
                            <h5 class="mb-3">Bạn cần đăng nhập để đặt lịch</h5>
                            <p class="text-muted mb-4">Đăng nhập hoặc tạo tài khoản mới để đặt lịch nhanh chóng và xem lịch sử sử dụng dịch vụ.</p>
                            <div class="d-grid gap-3 col-md-8 mx-auto">
                                <a href="<?php echo e(route('login', ['source' => 'customer', 'redirect' => route('store.book')])); ?>" class="btn btn-salon btn-lg rounded-pill">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                                </a>
                                <a href="<?php echo e(route('customer.register', ['redirect' => route('store.book')])); ?>" class="btn btn-outline-salon btn-lg rounded-pill">
                                    <i class="bi bi-person-plus me-2"></i>Đăng ký tài khoản mới
                                </a>
                                <hr class="my-1">
                                <a href="<?php echo e(route('store.book')); ?>?guest=1" class="btn btn-outline-secondary btn-lg rounded-pill">
                                    <i class="bi bi-person me-2"></i>Tiếp tục với tư cách khách
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar - Thông tin & Tóm tắt -->
        <div class="col-lg-4">
            <!-- Tóm tắt đặt lịch -->
            <div class="summary-card p-4 mb-4" id="bookingSummary">
                <h5 class="fw-bold mb-3"><i class="bi bi-receipt me-2"></i>Tóm tắt đặt lịch</h5>
                <div id="summaryContent">
                    <p class="opacity-75 mb-2 small">Chọn dịch vụ để xem tóm tắt...</p>
                </div>
            </div>

            <!-- Thông tin liên hệ -->
            <div class="card border-0 mb-4" style="border-radius:16px; box-shadow:0 4px 20px rgba(99,4,120,.08);">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-telephone me-2" style="color:var(--salon)"></i>Liên hệ hỗ trợ</h6>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li class="mb-2"><i class="bi bi-telephone-fill me-2" style="color:var(--salon)"></i>Hotline: <strong>0703590420</strong></li>
                        <li class="mb-2"><i class="bi bi-clock-fill me-2" style="color:var(--salon)"></i>Giờ mở cửa: <strong>9:00 – 18:00</strong></li>
                        <li><i class="bi bi-geo-alt-fill me-2" style="color:var(--salon)"></i>88 Pasteur, HCMC</li>
                    </ul>
                </div>
            </div>

            <!-- Quy trình -->
            <div class="card border-0" style="border-radius:16px; box-shadow:0 4px 20px rgba(99,4,120,.08);">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-list-check me-2" style="color:var(--salon)"></i>Quy trình đặt lịch</h6>
                    <div class="d-flex align-items-start mb-3">
                        <div class="me-3"><span class="badge rounded-circle" style="background:var(--salon)">1</span></div>
                        <div><strong>Chọn dịch vụ</strong><br><small class="text-muted">Chọn một hoặc nhiều dịch vụ</small></div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <div class="me-3"><span class="badge rounded-circle" style="background:var(--salon)">2</span></div>
                        <div><strong>Chọn thời gian</strong><br><small class="text-muted">Chọn ngày và giờ phù hợp</small></div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="me-3"><span class="badge rounded-circle" style="background:var(--salon)">3</span></div>
                        <div><strong>Xác nhận đặt lịch</strong><br><small class="text-muted">Nhận thông báo xác nhận qua điện thoại</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="py-3 text-center text-muted small border-top">© <?php echo e(date('Y')); ?> OG Salon Store. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const storeBookSuccessToast = document.getElementById('storeBookSuccessToast');
    if (storeBookSuccessToast) bootstrap.Toast.getOrCreateInstance(storeBookSuccessToast).show();

    let appointments = [];
    try { appointments = JSON.parse(document.getElementById('appointmentsData')?.textContent?.trim() || '[]'); } catch (e) {}

    // Selected services tracking
    let selectedServices = new Set();
    let selectedDurations = 0;
    let selectedPrices = 0;

    function toMinutes(timeStr) {
        if (!timeStr) return 0;
        const parts = String(timeStr).split(':');
        return parseInt(parts[0]) * 60 + parseInt(parts[1] || '0');
    }

    function slotConflicts(staffId, date, slotTime, newDuration) {
        const newStart = toMinutes(slotTime);
        const newEnd = newStart + Math.max(newDuration, 30);
        return appointments.some(apt => {
            if (apt.staff_id !== staffId) return false;
            const aptDate = String(apt.date).substring(0, 10);
            if (aptDate !== date) return false;
            const aptStart = toMinutes(apt.time);
            const aptEnd = aptStart + Math.max(apt.duration, 30);
            return newStart < aptEnd && newEnd > aptStart;
        });
    }

    function toggleService(card, serviceId, duration, price) {
        const checkbox = card.querySelector('input[type="checkbox"]');
        const isChecked = !checkbox.checked;
        checkbox.checked = isChecked;
        card.classList.toggle('selected', isChecked);

        if (isChecked) {
            selectedServices.add({ id: serviceId, duration: duration, price: price });
        } else {
            selectedServices.forEach(s => {
                if (s.id === serviceId) selectedServices.delete(s);
            });
            // Rebuild set without the removed service
            const arr = Array.from(selectedServices);
            selectedServices = new Set(arr.filter(s => s.id !== serviceId));
        }

        updateTotals();
        updateSummary();
        checkSubmitButton();
    }

    function updateTotals() {
        let totalDur = 0;
        let totalPrice = 0;
        selectedServices.forEach(s => {
            totalDur += s.duration;
            totalPrice += s.price;
        });

        document.querySelectorAll('.book-total-dur').forEach(el => el.textContent = totalDur);
        document.querySelectorAll('.book-total-price').forEach(el => el.textContent = new Intl.NumberFormat('vi-VN').format(totalPrice));
    }

    function updateSummary() {
        const summaryContent = document.getElementById('summaryContent');
        if (!summaryContent) return;

        if (selectedServices.size === 0) {
            summaryContent.innerHTML = '<p class="opacity-75 mb-2 small">Chọn dịch vụ để xem tóm tắt...</p>';
            return;
        }

        let html = '<ul class="list-unstyled mb-3 small">';
        selectedServices.forEach(s => {
            const serviceName = document.querySelector(`#serviceSelection [value="${s.id}"]`)?.closest('.service-check-card')?.querySelector('h6')?.textContent ||
                               document.querySelector(`#serviceSelectionGuest [value="${s.id}"]`)?.closest('.service-check-card')?.querySelector('h6')?.textContent ||
                               'Dịch vụ';
            html += `<li class="d-flex justify-content-between mb-1">
                <span>${serviceName}</span>
                <span>${new Intl.NumberFormat('vi-VN').format(s.price)}đ</span>
            </li>`;
        });
        html += '</ul>';

        const totalPrice = Array.from(selectedServices).reduce((sum, s) => sum + s.price, 0);
        const totalDur = Array.from(selectedServices).reduce((sum, s) => sum + s.duration, 0);

        html += `<div class="border-top pt-2 mt-2">
            <div class="d-flex justify-content-between mb-1">
                <span>Tổng thời lượng:</span>
                <strong>${totalDur} phút</strong>
            </div>
            <div class="d-flex justify-content-between fw-bold fs-5">
                <span>Tổng tiền:</span>
                <span>${new Intl.NumberFormat('vi-VN').format(totalPrice)}đ</span>
            </div>
        </div>`;

        summaryContent.innerHTML = html;
    }

    function checkSubmitButton() {
        const submitBtns = document.querySelectorAll('#submitBtn, #submitBtnGuest');
        submitBtns.forEach(btn => {
            if (btn) {
                btn.disabled = selectedServices.size === 0;
            }
        });
    }

    // Initialize selected state from pre-checked checkboxes
    document.querySelectorAll('.service-cb:checked').forEach(cb => {
        const card = cb.closest('.service-check-card');
        if (card) {
            card.classList.add('selected');
            selectedServices.add({
                id: parseInt(cb.value),
                duration: parseInt(cb.dataset.duration || '0'),
                price: parseFloat(cb.dataset.price || '0')
            });
        }
    });

    if (selectedServices.size > 0) {
        updateTotals();
        updateSummary();
        checkSubmitButton();
    }

    // Handle form submissions
    document.querySelectorAll('.store-book-form').forEach(form => {
        const serviceCbs = form.querySelectorAll('.service-cb');
        const staffSelect = form.querySelector('.staff-select');
        const appointmentDateInput = form.querySelector('.appointment-date');
        const timeSelect = form.querySelector('.time-select');

        function getSelectedDuration() {
            let d = 0;
            serviceCbs.forEach(cb => {
                if (cb.checked) d += parseInt(cb.dataset.duration || '0', 10);
            });
            return Math.max(d, 30);
        }

        function syncTimeSlots() {
            const selectedStaffId = parseInt(staffSelect?.value, 10) || null;
            const selectedDate = appointmentDateInput?.value || '';
            const newDuration = getSelectedDuration();

            Array.from(timeSelect?.options || []).forEach((option, index) => {
                if (index === 0) { option.hidden = false; return; }
                option.textContent = option.dataset.time || option.value;
                option.hidden = false;
                option.disabled = false;
            });

            if (!selectedStaffId || !selectedDate) return;

            Array.from(timeSelect?.options || []).forEach((option, index) => {
                if (index === 0) return;
                const slotTime = option.dataset.time || option.value;
                option.hidden = slotConflicts(selectedStaffId, selectedDate, slotTime, newDuration);
                option.disabled = option.hidden;
            });
        }

        serviceCbs.forEach(cb => cb.addEventListener('change', syncTimeSlots));
        staffSelect?.addEventListener('change', syncTimeSlots);
        appointmentDateInput?.addEventListener('change', syncTimeSlots);
        syncTimeSlots();
    });
</script>

<a href="tel:0703590420" class="fab-phone" title="Gọi ngay: 0703 590 420">
    <i class="bi bi-telephone-fill"></i>
</a>

</body>
</html>
<?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/store/book.blade.php ENDPATH**/ ?>