<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null, 'url' => null]));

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

foreach (array_filter((['title' => null, 'url' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $shareUrl = $url ?? url()->current();
    $shareTitle = $title ?? config('app.name');
?>

<div <?php echo e($attributes->merge(['class' => 'flex items-center gap-3'])); ?>>
    <span class="text-sm font-semibold text-tauf-ink">Partager :</span>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode($shareUrl)); ?>" target="_blank" rel="noopener" aria-label="Partager sur Facebook" class="flex h-9 w-9 items-center justify-center rounded-full bg-tauf-green-light text-tauf-green transition hover:bg-tauf-green hover:text-white">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><use href="#icon-facebook"/></svg>
    </a>
    <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode($shareUrl)); ?>&text=<?php echo e(urlencode($shareTitle)); ?>" target="_blank" rel="noopener" aria-label="Partager sur X (Twitter)" class="flex h-9 w-9 items-center justify-center rounded-full bg-tauf-green-light text-tauf-green transition hover:bg-tauf-green hover:text-white">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><use href="#icon-twitter"/></svg>
    </a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo e(urlencode($shareUrl)); ?>" target="_blank" rel="noopener" aria-label="Partager sur LinkedIn" class="flex h-9 w-9 items-center justify-center rounded-full bg-tauf-green-light text-tauf-green transition hover:bg-tauf-green hover:text-white">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><use href="#icon-linkedin"/></svg>
    </a>
    <a href="https://wa.me/?text=<?php echo e(urlencode($shareTitle.' '.$shareUrl)); ?>" target="_blank" rel="noopener" aria-label="Partager sur WhatsApp" class="flex h-9 w-9 items-center justify-center rounded-full bg-tauf-green-light text-tauf-green transition hover:bg-tauf-green hover:text-white">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><use href="#icon-whatsapp"/></svg>
    </a>
</div>
<?php /**PATH C:\Project\tauf_ong\resources\views/components/front/share.blade.php ENDPATH**/ ?>