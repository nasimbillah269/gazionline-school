@extends('frontend.account.panel')

@php
    $panel        = 'dashboard';
    $firstName    = \Illuminate\Support\Str::before(trim($user->name), ' ') ?: $user->name;
    $panelTitle   = 'হ্যালো, ' . $firstName;
    $panelTitleEn = 'Hi, ' . $firstName;
    $panelText    = 'তোমার কেনা কোর্সের সব ক্লাস এখানেই দেখতে পাবে।';
    $panelTextEn  = 'Watch every class of your courses right here.';
    $bn           = fn ($n) => \App\Support\GosText::banglaDigits($n);
@endphp

@section('title', 'Dashboard | ' . \App\Support\Storefront::site()['name'])

@section('panel')
    <div class="dash-stats">
        <a class="dash-stat" href="{{ route('customer.courses') }}">
            <span class="dash-stat__icon"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
            <span><strong>{{ $bn($stats['enrolled']) }}</strong><span data-i18n="statEnrolled">ভর্তি হওয়া কোর্স</span></span>
        </a>
        <a class="dash-stat" href="{{ route('customer.courses') }}">
            <span class="dash-stat__icon dash-stat__icon--wait"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
            <span><strong>{{ $bn($stats['pending']) }}</strong><span data-i18n="statPending">পেমেন্ট যাচাই চলছে</span></span>
        </a>
        <a class="dash-stat" href="{{ route('customer.orders') }}">
            <span class="dash-stat__icon dash-stat__icon--order"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
            <span><strong>{{ $bn($stats['orders']) }}</strong><span data-i18n="statOrders">মোট অর্ডার</span></span>
        </a>
    </div>

    <section class="dash-block">
        <div class="dash-block__head">
            <h2 class="course-block__title" data-i18n="myCoursesTitle">আমার কোর্স</h2>
            @if($courses->count() > 3)
                <a href="{{ route('customer.courses') }}" data-i18n="seeAll">সব দেখো</a>
            @endif
        </div>
        @if($courses->isEmpty())
            @include('frontend.account._empty-courses')
        @else
            <ul class="dash-courses" data-lazy-group>
                @foreach($courses->take(3) as $i => $row)
                    @include('frontend.account._course-card')
                @endforeach
            </ul>
        @endif
    </section>

    <section class="dash-block">
        <div class="dash-block__head">
            <h2 class="course-block__title" data-i18n="recentOrders">সাম্প্রতিক অর্ডার</h2>
            @if($orders->count() > 3)
                <a href="{{ route('customer.orders') }}" data-i18n="seeAll">সব দেখো</a>
            @endif
        </div>
        @include('frontend.account._orders-table', ['list' => $orders->take(3)])
    </section>
@endsection
