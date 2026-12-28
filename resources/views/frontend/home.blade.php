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
                    {{-- Each line of the text is a paragraph; line N of the English text is its English --}}
                    @php($heroParagraphs = preg_split('/\R+/u', trim($hero['text'])))
                    @php($heroParagraphsEn = preg_split('/\R+/u', trim($hero['text_en'])))
                    @foreach($heroParagraphs as $i => $paragraph)
                        <p class="hero-section__body {{ $loop->last ? '' : 'hero-section__body--more' }}" data-i18n="heroText" data-i18n-en="{{ $heroParagraphsEn[$i] ?? $paragraph }}">{{ $paragraph }}</p>
                    @endforeach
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
                <p class="student-message__text student-message__text--lead" data-i18n="messageIntro" data-i18n-en="From Class Six to Ten, SSC, HSC and Degree (Pass/Honours) to cadet college and university admission, medical admission, BCS, NTRCA, primary teacher recruitment and bank recruitment exams, Gazi Online School is a dependable study partner for every kind of competitive exam preparation.">ষষ্ঠ থেকে দশম শ্রেণি, SSC, HSC ও Degree (Pass/Honours) থেকে শুরু করে ক্যাডেট কলেজ ও বিশ্ববিদ্যালয় ভর্তি, মেডিকেল ভর্তি, BCS, NTRCA, প্রাথমিক শিক্ষক নিয়োগ এবং ব্যাংক নিয়োগ পরীক্ষাসহ বিভিন্ন প্রতিযোগিতামূলক পরীক্ষার প্রস্তুতির নির্ভরযোগ্য শিক্ষাসঙ্গী Gazi Online School।</p>
                <p class="student-message__text" data-i18n="messageMission" data-i18n-en="Build your own knowledge, skills and confidence through the right guidance, quality teaching and well-planned preparation. We are with you on the journey to your goal.">সঠিক দিকনির্দেশনা, মানসম্মত পাঠদান ও পরিকল্পিত প্রস্তুতির মাধ্যমে গড়ে তুলুন নিজের জ্ঞান, দক্ষতা ও আত্মবিশ্বাস। আপনার লক্ষ্যপূরণের যাত্রায় আমরা আছি আপনার পাশে।</p>

                <div class="student-message__signature">
                    <img class="student-message__avatar" src="{{ asset('frontend/gos/images/message-avatar.webp') }}" alt="গাজী শরীফ" width="64" height="64" loading="lazy">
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
