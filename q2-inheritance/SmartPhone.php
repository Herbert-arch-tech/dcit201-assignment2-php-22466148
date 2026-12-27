<?php

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{
    private int $storage;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, int $storage)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storage = $storage;
    }

    public function getSummary()
    {
        return parent::getSummary() . ", Storage: " . $this->storage . "GB";
    }
}