<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 2

class FoodItem extends Product{
    private string $expiryDate;
    public function __construct(string $name, float $price, string $sku, string $expiryDate) {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }
    public function isExpired(string $today): bool {
        return $this->expiryDate < $today;
    }
    public function getSummary(): string {
        return $this->expiryDate . parent::getSummary();
    }
 

}