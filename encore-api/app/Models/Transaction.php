<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasUuids;
    protected $fillable = [
        'user_id',
        'course_id',
        'membership_plan_id',
        'payment_id',
        'voucher_id',
        'date',
        'grand_total',
        'discount_amount',
        'apply_voucher',
    ];

    protected function casts(): array
    {
        return [
            'grand_total' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'apply_voucher' => 'boolean',
            'date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class);
    }
}
