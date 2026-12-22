# Question 1: Encapsulation
** Name:** Akoto Rania Boateng
** Student ID:** '22438775'
-**Repository:** https://github.com/raniaboateng12-blip/dcit201-assignment2-php-22438775.git

## AI USAGE 
Since I'm now getting handy with PHP, I used AI to explain certain parts of the code and also generate examples for me to understand, then tried using the examples to write mine.


## Difference between private and readonly.
-**`private`:** Restricts where a property can be read or written to inside the declaring class(`StudentRecord`) only. External callers cannot read directly or overwrite it without going through a method.
-**`Readonly`:** Controls *mutation after initialization*, not visibility. A `readonly` property can only be assigned once, and any later attempt to reassign it throws an `Error`.


## Why '$studentId' is 'public readonly' and '$scores' is 'private'
`StudentId` is declared as `public readonly` because, callers and tests can inspect and a student's ID without needing a getter method and also, A studentId should not be changed mid-program. Making it `readonly` fails when trying to change it.
On the other hand, `scores` is declared `private` because, it forces reads and updates through `addScore()`, `getScore()`, and `getAverage()`,and causes direct access to throw an `Error`.

## How to run.
```bash
php -l q1-encapsulation/StudentRecord.php
php -l q1-encapsulation/index.php
php q1-encapsulation/index.php
git add q1-encapsulation/
```

# Question 2: Inheritance.
## Why smart phone can use `this->name` and not `this->sku`.
`$name` is `protected`, which let subclasses inside the chainread and update it but `$sku` is `private` so even subclasses have to go through `getSku()` instead of touching the fireld directly.

## Trying to override `getSku()`in `FoodItem`
Fatal error: Cannot override final method Product::getSku() in C:\Users\HP\Dcit201-Assignment2-php-22438775\q2-inheritance\FoodItem.php on line 24

When I tested adding a `getSku()`override inside `FoodItem ` and run `index.php`, PHP stopped with an error.

## How to run
```bash
php -l q2-inheritance/Product.php
php -l q2-inheritance/index.php
php q2-inheritance/index.php
git add q2-inheritance/
```
# Question 3: Polymorphism.

## How `checkout()` gives different results without changing.
The `checkout()` only accepts a`PaymentMethod` interface, not a specific class like `MobileMoney`. Because of that, it never uses `if`, `switch`, or `instanceof` to check which payment type is recieved. It simply calls `$method->getName()` and `$method->getFee($amount)`.

At runtime, PHP looks at the actual object passed into `checkout()` and runs that class's own version of those methods. The code inside `checkout()` stays the same, and the output changes automatically depending on the object.

### Adding a new payment type(e.g., Voucher)
To support a gift voucher:
-**What to add:** A new class `(GiftVoucher.php)` that implents `PaymentMethod` and defines it own `getName()` and `getFee(float $amount)` methods, and creating a `new GIftVoucher(...)` object in `index.php` when testing it.
-**What not to change:** `PaymentMethod.php`, `checkout.php`, and the other existing payment classes since they will still work without any changes.

## How to run
```bash
php -l q3-polymorphism/PaymentMethod.php
php -l q3-polymorphism/index.php
php q3-polymorphism/index.php
git add q3-polymorphism/
```

## Question 4: Abstraction.

In `ReportExporter`, `export()` is `final` so subclasses cannot change the fixed export order or skip the footer and record count, while `formatHeader()` and `formatRow()` are `abstract` because CSV and Markdown each structure their headers and rows differently.

In my solution, the `Exportable` interface defines the required export contract, the `ReportExporter` abstract class holds the shared properties and template workflow (and cannot be instantiated directly), and the `Timestampable` trait provides the reusable timestamp formatting helper


## How to run
```bash
php -l q4-abstraction/ReportExporter.php
php -l q4-abstraction/index.php
php q4-abstraction/index.php
git add q4-abstraction/
```
