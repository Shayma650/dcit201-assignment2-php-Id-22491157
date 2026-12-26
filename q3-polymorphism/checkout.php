<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 3 - Polymorphism

    require_once 'PaymentMethod.php';

    function checkout(PaymentMethod $method, float $amount): string
    {
        if ($amount < 0) {
            throw new InvalidArgumentException(
                "Payment amount cannot be negative."
            );
        }

        $fee = $method->getFee($amount);
        $total = $amount + $fee;

        return sprintf(
            "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
            $amount,
            $method->getName(),
            $fee,
            $total
        );
    }

?>