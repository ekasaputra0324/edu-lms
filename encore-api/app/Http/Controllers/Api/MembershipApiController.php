<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\UserMembership;
use App\Services\FcmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\CoreApi;

class MembershipApiController extends Controller
{
    /**
     * List active membership plans (public).
     */
    public function plans(): JsonResponse
    {
        $plans = MembershipPlan::active()
            ->ordered()
            ->get()
            ->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'slug' => $plan->slug,
                    'description' => $plan->description,
                    'benefits' => $plan->benefits ?? [],
                    'price' => (float) $plan->price,
                    'duration_type' => $plan->duration_type,
                    'duration_label' => $plan->getDurationLabel(),
                    'duration_days' => $plan->getDurationDays(),
                    'show_price' => $plan->show_price,
                    'whatsapp_number' => $plan->show_price ? null : $plan->whatsapp_number,
                    'whatsapp_message' => $plan->show_price ? null : $plan->whatsapp_message,
                    'is_featured' => $plan->is_featured,
                ];
            });

        return $this->successResponse($plans);
    }

    /**
     * Subscribe to a membership plan (auth required).
     */
    public function subscribe(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'membership_plan_id' => 'required|exists:membership_plans,id',
                'payment_type' => 'required|in:bank_transfer',
                'bank' => 'required|in:bca,bni,bri,mandiri,permata',
            ]);

            $user = auth('api')->user();
            $plan = MembershipPlan::active()->findOrFail($request->membership_plan_id);

            if ($user->hasMembership()) {
                return $this->errorResponse('Anda sudah memiliki membership aktif', null, 400);
            }

            if (!$plan->show_price) {
                return $this->errorResponse('Paket ini tidak tersedia untuk pembayaran online', null, 400);
            }

            $grandTotal = (int) $plan->price;

            return DB::transaction(function () use ($user, $plan, $request, $grandTotal) {
                // Cancel existing pending memberships
                $pendingMemberships = UserMembership::where('user_id', $user->id)
                    ->where('status', 'pending')
                    ->with('payment')
                    ->get();

                foreach ($pendingMemberships as $m) {
                    if ($m->payment && $m->payment->isPending()) {
                        $m->payment->markAsExpired();
                    }
                    $m->update(['status' => 'cancelled']);
                }

                $payment = Payment::create([
                    'method' => 'bank_transfer',
                    'amount' => $grandTotal,
                    'date' => now()->toDateString(),
                    'status' => 'pending',
                ]);

                $orderId = 'MEMBER-' . substr(str_replace('-', '', $payment->id), 0, 12) . '-' . time();
                $payment->update(['payment_gateway_id' => $orderId]);

                $membership = UserMembership::create([
                    'user_id' => $user->id,
                    'membership_plan_id' => $plan->id,
                    'payment_id' => $payment->id,
                    'starts_at' => now(),
                    'expires_at' => $plan->calculateExpiresAt(now()),
                    'status' => 'pending',
                    'midtrans_order_id' => $orderId,
                ]);

                Transaction::create([
                    'user_id' => $user->id,
                    'membership_plan_id' => $plan->id,
                    'payment_id' => $payment->id,
                    'date' => now()->toDateString(),
                    'grand_total' => $grandTotal,
                ]);

                // Free plan
                if ($grandTotal === 0) {
                    $payment->markAsSuccess();
                    $membership->update(['status' => 'active']);

                    return $this->successResponse([
                        'membership' => $membership->load('membershipPlan'),
                        'payment' => $payment,
                    ], 'Membership berhasil diaktifkan', 201);
                }

                // Midtrans Core API
                Config::$serverKey = config('midtrans.server_key');
                Config::$isProduction = config('midtrans.is_production');
                Config::$isSanitized = true;

                $chargeParams = [
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => $grandTotal,
                    ],
                    'customer_details' => [
                        'first_name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->number_phone ?? '',
                    ],
                    'item_details' => [[
                        'id' => 'membership-' . $plan->id,
                        'price' => $grandTotal,
                        'quantity' => 1,
                        'name' => substr('Membership: ' . $plan->name, 0, 50),
                    ]],
                ];

                $bank = $request->bank;

                if ($bank === 'mandiri') {
                    $chargeParams['payment_type'] = 'echannel';
                    $chargeParams['echannel'] = [
                        'bill_info1' => 'Payment for',
                        'bill_info2' => substr('Membership ' . $plan->name, 0, 50),
                    ];
                } else {
                    $chargeParams['payment_type'] = 'bank_transfer';
                    $chargeParams['bank_transfer'] = ['bank' => $bank];
                }

                $midtransResponse = CoreApi::charge($chargeParams);

                $payment->update([
                    'payment_gateway_response' => json_encode($midtransResponse),
                ]);

                $responseData = [
                    'payment_id' => $payment->id,
                    'payment_type' => $request->payment_type,
                    'bank' => $bank,
                    'order_id' => $orderId,
                    'grand_total' => $grandTotal,
                    'expiry_time' => $midtransResponse->expiry_time ?? null,
                    'membership' => $membership->load('membershipPlan'),
                ];

                if ($bank === 'mandiri') {
                    $responseData['bill_key'] = $midtransResponse->bill_key ?? null;
                    $responseData['biller_code'] = $midtransResponse->biller_code ?? null;
                } elseif ($bank === 'permata') {
                    $responseData['va_number'] = $midtransResponse->permata_va_number ?? null;
                } else {
                    $vaNumbers = $midtransResponse->va_numbers ?? [];
                    $responseData['va_number'] = !empty($vaNumbers) ? $vaNumbers[0]->va_number : null;
                }

                return $this->successResponse($responseData, 'Silakan selesaikan pembayaran', 201);
            });
        });
    }

    /**
     * Get current user's active membership.
     */
    public function myMembership(): JsonResponse
    {
        $user = auth('api')->user();

        $activeMembership = UserMembership::where('user_id', $user->id)
            ->active()
            ->with('membershipPlan')
            ->latest()
            ->first();

        if (!$activeMembership) {
            return $this->successResponse(null, 'Tidak ada membership aktif');
        }

        return $this->successResponse([
            'id' => $activeMembership->id,
            'plan' => [
                'id' => $activeMembership->membershipPlan->id,
                'name' => $activeMembership->membershipPlan->name,
                'benefits' => $activeMembership->membershipPlan->benefits ?? [],
            ],
            'starts_at' => $activeMembership->starts_at->toISOString(),
            'expires_at' => $activeMembership->expires_at?->toISOString(),
            'status' => $activeMembership->status,
            'days_remaining' => $activeMembership->daysRemaining(),
            'is_lifetime' => $activeMembership->expires_at === null,
        ]);
    }
}
