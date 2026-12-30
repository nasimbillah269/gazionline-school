@php
    $site = \App\Support\Storefront::site();
    $tel  = \App\Support\Storefront::tel();
    $student = auth()->check() && !auth()->user()->admin;
    $socialIcons = ['facebook' => 'fa-facebook-f', 'youtube' => 'fa-youtube', 'linkedin' => 'fa-linkedin-in', 'instagram' => 'fa-instagram', 'twitter' => 'fa-x-twitter'];

    // Header menu from Admin → Menus Setting ("Header Menus" location), with a sensible fallback
    $menu = \App\Support\Storefront::menu('Header Menus');
    if (!$menu) {
        $menu = [
            ['label' => 'হোম', 'en' => 'Home', 'url' => route('index'), 'target' => null, 'active' => request()->routeIs('index'), 'children' => []],
            ['label' => 'কোর্সসমূহ', 'en' => 'Courses', 'url' => route('courses.index'), 'target' => null, 'active' => request()->routeIs('courses.index', 'courses.category'), 'children' => []],
            ['label' => 'ফ্রি কোর্স', 'en' => 'Free Courses', 'url' => route('courses.free'), 'target' => null, 'active' => request()->routeIs('courses.free'), 'children' => []],
            ['label' => 'বুক স্টোর', 'en' => 'Book Store', 'url' => route('store'), 'target' => null, 'active' => request()->routeIs('store'), 'children' => []],
        ];
    }

    // English for the language switch (menu names are typed in Bangla in Admin)
    $menuEnglish = ['হোম' => 'Home', 'আমাদের সম্পর্কে' => 'About', 'ব্লগ' => 'Blog', 'যোগাযোগ' => 'Contact', 'কোর্সসমূহ' => 'Courses', 'ফ্রি কোর্স' => 'Free Courses', 'স্টোর' => 'Store', 'বুক স্টোর' => 'Book Store'];
    foreach ($menu as &$menuItem) {
        $menuItem['en'] = $menuItem['en'] ?? ($menuEnglish[$menuItem['label']] ?? null);
    }
    unset($menuItem);
@endphp
<header class="gos-header">

    {{-- Topbar: phone, social media, language --}}
    <div class="site-topbar">
        <div class="container site-topbar__inner">
            @if($site['phone'])
                <a class="site-topbar__phone" href="tel:{{ $tel }}"><i class="fa-solid fa-phone" aria-hidden="true"></i>{{ $site['phone'] }}</a>
            @else
                <span></span>
            @endif
            <div class="site-topbar__actions">
                @if($site['social_icons'])
                    <div class="site-topbar__social">
                        @foreach($site['social_icons'] as $net => $link)
                            @if($link)
                                <a href="{{ $link }}" class="site-topbar__social--{{ $net }}" target="_blank" rel="noopener" aria-label="{{ $net === 'twitter' ? 'X (Twitter)' : ucfirst($net) }}"><i class="fa-brands {{ $socialIcons[$net] }}" aria-hidden="true"></i></a>
                            @else
                                <span class="site-topbar__social--{{ $net }}" title="{{ $net === 'twitter' ? 'X (Twitter)' : ucfirst($net) }}"><i class="fa-brands {{ $socialIcons[$net] }}" aria-hidden="true"></i></span>
                            @endif
                        @endforeach
                    </div>
                @endif
                <div class="language-switch" role="group" aria-label="Language">
                    <button class="language-switch__button is-active" type="button" data-language="bn" aria-pressed="true">বাংলা</button>
                    <button class="language-switch__button" type="button" data-language="en" aria-pressed="false">EN</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Main navigation: logo, menu, search, cart, login --}}
    <nav class="navbar navbar-expand-lg main-navigation" aria-label="Main">
        <div class="container">
            <a class="navbar-brand p-0" href="{{ route('index') }}">
                <img class="main-navigation__logo" src="{{ asset(general()->logo()) }}" width="217" height="95" alt="{{ $site['name'] }}">
            </a>
            {{-- Mobile only: the home hero photo (Admin → Website → Home Hero) sits beside the logo
                 instead of in the hero. Lazy, so desktop (where it is hidden) never downloads it. --}}
            <img class="main-navigation__photo d-lg-none" src="{{ asset(\App\Support\Storefront::hero()['image']) }}" alt="" loading="lazy" decoding="async">
            <button class="navbar-toggler main-navigation__toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#main-menu" aria-controls="main-menu" aria-label="Menu">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
            <div class="offcanvas offcanvas-start main-navigation__panel" id="main-menu" tabindex="-1" aria-label="মেনু" data-i18n-label="menu">
                <div class="offcanvas-header main-navigation__panel-header">
                    <img class="main-navigation__logo" src="{{ asset(general()->logo()) }}" width="217" height="95" alt="{{ $site['name'] }}">
                    <button class="main-navigation__close" type="button" data-bs-dismiss="offcanvas" aria-label="মেনু বন্ধ করুন" data-i18n-label="closeMenu">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="offcanvas-body align-items-lg-center flex-grow-1" data-lenis-prevent>
                    <ul class="navbar-nav mx-auto main-navigation__menu">
                        @foreach($menu as $i => $item)
                            @if($item['children'])
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ $item['active'] ? 'active' : '' }}" href="{{ $item['url'] }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ $item['label'] }}</a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ $item['url'] }}" @if($item['target']) target="_blank" rel="noopener" @endif>{{ $item['label'] }}</a></li>
                                        @foreach($item['children'] as $child)
                                            <li><a class="dropdown-item {{ $child['active'] ? 'active' : '' }}" href="{{ $child['url'] }}" @if($child['target']) target="_blank" rel="noopener" @endif>{{ $child['label'] }}</a></li>
                                            @foreach($child['children'] as $g)
                                                <li><a class="dropdown-item ps-4" href="{{ $g['url'] }}" @if($g['target']) target="_blank" rel="noopener" @endif>{{ $g['label'] }}</a></li>
                                            @endforeach
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link {{ $item['active'] ? 'active' : '' }}" href="{{ $item['url'] }}"
                                       @if($item['active']) aria-current="page" @endif
                                       @if($item['target']) target="_blank" rel="noopener" @endif
                                       @if($item["en"] ?? null) data-i18n="menu{{ $i }}" data-i18n-en="{{ $item["en"] }}" @endif>{{ $item['label'] }}</a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    <form class="site-search" action="{{ route('courses.index') }}" method="get" role="search">
                        <input class="site-search__input" type="search" name="q" value="{{ request()->routeIs('courses.index') ? request('q') : '' }}" placeholder="খুঁজুন" aria-label="খুঁজুন" data-i18n-label="search" required>
                        <button class="site-search__button" type="submit" aria-label="খুঁজুন" data-i18n-label="search">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        </button>
                    </form>
                    <div class="main-navigation__buttons d-flex align-items-center">
                        <a class="cart-link wish-link" href="{{ route('wishlist') }}" aria-label="উইশলিস্ট" title="উইশলিস্ট">
                            <i class="fa-regular fa-heart" aria-hidden="true"></i>
                            <span class="cart-count" data-wish-count hidden>0</span>
                        </a>
                        <a class="cart-link" href="{{ route('cart') }}" aria-label="কার্ট" data-i18n-label="cart">
                            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                            <span class="cart-count" data-cart-count hidden>0</span>
                        </a>
                        @if($student)
                            <a class="login-button" href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-circle-user" aria-hidden="true"></i><span data-i18n="myCourses">আমার কোর্স</span></a>
                        @else
                            <a class="login-button" href="{{ route('customer.login') }}" data-i18n="login">লগইন</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
