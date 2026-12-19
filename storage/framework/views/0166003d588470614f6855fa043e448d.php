<?php $__env->startSection('title', 'Bannières'); ?>
<?php $__env->startSection('heading', 'Bannières du site'); ?>
<?php $__env->startSection('subheading', 'Gérez les slides de la page d\'accueil'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($slides->total()); ?> bannière(s)</p>
            <a href="<?php echo e(route('admin.slides.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvelle bannière</a>
        </div>
        <div class="grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php $__empty_1 = true; $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="overflow-hidden rounded-2xl border border-gray-100">
                    <img src="<?php echo e(upload_url($slide->image)); ?>" alt="" class="h-36 w-full object-cover">
                    <div class="p-4">
                        <p class="font-semibold text-tauf-ink"><?php echo e($slide->title); ?></p>
                        <p class="text-xs text-tauf-gray"><?php echo e($slide->subtitle); ?></p>
                        <p class="mt-1 text-xs"><?php echo e($slide->is_active ? '✅ Active' : '⏸ Inactive'); ?> · ordre <?php echo e($slide->order); ?></p>
                        <div class="mt-3 flex gap-2">
                            <a href="<?php echo e(route('admin.slides.edit', $slide)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                            <form action="<?php echo e(route('admin.slides.destroy', $slide)); ?>" method="POST" data-confirm="Supprimer cette bannière ?">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="col-span-full py-10 text-center text-tauf-gray">Aucune bannière. Un visuel par défaut est utilisé sur la page d'accueil.</p>
            <?php endif; ?>
        </div>
        <?php if($slides->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($slides->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/slides/index.blade.php ENDPATH**/ ?>