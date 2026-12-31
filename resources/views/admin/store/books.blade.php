@extends('admin.layouts.app')
@php use App\Support\Storefront; @endphp
@section('title')<title>Store | {{ general()->title }} Admin</title>@endsection

@section('contents')
<div class="adm-page-head">
    <div>
        <ul class="adm-crumbs"><li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li>Store</li></ul>
        <h1>Store</h1>
        <p>Add, edit or hide the books on the website's স্টোর page. Book orders arrive in Order Management with the delivery address.</p>
    </div>
    <div class="adm-page-head__actions">
        <a href="{{ route('store') }}" target="_blank" class="adm-btn"><i class="fa-regular fa-eye"></i> View on website</a>
        <a href="{{ route('admin.store.categories') }}" class="adm-btn"><i class="fa-solid fa-shapes"></i> Categories</a>
    </div>
</div>

@include('admin.alerts')

<div class="row">
    <div class="col-xl-4">
        <div class="adm-card" id="bookFormCard">
            <div class="adm-card__head"><h3 class="adm-card__title"><i class="fa-solid fa-plus"></i> <span data-form-title>Add book</span></h3></div>
            <form method="post" action="{{ route('admin.store.books.store') }}" enctype="multipart/form-data" class="adm-card__body" id="bookForm" data-store="{{ route('admin.store.books.store') }}">
                @csrf
                <div class="d-flex align-items-center mb-3" style="gap:1rem">
                    <label class="adm-upload adm-upload--square" style="width:96px;flex-shrink:0">
                        <input type="file" name="image" accept="image/*" id="bImage">
                        <img src="" alt="" id="bImagePreview" hidden>
                        <span class="adm-upload__empty" id="bImageEmpty" style="padding:.25rem"><i class="fa-regular fa-image" style="font-size:1.2rem"></i><small>Cover</small></span>
                    </label>
                    <div class="adm-hint m-0">Book cover photo <span class="req" data-image-req>*</span>. JPG, PNG or WEBP, up to 4 MB. Shown whole, never cropped.</div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bTitle">Book name <span class="req">*</span></label>
                    <input type="text" class="adm-input" id="bTitle" name="title" value="{{ old('title') }}" required maxlength="220" placeholder="e.g. English For Today">
                </div>
                <div class="row">
                    <div class="col-6 adm-field">
                        <label class="adm-label" for="bAuthor">Author (লেখক)</label>
                        <input type="text" class="adm-input" id="bAuthor" name="author" value="{{ old('author') }}" maxlength="150">
                    </div>
                    <div class="col-6 adm-field">
                        <label class="adm-label" for="bPublisher">Publisher (প্রকাশনী)</label>
                        <input type="text" class="adm-input" id="bPublisher" name="publisher" value="{{ old('publisher') }}" maxlength="150">
                    </div>
                    <div class="col-4 adm-field">
                        <label class="adm-label" for="bEdition">Edition</label>
                        <input type="text" class="adm-input" id="bEdition" name="edition" value="{{ old('edition') }}" maxlength="80" placeholder="২০২৬">
                    </div>
                    <div class="col-4 adm-field">
                        <label class="adm-label" for="bPages">Pages</label>
                        <input type="number" class="adm-input" id="bPages" name="pages" value="{{ old('pages') }}" min="1">
                    </div>
                    <div class="col-4 adm-field">
                        <label class="adm-label" for="bLanguage">Language</label>
                        <input type="text" class="adm-input" id="bLanguage" name="language" value="{{ old('language', 'বাংলা') }}" maxlength="50">
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bShort">Short description</label>
                    <input type="text" class="adm-input" id="bShort" name="short_description" value="{{ old('short_description') }}" maxlength="500" placeholder="One line under the title on the book page">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bDesc">Details (বইটি সম্পর্কে)</label>
                    <textarea class="adm-textarea" id="bDesc" name="description" rows="5" maxlength="20000">{{ old('description') }}</textarea>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bFeatures">Features (বইটির অনন্য বৈশিষ্ট্য)</label>
                    <textarea class="adm-textarea" id="bFeatures" name="features" rows="4" maxlength="5000" placeholder="One feature per line">{{ old('features') }}</textarea>
                </div>
                <div class="adm-field">
                    <label class="adm-label">FAQ (সচরাচর জিজ্ঞাসা)</label>
                    <div data-faq-list></div>
                    <button type="button" class="adm-btn adm-btn--sm" data-faq-add><i class="fa-solid fa-plus"></i> Add question</button>
                    <template data-faq-template>
                        <div class="mb-2 p-2" style="border:1px solid var(--a-border, #e4e7ec);border-radius:8px" data-faq-row>
                            <div class="d-flex mb-1" style="gap:.4rem">
                                <input type="text" class="adm-input" name="faq_q[]" maxlength="300" placeholder="প্রশ্ন, e.g. বইটি কাদের জন্য?">
                                <button type="button" class="adm-btn adm-btn--sm adm-btn--icon adm-btn--danger" title="Remove" data-faq-remove><i class="fa-regular fa-trash-can"></i></button>
                            </div>
                            <textarea class="adm-textarea" name="faq_a[]" rows="2" maxlength="3000" placeholder="উত্তর"></textarea>
                        </div>
                    </template>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bSlug">Slug (URL)</label>
                    <input type="text" class="adm-input" id="bSlug" name="slug" value="{{ old('slug') }}" maxlength="250" placeholder="auto from name">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bCategory">Category</label>
                    <select class="adm-select" id="bCategory" name="category_id">
                        <option value="">— No category (অন্যান্য বই) —</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', request('category')) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @if($categories->isEmpty())<div class="adm-hint"><a href="{{ route('admin.store.categories') }}">Add categories</a> to group books on the store page.</div>@endif
                </div>
                <div class="row">
                    <div class="col-4 adm-field">
                        <label class="adm-label" for="bOld">Regular price (৳)</label>
                        <input type="number" class="adm-input" id="bOld" name="old_price" value="{{ old('old_price') }}" min="0" step="1" placeholder="optional">
                    </div>
                    <div class="col-4 adm-field">
                        <label class="adm-label" for="bOff">Discount (%)</label>
                        {{-- Not saved: it only fills in the price from the regular price --}}
                        <input type="number" class="adm-input" id="bOff" value="" min="0" max="100" step="1" placeholder="0">
                    </div>
                    <div class="col-4 adm-field">
                        <label class="adm-label" for="bPrice">Price (৳) <span class="req">*</span></label>
                        <input type="number" class="adm-input" id="bPrice" name="price" value="{{ old('price') }}" required min="0" step="1">
                    </div>
                </div>
                <div class="adm-hint mt-n2 mb-3" data-discount-hint></div>
                <div class="adm-field">
                    <label class="adm-label" for="bAffiliate">Affiliate link</label>
                    <input type="url" class="adm-input" id="bAffiliate" name="affiliate_link" value="{{ old('affiliate_link') }}" maxlength="1000" placeholder="https://www.rokomari.com/book/...">
                    <div class="adm-hint">With a link, "বইটি কিনুন" opens that shop and the book cannot be ordered here. Leave empty to take orders on this site.</div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="bSort">Sort order</label>
                    <input type="number" class="adm-input" id="bSort" name="sort" value="{{ old('sort', 0) }}">
                </div>
                <label class="adm-switch mb-3"><input type="checkbox" name="status" value="1" id="bStatus" checked><span class="adm-switch__ui"></span> Active (shown on website)</label>
                <div class="d-flex" style="gap:.5rem">
                    <button class="adm-btn adm-btn--primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    <button class="adm-btn" type="button" data-reset hidden>Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="adm-toolbar">
            <nav class="adm-tabs">
                <a href="{{ route('admin.store.books') }}" class="{{ !request('status') ? 'is-active' : '' }}">All <em>{{ $counts['all'] }}</em></a>
                <a href="{{ route('admin.store.books', ['status' => 'active']) }}" class="{{ request('status') === 'active' ? 'is-active' : '' }}">Active <em>{{ $counts['active'] }}</em></a>
                <a href="{{ route('admin.store.books', ['status' => 'draft']) }}" class="{{ request('status') === 'draft' ? 'is-active' : '' }}">Hidden <em>{{ $counts['draft'] }}</em></a>
            </nav>
            <form method="get" action="{{ route('admin.store.books') }}" class="d-flex flex-wrap" style="gap:.5rem">
                @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <select name="category" class="adm-select adm-select--sm" style="width:170px" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <div class="adm-search" style="width:240px">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search books…" style="height:36px">
                </div>
            </form>
        </div>

        <div class="adm-card">
            @if($books->isEmpty())
                <div class="adm-empty"><i class="fa-solid fa-book"></i><h5>No books yet</h5><p>Add your first book using the form.</p></div>
            @else
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead><tr><th>Book</th><th>Category</th><th class="num">Price</th><th class="num">Orders</th><th>Status</th><th class="actions">Actions</th></tr></thead>
                        <tbody>
                            @foreach($books as $book)
                                <tr>
                                    <td style="min-width:220px"><div class="adm-cell">
                                        @if($book->imageUrl())<img src="{{ $book->imageUrl() }}" class="adm-thumb" alt="" style="object-fit:contain;background:#f2f4f7">@else<span class="adm-thumb"><i class="fa-solid fa-book"></i></span>@endif
                                        <div><strong><a href="{{ $book->url() }}" target="_blank">{{ $book->title }}</a></strong>@if($book->author)<small>{{ $book->author }}</small>@endif</div>
                                    </div></td>
                                    <td>{{ $book->category->name ?? '—' }}</td>
                                    <td class="num"><b>{{ Storefront::money($book->price) }}</b>@if($book->old_price > $book->price)<small class="d-block text-muted"><s>{{ Storefront::money($book->old_price) }}</s></small>@endif</td>
                                    <td class="num">{{ $book->sales_count }}</td>
                                    <td><span class="adm-badge adm-badge--{{ $book->status === 'active' ? 'active' : 'draft' }}">{{ $book->status === 'active' ? 'Active' : 'Hidden' }}</span></td>
                                    <td class="actions">
                                        <button type="button" class="adm-btn adm-btn--sm adm-btn--icon" title="Edit" data-edit="{{ json_encode(['url' => route('admin.store.books.update', $book), 'title' => $book->title, 'slug' => $book->slug, 'category_id' => $book->category_id, 'author' => $book->author, 'publisher' => $book->publisher, 'edition' => $book->edition, 'pages' => $book->pages, 'language' => $book->language, 'short_description' => $book->short_description, 'description' => html_entity_decode(strip_tags((string) $book->description), ENT_QUOTES), 'features' => implode("\n", $book->features ?: []), 'faqs' => $book->faqs ?: [], 'price' => $book->price, 'old_price' => $book->old_price ?: '', 'affiliate_link' => $book->affiliate_link ?: '', 'sort' => $book->sort, 'status' => $book->status === 'active', 'image' => $book->imageUrl()]) }}"><i class="fa-regular fa-pen-to-square"></i></button>
                                        <form method="post" action="{{ route('admin.store.books.destroy', $book) }}">@csrf<button class="adm-btn adm-btn--sm adm-btn--icon adm-btn--danger" title="Delete" data-confirm="Delete book “{{ $book->title }}”?"><i class="fa-regular fa-trash-can"></i></button></form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="adm-pager">
                    <span>Showing {{ $books->firstItem() }}–{{ $books->lastItem() }} of {{ $books->total() }} books</span>
                    {{ $books->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
(function ($) {
    var $f = $('#bookForm');
    if (!$f.length) { return; }
    function image(src) {
        $('#bImagePreview').attr('src', src || '').prop('hidden', !src);
        $('#bImageEmpty').toggle(!src);
    }
    $('#bImage').on('change', function () {
        var file = this.files && this.files[0]; if (!file) { return; }
        var r = new FileReader(); r.onload = function (e) { image(e.target.result); }; r.readAsDataURL(file);
    });
    // FAQ rows: question + answer, add / remove
    function faqRow(q, a) {
        var $row = $($('[data-faq-template]').html());
        $row.find('[name="faq_q[]"]').val(q || ''); $row.find('[name="faq_a[]"]').val(a || '');
        $('[data-faq-list]').append($row);
    }
    function faqs(list) { $('[data-faq-list]').empty(); (list || []).forEach(function (f) { faqRow(f.q, f.a); }); }
    $('[data-faq-add]').on('click', function () { faqRow(); $('[data-faq-list] [name="faq_q[]"]').last().trigger('focus'); });
    $(document).on('click', '[data-faq-remove]', function () { $(this).closest('[data-faq-row]').remove(); });
    faqs([]);

    // Discount shown to customers, worked out the same way as on the website.
    // Typing a discount % fills in the price from the regular price; typing a price updates the %.
    function discountHint(fromPercent) {
        var price = parseFloat($('#bPrice').val()), regular = parseFloat($('#bOld').val());
        var $hint = $('[data-discount-hint]');
        if (!fromPercent) {
            $('#bOff').val(price >= 0 && regular > price ? Math.round((1 - price / regular) * 100) : '');
        }
        if (price >= 0 && regular > price) {
            var off = Math.round((1 - price / regular) * 100);
            $hint.html('<b style="color:#12B76A">' + off + '% off</b> (saves ৳' + (regular - price) + '). Shown as "' + off + '% ছাড়" on the website.');
        } else if (regular > 0 && price > regular) {
            $hint.html('<span style="color:#F04438">Regular price is lower than the price, so no discount is shown.</span>');
        } else {
            $hint.text('Enter a regular price, then either a discount % or the price.');
        }
    }
    $('#bPrice').on('input', function () { discountHint(false); });
    $('#bOff').on('input', function () {
        var regular = parseFloat($('#bOld').val()), off = parseFloat(this.value);
        if (regular > 0 && off >= 0 && off <= 100) {
            $('#bPrice').val(Math.round(regular * (1 - off / 100)));
        }
        discountHint(true);
    });
    // A new regular price keeps the discount % typed and works out the price again
    $('#bOld').on('input', function () {
        var regular = parseFloat(this.value), off = parseFloat($('#bOff').val());
        if (regular > 0 && off > 0 && off <= 100) {
            $('#bPrice').val(Math.round(regular * (1 - off / 100)));
            discountHint(true);
        } else {
            discountHint(false);
        }
    });
    discountHint(false);

    $('[data-edit]').on('click', function () {
        var d = $(this).data('edit');
        $f.attr('action', d.url);
        $('#bTitle').val(d.title); $('#bSlug').val(d.slug); $('#bCategory').val(d.category_id || ''); $('#bAuthor').val(d.author); $('#bPublisher').val(d.publisher);
        $('#bEdition').val(d.edition); $('#bPages').val(d.pages); $('#bLanguage').val(d.language); $('#bShort').val(d.short_description); $('#bDesc').val(d.description);
        $('#bFeatures').val(d.features); faqs(d.faqs); 
        $('#bPrice').val(d.price); $('#bOld').val(d.old_price); $('#bAffiliate').val(d.affiliate_link || ''); discountHint(); $('#bSort').val(d.sort); $('#bStatus').prop('checked', !!d.status);
        $('#bImage').val(''); image(d.image); $('[data-image-req]').hide();
        $('[data-form-title]').text('Edit book'); $('[data-reset]').prop('hidden', false);
        $('html, body').animate({ scrollTop: $('#bookFormCard').offset().top - 100 }, 250);
        $('#bTitle').trigger('focus');
    });
    $('[data-reset]').on('click', function () {
        $f.attr('action', $f.data('store'))[0].reset(); image(null); faqs([]); discountHint(); $('[data-image-req]').show();
        $('[data-form-title]').text('Add book'); $(this).prop('hidden', true);
    });
})(jQuery);
</script>
@endpush
