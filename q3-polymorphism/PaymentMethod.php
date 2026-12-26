<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 3 - Polymorphism

    interface PaymentMethod
    {
        public function getName(): string;

        public function getFee(float $amount): float;
    }

?>
