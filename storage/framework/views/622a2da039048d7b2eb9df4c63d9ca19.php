<?php $__env->startSection('title', 'Témoignages'); ?>
<?php $__env->startSection('heading', 'Témoignages'); ?>
<?php $__env->startSection('subheading', 'Partagez les témoignages de vos bénéficiaires et partenaires'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($testimonials->total()); ?> témoignage(s)</p>
            <a href="<?php echo e(route('admin.testimonials.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouveau témoignage</a>
        </div>
        <div class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-start gap-4 p-4">
                    <img src="<?php echo e(upload_url($testimonial->photo, 'images/placeholder.svg')); ?>" alt="" class="h-12 w-12 rounded-full object-cover">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-tauf-ink"><?php echo e($testimonial->name); ?> <span class="font-normal text-tauf-gray">— <?php echo e($testimonial->role); ?></span></p>
                        <p class="mt-1 text-sm text-tauf-gray"><?php echo e(Str::limit($testimonial->content, 140)); ?></p>
                    </div>
                    <div class="flex gap-2">
                        <a href="<?php echo e(route('admin.testimonials.edit', $testimonial)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                        <form action="<?php echo e(route('admin.testimonials.destroy', $testimonial)); ?>" method="POST" data-confirm="Supprimer ce témoignage ?">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="py-10 text-center text-tauf-gray">Aucun témoignage.</p>
            <?php endif; ?>
        </div>
        <?php if($testimonials->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($testimonials->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\testimonials\index.blade.php ENDPATH**/ ?>