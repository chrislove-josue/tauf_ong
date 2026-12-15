<?php $__env->startComponent('mail::message'); ?>
<?php
    $payments = collect([
        ['label' => 'Moov Money', 'number' => tauf_setting('donation_moov')],
        ['label' => 'MTN Mobile Money', 'number' => tauf_setting('donation_mtn')],
        ['label' => 'Celtiis', 'number' => tauf_setting('donation_celtiis')],
    ])->filter(fn ($payment) => filled($payment['number']));
?>

# Bonjour <?php echo e($recipientName); ?>,

Votre inscription à **<?php echo e($program); ?>** a bien été enregistrée.

<?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
**<?php echo e($label); ?> :** <?php echo e($value); ?>


<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
L’équipe de l’ONG TAUF vous contactera au <?php echo e($details['E-mail']); ?> pour la suite du processus.

<?php if($payments->isNotEmpty()): ?>
---
**Paiement des frais d’inscription : <?php echo e($details['Frais d’inscription'] ?? config('registration.fee_label')); ?>**

<?php if(filled($details['Référence de paiement'] ?? null)): ?>
Votre paiement déclaré (<?php echo e($details['Moyen de paiement'] ?? 'Mobile Money'); ?>, référence **<?php echo e($details['Référence de paiement']); ?>**) est en attente de vérification par l'équipe TAUF. Votre inscription sera confirmée après validation.
<?php elseif(filled($details['Justificatif'] ?? null)): ?>
Votre justificatif de paiement (<?php echo e($details['Moyen de paiement'] ?? 'Mobile Money'); ?>) a bien été reçu et est en attente de vérification par l'équipe TAUF. Votre inscription sera confirmée après validation.
<?php endif; ?>

Pour rappel, les paiements Mobile Money se font au nom de **<?php echo e(tauf_setting('donation_account_name', 'ONG TAUF')); ?>** :

<?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
- **<?php echo e($payment['label']); ?> :** <?php echo e($payment['number']); ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

Indiquez le nom de l’inscrit et le programme concerné dans le motif du paiement.
<?php endif; ?>

Merci,  
<?php echo e(config('app.name')); ?>

<?php echo $__env->renderComponent(); ?>
<?php /**PATH C:\Project\tauf_ong\resources\views\mail\registration-confirmation.blade.php ENDPATH**/ ?>