<?php $__env->startSection('title', 'Pages'); ?>
<?php $__env->startSection('heading', 'Pages institutionnelles'); ?>
<?php $__env->startSection('subheading', 'Gérez les pages libres du site (mentions légales, FAQ, etc.)'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($pages->total()); ?> page(s)</p>
            <a href="<?php echo e(route('admin.pages.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvelle page</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-tauf-gray">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Titre</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?php echo e(upload_url($page->cover)); ?>" alt="" class="h-10 w-14 rounded-lg object-cover">
                                    <p class="font-semibold text-tauf-ink"><?php echo e($page->title); ?></p>
                                </div>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?php echo e($page->status === 'publie' ? 'bg-tauf-green-light text-tauf-green' : 'bg-gray-100 text-gray-500'); ?>"><?php echo e(ucfirst($page->status)); ?></span></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('pages.show', $page)); ?>" target="_blank" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold hover:border-tauf-green hover:text-tauf-green">Voir</a>
                                    <a href="<?php echo e(route('admin.pages.edit', $page)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                                    <form action="<?php echo e(route('admin.pages.destroy', $page)); ?>" method="POST" data-confirm="Supprimer cette page ?">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3" class="px-4 py-10 text-center text-tauf-gray">Aucune page.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($pages->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($pages->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\pages\index.blade.php ENDPATH**/ ?>