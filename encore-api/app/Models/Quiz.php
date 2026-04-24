<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasUuids;
    protected $fillable = [
        'title',
        'description',
        'time_limit_minutes',
    ];

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function course()
    {
        return $this->hasOneThrough(
            Course::class,
            Material::class,
            'quiz_id',       // FK on materials
            'id',            // PK on courses
            'id',            // PK on quizzes
            'course_id'      // FK on materials → courses
        )->select('courses.*');
    }
}
