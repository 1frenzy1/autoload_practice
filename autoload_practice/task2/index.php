<?php
declare(strict_types=1);

// ===== PSR-4 автозагрузчик =====
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';           // префикс пространства имён
    $baseDir = __DIR__ . '/src/'; // базовая папка

    // Если класс не из нашего namespace — выходим
    if (!str_starts_with($class, $prefix)) return;

    // Отрезаем префикс: App\Models\Product → Models\Product
    $relative = substr($class, strlen($prefix));
    // Заменяем \ на / и добавляем .php: Models/Product.php
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Теперь используем use для импорта классов
use App\Models\Product;
use App\Services\PriceFormatter;

$product = new Product('Клавиатура', 3490);
echo $product->getTitle() . ': ' . PriceFormatter::format($product->getPrice()) . "\n";