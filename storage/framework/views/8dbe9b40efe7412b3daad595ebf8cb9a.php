<?php $__env->startSection('title', $formation->title); ?>
<?php $__env->startSection('meta_description', $formation->meta_description ?: $formation->excerpt ?: $formation->title); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => $formation->title,'subtitle' => $formation->subtitle,'image' => $formation->cover,'crumbs' => ['Formations' => route('formations.index'), $formation->title => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($formation->title),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($formation->subtitle),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($formation->cover),'crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Formations' => route('formations.index'), $formation->title => null])]); ?>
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
        <div class="mb-6 text-sm text-tauf-gray">
            <?php if (isset($component)) { $__componentOriginala46eec5603ece9985493b0e0586a65ae = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala46eec5603ece9985493b0e0586a65ae = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.views','data' => ['count' => $formation->views]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.views'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($formation->views)]); ?>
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
        <div class="grid gap-12 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <?php if($formation->cover): ?>
                    <img src="<?php echo e(upload_url($formation->cover)); ?>" alt="<?php echo e($formation->title); ?>" class="mb-8 w-full rounded-3xl object-cover">
                <?php endif; ?>
                <div class="prose-tauf"><?php echo $formation->body ?: '<p>'.e($formation->excerpt).'</p>'; ?></div>

                <div class="mt-8">
                    <?php if (isset($component)) { $__componentOriginal5fe230e04b59043e243f90c6ba8d7942 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5fe230e04b59043e243f90c6ba8d7942 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.share','data' => ['title' => $formation->title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.share'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($formation->title)]); ?>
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

            <aside class="space-y-4">
                <div class="rounded-2xl bg-tauf-green p-6 text-white">
                    <h3 class="font-display text-lg font-bold">S’inscrire</h3>
                    <p class="mt-2 text-sm text-white/85">Intéressé(e) par cette formation ? Inscrivez-vous en quelques instants.</p>
                    <a href="#inscription" class="btn-gold mt-4 w-full !py-2.5 text-xs">S’inscrire à cette formation</a>
                </div>
                <?php if($others->isNotEmpty()): ?>
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-tauf-ink">Autres formations</h3>
                        <ul class="mt-4 space-y-3">
                            <?php $__currentLoopData = $others; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('formations.show', $other)); ?>" class="flex items-center gap-3 text-sm text-tauf-gray hover:text-tauf-green">
                                        <img src="<?php echo e(upload_url($other->cover)); ?>" alt="" class="h-12 w-12 rounded-lg object-cover">
                                        <span class="font-medium"><?php echo e($other->title); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </section>

    <section id="inscription" class="scroll-mt-32 border-t border-gray-100 bg-tauf-cream py-16">
        <div class="container-tauf">
            <?php if($registration): ?>
                <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl border border-tauf-green/20 bg-white">
                    <div class="p-8 sm:p-10">
                        <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-green">Confirmation</span>
                        <h2 class="mt-3 font-serif text-3xl font-bold text-tauf-green-dark sm:text-4xl">Votre inscription est enregistrée</h2>
                        <p class="mt-3 text-tauf-gray">
                            Merci <strong class="text-tauf-ink"><?php echo e($registration['prenoms']); ?> <?php echo e($registration['name']); ?></strong> ! Votre inscription à la formation « <?php echo e($registration['formation']); ?> » a bien été reçue.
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
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">E-mail</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['email']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Contact</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['phone']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3 sm:col-span-2"><dt class="text-xs text-tauf-gray">Formation</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['formation']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Date d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['date']); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Frais d’inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['amount'] ?? config('registration.fee_label')); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Moyen de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_method'] ?? '—'); ?></dd></div>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Référence de paiement</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_reference'] ?? '—'); ?></dd></div>
                            <?php if($registration['payment_proof'] ?? false): ?>
                                <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Justificatif</dt><dd class="mt-0.5 font-semibold text-tauf-ink">Capture ou reçu joint</dd></div>
                            <?php endif; ?>
                            <div class="rounded-xl bg-tauf-cream px-4 py-3"><dt class="text-xs text-tauf-gray">Statut d'inscription</dt><dd class="mt-0.5 font-semibold text-tauf-ink"><?php echo e($registration['payment_status'] ?? 'En attente'); ?></dd></div>
                        </dl>

                        <p class="mt-5 text-sm text-tauf-gray">Votre inscription est en attente de vérification par l'équipe TAUF. Vous serez contacté(e) dès validation.</p>

                        <a href="<?php echo e(route('formations.show', $formation)); ?>?new=1#inscription" class="btn-outline mt-6 bg-tauf-green">Inscrire une autre personne</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mx-auto max-w-3xl">
                <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Inscription<span class="h-px w-8 bg-tauf-gold"></span></span>
                <h2 class="section-title">Inscription à une formation</h2>
                <p class="mt-4 text-tauf-gray">Vous vous inscrivez à la formation « <strong class="text-tauf-ink"><?php echo e($formation->title); ?></strong> ». L’équipe vous contactera pour connaître les prochaines sessions.</p>

                <form method="POST" action="<?php echo e(route('formations.registration.store', $formation)); ?>" enctype="multipart/form-data" class="card mt-10 space-y-6 p-6 sm:p-8">
                    <?php echo csrf_field(); ?>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="formation-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                            <input id="formation-name" name="name" type="text" value="<?php echo e(old('name')); ?>" required maxlength="100" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                            <label for="formation-prenoms" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Prénoms <span class="text-tauf-red">*</span></label>
                            <input id="formation-prenoms" name="prenoms" type="text" value="<?php echo e(old('prenoms')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                            <label for="formation-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                            <input id="formation-email" name="email" type="email" value="<?php echo e(old('email')); ?>" required maxlength="150" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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
                            <label for="formation-phone" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Contact <span class="text-tauf-red">*</span></label>
                            <input id="formation-phone" name="phone" type="tel" value="<?php echo e(old('phone')); ?>" required maxlength="30" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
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

                    <div class="border-t border-gray-100 pt-6">
                        <button type="submit" class="btn-primary">Confirmer mon inscription</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/front/formations/show.blade.php ENDPATH**/ ?>