<?php $__env->startSection('title', 'Articles'); ?>
<?php $__env->startSection('heading', 'Articles & actualités'); ?>
<?php $__env->startSection('subheading', 'Gérez les actualités, communiqués et articles du site'); ?>

<?php $__env->startSection('content'); ?>
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 p-4">
            <form action="<?php echo e(route('admin.posts.index')); ?>" method="GET" class="flex flex-wrap gap-2">
                <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Rechercher un article..." class="rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-tauf-green focus:outline-none">
                <select name="statut" class="rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-tauf-green focus:outline-none">
                    <option value="">Tous les statuts</option>
                    <?php $__currentLoopData = \App\Models\Post::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php if(request('statut') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button class="btn-primary !py-2 text-xs">Filtrer</button>
            </form>
            <a href="<?php echo e(route('admin.posts.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvel article</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-tauf-gray">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Article</th>
                        <th class="px-4 py-3 font-semibold">Catégorie</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 font-semibold">Publication</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?php echo e(upload_url($post->cover)); ?>" alt="" class="h-10 w-14 rounded-lg object-cover">
                                    <div>
                                        <p class="font-semibold text-tauf-ink"><?php echo e(Str::limit($post->title, 60)); ?></p>
                                        <p class="text-xs text-tauf-gray"><?php echo e($post->views); ?> vues</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-tauf-gray"><?php echo e($post->category->name ?? '—'); ?></td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?php echo e($post->status === 'publie' ? 'bg-tauf-green-light text-tauf-green' : ($post->status === 'en_attente' ? 'bg-tauf-gold/20 text-tauf-gold-dark' : 'bg-gray-100 text-gray-500')); ?>">
                                    <?php echo e(\App\Models\Post::STATUSES[$post->status] ?? $post->status); ?>

                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-tauf-gray"><?php echo e($post->published_at?->format('d/m/Y H:i') ?? '—'); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('posts.show', $post)); ?>" target="_blank" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold hover:border-tauf-green hover:text-tauf-green">Voir</a>
                                    <a href="<?php echo e(route('admin.posts.edit', $post)); ?>" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                                    <form action="<?php echo e(route('admin.posts.destroy', $post)); ?>" method="POST" data-confirm="Supprimer cet article ?">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-tauf-gray">Aucun article trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($posts->hasPages()): ?>
            <div class="border-t border-gray-100 p-4"><?php echo e($posts->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\posts\index.blade.php ENDPATH**/ ?>