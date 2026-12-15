<?php $__env->startSection('title', $event->title); ?>

<?php $__env->startSection('meta_description', $event->excerpt ?: $event->title); ?>

<?php $__env->startSection('og_image', upload_url($event->cover)); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => $event->title,'subtitle' => $event->excerpt,'image' => $event->cover,'crumbs' => ['Actualités & événements' => route('posts.index'), Str::limit($event->title, 40) => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event->title),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event->excerpt),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event->cover),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Actualités & événements' => route('posts.index'), Str::limit($event->title, 40) => null])]); ?>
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
            <article class="lg:col-span-2">
                <div class="mb-6 flex flex-wrap gap-4">
                    <div class="flex items-center gap-3 rounded-2xl bg-tauf-green-light px-5 py-3">
                        <svg class="h-6 w-6 text-tauf-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        <div>
                            <p class="text-xs text-tauf-gray">Date</p>
                            <p class="text-sm font-bold text-tauf-green-dark"><?php echo e(french_date($event->starts_at, 'd F Y')); ?></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 rounded-2xl bg-tauf-green-light px-5 py-3">
                        <svg class="h-6 w-6 text-tauf-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        <div>
                            <p class="text-xs text-tauf-gray">Heure</p>
                            <p class="text-sm font-bold text-tauf-green-dark"><?php echo e($event->starts_at->format('H:i')); ?><?php echo e($event->ends_at ? ' - '.$event->ends_at->format('H:i') : ''); ?></p>
                        </div>
                    </div>
                    <?php if($event->location): ?>
                        <div class="flex items-center gap-3 rounded-2xl bg-tauf-green-light px-5 py-3">
                            <svg class="h-6 w-6 text-tauf-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            <div>
                                <p class="text-xs text-tauf-gray">Lieu</p>
                                <p class="text-sm font-bold text-tauf-green-dark"><?php echo e($event->location); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="flex items-center gap-3 rounded-2xl bg-tauf-green-light px-5 py-3">
                        <svg class="h-6 w-6 text-tauf-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        <div>
                            <p class="text-xs text-tauf-gray">Vues</p>
                            <p class="text-sm font-bold text-tauf-green-dark"><?php echo e(number_format($event->views, 0, ',', ' ')); ?></p>
                        </div>
                    </div>
                </div>

                <?php if($event->cover): ?>
                    <img src="<?php echo e(upload_url($event->cover)); ?>" alt="<?php echo e($event->title); ?>" class="mb-8 w-full rounded-3xl object-cover">
                <?php endif; ?>

                <div class="prose-tauf"><?php echo $event->body ?: '<p>'.e($event->excerpt).'</p>'; ?></div>

                <div class="mt-8">
                    <?php if (isset($component)) { $__componentOriginal5fe230e04b59043e243f90c6ba8d7942 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5fe230e04b59043e243f90c6ba8d7942 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.share','data' => ['title' => $event->title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.share'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event->title)]); ?>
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
            </article>

            <aside class="space-y-6">
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <h3 class="font-display text-lg font-bold text-tauf-ink">Ajouter à l'agenda</h3>
                    <p class="mt-2 text-sm text-tauf-gray">Ne manquez pas cet événement.</p>
                    <a href="<?php echo e(route('contact')); ?>" class="btn-primary mt-4 w-full !py-2.5 text-xs">Plus d'informations</a>
                </div>
                <?php if($others->isNotEmpty()): ?>
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-tauf-ink">Autres événements</h3>
                        <ul class="mt-4 space-y-3">
                            <?php $__currentLoopData = $others; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a href="<?php echo e(route('events.show', $other)); ?>" class="text-sm text-tauf-gray hover:text-tauf-green"><?php echo e($other->title); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\events\show.blade.php ENDPATH**/ ?>