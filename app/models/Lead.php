<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class Lead
{
    public static function create(array $data): int
    {
        return DB::insert('leads', $data);
    }

    public static function recent(int $limit = 100): array
    {
        return DB::all('SELECT * FROM leads ORDER BY created_at DESC LIMIT ?', [$limit]);
    }

    public static function rateLimited(string $hash): bool
    {
        $count = (int)DB::scalar('SELECT COUNT(*) FROM leads WHERE ip_hash=? AND created_at > ?', [$hash, gmdate('Y-m-d H:i:s', time() - 3600)]);
        return $count >= (int)config('security.contact_max_per_hour');
    }
}
