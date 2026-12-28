<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q3(Polymorphism-BankTransfer)*/


require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod {
    public function __construct(
        private string $bankName
    ) {}

    public function getName(): string {
        return sprintf("Bank Transfer (%s)", $this->bankName);
    }

    public function getFee(float $amount): float {
        return 3.50;
    }
}