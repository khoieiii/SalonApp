<?php
    $timeSlots = ['9 AM', '10 AM', '11 AM', '12 PM', '1 PM', '2 PM', '3 PM', '4 PM', '5 PM'];
    $today = now()->format('d/m/Y');

    $appointmentStaffOptions = collect($staffLookup ?? [])->values()->all();
    $workShiftOptions = collect($workShiftOptions ?? [])->values()->all();
?>

<?php $__env->startSection('title', 'Lịch làm việc - OG Salon'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.emp-schedule-wrapper { background: #f8f9fb; border-radius: 18px; padding: 1rem; }
.emp-calendar-card, .emp-upcoming-card { background: #fff; border: 1px solid #e6e8ec; border-radius: 16px; box-shadow: 0 10px 30px rgba(28,39,63,.05); padding: 1rem; }
.stat-badge { display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .65rem; border-radius: 999px; font-size: .78rem; font-weight: 700; }
.stat-badge--pending { background: #f3f4f6; color: #6b7280; }
.stat-badge--doing { background: #fef9c3; color: #854d0e; }
.stat-badge--done { background: #dcfce7; color: #166534; }
.schedule-grid { min-width: max-content; display: grid; border-top: 1px solid #e6e8ec; border-left: 1px solid #e6e8ec; }
.time-col-hdr, .staff-column-header, .time-label, .slot-cell { border-right: 1px solid #e6e8ec; border-bottom: 1px solid #e6e8ec; min-height: 70px; padding: .55rem; }
.time-label { font-size: .78rem; color: #8a92a5; font-weight: 600; display: flex; align-items: flex-start; }
.time-label.is-now { color: #4a4fd9; background: #f1f2ff; }
.slot-cell { position: relative; background: #fff; }
.slot-cell.is-now-row { background: #f9faff; }
.staff-column-header { display: flex; align-items: center; gap: .5rem; font-size: .86rem; font-weight: 600; color: #2f3952; background: #fbfcff; }
.appointment-card { border-radius: 12px; padding: .55rem .65rem; box-shadow: 0 8px 16px rgba(26,32,51,.08); transition: transform .22s, box-shadow .22s; cursor: pointer; border: 1px solid transparent; }
.appointment-card:hover { transform: translateY(-2px); box-shadow: 0 14px 24px rgba(26,32,51,.12); }
.appointment-card h6 { margin: 0; font-size: .82rem; font-weight: 700; color: #2b3550; }
.appointment-card p { margin: .15rem 0 0; font-size: .74rem; color: #5c6682; }
.appointment-card--not-started { background: #f3f4f6; border-color: #e5e7eb; }
.appointment-card--in-progress { background: #fef9c3; border-color: #fde047; }
.appointment-card--in-progress h6 { color: #713f12; }
.appointment-card--in-progress p { color: #854d0e; }
.appointment-card--completed { background: #dcfce7; border-color: #bbf7d0; }
.appointment-card--completed h6 { color: #14532d; }
.appointment-card--completed p { color: #166534; }
.appointment-card--unassigned { background: #fef9c3; border-color: #fde047; }
.appointment-card--unassigned h6 { color: #713f12; }
.appointment-card--unassigned p { color: #854d0e; }
.work-badge { display: inline-flex; align-items: center; gap: .2rem; padding: .1rem .45rem; border-radius: 999px; font-size: .68rem; font-weight: 700; }
.work-badge--not-started { background: #e5e7eb; color: #374151; }
.work-badge--in-progress { background: #fde047; color: #713f12; }
.work-badge--completed { background: #86efac; color: #14532d; }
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
.week-day-col { border: 1px solid #e6e8ec; border-radius: 12px; background: #fff; min-height: 200px; padding: .65rem; display: grid; grid-template-rows: auto 1fr; gap: .55rem; }
.week-day-col.is-today { border-color: #6366f1; box-shadow: 0 8px 18px rgba(99,102,241,.16); }
.week-day-hdr { border-bottom: 1px solid #edf0f5; padding-bottom: .4rem; }
.week-day-title { display: block; font-size: .78rem; color: #79819a; font-weight: 600; }
.week-day-date { display: block; font-size: .86rem; color: #2f3952; font-weight: 700; }
.week-day-list { display: grid; gap: .45rem; align-content: start; }
.week-grid { display: grid; grid-template-columns: repeat(7, minmax(0,1fr)); gap: .75rem; overflow-x: auto; padding-bottom: .5rem; }
.upcoming-item { width: 100%; border: 1px solid #eceff5; border-radius: 10px; background: #fbfcff; padding: .6rem .65rem; text-align: left; display: grid; gap: 2px; transition: background .2s; }
.upcoming-item:hover { background: #f4f6ff; }
.upcoming-title { font-size: .86rem; font-weight: 700; color: #2f3952; }
.upcoming-day-tag { display: inline-flex; width: fit-content; padding: .12rem .45rem; border-radius: 999px; background: #eef2ff; color: #4a4fd9; font-size: .68rem; font-weight: 700; margin-bottom: .15rem; }
.upcoming-meta { font-size: .78rem; color: #6b7387; }
.upcoming-list { display: grid; gap: .55rem; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="emp-schedule-wrapper">
    
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-0"><i class="bi bi-calendar-week me-1"></i>Lịch làm việc của tôi</h4>
            <small class="text-muted"><?php echo e($staff->name); ?> · <?php echo e($today); ?></small>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <span class="stat-badge stat-badge--pending">
                <i class="bi bi-clock"></i> Chưa làm: <strong><?php echo e($notStarted); ?></strong>
            </span>
            <span class="stat-badge stat-badge--doing">
                <i class="bi bi-tools"></i> Đang làm: <strong><?php echo e($inProgress); ?></strong>
            </span>
            <span class="stat-badge stat-badge--done">
                <i class="bi bi-check-circle"></i> Đã xong hôm nay: <strong><?php echo e($completedToday); ?></strong>
            </span>
            <div class="btn-group btn-group-sm ms-2">
                <button class="btn btn-outline-secondary" id="empDayViewBtn">Ngày</button>
                <button class="btn btn-primary btn-sm" id="empWeekViewBtn">Tuần</button>
            </div>
        </div>
    </div>

    <div class="row g-3">
        
        <div class="col-12 col-xl-3">
            <div class="emp-calendar-card">
                
                <div class="mini-calendar-header">
                    <button type="button" class="btn btn-light btn-sm" id="miniPrevMonth"><i class="bi bi-chevron-left"></i></button>
                    <h6 class="mb-0" id="miniMonthLabel">Month Year</h6>
                    <button type="button" class="btn btn-light btn-sm" id="miniNextMonth"><i class="bi bi-chevron-right"></i></button>
                </div>
                <div class="mini-weekdays"><span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span></div>
                <div class="mini-days-grid" id="miniDaysGrid"></div>

                
                <div class="emp-upcoming-card mt-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="section-title mb-0 fw-bold" style="font-size:.9rem;color:#2f3952;">Sắp tới</h6>
                        <input type="text" class="form-control form-control-sm" id="empSearchInput" placeholder="Tìm..." style="max-width:120px;">
                    </div>
                    <div class="upcoming-list" id="empUpcomingList"></div>
                </div>
            </div>
        </div>

        
        <div class="col-12 col-xl-9">
            <div class="emp-calendar-card">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <button class="btn btn-light btn-sm" id="empPrevBtn"><i class="bi bi-chevron-left"></i></button>
                    <h5 class="mb-0" id="empCurrentDateLabel">Date</h5>
                    <button class="btn btn-light btn-sm" id="empNextBtn"><i class="bi bi-chevron-right"></i></button>
                </div>

                
                <div class="schedule-grid-wrapper" id="empDayViewWrapper" style="overflow-x:auto;">
                    <div class="schedule-grid" id="empScheduleGrid" style="grid-template-columns: 88px repeat(<?php echo e(count($staffMembers)); ?>, minmax(150px,1fr));">
                        <div class="time-col-hdr"></div>
                        <?php $__currentLoopData = $staffMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colIdx => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="staff-column-header schedule-staff-col" data-staff-col="<?php echo e($colIdx); ?>">
                                <span class="staff-avatar" style="width:30px;height:30px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:#e7ebff;color:#4348b8;font-weight:700;font-size:.78rem;flex:0 0 30px;"><?php echo e($member['avatar']); ?></span>
                                <span style="font-size:.86rem;"><?php echo e($member['name']); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $timeSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowIdx => $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="time-label" data-time-row="<?php echo e($rowIdx); ?>" data-hour="<?php echo e($rowIdx + 9); ?>"><?php echo e($slot); ?></div>
                            <?php $__currentLoopData = $staffMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colIdx => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="slot-cell schedule-staff-col" data-staff-col="<?php echo e($colIdx); ?>" data-staff-id="<?php echo e($member['id']); ?>" data-time-row="<?php echo e($rowIdx); ?>"></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div class="week-view-wrapper d-none" id="empWeekViewWrapper">
                    <div class="week-grid" id="empWeekGrid"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="empDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clipboard-check me-1"></i>Chi tiết cuộc hẹn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="empDetailForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" id="empApptId" value="">
                <div class="modal-body">
                    <div id="empDetailError" class="alert alert-danger d-none mb-3"></div>

                    
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Khách hàng</label>
                            <p class="mb-0 fw-semibold" id="empClientName">—</p>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">SĐT</label>
                            <p class="mb-0 text-muted" id="empClientPhone">—</p>
                        </div>
                    </div>

                    
                    <div class="p-3 rounded mb-3" style="background:#f8f9fb;border:1px solid #e9ecef;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <strong>Thông tin thanh toán</strong>
                            <div class="d-flex gap-2">
                                <span id="empWorkStatusBadge" class="badge bg-secondary">Chưa làm</span>
                                <span id="empPaymentBadge" class="badge">Chưa thanh toán</span>
                            </div>
                        </div>
                        <div class="d-flex gap-4 small">
                            <span>Tổng: <strong id="empTotalAmount">0đ</strong></span>
                            <span>Đã TT: <span id="empPaidAmount">0đ</span></span>
                            <span>Còn: <span id="empRemainingAmount">0đ</span></span>
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Dịch vụ</label>
                        <div id="empDetailServicesList" class="border rounded p-2 mb-2" style="max-height:120px;overflow-y:auto;background:#f8f9fb;"></div>
                        <div class="d-flex align-items-center gap-2">
                            <select class="form-select form-select-sm" id="empAddServiceSelect" style="max-width:200px;">
                                <option value="">+ Thêm dịch vụ</option>
                                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($service->id); ?>" data-price="<?php echo e($service->price); ?>" data-duration="<?php echo e($service->duration); ?>"><?php echo e($service->name); ?> - <?php echo e(number_format($service->price, 0, ',', '.')); ?>đ</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="small text-muted">Tổng: <strong id="empDetailTotalPrice">0đ</strong> | <span id="empDetailTotalDuration">0</span> phút</span>
                        </div>
                        <input type="hidden" id="empDetailServiceIdsInput" value="">
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nhân viên phục vụ</label>
                        <div id="empDetailStaffsList" class="border rounded p-2 mb-2" style="max-height:80px;overflow-y:auto;background:#f8f9fb;"></div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <select class="form-select form-select-sm" id="empAddStaffSelect" style="max-width:200px;">
                                <option value="">+ Thêm nhân viên</option>
                                <?php $__currentLoopData = $staffLookup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($member['id']); ?>" data-service-ids="<?php echo e(implode(',', $member['service_ids'])); ?>"><?php echo e($member['name']); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <small class="text-muted">Chọn nhân viên có thể thực hiện các dịch vụ đã chọn.</small>
                        </div>
                        <input type="hidden" id="empDetailStaffIdsInput" value="">
                    </div>

                    
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Ngày</label>
                            <input type="date" class="form-control form-control-sm" id="empApptDate" name="appointment_date" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Giờ bắt đầu</label>
                            <input type="time" class="form-control form-control-sm" id="empApptTime" name="appointment_time" step="1800" required>
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Trạng thái làm việc</label>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm flex-fill work-status-btn" data-value="not_started">
                                <i class="bi bi-clock me-1"></i>Chưa làm
                            </button>
                            <button type="button" class="btn btn-sm flex-fill work-status-btn" data-value="in_progress">
                                <i class="bi bi-tools me-1"></i>Đang làm
                            </button>
                            <button type="button" class="btn btn-sm flex-fill work-status-btn" data-value="completed">
                                <i class="bi bi-check-circle me-1"></i>Đã xong
                            </button>
                        </div>
                        <input type="hidden" id="empWorkStatus" name="work_status" value="">
                    </div>

                    
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Ghi chú</label>
                        <textarea class="form-control form-control-sm" id="empNote" name="note" rows="2" placeholder="Ghi chú..."></textarea>
                    </div>

                    
                    <input type="hidden" id="empDetailTotalRaw" value="0">
                    <input type="hidden" id="empDetailTotalDurationRaw" value="0">
                </div>
                <div class="modal-footer flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-danger me-auto" id="empDeleteBtn">Xoá</button>
                    <a id="empPayBtn" href="#" class="btn btn-success btn-sm" target="_blank"><i class="bi bi-credit-card me-1"></i> Thanh toán</a>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="empSaveBtn">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
const staffId = <?php echo json_encode((int) $staff->id, 15, 512) ?>;
const staffLookup = <?php echo json_encode($appointmentStaffOptions, 15, 512) ?>;
const upcomingJs = <?php echo json_encode($upcomingJs ?? [], 15, 512) ?>;
const workShifts = <?php echo json_encode($workShiftOptions, 15, 512) ?>;
const calendarAppointments = <?php echo json_encode($calendarAppointments, 15, 512) ?>;
const allServicesJs = <?php echo json_encode($allServicesJs, 15, 512) ?>;

document.addEventListener('DOMContentLoaded', function () {
    let currentViewMode = 'week';
    let selectedDate = new Date();
    let miniCalendarMonth = selectedDate.getMonth();
    let miniCalendarYear = selectedDate.getFullYear();
    let currentWorkStatus = 'not_started';
    let empDetailModal = null;

    const detailServices = new Set();
    const detailStaffs = new Set();

    // ── Helpers ──────────────────────────────────────────────────────────────
    const toDateInputValue = d => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
    const fmtDateHeader = d => d.toLocaleDateString('vi-VN', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
    const fmtWeekHeader = d => {
        const s = new Date(d); s.setDate(d.getDate() - (d.getDay()===0?6:1-d.getDay()));
        const e = new Date(s); e.setDate(s.getDate()+6);
        return `${s.toLocaleDateString('en-US',{month:'short',day:'2-digit'})} – ${e.toLocaleDateString('en-US',{month:'short',day:'2-digit',year:'numeric'})}`;
    };
    const updateDateHeader = () => {
        const el = document.getElementById('empCurrentDateLabel');
        if (el) el.textContent = currentViewMode === 'week' ? fmtWeekHeader(selectedDate) : fmtDateHeader(selectedDate);
    };
    const parseTimeToMinutes = v => { if (!v||!v.includes(':')) return null; const [h,m]=v.split(':').map(Number); return Number.isNaN(h)||Number.isNaN(m)?null:h*60+m; };
    const formatMinutes = m => String(Math.floor(m/60)).padStart(2,'0')+':'+String(m%60).padStart(2,'0');
    const formatCurrency = n => new Intl.NumberFormat('vi-VN').format(n);
    const startOfWeek = d => {
        const s = new Date(d); const day = s.getDay();
        s.setDate(s.getDate() - (day===0?6:1-day)); s.setHours(0,0,0,0);
        return s;
    };

    // ── Mini calendar ───────────────────────────────────────────────────────
    function renderMiniCalendar() {
        const grid = document.getElementById('miniDaysGrid');
        const label = document.getElementById('miniMonthLabel');
        if (!grid || !label) return;
        label.textContent = new Date(miniCalendarYear, miniCalendarMonth, 1).toLocaleDateString('en-US', { month:'long', year:'numeric' });
        grid.innerHTML = '';
        const today = new Date();
        for (let i = 0; i < new Date(miniCalendarYear, miniCalendarMonth, 1).getDay(); i++) {
            const b = document.createElement('button'); b.type = 'button'; b.className = 'mini-day is-muted'; b.disabled = true;
            grid.appendChild(b);
        }
        for (let d = 1; d <= new Date(miniCalendarYear, miniCalendarMonth + 1, 0).getDate(); d++) {
            const b = document.createElement('button'); b.type = 'button'; b.className = 'mini-day';
            b.textContent = d;
            const isSel = d === selectedDate.getDate() && miniCalendarMonth === selectedDate.getMonth() && miniCalendarYear === selectedDate.getFullYear();
            const isToday = d === today.getDate() && miniCalendarMonth === today.getMonth() && miniCalendarYear === today.getFullYear();
            if (isSel) b.classList.add('is-selected');
            if (isToday) b.classList.add('is-today');
            b.addEventListener('click', () => {
                selectedDate = new Date(miniCalendarYear, miniCalendarMonth, d);
                miniCalendarMonth = selectedDate.getMonth();
                miniCalendarYear = selectedDate.getFullYear();
                renderMiniCalendar();
                renderCalendar();
            });
            grid.appendChild(b);
        }
    }
    document.getElementById('miniPrevMonth')?.addEventListener('click', () => {
        if (--miniCalendarMonth < 0) { miniCalendarMonth = 11; miniCalendarYear--; }
        renderMiniCalendar();
    });
    document.getElementById('miniNextMonth')?.addEventListener('click', () => {
        if (++miniCalendarMonth > 11) { miniCalendarMonth = 0; miniCalendarYear++; }
        renderMiniCalendar();
    });

    // ── Render day grid ────────────────────────────────────────────────────
    function renderDayGrid() {
        const dv = toDateInputValue(selectedDate);
        document.querySelectorAll('.slot-cell').forEach(c => { c.innerHTML = ''; c.classList.remove('is-now-row'); });
        document.querySelectorAll('.time-label').forEach(l => l.classList.remove('is-now'));

        const todayDv = toDateInputValue(new Date());
        if (dv === todayDv) {
            const h = new Date().getHours();
            if (h >= 9 && h <= 17) {
                document.querySelector('.time-label[data-time-row="' + (h - 9) + '"]')?.classList.add('is-now');
                document.querySelectorAll('.slot-cell[data-time-row="' + (h - 9) + '"]').forEach(c => c.classList.add('is-now-row'));
            }
        }

        calendarAppointments.filter(a => a.appointment_date === dv).forEach(a => {
            const h = Number(String(a.start_time || '00:00').split(':')[0]);
            if (Number.isNaN(h)) return;
            const row = h - 9;
            if (row < 0 || row > 8) return;

            // Show card in each staff column that is assigned to this appointment
            if (!a.staff_ids || a.staff_ids.length === 0) {
                // "Chờ phân công" column = id 0
                const cell = document.querySelector('.slot-cell[data-staff-id="0"][data-time-row="' + row + '"]');
                if (cell) { cell.appendChild(buildCard(a)); }
            } else {
                a.staff_ids.forEach(sid => {
                    const cell = document.querySelector('.slot-cell[data-staff-id="' + sid + '"][data-time-row="' + row + '"]');
                    if (cell) { cell.appendChild(buildCard(a)); }
                });
            }
        });
    }

    // ── Render week grid ────────────────────────────────────────────────────
    function renderWeekGrid() {
        const grid = document.getElementById('empWeekGrid');
        if (!grid) return;
        grid.innerHTML = '';
        const ws = startOfWeek(selectedDate);
        const todayDv = toDateInputValue(new Date());

        for (let i = 0; i < 7; i++) {
            const dd = new Date(ws); dd.setDate(ws.getDate() + i);
            const dv = toDateInputValue(dd);
            const col = document.createElement('div');
            col.className = 'week-day-col' + (dv === todayDv ? ' is-today' : '');

            const hdr = document.createElement('div');
            hdr.className = 'week-day-hdr';
            hdr.innerHTML = `<span class="week-day-title">${dd.toLocaleDateString('en-US',{weekday:'short'})}</span><span class="week-day-date">${dd.toLocaleDateString('en-US',{month:'2-digit',day:'2-digit'})}</span>`;

            const lst = document.createElement('div');
            lst.className = 'week-day-list';

            const appts = calendarAppointments.filter(a => a.appointment_date === dv)
                .sort((a, b) => (a.start_time || '00:00').localeCompare(b.start_time || '00:00'));

            if (appts.length === 0) {
                const e = document.createElement('div');
                e.className = 'text-muted small py-2 text-center'; e.textContent = 'Không có lịch';
                lst.appendChild(e);
            } else {
                appts.forEach(a => {
                    const c = buildCard(a);
                    c.addEventListener('click', () => openDetail(a));
                    lst.appendChild(c);
                });
            }

            col.appendChild(hdr); col.appendChild(lst); grid.appendChild(col);
        }
    }

    // ── Build appointment card ──────────────────────────────────────────────
    function buildCard(a) {
        const ws = a.work_status || 'not_started';
        const suffix = ws === 'in_progress' ? 'in-progress' : ws === 'completed' ? 'completed' : (!a.staff_ids || a.staff_ids.length === 0) ? 'unassigned' : 'not-started';
        const wsLabel = ws === 'in_progress' ? 'Đang làm' : ws === 'completed' ? 'Đã xong' : (!a.staff_ids || a.staff_ids.length === 0) ? 'Chờ phân công' : 'Chưa làm';
        const wsClass = ws === 'in_progress' ? 'work-badge--in-progress' : ws === 'completed' ? 'work-badge--completed' : 'work-badge--not-started';

        const card = document.createElement('article');
        card.className = 'appointment-card appointment-card--' + suffix;
        card.innerHTML = `
            <h6>${a.client_name || 'Khách hàng'}</h6>
            <p>${a.start_time || ''} · ${a.service_names || a.service_name || 'Dịch vụ'}</p>
            <span class="work-badge ${wsClass}">${wsLabel}</span>
        `;
        return card;
    }

    // ── Render calendar ─────────────────────────────────────────────────────
    function renderCalendar() {
        if (currentViewMode === 'week') {
            document.getElementById('empDayViewWrapper')?.classList.add('d-none');
            document.getElementById('empWeekViewWrapper')?.classList.remove('d-none');
            renderWeekGrid();
        } else {
            document.getElementById('empDayViewWrapper')?.classList.remove('d-none');
            document.getElementById('empWeekViewWrapper')?.classList.add('d-none');
            renderDayGrid();
        }
        updateDateHeader();
        syncViewModeUI();
    }

    function syncViewModeUI() {
        const w = currentViewMode === 'week';
        document.getElementById('empDayViewBtn')?.classList.toggle('btn-primary', !w);
        document.getElementById('empDayViewBtn')?.classList.toggle('btn-outline-secondary', w);
        document.getElementById('empWeekViewBtn')?.classList.toggle('btn-primary', w);
        document.getElementById('empWeekViewBtn')?.classList.toggle('btn-outline-secondary', !w);
    }

    // ── Detail modal ───────────────────────────────────────────────────────
    function renderDetailServices() {
        const list = document.getElementById('empDetailServicesList');
        const priceEl = document.getElementById('empDetailTotalPrice');
        const durEl = document.getElementById('empDetailTotalDuration');
        const inputEl = document.getElementById('empDetailServiceIdsInput');
        if (!list) return;

        let totalPrice = 0, totalDur = 0;
        list.innerHTML = '';

        if (detailServices.size === 0) {
            list.innerHTML = '<div class="small text-muted">Chưa chọn dịch vụ</div>';
            if (inputEl) inputEl.value = '';
            if (priceEl) priceEl.textContent = '0đ';
            if (durEl) durEl.textContent = '0';
            document.getElementById('empDetailTotalRaw').value = '0';
            document.getElementById('empDetailTotalDurationRaw').value = '0';
            return;
        }

        detailServices.forEach(sid => {
            const svc = allServicesJs.find(s => s.id === parseInt(sid));
            if (!svc) return;
            totalPrice += svc.price;
            totalDur += svc.duration;
            const item = document.createElement('div');
            item.className = 'd-flex justify-content-between align-items-center mb-1';
            item.innerHTML = `<span class="small">${svc.name} <span class="text-muted">(${formatCurrency(svc.price)}đ, ${svc.duration}p)</span></span>
                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1" onclick="empRemoveSvc(${svc.id})">×</button>`;
            list.appendChild(item);
        });

        if (priceEl) priceEl.textContent = formatCurrency(totalPrice) + 'đ';
        if (durEl) durEl.textContent = totalDur;
        if (inputEl) inputEl.value = Array.from(detailServices).join(',');
        document.getElementById('empDetailTotalRaw').value = String(totalPrice);
        document.getElementById('empDetailTotalDurationRaw').value = String(totalDur);

        // Update amount display
        const paidAmt = parseFloat(document.getElementById('empPaidAmount')?.textContent?.replace(/[^\d]/g, '') || '0');
        document.getElementById('empTotalAmount').textContent = formatCurrency(totalPrice) + 'đ';
        document.getElementById('empRemainingAmount').textContent = formatCurrency(Math.max(totalPrice - paidAmt, 0)) + 'đ';
    }
    window.empRemoveSvc = function(sid) { detailServices.delete(String(sid)); renderDetailServices(); renderDetailStaffs(); };

    function renderDetailStaffs() {
        const list = document.getElementById('empDetailStaffsList');
        const inputEl = document.getElementById('empDetailStaffIdsInput');
        if (!list) return;

        list.innerHTML = '';
        if (detailStaffs.size === 0) {
            list.innerHTML = '<div class="small text-muted">Chưa phân công nhân viên</div>';
            if (inputEl) inputEl.value = '';
            return;
        }

        detailStaffs.forEach(sid => {
            const m = staffLookup.find(s => String(s.id) === String(sid));
            if (!m) return;
            const item = document.createElement('div');
            item.className = 'd-flex justify-content-between align-items-center mb-1';
            item.innerHTML = `<span class="small"><span class="badge bg-secondary me-1">${m.avatar || '?'}</span>${m.name}</span>
                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1" onclick="empRemoveStaff(${m.id})">×</button>`;
            list.appendChild(item);
        });

        if (inputEl) inputEl.value = Array.from(detailStaffs).join(',');
    }
    window.empRemoveStaff = function(sid) { detailStaffs.delete(String(sid)); renderDetailStaffs(); };

    function refreshWorkStatusButtons() {
        document.querySelectorAll('.work-status-btn').forEach(btn => {
            const isActive = btn.dataset.value === currentWorkStatus;
            btn.classList.toggle('btn-secondary', !isActive);
            btn.classList.toggle('btn-primary', isActive);
        });
    }

    function openDetail(a) {
        document.getElementById('empApptId').value = a.id || '';
        document.getElementById('empClientName').textContent = a.client_name || '—';
        document.getElementById('empClientPhone').textContent = a.client_phone || '—';
        document.getElementById('empApptDate').value = a.appointment_date || '';
        document.getElementById('empApptTime').value = (a.start_time || '').slice(0, 5);
        document.getElementById('empNote').value = a.note || '';

        const totalAmt = Math.max(parseFloat(a.amount) || 0, parseFloat(a.service_price) || 0) || 0;
        const paidAmt = parseFloat(a.paid_amount) || 0;
        document.getElementById('empDetailTotalRaw').value = String(totalAmt);
        document.getElementById('empTotalAmount').textContent = totalAmt > 0 ? formatCurrency(totalAmt) + 'đ' : '—';
        document.getElementById('empPaidAmount').textContent = paidAmt > 0 ? formatCurrency(paidAmt) + 'đ' : '0';
        document.getElementById('empRemainingAmount').textContent = formatCurrency(Math.max(totalAmt - paidAmt, 0)) + 'đ';

        const pBadge = document.getElementById('empPaymentBadge');
        if (pBadge) { pBadge.className = 'badge ' + (a.payment_badge_class || 'bg-danger'); pBadge.textContent = a.payment_badge_text || 'Chưa thanh toán'; }

        const wsBadge = document.getElementById('empWorkStatusBadge');
        const ws = a.work_status || 'not_started';
        currentWorkStatus = ws;
        if (wsBadge) { wsBadge.className = 'badge ' + (ws==='completed'?'bg-success':ws==='in_progress'?'bg-warning text-dark':'bg-secondary'); wsBadge.textContent = ws==='completed'?'Đã xong':ws==='in_progress'?'Đang làm':'Chưa làm'; }
        document.getElementById('empWorkStatus').value = ws;
        refreshWorkStatusButtons();

        // Populate services
        detailServices.clear();
        if (a.service_ids && a.service_ids.length > 0) a.service_ids.forEach(sid => detailServices.add(String(sid)));
        else if (a.service_id) detailServices.add(String(a.service_id));
        renderDetailServices();

        // Populate staffs
        detailStaffs.clear();
        if (a.staff_ids && a.staff_ids.length > 0) a.staff_ids.forEach(sid => detailStaffs.add(String(sid)));
        else if (a.staff_id && a.staff_id !== 0) detailStaffs.add(String(a.staff_id));
        renderDetailStaffs();

        // Pay button
        const payBtn = document.getElementById('empPayBtn');
        if (payBtn && a.id) payBtn.href = '/appointments/' + encodeURIComponent(a.id) + '/pay';

        document.getElementById('empDetailError')?.classList.add('d-none');

        if (!empDetailModal) empDetailModal = new bootstrap.Modal(document.getElementById('empDetailModal'));
        empDetailModal.show();
    }

    // ── Event listeners ─────────────────────────────────────────────────────
    document.querySelectorAll('.work-status-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            currentWorkStatus = btn.dataset.value;
            document.getElementById('empWorkStatus').value = currentWorkStatus;
            refreshWorkStatusButtons();
        });
    });

    document.getElementById('empDayViewBtn')?.addEventListener('click', () => { currentViewMode='day'; renderCalendar(); });
    document.getElementById('empWeekViewBtn')?.addEventListener('click', () => { currentViewMode='week'; renderCalendar(); });
    document.getElementById('empPrevBtn')?.addEventListener('click', () => {
        selectedDate.setDate(selectedDate.getDate() - (currentViewMode==='week'?7:1));
        miniCalendarMonth = selectedDate.getMonth(); miniCalendarYear = selectedDate.getFullYear();
        renderMiniCalendar(); renderCalendar();
    });
    document.getElementById('empNextBtn')?.addEventListener('click', () => {
        selectedDate.setDate(selectedDate.getDate() + (currentViewMode==='week'?7:1));
        miniCalendarMonth = selectedDate.getMonth(); miniCalendarYear = selectedDate.getFullYear();
        renderMiniCalendar(); renderCalendar();
    });

    // Add service
    document.getElementById('empAddServiceSelect')?.addEventListener('change', function() {
        if (!this.value) return;
        detailServices.add(this.value);
        renderDetailServices();
        renderDetailStaffs();
        this.value = '';
    });

    // Add staff
    document.getElementById('empAddStaffSelect')?.addEventListener('change', function() {
        if (!this.value) return;
        detailStaffs.add(this.value);
        renderDetailStaffs();
        this.value = '';
    });

    // Search upcoming
    document.getElementById('empSearchInput')?.addEventListener('input', function() {
        const term = this.value.toLowerCase().trim();
        document.querySelectorAll('.upcoming-item').forEach(item => {
            const text = [item.dataset.clientName, item.dataset.clientPhone, item.dataset.serviceNames, item.dataset.staffNames].join(' ').toLowerCase();
            item.style.display = !term || text.includes(term) ? '' : 'none';
        });
    });

    // Click upcoming item
    document.querySelectorAll('.upcoming-item').forEach(item => {
        item.addEventListener('click', () => openDetail({
            id: item.dataset.appointmentId,
            client_name: item.dataset.clientName,
            client_phone: item.dataset.clientPhone,
            service_id: item.dataset.serviceId,
            service_ids: item.dataset.serviceIds ? item.dataset.serviceIds.split(',').map(Number).filter(n=>!isNaN(n)) : [],
            service_name: item.dataset.serviceName,
            service_names: item.dataset.serviceNames,
            staff_id: item.dataset.staffId,
            staff_ids: item.dataset.staffIds ? item.dataset.staffIds.split(',').map(Number).filter(n=>!isNaN(n)) : [],
            staff_name: item.dataset.staffName,
            staff_names: item.dataset.staffNames,
            appointment_date: item.dataset.appointmentDate,
            start_time: item.dataset.startTime,
            end_time: item.dataset.endTime,
            note: item.dataset.note,
            work_status: item.dataset.workStatus,
            payment_status: item.dataset.paymentStatus,
            payment_badge_class: item.dataset.paymentBadgeClass,
            payment_badge_text: item.dataset.paymentBadgeText,
            payment_method: item.dataset.paymentMethod,
            amount: item.dataset.amount,
            paid_amount: item.dataset.paidAmount,
        }));
    });

    // Save form
    document.getElementById('empDetailForm')?.addEventListener('submit', async e => {
        e.preventDefault();
        const apptId = document.getElementById('empApptId').value;
        if (!apptId) return;

        const saveBtn = document.getElementById('empSaveBtn');
        const errEl = document.getElementById('empDetailError');
        errEl?.classList.add('d-none');
        saveBtn.disabled = true;

        // ── Step 1: Save basic info ─────────────────────────────────────────
        const fd = new FormData(e.target);
        fd.set('_method', 'PUT');
        fd.append('_token', document.querySelector('meta[name=csrf-token]')?.content || '');

        console.log('[DEBUG] Step 1 payload:', Object.fromEntries(fd));

        const res1 = await fetch('/staff/my-appointments/' + encodeURIComponent(apptId), {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: fd,
        });
        const raw1 = await res1.text();
        let p1 = {};
        try { p1 = JSON.parse(raw1); } catch(e) { p1 = { message: raw1.slice(0,400) }; }
        console.log('[DEBUG] Step 1 response:', res1.status, p1);

        if (!res1.ok) {
            let msg = p1.message || 'Lỗi không xác định.';
            if (p1.errors && typeof p1.errors === 'object') {
                const lines = Object.values(p1.errors).flat().filter(Boolean);
                if (lines.length) msg = lines.join(' ');
            }
            errEl?.classList.remove('d-none'); errEl.textContent = msg;
            saveBtn.disabled = false; return;
        }

        // ── Step 2: Sync detail rows (service + staff per row) ─────────────────
        // Only call step 2 if user has selected at least one service,
        // to avoid clearing existing data when nothing was changed.
        const svcIds = Array.from(detailServices).map(s => parseInt(s)).filter(n => !isNaN(n) && n > 0);
        const stfIds = Array.from(detailStaffs).map(s => parseInt(s)).filter(n => !isNaN(n) && n > 0);
        const primaryStaffId = stfIds[0] || 0;
        const detailRows = svcIds.map(svcId => ({
            service_id: svcId,
            staff_id:   primaryStaffId,
            work_status: document.getElementById('empWorkStatus')?.value || 'not_started',
            note:       document.getElementById('empNote')?.value || '',
        }));

        let step2Ok = true;

        if (svcIds.length > 0) {
            const fd2 = new FormData();
            const csrfToken = document.querySelector('meta[name=csrf-token]')?.content || '';
            fd2.append('_token', csrfToken);
            fd2.append('_method', 'PUT');
            fd2.append('detail_rows', JSON.stringify(detailRows));

            const res2 = await fetch('/staff/my-appointments/' + encodeURIComponent(apptId) + '/services', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd2,
            });

            const raw2 = await res2.text();
            let p2 = {};
            try { p2 = JSON.parse(raw2); } catch(e) { p2 = { message: raw2.slice(0, 500) }; }

            if (!(res2.ok && p2.success)) {
                step2Ok = false;
                errEl?.classList.remove('d-none');
                errEl.textContent = 'Lỗi step 2: ' + (p2.message || 'HTTP ' + res2.status + ' — ' + raw2.slice(0, 200));
            }
        }

        saveBtn.disabled = false;
        if (p1.success && step2Ok) {
            empDetailModal?.hide();
            window.location.reload();
        }
    });

    // Delete
    document.getElementById('empDeleteBtn')?.addEventListener('click', async () => {
        const apptId = document.getElementById('empApptId').value;
        if (!apptId || !confirm('Xoá cuộc hẹn này?')) return;
        const fd = new FormData();
        fd.append('_method', 'DELETE');
        fd.append('_token', document.querySelector('meta[name=csrf-token]')?.content || '');
        const res = await fetch('/staff/my-appointments/' + encodeURIComponent(apptId), {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: fd,
        });
        if (res.ok) { empDetailModal?.hide(); window.location.reload(); }
    });

    // ── Render upcoming list from serialized JS ─────────────────────────────
    function getDayTag(dateStr) {
        if (!dateStr) return 'Không rõ';
        const today = new Date(); today.setHours(0,0,0,0);
        const d = new Date(dateStr); d.setHours(0,0,0,0);
        const diff = Math.round((d - today) / 86400000);
        if (diff === 0) return 'Hôm nay';
        if (diff === 1) return 'Ngày mai';
        if (diff > 1) return diff + ' ngày nữa';
        return 'Đã qua';
    }

    function renderUpcomingList() {
        const list = document.getElementById('empUpcomingList');
        if (!list) return;
        list.innerHTML = '';
        const sorted = [...upcomingJs].sort((a, b) => {
            if (a.appointment_date !== b.appointment_date) {
                return (a.appointment_date || '').localeCompare(b.appointment_date || '');
            }
            return (a.appointment_time || '').localeCompare(b.appointment_time || '');
        });

        if (sorted.length === 0) {
            list.innerHTML = '<div class="text-muted small text-center py-2">Chưa có lịch sắp tới.</div>';
            return;
        }

        sorted.forEach(a => {
            const ws = a.work_status || 'not_started';
            const wsLabel = ws === 'in_progress' ? 'Đang làm' : ws === 'completed' ? 'Đã xong' : 'Chưa làm';
            const wsClass = ws === 'in_progress' ? 'bg-warning text-dark' : ws === 'completed' ? 'bg-success' : 'bg-secondary';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'upcoming-item';
            btn.innerHTML = `
                <span class="upcoming-day-tag">${getDayTag(a.appointment_date)}</span>
                <span class="upcoming-title">${a.client_name || 'Khách hàng'}</span>
                <span class="upcoming-meta">${a.client_phone || '—'}</span>
                <span class="upcoming-meta">${a.service_names || 'Dịch vụ'}</span>
                <span class="badge ${wsClass}" style="font-size:.62rem;margin-top:.15rem;width:fit-content;">${wsLabel}</span>
            `;
            btn.addEventListener('click', () => openDetail(a));
            list.appendChild(btn);
        });
    }

    // ── Init ─────────────────────────────────────────────────────────────────
    renderUpcomingList();
    renderMiniCalendar();
    renderCalendar();

    setInterval(() => {
        const n = toDateInputValue(new Date());
        if (n !== toDateInputValue(selectedDate)) {
            selectedDate = new Date();
            miniCalendarMonth = selectedDate.getMonth();
            miniCalendarYear = selectedDate.getFullYear();
            renderMiniCalendar();
        }
        renderCalendar();
    }, 60000);
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/staff/my-schedule.blade.php ENDPATH**/ ?>