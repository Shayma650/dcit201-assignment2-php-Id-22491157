# UNIVERSITY OF GHANA
## DEPARTMENT OF COMPUTER SCIENCE

# DCIT 201: PROGRAMMING I
## Assignment 2: Object-Oriented Programming Principles in PHP

**Academic Year:** 2026/2027  
**Semester:** First Semester

---

## Student Information

| Field | Details |
|---|---|
| Full Name | Shaimawu Naagapugu Ibrahim |
| Student ID | 22491157 |
| Course Code | DCIT 201 |
| Course Title | Programming I |
| Assignment | Assignment 2 |
| Programming Language | PHP |
| Repository Name | `dcit201-assignment2-php-22491157` |

**Public GitHub Repository:**  
```bash
    https://github.com/Shayma650/dcit201-assignment2-php-Id-22491157.git
```

---

# 1. Project Overview

This project implements the four fundamental principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each principle is implemented independently in its own directory, with separate PHP classes and a test program (`index.php`) demonstrating the required functionality.

The implementation follows the assignment requirements, including strict typing, constructor property promotion, access modifiers, interfaces, traits, abstract classes, method overriding, validation and exception handling.

Each question includes tests for both successful operations and expected failures.

## 2. Requirements and Environment

The project requires:

- PHP 8.1 or later.
- A terminal or command-line interface.
- Git for version control.
- A GitHub account for repository hosting.

Check your PHP installation:

```bash
php --version
```

Check your Git installation:

```bash
git --version
```

No external PHP libraries or frameworks are required.

## 3. Project Structure

```text
dcit201-assignment2-php-22491157/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   ├── checkout.php
│   └── index.php
│
├── q4-abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── saveReport.php
│   ├── index.php
│   └── output/
│       ├── student-report.csv
│       └── student-report.md
│
└── README.md
```

---

# QUESTION 1: ENCAPSULATION
## Student Academic Record

### 1.1 Implementation Overview

The first question implements a `StudentRecord` class that manages student academic information while protecting the integrity of the stored data.

The class uses encapsulation to restrict direct access to student scores and provides controlled methods for adding, retrieving and calculating academic results.

The implementation includes:

- A public readonly student ID.
- A private student name.
- A private scores array.
- Name validation and trimming.
- Course code validation.
- Score range validation.
- Duplicate course prevention.
- Average score calculation.
- Grade calculation using a PHP match expression.

### 1.2 Testing and Results

The test program demonstrates:

1. Successful addition of valid course scores.
2. Rejection of scores above 100.
3. Rejection of duplicate course entries.
4. Rejection of incorrectly formatted course codes.
5. Correct calculation of the average score.
6. Correct assignment of grades using the specified grading scale.
7. Rejection of empty student names.
8. Prevention of direct access to the private `$scores` property.
9. Prevention of modification of the readonly `$studentId` property.

### 1.3 Sample Output

```text
   STUDENT ACADEMIC RECORD TEST
====================================

Student: Shaimawu Naagapugu Ibrahim
Student ID: 12345678

--- Adding Valid Scores ---
bool(true)
bool(true)
bool(true)
bool(true)

--- Testing Invalid Score ---
bool(false)

--- Testing Duplicate Course ---
bool(false)

--- Testing Invalid Course Code ---
bool(false)

--- Academic Statistics ---
Course Count: 4
Average Score: 67.75

--- Course Grades ---
DCIT 201: A
DCIT 202: B+
DCIT 203: C+
DCIT 204: F
DCIT 299: N/A

--- Testing Empty Name ---
Rejected: Student name cannot be empty.

--- Testing Private Property ---
Access denied: Cannot access private property StudentRecord::$scores

--- Testing Readonly Student ID ---
Modification denied: Cannot modify readonly property StudentRecord::$studentId

====================================
       TESTING COMPLETED
```

### 1.4 Explanation: Private vs Readonly

`private` and `readonly` are two different property modifiers in PHP. They serve different purposes.

**Private**

The `private` modifier controls accessibility. A private property can only be accessed directly within the class where it is declared.

This prevents external code and subclasses from directly accessing or modifying the property.

**Readonly**

The `readonly` modifier controls modification. A readonly property can be initialized once and cannot be modified again after initialization.

A readonly property can still be accessed from outside the class if its visibility is public.

### 1.5 Why is `$studentId` public and readonly while `$scores` is private?

The `$studentId` property is declared as public readonly because it needs to be accessible outside the class, but its value must remain unchanged after the student record is created.

This ensures that each academic record remains associated with its original student ID.

The `$scores` property is private because academic scores should not be modified directly from outside the class.

Instead, scores must be added through the `addScore()` method, which validates the course code, checks that the score is between 0 and 100, and prevents duplicate course entries.

This protects the integrity and consistency of the student's academic record.

### 1.6 How to Run Question 1

From the project root:

```bash
cd q1-encapsulation
php index.php
```

---

# QUESTION 2: INHERITANCE
## Campus Shop Products

### 2.1 Implementation Overview

The second question demonstrates inheritance through a campus shop product management system.

A parent class called `Product` contains common product information and functionality. Specialized product classes inherit these properties and methods while introducing their own additional features.

The implementation consists of:

- `Product`: The parent class containing product name, price and SKU.
- `FoodItem`: Extends Product and adds an expiry date.
- `ElectronicItem`: Extends Product and adds warranty information.
- `SmartPhone`: Extends ElectronicItem and adds storage capacity.

The implementation demonstrates:

- Constructor property promotion.
- Protected and private properties.
- Constructor chaining using `parent::__construct()`.
- Method overriding.
- Inherited methods.
- Multilevel inheritance.
- The `instanceof` operator.
- The `get_parent_class()` function.

The discount functionality is implemented once in the Product class and inherited by its subclasses.

### 2.2 Testing and Results

The test program demonstrates:

1. Creation of two food products.
2. Creation of an electronic product.
3. Creation of a smartphone.
4. Display of product summaries.
5. Checking whether food products have expired.
6. Applying a 10% discount to a smartphone.
7. Displaying the updated smartphone price.
8. Verifying inheritance using `instanceof`.
9. Identifying the direct parent class using `get_parent_class()`.
10. Rejection of an invalid discount.

### 2.3 Sample Output

```text
       CAMPUS SHOP PRODUCT TEST
========================================

--- Product Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2025-01-01
Canned Beans (FD-002) - GHS 25.00 | Expiry Date: 2099-12-31
HP Laptop (EL-001) - GHS 4500.00 | Warranty: 24 months
Samsung Galaxy A55 (SP-001) - GHS 3200.00 | Warranty: 12 months | Storage: 256GB

--- Food Expiry Checks ---
Jasmine Rice expired: Yes
Canned Beans expired: No

--- Applying Phone Discount ---
Before Discount:
Samsung Galaxy A55 (SP-001) - GHS 3200.00 | Warranty: 12 months | Storage: 256GB

After 10% Discount:
Samsung Galaxy A55 (SP-001) - GHS 2880.00 | Warranty: 12 months | Storage: 256GB

--- Inheritance Verification ---
Is SmartPhone an instance of Product? bool(true)
Is SmartPhone an instance of ElectronicItem? bool(true)
Is SmartPhone an instance of SmartPhone? bool(true)
Direct parent class of SmartPhone: ElectronicItem
SmartPhone SKU: SP-001
SmartPhone Price: GHS 2,880.00

--- Invalid Discount Test ---
Rejected: Discount must be between 0 and 100 percent.

========================================
             TEST COMPLETED
```

### 2.4 Why can SmartPhone use `$this->name` but not `$this->sku`?

The `$name` property is declared as `protected` in the Product class.

Protected properties can be accessed within the class where they are declared and within its subclasses.

Therefore, SmartPhone can access `$this->name` through inheritance.

The `$sku` property is declared as `private`.

Private properties can only be accessed directly within the class where they are declared.

Therefore, SmartPhone cannot directly access `$this->sku`. Instead, it uses the public `getSku()` method inherited from Product.

This demonstrates the difference between protected and private access modifiers in PHP inheritance.

### 2.5 What happens when you try to override `getSku()` in FoodItem?

The `getSku()` method is declared as final in the Product class.

In PHP, a final method cannot be overridden by a subclass.

Attempting to override it in FoodItem results in a fatal error.

The following temporary example demonstrates this:

```php
<?php
declare(strict_types=1);

require_once 'FoodItem.php';

class TestFoodItem extends FoodItem
{
    public function getSku(): string
    {
        return "NEW-SKU";
    }
}
```

Expected error:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

This happens because the `final` keyword prevents subclasses from replacing the original implementation of a method.

### 2.6 Note on the `getSummary()` Requirement

The assignment describes `getSummary()` as final in the Product class while also requiring FoodItem, ElectronicItem and SmartPhone to override it and extend the parent summary.

These two instructions conflict because PHP does not permit a subclass to override a final method.

To preserve the required subclass functionality, the implementation keeps `getSummary()` overridable while `getSku()` and `getPrice()` remain final.

This allows each product type to extend the original summary without duplicating the parent implementation.

### 2.7 How to Run Question 2

From the project root:

```bash
cd q2-inheritance
php index.php
```

---

# QUESTION 3: POLYMORPHISM
## Checkout Payment Methods

### 3.1 Implementation Overview

The third question implements a checkout system that supports multiple payment methods through a common interface.

The system uses an interface called `PaymentMethod`, which defines the methods that every payment class must implement.

Four payment classes implement this interface:

- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

A backed enum called `Network` defines the supported mobile money networks:

- MTN
- Telecel
- AirtelTigo

Each payment class provides its own implementation of the payment name and fee calculation.

The checkout function accepts any object implementing the `PaymentMethod` interface.

It does not need to identify or check the specific payment class.

### 3.2 Payment Fee Structure

| Payment Method | Fee |
|---|---:|
| Mobile Money | 1% |
| Card Payment | 2.5% |
| Cash Payment | GHS 0.00 |
| Bank Transfer | GHS 3.50 |

### 3.3 Testing and Results

The test program demonstrates:

1. Creation of all four payment method objects.
2. Processing a GHS 200 transaction through each payment method.
3. Correct calculation of Mobile Money fees.
4. Correct calculation of Card Payment fees.
5. Zero transaction fee for Cash Payment.
6. A fixed GHS 3.50 fee for Bank Transfer.
7. Calculation of the combined transaction fees.
8. Rejection of an invalid mobile money number.

### 3.4 Sample Output

```text
       CHECKOUT PAYMENT TEST
========================================

--- Processing Payments ---
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Ghana Commercial Bank) | Fee: GHS 3.50 | Total: GHS 203.50

--- Total Payment Fees ---
Combined Fees: GHS 10.50

--- Invalid Mobile Money Test ---
Rejected: Phone number must contain exactly 10 digits and start with 0.

========================================
             TEST COMPLETED
```

### 3.5 How does checkout() produce different results for each object without changing its code?

The `checkout()` function accepts an object of type `PaymentMethod`.

It calls the `getName()` and `getFee()` methods without needing to know the specific class of the object.

Although every payment class implements the same interface, each class provides its own implementation of the methods.

For example:

- Mobile Money calculates a 1% transaction fee.
- Card Payment calculates a 2.5% transaction fee.
- Cash Payment returns no transaction fee.
- Bank Transfer returns a fixed fee of GHS 3.50.

PHP automatically executes the appropriate method implementation based on the object passed to the function.

This is polymorphism because the same function can work with different object types through a common interface.

### 3.6 Supporting a New Payment Type

To support a new payment method, such as a Gift Voucher, I would create a new class called `GiftVoucher` that implements the existing `PaymentMethod` interface.

The new class would implement:

```php
public function getName(): string;

public function getFee(float $amount): float;
```

I would not need to modify the existing `checkout()` function or the existing payment classes, provided the new class follows the interface contract.

This demonstrates extensibility and reduces the need to modify existing working code when introducing new functionality.

### 3.7 How to Run Question 3

From the project root:

```bash
cd q3-polymorphism
php index.php
```

---

# QUESTION 4: ABSTRACTION
## Report Exporters

### 4.1 Implementation Overview

The fourth question implements a report exporting system that supports exporting student academic records into CSV and Markdown formats.

The implementation uses an interface, a trait, an abstract class and two concrete exporter classes.

The components are:

- `Exportable`: Defines the common export contract.
- `Timestampable`: Provides reusable timestamp functionality.
- `ReportExporter`: Implements the shared export workflow.
- `CsvExporter`: Generates CSV reports.
- `MarkdownExporter`: Generates Markdown reports.
- `saveReport()`: Saves generated reports into an output directory.

The abstract class controls the common export process, while the concrete exporter classes provide their own formatting implementations.

### 4.2 Testing and Results

The test program demonstrates:

1. Creation of three student score records.
2. Successful CSV report generation.
3. Successful Markdown report generation.
4. Correct formatting of report headers and rows.
5. Inclusion of record counts and generation timestamps.
6. Correct file extensions.
7. Successful creation of the output directory.
8. Successful saving of both reports.
9. Prevention of direct instantiation of the abstract `ReportExporter` class.

### 4.3 Sample CSV Output

```csv
Student ID,Student Name,Course,Score
22491157,Shaimawu Ibrahim,DCIT 201,85
22491158,John Doe,DCIT 201,76
22491159,Ama Owusu,DCIT 201,68
Total records,3
Generated on,2026-12-26
```

### 4.4 Sample Markdown Output

```markdown
# DCIT 201 Student Scores

| Student ID | Student Name | Course | Score |
| --- | --- | --- | --- |
| 22491157 | Shaimawu Ibrahim | DCIT 201 | 85 |
| 22491158 | John Doe | DCIT 201 | 76 |
| 22491159 | Ama Owusu | DCIT 201 | 68 |

Total records: 3
Generated on 2026-12-26
```

### 4.5 Sample Saving and Testing Output

```text
        REPORT EXPORTER TEST
========================================

--- SAVING REPORTS ---
CSV report saved: output/student-report.csv
Markdown report saved: output/student-report.md

--- FILE EXTENSIONS ---
CSV extension: csv
Markdown extension: md

--- ABSTRACT CLASS TEST ---
Instantiation denied: Cannot instantiate abstract class ReportExporter

========================================
          TEST COMPLETED
```

### 4.6 Why is export() final while formatHeader() and formatRow() are abstract?

The `export()` method is declared final because it defines the common export workflow that all report exporters must follow.

It controls the sequence of operations:

1. Extracting column names from the first record.
2. Generating the report header.
3. Formatting each data row.
4. Generating the footer containing the record count and timestamp.

Making this method final ensures that subclasses cannot change the overall export process or accidentally introduce inconsistencies.

The `formatHeader()` and `formatRow()` methods are abstract because different export formats require different formatting rules.

For example, CSV uses comma-separated values, while Markdown uses headings, table columns and separator rows.

Each concrete exporter must implement these methods according to its own format.

### 4.7 Comparing the Interface, Abstract Class and Trait

**1. Interface — Exportable**

The `Exportable` interface defines the contract that every report exporter must follow.

It requires two methods:

- `export(array $rows): string`
- `getFileExtension(): string`

It ensures that different exporter classes provide the same basic functionality, regardless of their internal implementation.

**2. Abstract Class — ReportExporter**

The `ReportExporter` abstract class provides shared functionality for all report exporters.

It implements the `Exportable` interface, uses the `Timestampable` trait and defines the common export workflow.

It also declares `formatHeader()` and `formatRow()` as abstract methods, requiring subclasses to provide their own formatting implementations.

The abstract class cannot be instantiated directly because it contains methods that require implementation by concrete subclasses.

**3. Trait — Timestampable**

The `Timestampable` trait provides reusable timestamp functionality through the `stamp()` method.

It returns a string indicating when a report was generated.

Using a trait allows the timestamp functionality to be reused without requiring a separate inheritance relationship.

### 4.8 How to Run Question 4

From the project root:

```bash
cd q4-abstraction
php index.php
```

The generated reports are saved automatically in:

```text
q4-abstraction/output/
├── student-report.csv
└── student-report.md
```

---

# 5. General Testing and Validation

Each question has an independent `index.php` test program.

All PHP files begin with:

```php
<?php
declare(strict_types=1);
```

The implementation uses strict typing, appropriate access modifiers, validation and exception handling.

To check PHP syntax across all four question folders, run the following commands from the project root:

```bash
find q1-encapsulation q2-inheritance q3-polymorphism q4-abstraction \
-type f -name "*.php" -exec php -l {} \;
```

To execute each question independently:

```bash
php q1-encapsulation/index.php

php q2-inheritance/index.php

php q3-polymorphism/index.php

php q4-abstraction/index.php
```

The test programs include both successful operations and expected failures to demonstrate that the implemented OOP principles work as required.

---

# 6. Version Control and GitHub

The project is maintained using Git for version control.

The repository is intended to contain the complete assignment, including all four question folders, their test programs, generated report files and this README.

The repository should contain at least five commits with clear descriptions of the implemented work.

Suggested commit history:

| Commit | Description |
|---|---|
| 1 | `Innitial Commit - Setup & Folder structure` |
| 2 | `Added q1-encapsulation` |
| 3 | `Added q2-inheritance` |
| 4 | `Added q3-polymorphism` |
| 5 | `Added q4-abstraction` |
| 6 | `Docs: complete assignment README and documentation` |

To view the commit history:

```bash
git log --oneline
```

To check the repository status:

```bash
git status
```

---

# 7. Use of Artificial Intelligence Tools

**AI Tool Used: ChatGPT (OpenAI).**

ChatGPT was used as an assistance tool during the development of this assignment.

Its assistance included:

- Reviewing the assignment requirements.
- Assisting with the organization and structure of the project.
- Identifying potential implementation issues.
- Assisting with test case development and validation.
- Supporting the preparation and documentation of the README.

---

# 8. Conclusion

This assignment demonstrates the practical application of the four fundamental principles of Object-Oriented Programming using PHP.

**Encapsulation** was demonstrated through the protection of student academic information using private and readonly properties, controlled access methods and validation.

**Inheritance** was demonstrated through a product hierarchy in which specialized product classes inherit common properties and functionality from parent classes.

**Polymorphism** was demonstrated through a common payment interface that allows different payment methods to be processed using a single checkout function.

**Abstraction** was demonstrated through interfaces, traits and abstract classes that separate common functionality from format-specific implementations.

The assignment provides practical examples of how object-oriented programming supports code organization, reusability, maintainability and extensibility in software development.

---

**END OF ASSIGNMENT 2**

**Student:** Shaimawu Naagapugu Ibrahim  
**Student ID:** 22491157  
**Course:** DCIT 201 — Programming I  
**Department:** Computer Science  
**University:** University of Ghana