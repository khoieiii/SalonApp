@extends('layouts.app')

@section('title', 'Sửa sản phẩm - OG Salon')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h2 class="mb-0"><i class="bi bi-pencil me-2"></i>Sửa sản phẩm</h2>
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
                <form action="{{ route('products.update', $product) }}" method="POST" id="productForm">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required maxlength="255">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="hair" {{ old('category', $product->category)=='hair'?'selected':'' }}>Tóc</option>
                                <option value="nail" {{ old('category', $product->category)=='nail'?'selected':'' }}>Nail</option>
                                <option value="skincare" {{ old('category', $product->category)=='skincare'?'selected':'' }}>Chăm sóc da</option>
                                <option value="accessory" {{ old('category', $product->category)=='accessory'?'selected':'' }}>Phụ kiện</option>
                                <option value="other" {{ old('category', $product->category)=='other'?'selected':'' }}>Khác</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Mô tả</label>
                            <textarea name="description" class="form-control" rows="3" maxlength="2000">{{ old('description', $product->description) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Thương hiệu</label>
                            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" class="form-control" maxlength="255">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" min="0" step="1000" required>
                                <span class="input-group-text">đ</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Đơn vị</label>
                            <input type="text" name="unit" value="{{ old('unit', $product->unit) }}" class="form-control" maxlength="50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Số lượng trong kho</label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="form-control" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Ngưỡng báo động</label>
                            <input type="number" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" class="form-control" min="0">
                            <div class="form-text">Cảnh báo khi tồn kho ≤ giá trị này</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Trạng thái</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveSwitch"
                                    {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActiveSwitch">Đang bán</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Hủy</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Right: image management --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-images me-1"></i> Ảnh sản phẩm
                <span class="badge bg-secondary ms-2">{{ $product->images->count() }}</span>
            </div>
            <div class="card-body">
                @if($product->images->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-image fs-1 d-block mb-2 opacity-25"></i>
                        Chưa có ảnh
                    </div>
                @else
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($product->images as $img)
                        <div class="position-relative" id="img-wrap-{{ $img->id }}">
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                 style="width:90px;height:90px;object-fit:cover;border-radius:10px;
                                        border:3px solid {{ $img->is_primary ? '#0d6efd' : '#dee2e6' }};"
                                 alt="{{ $img->alt_text ?? $product->name }}">
                            @if($img->is_primary)
                                <span class="position-absolute top-0 start-0 badge bg-primary" style="font-size:.55rem;">Chính</span>
                            @endif
                            <div class="position-absolute top-0 end-0 translate-middle" style="margin-top:-4px;margin-right:-4px;">
                                @if(!$img->is_primary)
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-circle p-0"
                                        style="width:22px;height:22px;font-size:.6rem;line-height:1;"
                                        onclick="setPrimary({{ $img->id }})" title="Đặt làm ảnh chính">
                                    <i class="bi bi-star"></i>
                                </button>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle p-0"
                                        style="width:22px;height:22px;font-size:.6rem;line-height:1;"
                                        onclick="deleteImage({{ $img->id }})" title="Xóa ảnh">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

                {{-- Upload new --}}
                <div id="uploadZone" class="border rounded p-3 text-center"
                     style="border-style:dashed;cursor:pointer;background:#f8f9fb;">
                    <i class="bi bi-cloud-arrow-up text-muted" style="font-size:1.5rem;"></i>
                    <div class="small text-muted mt-1">Click để thêm ảnh</div>
                    <input type="file" id="imageInput" accept="image/*" class="d-none">
                </div>
                <div id="uploadStatus" class="small mt-2 text-muted"></div>
                <div id="pendingPreviews" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var pendingIds = [];

    // Drag & drop / click to upload
    var zone = document.getElementById('uploadZone');
    var input = document.getElementById('imageInput');
    var status = document.getElementById('uploadStatus');
    var form = document.getElementById('productForm');
    var productId = {{ $product->id }};

    zone.addEventListener('click', function() { input.click(); });
    zone.addEventListener('dragover', function(e) { e.preventDefault(); this.style.background = '#e7f0ff'; });
    zone.addEventListener('dragleave', function() { this.style.background = '#f8f9fb'; });
    zone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.background = '#f8f9fb';
        Array.from(e.dataTransfer.files).filter(function(f) { return f.type.startsWith('image/'); }).forEach(uploadFile);
    });
    input.addEventListener('change', function() {
        Array.from(this.files).forEach(uploadFile);
        this.value = '';
    });

    function uploadFile(file) {
        if (file.size > 5 * 1024 * 1024) {
            alert('Ảnh quá lớn (tối đa 5MB): ' + file.name);
            return;
        }
        var fd = new FormData();
        fd.append('image', file);
        status.textContent = '⏳ Đang tải ' + file.name + '…';
        fetch('/products/' + productId + '/images', {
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
                pendingIds.push(data.image.id);
                addPendingPreview(data.image, file.name);
                status.textContent = '✅ Đã tải ' + file.name;
                // Reload page to show new image in proper grid
                setTimeout(function() { window.location.reload(); }, 800);
            } else {
                status.textContent = '❌ Lỗi: ' + (data.message || 'Không rõ');
            }
        })
        .catch(function() { status.textContent = '❌ Upload thất bại.'; });
    }

    function addPendingPreview(img, fileName) {
        var wrap = document.createElement('div');
        wrap.style.cssText = 'position:relative;display:inline-block;';
        wrap.innerHTML =
            '<img src="' + img.url + '" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:2px solid #0d6efd;">' +
            '<button type="button" class="btn btn-sm btn-close position-absolute top-0 start-100 translate-middle" style="font-size:.5rem;" onclick="this.parentElement.remove()"></button>';
        document.getElementById('pendingPreviews').appendChild(wrap);
    }

    // Set primary image
    window.setPrimary = function(imageId) {
        fetch('/products/' + productId + '/images/' + imageId + '/primary', {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).then(function(res) { return res.json(); })
          .then(function() { window.location.reload(); });
    };

    // Delete image
    window.deleteImage = function(imageId) {
        if (!confirm('Xóa ảnh này?')) return;
        fetch('/products/' + productId + '/images/' + imageId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).then(function(res) { return res.json(); })
          .then(function() {
              var el = document.getElementById('img-wrap-' + imageId);
              if (el) el.remove();
          });
    };

    // Append pending IDs to form on submit
    form.addEventListener('submit', function() {
        pendingIds.forEach(function(id) {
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
