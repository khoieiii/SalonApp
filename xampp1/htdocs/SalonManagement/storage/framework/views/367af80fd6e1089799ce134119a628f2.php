<?php $__env->startSection('title', 'Cài đặt - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center mb-4">
    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h2 class="mb-0"><i class="bi bi-gear me-2"></i>Cài đặt Salon</h2>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<form action="<?php echo e(route('settings.update')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div class="row g-4">
        
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-shop me-1"></i> Thông tin Salon
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên Salon</label>
                        <input type="text" name="salon_name" value="<?php echo e(old('salon_name', $settings['salon_name'] ?? '')); ?>" class="form-control" maxlength="100" placeholder="VD: OG Salon">
                        <?php $__errorArgs = ['salon_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô tả ngắn</label>
                        <textarea name="salon_description" class="form-control" rows="2" maxlength="1000" placeholder="Mô tả về salon..."><?php echo e(old('salon_description', $settings['salon_description'] ?? '')); ?></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text" name="salon_phone" value="<?php echo e(old('salon_phone', $settings['salon_phone'] ?? '')); ?>" class="form-control" maxlength="20" placeholder="0703590420">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="salon_email" value="<?php echo e(old('salon_email', $settings['salon_email'] ?? '')); ?>" class="form-control" maxlength="100" placeholder="ogsalon@example.com">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Địa chỉ</label>
                        <input type="text" name="salon_address" value="<?php echo e(old('salon_address', $settings['salon_address'] ?? '')); ?>" class="form-control" maxlength="255" placeholder="Địa chỉ salon">
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-clock me-1"></i> Giờ mở cửa
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Mở cửa lúc</label>
                            <input type="time" name="open_time" value="<?php echo e(old('open_time', $settings['open_time'] ?? '08:00')); ?>" class="form-control">
                            <?php $__errorArgs = ['open_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Đóng cửa lúc</label>
                            <input type="time" name="close_time" value="<?php echo e(old('close_time', $settings['close_time'] ?? '20:00')); ?>" class="form-control">
                            <?php $__errorArgs = ['close_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Ngày mở cửa trong tuần</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php
                                $openDays = json_decode($settings['open_days'] ?? '[1,2,3,4,5,6,7]') ?? [1,2,3,4,5,6,7];
                                $dayNames = [1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN'];
                            ?>
                            <?php $__currentLoopData = $dayNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="open_days[]"
                                           id="day-<?php echo e($num); ?>" value="<?php echo e($num); ?>"
                                           <?php echo e(in_array($num, $openDays) ? 'checked' : ''); ?>>
                                    <label class="form-check-label small" for="day-<?php echo e($num); ?>"><?php echo e($label); ?></label>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php $__errorArgs = ['open_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mt-3 p-3 rounded" style="background:#f8f9fb;">
                        <div class="small text-muted mb-1">Giờ hoạt động:</div>
                        <div class="fw-semibold" id="hoursPreview">
                            <?php
                                $ot = $settings['open_time'] ?? '08:00';
                                $ct = $settings['close_time'] ?? '20:00';
                                $sorted = $openDays;
                                sort($sorted);
                                $dayMap = [1=>'T2',2=>'T3',3=>'T4',4=>'T5',5=>'T6',6=>'T7',7=>'CN'];
                                $dayLabel = implode(', ', array_map(fn($d) => $dayMap[$d], $sorted));
                            ?>
                            <?php echo e($dayLabel); ?>, <?php echo e(substr($ot,0,5)); ?> – <?php echo e(substr($ct,0,5)); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-credit-card me-1"></i> Thông tin thanh toán
                </div>
                <div class="card-body">
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Thông tin này dùng để tạo mã <strong>VietQR</strong> trên trang thanh toán. Cập nhật nếu tài khoản thay đổi.
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label class="form-label fw-semibold">Mã ngân hàng</label>
                            <input type="text" name="bank_id" value="<?php echo e(old('bank_id', $settings['bank_id'] ?? 'MB')); ?>" class="form-control" maxlength="20" placeholder="VD: MB, VCB, TPB...">
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label fw-semibold">Số tài khoản</label>
                            <input type="text" name="bank_account_no" value="<?php echo e(old('bank_account_no', $settings['bank_account_no'] ?? '')); ?>" class="form-control" maxlength="30" placeholder="Số tài khoản">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Tên tài khoản</label>
                        <input type="text" name="bank_account_name" value="<?php echo e(old('bank_account_name', $settings['bank_account_name'] ?? '')); ?>" class="form-control" maxlength="100" placeholder="Tên chủ tài khoản">
                    </div>

                    <?php if(!empty($settings['bank_id']) && !empty($settings['bank_account_no'])): ?>
                        <div class="mt-3 text-center">
                            <div class="text-muted small mb-2">Xem trước mã QR VietQR</div>
                            <img src="https://img.vietqr.io/image/<?php echo e($settings['bank_id']); ?>-<?php echo e($settings['bank_account_no']); ?>-compact2.png"
                                 alt="VietQR Preview" class="img-fluid rounded border" style="max-height:160px;"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display=''">
                            <div class="small text-muted" style="display:none">Không thể tải mã QR</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-bar-chart me-1"></i> Tổng quan hệ thống
                </div>
                <div class="card-body">
                    <?php
                        $totalProducts = \App\Models\Product::count();
                        $totalServices = \App\Models\Service::count();
                        $totalStaff   = \App\Models\Staff::count();
                        $totalCustomers = \App\Models\Customer::count();
                    ?>
                    <div class="row g-3 text-center">
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#f0e8f7;">
                                <div class="fs-3 fw-bold" style="color:var(--salon)"><?php echo e($totalProducts); ?></div>
                                <div class="small text-muted">Sản phẩm</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#e8f0ff;">
                                <div class="fs-3 fw-bold" style="color:#3b5bdb"><?php echo e($totalServices); ?></div>
                                <div class="small text-muted">Dịch vụ</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#e8fff0;">
                                <div class="fs-3 fw-bold" style="color:#2f9e44"><?php echo e($totalStaff); ?></div>
                                <div class="small text-muted">Nhân viên</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#fff3e8;">
                                <div class="fs-3 fw-bold" style="color:#e8590c"><?php echo e($totalCustomers); ?></div>
                                <div class="small text-muted">Khách hàng</div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="small text-muted">
                        <div class="mb-1"><i class="bi bi-currency-exchange me-1"></i>Phiên bản ứng dụng: <strong>Laravel v12 + PHP 8.2+</strong></div>
                        <div class="mb-1"><i class="bi bi-database me-1"></i>Database: <strong>SQLite / MySQL</strong></div>
                        <div><i class="bi bi-calendar3 me-1"></i>Ngày triển khai: <strong><?php echo e(now()->format('d/m/Y')); ?></strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-lg me-1"></i> Lưu cài đặt
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.querySelectorAll('input[name="open_time"], input[name="close_time"]').forEach(function(el) {
    el.addEventListener('change', updateHoursPreview);
});
document.querySelectorAll('input[name="open_days[]"]').forEach(function(el) {
    el.addEventListener('change', updateHoursPreview);
});
function updateHoursPreview() {
    var ot = document.querySelector('input[name="open_time"]')?.value || '08:00';
    var ct = document.querySelector('input[name="close_time"]')?.value || '20:00';
    var dayMap = {1:'T2',2:'T3',3:'T4',4:'T5',5:'T6',6:'T7',7:'CN'};
    var days = Array.from(document.querySelectorAll('input[name="open_days[]"]:checked'))
        .map(function(cb) { return dayMap[cb.value] || cb.value; });
    var preview = document.getElementById('hoursPreview');
    if (preview) {
        preview.textContent = (days.length ? days.join(', ') : 'Chưa chọn ngày') + ', ' + ot.slice(0,5) + ' – ' + ct.slice(0,5);
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/settings/index.blade.php ENDPATH**/ ?>