@extends('frontend.account.panel')

@php
    $panel        = 'courses';
    $panelTitle   = 'আমার কোর্স';
    $panelTitleEn = 'My Courses';
    $panelText    = 'কোর্সে ক্লিক করে ক্লাসের ভিডিও দেখো।';
    $panelTextEn  = 'Open a course to watch its classes.';
@endphp

@section('title', 'My Courses | ' . \App\Support\Storefront::site()['name'])

@section('panel')
    @if($courses->isEmpty())
        @include('frontend.account._empty-courses')
    @else
        <ul class="dash-courses" data-lazy-group>
            @foreach($courses as $i => $row)
                @include('frontend.account._course-card')
            @endforeach
        </ul>
    @endif
@endsection
