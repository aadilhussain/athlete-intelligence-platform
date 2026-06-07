<?php

namespace App\Models;

class Coach extends Player
{
    public function __construct(
        string $name,
        string $position,
        private string $license
    ) {
        parent::__construct($name, $position);
    }

    public function getLicense(): string
    {
        return $this->license;
    }
}