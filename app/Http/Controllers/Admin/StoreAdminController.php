<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\StoreCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

/** Book store (Admin → Store): add, edit and delete books. Orders arrive in Order Management. */
class StoreAdminController extends Controller
{
    /* =========================================================
       Books
       ========================================================= */

    /* =========================================================
       Categories (headings on the store page)
       ========================================================= */

    public function categories()
    {
        return view('admin.store.categories', [
            'categories' => StoreCategory::withCount('books')->orderBy('sort')->orderBy('id')->get(),
        ]);
    }

    public function categorySave(Request $r, ?StoreCategory $category = null)
    {
        $category = $category && $category->exists ? $category : new StoreCategory();
        $data = $r->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|alpha_dash|max:180|unique:store_categories,slug,' . ($category->id ?: 'NULL'),
            'sort' => 'nullable|integer',
        ]);

        $category->name = $data['name'];
        $category->slug = ($data['slug'] ?? null) ?: ($category->slug ?: StoreCategory::uniqueSlug($data['name'], $category->id));
        $category->sort = $data['sort'] ?? 0;
        $category->status = $r->boolean('status');
        $category->save();

        return redirect()->route('admin.store.categories')->with('success', 'Category saved');
    }

    public function categoryDelete(StoreCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted. Its books now show under "অন্যান্য বই".');
    }

    /* =========================================================
       Books
       ========================================================= */

    public function books(Request $r)
    {
        $books = Book::with('category:id,name')->withCount('orderItems as sales_count')
            ->when($r->q, fn ($q) => $q->where('title', 'like', '%' . $r->q . '%'))
            ->when($r->category, fn ($q) => $q->where('category_id', $r->category))
            ->when(in_array($r->status, ['active', 'draft']), fn ($q) => $q->where('status', $r->status))
            ->orderBy('sort')->latest('id')
            ->paginate(30)->withQueryString();

        return view('admin.store.books', [
            'books'  => $books,
            'categories' => StoreCategory::orderBy('sort')->orderBy('id')->get(['id', 'name']),
            'counts' => ['all' => Book::count(), 'active' => Book::where('status', 'active')->count(), 'draft' => Book::where('status', 'draft')->count()],
        ]);
    }

    public function bookSave(Request $r, ?Book $book = null)
    {
        $book = $book && $book->exists ? $book : new Book();
        $data = $r->validate([
            'title'       => 'required|string|max:220',
            'category_id' => 'nullable|exists:store_categories,id',
            'slug'        => 'nullable|alpha_dash|max:250|unique:books,slug,' . ($book->id ?: 'NULL'),
            'author'      => 'nullable|string|max:150',
            'publisher'   => 'nullable|string|max:150',
            'edition'     => 'nullable|string|max:80',
            'pages'       => 'nullable|integer|min:1|max:100000',
            'language'    => 'nullable|string|max:50',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:20000',
            'features'    => 'nullable|string|max:5000',
            'faq_q'       => 'nullable|array|max:50',
            'faq_q.*'     => 'nullable|string|max:300',
            'faq_a'       => 'nullable|array|max:50',
            'faq_a.*'     => 'nullable|string|max:3000',
            'price'       => 'required|numeric|min:0|max:9999999',
            'old_price'   => 'nullable|numeric|min:0|max:9999999',
            'affiliate_link' => 'nullable|url:http,https|max:1000',
            'sort'        => 'nullable|integer',
            'image'       => ($book->exists ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        // One feature per line; FAQ rows with an empty question are dropped
        $features = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) ($data['features'] ?? '')))));
        $faqs = [];
        foreach (($data['faq_q'] ?? []) as $k => $q) {
            $q = trim((string) $q);
            $a = trim((string) ($data['faq_a'][$k] ?? ''));
            if ($q !== '') {
                $faqs[] = ['q' => $q, 'a' => $a];
            }
        }

        $book->fill([
            'title'       => $data['title'],
            'category_id' => $data['category_id'] ?? null,
            'slug'        => ($data['slug'] ?? null) ?: ($book->slug ?: Book::uniqueSlug($data['title'], $book->id)),
            'author'      => $data['author'] ?? null,
            'publisher'   => $data['publisher'] ?? null,
            'edition'     => $data['edition'] ?? null,
            'pages'       => $data['pages'] ?? null,
            'language'    => ($data['language'] ?? null) ?: 'বাংলা',
            'short_description' => $data['short_description'] ?? null,
            'description' => clean_html(nl2br(e($data['description'] ?? ''), false)),
            'features'    => $features,
            'faqs'        => $faqs,
            'price'       => $data['price'],
            'old_price'   => $data['old_price'] ?? 0,
            'affiliate_link' => trim((string) ($data['affiliate_link'] ?? '')) ?: null,
            'sort'        => $data['sort'] ?? 0,
            'status'      => $r->boolean('status') ? 'active' : 'draft',
        ]);
        if ($r->hasFile('image')) {
            $this->deleteImage($book->image);
            $book->image = $this->storeImage($r->file('image'), 'books');
        }
        $book->save();

        return redirect()->route('admin.store.books')->with('success', 'Book saved');
    }

    public function bookDelete(Book $book)
    {
        $this->deleteImage($book->image);
        $book->delete();
        return back()->with('success', 'Book deleted');
    }

    /* ---------- Images ---------- */

    /** Save a cover, shrunk to fit 800×800 without cropping (book covers must show whole). */
    protected function storeImage($file, string $folder): string
    {
        $dir = 'medies/' . $folder . '/' . now()->format('Y-m');
        File::ensureDirectoryExists(public_path($dir));
        $name = Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image', 60, '') . '-' . Str::random(6);

        if (extension_loaded('gd') || extension_loaded('imagick')) {
            $path = $dir . '/' . $name . '.jpg';
            $img = Image::make($file)->resize(800, 800, function ($c) { $c->aspectRatio(); $c->upsize(); });
            // White background, so transparent PNGs don't turn black as JPG
            Image::canvas($img->width(), $img->height(), '#ffffff')->insert($img)
                ->encode('jpg', 85)->save(public_path($path));
            return $path;
        }

        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $file->move(public_path($dir), $name . '.' . $ext);
        return $dir . '/' . $name . '.' . $ext;
    }

    protected function deleteImage(?string $path): void
    {
        if ($path && Str::startsWith($path, 'medies/')) {
            File::delete(public_path($path));
        }
    }
}
