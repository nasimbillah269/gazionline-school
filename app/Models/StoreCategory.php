<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** A heading on the store page; its books are listed under it (Admin → Store → Categories). */
class StoreCategory extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['status' => 'boolean'];

    public function books()
    {
        return $this->hasMany(Book::class, 'category_id');
    }

    public function scopeActive($q)
    {
        return $q->where('status', true)->orderBy('sort')->orderBy('id');
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
