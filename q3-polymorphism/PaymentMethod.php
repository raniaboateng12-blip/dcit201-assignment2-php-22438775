<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 3: polymorphism.
//interface payment method
interface PaymentMethod{
    public function getName(): string;
    public function getFee(float $amount): float;
}