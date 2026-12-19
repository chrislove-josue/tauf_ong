<?php $__env->startSection('title', 'Événements'); ?>
<?php $__env->startSection('heading', 'Événements & agenda'); ?>
<?php $__env->startSection('subheading', 'Gérez le calendrier des événements à venir et passés'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($events->total()); ?> événement(s)</p>
            <a href="<?php echo e(route('admin.events.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvel événement</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-tauf-gray">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Événement</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Lieu</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 font-semibold">Vues</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?php echo e(upload_url($event->cover)); ?>" alt="" class="h-10 w-14 rounded-lg object-cover">
                                    <p class="font-semibold text-tauf-ink"><?php echo e(Str::limit($event->title, 50)); ?></p>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e($event->starts_at?->format('d/m/Y H:i')); ?></td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e($event->location ?: '—'); ?></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?php echo e($event->status === 'publie' ? 'bg-tauf-green-light text-tauf-green' : 'bg-gray-100 text-gray-500'); ?>"><?php echo e(ucfirst($event->status)); ?></span></td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e(number_format($event->views, 0, ',', ' ')); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('events.show', $event)); ?>" target="_blank" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold hover:border-tauf-green hover:text-tauf-green">Voir</a>
                                    <a href="<?php echo e(route('admin.events.edit', $event)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                                    <form action="<?php echo e(route('admin.events.destroy', $event)); ?>" method="POST" data-confirm="Supprimer cet événement ?">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="px-4 py-10 text-center text-tauf-gray">Aucun événement.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($events->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($events->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/events/index.blade.php ENDPATH**/ ?>