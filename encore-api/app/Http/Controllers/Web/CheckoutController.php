<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\UserMembership;
use App\Models\UserVoucher;
use App\Models\Voucher;
use App\Services\FcmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Transaction as MidtransTransaction;

class CheckoutController extends Controller
{
    /**
     * Show checkout page for a course.
     */
    public function show(Course $course)
    {
        $user = auth()->user();
        $course->load(['instructors:id,name,role', 'typeCourse:id,name']);

        if ($user->hasAccessToCourse($course->id)) {
            return redirect()->route('courses.play', $course);
        }

        $amount = ($course->discount_price && (float) $course->discount_price > 0 && (float) $course->discount_price < (float) $course->price)
            ? (float) $course->discount_price
            : (float) $course->price;

        $hasDiscount = $course->discount_price && $course->discount_price < $course->price;
        $discountPercent = $hasDiscount ? round((1 - $course->discount_price / $course->price) * 100) : 0;

        return view('user.checkout', compact('course', 'amount', 'hasDiscount', 'discountPercent'));
    }

    /**
     * AJAX — validate voucher code and return discount calculation.
     */
    public function checkVoucher(Request $request): JsonResponse
    {
        try {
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
                return response()->json(['success' => false, 'message' => 'Voucher tidak ditemukan'], 404);
            }

            if (!$voucher->isValid()) {
                return response()->json(['success' => false, 'message' => 'Voucher sudah tidak berlaku atau kuota habis'], 400);
            }

            $user = auth()->user();

            if ($voucher->is_new_user_only && $user->hasAnySuccessfulTransaction()) {
                return response()->json(['success' => false, 'message' => 'Voucher ini hanya berlaku untuk pengguna baru'], 400);
            }

            $userVoucher = UserVoucher::where('user_id', $user->id)
                ->where('voucher_id', $voucher->id)
                ->first();

            if ($userVoucher && $userVoucher->is_used) {
                return response()->json(['success' => false, 'message' => 'Voucher sudah pernah digunakan'], 400);
            }

            if ($voucher->visibility === 'private' && !$userVoucher) {
                return response()->json(['success' => false, 'message' => 'Voucher tidak ditemukan'], 404);
            }

            $discount = $voucher->calculateDiscount($amount);

            if ($discount <= 0) {
                return response()->json(['success' => false, 'message' => 'Voucher tidak berlaku untuk jumlah pembelian ini'], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Voucher valid',
                'data' => [
                    'voucher' => $voucher->only(['id', 'code', 'discount_type', 'discount_value']),
                    'original_amount' => $amount,
                    'discount_amount' => $discount,
                    'final_amount' => max(0, $amount - $discount),
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Data tidak valid', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan'], 500);
        }
    }

    /**
     * Process payment — create Payment+Transaction, call Midtrans Core API.
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'payment_type' => 'required|in:bank_transfer',
            'bank' => 'required|in:bca,bni,bri,mandiri,permata',
            'voucher_code' => 'nullable|string',
        ]);

        $user = auth()->user();
        $course = Course::select('id', 'title', 'slug', 'price', 'discount_price')->findOrFail($request->course_id);

        if ($user->hasAccessToCourse($course->id)) {
            return redirect()->route('courses.play', $course);
        }

        // Calculate amount
        $amount = ($course->discount_price && (float) $course->discount_price > 0 && (float) $course->discount_price < (float) $course->price)
            ? (float) $course->discount_price
            : (float) $course->price;
        $discountAmount = 0;
        $voucherId = null;
        $applyVoucher = false;

        // Validate voucher if provided
        if ($request->voucher_code) {
            $voucher = Voucher::where('code', $request->voucher_code)->first();

            if (!$voucher || !$voucher->isValid()) {
                return back()->with('error', 'Voucher tidak valid atau sudah kadaluarsa');
            }

            if ($voucher->is_new_user_only && $user->hasAnySuccessfulTransaction()) {
                return back()->with('error', 'Voucher ini hanya berlaku untuk pengguna baru');
            }

            $userVoucher = UserVoucher::where('user_id', $user->id)
                ->where('voucher_id', $voucher->id)
                ->first();

            if ($voucher->visibility === 'private' && !$userVoucher) {
                return back()->with('error', 'Voucher tidak valid');
            }

            if ($userVoucher && $userVoucher->is_used) {
                return back()->with('error', 'Voucher sudah pernah digunakan');
            }

            if ($voucher->isPublic() && !$userVoucher) {
                $userVoucher = UserVoucher::create([
                    'user_id' => $user->id,
                    'voucher_id' => $voucher->id,
                ]);
            }

            $discountAmount = $voucher->calculateDiscount($amount);
            if ($discountAmount <= 0) {
                return back()->with('error', 'Voucher tidak berlaku untuk pembelian ini');
            }

            $voucherId = $voucher->id;
            $applyVoucher = true;
        }

        $grandTotal = max(0, $amount - $discountAmount);

        return DB::transaction(function () use ($user, $course, $request, $grandTotal, $discountAmount, $voucherId, $applyVoucher) {
            // Cancel any duplicate pending transactions for the same course
            $this->cancelExistingPendingTransactions($user->id, $course->id);

            $payment = Payment::create([
                'method' => 'bank_transfer',
                'amount' => $grandTotal,
                'date' => now()->toDateString(),
                'status' => 'pending',
            ]);

            $orderId = 'ENCORE-' . substr(str_replace('-', '', $payment->id), 0, 12) . '-' . time();
            $payment->update(['payment_gateway_id' => $orderId]);

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'payment_id' => $payment->id,
                'voucher_id' => $voucherId,
                'date' => now()->toDateString(),
                'grand_total' => $grandTotal,
                'discount_amount' => $discountAmount,
                'apply_voucher' => $applyVoucher,
            ]);

            if ($voucherId) {
                Voucher::where('id', $voucherId)->increment('used_count');
                UserVoucher::where('user_id', $user->id)
                    ->where('voucher_id', $voucherId)
                    ->update(['is_used' => true, 'used_at' => now()]);
            }

            // Free (voucher 100%) — mark success immediately
            if ((int) $grandTotal === 0) {
                $payment->markAsSuccess();

                try {
                    $fcmService = new FcmService();
                    $fcmService->notifyUser(
                        $user,
                        'Pembayaran Berhasil',
                        "Pembayaran untuk course \"{$course->title}\" telah berhasil. Selamat belajar!",
                        'transaction',
                        ['course_id' => (string) $course->id, 'transaction_id' => (string) $transaction->id],
                    );
                } catch (\Exception $e) {
                    // Notification failure should not break payment flow
                }

                return redirect()->route('courses.play', $course)->with('success', 'Pembayaran berhasil! Selamat belajar.');
            }

            // Call Midtrans Core API
            Config::$serverKey = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production');
            Config::$isSanitized = true;

            $chargeParams = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $grandTotal,
                ],
                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->number_phone ?? '',
                ],
                'item_details' => [[
                    'id' => 'course-' . $course->id,
                    'price' => (int) $grandTotal,
                    'quantity' => 1,
                    'name' => substr($course->title, 0, 50),
                ]],
            ];

            $bank = $request->bank;

            if ($bank === 'mandiri') {
                $chargeParams['payment_type'] = 'echannel';
                $chargeParams['echannel'] = [
                    'bill_info1' => 'Payment for',
                    'bill_info2' => substr($course->title, 0, 50),
                ];
            } else {
                $chargeParams['payment_type'] = 'bank_transfer';
                $chargeParams['bank_transfer'] = ['bank' => $bank];
            }

            try {
                $midtransResponse = CoreApi::charge($chargeParams);
            } catch (\Exception $e) {
                \Log::error('Midtrans charge failed', [
                    'payment_id' => $payment->id,
                    'payment_type' => $request->payment_type,
                    'error' => $e->getMessage(),
                ]);
                $payment->markAsFailed();
                return back()->with('error', 'Gagal memproses pembayaran. Silakan coba lagi.');
            }

            // Store full response
            $payment->update([
                'payment_gateway_response' => json_encode($midtransResponse),
            ]);

            return redirect("/user/payment/{$payment->id}/pending");
        });
    }

    /**
     * Show payment pending page with VA info.
     */
    public function paymentPending(string $paymentId)
    {
        $user = auth()->user();
        $payment = Payment::findOrFail($paymentId);

        // Check if this is a membership payment
        $isMembership = str_starts_with($payment->payment_gateway_id ?? '', 'MEMBER-');
        $transaction = null;
        $membership = null;

        if ($isMembership) {
            $membership = UserMembership::where('payment_id', $payment->id)->with('membershipPlan')->first();
            if (!$membership || $membership->user_id !== $user->id) {
                abort(404);
            }
        } else {
            $transaction = $payment->transaction()->with('course:id,title,slug,thumbnail')->first();
            if (!$transaction || $transaction->user_id !== $user->id) {
                abort(404);
            }
        }

        $response = json_decode($payment->payment_gateway_response ?? '{}');

        // Extract VA data from Midtrans response
        $vaNumber = null;
        $billerCode = null;
        $billKey = null;
        $bank = null;
        $expiryTime = $response->expiry_time ?? null;

        // Check for Mandiri echannel
        if (isset($response->biller_code)) {
            $bank = 'mandiri';
            $billerCode = $response->biller_code;
            $billKey = $response->bill_key;
        } elseif (isset($response->permata_va_number)) {
            $bank = 'permata';
            $vaNumber = $response->permata_va_number;
        } elseif (isset($response->va_numbers) && !empty($response->va_numbers)) {
            $bank = $response->va_numbers[0]->bank ?? null;
            $vaNumber = $response->va_numbers[0]->va_number ?? null;
        }

        return view('user.payment-pending', compact(
            'payment', 'transaction', 'membership', 'isMembership', 'vaNumber',
            'billerCode', 'billKey', 'bank', 'expiryTime'
        ));
    }

    /**
     * AJAX — poll payment status.
     */
    public function paymentStatus(string $paymentId): JsonResponse
    {
        $user = auth()->user();
        $payment = Payment::findOrFail($paymentId);

        $isMembership = str_starts_with($payment->payment_gateway_id ?? '', 'MEMBER-');

        // Verify ownership
        if ($isMembership) {
            $membership = UserMembership::where('payment_id', $payment->id)->first();
            if (!$membership || $membership->user_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Not found'], 404);
            }
        } else {
            $transaction = $payment->transaction;
            if (!$transaction || $transaction->user_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Not found'], 404);
            }
        }

        // If still pending, check real status from Midtrans
        if ($payment->status === 'pending' && $payment->payment_gateway_id) {
            try {
                Config::$serverKey = config('midtrans.server_key');
                Config::$isProduction = config('midtrans.is_production');

                $midtransStatus = MidtransTransaction::status($payment->payment_gateway_id);
                $transactionStatus = $midtransStatus->transaction_status ?? null;
                $fraudStatus = $midtransStatus->fraud_status ?? 'accept';

                $payment->update([
                    'payment_gateway_response' => json_encode((array) $midtransStatus),
                ]);

                if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                    $payment->markAsSuccess();

                    if ($isMembership) {
                        // Activate membership
                        $membership = UserMembership::where('payment_id', $payment->id)->with('membershipPlan')->first();
                        if ($membership) {
                            $plan = $membership->membershipPlan;
                            $membership->update([
                                'status' => 'active',
                                'starts_at' => now(),
                                'expires_at' => $plan ? $plan->calculateExpiresAt(now()) : null,
                            ]);
                        }
                    } else {
                        try {
                            $transaction = $payment->transaction()->with('course:id,title')->first();
                            if ($transaction) {
                                $fcmService = new FcmService();
                                $fcmService->notifyUser(
                                    $transaction->user,
                                    'Pembayaran Berhasil',
                                    "Pembayaran untuk course \"{$transaction->course->title}\" telah berhasil. Selamat belajar!",
                                    'transaction',
                                    ['course_id' => (string) $transaction->course_id, 'transaction_id' => (string) $transaction->id],
                                );
                            }
                        } catch (\Exception $e) {
                            // ignore
                        }
                    }
                } elseif (in_array($transactionStatus, ['deny', 'cancel'])) {
                    $payment->markAsFailed();
                } elseif ($transactionStatus === 'expire') {
                    $payment->markAsExpired();
                }
            } catch (\Exception $e) {
                // Midtrans API call failed — return current DB status
            }
        }

        $responseData = [
            'status' => $payment->fresh()->status,
            'is_membership' => $isMembership,
        ];

        if (!$isMembership && isset($transaction)) {
            $responseData['course_id'] = $transaction->course_id;
        }

        return response()->json([
            'success' => true,
            'data' => $responseData,
        ]);
    }

    /**
     * Cancel existing pending transactions for user+course.
     */
    private function cancelExistingPendingTransactions(string $userId, string $courseId): void
    {
        $pendingTransactions = Transaction::where('user_id', $userId)
            ->where('course_id', $courseId)
            ->whereHas('payment', function ($q) {
                $q->where('status', 'pending');
            })
            ->with('payment')
            ->get();

        foreach ($pendingTransactions as $tx) {
            if ($tx->payment) {
                $tx->payment->markAsExpired();
            }

            if ($tx->voucher_id) {
                Voucher::where('id', $tx->voucher_id)->decrement('used_count');
                UserVoucher::where('user_id', $userId)
                    ->where('voucher_id', $tx->voucher_id)
                    ->update(['is_used' => false, 'used_at' => null]);
            }
        }
    }
}
