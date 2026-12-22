<?php $__env->startComponent('mail::message'); ?>
# Nouveau message depuis le site ONG TAUF

**Nom :** <?php echo e($message->name); ?>

**E-mail :** <?php echo e($message->email); ?>

<?php if($message->phone): ?>
**Téléphone :** <?php echo e($message->phone); ?>

<?php endif; ?>
<?php if($message->subject): ?>
**Sujet :** <?php echo e($message->subject); ?>

<?php endif; ?>

**Message :**

<?php echo e($message->message); ?>


Merci,
Le site ONG TAUF
<?php echo $__env->renderComponent(); ?>
<?php /**PATH C:\Project\tauf_ong\resources\views\mail\contact-message.blade.php ENDPATH**/ ?>