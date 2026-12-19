<?php $__env->startSection('title', 'Nous soutenir'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal31425b926ac2bef100302cf3b4560835 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31425b926ac2bef100302cf3b4560835 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.front.banner','data' => ['title' => 'Nous soutenir','subtitle' => 'Chaque contribution fait grandir l\'éducation et la francophonie au Bénin.','crumbs' => ['Nous soutenir' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('front.banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nous soutenir','subtitle' => 'Chaque contribution fait grandir l\'éducation et la francophonie au Bénin.','crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Nous soutenir' => null])]); ?>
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
        <div class="mx-auto max-w-3xl text-center">
            <span class="eyebrow justify-center"><span class="h-px w-8 bg-tauf-gold"></span>Faire un don<span class="h-px w-8 bg-tauf-gold"></span></span>
            <h2 class="section-title">Votre soutien compte</h2>
            <p class="mt-4 text-tauf-gray">
                <?php echo e(tauf_setting('donation_info', "Vos dons nous permettent de financer nos programmes éducatifs, culturels et sociaux, d'accompagner les écoles et les jeunes, et d'organiser la Dictée PGL Bénin.")); ?>

            </p>
        </div>

        <?php if($page && $page->body): ?>
            <div class="prose-tauf mx-auto mt-10 max-w-3xl"><?php echo $page->body; ?></div>
        <?php endif; ?>

        <div class="mx-auto mt-12 grid max-w-4xl gap-6 sm:grid-cols-3">
            <?php $__currentLoopData = [
                ['icon' => 'M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6', 'title' => 'Don financier', 'text' => "Soutenez nos actions par un don ponctuel ou régulier."],
                ['icon' => 'M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z', 'title' => 'Don en nature', 'text' => "Livres, fournitures, matériel : tout est utile."],
                ['icon' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.9', 'title' => 'Mécénat & partenariat', 'text' => "Entreprises et institutions, engagez-vous à nos côtés."],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="reveal rounded-2xl border border-gray-100 bg-white p-6 text-center shadow-sm">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-tauf-green-light text-tauf-green">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="<?php echo e($card['icon']); ?>"/></svg>
                    </span>
                    <h3 class="mt-4 font-display font-bold text-tauf-ink"><?php echo e($card['title']); ?></h3>
                    <p class="mt-2 text-sm text-tauf-gray"><?php echo e($card['text']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php
            $payments = collect([
                ['label' => 'Moov Money', 'number' => tauf_setting('donation_moov')],
                ['label' => 'MTN Mobile Money', 'number' => tauf_setting('donation_mtn')],
                ['label' => 'Celtiis', 'number' => tauf_setting('donation_celtiis')],
            ])->filter(fn ($payment) => ! empty($payment['number']));
        ?>

        <?php if($payments->isNotEmpty()): ?>
            <section class="mx-auto mt-12 max-w-4xl">
                <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
                    <div class="text-center">
                        <span class="eyebrow justify-center"><span class="h-px w-8 bg-tauf-gold"></span>Mobile Money<span class="h-px w-8 bg-tauf-gold"></span></span>
                        <h2 class="mt-3 font-display text-2xl font-bold text-tauf-ink">Moyens de paiement</h2>
                        <?php if(tauf_setting('donation_account_name')): ?>
                            <p class="mt-2 text-sm text-tauf-gray">Compte au nom de <span class="font-semibold text-tauf-ink"><?php echo e(tauf_setting('donation_account_name')); ?></span></p>
                        <?php endif; ?>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="tel:<?php echo e(preg_replace('/\s+/', '', $payment['number'])); ?>"
                               class="rounded-2xl border border-gray-100 bg-tauf-cream p-5 text-center transition hover:border-tauf-green hover:shadow-md">
                                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-tauf-green"><?php echo e($payment['label']); ?></span>
                                <span class="mt-2 block font-display text-xl font-bold tracking-wider text-tauf-ink"><?php echo e($payment['number']); ?></span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <p class="mt-4 text-center text-xs text-tauf-gray">Cliquez sur un numéro pour l’appeler, ou copiez-le depuis votre application Mobile Money.</p>
                </div>
            </section>
        <?php endif; ?>

        <div class="mx-auto mt-12 max-w-3xl rounded-3xl bg-tauf-green-dark p-8 text-center text-white sm:p-12">
            <h2 class="font-display text-2xl font-bold">Prêt(e) à nous soutenir ?</h2>
            <p class="mt-3 text-white/85">Contactez-nous dès maintenant pour connaître les modalités de don ou de partenariat.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <?php if(tauf_setting('donation_url')): ?>
                    <a href="<?php echo e(tauf_setting('donation_url')); ?>" target="_blank" rel="noopener" class="btn-gold">Faire un don en ligne</a>
                <?php endif; ?>
                <a href="<?php echo e(route('contact')); ?>" class="btn-outline">Nous contacter</a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views/front/support.blade.php ENDPATH**/ ?>