@extends('layouts.client')

@section('title', 'Đặt lịch thành công - OG Salon')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
            <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                <i class="bi bi-check2-circle" style="font-size: 1.6rem;"></i>
            </div>
            <div>
                <h1 class="h4 fw-bold mb-1">Bạn đã tạo lịch thành công</h1>
                <div class="text-muted">
                    Nhân viên sẽ liên hệ/chuẩn bị để bạn đến đúng giờ.
                </div>
            </div>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-12 col-md-6">
                <div class="small text-muted mb-1">Khách hàng</div>
                <div class="fw-semibold">{{ $appointment->client_name }}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="small text-muted mb-1">Dịch vụ</div>
                <div class="fw-semibold">{{ $appointment->service?->name }}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="small text-muted mb-1">Nhân viên</div>
                <div class="fw-semibold">{{ $appointment->staff?->name }}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="small text-muted mb-1">Thời gian</div>
                <div class="fw-semibold">
                    {{ optional($appointment->appointment_date)->format('d/m/Y') }} - {{ $appointment->appointment_time }}
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap mt-4">
            <a href="/" class="btn btn-outline-primary">
                <i class="bi bi-house"></i> Đặt lịch tiếp
            </a>
            <a href="/staff/login" class="btn btn-outline-dark">
                <i class="bi bi-people"></i> Dành cho nhân viên
            </a>
        </div>
    </div>
</div>
@endsection

