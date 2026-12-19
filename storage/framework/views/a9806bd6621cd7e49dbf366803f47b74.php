<?php
    $classes = match ($registration->payment_status) {
        'paye' => 'bg-green-100 text-green-700',
        'rejete' => 'bg-red-100 text-red-700',
        default => 'bg-amber-100 text-amber-700',
    };
?>

<div class="mt-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4">
        <div>
            <h2 class="font-display text-lg font-bold text-tauf-ink">Paiement</h2>
            <p class="mt-1 text-sm text-tauf-gray">Vérifiez la référence déclarée, puis confirmez ou rejetez le paiement.</p>
        </div>
        <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo e($classes); ?>"><?php echo e($registration->paymentStatusLabel()); ?></span>
    </div>

    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
        <div><dt class="text-tauf-gray">Moyen de paiement</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->paymentMethodLabel()); ?></dd></div>
        <div><dt class="text-tauf-gray">Référence</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->payment_reference ?: '—'); ?></dd></div>
        <div><dt class="text-tauf-gray">Montant</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->amount ? number_format($registration->amount, 0, ',', ' ').' F' : config('registration.fee_label')); ?></dd></div>
        <div><dt class="text-tauf-gray">Confirmé le</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->paid_at?->format('d/m/Y à H:i') ?: '—'); ?></dd></div>
        <div class="sm:col-span-2">
            <dt class="text-tauf-gray">Justificatif</dt>
            <dd class="mt-1 font-semibold text-tauf-ink">
                <?php if($registration->payment_proof): ?>
                    <?php echo $__env->make('admin.registrations.proof', ['registration' => $registration, 'size' => 'lg'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php else: ?>
                    —
                <?php endif; ?>
            </dd>
        </div>
    </dl>

    <form method="POST" action="<?php echo e($action); ?>" class="mt-5 flex flex-wrap items-end gap-3 border-t border-gray-100 pt-5">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>

        <div class="min-w-52 flex-1">
            <label for="payment-status" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Confirmé inscription</label>
            <select id="payment-status" name="payment_status" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-tauf-green focus:outline-none">
                <option value="en_attente" <?php if($registration->payment_status === 'en_attente'): echo 'selected'; endif; ?>>En attente</option>
                <option value="paye" <?php if($registration->payment_status === 'paye'): echo 'selected'; endif; ?>>Confirmé</option>
                <option value="rejete" <?php if($registration->payment_status === 'rejete'): echo 'selected'; endif; ?>>Rejeté</option>
            </select>
            <?php $__errorArgs = ['payment_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <button type="submit" class="btn-primary !py-2.5 text-xs">Enregistrer</button>
    </form>
</div>
<?php /**PATH C:\Project\tauf_ong\resources\views/admin/registrations/payment.blade.php ENDPATH**/ ?>