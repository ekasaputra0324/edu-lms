<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Course extends Model
{
    use HasUuids, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'desc', 'type_courses_id', 'price', 'discount_price', 'date_publish', 'status', 'level', 'certificate', 'passing_score'])
            ->logOnlyDirty()
            ->useLogName('model')
            ->setDescriptionForEvent(fn (string $eventName) => "Course \"{$this->title}\" was {$eventName}");
    }
    protected $fillable = [
        'title',
        'slug',
        'thumbnail',
        'desc',
        'type_courses_id',
        'price',
        'discount_price',
        'date_publish',
        'status',
        'level',
        'certificate',
        'passing_score',
        'created_by',
    ];

    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            if (empty($course->slug)) {
                $course->slug = static::generateUniqueSlug($course->title);
            }
        });

        static::updating(function (Course $course) {
            if ($course->isDirty('title') && !$course->isDirty('slug')) {
                $course->slug = static::generateUniqueSlug($course->title, $course->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        $query = static::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $original . '-' . $counter++;
            $query = static::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'date_publish' => 'date',
            'certificate' => 'boolean',
        ];
    }

    protected function thumbnail(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? asset('storage/' . $value) : null,
        );
    }

    public function typeCourse()
    {
        return $this->belongsTo(TypeCourse::class, 'type_courses_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope: courses owned by a user (via created_by OR course_instructor pivot).
     */
    public function scopeOwnedBy(Builder $query, string $userId): Builder
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('created_by', $userId)
              ->orWhereHas('instructors', function ($sub) use ($userId) {
                  $sub->whereHas('user', fn ($u) => $u->where('users.id', $userId));
              });
        });
    }

    public function instructors()
    {
        return $this->belongsToMany(Instructor::class, 'course_instructor')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Backward-compat accessor: return the first instructor.
     */
    public function getInstructorAttribute(): ?Instructor
    {
        return $this->instructors->first();
    }

    public function materials()
    {
        return $this->hasMany(Material::class)->orderBy('order');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get average rating. Use withAvgRating() scope for list queries to avoid N+1.
     */
    public function averageRating(): float
    {
        // If already loaded via withAvgRating scope, use that
        if ($this->relationLoaded('reviews')) {
            return round($this->reviews->avg('rating') ?? 0, 1);
        }

        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    /**
     * Scope: load average rating as a subquery (no N+1).
     * Usage: Course::withAvgRating()->get()
     */
    public function scopeWithAvgRating(Builder $query): Builder
    {
        return $query->withAvg('reviews', 'rating');
    }

    /**
     * Scope: load total duration via DB subquery (no N+1, no PHP loop).
     * Adds `total_duration_minutes` attribute.
     */
    public function scopeWithTotalDuration(Builder $query): Builder
    {
        return $query->addSelect([
            'total_duration_minutes' => Material::selectRaw('COALESCE(SUM(videos.duration), 0)')
                ->join('videos', 'materials.video_id', '=', 'videos.id')
                ->whereColumn('materials.course_id', 'courses.id'),
        ]);
    }

    /**
     * Format duration minutes to human-readable string.
     */
    public static function formatDuration(int $totalMinutes): string
    {
        if ($totalMinutes >= 60) {
            $hours = intdiv($totalMinutes, 60);
            $mins = $totalMinutes % 60;
            return $mins > 0 ? "{$hours} Jam {$mins} Menit" : "{$hours} Jam";
        }
        return "{$totalMinutes} Menit";
    }

    /**
     * Scope: only published courses.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
