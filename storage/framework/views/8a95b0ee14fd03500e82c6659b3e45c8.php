<?php $__env->startSection('title', 'Formations'); ?>
<?php $__env->startSection('heading', 'Formations'); ?>
<?php $__env->startSection('subheading', 'Gérez les formations proposées par l’ONG TAUF'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($formations->total()); ?> formation(s)</p>
            <a href="<?php echo e(route('admin.formations.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvelle formation</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-tauf-gray">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Formation</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 font-semibold">Ordre</th>
                        <th class="px-4 py-3 font-semibold">Vues</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $formations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?php echo e(upload_url($formation->cover)); ?>" alt="" class="h-10 w-14 rounded-lg object-cover">
                                    <div>
                                        <p class="font-semibold text-tauf-ink"><?php echo e($formation->title); ?></p>
                                        <p class="text-xs text-tauf-gray"><?php echo e($formation->subtitle); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?php echo e($formation->status === 'publie' ? 'bg-tauf-green-light text-tauf-green' : 'bg-gray-100 text-gray-500'); ?>"><?php echo e(ucfirst($formation->status)); ?></span></td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e($formation->order); ?></td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e(number_format($formation->views, 0, ',', ' ')); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('formations.show', $formation)); ?>" target="_blank" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold hover:border-tauf-green hover:text-tauf-green">Voir</a>
                                    <a href="<?php echo e(route('admin.formations.edit', $formation)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                                    <form action="<?php echo e(route('admin.formations.destroy', $formation)); ?>" method="POST" data-confirm="Supprimer cette formation ?">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-tauf-gray">Aucune formation.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($formations->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($formations->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\formations\index.blade.php ENDPATH**/ ?>