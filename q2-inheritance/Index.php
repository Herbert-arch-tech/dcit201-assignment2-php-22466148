<?php

require_once "FoodItem.php";
require_once "SmartPhone.php";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-11-15");
$kettle = new ElectronicItem("Electric Kettle", 180, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2000, "PH-001", 24, 128);

echo "PRODUCT SUMMARIES\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = date("Y-m-d");

echo "\nEXPIRY CHECK (Today: " . $today . ")\n";

$foods = [$rice, $milk];

foreach ($foods as $food) {
    if ($food->isExpired($today)) {
        echo $food->getSku() . " is expired\n";
    } else {
        echo $food->getSku() . " is not expired\n";
    }
}

echo "\nAFTER 10% DISCOUNT ON PHONE\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

echo "\nCLASS CHECK\n";

if ($phone instanceof Product) {
    echo "SmartPhone is a Product\n";
} else {
    echo "SmartPhone is not a Product\n";
}

$parent = get_parent_class($phone);

echo "Parent of SmartPhone: " . $parent . "\n";
echo "Parent of " . $parent . ": " . get_parent_class($parent) . "\n";