@extends('frontend.layouts.app')

@php
    use App\Support\Storefront;
    $site = Storefront::site();
    $isContact = $page->template === 'Contact Us';
    $banner = $page->imageFile ? asset($page->image()) : null;
    $footerPages = \App\Models\Post::where('type', 0)->where('status', 'active')
        ->whereIn('slug', ['about-us', 'contact-us', 'privacy-policy', 'terms-and-conditions', 'refund-and-return-policy'])
        ->get(['id', 'name', 'slug']);
    $wa = preg_replace('/^0/', '880', preg_replace('/\D/', '', $site['phone']));
@endphp

@section('title', $page->seo_title ?: $page->name . ' | ' . $site['name'])
@section('meta_description', $page->seo_description ?: (\Illuminate\Support\Str::limit(strip_tags((string) ($page->short_description ?: $page->description)), 160) ?: $site['meta_description']))
@if($page->seo_keyword)
    @section('meta_keywords', $page->seo_keyword)
@endif

@section('html_lang', 'bn')

@section('content')
<x-gos.page-hero :crumbs="[['label' => $page->name]]"
    :title="$page->name"
    :text="$page->short_description ? strip_tags($page->short_description) : ($isContact ? 'কোর্স বা পেমেন্ট নিয়ে কোনো প্রশ্ন আছে? আমাদের টিম সাহায্য করতে প্রস্তুত।' : null)" />

<section class="page-body">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="page-card">
                    @if($banner)<img src="{{ $banner }}" alt="{{ $page->name }}" class="page-banner">@endif

                    @if($isContact)
                        <div class="contact-grid">
                            @if($site['phone'])
                                <a href="tel:{{ Storefront::tel() }}" class="contact-tile"><span class="contact-tile__icon"><i class="bi bi-telephone"></i></span><span><small>Call us</small><strong>{{ $site['phone'] }}</strong></span></a>
                                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="contact-tile"><span class="contact-tile__icon" style="background:#25D366"><i class="bi bi-whatsapp"></i></span><span><small>WhatsApp</small><strong>Chat with us</strong></span></a>
                            @endif
                            @if($site['email'])
                                <a href="mailto:{{ $site['email'] }}" class="contact-tile"><span class="contact-tile__icon" style="background:#EA580C"><i class="bi bi-envelope"></i></span><span><small>Email</small><strong>{{ $site['email'] }}</strong></span></a>
                            @endif
                            @isset($site['social']['facebook'])
                                <a href="{{ $site['social']['facebook'] }}" target="_blank" rel="noopener" class="contact-tile"><span class="contact-tile__icon" style="background:#1877F2"><i class="bi bi-messenger"></i></span><span><small>Facebook</small><strong>Message our page</strong></span></a>
                            @endisset
                            <div class="contact-tile"><span class="contact-tile__icon" style="background:#0F172A"><i class="bi bi-geo-alt"></i></span><span><small>Address</small><strong>{{ $site['address'] }}</strong></span></div>
                            <div class="contact-tile"><span class="contact-tile__icon" style="background:#12B76A"><i class="bi bi-clock"></i></span><span><small>Support hours</small><strong>Sat – Thu, 10am – 8pm</strong></span></div>
                        </div>
                    @endif

                    @if(trim(strip_tags((string) $page->description)))
                        <div class="cms-content">{!! clean_html($page->description) !!}</div>
                    @elseif(!$isContact)
                        <p class="text-muted mb-0">This page is being updated. Please check back soon.</p>
                    @endif
                </article>
            </div>

            <aside class="col-lg-4">
                @if($footerPages->count())
                    <div class="side-card">
                        <h6>আরও তথ্য</h6>
                        <ul class="side-links">
                            @foreach($footerPages as $fp)
                                <li><a href="{{ route('pageView', $fp->slug) }}" class="{{ $fp->id === $page->id ? 'is-active' : '' }}">{{ $fp->slug === 'contact-us' && $fp->name === 'Contact Us' ? 'যোগাযোগ' : $fp->name }} <i class="bi bi-chevron-right"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="side-card side-cta">
                    <h5>পড়াশোনা শুরু করতে প্রস্তুত?</h5>
                    <p class="mb-3">তোমার শ্রেণি ও বিষয় বেছে নিয়ে আজই ভর্তি হও, ঘরে বসেই সব ক্লাস দেখো।</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('index') }}" class="btn btn-light">শ্রেণি ও বিষয় দেখো</a>
                        @guest
                            <a href="{{ route('customer.register') }}" class="btn btn-outline-light">রেজিস্ট্রেশন করো</a>
                        @else
                            <a href="{{ route('customer.courses') }}" class="btn btn-outline-light">আমার কোর্স</a>
                        @endguest
                    </div>
                </div>
                @if(!$isContact && $site['phone'])
                    <div class="side-card">
                        <h6>সাহায্য দরকার?</h6>
                        <a href="tel:{{ Storefront::tel() }}" class="contact-tile"><span class="contact-tile__icon"><i class="bi bi-headset"></i></span><span><small>আমাদের ফোন করুন</small><strong>{{ $site['phone'] }}</strong></span></a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
