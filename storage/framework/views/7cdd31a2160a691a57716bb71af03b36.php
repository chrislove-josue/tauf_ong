<?php $__env->startSection('code', isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : '500'); ?>
<?php $__env->startSection('title', 'Service momentanément indisponible'); ?>
<?php $__env->startSection('message', 'Le serveur n’a pas pu répondre à votre demande.'); ?>
<?php $__env->startSection('hint', 'Réessayez dans quelques minutes. Si le problème persiste, contactez l’équipe TAUF.'); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\errors\5xx.blade.php ENDPATH**/ ?>