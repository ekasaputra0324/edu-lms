<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\TransactionReceipt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $user = auth('api')->user();

            $transactions = $user->transactions()
                ->with([
                    'course' => function ($q) {
                        $q->with(['typeCourse', 'instructors'])
                            ->withCount('reviews')
                            ->withAvg('reviews', 'rating');
                    },
                    'payment:id,method,amount,status,date',
                    'voucher:id,code,discount_value,discount_type',
                ])
                ->latest()
                ->paginate($request->get('per_page', 10));

            return $this->successResponse($transactions);
        });
    }

    public function show($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $user = auth('api')->user();

            $transaction = $user->transactions()
                ->with([
                    'course' => function ($q) {
                        $q->with(['typeCourse', 'instructors']);
                    },
                    'payment',
                    'voucher:id,code,discount_value,discount_type',
                ])
                ->findOrFail($id);

            return $this->successResponse($transaction);
        });
    }

    public function sendReceipt($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $user = auth('api')->user();

            $transaction = $user->transactions()->findOrFail($id);

            Mail::to($user->email)->send(new TransactionReceipt($transaction));

            return $this->successResponse(null, 'Nota berhasil dikirim ke ' . $user->email);
        });
    }
}
