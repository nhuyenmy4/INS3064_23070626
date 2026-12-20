<?php
// app/core/Router.php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, string $controller, string $action): void
    {
        $this->routes['GET'][$path] = [$controller, $action];
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->routes['POST'][$path] = [$controller, $action];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if (isset($_GET['route']) && $_GET['route'] !== '') {
            $path = '/' . ltrim((string) $_GET['route'], '/');
        } else {
            $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
            $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
            $baseDir = rtrim(dirname($scriptName), '/\\');

            if ($scriptName !== '' && strpos($uriPath, $scriptName) === 0) {
                $uriPath = substr($uriPath, strlen($scriptName));
            } elseif ($baseDir !== '' && $baseDir !== '/' && strpos($uriPath, $baseDir) === 0) {
                $uriPath = substr($uriPath, strlen($baseDir));
            }

            $path = '/' . ltrim($uriPath, '/');
        }

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo '<h1>404 Not Found</h1><p>Route <code>' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '</code> not registered.</p>';
            return;
        }

        [$controllerClass, $action] = $this->routes[$method][$path];
        $controller = new $controllerClass();
        $controller->$action();
    }
}