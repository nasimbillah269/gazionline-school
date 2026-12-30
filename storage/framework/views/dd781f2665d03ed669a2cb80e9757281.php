
<?php
    $course = $row['course'];
    $class  = $course->category;
    $url    = $row['enrolled'] ? route('customer.learn', $course->slug) : route('course.classes', $course->slug);
?>
<li class="dash-course <?php echo e($row['enrolled'] ? '' : 'is-pending'); ?> <?php echo e($course->thumbnailUrl() ? 'is-skeleton' : ''); ?>">
    <a class="dash-course__cover subject-card--<?php echo e(\App\Support\GosText::subjectColor($course->title, $i)); ?>" href="<?php echo e($url); ?>">
        <?php if($course->thumbnailUrl()): ?>
            <img class="gos-lazy" data-src="<?php echo e($course->thumbnailUrl()); ?>" alt="" width="480" height="620" decoding="async"><noscript><img src="<?php echo e($course->thumbnailUrl()); ?>" alt=""></noscript>
        <?php else: ?>
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
        <?php endif; ?>
        <?php if($row['enrolled']): ?>
            <span class="lesson-card__icon" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
        <?php endif; ?>
    </a>
    <div class="dash-course__body">
        <?php if($class): ?><span class="dash-course__class"><?php echo e($class->name); ?></span><?php endif; ?>
        <h3 class="dash-course__title"><a href="<?php echo e($url); ?>"><?php echo e($course->title); ?></a></h3>
        <?php if($row['enrolled'] && empty($row['full']) && !empty($row['lessons'])): ?>
            
            <p class="dash-course__meta"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> <?php echo e(\App\Support\GosText::banglaDigits(count(array_unique($row['lessons'])))); ?>টি ক্লাস কেনা (মোট <?php echo e(\App\Support\GosText::banglaDigits($course->lessonsCount())); ?>টি)</p>
        <?php else: ?>
            <p class="dash-course__meta"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> <?php echo e(\App\Support\GosText::banglaDigits($course->lessonsCount())); ?>টি ক্লাস</p>
        <?php endif; ?>
        <?php if($row['enrolled']): ?>
            <a class="gos-button dash-course__button" href="<?php echo e($url); ?>"><i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchClasses">ক্লাস দেখো</span></a>
        <?php else: ?>
            <p class="dash-course__note">
                <i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>
                <?php echo e($row['order']->status === 'hold' ? 'অর্ডারটি হোল্ডে আছে।' : 'পেমেন্ট যাচাই চলছে।'); ?>

                অর্ডার #<?php echo e($row['order']->invoice); ?> যাচাই হলেই ক্লাস দেখতে পারবে।
            </p>
        <?php endif; ?>
    </div>
</li>
<?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/account/_course-card.blade.php ENDPATH**/ ?>