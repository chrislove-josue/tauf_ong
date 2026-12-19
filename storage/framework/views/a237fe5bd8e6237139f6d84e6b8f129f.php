<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'label' => null,
    'checked' => false,
    'value' => 1,
    'help' => null,
]));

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

foreach (array_filter(([
    'name',
    'label' => null,
    'checked' => false,
    'value' => 1,
    'help' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<label class="flex cursor-pointer items-center gap-3">
    <input type="hidden" name="<?php echo e($name); ?>" value="0">
    <input type="checkbox" name="<?php echo e($name); ?>" value="<?php echo e($value); ?>" <?php if(old($name, $checked)): echo 'checked'; endif; ?> class="h-5 w-5 rounded border-gray-300 text-tauf-green focus:ring-tauf-green">
    <span class="text-sm font-medium text-tauf-ink"><?php echo e($label); ?></span>
    <?php if($help): ?><span class="text-xs text-tauf-gray"><?php echo e($help); ?></span><?php endif; ?>
</label>
<?php /**PATH C:\Project\tauf_ong\resources\views/components/admin/checkbox.blade.php ENDPATH**/ ?>