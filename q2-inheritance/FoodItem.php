<?php

require_once "Product.php";

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        if ($today > $this->expiryDate) {
            return true;
        }

        return false;
    }

    public function getSummary()
    {
        return parent::getSummary() . ", Expires: " . $this->expiryDate;
    }
}