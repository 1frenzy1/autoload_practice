<?php
declare(strict_types=1);
namespace App;

abstract class Product
{
    public const TAX = 0.2; // 20% налог

    // Статическое свойство — счётчик созданных товаров
    private static int $count = 0;

    public function __construct(
        public readonly string $title,
        protected float $price
    ) {
        self::$count++;
    }

    // Абстрактный метод — наследники обязаны реализовать
    abstract public function getFinalPrice(): float;

    public function getInfo(): string
    {
        return sprintf(
            '%s: базовая цена %.2f, конечная цена %.2f',
            $this->title,
            $this->price,
            $this->getFinalPrice()
        );
    }

    public function getBasePrice(): float
    {
        return $this->price;
    }

    public static function getCount(): int
    {
        return self::$count;
    }
}