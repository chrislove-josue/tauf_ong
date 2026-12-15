<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['member', 'featured' => false]));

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

foreach (array_filter((['member', 'featured' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
    'card mx-auto w-full max-w-[240px] overflow-hidden text-center',
    'ring-2 ring-tauf-gold' => $featured,
]); ?>">
    <div class="aspect-square overflow-hidden bg-tauf-green-light">
        <img src="<?php echo e(upload_url($member->photo, 'images/placeholder.svg')); ?>"
             alt="Photo de <?php echo e($member->name); ?>"
             loading="lazy"
             class="w-full object-cover">
    </div>
    <div class="flex h-28 flex-col justify-center overflow-hidden p-4">
        <h3 class="line-clamp-2 font-display font-bold text-tauf-ink"><?php echo e($member->name); ?></h3>
        <?php if($member->role): ?>
            <p class="mt-1 line-clamp-2 text-sm font-medium text-tauf-green"><?php echo e($member->role); ?></p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\Project\tauf_ong\resources\views\components\front\person-card.blade.php ENDPATH**/ ?>