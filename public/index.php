<?php
declare(strict_types=1);

$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value, " \t\"'");
        if ($name !== '' && getenv($name) === false) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }
    }
}

require dirname(__DIR__) . '/app/helpers.php';

date_default_timezone_set((string)config('timezone'));

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

try {
    $path = current_path();
    $redirect = App\Core\DB::select('SELECT * FROM redirects WHERE from_path=? LIMIT 1', [$path]);
    if ($redirect && in_array((int)$redirect['status_code'], [301, 302], true)) {
        App\Core\DB::execute('UPDATE redirects SET hits=hits+1 WHERE id=?', [$redirect['id']]);
        redirect($redirect['to_path'], (int)$redirect['status_code']);
    }

    $router = new App\Core\Router();
    $routes = require dirname(__DIR__) . '/config/routes.php';
    foreach ($routes as $route) {
        [$method, $pattern, $handler, $name] = $route;
        $middleware = $route[4] ?? [];
        if (is_string($middleware)) {
            $middleware = [$middleware];
        }
        $router->add($method, $pattern, $handler, $name, $middleware);
    }
    $router->dispatch((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'), (string)($_SERVER['REQUEST_URI'] ?? '/'));
} catch (Throwable $exception) {
    if ((bool)config('app_debug')) {
        http_response_code(500);
        echo '<h1>Application error</h1><pre>' . e($exception->getMessage()) . '</pre>';
    } else {
        (new App\Core\Logger())->error('Unhandled application error', ['message' => $exception->getMessage(), 'file' => $exception->getFile(), 'line' => $exception->getLine()]);
        http_response_code(500);
        echo 'A temporary application error occurred. Please try again later.';
    }
}
