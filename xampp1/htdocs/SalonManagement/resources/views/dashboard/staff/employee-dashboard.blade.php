@extends('layouts.app')

@section('title', 'Dashboard Nhân viên - OG Salon')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Xin chào, {{ $staff->name }}!</h2>
        <p class="text-muted mb-0 small">Chuyên môn: <strong>{{ ucfirst($staff->specialty ?? 'Chưa có') }}</strong></p>
    </div>
    <div class="text-muted small">
        <i class="bi bi-calendar3"></i> {{ now()->format('d/m/Y') }}
    </div>
</div>

{{-- Thống kê --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-primary mb-1">
                    <i class="bi bi-calendar-check fs-2"></i>
                </div>
                <h3 class="mb-0">{{ $todayAppointments }}</h3>
                <small class="text-muted">Lịch hẹn hôm nay</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-warning mb-1">
                    <i class="bi bi-hourglass-split fs-2"></i>
                </div>
                <h3 class="mb-0">{{ $pendingAppointments }}</h3>
                <small class="text-muted">Chưa làm</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-info mb-1">
                    <i class="bi bi-tools fs-2"></i>
                </div>
                <h3 class="mb-0">{{ $processingAppointments }}</h3>
                <small class="text-muted">Đang làm</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-success mb-1">
                    <i class="bi bi-check-circle fs-2"></i>
                </div>
                <h3 class="mb-0">{{ $completedToday }}</h3>
                <small class="text-muted">Đã xong hôm nay</small>
            </div>
        </div>
    </div>
</div>

{{-- Danh sách lịch hẹn --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Lịch hẹn của bạn</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Ngày</th>
                        <th>Khách hàng</th>
                        <th>Dịch vụ</th>
                        <th>Giờ</th>
                        <th>Trạng thái</th>
                        <th class="pe-4 text-end">Cập nhật</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                        @php
                            $workStatus = $appointment->status ?: 'pending';
                            $workBadge = match ($workStatus) {
                                'processing' => ['bg-info text-white', 'Đang làm'],
                                'completed'  => ['bg-success text-white', 'Đã xong'],
                                default      => ['bg-warning text-dark', 'Chưa làm'],
                            };

                            $appServices = $appointment->relationLoaded('services') && $appointment->services->isNotEmpty()
                                ? $appointment->services
                                : ($appointment->service ? collect([$appointment->service]) : collect());
                            $serviceDisplay = $appServices->pluck('name')->filter()->values()->all();
                            $serviceNamesStr = implode(', ', $serviceDisplay);
                            $totalDuration = $appointment->total_duration ?: (int)($appointment->duration ?? 0);
                            $totalAmount = $appointment->total_amount ?: (float)($appointment->amount ?? 0);
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold small">{{ optional($appointment->appointment_date)->format('d/m/Y') }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $appointment->client_name }}</div>
                                <div class="text-muted small">{{ $appointment->customer?->phone ?? '-' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $serviceNamesStr ?: '—' }}</div>
                                <div class="text-muted small">{{ $totalDuration }} phút · {{ number_format($totalAmount, 0, ',', '.') }} VND</div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $appointment->appointment_time }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $workBadge[0] }}">{{ $workBadge[1] }}</span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex gap-2 justify-content-end align-items-center">
                                    {{-- Nut xem chi tiet --}}
                                    <button type="button" class="btn btn-sm btn-outline-info"
                                        data-bs-toggle="modal" data-bs-target="#detailModal{{ $appointment->id }}"
                                        title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    {{-- Form cap nhat trang thai --}}
                                    <form method="POST" action="{{ route('staff.appointments.status', $appointment) }}" class="d-flex gap-2 align-items-center">
                                        @csrf
                                        @method('PUT')
                                        <select class="form-select form-select-sm" name="status" style="min-width:130px;">
                                            <option value="pending" {{ $workStatus === 'pending' ? 'selected' : '' }}>Chưa làm</option>
                                            <option value="processing" {{ $workStatus === 'processing' ? 'selected' : '' }}>Đang làm</option>
                                            <option value="completed" {{ $workStatus === 'completed' ? 'selected' : '' }}>Đã xong</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Modal chi tiet (chi xem, employee khong duoc sua) --}}
                        <div class="modal fade" id="detailModal{{ $appointment->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $appointment->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailModalLabel{{ $appointment->id }}">
                                            <i class="bi bi-info-circle me-1"></i>Chi tiết lịch hẹn
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <td class="text-muted" style="width:40%">Khách hàng</td>
                                                <td class="fw-semibold">{{ $appointment->client_name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">SĐT</td>
                                                <td>{{ $appointment->customer?->phone ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Dịch vụ</td>
                                                <td>
                                                    @foreach($appServices as $svc)
                                                        <span class="badge bg-primary-subtle text-primary border me-1 mb-1">{{ $svc->name }}
                                                            ({{ (int)$svc->duration }} phút)</span>
                                                    @endforeach
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Ngày</td>
                                                <td>{{ optional($appointment->appointment_date)->format('d/m/Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Giờ</td>
                                                <td>{{ $appointment->appointment_time }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Tổng thời gian</td>
                                                <td>{{ $totalDuration }} phút</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Tổng tiền</td>
                                                <td class="fw-bold text-danger">{{ number_format($totalAmount, 0, ',', '.') }} VND</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Thanh toán</td>
                                                <td>
                                                    @if($appointment->payment_status === 'paid')
                                                        <span class="badge bg-success">Đã thanh toán</span>
                                                    @elseif($appointment->payment_status === 'partial')
                                                        <span class="badge bg-warning text-dark">Một phần</span>
                                                    @else
                                                        <span class="badge bg-danger">Chưa thanh toán</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($appointment->note)
                                            <tr>
                                                <td class="text-muted">Ghi chú</td>
                                                <td class="text-muted small">{{ $appointment->note }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td class="text-muted">Trạng thái</td>
                                                <td><span class="badge {{ $workBadge[0] }}">{{ $workBadge[1] }}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="{{ route('appointments.pay', $appointment) }}" class="btn btn-success btn-sm">
                                            <i class="bi bi-credit-card"></i> Thanh toán
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-25"></i>
                                Chưa có lịch hẹn nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
