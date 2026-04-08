@extends('layouts.app')

@section('title', 'Lịch hẹn nhân viên - OG Salon')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Lịch hẹn công việc của bạn</h1>
    <div class="text-muted small">
        Nhân viên: <strong>{{ $staff->name }}</strong>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="apptSearchInput"
                        placeholder="Tìm theo tên khách hoặc SĐT..." autocomplete="off">
                </div>
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-secondary w-100" id="apptClearBtn" type="button">
                    <i class="bi bi-x-lg"></i> Xóa
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Thời gian</th>
                        <th>Khách hàng</th>
                        <th>Dịch vụ</th>
                        <th>Trạng thái công việc</th>
                        <th>Trạng thái thanh toán</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                        @php
                            $workStatus = $appointment->status ?: 'pending';
                            $workBadge = match ($workStatus) {
                                'processing' => ['bg-info', 'Đang làm'],
                                'completed' => ['bg-success', 'Đã xong'],
                                default => ['bg-warning text-dark', 'Chưa làm'],
                            };
                            $paymentStatus = $appointment->payment_status ?? 'unpaid';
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
                            $totalAmount = (float) ($appointment->amount ?? ($appointment->service?->price ?? 0));
                            $paidAmount = (float) ($appointment->paid_amount ?? 0);
                            $servicePrice = (float) ($appointment->service?->price ?? 0);
                            $amountToPay = max($servicePrice - $paidAmount, 0);
                            $clientNameRaw = $appointment->client_name ?? '';
                            $customerPhoneRaw = $appointment->customer?->phone ?? '';
                        @endphp
                        <tr class="appt-row"
                            data-client-name="{{ $clientNameRaw }}"
                            data-customer-phone="{{ $customerPhoneRaw }}">
                            <td>
                                <div class="fw-semibold">
                                    {{ $appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A' }}
                                </div>
                                <div class="text-muted small">{{ substr((string)($appointment->appointment_time ?? ''), 0, 5) }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $appointment->client_name }}</div>
                                <div class="text-muted small">
                                    SĐT: {{ $appointment->customer?->phone ?? 'Chưa cập nhật' }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $appointment->service?->name ?? 'Dịch vụ' }}</div>
                                <div class="text-muted small">{{ (int)($appointment->duration ?? 0) }} phút</div>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('staff.appointments.status', $appointment) }}" class="d-flex gap-1 align-items-center">
                                    @csrf
                                    @method('PUT')
                                    <select class="form-select form-select-sm" name="status" style="min-width:130px;">
                                        <option value="pending" {{ $workStatus === 'pending' ? 'selected' : '' }}>Chưa làm</option>
                                        <option value="processing" {{ $workStatus === 'processing' ? 'selected' : '' }}>Đang làm</option>
                                        <option value="completed" {{ $workStatus === 'completed' ? 'selected' : '' }}>Đã xong</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-check"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge {{ $paymentBadgeClass }}">{{ $paymentBadgeText }}</span>
                                    @if($totalAmount > 0)
                                        <span class="small text-muted">
                                            {{ number_format($paidAmount, 0, ',', '.') }} / {{ number_format($totalAmount, 0, ',', '.') }}đ
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('staff.appointments.show', $appointment) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-eye me-1"></i>Xem
                                </a>
                                <a href="{{ route('appointments.pay', $appointment) }}" class="btn btn-sm btn-success {{ $paymentStatus === 'paid' ? 'disabled' : '' }}">
                                    <i class="bi bi-credit-card me-1"></i>Thanh toán
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Chưa có lịch hẹn nào dành cho bạn.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('apptSearchInput');
    const clearBtn = document.getElementById('apptClearBtn');
    const allRows = Array.from(document.querySelectorAll('.appt-row'));

    const emptyMsg = '<tr><td colspan="6" class="text-center text-muted py-4">Chưa có lịch hẹn nào dành cho bạn.</td></tr>';
    const noResultMsg = '<tr><td colspan="6" class="text-center text-muted py-4">Không tìm thấy lịch hẹn phù hợp.</td></tr>';

    function stripVNI(str) {
        return (str || '').toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
    }

    function filterAppointments(query) {
        const q = stripVNI(query.trim());
        const filtered = q ? allRows.filter(row => {
            const name = stripVNI(row.dataset.clientName || '');
            const phone = stripVNI(row.dataset.customerPhone || '');
            return name.includes(q) || phone.includes(q);
        }) : allRows;

        const tbody = document.querySelector('table tbody');
        tbody.innerHTML = '';
        if (filtered.length === 0) {
            tbody.innerHTML = allRows.length === 0 ? emptyMsg : noResultMsg;
        } else {
            filtered.forEach(row => tbody.appendChild(row.cloneNode(true)));
        }
    }

    searchInput.addEventListener('input', function () { filterAppointments(this.value); });
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        filterAppointments('');
        searchInput.focus();
    });
});
</script>
@endpush
