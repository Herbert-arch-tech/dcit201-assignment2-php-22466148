<?php

require_once "Network.php";
require_once "PaymentMethod.php";

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (strlen($phone) != 10 || !ctype_digit($phone) || $phone[0] != "0") {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0");
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
