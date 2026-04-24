<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class NewsEvent extends Model
{
    use HasUuids, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'description', 'link_name', 'link', 'file_name', 'category', 'event_date', 'is_published'])
            ->logOnlyDirty()
            ->useLogName('model')
            ->setDescriptionForEvent(fn (string $eventName) => "NewsEvent \"{$this->title}\" was {$eventName}");
    }
    protected $fillable = [
        'title',
        'description',
        'link_name',
        'link',
        'file_name',
        'file',
        'thumbnail',
        'category',
        'event_date',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    protected function thumbnail(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? asset('storage/' . $value) : null,
        );
    }

    protected function file(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? asset('storage/' . $value) : null,
        );
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
