<?php $__env->startSection('title', 'Paramètres'); ?>
<?php $__env->startSection('heading', 'Paramètres du site'); ?>
<?php $__env->startSection('subheading', 'Informations générales, contact, réseaux sociaux, analytics et cookies'); ?>

<?php $__env->startSection('content'); ?>
    <form action="<?php echo e(route('admin.settings.update')); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="space-y-6">
            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupKey => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="font-display font-bold text-tauf-ink"><?php echo e($group['label']); ?></h2>
                    </div>
                    <div class="grid gap-5 p-6 sm:grid-cols-2">
                        <?php $__currentLoopData = $group['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="<?php echo e($field['type'] === 'textarea' ? 'sm:col-span-2' : ''); ?>">
                                <?php if($field['type'] === 'textarea'): ?>
                                    <label for="s-<?php echo e($key); ?>" class="mb-1.5 block text-sm font-semibold text-tauf-ink"><?php echo e($field['label']); ?></label>
                                    <textarea name="settings[<?php echo e($key); ?>]" id="s-<?php echo e($key); ?>" rows="3" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-tauf-green focus:outline-none focus:ring-1 focus:ring-tauf-green"><?php echo e(old('settings.'.$key, $values[$key] ?? '')); ?></textarea>
                                <?php else: ?>
                                    <label for="s-<?php echo e($key); ?>" class="mb-1.5 block text-sm font-semibold text-tauf-ink"><?php echo e($field['label']); ?></label>
                                    <input type="text" name="settings[<?php echo e($key); ?>]" id="s-<?php echo e($key); ?>" value="<?php echo e(old('settings.'.$key, $values[$key] ?? '')); ?>" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-tauf-green focus:outline-none focus:ring-1 focus:ring-tauf-green">
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="sticky bottom-4 mt-6 flex justify-end">
            <button class="btn-primary shadow-lg">Enregistrer les paramètres</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\settings\index.blade.php ENDPATH**/ ?>