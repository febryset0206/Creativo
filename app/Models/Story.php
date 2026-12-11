<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Story extends Model
{
    protected $fillable = [
        'user_id',
        'portfolio_item_id',
        'media_path',
        'media_type',
        'mime_type',
        'original_filename',
        'file_size',
        'caption',
        'background_color',
        'duration_seconds',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'duration_seconds' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('expires_at', '>', now());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function portfolioItem(): BelongsTo
    {
        return $this->belongsTo(FreelancerPortfolioItem::class, 'portfolio_item_id');
    }
}
