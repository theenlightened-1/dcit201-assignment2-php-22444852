# DCIT 201 - Assignment 2

**Name:** Josiah Nana Kwaku Nhyira Antwi  
**Student ID:** 22444852  
**Repository:** https://github.com/theenlightened-1/dcit201-assignment2-php-22444852

---

## Question 1: Encapsulation

### How to Run
```console
cd q1-encapsulation
php index.php
```

### Output
```console
--- 1. CREATING A VALID STUDENT RECORD ---
Student ID: 10987654
Student Name: Kwame Mensah

--- 2. ADDING VALID SCORES ---
bool(true)
bool(true)
bool(true)

--- 3. REJECTING INVALID SCORES ---
Score above 100: bool(false)
Duplicate course: bool(false)
Badly formatted course code: bool(false)

--- 4. AVERAGE AND GRADES ---
Course Count: 3
Average Score: 74.17
DCIT 201 Grade: A
DCIT 203 Grade: B+
MATH 223 Grade: C
Unregistered Course Grade: N/A

--- 5 TESTING EXCEPTIONS & ACCESS RESTRICTIONS ---
Empty name error: Name cannot be empty
Private property error: Cannot access private property StudentRecord::$scores
Readonly property error: Cannot modify readonly property StudentRecord::$studentId
```

### Answers
* **Difference between `private` and `readonly`:** A `private` property can only be read or modified from inside the class that declares it, completely hiding it from external code and subclasses. A `readonly` property (such as `public readonly string $studentId`) can be read publicly from outside the class, but once initialized in the constructor it can never be reassigned or modified anywhere.
* **Why `$studentId` is `public` and `readonly` while `$scores` is `private`:** A student's ID is a permanent identifier that external code needs to inspect (for example, when printing records or transcripts), so making it `public readonly` allows safe read access while preventing tampering. By contrast, `$scores` holds mutable academic data that must satisfy strict rules (valid `ABCD 123` course code format, `0`–`100` score range, and no duplicate courses), so keeping it `private` forces all updates through `addScore()`.

---

## Question 2: Inheritance

### How to Run
```console
cd q2-inheritance
php index.php
```

### Output
```console
--- PRODUCT SUMMARIES ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-01-15
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2027-06-30
HP Laptop 15 (EL-001) - GHS 6500.00 | Warranty: 24 months
Samsung Galaxy S24 (SP-001) - GHS 8000.00 | Warranty: 12 months | Storage: 256GB

--- EXPIRY CHECKS ---
Jasmine Rice expired: bool(true)
Fresh Milk expired: bool(false)

--- AFTER 10% DISCOUNT ON SMARTPHONE ---
Samsung Galaxy S24 (SP-001) - GHS 7200.00 | Warranty: 12 months | Storage: 256GB

--- INHERITANCE CHECKS ---
SmartPhone instanceof ElectronicItem: bool(true)
SmartPhone instanceof Product: bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Class Hierarchy Diagram
```text
          Product
         /       \
ElectronicItem   FoodItem
      |
  SmartPhone
```

### Error When Overriding `getSku()` in `FoodItem`
```console
Fatal error: Cannot override final method Product::getSku() in /path/to/q2-inheritance/FoodItem.php on line 18
```

### Answers
* **Why `SmartPhone` can use `$this->name` but not `$this->sku`:** In `Product`, `$name` is declared `protected`, which makes it accessible within `Product` and all of its subclasses (`ElectronicItem` and `SmartPhone`). However, `$sku` is declared `private` in `Product`, meaning only `Product` itself can access `$sku` directly; `SmartPhone` must call the inherited `getSku()` method instead.
* **Why overriding `getSku()` in `FoodItem` fails:** `getSku()` is declared `final` in `Product`, which explicitly forbids any subclass from overriding it so that a product's stock code behavior remains consistent across the hierarchy.

---

## Question 3: Polymorphism

### How to Run
```console
cd q3-polymorphism
php index.php
```

### Output
```console
--- CHECKOUT PAYMENTS (GHS 200.00 EACH) ---
Method: MTN Mobile Money | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card (*4321) | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees Collected: GHS 10.50

--- INVALID MOBILE MONEY NUMBER ---
Caught expected error: Phone number must be 10 digits starting with 0
```

### Answers
* **How `checkout()` gives a different result for each object without changing its code:** `checkout(PaymentMethod $method, float $amount)` programs against the `PaymentMethod` interface rather than concrete classes. Through subtype polymorphism and dynamic dispatch, PHP resolves `$method->getName()` and `$method->getFee($amount)` at runtime to the specific implementation on whichever object (`MobileMoney`, `CardPayment`, `CashPayment`, or `BankTransfer`) was passed in.
* **Supporting a new payment type (e.g., a gift voucher):** You would only need to add a new class such as `GiftVoucher implements PaymentMethod` implementing `getName(): string` and `getFee(float $amount): float`. You would **not** need to modify `PaymentMethod`, `checkout()`, or any of the existing payment classes.

---

## Question 4: Abstraction

### How to Run
```console
cd q4-abstraction
php index.php
```

### Output
```console
--- CSV EXPORT ---
Student ID,Name,Score
10987654,Kwame Mensah,84.5
10987655,Ama Osei,76
10987656,Kofi Boateng,91
Total records: 3 | Generated on 2026-12-29

--- MARKDOWN EXPORT ---
# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10987654 | Kwame Mensah | 84.5 |
| 10987655 | Ama Osei | 76 |
| 10987656 | Kofi Boateng | 91 |

*Total records: 3 | Generated on 2026-12-29*

Saved CSV to: output/lab_scores.csv
Saved Markdown to: output/lab_scores.md

--- INSTANTIATING ABSTRACT CLASS ---
Caught expected error: Cannot instantiate abstract class ReportExporter
```

### Answers
* **Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:** This implements the Template Method pattern. `export()` is marked `final` in `ReportExporter` so subclasses cannot alter the fixed export sequence (empty check, header, rows, footer). Meanwhile, `formatHeader()` and `formatRow()` are `abstract` because header and row syntax vary by output format, forcing concrete subclasses (`CsvExporter` and `MarkdownExporter`) to supply those details.
* **Comparison of the interface, abstract class, and trait:**
  * **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that any exportable object must fulfill, allowing `saveReport()` to work with any exporter without knowing its inheritance tree.
  * **Abstract class (`ReportExporter`):** Serves as a partial base implementation that holds shared state (`$title`, `$date`), implements the `final` `export()` workflow and default `formatFooter()`, and leaves format-specific steps abstract.
  * **Trait (`Timestampable`):** Provides reusable horizontal behavior (`stamp(string $date)`) that can be mixed into `ReportExporter` (or any unrelated class) without consuming single inheritance.

---

## AI Tool Statement
AI tools were used to explain PHP OOP concepts, verify error messages, and help format this `README.md`. All PHP code was written and tested by me.