<?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function dumpBool(string $label, bool $result): void
{
    echo sprintf("%s: %s\n", $label, $result ? 'accepted (true)' : 'rejected (false)');
}

echo "=== 1. Create StudentRecord ===\n";
$record = new StudentRecord('22445170', 'Emmanuella Esinam Tegah');
echo "ID: {$record->studentId}, Name: {$record->getName()}\n\n";

echo "=== 2. Add Valid Scores ===\n";
dumpBool('DCIT 201 (85.0)', $record->addScore('DCIT 201', 85.0));
dumpBool('DCIT 211 (76.5)', $record->addScore('DCIT 211', 76.5));
dumpBool('STAT 111 (48.0)', $record->addScore('STAT 111', 48.0));
echo "\n";

echo "=== 3. Reject Invalid Scores & Course Codes ===\n";
dumpBool('Score > 100 (DCIT 207, 105.0)', $record->addScore('DCIT 207', 105.0));
dumpBool('Duplicate course (DCIT 201, 90.0)', $record->addScore('DCIT 201', 90.0));
dumpBool('Bad format - no space (DCIT207, 80.0)', $record->addScore('DCIT207', 80.0));
dumpBool('Bad format - lowercase (dcit 207, 80.0)', $record->addScore('dcit 207', 80.0));
echo "\n";

echo "=== 4. Average & Grades ===\n";
echo "Course count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "Grade DCIT 201: {$record->getGrade('DCIT 201')}\n";
echo "Grade DCIT 211: {$record->getGrade('DCIT 211')}\n";
echo "Grade STAT 111: {$record->getGrade('STAT 111')}\n";
echo "Grade MISSING 999: {$record->getGrade('MISSING 999')}\n\n";

echo "=== 5. Encapsulation Checks (try/catch) ===\n";

// Empty name rejected
try {
    $record->setName('   ');
    echo "ERROR: Empty name was accepted\n";
} catch (Throwable $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

// $scores cannot be accessed from outside
try {
    /** @phpstan-ignore-next-line */
    $scores = $record->scores;
    echo "ERROR: \$scores was accessible\n";
} catch (Throwable $e) {
    echo "\$scores blocked from outside: {$e->getMessage()}\n";
}

// $studentId cannot be changed
try {
    /** @phpstan-ignore-next-line */
    $record->studentId = '99999999';
    echo "ERROR: \$studentId was modified\n";
} catch (Throwable $e) {
    echo "\$studentId cannot be changed: {$e->getMessage()}\n";
}