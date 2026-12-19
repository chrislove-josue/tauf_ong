<?php $__env->startSection('title', 'Inscriptions aux formations'); ?>
<?php $__env->startSection('heading', 'Inscriptions aux formations'); ?>
<?php $__env->startSection('subheading', 'Consultez les personnes inscrites aux formations'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <form method="GET" action="<?php echo e(route('admin.formation-registrations.index')); ?>" class="flex flex-1 flex-wrap items-end gap-3">
            <div>
                <label for="year" class="mb-1 block text-xs font-semibold text-tauf-gray">Année d'inscription</label>
                <select id="year" name="year" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Toutes les années</option>
                    <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($year); ?>" <?php if(($filters['year'] ?? '') == $year): echo 'selected'; endif; ?>><?php echo e($year); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="formation_id" class="mb-1 block text-xs font-semibold text-tauf-gray">Formation</label>
                <select id="formation_id" name="formation_id" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Toutes les formations</option>
                    <?php $__currentLoopData = $formations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($formation->id); ?>" <?php if(($filters['formation_id'] ?? '') == $formation->id): echo 'selected'; endif; ?>><?php echo e($formation->title); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="payment_status" class="mb-1 block text-xs font-semibold text-tauf-gray">Statut</label>
                <select id="payment_status" name="payment_status" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" <?php if(($filters['payment_status'] ?? '') === 'en_attente'): echo 'selected'; endif; ?>>En attente</option>
                    <option value="paye" <?php if(($filters['payment_status'] ?? '') === 'paye'): echo 'selected'; endif; ?>>Confirmé</option>
                    <option value="rejete" <?php if(($filters['payment_status'] ?? '') === 'rejete'): echo 'selected'; endif; ?>>Rejeté</option>
                </select>
            </div>
            <div class="min-w-[200px] flex-1">
                <label for="q" class="mb-1 block text-xs font-semibold text-tauf-gray">Recherche</label>
                <input id="q" name="q" type="text" value="<?php echo e($filters['q'] ?? ''); ?>" placeholder="Nom, prénom, e-mail, téléphone..."
                    class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary !py-2.5 text-xs">Filtrer</button>
                <?php if(array_filter($filters ?? [])): ?>
                    <a href="<?php echo e(route('admin.formation-registrations.index')); ?>" class="btn-outline-dark !py-2.5 text-xs">Réinitialiser</a>
                <?php endif; ?>
            </div>
        </form>
        <a href="<?php echo e(route('admin.formation-registrations.export', request()->query())); ?>" class="btn-outline-dark !py-2.5 text-xs self-start lg:self-auto">Exporter en PDF</a>
    </div>

    <div class="mb-3 text-sm text-tauf-gray">
        <?php echo e($registrations->total()); ?> inscription(s)<?php echo e(($filters['year'] ?? null) ? " — année ".$filters['year'] : ''); ?>

    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registration): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex flex-wrap items-center gap-4 border-b border-gray-100 p-4 last:border-0">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tauf-green-light text-sm font-bold text-tauf-green">
                    <?php echo e(strtoupper(mb_substr($registration->name, 0, 1))); ?>

                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-tauf-ink"><?php echo e($registration->prenoms); ?> <?php echo e($registration->name); ?></p>
                    <p class="text-xs text-tauf-gray"><?php echo e($registration->email); ?></p>
                </div>
                <div class="hidden min-w-0 text-xs text-tauf-gray md:block">
                    <p><?php echo e($registration->phone); ?></p>
                    <p><?php echo e($registration->formation?->title ?: '—'); ?></p>
                </div>
                <?php if($registration->payment_proof): ?>
                    <?php echo $__env->make('admin.registrations.proof', ['registration' => $registration], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>
                <?php echo $__env->make('admin.registrations.status-badge', ['registration' => $registration], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <span class="hidden text-xs text-tauf-gray sm:block"><?php echo e($registration->created_at->format('d/m/Y H:i')); ?></span>
                <div class="flex shrink-0 items-center gap-2">
                    <a href="<?php echo e(route('admin.formation-registrations.show', $registration)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Voir</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="py-10 text-center text-tauf-gray">Aucune inscription trouvée pour ces critères.</p>
        <?php endif; ?>
        <?php if($registrations->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($registrations->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/formation-registrations/index.blade.php ENDPATH**/ ?>