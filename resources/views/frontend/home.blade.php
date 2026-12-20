@extends('frontend.layouts.app')

@php $site = \App\Support\Storefront::site(); @endphp

@section('title', $site['name'] . ' | Online Educational Platform')
@section('html_lang', 'bn')
@section('body_class', 'gos-home')

@section('content')

{{-- Hero: text and photo --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-section__text">
                    <h1 class="hero-section__title">Welcome to Gazi Online School</h1>
                    <p class="hero-section__body" data-i18n="heroText">VI, VII, VIII, IX, X, SSC, HSC, Degree (Pass/Hons), ক্যাডেট কলেজ ভর্তি, দেশসেরা শিক্ষা প্রতিষ্ঠানে ভর্তি, মেডিকেল ভর্তি, BCS, শিক্ষক নিবন্ধন (NTRCA), প্রাথমিক শিক্ষক নিয়োগ এবং ব্যাংক নিয়োগ পরীক্ষাসহ সকল প্রকার প্রতিযোগিতামূলক পরীক্ষায় ভালো ফলাফল অর্জন করে সাফল্যের পথে এক ধাপ এগিয়ে যেতে আজই যুক্ত হোন Gazi Online School-&NoBreak;এর সঙ্গে।</p>
                    <a class="hero-section__button" href="{{ $classes->isNotEmpty() ? '#class-' . $classes->first()->slug : route('courses.index') }}">
                        <span data-i18n="heroButton">আমাদের কোর্সগুলো ঘুরে দেখুন</span>
                        <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-5 align-self-end">
                <figure class="hero-section__photo">
                    <img src="{{ asset('frontend/gos/images/hero-photo-cutout.webp') }}" width="434" height="337" alt="{{ $site['name'] }}" fetchpriority="high">
                </figure>
            </div>
        </div>
    </div>
</section>

{{-- Message to students --}}
<section class="student-message">
    <div class="container">
        <div class="student-message__panel">
            <span class="student-message__glow" aria-hidden="true"></span>
            <span class="student-message__dots" aria-hidden="true"></span>

            <div class="student-message__letter">
                <span class="student-message__eyebrow"><i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i><span data-i18n="messageEyebrow">শিক্ষার্থীদের প্রতি বার্তা</span></span>
                <h2 class="student-message__greeting" data-i18n="messageGreeting">প্রিয় শিক্ষার্থী,</h2>
                <p class="student-message__text student-message__text--lead" data-i18n="messageIntro">শিক্ষাজীবনের প্রতিটি ধাপে ভালো ফলাফল অর্জন এবং প্রতিযোগিতামূলক পরীক্ষায় সফল হওয়ার জন্য প্রয়োজন সঠিক দিকনির্দেশনা, মানসম্মত শিক্ষা ও কার্যকর প্রস্তুতি। তুমি কি ষষ্ঠ থেকে দশম শ্রেণি, SSC, HSC কিংবা Degree (Pass/Honours)-এর শিক্ষার্থী? অথবা তোমার লক্ষ্য কি ক্যাডেট কলেজে ভর্তি, দেশের সেরা শিক্ষাপ্রতিষ্ঠানে ভর্তি কিংবা একটি সম্মানজনক চাকরি অর্জন? তোমার লক্ষ্য যেটিই হোক, প্রস্তুতির সঠিক সঙ্গী হতে পারে Gazi Online School।</p>

                <p class="student-message__label" data-i18n="messageCoursesLead">আমাদের অনলাইন কোর্সের মাধ্যমে তুমি প্রস্তুতি নিতে পারবে—</p>
                <ul class="student-message__chips">
                    @foreach([
                        ['fa-school', 'ষষ্ঠ – দশম শ্রেণি', 'Class 6 – 10'],
                        ['fa-graduation-cap', 'SSC ও HSC', 'SSC & HSC'],
                        ['fa-building-columns', 'Degree (Pass/Honours)', 'Degree (Pass/Honours)'],
                        ['fa-medal', 'ক্যাডেট কলেজ ভর্তি', 'Cadet college admission'],
                        ['fa-stethoscope', 'মেডিকেল কলেজ ভর্তি', 'Medical admission'],
                        ['fa-award', 'স্বনামধন্য প্রতিষ্ঠানে ভর্তি', 'Top school admission'],
                        ['fa-briefcase', 'BCS', 'BCS'],
                        ['fa-chalkboard-user', 'শিক্ষক নিবন্ধন (NTRCA)', 'Teacher registration (NTRCA)'],
                        ['fa-person-chalkboard', 'প্রাথমিক শিক্ষক নিয়োগ', 'Primary teacher recruitment'],
                        ['fa-landmark', 'ব্যাংক নিয়োগ', 'Bank recruitment'],
                        ['fa-file-signature', 'সরকারি ও বেসরকারি চাকরি', 'Government & private jobs'],
                    ] as [$icon, $label, $en])
                        <li><i class="fa-solid {{ $icon }}" aria-hidden="true"></i><span data-i18n="messageChip" data-i18n-en="{{ $en }}">{{ $label }}</span></li>
                    @endforeach
                </ul>

                <p class="student-message__text" data-i18n="messageMission">আমাদের লক্ষ্য শুধু পাঠদান নয়; বরং শিক্ষার্থীদের মেধা, দক্ষতা ও আত্মবিশ্বাস বৃদ্ধি করে কাঙ্ক্ষিত সাফল্য অর্জনে সহযোগিতা করা।</p>
                <p class="student-message__text student-message__text--closing" data-i18n="messageClosing">তোমার কাঙ্ক্ষিত ভালো ফলাফল ও উজ্জ্বল ভবিষ্যৎ গড়ার প্রত্যয়ে Gazi Online School-এর সঙ্গে থাক।</p>
            </div>

            <div class="student-message__closing">
                <figure class="student-message__quote">
                    <i class="fa-solid fa-quote-left student-message__quote-icon" aria-hidden="true"></i>
                    <blockquote class="student-message__reminder" data-i18n="messageReminder">মনে রাখবে, সঠিক প্রস্তুতি ও পরিশ্রমই সাফল্যের অন্যতম চাবিকাঠি।</blockquote>
                    <figcaption class="student-message__signature">
                        <img class="student-message__avatar" src="{{ asset('frontend/gos/images/hero-photo-cutout.webp') }}" alt="" width="64" height="64" loading="lazy">
                        <span>
                            <span class="student-message__wishes" data-i18n="messageWishes">শুভ কামনায়-</span>
                            <span class="student-message__name" data-i18n="messageName">গাজী শরীফ</span>
                        </span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

{{-- One row per class (Admin → Course Categories), one card per course --}}
@forelse($classes as $class)
    <section class="class-section" id="class-{{ $class->slug }}" aria-labelledby="class-{{ $class->slug }}-title">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="class-{{ $class->slug }}-title" @if(\App\Support\GosText::english($class->name)) data-i18n="class" data-i18n-en="{{ \App\Support\GosText::english($class->name) }}" @endif>{{ $class->name }}</h2>
                <div class="class-section__controls">
                    <a class="class-section__see-all" href="{{ route('courses.category', $class->slug) }}" data-i18n="seeAll">সব দেখুন</a>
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
                @foreach($class->courses as $i => $course)
                    <li class="class-section__slide">
                        <a class="subject-card subject-card--{{ \App\Support\GosText::subjectColor($course->title, $i) }} {{ $course->thumbnailUrl() ? 'is-skeleton' : '' }}" href="{{ route('course.classes', $course->slug) }}" title="{{ $course->title }}">
                            <span class="subject-card__cover">
                                @if($course->thumbnailUrl())
                                    <img class="gos-lazy" data-src="{{ $course->thumbnailUrl() }}" alt="{{ $course->thumbnail_alt ?: '' }}" width="480" height="620" decoding="async"><noscript><img src="{{ $course->thumbnailUrl() }}" alt=""></noscript>
                                @else
                                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                                @endif
                            </span>
                            <span class="subject-card__name" @if(\App\Support\GosText::english($course->title)) data-i18n="subject" data-i18n-en="{{ \App\Support\GosText::english($course->title) }}" @endif>{{ $course->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@empty
    <section class="class-section">
        <div class="container">
            <p class="class-section__empty" data-i18n="noCourses">শীঘ্রই কোর্স যুক্ত করা হবে।</p>
        </div>
    </section>
@endforelse

@endsection
