<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Package extends Model
{
     use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'tier',
        'price_monthly',
        'short_description',
        'features',
        'usage_projects',
        'usage_assets_mb',
        'is_recommended',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_recommended' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
