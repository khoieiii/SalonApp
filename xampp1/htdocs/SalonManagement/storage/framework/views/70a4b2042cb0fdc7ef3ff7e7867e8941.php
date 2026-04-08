<?php
    $staffMembers = collect([['id' => 0, 'name' => 'Chờ phân công', 'avatar' => '?']])
        ->merge(collect($staff ?? [])->map(function ($member) {
            $name = $member->name ?? 'Employee';
            return ['id' => $member->id, 'name' => $name, 'avatar' => strtoupper(substr($name, 0, 1))];
        }))
        ->values()->all();

    $appointmentStaffOptions = collect($staff ?? [])->map(function ($member) {
        return ['id' => $member->id, 'name' => $member->name, 'service_ids' => $member->services->pluck('id')->map(fn($id) => (int) $id)->values()->all()];
    })->values()->all();

    $workShiftOptions = collect($workShifts ?? [])->map(function ($shift) {
        return ['staff_id' => (int) $shift->staff_id, 'shift_date' => optional($shift->shift_date)->format('Y-m-d'), 'start_time' => $shift->start_time ? substr((string) $shift->start_time, 0, 5) : null, 'end_time' => $shift->end_time ? substr((string) $shift->end_time, 0, 5) : null];
    })->filter(fn($shift) => !empty($shift['shift_date']) && !empty($shift['start_time']) && !empty($shift['end_time']))->values()->all();

    $calendarAppointments = collect($appointments ?? [])->map(function ($appointment) {
        $dateValue = optional($appointment->appointment_date)->format('Y-m-d');
        $startTimeValue = $appointment->appointment_time ? substr((string) $appointment->appointment_time, 0, 5) : null;
        // Use appointmentServices (new table) instead of services pivot (old table)
        $apsRows = $appointment->appointmentServices;
        $serviceIdsArr = $apsRows->count() > 0
            ? $apsRows->pluck('service_id')->filter()->map(fn($id) => (int) $id)->values()->toArray()
            : ($appointment->service_id ? [(int) $appointment->service_id] : []);
        $serviceNamesArr = $apsRows->count() > 0
            ? $apsRows->map(fn($aps) => $aps->service?->name ?? '')->filter()->values()->toArray()
            : ($appointment->service ? [$appointment->service->name] : []);
        $totalPrice = $apsRows->count() > 0 ? (float) $apsRows->sum('price') : (float) ($appointment->amount ?? 0);
        $paidAmount = (float) ($appointment->paid_amount ?? 0);
        $totalDuration = $apsRows->count() > 0 ? (int) $apsRows->sum('duration') : (int) ($appointment->duration ?? 60);
        $serviceNamesStr = implode(', ', $serviceNamesArr) ?: 'Dịch vụ';
        $endInMinutes = (function() use ($startTimeValue, $totalDuration) {
            $parts = $startTimeValue ? explode(':', $startTimeValue) : [0, 0];
            $startMins = ((int) ($parts[0] ?? 0) * 60) + (int) ($parts[1] ?? 0);
            return min($startMins + $totalDuration, 23 * 60 + 59);
        })();
        $endHour = str_pad((string) floor($endInMinutes / 60), 2, '0', STR_PAD_LEFT);
        $endMinute = str_pad((string) ($endInMinutes % 60), 2, '0', STR_PAD_LEFT);
        $paymentStatus = $appointment->payment_status ?? 'unpaid';
        $paymentBadgeClass = match ($paymentStatus) {
            'paid' => 'bg-success',
            'partial' => 'bg-warning text-dark',
            default => 'bg-danger',
        };
        $paymentBadgeText = match ($paymentStatus) {
            'paid' => 'Đã thanh toán',
            'partial' => 'Thanh toán một phần',
            default => 'Chưa thanh toán',
        };
        // Work status
        $workStatus = $appointment->work_status ?? 'not_started';
        $workStatusLabel = match ($workStatus) {
            'in_progress' => 'Đang làm',
            'completed' => 'Đã xong',
            default => 'Chưa làm',
        };
        $workStatusClass = match ($workStatus) {
            'in_progress' => 'work-badge--in-progress',
            'completed' => 'work-badge--completed',
            default => 'work-badge--not-started',
        };
        $staffNamesArr = $appointment->staffs->pluck('name')->filter()->values()->toArray();
        $staffIdsArr = $appointment->staffs->pluck('id')->filter()->map(fn($id) => (int) $id)->values()->toArray();
        if (empty($staffIdsArr) && $appointment->staff_id) {
            $staffIdsArr = [(int) $appointment->staff_id];
            $staffNamesArr = [$appointment->staff?->name ?? 'Nhân viên'];
        }
        $staffNamesStr = implode(', ', $staffNamesArr) ?: 'Chờ phân công';
        return [
            'id' => $appointment->id,
            'staff_id' => $appointment->staff_id ? (int) $appointment->staff_id : 0,
            'staff_ids' => $staffIdsArr,
            'staff_name' => $staffNamesStr,
            'staff_names' => $staffNamesStr,
            'needs_assignment' => empty($staffIdsArr),
            'service_id' => (int) ($appointment->service_id ?? ($serviceIdsArr[0] ?? 0)),
            'appointment_date' => $dateValue,
            'start_time' => $startTimeValue,
            'end_time' => $endHour . ':' . $endMinute,
            'service_name' => $serviceNamesStr,
            'service_names' => $serviceNamesStr,
            'service_ids' => $serviceIdsArr,
            'client_name' => $appointment->customer?->name ?? $appointment->client_name ?? 'Khách hàng',
            'client_phone' => $appointment->customer?->phone ?? 'Chưa cập nhật',
            'note' => $appointment->note ?? '',
            'payment_status' => $paymentStatus,
            'amount' => $totalPrice,
            'paid_amount' => $paidAmount,
            'service_price' => $totalPrice,
            'payment_method' => $appointment->payment_method,
            'payment_badge_class' => $paymentBadgeClass,
            'payment_badge_text' => $paymentBadgeText,
            'work_status' => $workStatus,
            'work_status_label' => $workStatusLabel,
            'work_status_class' => $workStatusClass,
        ];
    })->filter(fn($item) => !empty($item['appointment_date']) && !empty($item['start_time']))->values()->all();

    // For JS: all services with their data
    $allServicesJs = collect($services ?? [])->map(fn($s) => [
        'id' => $s->id,
        'name' => $s->name,
        'price' => (float) $s->price,
        'duration' => (int) $s->duration,
    ])->values()->all();

    $timeSlots = ['9 AM', '10 AM', '11 AM', '12 PM', '1 PM', '2 PM', '3 PM', '4 PM', '5 PM'];
?>

<?php $__env->startSection('title', 'Schedule'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $paymentStatus = request()->query('payment');
    $paymentAmount = request()->query('amount');
    $isDemo = (int) request()->query('demo') === 1;
    $successMsg = '';
    if ($paymentStatus === 'success' && $paymentAmount) {
        $formatted = number_format((float) $paymentAmount, 0, ',', '.');
        $demoTag = $isDemo ? ' (demo)' : '';
        $successMsg = "Thanh toán MoMo thành công{$demoTag}! Đã thu {$formatted}đ.";
    }
?>
<?php if($successMsg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i> <?php echo e($successMsg); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<div class="schedule-ui-wrapper">
    <div class="row g-4">
        <div class="col-12 col-xl-3">
            <aside class="schedule-sidebar h-100">
                <div class="mini-calendar-card">
                    <div class="mini-calendar-header">
                        <button type="button" class="btn btn-light btn-sm" id="miniPrevMonth"><i class="bi bi-chevron-left"></i></button>
                        <h6 class="mb-0" id="miniMonthLabel">Month Year</h6>
                        <button type="button" class="btn btn-light btn-sm" id="miniNextMonth"><i class="bi bi-chevron-right"></i></button>
                    </div>
                    <div class="mini-weekdays"><span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span></div>
                    <div class="mini-days-grid" id="miniDaysGrid"></div>
                </div>
                <div class="calendar-filter-card mt-4">
                    <h6 class="section-title">Show in calendar</h6>
                    <div class="staff-list">
                        <?php $__currentLoopData = $staffMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="staff-item" for="staff-<?php echo e($index); ?>">
                                <span class="staff-avatar"><?php echo e($member['avatar']); ?></span>
                                <span class="staff-name"><?php echo e($member['name']); ?></span>
                                <input class="form-check-input ms-auto schedule-staff-toggle" type="checkbox" id="staff-<?php echo e($index); ?>" data-staff-col="<?php echo e($index); ?>" checked>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </aside>
        </div>
        <div class="col-12 col-xl-9">
            <section class="schedule-main">
                <div class="schedule-header">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <button class="btn btn-light btn-sm" id="prevDayBtn"><i class="bi bi-chevron-left"></i></button>
                        <button class="btn btn-light btn-sm" id="nextDayBtn"><i class="bi bi-chevron-right"></i></button>
                        <h4 class="mb-0 ms-1" id="currentDateLabel">Date</h4>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button class="btn btn-primary btn-sm" id="dayViewBtn">Day</button>
                        <button class="btn btn-outline-secondary btn-sm" id="weekViewBtn">Week</button>
                        <button class="btn btn-primary btn-sm px-3" id="openAddAppointmentBtn">+ Add appointment</button>
                    </div>
                </div>
                <div class="schedule-grid-wrapper" id="dayViewWrapper">
                    <div class="schedule-grid" id="scheduleGrid" data-total-staff="<?php echo e(count($staffMembers)); ?>" style="grid-template-columns: 88px repeat(<?php echo e(count($staffMembers)); ?>, minmax(150px, 1fr));">
                        <div class="time-column-header"></div>
                        <?php $__currentLoopData = $staffMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $columnIndex => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="staff-column-header schedule-staff-col" data-staff-col="<?php echo e($columnIndex); ?>">
                                <span class="staff-avatar"><?php echo e($member['avatar']); ?></span>
                                <span><?php echo e($member['name']); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $timeSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowIndex => $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="time-label" data-time-row="<?php echo e($rowIndex); ?>" data-hour="<?php echo e($rowIndex + 9); ?>"><?php echo e($slot); ?></div>
                            <?php $__currentLoopData = $staffMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $columnIndex => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="slot-cell schedule-staff-col" data-staff-col="<?php echo e($columnIndex); ?>" data-staff-id="<?php echo e($member['id']); ?>" data-time-row="<?php echo e($rowIndex); ?>"></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div class="week-view-wrapper d-none" id="weekViewWrapper"><div class="week-grid" id="weekGrid"></div></div>
            </section>
        </div>
    </div>
    <div class="upcoming-appointments-card mt-4">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="section-title mb-0">Upcoming appointments</h6>
            <div class="d-flex align-items-center gap-2">
                <input type="text" class="form-control form-control-sm upcoming-search-input" id="scheduleSearchInput" placeholder="Search...">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshUpcomingBtn"><i class="bi bi-arrow-clockwise"></i></button>
            </div>
        </div>
        <div class="upcoming-list">
            <?php $__empty_1 = true; $__currentLoopData = ($upcomingAppointments ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upcoming): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $todayDate = \Illuminate\Support\Carbon::today();
                    $customerName = $upcoming->customer?->name ?? $upcoming->client_name ?? 'Khách hàng';
                    $customerPhone = $upcoming->customer?->phone ?? 'Chưa cập nhật';
                    $appointmentDateValue = optional($upcoming->appointment_date)->format('Y-m-d') ?? '';
                    $appointmentTimeValue = $upcoming->appointment_time ? substr((string) $upcoming->appointment_time, 0, 5) : '';
                    $apsRows = $upcoming->appointmentServices;
                    $serviceIdsArr = $apsRows->count() > 0
                        ? $apsRows->pluck('service_id')->filter()->map(fn($id) => (int) $id)->values()->toArray()
                        : ($upcoming->service_id ? [(int) $upcoming->service_id] : []);
                    $serviceNamesArr = $apsRows->count() > 0
                        ? $apsRows->map(fn($aps) => $aps->service?->name ?? '')->filter()->values()->toArray()
                        : ($upcoming->service ? [$upcoming->service->name] : []);
                    $totalPrice = $apsRows->count() > 0 ? (float) $apsRows->sum('price') : (float) ($upcoming->amount ?? 0);
                    $paidAmount = (float) ($upcoming->paid_amount ?? 0);
                    $totalDuration = $apsRows->count() > 0 ? (int) $apsRows->sum('duration') : (int) ($upcoming->duration ?? 60);
                    $serviceNamesStr = implode(', ', $serviceNamesArr) ?: 'Dịch vụ';
                    $serviceFirst = !empty($serviceIdsArr) ? (object) ['id' => $serviceIdsArr[0], 'name' => $serviceNamesArr[0] ?? ''] : null;
                    $staffIdsArr = $upcoming->staffs->pluck('id')->filter()->map(fn($id) => (int) $id)->values()->toArray();
                    if (empty($staffIdsArr) && $upcoming->staff_id) {
                        $staffIdsArr = [(int) $upcoming->staff_id];
                    }
                    $staffNamesArr = $upcoming->staffs->pluck('name')->filter()->values()->toArray();
                    if (empty($staffNamesArr) && $upcoming->staff) {
                        $staffNamesArr = [$upcoming->staff->name];
                    }
                    $staffNamesStr = implode(', ', $staffNamesArr) ?: 'Chờ phân công';
                    $startParts = $appointmentTimeValue ? explode(':', $appointmentTimeValue) : [0, 0];
                    $startInMinutes = ((int) ($startParts[0] ?? 0) * 60) + (int) ($startParts[1] ?? 0);
                    $endInMinutes = min($startInMinutes + $totalDuration, 23 * 60 + 59);
                    $endHour = str_pad((string) floor($endInMinutes / 60), 2, '0', STR_PAD_LEFT);
                    $endMinute = str_pad((string) ($endInMinutes % 60), 2, '0', STR_PAD_LEFT);
                    $appointmentEndValue = $endHour . ':' . $endMinute;
                    $appointmentDateCarbon = $upcoming->appointment_date ? \Illuminate\Support\Carbon::parse($upcoming->appointment_date)->startOfDay() : null;
                    $dayTag = 'Không rõ ngày';
                    if ($appointmentDateCarbon) {
                        if ($appointmentDateCarbon->isSameDay($todayDate)) { $dayTag = 'Hôm nay'; }
                        elseif ($appointmentDateCarbon->isSameDay($todayDate->copy()->addDay())) { $dayTag = 'Ngày mai'; }
                        elseif ($appointmentDateCarbon->greaterThan($todayDate)) { $dayTag = $todayDate->diffInDays($appointmentDateCarbon) . ' ngày nữa'; }
                        else { $dayTag = 'Đã qua'; }
                    }
                    $paymentStatus = $upcoming->payment_status ?? 'unpaid';
                    $paymentBadgeClass = match($paymentStatus) {
                        'paid' => 'bg-success',
                        'partial' => 'bg-warning text-dark',
                        default => 'bg-danger',
                    };
                    $paymentBadgeText = match($paymentStatus) {
                        'paid' => 'Đã thanh toán',
                        'partial' => 'Thanh toán một phần',
                        default => 'Chưa thanh toán',
                    };
                    $workStatus = $upcoming->work_status ?? 'not_started';
                    $workStatusLabel = match($workStatus) {
                        'in_progress' => 'Đang làm',
                        'completed' => 'Đã xong',
                        default => 'Chưa làm',
                    };
                    $workStatusBadgeClass = match($workStatus) {
                        'in_progress' => 'bg-warning text-dark',
                        'completed' => 'bg-success',
                        default => 'bg-secondary',
                    };
                ?>
                <button type="button" class="upcoming-item"
                    data-appointment-id="<?php echo e($upcoming->id); ?>"
                    data-client-name="<?php echo e($customerName); ?>"
                    data-client-phone="<?php echo e($customerPhone); ?>"
                    data-service-id="<?php echo e($serviceFirst ? $serviceFirst->id : $upcoming->service_id); ?>"
                    data-service-name="<?php echo e($serviceFirst ? $serviceFirst->name : ($upcoming->service?->name ?? 'N/A')); ?>"
                    data-service-ids="<?php echo e(implode(',', $serviceIdsArr)); ?>"
                    data-service-names="<?php echo e($serviceNamesStr); ?>"
                    data-staff-id="<?php echo e($upcoming->staff_id); ?>"
                    data-staff-ids="<?php echo e(implode(',', $staffIdsArr)); ?>"
                    data-staff-name="<?php echo e($staffNamesStr); ?>"
                    data-staff-names="<?php echo e($staffNamesStr); ?>"
                    data-appointment-date="<?php echo e($appointmentDateValue); ?>"
                    data-start-time="<?php echo e($appointmentTimeValue); ?>"
                    data-end-time="<?php echo e($appointmentEndValue); ?>"
                    data-note="<?php echo e($upcoming->note ?? ''); ?>"
                    data-work-status="<?php echo e($workStatus); ?>"
                    data-payment-status="<?php echo e($paymentStatus); ?>"
                    data-amount="<?php echo e($totalPrice); ?>"
                    data-paid-amount="<?php echo e($paidAmount); ?>"
                    data-service-price="<?php echo e($totalPrice); ?>"
                    data-payment-method="<?php echo e($upcoming->payment_method ?? ''); ?>"
                    data-payment-badge-class="<?php echo e($paymentBadgeClass); ?>"
                    data-payment-badge-text="<?php echo e($paymentBadgeText); ?>"
                    >
                            <span class="upcoming-day-tag"><?php echo e($dayTag); ?></span>
                            <span class="upcoming-title"><?php echo e($customerName); ?></span>
                            <span class="upcoming-meta"><?php echo e($customerPhone); ?></span>
                            <span class="upcoming-meta"><?php echo e($serviceNamesStr); ?></span>
                            <span class="badge <?php echo e($workStatusBadgeClass); ?>" style="font-size:.62rem; margin-top:.15rem;"><?php echo e($workStatusLabel); ?></span>
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-muted small">Chưa có lịch hẹn sắp tới.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="addAppointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Appointment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form id="addAppointmentForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div id="addAppointmentError" class="alert alert-danger d-none mb-3"></div>
                    <div class="mb-3"><label class="form-label">Tên KH</label><input type="text" class="form-control" id="clientName" name="client_name" required></div>
                    <div class="mb-3"><label class="form-label">SĐT</label><input type="text" class="form-control" id="customerPhone" name="customer_phone" required></div>
                    <div class="mb-3"><label class="form-label">Dịch vụ <span class="text-danger">*</span></label>
                        <select class="form-select" id="serviceId" name="service_id" required><option value="">-- Chọn dịch vụ --</option><?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($service->id); ?>" data-price="<?php echo e($service->price); ?>" data-duration="<?php echo e($service->duration); ?>"><?php echo e($service->name); ?> - <?php echo e(number_format($service->price, 0, ',', '.')); ?>đ</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                    </div>
                    <div class="mb-3" id="selectedServicesArea" style="display:none;">
                        <label class="form-label">Dịch vụ đã chọn</label>
                        <div id="selectedServicesList" class="border rounded p-2 bg-light" style="max-height:150px;overflow-y:auto;"></div>
                        <div class="d-flex justify-content-between mt-2">
                            <span class="small text-muted">Tổng: <strong id="selectedTotalPrice">0đ</strong> | <span id="selectedTotalDuration">0</span> phút</span>
                        </div>
                        <input type="hidden" id="serviceIdsInput" value="">
                    </div>
                    <div class="mb-3"><label class="form-label">Nhân viên</label><select class="form-select" id="staffId" name="staff_id" disabled><option value="">-- Chọn dịch vụ trước --</option></select></div>
                    <div class="mb-3"><label class="form-label">Ngày hẹn</label><input type="date" class="form-control" id="appointmentDatePicker" name="appointment_date" required></div>
                    <div class="mb-3">
                        <label class="form-label">Khung giờ</label>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <input type="time" class="form-control" id="appointmentStartTime" step="1800" required style="max-width: 9rem;">
                            <span class="text-muted small">đến</span>
                            <input type="text" class="form-control bg-light" id="appointmentEndTime" placeholder="Tự động" readonly style="max-width: 9rem;">
                        </div>
                        <small class="text-muted d-block mt-2" id="appointmentDurationHint">Thời lượng dịch vụ: 0 phút</small>
                    </div>
                    <div class="mb-0"><label class="form-label">Note</label><textarea class="form-control" id="appointmentNote" name="note" rows="3"></textarea></div>
                    <input type="hidden" name="appointment_time" id="appointmentTimeInput"><input type="hidden" name="duration" id="appointmentDurationInput">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary" id="saveAppointmentBtn">Lưu lịch hẹn</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="upcomingDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Chi tiết cuộc hẹn</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form id="upcomingDetailForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" id="upcomingAppointmentId" value="">
                <div class="modal-body">
                    <div id="upcomingDetailError" class="alert alert-danger d-none mb-3"></div>
                    <div class="mb-2"><strong>Tên KH:</strong> <span id="upcomingClientName">-</span></div>
                    <div class="mb-3"><strong>SĐT:</strong> <span id="upcomingClientPhone">-</span></div>

                    <!-- Payment info section -->
                    <div class="payment-info-section mb-3 p-3 rounded" style="background: #f8f9fb; border: 1px solid #e9ecef;">
                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                            <strong>Thông tin thanh toán</strong>
                            <div class="d-flex gap-2">
                                <span id="upcomingWorkStatusBadge" class="badge bg-secondary">Chưa làm</span>
                                <span id="upcomingPaymentBadge" class="badge">Chưa thanh toán</span>
                            </div>
                        </div>
                        <div class="mb-2"><strong>Tổng tiền:</strong> <span id="upcomingTotalAmount">0</span> VND</div>
                        <div class="mb-2"><strong>Đã thanh toán:</strong> <span id="upcomingPaidAmount">0</span> VND</div>
                        <div class="mb-2"><strong>Còn lại:</strong> <span id="upcomingRemainingAmount">0</span> VND</div>
                        <div id="upcomingPaymentMethodRow" class="mb-0" style="display:none;"><strong>Phương thức:</strong> <span id="upcomingPaymentMethodText">-</span></div>
                    </div>

                    <div class="mb-3" id="detailServiceArea">
                        <label class="form-label">Dịch vụ</label>
                        <div id="detailSelectedServicesList" class="border rounded p-2 mb-2" style="max-height:140px;overflow-y:auto;background:#f8f9fb;"></div>
                        <div class="d-flex align-items-center gap-2">
                            <select class="form-select form-select-sm" id="detailAddServiceSelect" style="max-width:200px;">
                                <option value="">+ Thêm dịch vụ</option>
                                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($service->id); ?>" data-price="<?php echo e($service->price); ?>" data-duration="<?php echo e($service->duration); ?>"><?php echo e($service->name); ?> - <?php echo e(number_format($service->price, 0, ',', '.')); ?>đ</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="small text-muted">Tổng: <strong id="detailTotalPrice">0đ</strong> | <span id="detailTotalDuration">0</span> phút</span>
                        </div>
                        <input type="hidden" id="detailServiceIdsInput" value="">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nhân viên</label>
                        <div id="detailSelectedStaffsList" class="border rounded p-2 mb-2" style="max-height:120px;overflow-y:auto;background:#f8f9fb;"></div>
                        <div class="d-flex align-items-center gap-2">
                            <select class="form-select form-select-sm" id="detailAddStaffSelect" style="max-width:220px;">
                                <option value="">+ Thêm nhân viên</option>
                            </select>
                        </div>
                        <input type="hidden" id="detailStaffIdsInput" value="">
                    </div>
                    <div class="mb-3"><label class="form-label">Ngày</label><input type="date" class="form-control" id="upcomingAppointmentDate" name="appointment_date" required></div>
                    <div class="mb-3">
                        <label class="form-label">Khung giờ</label>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <input type="time" class="form-control" id="upcomingStartTime" step="60" required style="max-width: 9rem;">
                            <span class="text-muted small">đến</span>
                            <input type="text" class="form-control bg-light" id="upcomingEndTime" placeholder="Tự động" readonly style="max-width: 9rem;">
                        </div>
                        <small class="text-muted d-block mt-2" id="upcomingDurationHint">Thời lượng dịch vụ: 0 phút</small>
                    </div>
                    <div class="mb-3 p-3 rounded border bg-light">
                        <label class="form-label fw-semibold mb-2">Chỉnh sửa thanh toán</label>
                        <div class="mb-2">
                            <label class="form-label small mb-1">Trạng thái</label>
                            <select class="form-select form-select-sm" id="upcomingPaymentStatus" name="payment_status">
                            <option value="unpaid">Chưa thanh toán</option>
                            <option value="partial">Thanh toán một phần</option>
                            <option value="paid">Đã thanh toán</option>
                        </select>
                    </div>
                        <div class="mb-2" id="upcomingPaidAmountEditRow">
                            <label class="form-label small mb-1">Số tiền đã thu (VND)</label>
                            <input type="number" class="form-control form-control-sm" id="upcomingPaidAmountInput" name="paid_amount" min="0" step="1000" value="0">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small mb-1">Phương thức</label>
                            <select class="form-select form-select-sm" id="upcomingPaymentMethod" name="payment_method">
                                <option value="">— Không chọn —</option>
                            <option value="cash">Tiền mặt</option>
                            <option value="vietqr">VietQR</option>
                        </select>
                    </div>
                    </div>
                    <div class="mb-0"><label class="form-label">Note</label><textarea class="form-control" id="upcomingNote" name="note" rows="3"></textarea></div>
                    <input type="hidden" id="upcomingDetailTotalRaw" value="0">
                    <input type="hidden" name="appointment_time" id="upcomingAppointmentTimeInput"><input type="hidden" name="duration" id="upcomingDurationInput">
                </div>
                <div class="modal-footer flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-danger me-auto" id="deleteUpcomingDetailBtn">Xoá</button>
                    <a id="viewDetailBtn" href="#" class="btn btn-info" target="_blank">
                        <i class="bi bi-eye me-1"></i> Xem chi tiết
                    </a>
                    <a id="payAppointmentBtn" href="#" class="btn btn-success">
                        <i class="bi bi-credit-card me-1"></i> Thanh toán
                    </a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary" id="saveUpcomingDetailBtn">Thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.schedule-ui-wrapper { background: #f8f9fb; border-radius: 18px; padding: 1rem; }
.schedule-sidebar, .schedule-main { background: #fff; border: 1px solid #e6e8ec; border-radius: 16px; box-shadow: 0 10px 30px rgba(28,39,63,.05); padding: 1rem; }
.mini-calendar-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: .75rem; }
.mini-calendar-header h6 { font-size: .98rem; font-weight: 600; }
.mini-weekdays, .mini-days-grid { display: grid; grid-template-columns: repeat(7, minmax(0,1fr)); gap: .35rem; }
.mini-weekdays span { text-align: center; font-size: .72rem; color: #8c94a8; font-weight: 600; }
.mini-day { border: 0; background: transparent; border-radius: 8px; font-size: .83rem; color: #3a4358; height: 30px; transition: background-color .2s, transform .2s; }
.mini-day:hover:not(:disabled) { background: #eef2ff; transform: translateY(-1px); }
.mini-day.is-selected { background: #6366f1; color: #fff; box-shadow: 0 8px 16px rgba(99,102,241,.25); }
.mini-day.is-today { border: 1.5px solid #6366f1; font-weight: 700; }
.mini-day.is-today.is-selected { border-color: #fff; }
.mini-day.is-muted { opacity: 0; pointer-events: none; }
.section-title { font-size: .9rem; font-weight: 700; margin-bottom: .8rem; color: #2f3952; }
.staff-list { display: grid; gap: .6rem; }
.upcoming-appointments-card { background: #fff; border: 1px solid #e6e8ec; border-radius: 14px; padding: .85rem; }
.upcoming-list { display: grid; gap: .55rem; }
.upcoming-item { width: 100%; border: 1px solid #eceff5; border-radius: 10px; background: #fbfcff; padding: .6rem .65rem; text-align: left; display: grid; gap: 2px; }
.upcoming-item:hover { background: #f4f6ff; }
.upcoming-title { font-size: .86rem; font-weight: 700; color: #2f3952; }
.upcoming-day-tag { display: inline-flex; width: fit-content; padding: .12rem .45rem; border-radius: 999px; background: #eef2ff; color: #4a4fd9; font-size: .68rem; font-weight: 700; margin-bottom: .15rem; }
.upcoming-meta { font-size: .78rem; color: #6b7387; }
.staff-item { display: flex; align-items: center; gap: .65rem; padding: .45rem .5rem; border-radius: 10px; border: 1px solid #eceff5; transition: background-color .2s; }
.staff-item:hover { background: #f8f9ff; }
.staff-avatar { width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: #e7ebff; color: #4348b8; font-weight: 700; font-size: .82rem; flex: 0 0 34px; }
.staff-name { font-size: .88rem; color: #3c455d; }
.schedule-header { display: flex; justify-content: space-between; align-items: center; gap: .8rem; flex-wrap: wrap; margin-bottom: 1rem; }
.schedule-grid-wrapper { overflow-x: auto; }
.week-view-wrapper { margin-top: .25rem; }
.week-grid { display: grid; grid-template-columns: repeat(7, minmax(0,1fr)); gap: .75rem; }
.week-day-column { border: 1px solid #e6e8ec; border-radius: 12px; background: #fff; min-height: 200px; padding: .65rem; display: grid; grid-template-rows: auto 1fr; gap: .55rem; }
.week-day-column.is-today { border-color: #6366f1; box-shadow: 0 8px 18px rgba(99,102,241,.16); }
.week-day-header { border-bottom: 1px solid #edf0f5; padding-bottom: .4rem; }
.week-day-title { display: block; font-size: .78rem; color: #79819a; font-weight: 600; }
.week-day-date { display: block; font-size: .86rem; color: #2f3952; font-weight: 700; }
.week-day-list { display: grid; gap: .45rem; align-content: start; }
.week-appointment-item { border: 1px solid #e8ebf2; border-radius: 10px; background: #f9faff; padding: .45rem .5rem; cursor: pointer; }
.week-appointment-item h6 { margin: 0; font-size: .74rem; color: #2f3952; font-weight: 700; }
.week-appointment-item p { margin: .15rem 0 0; font-size: .71rem; color: #66708a; }
.week-empty { font-size: .74rem; color: #98a0b5; }
.schedule-grid { min-width: max-content; display: grid; border-top: 1px solid #e6e8ec; border-left: 1px solid #e6e8ec; }
.time-column-header, .staff-column-header, .time-label, .slot-cell { border-right: 1px solid #e6e8ec; border-bottom: 1px solid #e6e8ec; min-height: 70px; padding: .55rem; }
.staff-column-header { display: flex; align-items: center; gap: .5rem; font-size: .86rem; font-weight: 600; color: #2f3952; background: #fbfcff; }
.time-label { font-size: .78rem; color: #8a92a5; font-weight: 600; display: flex; align-items: flex-start; }
.time-label.is-now { color: #4a4fd9; background: #f1f2ff; }
.slot-cell { position: relative; background: #fff; }
.slot-cell.is-now-row { background: #f9faff; }
.appointment-card { border-radius: 12px; padding: .55rem .65rem; box-shadow: 0 8px 16px rgba(26,32,51,.08); transition: transform .22s, box-shadow .22s; cursor: pointer; border: 1px solid transparent; }
.appointment-card:hover { transform: translateY(-2px); box-shadow: 0 14px 24px rgba(26,32,51,.12); }
.appointment-card h6 { margin: 0; font-size: .82rem; font-weight: 700; color: #2b3550; }
.appointment-card p { margin: .15rem 0 0; font-size: .74rem; color: #5c6682; }
.appointment-card--unpaid { background: #fee2e2; border-color: #fecaca; }
.appointment-card--unpaid h6 { color: #7f1d1d; }
.appointment-card--unpaid p { color: #991b1b; }
.appointment-card--paid { background: #dcfce7; border-color: #bbf7d0; }
.appointment-card--paid h6 { color: #14532d; }
.appointment-card--paid p { color: #166534; }
.appointment-card--in-progress { background: #fef9c3; border-color: #fde047; }
.appointment-card--in-progress h6 { color: #713f12; }
.appointment-card--in-progress p { color: #854d0e; }
.appointment-card--completed { background: #dcfce7; border-color: #bbf7d0; }
.appointment-card--completed h6 { color: #14532d; }
.appointment-card--completed p { color: #166534; }
.week-appointment-item--unpaid { background: #fee2e2 !important; border-color: #fecaca !important; }
.week-appointment-item--paid { background: #dcfce7 !important; border-color: #bbf7d0 !important; }
.week-appointment-item--in-progress { background: #fef9c3 !important; border-color: #fde047 !important; }
.week-appointment-item--completed { background: #dcfce7 !important; border-color: #bbf7d0 !important; }
.appointment-card--unassigned { background: #fef9c3; border-color: #fde047; }
.appointment-card--unassigned h6 { color: #713f12; }
.appointment-card--unassigned p { color: #854d0e; }
.week-appointment-item--unassigned { background: #fef9c3 !important; border-color: #fde047 !important; }
.week-appointment-item--unassigned h6 { color: #713f12 !important; }
.appointment-time-range { display: grid; grid-template-columns: 1fr auto 1fr; gap: 8px; align-items: center; }
.time-separator { font-size: .85rem; color: #6c757d; font-weight: 600; }
</style>

<?php $__env->startPush('scripts'); ?>
<script>
const staffLookup = <?php echo json_encode($appointmentStaffOptions, 15, 512) ?>;
const workShiftLookup = <?php echo json_encode($workShiftOptions, 15, 512) ?>;
const serviceDurationLookup = <?php echo json_encode($services->pluck('duration', 'id'), 512) ?>;
const calendarAppointments = <?php echo json_encode($calendarAppointments, 15, 512) ?>;
const allServicesJs = <?php echo json_encode($allServicesJs, 15, 512) ?>;

    document.addEventListener('DOMContentLoaded', function () {
        const currentDateLabel = document.getElementById('currentDateLabel');
        const prevDayBtn = document.getElementById('prevDayBtn');
        const nextDayBtn = document.getElementById('nextDayBtn');
        const miniMonthLabel = document.getElementById('miniMonthLabel');
        const miniDaysGrid = document.getElementById('miniDaysGrid');
        const scheduleGrid = document.getElementById('scheduleGrid');
        const dayViewBtn = document.getElementById('dayViewBtn');
        const weekViewBtn = document.getElementById('weekViewBtn');
        const dayViewWrapper = document.getElementById('dayViewWrapper');
        const weekViewWrapper = document.getElementById('weekViewWrapper');
        const weekGrid = document.getElementById('weekGrid');
        const scheduleSearchInput = document.getElementById('scheduleSearchInput');
        const toggles = document.querySelectorAll('.schedule-staff-toggle');
        const openAddAppointmentBtn = document.getElementById('openAddAppointmentBtn');
        const addAppointmentForm = document.getElementById('addAppointmentForm');
        const addAppointmentError = document.getElementById('addAppointmentError');
        const saveAppointmentBtn = document.getElementById('saveAppointmentBtn');
        const serviceIdInput = document.getElementById('serviceId');
        const staffIdInput = document.getElementById('staffId');
        const appointmentStartTime = document.getElementById('appointmentStartTime');
        const appointmentEndTime = document.getElementById('appointmentEndTime');
        const appointmentDurationHint = document.getElementById('appointmentDurationHint');
        const appointmentDatePicker = document.getElementById('appointmentDatePicker');
        const appointmentTimeInput = document.getElementById('appointmentTimeInput');
        const appointmentDurationInput = document.getElementById('appointmentDurationInput');
        const refreshUpcomingBtn = document.getElementById('refreshUpcomingBtn');
        const upcomingItems = document.querySelectorAll('.upcoming-item');
        const upcomingDetailForm = document.getElementById('upcomingDetailForm');
        const upcomingDetailError = document.getElementById('upcomingDetailError');
        const upcomingAppointmentId = document.getElementById('upcomingAppointmentId');
        const upcomingClientName = document.getElementById('upcomingClientName');
        const upcomingClientPhone = document.getElementById('upcomingClientPhone');
        const upcomingStaffId = document.getElementById('upcomingStaffId');
        const upcomingAppointmentDate = document.getElementById('upcomingAppointmentDate');
        const upcomingStartTime = document.getElementById('upcomingStartTime');
        const upcomingEndTime = document.getElementById('upcomingEndTime');
        const upcomingDurationHint = document.getElementById('upcomingDurationHint');
        const upcomingPaymentStatus = document.getElementById('upcomingPaymentStatus');
    const upcomingPaidAmountInput = document.getElementById('upcomingPaidAmountInput');
        const upcomingPaymentMethod = document.getElementById('upcomingPaymentMethod');
    const upcomingPaidAmountEditRow = document.getElementById('upcomingPaidAmountEditRow');
    const upcomingDetailTotalRaw = document.getElementById('upcomingDetailTotalRaw');
        const upcomingNote = document.getElementById('upcomingNote');
        const upcomingAppointmentTimeInput = document.getElementById('upcomingAppointmentTimeInput');
        const upcomingDurationInput = document.getElementById('upcomingDurationInput');
        const saveUpcomingDetailBtn = document.getElementById('saveUpcomingDetailBtn');
        const deleteUpcomingDetailBtn = document.getElementById('deleteUpcomingDetailBtn');
    document.getElementById('payAppointmentBtn')?.addEventListener('click', function (ev) {
        if (this.classList.contains('disabled')) ev.preventDefault();
    });

        let currentViewMode = 'week';
        let searchTerm = '';
        let selectedDate = new Date();
        let miniCalendarMonth = selectedDate.getMonth();
        let miniCalendarYear = selectedDate.getFullYear();
    let addAppointmentModal = null;
    let upcomingDetailModal = null;

    function toDateInputValue(date) { const y = date.getFullYear(); const m = String(date.getMonth() + 1).padStart(2, '0'); const d = String(date.getDate()).padStart(2, '0'); return `${y}-${m}-${d}`; }
    function formatDateHeader(date) { return date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }); }
    function startOfWeek(date) { const d = new Date(date); const day = d.getDay(); const diff = day === 0 ? -6 : 1 - day; d.setDate(d.getDate() + diff); d.setHours(0,0,0,0); return d; }
    function formatWeekHeader(date) { const s = startOfWeek(date); const e = new Date(s); e.setDate(s.getDate() + 6); return startOfWeek(date).toLocaleDateString('en-US', { month: 'short', day: '2-digit' }) + ' - ' + e.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }); }
    function updateDateHeader() { if (currentDateLabel) currentDateLabel.textContent = currentViewMode === 'week' ? formatWeekHeader(selectedDate) : formatDateHeader(selectedDate); }
    function normalizeText(v) { return String(v || '').toLowerCase().trim(); }
    function appointmentMatchesSearch(a) { if (!searchTerm) return true; return [a.client_name, a.client_phone, a.service_name, a.staff_name].map(normalizeText).join(' ').includes(searchTerm); }
    function parseTimeToMinutes(v) { if (!v || !v.includes(':')) return null; const [h,m] = v.split(':').map(Number); return Number.isNaN(h) || Number.isNaN(m) ? null : h*60+m; }
    function normAppointmentDetail(raw) {
        const pick = (...keys) => { for (const k of keys) { const v = raw[k]; if (v !== undefined && v !== null && v !== '') return v; } return ''; };
        const pickNum = (...keys) => { const v = pick(...keys); const n = parseFloat(v); return Number.isFinite(n) ? n : 0; };
        const serviceIdsRaw = pick('service_ids', 'serviceIds');
        let serviceIds;
        if (Array.isArray(serviceIdsRaw)) {
            serviceIds = serviceIdsRaw.map(s => parseInt(s, 10)).filter(n => !isNaN(n));
        } else if (serviceIdsRaw) {
            serviceIds = serviceIdsRaw.toString().split(',').map(s => parseInt(s.trim(), 10)).filter(n => !isNaN(n));
        } else {
            const fallback = parseInt(pick('service_id', 'serviceId'), 10);
            serviceIds = isNaN(fallback) ? [] : [fallback];
        }
        const staffIdsRaw = pick('staff_ids', 'staffIds');
        let staffIds;
        if (Array.isArray(staffIdsRaw)) {
            staffIds = staffIdsRaw.map(s => parseInt(s, 10)).filter(n => !isNaN(n));
        } else if (staffIdsRaw) {
            staffIds = staffIdsRaw.toString().split(',').map(s => parseInt(s.trim(), 10)).filter(n => !isNaN(n));
        } else {
            const fallback = parseInt(pick('staff_id', 'staffId'), 10);
            staffIds = isNaN(fallback) ? [] : [fallback];
        }
        return {
            id: pick('id', 'appointmentId'),
            client_name: pick('client_name', 'clientName'),
            client_phone: pick('client_phone', 'clientPhone'),
            service_id: serviceIds[0] || 0,
            service_ids: serviceIds,
            service_name: pick('service_name', 'serviceName'),
            service_names: pick('service_names', 'serviceNames'),
            staff_id: staffIds[0] || '',
            staff_ids: staffIds,
            staff_name: pick('staff_name', 'staffName'),
            appointment_date: pick('appointment_date', 'appointmentDate'),
            start_time: pick('start_time', 'startTime'),
            end_time: pick('end_time', 'endTime'),
            note: pick('note'),
            work_status: pick('work_status', 'workStatus') || 'not_started',
            payment_status: pick('payment_status', 'paymentStatus') || 'unpaid',
            amount: pickNum('amount'),
            paid_amount: pickNum('paid_amount', 'paidAmount'),
            service_price: pickNum('service_price', 'servicePrice'),
            payment_method: pick('payment_method', 'paymentMethod'),
            payment_badge_class: pick('payment_badge_class', 'paymentBadgeClass') || 'bg-danger',
            payment_badge_text: pick('payment_badge_text', 'paymentBadgeText') || 'Chưa thanh toán',
        };
    }

    // Multi-service helpers for Add modal
    const addSelectedServices = new Set();
    function renderAddServices() {
        const area = document.getElementById('selectedServicesArea');
        const list = document.getElementById('selectedServicesList');
        const priceEl = document.getElementById('selectedTotalPrice');
        const durEl = document.getElementById('selectedTotalDuration');
        const inputEl = document.getElementById('serviceIdsInput');
        if (!area || !list) return;
        if (addSelectedServices.size === 0) {
            area.style.display = 'none';
            inputEl.value = '';
            fillStaffForServiceIds([], staffIdInput);
            return;
        }
        area.style.display = '';
        let totalPrice = 0, totalDur = 0;
        list.innerHTML = '';
        addSelectedServices.forEach(sid => {
            const svc = allServicesJs.find(s => s.id === parseInt(sid));
            if (!svc) return;
            totalPrice += svc.price;
            totalDur += svc.duration;
            const item = document.createElement('div');
            item.className = 'd-flex justify-content-between align-items-center mb-1';
            item.innerHTML = '<span class="small">' + svc.name + ' <span class="text-muted">(' + new Intl.NumberFormat('vi-VN').format(svc.price) + 'đ)</span></span><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1" onclick="removeAddService(' + svc.id + ')">×</button>';
            list.appendChild(item);
        });
        if (priceEl) priceEl.textContent = new Intl.NumberFormat('vi-VN').format(totalPrice) + 'đ';
        if (durEl) durEl.textContent = totalDur;
        if (inputEl) inputEl.value = Array.from(addSelectedServices).join(',');
        let totalDurAdd = 0;
        addSelectedServices.forEach(sid => {
            const svc = allServicesJs.find(s => s.id === parseInt(sid, 10));
            if (svc) totalDurAdd += svc.duration;
        });
        if (totalDurAdd && appointmentStartTime?.value) {
            const sm = parseTimeToMinutes(appointmentStartTime.value);
            if (sm !== null) {
                const hDurInp = document.getElementById('appointmentDurationInput');
                const hTimeInp = document.getElementById('appointmentTimeInput');
                if (hDurInp) hDurInp.value = String(totalDurAdd);
                if (hTimeInp) hTimeInp.value = appointmentStartTime.value;
                appointmentEndTime.value = formatMinutesToTimeLabel(Math.min(sm + totalDurAdd, 23 * 60 + 59));
                if (appointmentDurationHint) appointmentDurationHint.textContent = 'Thời lượng: ' + totalDurAdd + ' phút';
            }
        }
        fillStaffForServiceIds(Array.from(addSelectedServices), staffIdInput);
    }
    window.removeAddService = function(sid) { addSelectedServices.delete(String(sid)); renderAddServices(); };
    function onServiceSelectChange() {
        const sel = document.getElementById('serviceId');
        if (!sel || !sel.value) return;
        addSelectedServices.add(sel.value);
        renderAddServices();
        fillStaffForServiceIds(Array.from(addSelectedServices), staffIdInput);
    }

    // Multi-staff helpers for Detail modal
    const detailSelectedStaffs = new Set();
    function renderDetailStaffs() {
        const list = document.getElementById('detailSelectedStaffsList');
        const inputEl = document.getElementById('detailStaffIdsInput');
        const addSel = document.getElementById('detailAddStaffSelect');
        if (!list) return;
        list.innerHTML = '';
        if (detailSelectedStaffs.size === 0) {
            list.innerHTML = '<div class="small text-muted">Chưa phân công nhân viên</div>';
            if (inputEl) inputEl.value = '';
            return;
        }
        detailSelectedStaffs.forEach(sid => {
            const m = staffLookup.find(s => String(s.id) === String(sid));
            if (!m) return;
            const item = document.createElement('div');
            item.className = 'd-flex justify-content-between align-items-center mb-1';
            item.innerHTML = `<span class="small"><span class="badge bg-secondary me-1">${m.avatar || '?'}</span>${m.name}</span><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1" onclick="removeDetailStaff(${m.id})">×</button>`;
            list.appendChild(item);
        });
        if (inputEl) inputEl.value = Array.from(detailSelectedStaffs).join(',');
        if (addSel) addSel.value = '';
    }
    window.removeDetailStaff = function(sid) { detailSelectedStaffs.delete(String(sid)); renderDetailStaffs(); };
    document.getElementById('detailAddStaffSelect')?.addEventListener('change', function() {
        if (!this.value) return;
        detailSelectedStaffs.add(this.value);
        renderDetailStaffs();
        this.value = '';
    });

    // Multi-service helpers for Detail modal
    const detailSelectedServices = new Set();
    function renderDetailServices() {
        const list = document.getElementById('detailSelectedServicesList');
        const priceEl = document.getElementById('detailTotalPrice');
        const durEl = document.getElementById('detailTotalDuration');
        const inputEl = document.getElementById('detailServiceIdsInput');
        if (!list) return;
        let totalPrice = 0, totalDur = 0;
        list.innerHTML = '';
        if (detailSelectedServices.size === 0) {
            list.innerHTML = '<div class="small text-muted">Chưa chọn dịch vụ</div>';
            if (inputEl) inputEl.value = '';
            if (priceEl) priceEl.textContent = '0đ';
            if (durEl) durEl.textContent = '0';
            return;
        }
        detailSelectedServices.forEach(sid => {
            const svc = allServicesJs.find(s => s.id === parseInt(sid));
            if (!svc) return;
            totalPrice += svc.price;
            totalDur += svc.duration;
            const item = document.createElement('div');
            item.className = 'd-flex justify-content-between align-items-center mb-1';
            item.innerHTML = '<span class="small">' + svc.name + ' <span class="text-muted">(' + new Intl.NumberFormat('vi-VN').format(svc.price) + 'đ, ' + svc.duration + 'p)</span></span><button type="button" class="btn btn-sm btn-outline-danger py-0 px-1" onclick="removeDetailService(' + svc.id + ')">×</button>';
            list.appendChild(item);
        });
        if (priceEl) priceEl.textContent = new Intl.NumberFormat('vi-VN').format(totalPrice) + 'đ';
        if (durEl) durEl.textContent = totalDur;
        if (inputEl) inputEl.value = Array.from(detailSelectedServices).join(',');
    }
    window.removeDetailService = function(sid) { detailSelectedServices.delete(String(sid)); renderDetailServices(); syncDetailEndFromTime(); };
    function syncDetailEndFromTime() {
        let totalDur = 0;
        if (detailSelectedServices.size > 0) {
            detailSelectedServices.forEach(sid => {
                const svc = allServicesJs.find(s => s.id === parseInt(sid));
                if (svc) totalDur += svc.duration;
            });
        }
        if (upcomingDurationInput) upcomingDurationInput.value = String(totalDur);
        if (upcomingDurationHint) upcomingDurationHint.textContent = 'Thời lượng: ' + totalDur + ' phút';
        const sm = parseTimeToMinutes(upcomingStartTime?.value);
        if (sm !== null) {
            upcomingEndTime.value = formatMinutesToTimeLabel(Math.min(sm + totalDur, 23 * 60 + 59));
            if (upcomingAppointmentTimeInput) upcomingAppointmentTimeInput.value = upcomingStartTime.value;
        }
    }
    function syncPaymentEditUi() {
        if (!upcomingPaymentStatus || !upcomingPaidAmountInput || !upcomingPaidAmountEditRow || !upcomingDetailTotalRaw) return;
        const ps = upcomingPaymentStatus.value;
        const total = Math.max(parseFloat(upcomingDetailTotalRaw.value) || 0, 0);
        if (ps === 'unpaid') {
            upcomingPaidAmountEditRow.style.display = 'none';
            upcomingPaidAmountInput.readOnly = false;
            upcomingPaidAmountInput.value = '0';
        } else if (ps === 'paid') {
            upcomingPaidAmountEditRow.style.display = '';
            upcomingPaidAmountInput.readOnly = true;
            upcomingPaidAmountInput.value = String(Math.round(total));
        } else {
            upcomingPaidAmountEditRow.style.display = '';
            upcomingPaidAmountInput.readOnly = false;
        }
    }
    function formatMinutesToTimeLabel(m) { return String(Math.floor(m/60)).padStart(2,'0') + ':' + String(m%60).padStart(2,'0'); }
    function populateTimeOptions(el) { if (!el) return; el.innerHTML = '<option value="">Bắt đầu</option>'; for (let m=7*60; m<=21*60; m+=30) { const o=document.createElement('option'); o.value=formatMinutesToTimeLabel(m); o.textContent=formatMinutesToTimeLabel(m); el.appendChild(o); } }
    function syncDuration(el, endEl, durInp, hint, timeInp) {
        if (!el || !endEl) return false;
        const sv=el.value; const ev=endEl.value;
        if (!sv || !ev) { if (durInp) durInp.value=''; if (hint) hint.textContent='Thời lượng: 0 phút'; return false; }
        const sm=parseTimeToMinutes(sv); const em=parseTimeToMinutes(ev);
        if (sm===null||em===null||em<=sm) return false;
        const d=em-sm; if (durInp) durInp.value=String(d); if (hint) hint.textContent='Thời lượng: '+d+' phút'; if (timeInp) timeInp.value=sv; return true;
    }
    function fillStaffForServiceIds(serviceIds, sel, selId) {
        if (!sel) return;
        const ids = Array.isArray(serviceIds) ? serviceIds.map(s => parseInt(s, 10)).filter(n => !isNaN(n) && n > 0) : [];
        sel.innerHTML = '';
        if (ids.length === 0) {
            sel.disabled = true;
            sel.innerHTML = '<option value="">-- Chọn dịch vụ trước --</option>';
            return;
        }
        const matched = staffLookup.filter(m => ids.every(sid => m.service_ids.includes(sid)));
        sel.disabled = false;
        sel.innerHTML = '<option value="">-- Bất kỳ (chờ phân công) --</option>';
        if (matched.length === 0) {
            const o = document.createElement('option');
            o.value = '';
            o.disabled = true;
            o.textContent = 'Không có NV đủ tất cả dịch vụ đã chọn';
            sel.appendChild(o);
        }
        matched.forEach(m => {
            const o = document.createElement('option');
            o.value = m.id;
            o.textContent = m.name;
            const sid = String(selId ?? '');
            if (sid && sid !== '0' && String(m.id) === String(selId)) o.selected = true;
            sel.appendChild(o);
        });
        const unassigned = !selId || selId === '' || selId === '0' || selId === 0;
        if (unassigned && sel.querySelector('option[value=""]')) sel.value = '';
    }
    function updateVisibleColumns() {
        if (!scheduleGrid || toggles.length===0) return;
        const vis=[]; toggles.forEach(t => { if(t.checked) vis.push(t.dataset.staffCol); });
        document.querySelectorAll('.schedule-staff-col').forEach(c => { c.style.display = vis.includes(c.dataset.staffCol) ? '' : 'none'; });
        scheduleGrid.style.gridTemplateColumns = '88px repeat(' + Math.max(vis.length,1) + ', minmax(150px,1fr))';
    }
        function renderMiniCalendar() {
        if (!miniDaysGrid || !miniMonthLabel) return;
        miniMonthLabel.textContent = new Date(miniCalendarYear, miniCalendarMonth, 1).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        miniDaysGrid.innerHTML='';
        const today=new Date();
        for (let i=0; i<new Date(miniCalendarYear,miniCalendarMonth,1).getDay(); i++) { const b=document.createElement('button'); b.type='button'; b.className='mini-day is-muted'; b.disabled=true; miniDaysGrid.appendChild(b); }
        for (let d=1; d<=new Date(miniCalendarYear,miniCalendarMonth+1,0).getDate(); d++) {
            const b=document.createElement('button'); b.type='button'; b.className='mini-day';
            b.textContent=d;
            const isSel = d===selectedDate.getDate() && miniCalendarMonth===selectedDate.getMonth() && miniCalendarYear===selectedDate.getFullYear();
            const isToday = d===today.getDate() && miniCalendarMonth===today.getMonth() && miniCalendarYear===today.getFullYear();
            if (isSel) b.classList.add('is-selected'); if (isToday) b.classList.add('is-today');
            b.addEventListener('click', () => { selectedDate=new Date(miniCalendarYear,miniCalendarMonth,d); renderMiniCalendar(); renderCalendarByMode(); });
            miniDaysGrid.appendChild(b);
        }
    }
    function highlightNow() {
        document.querySelectorAll('.time-label').forEach(l => l.classList.remove('is-now'));
        document.querySelectorAll('.slot-cell').forEach(c => c.classList.remove('is-now-row'));
        if (selectedDate.toDateString() !== new Date().toDateString()) return;
        const h=new Date().getHours();
        if (h<9||h>17) return;
        const r=document.querySelector('.time-label[data-time-row="'+(h-9)+'"]');
        if (r) r.classList.add('is-now');
        document.querySelectorAll('.slot-cell[data-time-row="'+(h-9)+'"]').forEach(c => c.classList.add('is-now-row'));
    }
        function renderScheduleAppointments() {
        document.querySelectorAll('.slot-cell').forEach(c => c.innerHTML='');
        const dv=toDateInputValue(selectedDate);
        calendarAppointments.filter(a => a.appointment_date===dv).forEach(a => {
            const h=Number(String(a.start_time||'00:00').split(':')[0]);
            if (Number.isNaN(h)) return;
            const row=h-9; if (row<0||row>8) return;
            const cell=document.querySelector('.slot-cell[data-staff-id="'+a.staff_id+'"][data-time-row="'+row+'"]');
            if (!cell) return;
            const card=document.createElement('article');
            const paySt = a.payment_status || 'unpaid';
            const ws = a.work_status || 'not_started';
            const unassigned = a.needs_assignment;
            let cardClass = 'appointment-card ';
            if (ws === 'completed') cardClass += 'appointment-card--completed';
            else if (ws === 'in_progress') cardClass += 'appointment-card--in-progress';
            else if (unassigned) cardClass += 'appointment-card--unassigned';
            else if (paySt === 'paid') cardClass += 'appointment-card--paid';
            else cardClass += 'appointment-card--unpaid';
            card.className = cardClass;
            const wsLabel = ws === 'completed' ? 'Đã xong' : ws === 'in_progress' ? 'Đang làm' : 'Chưa làm';
            const wsBadgeClass = ws === 'completed' ? 'bg-success' : ws === 'in_progress' ? 'bg-warning text-dark' : 'bg-secondary';
            card.innerHTML='<h6>'+a.client_name+'</h6><p>'+a.start_time+' · '+a.service_name+'</p><span class="badge '+wsBadgeClass+'" style="font-size:.65rem;margin-top:.2rem;">'+wsLabel+'</span>';
            card.addEventListener('click', () => openDetail(card, a));
            cell.appendChild(card);
        });
    }
        function renderWeekAppointments() {
        if (!weekGrid) return; weekGrid.innerHTML='';
        const ws=startOfWeek(selectedDate); const tv=toDateInputValue(new Date());
        for (let i=0; i<7; i++) {
            const dd=new Date(ws); dd.setDate(ws.getDate()+i);
            const dv=toDateInputValue(dd);
            const col=document.createElement('div');
            col.className='week-day-column'+(dv===tv?' is-today':'');
            const hdr=document.createElement('div'); hdr.className='week-day-header';
            hdr.innerHTML='<span class="week-day-title">'+dd.toLocaleDateString('en-US',{weekday:'short'})+'</span><span class="week-day-date">'+dd.toLocaleDateString('en-US',{month:'2-digit',day:'2-digit'})+'</span>';
            const lst=document.createElement('div'); lst.className='week-day-list';
            const appts=calendarAppointments.filter(a=>a.appointment_date===dv).sort((a,b)=>(a.start_time||'00:00').localeCompare(b.start_time||'00:00'));
            if (appts.length===0) { const e=document.createElement('div'); e.className='week-empty'; e.textContent='No appointments'; lst.appendChild(e); }
            else appts.forEach(a => { const c=document.createElement('article'); const paySt=a.payment_status||'unpaid'; const ws=a.work_status||'not_started'; const un=a.needs_assignment; let wc='week-appointment-item '; if(ws==='completed') wc+='week-appointment-item--completed'; else if(ws==='in_progress') wc+='week-appointment-item--in-progress'; else if(un) wc+='week-appointment-item--unassigned'; else if(paySt==='paid') wc+='week-appointment-item--paid'; else wc+='week-appointment-item--unpaid'; const wsLabel=ws==='completed'?'Đã xong':ws==='in_progress'?'Đang làm':'Chưa làm'; const wsBadgeClass=ws==='completed'?'bg-success':ws==='in_progress'?'bg-warning text-dark':'bg-secondary'; c.className=wc; c.innerHTML='<h6>'+a.client_name+'</h6><p>'+a.start_time+' · '+a.service_name+'</p><span class="badge '+wsBadgeClass+'" style="font-size:.65rem;margin-top:.2rem;">'+wsLabel+'</span>'; c.addEventListener('click',()=>openDetail(c,a)); lst.appendChild(c); });
            col.appendChild(hdr); col.appendChild(lst); weekGrid.appendChild(col);
        }
    }
    function filterUpcoming() { upcomingItems.forEach(i => { const h=[i.dataset.clientName,i.dataset.clientPhone,i.dataset.serviceName,i.dataset.staffName].map(normalizeText).join(' '); i.style.display=!searchTerm||h.includes(searchTerm)?'':'none'; }); }
        function syncViewModeUI() {
        const w=currentViewMode==='week';
        dayViewWrapper?.classList.toggle('d-none',w);
        weekViewWrapper?.classList.toggle('d-none',!w);
        dayViewBtn?.classList.toggle('btn-primary',!w); dayViewBtn?.classList.toggle('btn-outline-secondary',w);
        weekViewBtn?.classList.toggle('btn-primary',w); weekViewBtn?.classList.toggle('btn-outline-secondary',!w);
    }
    function renderCalendarByMode() { if(currentViewMode==='week') renderWeekAppointments(); else renderScheduleAppointments(); filterUpcoming(); updateDateHeader(); syncViewModeUI(); }
    function openDetail(el, raw) {
        const a = normAppointmentDetail(raw);
        upcomingAppointmentId.value = a.id || '';
        upcomingClientName.textContent = a.client_name || '-';
        upcomingClientPhone.textContent = a.client_phone || '-';
        // Multi-service: populate detail selected services
        detailSelectedServices.clear();
        if (a.service_ids && a.service_ids.length > 0) {
            a.service_ids.forEach(sid => detailSelectedServices.add(String(sid)));
        } else if (a.service_id) {
            detailSelectedServices.add(String(a.service_id));
        }
        renderDetailServices();
        // Multi-staff: populate detail selected staffs
        detailSelectedStaffs.clear();
        if (a.staff_ids && a.staff_ids.length > 0) {
            a.staff_ids.forEach(sid => detailSelectedStaffs.add(String(sid)));
        } else if (a.staff_id && a.staff_id !== 0) {
            detailSelectedStaffs.add(String(a.staff_id));
        }
        // Populate detailAddStaffSelect with eligible staff based on selected services
        const idsForStaff = (a.service_ids && a.service_ids.length) ? a.service_ids : (a.service_id ? [a.service_id] : []);
        const addSel = document.getElementById('detailAddStaffSelect');
        if (addSel) {
            addSel.innerHTML = '<option value="">+ Thêm nhân viên</option>';
            if (idsForStaff.length > 0) {
                const matched = staffLookup.filter(m => idsForStaff.every(sid => m.service_ids.includes(sid)));
                matched.forEach(m => {
                    const o = document.createElement('option');
                    o.value = m.id;
                    o.textContent = m.name;
                    if (detailSelectedStaffs.has(String(m.id))) o.disabled = true;
                    addSel.appendChild(o);
                });
            } else {
                staffLookup.forEach(m => {
                    const o = document.createElement('option');
                    o.value = m.id;
                    o.textContent = m.name;
                    if (detailSelectedStaffs.has(String(m.id))) o.disabled = true;
                    addSel.appendChild(o);
                });
            }
        }
        renderDetailStaffs();
        upcomingAppointmentDate.value = a.appointment_date || '';
        if (upcomingStartTime) upcomingStartTime.value = (a.start_time || '').slice(0, 5);
        upcomingNote.value = a.note || '';
        syncDetailEndFromTime();

        const totalAmount = Math.max(parseFloat(a.amount) || 0, parseFloat(a.service_price) || 0) || parseFloat(a.service_price) || 0;
        const paidAmount = parseFloat(a.paid_amount) || 0;
        const remainingAmount = Math.max(totalAmount - paidAmount, 0);
        if (upcomingDetailTotalRaw) upcomingDetailTotalRaw.value = String(totalAmount);
        document.getElementById('upcomingTotalAmount').textContent = totalAmount > 0 ? formatCurrency(totalAmount) : '-';
        document.getElementById('upcomingPaidAmount').textContent = paidAmount > 0 ? formatCurrency(paidAmount) : '0';
        document.getElementById('upcomingRemainingAmount').textContent = remainingAmount > 0 ? formatCurrency(remainingAmount) : '0';
        const badge = document.getElementById('upcomingPaymentBadge');
        if (badge) {
            badge.className = 'badge ' + (a.payment_badge_class || 'bg-danger');
            badge.textContent = a.payment_badge_text || 'Chưa thanh toán';
        }
        // Work status badge
        const wsBadge = document.getElementById('upcomingWorkStatusBadge');
        if (wsBadge) {
            const ws = a.work_status || 'not_started';
            wsBadge.className = 'badge ' + (ws === 'completed' ? 'bg-success' : ws === 'in_progress' ? 'bg-warning text-dark' : 'bg-secondary');
            wsBadge.textContent = ws === 'completed' ? 'Đã xong' : ws === 'in_progress' ? 'Đang làm' : 'Chưa làm';
        }
        const methodRow = document.getElementById('upcomingPaymentMethodRow');
        const methodText = document.getElementById('upcomingPaymentMethodText');
        if (a.payment_method) {
            const methodLabel = a.payment_method === 'vietqr' ? 'VietQR' : 'Tiền mặt';
            if (methodText) methodText.textContent = methodLabel;
            if (methodRow) methodRow.style.display = '';
            } else {
            if (methodRow) methodRow.style.display = 'none';
        }

        if (upcomingPaymentStatus) upcomingPaymentStatus.value = a.payment_status || 'unpaid';
        if (upcomingPaidAmountInput) upcomingPaidAmountInput.value = String(Math.round(paidAmount));
        if (upcomingPaymentMethod) upcomingPaymentMethod.value = a.payment_method || '';
        syncPaymentEditUi();

        const payBtn = document.getElementById('payAppointmentBtn');
        if (payBtn && a.id) {
            payBtn.href = '<?php echo e(url('appointments')); ?>/' + encodeURIComponent(a.id) + '/pay';
            payBtn.classList.toggle('disabled', (a.payment_status || '') === 'paid');
            payBtn.setAttribute('aria-disabled', (a.payment_status || '') === 'paid' ? 'true' : 'false');
        }

        // Set view detail button href
        const viewDetailBtn = document.getElementById('viewDetailBtn');
        if (viewDetailBtn && a.id) {
            viewDetailBtn.href = '<?php echo e(url('staff/appointments')); ?>/' + encodeURIComponent(a.id);
        }

        if (!upcomingDetailModal) upcomingDetailModal = new bootstrap.Modal(document.getElementById('upcomingDetailModal'));
        upcomingDetailModal.show();
    }
    function formatCurrency(num) {
        return new Intl.NumberFormat('vi-VN').format(num);
    }
    function showAppError(m) { addAppointmentError.classList.remove('d-none'); addAppointmentError.textContent=m; }
    function clearAppError() { addAppointmentError.classList.add('d-none'); addAppointmentError.textContent=''; }
    function openAddModal() {
        if (!addAppointmentModal) addAppointmentModal=new bootstrap.Modal(document.getElementById('addAppointmentModal'));
        addAppointmentForm.reset(); clearAppError();
        addSelectedServices.clear();
        if (serviceIdInput) serviceIdInput.value = '';
        renderAddServices();
        if(appointmentDatePicker) appointmentDatePicker.value=toDateInputValue(new Date());
        if(appointmentStartTime) appointmentStartTime.value='';
        if(appointmentEndTime) appointmentEndTime.value='';
        if(appointmentDurationHint) appointmentDurationHint.textContent='Thời lượng dịch vụ: 0 phút';
        const hTimeInp=document.getElementById('appointmentTimeInput');
        const hDurInp=document.getElementById('appointmentDurationInput');
        if(hTimeInp) hTimeInp.value='';
        if(hDurInp) hDurInp.value='';
        addAppointmentModal.show();
    }
    toggles.forEach(t => t.addEventListener('change', updateVisibleColumns));
    prevDayBtn?.addEventListener('click',()=>{ selectedDate.setDate(selectedDate.getDate()-(currentViewMode==='week'?7:1)); miniCalendarMonth=selectedDate.getMonth(); miniCalendarYear=selectedDate.getFullYear(); renderMiniCalendar(); highlightNow(); renderCalendarByMode(); });
    nextDayBtn?.addEventListener('click',()=>{ selectedDate.setDate(selectedDate.getDate()+(currentViewMode==='week'?7:1)); miniCalendarMonth=selectedDate.getMonth(); miniCalendarYear=selectedDate.getFullYear(); renderMiniCalendar(); highlightNow(); renderCalendarByMode(); });
    dayViewBtn?.addEventListener('click',()=>{currentViewMode='day';renderCalendarByMode();});
    weekViewBtn?.addEventListener('click',()=>{currentViewMode='week';renderCalendarByMode();});
    document.getElementById('miniPrevMonth')?.addEventListener('click',()=>{ if(--miniCalendarMonth<0){miniCalendarMonth=11;miniCalendarYear--;} renderMiniCalendar(); });
    document.getElementById('miniNextMonth')?.addEventListener('click',()=>{ if(++miniCalendarMonth>11){miniCalendarMonth=0;miniCalendarYear++;} renderMiniCalendar(); });
    openAddAppointmentBtn?.addEventListener('click',openAddModal);
    serviceIdInput?.addEventListener('change', onServiceSelectChange);
    document.getElementById('detailAddServiceSelect')?.addEventListener('change', function() {
        if (!this.value) return;
        detailSelectedServices.add(this.value);
        renderDetailServices();
        syncDetailEndFromTime();
        // Update detailAddStaffSelect options based on new service selection
        const addSel = document.getElementById('detailAddStaffSelect');
        if (addSel) {
            const svcIds = Array.from(detailSelectedServices);
            addSel.innerHTML = '<option value="">+ Thêm nhân viên</option>';
            if (svcIds.length > 0) {
                const matched = staffLookup.filter(m => svcIds.every(sid => m.service_ids.includes(sid)));
                matched.forEach(m => {
                    const o = document.createElement('option');
                    o.value = m.id;
                    o.textContent = m.name;
                    if (detailSelectedStaffs.has(String(m.id))) o.disabled = true;
                    addSel.appendChild(o);
                });
            } else {
                staffLookup.forEach(m => {
                    const o = document.createElement('option');
                    o.value = m.id;
                    o.textContent = m.name;
                    if (detailSelectedStaffs.has(String(m.id))) o.disabled = true;
                    addSel.appendChild(o);
                });
            }
        }
        this.value = '';
    });
    appointmentStartTime?.addEventListener('change', () => renderAddServices());
    appointmentStartTime?.addEventListener('input', () => renderAddServices());
    upcomingStartTime?.addEventListener('change', syncDetailEndFromTime);
    upcomingStartTime?.addEventListener('input', syncDetailEndFromTime);
    upcomingPaymentStatus?.addEventListener('change', syncPaymentEditUi);
    upcomingItems.forEach(i => i.addEventListener('click',()=>openDetail(i,i.dataset)));
    upcomingDetailForm?.addEventListener('submit',async e=>{ e.preventDefault(); if(!upcomingAppointmentId.value) return; syncDetailEndFromTime();
        // Calculate total price/duration from selected services
        let totalPrice = 0, totalDur = 0;
        detailSelectedServices.forEach(sid => {
            const svc = allServicesJs.find(s => s.id === parseInt(sid));
            if (svc) { totalPrice += svc.price; totalDur += svc.duration; }
        });
        const fd=new FormData(upcomingDetailForm); fd.append('_method','PUT');
        const ps = upcomingPaymentStatus?.value || 'unpaid';
        const total = Math.max(totalPrice, parseFloat(upcomingDetailTotalRaw?.value || '0') || 0);
        // Set service_ids properly
        if (detailSelectedServices.size > 0) {
            fd.delete('service_ids[]');
            detailSelectedServices.forEach(sid => fd.append('service_ids[]', sid));
        }
        // Set staff_ids (multi-staff)
        if (detailSelectedStaffs.size > 0) {
            detailSelectedStaffs.forEach(sid => fd.append('staff_ids[]', sid));
        }
        fd.set('payment_status', ps);
        if (ps === 'unpaid') fd.set('paid_amount', '0');
        else if (ps === 'paid') fd.set('paid_amount', String(total));
        else fd.set('paid_amount', upcomingPaidAmountInput?.value || '0');
        const pm = upcomingPaymentMethod?.value;
        if (pm) fd.set('payment_method', pm);
        saveUpcomingDetailBtn.disabled=true;
        const res=await fetch('<?php echo e(url('appointments')); ?>/' + encodeURIComponent(upcomingAppointmentId.value),{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd});
        const raw=await res.text(); let p={}; try{ p=JSON.parse(raw);}catch(e){ p={message:raw.slice(0,400)}; }
        saveUpcomingDetailBtn.disabled=false;
        if(!res.ok){ upcomingDetailError.classList.remove('d-none'); const msg=p.message||(p.errors&&Object.values(p.errors)[0]?.[0])||'Lỗi'; upcomingDetailError.textContent=msg; return; }
        upcomingDetailModal?.hide(); window.location.reload();
    });
    deleteUpcomingDetailBtn?.addEventListener('click',async()=>{ if(!upcomingAppointmentId.value||!confirm('Xoá cuộc hẹn?')) return; deleteUpcomingDetailBtn.disabled=true;
        const fd=new FormData(); fd.append('_method','DELETE');
        const tok=document.querySelector('#upcomingDetailForm input[name="_token"]')?.value;
        if(tok) fd.append('_token',tok);
        const res=await fetch('<?php echo e(url('appointments')); ?>/' + encodeURIComponent(upcomingAppointmentId.value),{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd});
        deleteUpcomingDetailBtn.disabled=false;
        if(res.ok){ upcomingDetailModal?.hide(); window.location.reload(); }
    });
    addAppointmentForm?.addEventListener('submit',async e=>{ e.preventDefault(); clearAppError(); saveAppointmentBtn.disabled=true;
        if(addSelectedServices.size===0){showAppError('Vui lòng chọn ít nhất một dịch vụ.'); saveAppointmentBtn.disabled=false; return;}
        let dur=0; addSelectedServices.forEach(sid=>{ const svc=allServicesJs.find(s=>s.id===parseInt(sid,10)); if(svc) dur+=svc.duration; });
        const sm=parseTimeToMinutes(appointmentStartTime?.value);
        if(sm===null||!dur){showAppError('Vui lòng chọn dịch vụ và giờ hợp lệ.'); saveAppointmentBtn.disabled=false; return;}
        const hTimeInput=document.getElementById('appointmentTimeInput');
        const hDurInput=document.getElementById('appointmentDurationInput');
        if(hDurInput) hDurInput.value=String(dur);
        if(hTimeInput) hTimeInput.value=appointmentStartTime.value;
        const fd=new FormData(addAppointmentForm);
        fd.delete('service_id'); fd.delete('service_ids[]');
        addSelectedServices.forEach(sid=>fd.append('service_ids[]',sid));
        const res=await fetch(<?php echo json_encode(route('appointments.store'), 15, 512) ?>,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':document.querySelector('#addAppointmentForm input[name="_token"]')?.value||''},body:fd});
        const raw=await res.text(); let p={}; try{ p=JSON.parse(raw);}catch(e2){ p={message:raw.slice(0,400)}; }
        saveAppointmentBtn.disabled=false;
        if(!res.ok){showAppError(p.errors&&p.errors[Object.keys(p.errors)[0]]?p.errors[Object.keys(p.errors)[0]][0]:(p.message||'Lỗi')); return;}
        addAppointmentModal?.hide();
        const al=document.createElement('div'); al.className='alert alert-success mt-3 mb-0'; al.textContent=p.message||'Đã lưu.'; document.querySelector('.schedule-main')?.prepend(al); setTimeout(()=>al.remove(),3000);
    });
    refreshUpcomingBtn?.addEventListener('click',()=>window.location.reload());
    scheduleSearchInput?.addEventListener('input',()=>{searchTerm=normalizeText(scheduleSearchInput.value);filterUpcoming();});
    renderMiniCalendar(); highlightNow(); renderCalendarByMode(); updateVisibleColumns();
    setInterval(()=>{ highlightNow(); const n=toDateInputValue(new Date()); if(n!==toDateInputValue(selectedDate)){selectedDate=new Date();miniCalendarMonth=selectedDate.getMonth();miniCalendarYear=selectedDate.getFullYear();renderMiniCalendar();renderCalendarByMode();} },60000);
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/schedule/index.blade.php ENDPATH**/ ?>