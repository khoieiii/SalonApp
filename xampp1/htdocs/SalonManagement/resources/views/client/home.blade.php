@extends('layouts.client')

@section('title', 'OG Salon - Đặt lịch')

@section('content')
<div class="hero p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-12 col-md-7">
            <h1 class="display-6 fw-bold">Đặt lịch nhanh chóng tại OG Salon</h1>
            <p class="mb-0 opacity-90">
                Chọn dịch vụ, chọn nhân viên và đặt thời gian phù hợp. Không cần đăng nhập.
            </p>
            <div class="d-flex gap-2 mt-3 flex-wrap">
                <span class="badge bg-white text-dark rounded-pill">
                    <i class="bi bi-clock-history"></i> Linh hoạt khung giờ
                </span>
                <span class="badge bg-white text-dark rounded-pill">
                    <i class="bi bi-star"></i> Nhân viên nhiều chuyên môn
                </span>
            </div>
        </div>
        <div class="col-12 col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="small text-muted mb-2">Gợi ý dịch vụ</div>
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach($services->take(3) as $service)
                            <span class="badge text-bg-light border rounded-pill px-3 py-2">
                                {{ $service->name }}
                            </span>
                        @endforeach
                        @if($services->count() < 1)
                            <span class="text-muted">Chưa có dịch vụ</span>
                        @endif
                    </div>
                    <div class="mt-3 small">
                        <i class="bi bi-shield-check"></i> Thông tin đặt lịch sẽ được nhân viên xác nhận.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mb-4">
    <h2 class="h4 fw-bold mb-3">Các dịch vụ nổi bật</h2>
    <div class="row g-3">
        @foreach($services as $service)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="service-card">
                    <img
                        src="https://placehold.co/600x400/png?text={{ urlencode($service->name) }}&font=roboto&bg=111827&fg=ffffff"
                        alt="{{ $service->name }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='https://placehold.co/600x400/png?text=OG+Salon&font=roboto&bg=111827&fg=ffffff';"
                    >
                    <div class="p-3">
                        <div class="fw-semibold">{{ $service->name }}</div>
                        <div class="small text-muted mt-1">
                            <i class="bi bi-clock"></i> {{ (int) $service->duration }} phút
                        </div>
                        <div class="fw-bold mt-2">
                            {{ number_format((float) ($service->price ?? 0), 0, ',', '.') }} VND
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="card shadow-sm border-0 mb-2">
    <div class="card-body p-4">
        <h2 class="h4 fw-bold mb-3">�ặt lịch ngay</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Không thể tạo lịch</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('client.booking.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Tên khách hàng <span class="text-danger">*</span></label>
                    <input type="text" name="client_name" class="form-control" value="{{ old('client_name') }}" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">SĐT <span class="text-danger">*</span></label>
                    <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Email (tuỳ chọn)</label>
                    <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Dịch vụ <span class="text-danger">*</span> <small class="text-muted">(chọn nhiều)</small></label>
                    <select class="form-select" id="bookingServiceIds" name="service_ids[]" multiple required size="4">
                        @foreach($services as $service)
                            <option value="{{ $service->id }}"
                                {{ in_array($service->id, old('service_ids', [])) ? 'selected' : '' }}>
                                {{ $service->name }}
                                ({{ (int) $service->duration }} phút -
                                {{ number_format((float) $service->price, 0, ',', '.') }} VND)
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Giữ Ctrl (Windows) hoặc Cmd (Mac) để chọn nhiều dịch vụ.</div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Nhân viên <span class="text-danger">*</span></label>
                    <select class="form-select" id="bookingStaffId" name="staff_id" required disabled>
                        <option value="">-- Chọn dịch vụ trước --</option>
                    </select>
                    <div id="totalDurationInfo" class="form-text text-muted mt-1" style="display:none;">
                        Tổng thời gian: <strong id="totalDurationValue">0</strong> phút
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Ngày hẹn <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="appointment_date" value="{{ old('appointment_date') }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Giờ hẹn <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" name="appointment_time" value="{{ old('appointment_time') }}" required step="900">
                </div>

                <div class="col-12">
                    <label class="form-label">Ghi chú (tuỳ chọn)</label>
                    <textarea class="form-control" name="note" rows="3">{{ old('note') }}</textarea>
                </div>

                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-calendar-check"></i> Tạo lịch
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const services = @json($services->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'duration' => (int) $s->duration])->values());
    const staffLookup = @json($staffLookup);
    const oldServiceIds = @json(old('service_ids', []));
    const oldStaffId = @json(old('staff_id'));

    const bookingServiceIds = document.getElementById('bookingServiceIds');
    const bookingStaffId = document.getElementById('bookingStaffId');
    const totalDurationInfo = document.getElementById('totalDurationInfo');
    const totalDurationValue = document.getElementById('totalDurationValue');

    function updateTotalDuration() {
        if (!bookingServiceIds) return;
        const selected = Array.from(bookingServiceIds.selectedOptions).map(opt => Number(opt.value));
        const total = services
            .filter(s => selected.includes(s.id))
            .reduce((sum, s) => sum + s.duration, 0);
        if (totalDurationValue) totalDurationValue.textContent = total;
        if (totalDurationInfo) totalDurationInfo.style.display = total > 0 ? 'block' : 'none';
    }

    function fillBookingStaff(serviceIds) {
        if (!bookingStaffId) return;
        bookingStaffId.innerHTML = '';

        if (!serviceIds.length) {
            bookingStaffId.disabled = true;
            bookingStaffId.innerHTML = '<option value="">-- Chọn dịch vụ trước --</option>';
            return;
        }

        const matched = staffLookup.filter(member => {
            return Array.isArray(member.service_ids) &&
                serviceIds.every(sid => member.service_ids.includes(sid));
        });

        if (!matched.length) {
            bookingStaffId.disabled = true;
            bookingStaffId.innerHTML = '<option value="">Không có nhân viên phù hợp</option>';
            return;
        }

        bookingStaffId.disabled = false;
        bookingStaffId.innerHTML = '<option value="">-- Chọn nhân viên --</option>';
        matched.forEach(function(member) {
            const opt = document.createElement('option');
            opt.value = member.id;
            opt.textContent = member.name;
            if (oldStaffId && String(oldStaffId) === String(member.id)) opt.selected = true;
            bookingStaffId.appendChild(opt);
        });
    }

    if (bookingServiceIds) {
        // Khoi phuc lua chon cu khi co loi
        if (oldServiceIds.length) {
            fillBookingStaff(oldServiceIds);
            updateTotalDuration();
        }

        bookingServiceIds.addEventListener('change', function () {
            const selected = Array.from(this.selectedOptions).map(opt => Number(opt.value));
            fillBookingStaff(selected);
            updateTotalDuration();
        });
    }
</script>
@endpush
