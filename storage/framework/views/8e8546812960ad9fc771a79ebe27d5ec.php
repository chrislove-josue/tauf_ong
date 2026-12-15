<?php
    $panels = [
        [
            'image' => 'images/dictee/francophonie.jpg',
            'title' => 'La Dictée P.G.L. de la Francophonie',
            'body' => '<p>Un projet rassembleur qui s’adresse aux entreprises et aux institutions soucieuses et engagées dans la valorisation de la langue française. Il invite également le grand public à tester ses connaissances tout en soutenant la cause de la francophonie.</p><p>À travers cet événement fédérateur, les partenaires affirment leur attachement à la langue française et à la diversité culturelle. Les fonds et l’engagement mobilisés contribuent à soutenir les programmes éducatifs et les actions de terrain menées par la Fondation P.G.L. et ses relais, dont l’ONG TAUF au Bénin.</p>',
            'links' => [
                ['label' => 'Entreprises', 'url' => 'https://fondationpgl.ca/dictee-pgl/la-dictee-pgl-de-la-francophonie/'],
                ['label' => 'Grand public', 'url' => 'https://fondationpgl.ca/dictee-pgl/la-dictee-pgl-de-la-francophonie-grand-public/'],
            ],
            'dark' => true,
            'imageLast' => true,
        ],
        [
            'image' => 'images/dictee/dictee-pgl.jpg',
            'title' => 'La Dictée P.G.L.',
            'body' => '<p>Un projet éducatif majeur mis en place en 1991, la Dictée P.G.L. s’adresse aux écoles primaires et secondaires. Elle cherche à sensibiliser les jeunes, de manière ludique, aux enjeux du monde qui les entoure et à améliorer l’usage et la maîtrise de la langue française.</p><p>Les enseignants y trouvent un support pédagogique motivant : la dictée favorise la concentration, l’écoute, le raisonnement et le goût de l’effort. Elle encourage aussi la lecture, l’écriture et le débat, et permet aux élèves de se mesurer à d’autres dans un esprit de fair-play et de convivialité.</p><p>Au Bénin, la Dictée PGL Bénin rassemble chaque année des milliers d’élèves et constitue un temps fort de la vie scolaire, autour de la passion des mots et de l’excellence linguistique.</p>',
            'links' => [
                ['label' => 'Écoles primaires et secondaires', 'url' => 'https://fondationpgl.ca/dictee-pgl/'],
            ],
            'dark' => false,
            'imageLast' => false,
        ],
        [
            'image' => 'images/dictee/municipalites.jpeg',
            'title' => 'La Dictée P.G.L. des municipalités',
            'body' => '<p>Une initiative porteuse destinée aux personnes adultes nouvellement arrivées dans différentes municipalités québécoises, visant à contribuer à la valorisation de la langue française et au vivre-ensemble.</p><p>La Dictée P.G.L. des municipalités propose des textes adaptés au public adulte, dans un esprit d’accueil et d’inclusion. Elle permet aux nouveaux arrivants de progresser en français, de mieux connaître la société d’accueil et de tisser des liens avec la communauté, tout en célébrant la richesse de la francophonie.</p>',
            'links' => [
                ['label' => 'Montréal', 'url' => 'https://fondationpgl.ca/dictee-pgl/la-dictee-p-g-l-des-municipalites/'],
                ['label' => 'Longueuil', 'url' => 'https://fondationpgl.ca/la-dictee-p-g-l-des-municipalites-longueuil/'],
                ['label' => 'Saint-Hyacinthe', 'url' => 'https://fondationpgl.ca/la-dictee-p-g-l-des-municipalites-st-hyacinthe/'],
                ['label' => 'Laval', 'url' => 'https://fondationpgl.ca/dictee-pgl/la-dictee-p-g-l-des-municipalites-laval/'],
            ],
            'dark' => true,
            'imageLast' => true,
        ],
    ];
?>

<?php $__env->startSection('title', 'La Dictée P.G.L.'); ?>
<?php $__env->startSection('meta_description', 'La Dictée P.G.L. de la Francophonie, la Dictée P.G.L. dans les écoles et la Dictée P.G.L. des municipalités.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'La Dictée P.G.L.','subtitle' => 'La Dictée P.G.L. de la Francophonie, la Dictée P.G.L. dans les écoles et la Dictée P.G.L. des municipalités.','crumbs' => ['Programmes' => route('programs.index'), 'La Dictée P.G.L.' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'La Dictée P.G.L.','subtitle' => 'La Dictée P.G.L. de la Francophonie, la Dictée P.G.L. dans les écoles et la Dictée P.G.L. des municipalités.','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Programmes' => route('programs.index'), 'La Dictée P.G.L.' => null])]); ?>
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

    <section class="container-tauf py-14">
        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Programme phare</span>
            <h2 class="section-title">La Dictée P.G.L. au Bénin</h2>
            <p class="mt-5 text-tauf-gray">
                Née en 1991 sous l’impulsion de la Fondation P.G.L., la Dictée P.G.L. est un projet éducatif majeur qui mobilise les jeunes, les écoles et les institutions autour de la langue française. L’ONG TAUF en est le relais au Bénin et organise la « Dictée PGL Bénin », un rendez-vous attendu de la communauté éducative.
            </p>
            <p class="mt-4 text-tauf-gray">
                L’objectif est double : améliorer la maîtrise de la langue française (orthographe, grammaire, vocabulaire, expression) et donner le goût de la lecture et de l’écriture, dans une ambiance ludique et conviviale. La dictée est aussi un outil pédagogique pour les enseignants, qui l’utilisent comme support de travail en classe.
            </p>
            <p class="mt-4 text-tauf-gray">
                Les participants progressent par niveaux, des premiers tours scolaires jusqu’à la grande finale. Chaque édition récompense les meilleurs avec des prix et des bourses scolaires, mais au-delà des récompenses, c’est la confiance en soi, l’effort et la persévérance qui sont valorisés.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="#inscription" class="btn-primary">Inscrire un élève</a>
                <a href="<?php echo e(route('programs.index')); ?>" class="btn-outline-dark">Voir nos programmes</a>
            </div>
        </div>
    </section>

    <section id="inscription" class="scroll-mt-32 bg-tauf-cream py-16">
        <div class="container-tauf">
            <?php if($registration): ?>
                <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-white">
                    <div class="p-8 sm:p-10">
                        <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                        <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                        <p class="mt-3 text-tauf-gray">
                            Merci ! L’inscription de <strong class="text-tauf-ink"><?php echo e($registration['prenoms']); ?> <?php echo e($registration['name']); ?></strong> à la Dictée P.G.L. a bien été reçue.
                            L’équipe de l’ONG TAUF vous contactera au <?php echo e($registration['email']); ?> pour la suite du processus.
                        </p>

                        <?php if($registration['email_sent'] ?? true): ?>
                            <p class="mt-2 text-sm font-semibold text-tauf-green">Un e-mail de confirmation a été envoyé à <?php echo e($registration['email']); ?>.</p>
                            <p class="mt-2 text-sm text-tauf-gray">Si vous ne le trouvez pas dans votre boîte de réception, pensez à vérifier vos spams/courriers indésirables.</p>
                        <?php else: ?>
                            <p class="mt-2 text-sm text-tauf-red">L’e-mail de confirmation n’a pas pu être envoyé. Votre inscription est bien enregistrée ; l’équipe TAUF vous contactera.</p>
                        <?php endif; ?>

                        <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Nom</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['name']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Prénoms</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['prenoms']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Département</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['departement']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Commune</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['commune']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Établissement</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['school']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Classe</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['level']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">E-mail</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['email']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Contact du parent</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['phone']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Frais d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['amount'] ?? config('registration.fee_label')); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Moyen de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_method'] ?? '—'); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Référence de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_reference'] ?? '—'); ?></dd></div>
                            <?php if($registration['payment_proof'] ?? false): ?>
                                <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Justificatif</dt><dd class="mt-0.5 font-semibold text-tauf-ink">Capture ou reçu joint</dd></div>
                            <?php endif; ?>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Statut d'inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_status'] ?? 'En attente'); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Date d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['date']); ?></dd></div>
                        </dl>

                        <p class="mt-5 text-sm text-tauf-gray">Votre inscription est en attente de vérification par l'équipe TAUF. Vous serez contacté(e) dès validation.</p>

                        <a href="<?php echo e(route('dictee', ['new' => 1])); ?>#inscription" class="btn-outline mt-6">Inscrire un autre élève</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mx-auto max-w-3xl">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription<span class="h-px w-8 bg-tauf-gold"></span></span>
                <h2 class="section-title">Inscription à la Dictée P.G.L.</h2>
                <p class="mt-4 text-tauf-gray"><?php echo e(config('dictee.intro')); ?></p>

                <form method="POST" action="<?php echo e(route('dictee.registration.store')); ?>" enctype="multipart/form-data" class="card mt-10 space-y-6 p-6 sm:p-8">
                    <?php echo csrf_field(); ?>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="dictee-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                            <input id="dictee-name" name="name" type="text" value="<?php echo e(old('name')); ?>" required maxlength="100" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="dictee-prenoms" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Prénoms <span class="text-tauf-red">*</span></label>
                            <input id="dictee-prenoms" name="prenoms" type="text" value="<?php echo e(old('prenoms')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <?php $__errorArgs = ['prenoms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="dictee-departement" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Département <span class="text-tauf-red">*</span></label>
                            <select id="dictee-departement" name="departement" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                                <option value="">Choisir un département</option>
                                <?php $__currentLoopData = config('registration.departments'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($department); ?>" <?php if(old('departement') === $department): echo 'selected'; endif; ?>><?php echo e($department); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['departement'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="dictee-commune" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Commune <span class="text-tauf-red">*</span></label>
                            <input id="dictee-commune" name="commune" type="text" value="<?php echo e(old('commune')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <?php $__errorArgs = ['commune'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="dictee-school" class="mb-1.5 block text-sm font-semibold text-tauf-ink">École <span class="text-tauf-red">*</span></label>
                            <input id="dictee-school" name="school" type="text" value="<?php echo e(old('school')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <?php $__errorArgs = ['school'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="dictee-level" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Classe <span class="text-tauf-red">*</span></label>
                            <select id="dictee-level" name="level" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                                <option value="">Choisir une classe</option>
                                <?php $__currentLoopData = config('dictee.levels'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($level); ?>" <?php if(old('level') === $level): echo 'selected'; endif; ?>><?php echo e($level); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="dictee-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                            <input id="dictee-email" name="email" type="email" value="<?php echo e(old('email')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="dictee-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Contact du parent <span class="text-tauf-red">*</span></label>
                            <input id="dictee-phone" name="phone" type="tel" value="<?php echo e(old('phone')); ?>" required maxlength="30" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <?php if (isset($component)) { $__componentOriginalb4d0552b2d930867bda0057d7f1952f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb4d0552b2d930867bda0057d7f1952f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.payment-fields','data' => ['amount' => config('registration.fee_label')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.payment-fields'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['amount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(config('registration.fee_label'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb4d0552b2d930867bda0057d7f1952f7)): ?>
<?php $attributes = $__attributesOriginalb4d0552b2d930867bda0057d7f1952f7; ?>
<?php unset($__attributesOriginalb4d0552b2d930867bda0057d7f1952f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb4d0552b2d930867bda0057d7f1952f7)): ?>
<?php $component = $__componentOriginalb4d0552b2d930867bda0057d7f1952f7; ?>
<?php unset($__componentOriginalb4d0552b2d930867bda0057d7f1952f7); ?>
<?php endif; ?>

                    <div class="flex flex-wrap items-center gap-4 border-t border-gray-100 pt-6">
                        <button type="submit" class="btn-primary">Confirmer mon inscription</button>
                        <span class="text-sm font-semibold text-tauf-green">Frais : <?php echo e(config('registration.fee_label')); ?></span>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?php $__currentLoopData = $panels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $panel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $textPanel = $panel['dark']
                ? 'bg-tauf-green-dark text-white'
                : 'bg-white text-tauf-ink';
            $titleColor = $panel['dark'] ? 'text-white' : 'text-tauf-ink';
            $bodyColor = $panel['dark'] ? 'text-white/80' : 'text-tauf-gray';
            $eyebrowColor = $panel['dark'] ? 'text-tauf-gold' : 'text-tauf-green';
            $pill = $panel['dark']
                ? 'border-white/60 text-white hover:bg-white hover:text-tauf-green-dark'
                : 'border-tauf-green text-tauf-green hover:bg-tauf-green hover:text-white';
        ?>

        <section class="container-tauf pb-6 pt-8 sm:pb-8 sm:pt-10">
            <div class="grid min-h-[26rem] overflow-hidden rounded-3xl shadow-xl sm:min-h-[30rem] md:grid-cols-[1.1fr_0.9fr]">
                <?php if(! $panel['imageLast']): ?>
                    <figure class="relative min-h-64 md:min-h-full">
                        <img src="<?php echo e(asset($panel['image'])); ?>" alt="" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-tauf-ink/25 to-transparent"></div>
                    </figure>
                <?php endif; ?>

                <div class="flex flex-col justify-center px-8 py-10 sm:px-12 <?php echo e($textPanel); ?>">
                    <p class="text-[11px] font-bold uppercase tracking-[0.3em] <?php echo e($eyebrowColor); ?>">
                        <?php echo e(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)); ?> / <?php echo e(str_pad((string) $loop->count, 2, '0', STR_PAD_LEFT)); ?>

                    </p>

                    <h2 class="mt-4 font-serif text-3xl font-bold leading-tight <?php echo e($titleColor); ?> sm:text-4xl"><?php echo e($panel['title']); ?></h2>

                    <div class="mt-5 max-w-xl space-y-3 text-sm leading-relaxed <?php echo e($bodyColor); ?> sm:text-base"><?php echo $panel['body']; ?></div>

                </div>

                <?php if($panel['imageLast']): ?>
                    <figure class="relative min-h-64 md:min-h-full">
                        <img src="<?php echo e(asset($panel['image'])); ?>" alt="" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-tauf-ink/25 to-transparent"></div>
                    </figure>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\dictee\index.blade.php ENDPATH**/ ?>