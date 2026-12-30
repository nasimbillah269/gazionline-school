<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'learn_points' => 'array',
        'requirements' => 'array',
        'includes_points' => 'array',
        'faqs'         => 'array',
        'page_titles'  => 'array',
        'featured'     => 'boolean',
        'price'        => 'float',
        'old_price'    => 'float',
    ];

    /* ---------- Relations ---------- */

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function modules()
    {
        return $this->hasMany(CourseModule::class)->orderBy('sort')->orderBy('id');
    }

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class);
    }

    public function reviews()
    {
        return $this->hasMany(CourseReview::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(CourseReview::class)->where('status', 'approved');
    }

    public function orderItems()
    {
        return $this->hasMany(CourseOrderItem::class);
    }

    /* ---------- Scopes ---------- */

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    /** Eager-load everything a course card needs. */
    public function scopeForCards($q)
    {
        return $q->with(['category:id,name,slug,icon', 'instructor:id,name,title,photo'])
            ->withCount(['lessons', 'approvedReviews as reviews_count'])
            ->withAvg('approvedReviews as rating_avg', 'rating');
    }

    /* ---------- Helpers ---------- */

    public function isFree(): bool
    {
        return $this->type === 'free';
    }

    public function url(): string
    {
        return route('course.classes', $this->slug);
    }

    /**
     * True when the cover is a full picture (landscape or square, e.g. 1200x1000): the card shows it
     * edge to edge. A tall book cover (portrait) is shown whole on the tinted background instead.
     */
    public function coverIsFull(): bool
    {
        static $sizes = [];
        $path = $this->thumbnail;
        if (!$path || Str::startsWith($path, ['http://', 'https://'])) {
            return false;
        }
        if (!array_key_exists($path, $sizes)) {
            $file = public_path($path);
            $sizes[$path] = is_file($file) ? @getimagesize($file) : false;
        }
        $size = $sizes[$path];
        return $size && $size[0] >= $size[1];
    }

    public function thumbnailUrl(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }
        return Str::startsWith($this->thumbnail, ['http://', 'https://']) ? $this->thumbnail : asset($this->thumbnail);
    }

    public function discountPercent(): int
    {
        if ($this->isFree() || $this->old_price <= $this->price || $this->old_price <= 0) {
            return 0;
        }
        return (int) round((1 - $this->price / $this->old_price) * 100);
    }

    public function rating(): float
    {
        $avg = $this->rating_avg ?? $this->approvedReviews()->avg('rating');
        return $avg ? round((float) $avg, 1) : 0.0;
    }

    public function reviewsCount(): int
    {
        return (int) ($this->reviews_count ?? $this->approvedReviews()->count());
    }

    public function lessonsCount(): int
    {
        return (int) ($this->lessons_count ?? $this->lessons()->count());
    }

    public function icon(): string
    {
        return $this->category->icon ?? 'bi-journal-code';
    }

    /** Data the browser cart stores for this course. */
    public function cartData(): array
    {
        return [
            'id'         => $this->id,
            'slug'       => $this->slug,
            'title'      => $this->title,
            'price'      => $this->price,
            'old_price'  => $this->old_price,
            'instructor' => $this->instructor->name ?? '',
            'icon'       => $this->icon(),
            'image'      => $this->thumbnailUrl(),
            'lessons'    => $this->lessonsCount(),
            'duration'   => $this->duration,
            'url'        => $this->url(),
        ];
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'course';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    /* ---------- Course details page (Admin → Courses → "Course details page") ---------- */

    /** Section headings of the details page; Admin can write its own for each course. */
    public const PAGE_TITLES = [
        'teachers'   => 'কোর্স ইন্সট্রাক্টর',
        'curriculum' => 'কোর্সটি যেভাবে সাজানো হয়েছে',
        'learn'      => 'কোর্সটি করে যা শিখবে',
        'includes'   => 'এই কোর্সে যা যা থাকছে',
        'audience'   => 'কাদের জন্য এই কোর্সটি?',
        'why'        => 'কেন Gazi Online School-এর এই কোর্সটি করবেন?',
        'faq'        => 'সচরাচর জিজ্ঞাসা',
    ];

    /** The heading Admin wrote for this section, or null for the standard one. */
    public function customTitle(string $key): ?string
    {
        $title = trim((string) (($this->page_titles ?? [])[$key] ?? ''));
        return $title !== '' ? $title : null;
    }

    public function pageTitle(string $key): string
    {
        return $this->customTitle($key) ?? (self::PAGE_TITLES[$key] ?? '');
    }

    /** "কোর্সটি করে যা শিখবে": saved points, else the standard ones for this subject. */
    public function learnList(): array
    {
        return $this->learn_points ?: [
            $this->title . ' বিষয়ের প্রতিটি পাঠ সহজ ভাষায় ধাপে ধাপে বুঝবে',
            'পাঠ্যবইয়ের সব গুরুত্বপূর্ণ বিষয় ও প্রশ্নের ধরন জানবে',
            'নিয়মিত অনুশীলনের মাধ্যমে দুর্বলতা দূর করবে',
            'মডেল টেস্ট দিয়ে পরীক্ষার পূর্ণ প্রস্তুতি নেবে',
        ];
    }

    /** "কাদের জন্য এই কোর্সটি?": saved points, else the standard ones (admission tests have their own). */
    public function audienceList(): array
    {
        if ($this->requirements) {
            return $this->requirements;
        }
        $class = $this->category;
        if (str_ends_with((string) ($class->name ?? ''), ')')) {
            return ['ভর্তি পরীক্ষায় অংশ নিতে আগ্রহী শিক্ষার্থী', 'যারা অল্প সময়ে গোছানো প্রস্তুতি নিতে চায়', 'মোবাইল, ট্যাবলেট বা কম্পিউটার ও ইন্টারনেট সংযোগ'];
        }
        return [($class ? $class->name . 'র' : 'এই শ্রেণির') . ' যেকোনো শিক্ষার্থী', 'যারা ঘরে বসে নিয়মিত পড়াশোনা করে ভালো ফলাফল করতে চায়', 'মোবাইল, ট্যাবলেট বা কম্পিউটার ও ইন্টারনেট সংযোগ'];
    }

    /** "কেন ... করবেন?": one paragraph per line. */
    public function whyList(): array
    {
        $saved = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $this->why_text))));
        return $saved ?: [
            'আমাদের মূল লক্ষ্য শুধু মুখস্থ করানো নয়; বরং শিক্ষার্থীদের প্রতিটি বিষয় বুঝিয়ে দেওয়া এবং সঠিক জায়গায় তার প্রয়োগ শেখানো।',
            'আমরা বিশ্বাস করি, সঠিক নিয়ম জানা, নিয়মের প্রয়োগ বোঝা এবং পর্যাপ্ত অনুশীলনই ভালো ফলাফলের অন্যতম চাবিকাঠি।',
        ];
    }

    /** "সচরাচর জিজ্ঞাসা": [['q' => ..., 'a' => ...]]; saved for this course, else the standard questions. */
    public function faqList(): array
    {
        $saved = array_values(array_filter((array) ($this->faqs ?? []), fn ($f) => trim((string) ($f['q'] ?? '')) !== '' && trim((string) ($f['a'] ?? '')) !== ''));
        if ($saved) {
            return $saved;
        }
        $phone = \App\Support\Storefront::site()['phone'] ?? '';
        return array_map(fn ($f) => ['q' => $f[0], 'a' => $f[1]], [
            ['কোর্সে কীভাবে ভর্তি হব?', '"কোর্সটি কিনুন" বাটনে ক্লিক করে নাম ও মোবাইল নম্বর দিয়ে চেকআউট করো। এরপর বিকাশ, নগদ বা রকেটে পেমেন্ট করে অর্ডার কনফার্ম করো।'],
            ['পেমেন্টের পর ক্লাস কোথায় দেখব?', 'আমাদের টিম পেমেন্ট যাচাই করার পর তোমার অ্যাকাউন্টে কোর্সটি চালু হবে। তখন লগইন করে "আমার কোর্স" ড্যাশবোর্ড থেকে সব ক্লাসের ভিডিও দেখতে পারবে।'],
            ['ক্লাসগুলো কি লাইভ নাকি রেকর্ডেড?', 'ক্লাসগুলো রেকর্ড করা ভিডিও। রুটিন অনুযায়ী নতুন ক্লাস যুক্ত হয়, আর তুমি নিজের সুবিধামতো সময়ে যতবার খুশি দেখতে পারবে।'],
            ['মোবাইল দিয়ে কি ক্লাস করা যাবে?', 'হ্যাঁ, মোবাইল, ট্যাবলেট বা কম্পিউটার, যেকোনো ডিভাইস থেকে ইন্টারনেট সংযোগ থাকলেই ক্লাস করা যাবে।'],
            ['কোনো সমস্যা হলে কার সাথে যোগাযোগ করব?', 'যেকোনো প্রশ্ন বা সমস্যায় ' . ($phone ?: 'আমাদের হেল্পলাইন') . ' নম্বরে কল করো অথবা আমাদের ফেসবুক পেজে মেসেজ দাও।'],
        ]);
    }
}
