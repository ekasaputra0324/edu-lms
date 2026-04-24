<?php

namespace App\Console\Commands;

use App\Models\UserMembership;
use App\Services\FcmService;
use Illuminate\Console\Command;

class CheckMembershipExpiry extends Command
{
    protected $signature = 'membership:check-expiry';
    protected $description = 'Check and expire memberships that have passed their expiry date';

    public function handle(): int
    {
        $expiredMemberships = UserMembership::where('status', 'active')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->with(['user', 'membershipPlan'])
            ->get();

        $count = 0;

        foreach ($expiredMemberships as $membership) {
            $membership->update(['status' => 'expired']);
            $count++;

            // Notify user
            try {
                if ($membership->user) {
                    $fcmService = new FcmService();
                    $fcmService->notifyUser(
                        $membership->user,
                        'Membership Berakhir',
                        "Membership \"{$membership->membershipPlan->name}\" Anda telah berakhir. Perpanjang sekarang untuk terus menikmati fitur premium.",
                        'membership',
                        ['membership_id' => (string) $membership->id],
                    );
                }
            } catch (\Exception $e) {
                // Don't break the loop on notification failure
            }
        }

        $this->info("Expired {$count} memberships.");

        return Command::SUCCESS;
    }
}
