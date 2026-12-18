<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionPayment extends Model
{
    protected $fillable = [
        'commission_request_id',
        'client_id',
        'freelancer_id',
        'payment_method',
        'reference',
        'amount_idr',
        'platform_fee_idr',
        'freelancer_net_idr',
        'status',
        'metadata',
        'checkout_token',
        'paid_at',
        'released_at',
        'refunded_at',
        'voided_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_idr' => 'integer',
            'platform_fee_idr' => 'integer',
            'freelancer_net_idr' => 'integer',
            'metadata' => 'array',
            'paid_at' => 'datetime',
            'released_at' => 'datetime',
            'refunded_at' => 'datetime',
            'voided_at' => 'datetime',
        ];
    }

    public function commissionRequest(): BelongsTo
    {
        return $this->belongsTo(CommissionRequest::class, 'commission_request_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancerProfile(): BelongsTo
    {
        return $this->belongsTo(FreelancerProfile::class, 'freelancer_id');
    }
}
