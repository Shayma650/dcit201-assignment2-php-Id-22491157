<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 3 - Polymorphism

    require_once 'PaymentMethod.php';

    class CardPayment implements PaymentMethod
    {
        public function __construct(
            private string $cardNumber
        ) {
            if (preg_match('/^\d{12,19}$/', $cardNumber) !== 1) {
                throw new InvalidArgumentException(
                    "Card number must contain between 12 and 19 digits."
                );
            }
        }

        public function getName(): string
        {
            return "Card ending in " . substr($this->cardNumber, -4);
        }

        public function getFee(float $amount): float
        {
            return round($amount * 0.025, 2);
        }
    }

?>