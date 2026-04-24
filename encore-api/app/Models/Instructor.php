<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Instructor extends Model
{
    use HasUuids, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'role', 'bio', 'email', 'phone', 'expertise', 'experience', 'education'])
            ->logOnlyDirty()
            ->useLogName('model')
            ->setDescriptionForEvent(fn (string $eventName) => "Instructor \"{$this->name}\" was {$eventName}");
    }
    protected $fillable = [
        'name',
        'role',
        'avatar',
        'bio',
        'email',
        'phone',
        'expertise',
        'experience',
        'education',
        'user_id',
    ];

    protected function avatar(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? asset('storage/' . $value) : null,
        );
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_instructor')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
