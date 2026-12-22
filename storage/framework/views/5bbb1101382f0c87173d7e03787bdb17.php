<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['amount' => null, 'title' => 'Paiement des frais d’inscription']));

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

foreach (array_filter((['amount' => null, 'title' => 'Paiement des frais d’inscription']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $payments = collect([
        ['label' => 'Moov Money', 'number' => tauf_setting('donation_moov')],
        ['label' => 'MTN Mobile Money', 'number' => tauf_setting('donation_mtn')],
        ['label' => 'Celtiis', 'number' => tauf_setting('donation_celtiis')],
    ])->filter(fn ($payment) => filled($payment['number']));
?>

<?php if($payments->isNotEmpty()): ?>
    <div <?php echo e($attributes->merge(['class' => 'rounded-2xl border border-tauf-gold/40 bg-tauf-cream p-5 sm:p-6'])); ?>>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="font-display text-lg font-bold text-tauf-ink"><?php echo e($title); ?></h3>
            <?php if($amount): ?>
                <span class="rounded-full bg-tauf-green px-3 py-1 text-xs font-bold text-white">Frais : <?php echo e($amount); ?></span>
            <?php endif; ?>
        </div>

        <p class="mt-2 text-sm text-tauf-gray">
            Effectuez votre paiement par Mobile Money au nom de
            <span class="font-semibold text-tauf-ink"><?php echo e(tauf_setting('donation_account_name', 'ONG TAUF')); ?></span>,
            puis conservez la référence du transfert.
        </p>

        <div class="mt-4 grid gap-2 sm:grid-cols-3">
            <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="tel:<?php echo e(preg_replace('/\s+/', '', $payment['number'])); ?>"
                   class="rounded-xl border border-gray-100 bg-white px-4 py-3 text-center transition hover:border-tauf-green hover:shadow-sm">
                    <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-tauf-green"><?php echo e($payment['label']); ?></span>
                    <span class="mt-1 block font-display text-base font-bold tracking-wider text-tauf-ink"><?php echo e($payment['number']); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <p class="mt-3 text-xs text-tauf-gray">
            Indiquez le nom de l’inscrit et le programme concerné (formation, Dictée P.G.L. ou Test TAUF) dans le motif du paiement.
        </p>
    </div>
<?php endif; ?>
<?php /**PATH C:\Project\tauf_ong\resources\views\components\front\payment-methods.blade.php ENDPATH**/ ?>