<?php
// public/index.php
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
use App\Controllers\ContactController;

$router = new Router();

$router->get('/', ContactController::class, 'index');
$router->get('/create', ContactController::class, 'create');
$router->post('/store', ContactController::class, 'store');
$router->get('/edit', ContactController::class, 'edit');
$router->post('/update', ContactController::class, 'update');
$router->get('/delete', ContactController::class, 'delete');
$router->post('/delete', ContactController::class, 'delete');

$router->get('/contacts', ContactController::class, 'index');
$router->get('/contacts/create', ContactController::class, 'create');
$router->post('/contacts/store', ContactController::class, 'store');
$router->get('/contacts/edit', ContactController::class, 'edit');
$router->post('/contacts/update', ContactController::class, 'update');
$router->get('/contacts/delete', ContactController::class, 'delete');
$router->post('/contacts/delete', ContactController::class, 'delete');

$router->dispatch();