<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MainCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'color',
        'sort_order',
    ];

    public function subCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class)
            ->orderBy('sort_order');
    }
}
