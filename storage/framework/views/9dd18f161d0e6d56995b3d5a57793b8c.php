<?php $__env->startSection('title', $post->title); ?>

<?php $__env->startSection('meta_description', $post->meta_description ?: $post->excerpt ?: $post->title); ?>

<?php $__env->startSection('og_image', upload_url($post->cover)); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => $post->title,'subtitle' => $post->excerpt,'image' => $post->cover,'crumbs' => ['Actualités' => route('posts.index'), Str::limit($post->title, 40) => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->title),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->excerpt),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->cover),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Actualités' => route('posts.index'), Str::limit($post->title, 40) => null])]); ?>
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
                <div class="mb-6 flex flex-wrap items-center gap-4 text-sm text-tauf-gray">
                    <?php if($post->category): ?>
                        <span class="rounded-full bg-tauf-green-light px-3 py-1 font-semibold text-tauf-green"><?php echo e($post->category->name); ?></span>
                    <?php endif; ?>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        <?php echo e(french_date($post->published_at ?: $post->created_at, 'd F Y')); ?>

                    </span>
                    <?php if($post->author): ?>
                        <span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 016-6h4a6 6 0 016 6v1"/></svg><?php echo e($post->author->name); ?></span>
                    <?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala46eec5603ece9985493b0e0586a65ae = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala46eec5603ece9985493b0e0586a65ae = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.views','data' => ['count' => $post->views]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.views'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->views)]); ?>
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
                </div>

                <?php if($post->cover): ?>
                    <img src="<?php echo e(upload_url($post->cover)); ?>" alt="<?php echo e($post->title); ?>" class="mb-8 w-full rounded-3xl object-cover">
                <?php endif; ?>

                <div class="prose-tauf"><?php echo $post->body; ?></div>

                <div class="mt-10 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-6">
                    <?php if (isset($component)) { $__componentOriginal5fe230e04b59043e243f90c6ba8d7942 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5fe230e04b59043e243f90c6ba8d7942 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.share','data' => ['title' => $post->title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.share'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->title)]); ?>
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
                <?php if($related->isNotEmpty()): ?>
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-tauf-ink">À lire aussi</h3>
                        <ul class="mt-4 space-y-4">
                            <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('posts.show', $item)); ?>" class="group flex gap-3">
                                        <img src="<?php echo e(upload_url($item->cover)); ?>" alt="" class="h-16 w-16 rounded-lg object-cover">
                                        <span class="text-sm font-medium text-tauf-ink group-hover:text-tauf-green"><?php echo e(Str::limit($item->title, 60)); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <div class="rounded-2xl bg-tauf-green p-6 text-white">
                    <h3 class="font-display text-lg font-bold">Newsletter</h3>
                    <p class="mt-2 text-sm text-white/85">Recevez nos actualités directement par e-mail.</p>
                    <form action="<?php echo e(route('newsletter.store')); ?>" method="POST" class="mt-4">
                        <?php echo csrf_field(); ?>
                        <input type="email" name="email" required placeholder="Votre e-mail" class="w-full rounded-full border-0 px-4 py-2.5 text-sm text-tauf-ink focus:outline-none">
                        <button class="btn-gold mt-3 w-full !py-2.5 text-xs">S'inscrire</button>
                    </form>
                </div>
            </aside>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/front/posts/show.blade.php ENDPATH**/ ?>