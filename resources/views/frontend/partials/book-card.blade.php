{{-- One book: same card as the home page subjects, with the price under the name. Needs $book and $i. --}}
@php($bookMoney = fn ($n) => '৳' . en2bnNumber(number_format((float) $n)))
<a class="subject-card book-card subject-card--{{ ['english', 'math', 'science', 'bangla', 'ict', 'general-knowledge'][$i % 6] }}" href="{{ $book->url() }}" title="{{ $book->title }}">
    <span class="subject-card__cover">
        @if($book->discountPercent())
            <span class="book-card__off">{{ en2bnNumber($book->discountPercent()) }}% ছাড়</span>
        @endif
        @if($book->imageUrl())
            <img src="{{ $book->imageUrl() }}" alt="{{ $book->title }}" width="600" height="600" loading="lazy" decoding="async">
        @else
            <i class="fa-solid fa-book" aria-hidden="true"></i>
        @endif
    </span>
    <span class="subject-card__name">
        {{ $book->title }}
        <span class="book-card__price">
            <strong>{{ $bookMoney($book->price) }}</strong>
            @if($book->old_price > $book->price)<del>{{ $bookMoney($book->old_price) }}</del>@endif
        </span>
    </span>
</a>
