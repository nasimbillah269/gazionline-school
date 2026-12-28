@extends('frontend.layouts.app')

@section('title', 'উইশলিস্ট | ' . \App\Support\Storefront::site()['name'])
@section('body_class', 'gos-home page-wishlist')

@push('css')
<style>
    .wish-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px; margin: 0; padding: 0; list-style: none; }
    .wish-item { display: flex; flex-direction: column; gap: 10px; transition: opacity .25s ease, transform .25s ease; }
    .wish-item.is-removing { opacity: 0; transform: scale(.96); }
    .wish-item .subject-card { flex: 1; }
    .wish-item__actions { display: flex; gap: 8px; }
    .wish-item__cart { flex: 1; justify-content: center; gap: 8px; }
    .wish-item__remove { flex-shrink: 0; width: 46px; border: 1px solid var(--gos-border, #dde3e8); border-radius: var(--gos-radius, 6px); background: #fff; color: #b42318; transition: background-color .2s ease, border-color .2s ease; }
    .wish-item__remove:hover { background: #fef3f2; border-color: #b42318; }
    .wish-empty { max-width: 520px; margin: 0 auto; padding: 32px 0; text-align: center; }
    .wish-empty__icon { display: inline-grid; place-items: center; width: 72px; height: 72px; margin-bottom: 16px; border-radius: 50%; background: var(--gos-sky, #e6eff6); color: var(--gos-navy, #00365f); font-size: 28px; }
    .wish-empty h2 { margin-bottom: 8px; color: var(--gos-navy, #00365f); font-size: 22px; }
    .wish-empty p { margin-bottom: 20px; color: var(--gos-text-muted, #5d6b78); }
    .wish-loading { padding: 40px 0; color: var(--gos-text-muted, #5d6b78); text-align: center; }
</style>
@endpush

@section('content')
<x-gos.page-hero :crumbs="[['label' => 'উইশলিস্ট', 'en' => 'Wishlist']]" title="উইশলিস্ট" title-en="Wishlist"
    text="পছন্দের বইগুলো এখানে জমা থাকে। যখন খুশি কার্টে যোগ করে অর্ডার করুন।"
    text-en="Books you saved for later. Add them to your cart and order whenever you like." />

<section class="class-section" data-wish-page data-wish-items-url="{{ route('wishlist.items') }}">
    <div class="container">
        <p class="wish-loading" data-wish-loading><i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> লোড হচ্ছে…</p>

        <ul class="wish-grid" data-wish-list hidden></ul>

        <div class="wish-empty" data-wish-empty hidden>
            <span class="wish-empty__icon"><i class="fa-regular fa-heart" aria-hidden="true"></i></span>
            <h2 data-i18n="wishEmptyTitle" data-i18n-en="Your wishlist is empty">আপনার উইশলিস্ট খালি</h2>
            <p data-i18n="wishEmptyText" data-i18n-en="Open a book and press &quot;Add to wishlist&quot; to save it here.">কোনো বইয়ের পেজে গিয়ে "উইশলিস্টে যোগ করুন" চাপলে বইটি এখানে জমা থাকবে।</p>
            <a class="gos-button" href="{{ route('store') }}" data-i18n="wishBrowse" data-i18n-en="Go to the Book Store">বুক স্টোরে যান</a>
        </div>
    </div>
</section>
@endsection
