<?php
    $socials = [
        'facebook_url' => ['icon' => 'facebook', 'label' => 'Facebook'],
        'instagram_url' => ['icon' => 'instagram', 'label' => 'Instagram'],
        'linkedin_url' => ['icon' => 'linkedin', 'label' => 'LinkedIn'],
        'youtube_url' => ['icon' => 'youtube', 'label' => 'YouTube'],
        'twitter_url' => ['icon' => 'twitter', 'label' => 'X (Twitter)'],
        'tiktok_url' => ['icon' => 'tiktok', 'label' => 'TikTok'],
    ];
?>

<footer class="relative mt-20 overflow-hidden bg-tauf-green-dark text-white/80">
    <div class="pointer-events-none absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 20%, #fff 1px, transparent 1px); background-size: 28px 28px;"></div>
    <div class="container-tauf relative grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-4">
        <div>
            <div class="flex items-center gap-3">
                <img src="<?php echo e(asset('logo.jpg')); ?>" alt="<?php echo e($siteName ?? 'ONG TAUF'); ?>" class="h-16 w-16 rounded-full object-cover ring-2 ring-tauf-gold">
                <div>
                    <p class="font-display text-lg font-extrabold text-white"><?php echo e($siteName ?? 'ONG TAUF'); ?></p>
                    <p class="text-xs uppercase tracking-widest text-tauf-gold">Tout arbre, une forêt</p>
                </div>
            </div>
            <p class="mt-5 text-sm leading-relaxed">
                <?php echo e(tauf_setting('site_description', "ONG béninoise dédiée à la promotion des sciences et des mathématiques et à l'éducation des jeunes, à travers la Dictée PGL Bénin, le Test TAUF et d'autres programmes éducatifs et sociaux.")); ?>

            </p>
            <div class="mt-5 flex flex-wrap gap-2">
                <?php $__currentLoopData = $socials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(tauf_setting($key)): ?>
                        <a href="<?php echo e(tauf_setting($key)); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($social['label']); ?>"
                           class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-tauf-gold hover:text-tauf-ink">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><use href="#icon-<?php echo e($social['icon']); ?>"/></svg>
                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Liens rapides</h3>
            <ul class="mt-5 space-y-2.5 text-sm">
                <li><a href="<?php echo e(route('pages.show', ['page' => 'a-propos'])); ?>" class="transition hover:text-tauf-gold">À propos de nous</a></li>
                <li><a href="<?php echo e(route('bibliography')); ?>" class="transition hover:text-tauf-gold">Bibliographie</a></li>
                <li><a href="<?php echo e(route('test.show')); ?>" class="transition hover:text-tauf-gold">Test TAUF</a></li>
                <li><a href="<?php echo e(route('formations.index')); ?>" class="transition hover:text-tauf-gold">Formations</a></li>
                <li><a href="<?php echo e(route('posts.index')); ?>" class="transition hover:text-tauf-gold">Actualités</a></li>
                <li><a href="<?php echo e(route('projects.index')); ?>" class="transition hover:text-tauf-gold">Réalisations</a></li>
                <li><a href="<?php echo e(route('join')); ?>" class="transition hover:text-tauf-gold">Nous rejoindre</a></li>
            </ul>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Nos programmes</h3>
            <ul class="mt-5 space-y-2.5 text-sm">
                <?php $__empty_1 = true; $__currentLoopData = ($footerPrograms ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li><a href="<?php echo e(program_url($fp)); ?>" class="transition hover:text-tauf-gold"><?php echo e($fp->title); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li><a href="<?php echo e(route('programs.index')); ?>" class="transition hover:text-tauf-gold">Tous nos programmes</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Restons en contact</h3>
            <ul class="mt-5 space-y-3 text-sm">
                <li class="flex gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-tauf-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <?php echo e(tauf_setting('contact_address', 'Cotonou, Bénin')); ?>

                </li>
                <li class="flex gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-tauf-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012 4.2 2 2 0 014 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8 9.8a16 16 0 006 6l1.2-1.2a2 2 0 012.1-.5c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/></svg>
                    <?php echo e(tauf_setting('contact_phone', '01 95 07 55 09')); ?><?php if(tauf_setting('contact_phone2')): ?><br><?php echo e(tauf_setting('contact_phone2')); ?><?php endif; ?> <?php if(tauf_setting('contact_phone3')): ?><br><?php echo e(tauf_setting('contact_phone3')); ?><?php endif; ?>
                </li>
                <li class="flex gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-tauf-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
                    <?php echo e(tauf_setting('contact_email', 'contact@ongtauf.org')); ?>

                </li>
            </ul>

            <form action="<?php echo e(route('newsletter.store')); ?>" method="POST" class="mt-5">
                <?php echo csrf_field(); ?>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-white/70">Newsletter</label>
                <div class="flex overflow-hidden rounded-full bg-white/10 p-1">
                    <input type="email" name="email" required placeholder="Votre e-mail"
                           class="w-full bg-transparent px-3 text-sm text-white placeholder-white/50 focus:outline-none">
                    <button class="shrink-0 rounded-full bg-tauf-gold px-4 py-2 text-xs font-bold text-tauf-ink transition hover:bg-tauf-gold-dark">OK</button>
                </div>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-300"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </form>
        </div>
    </div>

    <div class="border-t border-white/10  text-md ">
        <div class="container-tauf flex flex-col items-center justify-between gap-3 py-5 text-xs sm:flex-row">
            <p>© <?php echo e(date('Y')); ?> <?php echo e($siteName ?? 'ONG TAUF'); ?>. Tous droits réservés</p>
        <div>
            <p>
              Conçu et développé par 
        <span class="text-white">
            <a href="https://wa.me/22998123353" target="_blank" rel="noopener noreferrer" class="underline decoration-tauf-gold underline-offset-2 transition hover:text-tauf-gold">CJN TECH</a>
        </span>. 
            </p>
        </div>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="<?php echo e(route('pages.show', ['page' => 'mentions-legales'])); ?>" class="transition hover:text-tauf-gold">Mentions légales</a>
                <a href="<?php echo e(route('pages.show', ['page' => 'politique-de-confidentialite'])); ?>" class="transition hover:text-tauf-gold">Politique de confidentialité</a>
                <a href="<?php echo e(route('pages.show', ['page' => 'faq'])); ?>" class="transition hover:text-tauf-gold">FAQ</a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\Project\tauf_ong\resources\views/partials/front/footer.blade.php ENDPATH**/ ?>