{{--
    Student dashboard layout: sidebar menu on the left, the page content on the right.
    A page sets $panel (active menu key), $panelTitle / $panelTitleEn and optional $panelCrumbs,
    then fills @section('panel').
--}}
@extends('frontend.layouts.app')

@php
    $bn        = fn ($n) => \App\Support\GosText::banglaDigits($n);
    $firstName = \Illuminate\Support\Str::before(trim($user->name), ' ') ?: $user->name;
    $initial   = mb_strtoupper(mb_substr(trim($user->name) ?: 'S', 0, 1));
    $menu = [
        ['dashboard', 'customer.dashboard',     'fa-gauge-high',        'ড্যাশবোর্ড',        'navDashboard', null],
        ['courses',   'customer.courses',       'fa-book-open-reader',  'আমার কোর্স',        'navCourses',   $stats['enrolled'] + $stats['pending']],
        ['orders',    'customer.orders',        'fa-receipt',           'অর্ডার',             'navOrders',    $stats['orders']],
        ['profile',   'customer.profile',       'fa-user',              'প্রোফাইল',          'navProfile',   null],
        ['password',  'customer.password.edit', 'fa-key',               'পাসওয়ার্ড পরিবর্তন', 'navPassword',  null],
    ];
    $panelCrumbs = $panelCrumbs ?? [['label' => $panelTitle, 'en' => $panelTitleEn ?? null]];
    if (($panel ?? '') !== 'dashboard') {
        array_unshift($panelCrumbs, ['label' => 'ড্যাশবোর্ড', 'en' => 'Dashboard', 'url' => route('customer.dashboard')]);
    }
@endphp

@section('html_lang', 'bn')
@section('body_class', 'gos-home')
@push('css')<meta name="robots" content="noindex, nofollow">@endpush

@section('content')
<x-gos.page-hero :crumbs="$panelCrumbs" :title="$panelTitle" :title-en="$panelTitleEn ?? null"
    :text="$panelText ?? null" :text-en="$panelTextEn ?? null" />

<section class="dash">
    <div class="container">
        <div class="dash-layout">

            {{-- Sidebar --}}
            <aside class="dash-side" aria-label="Dashboard menu">
                <div class="dash-side__user">
                    <span class="dash-side__avatar" aria-hidden="true">{{ $initial }}</span>
                    <span class="dash-side__who">
                        <strong>{{ $user->name }}</strong>
                        <small>{{ $user->mobile ?: $user->email }}</small>
                    </span>
                </div>

                <nav class="dash-side__nav">
                    @foreach($menu as [$key, $route, $icon, $label, $i18n, $count])
                        <a class="dash-side__link {{ ($panel ?? '') === $key ? 'is-active' : '' }}" href="{{ route($route) }}" @if(($panel ?? '') === $key) aria-current="page" @endif>
                            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                            <span data-i18n="{{ $i18n }}">{{ $label }}</span>
                            @if($count)<span class="dash-side__count">{{ $bn($count) }}</span>@endif
                        </a>
                    @endforeach
                    <form method="post" action="{{ route('customer.logout') }}">
                        @csrf
                        <button type="submit" class="dash-side__link dash-side__link--logout">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><span data-i18n="logout">লগ আউট</span>
                        </button>
                    </form>
                </nav>

                <a class="dash-side__more" href="{{ route('index') }}">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span data-i18n="browseSubjects">আরও বিষয় দেখো</span>
                </a>
            </aside>

            {{-- Content --}}
            <div class="dash-main">
                @if(session('success'))
                    <p class="dash-alert dash-alert--ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ session('success') }}</p>
                @endif
                @if(session('error'))
                    <p class="dash-alert"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> {{ session('error') }}</p>
                @endif

                @yield('panel')
            </div>
        </div>
    </div>
</section>
@endsection
