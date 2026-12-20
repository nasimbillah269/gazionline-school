@extends('frontend.account.panel')

@php
    $panel        = 'profile';
    $panelTitle   = 'প্রোফাইল';
    $panelTitleEn = 'Profile';
    $panelText    = 'তোমার নাম, মোবাইল নম্বর আর ইমেইল আপডেট করো।';
    $panelTextEn  = 'Update your name, mobile number and email.';
@endphp

@section('title', 'Profile | ' . \App\Support\Storefront::site()['name'])

@section('panel')
    <form class="dash-form" method="post" action="{{ route('customer.profile.post') }}">
        @csrf
        <div class="dash-form__row">
            <div>
                <label for="pName" data-i18n="fullName">পূর্ণ নাম</label>
                <input type="text" id="pName" name="name" value="{{ old('name', $user->name) }}" required maxlength="100" autocomplete="name" class="@error('name', 'profile') is-invalid @enderror">
                @error('name', 'profile')<small class="dash-form__error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label for="pMobile" data-i18n="mobile">মোবাইল নম্বর</label>
                <input type="tel" id="pMobile" name="mobile" value="{{ old('mobile', $user->mobile) }}" required autocomplete="tel" placeholder="01XXXXXXXXX" class="@error('mobile', 'profile') is-invalid @enderror">
                @error('mobile', 'profile')<small class="dash-form__error">{{ $message }}</small>@enderror
            </div>
        </div>

        <label for="pEmail" data-i18n="email">ইমেইল</label>
        <input type="email" id="pEmail" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="@error('email', 'profile') is-invalid @enderror">
        @error('email', 'profile')<small class="dash-form__error">{{ $message }}</small>@enderror

        <label for="pAddress" data-i18n="fieldAddress">ঠিকানা (ঐচ্ছিক)</label>
        <textarea id="pAddress" name="address_line1" rows="3" maxlength="500" autocomplete="street-address">{{ old('address_line1', $user->address_line1) }}</textarea>
        @error('address_line1', 'profile')<small class="dash-form__error">{{ $message }}</small>@enderror

        <button type="submit" class="gos-button"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span data-i18n="saveProfile">সেভ করো</span></button>
    </form>
@endsection
