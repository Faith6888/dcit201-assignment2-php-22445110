<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 3 - Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}