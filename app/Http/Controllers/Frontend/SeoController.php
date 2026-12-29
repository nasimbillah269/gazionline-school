<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;

/**
 * sitemap.xml and robots.txt for search engines.
 * Both are built from the site URL, so they are right on localhost and on the live domain.
 */
class SeoController extends Controller
{
    /** Every public page: home, listings, categories, courses, books and CMS pages. */
    public function sitemap()
    {
        // Rebuilt at most once an hour; new courses and books show up automatically
        $xml = Cache::remember('seo.sitemap.' . md5(url('/')), now()->addHour(), function () {
            $urls = [];
            $add = function (string $loc, $lastmod = null, string $freq = 'weekly', string $priority = '0.6') use (&$urls) {
                $urls[$loc] = compact('loc', 'lastmod', 'freq', 'priority');
            };

            $add(route('index'), null, 'daily', '1.0');
            $add(route('courses.index'), null, 'daily', '0.9');
            $add(route('courses.free'), null, 'weekly', '0.8');
            $add(route('store'), null, 'daily', '0.9');

            foreach (CourseCategory::active()->get(['slug', 'updated_at']) as $cat) {
                $add(route('courses.category', $cat->slug), $cat->updated_at, 'weekly', '0.8');
            }

            // Each course: its class list (the course URL) and its details / buy page
            foreach (Course::active()->orderBy('sort')->get(['slug', 'updated_at']) as $course) {
                $add($course->url(), $course->updated_at, 'weekly', '0.8');
                $add(route('course.details', $course->slug), $course->updated_at, 'weekly', '0.7');
            }

            foreach (Book::active()->orderBy('sort')->get(['slug', 'updated_at']) as $book) {
                $add($book->url(), $book->updated_at, 'weekly', '0.7');
            }

            // CMS pages (About Us, policies...); the "Front Page" one is the home page itself
            foreach (Post::where('type', 0)->where('status', 'active')->where(fn ($q) => $q->whereNull('template')->orWhere('template', '!=', 'Front Page'))->get(['slug', 'updated_at']) as $page) {
                $add(route('pageView', $page->slug), $page->updated_at, 'monthly', '0.5');
            }

            return view('frontend.sitemap', ['urls' => array_values($urls)])->render();
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /** Keep crawlers out of the admin, account and checkout pages; point them to the sitemap. */
    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin-login',
            'Disallow: /account/',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /wishlist',
            'Disallow: /order/',
            'Disallow: /image/',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
