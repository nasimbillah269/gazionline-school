@extends('frontend.layouts.app')

@section('title', 'Student Login | ' . \App\Support\Storefront::site()['name'])
@section('html_lang', 'bn')
@section('body_class', 'gos-home')
@push('css')<meta name="robots" content="noindex, nofollow">@endpush

@section('content')
<x-gos.page-hero :crumbs="[['label' => 'লগইন', 'en' => 'Login']]"
    title="শিক্ষার্থী লগইন" title-en="Student login"
    text="লগইন করে তোমার কেনা কোর্স ও সব ক্লাসের ভিডিও দেখো।"
    text-en="Log in to see the courses you bought and watch all your classes." />

<section class="auth">
    <div class="container">
        <div class="auth__card">
            <div class="auth__tabs">
                <a class="is-active" href="{{ route('customer.login') }}" aria-current="page" data-i18n="login">লগইন</a>
                <a href="{{ route('customer.register') }}" data-i18n="register">রেজিস্ট্রেশন</a>
            </div>

            <form class="auth__form" method="post" action="{{ route('customer.login.post') }}" novalidate>
                @csrf
                @error('login')
                    <p class="auth__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>
                @enderror

                <label for="loginId" data-i18n="loginId">মোবাইল নম্বর অথবা ইমেইল</label>
                <div class="auth__field">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <input type="text" id="loginId" name="login" value="{{ old('login') }}" placeholder="01XXXXXXXXX" required autocomplete="username" autofocus>
                </div>

                <label for="loginPass" data-i18n="password">পাসওয়ার্ড</label>
                <div class="auth__field">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                    <input type="password" id="loginPass" name="password" required autocomplete="current-password">
                    <button class="auth__eye" type="button" data-toggle-password="loginPass" aria-label="Show password"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
                </div>
                @error('password')<small class="auth__hint auth__hint--error">{{ $message }}</small>@enderror

                <label class="auth__check">
                    <input type="checkbox" name="remember" value="1" checked>
                    <span data-i18n="remember">আমাকে লগইন রাখো</span>
                </label>

                <button class="gos-button auth__submit" type="submit">
                    <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><span data-i18n="login">লগইন</span>
                </button>
            </form>

            <div class="auth__foot">
                <p><span data-i18n="noAccount">অ্যাকাউন্ট নেই?</span> <a href="{{ route('customer.register') }}" data-i18n="registerNow">এখনই রেজিস্ট্রেশন করো</a></p>
                <p class="auth__small" data-i18n="forgotText">পাসওয়ার্ড ভুলে গেলে আমাদের সাথে যোগাযোগ করো, আমরা সাহায্য করব।</p>
            </div>
        </div>
    </div>
</section>
@endsection
