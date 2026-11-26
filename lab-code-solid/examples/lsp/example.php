<?php

declare(strict_types=1);

require_once __DIR__ . '/../support.php';

interface PaymentMethod
{
    public function pay(int $amountCents): string;
}

final class CashPayment implements PaymentMethod
{
    public function pay(int $amountCents): string
    {
        return 'Espèces : paiement accepté pour ' . $amountCents . ' centimes';
    }
}

final class CardPayment implements PaymentMethod
{
    public function pay(int $amountCents): string
    {
        return 'Carte : paiement accepté pour ' . $amountCents . ' centimes';
    }
}

function checkout(PaymentMethod $method, int $amountCents): string
{
    return $method->pay($amountCents);
}

$cashResult = checkout(new CashPayment(), 2500);
$cardResult = checkout(new CardPayment(), 2500);

echo $cashResult . PHP_EOL;
echo $cardResult . PHP_EOL;
expectSame('Espèces : paiement accepté pour 2500 centimes', $cashResult, 'le paiement en espèces');
expectSame('Carte : paiement accepté pour 2500 centimes', $cardResult, 'le paiement par carte');
