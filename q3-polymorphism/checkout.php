<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 3: polymorphism.


require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}