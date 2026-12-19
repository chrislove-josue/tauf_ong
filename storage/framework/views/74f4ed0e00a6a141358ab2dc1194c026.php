<?php $__env->startSection('title', 'Messages'); ?>
<?php $__env->startSection('heading', 'Messages de contact'); ?>
<?php $__env->startSection('subheading', 'Consultez les messages reçus via le formulaire de contact'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <div class="flex gap-2">
                <a href="<?php echo e(route('admin.messages.index')); ?>" class="rounded-full px-4 py-2 text-xs font-semibold <?php echo e(! request('filtre') ? 'bg-tauf-green text-white' : 'border border-gray-200 text-tauf-gray'); ?>">Tous</a>
                <a href="<?php echo e(route('admin.messages.index', ['filtre' => 'non_lus'])); ?>" class="rounded-full px-4 py-2 text-xs font-semibold <?php echo e(request('filtre') === 'non_lus' ? 'bg-tauf-green text-white' : 'border border-gray-200 text-tauf-gray'); ?>">Non lus (<?php echo e($unread); ?>)</a>
            </div>
        </div>
        <div class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-start gap-4 p-4 <?php echo e($message->is_read ? '' : 'bg-tauf-green-light/40'); ?>">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-tauf-green text-sm font-bold text-white"><?php echo e(strtoupper(substr($message->name, 0, 1))); ?></span>
                    <div class="min-w-0 flex-1">
                        <p class="flex items-center gap-2 text-sm font-semibold text-tauf-ink">
                            <?php echo e($message->name); ?>

                            <?php if(! $message->is_read): ?><span class="rounded-full bg-tauf-red px-2 py-0.5 text-[10px] font-bold text-white">Nouveau</span><?php endif; ?>
                        </p>
                        <p class="text-xs text-tauf-gray"><?php echo e($message->email); ?> <?php if($message->phone): ?>· <?php echo e($message->phone); ?><?php endif; ?></p>
                        <p class="mt-1 truncate text-sm text-tauf-gray"><?php echo e($message->subject ?: Str::limit($message->message, 80)); ?></p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span class="hidden text-xs text-tauf-gray sm:block"><?php echo e($message->created_at->format('d/m/Y H:i')); ?></span>
                        <a href="<?php echo e(route('admin.messages.show', $message)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Lire</a>
                        <form action="<?php echo e(route('admin.messages.destroy', $message)); ?>" method="POST" data-confirm="Supprimer ce message ?">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="py-10 text-center text-tauf-gray">Aucun message.</p>
            <?php endif; ?>
        </div>
        <?php if($messages->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($messages->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/messages/index.blade.php ENDPATH**/ ?>