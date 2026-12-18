<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreelancerPortfolioItem extends Model
{
    protected $fillable = [
        'freelancer_id',
        'main_category_id',
        'sub_category_id',
        'title',
        'description',

        'media_path',
        'thumbnail_path',
        'media_aspect_ratio',
        'visibility',
        'media_type',
        'original_filename',
        'mime_type',
        'file_size',

        'is_sensitive',
        
        'processing_status',
        'processing_error',
        'optimized_at',
    ];

    protected function casts(): array
    {
        return [
            'is_sensitive' => 'boolean',
            'file_size' => 'integer',
            'media_aspect_ratio' => 'float',
            'optimized_at' => 'datetime',
        ];
    }

    public function freelancerProfile(): BelongsTo
    {
        return $this->belongsTo(
            FreelancerProfile::class,
            'freelancer_id'
        );
    }

    public function mainCategory(): BelongsTo
    {
        return $this->belongsTo(MainCategory::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }
}
