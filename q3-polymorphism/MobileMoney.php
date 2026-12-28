<?php
declare(strict_types=1);
// Name: Prince Boama-Darko | Student ID: 22457389 | Question 3

require_once "Network.php";
require_once "PaymentMethod.php";

class MobileMoney implements PaymentMethod {
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0.");
        }
    }

    public function getName(): string {
        return "Mobile Money (" . $this->network->value . ")";
    }

    public function getFee(float $amount): float {
        return $amount * 0.01;
    }
}
