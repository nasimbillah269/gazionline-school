@extends('admin.layouts.app')
@section('title')<title>Home Hero | {{ general()->title }} Admin</title>@endsection

@push('css')
<style>
    /* Show the photo whole on the hero's light-blue background, so a transparent cutout looks as it will on the site */
    .hero-upload img, .hero-upload .adm-upload__empty { aspect-ratio: 3 / 2; object-fit: contain; background: #E3EEF6; }
</style>
@endpush

@section('contents')
<form method="post" action="{{ route('admin.home-hero.save') }}" enctype="multipart/form-data">
    @csrf
    <div class="adm-page-head">
        <div>
            <ul class="adm-crumbs"><li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li>Home Hero</li></ul>
            <h1>Home page hero</h1>
            <p>The title, text, button and photo at the top of the home page. A field left empty shows the default text.</p>
        </div>
        <div class="adm-page-head__actions">
            <a href="{{ route('index') }}" target="_blank" class="adm-btn"><i class="fa-regular fa-eye"></i> View home page</a>
            <button class="adm-btn adm-btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save hero</button>
        </div>
    </div>

    @include('admin.alerts')

    <div class="row">
        <div class="col-xl-8">
            <div class="adm-card">
                <div class="adm-card__head"><strong>Text</strong></div>
                <div class="adm-card__body">
                    <div class="row">
                        <div class="col-md-6 adm-field">
                            <label class="adm-label">Title (বাংলা)</label>
                            <input type="text" class="adm-input" name="title" value="{{ old('title', $hero['title']) }}" maxlength="150" placeholder="{{ $defaults['title'] }}">
                            @error('title')<div class="adm-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 adm-field">
                            <label class="adm-label">Title (English)</label>
                            <input type="text" class="adm-input" name="title_en" value="{{ old('title_en', $hero['title_en']) }}" maxlength="150" placeholder="Same as the Bangla title">
                            @error('title_en')<div class="adm-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 adm-field">
                            <label class="adm-label">Description (বাংলা)</label>
                            <textarea class="adm-textarea" name="text" rows="6" maxlength="1500">{{ old('text', $hero['text']) }}</textarea>
                            @error('text')<div class="adm-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 adm-field">
                            <label class="adm-label">Description (English)</label>
                            <textarea class="adm-textarea" name="text_en" rows="6" maxlength="1500">{{ old('text_en', $hero['text_en']) }}</textarea>
                            @error('text_en')<div class="adm-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="adm-hint m-0">Each line of the description is shown as a paragraph; put the English of each paragraph on the same line number. The English text is shown when a visitor switches the site language to English.</div>
                </div>
            </div>

            <div class="adm-card">
                <div class="adm-card__head">
                    <strong>Button</strong>
                    <label class="adm-switch"><input type="checkbox" name="show_button" value="1" @checked(old('show_button', $hero['show_button']))><span class="adm-switch__ui"></span> Show button</label>
                </div>
                <div class="adm-card__body">
                    <div class="row">
                        <div class="col-md-6 adm-field">
                            <label class="adm-label">Button text (বাংলা)</label>
                            <input type="text" class="adm-input" name="button" value="{{ old('button', $hero['button']) }}" maxlength="60" placeholder="{{ $defaults['button'] }}">
                            @error('button')<div class="adm-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 adm-field">
                            <label class="adm-label">Button text (English)</label>
                            <input type="text" class="adm-input" name="button_en" value="{{ old('button_en', $hero['button_en']) }}" maxlength="60" placeholder="{{ $defaults['button_en'] }}">
                            @error('button_en')<div class="adm-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="adm-field mb-0">
                        <label class="adm-label">Button link</label>
                        <input type="text" class="adm-input" name="button_link" value="{{ old('button_link', $hero['button_link']) }}" maxlength="255" placeholder="/courses or https://...">
                        @error('button_link')<div class="adm-error">{{ $message }}</div>@enderror
                        <div class="adm-hint">Leave empty to scroll down to the first class's courses on the home page.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="adm-card">
                <div class="adm-card__head"><strong>Photo</strong></div>
                <div class="adm-card__body">
                    <label class="adm-upload hero-upload">
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" id="heroImageInput">
                        <img src="{{ asset($hero['image']) }}" alt="" id="heroImagePreview">
                        <span class="adm-upload__change"><i class="fa-solid fa-camera"></i> Change</span>
                    </label>
                    @error('image')<div class="adm-error">{{ $message }}</div>@enderror
                    <div class="adm-hint">JPG, PNG or WebP, up to 4MB. A PNG or WebP with a transparent background, about 1500×1000, looks best: the people stand on the bottom edge of the hero.</div>
                    @if(str_starts_with($hero['image'], 'medies/home/'))
                        <label class="adm-switch mt-2"><input type="checkbox" name="remove_image" value="1"><span class="adm-switch__ui"></span> Use the default photo</label>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('js')
<script>
document.getElementById('heroImageInput').addEventListener('change', function () {
    var file = this.files && this.files[0];
    if (!file) { return; }
    var reader = new FileReader();
    reader.onload = function (ev) { document.getElementById('heroImagePreview').src = ev.target.result; };
    reader.readAsDataURL(file);
});
</script>
@endpush
