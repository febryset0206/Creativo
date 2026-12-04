<?php

return [

    // =====================================
    // FFMPEG
    // =====================================

    'ffmpeg' => env('FFMPEG_PATH', 'ffmpeg'),

    // =====================================
    // UPLOAD LIMITS
    // =====================================

    // File di atas 50 MB otomatis dikompres.
    'compression_threshold' => 50 * 1024 * 1024,

    // Maksimal file mentah 150 MB.
    'max_upload_size' => 150 * 1024 * 1024,

    // =====================================
    // AUDIO OPTIMIZATION
    // =====================================

    'audio_bitrate' => '192k',

    // =====================================
    // VIDEO OPTIMIZATION
    // =====================================

    'video_crf' => 26,

    'video_preset' => 'medium',

    'video_max_dimension' => 1280,

    // =====================================
    // IMAGE OPTIMIZATION
    // =====================================

    'image_quality' => 82,

];
