<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Storefront;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** Admin → Website → Home Hero: the title, text, button and photo at the top of the home page. */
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

    /** Only delete files this page uploaded, never the bundled default photo. */
    protected function deleteUploaded(string $path): void
    {
        if (Str::startsWith($path, 'medies/home/')) {
            File::delete(public_path($path));
        }
    }
}
