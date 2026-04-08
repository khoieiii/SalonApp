@extends('layouts.app')

@section('title', 'Thêm sản phẩm - OG Salon')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h2 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Thêm sản phẩm mới</h2>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<div class="row g-4">
    {{-- Left: form --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" id="productForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required maxlength="255" placeholder="VD: Dầu gội Dove Smooth & Shine">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="">-- Chọn --</option>
                                <option value="hair" {{ old('category')=='hair'?'selected':'' }}>Tóc</option>
                                <option value="nail" {{ old('category')=='nail'?'selected':'' }}>Nail</option>
                                <option value="skincare" {{ old('category')=='skincare'?'selected':'' }}>Chăm sóc da</option>
                                <option value="accessory" {{ old('category')=='accessory'?'selected':'' }}>Phụ kiện</option>
                                <option value="other" {{ old('category')=='other'?'selected':'' }}>Khác</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Mô tả</label>
                            <textarea name="description" class="form-control" rows="3" maxlength="2000" placeholder="Mô tả chi tiết sản phẩm…">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Thương hiệu</label>
                            <input type="text" name="brand" value="{{ old('brand') }}" class="form-control" maxlength="255" placeholder="VD: Dove, OPI, MAC…">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="price" value="{{ old('price') }}" class="form-control" min="0" step="1000" required placeholder="0">
                                <span class="input-group-text">đ</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Đơn vị</label>
                            <input type="text" name="unit" value="{{ old('unit', 'cái') }}" class="form-control" maxlength="50" placeholder="VD: cái, chai, hộp">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Số lượng ban đầu</label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" class="form-control" min="0" placeholder="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Ngưỡng báo động</label>
                            <input type="number" name="min_stock" value="{{ old('min_stock', 5) }}" class="form-control" min="0" placeholder="5">
                            <div class="form-text">Cảnh báo khi tồn kho ≤ giá trị này</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Trạng thái</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveSwitch" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActiveSwitch">Đang bán</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Hủy</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Lưu sản phẩm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Right: image upload --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-camera me-1"></i> Ảnh sản phẩm
            </div>
            <div class="card-body">
                <div id="imageUploadZone" class="border rounded p-4 text-center"
                     style="border-style:dashed;cursor:pointer;background:#f8f9fb;">
                    <i class="bi bi-cloud-arrow-up fs-1 text-muted d-block mb-2"></i>
                    <div class="small text-muted">Click hoặc kéo ảnh vào đây<br><span class="text-primary">JPG, PNG, WEBP · Tối đa 5MB</span></div>
                    <input type="file" id="imageInput" accept="image/*" class="d-none">
                </div>
                <div id="imagePreviewList" class="d-flex flex-wrap gap-2 mt-3"></div>
                <div id="uploadStatus" class="small text-muted mt-2"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var uploadedIds = [];
    var form = document.getElementById('productForm');
    var zone = document.getElementById('imageUploadZone');
    var input = document.getElementById('imageInput');
    var previewList = document.getElementById('imagePreviewList');
    var status = document.getElementById('uploadStatus');

    zone.addEventListener('click', function() { input.click(); });

    input.addEventListener('change', function() {
        Array.from(this.files).forEach(uploadFile);
        this.value = '';
    });

    zone.addEventListener('dragover', function(e) { e.preventDefault(); this.style.background = '#e7f0ff'; });
    zone.addEventListener('dragleave', function() { this.style.background = '#f8f9fb'; });
    zone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.background = '#f8f9fb';
        Array.from(e.dataTransfer.files).filter(function(f) { return f.type.startsWith('image/'); }).forEach(uploadFile);
    });

    function uploadFile(file) {
        if (file.size > 5 * 1024 * 1024) {
            alert('Ảnh quá lớn (tối đa 5MB): ' + file.name);
            return;
        }
        var fd = new FormData();
        fd.append('image', file);
        status.textContent = '⏳ Đang tải ' + file.name + '…';

        fetch(form.action + '/images', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: fd,
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.success) {
                uploadedIds.push(data.image.id);
                addPreview(data.image);
                status.textContent = '✅ Đã tải ' + file.name;
            } else {
                status.textContent = '❌ Lỗi: ' + (data.message || 'Không rõ');
            }
        })
        .catch(function() { status.textContent = '❌ Upload thất bại.'; });
    }

    function addPreview(img) {
        var wrap = document.createElement('div');
        wrap.style.cssText = 'position:relative;display:inline-block;';
        wrap.innerHTML =
            '<img src="' + img.url + '" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:2px solid ' + (img.is_primary ? '#0d6efd' : '#dee2e6') + ';">' +
            '<button type="button" class="btn btn-sm btn-close position-absolute top-0 start-100 translate-middle" style="font-size:.5rem;" onclick="removePreview(this, ' + img.id + ')"></button>';
        previewList.appendChild(wrap);
    }

    window.removePreview = function(btn, id) {
        uploadedIds = uploadedIds.filter(function(i) { return i !== id; });
        btn.parentElement.remove();
    };

    form.addEventListener('submit', function() {
        var hd = document.createElement('input');
        hd.type = 'hidden';
        hd.name = 'keep_image_ids';
        uploadedIds.forEach(function(id) {
            var inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'keep_image_ids[]';
            inp.value = id;
            form.appendChild(inp);
        });
    });
})();
</script>
@endpush
