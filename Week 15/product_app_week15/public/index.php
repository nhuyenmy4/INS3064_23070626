<?php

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

use App\Core\Auth;
use App\Core\Router;
use App\Core\Security;
use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;

// Security bootstrap: runs for every request
$appConfig = require dirname(__DIR__) . '/config/app.php';
Security::configureErrors((bool) $appConfig['debug']);
Security::sendHeaders();
Security::startSession();
Auth::enforceSessionTimeout();
Auth::validateRememberMe();

$router = new Router();

// Default route
$router->get('/', ProductController::class, 'index');

// Auth routes
$router->get('/login', AuthController::class, 'showLogin');
$router->post('/login', AuthController::class, 'login');
$router->get('/register', AuthController::class, 'showRegister');
$router->post('/register', AuthController::class, 'register');
$router->post('/logout', AuthController::class, 'logout');

// User routes (protected)
$router->get('/profile', UserController::class, 'profile');
$router->post('/profile', UserController::class, 'updateEmail');
$router->get('/change-password', UserController::class, 'showChangePassword');
$router->post('/change-password', UserController::class, 'changePassword');

// Product routes (protected)
$router->get('/products', ProductController::class, 'index');
$router->get('/products/create', ProductController::class, 'create');
$router->post('/products/store', ProductController::class, 'store');
$router->get('/products/edit', ProductController::class, 'edit');
$router->post('/products/update', ProductController::class, 'update');
$router->post('/products/delete', ProductController::class, 'delete');

// Category routes (protected)
$router->get('/categories', CategoryController::class, 'index');
$router->get('/categories/create', CategoryController::class, 'create');
$router->post('/categories/store', CategoryController::class, 'store');
$router->get('/categories/edit', CategoryController::class, 'edit');
$router->post('/categories/update', CategoryController::class, 'update');
$router->post('/categories/delete', CategoryController::class, 'delete');

// JSON API (AJAX)
$router->get('/api/products', ApiController::class, 'products');
$router->post('/api/products', ApiController::class, 'storeProduct');
$router->delete('/api/products/{id}', ApiController::class, 'deleteProduct');
$router->get('/api/categories', ApiController::class, 'categories');

$router->dispatch();