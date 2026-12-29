<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 2 - Inheritance

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    protected int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}
