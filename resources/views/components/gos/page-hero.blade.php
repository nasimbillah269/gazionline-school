{{--
    Page hero used on every page (same look as the home page hero):
    breadcrumb, title, short text, optional badge and fact chips, photo on the right.
    Extra content (search box, checkout steps, buttons) goes in the slot.

    <x-gos.page-hero :crumbs="[['label' => 'কার্ট', 'en' => 'Cart']]" title="কার্ট" title-en="Cart" />
    Each crumb: label, en (English, optional), url (optional; the last crumb is the current page).
--}}
@props([
    'crumbs'  => [],
    'title'   => '',
    'titleEn' => null,
    'text'    => null,
    'textEn'  => null,
    'badge'   => null,
    'badgeEn' => null,
    'facts'   => [],
    'photo'   => true,
])

<section {{ $attributes->merge(['class' => 'page-hero-gos']) }}>
    <div class="container">
        <div class="row align-items-center">
            <div class="{{ $photo ? 'col-lg-8' : 'col-12' }}">
                <div class="page-hero-gos__text">
                    <nav class="page-hero-gos__breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('index') }}" data-i18n="crumbHome">হোম</a>
                        @foreach($crumbs as $crumb)
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            @if(!empty($crumb['url']) && !$loop->last)
                                <a href="{{ $crumb['url'] }}" @if(!empty($crumb['en'])) data-i18n="crumb" data-i18n-en="{{ $crumb['en'] }}" @endif>{{ $crumb['label'] }}</a>
                            @else
                                <span aria-current="page" @if(!empty($crumb['en'])) data-i18n="crumb" data-i18n-en="{{ $crumb['en'] }}" @endif>{{ $crumb['label'] }}</span>
                            @endif
                        @endforeach
                    </nav>

                    @if($badge)
                        <span class="page-hero-gos__badge" @if($badgeEn) data-i18n="badge" data-i18n-en="{{ $badgeEn }}" @endif>{{ $badge }}</span>
                    @endif
                    <h1 class="page-hero-gos__title" @if($titleEn) data-i18n="pageTitle" data-i18n-en="{{ $titleEn }}" @endif>{{ $title }}</h1>
                    @if($text)
                        <p class="page-hero-gos__body" @if($textEn) data-i18n="pageText" data-i18n-en="{{ $textEn }}" @endif>{{ $text }}</p>
                    @endif

                    @if($facts)
                        <ul class="page-hero-gos__facts">
                            @foreach($facts as [$icon, $fact])
                                <li><i class="fa-solid {{ $icon }}" aria-hidden="true"></i>{{ $fact }}</li>
                            @endforeach
                        </ul>
                    @endif

                    {{ $slot }}
                </div>
            </div>
            @if($photo)
                <div class="col-lg-4 align-self-end d-none d-lg-block">
                    <figure class="page-hero-gos__photo">
                        <img src="{{ asset('frontend/gos/images/hero-photo-cutout.webp') }}" width="434" height="337" alt="" loading="eager">
                    </figure>
                </div>
            @endif
        </div>
    </div>
</section>
