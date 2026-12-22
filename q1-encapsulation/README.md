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