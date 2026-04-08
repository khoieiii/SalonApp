@extends('layouts.app')

@section('title', 'Chi tiết khách hàng - OG Salon')

@section('content')
<div class="row">
    <div class="col-md-12 mb-3">
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">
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
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>
                    <h5 class="mt-3 mb-1">{{ $customer->name }}</h5>
                    <p class="text-muted small mb-0">{{ $customer->email }}</p>
                </div>

                <table class="table table-borderless">
                    <tr>
                        <td class="fw-bold text-muted" style="width:120px;"><i class="bi bi-telephone me-2"></i>Điện thoại</td>
                        <td><strong>{{ $customer->phone }}</strong></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-envelope me-2"></i>Email</td>
                        <td>{{ $customer->email ?? 'Chưa cập nhật' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-geo-alt me-2"></i>Địa chỉ</td>
                        <td>{{ $customer->address ?? 'Chưa cập nhật' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-calendar-check me-2"></i>Tổng lượt đặt</td>
                        <td><span class="badge bg-primary">{{ $customer->appointments->count() }}</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-currency-dollar me-2"></i>Tổng chi tiêu</td>
                        <td><strong class="text-danger">{{ number_format($customer->appointments->sum('paid_amount'), 0, ',', '.') }}đ</strong></td>
                    </tr>
                </table>

                <div class="d-grid gap-2">
                    <a href="{{ route('clients.edit', $customer) }}" class="btn btn-warning">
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
                @php
                    $totalAppointments = $customer->appointments->count();
                    $completedAppointments = $customer->appointments->where('status', 'completed')->count();
                    $pendingAppointments = $customer->appointments->whereIn('status', ['pending', 'confirmed'])->count();
                    $totalSpent = $customer->appointments->sum('paid_amount');
                    $totalAmount = $customer->appointments->sum('amount');
                @endphp
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="p-2 rounded bg-success bg-opacity-10">
                            <div class="fw-bold text-success fs-5">{{ $completedAppointments }}</div>
                            <small class="text-muted">Hoàn thành</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded bg-warning bg-opacity-10">
                            <div class="fw-bold text-warning fs-5">{{ $pendingAppointments }}</div>
                            <small class="text-muted">Đang chờ</small>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Tỷ lệ hoàn thành</span>
                        <span>{{ $totalAppointments > 0 ? round($completedAppointments / $totalAppointments * 100) : 0 }}%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $totalAppointments > 0 ? $completedAppointments / $totalAppointments * 100 : 0 }}%"></div>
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
                <span class="badge bg-primary">{{ $customer->appointments->count() }} lượt</span>
            </div>
            <div class="card-body p-0">
                @if($customer->appointments->count() > 0)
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
                                @foreach($customer->appointments->sortByDesc('appointment_date') as $appointment)
                                    <tr>
                                        <td>
                                            <strong>{{ $appointment->service->name ?? 'Dịch vụ' }}</strong>
                                            @if($appointment->services->count() > 1)
                                                <br><small class="text-muted">+{{ $appointment->services->count() - 1 }} dịch vụ khác</small>
                                            @endif
                                        </td>
                                        <td>{{ $appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ substr((string)$appointment->appointment_time, 0, 5) }}</td>
                                        <td>{{ $appointment->staff->name ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $statusConfig = [
                                                    'pending' => ['class' => 'bg-warning text-dark', 'label' => 'Chờ'],
                                                    'confirmed' => ['class' => 'bg-info', 'label' => 'Xác nhận'],
                                                    'in_progress' => ['class' => 'bg-primary', 'label' => 'Đang làm'],
                                                    'completed' => ['class' => 'bg-success', 'label' => 'Xong'],
                                                    'checked_out' => ['class' => 'bg-success', 'label' => 'Check-out'],
                                                    'cancelled' => ['class' => 'bg-secondary', 'label' => 'Hủy'],
                                                ];
                                                $status = $statusConfig[$appointment->status] ?? ['class' => 'bg-secondary', 'label' => $appointment->status];
                                            @endphp
                                            <span class="badge {{ $status['class'] }}">{{ $status['label'] }}</span>
                                        </td>
                                        <td>
                                            <div class="small">
                                                @php
                                                    $paymentStatus = [
                                                        'paid' => ['class' => 'text-success', 'label' => 'Đã đủ'],
                                                        'partial' => ['class' => 'text-warning', 'label' => 'Một phần'],
                                                        'unpaid' => ['class' => 'text-danger', 'label' => 'Chưa'],
                                                    ];
                                                    $payment = $paymentStatus[$appointment->payment_status] ?? ['class' => 'text-muted', 'label' => ''];
                                                @endphp
                                                <span class="{{ $payment['class'] }} fw-bold">{{ number_format($appointment->paid_amount ?? 0, 0, ',', '.') }}đ</span>
                                                <br>
                                                <small class="text-muted"> / {{ number_format($appointment->amount ?? 0, 0, ',', '.') }}đ</small>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($appointment->images->count() > 0)
                                                <div class="d-flex align-items-center justify-content-center gap-1">
                                                    <span class="badge bg-secondary">{{ $appointment->images->count() }}</span>
                                                    <div class="d-flex gap-1">
                                                        @foreach($appointment->images->take(2) as $image)
                                                            <img src="{{ $image->url }}" class="rounded" style="width:36px;height:36px;object-fit:cover;" title="{{ $image->caption ?? 'Hình ảnh' }}">
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('staff.appointments.show', $appointment) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i>Xem
                                            </a>
                                        </td>
                                    </tr>
                                    @if($appointment->images->count() > 0)
                                    <tr class="table-light">
                                        <td colspan="8" class="p-2">
                                            <small class="text-muted me-2"><i class="bi bi-images me-1"></i>Hình ảnh:</small>
                                            @foreach($appointment->images as $image)
                                                <a href="{{ $image->url }}" target="_blank" data-bs-toggle="lightbox">
                                                    <img src="{{ $image->url }}" class="rounded me-1" style="width:60px;height:60px;object-fit:cover;">
                                                </a>
                                            @endforeach
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-1 opacity-25"></i>
                        <p class="mb-0 mt-2">Chưa có lịch hẹn nào</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Thống kê chi tiết -->
        <div class="card shadow mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Dịch vụ được sử dụng nhiều nhất</h6>
            </div>
            <div class="card-body">
                @php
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
                @endphp
                @if($serviceUsage->count() > 0)
                    @foreach($serviceUsage as $usage)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $usage['name'] }}</span>
                            <span class="badge bg-primary">{{ $usage['count'] }} lần</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted mb-0">Chưa có dữ liệu</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
