@extends('frontend.account.panel')

@php
    $panel        = 'password';
    $panelTitle   = 'পাসওয়ার্ড পরিবর্তন';
    $panelTitleEn = 'Change password';
    $panelText    = 'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।';
    $panelTextEn  = 'Your new password needs at least 6 characters.';
@endphp

@section('title', 'Change password | ' . \App\Support\Storefront::site()['name'])

@section('panel')
    <form class="dash-form" method="post" action="{{ route('customer.password') }}">
        @csrf
        <label for="pwCurrent" data-i18n="pwCurrent">বর্তমান পাসওয়ার্ড</label>
        <input type="password" id="pwCurrent" name="current_password" required autocomplete="current-password" class="@error('current_password', 'password') is-invalid @enderror">
        @error('current_password', 'password')<small class="dash-form__error">{{ $message }}</small>@enderror

        <label for="pwNew" data-i18n="pwNew">নতুন পাসওয়ার্ড</label>
        <input type="password" id="pwNew" name="password" required minlength="6" autocomplete="new-password" class="@error('password', 'password') is-invalid @enderror">
        @error('password', 'password')<small class="dash-form__error">{{ $message }}</small>@enderror

        <label for="pwConfirm" data-i18n="pwConfirm">নতুন পাসওয়ার্ড আবার লেখো</label>
        <input type="password" id="pwConfirm" name="password_confirmation" required autocomplete="new-password">

        <button type="submit" class="gos-button"><i class="fa-solid fa-key" aria-hidden="true"></i><span data-i18n="pwSave">পাসওয়ার্ড পরিবর্তন করো</span></button>
    </form>
@endsection
