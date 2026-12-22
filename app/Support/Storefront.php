<?php

namespace App\Support;

use App\Models\CourseCategory;

/**
 * Shared storefront data (site settings, payment methods, categories).
 * Values are cached for the current request only.
 */
class Storefront
{
    protected static array $cache = [];

    public static function site(): array
    {
        return self::$cache['site'] ??= (function () {
            $g = general();
            return [
                'name'    => $g->title ?: 'Gazi Online School',
                'tagline' => $g->subtitle ?: 'Online Courses in Bangla',
                'phone'   => $g->mobile ?: '',
                'email'   => $g->email ?: '',
                'address' => $g->address_one ?: 'Dhaka, Bangladesh',
                'meta_description' => $g->meta_description,
                'meta_keywords'    => $g->meta_keyword,
                // Notice above the class list on a subject page (Admin → General Setting)
                'locked_note'    => trim((string) $g->locked_note) ?: 'ক্লাসের ভিডিও দেখতে কোর্সে ভর্তি হও। ভর্তির পর তোমার ড্যাশবোর্ড থেকে সব ক্লাস দেখতে পারবে।',
                'locked_note_en' => trim((string) $g->locked_note_en) ?: 'Enrol in the course to watch the class videos. After enrolling you can watch every class from your dashboard.',
                // Only real links are shown; empty or "#" values are hidden
                'social'  => array_filter([
                    'facebook'  => trim((string) $g->facebook_link),
                    'youtube'   => trim((string) $g->youtube_link),
                    'linkedin'  => trim((string) $g->linkedin_link),
                    'instagram' => trim((string) $g->instagram_link),
                ], fn ($link) => $link !== '' && $link !== '#'),
            ];
        })();
    }

    /** Default home page hero, used for any field left empty in the admin. */
    public const HERO_DEFAULTS = [
        'title'       => 'Welcome to Gazi Online School',
        'title_en'    => '',
        'text'        => "VI, VII, VIII, IX, X, SSC, HSC, Degree (Pass/Hons), ক্যাডেট কলেজ ভর্তি, দেশসেরা শিক্ষা প্রতিষ্ঠানে ভর্তি, মেডিকেল ভর্তি, BCS, শিক্ষক নিবন্ধন (NTRCA), প্রাথমিক শিক্ষক নিয়োগ এবং ব্যাংক নিয়োগ পরীক্ষাসহ সকল প্রকার প্রতিযোগিতামূলক পরীক্ষায় ভালো ফলাফল অর্জন করে সাফল্যের পথে এক ধাপ এগিয়ে যেতে আজই যুক্ত হোন Gazi Online School-\u{2060}এর সঙ্গে।",
        'text_en'     => "VI, VII, VIII, IX, X, SSC, HSC, Degree (Pass/Hons), Cadet College admission, admission to the country's top institutions, medical admission, BCS, Teacher Registration (NTRCA), primary teacher recruitment and bank recruitment: to do well in every competitive exam and move one step closer to success, join Gazi Online School today.",
        'button'      => 'আমাদের কোর্সগুলো ঘুরে দেখুন',
        'button_en'   => 'Explore our courses',
        'button_link' => '',
        'show_button' => true,
        'image'       => 'frontend/gos/images/hero-photo-group.webp',
    ];

    /** Home page hero settings saved in the admin, with defaults filled in. */
    public static function hero(): array
    {
        return self::$cache['hero'] ??= (function () {
            $saved = json_decode(general()->home_hero ?? '', true) ?: [];
            $hero = self::HERO_DEFAULTS;
            foreach ($saved as $key => $value) {
                if (array_key_exists($key, $hero) && ($key === 'show_button' || trim((string) $value) !== '')) {
                    $hero[$key] = $key === 'show_button' ? (bool) $value : trim((string) $value);
                }
            }
            // A changed Bangla text with no English of its own is shown in both languages,
            // rather than the old default English
            foreach (['title', 'text', 'button'] as $key) {
                $customBangla = trim((string) ($saved[$key] ?? '')) !== '';
                $customEnglish = trim((string) ($saved[$key . '_en'] ?? '')) !== '';
                if ($hero[$key . '_en'] === '' || ($customBangla && !$customEnglish)) {
                    $hero[$key . '_en'] = $hero[$key];
                }
            }
            return $hero;
        })();
    }

    public static function tel(): string
    {
        return preg_replace('/[^0-9+]/', '', self::site()['phone']);
    }

    /** All payment methods (admin settings), including disabled ones. */
    public static function allPaymentMethods(): array
    {
        $raw = general()->payment_methods ?? null;
        $list = is_array($raw) ? $raw : (json_decode($raw ?: '[]', true) ?: []);
        $colors = ['bkash' => '#E2136E', 'nagad' => '#F15A22', 'bank' => '#1E40AF'];
        foreach ($list as &$m) {
            $m['color'] = $colors[$m['key']] ?? '#4F46E5';
            $m['step_list'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $m['steps'] ?? ''))));
        }
        return $list;
    }

    public static function paymentMethods(): array
    {
        return array_values(array_filter(self::allPaymentMethods(), fn ($m) => !empty($m['enabled'])));
    }

    public static function categories()
    {
        return self::$cache['cats'] ??= CourseCategory::active()
            ->withCount(['courses' => fn ($q) => $q->where('status', 'active')])
            ->get();
    }

    /**
     * Menu tree for a location managed in Admin → Menus Setting.
     * Returns [['label','url','target','active','children' => [...]], ...]
     */
    public static function menu(string $location = 'Header Menus'): array
    {
        return self::$cache['menu:' . $location] ??= (function () use ($location) {
            $menu = \App\Models\Attribute::where('type', 8)->whereNull('parent_id')
                ->where('location', $location)->where('status', 'active')->first();
            if (!$menu) {
                return [];
            }
            $all = \App\Models\Attribute::where('type', 8)->where('category_id', $menu->id)
                ->where('status', 'active')->orderBy('view')->orderBy('id')
                ->with(['pagelink:id,name,slug,template,status', 'productCtglink:id,name,slug,icon,status'])
                ->get();
            $build = function ($parentId) use (&$build, $all) {
                return $all->where('parent_id', $parentId)->map(function ($item) use ($build) {
                    $link = self::menuItemLink($item);
                    if (!$link) {
                        return null;
                    }
                    $children = $build($item->id);
                    $link['children'] = $children;
                    $link['active'] = $link['active'] || collect($children)->contains('active', true);
                    return $link;
                })->filter()->values()->all();
            };
            return $build($menu->id);
        })();
    }

    /** Resolve a menu item (custom link / page / course category) to label + URL. */
    public static function menuItemLink($item): ?array
    {
        $label = null;
        $url = null;

        if ((int) $item->menu_type === 1) {                 // Page
            $page = $item->pagelink;
            if (!$page || $page->status !== 'active') {
                return null;
            }
            $label = $item->name ?: $page->name;
            $url = $page->template === 'Front Page' ? route('index') : route('pageView', $page->slug);
        } elseif ((int) $item->menu_type === 3) {           // Course category
            $cat = $item->productCtglink;
            if (!$cat || !$cat->status) {
                return null;
            }
            $label = $item->name ?: $cat->name;
            $url = route('courses.category', $cat->slug);
        } elseif ((int) $item->menu_type === 2) {           // Blog category (blog removed)
            return null;
        } else {                                             // Custom link
            $label = $item->name;
            $slug = trim((string) $item->slug);
            if ($slug === '' || $label === null) {
                return null;
            }
            if (preg_match('#^(https?:)?//|^(mailto|tel):#i', $slug)) {
                $url = $slug;
            } elseif (str_starts_with($slug, '#')) {
                $url = rtrim(route('index'), '/') . '/' . $slug;
            } else {
                $url = url(ltrim($slug, '/'));
            }
        }

        // Active when the link is the current page, or a parent section of it (/courses → /courses/category/x)
        $active = false;
        if (!str_contains($url, '#')) {
            $current = rtrim(url()->current(), '/');
            $linkPath = rtrim(strtok($url, '?'), '/');
            $home = rtrim(route('index'), '/');
            if (str_contains($url, '?')) {
                $active = rtrim($url, '/') === rtrim(request()->fullUrl(), '/');
            } else {
                $active = $linkPath === $current || ($linkPath !== $home && str_starts_with($current . '/', $linkPath . '/'));
            }
        }

        return [
            'label'  => $label,
            'url'    => $url,
            'target' => $item->target ? '_blank' : null,
            'active' => $active,
            'icon'   => (int) $item->menu_type === 3 ? ($item->productCtglink->icon ?? null) : null,
            'count'  => (int) $item->menu_type === 3 ? $item->productCtglink->courses()->where('status', 'active')->count() : null,
        ];
    }

    public static function money($amount): string
    {
        return '৳' . number_format((float) $amount);
    }

    public static function initials(?string $name): string
    {
        return collect(preg_split('/\s+/', trim((string) $name)))->filter()->take(2)
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('');
    }
}
