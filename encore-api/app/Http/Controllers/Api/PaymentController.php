<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\UserMembership;
use App\Models\UserVoucher;
use App\Models\Voucher;
use App\Services\FcmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransaction;

class PaymentController extends Controller
{
    /**
     * Cancel any existing pending transactions for the same user+course.
     * Marks the old payment as expired and releases the voucher if used.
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

            // Release voucher so it can be reused
            if ($tx->voucher_id) {
                Voucher::where('id', $tx->voucher_id)->decrement('used_count');
                UserVoucher::where('user_id', $userId)
                    ->where('voucher_id', $tx->voucher_id)
                    ->update(['is_used' => false, 'used_at' => null]);
            }
        }
    }

    /**
     * Validate purchase: check ownership, apply voucher, compute totals.
     *
     * @return array|JsonResponse  Array on success, JsonResponse on error.
     */
    private function validatePurchase(Request $request): array|JsonResponse
    {
        $user = auth('api')->user();
        $course = Course::select('id', 'title', 'price', 'discount_price')->findOrFail($request->course_id);

        if ($user->hasPurchasedCourse($course->id)) {
            return $this->errorResponse('Anda sudah membeli course ini', null, 400);
        }

        $amount = ($course->discount_price && (float) $course->discount_price > 0 && (float) $course->discount_price < (float) $course->price)
            ? (float) $course->discount_price
            : (float) $course->price;
        $discountAmount = 0;
        $voucherId = null;
        $applyVoucher = false;

        if ($request->voucher_code) {
            $voucher = Voucher::where('code', $request->voucher_code)->first();

            if (!$voucher || !$voucher->isValid()) {
                return $this->errorResponse('Voucher tidak valid atau sudah kadaluarsa', null, 400);
            }

            if ($voucher->is_new_user_only && $user->hasAnySuccessfulTransaction()) {
                return $this->errorResponse('Voucher ini hanya berlaku untuk pengguna baru', null, 400);
            }

            $userVoucher = UserVoucher::where('user_id', $user->id)
                ->where('voucher_id', $voucher->id)
                ->first();

            if ($voucher->visibility === 'private' && !$userVoucher) {
                return $this->errorResponse('Voucher tidak valid', null, 400);
            }

            if ($userVoucher && $userVoucher->is_used) {
                return $this->errorResponse('Voucher sudah pernah digunakan', null, 400);
            }

            if ($voucher->isPublic() && !$userVoucher) {
                $userVoucher = UserVoucher::create([
                    'user_id' => $user->id,
                    'voucher_id' => $voucher->id,
                ]);
            }

            $discountAmount = $voucher->calculateDiscount($amount);
            if ($discountAmount <= 0) {
                return $this->errorResponse('Voucher tidak berlaku untuk pembelian ini', null, 400);
            }

            $voucherId = $voucher->id;
            $applyVoucher = true;
        }

        $grandTotal = max(0, $amount - $discountAmount);

        return [$user, $course, $grandTotal, $discountAmount, $voucherId, $applyVoucher];
    }

    public function create(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'course_id' => 'required|exists:courses,id',
                'method' => 'required|string',
                'voucher_code' => 'nullable|string',
            ]);

            $validated = $this->validatePurchase($request);
            if ($validated instanceof JsonResponse) {
                return $validated;
            }

            [$user, $course, $grandTotal, $discountAmount, $voucherId, $applyVoucher] = $validated;

            return DB::transaction(function () use ($user, $course, $request, $grandTotal, $discountAmount, $voucherId, $applyVoucher) {
                // Cancel any duplicate pending transactions for the same course
                $this->cancelExistingPendingTransactions($user->id, $course->id);

                $payment = Payment::create([
                    'method' => $request->method,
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

                    return $this->successResponse([
                        'transaction' => $transaction->load('course:id,title', 'payment'),
                        'payment' => $payment,
                    ], 'Pembayaran berhasil', 201);
                }

                // Paid — get Midtrans Snap token
                Config::$serverKey = config('midtrans.server_key');
                Config::$isProduction = config('midtrans.is_production');
                Config::$is3ds = config('midtrans.is3ds');

                $finishUrl = 'edugaeni://payment/finish';

                $snapToken = Snap::getSnapToken([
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
                    'callbacks' => [
                        'finish' => $finishUrl,
                    ],
                ]);

                $redirectUrl = config('midtrans.is_production')
                    ? 'https://app.midtrans.com/snap/v2/vtweb/' . $snapToken
                    : 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . $snapToken;

                // Store snap_token for retry payments
                $payment->update([
                    'payment_gateway_response' => json_encode(['snap_token' => $snapToken]),
                ]);

                return $this->successResponse([
                    'snap_token' => $snapToken,
                    'client_key' => config('midtrans.client_key'),
                    'redirect_url' => $redirectUrl,
                    'payment_id' => $payment->id,
                    'transaction' => $transaction->load('course:id,title', 'payment'),
                ], 'Silakan selesaikan pembayaran', 201);
            });
        });
    }

    /**
     * Charge via Midtrans Core API — returns VA number.
     */
    public function charge(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'course_id' => 'required|exists:courses,id',
                'payment_type' => 'required|in:bank_transfer',
                'bank' => 'required|in:bca,bni,bri,mandiri,permata',
                'voucher_code' => 'nullable|string',
            ]);

            $validated = $this->validatePurchase($request);
            if ($validated instanceof JsonResponse) {
                return $validated;
            }

            [$user, $course, $grandTotal, $discountAmount, $voucherId, $applyVoucher] = $validated;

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

                    return $this->successResponse([
                        'transaction' => $transaction->load('course:id,title', 'payment'),
                        'payment' => $payment,
                    ], 'Pembayaran berhasil', 201);
                }

                // Call Midtrans Core API
                Config::$serverKey = config('midtrans.server_key');
                Config::$isProduction = config('midtrans.is_production');
                Config::$isSanitized = true;

                $transactionDetails = [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $grandTotal,
                ];
                $customerDetails = [
                    'first_name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->number_phone ?? '',
                ];

                $chargeParams = [
                    'transaction_details' => $transactionDetails,
                    'customer_details' => $customerDetails,
                    'item_details' => [[
                        'id' => 'course-' . $course->id,
                        'price' => (int) $grandTotal,
                        'quantity' => 1,
                        'name' => substr($course->title, 0, 50),
                    ]],
                ];

                $bank = $request->bank;

                if ($bank === 'mandiri') {
                    // Mandiri uses echannel (bill payment)
                    $chargeParams['payment_type'] = 'echannel';
                    $chargeParams['echannel'] = [
                        'bill_info1' => 'Payment for',
                        'bill_info2' => substr($course->title, 0, 50),
                    ];
                } else {
                    $chargeParams['payment_type'] = 'bank_transfer';
                    $chargeParams['bank_transfer'] = ['bank' => $bank];
                }

                $midtransResponse = CoreApi::charge($chargeParams);

                // Store full response
                $payment->update([
                    'payment_gateway_response' => json_encode($midtransResponse),
                ]);

                // Normalize response for Flutter
                $responseData = [
                    'payment_id' => $payment->id,
                    'payment_type' => $request->payment_type,
                    'bank' => $bank,
                    'order_id' => $orderId,
                    'grand_total' => (int) $grandTotal,
                    'expiry_time' => $midtransResponse->expiry_time ?? null,
                    'transaction' => $transaction->load('course:id,title', 'payment'),
                ];

                if ($bank === 'mandiri') {
                    $responseData['bill_key'] = $midtransResponse->bill_key ?? null;
                    $responseData['biller_code'] = $midtransResponse->biller_code ?? null;
                } elseif ($bank === 'permata') {
                    $responseData['va_number'] = $midtransResponse->permata_va_number ?? null;
                } else {
                    // BCA, BNI, BRI
                    $vaNumbers = $midtransResponse->va_numbers ?? [];
                    $responseData['va_number'] = !empty($vaNumbers) ? $vaNumbers[0]->va_number : null;
                }

                return $this->successResponse($responseData, 'Silakan selesaikan pembayaran', 201);
            });
        });
    }

    public function callback(Request $request): JsonResponse
    {
        $serverKey = config('midtrans.server_key');
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');
        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');

        // Verify signature
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if ($expectedSignature !== $signatureKey) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::where('payment_gateway_id', $orderId)->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        // Store full callback response
        $payment->update([
            'payment_gateway_response' => json_encode($request->all()),
        ]);

        // Map Midtrans status
        if ($transactionStatus === 'capture') {
            // For credit card: check fraud status
            if ($fraudStatus === 'accept') {
                $payment->markAsSuccess();
            } elseif ($fraudStatus === 'challenge') {
                // Keep pending, wait for manual review
            } else {
                $payment->markAsFailed();
            }
        } elseif ($transactionStatus === 'settlement') {
            $payment->markAsSuccess();
        } elseif (in_array($transactionStatus, ['deny', 'cancel'])) {
            $payment->markAsFailed();
        } elseif ($transactionStatus === 'expire') {
            $payment->markAsExpired();
        }
        // 'pending' — no status change needed

        // Send FCM notification on success
        if (in_array($transactionStatus, ['capture', 'settlement']) && ($fraudStatus ?? 'accept') === 'accept') {
            // Check if this is a membership payment
            if (str_starts_with($orderId, 'MEMBER-')) {
                $this->handleMembershipPaymentSuccess($payment);
            } else {
                try {
                    $transaction = $payment->transaction()->with('course:id,title')->first();
                    if ($transaction) {
                        $user = $transaction->user;
                        $fcmService = new FcmService();
                        $fcmService->notifyUser(
                            $user,
                            'Pembayaran Berhasil',
                            "Pembayaran untuk course \"{$transaction->course->title}\" telah berhasil. Selamat belajar!",
                            'transaction',
                            ['course_id' => (string) $transaction->course_id, 'transaction_id' => (string) $transaction->id],
                        );
                    }
                } catch (\Exception $e) {
                    // Notification failure should not break callback
                }
            }
        }

        activity('payment')
            ->performedOn($payment)
            ->withProperties([
                'payment_gateway_id' => $orderId,
                'status' => $transactionStatus,
                'payment_id' => $payment->id,
            ])
            ->event('callback')
            ->log("Payment callback: {$orderId} → {$transactionStatus}");

        return response()->json(['message' => 'OK']);
    }

    public function status(string $paymentId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($paymentId) {
            $payment = Payment::findOrFail($paymentId);
            $midtransChecked = false;
            $midtransTransactionStatus = null;
            $midtransError = null;

            // If still pending, check real status from Midtrans via direct HTTP call
            if ($payment->status === 'pending' && $payment->payment_gateway_id) {
                $serverKey = config('midtrans.server_key');
                $isProduction = config('midtrans.is_production');
                $baseUrl = $isProduction
                    ? 'https://api.midtrans.com'
                    : 'https://api.sandbox.midtrans.com';

                try {
                    $response = Http::withBasicAuth($serverKey, '')
                        ->acceptJson()
                        ->timeout(15)
                        ->get("{$baseUrl}/v2/{$payment->payment_gateway_id}/status");

                    $midtransData = $response->json();
                    $midtransChecked = true;
                    $midtransStatusCode = $midtransData['status_code'] ?? null;
                    $transactionStatus = $midtransData['transaction_status'] ?? null;
                    $fraudStatus = $midtransData['fraud_status'] ?? 'accept';
                    $midtransTransactionStatus = $transactionStatus;

                    \Log::info("Midtrans status for payment #{$paymentId} (order: {$payment->payment_gateway_id}): status_code={$midtransStatusCode}, transaction_status={$transactionStatus}");

                    // Only process if Midtrans found the transaction (status_code 200)
                    if ($midtransStatusCode === '200' || $midtransStatusCode === '201') {
                        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                            $payment->markAsSuccess();

                            // Handle membership vs course payment
                            if (str_starts_with($payment->payment_gateway_id, 'MEMBER-')) {
                                $this->handleMembershipPaymentSuccess($payment);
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
                                    // FCM failure should not break status check
                                }
                            }
                        } elseif (in_array($transactionStatus, ['deny', 'cancel'])) {
                            $payment->markAsFailed();
                        } elseif ($transactionStatus === 'expire') {
                            $payment->markAsExpired();
                        }
                    } else {
                        $midtransError = $midtransData['status_message'] ?? "Midtrans status_code: {$midtransStatusCode}";
                        \Log::warning("Midtrans status check non-200 for payment #{$paymentId}: {$midtransError}");
                    }
                } catch (\Exception $e) {
                    $midtransError = $e->getMessage();
                    \Log::error("Midtrans status API exception for payment #{$paymentId}: {$midtransError}");
                }
            }

            $result = [
                'status' => $payment->fresh()->status,
                'payment_gateway_id' => $payment->payment_gateway_id,
            ];

            // Include debug info in non-production
            if (!config('midtrans.is_production')) {
                $result['_debug'] = [
                    'midtrans_checked' => $midtransChecked,
                    'midtrans_transaction_status' => $midtransTransactionStatus,
                    'midtrans_error' => $midtransError,
                ];
            }

            return $this->successResponse($result);
        });
    }

    /**
     * Get payment details for pending payments (retry flow).
     * For Core API payments (VA): returns stored VA details.
     * For Snap payments: returns snap token + redirect URL.
     */
    public function pay(string $paymentId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($paymentId) {
            $user = auth('api')->user();

            $payment = Payment::findOrFail($paymentId);

            // Verify this payment belongs to the user
            $transaction = $payment->transaction;
            if (!$transaction || $transaction->user_id !== $user->id) {
                return $this->errorResponse('Transaksi tidak ditemukan', null, 404);
            }

            if ($payment->status !== 'pending') {
                return $this->errorResponse('Pembayaran sudah diproses', null, 400);
            }

            // Core API payments (bank_transfer) — return stored VA details
            if ($payment->method === 'bank_transfer') {
                return $this->getCoreApiPaymentDetails($payment);
            }

            // Snap-based payments — return snap token
            $storedData = json_decode($payment->payment_gateway_response ?? '{}', true);
            $snapToken = $storedData['snap_token'] ?? null;

            // If no stored token, re-generate
            if (!$snapToken) {
                Config::$serverKey = config('midtrans.server_key');
                Config::$isProduction = config('midtrans.is_production');
                Config::$is3ds = config('midtrans.is3ds');

                $course = $transaction->course;
                $finishUrl = 'edugaeni://payment/finish';

                $snapToken = Snap::getSnapToken([
                    'transaction_details' => [
                        'order_id' => $payment->payment_gateway_id,
                        'gross_amount' => (int) $payment->amount,
                    ],
                    'customer_details' => [
                        'first_name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->number_phone ?? '',
                    ],
                    'item_details' => [[
                        'id' => 'course-' . $transaction->course_id,
                        'price' => (int) $payment->amount,
                        'quantity' => 1,
                        'name' => substr($course->title ?? 'Course', 0, 50),
                    ]],
                    'callbacks' => [
                        'finish' => $finishUrl,
                    ],
                ]);

                $payment->update([
                    'payment_gateway_response' => json_encode(['snap_token' => $snapToken]),
                ]);
            }

            $redirectUrl = config('midtrans.is_production')
                ? 'https://app.midtrans.com/snap/v2/vtweb/' . $snapToken
                : 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . $snapToken;

            return $this->successResponse([
                'snap_token' => $snapToken,
                'client_key' => config('midtrans.client_key'),
                'redirect_url' => $redirectUrl,
                'payment_id' => $payment->id,
            ]);
        });
    }

    /**
     * Extract Core API payment details (VA number) from stored response.
     * Falls back to Midtrans Status API if stored data was overwritten.
     */
    private function getCoreApiPaymentDetails(Payment $payment): JsonResponse
    {
        $storedData = json_decode($payment->payment_gateway_response ?? '{}', true);

        $responseData = [
            'payment_id' => $payment->id,
            'payment_type' => $payment->method,
            'grand_total' => (int) $payment->amount,
            'expiry_time' => $storedData['expiry_time'] ?? null,
        ];

        // Extract VA details from stored charge response
        $this->extractCoreApiDetails($storedData, $responseData);

        // If we couldn't get details from stored response, try Midtrans Status API
        $hasDetails = !empty($responseData['va_number']) || !empty($responseData['bill_key']);

        if (!$hasDetails && $payment->payment_gateway_id) {
            try {
                Config::$serverKey = config('midtrans.server_key');
                Config::$isProduction = config('midtrans.is_production');

                $midtransStatus = MidtransTransaction::status($payment->payment_gateway_id);
                $statusData = json_decode(json_encode($midtransStatus), true);

                $this->extractCoreApiDetails($statusData, $responseData);
                $responseData['expiry_time'] = $statusData['expiry_time'] ?? $responseData['expiry_time'];
            } catch (\Exception $e) {
                \Log::warning("Midtrans status API failed for pay() retry (payment #{$payment->id}): " . $e->getMessage());
            }
        }

        return $this->successResponse($responseData);
    }

    /**
     * Extract VA number or bill key from a Midtrans response array.
     */
    private function extractCoreApiDetails(array $data, array &$responseData): void
    {
        // Mandiri echannel
        if (isset($data['bill_key'])) {
            $responseData['bank'] = 'mandiri';
            $responseData['bill_key'] = $data['bill_key'];
            $responseData['biller_code'] = $data['biller_code'] ?? null;
        }
        // Permata
        elseif (isset($data['permata_va_number'])) {
            $responseData['bank'] = 'permata';
            $responseData['va_number'] = $data['permata_va_number'];
        }
        // BCA, BNI, BRI
        elseif (isset($data['va_numbers']) && is_array($data['va_numbers']) && !empty($data['va_numbers'])) {
            $first = is_array($data['va_numbers'][0]) ? $data['va_numbers'][0] : (array) $data['va_numbers'][0];
            $responseData['bank'] = $first['bank'] ?? null;
            $responseData['va_number'] = $first['va_number'] ?? null;
        }
    }

    /**
     * Handle membership payment success — activate membership and notify user.
     */
    private function handleMembershipPaymentSuccess(Payment $payment): void
    {
        try {
            $membership = UserMembership::where('payment_id', $payment->id)->first();
            if ($membership) {
                $plan = $membership->membershipPlan;
                $membership->update([
                    'status' => 'active',
                    'starts_at' => now(),
                    'expires_at' => $plan ? $plan->calculateExpiresAt(now()) : null,
                ]);

                $user = $membership->user;
                if ($user && $plan) {
                    $fcmService = new FcmService();
                    $fcmService->notifyUser(
                        $user,
                        'Membership Aktif',
                        "Membership \"{$plan->name}\" Anda telah aktif. Selamat menikmati fitur premium!",
                        'membership',
                        ['membership_id' => (string) $membership->id],
                    );
                }
            }
        } catch (\Exception $e) {
            \Log::error('Membership activation failed', ['payment_id' => $payment->id, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Finish redirect page — shown after Midtrans payment completes.
     * User sees this in the in-app browser, then closes to return to the app.
     */
    public function finish(Request $request): Response
    {
        $status = $request->query('transaction_status', $request->query('status_code', ''));

        $icon = '&#10004;';
        $title = 'Pembayaran Diproses';
        $message = 'Silakan kembali ke aplikasi.';
        $color = '#00BECF';

        if (in_array($status, ['settlement', 'capture', '200'])) {
            $icon = '&#10004;';
            $title = 'Pembayaran Berhasil!';
            $message = 'Tutup halaman ini untuk kembali ke aplikasi.';
            $color = '#10B981';
        } elseif ($status === 'pending' || $status === '201') {
            $icon = '&#9202;';
            $title = 'Menunggu Pembayaran';
            $message = 'Selesaikan pembayaran, lalu kembali ke aplikasi.';
            $color = '#F59E0B';
        } elseif (in_array($status, ['deny', 'cancel', 'expire', '202', '300'])) {
            $icon = '&#10060;';
            $title = 'Pembayaran Gagal';
            $message = 'Silakan coba lagi dari aplikasi.';
            $color = '#EF4444';
        }

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #F9FAFB; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 24px; }
        .card { background: white; border-radius: 20px; padding: 40px 28px; text-align: center; max-width: 360px; width: 100%; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .icon { font-size: 56px; margin-bottom: 16px; }
        h1 { font-size: 22px; color: #1F2937; margin-bottom: 8px; }
        p { font-size: 15px; color: #6B7280; line-height: 1.6; }
        .status-bar { width: 60px; height: 4px; background: {$color}; border-radius: 2px; margin: 16px auto 0; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">{$icon}</div>
        <h1 style="color: {$color}">{$title}</h1>
        <p>{$message}</p>
        <div class="status-bar"></div>
    </div>
</body>
</html>
HTML;

        return response($html, 200)->header('Content-Type', 'text/html');
    }
}
