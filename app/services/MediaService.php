<?php
declare(strict_types=1);

namespace App\Services;

final class MediaService
{
    public function upload(array $file, string $kind): ?string
    {
        $config = require dirname(__DIR__, 2) . '/config/media.php';
        $allowed = $config['allowed'][$kind] ?? [];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
            return null;
        }
        $max = $kind === 'video' ? $config['max_video_bytes'] : ($kind === 'document' ? $config['max_cv_bytes'] : $config['max_image_bytes']);
        if (($file['size'] ?? 0) > $max) {
            return null;
        }
        $extension = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($extension, $allowed, true)) {
            return null;
        }
        if ($kind === 'image') {
            $info = @getimagesize((string)$file['tmp_name']);
            if ($info === false || !str_starts_with((string)$info['mime'], 'image/')) {
                return null;
            }
        }
        $directory = $config['upload_path'];
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file((string)$file['tmp_name'], $directory . '/' . $filename)) {
            return null;
        }
        return $config['public_path'] . '/' . $filename;
    }
}
