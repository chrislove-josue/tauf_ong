<?php $__env->startSection('code', '403'); ?>
<?php $__env->startSection('title', 'Accès refusé'); ?>
<?php $__env->startSection('message', 'Vous n’avez pas les autorisations nécessaires pour consulter cette page ou effectuer cette action.'); ?>
<?php $__env->startSection('hint', 'Connectez-vous avec un compte habilité, ou contactez l’équipe TAUF si vous pensez qu’il s’agit d’une erreur.'); ?>

<?php $__env->startSection('actions'); ?>
    <a class="btn btn-primary" href="/admin/login">Se connecter</a>
    <a class="btn btn-outline" href="/">Retour à l’accueil</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\errors/403.blade.php ENDPATH**/ ?>