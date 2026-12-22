<?php $__env->startSection('title', "À propos de l'ONG TAUF — " . tauf_setting('president_name', 'Narcisse SAMBIENI')); ?>
<?php $__env->startSection('meta_description', "ONG TAUF : mission, vision, mot du président " . tauf_setting('president_name', 'Narcisse SAMBIENI') . ", organisation et bibliographie. Promotion des sciences et des mathématiques au Bénin."); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'À propos de l\'ONG TAUF','subtitle' => ''.e('Une organisation béninoise au service des sciences, des mathématiques et de l\'éducation, présidée par ' . tauf_setting('president_name', 'Narcisse SAMBIENI') . '.').'','crumbs' => ['À propos' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'À propos de l\'ONG TAUF','subtitle' => ''.e('Une organisation béninoise au service des sciences, des mathématiques et de l\'éducation, présidée par ' . tauf_setting('president_name', 'Narcisse SAMBIENI') . '.').'','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['À propos' => null])]); ?>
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

    <nav class="border-b border-gray-100 bg-white">
        <div class="container-tauf flex flex-wrap items-center justify-center gap-2 py-4">
            <a href="#presentation" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Présentation</a>
            <a href="#histoire" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Notre histoire</a>
            <a href="#mission" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Mission, vision, valeurs</a>
            <a href="#mot-du-president" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Mot du président</a>
            <a href="#conseil-administration" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Conseil d’administration</a>
            <a href="#coordinateurs" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Coordinateurs départementaux</a>
            <a href="#benevoles" class="rounded-full border border-gray-200 px-4 py-2 text-xs font-semibold text-tauf-ink transition hover:border-tauf-green hover:text-tauf-green">Bénévoles</a>
        </div>
    </nav>

    
    <section id="presentation" class="container-tauf scroll-mt-32 py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Présentation</span>
                <div class="prose-tauf mt-4">
                    <?php if($page && $page->body): ?>
                        <?php echo $page->body; ?>

                    <?php endif; ?>
                </div>
            </div>

            <aside class="space-y-4">
                <div class="rounded-2xl bg-tauf-cream p-6">
                    <h3 class="font-display text-lg font-bold text-tauf-ink">Nos valeurs</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-tauf-gray">
                        <?php $__empty_1 = true; $__currentLoopData = array_filter(array_map('trim', explode("\n", tauf_setting('about_values', "Éducation\nSolidarité\nExcellence\nFrancophonie\nIntégrité")))); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <li class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-tauf-gold"></span><?php echo e($value); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <div class="rounded-2xl bg-tauf-green p-6 text-white">
                    <h3 class="font-display text-lg font-bold">Nous rejoindre</h3>
                    <p class="mt-2 text-sm text-white/85">Envie de contribuer à notre mission ? Devenez bénévole ou partenaire.</p>
                    <a href="<?php echo e(route('join')); ?>" class="btn-gold mt-4 w-full !py-2.5 text-xs">Devenir bénévole</a>
                </div>
            </aside>
        </div>
    </section>

    
    <section id="histoire" class="scroll-mt-32 bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Notre histoire</span>
            <div class="prose-tauf mx-auto mt-4 max-w-3xl">
                <?php if($history && $history->body): ?>
                    <?php echo $history->body; ?>

                <?php endif; ?>
            </div>
        </div>
    </section>

    
    <section id="mission" class="container-tauf scroll-mt-32 py-16 sm:py-20">
        <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Mission, vision, valeurs</span>
        <div class="mt-4">
            <?php if($mission && $mission->body): ?>
                <div class="prose-tauf max-w-4xl"><?php echo $mission->body; ?></div>
            <?php else: ?>
                <div class="grid max-w-4xl gap-6 sm:grid-cols-2">
                    <div class="card p-6">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        </div>
                        <h2 class="mt-4 font-display text-xl font-bold">Notre mission</h2>
                        <p class="mt-2 text-sm text-tauf-gray">Promouvoir les sciences et les mathématiques, l'éducation et la culture, et accompagner l'épanouissement des jeunes à travers des programmes éducatifs, scientifiques, culturels et sociaux.</p>
                    </div>
                    <div class="card p-6">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-tauf-gold/20 text-tauf-gold-dark">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </div>
                        <h2 class="mt-4 font-display text-xl font-bold">Notre vision</h2>
                        <p class="mt-2 text-sm text-tauf-gray"><?php echo e(tauf_setting('about_vision', 'Un Bénin où chaque jeune maîtrise les sciences et les mathématiques, s’exprime avec aisance et dispose des compétences pour bâtir son avenir.')); ?></p>
                    </div>
                </div>

                <div class="mt-10">
                    <h2 class="section-title mb-6">Nos valeurs</h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <?php $__currentLoopData = array_filter(array_map('trim', explode("\n", tauf_setting('about_values', "Éducation\nSolidarité\nExcellence\nFrancophonie\nIntégrité")))); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-tauf-green text-sm font-bold text-white"><?php echo e($i + 1); ?></span>
                                <span class="font-semibold text-tauf-ink"><?php echo e($value); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section id="mot-du-president" class="container-tauf scroll-mt-32 py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-[14rem_1fr]">
            <div class="flex flex-col items-center text-center lg:items-start">
                <div class="relative">
                    <div class="absolute -inset-2 rounded-full bg-gradient-to-br from-tauf-gold/40 to-tauf-green/20 blur-xl"></div>
                    <div class="relative overflow-hidden rounded-full bg-tauf-green-light shadow-xl ring-4 ring-tauf-gold/60">
                        <img src="<?php echo e(upload_url(tauf_setting('president_photo', 'images/placeholder.svg'))); ?>" alt="<?php echo e(tauf_setting('president_name', 'Président de l’ONG TAUF')); ?>" class="h-60 w-48 object-cover">
                    </div>
                </div>
                <p class="mt-5 font-display text-lg font-bold text-tauf-ink"><?php echo e(tauf_setting('president_name', 'Président de l’ONG TAUF')); ?></p>
                <p class="text-sm text-tauf-gray">Fondateur, Président du conseil d’administration</p>
                <?php ($presidentEmail = tauf_setting('president_email') ?: ($council->first()?->email)); ?>
                <?php if($presidentEmail): ?>
                    <a href="mailto:<?php echo e($presidentEmail); ?>" class="mt-1 break-all text-xs font-medium text-tauf-green transition hover:underline"><?php echo e($presidentEmail); ?></a>
                <?php endif; ?>
            </div>
            <div>
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Mot d’encouragement</span>
                <h2 class="section-title">Un mot du président</h2>
                <div class="prose-tauf mt-6 max-w-3xl">
                    <?php $__currentLoopData = array_filter(preg_split('/\R{2,}/u', (string) tauf_setting('president_message', ''))); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e(trim($paragraph)); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>


    
    <section id="organisation" class="scroll-mt-32 bg-tauf-cream py-16 sm:py-20">
        <div class="container-tauf">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Organisation & gouvernance</span>
            <h2 class="section-title">Les femmes et les hommes de l’ONG TAUF</h2>
            <p class="mt-2 max-w-2xl text-sm text-tauf-gray">Le conseil d’administration, les coordinateurs départementaux, les bénévoles et l’équipe qui font vivre nos actions au quotidien.</p>

            <div class="mt-10 space-y-14">
                <div id="conseil-administration" class="scroll-mt-32">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Gouvernance</span>
                            <h3 class="mt-2 font-display text-2xl font-bold text-tauf-ink">Conseil d’administration</h3>
                        </div>
                        <span class="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-tauf-green"><?php echo e($council->count()); ?> membre(s)</span>
                    </div>

                    <?php if($council->isNotEmpty()): ?>
                        <?php ($leader = $council->first()); ?>
                        <div class="mt-8 flex flex-col items-center">
                            <div class="w-full max-w-xs">
                                <?php if (isset($component)) { $__componentOriginal978c43dc40b592695c7a24d1335e23d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal978c43dc40b592695c7a24d1335e23d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.person-card','data' => ['member' => $leader,'featured' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.person-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['member' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($leader),'featured' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal978c43dc40b592695c7a24d1335e23d8)): ?>
<?php $attributes = $__attributesOriginal978c43dc40b592695c7a24d1335e23d8; ?>
<?php unset($__attributesOriginal978c43dc40b592695c7a24d1335e23d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal978c43dc40b592695c7a24d1335e23d8)): ?>
<?php $component = $__componentOriginal978c43dc40b592695c7a24d1335e23d8; ?>
<?php unset($__componentOriginal978c43dc40b592695c7a24d1335e23d8); ?>
<?php endif; ?>
                            </div>
                            <?php if($council->count() > 1): ?>
                                <div class="h-10 w-px bg-tauf-gold" aria-hidden="true"></div>
                                <div class="w-full max-w-5xl rounded-t-2xl border border-b-0 border-tauf-gold/50 px-4 pt-8 sm:px-8">
                                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                                        <?php $__currentLoopData = $council->slice(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="relative">
                                                <span class="absolute -top-8 left-1/2 h-8 w-px bg-tauf-gold/50" aria-hidden="true"></span>
                                                <?php if (isset($component)) { $__componentOriginal978c43dc40b592695c7a24d1335e23d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal978c43dc40b592695c7a24d1335e23d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.person-card','data' => ['member' => $member]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.person-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['member' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($member)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal978c43dc40b592695c7a24d1335e23d8)): ?>
<?php $attributes = $__attributesOriginal978c43dc40b592695c7a24d1335e23d8; ?>
<?php unset($__attributesOriginal978c43dc40b592695c7a24d1335e23d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal978c43dc40b592695c7a24d1335e23d8)): ?>
<?php $component = $__componentOriginal978c43dc40b592695c7a24d1335e23d8; ?>
<?php unset($__componentOriginal978c43dc40b592695c7a24d1335e23d8); ?>
<?php endif; ?>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="mt-6 rounded-2xl bg-white p-8 text-center text-tauf-gray">La composition du conseil d’administration sera prochainement publiée.</p>
                    <?php endif; ?>
                </div>

                <div id="coordinateurs" class="scroll-mt-32">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Engagement</span>
                            <h3 class="mt-2 font-display text-2xl font-bold text-tauf-ink">Coordinateurs départementaux</h3>
                            <p class="mt-2 max-w-2xl text-sm text-tauf-gray">Nos référents bénévoles dans le Donga, l’Atacora, le Borgou et l’Alibori.</p>
                        </div>
                        <span class="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-tauf-green"><?php echo e($coordinators->count()); ?> coordinateur(s)</span>
                    </div>

                    <?php if($coordinators->isNotEmpty()): ?>
                        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            <?php $__currentLoopData = $coordinators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if (isset($component)) { $__componentOriginal978c43dc40b592695c7a24d1335e23d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal978c43dc40b592695c7a24d1335e23d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.person-card','data' => ['member' => $member]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.person-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['member' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($member)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal978c43dc40b592695c7a24d1335e23d8)): ?>
<?php $attributes = $__attributesOriginal978c43dc40b592695c7a24d1335e23d8; ?>
<?php unset($__attributesOriginal978c43dc40b592695c7a24d1335e23d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal978c43dc40b592695c7a24d1335e23d8)): ?>
<?php $component = $__componentOriginal978c43dc40b592695c7a24d1335e23d8; ?>
<?php unset($__componentOriginal978c43dc40b592695c7a24d1335e23d8); ?>
<?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p class="mt-6 rounded-2xl bg-white p-8 text-center text-tauf-gray">Les coordinateurs départementaux seront prochainement publiés.</p>
                    <?php endif; ?>
                </div>

                <div id="benevoles" class="scroll-mt-32">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Engagement</span>
                            <h3 class="mt-2 font-display text-2xl font-bold text-tauf-ink">Nos bénévoles</h3>
                            <p class="mt-2 max-w-2xl text-sm text-tauf-gray">Ils donnent de leur temps pour accompagner les élèves, les écoles et nos événements.</p>
                        </div>
                        <span class="rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-tauf-green"><?php echo e($volunteers->count() + $coordinators->count()); ?> bénévole(s)</span>
                    </div>

                    <?php if($volunteers->isNotEmpty()): ?>
                        <ul class="mt-8 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                            <?php $__currentLoopData = $volunteers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-center justify-between gap-3 rounded-xl border border-gray-100 bg-white px-4 py-3">
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold text-tauf-ink"><?php echo e($member->name); ?></span>
                                        <?php if($member->role): ?>
                                            <span class="block truncate text-xs text-tauf-green"><?php echo e($member->role); ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-tauf-gold" aria-hidden="true"></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>

                    <?php if($volunteers->isEmpty() && $coordinators->isEmpty()): ?>
                        <p class="mt-6 rounded-2xl bg-white p-8 text-center text-tauf-gray">La liste de nos bénévoles sera prochainement publiée.</p>
                    <?php endif; ?>
                </div>

                <?php if($others->isNotEmpty()): ?>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-tauf-green">Équipe</span>
                        <h3 class="mt-2 font-display text-2xl font-bold text-tauf-ink">Équipe opérationnelle</h3>
                        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            <?php $__currentLoopData = $others; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if (isset($component)) { $__componentOriginal978c43dc40b592695c7a24d1335e23d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal978c43dc40b592695c7a24d1335e23d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.person-card','data' => ['member' => $member]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.person-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['member' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($member)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal978c43dc40b592695c7a24d1335e23d8)): ?>
<?php $attributes = $__attributesOriginal978c43dc40b592695c7a24d1335e23d8; ?>
<?php unset($__attributesOriginal978c43dc40b592695c7a24d1335e23d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal978c43dc40b592695c7a24d1335e23d8)): ?>
<?php $component = $__componentOriginal978c43dc40b592695c7a24d1335e23d8; ?>
<?php unset($__componentOriginal978c43dc40b592695c7a24d1335e23d8); ?>
<?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="bg-tauf-green-dark py-14 text-center text-white">
        <div class="container-tauf">
            <div class="mx-auto max-w-2xl">
                <h2 class="font-display text-3xl font-extrabold">Envie de nous rejoindre ?</h2>
                <p class="mx-auto mt-4 max-w-2xl text-white/85">Votre énergie et vos compétences sont précieuses pour faire vivre nos programmes.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="<?php echo e(route('join')); ?>" class="btn-gold">Devenir bénévole</a>
                    <a href="<?php echo e(route('pages.show', ['page' => 'nous-soutenir'])); ?>" class="btn-outline">Faire un don</a>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\about\index.blade.php ENDPATH**/ ?>