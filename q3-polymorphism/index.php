<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 3: Polymorphism

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

/** @var list<PaymentMethod> $methods */
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111222233334444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal of all fees: GHS %.2f\n", round($totalFees, 2));

echo "\nInvalid mobile money test:\n";
try {
    new MobileMoney(Network::Telecel, '241234567');
    echo "FAIL: Invalid phone number was accepted\n";
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}