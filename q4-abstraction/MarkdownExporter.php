<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . "\n\n" . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(static fn(mixed $val): string => (string) $val, array_values($row));
        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . '*';
    }
}