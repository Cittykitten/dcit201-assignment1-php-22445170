<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return sprintf('Generated on %s', $date);
    }
}