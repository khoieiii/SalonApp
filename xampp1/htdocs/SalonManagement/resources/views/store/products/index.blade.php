@extends('layouts.client')

@section('title', 'Sản phẩm - OG Salon Store')

@push('styles')
<style>
.product-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(99,4,120,.08);
    transition: transform .2s, box-shadow .2s;
    background: #fff;
    height: 100%;
}
.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(99,4,120,.15);
}
.product-card .card-img-top {
    height: 200px;
    object-fit: cover;
    border-bottom: 1px solid #f0e8f7;
}
.product-card .badge-category {
    background: rgba(99,4,120,.08);
    color: var(--salon);
    font-size: .72rem;
    border-radius: 20px;
    padding: 3px 10px;
}
.product-card .product-name {
    font-size: .95rem;
    font-weight: 600;
    color: #2d2d2d;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.8em;
}
.product-card .product-brand {
    font-size: .78rem;
    color: #999;
}
.product-card .product-price {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--salon);
}
.product-card .stock-badge {
    font-size: .7rem;
    border-radius: 20px;
    padding: 2px 8px;
}
.out-of-stock .card-img-top {
    opacity: .5;
    filter: grayscale(.4);
}
.out-of-stock .product-price {
    color: #999;
}
.category-nav {
    border-radius: 30px;
    background: #fff;
    box-shadow: 0 1px 6px rgba(99,4,120,.08);
    padding: 6px 6px;
    gap: 4px;
    flex-wrap: nowrap;
    overflow-x: auto;
}
.category-nav .nav-btn {
    border-radius: 22px;
    border: none;
    padding: 6px 16px;
    font-size: .82rem;
    white-space: nowrap;
    transition: background .2s, color .2s;
}
.category-nav .nav-btn.active,
.category-nav .nav-btn:hover {
    background: var(--salon);
    color: #fff;
}
</style>
@endpush

@section('content')
<div class="container py-4">

    @if(request('order_paid'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> Cảm ơn bạn! Đơn hàng đã thanh toán thành công.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Hero --}}
    <div class="text-center mb-4">
        <h3 class="fw-bold" style="color:var(--salon)">
            <i class="bi bi-bag-heart me-2"></i>Sản phẩm của chúng tôi
        </h3>
        <p class="text-muted">Dưỡng tóc · Chăm sóc móng · Chăm sóc da · Phụ kiện</p>
    </div>

    {{-- Category filter --}}
    <div class="d-flex justify-content-center mb-4">
        <div class="d-flex category-nav">
            <a href="{{ route('store.products') }}"
               class="nav-btn btn {{ !request('category') ? 'active' : 'btn-light text-muted' }}">
                Tất cả
            </a>
            @foreach($categories as $key => $label)
            <a href="{{ route('store.products', ['category' => $key]) }}"
               class="nav-btn btn {{ request('category') == $key ? 'active' : 'btn-light text-muted' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>
    </div>

    {{-- Product grid --}}
    @if($products->count() === 0)
        <div class="text-center py-5">
            <i class="bi bi-bag-x fs-1 text-muted opacity-25 d-block mb-3"></i>
            <p class="text-muted">Không có sản phẩm nào trong danh mục này.</p>
        </div>
    @else
        <div class="row g-3 g-md-4">
            @foreach($products as $product)
            @php
                $img = $product->primaryImage;
                $isOut = $product->stock_quantity <= 0;
                $isLow = $product->stock_quantity > 0 && $product->stock_quantity <= $product->min_stock;
                $categoryMap = ['hair' => 'Tóc', 'nail' => 'Nail', 'skincare' => 'Chăm sóc da', 'accessory' => 'Phụ kiện', 'other' => 'Khác'];
                $catLabel = $categoryMap[$product->category] ?? $product->category;
            @endphp
            <div class="col-6 col-md-4 col-lg-3 {{ $isOut ? 'out-of-stock' : '' }}">
                <div class="product-card">
                    <div class="position-relative">
                        @if($img)
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                 alt="{{ $product->name }}"
                                 class="card-img-top"
                                 onerror="this.src='https://via.placeholder.com/400x200/630478/ffffff?text=OG+Salon'">
                        @else
                            <img src="https://via.placeholder.com/400x200/630478/ffffff?text=OG+Salon"
                                 alt="{{ $product->name }}"
                                 class="card-img-top">
                        @endif

                        @if($isOut)
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger stock-badge">Hết hàng</span>
                        @elseif($isLow)
                            <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark stock-badge">Sắp hết</span>
                        @endif
                    </div>

                    <div class="card-body text-center p-3">
                        <span class="badge-category">{{ $catLabel }}</span>
                        @if($product->brand)
                            <div class="product-brand mt-1">{{ $product->brand }}</div>
                        @endif
                        <div class="product-name mt-2">{{ $product->name }}</div>
                        <div class="product-price mt-2">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                        </div>
                        @if($product->unit)
                            <div class="small text-muted mt-1">/ {{ $product->unit }}</div>
                        @endif

                        @if($isOut)
                            <button class="btn btn-sm btn-secondary mt-2 w-100" disabled>
                                Hết hàng
                            </button>
                        @else
                            <button type="button" class="btn btn-sm btn-salon mt-2 w-100 add-cart-btn"
                                    data-product-id="{{ $product->id }}"
                                    data-product-name="{{ e($product->name) }}">
                                <i class="bi bi-cart-plus me-1"></i> Thêm vào giỏ
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.add-cart-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        addToCart(this.dataset.productId, this.dataset.productName);
    });
});
function addToCart(productId, productName) {
    @guest('customer')
    window.location.href = '{{ route("login", ["source" => "customer", "redirect" => request()->fullUrl()]) }}';
    return;
    @endguest
    var token = document.querySelector('meta[name="csrf-token"]');
    token = token ? token.content : '';
    fetch('{{ route("customer.cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin',
        body: JSON.stringify({ product_id: parseInt(productId, 10), quantity: 1 })
    }).then(function(r) {
        var ct = r.headers.get('content-type') || '';
        if (ct.indexOf('application/json') !== -1) {
            return r.json().then(function(d) { return { ok: r.ok, status: r.status, data: d }; });
        }
        return { ok: false, status: r.status, data: { message: r.status === 419 ? 'Phiên hết hạn — vui lòng tải lại trang (F5).' : 'Không thể thêm vào giỏ (mã ' + r.status + ').' } };
    })
      .then(function(res) {
        var wrap = document.querySelector('.store-toast-wrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.className = 'store-toast-wrap';
            document.body.appendChild(wrap);
        }
        var toastEl = document.createElement('div');
        toastEl.className = 'toast store-toast';
        toastEl.setAttribute('role', 'alert');
        var msg = res.ok && res.data.success
            ? ('Đã thêm "' + productName + '" vào giỏ hàng!')
            : (res.data.message || 'Không thể thêm vào giỏ (hết hàng hoặc lỗi).');
        toastEl.innerHTML = '<div class="toast-body"><i class="bi bi-' + (res.ok && res.data.success ? 'check-circle' : 'exclamation-circle') + ' me-1"></i>' + msg + '</div>';
        wrap.appendChild(toastEl);
        bootstrap.Toast.getOrCreateInstance(toastEl).show();
        setTimeout(function() { toastEl.remove(); }, 4000);
        if (res.ok && res.data.success) {
            setTimeout(function() { location.reload(); }, 800);
        }
      })
      .catch(function() { alert('Lỗi kết nối. Thử lại sau.'); });
}
</script>
@endpush
