@extends('frontend.layouts.app')

@php $site = \App\Support\Storefront::site(); @endphp

@section('title', $site['name'] . ' | Online Educational Platform')
@section('html_lang', 'bn')
@section('body_class', 'gos-home')

@section('content')

{{-- Hero: text and photo (Admin → Website → Home Hero) --}}
@php($hero = \App\Support\Storefront::hero())
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-section__text">
                    <h1 class="hero-section__title" data-i18n="heroTitle" data-i18n-en="{{ $hero['title_en'] }}">{{ $hero['title'] }}</h1>
                    <p class="hero-section__body" data-i18n="heroText" data-i18n-en="{{ $hero['text_en'] }}">{{ $hero['text'] }}</p>
                    @if($hero['show_button'])
                        <a class="hero-section__button" href="{{ $hero['button_link'] ?: ($classes->isNotEmpty() ? '#class-' . $classes->first()->slug : route('courses.index')) }}">
                            <span data-i18n="heroButton" data-i18n-en="{{ $hero['button_en'] }}">{{ $hero['button'] }}</span>
                            <i class="fa-solid {{ $hero['button_link'] ? 'fa-arrow-right' : 'fa-arrow-down' }}" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-lg-5 align-self-end">
                <figure class="hero-section__photo hero-section__photo--group">
                    <img src="{{ asset($hero['image']) }}" width="1536" height="1024" alt="{{ $site['name'] }}-এর শিক্ষার্থীরা" fetchpriority="high">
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
                <h2 class="student-message__greeting" data-i18n="messageGreeting">প্রিয় শিক্ষার্থী,</h2>
                <p class="student-message__text student-message__text--lead"><span data-i18n="messageIntro">শিক্ষাজীবনের প্রতিটি ধাপে ভালো ফলাফল অর্জন এবং প্রতিযোগিতামূলক পরীক্ষায় সফল হওয়ার জন্য প্রয়োজন সঠিক দিকনির্দেশনা, মানসম্মত শিক্ষা ও কার্যকর প্রস্তুতি। তুমি কি ষষ্ঠ থেকে দশম শ্রেণি, SSC, HSC কিংবা Degree (Pass/Honours)-এর শিক্ষার্থী? অথবা তোমার লক্ষ্য কি ক্যাডেট কলেজে ভর্তি, দেশের সেরা শিক্ষাপ্রতিষ্ঠানে ভর্তি কিংবা একটি সম্মানজনক চাকরি অর্জন? তোমার লক্ষ্য যেটিই হোক, প্রস্তুতির সঠিক সঙ্গী হতে পারে Gazi Online School.</span> <span data-i18n="messageMission">আমাদের লক্ষ্য শুধু পাঠদান নয়; বরং শিক্ষার্থীদের মেধা, দক্ষতা ও আত্মবিশ্বাস বৃদ্ধি করে কাঙ্ক্ষিত সাফল্য অর্জনে সহযোগিতা করা।</span> <span data-i18n="messageReminder">মনে রাখবে, সঠিক প্রস্তুতি ও পরিশ্রমই সাফল্যের অন্যতম চাবিকাঠি।</span></p>

                <div class="student-message__signature">
                    <img class="student-message__avatar" src="{{ asset('frontend/gos/images/message-avatar.webp') }}" alt="গাজী শরীফ" width="64" height="64" loading="lazy">
                    <span>
                        <span class="student-message__wishes" data-i18n="messageWishes">শুভ কামনায়-</span>
                        <span class="student-message__name" data-i18n="messageName">গাজী শরীফ</span>
                    </span>
                </div>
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
