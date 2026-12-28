{{--
    Page hero used on every page (same look as the home page hero):
    breadcrumb, title, short text, optional badge, photo on the right.
    Extra content (search box, checkout steps, buttons) goes in the slot.

    <x-gos.page-hero :crumbs="[['label' => 'কার্ট', 'en' => 'Cart']]" title="কার্ট" title-en="Cart" />
    Each crumb: label, en (English, optional), url (optional; the last crumb is the current page).
    photo-src: another photo instead of the default group photo of students
    (give photo-width / photo-height when its size differs from 1200x758).
--}}
@props([
    'crumbs'  => [],
    'title'   => '',
    'titleEn' => null,
    'text'    => null,
    'textEn'  => null,
    'badge'   => null,
    'badgeEn' => null,
    'photo'   => true,
    'photoSrc' => 'frontend/gos/images/hero-photo-group-page.webp',
    // Size of photo-src (for layout before it loads)
    'photoWidth'  => 1200,
    'photoHeight' => 758,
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

                    {{ $slot }}
                </div>
            </div>
            @if($photo)
                <div class="col-lg-4 align-self-end d-none d-lg-block">
                    <figure class="page-hero-gos__photo page-hero-gos__photo--group">
                        <img src="{{ asset($photoSrc) }}" width="{{ $photoWidth }}" height="{{ $photoHeight }}" alt="" loading="eager">
                    </figure>
                </div>
            @endif
        </div>
    </div>
</section>
