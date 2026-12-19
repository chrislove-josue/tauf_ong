<?php $__env->startSection('title', 'Utilisateurs'); ?>
<?php $__env->startSection('heading', 'Utilisateurs & droits'); ?>
<?php $__env->startSection('subheading', 'Gérez les comptes administrateurs, éditeurs et contributeurs'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray"><?php echo e($users->total()); ?> utilisateur(s)</p>
            <a href="<?php echo e(route('admin.users.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvel utilisateur</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-tauf-gray">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Utilisateur</th>
                        <th class="px-4 py-3 font-semibold">Rôle</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 font-semibold">Dernière connexion</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?php echo e(upload_url($user->photo, 'images/placeholder.svg')); ?>" alt="" class="h-9 w-9 rounded-full object-cover">
                                    <div>
                                        <p class="font-semibold text-tauf-ink"><?php echo e($user->name); ?> <?php if($user->id === auth()->id()): ?><span class="text-xs text-tauf-gray">(vous)</span><?php endif; ?></p>
                                        <p class="text-xs text-tauf-gray"><?php echo e($user->email); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full bg-tauf-green-light px-2.5 py-1 text-[11px] font-bold text-tauf-green"><?php echo e($user->roleLabel()); ?></span></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?php echo e($user->is_active ? 'bg-tauf-green-light text-tauf-green' : 'bg-red-50 text-red-600'); ?>"><?php echo e($user->is_active ? 'Actif' : 'Désactivé'); ?></span></td>
                            <td class="px-4 py-3 text-xs text-tauf-gray"><?php echo e($user->last_login_at?->format('d/m/Y H:i') ?? '—'); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                                    <?php if($user->id !== auth()->id()): ?>
                                        <form action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST" data-confirm="Supprimer cet utilisateur ?">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-tauf-gray">Aucun utilisateur.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($users->hasPages()): ?><div class="border-t border-gray-100 p-4"><?php echo e($users->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/admin/users/index.blade.php ENDPATH**/ ?>