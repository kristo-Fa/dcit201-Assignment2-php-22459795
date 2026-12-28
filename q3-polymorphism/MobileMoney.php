<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q3(Polymorphism-MobileMoney)*/

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod {
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be exactly 10 digits starting with 0."
            );
        }
    }

    public function getName(): string {
        return sprintf(
            "Mobile Money (%s - %s)",
            $this->network->value,
            $this->phone
        );
    }

    public function getFee(float $amount): float {
        return $amount * 0.01;
    }
}