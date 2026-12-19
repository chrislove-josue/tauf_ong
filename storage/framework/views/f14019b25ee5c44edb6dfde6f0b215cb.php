

<?php $__env->startSection('title', $program->title); ?>
<?php $__env->startSection('meta_description', $program->meta_description ?: $program->excerpt ?: $program->title); ?>
<?php $__env->startSection('og_image', upload_url($program->cover)); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => $program->title,'subtitle' => $program->subtitle,'image' => $program->cover ?: 'images/programs/dictee.svg','crumbs' => ['Programmes' => route('programs.index'), $program->title => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($program->title),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($program->subtitle),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($program->cover ?: 'images/programs/dictee.svg'),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Programmes' => route('programs.index'), $program->title => null])]); ?>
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
        <div class="grid gap-12 lg:grid-cols-3">
            <div class="lg:col-span-2 reveal">
                <div class="mb-6 flex flex-wrap items-center gap-4 text-sm text-tauf-gray">
                    <?php if (isset($component)) { $__componentOriginala46eec5603ece9985493b0e0586a65ae = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala46eec5603ece9985493b0e0586a65ae = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.views','data' => ['count' => $program->views]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.views'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($program->views)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala46eec5603ece9985493b0e0586a65ae)): ?>
<?php $attributes = $__attributesOriginala46eec5603ece9985493b0e0586a65ae; ?>
<?php unset($__attributesOriginala46eec5603ece9985493b0e0586a65ae); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala46eec5603ece9985493b0e0586a65ae)): ?>
<?php $component = $__componentOriginala46eec5603ece9985493b0e0586a65ae; ?>
<?php unset($__componentOriginala46eec5603ece9985493b0e0586a65ae); ?>
<?php endif; ?>
                    <span class="inline-flex items-center gap-2 rounded-full bg-tauf-cream px-3 py-1 text-xs font-semibold text-tauf-green">
                        <span class="h-1.5 w-1.5 rounded-full bg-tauf-gold"></span>
                        Programme ONG TAUF
                    </span>
                </div>

                <?php if($program->cover): ?>
                    <img src="<?php echo e(upload_url($program->cover)); ?>" alt="<?php echo e($program->title); ?>" class="mb-8 w-full rounded-3xl object-cover shadow-soft">
                <?php endif; ?>

                <div class="prose-tauf">
                    <?php echo $program->body ?: '<p class="text-lg leading-relaxed text-tauf-gray">'.e($program->excerpt ?: "Description de ce programme à venir.").'</p>'; ?>

                </div>

                <div class="mt-10 border-t border-gray-100 pt-6">
                    <?php if (isset($component)) { $__componentOriginal5fe230e04b59043e243f90c6ba8d7942 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5fe230e04b59043e243f90c6ba8d7942 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.share','data' => ['title' => $program->title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.share'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($program->title)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5fe230e04b59043e243f90c6ba8d7942)): ?>
<?php $attributes = $__attributesOriginal5fe230e04b59043e243f90c6ba8d7942; ?>
<?php unset($__attributesOriginal5fe230e04b59043e243f90c6ba8d7942); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5fe230e04b59043e243f90c6ba8d7942)): ?>
<?php $component = $__componentOriginal5fe230e04b59043e243f90c6ba8d7942; ?>
<?php unset($__componentOriginal5fe230e04b59043e243f90c6ba8d7942); ?>
<?php endif; ?>
                </div>
            </div>

            <aside class="space-y-5 reveal">
                <div class="rounded-2xl bg-tauf-green p-6 text-white shadow-soft">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-tauf-gold">Participer</p>
                    <h3 class="mt-2 font-display text-xl font-bold">Rejoindre ce programme</h3>
                    <p class="mt-3 text-sm leading-relaxed text-white/85">Intéressé(e) par ce programme ? Contactez-nous pour en savoir plus, participer ou devenir partenaire.</p>
                    <a href="<?php echo e(route('contact')); ?>" class="btn-gold mt-5 w-full !py-2.5 text-xs">Nous contacter</a>
                </div>

                <?php if($others->isNotEmpty()): ?>
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-tauf-ink">Autres programmes</h3>
                        <ul class="mt-4 space-y-4">
                            <?php $__currentLoopData = $others; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(program_url($other)); ?>" class="group flex items-center gap-3">
                                        <img src="<?php echo e(upload_url($other->cover)); ?>" alt="" class="h-14 w-14 flex-shrink-0 rounded-xl object-cover bg-tauf-cream">
                                        <span class="text-sm font-medium text-tauf-gray transition group-hover:text-tauf-green"><?php echo e($other->title); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <a href="<?php echo e(route('programs.index')); ?>" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-tauf-green hover:text-tauf-green-light">
                            Tous les programmes
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                        </a>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/front/programs/show.blade.php ENDPATH**/ ?>