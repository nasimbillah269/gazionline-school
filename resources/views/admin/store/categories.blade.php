@extends('admin.layouts.app')
@section('title')<title>Store Categories | {{ general()->title }} Admin</title>@endsection

@section('contents')
<div class="adm-page-head">
    <div>
        <ul class="adm-crumbs"><li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li><a href="{{ route('admin.store.books') }}">Store</a></li><li>Categories</li></ul>
        <h1>Store Categories</h1>
        <p>Headings on the website's স্টোর page. Each book is listed under its category; books with no category show under “অন্যান্য বই”.</p>
    </div>
    <div class="adm-page-head__actions">
        <a href="{{ route('store') }}" target="_blank" class="adm-btn"><i class="fa-regular fa-eye"></i> View on website</a>
        <a href="{{ route('admin.store.books') }}" class="adm-btn adm-btn--primary"><i class="fa-solid fa-book"></i> Books</a>
    </div>
</div>

@include('admin.alerts')

<div class="row">
    <div class="col-xl-4">
        <div class="adm-card" id="catFormCard">
            <div class="adm-card__head"><h3 class="adm-card__title"><i class="fa-solid fa-plus"></i> <span data-form-title>Add category</span></h3></div>
            <form method="post" action="{{ route('admin.store.categories.store') }}" class="adm-card__body" id="catForm" data-store="{{ route('admin.store.categories.store') }}">
                @csrf
                <div class="adm-field">
                    <label class="adm-label" for="cName">Name <span class="req">*</span></label>
                    <input type="text" class="adm-input" id="cName" name="name" value="{{ old('name') }}" required maxlength="150" placeholder="e.g. ইংরেজি">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="cSlug">Slug</label>
                    <input type="text" class="adm-input" id="cSlug" name="slug" value="{{ old('slug') }}" maxlength="180" placeholder="e.g. english">
                    <div class="adm-hint">English letters, numbers and dashes, used in the page link (/store#store-english). Leave empty to make it from the name.</div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="cSort">Sort order</label>
                    <input type="number" class="adm-input" id="cSort" name="sort" value="{{ old('sort', 0) }}">
                    <div class="adm-hint">Smaller numbers come first on the page.</div>
                </div>
                <label class="adm-switch mb-3"><input type="checkbox" name="status" value="1" id="cStatus" checked><span class="adm-switch__ui"></span> Active</label>
                <div class="d-flex" style="gap:.5rem">
                    <button class="adm-btn adm-btn--primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    <button class="adm-btn" type="button" data-reset hidden>Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="adm-card">
            <div class="adm-card__head"><h3 class="adm-card__title"><i class="fa-solid fa-shapes"></i> All categories <span class="adm-badge adm-badge--plain">{{ $categories->count() }}</span></h3></div>
            @if($categories->isEmpty())
                <div class="adm-empty"><i class="fa-solid fa-shapes"></i><h5>No categories yet</h5><p>Add your first category using the form.</p></div>
            @else
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead><tr><th>Category</th><th>Slug</th><th class="num">Books</th><th class="num">Order</th><th>Status</th><th class="actions">Actions</th></tr></thead>
                        <tbody>
                            @foreach($categories as $cat)
                                <tr>
                                    <td><strong>{{ $cat->name }}</strong></td>
                                    <td class="adm-mono text-muted">{{ $cat->slug }}</td>
                                    <td class="num"><a href="{{ route('admin.store.books', ['category' => $cat->id]) }}">{{ $cat->books_count }}</a></td>
                                    <td class="num">{{ $cat->sort }}</td>
                                    <td><span class="adm-badge adm-badge--{{ $cat->status ? 'active' : 'draft' }}">{{ $cat->status ? 'Active' : 'Hidden' }}</span></td>
                                    <td class="actions">
                                        <button type="button" class="adm-btn adm-btn--sm adm-btn--icon" title="Edit" data-edit="{{ json_encode(['url' => route('admin.store.categories.update', $cat), 'name' => $cat->name, 'slug' => $cat->slug, 'sort' => $cat->sort, 'status' => $cat->status]) }}"><i class="fa-regular fa-pen-to-square"></i></button>
                                        <form method="post" action="{{ route('admin.store.categories.destroy', $cat) }}">@csrf<button class="adm-btn adm-btn--sm adm-btn--icon adm-btn--danger" title="Delete" data-confirm="Delete category “{{ $cat->name }}”? Its {{ $cat->books_count }} book(s) will show under “অন্যান্য বই”."><i class="fa-regular fa-trash-can"></i></button></form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
(function ($) {
    var $f = $('#catForm');
    $('[data-edit]').on('click', function () {
        var d = $(this).data('edit');
        $f.attr('action', d.url);
        $('#cName').val(d.name); $('#cSlug').val(d.slug); $('#cSort').val(d.sort); $('#cStatus').prop('checked', !!d.status);
        $('[data-form-title]').text('Edit category'); $('[data-reset]').prop('hidden', false);
        $('html, body').animate({ scrollTop: $('#catFormCard').offset().top - 100 }, 250);
        $('#cName').trigger('focus');
    });
    $('[data-reset]').on('click', function () {
        $f.attr('action', $f.data('store'))[0].reset();
        $('[data-form-title]').text('Add category'); $(this).prop('hidden', true);
    });
})(jQuery);
</script>
@endpush
