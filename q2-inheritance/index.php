<?php

declare(strict_types=1);

// Name: Emmanuella Esinam Tegah
// Student ID: 22445170
// Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-25';

$expiredFood = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-12-01');
$validFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$electronics = new ElectronicItem('USB-C Fast Charger', 85.00, 'EL-010', 12);
$phone = new SmartPhone('Galaxy A56', 3400.00, 'SP-101', 24, 256);

echo "=== Summaries ===\n";
echo $expiredFood->getFoodSummary() . "\n";
echo $validFood->getFoodSummary() . "\n";
echo $electronics->getElectronicSummary() . "\n";
echo $phone->getPhoneSummary() . "\n\n";

echo "=== Expiry Checks (today: {$today}) ===\n";
echo $expiredFood->getSku() . ' expired? ' . ($expiredFood->isExpired($today) ? 'yes' : 'no') . "\n";
echo $validFood->getSku() . ' expired? ' . ($validFood->isExpired($today) ? 'yes' : 'no') . "\n\n";

echo "=== Discount on SmartPhone (15%) ===\n";
$phone->applyDiscount(15.0);
echo $phone->getPhoneSummary() . "\n\n";

echo "=== Inheritance Checks ===\n";
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'SmartPhone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'true' : 'false') . "\n";
echo 'get_parent_class($phone): ' . get_parent_class($phone) . "\n";
echo 'get_parent_class(ElectronicItem): ' . get_parent_class(ElectronicItem::class) . "\n";

