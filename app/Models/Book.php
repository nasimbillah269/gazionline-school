<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Book extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['price' => 'float', 'old_price' => 'float', 'features' => 'array', 'faqs' => 'array'];

    /** Books share the browser cart with courses; their cart ids look like "book-12". */
    const CART_PREFIX = 'book-';

    public function category()
    {
        return $this->belongsTo(StoreCategory::class, 'category_id');
    }

    public function orderItems()
    {
        return $this->hasMany(CourseOrderItem::class);
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function imageUrl(): ?string
    {
        if (!$this->image) {
            return null;
        }
        return Str::startsWith($this->image, ['http://', 'https://']) ? $this->image : asset($this->image);
    }

    public function url(): string
    {
        return route('book.show', $this->slug);
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'book';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function discountPercent(): int
    {
        return $this->old_price > $this->price && $this->old_price > 0 ? (int) round((1 - $this->price / $this->old_price) * 100) : 0;
    }

    /** Data the browser cart stores for this book. */
    public function cartData(): array
    {
        return [
            'id'        => self::CART_PREFIX . $this->id,
            'kind'      => 'book',
            'title'     => $this->title,
            'price'     => $this->price,
            'old_price' => $this->old_price,
            'author'    => $this->author ?? '',
            'icon'      => 'bi-book',
            'image'     => $this->imageUrl(),
            'url'       => $this->url(),
        ];
    }

    /** Split cart ids into course ids, book ids ("book-12") and single class ids ("lesson-7"). */
    public static function splitCartIds(array $ids): array
    {
        $courses = [];
        $books = [];
        $lessons = [];
        foreach ($ids as $id) {
            if (is_int($id) || (is_string($id) && ctype_digit($id))) {
                $courses[] = (int) $id;
            } elseif (is_string($id) && preg_match('/^' . self::CART_PREFIX . '(\d+)$/', $id, $m)) {
                $books[] = (int) $m[1];
            } elseif (is_string($id) && preg_match('/^' . CourseLesson::CART_PREFIX . '(\d+)$/', $id, $m)) {
                $lessons[] = (int) $m[1];
            }
        }
        return [array_values(array_unique($courses)), array_values(array_unique($books)), array_values(array_unique($lessons))];
    }

    /* ---------- Affiliate link (Admin → Store) ---------- */

    /** A book with an affiliate link is bought on that shop, not ordered here. */
    public function isAffiliate(): bool
    {
        return trim((string) $this->affiliate_link) !== '';
    }

    /** Books that can be put in the cart and ordered on this site. */
    public function scopeOrderable($q)
    {
        return $q->where(fn ($w) => $w->whereNull('affiliate_link')->orWhere('affiliate_link', ''));
    }
}
