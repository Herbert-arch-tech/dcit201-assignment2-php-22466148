<?php

require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200;
$totalFees = 0;

echo "CHECKOUT\n\n";

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees = $totalFees + $method->getFee($amount);
}

echo "Total of all fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nINVALID NUMBER TEST\n";

try {
    $wrong = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
