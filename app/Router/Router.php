<?php

namespace App\Router;

use App\Controllers\NamesController;
use App\Controllers\StatsController;

class Router
{
    public function dispatch($route): array
    {
        return match ($route) {
            'names' => [NamesController::class, 'index'],
            'names/show' => [NamesController::class, 'show'],
            'search' => [NamesController::class, 'search'],
            'stats' => [StatsController::class, 'index'],
            default => [null, null]
        };
    }
}
