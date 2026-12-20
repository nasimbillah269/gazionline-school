@extends('frontend.layouts.app')

{{--
    Class list of one subject (opens from a book card on the home page).
    Every class is a card like the home page cards, chapter by chapter.
    A card opens the class detail page; the course details and enrolment are on route('course.details').
--}}
@php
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
@endphp

@section('title', $course->title . ' - সব ক্লাস' . ($class ? ' | ' . $class->name : '') . ' | ' . $site['name'])
@section('meta_description', ($class ? $class->name . ' ' : '') . $course->title . ' বিষয়ের ' . $bn($lessons->count()) . 'টি ভিডিও ক্লাস, অধ্যায় অনুযায়ী সাজানো।')
@section('html_lang', 'bn')
@section('body_class', 'gos-home')

@section('content')

<x-gos.page-hero
    :crumbs="array_values(array_filter([
        $class ? ['label' => $class->name, 'en' => $classEn, 'url' => route('index') . '#class-' . $class->slug] : null,
        ['label' => $course->title, 'en' => $subjectEn],
    ]))"
    :title="$course->title" :title-en="$subjectEn"
    :badge="$class->name ?? null" :badge-en="$classEn"
    :text="$course->subtitle"
    :facts="array_values(array_filter([
        ['fa-circle-play', $bn($lessons->count()) . 'টি ক্লাস'],
        $modules->count() ? ['fa-layer-group', $bn($modules->count()) . 'টি অধ্যায়'] : null,
        $course->duration ? ['fa-clock', $course->duration] : null,
    ]))">
    <div class="page-hero-gos__actions">
        @if($enrolled)
            <a class="gos-button" href="{{ route('customer.learn', $course->slug) }}">
                <i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchInDashboard">ড্যাশবোর্ডে ক্লাস দেখো</span>
            </a>
        @elseif(!$free)
            <button class="gos-button" type="button" data-buy-now='@json($cartData)'>
                <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span data-i18n="enrollNow">এখনই ভর্তি হোন</span>
                @if($course->price > 0)<span class="subject-list__price">{{ $money($course->price) }}</span>@endif
            </button>
        @endif
        <a class="gos-button gos-button--outline" href="{{ route('course.details', $course->slug) }}">
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i><span data-i18n="courseDetails">কোর্সের বিস্তারিত</span>
        </a>
    </div>
</x-gos.page-hero>

@if($locked && $lessons->isNotEmpty())
    <div class="container">
        <p class="subject-list__note">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <span data-i18n="lockedNote">ক্লাসের ভিডিও দেখতে কোর্সে ভর্তি হও। ভর্তির পর তোমার ড্যাশবোর্ড থেকে সব ক্লাস দেখতে পারবে।</span>
        </p>
    </div>
@endif

{{-- One row per chapter, one card per class --}}
@forelse($modules as $module)
    <section class="class-section class-section--lessons" aria-labelledby="chapter-{{ $module->id }}">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="chapter-{{ $module->id }}">{{ $module->title }}</h2>
                <span class="subject-list__count" data-i18n="classCount" data-i18n-en="{{ $module->lessons->count() }} {{ $module->lessons->count() === 1 ? 'class' : 'classes' }}">{{ $bn($module->lessons->count()) }}টি ক্লাস</span>
            </header>

            <ul class="lesson-grid" data-lazy-group>
                @foreach($module->lessons as $lesson)
                    @php $number++; @endphp
                    <li>
                        <a class="subject-card lesson-card subject-card--{{ $color }} {{ $locked ? 'lesson-card--locked' : '' }} {{ $cover ? 'is-skeleton' : '' }}" href="{{ $classLink($lesson) }}" title="ক্লাস {{ $bn($number) }}: {{ $lesson->title }}">
                            <span class="subject-card__cover">
                                <span class="lesson-card__number" data-i18n="lessonNo" data-i18n-en="Class {{ $number }}">ক্লাস {{ $bn($number) }}</span>
                                @if($cover)
                                    <img class="gos-lazy" data-src="{{ $cover }}" alt="" width="480" height="620" decoding="async"><noscript><img src="{{ $cover }}" alt=""></noscript>
                                @else
                                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                                @endif
                                <span class="lesson-card__icon" aria-hidden="true"><i class="fa-solid {{ $locked ? 'fa-lock' : 'fa-play' }}"></i></span>
                            </span>
                            <span class="subject-card__name">
                                {{ $lesson->title }}
                                @if($lesson->duration)<span class="lesson-card__time"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $lesson->duration }}</span>@endif
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@empty
    <section class="class-section class-section--lessons">
        <div class="container">
            <p class="class-section__empty" data-i18n="curriculumSoon">এই কোর্সের ক্লাস শীঘ্রই যুক্ত করা হবে।</p>
        </div>
    </section>
@endforelse

{{-- Call to action: course details and enrolment --}}
@unless($enrolled)
    <section class="subject-list__cta-wrap">
        <div class="container">
            <div class="subject-list__cta">
                <div>
                    <h2 data-i18n="ctaTitle">সব ক্লাস দেখতে আজই ভর্তি হও</h2>
                    <p data-i18n="ctaText">কোর্সের রুটিন, ম্যাটেরিয়াল, ইন্সট্রাক্টর আর ভর্তির সব তথ্য এক জায়গায়।</p>
                </div>
                <a class="gos-button" href="{{ route('course.details', $course->slug) }}">
                    <span data-i18n="courseDetails">কোর্সের বিস্তারিত</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
@endunless

@endsection
