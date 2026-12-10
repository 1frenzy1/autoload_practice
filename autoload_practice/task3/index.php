<?php
declare(strict_types=1);

// Автозагрузка (как в задаче 1)
spl_autoload_register(function (string $class): void {
    $path = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($path)) require $path;
});

// Массив разных фигур (полиморфизм)
$shapes = [
    new Circle(5),
    new Rectangle(4, 6),
    new Triangle(3, 4, 5),
];

foreach ($shapes as $shape) {
    echo $shape->describe() . "\n";
}

// Попытка создать абстрактный класс напрямую
// $shape = new Shape();
// → Fatal error: Cannot instantiate abstract class Shape
// Почему: у Shape есть абстрактные методы area(), perimeter(), getName() без реализации.
// Создать объект с «дырками» в логике нельзя — PHP запрещает.