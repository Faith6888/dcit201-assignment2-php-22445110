<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 4 - Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

// Function to save reports
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    // Create output folder if it doesn't exist
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }

    // Build the file path
    $filePath = 'output/' . $basename . '.'
        . $e->getFileExtension();

    // Generate and save the report
    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}

// Student records
$rows = [
    [
        "Student" => "John Mensah",
        "DCIT 201" => 85,
        "MATH 223" => 78
    ],
    [
        "Student" => "Mary Owusu",
        "DCIT 201" => 92,
        "MATH 223" => 88
    ],
    [
        "Student" => "Peter Asare",
        "DCIT 201" => 74,
        "MATH 223" => 81
    ]
];

// Create exporters
$date = date('Y-m-d');

$csvExporter = new CsvExporter(
    "Student Lab Scores",
    $date
);

$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    $date
);

// Export CSV
echo "--- CSV REPORT ---\n";

$csvContent = $csvExporter->export($rows);

echo $csvContent . PHP_EOL . PHP_EOL;

// Export Markdown
echo "--- MARKDOWN REPORT ---\n";

$markdownContent = $markdownExporter->export($rows);

echo $markdownContent . PHP_EOL . PHP_EOL;

// Save both reports
echo "--- SAVING REPORTS ---\n";

try {
    $csvPath = saveReport(
        $csvExporter,
        $rows,
        "student_scores"
    );

    $markdownPath = saveReport(
        $markdownExporter,
        $rows,
        "student_scores"
    );

    echo "CSV saved to: " . $csvPath . PHP_EOL;
    echo "Markdown saved to: " . $markdownPath . PHP_EOL;

} catch (RuntimeException $e) {
    echo "Saving Error: " . $e->getMessage() . PHP_EOL;
}

// Test abstract class instantiation
echo "\n--- ABSTRACT CLASS TEST ---\n";

try {
    $report = new ReportExporter(
        "Test Report",
        $date
    );
} catch (Error $e) {
    echo "Abstract Class Error: "
        . $e->getMessage() . PHP_EOL;
}