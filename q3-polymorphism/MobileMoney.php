<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 3 - Polymorphism

    require_once 'PaymentMethod.php';
    require_once 'Network.php';

    class MobileMoney implements PaymentMethod
    {
        public function __construct(
            private Network $network,
            private string $phone
        ) {
            if (preg_match('/^0\d{9}$/', $phone) !== 1) {
                throw new InvalidArgumentException(
                    "Phone number must contain exactly 10 digits and start with 0."
                );
            }
        }

        public function getName(): string
        {
            return $this->network->value . " Mobile Money (" . $this->phone . ")";
        }

        public function getFee(float $amount): float
        {
            return round($amount * 0.01, 2);
        }
    }

?>