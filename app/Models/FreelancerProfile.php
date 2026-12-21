<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FreelancerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'banner_url',
        'bio',
        'role_color',
        'is_verified',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    // =====================================
    // USER
    // =====================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // =====================================
    // MAIN / SUB CATEGORIES
    // =====================================

    public function mainCategories(): BelongsToMany
    {
        return $this->belongsToMany(
            MainCategory::class,
            'profile_categories',
            'freelancer_id',
            'main_category_id'
        )->withPivot('sub_category_id');
    }

    public function subCategories(): BelongsToMany
    {
        return $this->belongsToMany(
            SubCategory::class,
            'profile_categories',
            'freelancer_id',
            'sub_category_id'
        )->withPivot('main_category_id');
    }

    // =====================================
    // TAGS
    // =====================================

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'profile_tags',
            'freelancer_id',
            'tag_id'
        );
    }

    public function doTags(): BelongsToMany
    {
        return $this->tags()->where('type', 'do');
    }

    public function wontDoTags(): BelongsToMany
    {
        return $this->tags()->where('type', 'wont_do');
    }

    // =====================================
    // PORTFOLIO
    // =====================================

    public function portfolio(): HasMany
    {
        return $this->hasMany(
            FreelancerPortfolioItem::class,
            'freelancer_id'
        )->latest();
    }

    // =====================================
    // PRICING
    // =====================================

    public function pricing(): HasMany
    {
        return $this->hasMany(
            PricingPackage::class,
            'freelancer_id'
        )->latest();
    }

    // =====================================
    // PAYOUT
    // =====================================

    public function payoutAccount(): HasOne
    {
        return $this->hasOne(
            PayoutAccount::class,
            'freelancer_id'
        );
    }

    // Semua jalur penarikan (payoutAccount() di atas tetap dipakai dashboard).
    public function payoutAccounts(): HasMany
    {
        return $this->hasMany(PayoutAccount::class, 'freelancer_id')->oldest('id');
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class, 'freelancer_id')->latest('id');
    }

    // Saldo wallet = pendapatan yang sudah dilepas dikurangi total penarikan.
    public function walletBalance(): int
    {
        $released = (int) CommissionPayment::query()
            ->where('freelancer_id', $this->id)
            ->where('status', 'released')
            ->sum('freelancer_net_idr');

        return $released - (int) $this->withdrawals()->reorder()->sum('amount_idr');
    }

    // =====================================
    // COMMISSION SETTINGS
    // =====================================

    public function commissionSettings(): HasOne
    {
        return $this->hasOne(
            CommissionSetting::class,
            'freelancer_id'
        );
    }

    // =====================================
    // VISIBILITY SETTINGS
    // =====================================

    public function visibilitySettings(): HasOne
    {
        return $this->hasOne(
            VisibilitySetting::class,
            'freelancer_id'
        );
    }
}
