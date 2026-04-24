<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class TypeCourse extends Model
{
    use HasUuids, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name'])
            ->logOnlyDirty()
            ->useLogName('model')
            ->setDescriptionForEvent(fn (string $eventName) => "TypeCourse \"{$this->name}\" was {$eventName}");
    }
    protected $table = 'type_courses';

    protected $fillable = ['name'];

    public function courses()
    {
        return $this->hasMany(Course::class, 'type_courses_id');
    }
}
