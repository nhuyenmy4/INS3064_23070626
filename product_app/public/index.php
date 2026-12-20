<?php
session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $parts = explode('\\', $relativeClass);
    $fileName = array_pop($parts);
    $subDir = strtolower(implode('/', $parts));
    $file = dirname(__DIR__) . '/app/' . ($subDir !== '' ? $subDir . '/' : '') . $fileName . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;

$router = new Router();

// Default route -> Products
$router->get('/', ProductController::class, 'index');

// Products routes
$router->get('/products', ProductController::class, 'index');
$router->get('/products/create', ProductController::class, 'create');
$router->post('/products/store', ProductController::class, 'store');
$router->get('/products/edit', ProductController::class, 'edit');
$router->post('/products/update', ProductController::class, 'update');
$router->post('/products/delete', ProductController::class, 'delete');

// Categories routes
$router->get('/categories', CategoryController::class, 'index');
$router->get('/categories/create', CategoryController::class, 'create');
$router->post('/categories/store', CategoryController::class, 'store');
$router->get('/categories/edit', CategoryController::class, 'edit');
$router->post('/categories/update', CategoryController::class, 'update');
$router->post('/categories/delete', CategoryController::class, 'delete');

$router->dispatch();