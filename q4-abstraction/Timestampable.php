<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 4: Abstraction.
 
//Timestampable Trait.
trait Timestampable{
    public function stamp(string $date): string{
        return 'Generated on ' . $date;
    }
}