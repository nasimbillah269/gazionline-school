{{-- Wishlist cards: the book card plus "add to cart" and "remove". Needs $books. --}}
@foreach($books as $i => $book)
    <li class="wish-item" data-wish-item="{{ \App\Models\Book::CART_PREFIX . $book->id }}">
        @include('frontend.partials.book-card', ['book' => $book, 'i' => $i])
        <div class="wish-item__actions">
            <button class="gos-button wish-item__cart" type="button" data-add-to-cart='@json($book->cartData())' data-cart-bn>
                <i class="fa-solid fa-cart-plus" aria-hidden="true"></i><span>কার্টে যোগ করুন</span>
            </button>
            <button class="wish-item__remove" type="button" data-wish-remove="{{ \App\Models\Book::CART_PREFIX . $book->id }}" aria-label="উইশলিস্ট থেকে মুছুন" title="উইশলিস্ট থেকে মুছুন">
                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
            </button>
        </div>
    </li>
@endforeach
