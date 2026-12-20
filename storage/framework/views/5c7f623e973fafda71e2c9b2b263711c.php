<?php
    $site      = \App\Support\Storefront::site();
    $tel       = \App\Support\Storefront::tel();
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
    $fullName  = ($class ? $class->name . ' - ' : '') . $course->title;
    // Free courses play on the public page; paid classes are watched in the dashboard after purchase
    $classLink = fn ($lesson) => $enrolled
        ? route('customer.learn', $course->slug) . '?class=' . $lesson->id
        : route('course.class', [$course->slug, $lesson->id]);
    $locked    = !($free || $enrolled);

    // Instructor from Admin → Courses; Gazi Sharif when none is set
    $teachers = $course->instructor
        ? collect([['name' => $course->instructor->name, 'title' => $course->instructor->title, 'photo' => $course->instructor->photoUrl(), 'initials' => $course->instructor->initials()]])
        : collect([['name' => 'গাজী শরীফ', 'title' => 'Gazi Online School', 'photo' => null, 'initials' => 'গা']]);

    // Demo routine built from the real classes: three classes a week
    $days  = ['শনিবার', 'সোমবার', 'বুধবার'];
    $start = now()->next(\Carbon\Carbon::SATURDAY);
    $routine = $lessons->values()->map(function ($lesson, $i) use ($days, $start, $bn) {
        $date = $start->copy()->addWeeks(intdiv($i, 3))->addDays([0, 2, 4][$i % 3]);
        return ['day' => $days[$i % 3], 'date' => $bn($date->format('d/m/Y')), 'time' => 'সন্ধ্যা ৭:০০', 'lesson' => $lesson];
    });

    $materials = [
        ['fa-file-pdf', '#c0392b', 'অধ্যায়ভিত্তিক লেকচার শিট (PDF)'],
        ['fa-pen-to-square', '#1f5f99', 'প্রতিটি ক্লাসের অনুশীলনী ও হোমওয়ার্ক'],
        ['fa-clipboard-check', '#23704a', 'অধ্যায়ভিত্তিক কুইজ ও মডেল টেস্ট'],
        ['fa-lightbulb', '#8a5a00', 'পরীক্ষার আগে বিশেষ সাজেশন'],
        ['fa-headset', '#35519c', 'প্রশ্ন ও সমস্যা সমাধানে সাপোর্ট'],
    ];

    $learnPoints = $course->learn_points ?: [
        $course->title . ' বিষয়ের প্রতিটি অধ্যায় সহজ ভাষায় ধাপে ধাপে বুঝবে',
        'পাঠ্যবইয়ের সব গুরুত্বপূর্ণ বিষয় ও প্রশ্নের ধরন জানবে',
        'নিয়মিত অনুশীলনের মাধ্যমে দুর্বলতা দূর করবে',
        'মডেল টেস্ট দিয়ে পরীক্ষার পূর্ণ প্রস্তুতি নেবে',
    ];
    $admission = str_ends_with((string) ($class->name ?? ''), ')');
    $requirements = $course->requirements ?: ($admission
        ? ['ভর্তি পরীক্ষায় অংশ নিতে আগ্রহী শিক্ষার্থী', 'যারা অল্প সময়ে গোছানো প্রস্তুতি নিতে চায়', 'মোবাইল, ট্যাবলেট বা কম্পিউটার ও ইন্টারনেট সংযোগ']
        : [($class ? $class->name . 'র' : 'এই শ্রেণির') . ' যেকোনো শিক্ষার্থী', 'যারা ঘরে বসে নিয়মিত পড়াশোনা করে ভালো ফলাফল করতে চায়', 'মোবাইল, ট্যাবলেট বা কম্পিউটার ও ইন্টারনেট সংযোগ']);

    $includes = array_values(array_filter([
        ['fa-circle-play', $bn($lessons->count()) . 'টি রেকর্ডেড ভিডিও ক্লাস'],
        $modules->count() ? ['fa-layer-group', $bn($modules->count()) . 'টি অধ্যায়'] : null,
        $course->duration ? ['fa-clock', 'মোট ' . $course->duration . ' ক্লাস'] : null,
        ['fa-file-pdf', 'লেকচার শিট (PDF)'],
        ['fa-clipboard-check', 'কুইজ ও মডেল টেস্ট'],
        ['fa-mobile-screen', 'মোবাইল ও কম্পিউটারে দেখার সুবিধা'],
        ['fa-infinity', 'কোর্স শেষেও ক্লাস দেখার সুযোগ'],
        ['fa-award', 'কোর্স শেষে সার্টিফিকেট'],
    ]));

    $faqs = [
        ['কোর্সে কীভাবে ভর্তি হব?', '"এখনই ভর্তি হোন" বাটনে ক্লিক করে নাম, মোবাইল নম্বর ও ইমেইল দিয়ে চেকআউট করো। এরপর বিকাশ, নগদ বা ব্যাংকের মাধ্যমে পেমেন্ট করে ট্রানজেকশন আইডি জমা দাও।'],
        ['পেমেন্টের পর ক্লাস কোথায় দেখব?', 'আমাদের টিম পেমেন্ট যাচাই করার পর তোমার অ্যাকাউন্টে কোর্সটি চালু হবে। তখন লগইন করে "আমার কোর্স" ড্যাশবোর্ড থেকে সব ক্লাসের ভিডিও দেখতে পারবে।'],
        ['ক্লাসগুলো কি লাইভ নাকি রেকর্ডেড?', 'ক্লাসগুলো রেকর্ড করা ভিডিও। রুটিন অনুযায়ী নতুন ক্লাস যুক্ত হয়, আর তুমি নিজের সুবিধামতো সময়ে যতবার খুশি দেখতে পারবে।'],
        ['মোবাইল দিয়ে কি ক্লাস করা যাবে?', 'হ্যাঁ, মোবাইল, ট্যাবলেট বা কম্পিউটার, যেকোনো ডিভাইস থেকে ইন্টারনেট সংযোগ থাকলেই ক্লাস করা যাবে।'],
        ['কোনো সমস্যা হলে কার সাথে যোগাযোগ করব?', 'যেকোনো প্রশ্ন বা সমস্যায় ' . ($site['phone'] ?: 'আমাদের হেল্পলাইন') . ' নম্বরে কল করো অথবা আমাদের ফেসবুক পেজে মেসেজ দাও।'],
    ];

    $tabs = [
        ['teachers', 'ইন্সট্রাক্টর', 'Instructor'],
        ['routine', 'ক্লাস রুটিন', 'Class routine'],
        ['materials', 'ম্যাটেরিয়াল', 'Materials'],
        ['curriculum', 'কোর্সের বিষয়বস্তু', 'Curriculum'],
        ['audience', 'কাদের জন্য', 'Who is it for'],
        ['certificate', 'সার্টিফিকেট', 'Certificate'],
        ['faq', 'প্রশ্নোত্তর', 'FAQ'],
    ];
    $visibleRows = 6;
    $number = 0;

    // Class detail page: one class in focus (null on the plain course details page)
    $current   = $current ?? null;
    $currentNo = $current ? $index + 1 : null;
    $currentModule = $current ? $modules->firstWhere('id', $current->module_id) : null;
    $openModuleId  = $currentModule->id ?? ($modules->first()->id ?? null);
?>

<?php $__env->startSection('title', ($current ? 'ক্লাস ' . $bn($currentNo) . ': ' . $current->title . ' | ' : '') . $course->title . ($class ? ' | ' . $class->name : '') . ' | ' . $site['name']); ?>
<?php $__env->startSection('meta_description', $course->meta_description ?: ($course->subtitle ?: $fullName)); ?>
<?php $__env->startSection('html_lang', 'bn'); ?>
<?php $__env->startSection('body_class', 'gos-home'); ?>

<?php $__env->startSection('content'); ?>


<?php if($current): ?>
    <?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => array_values(array_filter([
            $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
            ['label' => $course->title, 'en' => $subjectEn, 'url' => route('course.classes', $course->slug)],
            ['label' => 'ক্লাস ' . $bn($currentNo), 'en' => 'Class ' . $currentNo],
        ])),'title' => $current->title,'badge' => 'ক্লাস ' . $bn($currentNo),'badgeEn' => 'Class ' . $currentNo,'text' => $fullName . ($currentModule ? ' | ' . $currentModule->title : ''),'facts' => array_values(array_filter([
            $current->duration ? ['fa-clock', $current->duration] : null,
            $currentModule ? ['fa-layer-group', $currentModule->title] : null,
            ['fa-circle-play', 'মোট ' . $bn($lessons->count()) . 'টি ক্লাস'],
            ['fa-language', 'বাংলা'],
        ]))]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(array_values(array_filter([
            $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
            ['label' => $course->title, 'en' => $subjectEn, 'url' => route('course.classes', $course->slug)],
            ['label' => 'ক্লাস ' . $bn($currentNo), 'en' => 'Class ' . $currentNo],
        ]))),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($current->title),'badge' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('ক্লাস ' . $bn($currentNo)),'badge-en' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Class ' . $currentNo),'text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($fullName . ($currentModule ? ' | ' . $currentModule->title : '')),'facts' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(array_values(array_filter([
            $current->duration ? ['fa-clock', $current->duration] : null,
            $currentModule ? ['fa-layer-group', $currentModule->title] : null,
            ['fa-circle-play', 'মোট ' . $bn($lessons->count()) . 'টি ক্লাস'],
            ['fa-language', 'বাংলা'],
        ])))]); ?>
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
<?php else: ?>
    <?php if (isset($component)) { $__componentOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3a79d5f227c53b888e2a63bc6fcbc3a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gos.page-hero','data' => ['crumbs' => array_values(array_filter([
            $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
            ['label' => $course->title, 'en' => $subjectEn, 'url' => route('course.classes', $course->slug)],
            ['label' => 'কোর্সের বিস্তারিত', 'en' => 'Course details'],
        ])),'title' => $course->title,'titleEn' => $subjectEn,'badge' => $class->name ?? null,'badgeEn' => $classEn,'text' => $course->subtitle,'facts' => array_values(array_filter([
            ['fa-circle-play', $bn($lessons->count()) . 'টি ক্লাস'],
            $modules->count() ? ['fa-layer-group', $bn($modules->count()) . 'টি অধ্যায়'] : null,
            $course->duration ? ['fa-clock', $course->duration] : null,
            ['fa-language', 'বাংলা'],
        ]))]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gos.page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['crumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(array_values(array_filter([
            $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
            ['label' => $course->title, 'en' => $subjectEn, 'url' => route('course.classes', $course->slug)],
            ['label' => 'কোর্সের বিস্তারিত', 'en' => 'Course details'],
        ]))),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($course->title),'title-en' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($subjectEn),'badge' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($class->name ?? null),'badge-en' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($classEn),'text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($course->subtitle),'facts' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(array_values(array_filter([
            ['fa-circle-play', $bn($lessons->count()) . 'টি ক্লাস'],
            $modules->count() ? ['fa-layer-group', $bn($modules->count()) . 'টি অধ্যায়'] : null,
            $course->duration ? ['fa-clock', $course->duration] : null,
            ['fa-language', 'বাংলা'],
        ])))]); ?>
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
<?php endif; ?>

<div class="container">
    <div class="course-layout">

        
        <aside class="course-buy" id="subject-enroll">
            <div class="course-buy__card">
                <div class="course-buy__cover subject-card--<?php echo e($color); ?>">
                    <?php if($cover): ?>
                        <img src="<?php echo e($cover); ?>" alt="<?php echo e($course->thumbnail_alt ?: $course->title); ?>">
                    <?php else: ?>
                        <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                    <?php endif; ?>
                </div>
                <div class="course-buy__body">
                    <?php if($enrolled): ?>
                        <p class="course-buy__status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <span data-i18n="enrolledText">তুমি এই কোর্সে ভর্তি আছ। ক্লাসের ভিডিও তোমার ড্যাশবোর্ডে দেখতে পাবে।</span></p>
                        <a class="gos-button course-buy__main" href="<?php echo e(route('customer.learn', $course->slug)); ?>">
                            <i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchInDashboard">ড্যাশবোর্ডে ক্লাস দেখো</span>
                        </a>
                    <?php elseif($free): ?>
                        <p class="course-buy__price"><strong data-i18n="free">ফ্রি</strong></p>
                        <?php if($lessons->isNotEmpty()): ?>
                            <a class="gos-button course-buy__main" href="<?php echo e(route('course.class', [$course->slug, $lessons->first()->id])); ?>">
                                <i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchFree">ফ্রি ক্লাস দেখুন</span>
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php if($course->price > 0): ?>
                            <p class="course-buy__price">
                                <strong><?php echo e($money($course->price)); ?></strong>
                                <?php if($course->old_price > $course->price): ?>
                                    <del><?php echo e($money($course->old_price)); ?></del>
                                    <span class="course-buy__off"><?php echo e($bn($course->discountPercent())); ?>% ছাড়</span>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                        <button class="gos-button course-buy__main" type="button" data-buy-now='<?php echo json_encode($cartData, 15, 512) ?>'>
                            <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span data-i18n="enrollNow">এখনই ভর্তি হোন</span>
                        </button>
                        <button class="gos-button gos-button--outline course-buy__main" type="button" data-add-to-cart='<?php echo json_encode($cartData, 15, 512) ?>' data-cart-bn>
                            <i class="fa-solid fa-cart-plus" aria-hidden="true"></i><span>কার্টে যোগ করুন</span>
                        </button>
                    <?php endif; ?>

                    <h2 class="course-buy__title" data-i18n="includesTitle">এই কোর্সে যা থাকছে</h2>
                    <ul class="course-buy__list">
                        <?php $__currentLoopData = $includes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><i class="fa-solid <?php echo e($icon); ?>" aria-hidden="true"></i><span><?php echo e($text); ?></span></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php if($site['phone']): ?>
                    <a class="course-buy__help" href="tel:<?php echo e($tel); ?>">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span><span data-i18n="helpText">কোর্স সম্পর্কে জানতে কল করুন</span> <strong><?php echo e($site['phone']); ?></strong></span>
                    </a>
                <?php endif; ?>
            </div>
        </aside>

        
        <div class="course-main">
            <?php if($current): ?>
                
                <section class="class-focus" aria-labelledby="class-focus-title">
                    <span class="class-focus__cover subject-card--<?php echo e($color); ?>">
                        <?php if($cover): ?><img src="<?php echo e($cover); ?>" alt="" width="480" height="620"><?php else: ?><i class="fa-solid fa-book-open" aria-hidden="true"></i><?php endif; ?>
                        <span class="class-focus__icon" aria-hidden="true"><i class="fa-solid <?php echo e($locked ? 'fa-lock' : 'fa-play'); ?>"></i></span>
                    </span>
                    <div class="class-focus__body">
                        <p class="class-focus__tags">
                            <span class="class-focus__no" data-i18n="lessonNo" data-i18n-en="Class <?php echo e($currentNo); ?>">ক্লাস <?php echo e($bn($currentNo)); ?></span>
                            <?php if($currentModule): ?><span><?php echo e($currentModule->title); ?></span><?php endif; ?>
                            <?php if($current->duration): ?><span><i class="fa-regular fa-clock" aria-hidden="true"></i> <?php echo e($current->duration); ?></span><?php endif; ?>
                        </p>
                        <h2 class="class-focus__title" id="class-focus-title"><?php echo e($current->title); ?></h2>
                        <?php if($enrolled): ?>
                            <p class="class-focus__text" data-i18n="enrolledText">তুমি এই কোর্সে ভর্তি আছ। ক্লাসের ভিডিও তোমার ড্যাশবোর্ডে দেখতে পাবে।</p>
                            <a class="gos-button" href="<?php echo e(route('customer.learn', $course->slug)); ?>?class=<?php echo e($current->id); ?>">
                                <i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchThisClass">এই ক্লাস দেখো</span>
                            </a>
                        <?php elseif($free): ?>
                            <p class="class-focus__text" data-i18n="freeText">এটি একটি ফ্রি কোর্স।</p>
                        <?php else: ?>
                            <p class="class-focus__text" data-i18n="lockedText">এই ক্লাসটি দেখতে কোর্সে ভর্তি হও</p>
                            <button class="gos-button" type="button" data-buy-now='<?php echo json_encode($cartData, 15, 512) ?>'>
                                <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span data-i18n="enrollNow">এখনই ভর্তি হোন</span>
                            </button>
                        <?php endif; ?>
                    </div>
                    <nav class="class-focus__nav" aria-label="Classes">
                        <?php if($previous): ?>
                            <a class="gos-button gos-button--outline" href="<?php echo e($classLink($previous)); ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span data-i18n="prevClass">আগের ক্লাস</span></a>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>
                        <a class="class-focus__all" href="<?php echo e(route('course.classes', $course->slug)); ?>"><i class="fa-solid fa-table-cells-large" aria-hidden="true"></i> <span data-i18n="allClassesShort">সব ক্লাস</span></a>
                        <?php if($next): ?>
                            <a class="gos-button gos-button--outline" href="<?php echo e($classLink($next)); ?>"><span data-i18n="nextClass">পরের ক্লাস</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>
                    </nav>
                </section>
            <?php endif; ?>

            <nav class="course-tabs" aria-label="Course sections" data-lenis-prevent>
                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$id, $label, $en]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="#<?php echo e($id); ?>" data-i18n="tab<?php echo e($id); ?>" data-i18n-en="<?php echo e($en); ?>"><?php echo e($label); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            
            <section class="course-block" id="teachers">
                <h2 class="course-block__title" data-i18n="teachersTitle">কোর্স ইন্সট্রাক্টর</h2>
                <div class="teacher-grid">
                    <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="teacher-card">
                            <span class="teacher-card__photo">
                                <?php if($t['photo']): ?><img src="<?php echo e($t['photo']); ?>" alt=""><?php else: ?><?php echo e($t['initials']); ?><?php endif; ?>
                            </span>
                            <span>
                                <strong class="teacher-card__name"><?php echo e($t['name']); ?></strong>
                                <span class="teacher-card__title"><?php echo e($t['title']); ?></span>
                                <span class="teacher-card__subject"><?php echo e($fullName); ?></span>
                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>

            
            <?php if($routine->isNotEmpty()): ?>
                <section class="course-block" id="routine">
                    <h2 class="course-block__title" data-i18n="routineTitle">ক্লাস রুটিন</h2>
                    <div class="routine-table">
                        <table>
                            <thead>
                                <tr><th data-i18n="thDay">দিন ও তারিখ</th><th data-i18n="thTime">সময়</th><th data-i18n="thClass">ক্লাস</th></tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $routine; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr <?php if($i >= $visibleRows): ?> hidden data-more-item="routine" <?php endif; ?>>
                                        <td><strong><?php echo e($row['day']); ?></strong><small><?php echo e($row['date']); ?></small></td>
                                        <td><?php echo e($row['time']); ?></td>
                                        <td><span class="routine-table__no">ক্লাস <?php echo e($bn($i + 1)); ?></span> <?php echo e($row['lesson']->title); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if($routine->count() > $visibleRows): ?>
                        <button class="course-block__more" type="button" data-show-more="routine">
                            <span data-i18n="showMore">আরও দেখুন</span> <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            
            <section class="course-block" id="materials">
                <h2 class="course-block__title" data-i18n="materialsTitle">কোর্স ম্যাটেরিয়াল</h2>
                <ul class="material-list">
                    <?php $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $tint, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <span class="material-list__icon" style="--tint: <?php echo e($tint); ?>"><i class="fa-solid <?php echo e($icon); ?>" aria-hidden="true"></i></span>
                            <span><?php echo e($text); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </section>

            
            <section class="course-block" id="curriculum">
                <h2 class="course-block__title" data-i18n="curriculumTitle">কোর্সের বিষয়বস্তু</h2>
                <?php if($modules->isEmpty()): ?>
                    <p class="class-section__empty" data-i18n="noLessons">এই বিষয়ের ক্লাস শীঘ্রই যুক্ত করা হবে।</p>
                <?php else: ?>
                    <div class="accordion course-accordion" id="curriculumAccordion">
                        <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mi => $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <?php $isOpen = $module->id === $openModuleId; ?>
                                    <button class="accordion-button <?php echo e($isOpen ? '' : 'collapsed'); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#chapter-<?php echo e($module->id); ?>" aria-expanded="<?php echo e($isOpen ? 'true' : 'false'); ?>">
                                        <span><?php echo e($module->title); ?></span>
                                        <small><?php echo e($bn($module->lessons->count())); ?>টি ক্লাস</small>
                                    </button>
                                </h3>
                                <div id="chapter-<?php echo e($module->id); ?>" class="accordion-collapse collapse <?php echo e($isOpen ? 'show' : ''); ?>">
                                    <ol class="course-accordion__lessons">
                                        <?php $__currentLoopData = $module->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $number++; ?>
                                            <?php $isCurrent = $current && $lesson->id === $current->id; ?>
                                            <li <?php if($isCurrent): ?> class="is-current" <?php endif; ?>>
                                                <a href="<?php echo e($classLink($lesson)); ?>" <?php if($isCurrent): ?> aria-current="page" <?php endif; ?>>
                                                    <i class="fa-solid <?php echo e($isCurrent ? 'fa-circle-dot' : ($locked ? 'fa-lock' : 'fa-circle-play')); ?>" aria-hidden="true"></i>
                                                    <span class="course-accordion__no">ক্লাস <?php echo e($bn($number)); ?></span>
                                                    <span class="course-accordion__name"><?php echo e($lesson->title); ?></span>
                                                    <?php if($lesson->duration): ?><span class="course-accordion__time"><?php echo e($lesson->duration); ?></span><?php endif; ?>
                                                </a>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ol>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </section>

            
            <section class="course-block" id="learn">
                <h2 class="course-block__title" data-i18n="learnTitle">কোর্সটি করে যা শিখবে</h2>
                <ul class="check-grid">
                    <?php $__currentLoopData = $learnPoints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span><?php echo e($point); ?></span></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </section>

            
            <section class="course-block" id="audience">
                <h2 class="course-block__title" data-i18n="audienceTitle">কোর্সটি কাদের জন্য</h2>
                <ul class="check-grid check-grid--single">
                    <?php $__currentLoopData = $requirements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span><?php echo e($item); ?></span></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </section>

            <?php if(trim(strip_tags((string) $course->description)) !== ''): ?>
                <section class="course-block" id="details">
                    <h2 class="course-block__title" data-i18n="detailsTitle">কোর্স সম্পর্কে বিস্তারিত</h2>
                    <div class="course-block__text"><?php echo clean_html($course->description); ?></div>
                </section>
            <?php endif; ?>

            
            <section class="course-block" id="certificate">
                <h2 class="course-block__title" data-i18n="certificateTitle">সার্টিফিকেট</h2>
                <div class="certificate-card">
                    <div class="certificate-card__text">
                        <p>কোর্সের সব ক্লাস ও মডেল টেস্ট শেষ করলে তুমি পাবে <?php echo e($site['name']); ?>-এর সার্টিফিকেট। এটি তোমার পরিশ্রম ও সাফল্যের স্বীকৃতি।</p>
                        <ul>
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i> তোমার নাম ও কোর্সের নামসহ</li>
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i> ডাউনলোড ও প্রিন্ট করার সুবিধা</li>
                        </ul>
                    </div>
                    <div class="certificate-card__art" aria-hidden="true">
                        <span class="certificate-card__seal"><i class="fa-solid fa-award"></i></span>
                        <span class="certificate-card__label">CERTIFICATE</span>
                        <span class="certificate-card__line"></span>
                        <span class="certificate-card__name"><?php echo e($fullName); ?></span>
                        <span class="certificate-card__line certificate-card__line--short"></span>
                    </div>
                </div>
            </section>

            
            <section class="course-block" id="faq">
                <h2 class="course-block__title" data-i18n="faqTitle">সচরাচর জিজ্ঞাসা</h2>
                <div class="accordion course-accordion course-accordion--faq" id="faqAccordion">
                    <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fi => [$q, $a]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button <?php echo e($fi ? 'collapsed' : ''); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo e($fi); ?>" aria-expanded="<?php echo e($fi ? 'false' : 'true'); ?>"><?php echo e($q); ?></button>
                            </h3>
                            <div id="faq-<?php echo e($fi); ?>" class="accordion-collapse collapse <?php echo e($fi ? '' : 'show'); ?>" data-bs-parent="#faqAccordion">
                                <div class="accordion-body"><?php echo e($a); ?></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        </div>
    </div>
</div>


<?php if($class && $related->isNotEmpty()): ?>
    <section class="class-section" aria-labelledby="related-title">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="related-title">
                    <span <?php if($classEn): ?> data-i18n="class" data-i18n-en="<?php echo e($classEn); ?>" <?php endif; ?>><?php echo e($class->name); ?></span>
                    <span>-</span>
                    <span data-i18n="otherSubjects">অন্যান্য বিষয়</span>
                </h2>
                <div class="class-section__controls">
                    <button class="class-section__arrow class-section__arrow--previous" type="button" aria-label="আগের বিষয়" data-i18n-label="previous">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="class-section__arrow class-section__arrow--next" type="button" aria-label="পরের বিষয়" data-i18n-label="next">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </header>
            <ul class="class-section__track" data-lazy-group>
                <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $otherEn = \App\Support\GosText::english($other->title); ?>
                    <li class="class-section__slide">
                        <a class="subject-card subject-card--<?php echo e(\App\Support\GosText::subjectColor($other->title, $i)); ?> <?php echo e($other->thumbnailUrl() ? 'is-skeleton' : ''); ?>" href="<?php echo e(route('course.classes', $other->slug)); ?>" title="<?php echo e($other->title); ?>">
                            <span class="subject-card__cover">
                                <?php if($other->thumbnailUrl()): ?>
                                    <img class="gos-lazy" data-src="<?php echo e($other->thumbnailUrl()); ?>" alt="<?php echo e($other->thumbnail_alt ?: ''); ?>" width="480" height="620" decoding="async"><noscript><img src="<?php echo e($other->thumbnailUrl()); ?>" alt=""></noscript>
                                <?php else: ?>
                                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                                <?php endif; ?>
                            </span>
                            <span class="subject-card__name" <?php if($otherEn): ?> data-i18n="subject" data-i18n-en="<?php echo e($otherEn); ?>" <?php endif; ?>><?php echo e($other->title); ?></span>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/subject.blade.php ENDPATH**/ ?>