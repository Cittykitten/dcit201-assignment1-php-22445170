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

### Output
```text
=== 1. Create StudentRecord ===
ID: 22445170, Name: Emmanuella Esinam Tegah

=== 2. Add Valid Scores ===
DCIT 201 (85.0): accepted (true)
DCIT 211 (76.5): accepted (true)
STAT 111 (48.0): accepted (true)

=== 3. Reject Invalid Scores & Course Codes ===
Score > 100 (DCIT 207, 105.0): rejected (false)
Duplicate course (DCIT 201, 90.0): rejected (false)
Bad format - no space (DCIT207, 80.0): rejected (false)
Bad format - lowercase (dcit 207, 80.0): rejected (false)

=== 4. Average & Grades ===
Course count: 3
Average: 69.83
Grade DCIT 201: A
Grade DCIT 211: B+
Grade STAT 111: E
Grade MISSING 999: N/A

=== 5. Encapsulation Checks (try/catch) ===
Empty name rejected: Name cannot be empty.
$scores blocked from outside: Cannot access private property StudentRecord::$scores
$studentId cannot be changed: Cannot modify readonly property StudentRecord::$studentId
```

## Question 2: Inheritance

### Why `SmartPhone` can use `$this->name` and not `$this->sku`
`$name` is `protected` on `Product`, so child classes like `ElectronicItem`, `SmartPhone`, and `FoodItem` can use it. `$sku` is `private` on `Product`, so only `Product` can touch it directly; subclasses have to call `getSku()`.

### Trying to override `final public function getSku()` in `FoodItem`

```text
Fatal error: Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php
```

### Output
```text
=== Summaries ===
Fresh Milk 1L (FD-002) - GHS 28.00 | Expires: 2026-12-01
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
USB-C Fast Charger (EL-010) - GHS 85.00 | Warranty: 12 months
Galaxy A56 (SP-101) - GHS 3400.00 | Warranty: 24 months | Storage: 256GB

=== Expiry Checks (today: 2026-12-25) ===
FD-002 expired? yes
FD-001 expired? no

=== Discount on SmartPhone (15%) ===
Galaxy A56 (SP-101) - GHS 2890.00 | Warranty: 24 months | Storage: 256GB

=== Inheritance Checks ===
SmartPhone instanceof Product: true
SmartPhone instanceof ElectronicItem: true
get_parent_class($phone): ElectronicItem
get_parent_class(ElectronicItem): Product
```

## Question 3: Polymorphism
`checkout()` stays the same because it only depends on the `PaymentMethod` contract (`getName()` and `getFee($amount)`). At runtime, PHP dispatches those calls to whichever concrete object was passed in, so `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` each return their own label and fee.

To support a gift voucher:
- **Add:** A `GiftVoucher` class implementing `PaymentMethod` with its own `getName()` and `getFee(float $amount)` logic.
- **Do not change:** `PaymentMethod`, `checkout()`, and the existing payment classes (`MobileMoney`, `CardPayment`, `CashPayment`, `BankTransfer`).

### Output
```text
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 4444 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid mobile money test:
Rejected: Phone number must be 10 digits starting with 0.
```

## Question 4: Abstraction
`export()` is `final` because it locks in the template workflow (header, rows, footer) so subclasses can't skip or reorder the steps. `formatHeader()` and `formatRow()` are `abstract` because each format needs its own layout rules, so subclasses have to implement them.

- **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that anything exportable must satisfy.
- **Abstract class (`ReportExporter`):** Holds shared state (`$title`, `$date`), default footer logic, and the `final` export pipeline.
- **Trait (`Timestampable`):** Reuses the `stamp()` helper across classes without forcing inheritance.

### Output
```text
=== CSV Export ===
"Student","ID","Score"
"Emmanuella Tegah","22445170","88"
"Ama Mensah","22445171","76"
"Kwame Boateng","22445172","92"
# Records: 3 | Generated on 2026-12-28

=== Markdown Export ===
# DCIT 201 Lab Scores

| Student | ID | Score |
| --- | --- | --- |
| Emmanuella Tegah | 22445170 | 88 |
| Ama Mensah | 22445171 | 76 |
| Kwame Boateng | 22445172 | 92 |

*Records: 3 | Generated on 2026-12-28*

Saved: output/lab-scores.csv
Saved: output/lab-scores.md

=== Instantiate ReportExporter Check ===
Blocked: Cannot instantiate abstract class ReportExporter
```