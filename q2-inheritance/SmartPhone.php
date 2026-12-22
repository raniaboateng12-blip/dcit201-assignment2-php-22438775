<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 2: inheritance.

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem{
     public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb,
     ){
         parent::__construct($name, $price, $sku, $warrantyMonths);
     }
     
      public function getSummary(): string
     {
       
     return parent::getSummary() . ' |Storage: ' . $this->storageGb . 'Gb';
     }
}