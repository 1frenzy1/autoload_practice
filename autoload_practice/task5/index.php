<?php
declare(strict_types=1);

// PSR-4 автозагрузчик для namespace App
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';

    if (!str_starts_with($class, $prefix)) return;

    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) require $file;
});

use App\Book;
use App\Electronics;

$catalog = [
    new Book('Война и мир', 1500),
    new Book('Мастер и Маргарита', 800),
    new Electronics('Ноутбук', 54990, 10),  // гарантия 10%
    new Electronics('Смартфон', 39990, 5),   // гарантия 5%
    new Book('Евгений Онегин', 600),
    new Electronics('Планшет', 25000, 8),    // гарантия 8%
];

$totalFinal = 0.0;
foreach ($catalog as $product) {
    echo $product->getInfo() . "\n";
    $totalFinal += $product->getFinalPrice();
}

echo "\nСумма конечных цен: " . number_format($totalFinal, 0, ',', ' ') . " руб.\n";
echo "Всего создано товаров: " . \App\Product::getCount() . "\n";