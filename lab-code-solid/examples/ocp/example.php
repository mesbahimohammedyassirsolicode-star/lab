<?php

declare(strict_types=1);

require_once __DIR__ . '/../support.php';

interface DiscountPolicy
{
    public function discountCents(int $subtotalCents): int;
}

final class PercentageDiscount implements DiscountPolicy
{
    public function __construct(private int $percentage)
    {
    }

    public function discountCents(int $subtotalCents): int
    {
        return (int) round($subtotalCents * $this->percentage / 100);
    }
}

final class FixedDiscount implements DiscountPolicy
{
    public function __construct(private int $amountCents)
    {
    }

    public function discountCents(int $subtotalCents): int
    {
        return min($this->amountCents, $subtotalCents);
    }
}

final class DiscountCalculator
{
    public function totalAfterDiscount(int $subtotalCents, DiscountPolicy $policy): int
    {
        return $subtotalCents - $policy->discountCents($subtotalCents);
    }
}

$calculator = new DiscountCalculator();
$percentageTotal = $calculator->totalAfterDiscount(10000, new PercentageDiscount(10));
$fixedTotal = $calculator->totalAfterDiscount(10000, new FixedDiscount(500));

echo 'Total avec 10 % de remise : ' . $percentageTotal . ' centimes' . PHP_EOL;
echo 'Total avec 5 EUR de remise : ' . $fixedTotal . ' centimes' . PHP_EOL;
expectSame(9000, $percentageTotal, 'la remise en pourcentage');
expectSame(9500, $fixedTotal, 'la remise fixe');
