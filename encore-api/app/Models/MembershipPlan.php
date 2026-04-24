<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class MembershipPlan extends Model
{
    use HasUuids, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'badge',
        'slug',
        'description',
        'benefits',
        'price',
        'duration_type',
        'duration_days',
        'show_price',
        'whatsapp_number',
        'whatsapp_message',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'benefits' => 'array',
            'price' => 'decimal:2',
            'show_price' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'duration_days' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'price', 'is_active', 'is_featured', 'duration_type'])
            ->logOnlyDirty()
            ->useLogName('model')
            ->setDescriptionForEvent(fn(string $eventName) => "Membership plan \"{$this->name}\" was {$eventName}");
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('price');
    }

    public function userMemberships()
    {
        return $this->hasMany(UserMembership::class);
    }

    public function getDurationLabel(): string
    {
        return match ($this->duration_type) {
            'monthly' => 'Bulanan',
            'yearly' => 'Tahunan',
            'lifetime' => 'Selamanya',
            'custom' => $this->duration_days . ' Hari',
        };
    }

    public function getDurationDays(): ?int
    {
        return match ($this->duration_type) {
            'monthly' => 30,
            'yearly' => 365,
            'lifetime' => null,
            'custom' => $this->duration_days,
        };
    }

    public function calculateExpiresAt(Carbon $startsAt): ?Carbon
    {
        $days = $this->getDurationDays();
        return $days ? $startsAt->copy()->addDays($days) : null;
    }

    public static function generateUniqueSlug(string $name, ?string $excludeId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $counter = 1;

        while (static::withTrashed()->where('slug', $slug)->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }
}
