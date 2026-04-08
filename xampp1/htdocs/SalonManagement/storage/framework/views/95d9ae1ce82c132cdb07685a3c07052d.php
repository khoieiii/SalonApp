<?php $__env->startSection('title', 'Chi tiết cuộc hẹn - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12 mb-3">
        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Thông tin cuộc hẹn -->
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Chi tiết cuộc hẹn</h5>
                <?php
                    $statusConfig = [
                        'pending' => ['class' => 'bg-warning text-dark', 'label' => 'Đang chờ'],
                        'confirmed' => ['class' => 'bg-info', 'label' => 'Đã xác nhận'],
                        'processing' => ['class' => 'bg-primary', 'label' => 'Đang làm'],
                        'completed' => ['class' => 'bg-success', 'label' => 'Đã hoàn thành'],
                        'cancelled' => ['class' => 'bg-secondary', 'label' => 'Đã hủy'],
                    ];
                    $status = $statusConfig[$appointment->status] ?? ['class' => 'bg-secondary', 'label' => $appointment->status];
                ?>
                <span class="badge <?php echo e($status['class']); ?> fs-6"><?php echo e($status['label']); ?></span>
            </div>
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <div class="row g-3">
                    <!-- Dịch vụ -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border">
                            <h6 class="fw-bold mb-2 text-muted"><i class="bi bi-scissors me-1"></i>Dịch vụ</h6>
                            <p class="mb-1 fw-bold fs-5"><?php echo e($appointment->service->name ?? 'Dịch vụ'); ?></p>
                            <?php if($appointment->services->count() > 1): ?>
                                <small class="text-muted">+<?php echo e($appointment->services->count() - 1); ?> dịch vụ khác</small>
                            <?php endif; ?>
                            <div class="mt-2">
                                <span class="badge bg-light text-dark"><?php echo e((int)($appointment->duration ?? 0)); ?> phút</span>
                                <span class="badge bg-danger"><?php echo e(number_format($appointment->amount ?? 0, 0, ',', '.')); ?>đ</span>
                            </div>
                        </div>
                    </div>

                    <!-- Ngày giờ -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border">
                            <h6 class="fw-bold mb-2 text-muted"><i class="bi bi-calendar-event me-1"></i>Ngày & Giờ</h6>
                            <p class="mb-1 fw-bold">
                                <?php echo e($appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A'); ?>

                            </p>
                            <p class="mb-0 text-muted"><?php echo e(substr((string)$appointment->appointment_time, 0, 5)); ?></p>
                        </div>
                    </div>

                    <!-- Khách hàng -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border">
                            <h6 class="fw-bold mb-2 text-muted"><i class="bi bi-person me-1"></i>Khách hàng</h6>
                            <p class="mb-1 fw-bold"><?php echo e($appointment->client_name); ?></p>
                            <p class="mb-0 text-muted">
                                <i class="bi bi-telephone me-1"></i><?php echo e($appointment->customer?->phone ?? 'Chưa có'); ?>

                            </p>
                            <?php if($appointment->customer): ?>
                                <a href="<?php echo e(route('clients.show', $appointment->customer)); ?>" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i>Xem chi tiết KH
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Nhân viên -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border">
                            <h6 class="fw-bold mb-2 text-muted"><i class="bi bi-person-badge me-1"></i>Nhân viên</h6>
                            <p class="mb-1 fw-bold"><?php echo e($appointment->staff->name ?? 'Chưa phân công'); ?></p>
                            <p class="mb-0 text-muted"><?php echo e($appointment->staff->specialty ?? ''); ?></p>
                        </div>
                    </div>

                    <!-- Thanh toán -->
                    <div class="col-12">
                        <div class="p-3 rounded-3" style="background:#fff3cd;">
                            <h6 class="fw-bold mb-3"><i class="bi bi-credit-card me-1"></i>Thông tin thanh toán</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Tổng tiền</small>
                                    <strong class="fs-5 text-danger"><?php echo e(number_format($appointment->amount ?? 0, 0, ',', '.')); ?>đ</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Đã thanh toán</small>
                                    <strong class="fs-5 text-success"><?php echo e(number_format($appointment->paid_amount ?? 0, 0, ',', '.')); ?>đ</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Còn lại</small>
                                    <strong class="fs-5 text-warning"><?php echo e(number_format(max(($appointment->amount ?? 0) - ($appointment->paid_amount ?? 0), 0), 0, ',', '.')); ?>đ</strong>
                                </div>
                            </div>
                            <div class="mt-2">
                                <?php
                                    $paymentStatus = [
                                        'paid' => ['class' => 'bg-success', 'label' => 'Đã thanh toán đủ'],
                                        'partial' => ['class' => 'bg-warning text-dark', 'label' => 'Thanh toán một phần'],
                                        'unpaid' => ['class' => 'bg-danger', 'label' => 'Chưa thanh toán'],
                                    ];
                                    $payment = $paymentStatus[$appointment->payment_status] ?? ['class' => 'bg-secondary', 'label' => $appointment->payment_status];
                                ?>
                                <span class="badge <?php echo e($payment['class']); ?>"><?php echo e($payment['label']); ?></span>
                                <?php if($appointment->payment_method): ?>
                                    <span class="badge bg-light text-dark ms-1"><?php echo e(strtoupper($appointment->payment_method)); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Ghi chú -->
                    <?php if($appointment->note): ?>
                    <div class="col-12">
                        <div class="p-3 rounded-3 border">
                            <h6 class="fw-bold mb-2"><i class="bi bi-chat-left-text me-1"></i>Ghi chú</h6>
                            <p class="mb-0 text-muted"><?php echo e($appointment->note); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Hành động -->
                <div class="mt-4 d-flex gap-2 flex-wrap">
                    <?php if($appointment->payment_status !== 'paid'): ?>
                        <a href="<?php echo e(route('appointments.pay', $appointment)); ?>" class="btn btn-success">
                            <i class="bi bi-credit-card me-1"></i>Thanh toán
                        </a>
                    <?php endif; ?>

                    <form id="statusUpdateForm" method="POST" action="/staff/appointments/<?php echo e($appointment->id); ?>/status" class="d-flex gap-2">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <select name="status" class="form-select">
                            <option value="pending" <?php echo e($appointment->status === 'pending' ? 'selected' : ''); ?>>Đang chờ</option>
                            <option value="processing" <?php echo e($appointment->status === 'processing' ? 'selected' : ''); ?>>Đang làm</option>
                            <option value="completed" <?php echo e($appointment->status === 'completed' ? 'selected' : ''); ?>>Đã hoàn thành</option>
                        </select>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check me-1"></i>Cập nhật
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hình ảnh -->
        <div class="card shadow mt-4" id="images-section">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-images me-2"></i>Hình ảnh kết quả</h5>
                <span class="badge bg-secondary"><?php echo e($appointment->images->count()); ?> ảnh</span>
            </div>
            <div class="card-body">
                <?php if($appointment->images->count() > 0): ?>
                    <div class="row g-2" id="staffImageGallery">
                        <?php $__currentLoopData = $appointment->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-3 col-4" data-image-id="<?php echo e($image->id); ?>">
                                <div class="position-relative rounded overflow-hidden border" style="aspect-ratio:1;">
                                    <img src="<?php echo e($image->url); ?>" alt="<?php echo e($image->caption ?? 'Hình ảnh'); ?>"
                                         class="w-100 h-100" style="object-fit:cover; cursor:pointer;"
                                         onclick="previewImage('<?php echo e($image->url); ?>')">
                                    <button type="button" class="position-absolute top-0 end-0 bg-danger border-0 text-white rounded-start p-1"
                                            style="font-size:12px; line-height:1;" onclick="deleteStaffImage(<?php echo e($image->id); ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <?php if($image->caption): ?>
                                        <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white small p-1">
                                            <?php echo e(Str::limit($image->caption, 20)); ?>

                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-image fs-1 opacity-25"></i>
                        <p class="mb-0 mt-2">Chưa có hình ảnh nào</p>
                    </div>
                <?php endif; ?>

                <!-- Upload Zone -->
                <div class="mt-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-camera me-1"></i>Upload hình ảnh mới</h6>
                    <form id="staffUploadForm" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="upload-zone p-4 text-center mb-3 border rounded-3" id="staffUploadZone"
                             style="border:2px dashed #d4a0e0; background:#faf5ff; cursor:pointer;">
                            <input type="file" id="staffImageInput" name="images[]" accept="image/*" multiple class="d-none">
                            <div class="mb-2" style="font-size:2rem; color:#630478; opacity:.6;">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </div>
                            <p class="mb-1 fw-semibold">Click hoặc kéo thả hình ảnh vào đây</p>
                            <small class="text-muted">Hỗ trợ: JPG, PNG, GIF, WebP (tối đa 5MB)</small>
                        </div>

                        <div id="staffPreviewContainer" class="d-flex gap-2 flex-wrap mb-3" style="display:none;"></div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Loại hình ảnh</label>
                                <select name="image_type" class="form-select">
                                    <option value="result">Kết quả</option>
                                    <option value="before">Trước khi làm</option>
                                    <option value="after">Sau khi làm</option>
                                    <option value="other">Khác</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Mô tả (tuỳ chọn)</label>
                                <input type="text" name="caption" class="form-control" placeholder="VD: Kiểu tóc mới...">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100" id="staffUploadBtn" disabled>
                                    <i class="bi bi-upload me-1"></i>Upload
                                </button>
                            </div>
                        </div>
                    </form>

                    <div id="staffUploadStatus" class="mt-3" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar - Lịch sử khách hàng -->
    <div class="col-lg-4">
        <?php if($appointment->customer): ?>
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Thông tin khách hàng</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                         style="width:60px;height:60px;font-size:1.5rem;">
                        <?php echo e(strtoupper(substr($appointment->customer->name, 0, 1))); ?>

                    </div>
                    <h5 class="mt-2 mb-1"><?php echo e($appointment->customer->name); ?></h5>
                    <p class="text-muted small mb-0"><?php echo e($appointment->customer->email); ?></p>
                </div>

                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted"><i class="bi bi-telephone me-2"></i>Điện thoại</td>
                        <td class="fw-semibold"><?php echo e($appointment->customer->phone); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted"><i class="bi bi-geo-alt me-2"></i>Địa chỉ</td>
                        <td><?php echo e($appointment->customer->address ?? 'Chưa cập nhật'); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted"><i class="bi bi-calendar-check me-2"></i>Tổng lượt đặt</td>
                        <td><span class="badge bg-primary"><?php echo e($appointment->customer->appointments->count()); ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted"><i class="bi bi-currency-dollar me-2"></i>Tổng chi tiêu</td>
                        <td><strong class="text-success"><?php echo e(number_format($appointment->customer->appointments->sum('paid_amount'), 0, ',', '.')); ?>đ</strong></td>
                    </tr>
                </table>

                <div class="d-grid">
                    <a href="<?php echo e(route('clients.show', $appointment->customer)); ?>" class="btn btn-outline-primary">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Xem trang khách hàng
                    </a>
                </div>
            </div>
        </div>

        <!-- Lịch sử sử dụng dịch vụ -->
        <div class="card shadow mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Lịch sử sử dụng dịch vụ</h6>
            </div>
            <div class="card-body p-0">
                <?php if($customerHistory->count() > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php $__currentLoopData = $customerHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="list-group-item px-3 py-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong><?php echo e($history->service->name ?? 'Dịch vụ'); ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo e($history->appointment_date ? \Carbon\Carbon::parse($history->appointment_date)->format('d/m/Y') : ''); ?>

                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <?php
                                            $histStatus = [
                                                'completed' => ['class' => 'bg-success', 'label' => 'Xong'],
                                                'processing' => ['class' => 'bg-primary', 'label' => 'Làm'],
                                                'pending' => ['class' => 'bg-warning text-dark', 'label' => 'Chờ'],
                                            ];
                                            $hs = $histStatus[$history->status] ?? ['class' => 'bg-secondary', 'label' => $history->status];
                                        ?>
                                        <span class="badge <?php echo e($hs['class']); ?>"><?php echo e($hs['label']); ?></span>
                                        <?php if($history->images->count() > 0): ?>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-images"></i> <?php echo e($history->images->count()); ?> ảnh
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <p class="mb-0 small">Đây là lần đầu khách sử dụng dịch vụ.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="card shadow">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-person-x fs-1 opacity-25"></i>
                <p class="mt-2 mb-0">Khách hàng chưa có tài khoản<br><small>(Đặt lịch không cần đăng nhập)</small></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Thống kê nhanh -->
        <div class="card shadow mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Thống kê</h6>
            </div>
            <div class="card-body">
                <?php
                    $totalAppts = $appointment->customer ? $appointment->customer->appointments->count() : 0;
                    $completedAppts = $appointment->customer ? $appointment->customer->appointments->where('status', 'completed')->count() : 0;
                    $totalImages = $appointment->customer ? $appointment->customer->appointments->sum(fn($a) => $a->images->count()) : 0;
                ?>
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="p-2 rounded bg-light">
                            <div class="fw-bold fs-4 text-primary"><?php echo e($totalAppts); ?></div>
                            <small class="text-muted">Lượt đặt</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded bg-light">
                            <div class="fw-bold fs-4 text-success"><?php echo e($completedAppts); ?></div>
                            <small class="text-muted">Hoàn thành</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded bg-light">
                            <div class="fw-bold fs-4 text-info"><?php echo e($totalImages); ?></div>
                            <small class="text-muted">Hình ảnh</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xem hình ảnh</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="previewImageSrc" src="" alt="Preview" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const appointmentId = <?php echo e($appointment->id); ?>;

// Image upload handling
const uploadZone = document.getElementById('staffUploadZone');
const imageInput = document.getElementById('staffImageInput');
const previewContainer = document.getElementById('staffPreviewContainer');
const uploadBtn = document.getElementById('staffUploadBtn');

uploadZone?.addEventListener('click', () => imageInput?.click());

uploadZone?.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadZone.classList.add('border-primary');
});

uploadZone?.addEventListener('dragleave', () => {
    uploadZone.classList.remove('border-primary');
});

uploadZone?.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadZone.classList.remove('border-primary');
    if (e.dataTransfer.files.length > 0) {
        imageInput.files = e.dataTransfer.files;
        handleFiles(e.dataTransfer.files);
    }
});

imageInput?.addEventListener('change', (e) => handleFiles(e.target.files));

function handleFiles(files) {
    if (files.length === 0) return;

    previewContainer.innerHTML = '';
    previewContainer.style.display = 'flex';

    Array.from(files).forEach(file => {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = (e) => {
            const div = document.createElement('div');
            div.style.cssText = 'position:relative;width:80px;height:80px;';
            div.innerHTML = `
                <img src="${e.target.result}" class="rounded" style="width:100%;height:100%;object-fit:cover;">
                <button type="button" class="position-absolute top-0 end-0 bg-danger border-0 text-white rounded-circle p-1"
                        style="width:22px;height:22px;font-size:12px;line-height:1;" onclick="removePreview(this)">×</button>
            `;
            previewContainer.appendChild(div);
        };
        reader.readAsDataURL(file);
    });

    if (uploadBtn) uploadBtn.disabled = false;
}

function removePreview(btn) {
    btn.closest('div').remove();
    if (previewContainer.children.length === 0) {
        previewContainer.style.display = 'none';
        if (uploadBtn) uploadBtn.disabled = true;
    }
}

// Upload form submit
document.getElementById('staffUploadForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(e.target);
    const submitBtn = document.getElementById('staffUploadBtn');
    const statusDiv = document.getElementById('staffUploadStatus');

    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang upload...';
    }

    try {
        const response = await fetch(`/staff/appointments/${appointmentId}/upload`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            }
        });

        const data = await response.json();

        if (data.success) {
            if (statusDiv) {
                statusDiv.style.display = 'block';
                statusDiv.innerHTML = `<div class="alert alert-success mb-0"><i class="bi bi-check-circle me-1"></i>${data.message}</div>`;
            }

            // Reload page after 1.5s to show new images
            setTimeout(() => window.location.reload(), 1500);
        } else {
            throw new Error(data.error || 'Upload thất bại');
        }
    } catch (error) {
        if (statusDiv) {
            statusDiv.style.display = 'block';
            statusDiv.innerHTML = `<div class="alert alert-danger mb-0"><i class="bi bi-exclamation-triangle me-1"></i>${error.message}</div>`;
        }
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-upload me-1"></i>Upload';
        }
    }
});

// Status update form
document.getElementById('statusUpdateForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(e.target);
    const submitBtn = e.target.querySelector('button[type="submit"]');

    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang cập nhật...';
    }

    try {
        const response = await fetch(e.target.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            }
        });

        const data = await response.json();

        if (data.success || response.ok) {
            alert('Cập nhật trạng thái thành công!');
            location.reload();
        } else {
            throw new Error(data.message || data.error || 'Cập nhật thất bại');
        }
    } catch (error) {
        alert('Lỗi: ' + error.message);
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check me-1"></i>Cập nhật';
        }
    }
});

// Delete image
async function deleteStaffImage(imageId) {
    if (!confirm('Bạn có chắc muốn xóa hình ảnh này?')) return;

    try {
        const response = await fetch(`/staff/appointments/${appointmentId}/images/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            }
        });

        const data = await response.json();

        if (data.success) {
            // Remove from gallery
            const item = document.querySelector(`[data-image-id="${imageId}"]`);
            if (item) item.remove();
            alert(data.message);
        } else {
            throw new Error(data.error || 'Xóa thất bại');
        }
    } catch (error) {
        alert('Lỗi: ' + error.message);
    }
}

// Preview image
function previewImage(url) {
    const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
    document.getElementById('previewImageSrc').src = url;
    modal.show();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/staff/appointments/show.blade.php ENDPATH**/ ?>