<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 4 - Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            $row
        );

        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}