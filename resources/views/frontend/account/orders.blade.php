@extends('frontend.account.panel')

@php
    $panel        = 'orders';
    $panelTitle   = 'অর্ডার';
    $panelTitleEn = 'Orders';
    $panelText    = 'তোমার সব অর্ডার আর পেমেন্টের অবস্থা।';
    $panelTextEn  = 'All your orders and their payment status.';
@endphp

@section('title', 'Orders | ' . \App\Support\Storefront::site()['name'])

@section('panel')
    @include('frontend.account._orders-table', ['list' => $orders])
    <p class="dash-help"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <span data-i18n="orderHelp">পেমেন্ট যাচাই হলে অর্ডারটি "নিশ্চিত" হবে, তখন কোর্সের সব ক্লাস দেখতে পারবে।</span></p>
@endsection
