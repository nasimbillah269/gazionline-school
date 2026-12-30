@extends('admin.layouts.app')
@section('title')<title>Ads Space | {{ general()->title }} Admin</title>@endsection

@section('contents')
<form method="post" action="{{ route('admin.home-ads.save') }}">
    @csrf
    <div class="adm-page-head">
        <div>
            <ul class="adm-crumbs"><li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li>Ads Space</li></ul>
            <h1>Ads Space</h1>
            <p>Ad code (Google AdSense, etc.) shown on the home page: below the hero and between the class rows.</p>
        </div>
        <div class="adm-page-head__actions">
            <a href="{{ route('index') }}" target="_blank" class="adm-btn"><i class="fa-regular fa-eye"></i> View home page</a>
            <button class="adm-btn adm-btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save ads</button>
        </div>
    </div>

    @include('admin.alerts')

    <div class="row">
        <div class="col-xl-6">
            <div class="adm-card">
                <div class="adm-card__head">
                    <strong>Below the hero</strong>
                    <label class="adm-switch"><input type="checkbox" name="hero_show" value="1" @checked(old('hero_show', $ads['hero']['show']))><span class="adm-switch__ui"></span> Show</label>
                </div>
                <div class="adm-card__body">
                    <div class="adm-field mb-0">
                        <label class="adm-label">Ad code</label>
                        <textarea class="adm-textarea font-monospace" name="hero_code" rows="11" maxlength="20000" spellcheck="false" placeholder="Paste the code from Google AdSense">{{ old('hero_code', $ads['hero']['code']) }}</textarea>
                        @error('hero_code')<div class="adm-error">{{ $message }}</div>@enderror
                        <div class="adm-hint">Shown between the hero and the "প্রিয় শিক্ষার্থী" message.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="adm-card">
                <div class="adm-card__head">
                    <strong>Between the class rows</strong>
                    <label class="adm-switch"><input type="checkbox" name="rows_show" value="1" @checked(old('rows_show', $ads['rows']['show']))><span class="adm-switch__ui"></span> Show</label>
                </div>
                <div class="adm-card__body">
                    <div class="adm-field">
                        <label class="adm-label">Ad code</label>
                        <textarea class="adm-textarea font-monospace" name="rows_code" rows="7" maxlength="20000" spellcheck="false" placeholder="Paste the code from Google AdSense">{{ old('rows_code', $ads['rows']['code']) }}</textarea>
                        @error('rows_code')<div class="adm-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="adm-field mb-0">
                        <label class="adm-label">Show after class rows</label>
                        <input type="text" class="adm-input" name="rows_after" value="{{ old('rows_after', implode(', ', $ads['rows']['after'])) }}" maxlength="60" placeholder="2, 6">
                        @error('rows_after')<div class="adm-error">{{ $message }}</div>@enderror
                        <div class="adm-hint">Row numbers, separated by commas. <code>2, 6</code> = one ad after the 2nd class row and one after the 6th. Current rows:
                            @foreach($classes as $i => $name)<span class="adm-badge adm-badge--plain">{{ $i + 1 }}. {{ $name }}</span> @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="adm-hint">The ad above the footer is set in <a href="{{ route('admin.footer-ad') }}">Footer Ad</a>. Google shows no ads on localhost, only a light "বিজ্ঞাপনের জায়গা" frame.</div>
</form>
@endsection
