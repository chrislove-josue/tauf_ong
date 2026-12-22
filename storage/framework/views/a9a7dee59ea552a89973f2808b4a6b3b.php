

<?php
    $fallbackCovers = [
        'dictee-pgl-benin' => 'images/programs/dictee.svg',
        'eveil-a-la-lecture' => 'images/programs/lecture.svg',
        'concours-idees-entrepreneuriales' => 'images/programs/entrepreneuriat.svg',
        'bibliotheques-solidaires' => 'images/programs/bibliotheques.svg',
    ];
    $heroImage = $programs->first()?->cover ? upload_url($programs->first()->cover) : asset('images/programs/dictee.svg');
?>

<?php $__env->startSection('title', 'Nos programmes'); ?>
<?php $__env->startSection('meta_description', "Découvrez les programmes de l'ONG TAUF au Bénin : Dictée PGL, éveil à la lecture, concours d'idées entrepreneuriales et bibliothèques solidaires."); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="relative isolate flex min-h-[22rem] items-end overflow-hidden bg-tauf-green-dark sm:min-h-[28rem]">
        <img src="<?php echo e($heroImage); ?>" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r from-tauf-ink/90 via-tauf-green-dark/80 to-tauf-green-dark/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-tauf-ink/60 via-transparent to-transparent"></div>
        <div class="container-tauf relative z-10 py-14 sm:py-20">
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.25em] text-tauf-gold">ONG TAUF · Bénin</p>
            <h1 class="max-w-3xl font-serif text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">Nos programmes</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/85 sm:text-lg">
                Des projets éducatifs, culturels et sociaux qui sensibilisent les jeunes à la valorisation de la langue française, à la solidarité et au partage.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?php echo e(route('dictee')); ?>" class="inline-flex items-center gap-2 rounded-full bg-tauf-gold px-6 py-3 text-sm font-semibold text-tauf-ink transition hover:bg-white">
                    Découvrir la Dictée P.G.L.
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                </a>
                <a href="#programmes" class="inline-flex items-center gap-2 rounded-full border border-white/50 px-6 py-3 text-sm font-semibold text-white transition hover:border-tauf-gold hover:text-tauf-gold">
                    Voir tous les programmes
                </a>
            </div>
        </div>
    </section>

    <div id="programmes" class="bg-white pt-6 sm:pt-10">
        <?php $__empty_2 = true; $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
            <?php
                $hasCover = filled($program->cover) && ! str_starts_with($program->cover, 'images/placeholder');
                $cover = $hasCover
                    ? upload_url($program->cover)
                    : asset($fallbackCovers[$program->slug] ?? 'images/placeholder.svg');
                $number = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                $imageLeft = $loop->iteration % 2 === 0;
            ?>

            <section class="reveal <?php echo e($imageLeft ? 'bg-tauf-cream/60' : 'bg-white'); ?>">
                <div class="container-tauf py-10 sm:py-14">
                    <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-14">
                        <a href="<?php echo e(program_url($program)); ?>" class="group/img relative block overflow-hidden rounded-3xl bg-tauf-green-light shadow-soft <?php echo e($imageLeft ? 'lg:order-1' : 'lg:order-2'); ?>">
                            <div class="aspect-[4/3]">
                                <img src="<?php echo e($cover); ?>" alt="<?php echo e($program->title); ?>" class="h-full w-full object-cover transition duration-700 group-hover/img:scale-[1.03]">
                            </div>
                            <div class="absolute left-5 top-5">
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/95 font-serif text-sm font-bold text-tauf-green shadow-sm"><?php echo e($number); ?></span>
                            </div>
                        </a>

                        <div class="<?php echo e($imageLeft ? 'lg:order-2' : 'lg:order-1'); ?>">
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-tauf-gold">Programme <?php echo e($number); ?></p>
                            <?php if($program->subtitle): ?>
                                <p class="mt-3 text-sm font-medium text-tauf-gray"><?php echo e($program->subtitle); ?></p>
                            <?php endif; ?>
                            <h2 class="mt-2 font-serif text-3xl font-bold leading-tight text-tauf-ink sm:text-4xl"><?php echo e($program->title); ?></h2>
                            <p class="mt-5 text-base leading-relaxed text-tauf-gray">
                                <?php echo e($program->excerpt ?: Str::limit(strip_tags($program->body ?? ''), 220)); ?>

                            </p>
                            <a href="<?php echo e(program_url($program)); ?>" class="group mt-7 inline-flex items-center gap-2 text-sm font-semibold text-tauf-green transition hover:text-tauf-green-light">
                                <span>Découvrir le programme</span>
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
            <section class="container-tauf py-20">
                <p class="rounded-2xl bg-tauf-cream p-8 text-center text-tauf-gray">Aucun programme publié pour le moment.</p>
            </section>
        <?php endif; ?>
    </div>

    
    <section class="bg-tauf-green-dark py-16 sm:py-20">
        <div class="container-tauf grid items-center gap-10 md:grid-cols-2">
            <div class="reveal">
                <p class="eyebrow !text-tauf-gold">Impliquez-vous</p>
                <h2 class="font-serif text-3xl font-bold leading-tight text-white sm:text-4xl">Ensemble, faisons rayonner la langue française au Bénin</h2>
                <p class="mt-5 leading-relaxed text-white/80">
                    Rejoignez nos équipes ou soutenez nos actions éducatives, culturelles et sociales auprès des jeunes et des écoles partenaires.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="<?php echo e(route('join')); ?>" class="btn-gold">Nous rejoindre</a>
                    <a href="<?php echo e(route('pages.show', ['page' => 'nous-soutenir'])); ?>" class="inline-flex items-center justify-center rounded-full border border-white/40 px-8 py-3.5 text-sm font-semibold text-white transition hover:border-tauf-gold hover:text-tauf-gold">Soutenir l'ONG</a>
                </div>
            </div>
            <div class="reveal relative min-h-72 overflow-hidden rounded-3xl bg-tauf-green-light shadow-soft">
                <img src="images/dictee/municipalites.jpeg" alt="Programmes de l'ONG TAUF" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-tauf-green-dark/40 to-transparent"></div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\programs\index.blade.php ENDPATH**/ ?>