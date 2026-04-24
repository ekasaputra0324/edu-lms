<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\VideoWatch;
use Illuminate\Http\Request;

class CoursePlayingController extends Controller
{
    public function show(Course $course, Request $request)
    {
        $course->load([
            'instructors:id,name,role,avatar',
            'typeCourse:id,name',
            'materials' => fn ($q) => $q->orderBy('order'),
            'materials.video.tools',
            'materials.video.teachingMaterials',
            'materials.quiz',
        ]);
        $course->loadAvg('reviews', 'rating');
        $course->loadCount('reviews');

        // Group materials by section
        $sections = $course->materials->groupBy('section')->map(function ($materials, $section) {
            $videoCount = $materials->where('type', 'video')->count();
            $quizCount = $materials->where('type', 'quiz')->count();
            $totalDuration = $materials->sum(fn ($m) => $m->video?->duration ?? 0);
            return (object) [
                'name' => $section ?: 'Materi',
                'video_count' => $videoCount,
                'quiz_count' => $quizCount,
                'total_duration' => $totalDuration,
                'materials' => $materials,
            ];
        });

        // Get the active material (from query param or first one)
        $activeMaterialId = $request->query('material');
        $activeMaterial = $activeMaterialId
            ? $course->materials->firstWhere('id', $activeMaterialId)
            : $course->materials->first();

        // Get watched video IDs (DB for authenticated users, session fallback)
        $watchedVideoIds = [];
        $user = auth('api')->user() ?? auth()->user();
        if ($user) {
            $watchedVideoIds = VideoWatch::where('user_id', $user->id)
                ->pluck('video_id')
                ->toArray();
        }
        // Merge session-based watched IDs (works without login)
        $sessionWatched = $request->session()->get('watched_videos', []);
        $watchedVideoIds = array_unique(array_merge($watchedVideoIds, $sessionWatched));

        // Calculate completion progress for certificate
        $completionData = $this->calculateCompletion($course, $watchedVideoIds, $user);

        // Load quiz data if active material is a quiz
        $quizData = null;
        if ($activeMaterial && $activeMaterial->type === 'quiz' && $activeMaterial->quiz_id) {
            $quizData = $this->loadQuizData($activeMaterial->quiz_id, $user, $course->passing_score ?? 70);
        }

        // Check for quiz result from query params (after submit redirect)
        $quizResult = null;
        if ($request->has('qr_score')) {
            $quizResult = [
                'score' => (int) $request->query('qr_score'),
                'correct_count' => (int) $request->query('qr_correct'),
                'total_questions' => (int) $request->query('qr_total'),
                'passed' => (bool) $request->query('qr_passed'),
                'passing_score' => (int) $request->query('qr_ps', 70),
                'best_score' => (int) $request->query('qr_best'),
            ];
        }

        // Check if user has purchased this course
        $hasPurchased = false;
        $isFree = $course->price <= 0;
        if ($user) {
            $hasPurchased = $user->hasAccessToCourse($course->id);
        }

        // If not purchased and not free, restrict to first video only
        $firstMaterial = $course->materials->first();
        if (!$hasPurchased && !$isFree && $activeMaterial && $firstMaterial && $activeMaterial->id !== $firstMaterial->id) {
            $activeMaterial = $firstMaterial;
        }

        return view('student.course-playing', compact('course', 'sections', 'activeMaterial', 'watchedVideoIds', 'completionData', 'quizData', 'quizResult', 'hasPurchased', 'isFree'));
    }

    /**
     * Mark current material's video as complete and redirect to next material.
     */
    public function complete(Course $course, Request $request)
    {
        $request->validate([
            'material_id' => 'required|string',
        ]);

        $course->load(['materials' => fn ($q) => $q->orderBy('order')]);

        $currentMaterial = $course->materials->firstWhere('id', $request->material_id);
        if (!$currentMaterial) {
            return redirect()->route('courses.play', $course);
        }

        // Mark video as watched
        $user = auth('api')->user() ?? auth()->user();
        if ($currentMaterial->video_id) {
            // DB record for authenticated users
            if ($user) {
                VideoWatch::firstOrCreate([
                    'user_id' => $user->id,
                    'video_id' => $currentMaterial->video_id,
                ], [
                    'watched_at' => now(),
                ]);
            }
            // Session fallback (always store)
            $sessionWatched = $request->session()->get('watched_videos', []);
            if (!in_array($currentMaterial->video_id, $sessionWatched)) {
                $sessionWatched[] = $currentMaterial->video_id;
                $request->session()->put('watched_videos', $sessionWatched);
            }
        }

        // Find next material
        $currentIdx = $course->materials->search(fn ($m) => $m->id === $currentMaterial->id);
        $nextMaterial = ($currentIdx !== false && $currentIdx < $course->materials->count() - 1)
            ? $course->materials[$currentIdx + 1]
            : null;

        if ($nextMaterial) {
            return redirect()->route('courses.play', ['course' => $course, 'material' => $nextMaterial->id]);
        }

        // Last material — redirect to course play (stays on last)
        return redirect()->route('courses.play', ['course' => $course, 'material' => $currentMaterial->id]);
    }

    /**
     * Claim certificate for a completed course.
     */
    public function claimCertificate(Course $course, Request $request)
    {
        $user = auth('api')->user() ?? auth()->user();
        if (!$user) {
            return redirect()->route('courses.play', $course)
                ->with('cert_error', 'Silakan login terlebih dahulu untuk mengklaim sertifikat.');
        }

        $course->load('materials');

        if (!$course->certificate) {
            return redirect()->route('courses.play', $course)
                ->with('cert_error', 'Kursus ini tidak menyediakan sertifikat.');
        }

        // Check already claimed
        $existing = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return redirect()->route('courses.play', $course)
                ->with('cert_success', 'Sertifikat sudah diklaim sebelumnya!');
        }

        // Check completion
        $watchedVideoIds = VideoWatch::where('user_id', $user->id)->pluck('video_id')->toArray();
        $sessionWatched = $request->session()->get('watched_videos', []);
        $watchedVideoIds = array_unique(array_merge($watchedVideoIds, $sessionWatched));

        $completionData = $this->calculateCompletion($course, $watchedVideoIds, $user);

        if ($completionData['completed'] < $completionData['total']) {
            return redirect()->route('courses.play', $course)
                ->with('cert_error', "Anda belum menyelesaikan semua materi ({$completionData['completed']}/{$completionData['total']} selesai).");
        }

        // Create certificate
        $certificate = Certificate::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'certificate_number' => Certificate::generateNumber(),
            'claimed_at' => now(),
        ]);

        return redirect()->route('courses.play', $course)
            ->with('cert_success', 'Selamat! Sertifikat berhasil diklaim!');
    }

    /**
     * Download certificate PDF.
     */
    public function downloadCertificate(Course $course)
    {
        $user = auth('api')->user() ?? auth()->user();
        if (!$user) {
            return redirect()->route('courses.play', $course);
        }

        $certificate = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->with(['course.instructors', 'user'])
            ->first();

        if (!$certificate) {
            return redirect()->route('courses.play', $course)
                ->with('cert_error', 'Sertifikat tidak ditemukan.');
        }

        $data = [
            'userName' => $certificate->user->name ?? 'N/A',
            'courseTitle' => $certificate->course->title ?? 'N/A',
            'instructorName' => $certificate->course->instructors->first()?->name ?? 'N/A',
            'claimedAt' => $certificate->claimed_at
                ? $certificate->claimed_at->translatedFormat('d F Y')
                : '-',
            'certificateNumber' => $certificate->certificate_number,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.certificate', $data)
            ->setPaper('a4', 'landscape');

        $filename = 'sertifikat_' . str_replace(['-', ' '], '_', $certificate->certificate_number) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Submit quiz answers and calculate score.
     */
    public function submitQuiz(Course $course, Request $request)
    {
        $request->validate([
            'material_id' => 'required|string',
            'quiz_id' => 'required|string',
            'answers' => 'required|array',
        ]);

        $quiz = Quiz::with('questions.options')->findOrFail($request->quiz_id);

        $totalQuestions = $quiz->questions->count();
        $correctCount = 0;
        $answerRecords = [];

        foreach ($request->input('answers', []) as $questionId => $optionId) {
            $question = $quiz->questions->firstWhere('id', $questionId);
            if (!$question) continue;

            $isCorrect = false;
            if ($optionId) {
                $correctOption = $question->options->firstWhere('is_correct', true);
                $isCorrect = $correctOption && $correctOption->id == $optionId;
            }

            if ($isCorrect) $correctCount++;

            $answerRecords[] = [
                'quiz_question_id' => (int) $questionId,
                'quiz_option_id' => $optionId ? (int) $optionId : null,
                'is_correct' => $isCorrect,
            ];
        }

        $score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;
        $passingScore = $course->passing_score ?? 70;
        $passed = $score >= $passingScore;
        $bestScore = $score;

        // Save to DB if user is authenticated
        $user = auth('api')->user() ?? auth()->user();
        if ($user) {
            $attempt = QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'score' => $score,
                'correct_count' => $correctCount,
                'total_questions' => $totalQuestions,
                'started_at' => $request->input('started_at'),
                'completed_at' => now(),
            ]);

            foreach ($answerRecords as $record) {
                $attempt->answers()->create($record);
            }

            $bestScore = QuizAttempt::where('user_id', $user->id)
                ->where('quiz_id', $quiz->id)
                ->max('score');
        }

        // Pass result via query params
        return redirect()->route('courses.play', [
            'course' => $course,
            'material' => $request->material_id,
            'qr_score' => $score,
            'qr_correct' => $correctCount,
            'qr_total' => $totalQuestions,
            'qr_passed' => $passed ? 1 : 0,
            'qr_ps' => $passingScore,
            'qr_best' => $bestScore,
        ]);
    }

    /**
     * Load quiz data with questions, attempts, and best score.
     */
    private function loadQuizData(string $quizId, $user, int $passingScore): array
    {
        $quiz = Quiz::with(['questions.options' => function ($q) {
            $q->select('id', 'quiz_question_id', 'label', 'text', 'order')
                ->orderBy('order');
        }])->find($quizId);

        if (!$quiz) {
            return ['quiz' => null, 'attempts' => collect(), 'best_score' => null, 'passing_score' => $passingScore];
        }

        $attempts = collect();
        $bestScore = null;

        if ($user) {
            $attempts = QuizAttempt::where('user_id', $user->id)
                ->where('quiz_id', $quizId)
                ->orderByDesc('completed_at')
                ->get();

            $bestScore = $attempts->max('score');
        }

        return [
            'quiz' => $quiz,
            'attempts' => $attempts,
            'best_score' => $bestScore,
            'passing_score' => $passingScore,
        ];
    }

    /**
     * Calculate course completion: watched videos + passed quizzes.
     */
    private function calculateCompletion(Course $course, array $watchedVideoIds, $user): array
    {
        $materials = $course->materials;
        $total = $materials->count();

        if ($total === 0) {
            return ['completed' => 0, 'total' => 0, 'percentage' => 0, 'certificate' => null, 'all_done' => false, 'quiz_best_scores' => []];
        }

        $passingScore = $course->passing_score ?? 70;

        // Get quiz best scores if user is authenticated
        $quizBestScores = [];
        if ($user) {
            $quizIds = $materials->whereNotNull('quiz_id')->pluck('quiz_id')->unique()->toArray();
            if (!empty($quizIds)) {
                $quizBestScores = QuizAttempt::where('user_id', $user->id)
                    ->whereIn('quiz_id', $quizIds)
                    ->selectRaw('quiz_id, MAX(score) as best_score')
                    ->groupBy('quiz_id')
                    ->pluck('best_score', 'quiz_id')
                    ->toArray();
            }
        }

        $completed = 0;
        foreach ($materials as $m) {
            if ($m->type === 'quiz' && $m->quiz_id) {
                $best = $quizBestScores[$m->quiz_id] ?? 0;
                if ($best >= $passingScore) {
                    $completed++;
                }
            } elseif ($m->video_id && in_array($m->video_id, $watchedVideoIds)) {
                $completed++;
            }
        }

        $percentage = $total > 0 ? round(($completed / $total) * 100) : 0;

        // Check if certificate already claimed
        $certificate = null;
        if ($user && $course->certificate) {
            $certificate = Certificate::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();
        }

        return [
            'completed' => $completed,
            'total' => $total,
            'percentage' => $percentage,
            'certificate' => $certificate,
            'all_done' => $completed >= $total,
            'quiz_best_scores' => $quizBestScores,
        ];
    }
}
