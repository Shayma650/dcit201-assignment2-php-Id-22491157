<?php
declare(strict_types=1);

    // Name: Shaimawu Naagapugu Ibrahim
    // Student ID: 22491157
    // Question: 2 - Inheritance

    require_once 'Product.php';

    class FoodItem extends Product {

        public function __construct(
            string $name,
            float $price,
            string $sku,
            private string $expiryDate
        ) {
            parent::__construct($name, $price, $sku);

            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $expiryDate
            );

            if (
                $date === false ||
                $date->format('Y-m-d') !== $expiryDate
            ) {
                throw new InvalidArgumentException(
                    "Expiry date must be in Y-m-d format."
                );
            }
        }

        // Check Expired
        public function isExpired(string $today): bool
        {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $today);

            if (
                $date === false ||
                $date->format('Y-m-d') !== $today
            ) {
                throw new InvalidArgumentException(
                    "Today's date must be in Y-m-d format."
                );
            }

            return $this->expiryDate < $today;
        }

        public function getSummary(): string
        {
            return parent::getSummary()
                . " | Expiry Date: " . $this->expiryDate;
        }
    }



?>