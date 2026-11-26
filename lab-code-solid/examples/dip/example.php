<?php

declare(strict_types=1);

require_once __DIR__ . '/../support.php';

interface PaymentGateway
{
    public function charge(int $amountCents): bool;
}

final class InMemoryPaymentGateway implements PaymentGateway
{
    private int $lastAmountCents = 0;

    public function charge(int $amountCents): bool
    {
        $this->lastAmountCents = $amountCents;

        return true;
    }

    public function lastAmountCents(): int
    {
        return $this->lastAmountCents;
    }
}

final class OrderService
{
    public function __construct(private PaymentGateway $paymentGateway)
    {
    }

    public function placeOrder(int $totalCents): string
    {
        if (!$this->paymentGateway->charge($totalCents)) {
            return 'Paiement refusé.';
        }

        return 'Commande confirmée après paiement.';
    }
}

$gateway = new InMemoryPaymentGateway();
$service = new OrderService($gateway);
$result = $service->placeOrder(4800);

echo $result . PHP_EOL;
echo 'Montant transmis : ' . $gateway->lastAmountCents() . ' centimes' . PHP_EOL;
expectSame('Commande confirmée après paiement.', $result, 'la confirmation de commande');
expectSame(4800, $gateway->lastAmountCents(), 'le montant transmis au paiement');
