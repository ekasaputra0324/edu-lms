<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class UserMembership extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'payment_id',
        'voucher_id',
        'discount_amount',
        'apply_voucher',
        'starts_at',
        'expires_at',
        'status',
        'midtrans_order_id',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'discount_amount' => 'decimal:2',
            'apply_voucher' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function daysRemaining(): ?int
    {
        if (!$this->expires_at) {
            return null; // lifetime
        }
        return max(0, (int) now()->diffInDays($this->expires_at, false));
    }
}
