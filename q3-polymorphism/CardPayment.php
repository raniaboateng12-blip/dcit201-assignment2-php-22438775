<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 3: polymorphism.

class CardPayment implements PaymentMethod{

    private string $lastFour;
//constructor
    public function __construct(string $cardNumber){
      $digits = str_replace(' ', '', trim($cardNumber));
    if(strlen($digits)< 4){
         throw new InvalidArgumentException('Card number must be 4 or more'); 
         } 
         $this->lastFour = substr($digits, -4); 
    }
    public function getName():string{
        return 'Card ending in ' . $this->lastFour;
    }
    public function getFee(float $amount): float{
        return round($amount * 0.025, 2);
     }
}




