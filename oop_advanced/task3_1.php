<?php
declare(strict_types=1);

// ===== Трейт — это «кирпичик» кода, который можно встроить в любой класс =====
// Трейты решают проблему одиночного наследования:
// можно «вмешать» одну и ту же логику в разные несвязанные классы
trait LoggerTrait
{
    protected array $logs = [];

    public function log(string $message): void
    {
        // date() — текущая дата и время
        $this->logs[] = '[' . date('Y-m-d H:i:s') . '] ' . $message;
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    public function clearLogs(): void
    {
        $this->logs = [];
    }
}

// ===== Сервис пользователей =====
class UserService
{
    // use — подключение трейта. Теперь у UserService есть методы log(), getLogs(), clearLogs()
    use LoggerTrait;

    public function register(string $username): void
    {
        // Логика регистрации + запись в лог
        $this->log("Зарегистрирован пользователь: $username");
    }
}

// ===== Сервис заказов =====
class OrderService
{
    use LoggerTrait; // тот же трейт — в другом классе

    public function createOrder(int $orderId, float $total): void
    {
        $this->log("Создан заказ #$orderId на сумму $total ₽");
    }
}

// ===== Демонстрация =====
$users = new UserService();
$orders = new OrderService();

$users->register('ivan');
$users->register('anna');
$orders->createOrder(101, 5000);
$orders->createOrder(102, 12000);

echo "=== Логи UserService ===\n";
foreach ($users->getLogs() as $log) {
    echo $log . "\n";
}

echo "\n=== Логи OrderService ===\n";
foreach ($orders->getLogs() as $log) {
    echo $log . "\n";
}

// Очищаем логи ОДНОГО сервиса — другой остаётся нетронутым
$users->clearLogs();

echo "\n=== После очистки UserService ===\n";
echo "UserService логов: " . count($users->getLogs()) . "\n";
echo "OrderService логов: " . count($orders->getLogs()) . "\n";

// Почему трейт удобнее наследования?
// 1. UserService и OrderService — НЕСВЯЗАННЫЕ классы.
//    У них нет общего родителя, и создавать искусственную иерархию — плохо.
// 2. PHP поддерживает ОДИНОЧНОЕ наследование (один родитель).
//    Если бы логика была в родителе, мы не могли бы наследовать от другого класса.
// 3. Трейт — это «горизонтальное» переиспользование кода, без иерархии.