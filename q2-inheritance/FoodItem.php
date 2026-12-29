<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 2 - Inheritance

require_once 'Product.php';

class FoodItem extends Product
{
    protected string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }


}