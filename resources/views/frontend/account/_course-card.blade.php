{{-- One bought course in the dashboard. $row = ['course', 'order', 'enrolled', 'full', 'lessons'], $i = position (cover colour).
     full = the whole course bought; lessons = ids of classes bought on their own. --}}
@php
    $course = $row['course'];
    $class  = $course->category;
    $url    = $row['enrolled'] ? route('customer.learn', $course->slug) : route('course.classes', $course->slug);
@endphp
<li class="dash-course {{ $row['enrolled'] ? '' : 'is-pending' }} {{ $course->thumbnailUrl() ? 'is-skeleton' : '' }}">
    <a class="dash-course__cover subject-card--{{ \App\Support\GosText::subjectColor($course->title, $i) }}" href="{{ $url }}">
        @if($course->thumbnailUrl())
            <img class="gos-lazy" data-src="{{ $course->thumbnailUrl() }}" alt="" width="480" height="620" decoding="async"><noscript><img src="{{ $course->thumbnailUrl() }}" alt=""></noscript>
        @else
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
        @endif
        @if($row['enrolled'])
            <span class="lesson-card__icon" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
        @endif
    </a>
    <div class="dash-course__body">
        @if($class)<span class="dash-course__class">{{ $class->name }}</span>@endif
        <h3 class="dash-course__title"><a href="{{ $url }}">{{ $course->title }}</a></h3>
        @if($row['enrolled'] && empty($row['full']) && !empty($row['lessons']))
            {{-- Only some classes bought on their own --}}
            <p class="dash-course__meta"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> {{ \App\Support\GosText::banglaDigits(count(array_unique($row['lessons']))) }}টি ক্লাস কেনা (মোট {{ \App\Support\GosText::banglaDigits($course->lessonsCount()) }}টি)</p>
        @else
            <p class="dash-course__meta"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> {{ \App\Support\GosText::banglaDigits($course->lessonsCount()) }}টি ক্লাস</p>
        @endif
        @if($row['enrolled'])
            <a class="gos-button dash-course__button" href="{{ $url }}"><i class="fa-solid fa-play" aria-hidden="true"></i><span data-i18n="watchClasses">ক্লাস দেখো</span></a>
        @else
            <p class="dash-course__note">
                <i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>
                {{ $row['order']->status === 'hold' ? 'অর্ডারটি হোল্ডে আছে।' : 'পেমেন্ট যাচাই চলছে।' }}
                অর্ডার #{{ $row['order']->invoice }} যাচাই হলেই ক্লাস দেখতে পারবে।
            </p>
        @endif
    </div>
</li>
