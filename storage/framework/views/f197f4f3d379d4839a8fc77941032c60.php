<?php $__env->startSection('title', 'Bibliographie de ' . tauf_setting('president_name', 'Narcisse SAMBIENI')); ?>
<?php $__env->startSection('meta_description', tauf_setting('president_name', 'Narcisse SAMBIENI') . ' — parcours, publications, ouvrages et contributions du président de l’ONG TAUF.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => ''.e('Bibliographie de ' . tauf_setting('president_name', 'Narcisse SAMBIENI')).'','subtitle' => ''.e('Parcours, publications, ouvrages et contributions de ' . tauf_setting('president_name', 'Narcisse SAMBIENI') . ', président de l’ONG TAUF.').'','crumbs' => ['À propos' => route('pages.show', ['page' => 'a-propos']), 'Bibliographie' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e('Bibliographie de ' . tauf_setting('president_name', 'Narcisse SAMBIENI')).'','subtitle' => ''.e('Parcours, publications, ouvrages et contributions de ' . tauf_setting('president_name', 'Narcisse SAMBIENI') . ', président de l’ONG TAUF.').'','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['À propos' => route('pages.show', ['page' => 'a-propos']), 'Bibliographie' => null])]); ?>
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

    
    <section class="container-tauf py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-[18rem_1fr] lg:gap-16">
            <div class="flex flex-col items-center text-center lg:items-start">
                <div class="relative">
                    <div class="absolute -inset-2 rounded-[2rem] bg-gradient-to-br from-tauf-gold/40 to-tauf-green/20 blur-xl"></div>
                    <div class="relative overflow-hidden rounded-[2rem] bg-tauf-green-light shadow-xl ring-4 ring-tauf-gold/60">
                        <img src="<?php echo e(upload_url(tauf_setting('president_photo', 'images/placeholder.svg'))); ?>"
                             alt="<?php echo e(tauf_setting('president_name', 'Président de l’ONG TAUF')); ?>"
                             class="h-72 object-cover">
                    </div>
                </div>
                <div class="mt-6 text-center lg:text-left">
                    <p class="font-display text-2xl font-bold text-tauf-ink"><?php echo e(tauf_setting('president_name', 'Président de l’ONG TAUF')); ?></p>
                    <p class="mt-1 text-sm font-semibold uppercase tracking-[0.2em] text-tauf-green">Fondateur, Président du conseil d’administration</p>
                    <?php if(tauf_setting('president_email')): ?>
                        <a href="mailto:<?php echo e(tauf_setting('president_email')); ?>" class="mt-2 inline-block break-all text-sm font-medium text-tauf-ink transition hover:text-tauf-green"><?php echo e(tauf_setting('president_email')); ?></a>
                    <?php endif; ?>
                    <div class="mt-5 flex flex-wrap justify-center gap-2 lg:justify-start">
                        <a href="<?php echo e(route('pages.show', ['page' => 'a-propos'])); ?>#mot-du-president" class="inline-flex items-center gap-1.5 rounded-full border border-tauf-green/30 bg-tauf-green-light px-4 py-2 text-xs font-semibold text-tauf-green transition hover:bg-tauf-green hover:text-white">
                            Mot d’encouragement
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                        </a>
                        <a href="<?php echo e(route('pages.show', ['page' => 'a-propos'])); ?>" class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">
                            À propos
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Parcours</span>
                <h2 class="section-title">Le parcours du président</h2>
                <div class="prose-tauf mt-6 max-w-3xl">
                    <?php $__currentLoopData = array_filter(preg_split('/\R{2,}/u', (string) tauf_setting('president_bio', ''))); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="<?php echo \Illuminate\Support\Arr::toCssClasses(['text-lg font-semibold text-tauf-ink' => $loop->first, 'mt-3' => ! $loop->first]); ?>"><?php echo e(trim($paragraph)); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>

    
    <section class="bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf">
            <div class="mx-auto max-w-3xl text-center">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Publications</span>
                <h2 class="section-title">Ouvrages et publications</h2>
                <p class="mt-4 text-tauf-gray">Découvrez les publications, ouvrages et contributions du président de l’ONG TAUF en faveur de la langue française, de la lecture et de l’entrepreneuriat jeunesse.</p>
            </div>
            <div class="prose-tauf mx-auto mt-10 max-w-4xl rounded-3xl bg-white p-8 shadow-sm sm:p-10">
                <?php if($page && $page->body): ?>
                    <?php echo $page->body; ?>

                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="bg-tauf-green-dark py-14 text-center text-white">
        <div class="container-tauf">
            <div class="mx-auto max-w-2xl">
                <h2 class="font-display text-3xl font-extrabold">Envie d’en savoir plus ?</h2>
                <p class="mx-auto mt-4 max-w-2xl text-white/85">Découvrez les programmes et les actions de l’ONG TAUF.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="<?php echo e(route('pages.show', ['page' => 'a-propos'])); ?>" class="btn-gold">À propos de l’ONG TAUF</a>
                    <a href="<?php echo e(route('programs.index')); ?>" class="btn-outline">Nos programmes</a>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\bibliography\index.blade.php ENDPATH**/ ?>