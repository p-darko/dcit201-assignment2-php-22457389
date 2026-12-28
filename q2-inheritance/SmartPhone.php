<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 2

class SmartPhone extends ElectronicItem{
    private int $storageSize;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, int $storageSize) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageSize = $storageSize;
    }
     public function getSummary(): string {
        return parent::getSummary() . " " . $this->storageSize;
    }

}
