<?php

namespace App\Repositories;

class AthleteRepository
{
    private string $storagePath;

    private array $seedAthletes = [
        [
            'id' => 1,
            'name' => 'Azan Khan',
            'sport' => 'Football',
            'position' => 'Striker',
            'team' => 'North City FC',
            'performance_score' => 88,
        ],
        [
            'id' => 2,
            'name' => 'Maya Singh',
            'sport' => 'Basketball',
            'position' => 'Point Guard',
            'team' => 'Mumbai Meteors',
            'performance_score' => 91,
        ],
        [
            'id' => 3,
            'name' => 'Rehan Patel',
            'sport' => 'Cricket',
            'position' => 'All-Rounder',
            'team' => 'Western Royals',
            'performance_score' => 84,
        ],
    ];

    public function __construct()
    {
        $this->storagePath = __DIR__ . '/../../storage/athletes.json';
    }

    public function all(?string $search = null): array
    {
        $athletes = $this->read();

        if ($search === null || trim($search) === '') {
            return $athletes;
        }

        $term = strtolower(trim($search));

        return array_values(array_filter($athletes, function (array $athlete) use ($term): bool {
            return str_contains(strtolower($athlete['name']), $term)
                || str_contains(strtolower($athlete['sport']), $term)
                || str_contains(strtolower($athlete['position']), $term)
                || str_contains(strtolower($athlete['team']), $term);
        }));
    }

    public function find(int $id): ?array
    {
        foreach ($this->read() as $athlete) {
            if ($athlete['id'] === $id) {
                return $athlete;
            }
        }

        return null;
    }

    public function create(array $data): array
    {
        $athletes = $this->read();
        $nextId = (int) max(array_column($athletes, 'id')) + 1;
        $athlete = [
            'id' => $nextId,
            'name' => trim($data['name']),
            'sport' => trim($data['sport']),
            'position' => trim($data['position']),
            'team' => trim($data['team']),
            'performance_score' => (int) $data['performance_score'],
        ];

        $athletes[] = $athlete;
        $this->write($athletes);

        return $athlete;
    }

    private function read(): array
    {
        if (!file_exists($this->storagePath)) {
            $this->write($this->seedAthletes);
        }

        $contents = file_get_contents($this->storagePath);
        $athletes = json_decode($contents ?: '', true);

        return is_array($athletes) ? $athletes : $this->seedAthletes;
    }

    private function write(array $athletes): void
    {
        $directory = dirname($this->storagePath);

        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        file_put_contents(
            $this->storagePath,
            json_encode(array_values($athletes), JSON_PRETTY_PRINT)
        );
    }
}
