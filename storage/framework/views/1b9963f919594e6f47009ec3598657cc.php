<?php $__env->startSection('title', 'Anciens lauréats du Test TAUF · ONG TAUF'); ?>
<?php $__env->startSection('meta_description', 'Inscrivez-vous au réseau des anciens lauréats du Test TAUF de l’ONG TAUF au Bénin.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'Anciens lauréats du Test TAUF','subtitle' => 'Rejoignez le réseau des anciens participants distingués et restez informé des activités de l’ONG TAUF.','crumbs' => ['Test TAUF' => route('test.show'), 'Anciens lauréats' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Anciens lauréats du Test TAUF','subtitle' => 'Rejoignez le réseau des anciens participants distingués et restez informé des activités de l’ONG TAUF.','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Test TAUF' => route('test.show'), 'Anciens lauréats' => null])]); ?>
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
        <?php if($registration): ?>
            <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-tauf-green-light/40 p-8 sm:p-10">
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                <p class="mt-3 text-tauf-gray">
                    Merci <strong class="text-tauf-ink"><?php echo e($registration['prenoms']); ?> <?php echo e($registration['name']); ?></strong> !
                    Vos informations ont bien été ajoutées au réseau des anciens lauréats du Test TAUF.
                </p>
                <?php if($registration['email_sent'] ?? true): ?>
                    <p class="mt-2 text-sm font-semibold text-tauf-green">Un e-mail de confirmation a été envoyé à <?php echo e($registration['email']); ?>.</p>
                            <p class="mt-2 text-sm text-tauf-gray">Si vous ne le trouvez pas dans votre boîte de réception, pensez à vérifier vos spams/courriers indésirables.</p>
                <?php else: ?>
                    <p class="mt-2 text-sm text-tauf-red">L’e-mail de confirmation n’a pas pu être envoyé. Votre inscription est néanmoins enregistrée.</p>
                <?php endif; ?>
                <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Nom complet</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['prenoms']); ?> <?php echo e($registration['name']); ?></dd></div>
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Année du Test TAUF</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['test_year']); ?></dd></div>
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Département</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['departement']); ?></dd></div>
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Commune</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['commune']); ?></dd></div>
                    <div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Classe suivie</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['level']); ?></dd></div>
                    <?php if($registration['achievement'] ?? false): ?><div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Distinction obtenue</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['achievement']); ?></dd></div><?php endif; ?>
                    <?php if($registration['current_activity'] ?? false): ?><div class="rounded-xl bg-white/70 px-4 py-3"><dt class="text-xs text-tauf-gray">Activité actuelle</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['current_activity']); ?></dd></div><?php endif; ?>
                </dl>
                <a href="<?php echo e(route('test.alumni', ['new' => 1])); ?>" class="btn-outline mt-6 bg-tauf-green">Inscrire une autre personne</a>
            </div>
        <?php endif; ?>

        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription au réseau</span>
            <h2 class="section-title">Renseignez votre parcours</h2>
            <p class="mt-4 text-tauf-gray">Ce formulaire est réservé aux personnes ayant déjà participé au Test TAUF et obtenu une distinction.</p>

            <form method="POST" action="<?php echo e(route('test.alumni.store')); ?>" class="card mt-10 space-y-6 p-6 sm:p-8">
                <?php echo csrf_field(); ?>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="alumni-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                        <input id="alumni-name" name="name" type="text" value="<?php echo e(old('name')); ?>" required maxlength="100" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="alumni-prenoms" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Prénoms <span class="text-tauf-red">*</span></label>
                        <input id="alumni-prenoms" name="prenoms" type="text" value="<?php echo e(old('prenoms')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="alumni-departement" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Département <span class="text-tauf-red">*</span></label>
                        <select id="alumni-departement" name="departement" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir un département</option>
                            <?php $__currentLoopData = config('registration.departments'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($department); ?>" <?php if(old('departement') === $department): echo 'selected'; endif; ?>><?php echo e($department); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <label for="alumni-commune" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Commune <span class="text-tauf-red">*</span></label>
                        <input id="alumni-commune" name="commune" type="text" value="<?php echo e(old('commune')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="alumni-school" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Établissement fréquenté</label>
                        <input id="alumni-school" name="school" type="text" value="<?php echo e(old('school')); ?>" maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                    </div>
                    <div>
                        <label for="alumni-level" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Classe suivie au Test TAUF <span class="text-tauf-red">*</span></label>
                        <select id="alumni-level" name="level" required class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                            <option value="">Choisir une classe</option>
                            <?php $__currentLoopData = config('test_tauf.levels'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($level); ?>" <?php if(old('level') === $level): echo 'selected'; endif; ?>><?php echo e($level); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <label for="alumni-year" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Année du Test TAUF <span class="text-tauf-red">*</span></label>
                        <input id="alumni-year" name="test_year" type="number" value="<?php echo e(old('test_year')); ?>" required min="2000" max="<?php echo e(now()->year); ?>" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        <?php $__errorArgs = ['test_year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-tauf-red"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="alumni-achievement" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Distinction obtenue</label>
                        <input id="alumni-achievement" name="achievement" type="text" value="<?php echo e(old('achievement')); ?>" maxlength="150" placeholder="Ex. Lauréat départemental" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                    </div>
                    <div>
                        <label for="alumni-activity" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Activité ou parcours actuel</label>
                        <input id="alumni-activity" name="current_activity" type="text" value="<?php echo e(old('current_activity')); ?>" maxlength="150" placeholder="Ex. Élève en classe de seconde" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                    </div>
                    <div>
                        <label for="alumni-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                        <input id="alumni-email" name="email" type="email" value="<?php echo e(old('email')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                        <label for="alumni-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Téléphone <span class="text-tauf-red">*</span></label>
                        <input id="alumni-phone" name="phone" type="tel" value="<?php echo e(old('phone')); ?>" required maxlength="30" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                <div class="flex flex-wrap items-center gap-4 border-t border-gray-100 pt-6">
                    <button type="submit" class="btn-primary">Rejoindre le réseau</button>
                    <span class="text-xs text-tauf-gray">Aucun frais d’inscription. Vos informations sont utilisées pour les activités du réseau TAUF.</span>
                </div>
            </form>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\front\test\alumni.blade.php ENDPATH**/ ?>