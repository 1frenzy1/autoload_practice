<?php
declare(strict_types=1);

class Circle extends Shape
{
    public function __construct(
        private float $radius
    ) {}

    public function getName(): string
    {
        return 'Круг';
    }

    public function area(): float
    {
        return pi() * $this->radius ** 2; // π * r²
    }

    public function perimeter(): float
    {
        return 2 * pi() * $this->radius; // 2πr
    }
}