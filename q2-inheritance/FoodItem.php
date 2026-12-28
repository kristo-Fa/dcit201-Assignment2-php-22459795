<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q2(Inheritance-FoodItem) */
require_once __DIR__ . '/Product.php';

class FoodItem extends Product {
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string {
        return parent::getSummary(). sprintf(" | Expires: %s", $this->expiryDate);
    }
}