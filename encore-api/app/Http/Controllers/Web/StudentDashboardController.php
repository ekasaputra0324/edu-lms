<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\NewsEvent;
use App\Models\Notification;
use App\Models\QuizAttempt;
use App\Models\Transaction;
use App\Models\VideoWatch;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentDashboardController extends Controller
{
    public function newsEvents(Request $request)
    {
        $query = NewsEvent::where('is_published', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $newsEvents = $query->latest()->paginate(12)->withQueryString();

        return view('news-events', compact('newsEvents'));
    }

    public function newsEventDetail(string $id)
    {
        $newsEvent = NewsEvent::where('is_published', true)->findOrFail($id);

        return view('news-event-detail', compact('newsEvent'));
    }

    public function myCourses()
    {
        $user = Auth::user();
        $isMember = $user->hasMembership();

        // Get purchased courses via successful transactions
        $transactions = Transaction::where('user_id', $user->id)
            ->whereHas('payment', fn($q) => $q->where('status', 'success'))
            ->with(['course' => fn($q) => $q->with(['typeCourse:id,name', 'materials.video:id,duration', 'materials.quiz:id,title', 'instructors:id,name'])])
            ->get();

        $purchasedCourses = $transactions->unique('course_id')->map(fn($t) => $t->course)->filter();
        $purchasedCourseIds = $purchasedCourses->pluck('id')->toArray();

        // If member, also include all published courses
        if ($isMember) {
            $memberCourses = Course::published()
                ->whereNotIn('id', $purchasedCourseIds)
                ->with(['typeCourse:id,name', 'materials.video:id,duration', 'materials.quiz:id,title', 'instructors:id,name'])
                ->get();
            $allCourses = $purchasedCourses->concat($memberCourses);
        } else {
            $allCourses = $purchasedCourses;
        }

        $courses = $allCourses->map(function ($course) use ($user) {
            if (!$course) return null;

            $totalMaterials = $course->materials->count();
            $completedCount = 0;

            // Count watched videos
            $videoIds = $course->materials->where('type', 'video')->pluck('video_id')->filter();
            if ($videoIds->isNotEmpty()) {
                $completedCount += VideoWatch::where('user_id', $user->id)
                    ->whereIn('video_id', $videoIds)
                    ->count();
            }

            // Count passed quizzes
            $quizIds = $course->materials->where('type', 'quiz')->pluck('quiz_id')->filter();
            if ($quizIds->isNotEmpty()) {
                $passedQuizzes = QuizAttempt::where('user_id', $user->id)
                    ->whereIn('quiz_id', $quizIds)
                    ->where('score', '>=', $course->passing_score ?? 70)
                    ->distinct('quiz_id')
                    ->count('quiz_id');
                $completedCount += $passedQuizzes;
            }

            $progress = $totalMaterials > 0 ? round(($completedCount / $totalMaterials) * 100) : 0;

            $certificate = Certificate::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();

            $course->progress = $progress;
            $course->completed_count = $completedCount;
            $course->total_materials = $totalMaterials;
            $course->user_certificate = $certificate;

            return $course;
        })->filter();

        // Recent certificates
        $certificates = Certificate::where('user_id', $user->id)
            ->with('course:id,title,slug,thumbnail,type_courses_id', 'course.typeCourse:id,name')
            ->latest('claimed_at')
            ->take(4)
            ->get();

        // Stats for overview
        $totalCourses = $courses->count();
        $totalLessonsFinished = $courses->sum('completed_count');
        $totalCertificates = Certificate::where('user_id', $user->id)->count();
        $coursesCompleted = $courses->where('progress', '>=', 100)->count();

        // Total learning time (minutes) from watched videos
        $totalLearningMinutes = VideoWatch::where('user_id', $user->id)
            ->join('videos', 'video_watches.video_id', '=', 'videos.id')
            ->sum('videos.duration');

        // Total quizzes passed
        $totalQuizzesPassed = QuizAttempt::where('user_id', $user->id)
            ->where('score', '>=', 70)
            ->distinct('quiz_id')
            ->count('quiz_id');

        $stats = [
            'total_courses' => $totalCourses,
            'lessons_finished' => $totalLessonsFinished,
            'learning_minutes' => (int) $totalLearningMinutes,
            'certificates' => $totalCertificates,
            'courses_completed' => $coursesCompleted,
            'quizzes_passed' => $totalQuizzesPassed,
        ];

        // Category distribution for chart
        $categoryStats = $courses->groupBy(fn($c) => $c->typeCourse->name ?? 'Lainnya')
            ->map(fn($group) => $group->count())
            ->sortByDesc(fn($count) => $count);

        return view('user.my-courses', compact('courses', 'certificates', 'stats', 'categoryStats'));
    }

    private function getUserLevel(int $coursesCompleted): array
    {
        $tiers = [
            ['name' => 'Grandmaster', 'min' => 25, 'color' => '#EF4444', 'gradient' => 'linear-gradient(135deg, #EF4444, #F97316)', 'icon' => 'fire'],
            ['name' => 'Master',      'min' => 18, 'color' => '#A855F7', 'gradient' => 'linear-gradient(135deg, #A855F7, #8B5CF6)', 'icon' => 'bolt'],
            ['name' => 'Diamond',     'min' => 12, 'color' => '#60A5FA', 'gradient' => 'linear-gradient(135deg, #60A5FA, #38BDF8)', 'icon' => 'gem'],
            ['name' => 'Platinum',    'min' => 8,  'color' => '#00BECF', 'gradient' => 'linear-gradient(135deg, #00BECF, #14B8A6)', 'icon' => 'crown'],
            ['name' => 'Gold',        'min' => 5,  'color' => '#FFD700', 'gradient' => 'linear-gradient(135deg, #FFD700, #FBBF24)', 'icon' => 'trophy'],
            ['name' => 'Silver',      'min' => 3,  'color' => '#A8A9AD', 'gradient' => 'linear-gradient(135deg, #A8A9AD, #D1D5DB)', 'icon' => 'medal'],
            ['name' => 'Bronze',      'min' => 1,  'color' => '#CD7F32', 'gradient' => 'linear-gradient(135deg, #CD7F32, #F59E0B)', 'icon' => 'medal'],
            ['name' => 'Pemula',      'min' => 0,  'color' => '#9ca3af', 'gradient' => 'linear-gradient(135deg, #9ca3af, #d1d5db)', 'icon' => 'seedling'],
        ];

        $current = $tiers[count($tiers) - 1]; // default Pemula
        $nextTier = null;

        for ($i = 0; $i < count($tiers); $i++) {
            if ($coursesCompleted >= $tiers[$i]['min']) {
                $current = $tiers[$i];
                $nextTier = $i > 0 ? $tiers[$i - 1] : null;
                break;
            }
        }

        $isMax = $nextTier === null;

        return [
            'name' => $current['name'],
            'color' => $current['color'],
            'gradient' => $current['gradient'],
            'icon' => $current['icon'],
            'is_max' => $isMax,
            'next_name' => $isMax ? null : $nextTier['name'],
            'next_min' => $isMax ? null : $nextTier['min'],
            'courses_needed' => $isMax ? 0 : $nextTier['min'] - $coursesCompleted,
            'progress' => $isMax ? 100 : ($nextTier['min'] > 0 ? round(($coursesCompleted / $nextTier['min']) * 100) : 0),
            'courses_completed' => $coursesCompleted,
        ];
    }

    public function myClasses()
    {
        $user = Auth::user();
        $isMember = $user->hasMembership();

        $transactions = Transaction::where('user_id', $user->id)
            ->whereHas('payment', fn($q) => $q->where('status', 'success'))
            ->with(['course' => fn($q) => $q->with(['typeCourse:id,name', 'materials.video:id,duration', 'materials.quiz:id,title', 'instructors:id,name'])])
            ->get();

        $purchasedCourses = $transactions->unique('course_id')->map(fn($t) => $t->course)->filter();
        $purchasedCourseIds = $purchasedCourses->pluck('id')->toArray();

        // If member, also include all published courses
        if ($isMember) {
            $memberCourses = Course::published()
                ->whereNotIn('id', $purchasedCourseIds)
                ->with(['typeCourse:id,name', 'materials.video:id,duration', 'materials.quiz:id,title', 'instructors:id,name'])
                ->get();
            $allCourses = $purchasedCourses->concat($memberCourses);
        } else {
            $allCourses = $purchasedCourses;
        }

        $courses = $allCourses->map(function ($course) use ($user) {
            if (!$course) return null;

            $totalMaterials = $course->materials->count();
            $completedCount = 0;

            $videoIds = $course->materials->where('type', 'video')->pluck('video_id')->filter();
            if ($videoIds->isNotEmpty()) {
                $completedCount += VideoWatch::where('user_id', $user->id)
                    ->whereIn('video_id', $videoIds)
                    ->count();
            }

            $quizIds = $course->materials->where('type', 'quiz')->pluck('quiz_id')->filter();
            if ($quizIds->isNotEmpty()) {
                $passedQuizzes = QuizAttempt::where('user_id', $user->id)
                    ->whereIn('quiz_id', $quizIds)
                    ->where('score', '>=', $course->passing_score ?? 70)
                    ->distinct('quiz_id')
                    ->count('quiz_id');
                $completedCount += $passedQuizzes;
            }

            $progress = $totalMaterials > 0 ? round(($completedCount / $totalMaterials) * 100) : 0;

            $certificate = Certificate::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();

            $course->progress = $progress;
            $course->completed_count = $completedCount;
            $course->total_materials = $totalMaterials;
            $course->user_certificate = $certificate;

            return $course;
        })->filter();

        return view('user.my-classes', compact('courses'));
    }

    public function profile()
    {
        $user = Auth::user();

        // Count completed courses for level badge
        $transactions = Transaction::where('user_id', $user->id)
            ->whereHas('payment', fn($q) => $q->where('status', 'success'))
            ->with(['course.materials.video:id,duration', 'course.materials.quiz:id,title'])
            ->get();

        $coursesCompleted = $transactions->unique('course_id')->filter(function ($transaction) use ($user) {
            $course = $transaction->course;
            if (!$course) return false;

            $totalMaterials = $course->materials->count();
            if ($totalMaterials === 0) return false;

            $completedCount = 0;

            $videoIds = $course->materials->where('type', 'video')->pluck('video_id')->filter();
            if ($videoIds->isNotEmpty()) {
                $completedCount += VideoWatch::where('user_id', $user->id)
                    ->whereIn('video_id', $videoIds)
                    ->count();
            }

            $quizIds = $course->materials->where('type', 'quiz')->pluck('quiz_id')->filter();
            if ($quizIds->isNotEmpty()) {
                $completedCount += QuizAttempt::where('user_id', $user->id)
                    ->whereIn('quiz_id', $quizIds)
                    ->where('score', '>=', $course->passing_score ?? 70)
                    ->distinct('quiz_id')
                    ->count('quiz_id');
            }

            return round(($completedCount / $totalMaterials) * 100) >= 100;
        })->count();

        $level = $this->getUserLevel($coursesCompleted);

        return view('user.profile', compact('user', 'level'));
    }

    public function editProfile()
    {
        return view('user.profile-edit', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'occupation' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date|before:today',
        ]);

        Auth::user()->update($request->only('name', 'number_phone', 'address', 'occupation', 'birth_date'));

        return redirect('/user/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();

        // Delete old photo
        if ($user->getRawOriginal('photo')) {
            Storage::disk('public')->delete($user->getRawOriginal('photo'));
        }

        $path = $request->file('photo')->store('photos', 'public');
        $user->update(['photo' => $path]);

        return redirect('/user/profile')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function transactions(Request $request)
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with(['course:id,title,slug,thumbnail,type_courses_id,price,discount_price', 'course.typeCourse:id,name', 'membershipPlan:id,name,slug', 'payment', 'voucher'])
            ->latest()
            ->get();

        return view('user.transactions', compact('transactions'));
    }

    public function transactionInvoice($id)
    {
        $transaction = Transaction::where('user_id', Auth::id())
            ->with(['course.typeCourse:id,name', 'course.instructors:id,name', 'payment', 'voucher'])
            ->findOrFail($id);

        // Only allow invoice for successful payments
        if (($transaction->payment->status ?? '') !== 'success') {
            return redirect('/user/transactions')->with('error', 'Invoice hanya tersedia untuk transaksi yang berhasil.');
        }

        return view('user.invoice', compact('transaction'));
    }

    public function transactionDetail($id)
    {
        $transaction = Transaction::where('user_id', Auth::id())
            ->with(['course.typeCourse:id,name', 'course.instructors:id,name', 'payment', 'voucher'])
            ->findOrFail($id);

        return view('user.transaction-detail', compact('transaction'));
    }

    public function certificates()
    {
        $certificates = Certificate::where('user_id', Auth::id())
            ->with(['course:id,title,slug,thumbnail,type_courses_id', 'course.typeCourse:id,name', 'course.instructors:id,name'])
            ->latest('claimed_at')
            ->paginate(12);

        return view('user.certificates', compact('certificates'));
    }

    public function certificateDetail($id)
    {
        $certificate = Certificate::where('user_id', Auth::id())
            ->with(['course.typeCourse:id,name', 'course.instructors:id,name', 'course.materials'])
            ->findOrFail($id);

        return view('user.certificate-detail', compact('certificate'));
    }

    public function downloadCertificate($id)
    {
        $certificate = Certificate::where('user_id', Auth::id())
            ->with('course')
            ->findOrFail($id);

        // Redirect to the existing download route
        return redirect()->route('courses.download-certificate', $certificate->course);
    }

    public function notifications()
    {
        $notifications = Notification::forUser(Auth::id())
            ->latest()
            ->paginate(20);

        $unreadCount = Notification::forUser(Auth::id())->unread()->count();

        return view('user.notifications', compact('notifications', 'unreadCount'));
    }

    public function markNotificationRead($id)
    {
        $notification = Notification::forUser(Auth::id())->findOrFail($id);
        $notification->update(['read_at' => now()]);

        // If notification has course data, redirect to course
        $data = $notification->data;
        if (isset($data['course_id'])) {
            $course = Course::find($data['course_id']);
            if ($course) {
                return redirect()->route('courses.detail', $course);
            }
        }
        if (isset($data['transaction_id'])) {
            return redirect("/user/transactions/{$data['transaction_id']}");
        }

        return back();
    }

    public function markAllRead()
    {
        Notification::forUser(Auth::id())
            ->unread()
            ->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }

    public function vouchers()
    {
        $user = Auth::user();

        // User's assigned/claimed voucher IDs
        $assignedVoucherIds = $user->vouchers()->pluck('vouchers.id')->toArray();

        // User's assigned vouchers (private + already claimed public)
        $assignedVouchers = $user->vouchers()
            ->orderByDesc('vouchers.created_at')
            ->get();

        // Public active vouchers NOT yet claimed by this user
        $publicVouchers = Voucher::where('visibility', 'public')
            ->where('is_active', true)
            ->where('end_date', '>=', now())
            ->where('start_date', '<=', now())
            ->whereColumn('used_count', '<', 'quota')
            ->whereNotIn('id', $assignedVoucherIds)
            ->orderByDesc('created_at')
            ->get()
            ->each(function ($v) {
                // Simulate pivot so view works uniformly
                $v->pivot = (object) ['is_used' => false, 'used_at' => null];
            });

        $myVouchers = $assignedVouchers->concat($publicVouchers);

        return view('user.vouchers', compact('myVouchers'));
    }
}
