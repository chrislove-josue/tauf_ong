<?php
    $is = fn (string ...$names) => request()->routeIs(...$names);
?>

<div class="sticky top-0 z-50">
    <div class="bg-tauf-green-dark text-white">
        <div class="container-tauf flex h-10 items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-5">
                <span class="hidden items-center gap-1.5 sm:inline-flex">
                    <svg class="h-3.5 w-3.5 text-tauf-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <?php echo e(tauf_setting('contact_address', 'Parakou, Bénin')); ?>

                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-tauf-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012 4.2 2 2 0 014 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8 9.8a16 16 0 006 6l1.2-1.2a2 2 0 012.1-.5c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/></svg>
                    <?php echo e(tauf_setting('contact_phone', '+229 00 00 00 00')); ?>

                </span>
                <span class="hidden items-center gap-1.5 md:inline-flex">
                    <svg class="h-3.5 w-3.5 text-tauf-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
                    <?php echo e(tauf_setting('contact_email', 'contact@ongtauf.org')); ?>

                </span>
            </div>
        <div class="flex items-center gap-3">
            <?php $__currentLoopData = ['facebook_url' => 'facebook', 'instagram_url' => 'instagram', 'linkedin_url' => 'linkedin', 'youtube_url' => 'youtube']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(tauf_setting($key)): ?>
                    <a href="<?php echo e(tauf_setting($key)); ?>" target="_blank" rel="noopener" class="text-white/80 transition hover:text-tauf-gold" aria-label="<?php echo e($name); ?>">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><use href="#icon-<?php echo e($name); ?>"/></svg>
                    </a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

    
<header data-header class="w-full border-b border-gray-100 bg-white/95 backdrop-blur transition-shadow [&.is-scrolled]:shadow-md">
    <div class="container-tauf flex h-20 items-center justify-between gap-4">
        <a href="<?php echo e(route('home')); ?>" class="flex shrink-0 items-center gap-3">
            <img src="<?php echo e(asset('logo.jpg')); ?>" alt="<?php echo e($siteName ?? 'ONG TAUF'); ?>" class="h-14 w-14 rounded-full object-cover ring-2 ring-tauf-gold">
            <span class="leading-tight block">
                <span class="block font-display text-lg font-extrabold text-tauf-blue"><?php echo e($siteName ?? 'ONG TAUF'); ?></span>
                <span class="block text-[11px] font-semibold uppercase tracking-widest text-tauf-green">Tout arbre, une forêt</span>
            </span>
        </a>

        <nav class="hidden items-center gap-px xl:flex">
            <a href="<?php echo e(route('home')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('home') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Accueil</a>

            <a href="<?php echo e(route('pages.show', ['page' => 'a-propos'])); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('pages.about') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">À propos</a>

            <a href="<?php echo e(route('bibliography')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('bibliography') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Bibliographie</a>

            <a href="<?php echo e(route('dictee')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('dictee') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Dictée P.G.L.</a>

            <a href="<?php echo e(route('test.show')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('test.*') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Test TAUF</a>

            <a href="<?php echo e(route('formations.index')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('formations.*') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Formations</a>
            <a href="<?php echo e(route('posts.index')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('posts.*') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Actualités</a>
            <a href="<?php echo e(route('projects.index')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('projects.*') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Réalisations</a>
            <a href="<?php echo e(route('join')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('join') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Nous rejoindre</a>
            <a href="<?php echo e(route('contact')); ?>" class="whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] font-semibold <?php echo e($is('contact') ? 'text-tauf-green' : 'text-tauf-ink hover:text-tauf-green'); ?>">Contact</a>
        </nav>

        <div class="hidden items-center gap-3 xl:flex">
            <a href="<?php echo e(route('pages.show', ['page' => 'nous-soutenir'])); ?>" class="btn-gold whitespace-nowrap !px-4 !py-2.5 text-xs">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.6l-1-1a5.5 5.5 0 10-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 000-7.8z"/></svg>
                Faire un don
            </a>
        </div>

        <button data-mobile-toggle="#mobile-menu" class="rounded-lg p-2 text-tauf-ink xl:hidden" aria-label="Menu">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
    </header>
</div>


<div id="mobile-menu" class="hidden border-t border-gray-100 bg-white xl:hidden">
    <button data-mobile-toggle="#mobile-menu" class="absolute top-4 right-4 p-2 text-tauf-ink z-20" aria-label="Fermer le menu">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div class="container-tauf max-h-[calc(100vh-4rem)] space-y-1 overflow-y-auto py-4 px-3 sm:px-6">
        <a href="<?php echo e(route('home')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('home') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Accueil</a>
        <div class="border-t border-gray-100 my-2"></div>
        <a href="<?php echo e(route('pages.show', ['page' => 'a-propos'])); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('pages.about') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">À propos</a>
        <a href="<?php echo e(route('bibliography')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('bibliography') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Bibliographie</a>
        <a href="<?php echo e(route('dictee')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('dictee') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Dictée P.G.L.</a>
        <a href="<?php echo e(route('test.show')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('test.*') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Test TAUF</a>
        <a href="<?php echo e(route('test.alumni')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('test.alumni') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Anciens lauréats du Test TAUF</a>
        <div class="border-t border-gray-100 my-2"></div>
        <a href="<?php echo e(route('formations.index')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('formations.*') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Formations</a>
        <a href="<?php echo e(route('posts.index')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('posts.*') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Actualités</a>
        <a href="<?php echo e(route('projects.index')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('projects.*') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Réalisations</a>
        <a href="<?php echo e(route('join')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors <?php echo e($is('join') ? 'text-tauf-green font-bold bg-tauf-green/10' : ''); ?>">Nous rejoindre</a>
        <a href="<?php echo e(route('contact')); ?>" class="block rounded-xl px-4 py-3 font-semibold text-tauf-ink hover:bg-tauf-green/50 hover:text-tauf-green transition-colors">Contact</a>
        <div class="border-t border-gray-100 my-3"></div>
        <a href="<?php echo e(route('pages.show', ['page' => 'nous-soutenir'])); ?>" class="flex items-center justify-center rounded-xl px-4 py-3 font-bold bg-tauf-green text-white hover:bg-tauf-green-dark transition-colors shadow-lg">Faire un don</a>
    </div>
</div>
<?php /**PATH C:\Project\tauf_ong\resources\views\partials\front\header.blade.php ENDPATH**/ ?>