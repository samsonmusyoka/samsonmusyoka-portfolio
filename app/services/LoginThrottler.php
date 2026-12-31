<?php
declare(strict_types=1);

namespace App\Services;

final class LoginThrottler
{
    public static function isLocked(?string $lockedUntil): bool
    {
        return $lockedUntil !== null && strtotime($lockedUntil . ' UTC') > time();
    }

    public static function nextAttempts(int $current): int
    {
        return $current + 1;
    }

    public static function shouldLock(int $attempts): bool
    {
        return $attempts >= (int)config('security.login_max_attempts');
    }

    public static function lockedUntil(): string
    {
        return gmdate('Y-m-d H:i:s', time() + (int)config('security.login_lockout_seconds'));
    }
}
