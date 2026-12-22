<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'label' => null,
    'value' => null,
    'help' => null,
    'preview' => true,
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
    'value' => null,
    'help' => null,
    'preview' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $uid = 'image-'.str_replace('-', '', \Illuminate\Support\Str::uuid()->toString());
    $current = old($name);
    $current = is_string($current) && $current !== ''
        ? $current
        : (is_string($value) && $value !== '' ? $value : null);
    $mediaUrl = \Illuminate\Support\Facades\Route::has('admin.media.library')
        ? route('admin.media.library')
        : null;
?>

<div data-image-field>
    <?php if($label): ?>
        <label for="<?php echo e($uid); ?>-file" class="mb-1.5 block text-sm font-semibold text-tauf-ink"><?php echo e($label); ?></label>
    <?php endif; ?>

    <input type="hidden" name="<?php echo e($name); ?>" id="<?php echo e($uid); ?>-value" value="<?php echo e($current); ?>">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        <?php if($preview): ?>
            <a href="<?php echo e(upload_url($current)); ?>" target="_blank" rel="noopener" class="group relative block shrink-0 overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">
                <img
                    id="<?php echo e($uid); ?>-preview"
                    data-image-preview
                    src="<?php echo e(upload_url($current)); ?>"
                    alt="Aperçu de l’image"
                    class="h-32 w-full object-cover sm:h-28 sm:w-44">
                <span class="absolute inset-x-0 bottom-0 bg-black/55 py-1 text-center text-[10px] font-semibold uppercase tracking-wide text-white opacity-0 transition group-hover:opacity-100">Agrandir</span>
            </a>
        <?php endif; ?>

        <div class="min-w-0 flex-1 space-y-2">
            <input
                type="file"
                name="<?php echo e($name); ?>"
                id="<?php echo e($uid); ?>-file"
                accept="image/*"
                data-image-input="#<?php echo e($uid); ?>-preview"
                data-image-value="#<?php echo e($uid); ?>-value"
                <?php echo e($attributes->merge(['class' => 'w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-tauf-green-light file:px-4 file:py-1.5 file:text-tauf-green'])); ?>>

            <?php if($mediaUrl): ?>
                <button
                    type="button"
                    data-media-picker
                    data-media-target="#<?php echo e($uid); ?>-value"
                    data-media-preview="#<?php echo e($uid); ?>-preview"
                    data-media-library="<?php echo e($mediaUrl); ?>"
                    class="inline-flex items-center gap-2 rounded-full border border-tauf-green/30 bg-tauf-green-light px-4 py-1.5 text-xs font-semibold text-tauf-green transition hover:bg-tauf-green hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 5h16v14H4zM4 15l5-5 4 4 3-3 4 4"/><circle cx="9" cy="8.5" r="1.3"/></svg>
                    Choisir dans la médiathèque
                </button>
            <?php endif; ?>

            <p class="text-[11px] text-tauf-gray">Téléversez un fichier ou choisissez une image déjà présente dans la médiathèque.</p>
            <?php if($help): ?><p class="text-xs text-tauf-gray"><?php echo e($help); ?></p><?php endif; ?>
            <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>
</div>
<?php /**PATH C:\Project\tauf_ong\resources\views\components\admin\image.blade.php ENDPATH**/ ?>