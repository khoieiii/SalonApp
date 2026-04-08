@extends('layouts.app')

@section('title', 'Lịch làm việc nhân viên')

@php
    $shiftTimeOptions = [];
    for ($hour = 9; $hour <= 17; $hour++) {
        $shiftTimeOptions[] = sprintf('%02d:00', $hour);
    }
    $staffMapPayload = $staffMembers->keyBy('id')->map(function ($member) {
        return ['name' => $member->name];
    })->all();
    $workShiftsPayload = $workShifts->map(function ($shift) {
        return [
            'id' => $shift->id,
            'staff_id' => $shift->staff_id,
            'staff_name' => optional($shift->staff)->name ?? '',
            'shift_date' => optional($shift->shift_date)->format('Y-m-d'),
            'start_time' => substr((string) $shift->start_time, 0, 5),
            'end_time' => substr((string) $shift->end_time, 0, 5),
            'note' => $shift->note,
        ];
    })->values()->all();
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h4 mb-0">Lịch làm việc nhân viên</h1>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" id="prevWeekBtn"><i class="bi bi-chevron-left"></i></button>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="todayBtn">Hôm nay</button>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="nextWeekBtn"><i class="bi bi-chevron-right"></i></button>
        <button type="button" class="btn btn-primary btn-sm" id="openShiftModalBtn">+ Thêm ca làm việc</button>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <strong id="weekRangeLabel">Tuần</strong>
        <small class="text-muted">Nhấn vào ca để sửa/xóa</small>
    </div>
</div>

<div class="work-week-grid" id="workWeekGrid"></div>

<div class="modal fade" id="shiftModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shiftModalTitle">Thêm ca làm việc</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="shiftForm">
                @csrf
                <input type="hidden" id="shiftId">
                <div class="modal-body">
                    <div id="shiftError" class="alert alert-danger d-none"></div>
                    <div class="mb-3">
                        <label for="shiftStaffId" class="form-label">Nhân viên</label>
                        <select class="form-select" id="shiftStaffId" name="staff_id" required>
                            <option value="">-- Chọn nhân viên --</option>
                            @foreach($staffMembers as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}{{ $member->specialty ? ' - ' . ucfirst($member->specialty) : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="shiftDate" class="form-label">Ngày</label>
                        <input type="date" class="form-control" id="shiftDate" name="shift_date" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label for="shiftStartTime" class="form-label">Bắt đầu</label>
                            <select class="form-select" id="shiftStartTime" name="start_time" required>
                                <option value="">-- Chọn giờ --</option>
                                @foreach($shiftTimeOptions as $timeOption)
                                    <option value="{{ $timeOption }}">{{ $timeOption }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="shiftEndTime" class="form-label">Kết thúc</label>
                            <select class="form-select" id="shiftEndTime" name="end_time" required>
                                <option value="">-- Chọn giờ --</option>
                                @foreach($shiftTimeOptions as $timeOption)
                                    <option value="{{ $timeOption }}">{{ $timeOption }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label for="shiftNote" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="shiftNote" name="note" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger me-auto" id="deleteShiftBtn">Xoá ca</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary" id="saveShiftBtn">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.work-week-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 12px; }
.work-day { background: #fff; border: 1px solid #e5e8ef; border-radius: 12px; min-height: 220px; padding: 10px; display: grid; grid-template-rows: auto 1fr; gap: 8px; }
.work-day.is-today { border-color: #4f46e5; box-shadow: 0 8px 18px rgba(79, 70, 229, .15); }
.work-day-head { border-bottom: 1px solid #eef1f6; padding-bottom: 6px; }
.work-day-head strong { display: block; font-size: 14px; }
.work-day-head span { font-size: 12px; color: #697287; }
.work-day-list { display: grid; gap: 8px; align-content: start; }
.shift-card { border: 1px solid #e4e8f2; background: #f8faff; border-radius: 10px; padding: 8px; cursor: pointer; }
.shift-card h6 { margin: 0; font-size: 12px; font-weight: 700; }
.shift-card p { margin: 2px 0 0; font-size: 11px; color: #5f697f; }
.shift-empty { font-size: 12px; color: #9aa2b5; }
@media (max-width: 1200px) { .work-week-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } }
@media (max-width: 768px) { .work-week-grid { grid-template-columns: 1fr; } }
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const weekRangeLabel = document.getElementById('weekRangeLabel');
    const workWeekGrid = document.getElementById('workWeekGrid');
    const shiftModalEl = document.getElementById('shiftModal');
    const shiftModalTitle = document.getElementById('shiftModalTitle');
    const shiftForm = document.getElementById('shiftForm');
    const shiftError = document.getElementById('shiftError');
    const shiftIdInput = document.getElementById('shiftId');
    const shiftStaffId = document.getElementById('shiftStaffId');
    const shiftDate = document.getElementById('shiftDate');
    const shiftStartTime = document.getElementById('shiftStartTime');
    const shiftEndTime = document.getElementById('shiftEndTime');
    const shiftNote = document.getElementById('shiftNote');
    const saveShiftBtn = document.getElementById('saveShiftBtn');
    const deleteShiftBtn = document.getElementById('deleteShiftBtn');

    const shiftModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(shiftModalEl) : null;
    const staffMap = @json($staffMapPayload);
    let workShifts = @json($workShiftsPayload);
    let selectedDate = new Date();

    function toDateInputValue(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function startOfWeek(date) {
        const d = new Date(date);
        const day = d.getDay();
        const diff = day === 0 ? -6 : 1 - day;
        d.setDate(d.getDate() + diff);
        d.setHours(0,0,0,0);
        return d;
    }

    function weekLabel(date) {
        const s = startOfWeek(date);
        const e = new Date(s);
        e.setDate(s.getDate() + 6);
        return `${s.toLocaleDateString('vi-VN')} - ${e.toLocaleDateString('vi-VN')}`;
    }

    function renderWeek() {
        const weekStart = startOfWeek(selectedDate);
        const todayValue = toDateInputValue(new Date());
        weekRangeLabel.textContent = weekLabel(selectedDate);
        workWeekGrid.innerHTML = '';

        for (let i = 0; i < 7; i++) {
            const dayDate = new Date(weekStart);
            dayDate.setDate(weekStart.getDate() + i);
            const dayValue = toDateInputValue(dayDate);
            const dayCol = document.createElement('div');
            dayCol.className = 'work-day' + (dayValue === todayValue ? ' is-today' : '');

            const head = document.createElement('div');
            head.className = 'work-day-head';
            head.innerHTML = `<strong>${dayDate.toLocaleDateString('vi-VN', { weekday: 'short' })}</strong><span>${dayDate.toLocaleDateString('vi-VN')}</span>`;

            const list = document.createElement('div');
            list.className = 'work-day-list';

            const shifts = workShifts.filter(s => s.shift_date === dayValue).sort((a,b) => a.start_time.localeCompare(b.start_time));

            if (shifts.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'shift-empty';
                empty.textContent = 'Chưa có ca làm việc';
                list.appendChild(empty);
            } else {
                shifts.forEach(shift => {
                    const card = document.createElement('div');
                    card.className = 'shift-card';
                    card.innerHTML = `<h6>${shift.staff_name || (staffMap[shift.staff_id]?.name ?? 'Nhân viên')}</h6><p>${shift.start_time} - ${shift.end_time}</p>${shift.note ? `<p>${shift.note}</p>` : ''}`;
                    card.addEventListener('click', () => openEditShift(shift));
                    list.appendChild(card);
                });
            }

            dayCol.appendChild(head);
            dayCol.appendChild(list);
            workWeekGrid.appendChild(dayCol);
        }
    }

    function showError(message) { shiftError.classList.remove('d-none'); shiftError.textContent = message; }
    function clearError() { shiftError.classList.add('d-none'); shiftError.textContent = ''; }

    function openCreateShift() {
        shiftForm.reset();
        clearError();
        shiftModalTitle.textContent = 'Thêm ca làm việc';
        shiftIdInput.value = '';
        shiftDate.value = toDateInputValue(selectedDate);
        shiftStartTime.value = '09:00';
        shiftEndTime.value = '17:00';
        deleteShiftBtn.classList.add('d-none');
        shiftModal?.show();
    }

    function openEditShift(shift) {
        clearError();
        shiftModalTitle.textContent = 'Sửa ca làm việc';
        shiftIdInput.value = shift.id;
        shiftStaffId.value = shift.staff_id;
        shiftDate.value = shift.shift_date;
        shiftStartTime.value = shift.start_time;
        shiftEndTime.value = shift.end_time;
        shiftNote.value = shift.note || '';
        deleteShiftBtn.classList.remove('d-none');
        shiftModal?.show();
    }

    async function saveShift(event) {
        event.preventDefault();
        clearError();
        const id = shiftIdInput.value;
        const formData = new FormData(shiftForm);
        const isEdit = Boolean(id);
        if (isEdit) formData.append('_method', 'PUT');
        saveShiftBtn.disabled = true;

        try {
            const endpoint = isEdit ? `{{ url('staff/work-schedule/shifts') }}/${id}` : `{{ route('staff.work-shifts.store') }}`;
            const response = await fetch(endpoint, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: formData });
            const payload = await response.json();

            if (!response.ok) {
                const firstField = payload.errors ? Object.keys(payload.errors)[0] : null;
                showError(firstField ? payload.errors[firstField][0] : (payload.message || 'Không thể lưu ca làm việc.'));
                return;
            }

            const normalized = { id: payload.shift.id, staff_id: payload.shift.staff_id, staff_name: payload.shift.staff?.name || (staffMap[payload.shift.staff_id]?.name ?? ''), shift_date: payload.shift.shift_date, start_time: String(payload.shift.start_time).substring(0, 5), end_time: String(payload.shift.end_time).substring(0, 5), note: payload.shift.note || '' };
            if (isEdit) { workShifts = workShifts.map(s => s.id === normalized.id ? normalized : s); } else { workShifts.push(normalized); }
            shiftModal?.hide();
            renderWeek();
        } catch (e) { showError('Đã có lỗi khi lưu ca làm việc.'); }
        finally { saveShiftBtn.disabled = false; }
    }

    async function deleteShift() {
        const id = shiftIdInput.value;
        if (!id || !window.confirm('Bạn có chắc muốn xoá ca này?')) return;
        clearError();
        deleteShiftBtn.disabled = true;

        try {
            const formData = new FormData(shiftForm);
            formData.append('_method', 'DELETE');
            const response = await fetch(`{{ url('staff/work-schedule/shifts') }}/${id}`, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: formData });
            const payload = await response.json();
            if (!response.ok) { showError(payload.message || 'Không thể xoá ca làm việc.'); return; }
            workShifts = workShifts.filter(s => String(s.id) !== String(id));
            shiftModal?.hide();
            renderWeek();
        } catch (e) { showError('Đã có lỗi khi xoá ca làm việc.'); }
        finally { deleteShiftBtn.disabled = false; }
    }

    document.getElementById('prevWeekBtn')?.addEventListener('click', function () { selectedDate.setDate(selectedDate.getDate() - 7); renderWeek(); });
    document.getElementById('nextWeekBtn')?.addEventListener('click', function () { selectedDate.setDate(selectedDate.getDate() + 7); renderWeek(); });
    document.getElementById('todayBtn')?.addEventListener('click', function () { selectedDate = new Date(); renderWeek(); });
    document.getElementById('openShiftModalBtn')?.addEventListener('click', openCreateShift);
    shiftForm?.addEventListener('submit', saveShift);
    deleteShiftBtn?.addEventListener('click', deleteShift);
    renderWeek();
});
</script>
@endpush
@endsection
