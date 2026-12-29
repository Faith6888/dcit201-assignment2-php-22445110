<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 4 - Abstraction


require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . PHP_EOL
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        // Get column names from the first row
        $columns = array_keys($rows[0] ?? []);

        // Format the header
        $output = $this->formatHeader($columns);

        // Format each row
        foreach ($rows as $row) {
            $output .= PHP_EOL . $this->formatRow($row);
        }

        // Add the footer
        $output .= PHP_EOL . $this->formatFooter(count($rows));

        return $output;
    }
}