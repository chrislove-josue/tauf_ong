<?php $__env->startSection('title', 'Formations · ONG TAUF'); ?>
<?php $__env->startSection('meta_description', 'Découvrez les formations proposées par l’ONG TAUF au Bénin : financement de projets, développement des affaires, management associatif.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'Formations','subtitle' => 'Renforcez vos compétences grâce aux formations proposées par l’ONG TAUF.','crumbs' => ['Formations' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Formations','subtitle' => 'Renforcez vos compétences grâce aux formations proposées par l’ONG TAUF.','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Formations' => null])]); ?>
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

    
    <section class="bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf">
            <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                <div>
                    <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Notre offre</span>
                    <h2 class="section-title">Des formations pour apprendre, entreprendre et s’engager</h2>
                    <p class="mt-5 text-tauf-gray">
                        L’ONG TAUF propose des formations pratiques, ancrées dans la réalité béninoise, pour accompagner les jeunes, les entrepreneurs, les porteurs de projets et les acteurs associatifs. Elles visent à renforcer les compétences nécessaires pour monter des projets viables, développer des activités et structurer des organisations durables.
                    </p>
                    <p class="mt-4 text-tauf-gray">
                        Ces formations s’inscrivent dans la mission plus large de l’ONG TAUF : promouvoir les sciences et les mathématiques, l’éducation et l’esprit d’initiative, et donner à chacun les moyens de transformer ses idées en réalisations concrètes.
                    </p>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-tauf-ink">Public concerné</h3>
                        <p class="mt-2 text-sm text-tauf-gray">Jeunes, étudiants, entrepreneurs, porteurs de projets et responsables associatifs.</p>
                    </div>
                    <div class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-tauf-ink">Modalités</h3>
                        <p class="mt-2 text-sm text-tauf-gray">En présentiel, en petits groupes, alternant apports, ateliers et mises en situation.</p>
                    </div>
                    <div class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-tauf-ink">Résultats</h3>
                        <p class="mt-2 text-sm text-tauf-gray">Compétences opérationnelles, attestation de participation et accompagnement.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="container-tauf py-16">
        <?php $__empty_2 = true; $__currentLoopData = $formations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
            <article class="card group mb-6 overflow-hidden transition hover:shadow-lg">
                <div class="grid gap-0 sm:grid-cols-[14rem_1fr]">
                    <div class="relative overflow-hidden bg-tauf-green-light">
                        <img src="<?php echo e(upload_url($formation->cover)); ?>" alt="<?php echo e($formation->title); ?>" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-full">
                        <?php if($formation->subtitle): ?>
                            <span class="absolute left-4 top-4 rounded-full bg-tauf-green/90 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur"><?php echo e($formation->subtitle); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-col p-6 sm:p-8">
                        <h2 class="font-display text-2xl font-bold text-tauf-ink">
                            <a href="<?php echo e(route('formations.show', $formation)); ?>" class="transition hover:text-tauf-green"><?php echo e($formation->title); ?></a>
                        </h2>
                        <p class="mt-3 flex-1 text-sm leading-relaxed text-tauf-gray">
                            <?php echo e($formation->excerpt ?: Str::limit(strip_tags($formation->body), 180)); ?>

                        </p>
                        <a href="<?php echo e(route('formations.show', $formation)); ?>" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-tauf-green transition hover:gap-3 hover:text-tauf-green-dark">
                            En savoir plus <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
            <p class="rounded-2xl bg-tauf-cream p-8 text-center text-tauf-gray">Aucune formation publiée pour le moment.</p>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\formations\index.blade.php ENDPATH**/ ?>