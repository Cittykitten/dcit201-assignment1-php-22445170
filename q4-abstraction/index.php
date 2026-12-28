<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 4: Abstraction

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Emmanuella Tegah', 'ID' => '22445170', 'Score' => 88],
    ['Student' => 'Ama Mensah', 'ID' => '22445171', 'Score' => 76],
    ['Student' => 'Kwame Boateng', 'ID' => '22445172', 'Score' => 92],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$md = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "=== CSV Export ===\n";
echo $csv->export($rows) . "\n\n";

echo "=== Markdown Export ===\n";
echo $md->export($rows) . "\n\n";

$csvPath = saveReport($csv, $rows, 'lab-scores');
$mdPath = saveReport($md, $rows, 'lab-scores');
echo "Saved: {$csvPath}\n";
echo "Saved: {$mdPath}\n\n";

echo "=== Instantiate ReportExporter Check ===\n";
try {
    // @phpstan-ignore-next-line
    new ReportExporter('Test', '2026-12-28');
    echo "FAIL: ReportExporter was instantiated\n";
} catch (Error $e) {
    echo "Blocked: {$e->getMessage()}\n";
}