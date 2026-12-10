<?php
declare(strict_types=1);

// ===== Родительский класс =====
class Vehicle
{
    // protected — доступно в классе и наследниках, но не снаружи
    protected string $brand;
    protected int $maxSpeed;

    public function __construct(string $brand, int $maxSpeed)
    {
        $this->brand = $brand;
        $this->maxSpeed = $maxSpeed;
    }

    // Метод, который наследники будут переопределять
    public function getInfo(): string
    {
        return "Марка: {$this->brand}, макс. скорость: {$this->maxSpeed} км/ч";
    }
}

// ===== Дочерний класс: автомобиль =====
class Car extends Vehicle
{
    private string $fuelType;

    public function __construct(string $brand, int $maxSpeed, string $fuelType)
    {
        // Вызываем конструктор родителя, чтобы он инициализировал $brand и $maxSpeed
        parent::__construct($brand, $maxSpeed);
        $this->fuelType = $fuelType;
    }

    // Переопределение: добавляем тип топлива к строке родителя
    public function getInfo(): string
    {
        // parent::getInfo() — вызываем метод родителя, чтобы не дублировать код
        return parent::getInfo() . ", топливо: {$this->fuelType}";
    }
}

// ===== Дочерний класс: самолёт =====
class Airplane extends Vehicle
{
    private int $wingspan; // размах крыльев в метрах

    public function __construct(string $brand, int $maxSpeed, int $wingspan)
    {
        parent::__construct($brand, $maxSpeed);
        $this->wingspan = $wingspan;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . ", размах крыльев: {$this->wingspan} м";
    }
}

// ===== Демонстрация =====
$vehicles = [
    new Car('Toyota', 200, 'бензин'),
    new Airplane('Boeing', 900, 60),
];

foreach ($vehicles as $v) {
    echo $v->getInfo() . "\n";
    // instanceof проверяет, является ли объект экземпляром класса (или его наследником)
    echo "Является Vehicle? " . ($v instanceof Vehicle ? 'да' : 'нет') . "\n\n";
}