<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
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

class MembershipController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::active()->ordered()->get();
        $user = auth()->user();
        $hasMembership = $user && $user->hasMembership();
        return view('membership', compact('plans', 'hasMembership'));
    }

    public function checkout($slug)
    {
        $plan = MembershipPlan::active()->where('slug', $slug)->firstOrFail();

        if (!$plan->show_price) {
            return redirect('/membership');
        }

        $user = auth()->user();

        if ($user && $user->hasMembership()) {
            return redirect('/membership')->with('error', 'Anda sudah memiliki membership aktif.');
        }

        return view('membership-checkout', compact('plan', 'user'));
    }

    public function checkVoucher(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'code' => 'required|string',
                'membership_plan_id' => 'required|string|exists:membership_plans,id',
            ]);

            $plan = MembershipPlan::select('id', 'price')->findOrFail($request->membership_plan_id);
            $amount = (float) $plan->price;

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

    public function pay(Request $request)
    {
        $request->validate([
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'payment_type' => 'required|in:bank_transfer',
            'bank' => 'required|in:bca,bni,bri,mandiri,permata',
            'voucher_code' => 'nullable|string',
        ]);

        $user = auth()->user();
        $plan = MembershipPlan::active()->findOrFail($request->membership_plan_id);

        if ($user->hasMembership()) {
            return redirect('/membership')->with('error', 'Anda sudah memiliki membership aktif.');
        }

        if (!$plan->show_price) {
            return back()->with('error', 'Paket ini tidak tersedia untuk pembayaran online');
        }

        $amount = (float) $plan->price;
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

        $grandTotal = (int) max(0, $amount - $discountAmount);

        return DB::transaction(function () use ($user, $plan, $request, $grandTotal, $discountAmount, $voucherId, $applyVoucher) {
            // Cancel existing pending membership payments
            $this->cancelExistingPendingMemberships($user->id);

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
                'voucher_id' => $voucherId,
                'discount_amount' => $discountAmount,
                'apply_voucher' => $applyVoucher,
                'starts_at' => now(),
                'expires_at' => $plan->calculateExpiresAt(now()),
                'status' => 'pending',
                'midtrans_order_id' => $orderId,
            ]);

            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'membership_plan_id' => $plan->id,
                'payment_id' => $payment->id,
                'voucher_id' => $voucherId,
                'date' => now()->toDateString(),
                'grand_total' => $grandTotal,
                'discount_amount' => $discountAmount,
                'apply_voucher' => $applyVoucher,
            ]);

            // Mark voucher as used
            if ($voucherId) {
                Voucher::where('id', $voucherId)->increment('used_count');
                UserVoucher::where('user_id', $user->id)
                    ->where('voucher_id', $voucherId)
                    ->update(['is_used' => true, 'used_at' => now()]);
            }

            // Free plan or 100% voucher discount
            if ($grandTotal === 0) {
                $payment->markAsSuccess();
                $membership->update(['status' => 'active']);

                return redirect('/membership')->with('success', 'Membership berhasil diaktifkan!');
            }

            // Call Midtrans Core API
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

            try {
                $midtransResponse = CoreApi::charge($chargeParams);
            } catch (\Exception $e) {
                \Log::error('Midtrans membership charge failed', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage(),
                ]);
                $payment->markAsFailed();
                $membership->update(['status' => 'cancelled']);
                return back()->with('error', 'Gagal memproses pembayaran. Silakan coba lagi.');
            }

            $payment->update([
                'payment_gateway_response' => json_encode($midtransResponse),
            ]);

            return redirect("/user/payment/{$payment->id}/pending");
        });
    }

    private function cancelExistingPendingMemberships(string $userId): void
    {
        $pendingMemberships = UserMembership::where('user_id', $userId)
            ->where('status', 'pending')
            ->with('payment')
            ->get();

        foreach ($pendingMemberships as $membership) {
            if ($membership->payment && $membership->payment->isPending()) {
                $membership->payment->markAsExpired();
            }

            // Release voucher if one was applied
            if ($membership->voucher_id) {
                Voucher::where('id', $membership->voucher_id)->decrement('used_count');
                UserVoucher::where('user_id', $userId)
                    ->where('voucher_id', $membership->voucher_id)
                    ->update(['is_used' => false, 'used_at' => null]);
            }

            $membership->update(['status' => 'cancelled']);
        }
    }
}
