<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 3

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}
