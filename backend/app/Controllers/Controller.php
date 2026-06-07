<?php

namespace App\Controllers;

use App\Core\Response;

abstract class Controller
{
    protected function json(mixed $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }
}
