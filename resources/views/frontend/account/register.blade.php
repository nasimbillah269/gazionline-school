@extends('frontend.layouts.app')

@section('title', 'Student Registration | ' . \App\Support\Storefront::site()['name'])
@section('html_lang', 'bn')
@section('body_class', 'gos-home')
@push('css')<meta name="robots" content="noindex, nofollow">@endpush

@section('content')
<x-gos.page-hero :crumbs="[['label' => 'রেজিস্ট্রেশন', 'en' => 'Registration']]"
    title="শিক্ষার্থী রেজিস্ট্রেশন" title-en="Student registration"
    text="একটি অ্যাকাউন্ট খুলে পছন্দের কোর্সে ভর্তি হও। ভর্তির পর তোমার ড্যাশবোর্ড থেকে সব ক্লাস দেখতে পারবে।"
    text-en="Create an account and enrol in the courses you want. After enrolling, watch every class from your dashboard." />

<section class="auth">
    <div class="container">
        <div class="auth__card">
            <div class="auth__tabs">
                <a href="{{ route('customer.login') }}" data-i18n="login">লগইন</a>
                <a class="is-active" href="{{ route('customer.register') }}" aria-current="page" data-i18n="register">রেজিস্ট্রেশন</a>
            </div>

            <form class="auth__form" method="post" action="{{ route('customer.register.post') }}" novalidate>
                @csrf
                @if($errors->any())
                    <p class="auth__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <span data-i18n="fixErrors">নিচের তথ্যগুলো ঠিক করে আবার চেষ্টা করো।</span></p>
                @endif

                <label for="regName" data-i18n="fullName">পূর্ণ নাম</label>
                <div class="auth__field @error('name') is-invalid @enderror">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <input type="text" id="regName" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" autofocus>
                </div>
                @error('name')<small class="auth__hint auth__hint--error">{{ $message }}</small>@enderror

                <label for="regMobile" data-i18n="mobile">মোবাইল নম্বর</label>
                <div class="auth__field @error('mobile') is-invalid @enderror">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <input type="tel" id="regMobile" name="mobile" value="{{ old('mobile') }}" placeholder="01XXXXXXXXX" required autocomplete="tel">
                </div>
                @error('mobile')<small class="auth__hint auth__hint--error">{{ $message }}</small>@enderror

                <label for="regEmail" data-i18n="email">ইমেইল</label>
                <div class="auth__field @error('email') is-invalid @enderror">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <input type="email" id="regEmail" name="email" value="{{ old('email') }}" placeholder="example@gmail.com" required autocomplete="email">
                </div>
                @error('email')<small class="auth__hint auth__hint--error">{{ $message }}</small>@enderror

                <label for="regPass" data-i18n="password">পাসওয়ার্ড</label>
                <div class="auth__field @error('password') is-invalid @enderror">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                    <input type="password" id="regPass" name="password" required minlength="6" autocomplete="new-password">
                    <button class="auth__eye" type="button" data-toggle-password="regPass" aria-label="Show password"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
                </div>
                @error('password')
                    <small class="auth__hint auth__hint--error">{{ $message }}</small>
                @else
                    <small class="auth__hint" data-i18n="pwHint">কমপক্ষে ৬ অক্ষর</small>
                @enderror

                <label for="regPass2" data-i18n="pwConfirm">পাসওয়ার্ড আবার লেখো</label>
                <div class="auth__field">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                    <input type="password" id="regPass2" name="password_confirmation" required autocomplete="new-password">
                </div>

                <button class="gos-button auth__submit" type="submit">
                    <i class="fa-solid fa-user-plus" aria-hidden="true"></i><span data-i18n="createAccount">অ্যাকাউন্ট তৈরি করো</span>
                </button>
            </form>

            <div class="auth__foot">
                <p><span data-i18n="haveAccount">আগে থেকেই অ্যাকাউন্ট আছে?</span> <a href="{{ route('customer.login') }}" data-i18n="loginNow">লগইন করো</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
