<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $path = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($path)) require $path;
});

$staff = [
    new Manager('Иван Петров', 100000),
    new Developer('Ольга Сидорова', 80000, 5),
    new Manager('Алексей Новиков', 120000),
    new Developer('Мария Кузнецова', 90000, 3),
    new Manager('Сергей Иванов', 150000),
];

$totalPay = 0.0;
foreach ($staff as $emp) {
    echo $emp->getInfo() . "\n";
    $totalPay += $emp->getTotalPay();
}

echo "\nОбщая сумма выплат: " . number_format($totalPay, 0, ',', ' ') . " руб.\n";
echo "Всего сотрудников: " . Employee::getEmployeeCount() . "\n";