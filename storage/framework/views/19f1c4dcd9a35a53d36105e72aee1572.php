

<?php
    $panel        = 'dashboard';
    $firstName    = \Illuminate\Support\Str::before(trim($user->name), ' ') ?: $user->name;
    $panelTitle   = 'হ্যালো, ' . $firstName;
    $panelTitleEn = 'Hi, ' . $firstName;
    $panelText    = 'তোমার কেনা কোর্সের সব ক্লাস এখানেই দেখতে পাবে।';
    $panelTextEn  = 'Watch every class of your courses right here.';
    $bn           = fn ($n) => \App\Support\GosText::banglaDigits($n);
?>

<?php $__env->startSection('title', 'Dashboard | ' . \App\Support\Storefront::site()['name']); ?>

<?php $__env->startSection('panel'); ?>
    <div class="dash-stats">
        <a class="dash-stat" href="<?php echo e(route('customer.courses')); ?>">
            <span class="dash-stat__icon"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
            <span><strong><?php echo e($bn($stats['enrolled'])); ?></strong><span data-i18n="statEnrolled">ভর্তি হওয়া কোর্স</span></span>
        </a>
        <a class="dash-stat" href="<?php echo e(route('customer.courses')); ?>">
            <span class="dash-stat__icon dash-stat__icon--wait"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
            <span><strong><?php echo e($bn($stats['pending'])); ?></strong><span data-i18n="statPending">পেমেন্ট যাচাই চলছে</span></span>
        </a>
        <a class="dash-stat" href="<?php echo e(route('customer.orders')); ?>">
            <span class="dash-stat__icon dash-stat__icon--order"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
            <span><strong><?php echo e($bn($stats['orders'])); ?></strong><span data-i18n="statOrders">মোট অর্ডার</span></span>
        </a>
    </div>

    <section class="dash-block">
        <div class="dash-block__head">
            <h2 class="course-block__title" data-i18n="myCoursesTitle">আমার কোর্স</h2>
            <?php if($courses->count() > 3): ?>
                <a href="<?php echo e(route('customer.courses')); ?>" data-i18n="seeAll">সব দেখো</a>
            <?php endif; ?>
        </div>
        <?php if($courses->isEmpty()): ?>
            <?php echo $__env->make('frontend.account._empty-courses', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php else: ?>
            <ul class="dash-courses" data-lazy-group>
                <?php $__currentLoopData = $courses->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('frontend.account._course-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="dash-block">
        <div class="dash-block__head">
            <h2 class="course-block__title" data-i18n="recentOrders">সাম্প্রতিক অর্ডার</h2>
            <?php if($orders->count() > 3): ?>
                <a href="<?php echo e(route('customer.orders')); ?>" data-i18n="seeAll">সব দেখো</a>
            <?php endif; ?>
        </div>
        <?php echo $__env->make('frontend.account._orders-table', ['list' => $orders->take(3)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\frontend\account\dashboard.blade.php ENDPATH**/ ?>