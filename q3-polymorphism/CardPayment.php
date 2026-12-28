<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q3(Polymorphism-CardPayment)*/

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod {
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string {
        $last4 = substr($this->cardNumber, -4);
        return sprintf("Card Payment (ending in %s)", $last4);
    }

    public function getFee(float $amount): float {
        return $amount * 0.025;
    }
}