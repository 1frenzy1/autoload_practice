<?php
declare(strict_types=1);

abstract class Employee
{
    protected string $name;
    protected float $salary;

    // Статическое свойство — ОДНО на весь класс, общее для всех объектов
    private static int $employeeCount = 0;

    // Константа — неизменяемое значение
    public const MIN_BONUS = 500;

    public function __construct(string $name, float $salary)
    {
        $this->name = $name;
        $this->salary = $salary;
        self::$employeeCount++; // увеличиваем счётчик
    }

    // Абстрактный метод — наследники обязаны реализовать
    abstract public function calculateBonus(): float;

    public function getInfo(): string
    {
        $bonus = $this->calculateBonus();
        $total = $this->salary + $bonus;
        return sprintf(
            '%s: оклад %.2f, премия %.2f, итого %.2f',
            $this->name,
            $this->salary,
            $bonus,
            $total
        );
    }

    public function getTotalPay(): float
    {
        return $this->salary + $this->calculateBonus();
    }

    // Статический метод — вызывается у класса, а не у объекта
    public static function getEmployeeCount(): int
    {
        return self::$employeeCount;
    }
}