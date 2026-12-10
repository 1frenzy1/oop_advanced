<?php
declare(strict_types=1);

// ===== Интерфейс — это КОНТРАКТ =====
// Он говорит: «класс, который меня реализует, ОБЯЗАН иметь эти методы»
// В интерфейсе НЕТ реализации — только сигнатуры методов и константы
interface PaymentInterface
{
    public function pay(float $amount): bool;
    public function refund(float $amount): bool;
    public function getMethodName(): string;
}

// ===== Кредитная карта =====
class CreditCard implements PaymentInterface
{
    private float $limit;

    public function __construct(float $limit)
    {
        $this->limit = $limit;
    }

    public function pay(float $amount): bool
    {
        // Платёж успешен, если сумма в пределах лимита
        return $amount <= $this->limit;
    }

    public function refund(float $amount): bool
    {
        // Возврат всегда успешен (упрощённо)
        return true;
    }

    public function getMethodName(): string
    {
        return 'Кредитная карта';
    }
}

// ===== PayPal =====
class PayPal implements PaymentInterface
{
    private float $balance;

    public function __construct(float $balance)
    {
        $this->balance = $balance;
    }

    public function pay(float $amount): bool
    {
        if ($amount > $this->balance) {
            return false; // не хватает денег
        }
        $this->balance -= $amount; // списываем
        return true;
    }

    public function refund(float $amount): bool
    {
        $this->balance += $amount; // возвращаем на баланс
        return true;
    }

    public function getMethodName(): string
    {
        return 'PayPal';
    }
}

// ===== Наличные =====
class Cash implements PaymentInterface
{
    public function pay(float $amount): bool
    {
        return true; // всегда успешно
    }

    public function refund(float $amount): bool
    {
        return true;
    }

    public function getMethodName(): string
    {
        return 'Наличные';
    }
}

// ===== Функция принимает ЛЮБОЙ PaymentInterface =====
// Ей не важно, какой именно класс — лишь бы реализовывал интерфейс
function checkout(PaymentInterface $method, float $amount): void
{
    $name = $method->getMethodName();
    $result = $method->pay($amount);
    $status = $result ? '✅ Успешно' : '❌ Отказано';
    echo "$name: $status ($amount ₽)\n";
}

// ===== Демонстрация =====
$methods = [
    new CreditCard(5000),   // лимит 5000
    new PayPal(3000),       // баланс 3000
    new Cash(),
];

echo "=== Успешные платежи ===\n";
checkout($methods[0], 3000);  // карта: OK
checkout($methods[1], 2000);  // PayPal: OK
checkout($methods[2], 10000); // наличные: OK

echo "\n=== Неуспешные платежи ===\n";
checkout($methods[0], 10000); // карта: лимит превышен
checkout($methods[1], 5000);  // PayPal: не хватает денег