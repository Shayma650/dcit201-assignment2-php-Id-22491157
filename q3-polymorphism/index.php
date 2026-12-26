<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 3 - Polymorphism

    require_once 'Network.php';
    require_once 'PaymentMethod.php';
    require_once 'MobileMoney.php';
    require_once 'CardPayment.php';
    require_once 'CashPayment.php';
    require_once 'BankTransfer.php';
    require_once 'checkout.php';


    echo "\n\n       CHECKOUT PAYMENT TEST\n";
    echo "========================================\n\n";

    // Create payment method objects
    $payments = [
        new MobileMoney(Network::MTN, "0241234567"),
        new CardPayment("1234567890123456"),
        new CashPayment(),
        new BankTransfer("Ghana Commercial Bank")
    ];

    $amount = 200.00;
    $totalFees = 0.0;

    echo "--- Processing Payments ---\n";

    foreach ($payments as $payment) {
        echo checkout($payment, $amount) . "\n";

        $totalFees += $payment->getFee($amount);
    }

    // Display combined fees
    echo "\n--- Total Payment Fees ---\n";

    echo "Combined Fees: GHS "
        . number_format($totalFees, 2) . "\n";

    // Test invalid mobile money number
    echo "\n--- Invalid Mobile Money Test ---\n";

    try {
        $invalidPayment = new MobileMoney(
            Network::MTN,
            "241234567"
        );

        echo checkout($invalidPayment, $amount) . "\n";
    } catch (InvalidArgumentException $e) {
        echo "Rejected: " . $e->getMessage() . "\n";
    }

    echo "\n========================================\n";
    echo "             TEST COMPLETED\n\n";

?>
