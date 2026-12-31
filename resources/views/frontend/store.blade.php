@extends('frontend.layouts.app')

@section('title', 'বুক স্টোর | ' . \App\Support\Storefront::site()['name'])
@section('html_lang', 'bn')
@section('body_class', 'gos-home')

@push('css')
<style>
    /* Category shortcuts under the hero: jump to that part of the page */
    .store-jump { display: flex; flex-wrap: wrap; gap: 10px; padding-top: 32px; }
    .store-jump a { padding: 8px 18px; border: 1px solid var(--gos-border, #dde3e8); border-radius: 30px; color: var(--gos-navy, #00365f); font-weight: 500; text-decoration: none; transition: border-color .2s ease, background-color .2s ease; }
    .store-jump a:hover { border-color: var(--gos-navy, #00365f); background: var(--gos-sky, #e6eff6); }
    .store-group { scroll-margin-top: 90px; }
    .store-books-anchor { scroll-margin-top: 90px; }
    /* Category headings on this page: plain black text, no coloured bar */
    .store-group .class-section__title { padding: 0; color: #000; background: none; border-radius: 0; font-weight: 600; }
</style>
@endpush

@section('content')
<x-gos.page-hero :crumbs="[['label' => 'বুক স্টোর', 'en' => 'Book Store']]" title="বুক স্টোর" title-en="Book Store"
    photo-src="frontend/gos/images/hero-photo-store.webp" photo-width="1200" photo-height="606"
    text="আপনার পছন্দের বই খুঁজে নিন, বিস্তারিত দেখে সহজেই অর্ডার করুন। আপনার শেখার যাত্রায় প্রয়োজনীয় বই এখন হাতের নাগালে।"
    text-en="Find the books you like, see the details and order with ease. The books you need for your learning journey are now within reach.">
    @if($groups->isNotEmpty())
        <a class="hero-section__button store-hero__button" href="#store-books">
            <span data-i18n="storeSeeBooks" data-i18n-en="See the books">বইগুলো দেখুন</span>
            <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
        </a>
    @endif
</x-gos.page-hero>

{{-- Ads (same codes as the home page, Admin → Ads Space): below the hero, then above the
     "উপন্যাস" and "বাংলা ব্যাকরণ ও সাহিত্য" rows --}}
@php($storeAds = \App\Support\Storefront::storeAds())
@if($storeAds['top'])
    <section class="home-ad home-ad--hero" aria-label="বিজ্ঞাপন">
        <div class="container">@include('frontend.partials.ad-box', ['code' => $storeAds['top']])</div>
    </section>
@endif

@if($groups->isEmpty())
    <section class="class-section">
        <div class="container">
            <p class="class-section__empty">শীঘ্রই বই যুক্ত করা হবে।</p>
        </div>
    </section>
@else
    <div id="store-books" class="store-books-anchor"></div>
    @if($groups->count() > 1)
        <div class="container">
            <nav class="store-jump" aria-label="ক্যাটাগরি">
                @foreach($groups as $g)
                    <a href="#store-{{ $g['category']->slug ?? 'others' }}">{{ $g['category']->name ?? 'অন্যান্য বই' }}</a>
                @endforeach
            </nav>
        </div>
    @endif

    {{-- One row per category (Admin → Store → Categories): 4 books visible, a slider from 5 books --}}
    @foreach($groups as $gi => $g)
        @php($id = 'store-' . ($g['category']->slug ?? 'others'))
        @if($storeAds['between'] && \App\Support\Storefront::storeAdBefore($g['category']->name ?? null))
            <section class="home-ad" aria-label="বিজ্ঞাপন">
                <div class="container">@include('frontend.partials.ad-box', ['code' => $storeAds['between']])</div>
            </section>
        @endif
        <section class="class-section store-group" id="{{ $id }}" aria-labelledby="{{ $id }}-title">
            <div class="container">
                <header class="class-section__header">
                    <h2 class="class-section__title" id="{{ $id }}-title">{{ $g['category']->name ?? 'অন্যান্য বই' }}</h2>
                    {{-- Arrows show only when the books don't fit (5 or more on desktop) --}}
                    <div class="class-section__controls">
                        <button class="class-section__arrow class-section__arrow--previous" type="button" aria-label="আগের বই">
                            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button class="class-section__arrow class-section__arrow--next" type="button" aria-label="পরের বই">
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </header>
                <ul class="class-section__track">
                    @foreach($g['books'] as $book)
                        <li class="class-section__slide">@include('frontend.partials.book-card', ['book' => $book, 'i' => $gi])</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endforeach
@endif
@endsection
