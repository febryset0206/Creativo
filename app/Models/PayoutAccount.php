<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayoutAccount extends Model
{
    protected $fillable = [
        'freelancer_id',
        'provider_code',
        'provider_label',
        'account_type',
        'holder_name',
        'account_number_encrypted',
        'account_last4',
    ];

    protected $hidden = [
        'account_number_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'account_number_encrypted' => 'encrypted',
        ];
    }

    public function freelancerProfile(): BelongsTo
    {
        return $this->belongsTo(
            FreelancerProfile::class,
            'freelancer_id'
        );
    }
}
