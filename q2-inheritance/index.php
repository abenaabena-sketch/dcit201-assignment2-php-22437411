<?php
declare(strict_types=1);

// Name: Esther Donkor
// Student ID: 23437411
// Question 2: Inheritance – Campus Shop Products

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= $this->price * ($percent / 100);
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS "
            . number_format($this->price, 2);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}

// TEST PROGRAM

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create two food items
$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-20");
$milk = new FoodItem("Fresh Milk", 25.00, "FD-002", "2027-06-30");

// Create an electronic item
$laptop = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3200.00, "SP-001", 12, 256);

// Display product summaries
echo "Product Summaries:\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\nExpiry Checks:\n";
echo "Rice expired? " . ($rice->isExpired("2026-12-24") ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired("2026-12-24") ? "Yes" : "No") . "\n";

// Apply inherited discount to smartphone
echo "\nApplying 10% discount to smartphone:\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

// Demonstrate inheritance
echo "\nInheritance Checks:\n";
echo "SmartPhone is a Product? "
    . ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";
