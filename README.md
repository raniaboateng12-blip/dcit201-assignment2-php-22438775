# Question 1: Encapsulation
** Name:** Akoto Rania Boateng
** Student ID:** '22438775'


## Difference between private and readoly.
-**`private`:** Restricts where a property can be read or written to inside the declaring class(`StudentRecord`) only. External callers cannot read directly or overwrite it without going through a method.
-**`Readonly`:** Controls *mutation after initialization*, not visibility. A `readonly` property can only be assigned once, and any later attempt to reassign it throws an `Error`.


## Why '$studentId' is 'public readonly' and '$scores' is 'private'
`StudentId` is declared as `public readonly` because, Callers and tests can inspect a student's ID without needing a getter method and also, A studentId should not be changed mid-program. Making it `Readonly` fails when trying to change it.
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
php -l q2-inheritanve/Product.php
php -l q2-inheritance/index.php
php q2-inheritance/index.php
git add q2-inheritance/
```
