// Faith Haruna
// 22445110

**How to run each question**
1. Open the terminal using the shortcut Ctrl + `.
2. Make sure that you type in cd q... to make sure that you are in the right location.
3. Type php index.php and provided there are no errors your code should run.

**The link for my repository**
https://github.com/Faith6888/dcit201-assignment2-php-22445110

**Copies of the output of each question**

**Outputs for Question 1 - Encapsulation**
```
// Faith Haruna
// 22445110
// Question 1 - Encapsulation
Student Name: John Mensah
Student ID: 12345678

--- Adding Scores ---
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)

--- Academic Summary ---
Course Count: 0
Average: 0

--- Grades ---
DCIT 201: N/A
MATH 201: N/A
STAT 201: N/A
DCIT 203: N/A

--- Testing Exceptions ---
Name Error: The name cannot be empty
Access Error: Cannot access private scores.
Readonly Error: Cannot change student ID.
```

**Outputs for Question 2 - Inheritance**
```
--- PRODUCT SUMMARIES ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15
Fresh Milk (FD-002) - GHS 35.00 | Expiry Date: 2026-04-23
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,200.00 | Warranty: 12 months | Storage: 256GB

--- EXPIRY CHECKS ---
bool(true)
bool(true)

--- SMARTPHONE DISCOUNT ---
Samsung Galaxy (SP-001) - GHS 2,880.00 | Warranty: 12 months | Storage: 256GB

--- INHERITANCE TEST ---
bool(true)
ElectronicItem
```

**Outputs for Question 3 - Polymorphism**
```
Amount: GHS 200.00
Method: Mobile Money - MTN
Fee: GHS 2.00
Total: GHS 202.00
----------------------
Amount: GHS 200.00
Method: Card ending in 5678
Fee: GHS 5.00
Total: GHS 205.00
----------------------
Amount: GHS 200.00
Method: Cash
Fee: GHS 0.00
Total: GHS 200.00
----------------------
Amount: GHS 200.00
Method: Bank Transfer - GCB Bank
Fee: GHS 3.50
Total: GHS 203.50
----------------------
Total fees: GHS 10.50
Invalid Payment: Phone number must be 10 digits starting with 0.
```

**Outputs for Question 4 - Abstraction**
```
--- CSV REPORT ---
Student,DCIT 201,MATH 223
"John Mensah","85","78"
"Mary Owusu","92","88"
"Peter Asare","74","81"
Records: 3
Generated on 2026-12-29

--- MARKDOWN REPORT ---
# Student Lab Scores
| Student | DCIT 201 | MATH 223 |
| --- | --- | --- |
| John Mensah | 85 | 78 |
| Mary Owusu | 92 | 88 |
| Peter Asare | 74 | 81 |
Records: 3
Generated on 2026-12-29

--- SAVING REPORTS ---
CSV saved to: output/student_scores.csv
Markdown saved to: output/student_scores.md

--- ABSTRACT CLASS TEST ---
Abstract Class Error: Cannot instantiate abstract class ReportExporter
```

**Answered questions from Question 1**
1. The difference between private and readonly

A private property can only be accessed within the class where it is defined and cannot be accessed outside or by sub classes. Properties are made private to prevent unauthorized access by other classes. A readonly property can be initialized once and cannot be reassigned after.

2. Why $studentId is public and readonly while $scores is private

$studentId is public and readonly since other classes should be able to obtain the Id of a given student after it has been set but should not be allowed to write code that can reassign or change a student's Id. $scores is private since the score of any given student is private information and should not be accessed by other code outside the class.

**Answered questions from Question 2**
1. Why SmartPhone can use the $this->name but not $this->sku
This is because SmartPhone has been declared protected in the parent class so it can be accessed within the class and from other subclasses.

2. The error from overridng getSku() in FoodItem, what it means and why it happens
The error:
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\speed\OneDrive - University of Ghana\Desktop\dcit201-assignment2-php-22445110\q2-inheritance\FoodItem.php on line 35
```
This happens beacuse the method getSku has been declared final and cannot be overriden.

**Answered questions from Question 3**
1. How checkout() gives a different result for each object although its code never changes
Checkout() makes use of polymorphism to allow the classes to give their own implementation of various methods. Each object provides its own implementation of getName() and getFee().

2. What you would need to change, to support a new payment type such as a gift voucher
I would need to create a new GiftVoucher class that implements the PaymentMethod interface and defines its own getName() and getFee() methods. I would then add a GiftVoucher object to the payments array. The existing checkout() function would not need to change.

**Answered questions from Question 4**
1. Why export() is final while formatHeader() and formatRow() are abstract.
export() is final to ensure that every exporter follows the same export process without changing anything. formatHeader() and formatRow() are abstract because each exporter must provide its own implementation for formatting.


2. Comparing the roles of the interface, the abstract class and the trait in my solution
The interface (Exportable) refers to the rules that a using class must implement.
The abstract (ReportExporter) class refers to the rules that a using class must extend
PHP does not allow traditional overloading in polymorphism since two methods cannot share the same method though they have a different number of parameters. We therefore use traits if we want to have the effect of traditional overloading. 

**DISCLOSURES**
1. I made use of AI in order to understand how to create the repository for the assignment.
2. I made use of AI when I was unable to understand a line of code or needed further clarification.
3. I made use of AI to explain error messages where they were new to me and hard to interpret.
4. I made use of AI to be able to understand question 2 under the polymorphism heading.
