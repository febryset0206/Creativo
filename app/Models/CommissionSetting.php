<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionSetting extends Model
{
    protected $primaryKey = 'freelancer_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'freelancer_id',
        'is_open',
        'closed_reason',
        'work_status',
        'status_note',
        'auto_sync_work_status',
        'tos_text',
        'brief_template',
        'max_slots',
        'chat_policy',
        'cancellation_policy',
        'portfolio_license_price_idr',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'auto_sync_work_status' => 'boolean',
            'max_slots' => 'integer',
            'portfolio_license_price_idr' => 'integer',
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
