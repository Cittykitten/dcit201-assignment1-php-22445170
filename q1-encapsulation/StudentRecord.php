<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Q1: Encapsulation

class StudentRecord
{
    /** @var array<string, float> */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (preg_match('/^\d{8}$/', $this->studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($this->name);
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1) {
            return false;
        }

        if ($score < 0.0 || $score > 100.0) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $count = count($this->scores);
        if ($count === 0) {
            return 0.0;
        }

        return round(array_sum($this->scores) / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }

        $score = $this->scores[$courseCode];
        $bucket = (int) floor($score);

        return match (true) {
            $bucket >= 80 => 'A',
            $bucket >= 75 => 'B+',
            $bucket >= 70 => 'B',
            $bucket >= 65 => 'C+',
            $bucket >= 60 => 'C',
            $bucket >= 55 => 'D+',
            $bucket >= 50 => 'D',
            $bucket >= 45 => 'E',
            default => 'F',
        };
    }
}