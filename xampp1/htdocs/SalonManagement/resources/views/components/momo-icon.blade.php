{{-- Logo MoMo cục bộ (không phụ thuộc Wikipedia / CDN ngoài) --}}
@props(['size' => 24])
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="{{ (int) $size }}" height="{{ (int) $size }}" class="{{ $attributes->get('class') }}" aria-hidden="true" role="img">
    <circle cx="24" cy="24" r="22" fill="#A50064"/>
    <text x="24" y="31" text-anchor="middle" fill="#fff" font-family="system-ui,Segoe UI,sans-serif" font-size="18" font-weight="700">M</text>
</svg>
