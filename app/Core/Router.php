<?php

namespace App\Core;

class Router
{
    private static array $routes = [];
    private static array $globalMiddleware = [];

    public static function get(string $path, callable|array $handler, array $middleware = []): void
    {
        self::addRoute('GET', $path, $handler, $middleware);
    }

    public static function post(string $path, callable|array $handler, array $middleware = []): void
    {
        self::addRoute('POST', $path, $handler, $middleware);
    }

    public static function addGlobalMiddleware(callable $middleware): void
    {
        self::$globalMiddleware[] = $middleware;
    }

    private static function addRoute(string $method, string $path, callable|array $handler, array $middleware): void
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        self::$routes[] = [
            'method'     => $method,
            'pattern'    => $pattern,
            'handler'    => $handler,
            'middleware' => $middleware,
            'path'       => $path,
        ];
    }

    public static function dispatch(string $method, string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        foreach (self::$globalMiddleware as $middleware) {
            $middleware();
        }

        foreach (self::$routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                foreach ($route['middleware'] as $mw) {
                    $mw();
                }

                $handler = $route['handler'];

                if (is_array($handler)) {
                    [$class, $action] = $handler;

                    if (!class_exists($class)) {
                        throw new \RuntimeException("Controller {$class} not found.");
                    }

                    $controller = new $class();

                    if (!method_exists($controller, $action)) {
                        throw new \RuntimeException("Method {$action} not found in {$class}.");
                    }

                    $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                    $controller->$action(...$params);
                } else {
                    $handler();
                }
                return;
            }
        }

        http_response_code(404);
        require VIEW_PATH . '/errors/404.php';
    }

    public static function currentUrl(): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $protocol . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/');
    }

    public static function baseUrl(): string
    {
        return APP_URL;
    }
}
