<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q2(Inheritance-ElectronicItem) */
require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product {
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string {
        return parent::getSummary(). sprintf(" | Warranty: %d months", $this->warrantyMonths);
    }
}