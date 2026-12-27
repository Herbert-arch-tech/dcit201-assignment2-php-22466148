<?php

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku()
    {
        return $this->sku;
    }

    public function getPrice()
    {
        return $this->price;
    }

    public function getSummary()
    {
        return $this->name . " (" . $this->getSku() . ") - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent)
    {
        $discount = $this->price * $percent / 100;
        $this->price = $this->price - $discount;
    }
}