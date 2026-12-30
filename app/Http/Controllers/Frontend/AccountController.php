<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseOrder;
use App\Support\CourseAccess;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Student account: login, "My Courses" dashboard and the lesson page for purchased courses.
 * Accounts are created at checkout (see SiteController::placeOrder).
 */
class AccountController extends Controller
{
    /** 01XXXXXXXXX form of a Bangladeshi mobile number (accepts +88 / 88 prefixes). */
    public static function normalizeMobile(?string $mobile): string
    {
        $digits = preg_replace('/\D/', '', (string) $mobile);
        return preg_replace('/^88(?=01)/', '', $digits);
    }

    public function login(Request $r)
    {
        if (Auth::check()) {
            return redirect()->route('customer.dashboard');
        }

        if ($r->isMethod('get')) {
            if ($r->query('redirect') === 'checkout') {
                $r->session()->put('url.intended', route('checkout'));
            }
            return view('frontend.account.login');
        }

        $r->validate([
            'login'    => 'required|string|max:150',
            'password' => 'required|string|max:100',
        ], [
            'login.required'    => 'মোবাইল নম্বর অথবা ইমেইল লেখো।',
            'password.required' => 'পাসওয়ার্ড লেখো।',
        ]);

        $login = trim($r->login);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        $value = $field === 'email' ? strtolower($login) : self::normalizeMobile($login);

        $user = User::where('admin', false)->where('customer', true)->where($field, $value)->first();

        if (!$user || !Hash::check($r->password, $user->password)) {
            return back()->withInput($r->only('login'))->withErrors(['login' => 'মোবাইল নম্বর / ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।']);
        }
        if ((int) $user->status === 0) {
            return back()->withInput($r->only('login'))->withErrors(['login' => 'তোমার অ্যাকাউন্টটি বন্ধ আছে। আমাদের সাথে যোগাযোগ করো।']);
        }

        Auth::login($user, $r->boolean('remember'));
        $r->session()->regenerate();

        return redirect()->intended(route('customer.dashboard'));
    }

    /** Student registration: same kind of account that checkout creates. */
    public function register(Request $r)
    {
        if (Auth::check()) {
            return redirect()->route('customer.dashboard');
        }

        if ($r->isMethod('get')) {
            if ($r->query('redirect') === 'checkout') {
                $r->session()->put('url.intended', route('checkout'));
            }
            return view('frontend.account.register');
        }

        $r->merge(['mobile' => self::normalizeMobile($r->mobile), 'email' => strtolower(trim((string) $r->email))]);

        $r->validate([
            'name'     => 'required|string|max:100',
            'mobile'   => ['required', 'regex:/^01[3-9][0-9]{8}$/', 'unique:users,mobile'],
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|max:100|confirmed',
        ], [
            'name.required'      => 'তোমার নাম লেখো।',
            'mobile.required'    => 'মোবাইল নম্বর লেখো।',
            'mobile.regex'       => 'সঠিক মোবাইল নম্বর দাও (01XXXXXXXXX)।',
            'mobile.unique'      => 'এই মোবাইল নম্বরে আগেই অ্যাকাউন্ট আছে। লগইন করো।',
            'email.required'     => 'ইমেইল লেখো।',
            'email.email'        => 'সঠিক ইমেইল দাও।',
            'email.unique'       => 'এই ইমেইলে আগেই অ্যাকাউন্ট আছে। লগইন করো।',
            'password.required'  => 'পাসওয়ার্ড দাও।',
            'password.min'       => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'password.confirmed' => 'দুটি পাসওয়ার্ড মেলেনি।',
        ]);

        $user = User::create([
            'name'     => trim($r->name),
            'email'    => $r->email,
            'password' => Hash::make($r->password),
        ]);
        $user->forceFill(['mobile' => $r->mobile, 'customer' => true, 'admin' => false, 'status' => 1, 'country' => 1])->save();

        Auth::login($user, true);
        $r->session()->regenerate();

        return redirect()->intended(route('customer.dashboard'))
            ->with('success', 'অ্যাকাউন্ট তৈরি হয়েছে। এখন পছন্দের কোর্সে ভর্তি হতে পারো।');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('index');
    }

    /** Orders, one card per bought course and the numbers shown in the dashboard sidebar. */
    private function panelData(): array
    {
        $user = Auth::user();

        $orders = CourseOrder::with(['items.course' => fn ($q) => $q->forCards(), 'items.lesson.course' => fn ($q) => $q->forCards()])
            ->where('user_id', $user->id)->latest()->get();

        // One card per course: "enrolled" if any confirmed order contains it, otherwise its latest order's state.
        // A class bought on its own shows its course's card too; 'full' = the whole course, otherwise only
        // the classes in 'lessons' open.
        $courses = collect();
        foreach ($orders->sortBy(fn ($o) => $o->status === 'confirmed' ? 0 : 1) as $order) {
            if ($order->status === 'cancelled') {
                continue;
            }
            foreach ($order->items as $item) {
                $course = $item->course ?: $item->lesson?->course;
                if (!$course) {
                    continue;
                }
                $row = $courses->get($course->id) ?? ['course' => $course, 'order' => $order, 'enrolled' => false, 'full' => false, 'lessons' => []];
                $confirmed = $order->status === 'confirmed';
                if ($item->course) {
                    $row['full'] = $row['full'] || $confirmed;
                } elseif ($confirmed) {
                    $row['lessons'][] = $item->lesson_id;
                }
                if ($confirmed && !$row['enrolled']) {
                    $row['enrolled'] = true;
                    $row['order'] = $order;
                }
                $courses->put($course->id, $row);
            }
        }
        $courses = $courses->sortByDesc('enrolled')->values();

        $stats = [
            'enrolled' => $courses->where('enrolled', true)->count(),
            'pending'  => $courses->where('enrolled', false)->count(),
            'orders'   => $orders->count(),
        ];

        return compact('user', 'orders', 'courses', 'stats');
    }

    /** Dashboard overview: numbers, courses to continue and the latest orders. */
    public function dashboard()
    {
        if (Auth::user()->admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('frontend.account.dashboard', $this->panelData());
    }

    public function courses()
    {
        return view('frontend.account.courses', $this->panelData());
    }

    public function orders()
    {
        return view('frontend.account.orders', $this->panelData());
    }

    public function profile(Request $r)
    {
        $user = Auth::user();

        if ($r->isMethod('get')) {
            return view('frontend.account.profile', $this->panelData());
        }

        $r->merge([
            'mobile' => self::normalizeMobile($r->mobile),
            'email'  => strtolower(trim((string) $r->email)) ?: null,
        ]);

        $data = $r->validateWithBag('profile', [
            'name'         => 'required|string|max:100',
            'mobile'       => ['required', 'regex:/^01[3-9][0-9]{8}$/', 'unique:users,mobile,' . $user->id],
            'email'        => 'nullable|email|max:100|unique:users,email,' . $user->id,
            'address_line1' => 'nullable|string|max:500',
        ], [
            'name.required'   => 'তোমার নাম লেখো।',
            'mobile.required' => 'মোবাইল নম্বর লেখো।',
            'mobile.regex'    => 'সঠিক মোবাইল নম্বর লেখো (01XXXXXXXXX)।',
            'mobile.unique'   => 'এই মোবাইল নম্বরে অন্য একটি অ্যাকাউন্ট আছে।',
            'email.required'  => 'ইমেইল লেখো।',
            'email.email'     => 'সঠিক ইমেইল লেখো।',
            'email.unique'    => 'এই ইমেইলে অন্য একটি অ্যাকাউন্ট আছে।',
        ]);

        $user->forceFill($data)->save();

        return back()->with('success', 'প্রোফাইল আপডেট হয়েছে।');
    }

    public function passwordPage()
    {
        return view('frontend.account.password', $this->panelData());
    }

    /** Class player of a purchased course, inside the dashboard (only after the order is confirmed). */
    public function learn(Request $r, string $slug)
    {
        $user = Auth::user();

        $course = Course::where('slug', $slug)
            ->with(['category', 'instructor', 'modules' => fn ($q) => $q->orderBy('sort')->orderBy('id'), 'modules.lessons'])
            ->firstOrFail();

        // The whole course, or only the classes bought on their own
        $full = CourseAccess::hasCourse($user->id, $course);
        $open = $full ? null : CourseAccess::lessonIds($user->id, $course);

        if (!$full && !$open) {
            return redirect()->route('customer.courses')
                ->with('error', '"' . $course->title . '" কোর্সের পেমেন্ট যাচাই হলেই ক্লাস দেখতে পারবে।');
        }

        // ?class={lesson id}; a class not bought falls back to the first open class
        $lessons = $course->modules->flatMap->lessons->values();
        $canWatch = fn ($l) => $full || in_array($l->id, $open, true);
        $index   = $lessons->search(fn ($l) => $l->id === (int) $r->query('class') && $canWatch($l));
        $index   = $index === false ? $lessons->search($canWatch) : $index;
        $index   = $index === false ? 0 : $index;
        $watchable = $lessons->filter($canWatch)->values();
        $pos       = $watchable->search(fn ($l) => $l->id === ($lessons[$index]->id ?? null));
        $pos       = $pos === false ? -1 : $pos;

        return view('frontend.account.learn', $this->panelData() + [
            'course'   => $course,
            'lessons'  => $lessons,
            'current'  => $lessons[$index] ?? null,
            'index'    => $index,
            // Previous / next move between the classes the student can watch
            'previous' => $watchable[$pos - 1] ?? null,
            'next'     => $watchable[$pos + 1] ?? null,
            // null = every class opens; otherwise the ids of the classes bought on their own
            'openLessons' => $open,
        ]);
    }

    public function password(Request $r)
    {
        $user = Auth::user();

        $r->validateWithBag('password', [
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|max:100|confirmed',
        ], [
            'current_password.required' => 'বর্তমান পাসওয়ার্ড লেখো।',
            'password.required'         => 'নতুন পাসওয়ার্ড লেখো।',
            'password.min'              => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'password.confirmed'        => 'দুইবার লেখা পাসওয়ার্ড মিলছে না।',
        ]);

        if (!Hash::check($r->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।'], 'password');
        }

        $user->password = Hash::make($r->password);
        $user->save();

        return back()->with('success', 'পাসওয়ার্ড পরিবর্তন হয়েছে।');
    }
}
