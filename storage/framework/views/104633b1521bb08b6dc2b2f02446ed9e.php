<?php $__env->startSection('code', '429'); ?>
<?php $__env->startSection('title', 'Trop de demandes'); ?>
<?php $__env->startSection('message', 'Vous avez effectué trop de tentatives en peu de temps.'); ?>
<?php $__env->startSection('hint', 'Patientez quelques instants avant de réessayer, puis rechargez la page.'); ?>

<?php $__env->startSection('actions'); ?>
    <button class="btn btn-primary" type="button" onclick="window.location.reload()">Réessayer</button>
    <a class="btn btn-outline" href="/contact">Nous contacter</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Project\tauf_ong\resources\views\errors/429.blade.php ENDPATH**/ ?>