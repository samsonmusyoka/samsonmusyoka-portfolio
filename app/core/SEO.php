<?php
declare(strict_types=1);

namespace App\Core;

final class SEO
{
    public static function title(string $title, int $max = 60): string
    {
        $title = trim(preg_replace('/\s+/', ' ', $title) ?? '');
        return mb_strlen($title) > $max ? mb_substr($title, 0, $max - 1) . '…' : $title;
    }

    public static function description(string $description, int $max = 160): string
    {
        $description = trim(preg_replace('/\s+/', ' ', strip_tags($description)) ?? '');
        return mb_strlen($description) > $max ? mb_substr($description, 0, $max - 1) . '…' : $description;
    }

    public static function absolute(string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return url($path);
    }
}
