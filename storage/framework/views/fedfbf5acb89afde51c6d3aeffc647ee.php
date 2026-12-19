

<?php $__env->startSection('title', 'Accueil'); ?>

<?php $__env->startSection('content'); ?>
    
    <section data-slider class="relative min-h-[520px] overflow-hidden bg-tauf-green-dark sm:min-h-[600px]">
        <?php
            $defaultSlides = collect([
                [
                    'title' => 'Ensemble pour une éducation de base de qualité au Bénin',
                    'subtitle' => 'ONG TAUF',
                    'text' => 'Nous œuvrons pour l\'épanouissement des jeunes à travers la promotion des sciences et des mathématiques et des programmes éducatifs, culturels et sociaux.',
                ],
            ]);
            $heroSlides = $slides->isNotEmpty() ? $slides : $defaultSlides;
        ?>

        <?php $__empty_1 = true; $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div data-slide class="absolute inset-0 transition-opacity duration-1000">
                <?php if(! empty($slide->image)): ?>
                    <img src="<?php echo e(upload_url($slide->image)); ?>" alt="" class="h-full w-full object-cover">
                <?php elseif($slide instanceof \App\Models\Slide): ?>
                    <img src="<?php echo e(asset('images/placeholder.svg')); ?>" alt="" class="h-full w-full object-cover">
                <?php endif; ?>
                <div class="absolute inset-0 bg-gradient-to-r from-tauf-green-dark/95 via-tauf-green-dark/80 to-tauf-green/40"></div>
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 20%, #fff 1px, transparent 1px); background-size: 28px 28px;"></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <?php endif; ?>

        <div class="container-tauf relative flex min-h-[520px] items-center py-20 sm:min-h-[600px]">
            <div class="max-w-3xl text-white">
                <?php $first = $heroSlides->first(); ?>
                <span class="eyebrow !text-tauf-gold">
                    <span class="h-px w-8 bg-tauf-gold"></span>
                    <?php echo e(is_object($first) ? ($first->subtitle ?: 'Organisation Non Gouvernementale') : ($first['subtitle'] ?? 'ONG TAUF')); ?>

                </span>
                <h1 class="font-display text-4xl font-extrabold leading-tight sm:text-5xl lg:text-6xl">
                    <?php echo e(is_object($first) ? $first->title : $first['title']); ?>

                </h1>
                <p class="mt-6 max-w-2xl text-lg text-white/85">
                    <?php echo e(is_object($first) ? ($first->text ?: tauf_setting('about_mission')) : $first['text']); ?>

                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="<?php echo e(route('programs.index')); ?>" class="btn-gold">Découvrir nos programmes</a>
                    <a href="<?php echo e(route('pages.show', ['page' => 'nous-soutenir'])); ?>" class="btn-outline">Nous soutenir</a>
                </div>
            </div>
        </div>

        <?php if($heroSlides->count() > 1): ?>
            <div class="absolute bottom-8 left-1/2 z-10 flex -translate-x-1/2 gap-2">
                <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="h-2 w-2 rounded-full bg-white/40"></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>

    
    <section class="container-tauf py-16 sm:py-20">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="reveal">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Qui sommes-nous</span>
                <h2 class="section-title">Une ONG engagée pour les sciences, les mathématiques et la jeunesse</h2>
                <p class="mt-5 text-tauf-gray">
                    <?php echo e(tauf_setting('about_mission', "L'ONG TAUF est une organisation non gouvernementale béninoise dédiée à la promotion des sciences et des mathématiques et à l'éducation des jeunes, notamment à travers la Dictée PGL Bénin, le Test TAUF et d'autres programmes à vocation éducative, culturelle et sociale.")); ?>

                </p>
                <ul class="mt-6 space-y-3">
                    <?php $__currentLoopData = ['Promotion des sciences et des mathématiques', 'Promotion de l\'éducation et de la lecture', 'Rayonnement de la francophonie au Bénin', 'Accompagnement des jeunes et des écoles']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-tauf-green-light text-tauf-green">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="text-tauf-gray"><?php echo e($item); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <a href="<?php echo e(route('pages.show', ['page' => 'a-propos'])); ?>" class="btn-outline-dark mt-8">En savoir plus sur nous</a>
            </div>
            <div class="reveal grid grid-cols-2 gap-4">
                <?php
                    $missionImages = $projects->take(3);
                ?>
                <?php $__currentLoopData = $missionImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e(upload_url($project->cover)); ?>" alt="<?php echo e($project->title); ?>"
                         class="<?php echo e($i === 0 ? 'col-span-2 h-56' : 'h-40'); ?> w-full rounded-3xl object-cover">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php for($i = $missionImages->count(); $i < 3; $i++): ?>
                    <?php if($i === 0): ?>
                        <div class="col-span-2 h-56 rounded-3xl bg-tauf-green-light"></div>
                    <?php else: ?>
                        <div class="h-40 rounded-3xl bg-tauf-cream"></div>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    
    <?php if($presentation): ?>
        <section class="bg-tauf-cream py-16 sm:py-20">
            <div class="container-tauf grid items-center gap-12 lg:grid-cols-2">
                <div class="reveal">
                    <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Découvrir l'ONG</span>
                    <h2 class="section-title">L'ONG TAUF en vidéo</h2>
                    <p class="mt-5 text-tauf-gray">Découvrez en images nos programmes, nos actions de terrain et l'engagement de l'ONG TAUF auprès des jeunes et des communautés.</p>
                    <button type="button" data-video-modal="<?php echo e($presentation->url ?: upload_url($presentation->file_path)); ?>" data-video-title="<?php echo e($presentation->title); ?>" class="btn-primary mt-8">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        Lire la vidéo
                    </button>
                </div>
                <button type="button" data-video-modal="<?php echo e($presentation->url ?: upload_url($presentation->file_path)); ?>" data-video-title="<?php echo e($presentation->title); ?>" class="reveal group relative aspect-video overflow-hidden rounded-3xl shadow-xl">
                    <img src="<?php echo e(upload_url($presentation->cover ?? $presentation->album?->cover ?? 'data/meeting.png')); ?>" alt="<?php echo e($presentation->title); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <span class="absolute inset-0 flex items-center justify-center bg-tauf-ink/35 transition group-hover:bg-tauf-ink/20">
                        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-tauf-red text-white shadow-lg transition group-hover:scale-110">
                            <svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </span>
                </button>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if($stats->isNotEmpty()): ?>
        <section class="relative overflow-hidden bg-tauf-green py-16 text-white">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 20%, #fff 1px, transparent 1px); background-size: 28px 28px;"></div>
            <div class="container-tauf relative">
                <div class="grid grid-cols-2 gap-8 lg:grid-cols-4">
                    <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="reveal text-center">
                            <div class="font-display text-4xl font-extrabold text-tauf-gold sm:text-5xl">
                                <span data-counter="<?php echo e($stat->value); ?>"><?php echo e($stat->value); ?></span><?php echo e($stat->suffix); ?>

                            </div>
                            <p class="mt-2 text-sm font-medium text-white/85"><?php echo e($stat->label); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if($programs->isNotEmpty()): ?>
        <section class="container-tauf py-16 sm:py-20">
            <div class="mb-12 text-center">
                <span class="eyebrow justify-center"><span class="h-px w-8 bg-tauf-gold"></span>Nos programmes<span class="h-px w-8 bg-tauf-gold"></span></span>
                <h2 class="section-title">Ce que nous faisons</h2>
                <p class="mx-auto mt-4 max-w-2xl text-tauf-gray">Des initiatives éducatives, culturelles et sociales au service des jeunes et des communautés.</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(program_url($program)); ?>" class="card reveal group overflow-hidden">
                        <div class="card-media bg-tauf-green-light">
                            <img src="<?php echo e(upload_url($program->cover)); ?>" alt="<?php echo e($program->title); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="p-6">
                            <h3 class="font-display text-lg font-bold text-tauf-ink group-hover:text-tauf-green"><?php echo e($program->title); ?></h3>
                            <p class="mt-2 line-clamp-3 text-sm text-tauf-gray"><?php echo e($program->excerpt ?: Str::limit(strip_tags($program->body), 130)); ?></p>
                            <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-tauf-green">
                                En savoir plus
                                <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if($projects->isNotEmpty()): ?>
        <section class="bg-tauf-cream py-16 sm:py-20">
            <div class="container-tauf">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Nos réalisations</span>
                        <h2 class="section-title">L'impact de nos actions</h2>
                    </div>
                    <a href="<?php echo e(route('projects.index')); ?>" class="btn-outline-dark">Toutes les réalisations</a>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('projects.show', $project)); ?>" class="card reveal group overflow-hidden">
                            <div class="card-media">
                                <img src="<?php echo e(upload_url($project->cover)); ?>" alt="<?php echo e($project->title); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            <div class="p-5">
                                <?php if($project->location): ?>
                                    <span class="text-xs font-semibold uppercase tracking-wider text-tauf-gold-dark"><?php echo e($project->location); ?></span>
                                <?php endif; ?>
                                <h3 class="mt-1 font-display font-bold text-tauf-ink group-hover:text-tauf-green"><?php echo e($project->title); ?></h3>
                                <p class="mt-2 line-clamp-2 text-sm text-tauf-gray"><?php echo e($project->excerpt); ?></p>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if($posts->isNotEmpty()): ?>
        <section class="container-tauf py-16 sm:py-20">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Actualités</span>
                    <h2 class="section-title">Nos dernières nouvelles</h2>
                </div>
                <a href="<?php echo e(route('posts.index')); ?>" class="btn-outline-dark">Toutes les actualités</a>
            </div>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('posts.show', $post)); ?>" class="card reveal group flex flex-col overflow-hidden">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="<?php echo e(upload_url($post->cover)); ?>" alt="<?php echo e($post->title); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="mb-2 flex items-center gap-2 text-xs text-tauf-gray">
                                <?php if($post->category): ?>
                                    <span class="rounded-full bg-tauf-green-light px-2.5 py-0.5 font-semibold text-tauf-green"><?php echo e($post->category->name); ?></span>
                                <?php endif; ?>
                                <span><?php echo e(french_date($post->published_at ?: $post->created_at, 'd M Y')); ?></span>
                            </div>
                            <h3 class="font-display font-bold leading-snug text-tauf-ink group-hover:text-tauf-green"><?php echo e($post->title); ?></h3>
                            <p class="mt-2 line-clamp-2 text-sm text-tauf-gray"><?php echo e($post->excerpt); ?></p>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    
    <section class="bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf grid gap-12 lg:grid-cols-2">
            <div>
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Agenda</span>
                <h2 class="section-title mb-6">Prochains événements</h2>
                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('events.show', $event)); ?>" class="card flex gap-4 p-4">
                            <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-xl bg-tauf-green text-white">
                                <span class="text-xl font-extrabold leading-none"><?php echo e($event->starts_at->format('d')); ?></span>
                                <span class="text-[10px] uppercase"><?php echo e(french_date($event->starts_at, 'M')); ?></span>
                            </div>
                            <div>
                                <h3 class="font-display font-bold text-tauf-ink"><?php echo e($event->title); ?></h3>
                                <p class="mt-1 text-xs text-tauf-gray">
                                    <?php echo e($event->starts_at->format('H:i')); ?><?php if($event->location): ?> · <?php echo e($event->location); ?><?php endif; ?>
                                </p>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="rounded-2xl bg-white p-6 text-sm text-tauf-gray">Aucun événement à venir pour le moment. Revenez bientôt !</p>
                    <?php endif; ?>
                </div>
            </div>

<div>
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Témoignages</span>
                <h2 class="section-title mb-6">Ils nous font confiance</h2>
                <?php if($testimonials->isEmpty()): ?>
                    <p class="rounded-2xl bg-white p-6 text-sm text-tauf-gray">Les témoignages seront bientôt disponibles.</p>
                <?php else: ?>
                    <div data-testimonial-slider>
                        <div class="no-scrollbar flex snap-x snap-mandatory overflow-x-auto">
                            <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="w-full shrink-0 snap-start sm:px-2">
                                    <div class="h-full rounded-3xl bg-white p-8 shadow-sm sm:p-10">
                                        <blockquote class="flex h-full flex-col justify-between">
                                            <div>
                                                <svg class="h-10 w-10 text-tauf-gold" fill="currentColor" viewBox="0 0 24 24"><path d="M7 7h4v4H9c0 2 0 3 2 4v2c-3 0-4-2-4-5V7zm8 0h4v4h-2c0 2 0 3 2 4v2c-3 0-4-2-4-5V7z"/></svg>
                                                <p class="mt-6 text-base leading-relaxed text-tauf-ink"><?php echo e($t->content); ?></p>
                                            </div>
                                            <footer class="mt-8 flex items-center gap-4">
                                                <img src="<?php echo e(upload_url($t->photo, 'images/placeholder.svg')); ?>" alt="<?php echo e($t->name); ?>" class="h-12 w-12 rounded-full object-cover ring-2 ring-tauf-gold/30">
                                                <div>
                                                    <p class="font-display text-base font-bold text-tauf-ink"><?php echo e($t->name); ?></p>
                                                    <?php if($t->role): ?>
                                                        <p class="text-sm text-tauf-gray"><?php echo e($t->role); ?></p>
                                                    <?php endif; ?>
                                                </div>
                                            </footer>
                                        </blockquote>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php if($testimonials->count() > 1): ?>
                            <div class="mt-6 flex justify-center gap-2">
                                <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button type="button" data-testimonial-dot="<?php echo e($i); ?>" class="<?php echo e($loop->first ? 'is-active' : ''); ?>" aria-label="Voir le témoignage <?php echo e($i + 1); ?>" aria-current="<?php echo e($loop->first ? 'true' : 'false'); ?>"></button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if($partners->isNotEmpty()): ?>
        <section class="container-tauf py-16 sm:py-20">
            <div class="mb-10 text-center">
                <span class="eyebrow justify-center"><span class="h-px w-8 bg-tauf-gold"></span>Nos partenaires<span class="h-px w-8 bg-tauf-gold"></span></span>
                <h2 class="section-title">Nos partenaires</h2>
            </div>
            <div class="partner-marquee overflow-hidden py-2">
                <div class="partner-track flex w-max" style="--marquee-duration: <?php echo e(max(24, $partners->count() * 6)); ?>s">
                    <?php $__currentLoopData = [1, 2]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $copy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex shrink-0 gap-8 pr-8" <?php if($copy === 2): ?> inert <?php endif; ?>>
                            <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $partnerTag = $partner->url ? 'a' : 'div'; ?>
                                <<?php echo e($partnerTag); ?> <?php if($partner->url): ?> href="<?php echo e($partner->url); ?>" target="_blank" rel="noopener" <?php endif; ?>
                                   class="flex h-32 w-48 shrink-0 items-center justify-center rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-lg sm:h-36 sm:w-56 sm:p-6">
                                    <?php if(blank($partner->logo) || str_starts_with($partner->logo, 'images/placeholder')): ?>
                                        <span class="px-2 text-center font-display text-base font-bold leading-snug text-tauf-green"><?php echo e($partner->name); ?></span>
                                    <?php else: ?>
                                        <img src="<?php echo e(upload_url($partner->logo)); ?>" alt="<?php echo e($partner->name); ?>" class="max-h-20 max-w-full object-contain sm:max-h-24">
                                    <?php endif; ?>
                                </<?php echo e($partnerTag); ?>>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <section class="bg-tauf-green-dark py-16 text-center text-white sm:py-20">
        <div class="container-tauf">
            <div class="mx-auto max-w-2xl">
                <h2 class="font-display text-3xl font-extrabold sm:text-4xl">Soutenez nos actions</h2>
                <p class="mx-auto mt-4 max-w-2xl text-white/85">Votre don, votre bénévolat ou votre partenariat nous permet de faire grandir l'éducation et la francophonie au Bénin.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="<?php echo e(route('pages.show', ['page' => 'nous-soutenir'])); ?>" class="btn-gold">Faire un don</a>
                    <a href="<?php echo e(route('join')); ?>" class="btn-outline">Devenir bénévole</a>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/front/home.blade.php ENDPATH**/ ?>