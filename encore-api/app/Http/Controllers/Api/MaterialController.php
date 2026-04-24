<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\Video;
use App\Models\VideoWatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index($courseId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($courseId) {
            $user = auth('api')->user();
            $course = Course::select('id', 'title', 'price')->findOrFail($courseId);
            $isFree = $course->price <= 0;
            $hasPurchased = $isFree || $user->hasPurchasedCourse($courseId);
            $materials = $course->materials()->with('video:id,name,duration,link')->get();

            if (!$hasPurchased) {
                // Allow first material as preview (same as web behavior)
                $firstMaterial = $materials->first();
                $materials->transform(function ($material) use ($firstMaterial) {
                    $isPreview = $firstMaterial && $material->id === $firstMaterial->id;
                    if (!$isPreview && $material->video) {
                        $material->video->makeHidden(['link']);
                    }
                    $material->setAttribute('is_locked', !$isPreview);
                    return $material;
                });
            } else {
                $watchedVideoIds = $user->videoWatches()->pluck('video_id')->toArray();

                // Get quiz completion data for this user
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

                $passingScore = $course->passing_score ?? 70;

                $materials->transform(function ($material) use ($watchedVideoIds, $quizBestScores, $passingScore) {
                    $material->setAttribute('is_locked', false);

                    if ($material->type === 'quiz' && $material->quiz_id) {
                        $bestScore = $quizBestScores[$material->quiz_id] ?? null;
                        $material->setAttribute('is_watched', false);
                        $material->setAttribute('is_completed', $bestScore !== null && $bestScore >= $passingScore);
                        $material->setAttribute('best_score', $bestScore);
                    } else {
                        $material->setAttribute('is_watched', $material->video_id && in_array($material->video_id, $watchedVideoIds));
                        $material->setAttribute('is_completed', false);
                        $material->setAttribute('best_score', null);
                    }

                    return $material;
                });
            }

            return $this->successResponse([
                'course' => $course->only(['id', 'title']),
                'has_purchased' => $hasPurchased,
                'materials' => $materials,
            ]);
        });
    }

    public function show($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $material = Material::with([
                'video.tools:id,name',
                'video.teachingMaterials',
                'course:id,title',
            ])->findOrFail($id);

            $user = auth('api')->user();
            $course = Course::find($material->course_id);
            $isFree = $course && $course->price <= 0;
            $hasPurchased = $isFree || $user->hasPurchasedCourse($material->course_id);

            $isLocked = !$hasPurchased;

            if (!$hasPurchased && $material->video) {
                // Allow first material as preview (same as web)
                $firstMaterial = Material::where('course_id', $material->course_id)->orderBy('order')->first();
                $isPreview = $firstMaterial && $firstMaterial->id === $material->id;
                if (!$isPreview) {
                    $material->video->makeHidden(['link']);
                } else {
                    $isLocked = false;
                }
            }

            return $this->successResponse([
                'material' => $material,
                'is_locked' => $isLocked,
            ]);
        });
    }

    public function video($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $video = Video::with(['tools:id,name', 'teachingMaterials'])->findOrFail($id);

            $user = auth('api')->user();
            // Get course IDs via single query
            $courseIds = $video->materials()->pluck('course_id')->unique();

            // Check access: free course or purchased (consistent with index/show)
            $hasPurchased = false;
            foreach ($courseIds as $courseId) {
                $course = Course::find($courseId);
                if ($course && ($course->price <= 0 || $user->hasPurchasedCourse($courseId))) {
                    $hasPurchased = true;
                    break;
                }
            }

            $isLocked = !$hasPurchased;

            if (!$hasPurchased) {
                // Allow first material's video as preview (same as web)
                $isPreview = false;
                foreach ($courseIds as $courseId) {
                    $firstMaterial = Material::where('course_id', $courseId)->orderBy('order')->first();
                    if ($firstMaterial && $firstMaterial->video_id == $video->id) {
                        $isPreview = true;
                        break;
                    }
                }
                if (!$isPreview) {
                    $video->makeHidden(['link']);
                } else {
                    $isLocked = false;
                }
            }

            return $this->successResponse([
                'video' => $video,
                'is_locked' => $isLocked,
            ]);
        });
    }

    public function videoTools($videoId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($videoId) {
            $video = Video::findOrFail($videoId);
            return $this->successResponse($video->tools()->select('tools.id', 'tools.name')->get());
        });
    }

    public function markWatched($videoId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($videoId) {
            $user = auth('api')->user();
            $video = Video::findOrFail($videoId);

            VideoWatch::firstOrCreate([
                'user_id' => $user->id,
                'video_id' => $video->id,
            ], [
                'watched_at' => now(),
            ]);

            return $this->successResponse(null, 'Video marked as watched');
        });
    }
}
