<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 2: inheritance.

require_once __DIR__ . '/Product.php';

class FoodItem extends Product{
     public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
     ){
        parent::__construct($name, $price, $sku);
     }
     public function isExpired(string $today): bool
     {
        return $this->expiryDate <$today;
     }
      public function getSummary(): string
     {
        return parent::getSummary() . ' |Expires: ' . $this->expiryDate;
     }
}