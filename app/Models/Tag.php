<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = [
        'name',
        'type',
        'is_system',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }

    public function freelancerProfiles(): BelongsToMany
    {
        return $this->belongsToMany(
            FreelancerProfile::class,
            'profile_tags',
            'tag_id',
            'freelancer_id'
        );
    }
}
