# DCIT 201 Assignment 2: PHP

**Name:** Asiedu Herbert Kweku

**Student ID:** 22466148

**Repository:** https://github.com/Herbert-arch-tech/dcit201-assignment2-php-22466148

You need PHP 8.1 or newer. Start each set of commands from the top folder of the repository.

## Question 1: Encapsulation

### How to run

```
cd question1
php index.php
```

### Output

```
STUDENT ACADEMIC RECORD
Student ID: 10912345
Name: Ama Mensah

ADDING SCORES
Test                Course      Score   Result
Valid score         DCIT 201    85      Added
Valid score         MATH 223    72      Added
Valid score         STAT 111    58      Added
Score above 100     DCIT 203    105     Rejected
Duplicate course    DCIT 201    60      Rejected
Bad course code     dcit201     60      Rejected

GRADES
Course      Score       Grade
DCIT 201    85          A
MATH 223    72          B
STAT 111    58          D+
UGRC 110    Not added   N/A

SUMMARY
Number of courses: 3
Average score: 71.67

PROTECTION TESTS
Empty name: Name cannot be empty
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### Answers

**Difference between `private` and `readonly`:** `private` limits who can use a property: only code inside the class. `readonly` limits changes: the property is set once and cannot be changed again.

**Why `$studentId` is public readonly and `$scores` is private:** The ID must be readable from outside but must never change. The scores must change, but only through `addScore()`, which checks them.


## Question 2: Inheritance

### How to run

```
cd question2
php index.php
```

### Output

```
PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00, Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2,000.00, Warranty: 24 months, Storage: 128GB

EXPIRY CHECK (Today: 2026-12-27)
FD-001 is not expired
FD-002 is expired

AFTER 10% DISCOUNT ON PHONE
Galaxy A15 (PH-001) - GHS 1,800.00, Warranty: 24 months, Storage: 128GB

CLASS CHECK
SmartPhone is a Product
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answers

**Why `SmartPhone` can use `$this->name` but not `$this->sku`:** `$name` is `protected`, so child classes can use it. `$sku` is `private`, so only `Product` can use it. `SmartPhone` must call `getSku()`.

**Overriding `getSku()` in `FoodItem`** gives this error:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 15
```

A `final` method is inherited by child classes but cannot be replaced by them.


## Question 3: Polymorphism

### How to run

```
cd question3
php index.php
```

### Output

```
CHECKOUT

Payment method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment method: Card ending 1234
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

Total of all fees: GHS 10.50

INVALID NUMBER TEST
Error: Phone number must be 10 digits starting with 0
```

### Answers

**How `checkout()` gives different results:** It calls `getName()` and `getFee()`, and each payment class has its own version of them. PHP runs the version that belongs to the object passed in.

**Adding a gift voucher:** Add a `GiftVoucher` class that implements `PaymentMethod`, require its file and put an object in the `$methods` array. `checkout()`, the interface and the other classes do not change.


## Question 4: Abstraction

### How to run

```
cd question4
php index.php
```

### Output

```
CSV EXPORT

ID,Name,Score
10912345,Ama Mensah,85
10923456,Kofi Owusu,72
10934567,Esi Boateng,64

Total records: 3

Generated on 2026-12-27

MARKDOWN EXPORT

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10912345 | Ama Mensah | 85 |
| 10923456 | Kofi Owusu | 72 |
| 10934567 | Esi Boateng | 64 |

Total records: 3

Generated on 2026-12-27

SAVED FILES
output/lab_scores.csv
output/lab_scores.md

ABSTRACT CLASS TEST
Error: Cannot instantiate abstract class ReportExporter
```

### Answers

**Why `export()` is final but `formatHeader()` and `formatRow()` are abstract:** The steps are the same for every report, so no child class may change them. The formatting is different, so each child class must write its own.

**Roles:** The interface `Exportable` says what an exporter must do. The abstract class `ReportExporter` holds the shared code and steps. The trait `Timestampable` is a small reusable method that any class can use.

## How AI was used
Claude Ai was used to explain errors that occured when setting up my php development environment, it also taught me how to make my README more attractive. I used w3schools, geekforgeeks and stack overflow to understand the php syntax and fix some errors I encounted