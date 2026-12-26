<?php
declare(strict_types=1);

// Name: Shaimawu Naagapugu Ibrahim
// Student ID: 22491157
// Question: 2 - Inheritance

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "\n\n       CAMPUS SHOP PRODUCT TEST\n";
echo "========================================\n\n";

// Create two food items
$expiredFood = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-01-01"
);

$freshFood = new FoodItem(
    "Canned Beans",
    25.00,
    "FD-002",
    "2099-12-31"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy A55",
    3200.00,
    "SP-001",
    12,
    256
);

// Display product summaries
echo "--- Product Summaries ---\n";

echo $expiredFood->getSummary() . "\n";
echo $freshFood->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry dates
echo "\n--- Food Expiry Checks ---\n";

$today = date('Y-m-d');

echo "Jasmine Rice expired: ";
echo $expiredFood->isExpired($today) ? "Yes\n" : "No\n";

echo "Canned Beans expired: ";
echo $freshFood->isExpired($today) ? "Yes\n" : "No\n";

// Apply discount to smartphone
echo "\n--- Applying Phone Discount ---\n";

echo "Before Discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "\nAfter 10% Discount:\n";
echo $phone->getSummary() . "\n";

// Verify inheritance
echo "\n--- Inheritance Verification ---\n";

echo "Is SmartPhone an instance of Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an instance of ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Is SmartPhone an instance of SmartPhone? ";
var_dump($phone instanceof SmartPhone);

echo "Direct parent class of SmartPhone: ";
echo get_parent_class($phone) . "\n";

echo "SmartPhone SKU: " . $phone->getSku() . "\n";
echo "SmartPhone Price: GHS ";
echo number_format($phone->getPrice(), 2) . "\n";

// Test invalid discount
echo "\n--- Invalid Discount Test ---\n";

try {
    $phone->applyDiscount(110);
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
echo "             TEST COMPLETED\n\n";
