<?php
declare(strict_types=1);

// ===== Простая автозагрузка =====
// Функция регистрируется один раз, и PHP вызывает её каждый раз,
// когда встречает НЕИЗВЕСТНЫЙ класс
spl_autoload_register(function (string $class): void {
    // __DIR__ — папка текущего скрипта (task1/)
    $path = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

// Никаких require User.php, Product.php, Order.php — PHP сам их подтянет!
$user = new User('Иван Петров', 'ivan@mail.ru');
$p1 = new Product('Ноутбук', 54990);
$p2 = new Product('Мышь', 1250);

$order = new Order($user, [$p1, $p2]);

echo "Покупатель: " . $order->getUser()->getInfo() . "\n";
echo "Сумма заказа: " . $order->getTotal() . " руб.\n";