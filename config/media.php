<?php
declare(strict_types=1);

return [
    'upload_path' => dirname(__DIR__) . '/public/assets/uploads',
    'public_path' => '/assets/uploads',
    'max_image_bytes' => 5 * 1024 * 1024,
    'max_video_bytes' => 10 * 1024 * 1024,
    'max_cv_bytes' => 5 * 1024 * 1024,
    'allowed' => [
        'image' => ['jpg', 'jpeg', 'png', 'webp', 'avif'],
        'video' => ['mp4', 'webm'],
        'document' => ['pdf'],
    ],
    'hero_slots' => ['hero-cloud', 'hero-code', 'hero-network'],
];
