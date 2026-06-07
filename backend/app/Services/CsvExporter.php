<?php

namespace App\Services;

use App\Interfaces\ExportInterface;

class CsvExporter implements ExportInterface
{
    public function export(): string
    {
        return 'CSV Export';
    }
}