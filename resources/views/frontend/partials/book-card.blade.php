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

@once
    @push('css')
    <style>
        /* Book card = subject card + price; square cover plus name and price below */
        .subject-card.book-card { height: 100%; aspect-ratio: auto; color: inherit; text-decoration: none; background: #fff; }
        .book-card .subject-card__cover { aspect-ratio: 1 / 1; flex: none; }
        .book-card .subject-card__name { display: block; -webkit-line-clamp: unset; }
        .book-card__price { display: block; margin-top: 4px; }
        .book-card__price strong { color: var(--gos-orange, #d04412); font-weight: 600; }
        .book-card__price del { margin-left: 6px; color: var(--gos-text-muted, #5d6b78); font-size: .88em; }
        .book-card__off { position: absolute; top: 10px; right: 10px; z-index: 1; padding: 2px 10px; border-radius: 20px; background: var(--gos-orange, #d04412); color: #fff; font-size: .8rem; }
    </style>
    @endpush
@endonce
