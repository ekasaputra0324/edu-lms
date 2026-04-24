<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\QuizAttempt;
use App\Models\TypeCourse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $query = Course::with(['typeCourse:id,name', 'instructors:id,name,role,avatar'])
                ->withCount(['reviews', 'materials as lessons_count'])
                ->withAvg('reviews', 'rating')
                ->withTotalDuration();

            if ($request->filled('type_courses_id')) {
                $query->where('type_courses_id', $request->type_courses_id);
            }

            if ($request->filled('search')) {
                $query->where('title', 'like', '%' . $request->search . '%');
            }

            $courses = $query->published()
                ->latest()
                ->paginate($request->get('per_page', 10));

            // Format duration from DB subquery result (no N+1)
            $courses->getCollection()->transform(function ($course) {
                $course->duration = Course::formatDuration((int) ($course->total_duration_minutes ?? 0));
                unset($course->total_duration_minutes);
                return $course;
            });

            return $this->successResponse($courses);
        });
    }

    public function show($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $course = Course::with([
                'typeCourse:id,name',
                'instructors:id,name,role,avatar',
                'materials.video:id,name,duration,link',
                'materials.quiz:id,title,description,time_limit_minutes',
                'reviews' => fn($q) => $q->with('user:id,name,email')->latest()->limit(5),
            ])
                ->withCount(['reviews', 'materials as lessons_count'])
                ->withAvg('reviews', 'rating')
                ->withTotalDuration()
                ->findOrFail($id);

            $hasPurchased = false;
            $user = auth('api')->user();
            if ($user) {
                $hasPurchased = $user->hasPurchasedCourse($id);
            }

            // Set is_locked and is_watched on materials
            $watchedVideoIds = $hasPurchased && $user
                ? $user->videoWatches()->pluck('video_id')->toArray()
                : [];

            // Get quiz attempt data for this user
            $quizBestScores = [];
            if ($hasPurchased && $user) {
                $quizIds = $course->materials->whereNotNull('quiz_id')->pluck('quiz_id')->toArray();
                if (!empty($quizIds)) {
                    $quizBestScores = QuizAttempt::where('user_id', $user->id)
                        ->whereIn('quiz_id', $quizIds)
                        ->selectRaw('quiz_id, MAX(score) as best_score')
                        ->groupBy('quiz_id')
                        ->pluck('best_score', 'quiz_id')
                        ->toArray();
                }
            }

            $passingScore = $course->passing_score ?? 70;

            $course->materials->each(function ($material) use ($hasPurchased, $watchedVideoIds, $quizBestScores, $passingScore) {
                $material->setAttribute('is_locked', !$hasPurchased);
                if ($hasPurchased) {
                    if ($material->type === 'quiz') {
                        $bestScore = $quizBestScores[$material->quiz_id] ?? null;
                        $passed = $bestScore !== null && $bestScore >= $passingScore;
                        $material->setAttribute('is_completed', $passed);
                        $material->setAttribute('best_score', $bestScore);
                        $material->setAttribute('is_watched', false);
                    } else {
                        $material->setAttribute('is_watched', $material->video_id && in_array($material->video_id, $watchedVideoIds));
                        $material->setAttribute('is_completed', false);
                        $material->setAttribute('best_score', null);
                    }
                }
                if (!$hasPurchased && $material->video) {
                    $material->video->makeHidden(['link']);
                }
            });

            $courseData = $course->toArray();
            $courseData['has_purchased'] = $hasPurchased;
            $courseData['passing_score'] = $course->passing_score;
            $courseData['duration'] = Course::formatDuration((int) ($course->total_duration_minutes ?? 0));
            unset($courseData['total_duration_minutes']);

            return $this->successResponse($courseData);
        });
    }

    public function typeCourses(): JsonResponse
    {
        return $this->handleTryCatch(function () {
            $types = TypeCourse::withCount('courses')->get();
            return $this->successResponse($types);
        });
    }
}
