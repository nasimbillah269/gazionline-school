<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Book;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\CourseOrder;
use App\Models\CourseReview;
use App\Models\User;
use App\Support\CourseAccess;
use App\Support\Storefront;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    public function home()
    {
        // Every active course category is one "class" row on the home page;
        // its active courses are the subject cards (Admin → Course Categories / Courses).
        $classes = \App\Models\CourseCategory::active()
            ->with(['courses' => fn ($q) => $q->where('status', 'active')
                ->select('id', 'category_id', 'title', 'slug', 'thumbnail', 'thumbnail_alt', 'type', 'featured', 'sort')
                ->orderByDesc('featured')->orderBy('sort')->orderBy('id')])
            ->get()
            ->filter(fn ($cat) => $cat->courses->isNotEmpty())
            ->values();

        return view('frontend.home', compact('classes'));
    }

    /** Subject page: one course's classes (lessons) as cards, like the home page. */
    /** Subject page: every class of the subject as cards, chapter by chapter. */
    public function subject(string $slug)
    {
        $course = $this->subjectCourse($slug);
        $enrolled = $this->isEnrolled($course);
        $boughtLessons = $enrolled ? [] : CourseAccess::lessonIds(Auth::id(), $course);

        return view('frontend.subject-classes', compact('course', 'enrolled', 'boughtLessons'));
    }

    /** Course details (sales) page of a subject: price, enrolment, routine, instructor, FAQ. */
    public function subjectDetails(string $slug)
    {
        $course = $this->subjectCourse($slug);

        return view('frontend.subject', $this->detailsData($course) + ['current' => null]);
    }

    /**
     * Class detail page: the same course details layout, focused on one class
     * (class shown at the top, its chapter opened and marked in the curriculum).
     */
    public function subjectClass(string $slug, int $lesson)
    {
        $course = $this->subjectCourse($slug);

        // Classes in page order (chapter by chapter), numbered like the cards on the class list
        $lessons = $course->modules->flatMap->lessons->values();
        $index = $lessons->search(fn ($l) => $l->id === $lesson);
        abort_if($index === false, 404);

        return view('frontend.subject', $this->detailsData($course) + [
            'current'  => $lessons[$index],
            'index'    => $index,
            'previous' => $lessons[$index - 1] ?? null,
            'next'     => $lessons[$index + 1] ?? null,
        ]);
    }

    /** Data shared by the course details page and the class detail page. */
    protected function detailsData(Course $course): array
    {
        // Other subjects of the same class, shown at the bottom
        $related = Course::active()->where('category_id', $course->category_id)->where('id', '!=', $course->id)
            ->select('id', 'category_id', 'title', 'slug', 'thumbnail', 'thumbnail_alt')
            ->orderByDesc('featured')->orderBy('sort')->orderBy('id')->get();

        $enrolled = $this->isEnrolled($course);
        // Classes bought on their own (watched in the dashboard, like a bought course)
        $boughtLessons = $enrolled ? [] : CourseAccess::lessonIds(Auth::id(), $course);

        return ['course' => $course, 'enrolled' => $enrolled, 'boughtLessons' => $boughtLessons, 'related' => $related];
    }

    protected function subjectCourse(string $slug): Course
    {
        // Full instructor (with the bio lines), not the short one the cards load
        return Course::active()->forCards()
            ->with(['instructor', 'modules' => fn ($q) => $q->orderBy('sort')->orderBy('id'), 'modules.lessons'])
            ->where('slug', $slug)->firstOrFail();
    }

    protected function isEnrolled(Course $course): bool
    {
        return CourseAccess::hasCourse(Auth::id(), $course);
    }

    /** Classes in the cart that can be bought on their own (priced, in an active paid course). */
    protected function saleLessons(array $ids)
    {
        if (!$ids) {
            return collect();
        }
        return CourseLesson::with(['course' => fn ($q) => $q->forCards()->with('category:id,name')])
            ->whereIn('id', $ids)->where('price', '>', 0)
            ->whereHas('course', fn ($q) => $q->active()->where('type', 'paid'))
            ->get();
    }

    public function course(string $slug)
    {
        $course = Course::active()->forCards()
            ->with(['instructor', 'modules.lessons', 'approvedReviews' => fn ($q) => $q->latest()])
            ->where('slug', $slug)->firstOrFail();

        $breakdown = [];
        $total = max(1, $course->approvedReviews->count());
        foreach ([5, 4, 3, 2, 1] as $star) {
            $breakdown[$star] = (int) round($course->approvedReviews->where('rating', $star)->count() / $total * 100);
        }

        $related = Course::active()->forCards()
            ->where('id', '!=', $course->id)
            ->orderByRaw('category_id = ? desc', [$course->category_id])
            ->orderByDesc('featured')->take(4)->get();

        return view('frontend.course', compact('course', 'breakdown', 'related'));
    }

    public function review(Request $r, string $slug)
    {
        $course = Course::active()->where('slug', $slug)->firstOrFail();

        $data = $r->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'required|email|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:5|max:2000',
        ]);

        $course->reviews()->create($data + ['status' => 'pending']);

        return response()->json(['success' => true, 'message' => 'Thank you! Your review will appear after approval.']);
    }

    public function cart()
    {
        $suggested = Course::active()->forCards()->where('type', 'paid')
            ->orderByDesc('featured')->orderBy('sort')->take(4)->get();

        return view('frontend.cart', compact('suggested'));
    }

    /** Re-price the browser cart from the database (prices are never trusted from the client). */
    /** Wishlist page: the book ids live in the browser, the cards are loaded by wishlistItems(). */
    public function wishlist()
    {
        return view('frontend.wishlist');
    }

    /** Book cards for the wishlist ids sent by the browser (?ids=book-1,book-2), in the saved order. */
    public function wishlistItems(Request $r)
    {
        $ids = collect(explode(',', (string) $r->query('ids', '')))->map(fn ($id) => trim($id))->filter()->unique()->take(50)->values();
        [, $bookIds] = Book::splitCartIds($ids->all());
        $books = Book::active()->whereIn('id', $bookIds)->get()->sortBy(fn ($b) => array_search($b->id, $bookIds))->values();

        return response()->json([
            'ids'  => $books->map(fn ($b) => Book::CART_PREFIX . $b->id)->values(),
            'html' => view('frontend.partials.wishlist-items', compact('books'))->render(),
        ]);
    }

    public function cartSync(Request $r)
    {
        $ids = collect($r->input('ids', []))->filter(fn ($id) => is_scalar($id))->map(fn ($id) => (string) $id)->unique()->take(50)->values();
        [$courseIds, $bookIds, $lessonIds] = Book::splitCartIds($ids->all());

        $items = Course::active()->forCards()->where('type', 'paid')->whereIn('id', $courseIds)->get()->map->cartData()
            ->concat(Book::active()->orderable()->whereIn('id', $bookIds)->get()->map->cartData())
            ->concat($this->saleLessons($lessonIds)->map->cartData())
            ->sortBy(fn ($i) => $ids->search((string) $i['id']))->values();

        return response()->json(['items' => $items]);
    }

    public function checkout()
    {
        return view('frontend.checkout', [
            'paymentMethods' => Storefront::paymentMethods(),
            'shippingZones'  => Storefront::shippingZones(),
            'customer'       => $this->checkoutCustomer(),
            // Books slider under the form ("আরও বই")
            'books'          => Book::active()->orderable()->orderBy('sort')->latest('id')->take(12)->get(),
        ]);
    }

    public function placeOrder(Request $r)
    {
        $methods = collect(Storefront::paymentMethods())->pluck('key')->all();
        $zones = collect(Storefront::shippingZones())->keyBy('key');
        // Cash on delivery: nothing is sent online, so the payment fields are not asked for
        $isCod = $r->payment_method === 'cod';
        // No sender number / transaction ID is asked at checkout any more: the team checks the payment by the mobile number
        $payFields = false;
        // Only an order with a course makes a student account (to open the course later);
        // a guest buying only books gives no password and gets no account
        [$cartCourseIds, , $cartLessonIds] = Book::splitCartIds(array_map('strval', array_filter((array) $r->items, 'is_scalar')));
        $needsAccount = !empty($cartCourseIds) || !empty($cartLessonIds);

        $v = Validator::make($r->all(), [
            'name'           => 'required|string|max:100',
            'mobile'         => ['required', 'regex:/^(\+?88)?01[3-9][0-9]{8}$/'],
            // No email is asked at checkout (the student logs in with the mobile number)
            'email'          => 'nullable|email|max:150',
            'payment_method' => 'required|in:' . implode(',', array_merge($methods, ['cod'])),
            'sender_number'  => ($payFields ? 'required' : 'nullable') . '|string|max:60',
            'transaction_id' => $payFields ? 'required|string|min:6|max:80' : 'nullable|string|max:80',
            'shipping_zone'  => 'nullable|in:' . $zones->keys()->implode(','),
            'district'       => 'nullable|string|max:50',
            'note'           => 'nullable|string|max:500',
            'items'          => 'required|array|min:1|max:50',
            'items.*'        => ['regex:/^((book|lesson)-)?[0-9]{1,10}$/'],
            'address'        => 'nullable|string|max:500',
            'password'       => ($this->checkoutCustomer() || !$needsAccount) ? 'nullable' : 'required|string|min:6|max:100',
        ], [
            'mobile.regex' => 'Please enter a valid Bangladeshi mobile number.',
            'items.required' => 'Your cart is empty.',
        ]);

        if ($v->fails()) {
            return response()->json(['success' => false, 'errors' => $v->errors()], 422);
        }
        // Courses and classes are paid online by bKash / Nagad only (no cash on delivery, no bank)
        if ($needsAccount && in_array($r->payment_method, ['cod', 'bank'], true)) {
            return response()->json(['success' => false, 'errors' => ['payment_method' => ['কোর্স কিনতে বিকাশ বা নগদে পেমেন্ট করুন।']]], 422);
        }

        [$courseIds, $bookIds, $lessonIds] = Book::splitCartIds(array_map('strval', (array) $r->items));
        $courses = Course::active()->where('type', 'paid')->whereIn('id', $courseIds)->get();
        $books = Book::active()->orderable()->whereIn('id', $bookIds)->get();
        // A single class is not charged again when its whole course is in the same order
        $lessons = $this->saleLessons($lessonIds)->reject(fn ($l) => $courses->contains('id', $l->course_id))->values();
        if ($courses->isEmpty() && $books->isEmpty() && $lessons->isEmpty()) {
            return response()->json(['success' => false, 'errors' => ['items' => ['These items are no longer available.']]], 422);
        }
        // Books are posted to the buyer, so they need a delivery address
        if ($books->isNotEmpty() && mb_strlen(trim((string) $r->address)) < 10) {
            return response()->json(['success' => false, 'errors' => ['address' => ['বই পাঠানোর জন্য পূর্ণ ঠিকানা লিখুন।']]], 422);
        }
        // ...their district, and a delivery area that fits the district (it sets the delivery charge)
        $district = trim((string) $r->district);
        if ($books->isNotEmpty() && !Storefront::isDistrict($district)) {
            return response()->json(['success' => false, 'errors' => ['district' => ['আপনার জেলা নির্বাচন করুন।']]], 422);
        }
        $zone = $books->isNotEmpty() ? $zones->get((string) $r->shipping_zone) : null;
        if ($books->isNotEmpty() && (!$zone || !in_array($zone['key'], Storefront::districtZones($district), true))) {
            return response()->json(['success' => false, 'errors' => ['shipping_zone' => ['ডেলিভারি এলাকা বেছে নিন।']]], 422);
        }

        // Guests buying a course (or a class) get a student account so they can watch it later; it must not already exist
        $needsAccount = $courses->isNotEmpty() || $lessons->isNotEmpty();
        $customer = $this->checkoutCustomer();
        $mobile = AccountController::normalizeMobile($r->mobile);
        $email = strtolower(trim((string) ($r->email ?: ($customer->email ?? ''))));
        if (!$customer && $needsAccount) {
            $taken = [];
            if (User::where('mobile', $mobile)->exists()) {
                $taken['mobile'] = ['An account with this mobile number already exists. Please log in first.'];
            }
            if ($email !== '' && User::where('email', $email)->exists()) {
                $taken['email'] = ['An account with this email already exists. Please log in first.'];
            }
            if ($taken) {
                return response()->json(['success' => false, 'login' => route('customer.login'), 'errors' => $taken], 422);
            }
        }

        $trx = $isCod ? '' : strtoupper(trim((string) $r->transaction_id));
        if ($trx !== '' && CourseOrder::where('transaction_id', $trx)->where('status', '!=', 'cancelled')->exists()) {
            return response()->json(['success' => false, 'errors' => ['transaction_id' => ['This transaction ID has already been used for another order.']]], 422);
        }

        $newAccount = !$customer && $needsAccount;
        $order = DB::transaction(function () use ($r, $courses, $books, $lessons, $trx, $zone, $district, $isCod, $newAccount, &$customer, $mobile, $email) {
            if ($newAccount) {
                $customer = User::create([
                    'name'     => trim($r->name),
                    'email'    => $email !== '' ? $email : null,
                    'password' => Hash::make($r->password),
                ]);
                $customer->forceFill(['mobile' => $mobile, 'customer' => true, 'admin' => false, 'status' => 1, 'country' => 1])->save();
            }

            $lines = $courses->concat($books)->concat($lessons);
            $subtotal = $lines->sum(fn ($c) => max($c->old_price, $c->price));
            $shipping = $zone ? $zone['charge'] : 0;
            $total = $lines->sum('price') + $shipping;

            $order = CourseOrder::create([
                'invoice'        => 'TMP' . uniqid(),
                'user_id'        => $customer?->id,
                'name'           => trim($r->name),
                'mobile'         => trim($r->mobile),
                'email'          => $email,
                'address'        => $books->isNotEmpty() ? trim((string) $r->address) : null,
                'shipping_zone'  => $zone ? 'জেলা: ' . $district . ' | ' . $zone['name'] : null,
                'shipping_charge' => $shipping,
                'payment_method' => $r->payment_method,
                'sender_number'  => $isCod ? '' : trim((string) $r->sender_number),
                'transaction_id' => $trx,
                'subtotal'       => $subtotal,
                'discount'       => $subtotal - ($total - $shipping),
                'total'          => $total,
                'note'           => $r->note,
                'ip'             => $r->ip(),
            ]);
            $order->invoice = 'GOS' . now()->format('ymd') . str_pad($order->id, 4, '0', STR_PAD_LEFT);
            $order->save();

            foreach ($courses as $c) {
                $order->items()->create(['course_id' => $c->id, 'title' => $c->title, 'price' => $c->price, 'old_price' => $c->old_price]);
            }
            foreach ($books as $b) {
                $order->items()->create(['book_id' => $b->id, 'title' => $b->title, 'price' => $b->price, 'old_price' => $b->old_price]);
            }
            // A single class: course_id stays empty, so it never unlocks the whole course
            foreach ($lessons as $l) {
                $order->items()->create(['lesson_id' => $l->id, 'title' => Str::limit($l->fullTitle(), 220, ''), 'price' => $l->price, 'old_price' => max((float) $l->old_price, (float) $l->price)]);
            }
            return $order;
        });

        // SMS to the customer (Admin → SMS Setting); sent after this answer, so it never slows or stops the order
        $smsOrderId = $order->id;
        dispatch(fn () => \App\Support\Sms::orderPlaced($smsOrderId))->afterResponse();

        if ($newAccount) {
            Auth::login($customer);
            $r->session()->regenerate();
        }

        return response()->json([
            'success'  => true,
            'redirect' => \Illuminate\Support\Facades\URL::signedRoute('order.success', ['invoice' => $order->invoice]),
            'order'    => [
                'invoice' => $order->invoice,
                'name'    => $order->name,
                'mobile'  => $order->mobile,
                'total'   => Storefront::money($order->total),
                'method'  => $order->methodName(),
                'trx'     => $order->transaction_id,
            ],
        ]);
    }

    /** The logged-in student placing an order (admins ordering for testing are treated as guests). */
    protected function checkoutCustomer(): ?User
    {
        $user = Auth::user();
        return $user && !$user->admin ? $user : null;
    }

    /** Thank-you page after checkout (signed URL, so only the buyer has the link). */
    public function orderSuccess(string $invoice)
    {
        $order = CourseOrder::with('items.course:id,slug,title,thumbnail,category_id', 'items.course.category:id,name,icon', 'items.book:id,slug,title,image', 'items.lesson.course:id,slug,title,thumbnail,price,old_price')
            ->where('invoice', $invoice)->firstOrFail();

        $method = collect(Storefront::allPaymentMethods())->firstWhere('key', $order->payment_method);

        return view('frontend.order-success', compact('order', 'method'));
    }

    /* =========================================================
       Courses listing  (/courses, /courses/category/{slug}, /free-courses)
       ========================================================= */

    public function courses(Request $r)
    {
        return $this->listing($r);
    }

    public function coursesCategory(Request $r, string $slug)
    {
        $category = \App\Models\CourseCategory::where('slug', $slug)->where('status', true)->firstOrFail();
        return $this->listing($r, ['category' => $category]);
    }

    public function freeCourses(Request $r)
    {
        return $this->listing($r, ['type' => 'free']);
    }

    protected function listing(Request $r, array $preset = [], $page = null)
    {
        $category = $preset['category'] ?? null;
        if (!$category && $r->filled('category')) {
            $category = \App\Models\CourseCategory::where('slug', $r->category)->where('status', true)->first();
        }
        $type   = $preset['type'] ?? (in_array($r->type, ['paid', 'free']) ? $r->type : null);
        $levels = array_values(array_filter((array) $r->input('level', []), 'is_string'));
        $rating = in_array((int) $r->rating, [3, 4]) ? (int) $r->rating : null;
        $sort   = in_array($r->sort, ['popular', 'newest', 'rating', 'price-asc', 'price-desc']) ? $r->sort : 'popular';
        $q      = trim((string) $r->q);

        $query = Course::active()->forCards()
            ->when($category, fn ($qq) => $qq->where('category_id', $category->id))
            ->when($type, fn ($qq) => $qq->where('type', $type))
            ->when($levels, fn ($qq) => $qq->whereIn('level', $levels))
            ->when($q !== '', fn ($qq) => $qq->where(fn ($w) => $w->where('title', 'like', "%$q%")->orWhere('subtitle', 'like', "%$q%")))
            ->when($rating, fn ($qq) => $qq->whereHas('approvedReviews')->having('rating_avg', '>=', $rating));

        match ($sort) {
            'newest'     => $query->latest('id'),
            'rating'     => $query->orderByDesc('rating_avg'),
            'price-asc'  => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            default      => $query->orderByRaw("type = 'paid' desc")->orderByDesc('featured')->orderByDesc('students_count'),
        };

        // HAVING needs the aggregate in the same query, so paginate on the collection when filtering by rating
        if ($rating) {
            $all = $query->get();
            $courses = new \Illuminate\Pagination\LengthAwarePaginator(
                $all->forPage(\Illuminate\Pagination\Paginator::resolveCurrentPage(), 12)->values(), $all->count(), 12, null,
                ['path' => $r->url(), 'query' => $r->query()]
            );
        } else {
            $courses = $query->paginate(12)->withQueryString();
        }

        $base = Course::active();
        $facets = [
            'types'  => (clone $base)->when($category, fn ($qq) => $qq->where('category_id', $category->id))
                            ->selectRaw('type, COUNT(*) c')->groupBy('type')->pluck('c', 'type'),
            'levels' => (clone $base)->whereNotNull('level')->where('level', '!=', '')
                            ->when($category, fn ($qq) => $qq->where('category_id', $category->id))
                            ->when($type, fn ($qq) => $qq->where('type', $type))
                            ->selectRaw('level, COUNT(*) c')->groupBy('level')->orderBy('level')->pluck('c', 'level'),
            'total'  => (clone $base)->count(),
        ];

        if ($page) {
            $title = $page->name;
            $intro = strip_tags((string) $page->short_description) ?: null;
        } elseif ($category) {
            $title = $category->name . ' Courses';
            $intro = $category->description ?: 'Practical ' . $category->name . ' courses taught in Bangla by industry professionals.';
        } elseif ($type === 'free') {
            $title = 'Free Courses';
            $intro = 'Complete beginner courses you can watch right here, with no payment or sign-up.';
        } else {
            $title = 'All Courses';
            $intro = 'Browse every Gazi Online School course and find the right one for your next step.';
        }

        // Base URL that filters submit to (keeps pretty URLs for category / free pages)
        $action = $page ? route('pageView', $page->slug)
            : ($category && isset($preset['category']) ? route('courses.category', $category->slug)
            : ($type === 'free' && isset($preset['type']) ? route('courses.free') : route('courses.index')));

        return view('frontend.courses', compact('courses', 'category', 'type', 'levels', 'rating', 'sort', 'q', 'facets', 'title', 'intro', 'action', 'preset', 'page'));
    }

    /* =========================================================
       CMS pages from Admin → Pages  (/{slug})
       ========================================================= */

    /* =========================================================
       Book store  (/store, /store/{slug})
       ========================================================= */

    /** Store: every active book on one page, grouped under its category (Admin → Store). */
    public function store()
    {
        $books = Book::active()->with('category')->orderBy('sort')->latest('id')->get();
        $categories = \App\Models\StoreCategory::active()->get();

        // One group per active category that has books, in category order; the rest under "অন্যান্য বই"
        $groups = $categories->map(fn ($cat) => ['category' => $cat, 'books' => $books->where('category_id', $cat->id)->values()])
            ->filter(fn ($g) => $g['books']->isNotEmpty())->values();
        $others = $books->reject(fn ($b) => $categories->contains('id', $b->category_id))->values();
        if ($others->isNotEmpty()) {
            $groups->push(['category' => null, 'books' => $others]);
        }

        return view('frontend.store', compact('groups'));
    }

    /** Book details page (same layout as the course details page). */
    public function book(string $slug)
    {
        $book = Book::active()->with('category')->where('slug', $slug)->firstOrFail();
        // Same category first, then the other books
        $related = Book::active()->where('id', '!=', $book->id)
            ->orderByRaw('category_id <=> ? desc', [$book->category_id])
            ->orderBy('sort')->latest('id')->take(12)->get();

        return view('frontend.book', compact('book', 'related'));
    }

    public function page(Request $r, string $slug)
    {
        $page = \App\Models\Post::where('type', 0)->where('status', 'active')->where('slug', $slug)->firstOrFail();

        return match ($page->template) {
            'Front Page'   => redirect()->route('index'),
            'All Courses'  => $this->listing($r, [], $page),
            'Free Courses' => $this->listing($r, ['type' => 'free'], $page),
            default        => view('frontend.page', compact('page')),
        };
    }

    /** Old storefront URLs that the admin panel still links to. */
    public function legacyProduct(string $slug)
    {
        return redirect()->route('course.show', $slug);
    }

    public function legacyHome()
    {
        return redirect()->route('index');
    }
}
