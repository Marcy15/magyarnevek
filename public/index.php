<?php

use App\Router\Router;

$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) {
    require $autoload;
} else {
    spl_autoload_register(function ($class) {
        if (str_starts_with($class, 'App\\')) {
            require __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        }
    });
}

require __DIR__ . '/../app/Views/Components/helpers.php';
session_start();
$router = new Router();
[$controller, $action] = $router->dispatch($_GET['route'] ?? 'names');
if ($controller === null) {
    http_response_code(404);
    echo 'Az oldal nem található.';
    exit;
}
echo (new $controller())->$action();
