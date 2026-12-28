# dcit201-assignment2-php-22457389
DCIT LAB ASSIGNMENT 2

a. Prince Boama-Darko | 22457389

b. https://github.com/p-darko/dcit201-assignment2-php-22457389

c.Question 1
cd q1-encapsulation
php index.php

Question 2
cd q2-inheritance
php index.php

Question 3
cd q3-polymorphism
php index.php

Question 4
cd q4-abstraction
php index.php

d. Question 1 Output:
DCIT 201 (85): true
DCIT 203 (76): true
MATH 223 (62): true
STAT 221 (47): true

Score above 100 (DCIT 205, 105): false
Duplicate course (DCIT 201, 90): false
Bad course code (dcit201, 80): false

Course count: 4
Average: 67.5

DCIT 201: A
DCIT 203: B+
MATH 223: C
STAT 221: E
DCIT 299 (not added): N/A

Empty name caught: Name cannot be empty
Private $scores caught: Cannot access private property StudentRecord::$scores
Readonly $studentId caught: Cannot modify readonly property StudentRecord::$studentId

Question 2 Output:
2027-06-30Jasmine Rice 5kg (FD-001) - GHS 100.00
2026-01-10Evaporated Milk (FD-002) - GHS 25.00
Electric Stove (EL-001) - GHS 5,000.00 12
IPhone 18 Pro Max (SP-001) - GHS 23,000.00 24 128

false
true

Discounted Phone price:
IPhone 18 Pro Max (SP-001) - GHS 20,700.00 24 128

SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Question 3 Output:
Method: Mobile Money (MTN)200.002.00202.00
Method: Card ending in 4444200.005.00205.00
Method: Cash200.000.00200.00
Method: Bank Transfer (GCB Bank)200.003.50203.50

Total fees: GHS 10.50

Invalid phone caught: Phone number must be 10 digits starting with 0.

Question 4 Output:
Student,Course,Score
Ama Mensah,DCIT 201,85
Kofi Boateng,DCIT 201,72
Esi Owusu,DCIT 201,64

Records: 3 | Generated on 2026-12-28

# Lab Scores
| Student | Course | Score |
| --- | --- | --- |
| Ama Mensah | DCIT 201 | 85 |
| Kofi Boateng | DCIT 201 | 72 |
| Esi Owusu | DCIT 201 | 64 |

Records: 3 | Generated on 2026-12-28

output/lab_scores.csv
output/lab_scores.md
Cannot instantiate abstract class ReportExporter

e. Answer to In your ReadME question 1:
private controls who can access a property, so only code inside the same class can read or change it directly. readonly controls whether a property can be changed, meaning it can only be set once and cannot be overwritten afterward.
$studentId is public and readonly so outside code can read it directly, while making sure it cannot be changed since a student's ID stays the same.$scores is private because new scores still get added over time, and keeping it private stops outside code from editing the array directly so every entry has to go through addScore() and get checked first.

Answer to In your ReadMe question 2:
$name is protected in Product therefore it can be accessed by subclasses (ElectronicItem,SmartPhone). However $this->sku is private and hence only Product can access it. When I tried to override the getSku() in FoodItem I got: Fatal error: Cannot override final method Product::getSku(). This is because the method getSku() in Product is marked as final and hence cannot be overridden (cannot change the sku).

Answer to In your ReadMe question 3:
The reason that checkout() returns something different for each object is because it takes in the PaymentMethod interface (not a specific class) and just calls getName() and getFee() on what ever object it gets passed. At run time PHP will use the version of these methods that belong to the class of the object that is passed in - therefore each type of payment returns its own name and cost without having to do any checks within checkout(). To add a gift voucher I would just need to write a new class called GiftVoucher which implemented the PaymentMethod and had getName() and getFee() methods, required it and put an instance of it in index.php for testing. No changes to checkout(), PaymentMethod or the other payments classes.

Answer to In your ReadMe Question 4:
Since export() is final then all reports will have the same order for their header, row and footer regardless of what the sub-class does. The methods formatHeader() and formatRow() are abstract since CSV and Markdown format these differently and therefore each sub-class needs to define how they do this. My solution was to have an Exportable interface to define the contract that saveReport() needs, ReportExporter abstract class for the common attributes and export logic and Timestampable trait to give the stamp() method without having to inherit.

f. I used Gemini AI to help explain certain php concepts as well as Identify hard to find errors and explain how they came about