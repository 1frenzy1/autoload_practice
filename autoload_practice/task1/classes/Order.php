<?php
declare(strict_types=1);

class Order
{
    private array $products;

    public function __construct(
        private User $user,
        array $products
    ) {
        $this->products = $products;
    }

    public function getTotal(): float
    {
        $sum = 0.0;
        foreach ($this->products as $p) {
            $sum += $p->getPrice();
        }
        return $sum;
    }

    public function getUser(): User
    {
        return $this->user;
    }
}