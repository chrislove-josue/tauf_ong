<?php $__env->startSection('title', 'Tableau de bord'); ?>
<?php $__env->startSection('heading', 'Tableau de bord'); ?>
<?php $__env->startSection('subheading', 'Vue d\'ensemble de votre site · Bienvenue ' . auth()->user()->name); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php
            $cards = [
                ['label' => 'Articles publiés', 'value' => $counts['published'], 'total' => $counts['posts'].' au total', 'icon' => 'M4 19h16M4 5h16v10H4z', 'color' => 'bg-tauf-green'],
                ['label' => 'Réalisations', 'value' => $counts['projects'], 'total' => 'projets', 'icon' => 'M3 21h18M5 21V7l7-4 7 4v14', 'color' => 'bg-tauf-gold'],
                ['label' => 'Messages reçus', 'value' => $counts['messages'], 'total' => $counts['unread'].' non lus', 'icon' => 'M4 4h16v12H5.2L4 18z', 'color' => 'bg-tauf-red'],
                ['label' => 'Abonnés newsletter', 'value' => $counts['subscribers'], 'total' => 'actifs', 'icon' => 'M22 6l-10 7L2 6M2 4h20v16H2z', 'color' => 'bg-tauf-ink'],
            ];
        ?>
        <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl <?php echo e($card['color']); ?> text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="<?php echo e($card['icon']); ?>"/></svg>
                    </span>
                    <span class="font-display text-3xl font-extrabold text-tauf-ink"><?php echo e($card['value']); ?></span>
                </div>
                <p class="mt-3 text-sm font-semibold text-tauf-ink"><?php echo e($card['label']); ?></p>
                <p class="text-xs text-tauf-gray"><?php echo e($card['total']); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="mt-6">
        <h2 class="mb-3 font-display text-lg font-bold text-tauf-ink">Actions rapides</h2>
        <div class="flex flex-wrap gap-3">
            <a href="<?php echo e(route('admin.posts.create')); ?>" class="btn-primary !py-2.5 text-xs">+ Nouvel article</a>
            <a href="<?php echo e(route('admin.events.create')); ?>" class="btn-outline-dark !py-2.5 text-xs">+ Nouvel événement</a>
            <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn-outline-dark !py-2.5 text-xs">+ Nouvelle réalisation</a>
            <a href="<?php echo e(route('admin.media.create')); ?>" class="btn-outline-dark !py-2.5 text-xs">+ Téléverser un média</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        
        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="font-display font-bold text-tauf-ink">Derniers articles</h2>
                <a href="<?php echo e(route('admin.posts.index')); ?>" class="text-xs font-semibold text-tauf-green hover:underline">Tout voir</a>
            </div>
            <div class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $latestPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('admin.posts.edit', $post)); ?>" class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50">
                        <img src="<?php echo e(upload_url($post->cover)); ?>" alt="" class="h-10 w-10 rounded-lg object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-tauf-ink"><?php echo e($post->title); ?></p>
                            <p class="text-xs text-tauf-gray"><?php echo e($post->category->name ?? 'Sans catégorie'); ?> · <?php echo e($post->created_at->format('d/m/Y')); ?></p>
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold <?php echo e($post->status === 'publie' ? 'bg-tauf-green-light text-tauf-green' : 'bg-gray-100 text-gray-500'); ?>"><?php echo e(ucfirst($post->status)); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="px-5 py-6 text-sm text-tauf-gray">Aucun article pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="font-display font-bold text-tauf-ink">Messages récents</h2>
                <a href="<?php echo e(route('admin.messages.index')); ?>" class="text-xs font-semibold text-tauf-green hover:underline">Tout voir</a>
            </div>
            <div class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $latestMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('admin.messages.show', $message)); ?>" class="flex items-start gap-3 px-5 py-3 hover:bg-gray-50">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-tauf-green-light text-sm font-bold text-tauf-green"><?php echo e(strtoupper(substr($message->name, 0, 1))); ?></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-tauf-ink"><?php echo e($message->name); ?> <?php if(! $message->is_read): ?><span class="ml-1 inline-block h-2 w-2 rounded-full bg-tauf-red"></span><?php endif; ?></p>
                            <p class="truncate text-xs text-tauf-gray"><?php echo e($message->subject ?: Str::limit($message->message, 50)); ?></p>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="px-5 py-6 text-sm text-tauf-gray">Aucun message reçu.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>