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
                    'instagram' => trim((string) $g->instagram_link),
                    'twitter'   => trim((string) $g->twitter_link),
                    'linkedin'  => trim((string) $g->linkedin_link),
                ], fn ($link) => $link !== '' && $link !== '#'),
                // Header/footer icons: these four always show (a plain icon when the link is empty)
                'social_icons' => array_merge(
                    ['facebook' => '', 'youtube' => '', 'instagram' => '', 'twitter' => ''],
                    array_filter([
                        'facebook'  => trim((string) $g->facebook_link),
                        'youtube'   => trim((string) $g->youtube_link),
                        'instagram' => trim((string) $g->instagram_link),
                        'twitter'   => trim((string) $g->twitter_link),
                        'linkedin'  => trim((string) $g->linkedin_link),
                    ], fn ($link) => $link !== '' && $link !== '#')
                ),
            ];
        })();
    }

    /** Default home page hero, used for any field left empty in the admin. */
    public const HERO_DEFAULTS = [
        'title'       => 'Welcome to Gazi Online School',
        'title_en'    => '',
        // One paragraph per line
        'text'        => "শিক্ষাজীবনের প্রতিটি ধাপে এগিয়ে যেতে প্রয়োজন সঠিক দিকনির্দেশনা, মানসম্মত শিক্ষা এবং পরিকল্পিত প্রস্তুতি। তুমি ষষ্ঠ থেকে দশম শ্রেণি, SSC, HSC কিংবা ডিগ্রি (পাস/অনার্স)-এর শিক্ষার্থী হও, অথবা ক্যাডেট কলেজে ভর্তি, বিশ্ববিদ্যালয়ে উচ্চশিক্ষা কিংবা চাকরির প্রতিযোগিতামূলক পরীক্ষার প্রস্তুতি নাও—তোমার লক্ষ্য অর্জনের পথে পাশে থাকতে চায় Gazi Online School।\nআমাদের লক্ষ্য শুধু পাঠদান নয়; বরং তোমার জ্ঞান, দক্ষতা ও আত্মবিশ্বাস গড়ে তোলা, যাতে তুমি নিজের যোগ্যতায় কাঙ্ক্ষিত সাফল্যের দিকে এগিয়ে যেতে পারো।\nমনে রেখো, সাফল্য আসে সঠিক পরিকল্পনা, নিয়মিত অনুশীলন ও অধ্যবসায়ের সমন্বয়ে।",
        'text_en'     => "Moving ahead at every stage of student life takes the right guidance, quality education and well-planned preparation. Whether you are a student of Class Six to Ten, SSC, HSC or Degree (Pass/Honours), or preparing for cadet college admission, university studies or competitive job exams, Gazi Online School wants to stand by you on the way to your goal.\nOur aim is not just to teach, but to build your knowledge, skills and confidence, so that you can move towards the success you want on your own merit.\nRemember, success comes from the right plan, regular practice and perseverance working together.",
        'button'      => 'আমাদের কোর্সসমূহ দেখুন',
        'button_en'   => 'See our courses',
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

    /**
     * Ad above the footer (Admin → Website → Footer Ad): a banner image or ad code (Google AdSense...).
     * Shown only when it is switched on and has its image / code.
     */
    public static function footerAd(): ?array
    {
        return self::$cache['footerAd'] ??= (function () {
            $ad = json_decode(general()->footer_ad ?? '', true) ?: [];
            $ad += ['show' => false, 'type' => 'image', 'code' => '', 'image' => '', 'image_mobile' => '', 'link' => '', 'new_tab' => false, 'alt' => ''];
            $ready = $ad['type'] === 'code' ? trim($ad['code']) !== '' : $ad['image'] !== '';
            if (!$ad['show'] || !$ready) {
                return false;
            }
            return $ad;
        })() ?: null;
    }

    /** Saved home page ads (Admin → Website → Home Ads), with defaults for anything missing. */
    public static function homeAdsSaved(): array
    {
        $saved = json_decode(general()->home_ads ?? '', true) ?: [];
        return [
            'hero' => ($saved['hero'] ?? []) + ['show' => false, 'code' => ''],
            'rows' => ($saved['rows'] ?? []) + ['show' => false, 'code' => '', 'after' => [2, 6]],
        ];
    }

    /**
     * Home page ads to show: 'hero' = code below the hero (or null),
     * 'rows' = [row number => code] for the ads after those class rows.
     */
    public static function homeAds(): array
    {
        return self::$cache['homeAds'] ??= (function () {
            $ads = self::homeAdsSaved();
            $hero = $ads['hero']['show'] && trim($ads['hero']['code']) !== '' ? $ads['hero']['code'] : null;
            $rows = [];
            if ($ads['rows']['show'] && trim($ads['rows']['code']) !== '') {
                foreach ((array) $ads['rows']['after'] as $n) {
                    $rows[(int) $n] = $ads['rows']['code'];
                }
            }
            return ['hero' => $hero, 'rows' => $rows];
        })();
    }

    /** Category rows of the book store that get an ad above them (matched by the start of the name). */
    public const STORE_AD_BEFORE = ['উপন্যাস', 'বাংলা ব্যাকরণ'];

    /**
     * Book store ads, with the same codes as the home page (Admin → Ads Space):
     * 'top' = the "below the hero" code, 'between' = the "between the rows" code (null when off).
     */
    public static function storeAds(): array
    {
        $ads = self::homeAdsSaved();
        return [
            'top'     => $ads['hero']['show'] && trim($ads['hero']['code']) !== '' ? $ads['hero']['code'] : null,
            'between' => $ads['rows']['show'] && trim($ads['rows']['code']) !== '' ? $ads['rows']['code'] : null,
        ];
    }

    /** Does a store category row get an ad above it? */
    public static function storeAdBefore(?string $name): bool
    {
        $name = trim((string) $name);
        foreach (self::STORE_AD_BEFORE as $start) {
            if ($name !== '' && str_starts_with($name, $start)) {
                return true;
            }
        }
        return false;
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
        $colors = ['bkash' => '#E2136E', 'nagad' => '#F15A22', 'rocket' => '#8C3494', 'bank' => '#1E40AF'];
        foreach ($list as &$m) {
            $m['color'] = $colors[$m['key']] ?? '#4F46E5';
            $m['step_list'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $m['steps'] ?? ''))));
        }
        return $list;
    }

    /** Delivery areas for books, with their default charges (Admin → Payment Methods can change them). */
    public const SHIPPING_DEFAULTS = [
        ['key' => 'dhaka',   'name' => 'ঢাকা শহরের ভিতরে', 'charge' => 70],
        ['key' => 'outside', 'name' => 'ঢাকা শহরের বাইরে', 'charge' => 130],
        ['key' => 'sub',     'name' => 'ঢাকা সাব-এরিয়া: সাভার, হেমায়েতপুর, নবাবগঞ্জ, কেরানীগঞ্জ, দোহার, ধামরাই, আশুলিয়া ও টঙ্গী', 'charge' => 100],
    ];

    /** All 64 districts of Bangladesh, grouped by division (book delivery at checkout). */
    public const DISTRICTS = [
        'ঢাকা বিভাগ'       => ['ঢাকা', 'গাজীপুর', 'নারায়ণগঞ্জ', 'নরসিংদী', 'মানিকগঞ্জ', 'মুন্সীগঞ্জ', 'টাঙ্গাইল', 'কিশোরগঞ্জ', 'ফরিদপুর', 'গোপালগঞ্জ', 'মাদারীপুর', 'রাজবাড়ী', 'শরীয়তপুর'],
        'চট্টগ্রাম বিভাগ'   => ['চট্টগ্রাম', 'কক্সবাজার', 'কুমিল্লা', 'ব্রাহ্মণবাড়িয়া', 'চাঁদপুর', 'নোয়াখালী', 'ফেনী', 'লক্ষ্মীপুর', 'খাগড়াছড়ি', 'রাঙ্গামাটি', 'বান্দরবান'],
        'রাজশাহী বিভাগ'    => ['রাজশাহী', 'বগুড়া', 'পাবনা', 'সিরাজগঞ্জ', 'নাটোর', 'নওগাঁ', 'চাঁপাইনবাবগঞ্জ', 'জয়পুরহাট'],
        'খুলনা বিভাগ'      => ['খুলনা', 'যশোর', 'সাতক্ষীরা', 'বাগেরহাট', 'কুষ্টিয়া', 'মেহেরপুর', 'চুয়াডাঙ্গা', 'ঝিনাইদহ', 'মাগুরা', 'নড়াইল'],
        'বরিশাল বিভাগ'     => ['বরিশাল', 'পটুয়াখালী', 'ভোলা', 'পিরোজপুর', 'বরগুনা', 'ঝালকাঠি'],
        'সিলেট বিভাগ'      => ['সিলেট', 'মৌলভীবাজার', 'হবিগঞ্জ', 'সুনামগঞ্জ'],
        'রংপুর বিভাগ'      => ['রংপুর', 'দিনাজপুর', 'কুড়িগ্রাম', 'গাইবান্ধা', 'নীলফামারী', 'লালমনিরহাট', 'ঠাকুরগাঁও', 'পঞ্চগড়'],
        'ময়মনসিংহ বিভাগ'  => ['ময়মনসিংহ', 'জামালপুর', 'শেরপুর', 'নেত্রকোনা'],
    ];

    /**
     * Delivery areas a district can choose from: Dhaka city or the sub-areas for Dhaka;
     * the sub-areas (Tongi) or outside Dhaka for Gazipur; outside Dhaka everywhere else.
     */
    public static function districtZones(string $district): array
    {
        return ['ঢাকা' => ['dhaka', 'sub'], 'গাজীপুর' => ['sub', 'outside']][$district] ?? ['outside'];
    }

    public static function isDistrict(string $district): bool
    {
        return in_array($district, array_merge(...array_values(self::DISTRICTS)), true);
    }

    /** Delivery areas for book orders: saved settings over the defaults. */
    public static function shippingZones(): array
    {
        return self::$cache['shipping'] ??= (function () {
            $saved = collect(json_decode(general()->shipping_zones ?? '', true) ?: [])->keyBy('key');
            return array_map(function ($zone) use ($saved) {
                $s = $saved->get($zone['key'], []);
                return [
                    'key'    => $zone['key'],
                    'name'   => trim((string) ($s['name'] ?? '')) ?: $zone['name'],
                    'charge' => isset($s['charge']) && is_numeric($s['charge']) ? (float) $s['charge'] : (float) $zone['charge'],
                ];
            }, self::SHIPPING_DEFAULTS);
        })();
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
