<?php $__env->startSection('title', 'Tài khoản của tôi - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="list-group shadow-sm rounded-3 overflow-hidden client-sidebar">
                <a href="<?php echo e(route('customer.profile')); ?>" class="list-group-item list-group-item-action active">
                    <i class="bi bi-person me-2"></i>Tài khoản của tôi
                </a>
                <a href="<?php echo e(route('customer.history')); ?>" class="list-group-item list-group-item-action">
                    <i class="bi bi-clock-history me-2"></i>Lịch sử dịch vụ
                </a>
                <a href="<?php echo e(route('customer.profile.change-password')); ?>" class="list-group-item list-group-item-action">
                    <i class="bi bi-key me-2"></i>Đổi mật khẩu
                </a>
                <form method="POST" action="<?php echo e(route('customer.logout')); ?>" class="m-0"
                      onsubmit="return confirm('Bạn có chắc muốn đăng xuất?');">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="list-group-item list-group-item-action text-danger border-0 w-100 text-start rounded-0 bg-white">
                        <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="card shadow-sm border-0" style="border-radius:16px;">
                <div class="card-header text-white border-0 py-3" style="background:var(--salon);border-radius:16px 16px 0 0;">
                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Tài khoản của tôi</h5>
                </div>
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('customer.profile.update')); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Họ tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="name" name="name" value="<?php echo e(old('name', $customer->name)); ?>" required>
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email"
                                       value="<?php echo e($customer->email); ?>" readonly disabled>
                                <small class="text-muted">Email không thể thay đổi</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="phone" name="phone" value="<?php echo e(old('phone', $customer->phone)); ?>"
                                       placeholder="Nhập số điện thoại">
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="created_at" class="form-label">Ngày tham gia</label>
                                <input type="text" class="form-control"
                                       value="<?php echo e($customer->created_at ? $customer->created_at->format('d/m/Y') : 'N/A'); ?>"
                                       readonly disabled>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <?php if($customer->is_verified): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Đã xác thực
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-exclamation-circle me-1"></i>Chưa xác thực
                                    </span>
                                <?php endif; ?>

                                <?php if($customer->google_id): ?>
                                    <span class="badge bg-primary ms-1">
                                        <i class="bi bi-google me-1"></i>Google
                                    </span>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="btn btn-salon rounded-pill px-4">
                                <i class="bi bi-check2 me-1"></i>Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card shadow-sm border-0 mt-4" style="border-radius:16px;">
                <div class="card-header bg-white border-bottom py-3" style="border-radius:16px 16px 0 0;">
                    <h6 class="mb-0" style="color:var(--salon);"><i class="bi bi-graph-up me-2"></i>Thống kê nhanh</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <div class="h3 mb-1 text-primary"><?php echo e($customer->appointments->count() ?? 0); ?></div>
                                <small class="text-muted">Lượt đặt</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <div class="h3 mb-1 text-success">
                                    <?php echo e($customer->appointments->where('status', 'completed')->count() ?? 0); ?>

                                </div>
                                <small class="text-muted">Hoàn thành</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <div class="h3 mb-1 text-danger">
                                    <?php echo e(number_format($customer->appointments->sum('paid_amount') ?? 0, 0, ',', '.')); ?>đ
                                </div>
                                <small class="text-muted">Đã chi tiêu</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/store/profile/index.blade.php ENDPATH**/ ?>