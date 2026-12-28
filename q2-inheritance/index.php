<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q2(Inheritance-Driver Program)*/

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo " QUESTION 2: CAMPUS SHOP PRODUCTS INHERITANCE TEST \n\n";

$freshMilk = new FoodItem("Fresh Milk 1L", 25.00, "FD-101", "2026-12-31");
$cannedFish = new FoodItem("Canned Sardines", 15.00, "FD-102", "2025-06-15");
$laptop = new ElectronicItem("HP Pavilion 15", 4500.00, "EL-201", 12);
$phone = new SmartPhone("Samsung Galaxy A54", 3200.00, "SP-301", 24, 128);

echo " PRODUCT SUMMARIES \n";
echo "Food Item (Fresh): " . $freshMilk->getSummary() . "\n";
echo "Food Item (Expired): " . $cannedFish->getSummary() . "\n";
echo "Electronic Item: " . $laptop->getSummary() . "\n";
echo "Smart Phone: " . $phone->getSummary() . "\n\n";

echo " EXPIRATION CHECKS (Today: 2026-12-28) \n";
$today = "2026-12-28";
echo "Is Fresh Milk expired? " . ($freshMilk->isExpired($today) ? "YES" : "NO") . "\n";
echo "Is Canned Sardines expired? " . ($cannedFish->isExpired($today) ? "YES" : "NO") . "\n\n";

echo "APPLYING 15% DISCOUNT TO SMARTPHONE \n";
echo "Original Price: GHS " . number_format($phone->getPrice(), 2) . "\n";
$phone->applyDiscount(15);
echo "New Summary after 15% discount: " . $phone->getSummary() . "\n\n";

echo " TYPE CHECKS & INHERITANCE VERIFICATION \n";
echo "Is SmartPhone an instance of SmartPhone? " . ($phone instanceof SmartPhone ? "TRUE" : "FALSE") . "\n";
echo "Is SmartPhone an instance of ElectronicItem? " . ($phone instanceof ElectronicItem ? "TRUE" : "FALSE") . "\n";
echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? "TRUE" : "FALSE") . "\n";
echo "Direct Parent Class of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Direct Parent Class of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n\n";

echo "TESTING FINAL METHOD OVERRIDE (TRY/CATCH) \n";
try {
    eval('
        class BadFoodItem extends Product {
            public function getSku(): string {
                return "OVERRIDDEN";
            }
        }
    ');
} catch (Throwable $e) {
    echo "Caught Error: " . $e->getMessage() . "\n";
}

