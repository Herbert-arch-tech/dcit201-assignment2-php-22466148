<?php

require_once "PaymentMethod.php";

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    $result = "Payment method: " . $method->getName() . "\n";
    $result = $result . "Amount: GHS " . number_format($amount, 2) . "\n";
    $result = $result . "Fee: GHS " . number_format($fee, 2) . "\n";
    $result = $result . "Total: GHS " . number_format($total, 2) . "\n";

    return $result;
}
