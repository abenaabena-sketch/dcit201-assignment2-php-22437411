<?php
declare(strict_types=1);

// Name: Esther Donkor
// Student ID: 23437411
// Question 3: Polymorphism - Checkout Payment Methods

enum Network: string
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain 10 digits starting with 0."
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return "Bank Transfer - " . $this->bankName;
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Method: " . $method->getName()
        . " | Amount: GHS " . number_format($amount, 2)
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}

// TEST PROGRAM

echo "===== CHECKOUT PAYMENT METHODS =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;
$amount = 200.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Fees: GHS "
    . number_format($totalFees, 2) . "\n";

// Test invalid phone number
echo "\nTesting Invalid Mobile Money Number:\n";

try {
    $invalid = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}
