<?php $__env->startSection('title', 'Nous rejoindre'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'Nous rejoindre','subtitle' => 'Bénévolat, adhésion, stages et recrutement : engagez-vous à nos côtés.','crumbs' => ['Nous rejoindre' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nous rejoindre','subtitle' => 'Bénévolat, adhésion, stages et recrutement : engagez-vous à nos côtés.','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Nous rejoindre' => null])]); ?>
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
            <?php else: ?>
                <p class="text-tauf-gray">
                    <?php echo e(tauf_setting('join_info', "Rejoignez l'ONG TAUF en tant que bénévole, adhérent, stagiaire ou collaborateur. Votre énergie et vos compétences sont précieuses pour faire vivre nos programmes.")); ?>

                </p>
            <?php endif; ?>
        </div>

        <div class="mx-auto mt-12 grid max-w-4xl gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <?php $__currentLoopData = [
                ['title' => 'Devenir bénévole', 'text' => "Donnez de votre temps pour nos événements et programmes."],
                ['title' => 'Adhérer', 'text' => "Rejoignez l'association et participez à la vie de l'ONG."],
                ['title' => 'Faire un stage', 'text' => "Étudiant(e) ? Vivez une expérience de terrain enrichissante."],
                ['title' => 'Recrutement', 'text' => "Consultez nos opportunités d'emploi et candidatures."],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="reveal rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <h3 class="font-display font-bold text-tauf-ink"><?php echo e($card['title']); ?></h3>
                    <p class="mt-2 text-sm text-tauf-gray"><?php echo e($card['text']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mx-auto mt-12 max-w-3xl rounded-3xl bg-tauf-green p-8 text-center text-white sm:p-12">
            <h2 class="font-display text-2xl font-bold">Envie de nous rejoindre ?</h2>
            <p class="mt-3 text-white/85">
                Envoyez-nous votre candidature à
                <a href="mailto:<?php echo e(tauf_setting('join_email', tauf_setting('contact_email', 'contact@ongtauf.org'))); ?>" class="font-semibold underline">
                    <?php echo e(tauf_setting('join_email', tauf_setting('contact_email', 'contact@ongtauf.org'))); ?>

                </a>
                ou via le formulaire de contact.
            </p>
            <a href="<?php echo e(route('contact')); ?>" class="btn-gold mt-6">Nous écrire</a>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\join.blade.php ENDPATH**/ ?>