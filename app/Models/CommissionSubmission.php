<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionSubmission extends Model
{
    protected $fillable = [
        'commission_request_id',
        'submitted_by',
        'type',
        'version',
        'disk',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
        'note',
        'review_status',
        'review_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'file_size' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function commissionRequest(): BelongsTo
    {
        return $this->belongsTo(CommissionRequest::class, 'commission_request_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
