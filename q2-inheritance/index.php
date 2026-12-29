<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 2 - Inheritance

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$milk = new FoodItem(
    "Fresh Milk",
    35.00,
    "FD-002",
    "2026-04-23"
);

$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    3200.00,
    "SP-001",
    12,
    256
);

echo "--- PRODUCT SUMMARIES ---\n";

echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "\n--- EXPIRY CHECKS ---\n";

var_dump($rice->isExpired("2026-12-28"));
var_dump($milk->isExpired("2026-12-28"));

echo "\n--- SMARTPHONE DISCOUNT ---\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . PHP_EOL;

echo "\n--- INHERITANCE TEST ---\n";

var_dump($phone instanceof Product);

echo get_parent_class($phone) . PHP_EOL;