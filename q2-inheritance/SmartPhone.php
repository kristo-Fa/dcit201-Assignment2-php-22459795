<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q2(Inheritance-SmartPhone)*/

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem {
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string {
        return parent::getSummary()
            . sprintf(" | Storage: %d GB", $this->storageGb);
    }
}