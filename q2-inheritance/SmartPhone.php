<?php
declare(strict_types=1);

// Name: Shaimawu Naagapugu Ibrahim
// Student ID: 22491157
// Question: 2 - Inheritance

    require_once 'ElectronicItem.php';

    class SmartPhone extends ElectronicItem
    {
        public function __construct(
            string $name,
            float $price,
            string $sku,
            int $warrantyMonths,
            private int $storageGB
        ) {
            parent::__construct(
                $name,
                $price,
                $sku,
                $warrantyMonths
            );

            if ($storageGB <= 0) {
                throw new InvalidArgumentException(
                    "Storage size must be greater than zero."
                );
            }
        }

        public function getSummary(): string
        {
            return parent::getSummary()
                . " | Storage: " . $this->storageGB . "GB";
        }
    }

?>