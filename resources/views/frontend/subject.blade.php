@extends('frontend.layouts.app')

@php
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
    $boughtLessons = $boughtLessons ?? [];
    $hasLesson = fn ($lesson) => $enrolled || in_array($lesson->id, $boughtLessons, true);
    $classLink = fn ($lesson) => $hasLesson($lesson)
        ? route('customer.learn', $course->slug) . '?class=' . $lesson->id
        : route('course.class', [$course->slug, $lesson->id]);
    $isLocked  = fn ($lesson) => !($free || $hasLesson($lesson));

    // Instructor from Admin → Courses; Gazi Sharif when none is set
    // Instructor chosen for the course (Admin → Instructors; each line of the bio is one point),
    // otherwise Gazi Sharif, who teaches the courses
    $teachers = $course->instructor
        ? collect([[
            'name'     => $course->instructor->name,
            'title'    => $course->instructor->title,
            'points'   => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $course->instructor->bio)))),
            'photo'    => $course->instructor->photoUrl(),
            'initials' => $course->instructor->initials(),
        ]])
        : collect([[
            'name'     => 'Gazi Sharif',
            'title'    => 'BA (Hons) English, MA in ELT, MA in TESOL, B.Ed., M.Ed.',
            'points'   => ['NTRCA Passed & Recommended', 'Examiner - Dhaka Education Board', 'Master Trainer (English)'],
            'photo'    => asset('frontend/gos/images/message-avatar.webp'),
            'initials' => 'GS',
        ]]);

    $learnPoints = $course->learn_points ?: [
        $course->title . ' বিষয়ের প্রতিটি পাঠ সহজ ভাষায় ধাপে ধাপে বুঝবে',
        'পাঠ্যবইয়ের সব গুরুত্বপূর্ণ বিষয় ও প্রশ্নের ধরন জানবে',
        'নিয়মিত অনুশীলনের মাধ্যমে দুর্বলতা দূর করবে',
        'মডেল টেস্ট দিয়ে পরীক্ষার পূর্ণ প্রস্তুতি নেবে',
    ];
    $admission = str_ends_with((string) ($class->name ?? ''), ')');
    $requirements = $course->requirements ?: ($admission
        ? ['ভর্তি পরীক্ষায় অংশ নিতে আগ্রহী শিক্ষার্থী', 'যারা অল্প সময়ে গোছানো প্রস্তুতি নিতে চায়', 'মোবাইল, ট্যাবলেট বা কম্পিউটার ও ইন্টারনেট সংযোগ']
        : [($class ? $class->name . 'র' : 'এই শ্রেণির') . ' যেকোনো শিক্ষার্থী', 'যারা ঘরে বসে নিয়মিত পড়াশোনা করে ভালো ফলাফল করতে চায়', 'মোবাইল, ট্যাবলেট বা কম্পিউটার ও ইন্টারনেট সংযোগ']);

    // "এই কোর্সে যা যা থাকছে" and "কেন এই কোর্সটি করবেন?" (Admin → course → Course details page)
    $coursePoints = $course->includes_points ?: [];
    $whyParagraphs = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $course->why_text))));
    if (!$whyParagraphs) {
        $whyParagraphs = [
            'আমাদের মূল লক্ষ্য শুধু মুখস্থ করানো নয়; বরং শিক্ষার্থীদের প্রতিটি বিষয় বুঝিয়ে দেওয়া এবং সঠিক জায়গায় তার প্রয়োগ শেখানো।',
            'আমরা বিশ্বাস করি, সঠিক নিয়ম জানা, নিয়মের প্রয়োগ বোঝা এবং পর্যাপ্ত অনুশীলনই ভালো ফলাফলের অন্যতম চাবিকাঠি।',
        ];
    }

    $includes = array_values(array_filter([
        ['fa-circle-play', $bn($lessons->count()) . 'টি রেকর্ডেড ভিডিও ক্লাস'],
        $course->duration ? ['fa-clock', 'মোট ' . $course->duration . ' ক্লাস'] : null,
        ['fa-file-pdf', 'লেকচার শিট (PDF)'],
        ['fa-mobile-screen', 'মোবাইল ও কম্পিউটারে দেখার সুবিধা'],
        ['fa-infinity', 'কোর্স শেষেও ক্লাস দেখার সুযোগ'],
        ['fa-calendar-check', 'কোর্সের মেয়াদ আজীবন'],
        ['fa-brands fa-facebook', 'ফেসবুক সাপোর্ট গ্রুপ'],
    ]));

    $faqs = [
        ['কোর্সে কীভাবে ভর্তি হব?', '"কোর্সটি কিনুন" বাটনে ক্লিক করে নাম, মোবাইল নম্বর ও ইমেইল দিয়ে চেকআউট করো। এরপর বিকাশ, নগদ বা ব্যাংকের মাধ্যমে পেমেন্ট করে ট্রানজেকশন আইডি জমা দাও।'],
        ['পেমেন্টের পর ক্লাস কোথায় দেখব?', 'আমাদের টিম পেমেন্ট যাচাই করার পর তোমার অ্যাকাউন্টে কোর্সটি চালু হবে। তখন লগইন করে "আমার কোর্স" ড্যাশবোর্ড থেকে সব ক্লাসের ভিডিও দেখতে পারবে।'],
        ['ক্লাসগুলো কি লাইভ নাকি রেকর্ডেড?', 'ক্লাসগুলো রেকর্ড করা ভিডিও। রুটিন অনুযায়ী নতুন ক্লাস যুক্ত হয়, আর তুমি নিজের সুবিধামতো সময়ে যতবার খুশি দেখতে পারবে।'],
        ['মোবাইল দিয়ে কি ক্লাস করা যাবে?', 'হ্যাঁ, মোবাইল, ট্যাবলেট বা কম্পিউটার, যেকোনো ডিভাইস থেকে ইন্টারনেট সংযোগ থাকলেই ক্লাস করা যাবে।'],
        ['কোনো সমস্যা হলে কার সাথে যোগাযোগ করব?', 'যেকোনো প্রশ্ন বা সমস্যায় ' . ($site['phone'] ?: 'আমাদের হেল্পলাইন') . ' নম্বরে কল করো অথবা আমাদের ফেসবুক পেজে মেসেজ দাও।'],
    ];

    $tabs = array_values(array_filter([
        ['teachers', 'ইন্সট্রাক্টর', 'Instructor'],
        ['curriculum', 'কোর্সের সাজানো', 'Course outline'],
        ['learn', 'যা শিখবে', 'What you will learn'],
        $coursePoints ? ['includes', 'যা যা থাকছে', 'What is included'] : null,
        ['audience', 'কাদের জন্য', 'Who is it for'],
        ['why', 'কেন এই কোর্স', 'Why this course'],
        ['faq', 'সচরাচর জিজ্ঞাসা', 'FAQ'],
    ]));
    $number = 0;

    // Class detail page: one class in focus (null on the plain course details page)
    $current   = $current ?? null;
    $currentNo = $current ? $index + 1 : null;
    $currentModule = $current ? $modules->firstWhere('id', $current->module_id) : null;
    $openModuleId  = $currentModule->id ?? ($modules->first()->id ?? null);

    // This class sold on its own (price set in Admin → Courses → curriculum)
    $lessonBought = $current && !$enrolled && in_array($current->id, $boughtLessons, true);
    $lessonSale   = $current && !$enrolled && !$lessonBought && $current->isForSale($course);
    $buyCover     = $current ? $current->imageUrl($course) : $cover;
@endphp

@section('title', ($current ? 'ক্লাস ' . $bn($currentNo) . ': ' . $current->title . ' | ' : '') . $course->title . ($class ? ' | ' . $class->name : '') . ' | ' . $site['name'])
@section('meta_description', $course->meta_description ?: ($course->subtitle ?: $fullName))
@section('html_lang', 'bn')
@section('body_class', 'gos-home')

@section('content')

{{-- Page hero (same on every page) --}}
@if($current)
    <x-gos.page-hero
        :crumbs="array_values(array_filter([
            $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
            ['label' => $course->title, 'en' => $subjectEn, 'url' => route('course.classes', $course->slug)],
            ['label' => 'ক্লাস ' . $bn($currentNo), 'en' => 'Class ' . $currentNo],
        ]))"
        :title="$current->title"
        :text="$fullName . ($currentModule ? ' | ' . $currentModule->title : '')" />
@else
    <x-gos.page-hero
        :crumbs="array_values(array_filter([
            $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
            ['label' => $course->title, 'en' => $subjectEn, 'url' => route('course.classes', $course->slug)],
            ['label' => 'কোর্সের বিস্তারিত', 'en' => 'Course details'],
        ]))"
        :title="$course->title" :title-en="$subjectEn"
        :badge="$class->name ?? null" :badge-en="$classEn"
        :text="$course->subtitle" />
@endif

<div class="container">
    <div class="course-layout">

        {{-- Buy card: on the right on desktop, under the banner on mobile --}}
        <aside class="course-buy" id="subject-enroll">
            <div class="course-buy__card">
                <div class="course-buy__cover subject-card--{{ $color }}">
                    @if($buyCover)
                        <img src="{{ $buyCover }}" alt="{{ $current ? $current->title : ($course->thumbnail_alt ?: $course->title) }}">
                    @else
                        <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                    @endif
                </div>
                <div class="course-buy__body">
                    @if($enrolled)
                        <p class="course-buy__status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <span data-i18n="enrolledText">তুমি এই কোর্সে ভর্তি আছ। ক্লাসের ভিডিও তোমার ড্যাশবোর্ডে দেখতে পাবে।</span></p>
                        <a class="gos-button course-buy__main" href="{{ route('customer.learn', $course->slug) }}">
                            <i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchInDashboard">ড্যাশবোর্ডে ক্লাস দেখো</span>
                        </a>
                    @elseif($lessonBought)
                        <p class="course-buy__status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <span>তুমি এই ক্লাসটি কিনেছ। ভিডিও তোমার ড্যাশবোর্ডে দেখতে পাবে।</span></p>
                        <a class="gos-button course-buy__main" href="{{ route('customer.learn', $course->slug) }}?class={{ $current->id }}">
                            <i class="fa-solid fa-play" aria-hidden="true"></i><span>ক্লাসটি দেখো</span>
                        </a>
                    @elseif($free)
                        <p class="course-buy__price"><strong data-i18n="free">ফ্রি</strong></p>
                        @if($lessons->isNotEmpty())
                            <a class="gos-button course-buy__main" href="{{ route('course.class', [$course->slug, $lessons->first()->id]) }}">
                                <i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchFree">ফ্রি ক্লাস দেখুন</span>
                            </a>
                        @endif
                    @else
                        @if($lessonSale)
                            {{-- This class alone --}}
                            @php $lessonCart = $current->cartData($course); @endphp
                            <p class="course-buy__label">শুধু এই ক্লাস</p>
                            <p class="course-buy__price">
                                <strong>{{ $money($current->price) }}</strong>
                                @if($current->old_price > $current->price)
                                    <del>{{ $money($current->old_price) }}</del>
                                    <span class="course-buy__off">{{ $bn($current->discountPercent()) }}% ছাড়</span>
                                @endif
                            </p>
                            <button class="gos-button course-buy__main" type="button" data-buy-now='@json($lessonCart)'>
                                <i class="fa-solid fa-circle-play" aria-hidden="true"></i><span>ক্লাসটি কিনুন</span>
                            </button>
                            <button class="gos-button gos-button--outline course-buy__main" type="button" data-add-to-cart='@json($lessonCart)' data-cart-bn>
                                <i class="fa-solid fa-cart-plus" aria-hidden="true"></i><span>কার্টে যোগ করুন</span>
                            </button>
                            <p class="course-buy__or"><span>অথবা পুরো কোর্স ({{ $bn($lessons->count()) }}টি ক্লাস)</span></p>
                        @endif
                        @if($course->price > 0)
                            <p class="course-buy__price">
                                <strong>{{ $money($course->price) }}</strong>
                                @if($course->old_price > $course->price)
                                    <del>{{ $money($course->old_price) }}</del>
                                    <span class="course-buy__off">{{ $bn($course->discountPercent()) }}% ছাড়</span>
                                @endif
                            </p>
                        @endif
                        @if($lessonSale)
                            <button class="gos-button gos-button--outline course-buy__main" type="button" data-buy-now='@json($cartData)'>
                                <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span>পুরো কোর্স কিনুন</span>
                            </button>
                        @else
                            <button class="gos-button course-buy__main" type="button" data-buy-now='@json($cartData)'>
                                <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span data-i18n="enrollNow" data-i18n-en="Buy this course">কোর্সটি কিনুন</span>
                            </button>
                            <button class="gos-button gos-button--outline course-buy__main" type="button" data-add-to-cart='@json($cartData)' data-cart-bn>
                                <i class="fa-solid fa-cart-plus" aria-hidden="true"></i><span>কার্টে যোগ করুন</span>
                            </button>
                        @endif
                    @endif

                    <h2 class="course-buy__title" data-i18n="includesTitle">এই কোর্সে যা থাকছে</h2>
                    <ul class="course-buy__list">
                        @foreach($includes as [$icon, $text])
                            <li><i class="{{ str_starts_with($icon, 'fa-brands') ? $icon : 'fa-solid ' . $icon }}" aria-hidden="true"></i><span>{{ $text }}</span></li>
                        @endforeach
                    </ul>
                </div>
                @if($site['phone'])
                    <a class="course-buy__help" href="tel:{{ $tel }}">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span><span data-i18n="helpText">কোর্স সম্পর্কে জানতে কল করুন</span> <strong>{{ $site['phone'] }}</strong></span>
                    </a>
                @endif
            </div>
        </aside>

        {{-- Main column --}}
        <div class="course-main">
            <nav class="course-tabs" aria-label="Course sections" data-lenis-prevent>
                @foreach($tabs as [$id, $label, $en])
                    <a href="#{{ $id }}" data-i18n="tab{{ $id }}" data-i18n-en="{{ $en }}">{{ $label }}</a>
                @endforeach
            </nav>

            {{-- Instructor --}}
            <section class="course-block" id="teachers">
                <h2 class="course-block__title" data-i18n="teachersTitle">কোর্স ইন্সট্রাক্টর</h2>
                <div class="teacher-grid {{ $teachers->count() === 1 ? 'teacher-grid--single' : '' }}">
                    @foreach($teachers as $t)
                        <div class="teacher-card">
                            <span class="teacher-card__photo">
                                @if($t['photo'])<img src="{{ $t['photo'] }}" alt="{{ $t['name'] }}" loading="lazy">@else{{ $t['initials'] }}@endif
                            </span>
                            <span>
                                <strong class="teacher-card__name">{{ $t['name'] }}</strong>
                                @if($t['title'])<span class="teacher-card__title">{{ $t['title'] }}</span>@endif
                                @if($t['points'])
                                    <ul class="teacher-card__points">
                                        @foreach($t['points'] as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Curriculum: chapters and classes (no videos on this page) --}}
            <section class="course-block" id="curriculum">
                <h2 class="course-block__title" data-i18n="curriculumTitle" data-i18n-en="How the course is arranged">কোর্সটি যেভাবে সাজানো হয়েছে</h2>
                @if($modules->isEmpty())
                    <p class="class-section__empty" data-i18n="noLessons">এই বিষয়ের ক্লাস শীঘ্রই যুক্ত করা হবে।</p>
                @else
                    <div class="accordion course-accordion" id="curriculumAccordion">
                        @foreach($modules as $mi => $module)
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    @php $isOpen = $module->id === $openModuleId; @endphp
                                    <button class="accordion-button {{ $isOpen ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#chapter-{{ $module->id }}" aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
                                        <span>{{ $module->title }}</span>
                                        <small>{{ $bn($module->lessons->count()) }}টি ক্লাস</small>
                                    </button>
                                </h3>
                                <div id="chapter-{{ $module->id }}" class="accordion-collapse collapse {{ $isOpen ? 'show' : '' }}">
                                    <ol class="course-accordion__lessons">
                                        @foreach($module->lessons as $lesson)
                                            @php $number++; @endphp
                                            @php $isCurrent = $current && $lesson->id === $current->id; @endphp
                                            <li @if($isCurrent) class="is-current" @endif>
                                                <a href="{{ $classLink($lesson) }}" @if($isCurrent) aria-current="page" @endif>
                                                    <i class="fa-solid {{ $isCurrent ? 'fa-circle-dot' : ($isLocked($lesson) ? 'fa-lock' : 'fa-circle-play') }}" aria-hidden="true"></i>
                                                    <span class="course-accordion__no">ক্লাস {{ $bn($number) }}</span>
                                                    <span class="course-accordion__name">{{ $lesson->title }}</span>
                                                    @if($lesson->duration)<span class="course-accordion__time">{{ $lesson->duration }}</span>@endif
                                                </a>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- What you will learn --}}
            <section class="course-block" id="learn">
                <h2 class="course-block__title" data-i18n="learnTitle">কোর্সটি করে যা শিখবে</h2>
                <ul class="check-grid">
                    @foreach($learnPoints as $point)
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>{{ $point }}</span></li>
                    @endforeach
                </ul>
            </section>

            {{-- What is included (only when written for this course) --}}
            @if($coursePoints)
                <section class="course-block" id="includes">
                    <h2 class="course-block__title" data-i18n="includesTitle" data-i18n-en="What this course includes">এই কোর্সে যা যা থাকছে</h2>
                    <ul class="check-grid check-grid--single">
                        @foreach($coursePoints as $item)
                            <li><i class="fa-solid fa-square-check" aria-hidden="true"></i><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- Who is it for --}}
            <section class="course-block" id="audience">
                <h2 class="course-block__title" data-i18n="audienceTitle" data-i18n-en="Who is this course for?">কাদের জন্য এই কোর্সটি?</h2>
                <ul class="check-grid check-grid--single">
                    @foreach($requirements as $item)
                        <li><i class="fa-solid fa-user-graduate" aria-hidden="true"></i><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </section>

            {{-- Why this course --}}
            <section class="course-block" id="why">
                <h2 class="course-block__title" data-i18n="whyTitle" data-i18n-en="Why take this course at Gazi Online School?">কেন Gazi Online School-এর এই কোর্সটি করবেন?</h2>
                <div class="course-why">
                    <i class="fa-solid fa-star course-why__icon" aria-hidden="true"></i>
                    <div class="course-block__text">
                        @foreach($whyParagraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </section>

            @if(trim(strip_tags((string) $course->description)) !== '')
                <section class="course-block" id="details">
                    <h2 class="course-block__title" data-i18n="detailsTitle">কোর্স সম্পর্কে বিস্তারিত</h2>
                    <div class="course-block__text">{!! clean_html($course->description) !!}</div>
                </section>
            @endif

            {{-- FAQ --}}
            <section class="course-block" id="faq">
                <h2 class="course-block__title" data-i18n="faqTitle">সচরাচর জিজ্ঞাসা</h2>
                <div class="accordion course-accordion course-accordion--faq" id="faqAccordion">
                    @foreach($faqs as $fi => [$q, $a])
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $fi ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{ $fi }}" aria-expanded="{{ $fi ? 'false' : 'true' }}">{{ $q }}</button>
                            </h3>
                            <div id="faq-{{ $fi }}" class="accordion-collapse collapse {{ $fi ? '' : 'show' }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">{{ $a }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</div>

{{-- Other subjects of the same class: same slider as the home page --}}
@if($class && $related->isNotEmpty())
    <section class="class-section" aria-labelledby="related-title">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="related-title">
                    <span @if($classEn) data-i18n="class" data-i18n-en="{{ $classEn }}" @endif>{{ $class->name }}</span>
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
                @foreach($related as $i => $other)
                    @php $otherEn = \App\Support\GosText::english($other->title); @endphp
                    <li class="class-section__slide">
                        <a class="subject-card subject-card--{{ \App\Support\GosText::subjectColor($other->title, $i) }} {{ $other->thumbnailUrl() ? 'is-skeleton' : '' }}" href="{{ route('course.classes', $other->slug) }}" title="{{ $other->title }}">
                            <span class="subject-card__cover {{ $other->coverIsFull() ? 'subject-card__cover--full' : '' }}">
                                @if($other->thumbnailUrl())
                                    <img class="gos-lazy" data-src="{{ $other->thumbnailUrl() }}" alt="{{ $other->thumbnail_alt ?: '' }}" width="480" height="620" decoding="async"><noscript><img src="{{ $other->thumbnailUrl() }}" alt=""></noscript>
                                @else
                                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                                @endif
                            </span>
                            <span class="subject-card__name" @if($otherEn) data-i18n="subject" data-i18n-en="{{ $otherEn }}" @endif>{{ $other->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif

@endsection
