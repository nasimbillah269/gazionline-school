<?php
    $site      = \App\Support\Storefront::site();
    $class     = $course->category;
    $free      = $course->isFree();
    $modules   = $course->modules->filter(fn ($m) => $m->lessons->isNotEmpty())->values();
    $lessons   = $modules->flatMap->lessons->values();
    $color     = \App\Support\GosText::subjectColor($course->title);
    $cover     = $course->thumbnailUrl();
    $classEn   = $class ? \App\Support\GosText::english($class->name) : null;
    $subjectEn = \App\Support\GosText::english($course->title);
    $bn        = fn ($n) => \App\Support\GosText::banglaDigits($n);
    $money     = fn ($n) => '৳' . \App\Support\GosText::banglaDigits(number_format((float) $n));
    $cartData  = $course->cartData();
    $locked    = !($free || $enrolled);
    // Bought: the class opens in the dashboard player. Otherwise the public class detail page.
    $classLink = fn ($lesson) => $enrolled
        ? route('customer.learn', $course->slug) . '?class=' . $lesson->id
        : route('course.class', [$course->slug, $lesson->id]);
    $number = 0;
?>

<?php $__env->startSection('title', $course->title . ' - সব ক্লাস' . ($class ? ' | ' . $class->name : '') . ' | ' . $site['name']); ?>
<?php $__env->startSection('meta_description', ($class ? $class->name . ' ' : '') . $course->title . ' বিষয়ের ' . $bn($lessons->count()) . 'টি ভিডিও ক্লাস, অধ্যায় অনুযায়ী সাজানো।'); ?>
<?php $__env->startSection('html_lang', 'bn'); ?>
<?php $__env->startSection('body_class', 'gos-home'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => array_values(array_filter([
        $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
        ['label' => $course->title, 'en' => $subjectEn],
    ])),'title' => $course->title,'titleEn' => $subjectEn,'badge' => $class->name ?? null,'badgeEn' => $classEn,'text' => $course->subtitle,'facts' => array_values(array_filter([
        ['fa-circle-play', $bn($lessons->count()) . 'টি ক্লাস'],
        $modules->count() ? ['fa-layer-group', $bn($modules->count()) . 'টি অধ্যায়'] : null,
        $course->duration ? ['fa-clock', $course->duration] : null,
    ]))]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(array_values(array_filter([
        $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
        ['label' => $course->title, 'en' => $subjectEn],
    ]))),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($course->title),'title-en' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($subjectEn),'badge' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($class->name ?? null),'badge-en' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($classEn),'text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($course->subtitle),'facts' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(array_values(array_filter([
        ['fa-circle-play', $bn($lessons->count()) . 'টি ক্লাস'],
        $modules->count() ? ['fa-layer-group', $bn($modules->count()) . 'টি অধ্যায়'] : null,
        $course->duration ? ['fa-clock', $course->duration] : null,
    ])))]); ?>
    <div class="page-hero-gos__actions">
        <?php if($enrolled): ?>
            <a class="gos-button" href="<?php echo e(route('customer.learn', $course->slug)); ?>">
                <i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchInDashboard">ড্যাশবোর্ডে ক্লাস দেখো</span>
            </a>
        <?php elseif(!$free): ?>
            <button class="gos-button" type="button" data-buy-now='<?php echo json_encode($cartData, 15, 512) ?>'>
                <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span data-i18n="enrollNow">এখনই ভর্তি হোন</span>
                <?php if($course->price > 0): ?><span class="subject-list__price"><?php echo e($money($course->price)); ?></span><?php endif; ?>
            </button>
        <?php endif; ?>
        <a class="gos-button gos-button--outline" href="<?php echo e(route('course.details', $course->slug)); ?>">
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i><span data-i18n="courseDetails">কোর্সের বিস্তারিত</span>
        </a>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7)): ?>
<?php $attributes = $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7; ?>
<?php unset($__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7)): ?>
<?php $component = $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7; ?>
<?php unset($__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7); ?>
<?php endif; ?>

<?php if($locked && $lessons->isNotEmpty()): ?>
    <div class="container">
        <p class="subject-list__note">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <span data-i18n="lockedNote">ক্লাসের ভিডিও দেখতে কোর্সে ভর্তি হও। ভর্তির পর তোমার ড্যাশবোর্ড থেকে সব ক্লাস দেখতে পারবে।</span>
        </p>
    </div>
<?php endif; ?>


<?php $__empty_1 = true; $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <section class="class-section class-section--lessons" aria-labelledby="chapter-<?php echo e($module->id); ?>">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="chapter-<?php echo e($module->id); ?>"><?php echo e($module->title); ?></h2>
                <span class="subject-list__count" data-i18n="classCount" data-i18n-en="<?php echo e($module->lessons->count()); ?> <?php echo e($module->lessons->count() === 1 ? 'class' : 'classes'); ?>"><?php echo e($bn($module->lessons->count())); ?>টি ক্লাস</span>
            </header>

            <ul class="lesson-grid" data-lazy-group>
                <?php $__currentLoopData = $module->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $number++; ?>
                    <li>
                        <a class="subject-card lesson-card subject-card--<?php echo e($color); ?> <?php echo e($locked ? 'lesson-card--locked' : ''); ?> <?php echo e($cover ? 'is-skeleton' : ''); ?>" href="<?php echo e($classLink($lesson)); ?>" title="ক্লাস <?php echo e($bn($number)); ?>: <?php echo e($lesson->title); ?>">
                            <span class="subject-card__cover">
                                <span class="lesson-card__number" data-i18n="lessonNo" data-i18n-en="Class <?php echo e($number); ?>">ক্লাস <?php echo e($bn($number)); ?></span>
                                <?php if($cover): ?>
                                    <img class="gos-lazy" data-src="<?php echo e($cover); ?>" alt="" width="480" height="620" decoding="async"><noscript><img src="<?php echo e($cover); ?>" alt=""></noscript>
                                <?php else: ?>
                                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                                <?php endif; ?>
                                <span class="lesson-card__icon" aria-hidden="true"><i class="fa-solid <?php echo e($locked ? 'fa-lock' : 'fa-play'); ?>"></i></span>
                            </span>
                            <span class="subject-card__name">
                                <?php echo e($lesson->title); ?>

                                <?php if($lesson->duration): ?><span class="lesson-card__time"><i class="fa-regular fa-clock" aria-hidden="true"></i> <?php echo e($lesson->duration); ?></span><?php endif; ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <section class="class-section class-section--lessons">
        <div class="container">
            <p class="class-section__empty" data-i18n="curriculumSoon">এই কোর্সের ক্লাস শীঘ্রই যুক্ত করা হবে।</p>
        </div>
    </section>
<?php endif; ?>


<?php if (! ($enrolled)): ?>
    <section class="subject-list__cta-wrap">
        <div class="container">
            <div class="subject-list__cta">
                <div>
                    <h2 data-i18n="ctaTitle">সব ক্লাস দেখতে আজই ভর্তি হও</h2>
                    <p data-i18n="ctaText">কোর্সের রুটিন, ম্যাটেরিয়াল, ইন্সট্রাক্টর আর ভর্তির সব তথ্য এক জায়গায়।</p>
                </div>
                <a class="gos-button" href="<?php echo e(route('course.details', $course->slug)); ?>">
                    <span data-i18n="courseDetails">কোর্সের বিস্তারিত</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/subject-classes.blade.php ENDPATH**/ ?>