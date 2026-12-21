<?php
    $panel        = 'orders';
    $panelTitle   = 'অর্ডার';
    $panelTitleEn = 'Orders';
    $panelText    = 'তোমার সব অর্ডার আর পেমেন্টের অবস্থা।';
    $panelTextEn  = 'All your orders and their payment status.';
?>

<?php $__env->startSection('title', 'Orders | ' . \App\Support\Storefront::site()['name']); ?>

<?php $__env->startSection('panel'); ?>
    <?php echo $__env->make('frontend.account._orders-table', ['list' => $orders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <p class="dash-help"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <span data-i18n="orderHelp">পেমেন্ট যাচাই হলে অর্ডারটি "নিশ্চিত" হবে, তখন কোর্সের সব ক্লাস দেখতে পারবে।</span></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\frontend\account\orders.blade.php ENDPATH**/ ?>