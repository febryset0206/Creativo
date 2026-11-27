<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PricingPackage extends Model
{
    protected $fillable = [
        'freelancer_id',
        'main_category_id',
        'sub_category_id',
        'title',
        'description',
        'base_price_idr',
        'estimated_days',
        'max_revisions',
        'sample_image_path',
    ];

    protected function casts(): array
    {
        return [
            'base_price_idr' => 'integer',
            'estimated_days' => 'integer',
            'max_revisions' => 'integer',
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

    public function addons(): HasMany
    {
        return $this->hasMany(
            PricingAddon::class
        );
    }
}
