<?php

declare(strict_types=1);

require_once __DIR__ . '/../support.php';

final class OrderLine
{
    public function __construct(
        public string $name,
        public int $unitPriceCents,
        public int $quantity
    ) {
    }
}

final class RestaurantOrder
{
    private array $lines = [];

    public function addLine(OrderLine $line): void
    {
        $this->lines[] = $line;
    }

    public function lines(): array
    {
        return $this->lines;
    }
}

final class OrderTotalCalculator
{
    public function calculate(RestaurantOrder $order): int
    {
        $total = 0;

        foreach ($order->lines() as $line) {
            $total += $line->unitPriceCents * $line->quantity;
        }

        return $total;
    }
}

final class ReceiptFormatter
{
    public function format(RestaurantOrder $order, int $totalCents): string
    {
        $names = [];

        foreach ($order->lines() as $line) {
            $names[] = $line->quantity . ' x ' . $line->name;
        }

        return implode(', ', $names) . PHP_EOL
            . 'Total : ' . number_format($totalCents / 100, 2, ',', ' ') . ' EUR';
    }
}

$order = new RestaurantOrder();
$order->addLine(new OrderLine('Tajine', 8500, 1));
$order->addLine(new OrderLine('Thé', 1500, 1));

$total = (new OrderTotalCalculator())->calculate($order);
$receipt = (new ReceiptFormatter())->format($order, $total);

echo $receipt . PHP_EOL;
expectSame(10000, $total, 'le calcul du total');
expectSame(
    '1 x Tajine, 1 x Thé' . PHP_EOL . 'Total : 100,00 EUR',
    $receipt,
    'le format du reçu'
);
