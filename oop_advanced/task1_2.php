<?php
declare(strict_types=1);

// ===== Абстрактный класс =====
// abstract — нельзя создать объект напрямую через new Employee(...)
// Он задаёт общий шаблон для наследников
abstract class Employee
{
    protected string $name;
    protected float $baseSalary;

    public function __construct(string $name, float $baseSalary)
    {
        $this->name = $name;
        $this->baseSalary = $baseSalary;
    }

    // abstract метод — БЕЗ реализации. Наследники ОБЯЗАНЫ его реализовать
    abstract public function calculateSalary(): float;

    // Обычный метод — общая логика для всех наследников
    public function getName(): string
    {
        return $this->name;
    }
}

// ===== Менеджер: оклад + 20% премия =====
class Manager extends Employee
{
    public function calculateSalary(): float
    {
        return $this->baseSalary * 1.2; // +20%
    }
}

// ===== Разработчик: оклад + переработки =====
class Developer extends Employee
{
    private int $overtimeHours = 0;

    // setOvertimeHours — единственный способ изменить часы (инкапсуляция)
    public function setOvertimeHours(int $hours): void
    {
        if ($hours < 0) {
            throw new InvalidArgumentException('Часы не могут быть отрицательными');
        }
        $this->overtimeHours = $hours;
    }

    public function calculateSalary(): float
    {
        return $this->baseSalary + $this->overtimeHours * 500;
    }
}

// ===== Стажёр: 50% от оклада =====
class Intern extends Employee
{
    public function calculateSalary(): float
    {
        return $this->baseSalary * 0.5;
    }
}

// ===== Функция принимает массив ЛЮБЫХ Employee =====
// Благодаря абстрактному методу мы уверены, что у каждого есть calculateSalary()
function printPayroll(array $employees): void
{
    echo "=== Расчётная ведомость ===\n";
    echo str_pad('Имя', 20) . "Зарплата\n";
    echo str_repeat('-', 35) . "\n";

    $total = 0.0;
    foreach ($employees as $emp) {
        $salary = $emp->calculateSalary();
        echo str_pad($emp->getName(), 20) . number_format($salary, 0, ',', ' ') . " ₽\n";
        $total += $salary;
    }
    echo str_repeat('-', 35) . "\n";
    echo "Итого ФОТ: " . number_format($total, 0, ',', ' ') . " ₽\n";
}

// ===== Демонстрация =====
$staff = [
    new Manager('Иван Петров', 100000),
    new Developer('Ольга Сидорова', 80000),
    new Intern('Алексей Новиков', 40000),
];

$staff[1]->setOvertimeHours(20); // 20 часов переработки

printPayroll($staff);

// ===== Попытка создать Employee напрямую =====
// $emp = new Employee('Тест', 50000);
// → Fatal error: Cannot instantiate abstract class Employee
// Почему: абстрактный класс — это «незаконченный» шаблон.
// У него есть абстрактный метод calculateSalary() без реализации.
// PHP не знает, какую зарплату считать — поэтому запрещает создание.