<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            static fn(string $col): string => '"' . str_replace('"', '""', $col) . '"',
            $columns
        ));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            static fn(mixed $val): string => '"' . str_replace('"', '""', (string) $val) . '"',
            array_values($row)
        ));
    }

    protected function formatFooter(int $count): string
    {
        return '# ' . parent::formatFooter($count);
    }
}