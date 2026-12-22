<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 2: inheritance.

class Product{
    public function __construct(
    protected string $name,
    protected float $price,
    private string $sku
    ){
        $name = trim($name);
        $sku = trim($sku);

        if($name === ''){
            throw new InvalidArgumentException('No name found');
        }
        if($price < 0.0){
            throw new InvalidArgumentException('Price must be greater than zero');
        }
        if($sku === ''){
            throw new InvalidArgumentException('SKU cannot be empty');
        }
    }
    //Getters.
    final public function getPrice():float
    {
        return $this->price;
    }
    final public function getSku():string
    {
        return $this->sku;
    }
    public function getSummary():string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }
    //Apply discount to product only.
    public function applyDiscount(float $percent): void
    {
        if($percent <0.0 || $percent >100.0){
            throw new InvalidArgumentException('Discount must be between  0 and 100');
        }
        $this->price -= $this ->price * ($percent /100.0);
    }
}