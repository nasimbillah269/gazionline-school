<?php
    $panel        = 'courses';
    $bn           = fn ($n) => \App\Support\GosText::banglaDigits($n);
    $class        = $course->category;
    $color        = \App\Support\GosText::subjectColor($course->title);
    $cover        = $course->thumbnailUrl();
    $video        = $current ? $current->videoId() : null;
    $number       = $index + 1;
    $total        = $lessons->count();
    $module       = $current ? $course->modules->firstWhere('id', $current->module_id) : null;
    $classUrl     = fn ($lesson) => route('customer.learn', $course->slug) . '?class=' . $lesson->id;
    $panelTitle   = $course->title;
    $panelTitleEn = \App\Support\GosText::english($course->title);
    $panelText    = $class ? $class->name : null;
    $panelCrumbs  = [
        ['label' => 'আমার কোর্স', 'en' => 'My Courses', 'url' => route('customer.courses')],
        ['label' => $course->title, 'en' => $panelTitleEn],
    ];
    $position     = 0;
?>

<?php $__env->startSection('title', ($current ? 'ক্লাস ' . $bn($number) . ': ' . $current->title . ' | ' : '') . $course->title . ' | ' . \App\Support\Storefront::site()['name']); ?>

<?php $__env->startSection('panel'); ?>
    <?php if(!$current): ?>
        <div class="dash-empty">
            <i class="fa-solid fa-film" aria-hidden="true"></i>
            <p data-i18n="curriculumSoon">এই কোর্সের ক্লাস শীঘ্রই যুক্ত করা হবে।</p>
            <a class="gos-button" href="<?php echo e(route('customer.courses')); ?>"><span data-i18n="backToCourses">আমার কোর্সে ফিরে যাও</span></a>
        </div>
    <?php else: ?>
        <div class="dash-player">
            <div class="dash-player__main">
                <div class="class-detail__player subject-card--<?php echo e($color); ?>" id="class-player">
                    <?php if($video): ?>
                        
                        <div class="gplayer" data-gplayer data-gp-video="<?php echo e($video); ?>" data-title="<?php echo e($current->title); ?>" data-watermark="<?php echo e($user->mobile ?: $user->email); ?>" tabindex="0" aria-label="<?php echo e($current->title); ?>">
                            <div class="gplayer__frame"><div data-gp-frame></div></div>
                            <div class="gplayer__shield" data-gp-shield aria-hidden="true"></div>
                            <div class="gplayer__topmask" data-gp-topmask aria-hidden="true"></div>
                            <span class="gplayer__mark" data-gp-mark aria-hidden="true"><?php echo e($user->mobile ?: $user->email); ?></span>

                            <button type="button" class="gplayer__cover" data-gp-cover>
                                <?php if($cover): ?><img src="<?php echo e($cover); ?>" alt=""><?php endif; ?>
                                <span class="gplayer__big"><i class="fa-solid fa-play" aria-hidden="true"></i></span>
                                <span class="gplayer__cover-text" data-gp-cover-text
                                    data-paused="ক্লাস থেমে আছে, চালু করতে চাপ দাও"
                                    data-ended="ক্লাস শেষ! আবার দেখতে চাপ দাও"
                                    data-error="ভিডিওটি চালু করা যাচ্ছে না। একটু পরে আবার চেষ্টা করো।">ক্লাস শুরু করো</span>
                            </button>

                            <div class="gplayer__bar">
                                <button type="button" class="gplayer__btn" data-gp-play aria-label="Play"><i class="fa-solid fa-play" aria-hidden="true"></i></button>
                                <input type="range" class="gplayer__seek" data-gp-seek min="0" max="100" value="0" step="1" aria-label="Seek">
                                <span class="gplayer__time" data-gp-time>0:00 / 0:00</span>
                                <button type="button" class="gplayer__btn" data-gp-mute aria-label="Mute"><i class="fa-solid fa-volume-high" aria-hidden="true"></i></button>
                                <input type="range" class="gplayer__volume" data-gp-volume min="0" max="100" value="100" aria-label="Volume">
                                <select class="gplayer__speed" data-gp-speed aria-label="Speed">
                                    <option value="0.75">0.75x</option>
                                    <option value="1" selected>1x</option>
                                    <option value="1.25">1.25x</option>
                                    <option value="1.5">1.5x</option>
                                    <option value="2">2x</option>
                                </select>
                                <button type="button" class="gplayer__btn" data-gp-full aria-label="Fullscreen"><i class="fa-solid fa-expand" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if($cover): ?><img class="class-detail__cover" src="<?php echo e($cover); ?>" alt=""><?php endif; ?>
                        <div class="class-detail__notice">
                            <i class="fa-solid fa-film" aria-hidden="true"></i>
                            <p data-i18n="videoSoon">এই ক্লাসের ভিডিও শীঘ্রই যুক্ত করা হবে।</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="class-detail__info">
                    <p class="class-detail__tags">
                        <span class="class-detail__number" data-i18n="lessonNo" data-i18n-en="Class <?php echo e($number); ?> of <?php echo e($total); ?>">ক্লাস <?php echo e($bn($number)); ?> / <?php echo e($bn($total)); ?></span>
                        <?php if($module): ?><span class="class-detail__module"><?php echo e($module->title); ?></span><?php endif; ?>
                        <?php if($current->duration): ?><span class="class-detail__module"><i class="fa-regular fa-clock" aria-hidden="true"></i> <?php echo e($current->duration); ?></span><?php endif; ?>
                    </p>
                    <h2 class="class-detail__title"><?php echo e($current->title); ?></h2>

                    <div class="class-detail__nav">
                        <?php if($previous): ?>
                            <a class="gos-button gos-button--outline" href="<?php echo e($classUrl($previous)); ?>">
                                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span data-i18n="prevClass">আগের ক্লাস</span>
                            </a>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>
                        <?php if($next): ?>
                            <a class="gos-button" href="<?php echo e($classUrl($next)); ?>">
                                <span data-i18n="nextClass">পরের ক্লাস</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <aside class="class-list" aria-labelledby="class-list-title">
                <div class="class-list__subject">
                    <span class="class-list__cover subject-card--<?php echo e($color); ?>">
                        <?php if($cover): ?><img src="<?php echo e($cover); ?>" alt=""><?php else: ?><i class="fa-solid fa-book-open" aria-hidden="true"></i><?php endif; ?>
                    </span>
                    <span>
                        <span class="class-list__heading" id="class-list-title" data-i18n="allClasses">এই বিষয়ের সব ক্লাস</span>
                        <span class="class-list__count" data-i18n="classCount" data-i18n-en="<?php echo e($total); ?> <?php echo e($total === 1 ? 'class' : 'classes'); ?>"><?php echo e($bn($total)); ?>টি ক্লাস</span>
                    </span>
                </div>
                <div class="class-list__scroll" data-lenis-prevent>
                    <?php $__currentLoopData = $course->modules->filter(fn ($m) => $m->lessons->isNotEmpty()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="class-list__module"><?php echo e($m->title); ?></p>
                        <ol class="class-list__items">
                            <?php $__currentLoopData = $m->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $position++;
                                    $isCurrent = $lesson->id === $current->id;
                                ?>
                                <li>
                                    <a class="class-list__item <?php echo e($isCurrent ? 'is-current' : ''); ?>" href="<?php echo e($classUrl($lesson)); ?>" <?php if($isCurrent): ?> aria-current="page" <?php endif; ?>>
                                        <span class="class-list__icon">
                                            <i class="fa-solid <?php echo e($isCurrent ? 'fa-circle-play' : ($lesson->videoId() ? 'fa-play' : 'fa-hourglass-half')); ?>" aria-hidden="true"></i>
                                        </span>
                                        <span class="class-list__text">
                                            <span class="class-list__number" data-i18n="lessonNo" data-i18n-en="Class <?php echo e($position); ?>">ক্লাস <?php echo e($bn($position)); ?></span>
                                            <span class="class-list__title"><?php echo e($lesson->title); ?></span>
                                        </span>
                                        <?php if($lesson->duration): ?><span class="class-list__time"><?php echo e($lesson->duration); ?></span><?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </aside>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<?php if($video): ?><script src="<?php echo e(asset('frontend/gos/js/player.js')); ?>?v=2"></script><?php endif; ?>
<script>
    // Keep the current class visible in the class list
    (function () {
        var item = document.querySelector('.class-list__item.is-current');
        var box = document.querySelector('.class-list__scroll');
        if (item && box) box.scrollTop = item.offsetTop - box.offsetTop - box.clientHeight / 2 + item.clientHeight / 2;
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.account.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\frontend\account\learn.blade.php ENDPATH**/ ?>