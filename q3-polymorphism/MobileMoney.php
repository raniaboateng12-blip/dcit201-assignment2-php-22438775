<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 3: polymorphism.

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';


final class MobileMoney implements PaymentMethod{
    private string $phone;
//constructor
    public function __construct(
        private Network $network,
        string $phone
    ){
      $trimmed = trim($phone);
    if(!preg_match('/^0\d{9}$/', $trimmed)){
         throw new InvalidArgumentException('Number must be 10 starting from 0'); 
         } 
         $this->phone = $trimmed; 
    }
    public function getName():string{
        return sprintf('Mobile Money (%s -%s)', $this->network->value, $this->phone);
    }
     public function getFee(float $amount):float{
        return round($amount * 0.01, 2);
     }
}