<?php

use App\Controllers\AthleteController;
use App\Core\Response;

$app->router()->get('/', fn () => Response::json([
    'name' => 'Athlete Intelligence Platform API',
    'status' => 'ok',
]));

$app->router()->get('/api/athletes', [AthleteController::class, 'index']);
$app->router()->get('/api/athletes/{id}', [AthleteController::class, 'show']);
$app->router()->post('/api/athletes', [AthleteController::class, 'store']);
