@php
    $site = \App\Support\Storefront::site();
    $tel  = \App\Support\Storefront::tel();
    // Ad banner above the footer; null when it is off or has no image
    $footerAd = \App\Support\Storefront::footerAd();
    $footerLogo = general()->footer_logo ? assetPath(general()->footer_logo) : general()->logo();
    $footerMenu = \App\Support\Storefront::menu('Header Menus');
    $footerClasses = \App\Support\Storefront::categories()->where('courses_count', '>', 0)->take(6);
    $socialIcons = ['facebook' => 'fa-facebook-f', 'youtube' => 'fa-youtube', 'linkedin' => 'fa-linkedin-in', 'instagram' => 'fa-instagram', 'twitter' => 'fa-x-twitter'];
    $year = date('Y');
    // Google Play link of the mobile app; while empty the badge is shown without a link
    $playStoreUrl = '';
    $banglaYear = strtr($year, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
@endphp
@if($footerAd)
    {{-- Ad (Admin → Website → Footer Ad): a banner image, or ad code such as Google AdSense --}}
    <section class="footer-ad {{ $footerAd['type'] === 'code' ? 'footer-ad--code' : '' }}" aria-label="বিজ্ঞাপন">
        <div class="container">
            @if($footerAd['type'] === 'code')
                {{-- Light frame so the space reads as an ad, even before (or without) an ad loading --}}
                <div class="footer-ad__box">
                    <span class="footer-ad__label">বিজ্ঞাপন</span>
                    <div class="footer-ad__slot">
                        <span class="footer-ad__placeholder" aria-hidden="true"><i class="fa-solid fa-rectangle-ad"></i> বিজ্ঞাপনের জায়গা</span>
                        {!! $footerAd['code'] !!}
                    </div>
                </div>
            @else
            @if($footerAd['link'])<a class="footer-ad__link" href="{{ $footerAd['link'] }}" @if($footerAd['new_tab']) target="_blank" rel="noopener sponsored" @endif>@endif
                <picture>
                    @if($footerAd['image_mobile'])<source media="(max-width: 767.98px)" srcset="{{ asset($footerAd['image_mobile']) }}">@endif
                    <img class="footer-ad__image" src="{{ asset($footerAd['image']) }}" alt="{{ $footerAd['alt'] ?: 'বিজ্ঞাপন' }}" loading="lazy" decoding="async">
                </picture>
            @if($footerAd['link'])</a>@endif
            @endif
        </div>
    </section>
@endif
<footer class="gos-footer" id="contact">
    <div class="container">
        <div class="gos-footer__main">

            {{-- Logo, app download text and Google Play badge --}}
            <div class="gos-footer__brand">
                <a class="gos-footer__logo-link" href="{{ route('index') }}">
                    <img class="gos-footer__logo" src="{{ asset($footerLogo) }}" width="217" height="95" alt="{{ $site['name'] }}">
                </a>
                <p class="gos-footer__text" data-i18n="footerText" data-i18n-en="Download our mobile app">আমাদের মোবাইল অ্যাপ ডাউনলোড করো</p>
                @if($playStoreUrl)
                    <a class="gos-footer__app" href="{{ $playStoreUrl }}" target="_blank" rel="noopener" aria-label="Get it on Google Play">
                        <img src="{{ asset('frontend/gos/images/google-play.svg') }}" width="160" height="49" alt="Get it on Google Play" loading="lazy">
                    </a>
                @else
                    <span class="gos-footer__app">
                        <img src="{{ asset('frontend/gos/images/google-play.svg') }}" width="160" height="49" alt="Google Play" loading="lazy">
                    </span>
                @endif
            </div>

            {{-- Menu (same as the header menu in Admin → Menus Setting) --}}
            <div>
                <h2 class="gos-footer__title" data-i18n="footerMenu">মেনু</h2>
                <ul class="gos-footer__list">
                    @forelse($footerMenu as $item)
                        <li><a href="{{ $item['url'] }}" @if($item['target']) target="_blank" rel="noopener" @endif>{{ $item['label'] }}</a></li>
                    @empty
                        <li><a href="{{ route('index') }}" data-i18n="menuHome" data-i18n-en="Home">হোম</a></li>
                        <li><a href="{{ route('courses.index') }}" data-i18n="allCourses">সকল কোর্স</a></li>
                        <li><a href="{{ route('courses.free') }}" data-i18n="freeCourses">ফ্রি কোর্স</a></li>
                    @endforelse
                </ul>
            </div>

            {{-- Classes = course categories --}}
            <div>
                <h2 class="gos-footer__title" data-i18n="footerClasses">শ্রেণি</h2>
                <ul class="gos-footer__list">
                    @foreach($footerClasses as $cat)
                        <li><a href="{{ request()->routeIs('index') ? '#class-' . $cat->slug : route('courses.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Courses --}}
            <div class="gos-footer__links">
                <h2 class="gos-footer__title" data-i18n="footerCourses" data-i18n-en="Courses &amp; Account">কোর্স ও অ্যাকাউন্ট</h2>
                <ul class="gos-footer__list">
                    <li><a href="{{ route('courses.index') }}" data-i18n="allCourses">সকল কোর্স</a></li>
                    <li><a href="{{ route('courses.free') }}" data-i18n="freeCourses">ফ্রি কোর্স</a></li>
                    <li><a href="{{ route('cart') }}" data-i18n="myCart">আমার কার্ট</a></li>
                    <li><a href="{{ route('customer.login') }}" data-i18n="myCourses">আমার কোর্স</a></li>
                    @guest<li><a href="{{ route('customer.register') }}" data-i18n="register">রেজিস্ট্রেশন</a></li>@endguest
                </ul>
            </div>

            {{-- Contact --}}
            <div class="gos-footer__contact">
                <h2 class="gos-footer__title" data-i18n="footerContact" data-i18n-en="Contact">যোগাযোগ</h2>
                @if($site['phone'])
                    <a class="gos-footer__contact-link" href="tel:{{ $tel }}">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span>
                            <span class="gos-footer__contact-label" data-i18n="footerPhone">মোবাইল নম্বর</span>
                            <span class="gos-footer__contact-value">{{ $site['phone'] }}</span>
                        </span>
                    </a>
                @endif
                @if($site['email'])
                    <a class="gos-footer__contact-link" href="mailto:{{ $site['email'] }}">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span>
                            <span class="gos-footer__contact-label" data-i18n="footerEmail">ইমেইল</span>
                            <span class="gos-footer__contact-value">{{ $site['email'] }}</span>
                        </span>
                    </a>
                @endif
                {{-- Same social links as the header topbar --}}
                @if($site['social_icons'])
                    <div class="gos-footer__social">
                        @foreach($site['social_icons'] as $net => $link)
                            @if($link)
                                <a href="{{ $link }}" class="gos-footer__social--{{ $net }}" target="_blank" rel="noopener" aria-label="{{ $net === 'twitter' ? 'X (Twitter)' : ucfirst($net) }}"><i class="fa-brands {{ $socialIcons[$net] ?? 'fa-' . $net }}" aria-hidden="true"></i></a>
                            @else
                                <span class="gos-footer__social--{{ $net }}" title="{{ $net === 'twitter' ? 'X (Twitter)' : ucfirst($net) }}"><i class="fa-brands {{ $socialIcons[$net] ?? 'fa-' . $net }}" aria-hidden="true"></i></span>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="gos-footer__bottom">
        <div class="container gos-footer__bottom-inner">
            <p class="gos-footer__copyright" data-i18n="copyright" data-i18n-en="© {{ $year }} {{ $site['name'] }}. All rights reserved.">© {{ $banglaYear }} গাজী অনলাইন স্কুল। সর্বস্বত্ব সংরক্ষিত।</p>
            <div class="gos-footer__bottom-links">
                <a href="{{ url('privacy-policy') }}" data-i18n="footerPrivacy">গোপনীয়তা নীতি</a>
                <a href="{{ url('terms-and-conditions') }}" data-i18n="footerTerms">শর্তাবলি</a>
                <a href="{{ url('refund-and-return-policy') }}" data-i18n="footerRefund">রিফান্ড নীতি</a>
            </div>
        </div>
    </div>
</footer>
