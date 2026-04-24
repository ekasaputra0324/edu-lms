<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MyCourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $user = auth('api')->user();

            $myCourses = Transaction::where('transactions.user_id', $user->id)
                ->join('payments', 'transactions.payment_id', '=', 'payments.id')
                ->where('payments.status', 'success')
                ->select('transactions.*')
                ->with(['course' => function ($q) {
                    $q->with(['typeCourse:id,name', 'instructors:id,name,avatar'])
                        ->withCount('materials')
                        ->withCount('reviews')
                        ->withAvg('reviews', 'rating');
                }])
                ->latest('transactions.created_at')
                ->paginate($request->get('per_page', 10));

            return $this->successResponse($myCourses);
        });
    }

    public function show($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $user = auth('api')->user();

            // Cek ownership
            $transaction = Transaction::where('transactions.user_id', $user->id)
                ->where('transactions.course_id', $id)
                ->join('payments', 'transactions.payment_id', '=', 'payments.id')
                ->where('payments.status', 'success')
                ->select('transactions.*')
                ->firstOrFail();

            $course = $transaction->course()->with([
                'typeCourse',
                'instructors',
                'materials' => fn($q) => $q->with('video.tools')->orderBy('order'),
                'reviews' => fn($q) => $q->with('user:id,name')->latest()->limit(10),
            ])
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->first();

            return $this->successResponse([
                'course' => $course,
                'purchased_at' => $transaction->date,
            ]);
        });
    }
}
