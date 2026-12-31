<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\DB;

final class CacheService
{
    private string $directory;

    public function __construct()
    {
        $this->directory = dirname(__DIR__, 2) . '/storage/cache';
        if (!is_dir($this->directory)) {
            mkdir($this->directory, 0775, true);
        }
    }

    public function remember(string $key, int $ttl, callable $callback): string
    {
        if (!(bool)config('cache.enabled')) {
            return (string)$callback();
        }
        $file = $this->path($key);
        if (is_file($file) && filemtime($file) + $ttl > time()) {
            return (string)file_get_contents($file);
        }
        $content = (string)$callback();
        $temp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
        file_put_contents($temp, $content, LOCK_EX);
        rename($temp, $file);
        return $content;
    }

    public function purge(): void
    {
        foreach (glob($this->directory . '/*') ?: [] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    public function path(string $key): string
    {
        return $this->directory . '/' . hash('sha256', $key) . '.html';
    }

    public static function purgeAll(): void
    {
        (new self())->purge();
        DB::execute('DELETE FROM settings WHERE ' . DB::quoteIdentifier('key') . ' = ?', ['cache_purged_at']);
        DB::insert('settings', ['key' => 'cache_purged_at', 'value' => gmdate('c')]);
    }
}
