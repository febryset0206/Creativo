<?php

namespace App\Services;

use App\Models\FreelancerPortfolioItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

class PortfolioMediaOptimizer
{
    public function optimize(
        FreelancerPortfolioItem $item
    ): array {
        $disk = Storage::disk('public');

        $sourcePath = $item->media_path;

        if (!$sourcePath || !$disk->exists($sourcePath)) {
            throw new RuntimeException(
                'File asli portofolio tidak ditemukan.'
            );
        }

        $sourceAbsolute = $disk->path($sourcePath);

        $originalSize = filesize($sourceAbsolute);

        if ($originalSize === false) {
            throw new RuntimeException(
                'Ukuran file asli tidak bisa dibaca.'
            );
        }

        $extension = strtolower(
            pathinfo($sourcePath, PATHINFO_EXTENSION)
        );

        $directory = dirname($sourcePath);

        $outputType = $item->media_type;
        $outputMime = null;

        /*
        |--------------------------------------------------------------------------
        | OUTPUT FORMAT
        |--------------------------------------------------------------------------
        */

        if ($item->media_type === 'audio') {
            $outputExtension = 'mp3';
            $outputMime = 'audio/mpeg';
        } elseif (
            $item->media_type === 'video' ||
            $extension === 'gif'
        ) {
            $outputExtension = 'mp4';
            $outputType = 'video';
            $outputMime = 'video/mp4';
        } else {
            $outputExtension = 'webp';
            $outputType = 'image';
            $outputMime = 'image/webp';
        }

        $outputPath = $directory
            . '/optimized/'
            . Str::uuid()
            . '.'
            . $outputExtension;

        $disk->makeDirectory(dirname($outputPath));

        $outputAbsolute = $disk->path($outputPath);

        $command = [
            config('media.ffmpeg', 'ffmpeg'),
            '-hide_banner',
            '-loglevel',
            'error',
            '-y',
            '-i',
            $sourceAbsolute,
        ];

        /*
        |--------------------------------------------------------------------------
        | AUDIO TO MP3
        |--------------------------------------------------------------------------
        */

        if ($item->media_type === 'audio') {
            $command = array_merge($command, [
                '-map',
                '0:a:0',
                '-vn',
                '-c:a',
                'libmp3lame',
                '-b:a',
                config('media.audio_bitrate', '192k'),
                '-ar',
                '44100',
                '-map_metadata',
                '-1',
                $outputAbsolute,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | VIDEO / ANIMATED GIF TO MP4
        |--------------------------------------------------------------------------
        */

        elseif (
            $item->media_type === 'video' ||
            $extension === 'gif'
        ) {
            $dimension = (int) config(
                'media.video_max_dimension',
                1280
            );

            $command = array_merge($command, [
                '-map',
                '0:v:0',
                '-vf',
                "scale={$dimension}:{$dimension}:force_original_aspect_ratio=decrease",
                '-c:v',
                'libx264',
                '-preset',
                config('media.video_preset', 'medium'),
                '-crf',
                (string) config('media.video_crf', 26),
                '-pix_fmt',
                'yuv420p',
                '-movflags',
                '+faststart',
                '-an',
                $outputAbsolute,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | STATIC IMAGE TO WEBP
        |--------------------------------------------------------------------------
        */

        else {
            $command = array_merge($command, [
                '-frames:v',
                '1',
                '-c:v',
                'libwebp',
                '-quality',
                (string) config('media.image_quality', 82),
                '-compression_level',
                '6',
                '-map_metadata',
                '-1',
                $outputAbsolute,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | RUN FFMPEG
        |--------------------------------------------------------------------------
        */

        $process = new Process($command);

        $process->setTimeout(900);
        $process->run();

        if (!$process->isSuccessful()) {
            $disk->delete($outputPath);

            $error = trim($process->getErrorOutput());

            throw new RuntimeException(
                $error !== ''
                    ? mb_substr($error, 0, 1500)
                    : 'Proses optimasi media gagal.'
            );
        }

        if (!$disk->exists($outputPath)) {
            throw new RuntimeException(
                'FFmpeg tidak menghasilkan file output.'
            );
        }

        $optimizedSize = filesize($outputAbsolute);

        if (
            $optimizedSize === false ||
            $optimizedSize >= $originalSize
        ) {
            // Jangan mengganti file asli jika hasil justru
            // lebih besar atau tidak berhasil dibaca.
            $disk->delete($outputPath);

            return [
                'optimized' => false,
                'media_path' => $sourcePath,
                'media_type' => $item->media_type,
                'mime_type' => $item->mime_type,
                'file_size' => $originalSize,
                'message' => 'Hasil optimasi tidak lebih kecil. File asli tetap digunakan.',
            ];
        }

        return [
            'optimized' => true,
            'media_path' => $outputPath,
            'media_type' => $outputType,
            'mime_type' => $outputMime,
            'file_size' => $optimizedSize,
            'original_path' => $sourcePath,
            'message' => 'Media berhasil dioptimalkan.',
        ];
    }
}
