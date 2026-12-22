<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 3: polymorphism.

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod{
    public function getName():string{
        return 'Cash';
    }
     public function getFee(float $amount): float{
        return 0.0;
     }
}
