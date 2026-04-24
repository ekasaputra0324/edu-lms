<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasUuids;
    protected $fillable = [
        'name',
        'link',
        'desc',
        'duration',
    ];

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function tools()
    {
        return $this->belongsToMany(Tool::class, 'tool_video');
    }

    public function teachingMaterials()
    {
        return $this->hasMany(TeachingMaterial::class);
    }

    public function watches()
    {
        return $this->hasMany(VideoWatch::class);
    }
}
