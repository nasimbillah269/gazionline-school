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
    $boughtLessons = $boughtLessons ?? [];
    // Open = the whole course bought, a free course, or this class bought on its own
    $isOpen    = fn ($lesson) => $free || $enrolled || in_array($lesson->id, $boughtLessons, true);
    // Bought: the class opens in the dashboard player. Otherwise the public class detail page.
    $classLink = fn ($lesson) => ($enrolled || in_array($lesson->id, $boughtLessons, true))
        ? route('customer.learn', $course->slug) . '?class=' . $lesson->id
        : route('course.class', [$course->slug, $lesson->id]);
    $number = 0;
@endphp

@section('title', $course->title . ' - সব ক্লাস' . ($class ? ' | ' . $class->name : '') . ' | ' . $site['name'])
@section('meta_description', ($class ? $class->name . ' ' : '') . $course->title . ' বিষয়ের ' . $bn($lessons->count()) . 'টি ভিডিও ক্লাস, ধাপে ধাপে সাজানো।')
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
    :text="$course->subtitle">
    @if($enrolled)
        <div class="page-hero-gos__actions">
            <a class="gos-button" href="{{ route('customer.learn', $course->slug) }}">
                <i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchInDashboard">ড্যাশবোর্ডে ক্লাস দেখো</span>
            </a>
        </div>
    @endif
</x-gos.page-hero>

@if(!($free || $enrolled) && $lessons->isNotEmpty())
    <div class="container">
        <p class="subject-list__note">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            @php $siteText = \App\Support\Storefront::site(); @endphp
            <span data-i18n="lockedNote" data-i18n-en="{{ $siteText['locked_note_en'] }}">{{ $siteText['locked_note'] }}</span>
        </p>
    </div>
@endif

{{-- One row per chapter, one card per class --}}
@forelse($modules as $module)
    <section class="class-section class-section--lessons" aria-labelledby="chapter-{{ $module->id }}">
        <div class="container">
            <header class="class-section__header">
                <h2 class="class-section__title" id="chapter-{{ $module->id }}">{{ $module->title }}</h2>
                <div class="class-section__controls">
                    <span class="subject-list__count" data-i18n="classCount" data-i18n-en="{{ $module->lessons->count() }} {{ $module->lessons->count() === 1 ? 'class' : 'classes' }}">{{ $bn($module->lessons->count()) }}টি ক্লাস</span>
                    <button class="class-section__arrow class-section__arrow--previous" type="button" aria-label="আগের ক্লাস" data-i18n-label="previous">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="class-section__arrow class-section__arrow--next" type="button" aria-label="পরের ক্লাস" data-i18n-label="next">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </header>

            {{-- A slider like the home page rows: glides on its own, pauses under the mouse --}}
            <ul class="class-section__track lesson-track" data-lazy-group>
                @foreach($module->lessons as $lesson)
                    @php
                        $number++;
                        $locked    = !$isOpen($lesson);
                        // The class's own image (Admin → Courses → curriculum), else the course image
                        $lessonImg = $lesson->imageUrl($course);
                        $forSale   = $locked && $lesson->isForSale($course);
                    @endphp
                    <li class="class-section__slide">
                        <a class="subject-card lesson-card subject-card--{{ $color }} {{ $locked ? 'lesson-card--locked' : '' }} {{ $lessonImg ? 'is-skeleton' : '' }}" href="{{ $classLink($lesson) }}" title="ক্লাস {{ $bn($number) }}: {{ $lesson->title }}">
                            <span class="subject-card__cover {{ $lesson->coverIsFull($course) ? 'subject-card__cover--full' : '' }}">
                                @if($lessonImg)
                                    <img class="gos-lazy" data-src="{{ $lessonImg }}" alt="" width="480" height="620" decoding="async"><noscript><img src="{{ $lessonImg }}" alt=""></noscript>
                                @else
                                    <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                                @endif
                                <span class="lesson-card__icon" aria-hidden="true"><i class="fa-solid {{ $locked ? 'fa-lock' : 'fa-play' }}"></i></span>
                                {{-- Discount of a class sold on its own: top right corner, in the button colour --}}
                                @if($forSale && $lesson->discountPercent() > 0)
                                    <span class="lesson-card__off">{{ $bn($lesson->discountPercent()) }}% ছাড়</span>
                                @endif
                            </span>
                            <span class="subject-card__name">
                                {{ $lesson->title }}
                                {{-- Sold on its own: its price under the title --}}
                                @if($forSale)
                                    <span class="lesson-card__price">
                                        <strong>{{ $money($lesson->price) }}</strong>
                                        @if($lesson->old_price > $lesson->price)<del>{{ $money($lesson->old_price) }}</del>@endif
                                    </span>
                                @endif
                                {{-- Looks like a button; the whole card is the link to the class page --}}
                                <span class="lesson-card__button"><span data-i18n="viewDetails" data-i18n-en="View details">বিস্তারিত দেখো</span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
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


@endsection
