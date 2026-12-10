<?php
declare(strict_types=1);

class Manager extends Employee
{
    public function calculateBonus(): float
    {
        $bonus = $this->salary * 0.2; // 20% от оклада
        // Если премия меньше минимальной — возвращаем минимальную
        return max($bonus, self::MIN_BONUS);
    }
}