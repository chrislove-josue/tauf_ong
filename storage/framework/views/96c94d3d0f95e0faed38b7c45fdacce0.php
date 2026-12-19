<?php $__env->startSection('title', 'Équipe'); ?>
<?php $__env->startSection('heading', 'Équipe & gouvernance'); ?>
<?php $__env->startSection('subheading', 'Gérez le conseil d’administration, les bénévoles et l’équipe'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($members->total()); ?> membre(s)</p>
            <a href="<?php echo e(route('admin.team.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouveau membre</a>
        </div>

        <div class="flex flex-wrap gap-2 border-b border-gray-100 px-4 py-3">
            <a href="<?php echo e(route('admin.team.index')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'rounded-full px-3 py-1.5 text-xs font-semibold',
                'bg-tauf-green text-white' => ! $activeGroup,
                'bg-gray-100 text-tauf-gray hover:bg-tauf-green-light hover:text-tauf-green' => $activeGroup,
            ]); ?>">Tous</a>
            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.team.index', ['group' => $key])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'rounded-full px-3 py-1.5 text-xs font-semibold',
                    'bg-tauf-green text-white' => $activeGroup === $key,
                    'bg-gray-100 text-tauf-gray hover:bg-tauf-green-light hover:text-tauf-green' => $activeGroup !== $key,
                ]); ?>"><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="overflow-hidden rounded-2xl border border-gray-100 text-center">
                    <img src="<?php echo e(upload_url($member->photo, 'images/placeholder.svg')); ?>" alt="Photo de <?php echo e($member->name); ?>" class="h-40 w-full object-cover">
                    <div class="p-4">
                        <p class="font-semibold text-tauf-ink"><?php echo e($member->name); ?></p>
                        <p class="text-xs text-tauf-green"><?php echo e($member->role); ?></p>
                        <p class="text-xs text-tauf-gray"><?php echo e($groups[$member->group] ?? ucfirst($member->group)); ?></p>
                        <div class="mt-3 flex justify-center gap-2">
                            <a href="<?php echo e(route('admin.team.edit', $member)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                            <form action="<?php echo e(route('admin.team.destroy', $member)); ?>" method="POST" data-confirm="Supprimer ce membre ?">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="col-span-full py-10 text-center text-tauf-gray">Aucun membre dans cette catégorie.</p>
            <?php endif; ?>
        </div>
        <?php if($members->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($members->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/team/index.blade.php ENDPATH**/ ?>