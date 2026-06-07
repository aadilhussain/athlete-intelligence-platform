<?php

namespace App\Core;

class Response
{
    public function __construct(
        private readonly mixed $content,
        private readonly int $status = 200,
        private readonly array $headers = []
    ) {
    }

    public static function json(mixed $data, int $status = 200): self
    {
        return new self($data, $status, [
            'Content-Type' => 'application/json',
        ]);
    }

    public static function empty(int $status = 204): self
    {
        return new self('', $status);
    }

    public function send(): void
    {
        http_response_code($this->status);

        foreach ($this->defaultHeaders() + $this->headers as $name => $value) {
            header("{$name}: {$value}");
        }

        if (($this->headers['Content-Type'] ?? '') === 'application/json') {
            echo json_encode($this->content, JSON_PRETTY_PRINT);
            return;
        }

        echo $this->content;
    }

    private function defaultHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin' => $_ENV['FRONTEND_URL'] ?? 'http://localhost:5173',
            'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization',
        ];
    }
}
