<?php
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string {
    $name = $method->getName();
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Method: %-32s | Amount: GHS %6.2f | Fee: GHS %5.2f | Total: GHS %6.2f",
        $name,
        $amount,
        $fee,
        $total
    );
}

echo "=== QUESTION 3: CHECKOUT PAYMENT METHODS POLYMORPHISM TEST ===\n\n";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111222233334444"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$purchaseAmount = 200.00;
$totalFees = 0.0;

echo "--- PROCESSING CHECKOUT FOR GHS " . number_format($purchaseAmount, 2) . " ---\n";

foreach ($methods as $method) {
    echo checkout($method, $purchaseAmount) . "\n";
    $totalFees += $method->getFee($purchaseAmount);
}

echo "\n------------------------------------------------------------------------------------\n";
echo "TOTAL FEES COLLECTED: GHS " . number_format($totalFees, 2) . "\n";
echo "------------------------------------------------------------------------------------\n\n";

echo "--- TESTING INVALID MOBILE MONEY NUMBER (TRY/CATCH) ---\n";

try {
    echo "Attempting to create MobileMoney with invalid 5-digit phone (12345)...\n";
    $invalidMomo = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Caught Exception: " . $e->getMessage() . "\n";
}

try {
    echo "Attempting to create MobileMoney with number not starting with 0 (02412345678)...\n";
    $invalidMomo2 = new MobileMoney(Network::AirtelTigo, "02412345678");
} catch (InvalidArgumentException $e) {
    echo "Caught Exception: " . $e->getMessage() . "\n";
}