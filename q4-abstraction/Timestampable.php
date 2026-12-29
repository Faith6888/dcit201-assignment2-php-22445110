<?php
declare(strict_types=1);

// Faith Haruna
// 22445110
// Question 4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}