<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingAddon extends Model
{
    protected $fillable = [
        'pricing_package_id',
        'name',
        'price_idr',
    ];

    protected function casts(): array
    {
        return [
            'price_idr' => 'integer',
        ];
    }

    public function pricingPackage(): BelongsTo
    {
        return $this->belongsTo(
            PricingPackage::class
        );
    }
}
