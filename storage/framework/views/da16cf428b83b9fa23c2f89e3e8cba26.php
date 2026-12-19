<?php $__env->startSection('title', 'Médiathèque'); ?>
<?php $__env->startSection('heading', 'Médiathèque'); ?>
<?php $__env->startSection('subheading', 'Bibliothèque centralisée : images, vidéos et documents'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 p-4">
            <form action="<?php echo e(route('admin.media.index')); ?>" method="GET" class="flex flex-wrap gap-2">
                <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Rechercher un média..." class="rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-tauf-green focus:outline-none">
                <select name="album" class="rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Tous les albums</option>
                    <?php $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($album->id); ?>" <?php if(request('album') == $album->id): echo 'selected'; endif; ?>><?php echo e($album->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="type" class="rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Tous les types</option>
                    <option value="image" <?php if(request('type') === 'image'): echo 'selected'; endif; ?>>Images</option>
                    <option value="video" <?php if(request('type') === 'video'): echo 'selected'; endif; ?>>Vidéos</option>
                    <option value="document" <?php if(request('type') === 'document'): echo 'selected'; endif; ?>>Documents</option>
                </select>
                <button class="btn-primary !py-2 text-xs">Filtrer</button>
            </form>
            <a href="<?php echo e(route('admin.media.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Téléverser</a>
        </div>

        <div class="grid grid-cols-2 gap-4 p-4 sm:grid-cols-3 lg:grid-cols-5">
            <?php $__empty_1 = true; $__currentLoopData = $media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="group overflow-hidden rounded-2xl border border-gray-100">
                    <?php if($item->type === 'image'): ?>
                        <a href="<?php echo e(upload_url($item->file_path)); ?>" target="_blank" rel="noopener" class="group relative block">
                            <img src="<?php echo e(upload_url($item->file_path)); ?>" alt="<?php echo e($item->alt); ?>" class="h-32 w-full object-cover">
                            <span class="absolute inset-x-0 bottom-0 bg-black/55 py-1 text-center text-[10px] font-semibold uppercase tracking-wide text-white opacity-0 transition group-hover:opacity-100">Voir en grand</span>
                        </a>
                    <?php else: ?>
                        <div class="flex h-32 w-full items-center justify-center bg-gray-100 text-3xl">
                            <?php echo e($item->type === 'video' ? '🎬' : '📄'); ?>

                        </div>
                    <?php endif; ?>
                    <div class="p-3">
                        <p class="truncate text-xs font-semibold text-tauf-ink"><?php echo e($item->title ?: $item->file_path); ?></p>
                        <p class="text-[10px] uppercase text-tauf-gray"><?php echo e($item->type); ?> · <?php echo e(number_format($item->size / 1024, 0)); ?> Ko</p>
                        <div class="mt-2 flex gap-1">
                            <a href="<?php echo e(route('admin.media.edit', $item)); ?>" class="rounded-lg bg-tauf-green-light px-2 py-1 text-[11px] font-semibold text-tauf-green">Modif.</a>
                            <form action="<?php echo e(route('admin.media.destroy', $item)); ?>" method="POST" data-confirm="Supprimer ce média ?">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="rounded-lg bg-red-50 px-2 py-1 text-[11px] font-semibold text-red-600">Suppr.</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="col-span-full py-10 text-center text-tauf-gray">Aucun média.</p>
            <?php endif; ?>
        </div>
        <?php if($media->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($media->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/media/index.blade.php ENDPATH**/ ?>