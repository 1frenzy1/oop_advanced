<?php
declare(strict_types=1);

// ===== Трейт 1: JSON-экспорт =====
trait JsonExportTrait
{
    public function export(): string
    {
        // get_object_vars($this) — все публичные свойства объекта как массив
        return json_encode(get_object_vars($this), JSON_UNESCAPED_UNICODE);
    }

    public function getFormat(): string
    {
        return 'JSON';
    }
}

// ===== Трейт 2: XML-экспорт =====
trait XmlExportTrait
{
    public function export(): string
    {
        $xml = '<product>';
        foreach (get_object_vars($this) as $key => $value) {
            $xml .= "<$key>$value</$key>";
        }
        return $xml . '</product>';
    }

    public function getFormat(): string
    {
        return 'XML';
    }
}

// ===== Трейт 3: расчёт цены с налогом =====
trait PriceTrait
{
    public function getPriceWithTax(float $tax): float
    {
        // $this->price — трейт ожидает, что в классе будет свойство price
        return $this->price * (1 + $tax / 100);
    }
}

// ===== Класс Product =====
class Product
{
    // Подключаем ТРИ трейта сразу
    use JsonExportTrait, XmlExportTrait, PriceTrait {
        // ===== РАЗРЕШЕНИЕ КОНФЛИКТОВ =====

        // export() есть и в JsonExportTrait, и в XmlExportTrait — PHP не знает, какой брать.
        // insteadof — указываем, какой трейт использовать по умолчанию
        JsonExportTrait::export insteadof XmlExportTrait;

        // Но XML-версию тоже хотим использовать — даём ей псевдоним через as
        XmlExportTrait::export as exportToXml;

        // Аналогично для getFormat()
        JsonExportTrait::getFormat insteadof XmlExportTrait;
        XmlExportTrait::getFormat as getXmlFormat;
    }

    public function __construct(
        public string $name,
        public float $price
    ) {}

    // ===== Приоритет методов =====
    // Если в классе есть метод с таким же именем, как у трейта —
    // метод КЛАССА всегда побеждает (даже если трейт подключен)
    public function getFormat(): string
    {
        return 'Product format';
    }
}

// ===== Демонстрация =====
$product = new Product('Ноутбук', 50000);

echo "=== JSON (основной export) ===\n";
echo $product->export() . "\n";

echo "\n=== XML (через псевдоним) ===\n";
echo $product->exportToXml() . "\n";

echo "\n=== Форматы ===\n";
echo "getFormat(): " . $product->getFormat() . "\n";           // Product format
echo "getXmlFormat(): " . $product->getXmlFormat() . "\n";     // XML

echo "\n=== Цена с налогом 20% ===\n";
echo $product->getPriceWithTax(20) . " ₽\n"; // 60000

// ===== Почему getFormat() вернул «Product format», а не «JSON»? =====
// Приоритет методов в PHP (от высшего к низшему):
// 1. Методы ТЕКУЩЕГО класса (Product::getFormat) — ПОБЕДИТЕЛЬ
// 2. Методы ТРЕЙТА
// 3. Методы РОДИТЕЛЯ (наследование)
// Метод класса всегда переопределяет трейт.