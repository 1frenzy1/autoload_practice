<?php
declare(strict_types=1);
namespace App;

class Book extends Product
{
    public function getFinalPrice(): float
    {
        // Конечная цена = базовая + налог
        return $this->price * (1 + self::TAX);
    }
}