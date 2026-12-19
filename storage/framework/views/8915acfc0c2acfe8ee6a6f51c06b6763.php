<!DOCTYPE html>
<html lang="fr" class="scroll-smooth overflow-x-clip">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', $siteName ?? 'ONG TAUF'); ?><?php if (! empty(trim($__env->yieldContent('title')))): ?> · <?php echo e($siteName ?? 'ONG TAUF'); ?><?php endif; ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', tauf_setting('site_description', 'ONG TAUF — promotion des sciences, des mathématiques et de l\'éducation au Bénin. Président : Narcisse SAMBIENI.')); ?>">
    <meta name="keywords" content="<?php echo $__env->yieldContent('meta_keywords', tauf_setting('seo_keywords', 'Narcisse SAMBIENI, président Narcisse SAMBIENI, ONG TAUF, Dictée PGL Bénin, éducation, francophonie, Bénin, sciences, mathématiques, concours, dictée, orthographe, grammaire, conjugaison, vocabulaire, culture générale, épreuves, examens, éducation au Bénin, promotion des sciences, promotion des mathématiques, promotion de l\'éducation, ONG, association, organisation non gouvernementale, Bénin, Afrique, francophonie, éducation en Afrique, éducation francophone, concours éducatifs, dictée PGL, dictée PGL Bénin, concours de dictée, concours de mathématiques, concours de sciences, promotion de l\'éducation au Bénin,tout arbre une fôret, ONG TAUF, TAUF, TAUF Bénin, TAUF Afrique, TAUF francophonie, TAUF éducation, TAUF sciences, TAUF mathématiques, Parakou, Alibori, Borgou, Donga, Atacora, Collines, Zou, Mono, Couffo, Atlantique, Littoral, Ouémé, Plateau, Ouémé-Plateau, Ouémé-Plateau-Alibori-Donga-Collines-Zou-Mono-Couffo-Atlantique-Littoral-Borgou-Parakou, Bénin, Afrique, francophonie, éducation en Afrique, éducation francophone, concours éducatifs, dictée PGL, dictée PGL Bénin, concours de dictée, concours de mathématiques, concours de sciences, promotion de l\'éducation au Bénin')); ?> }}">
    <link rel="icon" href="<?php echo e(asset('logo.jpg')); ?>" type="image/jpeg">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo e($siteName ?? 'ONG TAUF'); ?>">
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', $siteName ?? 'ONG TAUF'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('meta_description', tauf_setting('site_description')); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', asset('logo.jpg')); ?>">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta name="twitter:card" content="summary_large_image">

    <?php if(tauf_setting('google_analytics')): ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e(tauf_setting('google_analytics')); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?php echo e(tauf_setting('google_analytics')); ?>');
        </script>

        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WMMD2G27"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
    <?php endif; ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="flex min-h-screen flex-col overflow-x-clip">
    <?php echo $__env->make('partials.front.icons', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-tauf-green focus:px-4 focus:py-2 focus:text-white">Aller au contenu</a>

    <?php echo $__env->make('partials.front.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main id="contenu" class="flex-1">
        <?php if(session('success') || session('newsletter_success')): ?>
            <div class="container-tauf pt-6">
                <div class="rounded-2xl border border-tauf-green/30 bg-tauf-green-light px-5 py-4 text-sm font-medium text-tauf-green-dark">
                    <?php echo e(session('success') ?? session('newsletter_success')); ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal24efc9df412dd5cb11bd31b22c55b6f0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal24efc9df412dd5cb11bd31b22c55b6f0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.duplicate-alert','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.duplicate-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal24efc9df412dd5cb11bd31b22c55b6f0)): ?>
<?php $attributes = $__attributesOriginal24efc9df412dd5cb11bd31b22c55b6f0; ?>
<?php unset($__attributesOriginal24efc9df412dd5cb11bd31b22c55b6f0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal24efc9df412dd5cb11bd31b22c55b6f0)): ?>
<?php $component = $__componentOriginal24efc9df412dd5cb11bd31b22c55b6f0; ?>
<?php unset($__componentOriginal24efc9df412dd5cb11bd31b22c55b6f0); ?>
<?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->make('partials.front.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <button data-back-to-top class="fixed bottom-6 right-6 z-40 flex h-11 w-11 items-center justify-center rounded-full bg-tauf-green text-white shadow-lg opacity-0 transition pointer-events-none hover:bg-tauf-green-dark" aria-label="Haut de page">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
    </button>

    <div data-cookie-banner class="fixed bottom-4 left-4 right-4 z-[60] hidden md:left-auto md:max-w-xl">
        <div class="container-tauf">
            <div class="flex flex-col items-start gap-4 rounded-2xl bg-tauf-ink px-5 py-4 text-sm text-white shadow-2xl sm:flex-row sm:items-center sm:justify-between">
                <p class="flex-1">
                    <?php echo e(tauf_setting('cookie_notice', 'Ce site utilise des cookies pour améliorer votre expérience de navigation. En continuant, vous acceptez notre politique de confidentialité.')); ?>

                    <a href="<?php echo e(route('pages.show', ['page' => 'politique-de-confidentialite'])); ?>" class="font-semibold text-tauf-gold underline">En savoir plus</a>
                </p>
                <div class="flex w-full shrink-0 gap-2 sm:w-auto">
                    <button data-cookie-refuse type="button" class="rounded-full border border-white/30 px-4 py-2 text-xs font-semibold text-white transition hover:border-white">Refuser</button>
                    <button data-cookie-accept type="button" class="btn-gold !py-2 text-xs">Accepter</button>
                </div>
            </div>
        </div>
    </div>

    <div data-video-modal-overlay class="fixed inset-0 z-[80] hidden items-center justify-center bg-tauf-ink/90 p-4 backdrop-blur-sm">
        <div class="relative w-full max-w-4xl">
            <button type="button" data-video-modal-close class="absolute -top-10 right-0 flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20" aria-label="Fermer la vidéo">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
            <div data-video-frame class="overflow-hidden rounded-2xl bg-black shadow-2xl"></div>
            <p data-video-title class="mt-3 text-center font-display text-sm font-bold text-white/90"></p>
        </div>
    </div>

    <?php echo $__env->make('partials.media-lightbox', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH C:\Project\tauf_ong\resources\views/layouts/front.blade.php ENDPATH**/ ?>