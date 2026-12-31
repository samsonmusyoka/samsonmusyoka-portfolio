<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secureCookie = getenv('SESSION_SECURE');
    $secure = $secureCookie !== false ? filter_var($secureCookie, FILTER_VALIDATE_BOOL) : (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $secure,
        'path' => '/',
    ]);
    session_start();
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $segments = explode('/', $relative);
    $filename = array_pop($segments);
    $directories = array_map('strtolower', $segments);
    $path = $directories ? implode('/', $directories) . '/' . $filename : $filename;
    $file = dirname(__DIR__) . '/app/' . $path . '.php';
    if (is_file($file)) {
        require $file;
    }
});

function base_path(string $path = ''): string
{
    return dirname(__DIR__) . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function config(string $key, mixed $default = null): mixed
{
    static $config = null;
    $config ??= require base_path('config/config.php');
    $value = $config;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }
    return $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim((string)config('base_url'), '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = base_path('public/' . ltrim($path, '/'));
    $version = is_file($file) ? substr(hash_file('sha256', $file), 0, 12) : '1';
    return '/' . ltrim($path, '/') . '?v=' . $version;
}

function jsonDecode(mixed $value, mixed $default = null): mixed
{
    if (is_array($value)) {
        return $value;
    }
    if (!is_string($value) || $value === '') {
        return $default;
    }
    return json_decode($value, true) ?? $default;
}

function slugify(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-') ?: 'item-' . bin2hex(random_bytes(3));
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][$type][] = $message;
}

function flashes(): array
{
    $items = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $items;
}

function current_path(): string
{
    return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
}

function request_ip(): string
{
    return (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

function ip_hash(): string
{
    return hash('sha256', request_ip() . '|' . (string)config('security.csrf_key'));
}

function redirect(string $path, int $status = 302): never
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)), true, $status);
    exit;
}

function excerpt(string $text, int $length = 180): string
{
    $plain = trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? '');
    return mb_strlen($plain) > $length ? mb_substr($plain, 0, $length - 1) . '…' : $plain;
}

function markdown_to_html(string $markdown): string
{
    $markdown = str_replace(["\r\n", "\r"], "\n", trim($markdown));
    $blocks = preg_split('/\n\s*\n/', $markdown) ?: [];
    $html = [];
    $inList = false;
    $paragraph = [];

    $flushParagraph = function () use (&$paragraph, &$html): void {
        if ($paragraph) {
            $html[] = '<p>' . nl2br(e(implode("\n", $paragraph))) . '</p>';
            $paragraph = [];
        }
    };
    $closeList = function () use (&$inList, &$html): void {
        if ($inList) {
            $html[] = '</ul>';
            $inList = false;
        }
    };

    foreach ($blocks as $block) {
        if (preg_match('/^```(\w*)\n(.*?)\n```$/s', $block, $match)) {
            $flushParagraph();
            $closeList();
            $language = preg_replace('/[^a-z0-9+-]/i', '', $match[1]);
            $html[] = '<pre><code' . ($language ? ' class="language-' . e($language) . '"' : '') . '>' . e($match[2]) . '</code></pre>';
            continue;
        }
        if (preg_match('/^#{1,6}\s+(.+)$/', $block, $match)) {
            $flushParagraph();
            $closeList();
            $level = min(6, strlen($match[0]) - strlen(ltrim($match[0], '#')));
            $html[] = '<h' . $level . ' id="' . e(slugify($match[1])) . '">' . e($match[1]) . '</h' . $level . '>';
            continue;
        }
        if (preg_match('/^[-*]\s+(.+)$/m', $block)) {
            $flushParagraph();
            if (!$inList) {
                $html[] = '<ul>';
                $inList = true;
            }
            foreach (preg_split('/\n/', $block) ?: [] as $line) {
                if (preg_match('/^[-*]\s+(.+)$/', $line, $match)) {
                    $html[] = '<li>' . e($match[1]) . '</li>';
                }
            }
            continue;
        }
        $closeList();
        $paragraph[] = $block;
    }
    $flushParagraph();
    $closeList();
    return implode("\n", $html);
}

function markdown_headings(string $markdown): array
{
    $headings = [];
    foreach (preg_split('/\R/', $markdown) ?: [] as $line) {
        if (preg_match('/^(#{2,3})\s+(.+)$/', trim($line), $match)) {
            $headings[] = ['level' => strlen($match[1]), 'text' => $match[2], 'id' => slugify($match[2])];
        }
    }
    return $headings;
}

function nav_active(string $needle): string
{
    return str_starts_with(current_path(), $needle) ? 'aria-current="page"' : '';
}
