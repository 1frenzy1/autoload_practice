<?php
declare(strict_types=1);
namespace App\Services;

class PriceFormatter
{
    // Статический метод — вызывается без создания объекта
    public static function format(float $price): string
    {
        // number_format(1250.5, 2, '.', ' ') → «1 250.50»
        return number_format($price, 2, '.', ' ') . ' руб.';
    }
}