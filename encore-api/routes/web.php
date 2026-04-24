<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\TypeCourseController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\TeachingMaterialController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\MembershipPlanController;
use App\Http\Controllers\Admin\NewsEventController as AdminNewsEventController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\PartnerLogoController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ContentReviewController;
use App\Http\Controllers\Admin\InstructorCourseController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\QuizResultController;
use App\Models\Course;
use App\Models\TypeCourse;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\CoursePlayingController;
use App\Http\Controllers\Web\LegalController;
use App\Http\Controllers\Web\MembershipController;
use App\Http\Controllers\Web\StudentAuthController;
use App\Http\Controllers\Web\StudentDashboardController;

/*
|--------------------------------------------------------------------------
| Admin Auth
|--------------------------------------------------------------------------
*/
// Legal pages
Route::get('/terms', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/privacy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/cookies', [LegalController::class, 'cookies'])->name('legal.cookies');

// Membership (public)
Route::get('/membership', [MembershipController::class, 'index'])->name('membership');
Route::get('/membership/{slug}/checkout', [MembershipController::class, 'checkout'])->name('membership.checkout')->middleware([\App\Http\Middleware\StudentMiddleware::class]);
Route::post('/membership/pay', [MembershipController::class, 'pay'])->name('membership.pay')->middleware([\App\Http\Middleware\StudentMiddleware::class]);
Route::post('/membership/check-voucher', [MembershipController::class, 'checkVoucher'])->name('membership.check-voucher')->middleware([\App\Http\Middleware\StudentMiddleware::class]);

Route::get('/corporate', function () {
    $totalCertificates = \App\Models\Certificate::whereMonth('claimed_at', now()->month)
        ->whereYear('claimed_at', now()->year)
        ->count();
    $activeLearnersToday = \App\Models\VideoWatch::whereDate('watched_at', today())
        ->distinct('user_id')
        ->count('user_id');
    $totalCourses = \App\Models\Course::published()->count();
    $totalMaterials = \App\Models\Material::whereHas('course', fn ($q) => $q->published())->count();
    $completedMaterials = \App\Models\VideoWatch::distinct('video_id')->count('video_id');
    $completionRate = $totalMaterials > 0 ? round(($completedMaterials / $totalMaterials) * 100) : 0;
    $completionRate = min($completionRate, 100);

    return view('corporate', compact(
        'totalCertificates',
        'activeLearnersToday',
        'completionRate',
        'totalCourses'
    ));
})->name('corporate');

Route::get('/', function () {
    $courses = \App\Models\Course::published()
        ->withAvgRating()
        ->withCount('reviews')
        ->with('instructors:id,name,role')
        ->latest()
        ->take(7)
        ->get();

    return view('landing', compact('courses'));
});
Route::get('/courses', function (Illuminate\Http\Request $request) {
    $search = $request->q;
    $category = $request->category;
    $level = $request->level;
    $sort = $request->sort ?? 'latest';

    $courses = Course::published()
        ->withAvgRating()
        ->withCount('reviews')
        ->with(['instructors:id,name,role', 'typeCourse:id,name'])
        ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
        ->when($category, fn($q) => $q->where('type_courses_id', $category))
        ->when($level, fn($q) => $q->where('level', $level))
        ->when($sort === 'rating', fn($q) => $q->orderByDesc('reviews_avg_rating'))
        ->when($sort === 'price_low', fn($q) => $q->orderBy('price'))
        ->when($sort === 'price_high', fn($q) => $q->orderByDesc('price'))
        ->when($sort === 'latest', fn($q) => $q->latest())
        ->paginate(12)
        ->withQueryString();

    $categories = TypeCourse::all();

    if ($request->ajax()) {
        return view('_courses-grid', compact('courses', 'search'));
    }

    return view('courses', compact('courses', 'categories', 'search', 'category', 'level', 'sort'));
});

// Course Detail (public) — uses slug via route model binding
Route::get('/courses/{course}', function (Course $course) {
    // Re-query with scopes (published check + aggregates)
    $course = Course::published()
        ->withAvgRating()
        ->withCount('reviews')
        ->withTotalDuration()
        ->with([
            'instructors',
            'typeCourse:id,name',
            'materials' => fn($q) => $q->orderBy('order'),
            'materials.video:id,name,duration,link',
            'materials.quiz:id,title',
            'reviews' => fn($q) => $q->latest()->take(10),
            'reviews.user:id,name',
        ])
        ->where('slug', $course->slug)
        ->firstOrFail();

    $hasPurchased = auth()->check() && auth()->user()->hasAccessToCourse($course->id);

    // First video for preview (YouTube URL)
    $previewVideo = $course->materials->where('type', 'video')->first();
    $previewYoutubeUrl = null;
    if ($previewVideo?->video?->link) {
        $link = $previewVideo->video->link;
        $ytId = null;
        if (str_contains($link, 'youtube.com/watch')) {
            parse_str(parse_url($link, PHP_URL_QUERY) ?? '', $qs);
            $ytId = $qs['v'] ?? null;
        } elseif (str_contains($link, 'youtu.be/')) {
            $ytId = basename(parse_url($link, PHP_URL_PATH));
        } elseif (str_contains($link, 'youtube.com/embed/')) {
            $ytId = basename(parse_url($link, PHP_URL_PATH));
        }
        if ($ytId) {
            $previewYoutubeUrl = 'https://www.youtube.com/embed/' . $ytId;
        }
    }

    // Check if user already reviewed
    $userReview = null;
    $canReview = false;
    if (auth()->check()) {
        $userReview = \App\Models\Review::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        $canReview = $hasPurchased && !$userReview;
    }

    return view('course-detail', compact('course', 'hasPurchased', 'previewYoutubeUrl', 'userReview', 'canReview'));
})->name('courses.detail');

// Course Playing — uses slug
Route::get('/courses/{course}/play', [CoursePlayingController::class, 'show'])->name('courses.play');
Route::post('/courses/{course}/complete', [CoursePlayingController::class, 'complete'])->name('courses.complete');
Route::post('/courses/{course}/submit-quiz', [CoursePlayingController::class, 'submitQuiz'])->name('courses.submit-quiz');
Route::post('/courses/{course}/claim-certificate', [CoursePlayingController::class, 'claimCertificate'])->name('courses.claim-certificate');
Route::post('/courses/{course}/review', function (Course $course, \Illuminate\Http\Request $request) {
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string|max:1000',
    ]);
    $user = auth()->user();
    if (!$user || !$user->hasAccessToCourse($course->id)) {
        return back()->with('error', 'Anda harus membeli kursus ini terlebih dahulu.');
    }
    $existing = \App\Models\Review::where('user_id', $user->id)->where('course_id', $course->id)->first();
    if ($existing) {
        return back()->with('error', 'Anda sudah memberikan ulasan.');
    }
    \App\Models\Review::create([
        'user_id' => $user->id,
        'course_id' => $course->id,
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);
    return back()->with('success', 'Ulasan berhasil ditambahkan!');
})->middleware([\App\Http\Middleware\StudentMiddleware::class])->name('courses.review');
Route::get('/courses/{course}/download-certificate', [CoursePlayingController::class, 'downloadCertificate'])->name('courses.download-certificate');

/*
|--------------------------------------------------------------------------
| Student Auth (Web)
|--------------------------------------------------------------------------
*/
// Auth routes (controllers handle redirect if already logged in)
Route::get('/login', [StudentAuthController::class, 'showLogin'])->name('student.login');
Route::post('/login', [StudentAuthController::class, 'login']);
Route::get('/register', [StudentAuthController::class, 'showRegister'])->name('student.register');
Route::post('/register', [StudentAuthController::class, 'register']);
Route::get('/forgot-password', [StudentAuthController::class, 'showForgotPassword'])->name('student.forgot-password');
Route::post('/forgot-password', [StudentAuthController::class, 'forgotPassword']);
Route::get('/reset-password', [StudentAuthController::class, 'showResetPassword'])->name('student.reset-password');
Route::post('/reset-password', [StudentAuthController::class, 'resetPassword'])->name('student.reset-password.post');

// Verify email (needs auth but not verified)
Route::get('/verify-email', [StudentAuthController::class, 'showVerifyEmail'])->name('student.verify-email');
Route::post('/verify-email', [StudentAuthController::class, 'verifyEmail']);
Route::post('/resend-code', [StudentAuthController::class, 'resendCode'])->name('student.resend-code');

// Google Sign-In
Route::post('/auth/google', [StudentAuthController::class, 'googleAuth'])->name('student.google-auth');

// Student logout
Route::post('/logout', [StudentAuthController::class, 'logout'])->name('student.logout');

/*
|--------------------------------------------------------------------------
| Student Dashboard (Session Auth + StudentMiddleware)
|--------------------------------------------------------------------------
*/
// Public news & events pages
Route::get('/news-events', [StudentDashboardController::class, 'newsEvents'])->name('news-events');
Route::get('/news-events/{id}', [StudentDashboardController::class, 'newsEventDetail'])->name('news-events.show');

Route::prefix('user')->middleware([\App\Http\Middleware\StudentMiddleware::class])->group(function () {
    // Checkout & Payment
    Route::post('/checkout/check-voucher', [CheckoutController::class, 'checkVoucher'])->name('checkout.check-voucher');
    Route::get('/checkout/{course}', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout/pay', [CheckoutController::class, 'processPayment'])->name('checkout.pay');
    Route::get('/payment/{paymentId}/pending', [CheckoutController::class, 'paymentPending'])->name('payment.pending');
    Route::get('/payment/{paymentId}/status', [CheckoutController::class, 'paymentStatus'])->name('payment.status');
    Route::get('/overview', [StudentDashboardController::class, 'myCourses'])->name('student.overview');
    Route::get('/my-classes', [StudentDashboardController::class, 'myClasses'])->name('student.my-classes');
    Route::get('/profile', [StudentDashboardController::class, 'profile'])->name('student.profile');
    Route::get('/profile/edit', [StudentDashboardController::class, 'editProfile'])->name('student.profile.edit');
    Route::put('/profile', [StudentDashboardController::class, 'updateProfile'])->name('student.profile.update');
    Route::post('/profile/photo', [StudentDashboardController::class, 'updatePhoto'])->name('student.profile.photo');
    Route::get('/transactions', [StudentDashboardController::class, 'transactions'])->name('student.transactions');
    Route::get('/transactions/{id}/invoice', [StudentDashboardController::class, 'transactionInvoice'])->name('student.transactions.invoice');
    Route::get('/transactions/{id}', [StudentDashboardController::class, 'transactionDetail'])->name('student.transactions.detail');
    Route::get('/certificates', [StudentDashboardController::class, 'certificates'])->name('student.certificates');
    Route::get('/certificates/{id}', [StudentDashboardController::class, 'certificateDetail'])->name('student.certificates.detail');
    Route::get('/certificates/{id}/download', [StudentDashboardController::class, 'downloadCertificate'])->name('student.certificates.download');
    Route::get('/notifications', [StudentDashboardController::class, 'notifications'])->name('student.notifications');
    Route::post('/notifications/read-all', [StudentDashboardController::class, 'markAllRead'])->name('student.notifications.read-all');
    Route::post('/notifications/{id}/read', [StudentDashboardController::class, 'markNotificationRead'])->name('student.notifications.read');
    Route::get('/vouchers', [StudentDashboardController::class, 'vouchers'])->name('student.vouchers');
});

/*
|--------------------------------------------------------------------------
| Admin Auth
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// 2FA verification (during login, not fully authenticated yet)
Route::get('/admin/2fa/verify', [AuthController::class, 'show2FAVerify'])->name('admin.2fa.verify');
Route::post('/admin/2fa/verify', [AuthController::class, 'verify2FA']);

// Forgot & Reset Password
Route::get('/admin/forgot-password', [AuthController::class, 'showForgotPassword'])->name('admin.forgot-password');
Route::post('/admin/forgot-password', [AuthController::class, 'sendResetLink']);
Route::get('/admin/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('admin.reset-password');
Route::post('/admin/reset-password', [AuthController::class, 'resetPassword'])->name('admin.reset-password.post');

// Laravel Password::sendResetLink() requires this named route (admin token-based reset)
Route::get('/password/reset/{token}', function ($token) {
    return redirect('/admin/reset-password/' . $token . '?email=' . request('email'));
})->name('password.reset');

/*
|--------------------------------------------------------------------------
| Admin Dashboard (Session Auth)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    // Routes accessible by ALL admin panel roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/api/online-users', [DashboardController::class, 'onlineUsers'])->name('admin.api.online-users');

    // 2FA setup (all admin panel roles)
    Route::get('/2fa/setup', [AuthController::class, 'show2FASetup'])->name('admin.2fa.setup');
    Route::post('/2fa/enable', [AuthController::class, 'enable2FA'])->name('admin.2fa.enable');
    Route::post('/2fa/disable', [AuthController::class, 'disable2FA'])->name('admin.2fa.disable');

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        // Courses (admin full access)
        Route::get('/courses', [CourseController::class, 'index'])->name('admin.courses.index');
        Route::get('/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
        Route::post('/courses', [CourseController::class, 'store'])->name('admin.courses.store');
        Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('admin.courses.edit');
        Route::put('/courses/{id}', [CourseController::class, 'update'])->name('admin.courses.update');
        Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');

        // Instructors
        Route::get('/instructors', [InstructorController::class, 'index'])->name('admin.instructors.index');
        Route::get('/instructors/create', [InstructorController::class, 'create'])->name('admin.instructors.create');
        Route::post('/instructors', [InstructorController::class, 'store'])->name('admin.instructors.store');
        Route::get('/instructors/{id}/edit', [InstructorController::class, 'edit'])->name('admin.instructors.edit');
        Route::put('/instructors/{id}', [InstructorController::class, 'update'])->name('admin.instructors.update');
        Route::delete('/instructors/{id}', [InstructorController::class, 'destroy'])->name('admin.instructors.destroy');

        // Type Courses
        Route::get('/type-courses', [TypeCourseController::class, 'index'])->name('admin.type-courses.index');
        Route::get('/type-courses/create', [TypeCourseController::class, 'create'])->name('admin.type-courses.create');
        Route::post('/type-courses', [TypeCourseController::class, 'store'])->name('admin.type-courses.store');
        Route::get('/type-courses/{id}/edit', [TypeCourseController::class, 'edit'])->name('admin.type-courses.edit');
        Route::put('/type-courses/{id}', [TypeCourseController::class, 'update'])->name('admin.type-courses.update');
        Route::delete('/type-courses/{id}', [TypeCourseController::class, 'destroy'])->name('admin.type-courses.destroy');

        // Teaching Materials (per video)
        Route::get('/videos/{videoId}/teaching-materials', [TeachingMaterialController::class, 'index'])->name('admin.teaching-materials.index');
        Route::get('/videos/{videoId}/teaching-materials/create', [TeachingMaterialController::class, 'create'])->name('admin.teaching-materials.create');
        Route::post('/videos/{videoId}/teaching-materials', [TeachingMaterialController::class, 'store'])->name('admin.teaching-materials.store');
        Route::get('/videos/{videoId}/teaching-materials/{id}/edit', [TeachingMaterialController::class, 'edit'])->name('admin.teaching-materials.edit');
        Route::put('/videos/{videoId}/teaching-materials/{id}', [TeachingMaterialController::class, 'update'])->name('admin.teaching-materials.update');
        Route::delete('/videos/{videoId}/teaching-materials/{id}', [TeachingMaterialController::class, 'destroy'])->name('admin.teaching-materials.destroy');

        // Tools
        Route::get('/tools', [ToolController::class, 'index'])->name('admin.tools.index');
        Route::get('/tools/create', [ToolController::class, 'create'])->name('admin.tools.create');
        Route::post('/tools', [ToolController::class, 'store'])->name('admin.tools.store');
        Route::get('/tools/{id}/edit', [ToolController::class, 'edit'])->name('admin.tools.edit');
        Route::put('/tools/{id}', [ToolController::class, 'update'])->name('admin.tools.update');
        Route::delete('/tools/{id}', [ToolController::class, 'destroy'])->name('admin.tools.destroy');

        // Vouchers
        Route::get('/vouchers', [VoucherController::class, 'index'])->name('admin.vouchers.index');
        Route::get('/vouchers/create', [VoucherController::class, 'create'])->name('admin.vouchers.create');
        Route::post('/vouchers', [VoucherController::class, 'store'])->name('admin.vouchers.store');
        Route::get('/vouchers/{id}/edit', [VoucherController::class, 'edit'])->name('admin.vouchers.edit');
        Route::put('/vouchers/{id}', [VoucherController::class, 'update'])->name('admin.vouchers.update');
        Route::delete('/vouchers/{id}', [VoucherController::class, 'destroy'])->name('admin.vouchers.destroy');
        Route::post('/vouchers/{id}/assign', [VoucherController::class, 'assign'])->name('admin.vouchers.assign');
        Route::delete('/vouchers/{id}/unassign', [VoucherController::class, 'unassign'])->name('admin.vouchers.unassign');

        // Users (siswa)
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/export', [UserController::class, 'export'])->name('admin.users.export');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('admin.users.show');
        Route::post('/users/{id}/suspend', [UserController::class, 'suspend'])->name('admin.users.suspend');
        Route::post('/users/{id}/unsuspend', [UserController::class, 'unsuspend'])->name('admin.users.unsuspend');

        // Transactions
        Route::get('/transactions', [TransactionController::class, 'index'])->name('admin.transactions.index');
        Route::get('/transactions/export', [TransactionController::class, 'export'])->name('admin.transactions.export');
        Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('admin.transactions.show');

        // Reviews (ratings)
        Route::get('/reviews', [ReviewController::class, 'index'])->name('admin.reviews.index');
        Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

        // Certificates
        Route::get('/certificates', [CertificateController::class, 'index'])->name('admin.certificates.index');

        // Quiz Results
        Route::get('/quiz-results', [QuizResultController::class, 'index'])->name('admin.quiz-results.index');

        // Membership Plans
        Route::get('/memberships', [MembershipPlanController::class, 'index'])->name('admin.memberships.index');
        Route::get('/memberships/create', [MembershipPlanController::class, 'create'])->name('admin.memberships.create');
        Route::post('/memberships', [MembershipPlanController::class, 'store'])->name('admin.memberships.store');
        Route::get('/memberships/{id}/edit', [MembershipPlanController::class, 'edit'])->name('admin.memberships.edit');
        Route::put('/memberships/{id}', [MembershipPlanController::class, 'update'])->name('admin.memberships.update');
        Route::delete('/memberships/{id}', [MembershipPlanController::class, 'destroy'])->name('admin.memberships.destroy');
        Route::patch('/memberships/{id}/toggle', [MembershipPlanController::class, 'toggleActive'])->name('admin.memberships.toggle');

        // News & Events
        Route::get('/news-events', [AdminNewsEventController::class, 'index'])->name('admin.news-events.index');
        Route::get('/news-events/create', [AdminNewsEventController::class, 'create'])->name('admin.news-events.create');
        Route::post('/news-events', [AdminNewsEventController::class, 'store'])->name('admin.news-events.store');
        Route::get('/news-events/{id}/edit', [AdminNewsEventController::class, 'edit'])->name('admin.news-events.edit');
        Route::put('/news-events/{id}', [AdminNewsEventController::class, 'update'])->name('admin.news-events.update');
        Route::delete('/news-events/{id}', [AdminNewsEventController::class, 'destroy'])->name('admin.news-events.destroy');

        // Notifications
        Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');
        Route::get('/notifications/create', [AdminNotificationController::class, 'create'])->name('admin.notifications.create');
        Route::post('/notifications', [AdminNotificationController::class, 'store'])->name('admin.notifications.store');

        // Partner Logos
        Route::get('/partner-logos', [PartnerLogoController::class, 'index'])->name('admin.partner-logos.index');
        Route::get('/partner-logos/create', [PartnerLogoController::class, 'create'])->name('admin.partner-logos.create');
        Route::post('/partner-logos', [PartnerLogoController::class, 'store'])->name('admin.partner-logos.store');
        Route::get('/partner-logos/{id}/edit', [PartnerLogoController::class, 'edit'])->name('admin.partner-logos.edit');
        Route::put('/partner-logos/{id}', [PartnerLogoController::class, 'update'])->name('admin.partner-logos.update');
        Route::delete('/partner-logos/{id}', [PartnerLogoController::class, 'destroy'])->name('admin.partner-logos.destroy');

        // Audit Log
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity-logs.index');
    });

    // Instructor-only routes
    Route::middleware('role:instructor')->group(function () {
        Route::get('/instructor-dashboard', [InstructorCourseController::class, 'dashboard'])->name('instructor.dashboard');
        Route::get('/my-courses', [InstructorCourseController::class, 'index'])->name('instructor.courses.index');
        Route::get('/my-courses/create', [InstructorCourseController::class, 'create'])->name('instructor.courses.create');
        Route::post('/my-courses', [InstructorCourseController::class, 'store'])->name('instructor.courses.store');
        Route::get('/my-courses/{id}/edit', [InstructorCourseController::class, 'edit'])->name('instructor.courses.edit');
        Route::put('/my-courses/{id}', [InstructorCourseController::class, 'update'])->name('instructor.courses.update');
        Route::post('/my-courses/{id}/submit-review', [InstructorCourseController::class, 'submitForReview'])->name('instructor.courses.submit-review');
    });

    // Reviewer-only routes (content review)
    Route::middleware('role:reviewer')->group(function () {
        Route::get('/reviewer-dashboard', [ContentReviewController::class, 'dashboard'])->name('reviewer.dashboard');
    });
    Route::middleware('role:reviewer')->prefix('content-reviews')->name('reviewer.')->group(function () {
        Route::get('/', [ContentReviewController::class, 'index'])->name('index');
        Route::get('/{id}', [ContentReviewController::class, 'show'])->name('show');
        Route::post('/materials/{material}/approve', [ContentReviewController::class, 'approve'])->name('approve');
        Route::post('/materials/{material}/reject', [ContentReviewController::class, 'reject'])->name('reject');
    });
});
