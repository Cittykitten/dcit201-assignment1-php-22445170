<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private readonly string $bankName
    ) {
        if (trim($this->bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return sprintf('Bank Transfer (%s)', $this->bankName);
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}