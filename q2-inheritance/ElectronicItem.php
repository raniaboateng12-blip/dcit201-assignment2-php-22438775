<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 2: inheritance.

require_once __DIR__ . '/Product.php';

class ElectronicItem extends product{
     public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
     ){
         parent::__construct($name, $price, $sku);
     }
      public function getSummary(): string
     {
       
     return parent::getSummary() . ' |Warranty: ' . $this->warrantyMonths;
     }
}