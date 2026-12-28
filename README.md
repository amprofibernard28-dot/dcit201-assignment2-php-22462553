# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Bernard Amprofi
**Student ID:** 22462553
**Repository:** https://github.com/YOUR-USERNAME/dcit201-assignment2-php-22462553

## How to run

Requires PHP 8.1 or later. From the top folder:

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Output

### Question 1: Encapsulation

```
Record: 22462553 - Bernard Amprofi
Average with no scores: 0
DCIT 201, 82: added
DCIT 203, 76.5: added
MATH 223, 64: added
UGRC 210, 105: rejected
UGRC 210, -1: rejected
DCIT 201 again: rejected
dcit201, 70: rejected
Courses: 3
Score for DCIT 203: 76.5
Average: 74.17
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for STAT 111: N/A
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2: Inheritance

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-30
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24-month warranty, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128GB storage
New price: GHS 1,800.00
Rejected: Discount must be from 0 to 100.
SmartPhone is a Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Question 3: Polymorphism

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone must be 10 digits starting with 0.
```

### Question 4: Abstraction

```
Student ID,Name,Score
22462553,Bernard Amprofi,18
10000001,Ama Mensah,17
10000002,"Owusu, Kofi",15
Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22462553 | Bernard Amprofi | 18 |
| 10000001 | Ama Mensah | 17 |
| 10000002 | Owusu, Kofi | 15 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```

## Answers

### Question 1
`private` controls **who** can access a property: only code inside the class. `readonly` controls **how often** it can be written: once, after which it never changes. A private property can still be changed by the class's own methods.

`$studentId` is public so other code can read it directly, and readonly so nobody can change it after the record is created. `$scores` is private because outside code must not add scores without the checks in `addScore()`. It cannot be readonly, because it has to change each time a score is added.

### Question 2
`$name` is `protected`, so `Product` and all its subclasses, including `SmartPhone`, can use `$this->name`. `$sku` is `private`, so only code written inside `Product` can use it. Subclasses get it through `getSku()`.

Overriding `getSku()` in `FoodItem` gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 25
```

`getSku()` is declared `final`, which forbids any subclass from replacing it. PHP stops before the program runs, so every product is guaranteed to report its SKU the same way.

### Question 3
`checkout()` accepts any object that implements `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the class of the object passed in. The calls look the same but behave differently.

To add a gift voucher, I would write a new class, such as `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, and create an object of it where needed. `checkout()`, the interface and the existing classes would not change.

### Question 4
`export()` is `final` so every exporter follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are `abstract` because the formatting differs, so each subclass must supply its own.

- The **interface** `Exportable` says what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
- The **trait** `Timestampable` is a reusable method that any class can include, without inheritance.

## AI use statement

I used Claude (an AI tool by Anthropic) to write the code, the test programs and the drafts of the answers in this README.
