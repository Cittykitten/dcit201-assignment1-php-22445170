<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 2: Inheritance

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        if ($this->storageGb <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than 0 GB.');
        }

        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getPhoneSummary(): string
    {
        return sprintf('%s | Storage: %dGB', $this->getElectronicSummary(), $this->storageGb);
    }
}