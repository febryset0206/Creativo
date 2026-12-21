<?php

namespace App\Services;

use App\Models\CommissionRequest;
use App\Models\CommissionSetting;
use App\Models\FreelancerProfile;
use App\Notifications\CreativoNotification;
use Illuminate\Support\Facades\DB;

class CommissionQueueManager
{
    public function promoteAvailableSlots(int $freelancerId): int
    {
        return DB::transaction(function () use ($freelancerId) {
            FreelancerProfile::query()
                ->whereKey($freelancerId)
                ->lockForUpdate()
                ->firstOrFail();

            $settings = CommissionSetting::query()
                ->where('freelancer_id', $freelancerId)
                ->lockForUpdate()
                ->first();

            $maxSlots = max(1, (int) ($settings?->max_slots ?? 5));

            $workingCount = CommissionRequest::query()
                ->where('freelancer_id', $freelancerId)
                ->where(function ($query) {
                    $query->whereIn('status', CommissionRequest::WORK_STATUSES)
                        ->orWhere(function ($cancelQuery) {
                            $cancelQuery->where('status', 'cancellation_requested')
                                ->whereIn('cancellation_return_status', CommissionRequest::WORK_STATUSES);
                        });
                })
                ->count();

            $promoted = 0;

            while ($workingCount < $maxSlots) {
                $next = CommissionRequest::query()
                    ->where('freelancer_id', $freelancerId)
                    ->where('status', 'accepted_waiting_slot')
                    ->where('payment_status', 'paid_held')
                    ->orderByRaw('accepted_at IS NULL')
                    ->orderBy('accepted_at')
                    ->orderBy('created_at')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if (!$next) {
                    break;
                }

                $next->update([
                    'status' => 'work_in_progress',
                    'work_started_at' => now(),
                    'cancellation_return_status' => null,
                ]);

                CreativoNotification::order($next, 'client', 'Pengerjaan dimulai', 'Freelancer mulai mengerjakan pesananmu.');

                $workingCount++;
                $promoted++;
            }

            if ($settings && $settings->auto_sync_work_status) {
                $currentWorkingCount = CommissionRequest::query()
                    ->where('freelancer_id', $freelancerId)
                    ->where(function ($query) {
                        $query->whereIn('status', CommissionRequest::WORK_STATUSES)
                            ->orWhere(function ($cancelQuery) {
                                $cancelQuery->where('status', 'cancellation_requested')
                                    ->whereIn('cancellation_return_status', CommissionRequest::WORK_STATUSES);
                            });
                    })
                    ->count();

                $settings->update([
                    'work_status' => $currentWorkingCount >= $maxSlots
                        ? 'antrian_penuh'
                        : ($currentWorkingCount > 0 ? 'sedang_mengerjakan' : 'free'),
                ]);
            }

            return $promoted;
        }, 3);
    }
}
