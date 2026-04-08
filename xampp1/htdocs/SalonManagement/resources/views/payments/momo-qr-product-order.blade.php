@extends('layouts.client')

@section('title', 'Quét QR MoMo - Đơn hàng')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-header text-white d-flex align-items-center justify-content-center gap-2" style="background:#d82d8b;">
                    <x-momo-icon :size="22" />
                    <h5 class="mb-0 text-white">Thanh toán MoMo</h5>
                </div>
                <div class="card-body py-4">
                    @if(!empty($apiError))
                        <div class="alert alert-warning small text-start mb-3">
                            <strong>Demo:</strong> API MoMo không trả QR — chế độ thử nghiệm.
                        </div>
                    @endif
                    <div class="mb-3">
                        <div class="text-muted small">Đơn hàng</div>
                        <div class="fw-bold">#{{ $productOrder->id }}</div>
                    </div>
                    <div class="bg-light border rounded p-3 mb-3">
                        <div class="text-muted small">Số tiền</div>
                        <div class="fs-3 fw-bold text-danger" id="pay-amount-display">{{ number_format($payAmount, 0, ',', '.') }}đ</div>
                    </div>
                    @if(!empty($qrCodeUrl))
                        <p class="text-muted small mb-2">Quét mã để mở trang thanh toán MoMo.</p>
                        <div class="mb-3">
                            <img src="{{ $qrCodeUrl }}" alt="MoMo QR" id="qr-image" class="img-fluid border rounded bg-white p-2" style="max-width:280px;">
                        </div>
                    @endif
                    @if(!empty($momoPayUrl))
                        <a href="{{ $momoPayUrl }}" target="_blank" rel="noopener" class="btn btn-danger mb-3">Mở trang thanh toán MoMo</a>
                    @endif
                    <div id="payment-status" class="small text-muted mb-2">
                        <span class="spinner-border spinner-border-sm me-1"></span> Đang chờ thanh toán...
                    </div>
                    <div class="text-muted small mb-3">Mã đơn: <code>{{ $orderId }}</code></div>
                    @if(!empty($confirmUrl))
                        <button id="btn-confirm-demo" class="btn btn-success fw-semibold mb-2" type="button">
                            <i class="bi bi-check2-circle me-1"></i> Xác nhận (thử nghiệm)
                        </button>
                    @endif
                    <a href="{{ route('product-orders.pay', $productOrder) }}" class="btn btn-outline-secondary btn-sm d-block mx-auto">Quay lại</a>
                    <div class="mt-4" id="result-area" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const poId = {{ Js::from($productOrder->id) }};
    const isDemo = {{ Js::from(!empty($isDemo)) }};
    const confirmUrl = {{ Js::from($confirmUrl ?? '') }};
    let confirmed = false;
    let elapsed = 0;
    const checkInterval = 3000;
    const maxWait = 300000;

    function showSuccess() {
        const statusEl = document.getElementById('payment-status');
        if (statusEl) statusEl.innerHTML = '<span class="text-success fw-bold">✓ Thanh toán thành công!</span>';
        setTimeout(function () {
            window.location.href = '{{ route("store.products") }}?order_paid=1&id=' + poId;
        }, 1500);
    }

    document.getElementById('btn-confirm-demo')?.addEventListener('click', function () {
        if (confirmed || !confirmUrl) return;
        confirmed = true;
        window.location.href = confirmUrl;
    });

    if (isDemo && confirmUrl) {
        setTimeout(function () {
            if (!confirmed) document.getElementById('btn-confirm-demo')?.click();
        }, 5000);
    }

    function poll() {
        if (confirmed) return;
        elapsed += checkInterval;
        if (elapsed > maxWait) return;
        fetch('/product-orders/' + poId + '/pay/momo/status', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                if (!data.waiting && data.status === 'paid') {
                    confirmed = true;
                    showSuccess();
                    return;
                }
                setTimeout(poll, checkInterval);
            })
            .catch(() => setTimeout(poll, checkInterval));
    }
    setTimeout(poll, 1000);
})();
</script>
@endpush
