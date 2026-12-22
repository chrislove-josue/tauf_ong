<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'subtitle' => null, 'image' => null, 'crumbs' => []]));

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

foreach (array_filter((['title', 'subtitle' => null, 'image' => null, 'crumbs' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section class="relative overflow-hidden bg-tauf-green-dark">
    <div class="absolute inset-0">
        <img src="<?php echo e($image ? upload_url($image) : asset('images/placeholder.svg')); ?>" alt="" class="h-full w-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r from-tauf-green-dark via-tauf-green-dark/90 to-tauf-green/70"></div>
    </div>
    <div class="container-tauf relative py-14 sm:py-20">
        <nav class="mb-4 flex flex-wrap items-center gap-2 text-xs text-white/70">
            <a href="<?php echo e(route('home')); ?>" class="transition hover:text-tauf-gold">Accueil</a>
            <?php $__currentLoopData = $crumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span>/</span>
                <?php if($url): ?>
                    <a href="<?php echo e($url); ?>" class="transition hover:text-tauf-gold"><?php echo e($label); ?></a>
                <?php else: ?>
                    <span class="text-white"><?php echo e($label); ?></span>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
        <h1 class="max-w-4xl font-serif text-3xl font-bold text-white sm:text-4xl lg:text-5xl"><?php echo e($title); ?></h1>
        <?php if($subtitle): ?>
            <p class="mt-4 max-w-2xl text-base text-white/85"><?php echo e($subtitle); ?></p>
        <?php endif; ?>
    </div>
    <div class="absolute -bottom-px left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" class="w-full" preserveAspectRatio="none"><path d="M0 60h1440V0c-240 40-480 60-720 60S240 40 0 0v60z" fill="#ffffff"/></svg>
    </div>
</section>
<?php /**PATH C:\Project\tauf_ong\resources\views\components\front\banner.blade.php ENDPATH**/ ?>