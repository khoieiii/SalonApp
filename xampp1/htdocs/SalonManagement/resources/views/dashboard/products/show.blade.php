@extends('layouts.app')

@section('title', $product->name . ' - OG Salon')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h2 class="mb-0"><i class="bi bi-bag me-2"></i>{{ $product->name }}</h2>
</div>

<div class="row g-4">
    {{-- Images --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-2">
                @if($product->images->isEmpty())
                    <div class="text-center py-5 bg-light rounded">
                        <i class="bi bi-image fs-1 text-muted opacity-25"></i>
                        <div class="text-muted small mt-2">Chưa có ảnh</div>
                    </div>
                @else
                    @php $primary = $product->images->firstWhere('is_primary') ?? $product->images->first(); @endphp
                    <img src="{{ asset('storage/' . $primary->image_path) }}"
                         alt="{{ $product->name }}"
                         class="img-fluid rounded"
                         style="max-height:400px;width:100%;object-fit:cover;"
                         id="mainImage"
                         onerror="this.src='https://via.placeholder.com/600x400/630478/ffffff?text=No+Image'">
                    @if($product->images->count() > 1)
                        <div class="d-flex gap-2 mt-2 flex-wrap">
                            @foreach($product->images as $img)
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                 class="rounded thumb-img {{ $img->is_primary ? 'border-primary' : '' }}"
                                 style="width:70px;height:70px;object-fit:cover;cursor:pointer;border:2px solid transparent;"
                                 onclick="document.getElementById('mainImage').src=this.src"
                                 onerror="this.style.display='none'">
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Details --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width:140px">Tên sản phẩm</td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Danh mục</td>
                        <td>
                            @php
                                $map = ['hair'=>'Tóc','nail'=>'Nail','skincare'=>'Chăm sóc da','accessory'=>'Phụ kiện','other'=>'Khác'];
                            @endphp
                            {{ $map[$product->category] ?? $product->category }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Thương hiệu</td>
                        <td>{{ $product->brand ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Giá bán</td>
                        <td class="fw-bold fs-5" style="color:var(--salon)">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Đơn vị</td>
                        <td>{{ $product->unit }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tồn kho</td>
                        <td>
                            @if($product->stock_quantity <= 0)
                                <span class="badge bg-danger">Hết hàng</span>
                            @elseif($product->stock_quantity <= $product->min_stock)
                                <span class="badge bg-warning text-dark">{{ $product->stock_quantity }} {{ $product->unit }} (sắp hết)</span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $product->stock_quantity }} {{ $product->unit }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Ngưỡng tối thiểu</td>
                        <td>{{ $product->min_stock }} {{ $product->unit }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Trạng thái</td>
                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success">Đang bán</span>
                            @else
                                <span class="badge bg-secondary">Ngừng bán</span>
                            @endif
                        </td>
                    </tr>
                    @if($product->description)
                    <tr>
                        <td class="text-muted">Mô tả</td>
                        <td>{{ $product->description }}</td>
                    </tr>
                    @endif
                </table>

                <hr>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i> Sửa sản phẩm
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
