<?php $__env->startSection('title', 'Partenaires'); ?>
<?php $__env->startSection('heading', 'Partenaires'); ?>
<?php $__env->startSection('subheading', 'Gérez les logos et liens de vos partenaires'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($partners->total()); ?> partenaire(s)</p>
            <a href="<?php echo e(route('admin.partners.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouveau partenaire</a>
        </div>
        <div class="grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php $__empty_1 = true; $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="overflow-hidden rounded-2xl border border-gray-100 p-4">
                    <div class="flex h-20 items-center justify-center">
                        <img src="<?php echo e(upload_url($partner->logo)); ?>" alt="<?php echo e($partner->name); ?>" class="max-h-16 max-w-full object-contain">
                    </div>
                    <p class="mt-3 text-sm font-semibold text-tauf-ink"><?php echo e($partner->name); ?></p>
                    <p class="text-xs text-tauf-gray"><?php echo e($partner->category); ?> · <?php echo e($partner->is_active ? 'Actif' : 'Inactif'); ?></p>
                    <div class="mt-3 flex gap-2">
                        <a href="<?php echo e(route('admin.partners.edit', $partner)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                        <form action="<?php echo e(route('admin.partners.destroy', $partner)); ?>" method="POST" data-confirm="Supprimer ce partenaire ?">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="col-span-full py-10 text-center text-tauf-gray">Aucun partenaire.</p>
            <?php endif; ?>
        </div>
        <?php if($partners->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($partners->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/partners/index.blade.php ENDPATH**/ ?>