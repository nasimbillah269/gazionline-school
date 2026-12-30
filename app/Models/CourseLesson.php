<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CourseLesson extends Model
{
    /** Cart / order id of a class bought on its own: "lesson-12". */
    const CART_PREFIX = 'lesson-';

    protected $guarded = ['id'];
    protected $casts = ['is_preview' => 'boolean', 'price' => 'float', 'old_price' => 'float'];

    public function module()
    {
        return $this->belongsTo(CourseModule::class, 'module_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /** Extract an 11-char YouTube ID from a URL or a bare ID. */
    public static function youtubeId(?string $value): ?string
    {
        if (!$value) {
            return null;
        }
        $value = trim($value);
        if (preg_match('~^[A-Za-z0-9_-]{11}$~', $value)) {
            return $value;
        }
        if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/))([A-Za-z0-9_-]{11})~', $value, $m)) {
            return $m[1];
        }
        return null;
    }

    public function videoId(): ?string
    {
        return self::youtubeId($this->video);
    }

    /** Sold on its own: it has a price and its course is a paid course. */
    public function isForSale(?Course $course = null): bool
    {
        $course ??= $this->course;
        return $this->price > 0 && $course && !$course->isFree();
    }

    public function discountPercent(): int
    {
        if ($this->old_price <= $this->price || $this->old_price <= 0) {
            return 0;
        }
        return (int) round(100 - ($this->price / $this->old_price * 100));
    }

    /** The class's own image (Admin → Courses → curriculum), else null. */
    public function ownImageUrl(): ?string
    {
        if (!$this->image) {
            return null;
        }
        return Str::startsWith($this->image, ['http://', 'https://']) ? $this->image : asset($this->image);
    }

    /** Image for the class card: its own, otherwise the course image. */
    public function imageUrl(?Course $course = null): ?string
    {
        $course ??= $this->course;
        return $this->ownImageUrl() ?: $course?->thumbnailUrl();
    }

    /** True when the card image is a full picture (landscape / square), shown edge to edge. */
    public function coverIsFull(?Course $course = null): bool
    {
        $course ??= $this->course;
        if (!$this->image) {
            return (bool) $course?->coverIsFull();
        }
        $file = public_path($this->image);
        $size = is_file($file) ? @getimagesize($file) : false;
        return $size && $size[0] >= $size[1];
    }

    /** Public page of this class. */
    public function url(?Course $course = null): string
    {
        $course ??= $this->course;
        return route('course.class', [$course->slug, $this->id]);
    }

    /** Title with its course, for the cart and the order: "Verb (ইংরেজি ২য় পত্র - সপ্তম শ্রেণি)". */
    public function fullTitle(?Course $course = null): string
    {
        $course ??= $this->course;
        $parts = array_filter([$course?->title, $course?->category?->name]);
        return $this->title . ($parts ? ' (' . implode(' - ', $parts) . ')' : '');
    }

    /** Item for the browser cart (same shape as Course::cartData). */
    public function cartData(?Course $course = null): array
    {
        $course ??= $this->course;
        return [
            'id'         => self::CART_PREFIX . $this->id,
            'kind'       => 'lesson',
            'title'      => $this->fullTitle($course),
            'price'      => $this->price,
            'old_price'  => $this->old_price ?: $this->price,
            'instructor' => $course?->instructor->name ?? '',
            'icon'       => $course?->icon() ?? 'bi-play-circle',
            'image'      => $this->imageUrl($course),
            'duration'   => $this->duration,
            'url'        => $this->url($course),
        ];
    }
}
