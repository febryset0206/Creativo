<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CommissionRequest extends Model
{
    public const WORK_STATUSES = [
        'work_in_progress',
        'sample_submitted',
        'revision_requested',
        'awaiting_final',
        'final_submitted',
    ];

    protected $fillable = [
        'client_id',
        'freelancer_id',
        'pricing_package_id',
        'package_title',
        'package_description',
        'package_base_price_idr',
        'addons_snapshot',
        'total_price_idr',
        'estimated_days',
        'max_revisions',
        'brief',
        'terms_snapshot',
        'terms_accepted_at',
        'status',
        'freelancer_response',
        'payment_method',
        'payment_status',
        'payment_reference',
        'payment_paid_at',
        'main_category_id',
        'sub_category_id',
        'accepted_at',
        'work_started_at',
        'sample_accepted_at',
        'final_submitted_at',
        'final_accepted_at',
        'completed_at',
        'revision_count',
        'platform_fee_idr',
        'freelancer_net_idr',
        'payment_released_at',
        'payment_refunded_at',
        'payment_voided_at',
        'client_assets_declared',
        'license_purchased',
        'license_price_idr',
        'portfolio_blocked',
        'publication_terms_snapshot',
        'cancellation_policy_snapshot',
        'cancellation_requested_at',
        'cancellation_reason',
        'cancellation_return_status',
        'portfolio_item_id',
    ];

    protected function casts(): array
    {
        return [
            'package_base_price_idr' => 'integer',
            'addons_snapshot' => 'array',
            'total_price_idr' => 'integer',
            'estimated_days' => 'integer',
            'max_revisions' => 'integer',
            'revision_count' => 'integer',
            'platform_fee_idr' => 'integer',
            'freelancer_net_idr' => 'integer',
            'license_price_idr' => 'integer',
            'client_assets_declared' => 'boolean',
            'license_purchased' => 'boolean',
            'portfolio_blocked' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'payment_paid_at' => 'datetime',
            'payment_released_at' => 'datetime',
            'payment_refunded_at' => 'datetime',
            'payment_voided_at' => 'datetime',
            'accepted_at' => 'datetime',
            'work_started_at' => 'datetime',
            'sample_accepted_at' => 'datetime',
            'final_submitted_at' => 'datetime',
            'final_accepted_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancellation_requested_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancerProfile(): BelongsTo
    {
        return $this->belongsTo(FreelancerProfile::class, 'freelancer_id');
    }

    public function pricingPackage(): BelongsTo
    {
        return $this->belongsTo(PricingPackage::class, 'pricing_package_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(CommissionPayment::class, 'commission_request_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(CommissionSubmission::class, 'commission_request_id');
    }

    public function latestSample(): ?CommissionSubmission
    {
        return $this->submissions()
            ->where('type', 'sample')
            ->orderByDesc('version')
            ->first();
    }

    public function latestFinal(): ?CommissionSubmission
    {
        return $this->submissions()
            ->where('type', 'final')
            ->orderByDesc('version')
            ->first();
    }
}
