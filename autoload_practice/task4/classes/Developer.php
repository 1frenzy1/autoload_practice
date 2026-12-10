<?php
declare(strict_types=1);

class Developer extends Employee
{
    public function __construct(
        string $name,
        float $salary,
        private int $experienceYears
    ) {
        parent::__construct($name, $salary); // вызов конструктора родителя
    }

    public function calculateBonus(): float
    {
        // 15% от оклада + 1000 за каждый год стажа
        $bonus = $this->salary * 0.15 + $this->experienceYears * 1000;
        return max($bonus, self::MIN_BONUS);
    }
}