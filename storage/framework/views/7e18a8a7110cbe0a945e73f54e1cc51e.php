<?php $__env->startSection('title', $project->title); ?>

<?php $__env->startSection('meta_description', $project->excerpt ?: $project->title); ?>

<?php $__env->startSection('og_image', upload_url($project->cover)); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => $project->title,'subtitle' => $project->excerpt,'image' => $project->cover,'crumbs' => ['Réalisations' => route('projects.index'), $project->title => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->title),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->excerpt),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->cover),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Réalisations' => route('projects.index'), $project->title => null])]); ?>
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
            <div class="lg:col-span-2 space-y-10">
                <?php if($project->cover): ?>
                    <img src="<?php echo e(upload_url($project->cover)); ?>" alt="<?php echo e($project->title); ?>" class="w-full rounded-3xl object-cover">
                <?php endif; ?>

                <?php if($project->indicators): ?>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <?php $__currentLoopData = $project->indicators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indicator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="rounded-2xl bg-tauf-green-light p-5 text-center">
                                <div class="font-display text-2xl font-extrabold text-tauf-green"><?php echo e($indicator['value'] ?? ''); ?></div>
                                <p class="mt-1 text-xs font-medium text-tauf-green-dark"><?php echo e($indicator['label'] ?? ''); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <?php $__currentLoopData = ['context' => 'Contexte', 'objectives' => 'Objectifs', 'results' => 'Résultats']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($project->$field): ?>
                        <div>
                            <h2 class="section-title mb-4 !text-2xl"><?php echo e($label); ?></h2>
                            <div class="prose-tauf"><?php echo $project->$field; ?></div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($project->gallery): ?>
                    <div>
                        <h2 class="section-title mb-4 !text-2xl">Galerie</h2>
                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                            <?php $__currentLoopData = $project->gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button" data-image-modal="<?php echo e(upload_url($image)); ?>" data-image-title="<?php echo e($project->title); ?>" class="block w-full overflow-hidden rounded-2xl">
                                    <img src="<?php echo e(upload_url($image)); ?>" alt="<?php echo e($project->title); ?>" class="h-40 w-full object-cover transition hover:scale-105">
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="space-y-4">
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <h3 class="font-display text-lg font-bold text-tauf-ink">Informations</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <?php if($project->location): ?>
                            <div class="flex justify-between gap-4"><dt class="text-tauf-gray">Lieu</dt><dd class="font-semibold text-tauf-ink"><?php echo e($project->location); ?></dd></div>
                        <?php endif; ?>
                        <?php if($project->started_at): ?>
                            <div class="flex justify-between gap-4"><dt class="text-tauf-gray">Début</dt><dd class="font-semibold text-tauf-ink"><?php echo e(french_date($project->started_at)); ?></dd></div>
                        <?php endif; ?>
                        <?php if($project->ended_at): ?>
                            <div class="flex justify-between gap-4"><dt class="text-tauf-gray">Fin</dt><dd class="font-semibold text-tauf-ink"><?php echo e(french_date($project->ended_at)); ?></dd></div>
                        <?php endif; ?>
                        <div class="flex justify-between gap-4"><dt class="text-tauf-gray">Vues</dt><dd class="font-semibold text-tauf-ink"><?php echo e(number_format($project->views, 0, ',', ' ')); ?></dd></div>
                    </dl>
                    <div class="mt-5">
                        <?php if (isset($component)) { $__componentOriginal5fe230e04b59043e243f90c6ba8d7942 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5fe230e04b59043e243f90c6ba8d7942 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.share','data' => ['title' => $project->title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.share'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project->title)]); ?>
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
                <?php if($others->isNotEmpty()): ?>
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-tauf-ink">Autres réalisations</h3>
                        <ul class="mt-4 space-y-3">
                            <?php $__currentLoopData = $others; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a href="<?php echo e(route('projects.show', $other)); ?>" class="text-sm text-tauf-gray hover:text-tauf-green"><?php echo e($other->title); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\projects\show.blade.php ENDPATH**/ ?>