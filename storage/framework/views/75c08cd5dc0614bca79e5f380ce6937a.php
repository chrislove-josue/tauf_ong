<?php $__env->startSection('title', 'Réalisations & galerie'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'Réalisations & galerie','subtitle' => 'Découvrez les projets menés par l\'ONG TAUF, leur impact, ainsi que nos photos, vidéos et documents.','crumbs' => ['Réalisations & galerie' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Réalisations & galerie','subtitle' => 'Découvrez les projets menés par l\'ONG TAUF, leur impact, ainsi que nos photos, vidéos et documents.','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Réalisations & galerie' => null])]); ?>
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
        <h2 class="section-title mb-8">Nos réalisations</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php $__empty_2 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                <a href="<?php echo e(route('projects.show', $project)); ?>" class="card reveal group overflow-hidden">
                    <div class="card-media">
                        <img src="<?php echo e(upload_url($project->cover)); ?>" alt="<?php echo e($project->title); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-6">
                        <?php if($project->location): ?>
                            <span class="inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-wider text-tauf-gold-dark">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                <?php echo e($project->location); ?>

                            </span>
                        <?php endif; ?>
                        <h3 class="mt-1 font-display text-lg font-bold text-tauf-ink group-hover:text-tauf-green"><?php echo e($project->title); ?></h3>
                        <p class="mt-2 line-clamp-3 text-sm text-tauf-gray"><?php echo e($project->excerpt); ?></p>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                <p class="col-span-full rounded-2xl bg-tauf-cream p-8 text-center text-tauf-gray">Aucune réalisation publiée pour le moment.</p>
            <?php endif; ?>
        </div>
        <div class="mt-10"><?php echo e($projects->links()); ?></div>
    </section>

    <section class="bg-tauf-cream py-16">
        <div class="container-tauf">
            <h2 class="section-title mb-8">Galerie photos</h2>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php $__empty_2 = true; $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                    <a href="<?php echo e(route('media.album', $album)); ?>" class="card reveal group overflow-hidden">
                        <div class="card-media relative">
                            <img src="<?php echo e(upload_url($album->cover)); ?>" alt="<?php echo e($album->name); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute bottom-3 right-3 rounded-full bg-black/60 px-3 py-1 text-xs font-semibold text-white"><?php echo e($album->images_count); ?> photos</span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-display font-bold text-tauf-ink group-hover:text-tauf-green"><?php echo e($album->name); ?></h3>
                            <?php if($album->description): ?><p class="mt-1 line-clamp-2 text-sm text-tauf-gray"><?php echo e($album->description); ?></p><?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                    <p class="col-span-full rounded-2xl bg-white p-8 text-center text-tauf-gray">Aucun album pour le moment.</p>
                <?php endif; ?>
            </div>

            <?php if($videos->isNotEmpty()): ?>
                <h2 class="section-title mb-8 mt-16">Vidéos</h2>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" data-video-modal="<?php echo e($video->url ?: upload_url($video->file_path)); ?>" data-video-title="<?php echo e($video->title); ?>" class="card group cursor-pointer overflow-hidden text-left">
                            <div class="card-media relative bg-tauf-ink">
                                <img src="<?php echo e(upload_url($video->cover ?? $video->album?->cover)); ?>" alt="<?php echo e($video->title); ?>" class="h-full w-full object-cover opacity-60">
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-tauf-red text-white shadow-lg transition group-hover:scale-110"><svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
                                </span>
                            </div>
                            <div class="p-5"><h3 class="font-display font-bold text-tauf-ink"><?php echo e($video->title); ?></h3></div>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <?php if($documents->isNotEmpty()): ?>
                <h2 class="section-title mb-8 mt-16">Documents à télécharger</h2>
                <div class="space-y-3">
                    <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $docUrl = filled($doc->url) ? $doc->url : upload_url($doc->file_path); ?>
                        <div class="card flex flex-wrap items-center gap-4 p-4">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-tauf-red/10 text-tauf-red">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-medium text-tauf-ink"><?php echo e($doc->title); ?></span>
                                <?php if($doc->mime): ?>
                                    <span class="text-xs text-tauf-gray"><?php echo e(strtoupper(class_basename(str_replace('/', '-', $doc->mime)))); ?></span>
                                <?php endif; ?>
                            </span>
                            <a href="<?php echo e($docUrl); ?>" target="_blank" rel="noopener" class="text-sm font-semibold text-tauf-gray transition hover:text-tauf-green">Ouvrir</a>
                            <a href="<?php echo e(route('media.download', $doc)); ?>" class="inline-flex items-center gap-2 rounded-full bg-tauf-green px-4 py-2 text-xs font-bold text-white transition hover:bg-tauf-green-dark">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3v12m-5-5l5 5 5-5M4 19h16"/></svg>
                                Télécharger
                            </a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <?php if($albums->isEmpty() && $videos->isEmpty() && $documents->isEmpty()): ?>
                <p class="rounded-2xl bg-white p-8 text-center text-tauf-gray">La galerie sera bientôt enrichie.</p>
            <?php endif; ?>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\realisations\index.blade.php ENDPATH**/ ?>