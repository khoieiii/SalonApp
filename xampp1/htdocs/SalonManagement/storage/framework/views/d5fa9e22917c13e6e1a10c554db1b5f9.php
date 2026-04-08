
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['size' => 24]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['size' => 24]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="<?php echo e((int) $size); ?>" height="<?php echo e((int) $size); ?>" class="<?php echo e($attributes->get('class')); ?>" aria-hidden="true" role="img">
    <circle cx="24" cy="24" r="22" fill="#A50064"/>
    <text x="24" y="31" text-anchor="middle" fill="#fff" font-family="system-ui,Segoe UI,sans-serif" font-size="18" font-weight="700">M</text>
</svg>
<?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/components/momo-icon.blade.php ENDPATH**/ ?>