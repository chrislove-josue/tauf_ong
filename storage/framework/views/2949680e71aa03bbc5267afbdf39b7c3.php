<?php $__env->startSection('code', '404'); ?>
<?php $__env->startSection('title', 'Page introuvable'); ?>
<?php $__env->startSection('message', 'La page que vous cherchez n’existe pas, a été déplacée ou est temporairement indisponible.'); ?>
<?php $__env->startSection('hint', 'Vérifiez l’adresse dans la barre du navigateur, ou revenez à l’accueil pour retrouver vos repères.'); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\errors/404.blade.php ENDPATH**/ ?>