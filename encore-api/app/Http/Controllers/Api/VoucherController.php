<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\UserVoucher;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function myVouchers(): JsonResponse
    {
        return $this->handleTryCatch(function () {
            $user = auth('api')->user();

            $hasTransaction = $user->hasAnySuccessfulTransaction();

            // Get user's pivot data in single query
            $userVouchers = UserVoucher::where('user_id', $user->id)
                ->get()
                ->keyBy('voucher_id');

            $assignedVoucherIds = $userVouchers->pluck('voucher_id')->toArray();

            // Single query: get public valid vouchers + private assigned vouchers
            $allVouchers = Voucher::where(function ($q) {
                $q->where('visibility', 'public')
                    ->where('is_active', true)
                    ->where('end_date', '>=', now()->toDateString())
                    ->where('start_date', '<=', now()->toDateString())
                    ->whereColumn('used_count', '<', 'quota');
            })->when(!empty($assignedVoucherIds), function ($q) use ($assignedVoucherIds) {
                $q->orWhere(function ($q) use ($assignedVoucherIds) {
                    $q->where('visibility', 'private')
                        ->whereIn('id', $assignedVoucherIds);
                });
            })->get();

            $mapped = $allVouchers->map(function ($voucher) use ($userVouchers, $hasTransaction) {
                $pivot = $userVouchers->get($voucher->id);
                $isUsed = $pivot ? (bool) $pivot->is_used : false;
                $usedAt = $pivot?->used_at?->toISOString();

                $isActive = $voucher->is_active
                    && $voucher->used_count < $voucher->quota
                    && now()->lte($voucher->end_date);

                $isAvailable = !$isUsed && $isActive;
                if ($isAvailable && $voucher->is_new_user_only && $hasTransaction) {
                    $isAvailable = false;
                }

                return [
                    'id' => $voucher->id,
                    'code' => $voucher->code,
                    'discount_type' => $voucher->discount_type,
                    'discount_value' => $voucher->discount_value,
                    'min_purchase' => $voucher->min_purchase,
                    'max_discount' => $voucher->max_discount,
                    'is_used' => $isUsed,
                    'used_at' => $usedAt,
                    'start_date' => $voucher->start_date->toDateString(),
                    'end_date' => $voucher->end_date->toDateString(),
                    'is_active' => $isActive,
                    'is_available' => $isAvailable,
                    'is_new_user_only' => (bool) $voucher->is_new_user_only,
                    'terms' => $voucher->terms,
                    'visibility' => $voucher->visibility,
                ];
            });

            $sorted = $mapped->sortByDesc(fn($v) => [$v['is_available'] ? 1 : 0, $v['id']])->values();

            return $this->successResponse($sorted, 'Voucher saya');
        });
    }

    public function check(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'code' => 'required|string',
                'course_id' => 'required|string|exists:courses,id',
            ]);

            $course = Course::select('id', 'price', 'discount_price')->findOrFail($request->course_id);
            $amount = ($course->discount_price && (float) $course->discount_price > 0 && (float) $course->discount_price < (float) $course->price)
                ? (float) $course->discount_price
                : (float) $course->price;

            $voucher = Voucher::where('code', $request->code)->first();

            if (!$voucher) {
                return $this->errorResponse('Voucher tidak ditemukan', null, 404);
            }

            if (!$voucher->isValid()) {
                return $this->errorResponse('Voucher sudah tidak berlaku atau kuota habis', null, 400);
            }

            $user = auth('api')->user();

            if ($voucher->is_new_user_only && $user->hasAnySuccessfulTransaction()) {
                return $this->errorResponse('Voucher ini hanya berlaku untuk pengguna baru', null, 400);
            }

            $userVoucher = UserVoucher::where('user_id', $user->id)
                ->where('voucher_id', $voucher->id)
                ->first();

            if ($userVoucher && $userVoucher->is_used) {
                return $this->errorResponse('Voucher sudah pernah digunakan', null, 400);
            }

            if ($voucher->visibility === 'private' && !$userVoucher) {
                return $this->errorResponse('Voucher tidak ditemukan', null, 404);
            }

            $discount = $voucher->calculateDiscount($amount);

            if ($discount <= 0) {
                return $this->errorResponse('Voucher tidak berlaku untuk jumlah pembelian ini', null, 400);
            }

            return $this->successResponse([
                'voucher' => $voucher->only(['id', 'code', 'discount_type', 'discount_value']),
                'original_amount' => $amount,
                'discount_amount' => $discount,
                'final_amount' => max(0, $amount - $discount),
            ], 'Voucher valid');
        });
    }
}
