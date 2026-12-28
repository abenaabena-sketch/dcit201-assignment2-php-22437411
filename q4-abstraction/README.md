
# DCIT 201 – Programming I
## Assignment 2: Object-Oriented Programming in PHP

**Name:** Esther Donkor  
**Student ID:** 23437411  
**Academic Year:** 2026/2027  
**Repository:** dcit201-assignment2-php-23437411  
**GitHub URL:** Replace with your actual repository URL

---

## 1. Project Overview

This assignment demonstrates four Object-Oriented Programming principles using PHP:

- Question 1: Encapsulation – Student Academic Record
- Question 2: Inheritance – Campus Shop Products
- Question 3: Polymorphism – Checkout Payment Methods
- Question 4: Abstraction – Report Exporters

Each question has its own folder and test program.

## 2. Requirements

- PHP 8.1 or later.
- Command-line terminal.
- Cursor or another code editor.

## 3. How to Run the Programs

Open a terminal in the main project folder.

### Question 1

```bash
cd q1-encapsulation
php index.php
cd ..
```

### Question 2

```bash
cd q2-inheritance
php index.php
cd ..
```

### Question 3

```bash
cd q3-polymorphism
php index.php
cd ..
```

### Question 4

```bash
cd q4-abstraction
php index.php
cd ..
```

Question 4 saves CSV and Markdown reports inside its `output` folder.

---

## 4. Question 1 – Encapsulation

### Explanation

Encapsulation protects the internal data of an object by restricting direct access and providing controlled methods.

The `StudentRecord` class uses:

- A public readonly student ID.
- A private student name.
- A private array of scores.
- Validation methods for names, scores and course codes.
- Methods for calculating averages and grades.

### Why is `studentId` public readonly while `scores` is private?

The student ID needs to be accessible for identification but must not change after initialization. The scores are private because they must only be added through the `addScore()` method, which validates them.

### Difference between `private` and `readonly`

- `private` restricts direct access to the property.
- `readonly` prevents a property from being reassigned after initialization.

### Program Output

Paste your actual Q1 terminal output here after running `php index.php`.

---

## 5. Question 2 – Inheritance

### Explanation

Inheritance allows a child class to reuse and extend the functionality of a parent class.

The class hierarchy is:

```text
Product
├── FoodItem
└── ElectronicItem
    └── SmartPhone
```

- `Product` contains common product information.
- `FoodItem` adds expiry dates.
- `ElectronicItem` adds warranty information.
- `SmartPhone` adds storage capacity.
- `applyDiscount()` is inherited from `Product`.

### Why can SmartPhone access `$this->name` but not `$this->sku` directly?

The `$name` property is protected, allowing child classes to access it. The `$sku` property is private, so it can only be accessed directly inside the `Product` class. Child classes can retrieve it through `getSku()`.

### What happens if FoodItem overrides getSku()?

The `getSku()` method is declared final in `Product`. PHP prevents child classes from overriding it.

Expected error:

```text
Cannot override final method Product::getSku()
```

This protects the original implementation from modification. The exact compiler error should be copied from your own test.

### Program Output

Paste your actual Q2 terminal output here after running `php index.php`.

---

## 6. Question 3 – Polymorphism

### Explanation

Polymorphism allows different objects to be used through a common interface while producing different behaviour.

The `PaymentMethod` interface is implemented by:

- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

The same `checkout()` function accepts all four payment methods without checking their individual class types.

### How does checkout produce different results without changing its code?

Each payment class provides its own implementation of `getFee()` and `getName()`. When checkout calls these methods, PHP executes the implementation belonging to the actual payment object.

### How would you add a new payment method such as Gift Voucher?

Create a new `GiftVoucher` class implementing `PaymentMethod`. Implement `getName()` and `getFee()`. The existing checkout function does not need to be modified.

### Program Output

```text
===== CHECKOUT PAYMENT METHODS =====

Method: MTN Mobile Money | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer - GCB Bank | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

Testing Invalid Mobile Money Number:
Error caught: Phone number must contain 10 digits starting with 0.
```

---

## 7. Question 4 – Abstraction

### Explanation

Abstraction separates the essential behaviour of a system from its implementation details.

This question contains:

- `Exportable` interface.
- `Timestampable` trait.
- `ReportExporter` abstract class.
- `CsvExporter` concrete class.
- `MarkdownExporter` concrete class.
- `saveReport()` function.

### Why is export() declared final?

The `export()` method is final to ensure that all exporters follow the same sequence of creating a header, formatting rows and adding a footer.

### Why are formatHeader() and formatRow() abstract?

CSV and Markdown use different formatting styles. Abstract methods force each concrete exporter to provide its own implementation.

### Difference between an interface, abstract class and trait

| Feature | Purpose |
|---|---|
| Interface | Defines a contract that implementing classes must follow. |
| Abstract class | Provides shared structure and implementation while requiring specific methods. |
| Trait | Provides reusable methods that can be included in classes. |

### Generated Files

- `output/students.csv`
- `output/students.md`

### Program Output

Paste your actual Q4 terminal output here after successfully running `php index.php` without file-saving warnings.

---

## 8. AI Usage Declaration

I used ChatGPT to help explain PHP Object-Oriented Programming concepts, generate example code, troubleshoot terminal and PHP errors, and guide me through testing and preparing this assignment.

I ran the programs locally using PHP and reviewed the outputs. I understand that I am responsible for explaining the code and its behaviour during the lab demonstration.

---

## 9. Conclusion

This assignment demonstrates encapsulation, inheritance, polymorphism and abstraction using PHP. It also demonstrates property visibility, interfaces, abstract classes, traits, enums, validation and file handling.
