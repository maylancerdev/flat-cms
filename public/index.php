<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Core\ErrorHandler;
use App\Http\Router;
use App\Services\LoggerService;
use App\Services\StacheService;
use Dotenv\Dotenv;

// 1. Bootstrap
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

// 2. System Check (Logging & Errors)
$loggerService = new LoggerService(__DIR__ . '/../storage/logs/app.log');
$errorHandler = new ErrorHandler($loggerService);
$errorHandler->register();

// 3. Services
$stache = new StacheService(
    __DIR__ . '/../content',
    __DIR__ . '/../storage/cache/stache.php'
);

// 4. Routing
$router = new Router($stache);

// Register static routes
$router->register('/', function() use ($stache) {
    $controller = new \App\Http\Controllers\HomeController($stache);
    $controller->index();
});

// Dispatch
$router->dispatch($_SERVER['REQUEST_URI']);
