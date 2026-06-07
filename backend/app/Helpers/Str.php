<?php

namespace App\Helpers;

class Str
{
    public static function upper(string $value): string
    {
        return strtoupper($value);
    }
}