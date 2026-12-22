<?php $__env->startSection('code', '500'); ?>
<?php $__env->startSection('title', 'Erreur interne du serveur'); ?>
<?php $__env->startSection('message', 'Une erreur inattendue est survenue lors du traitement de votre demande.'); ?>
<?php $__env->startSection('hint', 'Notre équipe technique a été informée. Réessayez dans quelques minutes ; si le problème persiste, contactez-nous.'); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\errors\500.blade.php ENDPATH**/ ?>