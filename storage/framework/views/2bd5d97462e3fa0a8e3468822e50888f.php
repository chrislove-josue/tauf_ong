<?php $__env->startSection('code', isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 'Erreur'); ?>
<?php $__env->startSection('title', 'Requête impossible'); ?>
<?php $__env->startSection('message', 'La demande envoyée au serveur ne peut pas être traitée telle quelle.'); ?>
<?php $__env->startSection('hint', 'Vérifiez votre saisie ou revenez à l’accueil pour repartir sur une page valide.'); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\errors/4xx.blade.php ENDPATH**/ ?>