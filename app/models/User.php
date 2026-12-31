<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class User
{
    public static function findByEmail(string $email): ?array
    {
        return DB::select('SELECT * FROM users WHERE email=? AND is_active=1', [$email]);
    }

    public static function find(int $id): ?array
    {
        return DB::select('SELECT * FROM users WHERE id=? AND is_active=1', [$id]);
    }

    public static function recordFailure(int $id, int $attempts, ?string $lockedUntil): void
    {
        DB::execute('UPDATE users SET failed_attempts=?, locked_until=? WHERE id=?', [$attempts, $lockedUntil, $id]);
    }

    public static function recordSuccess(int $id): void
    {
        DB::execute('UPDATE users SET failed_attempts=0, locked_until=NULL, last_login_at=? WHERE id=?', [gmdate('Y-m-d H:i:s'), $id]);
    }
}
