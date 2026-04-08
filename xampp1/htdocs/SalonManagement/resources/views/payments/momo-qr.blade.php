@extends('layouts.app')

@section('title', 'Quét QR MoMo - OG Salon')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow text-center">
            <div class="card-header bg-danger text-white d-flex align-items-center justify-content-center gap-2">
                <x-momo-icon :size="22" />
                <h5 class="mb-0">Thanh toán MoMo</h5>
            </div>
            <div class="card-body py-4">

                @if(!empty($apiError))
                    <div class="alert alert-warning small text-start mb-3">
                        <strong>⚠ Demo mode:</strong> API MoMo không trả mã QR — dùng chế độ thử nghiệm.
                        @if(!empty($apiError))
                            <div class="mt-1 text-muted"><small>API: {{ $apiError }}</small></div>
                        @endif
                    </div>
                @endif

                <div class="mb-3">
                    <div class="text-muted small">Khách hàng</div>
                    <div class="fw-bold">{{ $appointment->client_name }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted small">Dịch vụ</div>
                    <div class="fw-semibold">{{ $appointment->service->name ?? 'N/A' }}</div>
                </div>

                <div class="bg-light border rounded p-3 mb-3">
                    <div class="text-muted small">Số tiền cần thanh toán</div>
                    <div class="fs-3 fw-bold text-danger" id="pay-amount-display">{{ number_format($payAmount, 0, ',', '.') }}đ</div>
                </div>

                @if(!empty($qrCodeUrl))
                    <p class="text-muted small mb-2">Quét mã để mở trang thanh toán MoMo (ví điện tử / trình duyệt).</p>
                    <div class="mb-3">
                        <img src="{{ $qrCodeUrl }}" alt="MoMo QR Code" id="qr-image"
                             class="img-fluid border rounded bg-white p-2"
                             style="max-width:280px; transition: opacity 0.3s;">
                    </div>
                @endif

                @if(!empty($momoPayUrl))
                    <a href="{{ $momoPayUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-danger mb-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Mở trang thanh toán MoMo
                    </a>
                @endif

                <div id="payment-status" class="small text-muted mb-2">
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Đang chờ thanh toán...
                </div>

                <div class="text-muted small mb-3">
                    Mã đơn: <code>{{ $orderId }}</code>
                </div>

                <div class="d-flex flex-column gap-2 mt-3">
                    @if(!empty($confirmUrl))
                        <button id="btn-confirm-demo" class="btn btn-success fw-semibold" type="button">
                            <i class="bi bi-check2-circle me-1"></i> Xác nhận thanh toán (thử nghiệm)
                        </button>
                    @endif
                    <a href="{{ route('appointments.pay', $appointment) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại
                    </a>
                </div>

                <div class="mt-4" id="result-area" style="display:none;"></div>
            </div>

            <div class="card-footer text-muted small">
                <i class="bi bi-info-circle me-1"></i>
                Trang này tự động kiểm tra trạng thái mỗi 3 giây. Khi có thanh toán, trạng thái sẽ tự cập nhật.
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const apptId    = {{ Js::from($appointment->id) }};
    const orderId   = {{ Js::from($orderId) }};
    const payAmount = {{ Js::from($payAmount) }};
    const isDemo    = {{ Js::from(!empty($isDemo)) }};
    const confirmUrl = {{ Js::from($confirmUrl ?? '') }};
    const checkInterval = 3000; // 3 giây
    const maxWait = 300;       // 5 phút = 300 giây → auto hủy

    let elapsed = 0;
    let confirmed = false;
    let timedOut = false;

    // Lấy redirect target sau khi thanh toán thành công
    // admin/general/manager → /schedule, employee → /staff/my-schedule
    function getSuccessRedirect() {
        // Đọc role từ thuộc tính body (server render)
        const roleEl = document.body.dataset.staffRole || '';
        const isManager = ['admin', 'general', 'manager'].includes(roleEl.toLowerCase());
        return isManager ? '/schedule' : '/staff/my-schedule';
    }

    function showSuccess(amountFormatted) {
        const statusEl = document.getElementById('payment-status');
        if (statusEl) {
            statusEl.innerHTML = '<span class="text-success fw-bold">✓ Đã thanh toán thành công!</span>';
        }
        const qrEl = document.getElementById('qr-image');
        if (qrEl) qrEl.style.opacity = '0.4';

        const resultArea = document.getElementById('result-area');
        if (resultArea) {
            resultArea.style.display = 'block';
            resultArea.innerHTML = `
                <div class="alert alert-success py-2">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Thanh toán thành công ${isDemo ? '(demo)' : ''} — chuyển trang sau 2s...
                </div>
            `;
        }

        setTimeout(function () {
            const dest = getSuccessRedirect();
            window.location.href = dest + '?payment_success=1&amount=' + encodeURIComponent(amountFormatted);
        }, 2000);
    }

    function showError(msg) {
        const statusEl = document.getElementById('payment-status');
        if (statusEl) statusEl.innerHTML = '<span class="text-danger fw-bold">✗ ' + msg + '</span>';

        setTimeout(function () {
            window.location.href = '/appointments/' + apptId + '/pay?error=' + encodeURIComponent(msg);
        }, 2500);
    }

    // Nhấn nút xác nhận demo → gọi thẳng callback
    var btnConfirm = document.getElementById('btn-confirm-demo');
    if (btnConfirm) {
        btnConfirm.addEventListener('click', function () {
            if (confirmed) return;
            confirmed = true;
            btnConfirm.disabled = true;
            btnConfirm.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang xử lý...';
            window.location.href = confirmUrl;
        });
    }

    // Demo: auto nhấn nút sau 5 giây nếu chưa confirm (cho test nhanh)
    if (isDemo && confirmUrl) {
        setTimeout(function () {
            if (!confirmed) {
                var btn = document.getElementById('btn-confirm-demo');
                if (btn) btn.click();
            }
        }, 5000);
    }

    // Poll kiểm tra trạng thái
    function poll() {
        if (confirmed || timedOut) return;

        elapsed += checkInterval;
        if (elapsed > maxWait * 1000) {
            timedOut = true;
            showError('Hết thời gian chờ thanh toán.');
            return;
        }

        fetch('/appointments/' + apptId + '/pay/momo/status')
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.waiting) {
                    confirmed = true;
                    if (data.status === 'paid') {
                        var formatted = new Intl.NumberFormat('vi-VN').format(data.paid);
                        showSuccess(formatted);
                    } else {
                        showError('Thanh toán bị hủy hoặc thất bại.');
                    }
                    return;
                }
                // Còn đang chờ → thử lại sau
                setTimeout(poll, checkInterval);
            })
            .catch(function () {
                // Lỗi mạng → thử lại
                setTimeout(poll, checkInterval);
            });
    }

    // Bắt đầu polling sau 1 giây
    setTimeout(poll, 1000);

})();
</script>
@endpush