# DCIT 201 Assignment - PHP OOP
- **Name**: Emmanuella Esinam Tegah
- **Student ID**: 22445170
- **Link to Repository:** https://github.com/Cittykitten/dcit201-assignment1-php-22445170.git

## How to Run Each Question

Run these commands from the root of the repository in your terminal (PHP 8.2+):

- **Question 1 (Encapsulation):** `php q1-encapsulation/index.php`
- **Question 2 (Inheritance):** `php q2-inheritance/index.php`
- **Question 3 (Polymorphism):** `php q3-polymorphism/index.php`
- **Question 4 (Abstraction):** `php q4-abstraction/index.php`


## Q1: Encapsulation (`private` vs `readonly`)

### `private` vs `readonly`
`private` is about who is allowed to touch a property: only code inside that class can read or change it. `readonly` is about whether it can be changed again once it's set. Even inside the class, you can't overwrite a `readonly` property after initialization. Having `readonly` doesn't hide something on its own either (`public readonly` can still be read from outside).

### Why `$studentId` is `public readonly` and `$scores` is `private`
A student ID doesn't really need to be secret to read, it just shouldn't be changed after the record is made, so `public readonly` fits. Scores are different because people shouldn't just dump whatever into the array directly; they need to go through `addScore()` so the course code format, score range, and duplicates get checked first.

## Question 2: Inheritance

### Why `SmartPhone` can use `$this->name` and not `$this->sku`
`$name` is `protected` on `Product`, so child classes like `ElectronicItem`, `SmartPhone`, and `FoodItem` can use it. `$sku` is `private` on `Product`, so only `Product` can touch it directly; subclasses have to call `getSku()`.

### Trying to override `final public function getSku()` in `FoodItem`

Fatal error: Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php

## Question 3: Polymorphism
`checkout()` stays the same because it only depends on the `PaymentMethod` contract (`getName()` and `getFee($amount)`). At runtime, PHP dispatches those calls to whichever concrete object was passed in, so `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` each return their own label and fee.

To support a gift voucher:
- **Add:** A `GiftVoucher` class implementing `PaymentMethod` with its own `getName()` and `getFee(float $amount)` logic.
- **Do not change:** `PaymentMethod`, `checkout()`, and the existing payment classes (`MobileMoney`, `CardPayment`, `CashPayment`, `BankTransfer`).

## Question 4: Abstraction
`export()` is `final` because it locks in the template workflow (header, rows, footer) so subclasses can't skip or reorder the steps. `formatHeader()` and `formatRow()` are `abstract` because each format needs its own layout rules, so subclasses have to implement them.

- **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that anything exportable must satisfy.
- **Abstract class (`ReportExporter`):** Holds shared state (`$title`, `$date`), default footer logic, and the `final` export pipeline.
- **Trait (`Timestampable`):** Reuses the `stamp()` helper across classes without forcing inheritance.