<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, HasUuids, Notifiable, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'role', 'number_phone', 'address', 'is_suspended', 'suspended_at', 'suspend_reason', 'email_verified_at'])
            ->logOnlyDirty()
            ->useLogName('model')
            ->setDescriptionForEvent(fn (string $eventName) => "User \"{$this->name}\" was {$eventName}");
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'number_phone',
        'address',
        'occupation',
        'birth_date',
        'photo',
        'email_verified_at',
        'google_id',
        'two_factor_secret',
        'two_factor_confirmed_at',
        'last_active_at',
        'is_suspended',
        'suspended_at',
        'suspend_reason',
    ];

    protected $appends = ['photo_url'];

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'last_active_at' => 'datetime',
            'birth_date' => 'date',
            'suspended_at' => 'datetime',
            'is_suspended' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isInstructor(): bool
    {
        return $this->role === 'instructor';
    }

    public function isReviewer(): bool
    {
        return $this->role === 'reviewer';
    }

    public function isAdminPanel(): bool
    {
        return in_array($this->role, ['admin', 'instructor', 'reviewer']);
    }

    public function hasTwoFactor(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /**
     * Check if user has purchased a specific course (with successful payment).
     * Uses join instead of whereHas for better performance.
     */
    public function hasPurchasedCourse(string $courseId): bool
    {
        return $this->transactions()
            ->where('course_id', $courseId)
            ->join('payments', 'transactions.payment_id', '=', 'payments.id')
            ->where('payments.status', 'success')
            ->exists();
    }

    /**
     * Check if user has any successful transaction.
     */
    public function hasAnySuccessfulTransaction(): bool
    {
        return $this->transactions()
            ->join('payments', 'transactions.payment_id', '=', 'payments.id')
            ->where('payments.status', 'success')
            ->exists();
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function purchasedCourses()
    {
        return $this->belongsToMany(Course::class, 'transactions')
            ->wherePivot('grand_total', '>', 0)
            ->withPivot('date', 'grand_total');
    }

    public function videoWatches()
    {
        return $this->hasMany(VideoWatch::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function vouchers()
    {
        return $this->belongsToMany(Voucher::class, 'user_vouchers')
            ->withPivot('is_used', 'used_at')
            ->withTimestamps();
    }

    public function memberships()
    {
        return $this->hasMany(UserMembership::class);
    }

    public function instructor()
    {
        return $this->hasOne(Instructor::class, 'user_id');
    }

    public function activeMembership()
    {
        return $this->hasOne(UserMembership::class)->active()->latest();
    }

    public function hasMembership(): bool
    {
        return $this->memberships()->active()->exists();
    }

    public function hasAccessToCourse(string $courseId): bool
    {
        return $this->hasPurchasedCourse($courseId) || $this->hasMembership();
    }
}
