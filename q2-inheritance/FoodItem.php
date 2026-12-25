<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 2: Inheritance

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $this->expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $this->expiryDate) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable::createFromFormat('Y-m-d', $today);
        if ($todayDate === false || $todayDate->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException('Today date must be in Y-m-d format.');
        }

        return $this->expiryDate < $today;
    }

    public function getFoodSummary(): string
    {
        return sprintf('%s | Expires: %s', $this->getSummary(), $this->expiryDate);
    }

    public function getSku(): string 
    { 
        return 'OVERRIDE'; 
    }
}