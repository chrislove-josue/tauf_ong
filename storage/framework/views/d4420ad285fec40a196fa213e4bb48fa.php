<?php $__env->startSection('title', 'Albums'); ?>
<?php $__env->startSection('heading', 'Albums photos'); ?>
<?php $__env->startSection('subheading', 'Organisez vos galeries photos par album'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($albums->total()); ?> album(s)</p>
            <a href="<?php echo e(route('admin.albums.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvel album</a>
        </div>
        <div class="grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php $__empty_1 = true; $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="overflow-hidden rounded-2xl border border-gray-100">
                    <img src="<?php echo e(upload_url($album->cover)); ?>" alt="" class="h-36 w-full object-cover">
                    <div class="p-4">
                        <p class="font-semibold text-tauf-ink"><?php echo e($album->name); ?></p>
                        <p class="text-xs text-tauf-gray"><?php echo e($album->media_count); ?> média(s) · <?php echo e(number_format($album->views, 0, ',', ' ')); ?> vue(s)</p>
                        <div class="mt-3 flex gap-2">
                            <a href="<?php echo e(route('admin.albums.edit', $album)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                            <form action="<?php echo e(route('admin.albums.destroy', $album)); ?>" method="POST" data-confirm="Supprimer cet album ?">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="col-span-full py-10 text-center text-tauf-gray">Aucun album.</p>
            <?php endif; ?>
        </div>
        <?php if($albums->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($albums->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/albums/index.blade.php ENDPATH**/ ?>