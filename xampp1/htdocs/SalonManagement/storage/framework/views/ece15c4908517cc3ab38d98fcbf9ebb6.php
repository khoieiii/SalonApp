<?php $__env->startSection('title', 'Thanh toán - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>Thanh toán dịch vụ</h5>
                <span class="badge bg-<?php echo e($appointment->payment_status === 'paid' ? 'success' : ($appointment->payment_status === 'partial' ? 'warning text-dark' : 'danger')); ?>">
                    <?php echo e($appointment->payment_status === 'paid' ? 'Đã thanh toán' : ($appointment->payment_status === 'partial' ? 'Thanh toán một phần' : 'Chưa thanh toán')); ?>

                </span>
            </div>
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Thông tin appointment -->
                <div class="mb-4 p-3 rounded" style="background:#f8f9fb;border:1px solid #e9ecef;">
                    <h6 class="mb-3"><i class="bi bi-calendar-event me-1"></i>Thông tin cuộc hẹn</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Khách hàng:</strong> <?php echo e($appointment->client_name); ?></p>
                            <p class="mb-1"><strong>Dịch vụ:</strong> <?php echo e($appointment->service->name ?? 'N/A'); ?></p>
                            <p class="mb-0"><strong>NV phục vụ:</strong> <?php echo e($appointment->staff->name ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Ngày:</strong> <?php echo e($appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A'); ?></p>
                            <p class="mb-1"><strong>Giờ:</strong> <?php echo e(substr((string)$appointment->appointment_time, 0, 5)); ?></p>
                            <p class="mb-0"><strong>Thời lượng:</strong> <?php echo e((int)($appointment->duration ?? 0)); ?> phút</p>
                        </div>
                    </div>
                </div>

                <!-- Thông tin thanh toán -->
                <div class="mb-4 p-3 rounded" style="background:#fff3cd;border:1px solid #ffeaa7;">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="small text-muted">Tổng tiền</div>
                            <div class="fw-bold fs-5 text-primary"><?php echo e(number_format($totalAmount, 0, ',', '.')); ?>đ</div>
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

                <?php if($appointment->payment_status === 'paid'): ?>
                    <div class="alert alert-success text-center">
                        <i class="bi bi-check-circle-fill me-1"></i> Cuộc hẹn này đã được thanh toán đầy đủ.
                    </div>
                    <div class="d-flex justify-content-center">
                        <a href="<?php echo e(route('schedule.index')); ?>" class="btn btn-secondary">Quay lại lịch hẹn</a>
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

                    <div class="tab-content" id="payTabContent">
                        
                        <div class="tab-pane fade show active" id="manual-pane" role="tabpanel" aria-labelledby="manual-tab">
                            <form id="payment-form" method="POST" action="<?php echo e(route('appointments.pay.process', $appointment)); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" id="total-amount" value="<?php echo e($totalAmount); ?>">
                                <input type="hidden" id="paid-amount-hidden" value="<?php echo e($paidAmount); ?>">

                                <div class="mb-3">
                                    <label for="paid_amount" class="form-label">Số tiền thanh toán <span class="text-danger">*</span></label>
                                    <?php
                                        $remaining = max($totalAmount - $paidAmount, 0);
                                    ?>
                                    <input type="number" class="form-control" id="paid_amount" name="paid_amount"
                                        value="<?php echo e($remaining); ?>"
                                        min="0" max="<?php echo e($remaining); ?>" step="1000" required>
                                    <small class="text-muted">Số tiền cần thanh toán: <strong><?php echo e(number_format($remaining, 0, ',', '.')); ?> VND</strong></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phương thức thanh toán <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-3 flex-wrap">
                                        <label class="payment-method-option flex-fill">
                                            <input type="radio" name="payment_method" value="cash" id="method-cash" class="form-check-input me-2" checked>
                                            <span class="payment-method-card p-3 border rounded d-block text-center cursor-pointer">
                                                <i class="bi bi-cash-stack fs-4 d-block mb-1"></i>
                                                <strong>Tiền mặt</strong>
                                            </span>
                                        </label>
                                        <label class="payment-method-option flex-fill">
                                            <input type="radio" name="payment_method" value="vietqr" id="method-vietqr" class="form-check-input me-2">
                                            <span class="payment-method-card p-3 border rounded d-block text-center cursor-pointer">
                                                <i class="bi bi-qr-code-scan fs-4 d-block mb-1"></i>
                                                <strong>VietQR</strong>
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div id="qr-area" class="mb-3 text-center p-4 border rounded" style="display:none;background:#f8f9fb;">
                                    <h6 class="mb-3"><i class="bi bi-qr-code me-1"></i>Quét mã QR để thanh toán</h6>
                                    <img id="qr-image" src="" alt="VietQR Code" class="img-fluid border rounded" style="max-width:250px;">
                                    <p class="mt-2 mb-0 text-muted small">
                                        Sử dụng ứng dụng ngân hàng quét mã QR<br>
                                        <strong>Ngân hàng:</strong> <?php echo e($bankId); ?> | <strong>STK:</strong> <?php echo e($accountNo); ?> | <strong>TK:</strong> <?php echo e($accountName); ?>

                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <a href="<?php echo e(route('schedule.index')); ?>" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left me-1"></i> Quay lại
                                    </a>
                                    <button type="submit" class="btn btn-success px-4" id="confirmPayBtn">
                                        <i class="bi bi-check-circle me-1"></i> Xác nhận thanh toán
                                    </button>
                                </div>
                            </form>
                        </div>

                        
                        <div class="tab-pane fade" id="momo-pane" role="tabpanel" aria-labelledby="momo-tab">
                            
                            
                            <div id="momo-loading" class="text-center py-4">
                                <div class="d-flex justify-content-center mb-3">
                                    <?php if (isset($component)) { $__componentOriginal9681d02ad82275170522f83df4858b22 = $component; } ?>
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
<?php endif; ?>
                                </div>
                                <h5 class="mb-2">Thanh toán qua MoMo</h5>
                                <p class="text-muted mb-1">Số tiền cần thanh toán:</p>
                                <div class="fs-3 fw-bold text-danger mb-3">
                                    <?php echo e(number_format(max($totalAmount - $paidAmount, 0), 0, ',', '.')); ?>đ
                                </div>
                                <p class="text-muted small mb-4">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Nhấn nút bên dưới để mở <strong>trang thanh toán MoMo</strong>.<br>
                                    Sau khi thanh toán xong, bạn sẽ được chuyển hướng về trang lịch hẹn.
                                </p>
                                <button id="btn-generate-momo-qr" type="button"
                                        class="btn btn-danger px-5 py-2 fw-bold text-white"
                                        data-appointment-id="<?php echo e($appointment->id); ?>"
                                        data-remaining="<?php echo e(max($totalAmount - $paidAmount, 0)); ?>">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Mở thanh toán MoMo
                                </button>
                            </div>

                            
                            <div id="momo-qr-area" style="display:none;">
                                <div class="text-center">
                                    <p class="text-muted small mb-2">Quét mã để mở trang thanh toán MoMo (ví điện tử / trình duyệt).</p>
                                    <img id="momo-qr-image" src="" alt="MoMo QR Code"
                                         class="img-fluid border rounded bg-white p-3 mb-3"
                                         style="max-width:280px;">

                                    
                                    <a id="momo-pay-link" href="#" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-danger mb-3 d-none">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Mở trang thanh toán MoMo
                                    </a>

                                    
                                    <div class="small text-muted mb-2">
                                        Mã đơn: <code id="momo-order-id"></code>
                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Trang này tự động kiểm tra trạng thái thanh toán mỗi 3 giây.
                                    </div>
                                    <div id="momo-status" class="mt-2 small text-muted">
                                        <span class="spinner-border spinner-border-sm me-1"></span> Đang chờ thanh toán...
                                    </div>
                                </div>

                                <div class="mt-3 d-flex justify-content-center">
                                    <button id="btn-regenerate-momo-qr" type="button" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Tạo mã mới
                                    </button>
                                </div>
                            </div>

                            
                            <div id="momo-error-area" style="display:none;" class="text-center py-3">
                                <div class="alert alert-warning mb-2">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    <span id="momo-error-msg"></span>
                                </div>
                                <p class="text-muted small mb-0">Vui lòng thử lại hoặc chọn phương thức thanh toán khác.</p>
                                <button id="btn-retry-momo" type="button" class="btn btn-outline-primary btn-sm mt-2">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Thử lại
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.payment-method-option { cursor: pointer; }
.payment-method-card { transition: all 0.2s; }
.payment-method-option input:checked + .payment-method-card {
    border-color: #6366f1 !important;
    background: #eef2ff;
    color: #4f46e5;
}
.nav-tabs .nav-link { font-weight: 600; }
</style>

<script>
function generateQR(amount) {
    if (amount <= 0) return;
    const bankID = "<?php echo e($bankId); ?>";
    const accountNo = "<?php echo e($accountNo); ?>";
    const accountName = "<?php echo e($accountName); ?>";
    const description = "Thanh toan dich vu OG Salon";
    const qrUrl = `https://img.vietqr.io/image/${bankID}-${accountNo}-compact2.png?amount=${amount}&addInfo=${encodeURIComponent(description)}&accountName=${encodeURIComponent(accountName)}`;
    const qrImage = document.getElementById('qr-image');
    if (qrImage) qrImage.src = qrUrl;
}

document.addEventListener('DOMContentLoaded', function() {
    const totalAmount = parseFloat(document.getElementById('total-amount')?.value || 0);
    const paidAmount = parseFloat(document.getElementById('paid-amount-hidden')?.value || 0);
    const remaining = Math.max(totalAmount - paidAmount, 0);
    const paidAmountInput = document.getElementById('paid_amount');
    const methodCash = document.getElementById('method-cash');
    const methodVietQR = document.getElementById('method-vietqr');
    const vietqrArea = document.getElementById('qr-area');

    // Auto generate QR when page loads with vietqr pre-selected
    if (methodVietQR?.checked) {
        vietqrArea.style.display = 'block';
        generateQR(remaining);
    }

    methodCash?.addEventListener('change', function() {
        if (this.checked) { vietqrArea.style.display = 'none'; }
    });

    methodVietQR?.addEventListener('change', function() {
        if (this.checked) {
            vietqrArea.style.display = 'block';
            generateQR(remaining);
        }
    });

    paidAmountInput?.addEventListener('input', function() {
        const val = parseFloat(this.value) || 0;
        if (methodVietQR?.checked) { generateQR(val); }
    });

    // ─── MoMo inline integration ───────────────────────────────────────
    const btnGenerate   = document.getElementById('btn-generate-momo-qr');
    const btnRegenerate = document.getElementById('btn-regenerate-momo-qr');
    const btnRetry      = document.getElementById('btn-retry-momo');
    const loadingArea   = document.getElementById('momo-loading');
    const qrArea        = document.getElementById('momo-qr-area');
    const errorArea     = document.getElementById('momo-error-area');
    const qrImage       = document.getElementById('momo-qr-image');
    const payLink       = document.getElementById('momo-pay-link');
    const orderIdEl     = document.getElementById('momo-order-id');
    const statusEl      = document.getElementById('momo-status');
    const errorMsgEl    = document.getElementById('momo-error-msg');

    let pollingTimer = null;
    let pollingCount = 0;
    const MAX_POLLS = 300; // ~15 phút

    function getApptId() {
        return btnGenerate?.dataset.appointmentId || null;
    }

    function showMoMoView(view) {
        loadingArea.style.display = 'none';
        qrArea.style.display = 'none';
        errorArea.style.display = 'none';
        if (view === 'loading') loadingArea.style.display = 'block';
        else if (view === 'qr') qrArea.style.display = 'block';
        else if (view === 'error') errorArea.style.display = 'block';
    }

    function generateMoMoQR() {
        const apptId = getApptId();
        console.log('[MoMo] generateMoMoQR called, apptId:', apptId);
        if (!apptId) {
            alert('Không tìm thấy ID cuộc hẹn. Vui lòng tải lại trang.');
            return;
        }
        showMoMoView('loading');
        clearTimeout(pollingTimer);
        pollingCount = 0;

        console.log('[MoMo] Fetching QR from:', '/appointments/' + apptId + '/pay/momo/qr');
        fetch('/appointments/' + apptId + '/pay/momo/qr')
            .then(function(r) {
                console.log('[MoMo] Response status:', r.status, 'type:', r.type);
                return r.json();
            })
            .then(function(data) {
                console.log('[MoMo] Response data:', data);
                if (data.error) {
                    if (errorMsgEl) errorMsgEl.textContent = data.error;
                    showMoMoView('error');
                    return;
                }
                // Redirect trực tiếp đến trang thanh toán MoMo
                if (data.pay_url) {
                    window.location.href = data.pay_url;
                } else if (data.qr_image_url) {
                    // Fallback: hiển thị QR nếu không có pay_url
                    if (qrImage) qrImage.src = data.qr_image_url || '';
                    if (orderIdEl) orderIdEl.textContent = data.order_id || '';
                    showMoMoView('qr');
                    startPolling(apptId);
                }
            })
            .catch(function(err) {
                console.error('[MoMo] QR fetch error:', err);
                if (errorMsgEl) errorMsgEl.textContent = 'Lỗi kết nối: ' + err.message;
                showMoMoView('error');
            });
    }

    function startPolling(apptId) {
        if (statusEl) statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang chờ thanh toán...';

        pollingTimer = setInterval(function() {
            if (pollingCount >= MAX_POLLS) {
                clearInterval(pollingTimer);
                if (statusEl) statusEl.innerHTML = '<span class="text-warning">⚠ Hết thời gian chờ. Mã QR có thể đã hết hạn.</span>';
                return;
            }
            pollingCount++;

            fetch('/appointments/' + apptId + '/pay/momo/status')
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (!data.waiting) {
                        clearInterval(pollingTimer);
                        if (data.status === 'paid') {
                            if (statusEl) statusEl.innerHTML = '<span class="text-success fw-bold">✓ Đã thanh toán thành công!</span>';
                            if (qrImage) qrImage.style.opacity = '0.4';
                            var formatted = new Intl.NumberFormat('vi-VN').format(data.paid || 0);
                            setTimeout(function() {
                                window.location.href = '/appointments/' + apptId + '/pay?payment_success=1&amount=' + encodeURIComponent(formatted);
                            }, 1500);
                        } else {
                            if (statusEl) statusEl.innerHTML = '<span class="text-danger">✗ Thanh toán bị hủy hoặc thất bại.</span>';
                        }
                    }
                })
                .catch(function() {});
        }, 3000);
    }

    btnGenerate?.addEventListener('click', function() { console.log('[MoMo] Button clicked!'); generateMoMoQR(); });
    btnRegenerate?.addEventListener('click', function() { console.log('[MoMo] Regenerate clicked!'); generateMoMoQR(); });
    btnRetry?.addEventListener('click', function() { console.log('[MoMo] Retry clicked!'); generateMoMoQR(); });
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/payments/show.blade.php ENDPATH**/ ?>