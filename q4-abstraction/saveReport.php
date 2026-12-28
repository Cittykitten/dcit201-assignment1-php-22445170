<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';

/**
 * @param array<int, array<string, mixed>> $rows
 */
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $content = $e->export($rows);
    $ext = ltrim($e->getFileExtension(), '.');
    $path = $outputDir . '/' . $basename . '.' . $ext;

    file_put_contents($path, $content . "\n");

    return 'output/' . $basename . '.' . $ext;
}