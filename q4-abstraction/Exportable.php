<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 4: Abstraction

interface Exportable
{
    /**
     * @param array<int, array<string, mixed>> $rows
     */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}