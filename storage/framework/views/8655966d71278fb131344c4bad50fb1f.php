

<?php
    $panel        = 'courses';
    $panelTitle   = 'আমার কোর্স';
    $panelTitleEn = 'My Courses';
    $panelText    = 'কোর্সে ক্লিক করে ক্লাসের ভিডিও দেখো।';
    $panelTextEn  = 'Open a course to watch its classes.';
?>

<?php $__env->startSection('title', 'My Courses | ' . \App\Support\Storefront::site()['name']); ?>

<?php $__env->startSection('panel'); ?>
    <?php if($courses->isEmpty()): ?>
        <?php echo $__env->make('frontend.account._empty-courses', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php else: ?>
        <ul class="dash-courses" data-lazy-group>
            <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('frontend.account._course-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\frontend\account\courses.blade.php ENDPATH**/ ?>