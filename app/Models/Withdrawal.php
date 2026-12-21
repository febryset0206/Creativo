<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Withdrawal extends Model
{
    protected $fillable = [
        'freelancer_id',
        'payout_account_id',
        'reference',
        'amount_idr',
        'provider_label',
        'holder_name',
        'account_last4',
    ];

    protected function casts(): array
    {
        return ['amount_idr' => 'integer'];
    }

    public function freelancerProfile(): BelongsTo
    {
        return $this->belongsTo(FreelancerProfile::class, 'freelancer_id');
    }
}
