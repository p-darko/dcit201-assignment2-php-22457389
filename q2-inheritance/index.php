<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 2
require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";


$rice = new FoodItem("Jasmine Rice 5kg", 100.00, "FD-001", "2027-06-30");
$milk = new FoodItem("Evaporated Milk", 25.00, "FD-002", "2026-01-10");
$kettle = new ElectronicItem("Electric Stove", 5000.00, "EL-001", 12);
$phone = new SmartPhone("IPhone 18 Pro Max", 23000.00, "SP-001", 24, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

$today = "2026-12-28";
echo ($rice->isExpired($today) ? "true" : "false") . "\n";
echo ($milk->isExpired($today) ? "true" : "false") . "\n\n";

$phone->applyDiscount(10);
echo "Discounted Phone price:\n";
echo $phone->getSummary() . "\n\n";

echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? "true" : "false") . "\n";
$parent = get_parent_class($phone);
$grandParent = get_parent_class($parent);
echo "Parent of SmartPhone: " . $parent . "\n";
echo "Parent of " . $parent . ": " . $grandParent . "\n";
