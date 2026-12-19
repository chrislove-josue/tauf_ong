<?php $__env->startSection('title', 'Inscription au Test TAUF · ONG TAUF'); ?>
<?php $__env->startSection('meta_description', 'Inscrivez-vous au Test TAUF de l’ONG TAUF au Bénin : évaluation en présentiel des connaissances en sciences et mathématiques, du CM1 à la 3e. Frais : 1 200 F.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'Inscription au Test TAUF','subtitle' => 'Évaluation en présentiel organisée par l’ONG TAUF. Inscrivez-vous en quelques instants ; l’équipe vous contacte pour la suite.','crumbs' => ['Test TAUF' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Inscription au Test TAUF','subtitle' => 'Évaluation en présentiel organisée par l’ONG TAUF. Inscrivez-vous en quelques instants ; l’équipe vous contacte pour la suite.','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Test TAUF' => null])]); ?>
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

    <section class="bg-tauf-cream py-16">
        <div class="container-tauf">
            <div class="mx-auto max-w-3xl">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Présentation</span>
                <h2 class="section-title">Qu’est-ce que le Test TAUF ?</h2>
                <p class="mt-5 text-tauf-gray">
                    Le Test TAUF est une évaluation en présentiel organisée par l’ONG TAUF, dans le cadre de sa mission de promotion des sciences et des mathématiques. Il s’adresse aux élèves du CM1 à la 3e et permet de mesurer leur niveau, de valoriser leurs acquis et de les orienter dans leur parcours.
                </p>
                <p class="mt-4 text-tauf-gray">
                    Conçu comme un outil d’accompagnement et de valorisation, il met l’accent sur le raisonnement, la logique et la maîtrise des savoirs scientifiques et mathématiques, dans un esprit exigeant mais bienveillant. Les résultats aident chaque participant à mieux se situer, et aident les enseignants et les familles à accompagner la progression.
                </p>

                <h3 class="mt-8 font-display text-xl font-bold text-tauf-ink">Objectifs</h3>
                <ul class="mt-4 space-y-2 text-tauf-gray">
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-tauf-green"></span>Mesurer le niveau de maîtrise en mathématiques, sciences et raisonnement.</li>
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-tauf-green"></span>Valoriser les acquis et encourager l’excellence scientifique.</li>
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-tauf-green"></span>Orienter et accompagner les élèves et les jeunes dans leur parcours.</li>
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-tauf-green"></span>Promouvoir l’intérêt pour les sciences et les mathématiques au Bénin.</li>
                </ul>

                <h3 class="mt-8 font-display text-xl font-bold text-tauf-ink">Domaines évalués</h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    <?php $__currentLoopData = ['Mathématiques', 'Sciences', 'Logique et raisonnement', 'Compréhension et expression']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $domain): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-tauf-green shadow-sm"><?php echo e($domain); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <h3 class="mt-8 font-display text-xl font-bold text-tauf-ink">Comment ça se passe ?</h3>
                <ol class="mt-4 space-y-3 text-tauf-gray">
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tauf-green text-xs font-bold text-white">1</span><span>Inscription en ligne via le formulaire ci-dessous.</span></li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tauf-green text-xs font-bold text-white">2</span><span>Confirmation par l’équipe de l’ONG TAUF et communication du lieu et de la date.</span></li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tauf-green text-xs font-bold text-white">3</span><span>Passage de l’épreuve en présentiel, sous supervision.</span></li>
                    <li class="flex gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tauf-green text-xs font-bold text-white">4</span><span>Communication des résultats et accompagnement pour la suite.</span></li>
                </ol>

                <h3 class="mt-8 font-display text-xl font-bold text-tauf-ink">Niveaux concernés</h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    <?php $__currentLoopData = config('test_tauf.levels'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="rounded-full border border-tauf-green/30 bg-white px-4 py-2 text-sm font-semibold text-tauf-ink"><?php echo e($level); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <p class="mt-6 text-sm text-tauf-gray">
                    Aucune épreuve ne se déroule en ligne : le Test TAUF est organisé en présentiel. Les frais d’inscription sont de <?php echo e(config('registration.fee_label')); ?> ; l’équipe vous contacte pour la suite du processus.
                </p>
                <a href="<?php echo e(route('test.alumni')); ?>" class="btn-outline-card mt-6 shadow-sm">Je suis déjà lauréat(e) du Test TAUF</a>
            </div>
        </div>
    </section>

    <section class="container-tauf py-16">
        <?php if($registration): ?>
            <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-tauf-green-light/40">
                <div class="p-8 sm:p-10">
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                    <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                    <p class="mt-3 text-tauf-gray">
                        Merci <strong class="text-tauf-ink"><?php echo e($registration['name']); ?></strong> ! Votre inscription au Test TAUF a bien été reçue.
                        L’équipe de l’ONG TAUF vous contactera au <?php echo e($registration['email']); ?> pour la suite du processus.
                    </p>

                    <?php if($registration['email_sent'] ?? true): ?>
                        <p class="mt-2 text-sm font-semibold text-tauf-green">Un e-mail de confirmation a été envoyé à <?php echo e($registration['email']); ?>.</p>
                            <p class="mt-2 text-sm text-tauf-gray">Si vous ne le trouvez pas dans votre boîte de réception, pensez à vérifier vos spams/courriers indésirables.</p>
                    <?php else: ?>
                        <p class="mt-2 text-sm text-tauf-red">L’e-mail de confirmation n’a pas pu être envoyé. Votre inscription est bien enregistrée ; l’équipe TAUF vous contactera.</p>
                    <?php endif; ?>

                    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Nom</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['name']); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Prénoms</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['prenoms']); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Département</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['departement']); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Commune</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['commune']); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Établissement</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['school']); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Classe</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['level']); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">E-mail</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['email']); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Contact du parent</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['phone']); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Frais d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['amount'] ?? config('registration.fee_label')); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Moyen de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_method'] ?? '—'); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Référence de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_reference'] ?? '—'); ?></dd></div>
                        <?php if($registration['payment_proof'] ?? false): ?>
                            <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Justificatif</dt><dd class="mt-0.5 font-semibold text-tauf-ink">Capture ou reçu joint</dd></div>
                        <?php endif; ?>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Statut d'inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_status'] ?? 'En attente'); ?></dd></div>
                        <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Date d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['date']); ?></dd></div>
                    </dl>

                    <p class="mt-5 text-sm text-tauf-gray">Votre inscription est en attente de vérification par l'équipe TAUF. Vous serez contacté(e) dès validation.</p>

                    <p class="mt-5 text-sm text-tauf-gray">Aucune épreuve ne se déroule en ligne : le Test TAUF est organisé en présentiel.</p>
                    <a href="<?php echo e(route('test.show', ['new' => 1])); ?>" class="btn-outline mt-6 bg-tauf-green">Inscrire une autre personne</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription<span class="h-px w-8 bg-tauf-gold"></span></span>
            <h2 class="section-title">Renseignez vos informations</h2>
            <p class="mt-4 text-tauf-gray"><?php echo e(config('test_tauf.intro')); ?></p>

            <form method="POST" action="<?php echo e(route('test.store')); ?>" enctype="multipart/form-data" class="card mt-10 space-y-6 p-6 sm:p-8">
                <?php echo csrf_field(); ?>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="test-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                        <input id="test-name" name="name" type="text" value="<?php echo e(old('name')); ?>" required maxlength="100" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="test-prenoms" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Prénoms <span class="text-tauf-red">*</span></label>
                        <input id="test-prenoms" name="prenoms" type="text" value="<?php echo e(old('prenoms')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="test-departement" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Département <span class="text-tauf-red">*</span></label>
                        <select id="test-departement" name="departement" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="test-commune" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Commune <span class="text-tauf-red">*</span></label>
                        <input id="test-commune" name="commune" type="text" value="<?php echo e(old('commune')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="test-school" class="mb-1.5 block text-sm font-semibold text-tauf-ink">École <span class="text-tauf-red">*</span></label>
                        <input id="test-school" name="school" type="text" value="<?php echo e(old('school')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="test-level" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Classe <span class="text-tauf-red">*</span></label>
                        <select id="test-level" name="level" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir une classe</option>
                            <?php $__currentLoopData = config('test_tauf.levels'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                        <label for="test-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                        <input id="test-email" name="email" type="email" value="<?php echo e(old('email')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="test-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Contact du parent <span class="text-tauf-red">*</span></label>
                        <input id="test-phone" name="phone" type="tel" value="<?php echo e(old('phone')); ?>" required maxlength="30" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                    <span class="text-xs text-tauf-gray">Vos informations sont utilisées uniquement pour l’organisation du Test TAUF.</span>
                </div>
            </form>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/front/test/index.blade.php ENDPATH**/ ?>