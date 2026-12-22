<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 1: Encapsulation.

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-22';

$Cannedbeef= new FoodItem('Rambo', 25.0, 'FD-001', '2030-10-11' );
$Tomatopaste= new FoodItem('Tasty Tom', 11.0, 'FD-002', '2026-01-01' );
$PowerBank= new ElectronicItem('Kiro', 350.0, 'EN-001', 56 );
$phone= new SmartPhone('Samsung', 11000.0, 'SM-001', 365, 256);

echo $Cannedbeef->getSummary() . ' | Expired: ' . ($Cannedbeef->isExpired($today) ? 'yes ' : 'no') .PHP_EOL;
echo $Tomatopaste->getSummary() . ' | Expired: ' . ($Tomatopaste->isExpired($today) ? 'yes ' : 'no') .PHP_EOL;
echo $PowerBank->getSummary()  .PHP_EOL;
echo $phone->getSummary() .PHP_EOL;

$phone->applyDiscount(15.0);
echo 'After 15% discount:' .$phone->getSummary() .PHP_EOL;
echo 'Is Smartphone a Product ? ' .($phone instanceof Product ? 'yes' : 'no') .PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) .PHP_EOL;