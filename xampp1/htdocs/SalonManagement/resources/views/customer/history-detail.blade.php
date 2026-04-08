<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết lịch hẹn – OG Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --salon: #630478; }
        body { background: #f8f5ff; scroll-behavior: smooth; }
        .btn-salon { background: var(--salon); color: #fff; }
        .btn-salon:hover { background: #4a0359; color: #fff; }
        .btn-outline-salon { border-color: var(--salon); color: var(--salon); }
        .btn-outline-salon:hover { background: var(--salon); color: #fff; }
        .navbar-brand { color: var(--salon) !important; font-size: 1.3rem; }
        .nav-link:hover { color: var(--salon) !important; }
        .detail-card { border-radius: 20px; box-shadow: 0 8px 32px rgba(99,4,120,.1); }
        .brand-bar { background: var(--salon); color: white; border-radius: 20px 20px 0 0; }
        .image-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px; }
        .gallery-item { position: relative; border-radius: 12px; overflow: hidden; }
        .gallery-item img { width: 100%; height: 140px; object-fit: cover; transition: transform .3s; }
        .gallery-item:hover img { transform: scale(1.05); }
        .gallery-item .delete-btn { position: absolute; top: 6px; right: 6px; background: rgba(220,53,69,.85); color: #fff; border: none; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; cursor: pointer; opacity: 0; transition: opacity .2s; font-size: .75rem; }
        .gallery-item:hover .delete-btn { opacity: 1; }
        .upload-zone { border: 2px dashed #d4a0e0; border-radius: 16px; background: #faf5ff; transition: all .2s; cursor: pointer; }
        .upload-zone:hover, .upload-zone.dragover { border-color: var(--salon); background: #f0e8f4; }
        .upload-zone .upload-icon { font-size: 2.5rem; color: var(--salon); opacity: .6; }
        .fab-phone { position: fixed; bottom: 28px; right: 28px; z-index: 1050; display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; background: var(--salon); color: #fff; border-radius: 50%; text-decoration: none; box-shadow: 0 4px 20px rgba(99,4,120,.35); font-size: 1.25rem; }
        .fab-phone:hover { background: #4a0359; color: #fff; }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('store.home') }}">
            <i class="bi bi-scissors me-1" style="color:var(--salon)"></i>Salon Store
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('store.home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('store.home') }}#services">Services</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('customer.history') }}">Lịch sử</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <a href="{{ route('customer.profile') }}" class="btn btn-sm btn-outline-salon rounded-pill">
                    <i class="bi bi-person-circle me-1"></i>Tài khoản
                </a>
                <a href="{{ route('store.book') }}" class="btn btn-sm btn-outline-salon rounded-pill">
                    <i class="bi bi-plus-circle me-1"></i>Đặt lịch mới
                </a>
                <form method="POST" action="{{ route('customer.logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container py-5">
    <!-- Back button -->
    <div class="mb-4 d-flex flex-wrap gap-2">
        <a href="{{ route('customer.profile') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-person me-1"></i>Về trang tài khoản
        </a>
        <a href="{{ route('customer.history') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i>Quay lại lịch sử
        </a>
    </div>

    <div class="row g-4">
        <!-- Thông tin cuộc hẹn -->
        <div class="col-lg-8">
            <div class="detail-card card border-0 bg-white">
                <div class="brand-bar p-4">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-calendar-check me-2"></i>Chi tiết cuộc hẹn</h4>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="row g-4">
                        <!-- Service Info -->
                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background:#f8f5ff;">
                                <h6 class="fw-bold mb-2" style="color:var(--salon)"><i class="bi bi-scissors me-1"></i>Dịch vụ</h6>
                                <p class="mb-1 fw-bold fs-5">{{ $appointment->service->name ?? 'Dịch vụ' }}</p>
                                @if($appointment->services->count() > 1)
                                    <small class="text-muted">+ {{ $appointment->services->count() - 1 }} dịch vụ khác</small>
                                @endif
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background:#f8f5ff;">
                                <h6 class="fw-bold mb-2" style="color:var(--salon)"><i class="bi bi-info-circle me-1"></i>Trạng thái</h6>
                                @php
                                    $statusConfig = [
                                        'pending' => ['class' => 'bg-warning text-dark', 'label' => 'Đang chờ'],
                                        'confirmed' => ['class' => 'bg-info', 'label' => 'Đã xác nhận'],
                                        'in_progress' => ['class' => 'bg-primary', 'label' => 'Đang thực hiện'],
                                        'completed' => ['class' => 'bg-success', 'label' => 'Hoàn thành'],
                                        'checked_out' => ['class' => 'bg-success', 'label' => 'Đã check-out'],
                                        'cancelled' => ['class' => 'bg-secondary', 'label' => 'Đã hủy'],
                                    ];
                                    $status = $statusConfig[$appointment->status] ?? ['class' => 'bg-secondary', 'label' => $appointment->status];
                                @endphp
                                <span class="badge {{ $status['class'] }} fs-6">{{ $status['label'] }}</span>
                            </div>
                        </div>

                        <!-- Date & Time -->
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border">
                                <h6 class="fw-bold mb-2"><i class="bi bi-calendar-event me-1" style="color:var(--salon)"></i>Ngày & Giờ</h6>
                                <p class="mb-1"><strong>{{ $appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A' }}</strong></p>
                                <p class="mb-0 text-muted">{{ substr((string)$appointment->appointment_time, 0, 5) }} - Thời lượng: {{ (int)($appointment->duration ?? 0) }} phút</p>
                            </div>
                        </div>

                        <!-- Staff -->
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border">
                                <h6 class="fw-bold mb-2"><i class="bi bi-person-badge me-1" style="color:var(--salon)"></i>Nhân viên</h6>
                                <p class="mb-1"><strong>{{ $appointment->staff->name ?? 'Chưa phân công' }}</strong></p>
                                <p class="mb-0 text-muted">{{ $appointment->staff->specialty ?? '' }}</p>
                            </div>
                        </div>

                        <!-- Payment Info -->
                        <div class="col-12">
                            <div class="p-3 rounded-3" style="background:#fff3cd;">
                                <h6 class="fw-bold mb-3"><i class="bi bi-credit-card me-1" style="color:var(--salon)"></i>Thông tin thanh toán</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Tổng tiền</small>
                                        <strong class="fs-5 text-danger">{{ number_format($appointment->amount ?? 0, 0, ',', '.') }}đ</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Đã thanh toán</small>
                                        <strong class="fs-5 text-success">{{ number_format($appointment->paid_amount ?? 0, 0, ',', '.') }}đ</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Còn lại</small>
                                        <strong class="fs-5 text-warning">{{ number_format(max(($appointment->amount ?? 0) - ($appointment->paid_amount ?? 0), 0), 0, ',', '.') }}đ</strong>
                                    </div>
                                </div>
                                @php
                                    $paymentStatus = [
                                        'paid' => ['class' => 'bg-success', 'label' => 'Đã thanh toán đủ'],
                                        'partial' => ['class' => 'bg-warning text-dark', 'label' => 'Thanh toán một phần'],
                                        'unpaid' => ['class' => 'bg-danger', 'label' => 'Chưa thanh toán'],
                                    ];
                                    $payment = $paymentStatus[$appointment->payment_status] ?? ['class' => 'bg-secondary', 'label' => $appointment->payment_status];
                                @endphp
                                <div class="mt-2">
                                    <span class="badge {{ $payment['class'] }}">{{ $payment['label'] }}</span>
                                    @if($appointment->payment_method)
                                        <span class="badge bg-light text-dark ms-1">{{ strtoupper($appointment->payment_method) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Note -->
                        @if($appointment->note)
                        <div class="col-12">
                            <div class="p-3 rounded-3 border">
                                <h6 class="fw-bold mb-2"><i class="bi bi-chat-left-text me-1" style="color:var(--salon)"></i>Ghi chú</h6>
                                <p class="mb-0 text-muted">{{ $appointment->note }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Images & Upload -->
        <div class="col-lg-4">
            <!-- Hình ảnh -->
            <div class="card border-0 mb-4" style="border-radius:16px; box-shadow:0 4px 20px rgba(99,4,120,.08);">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-images me-1" style="color:var(--salon)"></i>Hình ảnh kết quả</h6>

                    @if($appointment->images->count() > 0)
                        <div class="image-gallery mb-3" id="imageGallery">
                            @foreach($appointment->images as $image)
                                <div class="gallery-item" data-image-id="{{ $image->id }}">
                                    <a href="{{ $image->url }}" target="_blank" data-bs-toggle="lightbox">
                                        <img src="{{ $image->url }}" alt="{{ $image->caption ?? 'Hình ảnh' }}">
                                    </a>
                                    <button type="button" class="delete-btn" onclick="deleteImage({{ $image->id }})" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-image fs-1 opacity-25"></i>
                            <p class="mb-0 small">Chưa có hình ảnh nào</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Upload Section -->
            @if(in_array($appointment->status, ['completed', 'checked_out']))
                <div id="upload" class="card border-0" style="border-radius:16px; box-shadow:0 4px 20px rgba(99,4,120,.08);">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-camera me-1" style="color:var(--salon)"></i>Upload hình ảnh</h6>
                        <p class="text-muted small mb-3">Chia sẻ hình ảnh sau khi sử dụng dịch vụ để lưu lại kỷ niệm!</p>

                        <form id="uploadForm" enctype="multipart/form-data">
                            @csrf
                            <div class="upload-zone p-4 text-center mb-3" id="uploadZone">
                                <input type="file" id="imageInput" name="images[]" accept="image/*" multiple class="d-none">
                                <div class="upload-icon mb-2"><i class="bi bi-cloud-arrow-up"></i></div>
                                <p class="mb-1 fw-semibold">Click hoặc kéo thả hình ảnh vào đây</p>
                                <small class="text-muted">Hỗ trợ: JPG, PNG, GIF, WebP (tối đa 5MB)</small>
                            </div>

                            <div id="previewContainer" class="d-flex gap-2 flex-wrap mb-3" style="display:none;"></div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Loại hình ảnh</label>
                                <select name="image_type" class="form-select">
                                    <option value="result">Kết quả</option>
                                    <option value="before">Trước khi làm</option>
                                    <option value="after">Sau khi làm</option>
                                    <option value="other">Khác</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Mô tả (tuỳ chọn)</label>
                                <input type="text" name="caption" class="form-control" placeholder="VD: Kiểu tóc mới...">
                            </div>

                            <button type="submit" class="btn btn-salon w-100 rounded-pill" id="uploadBtn" disabled>
                                <i class="bi bi-upload me-1"></i>Upload hình ảnh
                            </button>
                        </form>

                        <div id="uploadStatus" class="mt-3" style="display:none;"></div>
                    </div>
                </div>
            @else
                <div class="card border-0" style="border-radius:16px; box-shadow:0 4px 20px rgba(99,4,120,.08);">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-lock fs-3 text-muted mb-2"></i>
                        <p class="text-muted small mb-0">Hình ảnh sẽ có thể upload sau khi dịch vụ hoàn thành.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="py-3 text-center text-muted small border-top mt-5">© {{ date('Y') }} OG Salon Store. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const appointmentId = {{ $appointment->id }};
    const uploadZone = document.getElementById('uploadZone');
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('previewContainer');
    const uploadBtn = document.getElementById('uploadBtn');
    const uploadStatus = document.getElementById('uploadStatus');

    // Click to select file
    uploadZone?.addEventListener('click', () => imageInput?.click());

    // Drag and drop
    uploadZone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });

    uploadZone?.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });

    uploadZone?.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            imageInput.files = e.dataTransfer.files;
            handleFiles(e.dataTransfer.files);
        }
    });

    // Handle file selection
    imageInput?.addEventListener('change', (e) => {
        handleFiles(e.target.files);
    });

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
                    <button type="button" class="position-absolute top-0 end-0 bg-danger border-0 text-white rounded-circle p-1" style="width:22px;height:22px;line-height:1;font-size:10px;" onclick="removePreview(this, '${file.name}')">×</button>
                `;
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        });

        if (uploadBtn) uploadBtn.disabled = false;
    }

    function removePreview(btn, fileName) {
        btn.closest('div').remove();
        // Create new FileList without the removed file
        if (previewContainer.children.length === 0) {
            previewContainer.style.display = 'none';
            if (uploadBtn) uploadBtn.disabled = true;
        }
    }

    // Upload form submit
    document.getElementById('uploadForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(e.target);
        const submitBtn = document.getElementById('uploadBtn');

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang upload...';
        }

        try {
            const response = await fetch(`/customer/appointments/${appointmentId}/upload`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                }
            });

            const data = await response.json();

            if (data.success) {
                // Show success message
                if (uploadStatus) {
                    uploadStatus.style.display = 'block';
                    uploadStatus.innerHTML = `<div class="alert alert-success mb-0"><i class="bi bi-check-circle me-1"></i>${data.message}</div>`;
                }

                // Refresh page after 1.5s
                setTimeout(() => window.location.reload(), 1500);
            } else {
                throw new Error(data.error || 'Upload thất bại');
            }
        } catch (error) {
            if (uploadStatus) {
                uploadStatus.style.display = 'block';
                uploadStatus.innerHTML = `<div class="alert alert-danger mb-0"><i class="bi bi-exclamation-triangle me-1"></i>${error.message}</div>`;
            }
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-upload me-1"></i>Upload hình ảnh';
            }
        }
    });

    // Delete image
    async function deleteImage(imageId) {
        if (!confirm('Bạn có chắc muốn xóa hình ảnh này?')) return;

        try {
            const response = await fetch(`/customer/appointments/${appointmentId}/images/${imageId}`, {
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

                // Show success
                alert(data.message);
            } else {
                throw new Error(data.error || 'Xóa thất bại');
            }
        } catch (error) {
            alert('Lỗi: ' + error.message);
        }
    }
</script>

<a href="tel:0703590420" class="fab-phone" title="Gọi ngay: 0703 590 420">
    <i class="bi bi-telephone-fill"></i>
</a>

</body>
</html>
