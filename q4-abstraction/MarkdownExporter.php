<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 4 - Abstraction


require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL;

        $header .= "| " . implode(" | ", $columns) . " |";

        $separator = array_fill(0, count($columns), "---");

        $header .= PHP_EOL . "| " . implode(" | ", $separator) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace("|", "\\|", (string)$value),
            $row
        );

        return "| " . implode(" | ", $values) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}