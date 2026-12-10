<?php
declare(strict_types=1);
namespace App;

class Electronics extends Product
{
    public function __construct(
        string $title,
        float $price,
        private float $warrantyPercent
    ) {
        parent::__construct($title, $price);
    }

    public function getFinalPrice(): float
    {
        // Конечная цена = базовая + налог + наценка за гарантию
        $tax = $this->price * self::TAX;
        $warranty = $this->price * ($this->warrantyPercent / 100);
        return $this->price + $tax + $warranty;
    }
}