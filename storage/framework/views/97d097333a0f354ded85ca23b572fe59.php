

<?php $site = \App\Support\Storefront::site(); ?>

<?php $__env->startSection('title', $site['name'] . ' | Online Educational Platform'); ?>
<?php $__env->startSection('html_lang', 'bn'); ?>
<?php $__env->startSection('body_class', 'gos-home'); ?>

<?php $__env->startSection('content'); ?>


<?php ($hero = \App\Support\Storefront::hero()); ?>
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-section__text">
                    <h1 class="hero-section__title" data-i18n="heroTitle" data-i18n-en="<?php echo e($hero['title_en']); ?>"><?php echo e($hero['title']); ?></h1>
                    
                    <?php ($heroParagraphs = preg_split('/\R+/u', trim($hero['text']))); ?>
                    <?php ($heroParagraphsEn = preg_split('/\R+/u', trim($hero['text_en']))); ?>
                    <?php $__currentLoopData = $heroParagraphs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="hero-section__body <?php echo e($loop->last ? '' : 'hero-section__body--more'); ?>" data-i18n="heroText" data-i18n-en="<?php echo e($heroParagraphsEn[$i] ?? $paragraph); ?>"><?php echo e($paragraph); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($hero['show_button']): ?>
                        <a class="hero-section__button" href="<?php echo e($hero['button_link'] ?: ($classes->isNotEmpty() ? '#class-' . $classes->first()->slug : route('courses.index'))); ?>">
                            <span data-i18n="heroButton" data-i18n-en="<?php echo e($hero['button_en']); ?>"><?php echo e($hero['button']); ?></span>
                            <i class="fa-solid <?php echo e($hero['button_link'] ? 'fa-arrow-right' : 'fa-arrow-down'); ?>" aria-hidden="true"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5 align-self-end">
                <figure class="hero-section__photo hero-section__photo--group">
                    <img src="<?php echo e(asset($hero['image'])); ?>" width="1536" height="1024" alt="<?php echo e($site['name']); ?>-এর শিক্ষার্থীরা" fetchpriority="high">
                </figure>
            </div>
        </div>
    </div>
</section>


<section class="student-message">
    <div class="container">
        <div class="student-message__panel">
            <span class="student-message__glow" aria-hidden="true"></span>
            <span class="student-message__dots" aria-hidden="true"></span>

            <div class="student-message__letter">
                <h2 class="student-message__greeting" data-i18n="messageGreeting">প্রিয় শিক্ষার্থী,</h2>
                <p class="student-message__text student-message__text--lead" data-i18n="messageIntro" data-i18n-en="From Class Six to Ten, SSC, HSC and Degree (Pass/Honours) to cadet college and university admission, medical admission, BCS, NTRCA, primary teacher recruitment and bank recruitment exams, Gazi Online School is a dependable study partner for every kind of competitive exam preparation.">ষষ্ঠ থেকে দশম শ্রেণি, SSC, HSC ও Degree (Pass/Honours) থেকে শুরু করে ক্যাডেট কলেজ ও বিশ্ববিদ্যালয় ভর্তি, মেডিকেল ভর্তি, BCS, NTRCA, প্রাথমিক শিক্ষক নিয়োগ এবং ব্যাংক নিয়োগ পরীক্ষাসহ বিভিন্ন প্রতিযোগিতামূলক পরীক্ষার প্রস্তুতির নির্ভরযোগ্য শিক্ষাসঙ্গী Gazi Online School।</p>
                <p class="student-message__text" data-i18n="messageMission" data-i18n-en="Build your own knowledge, skills and confidence through the right guidance, quality teaching and well-planned preparation. We are with you on the journey to your goal.">সঠিক দিকনির্দেশনা, মানসম্মত পাঠদান ও পরিকল্পিত প্রস্তুতির মাধ্যমে গড়ে তুলুন নিজের জ্ঞান, দক্ষতা ও আত্মবিশ্বাস। আপনার লক্ষ্যপূরণের যাত্রায় আমরা আছি আপনার পাশে।</p>

                <div class="student-message__signature">
                    <img class="student-message__avatar" src="<?php echo e(asset('frontend/gos/images/message-avatar.webp')); ?>" alt="গাজী শরীফ" width="64" height="64" loading="lazy">
                    <span>
                        <span class="student-message__wishes" data-i18n="messageWishes">শুভ কামনায়-</span>
                        <span class="student-message__name" data-i18n="messageName">গাজী শরীফ</span>
                        <span class="student-message__role">Founder &amp; Director</span>
                        <span class="student-message__role">Gazi Online School</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>


<?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <section class="class-section" id="class-<?php echo e($class->slug); ?>" aria-labelledby="class-<?php echo e($class->slug); ?>-title">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="class-<?php echo e($class->slug); ?>-title" <?php if(\App\Support\GosText::english($class->name)): ?> data-i18n="class" data-i18n-en="<?php echo e(\App\Support\GosText::english($class->name)); ?>" <?php endif; ?>><?php echo e($class->name); ?></h2>
                <div class="class-section__controls">
                    <a class="class-section__see-all" href="<?php echo e(route('courses.category', $class->slug)); ?>" data-i18n="seeAll">সব দেখুন</a>
                    <button class="class-section__arrow class-section__arrow--previous" type="button" aria-label="আগের বিষয়" data-i18n-label="previous">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="class-section__arrow class-section__arrow--next" type="button" aria-label="পরের বিষয়" data-i18n-label="next">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </header>

            <p class="class-section__hint">
                <i class="fa-regular fa-hand-pointer" aria-hidden="true"></i>
                <span data-i18n="subjectHint">বিষয়ের উপর ক্লিক করুন</span>
            </p>
            <ul class="class-section__track" data-lazy-group>
                <?php $__currentLoopData = $class->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="class-section__slide">
                        <a class="subject-card subject-card--<?php echo e(\App\Support\GosText::subjectColor($course->title, $i)); ?> <?php echo e($course->thumbnailUrl() ? 'is-skeleton' : ''); ?>" href="<?php echo e(route('course.classes', $course->slug)); ?>" title="<?php echo e($course->title); ?>">
                            <span class="subject-card__cover">
                                <?php if($course->thumbnailUrl()): ?>
                                    <img class="gos-lazy" data-src="<?php echo e($course->thumbnailUrl()); ?>" alt="<?php echo e($course->thumbnail_alt ?: ''); ?>" width="480" height="620" decoding="async"><noscript><img src="<?php echo e($course->thumbnailUrl()); ?>" alt=""></noscript>
                                <?php else: ?>
                                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                                <?php endif; ?>
                            </span>
                            <span class="subject-card__name" <?php if(\App\Support\GosText::english($course->title)): ?> data-i18n="subject" data-i18n-en="<?php echo e(\App\Support\GosText::english($course->title)); ?>" <?php endif; ?>><?php echo e($course->title); ?></span>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <section class="class-section">
        <div class="container">
            <p class="class-section__empty" data-i18n="noCourses">শীঘ্রই কোর্স যুক্ত করা হবে।</p>
        </div>
    </section>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/home.blade.php ENDPATH**/ ?>