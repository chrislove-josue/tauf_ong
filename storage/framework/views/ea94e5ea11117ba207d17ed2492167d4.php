<?php $__env->startSection('title', 'Questions fréquentes'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'Questions fréquentes','subtitle' => 'Vous avez des questions ? Nous avons les réponses.','crumbs' => ['FAQ' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Questions fréquentes','subtitle' => 'Vous avez des questions ? Nous avons les réponses.','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['FAQ' => null])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal31425b926ac2bef100302cf3b4560835)): ?>
<?php $attributes = $__attributesOriginal31425b926ac2bef100302cf3b4560835; ?>
<?php unset($__attributesOriginal31425b926ac2bef100302cf3b4560835); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal31425b926ac2bef100302cf3b4560835)): ?>
<?php $component = $__componentOriginal31425b926ac2bef100302cf3b4560835; ?>
<?php unset($__componentOriginal31425b926ac2bef100302cf3b4560835); ?>
<?php endif; ?>

    <section class="container-tauf py-16">
        <div class="mx-auto max-w-3xl">
            <?php if($page && $page->body): ?>
                <div class="prose-tauf"><?php echo $page->body; ?></div>
            <?php endif; ?>

            <div class="mt-8 space-y-3">
                <?php
                    $faqs = [
                        ["Qu'est-ce que l'ONG TAUF ?", "L'ONG TAUF est une organisation non gouvernementale béninoise basée à Parakou. Elle œuvre pour la promotion des sciences, des mathématiques et de l'éducation des jeunes, notamment à travers la Dictée PGL Bénin, le Test TAUF, des formations et des actions de terrain."],
                        ["Quelle est la différence entre la Dictée PGL Bénin et le Test TAUF ?", "La Dictée PGL Bénin est un concours éducatif centré sur la maîtrise de la langue française. Le Test TAUF est une autre activité de l'ONG TAUF : les modalités, objectifs et inscriptions sont présentés sur la page dédiée au Test TAUF."],
                        ["Comment m'inscrire à la Dictée PGL, au Test TAUF ou à une formation ?", "Rendez-vous sur la page du programme concerné (Dictée PGL, Test TAUF ou Formations), puis remplissez le formulaire d'inscription. Suivez les instructions indiquées sur la page, notamment pour le paiement Mobile Money lorsque cela est demandé."],
                        ["Comment participer à un événement ou à une activité de l'ONG ?", "Consultez les actualités et les réalisations du site pour suivre les activités en cours. Pour toute participation, contactez l'équipe via le formulaire de contact ou par téléphone."],
                        ["Comment soutenir l'ONG TAUF ou devenir bénévole ?", "Vous pouvez soutenir l'ONG TAUF par un don, un partenariat ou un engagement bénévole. Les informations utiles sont disponibles sur les pages « Nous soutenir » et « Nous rejoindre »."],
                        ["Comment contacter l'ONG TAUF ?", "Vous pouvez nous écrire via le formulaire de contact, par e-mail à " . tauf_setting('contact_email', 'ongtauf2022@gmail.com') . " ou par téléphone au " . tauf_setting('contact_phone', '01 95 07 55 09') . ". L'ONG TAUF est basée à Parakou, République du Bénin."],
                    ];
                ?>

                <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <button data-accordion-trigger class="flex w-full items-center justify-between gap-4 px-6 py-4 text-left">
                            <span class="font-display font-bold text-tauf-ink"><?php echo e($faq[0]); ?></span>
                            <svg data-accordion-icon class="h-5 w-5 shrink-0 text-tauf-green transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="accordion-body">
                            <p class="px-6 pb-5 text-sm text-tauf-gray"><?php echo e($faq[1]); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-12 rounded-3xl bg-tauf-cream p-8 text-center">
                <h2 class="font-display text-xl font-bold text-tauf-ink">Vous ne trouvez pas votre réponse ?</h2>
                <p class="mt-2 text-sm text-tauf-gray">Notre équipe est à votre écoute.</p>
                <a href="<?php echo e(route('contact')); ?>" class="btn-primary mt-5">Nous contacter</a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\faq.blade.php ENDPATH**/ ?>