<?php

namespace App\Jobs;

use App\Models\FreelancerPortfolioItem;
use App\Services\PortfolioMediaOptimizer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

class OptimizePortfolioMedia implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 900;

    public int $tries = 2;

    public array $backoff = [10, 30];

    public function __construct(
        public int $portfolioId
    ) {}

    public function handle(
        PortfolioMediaOptimizer $optimizer
    ): void {
        $item = FreelancerPortfolioItem::find(
            $this->portfolioId
        );

        if (!$item || $item->processing_status === 'ready') {
            return;
        }

        $item->update([
            'processing_status' => 'processing',
            'processing_error' => null,
        ]);

        $result = $optimizer->optimize($item);

        $item->update([
            'media_path' => $result['media_path'],
            'media_type' => $result['media_type'],
            'mime_type' => $result['mime_type'],
            'file_size' => $result['file_size'],
            'processing_status' => 'ready',
            'processing_error' => $result['optimized']
                ? null
                : $result['message'],
            'optimized_at' => now(),
        ]);

        // File asli baru dihapus setelah output berhasil dibuat
        // dan database sudah menunjuk ke file hasil.
        if (
            $result['optimized'] &&
            !empty($result['original_path'])
        ) {
            Storage::disk('public')->delete(
                $result['original_path']
            );
        }
    }

    public function failed(Throwable $exception): void
    {
        $item = FreelancerPortfolioItem::find(
            $this->portfolioId
        );

        if (!$item) {
            return;
        }

        // media_path masih menunjuk ke file asli.
        $item->update([
            'processing_status' => 'failed',
            'processing_error' =>
                'Optimasi gagal. File asli tetap tersedia.',
        ]);
    }
}
