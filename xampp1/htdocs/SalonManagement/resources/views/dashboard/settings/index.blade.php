@extends('layouts.app')

@section('title', 'Cài đặt - OG Salon')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h2 class="mb-0"><i class="bi bi-gear me-2"></i>Cài đặt Salon</h2>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form action="{{ route('settings.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-4">
        {{-- Thông tin salon --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-shop me-1"></i> Thông tin Salon
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên Salon</label>
                        <input type="text" name="salon_name" value="{{ old('salon_name', $settings['salon_name'] ?? '') }}" class="form-control" maxlength="100" placeholder="VD: OG Salon">
                        @error('salon_name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô tả ngắn</label>
                        <textarea name="salon_description" class="form-control" rows="2" maxlength="1000" placeholder="Mô tả về salon...">{{ old('salon_description', $settings['salon_description'] ?? '') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text" name="salon_phone" value="{{ old('salon_phone', $settings['salon_phone'] ?? '') }}" class="form-control" maxlength="20" placeholder="0703590420">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="salon_email" value="{{ old('salon_email', $settings['salon_email'] ?? '') }}" class="form-control" maxlength="100" placeholder="ogsalon@example.com">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Địa chỉ</label>
                        <input type="text" name="salon_address" value="{{ old('salon_address', $settings['salon_address'] ?? '') }}" class="form-control" maxlength="255" placeholder="Địa chỉ salon">
                    </div>
                </div>
            </div>
        </div>

        {{-- Giờ mở cửa --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-clock me-1"></i> Giờ mở cửa
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Mở cửa lúc</label>
                            <input type="time" name="open_time" value="{{ old('open_time', $settings['open_time'] ?? '08:00') }}" class="form-control">
                            @error('open_time') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Đóng cửa lúc</label>
                            <input type="time" name="close_time" value="{{ old('close_time', $settings['close_time'] ?? '20:00') }}" class="form-control">
                            @error('close_time') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Ngày mở cửa trong tuần</label>
                        <div class="d-flex flex-wrap gap-2">
                            @php
                                $openDays = json_decode($settings['open_days'] ?? '[1,2,3,4,5,6,7]') ?? [1,2,3,4,5,6,7];
                                $dayNames = [1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN'];
                            @endphp
                            @foreach($dayNames as $num => $label)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="open_days[]"
                                           id="day-{{ $num }}" value="{{ $num }}"
                                           {{ in_array($num, $openDays) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="day-{{ $num }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        @error('open_days')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-3 p-3 rounded" style="background:#f8f9fb;">
                        <div class="small text-muted mb-1">Giờ hoạt động:</div>
                        <div class="fw-semibold" id="hoursPreview">
                            @php
                                $ot = $settings['open_time'] ?? '08:00';
                                $ct = $settings['close_time'] ?? '20:00';
                                $sorted = $openDays;
                                sort($sorted);
                                $dayMap = [1=>'T2',2=>'T3',3=>'T4',4=>'T5',5=>'T6',6=>'T7',7=>'CN'];
                                $dayLabel = implode(', ', array_map(fn($d) => $dayMap[$d], $sorted));
                            @endphp
                            {{ $dayLabel }}, {{ substr($ot,0,5) }} – {{ substr($ct,0,5) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Thông tin thanh toán --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-credit-card me-1"></i> Thông tin thanh toán
                </div>
                <div class="card-body">
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Thông tin này dùng để tạo mã <strong>VietQR</strong> trên trang thanh toán. Cập nhật nếu tài khoản thay đổi.
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label class="form-label fw-semibold">Mã ngân hàng</label>
                            <input type="text" name="bank_id" value="{{ old('bank_id', $settings['bank_id'] ?? 'MB') }}" class="form-control" maxlength="20" placeholder="VD: MB, VCB, TPB...">
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label fw-semibold">Số tài khoản</label>
                            <input type="text" name="bank_account_no" value="{{ old('bank_account_no', $settings['bank_account_no'] ?? '') }}" class="form-control" maxlength="30" placeholder="Số tài khoản">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Tên tài khoản</label>
                        <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $settings['bank_account_name'] ?? '') }}" class="form-control" maxlength="100" placeholder="Tên chủ tài khoản">
                    </div>

                    @if(!empty($settings['bank_id']) && !empty($settings['bank_account_no']))
                        <div class="mt-3 text-center">
                            <div class="text-muted small mb-2">Xem trước mã QR VietQR</div>
                            <img src="https://img.vietqr.io/image/{{ $settings['bank_id'] }}-{{ $settings['bank_account_no'] }}-compact2.png"
                                 alt="VietQR Preview" class="img-fluid rounded border" style="max-height:160px;"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display=''">
                            <div class="small text-muted" style="display:none">Không thể tải mã QR</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tổng quan hệ thống --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-bar-chart me-1"></i> Tổng quan hệ thống
                </div>
                <div class="card-body">
                    @php
                        $totalProducts = \App\Models\Product::count();
                        $totalServices = \App\Models\Service::count();
                        $totalStaff   = \App\Models\Staff::count();
                        $totalCustomers = \App\Models\Customer::count();
                    @endphp
                    <div class="row g-3 text-center">
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#f0e8f7;">
                                <div class="fs-3 fw-bold" style="color:var(--salon)">{{ $totalProducts }}</div>
                                <div class="small text-muted">Sản phẩm</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#e8f0ff;">
                                <div class="fs-3 fw-bold" style="color:#3b5bdb">{{ $totalServices }}</div>
                                <div class="small text-muted">Dịch vụ</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#e8fff0;">
                                <div class="fs-3 fw-bold" style="color:#2f9e44">{{ $totalStaff }}</div>
                                <div class="small text-muted">Nhân viên</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#fff3e8;">
                                <div class="fs-3 fw-bold" style="color:#e8590c">{{ $totalCustomers }}</div>
                                <div class="small text-muted">Khách hàng</div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="small text-muted">
                        <div class="mb-1"><i class="bi bi-currency-exchange me-1"></i>Phiên bản ứng dụng: <strong>Laravel v12 + PHP 8.2+</strong></div>
                        <div class="mb-1"><i class="bi bi-database me-1"></i>Database: <strong>SQLite / MySQL</strong></div>
                        <div><i class="bi bi-calendar3 me-1"></i>Ngày triển khai: <strong>{{ now()->format('d/m/Y') }}</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-lg me-1"></i> Lưu cài đặt
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.querySelectorAll('input[name="open_time"], input[name="close_time"]').forEach(function(el) {
    el.addEventListener('change', updateHoursPreview);
});
document.querySelectorAll('input[name="open_days[]"]').forEach(function(el) {
    el.addEventListener('change', updateHoursPreview);
});
function updateHoursPreview() {
    var ot = document.querySelector('input[name="open_time"]')?.value || '08:00';
    var ct = document.querySelector('input[name="close_time"]')?.value || '20:00';
    var dayMap = {1:'T2',2:'T3',3:'T4',4:'T5',5:'T6',6:'T7',7:'CN'};
    var days = Array.from(document.querySelectorAll('input[name="open_days[]"]:checked'))
        .map(function(cb) { return dayMap[cb.value] || cb.value; });
    var preview = document.getElementById('hoursPreview');
    if (preview) {
        preview.textContent = (days.length ? days.join(', ') : 'Chưa chọn ngày') + ', ' + ot.slice(0,5) + ' – ' + ct.slice(0,5);
    }
}
</script>
@endpush
