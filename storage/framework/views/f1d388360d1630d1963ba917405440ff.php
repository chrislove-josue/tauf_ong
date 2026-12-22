<?php $__env->startSection('title', 'Inscription au Test TAUF'); ?>
<?php $__env->startSection('heading', 'Inscription de '.$registration->name); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-3xl">
        <a href="<?php echo e(route('admin.test-registrations.index')); ?>" class="mb-4 inline-flex items-center gap-1 text-sm font-semibold text-tauf-green">Retour aux inscriptions</a>

        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-4">
                <div>
                    <h2 class="font-display text-2xl font-bold text-tauf-green"><?php echo e($registration->name); ?></h2>
                    <p class="mt-1 text-sm text-tauf-gray">Inscrit(e) le <?php echo e($registration->created_at->format('d/m/Y à H:i')); ?></p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="mailto:<?php echo e($registration->email); ?>" class="btn-primary !py-2.5 text-xs">Contacter par e-mail</a>
                    <form method="POST" action="<?php echo e(route('admin.test-registrations.destroy', $registration)); ?>" onsubmit="return confirm('Supprimer définitivement cette inscription ?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="rounded-xl border border-tauf-red/30 px-4 py-2.5 text-xs font-semibold text-tauf-red hover:bg-tauf-red hover:text-white">Supprimer l’inscription</button>
                    </form>
                </div>
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-tauf-gray">Nom</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->name); ?></dd></div>
                <div><dt class="text-tauf-gray">Prénoms</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->prenoms); ?></dd></div>
                <?php if($registration->registration_type === 'laureat'): ?>
                    <div><dt class="text-tauf-gray">Profil</dt><dd class="font-semibold text-tauf-ink">Ancien lauréat du Test TAUF</dd></div>
                    <div><dt class="text-tauf-gray">Année du Test TAUF</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->test_year); ?></dd></div>
                    <div><dt class="text-tauf-gray">Classe suivie</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->level ?: '—'); ?></dd></div>
                    <div><dt class="text-tauf-gray">Distinction obtenue</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->achievement ?: '—'); ?></dd></div>
                    <div><dt class="text-tauf-gray">Activité actuelle</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->current_activity ?: '—'); ?></dd></div>
                <?php endif; ?>
                <div><dt class="text-tauf-gray">Département</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->departement); ?></dd></div>
                <div><dt class="text-tauf-gray">Commune</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->commune); ?></dd></div>
                <div><dt class="text-tauf-gray">Établissement</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->school); ?></dd></div>
                <?php if($registration->registration_type !== 'laureat'): ?>
                    <div><dt class="text-tauf-gray">Classe</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->level); ?></dd></div>
                <?php endif; ?>
                <div><dt class="text-tauf-gray">E-mail</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->email); ?></dd></div>
                <div><dt class="text-tauf-gray">Contact du parent</dt><dd class="font-semibold text-tauf-ink"><?php echo e($registration->phone); ?></dd></div>
            </dl>
        </div>

        <?php if($registration->registration_type !== 'laureat'): ?>
            <?php echo $__env->make('admin.registrations.payment', [
                'registration' => $registration,
                'action' => route('admin.test-registrations.payment', $registration),
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\test-registrations\show.blade.php ENDPATH**/ ?>