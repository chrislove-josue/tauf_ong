<?php $__env->startSection('title', 'Inscriptions au Test TAUF'); ?>
<?php $__env->startSection('heading', 'Inscriptions au Test TAUF'); ?>
<?php $__env->startSection('subheading', 'Consultez les personnes inscrites au Test TAUF (participants et anciens lauréats)'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-5 rounded-2xl border border-tauf-green/15 bg-tauf-green-light/30 p-4">
        <p class="text-sm font-semibold text-tauf-ink">Lien d'inscription des anciens lauréats (à partager)</p>
        <p class="mt-1 text-xs text-tauf-gray">Envoyez ce lien aux anciens lauréats du Test TAUF pour qu'ils s'enregistrent eux-mêmes.</p>
        <div class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-center">
            <input id="alumni-link" type="text" readonly value="<?php echo e(route('test.alumni')); ?>"
                class="w-full flex-1 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-tauf-ink focus:outline-none">
            <button type="button" id="copy-alumni-link" class="btn-outline-dark !py-2.5 text-xs shrink-0">Copier le lien</button>
            <a href="<?php echo e(route('test.alumni')); ?>" target="_blank" rel="noopener" class="btn-primary !py-2.5 text-xs shrink-0 text-center">Ouvrir</a>
        </div>
        <p id="alumni-copy-feedback" class="mt-2 hidden text-xs font-semibold text-tauf-green">Lien copié.</p>
    </div>
    <script>
        (function () {
            const btn = document.getElementById('copy-alumni-link');
            const input = document.getElementById('alumni-link');
            const feedback = document.getElementById('alumni-copy-feedback');
            if (!btn || !input) return;
            btn.addEventListener('click', async function () {
                const text = input.value;
                try {
                    await navigator.clipboard.writeText(text);
                } catch (e) {
                    input.select();
                    document.execCommand('copy');
                }
                feedback.classList.remove('hidden');
                setTimeout(() => feedback.classList.add('hidden'), 2000);
            });
        })();
    </script>
    <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <form method="GET" action="<?php echo e(route('admin.test-registrations.index')); ?>" class="flex flex-1 flex-wrap items-end gap-3">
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
                <label for="type" class="mb-1 block text-xs font-semibold text-tauf-gray">Type</label>
                <select id="type" name="type" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Tous (participants & lauréats)</option>
                    <option value="participant" <?php if(($filters['type'] ?? '') === 'participant'): echo 'selected'; endif; ?>>Participants (inscrits au test)</option>
                    <option value="laureat" <?php if(($filters['type'] ?? '') === 'laureat'): echo 'selected'; endif; ?>>Anciens lauréats</option>
                </select>
            </div>
            <div>
                <label for="test_year" class="mb-1 block text-xs font-semibold text-tauf-gray">Édition / année du test (lauréats)</label>
                <select id="test_year" name="test_year" class="rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Toutes les éditions</option>
                    <?php $__currentLoopData = $testYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ty): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ty); ?>" <?php if(($filters['test_year'] ?? '') == $ty): echo 'selected'; endif; ?>>Édition <?php echo e($ty); ?></option>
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
                    <option value="sans_paiement" <?php if(($filters['payment_status'] ?? '') === 'sans_paiement'): echo 'selected'; endif; ?>>Sans paiement</option>
                </select>
            </div>
            <div class="min-w-[200px] flex-1">
                <label for="q" class="mb-1 block text-xs font-semibold text-tauf-gray">Recherche</label>
                <input id="q" name="q" type="text" value="<?php echo e($filters['q'] ?? ''); ?>" placeholder="Nom, prénom, e-mail, école..."
                    class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-tauf-green focus:outline-none">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary !py-2.5 text-xs">Filtrer</button>
                <?php if(array_filter($filters ?? [])): ?>
                    <a href="<?php echo e(route('admin.test-registrations.index')); ?>" class="btn-outline-dark !py-2.5 text-xs">Réinitialiser</a>
                <?php endif; ?>
            </div>
        </form>
        <a href="<?php echo e(route('admin.test-registrations.export', request()->query())); ?>" class="btn-outline-dark !py-2.5 text-xs self-start lg:self-auto">Exporter en PDF</a>
    </div>

    <div class="mb-3 text-sm text-tauf-gray">
        <?php echo e($registrations->total()); ?> inscription(s)
        <?php if(($filters['year'] ?? null)): ?> — année d'inscription <?php echo e($filters['year']); ?> <?php endif; ?>
        <?php if(($filters['type'] ?? null) === 'laureat'): ?> — anciens lauréats <?php elseif(($filters['type'] ?? null) === 'participant'): ?> — participants <?php endif; ?>
        <?php if(($filters['test_year'] ?? null)): ?> — édition <?php echo e($filters['test_year']); ?> <?php endif; ?>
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
                    <p><?php echo e($registration->departement); ?> — <?php echo e($registration->commune); ?></p>
                    <p><?php echo e($registration->school); ?></p>
                    <p><?php echo e($registration->registration_type === 'laureat' ? 'Téléphone' : 'Parent'); ?> : <?php echo e($registration->phone); ?></p>
                </div>
                <?php if($registration->level): ?>
                    <span class="rounded-full bg-tauf-cream px-3 py-1 text-xs font-semibold text-tauf-green"><?php echo e($registration->level); ?></span>
                <?php endif; ?>
                <?php if($registration->registration_type === 'laureat'): ?>
                    <span class="rounded-full bg-tauf-gold/15 px-3 py-1 text-xs font-semibold text-tauf-green">Ancien lauréat — <?php echo e($registration->test_year); ?></span>
                <?php else: ?>
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">Participant</span>
                <?php endif; ?>
                <?php if($registration->registration_type !== 'laureat' && $registration->payment_proof): ?>
                    <?php echo $__env->make('admin.registrations.proof', ['registration' => $registration], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>
                <?php if($registration->registration_type !== 'laureat'): ?>
                    <?php echo $__env->make('admin.registrations.status-badge', ['registration' => $registration], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>
                <span class="hidden text-xs text-tauf-gray sm:block"><?php echo e($registration->created_at->format('d/m/Y H:i')); ?></span>
                <div class="flex shrink-0 items-center gap-2">
                    <a href="<?php echo e(route('admin.test-registrations.show', $registration)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Voir</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="py-10 text-center text-tauf-gray">Aucune inscription trouvée pour ces critères.</p>
        <?php endif; ?>
        <?php if($registrations->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($registrations->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\test-registrations\index.blade.php ENDPATH**/ ?>