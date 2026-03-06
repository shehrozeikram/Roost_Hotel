<?php

namespace App\Core;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'PATCH' => [],
        'DELETE' => [],
    ];

    public function get(string $path, callable|array|string $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, callable|array|string $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = $this->normalize(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

        // Debug: error_log("Router matching $method $path");
        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        $this->invoke($handler);
    }

    private function invoke(callable|array|string $handler): void
    {
        if (is_callable($handler)) {
            $handler();
            return;
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$class, $method] = explode('@', $handler, 2);
            $fqcn = 'App\\Controllers\\' . $class;
            $controller = new $fqcn();
            $controller->$method();
            return;
        }

        if (is_array($handler) && count($handler) === 2) {
            [$class, $method] = $handler;
            $controller = new $class();
            $controller->$method();
            return;
        }

        http_response_code(500);
        echo 'Route handler misconfigured.';
    }

    private function normalize(string $path): string
    {
        // Remove /index.php from the start if it exists
        if (str_starts_with($path, '/index.php/')) {
            $path = substr($path, 10);
        } elseif ($path === '/index.php') {
            $path = '/';
        }

        $path = '/' . ltrim($path, '/');
        return rtrim($path, '/') ?: '/';
    }
}
