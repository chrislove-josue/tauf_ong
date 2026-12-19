<?php
    $classes = match ($registration->payment_status) {
        'paye' => 'bg-green-100 text-green-700',
        'rejete' => 'bg-red-100 text-red-700',
        default => 'bg-amber-100 text-amber-700',
    };
?>

<span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo e($classes); ?>"><?php echo e($registration->paymentStatusLabel()); ?></span>
<?php /**PATH C:\Project\tauf_ong\resources\views/admin/registrations/status-badge.blade.php ENDPATH**/ ?>