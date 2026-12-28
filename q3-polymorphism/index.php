<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 3

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";

function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Method: " . $method->getName()
        . number_format($amount, 2)
        . number_format($fee, 2)
        . number_format($total, 2);
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111222233334444"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal fees: GHS " . number_format($totalFees, 2) . "\n\n";

try {
    $bad = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid phone caught: " . $e->getMessage() . "\n";
}
