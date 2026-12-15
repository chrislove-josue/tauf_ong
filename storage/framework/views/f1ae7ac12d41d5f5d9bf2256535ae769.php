<?php $__env->startSection('title', 'Réalisations'); ?>
<?php $__env->startSection('heading', 'Réalisations & projets'); ?>
<?php $__env->startSection('subheading', 'Valorisez vos projets et leur impact'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($projects->total()); ?> réalisation(s)</p>
            <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvelle réalisation</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-tauf-gray">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Projet</th>
                        <th class="px-4 py-3 font-semibold">Lieu</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 font-semibold">Vues</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?php echo e(upload_url($project->cover)); ?>" alt="" class="h-10 w-14 rounded-lg object-cover">
                                    <p class="font-semibold text-tauf-ink"><?php echo e(Str::limit($project->title, 60)); ?></p>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e($project->location ?: '—'); ?></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?php echo e($project->status === 'publie' ? 'bg-tauf-green-light text-tauf-green' : 'bg-gray-100 text-gray-500'); ?>"><?php echo e(ucfirst($project->status)); ?></span></td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e(number_format($project->views, 0, ',', ' ')); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('projects.show', $project)); ?>" target="_blank" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold hover:border-tauf-green hover:text-tauf-green">Voir</a>
                                    <a href="<?php echo e(route('admin.projects.edit', $project)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                                    <form action="<?php echo e(route('admin.projects.destroy', $project)); ?>" method="POST" data-confirm="Supprimer cette réalisation ?">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-tauf-gray">Aucune réalisation.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($projects->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($projects->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\projects\index.blade.php ENDPATH**/ ?>