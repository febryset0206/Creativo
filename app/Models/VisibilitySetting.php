<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisibilitySetting extends Model
{
    protected $primaryKey = 'freelancer_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'freelancer_id',
        'show_open_status',
        'show_work_status',
        'show_commission_list',
        'show_tab_belum_diacc',
        'show_tab_pending',
        'show_tab_sedang_dikerjakan',
        'show_tab_selesai',
        'show_completed_count',
        'show_pricing',
        'mask_client_names',
    ];

    protected function casts(): array
    {
        return [
            'show_open_status' => 'boolean',
            'show_work_status' => 'boolean',
            'show_commission_list' => 'boolean',
            'show_tab_belum_diacc' => 'boolean',
            'show_tab_pending' => 'boolean',
            'show_tab_sedang_dikerjakan' => 'boolean',
            'show_tab_selesai' => 'boolean',
            'show_completed_count' => 'boolean',
            'show_pricing' => 'boolean',
            'mask_client_names' => 'boolean',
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
