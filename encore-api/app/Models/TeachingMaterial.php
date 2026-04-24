<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TeachingMaterial extends Model
{
    use HasUuids;
    protected $fillable = [
        'video_id',
        'name',
        'type',
        'url',
        'file',
    ];

    protected function file(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? url('/storage/' . $value) : null,
        );
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
