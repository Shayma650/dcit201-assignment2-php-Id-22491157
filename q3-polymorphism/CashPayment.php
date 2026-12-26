<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

    class CashPayment implements PaymentMethod
    {
        public function getName(): string
        {
            return "Cash";
        }

        public function getFee(float $amount): float
        {
            return 0.0;
        }
    }

?>
