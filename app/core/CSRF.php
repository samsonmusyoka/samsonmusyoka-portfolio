<?php
declare(strict_types=1);

namespace App\Core;

final class CSRF
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function validate(?string $token): bool
    {
        return is_string($token) && !empty($_SESSION['_csrf_token']) && hash_equals($_SESSION['_csrf_token'], $token);
    }

    public static function requireToken(Request $request): void
    {
        if (!self::validate($request->input('_token') !== null ? (string)$request->input('_token') : null)) {
            http_response_code(419);
            flash('error', 'Your session expired. Please refresh and try again.');
            redirect(current_path());
        }
    }
}
