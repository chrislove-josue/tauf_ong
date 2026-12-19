<?php $__env->startSection('code', '419'); ?>
<?php $__env->startSection('title', 'Session expirée'); ?>
<?php $__env->startSection('message', 'Votre session a expiré pour des raisons de sécurité. Votre demande n’a pas été envoyée.'); ?>
<?php $__env->startSection('hint', 'Rechargez la page, puis soumettez à nouveau votre formulaire. Les informations saisies devront peut-être être ressaisies.'); ?>

<?php $__env->startSection('actions'); ?>
    <button class="btn btn-primary" type="button" onclick="window.location.reload()">Recharger la page</button>
    <a class="btn btn-outline" href="/">Retour à l’accueil</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\errors/419.blade.php ENDPATH**/ ?>