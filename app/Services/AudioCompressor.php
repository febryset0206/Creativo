<?php

namespace App\Services;

use RuntimeException;
use Symfony\Component\Process\Process;

class AudioCompressor
{
    /**
     * Konversi audio menjadi MP3.
     *
     * File asli tidak dihapus atau diubah.
     */
    public function toMp3(
        string $inputPath,
        string $outputPath,
        string $bitrate = '192k'
    ): array {

        // Pastikan file sumber tersedia.
        if (!is_file($inputPath)) {
            throw new RuntimeException(
                'File audio sumber tidak ditemukan.'
            );
        }

        // Pastikan format sumber merupakan audio.
        $allowedExtensions = [
            'wav',
            'flac',
            'ogg',
            'm4a',
            'aac',
            'mp3',
        ];

        $extension = strtolower(
            pathinfo($inputPath, PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new RuntimeException(
                'Format audio tidak didukung.'
            );
        }

        // Pastikan output menggunakan ekstensi MP3.
        if (
            strtolower(pathinfo($outputPath, PATHINFO_EXTENSION))
            !== 'mp3'
        ) {
            throw new RuntimeException(
                'File hasil harus menggunakan ekstensi .mp3.'
            );
        }

        // Buat folder output bila belum tersedia.
        $outputDirectory = dirname($outputPath);

        if (!is_dir($outputDirectory)) {
            if (!mkdir($outputDirectory, 0755, true) && !is_dir($outputDirectory)) {
                throw new RuntimeException(
                    'Gagal membuat folder output.'
                );
            }
        }

        // Jangan menimpa file yang sudah ada.
        if (file_exists($outputPath)) {
            throw new RuntimeException(
                'File output sudah ada. Gunakan nama file berbeda.'
            );
        }

        $originalSize = filesize($inputPath);

        if ($originalSize === false) {
            throw new RuntimeException(
                'Tidak dapat membaca ukuran file sumber.'
            );
        }

        // Ambil lokasi FFmpeg dari konfigurasi Laravel.
        $ffmpeg = config(
            'media.ffmpeg',
            env('FFMPEG_PATH', 'ffmpeg')
        );

        // Susun perintah FFmpeg.
        $command = [
            $ffmpeg,

            '-hide_banner',
            '-loglevel', 'error',
            '-nostdin',
            '-y',

            '-i', $inputPath,

            '-map', '0:a:0',
            '-vn',

            '-c:a', 'libmp3lame',
            '-b:a', $bitrate,
            '-ar', '44100',

            '-map_metadata', '-1',
            '-id3v2_version', '3',

            $outputPath,
        ];

        $process = new Process($command);

        // Maksimal 15 menit untuk satu proses konversi.
        $process->setTimeout(900);

        $process->run();

        // Bersihkan output jika konversi gagal.
        if (!$process->isSuccessful()) {
            if (file_exists($outputPath)) {
                @unlink($outputPath);
            }

            $error = trim($process->getErrorOutput());

            throw new RuntimeException(
                $error !== ''
                    ? mb_substr($error, 0, 1500)
                    : 'Konversi audio gagal.'
            );
        }

        if (
            !is_file($outputPath) ||
            filesize($outputPath) === 0
        ) {
            throw new RuntimeException(
                'FFmpeg tidak menghasilkan file MP3 yang valid.'
            );
        }

        $convertedSize = filesize($outputPath);

        $savedBytes = max(
            0,
            $originalSize - $convertedSize
        );

        $savedPercent = $originalSize > 0
            ? round(($savedBytes / $originalSize) * 100, 2)
            : 0;

        return [
            'success' => true,

            'original_path' => $inputPath,
            'output_path' => $outputPath,

            'original_size' => $originalSize,
            'converted_size' => $convertedSize,

            'saved_bytes' => $savedBytes,
            'saved_percent' => $savedPercent,

            'bitrate' => $bitrate,
            'format' => 'mp3',
        ];
    }
}
