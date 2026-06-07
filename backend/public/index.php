<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Application;

$app = new Application();

$routes = __DIR__ . '/../routes/api.php';

if (file_exists($routes)) {
    require $routes;
}

$app->run();
