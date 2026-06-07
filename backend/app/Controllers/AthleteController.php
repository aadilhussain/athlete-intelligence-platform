<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\AthleteRepository;
use App\Validators\AthleteValidator;

class AthleteController extends Controller
{
    private AthleteRepository $athletes;
    private AthleteValidator $validator;

    public function __construct()
    {
        $this->athletes = new AthleteRepository();
        $this->validator = new AthleteValidator();
    }

    public function index(Request $request): Response
    {
        return $this->json([
            'data' => $this->athletes->all($request->query('search')),
        ]);
    }

    public function show(Request $request, string $id): Response
    {
        $athlete = $this->athletes->find((int) $id);

        if ($athlete === null) {
            return $this->json([
                'message' => 'Athlete not found',
            ], 404);
        }

        return $this->json([
            'data' => $athlete,
        ]);
    }

    public function store(Request $request): Response
    {
        $payload = $request->input();
        $errors = $this->validator->validate($payload);

        if ($errors !== []) {
            return $this->json([
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        }

        return $this->json([
            'data' => $this->athletes->create($payload),
        ], 201);
    }
}
