<?php
declare(strict_types=1);

// ===== Интерфейс 1: форматирование =====
interface ReportFormatterInterface
{
    public function format(array $data): string;
}

// ===== Интерфейс 2: заголовок =====
interface ReportHeaderInterface
{
    // В интерфейсах можно объявлять КОНСТАНТЫ (они автоматически public)
    public const SEPARATOR = '================================';

    public function getHeader(): string;
}

// ===== HTML-форматировщик =====
class HtmlFormatter implements ReportFormatterInterface
{
    public function format(array $data): string
    {
        $items = '';
        foreach ($data as $item) {
            $items .= "<li>{$item}</li>";
        }
        return "<ul>{$items}</ul>";
    }
}

// ===== CSV-форматировщик =====
class CsvFormatter implements ReportFormatterInterface
{
    public function format(array $data): string
    {
        // implode склеивает массив через разделитель
        return implode('; ', $data);
    }
}

// ===== Отчёт о продажах — реализует ОБА интерфейса =====
class SalesReport implements ReportFormatterInterface, ReportHeaderInterface
{
    private array $sales;

    public function __construct(array $sales)
    {
        $this->sales = $sales;
    }

    public function getHeader(): string
    {
        return 'Отчёт о продажах за текущий период';
    }

    public function format(array $data): string
    {
        $lines = [];
        foreach ($data as $item) {
            $lines[] = "Продукт: {$item} — сумма: " . rand(100, 9999) . ' руб.';
        }
        return implode("\n", $lines);
    }

    public function getSales(): array
    {
        return $this->sales;
    }
}

// ===== Функция принимает ЛЮБОЙ форматировщик =====
function renderReport(ReportFormatterInterface $report): void
{
    echo $report->format(['Ноутбук', 'Мышь', 'Клавиатура']) . "\n";
}

// ===== Демонстрация =====
$salesReport = new SalesReport(['Ноутбук', 'Мышь', 'Клавиатура']);

echo ReportHeaderInterface::SEPARATOR . "\n";
// Тот же объект можно передать в функцию, ожидающую форматировщик
renderReport($salesReport);

// А заголовок получить через ДРУГОЙ интерфейс
echo "\nЗаголовок: " . $salesReport->getHeader() . "\n";
echo ReportHeaderInterface::SEPARATOR . "\n";

// Проверка: один объект — два интерфейса
echo "\nРеализует ReportFormatterInterface? " .
    ($salesReport instanceof ReportFormatterInterface ? 'да' : 'нет') . "\n";
echo "Реализует ReportHeaderInterface? " .
    ($salesReport instanceof ReportHeaderInterface ? 'да' : 'нет') . "\n";