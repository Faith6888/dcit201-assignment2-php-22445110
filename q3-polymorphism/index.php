<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 3 - Polymorphism


require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return
        "Amount: GHS " . number_format($amount, 2) . PHP_EOL .
        "Method: " . $method->getName() . PHP_EOL .
        "Fee: GHS " . number_format($fee, 2) . PHP_EOL .
        "Total: GHS " . number_format($total, 2) . PHP_EOL;
}

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    echo "----------------------" . PHP_EOL;

    $totalFees += $payment->getFee(200.00);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid Payment: " . $e->getMessage() . PHP_EOL;
}