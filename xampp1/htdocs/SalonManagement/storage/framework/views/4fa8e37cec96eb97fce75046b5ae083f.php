<?php $__env->startSection('title', 'Thanh toán đơn hàng - OG Salon'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.payment-method-option { cursor: pointer; }
.payment-method-card { transition: all 0.2s; }
.payment-method-option input:checked + .payment-method-card {
    border-color: #630478 !important;
    background: #f3e8ff;
    color: #630478;
}
.nav-tabs .nav-link { font-weight: 600; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="mb-0"><i class="bi bi-credit-card me-2" style="color:var(--salon)"></i>Thanh toán đơn hàng</h5>
                    <span class="badge bg-<?php echo e($productOrder->payment_status === 'paid' ? 'success' : ($productOrder->payment_status === 'partial' ? 'warning text-dark' : 'danger')); ?>">
                        <?php echo e($productOrder->payment_status === 'paid' ? 'Đã thanh toán' : ($productOrder->payment_status === 'partial' ? 'Thanh toán một phần' : 'Chưa thanh toán')); ?>

                    </span>
                </div>
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><?php echo e(session('error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <?php if(request('payment')): ?>
                        <div class="alert alert-warning">Thanh toán MoMo: <?php echo e(request('payment') === 'cancel' ? 'Đã hủy.' : 'Có lỗi xảy ra.'); ?></div>
                    <?php endif; ?>

                    <div class="mb-4 p-3 rounded" style="background:#f8f9fb;border:1px solid #e9ecef;">
                        <h6 class="mb-3"><i class="bi bi-bag-check me-1"></i>Đơn hàng #<?php echo e($productOrder->id); ?></h6>
                        <p class="mb-1"><strong>Khách:</strong> <?php echo e($productOrder->customer->name ?? '—'); ?></p>
                        <ul class="list-unstyled small mb-0 mt-2">
                            <?php $__currentLoopData = $productOrder->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="d-flex justify-content-between border-bottom py-1">
                                    <span><?php echo e($line->product_name); ?> × <?php echo e($line->quantity); ?></span>
                                    <span><?php echo e(number_format((float)$line->unit_price * $line->quantity, 0, ',', '.')); ?>đ</span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>

                    <div class="mb-4 p-3 rounded" style="background:#fff3cd;border:1px solid #ffeaa7;">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="small text-muted">Tổng tiền</div>
                                <div class="fw-bold fs-5" style="color:var(--salon)"><?php echo e(number_format($totalAmount, 0, ',', '.')); ?>đ</div>
                            </div>
                            <div class="col-4">
                                <div class="small text-muted">Đã thanh toán</div>
                                <div class="fw-bold fs-5 text-success"><?php echo e(number_format($paidAmount, 0, ',', '.')); ?>đ</div>
                            </div>
                            <div class="col-4">
                                <div class="small text-muted">Còn lại</div>
                                <div class="fw-bold fs-5 text-danger"><?php echo e(number_format(max($totalAmount - $paidAmount, 0), 0, ',', '.')); ?>đ</div>
                            </div>
                        </div>
                    </div>

                    <?php if($productOrder->payment_status === 'paid'): ?>
                        <div class="alert alert-success text-center">
                            <i class="bi bi-check-circle-fill me-1"></i> Đơn hàng đã thanh toán đầy đủ. Cảm ơn bạn!
                        </div>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="<?php echo e(route('store.products')); ?>" class="btn btn-salon">Tiếp tục mua sắm</a>
                        </div>
                    <?php else: ?>
                        <ul class="nav nav-tabs mb-3" id="payTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="manual-tab" data-bs-toggle="tab" data-bs-target="#manual-pane" type="button" role="tab">
                                    <i class="bi bi-cash-stack me-1"></i>Tiền mặt / VietQR
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link d-flex align-items-center gap-1" id="momo-tab" data-bs-toggle="tab" data-bs-target="#momo-pane" type="button" role="tab">
                                    <?php if (isset($component)) { $__componentOriginal9681d02ad82275170522f83df4858b22 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9681d02ad82275170522f83df4858b22 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.momo-icon','data' => ['size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('momo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 18]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9681d02ad82275170522f83df4858b22)): ?>
<?php $attributes = $__attributesOriginal9681d02ad82275170522f83df4858b22; ?>
<?php unset($__attributesOriginal9681d02ad82275170522f83df4858b22); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9681d02ad82275170522f83df4858b22)): ?>
<?php $component = $__componentOriginal9681d02ad82275170522f83df4858b22; ?>
<?php unset($__componentOriginal9681d02ad82275170522f83df4858b22); ?>
<?php endif; ?> MoMo
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="manual-pane" role="tabpanel">
                                <form id="payment-form" method="POST" action="<?php echo e(route('product-orders.pay.process', $productOrder)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" id="total-amount" value="<?php echo e($totalAmount); ?>">
                                    <input type="hidden" id="paid-amount-hidden" value="<?php echo e($paidAmount); ?>">
                                    <?php $remaining = max($totalAmount - $paidAmount, 0); ?>
                                    <div class="mb-3">
                                        <label for="paid_amount" class="form-label">Số tiền thanh toán <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="paid_amount" name="paid_amount"
                                            value="<?php echo e($remaining); ?>" min="0" max="<?php echo e($remaining); ?>" step="1000" required>
                                        <small class="text-muted">Còn lại: <strong><?php echo e(number_format($remaining, 0, ',', '.')); ?>đ</strong></small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phương thức</label>
                                        <div class="d-flex gap-3 flex-wrap">
                                            <label class="payment-method-option flex-fill">
                                                <input type="radio" name="payment_method" value="cash" id="method-cash" class="form-check-input me-2" checked>
                                                <span class="payment-method-card p-3 border rounded d-block text-center">
                                                    <i class="bi bi-cash-stack fs-4 d-block mb-1"></i><strong>Tiền mặt</strong>
                                                </span>
                                            </label>
                                            <label class="payment-method-option flex-fill">
                                                <input type="radio" name="payment_method" value="vietqr" id="method-vietqr" class="form-check-input me-2">
                                                <span class="payment-method-card p-3 border rounded d-block text-center">
                                                    <i class="bi bi-qr-code-scan fs-4 d-block mb-1"></i><strong>VietQR</strong>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    <div id="qr-area" class="mb-3 text-center p-4 border rounded" style="display:none;background:#f8f9fb;">
                                        <h6 class="mb-3"><i class="bi bi-qr-code me-1"></i>Quét mã QR</h6>
                                        <img id="qr-image" src="" alt="VietQR" class="img-fluid border rounded" style="max-width:250px;">
                                        <p class="mt-2 mb-0 text-muted small">
                                            <strong>Ngân hàng:</strong> <?php echo e($bankId); ?> | <strong>STK:</strong> <?php echo e($accountNo); ?>

                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <a href="<?php echo e(route('store.products')); ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Cửa hàng</a>
                                        <button type="submit" class="btn btn-salon px-4"><i class="bi bi-check-circle me-1"></i>Xác nhận thanh toán</button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="momo-pane" role="tabpanel">
                                <div id="momo-loading" class="text-center py-4">
                                    <div class="d-flex justify-content-center mb-3"><?php if (isset($component)) { $__componentOriginal9681d02ad82275170522f83df4858b22 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9681d02ad82275170522f83df4858b22 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.momo-icon','data' => ['size' => 56]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('momo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 56]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9681d02ad82275170522f83df4858b22)): ?>
<?php $attributes = $__attributesOriginal9681d02ad82275170522f83df4858b22; ?>
<?php unset($__attributesOriginal9681d02ad82275170522f83df4858b22); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9681d02ad82275170522f83df4858b22)): ?>
<?php $component = $__componentOriginal9681d02ad82275170522f83df4858b22; ?>
<?php unset($__componentOriginal9681d02ad82275170522f83df4858b22); ?>
<?php endif; ?></div>
                                    <h5 class="mb-2">Thanh toán qua MoMo</h5>
                                    <p class="text-muted mb-1">Số tiền cần thanh toán:</p>
                                    <div class="fs-3 fw-bold text-danger mb-3"><?php echo e(number_format($remaining, 0, ',', '.')); ?>đ</div>
                                    <p class="text-muted small mb-3">Sau khi thanh toán xong bạn sẽ quay lại trang sản phẩm.</p>
                                    <button id="btn-generate-momo-qr" type="button" class="btn btn-danger px-5 py-2 fw-bold text-white"
                                            data-po-id="<?php echo e($productOrder->id); ?>">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Mở thanh toán MoMo
                                    </button>
                                    <div class="mt-3">
                                        <a href="<?php echo e(route('product-orders.momo.initiate', $productOrder)); ?>" class="small">Hoặc mở trang MoMo toàn màn hình</a>
                                    </div>
                                </div>
                                <div id="momo-qr-area" style="display:none;">
                                    <div class="text-center">
                                        <img id="momo-qr-image" src="" alt="MoMo QR" class="img-fluid border rounded bg-white p-3 mb-3" style="max-width:280px;">
                                        <a id="momo-pay-link" href="#" target="_blank" rel="noopener" class="btn btn-danger mb-3 d-none">Mở trang thanh toán MoMo</a>
                                        <div class="small text-muted mb-2">Mã đơn: <code id="momo-order-id"></code></div>
                                        <div id="momo-status" class="small text-muted"><span class="spinner-border spinner-border-sm me-1"></span>Đang chờ thanh toán...</div>
                                    </div>
                                    <div class="mt-3 d-flex justify-content-center">
                                        <button id="btn-regenerate-momo-qr" type="button" class="btn btn-outline-secondary btn-sm">Tạo mã mới</button>
                                    </div>
                                </div>
                                <div id="momo-error-area" style="display:none;" class="text-center py-3">
                                    <div class="alert alert-warning"><span id="momo-error-msg"></span></div>
                                    <button id="btn-retry-momo" type="button" class="btn btn-outline-primary btn-sm">Thử lại</button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function poGenerateQR(amount) {
    if (amount <= 0) return;
    const bankID = "<?php echo e($bankId); ?>";
    const accountNo = "<?php echo e($accountNo); ?>";
    const accountName = "<?php echo e($accountName); ?>";
    const description = "Thanh toan don hang OG Salon";
    const qrUrl = `https://img.vietqr.io/image/${bankID}-${accountNo}-compact2.png?amount=${amount}&addInfo=${encodeURIComponent(description)}&accountName=${encodeURIComponent(accountName)}`;
    const el = document.getElementById('qr-image');
    if (el) el.src = qrUrl;
}

document.addEventListener('DOMContentLoaded', function() {
    const totalAmount = parseFloat(document.getElementById('total-amount')?.value || 0);
    const paidAmount = parseFloat(document.getElementById('paid-amount-hidden')?.value || 0);
    const remaining = Math.max(totalAmount - paidAmount, 0);
    const paidAmountInput = document.getElementById('paid_amount');
    const methodCash = document.getElementById('method-cash');
    const methodVietQR = document.getElementById('method-vietqr');
    const vietqrArea = document.getElementById('qr-area');

    methodCash?.addEventListener('change', function() { if (this.checked) vietqrArea.style.display = 'none'; });
    methodVietQR?.addEventListener('change', function() {
        if (this.checked) { vietqrArea.style.display = 'block'; poGenerateQR(parseFloat(paidAmountInput?.value || 0) || remaining); }
    });
    paidAmountInput?.addEventListener('input', function() {
        const val = parseFloat(this.value) || 0;
        if (methodVietQR?.checked) poGenerateQR(val);
    });

    const btnGenerate = document.getElementById('btn-generate-momo-qr');
    const btnRegenerate = document.getElementById('btn-regenerate-momo-qr');
    const btnRetry = document.getElementById('btn-retry-momo');
    const loadingArea = document.getElementById('momo-loading');
    const qrArea = document.getElementById('momo-qr-area');
    const errorArea = document.getElementById('momo-error-area');
    const qrImage = document.getElementById('momo-qr-image');
    const payLink = document.getElementById('momo-pay-link');
    const orderIdEl = document.getElementById('momo-order-id');
    const statusEl = document.getElementById('momo-status');
    const errorMsgEl = document.getElementById('momo-error-msg');
    let pollingTimer = null;
    let pollingCount = 0;
    const MAX_POLLS = 300;

    function getPoId() { return btnGenerate?.dataset.poId || null; }

    function showMoMoView(view) {
        if (!loadingArea) return;
        loadingArea.style.display = 'none';
        if (qrArea) qrArea.style.display = 'none';
        if (errorArea) errorArea.style.display = 'none';
        if (view === 'loading') loadingArea.style.display = 'block';
        else if (view === 'qr' && qrArea) qrArea.style.display = 'block';
        else if (view === 'error' && errorArea) errorArea.style.display = 'block';
    }

    function generateMoMoQR() {
        const poId = getPoId();
        if (!poId) { alert('Không tìm thấy đơn hàng.'); return; }
        showMoMoView('loading');
        clearInterval(pollingTimer);
        pollingCount = 0;
        fetch('/product-orders/' + poId + '/pay/momo/qr', {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
            .then(r => r.json())
            .then(data => {
                if (data.error) {
                    if (errorMsgEl) errorMsgEl.textContent = data.error;
                    showMoMoView('error');
                    return;
                }
                if (data.pay_url) {
                    window.location.href = data.pay_url;
                    return;
                }
                if (data.qr_image_url) {
                    if (qrImage) qrImage.src = data.qr_image_url;
                    if (orderIdEl) orderIdEl.textContent = data.order_id || '';
                    showMoMoView('qr');
                    startPolling(poId);
                }
            })
            .catch(err => {
                if (errorMsgEl) errorMsgEl.textContent = 'Lỗi kết nối';
                showMoMoView('error');
            });
    }

    function startPolling(poId) {
        if (statusEl) statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang chờ thanh toán...';
        pollingTimer = setInterval(function() {
            if (pollingCount >= MAX_POLLS) {
                clearInterval(pollingTimer);
                return;
            }
            pollingCount++;
            fetch('/product-orders/' + poId + '/pay/momo/status', {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
                .then(r => r.json())
                .then(data => {
                    if (!data.waiting) {
                        clearInterval(pollingTimer);
                        if (data.status === 'paid') {
                            if (statusEl) statusEl.innerHTML = '<span class="text-success fw-bold">✓ Đã thanh toán!</span>';
                            setTimeout(function() {
                                window.location.href = '<?php echo e(route("product-orders.pay", $productOrder)); ?>?payment_success=1';
                            }, 1200);
                        }
                    }
                })
                .catch(() => {});
        }, 3000);
    }

    btnGenerate?.addEventListener('click', generateMoMoQR);
    btnRegenerate?.addEventListener('click', generateMoMoQR);
    btnRetry?.addEventListener('click', generateMoMoQR);
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/payments/show-product-order.blade.php ENDPATH**/ ?>