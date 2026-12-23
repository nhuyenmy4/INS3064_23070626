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

    public function delete(string $path, string $controller, string $action): void
    {
        $this->routes['DELETE'][$path] = [$controller, $action];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($method === 'HEAD') {
            $method = 'GET';
        }
        // Fallback for clients that cannot send DELETE: POST with _method=DELETE
        if ($method === 'POST' && Security::input($_POST, '_method') === 'DELETE') {
            $method = 'DELETE';
        }

        $path = Security::path();

        // API calls without a session get 401 (not a CSRF error or a redirect)
        if (str_starts_with($path, '/api/') && !Auth::check()) {
            Security::abort(401, '401 Unauthorized', 'Your session has expired. Please log in again.');
        }

        // Every state-changing request is checked here, before any controller runs
        if ($method !== 'GET') {
            // PHP empties $_POST when the body exceeds post_max_size
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST)
                && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > ini_parse_quantity((string) ini_get('post_max_size'))) {
                Security::abort(413, 'Upload too large', 'The submitted data is too large.');
            }
            Auth::verifyCsrf();
        }

        foreach ($this->routes[$method] ?? [] as $route => [$controllerClass, $action]) {
            // "{id}" in a route matches a number and is passed to the action
            $pattern = '#^' . str_replace('\{id\}', '(\d{1,10})', preg_quote($route, '#')) . '$#';
            if (preg_match($pattern, $path, $matches)) {
                (new $controllerClass())->$action(...array_map('intval', array_slice($matches, 1)));
                return;
            }
        }

        Security::abort(404, '404 Not Found', "Route {$path} not registered.");
    }
}
