<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function add(string $method, string $pattern, callable|array $handler, ?string $name = null, array $middleware = []): void
    {
        $this->routes[] = compact('method', 'pattern', 'handler', 'name', 'middleware');
    }

    public function dispatch(string $method, string $uri): mixed
    {
        $path = '/' . trim(parse_url($uri, PHP_URL_PATH) ?: '/', '/');
        if ($path !== '/' && str_ends_with($path, '/')) {
            $target = rtrim($path, '/');
            $query = $_SERVER['QUERY_STRING'] ?? '';
            http_response_code(301);
            header('Location: ' . $target . ($query !== '' ? '?' . $query : ''));
            exit;
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $pattern = $route['pattern'];
            $regex = '#^';
            $offset = 0;
            preg_match_all('/\[a-z0-9-\]\+|\[0-9\]\+|\[[^\/]]+\]\+|\(\[0-9\]\+\)|\([a-z0-9_|]+\)/', $pattern, $matches, PREG_OFFSET_CAPTURE);
            foreach ($matches[0] as $match) {
                [$token, $position] = $match;
                $regex .= preg_quote(substr($pattern, $offset, $position - $offset), '#');
                if ($token === '([0-9]+)') {
                    $regex .= '([0-9]+)';
                } elseif ($token === '[0-9]+') {
                    $regex .= '([0-9]+)';
                } elseif ($token === '[a-z0-9-]+') {
                    $regex .= '([a-z0-9-]+)';
                } elseif (str_starts_with($token, '(') && str_ends_with($token, ')')) {
                    $regex .= $token;
                } else {
                    $regex .= '([^/]+)';
                }
                $offset = $position + strlen($token);
            }
            $regex .= preg_quote(substr($pattern, $offset), '#') . '$#u';
            if (!preg_match($regex, $path, $matches)) {
                continue;
            }
            array_shift($matches);
            $request = new Request();
            $response = new Response();
            foreach ($route['middleware'] as $middleware) {
                $class = 'App\\Middleware\\' . $middleware;
                $result = (new $class())->handle($request, $response);
                if ($result instanceof Response) {
                    return $result->send();
                }
            }
            $handler = $route['handler'];
            if (is_array($handler)) {
                [$class, $action] = $handler;
                $handler = [new $class(), $action];
            }
            $result = $handler($request, ...$matches);
            if ($result instanceof Response) {
                return $result->send();
            }
            $response->setContent((string)$result);
            return $response->send();
        }

        http_response_code(404);
        $response = (new Response())->status(404);
        $response->setContent((new \App\Controllers\ErrorController())->notFound());
        return $response->send();
    }
}
