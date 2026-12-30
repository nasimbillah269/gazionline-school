<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Storefront;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Admin → Website → Home Hero: the title, text, button and photo at the top of the home page.
 * Admin → Website → Footer Ad: the ad banner above the footer.
 * Admin → Website → Home Ads: ad code on the home page.
 */
class HomeSettingController extends Controller
{
    public function hero()
    {
        // The form shows what was saved (defaults for the rest), not the English fallbacks
        // Storefront::hero() fills in, so an empty English field stays empty
        $saved = json_decode(general()->home_hero ?? '', true) ?: [];
        $hero = Storefront::hero();
        foreach (['title_en', 'text_en', 'button_en'] as $key) {
            $hero[$key] = trim((string) ($saved[$key] ?? '')) ?: Storefront::HERO_DEFAULTS[$key];
        }

        return view('admin.home.hero', [
            'hero'     => $hero,
            'defaults' => Storefront::HERO_DEFAULTS,
        ]);
    }

    public function heroSave(Request $r)
    {
        $r->validate([
            'title'        => 'nullable|string|max:150',
            'title_en'     => 'nullable|string|max:150',
            'text'         => 'nullable|string|max:1500',
            'text_en'      => 'nullable|string|max:1500',
            'button'       => 'nullable|string|max:60',
            'button_en'    => 'nullable|string|max:60',
            'button_link'  => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#)/i'],
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ], [
            'button_link.regex' => 'The link must start with http://, https://, / or #.',
        ]);

        $g = general();
        $saved = json_decode($g->home_hero ?? '', true) ?: [];

        $hero = [
            'title'       => trim((string) $r->title),
            'title_en'    => trim((string) $r->title_en),
            'text'        => trim((string) $r->text),
            'text_en'     => trim((string) $r->text_en),
            'button'      => trim((string) $r->button),
            'button_en'   => trim((string) $r->button_en),
            'button_link' => trim((string) $r->button_link),
            'show_button' => $r->boolean('show_button'),
            'image'       => $saved['image'] ?? '',
        ];

        $removeImage = $r->boolean('remove_image') || $r->hasFile('image');
        if ($removeImage && $hero['image'] !== '') {
            $this->deleteUploaded($hero['image']);
            $hero['image'] = '';
        }

        if ($r->hasFile('image')) {
            // Saved as uploaded (no resize or re-encode) so a transparent background is kept.
            $file = $r->file('image');
            $dir = 'medies/home/' . now()->format('Y-m');
            File::ensureDirectoryExists(public_path($dir));
            $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
            $name = 'hero-' . Str::random(8) . '.' . $ext;
            $file->move(public_path($dir), $name);
            $hero['image'] = $dir . '/' . $name;
        }

        $g->home_hero = json_encode($hero, JSON_UNESCAPED_UNICODE);
        $g->save();

        return back()->with('success', 'Home hero saved');
    }

    /** Admin → Website → Footer Ad: one banner shown above the footer on every page. */
    public function footerAd()
    {
        $ad = (json_decode(general()->footer_ad ?? '', true) ?: [])
            + ['show' => false, 'type' => 'image', 'code' => '', 'image' => '', 'image_mobile' => '', 'link' => '', 'new_tab' => false, 'alt' => ''];

        return view('admin.home.footer-ad', compact('ad'));
    }

    public function footerAdSave(Request $r)
    {
        $r->validate([
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'image_mobile' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'link'         => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#)/i'],
            'alt'          => 'nullable|string|max:150',
            'type'         => 'required|in:image,code',
            // Pasted as-is from the ad network (admins only); shown without escaping
            'code'         => 'nullable|string|max:20000',
        ], [
            'link.regex' => 'The link must start with http://, https://, / or #.',
        ]);

        $g = general();
        $saved = json_decode($g->footer_ad ?? '', true) ?: [];

        $ad = [
            'show'         => $r->boolean('show'),
            'type'         => $r->type,
            'code'         => trim((string) $r->code),
            'link'         => trim((string) $r->link),
            'new_tab'      => $r->boolean('new_tab'),
            'alt'          => trim((string) $r->alt),
            'image'        => $saved['image'] ?? '',
            'image_mobile' => $saved['image_mobile'] ?? '',
        ];

        foreach (['image', 'image_mobile'] as $key) {
            if (($r->boolean('remove_' . $key) || $r->hasFile($key)) && $ad[$key] !== '') {
                $this->deleteUploaded($ad[$key]);
                $ad[$key] = '';
            }
            if ($r->hasFile($key)) {
                // Saved as uploaded (no resize or re-encode), so a GIF keeps its animation
                $file = $r->file($key);
                $dir = 'medies/home/' . now()->format('Y-m');
                File::ensureDirectoryExists(public_path($dir));
                $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
                $name = 'ad-' . Str::random(8) . '.' . $ext;
                $file->move(public_path($dir), $name);
                $ad[$key] = $dir . '/' . $name;
            }
        }

        if ($ad['show'] && $ad['type'] === 'image' && $ad['image'] === '') {
            return back()->withInput()->withErrors(['image' => 'Upload a banner image to show the ad.']);
        }
        if ($ad['show'] && $ad['type'] === 'code' && $ad['code'] === '') {
            return back()->withInput()->withErrors(['code' => 'Paste the ad code to show the ad.']);
        }

        $g->footer_ad = json_encode($ad, JSON_UNESCAPED_UNICODE);
        $g->save();

        return back()->with('success', $ad['show'] ? 'Footer ad saved and shown on the site' : 'Footer ad saved (hidden on the site)');
    }

    /** Admin → Website → Home Ads: ad code below the hero and between the class rows. */
    public function homeAds()
    {
        $classes = \App\Models\CourseCategory::active()
            ->whereHas('courses', fn ($q) => $q->where('status', 'active'))
            ->pluck('name')->values();

        return view('admin.home.home-ads', ['ads' => Storefront::homeAdsSaved(), 'classes' => $classes]);
    }

    public function homeAdsSave(Request $r)
    {
        $r->validate([
            // Pasted as-is from the ad network (admins only); shown without escaping
            'hero_code'  => 'nullable|string|max:20000',
            'rows_code'  => 'nullable|string|max:20000',
            'rows_after' => ['nullable', 'string', 'max:60', 'regex:/^[\d\s,]*$/'],
        ], [
            'rows_after.regex' => 'Use row numbers separated by commas, e.g. 2, 6',
        ]);

        // "2, 6" -> [2, 6]: unique, sorted, 1-50
        $after = collect(preg_split('/[\s,]+/', (string) $r->rows_after, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($n) => (int) $n)->filter(fn ($n) => $n >= 1 && $n <= 50)->unique()->sort()->values()->all();

        $ads = [
            'hero' => ['show' => $r->boolean('hero_show'), 'code' => trim((string) $r->hero_code)],
            'rows' => ['show' => $r->boolean('rows_show'), 'code' => trim((string) $r->rows_code), 'after' => $after],
        ];

        $errors = [];
        if ($ads['hero']['show'] && $ads['hero']['code'] === '') {
            $errors['hero_code'] = 'Paste the ad code to show this ad.';
        }
        if ($ads['rows']['show'] && $ads['rows']['code'] === '') {
            $errors['rows_code'] = 'Paste the ad code to show these ads.';
        }
        if ($ads['rows']['show'] && !$after) {
            $errors['rows_after'] = 'Give at least one row number, e.g. 2, 6';
        }
        if ($errors) {
            return back()->withInput()->withErrors($errors);
        }

        $g = general();
        $g->home_ads = json_encode($ads, JSON_UNESCAPED_UNICODE);
        $g->save();

        return back()->with('success', 'Home ads saved');
    }

    /** Only delete files this page uploaded, never the bundled default photo. */
    protected function deleteUploaded(string $path): void
    {
        if (Str::startsWith($path, 'medies/home/')) {
            File::delete(public_path($path));
        }
    }
}
