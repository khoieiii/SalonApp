<?php $__env->startSection('title', 'Chi tiết khách hàng - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12 mb-3">
        <a href="<?php echo e(route('clients.index')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Thông tin khách hàng -->
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Thông tin khách hàng</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px;font-size:2rem;">
                        <?php echo e(strtoupper(substr($customer->name, 0, 1))); ?>

                    </div>
                    <h5 class="mt-3 mb-1"><?php echo e($customer->name); ?></h5>
                    <p class="text-muted small mb-0"><?php echo e($customer->email); ?></p>
                </div>

                <table class="table table-borderless">
                    <tr>
                        <td class="fw-bold text-muted" style="width:120px;"><i class="bi bi-telephone me-2"></i>Điện thoại</td>
                        <td><strong><?php echo e($customer->phone); ?></strong></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-envelope me-2"></i>Email</td>
                        <td><?php echo e($customer->email ?? 'Chưa cập nhật'); ?></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-geo-alt me-2"></i>Địa chỉ</td>
                        <td><?php echo e($customer->address ?? 'Chưa cập nhật'); ?></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-calendar-check me-2"></i>Tổng lượt đặt</td>
                        <td><span class="badge bg-primary"><?php echo e($customer->appointments->count()); ?></span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-currency-dollar me-2"></i>Tổng chi tiêu</td>
                        <td><strong class="text-danger"><?php echo e(number_format($customer->appointments->sum('paid_amount'), 0, ',', '.')); ?>đ</strong></td>
                    </tr>
                </table>

                <div class="d-grid gap-2">
                    <a href="<?php echo e(route('clients.edit', $customer)); ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>Chỉnh sửa
                    </a>
                </div>
            </div>
        </div>

        <!-- Tổng quan sử dụng dịch vụ -->
        <div class="card shadow mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Tổng quan sử dụng dịch vụ</h6>
            </div>
            <div class="card-body">
                <?php
                    $totalAppointments = $customer->appointments->count();
                    $completedAppointments = $customer->appointments->where('status', 'completed')->count();
                    $pendingAppointments = $customer->appointments->whereIn('status', ['pending', 'confirmed'])->count();
                    $totalSpent = $customer->appointments->sum('paid_amount');
                    $totalAmount = $customer->appointments->sum('amount');
                ?>
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="p-2 rounded bg-success bg-opacity-10">
                            <div class="fw-bold text-success fs-5"><?php echo e($completedAppointments); ?></div>
                            <small class="text-muted">Hoàn thành</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded bg-warning bg-opacity-10">
                            <div class="fw-bold text-warning fs-5"><?php echo e($pendingAppointments); ?></div>
                            <small class="text-muted">Đang chờ</small>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Tỷ lệ hoàn thành</span>
                        <span><?php echo e($totalAppointments > 0 ? round($completedAppointments / $totalAppointments * 100) : 0); ?>%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo e($totalAppointments > 0 ? $completedAppointments / $totalAppointments * 100 : 0); ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lịch sử cuộc hẹn -->
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Lịch sử sử dụng dịch vụ</h5>
                <span class="badge bg-primary"><?php echo e($customer->appointments->count()); ?> lượt</span>
            </div>
            <div class="card-body p-0">
                <?php if($customer->appointments->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Dịch vụ</th>
                                    <th>Ngày</th>
                                    <th>Giờ</th>
                                    <th>Nhân viên</th>
                                    <th>Trạng thái</th>
                                    <th>Thanh toán</th>
                                    <th>Hình ảnh</th>
                                    <th class="text-end">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $customer->appointments->sortByDesc('appointment_date'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($appointment->service->name ?? 'Dịch vụ'); ?></strong>
                                            <?php if($appointment->services->count() > 1): ?>
                                                <br><small class="text-muted">+<?php echo e($appointment->services->count() - 1); ?> dịch vụ khác</small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A'); ?></td>
                                        <td><?php echo e(substr((string)$appointment->appointment_time, 0, 5)); ?></td>
                                        <td><?php echo e($appointment->staff->name ?? 'N/A'); ?></td>
                                        <td>
                                            <?php
                                                $statusConfig = [
                                                    'pending' => ['class' => 'bg-warning text-dark', 'label' => 'Chờ'],
                                                    'confirmed' => ['class' => 'bg-info', 'label' => 'Xác nhận'],
                                                    'in_progress' => ['class' => 'bg-primary', 'label' => 'Đang làm'],
                                                    'completed' => ['class' => 'bg-success', 'label' => 'Xong'],
                                                    'checked_out' => ['class' => 'bg-success', 'label' => 'Check-out'],
                                                    'cancelled' => ['class' => 'bg-secondary', 'label' => 'Hủy'],
                                                ];
                                                $status = $statusConfig[$appointment->status] ?? ['class' => 'bg-secondary', 'label' => $appointment->status];
                                            ?>
                                            <span class="badge <?php echo e($status['class']); ?>"><?php echo e($status['label']); ?></span>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <?php
                                                    $paymentStatus = [
                                                        'paid' => ['class' => 'text-success', 'label' => 'Đã đủ'],
                                                        'partial' => ['class' => 'text-warning', 'label' => 'Một phần'],
                                                        'unpaid' => ['class' => 'text-danger', 'label' => 'Chưa'],
                                                    ];
                                                    $payment = $paymentStatus[$appointment->payment_status] ?? ['class' => 'text-muted', 'label' => ''];
                                                ?>
                                                <span class="<?php echo e($payment['class']); ?> fw-bold"><?php echo e(number_format($appointment->paid_amount ?? 0, 0, ',', '.')); ?>đ</span>
                                                <br>
                                                <small class="text-muted"> / <?php echo e(number_format($appointment->amount ?? 0, 0, ',', '.')); ?>đ</small>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <?php if($appointment->images->count() > 0): ?>
                                                <div class="d-flex align-items-center justify-content-center gap-1">
                                                    <span class="badge bg-secondary"><?php echo e($appointment->images->count()); ?></span>
                                                    <div class="d-flex gap-1">
                                                        <?php $__currentLoopData = $appointment->images->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <img src="<?php echo e($image->url); ?>" class="rounded" style="width:36px;height:36px;object-fit:cover;" title="<?php echo e($image->caption ?? 'Hình ảnh'); ?>">
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?php echo e(route('staff.appointments.show', $appointment)); ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i>Xem
                                            </a>
                                        </td>
                                    </tr>
                                    <?php if($appointment->images->count() > 0): ?>
                                    <tr class="table-light">
                                        <td colspan="8" class="p-2">
                                            <small class="text-muted me-2"><i class="bi bi-images me-1"></i>Hình ảnh:</small>
                                            <?php $__currentLoopData = $appointment->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <a href="<?php echo e($image->url); ?>" target="_blank" data-bs-toggle="lightbox">
                                                    <img src="<?php echo e($image->url); ?>" class="rounded me-1" style="width:60px;height:60px;object-fit:cover;">
                                                </a>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-1 opacity-25"></i>
                        <p class="mb-0 mt-2">Chưa có lịch hẹn nào</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Thống kê chi tiết -->
        <div class="card shadow mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Dịch vụ được sử dụng nhiều nhất</h6>
            </div>
            <div class="card-body">
                <?php
                    $serviceUsage = $customer->appointments
                        ->where('status', 'completed')
                        ->groupBy('service_id')
                        ->map(function($items) {
                            return [
                                'count' => $items->count(),
                                'total' => $items->sum('paid_amount'),
                                'name' => $items->first()->service->name ?? 'Dịch vụ'
                            ];
                        })
                        ->sortByDesc('count')
                        ->take(5);
                ?>
                <?php if($serviceUsage->count() > 0): ?>
                    <?php $__currentLoopData = $serviceUsage; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?php echo e($usage['name']); ?></span>
                            <span class="badge bg-primary"><?php echo e($usage['count']); ?> lần</span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <p class="text-muted mb-0">Chưa có dữ liệu</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/clients/show.blade.php ENDPATH**/ ?>