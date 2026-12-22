<?php $__env->startSection('title', 'Abonnés newsletter'); ?>
<?php $__env->startSection('heading', 'Abonnés à la newsletter'); ?>
<?php $__env->startSection('subheading', 'Gérez et exportez votre liste d\'abonnés'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 p-4">
            <form action="<?php echo e(route('admin.subscribers.index')); ?>" method="GET" class="flex gap-2">
                <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Rechercher par e-mail..." class="rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-tauf-green focus:outline-none">
                <button class="btn-primary !py-2 text-xs">Rechercher</button>
            </form>
            <a href="<?php echo e(route('admin.subscribers.export')); ?>" class="btn-outline-dark !py-2.5 text-xs">Exporter en CSV</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-tauf-gray">
                    <tr>
                        <th class="px-4 py-3 font-semibold">E-mail</th>
                        <th class="px-4 py-3 font-semibold">Nom</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 font-semibold">Inscription</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $subscribers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subscriber): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-semibold text-tauf-ink"><?php echo e($subscriber->email); ?></td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e($subscriber->name ?: '—'); ?></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?php echo e($subscriber->is_active ? 'bg-tauf-green-light text-tauf-green' : 'bg-gray-100 text-gray-500'); ?>"><?php echo e($subscriber->is_active ? 'Actif' : 'Inactif'); ?></span></td>
                            <td class="px-4 py-3 text-xs text-tauf-gray"><?php echo e($subscriber->subscribed_at?->format('d/m/Y H:i')); ?></td>
                            <td class="px-4 py-3 text-right">
                                <form action="<?php echo e(route('admin.subscribers.destroy', $subscriber)); ?>" method="POST" data-confirm="Supprimer cet abonné ?">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-tauf-gray">Aucun abonné.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($subscribers->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($subscribers->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\subscribers\index.blade.php ENDPATH**/ ?>