<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\QuizAttempt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class CertificateController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->handleTryCatch(function () {
            $user = auth('api')->user();

            $certificates = Certificate::where('user_id', $user->id)
                ->with(['course' => function ($q) {
                    $q->with(['typeCourse', 'instructors'])
                        ->withCount('materials')
                        ->withCount('reviews')
                        ->withAvg('reviews', 'rating');
                }])
                ->latest('claimed_at')
                ->get();

            return $this->successResponse($certificates);
        });
    }

    public function show($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $user = auth('api')->user();

            $certificate = Certificate::where('id', $id)
                ->where('user_id', $user->id)
                ->with(['course' => function ($q) {
                    $q->with(['typeCourse', 'instructors'])
                        ->withCount('materials')
                        ->withCount('reviews')
                        ->withAvg('reviews', 'rating');
                }])
                ->firstOrFail();

            return $this->successResponse($certificate);
        });
    }

    public function download($id)
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $certificate = Certificate::where('id', $id)
            ->where('user_id', $user->id)
            ->with(['course.instructors', 'user'])
            ->first();

        if (!$certificate) {
            return response()->json([
                'message' => "Sertifikat tidak ditemukan (cert_id=$id, user_id=$user->id)"
            ], 404);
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

        $pdf = Pdf::loadView('certificates.certificate', $data)
            ->setPaper('a4', 'landscape');

        $filename = 'sertifikat_' . str_replace(['-', ' '], '_', $certificate->certificate_number) . '.pdf';

        return $pdf->download($filename);
    }

    public function claim($courseId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($courseId) {
            $user = auth('api')->user();

            // Check purchased
            $hasPurchased = $user->hasPurchasedCourse($courseId);

            if (!$hasPurchased) {
                return $this->errorResponse('Anda belum membeli kursus ini', null, 403);
            }

            // Check course has certificate enabled
            $course = Course::findOrFail($courseId);
            if (!$course->certificate) {
                return $this->errorResponse('Kursus ini tidak menyediakan sertifikat', null, 400);
            }

            // Check already claimed
            $existing = Certificate::where('user_id', $user->id)
                ->where('course_id', $courseId)
                ->first();

            if ($existing) {
                return $this->successResponse($existing->load('course.typeCourse', 'course.instructors'), 'Sertifikat sudah diklaim sebelumnya');
            }

            // Check all materials completed (videos watched + quizzes passed)
            $materials = $course->materials()->get();
            if ($materials->isEmpty()) {
                return $this->errorResponse('Kursus ini belum memiliki materi', null, 400);
            }

            $watchedVideoIds = $user->videoWatches()->pluck('video_id')->toArray();
            $passingScore = $course->passing_score ?? 70;

            // Get best scores for quiz materials
            $quizIds = $materials->whereNotNull('quiz_id')->pluck('quiz_id')->unique()->toArray();
            $quizBestScores = [];
            if (!empty($quizIds)) {
                $quizBestScores = QuizAttempt::where('user_id', $user->id)
                    ->whereIn('quiz_id', $quizIds)
                    ->selectRaw('quiz_id, MAX(score) as best_score')
                    ->groupBy('quiz_id')
                    ->pluck('best_score', 'quiz_id')
                    ->toArray();
            }

            $completedCount = 0;
            foreach ($materials as $m) {
                if ($m->type === 'quiz' && $m->quiz_id) {
                    $best = $quizBestScores[$m->quiz_id] ?? 0;
                    if ($best >= $passingScore) $completedCount++;
                } elseif ($m->video_id && in_array($m->video_id, $watchedVideoIds)) {
                    $completedCount++;
                }
            }

            $total = $materials->count();
            if ($completedCount < $total) {
                return $this->errorResponse(
                    "Anda belum menyelesaikan semua materi ($completedCount/$total selesai)",
                    null,
                    400
                );
            }

            // Create certificate
            $certificate = Certificate::create([
                'user_id' => $user->id,
                'course_id' => $courseId,
                'certificate_number' => Certificate::generateNumber(),
                'claimed_at' => now(),
            ]);

            return $this->successResponse(
                $certificate->load('course.typeCourse', 'course.instructors'),
                'Sertifikat berhasil diklaim!'
            );
        });
    }
}
