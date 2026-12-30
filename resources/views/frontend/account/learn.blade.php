@extends('frontend.account.panel')

{{-- Class player of a bought course, inside the dashboard. Videos are the YouTube links set in the admin panel. --}}
@php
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
@endphp

@section('title', ($current ? 'ক্লাস ' . $bn($number) . ': ' . $current->title . ' | ' : '') . $course->title . ' | ' . \App\Support\Storefront::site()['name'])

@section('panel')
    @if(!$current)
        <div class="dash-empty">
            <i class="fa-solid fa-film" aria-hidden="true"></i>
            <p data-i18n="curriculumSoon">এই কোর্সের ক্লাস শীঘ্রই যুক্ত করা হবে।</p>
            <a class="gos-button" href="{{ route('customer.courses') }}"><span data-i18n="backToCourses">আমার কোর্সে ফিরে যাও</span></a>
        </div>
    @else
        <div class="dash-player">
            <div class="dash-player__main">
                <div class="class-detail__player subject-card--{{ $color }}" id="class-player">
                    @if($video)
                        {{-- Own controls over the YouTube video: YouTube's links, share button and logo cannot be clicked --}}
                        <div class="gplayer" data-gplayer data-gp-video="{{ $video }}" data-title="{{ $current->title }}" data-watermark="{{ $user->mobile ?: $user->email }}" tabindex="0" aria-label="{{ $current->title }}">
                            <div class="gplayer__frame"><div data-gp-frame></div></div>
                            <div class="gplayer__shield" data-gp-shield aria-hidden="true"></div>
                            <div class="gplayer__topmask" data-gp-topmask aria-hidden="true"></div>
                            <span class="gplayer__mark" data-gp-mark aria-hidden="true">{{ $user->mobile ?: $user->email }}</span>

                            <button type="button" class="gplayer__cover" data-gp-cover>
                                @if($cover)<img src="{{ $cover }}" alt="">@endif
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
                    @else
                        @if($cover)<img class="class-detail__cover" src="{{ $cover }}" alt="">@endif
                        <div class="class-detail__notice">
                            <i class="fa-solid fa-film" aria-hidden="true"></i>
                            <p data-i18n="videoSoon">এই ক্লাসের ভিডিও শীঘ্রই যুক্ত করা হবে।</p>
                        </div>
                    @endif
                </div>

                <div class="class-detail__info">
                    <p class="class-detail__tags">
                        <span class="class-detail__number" data-i18n="lessonNo" data-i18n-en="Class {{ $number }} of {{ $total }}">ক্লাস {{ $bn($number) }} / {{ $bn($total) }}</span>
                        @if($module)<span class="class-detail__module">{{ $module->title }}</span>@endif
                        @if($current->duration)<span class="class-detail__module"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $current->duration }}</span>@endif
                    </p>
                    <h2 class="class-detail__title">{{ $current->title }}</h2>

                    <div class="class-detail__nav">
                        @if($previous)
                            <a class="gos-button gos-button--outline" href="{{ $classUrl($previous) }}">
                                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span data-i18n="prevClass">আগের ক্লাস</span>
                            </a>
                        @else
                            <span></span>
                        @endif
                        @if($next)
                            <a class="gos-button" href="{{ $classUrl($next) }}">
                                <span data-i18n="nextClass">পরের ক্লাস</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Every class of this course, chapter by chapter --}}
            <aside class="class-list" aria-labelledby="class-list-title">
                <div class="class-list__subject">
                    <span class="class-list__cover subject-card--{{ $color }}">
                        @if($cover)<img src="{{ $cover }}" alt="">@else<i class="fa-solid fa-book-open" aria-hidden="true"></i>@endif
                    </span>
                    <span>
                        <span class="class-list__heading" id="class-list-title" data-i18n="allClasses">এই বিষয়ের সব ক্লাস</span>
                        <span class="class-list__count" data-i18n="classCount" data-i18n-en="{{ $total }} {{ $total === 1 ? 'class' : 'classes' }}">{{ $bn($total) }}টি ক্লাস</span>
                    </span>
                </div>
                <div class="class-list__scroll" data-lenis-prevent>
                    @foreach($course->modules->filter(fn ($m) => $m->lessons->isNotEmpty()) as $m)
                        <p class="class-list__module">{{ $m->title }}</p>
                        <ol class="class-list__items">
                            @foreach($m->lessons as $lesson)
                                @php
                                    $position++;
                                    $isCurrent = $lesson->id === $current->id;
                                    // Only some classes bought: the others link to their public page to buy them
                                    $isLocked = isset($openLessons) && $openLessons !== null && !in_array($lesson->id, $openLessons, true);
                                @endphp
                                <li>
                                    <a class="class-list__item {{ $isCurrent ? 'is-current' : '' }} {{ $isLocked ? 'is-locked' : '' }}" href="{{ $isLocked ? route('course.class', [$course->slug, $lesson->id]) : $classUrl($lesson) }}" @if($isCurrent) aria-current="page" @endif @if($isLocked) title="এই ক্লাসটি কেনা হয়নি" @endif>
                                        <span class="class-list__icon">
                                            <i class="fa-solid {{ $isLocked ? 'fa-lock' : ($isCurrent ? 'fa-circle-play' : ($lesson->videoId() ? 'fa-play' : 'fa-hourglass-half')) }}" aria-hidden="true"></i>
                                        </span>
                                        <span class="class-list__text">
                                            <span class="class-list__number" data-i18n="lessonNo" data-i18n-en="Class {{ $position }}">ক্লাস {{ $bn($position) }}</span>
                                            <span class="class-list__title">{{ $lesson->title }}</span>
                                        </span>
                                        @if($lesson->duration)<span class="class-list__time">{{ $lesson->duration }}</span>@endif
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                    @endforeach
                </div>
            </aside>
        </div>
    @endif
@endsection

@push('js')
@if($video)<script src="{{ asset('frontend/gos/js/player.js') }}?v=2"></script>@endif
<script>
    // Keep the current class visible in the class list
    (function () {
        var item = document.querySelector('.class-list__item.is-current');
        var box = document.querySelector('.class-list__scroll');
        if (item && box) box.scrollTop = item.offsetTop - box.offsetTop - box.clientHeight / 2 + item.clientHeight / 2;
    })();
</script>
@endpush
