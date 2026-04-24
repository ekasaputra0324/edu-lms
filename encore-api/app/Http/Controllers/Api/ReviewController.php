<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index($courseId, Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($courseId, $request) {
            $reviews = Review::where('course_id', $courseId)
                ->with('user:id,name,email')
                ->latest()
                ->limit($request->get('per_page', 10))
                ->get();

            return $this->successResponse($reviews);
        });
    }

    public function store($courseId, Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($courseId, $request) {
            $user = auth('api')->user();

            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'nullable|string|max:1000',
            ]);

            // Cek apakah sudah beli course ini
            $hasPurchased = $user->hasPurchasedCourse($courseId);

            if (!$hasPurchased) {
                return $this->errorResponse('Anda harus membeli course ini terlebih dahulu', null, 403);
            }

            // Cek apakah sudah review
            $existingReview = Review::where('user_id', $user->id)
                ->where('course_id', $courseId)
                ->first();

            if ($existingReview) {
                return $this->errorResponse('Anda sudah memberikan review untuk course ini', null, 400);
            }

            $review = Review::create([
                'user_id' => $user->id,
                'course_id' => $courseId,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            return $this->successResponse($review->load('user:id,name,email'), 'Review berhasil ditambahkan', 201);
        });
    }

    public function destroy($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $user = auth('api')->user();

            $review = Review::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $review->delete();

            return $this->successResponse(null, 'Review berhasil dihapus');
        });
    }
}
