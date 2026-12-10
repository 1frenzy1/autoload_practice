<?php
declare(strict_types=1);

// abstract — нельзя создать объект напрямую через new Shape()
// Это «незаконченный» шаблон для наследников
abstract class Shape
{
    // abstract — БЕЗ реализации. Наследники ОБЯЗАНЫ реализовать
    abstract public function area(): float;
    abstract public function perimeter(): float;

    // Абстрактный метод для получения имени фигуры
    abstract public function getName(): string;

    // Обычный метод — общая логика для всех фигур
    public function describe(): string
    {
        // sprintf — форматирование строки (%.2f = дробное с 2 знаками)
        return sprintf(
            '%s: площадь = %.2f, периметр = %.2f',
            $this->getName(),
            $this->area(),
            $this->perimeter()
        );
    }
}