<?php
declare(strict_types=1);
//Rania Boateng Akoto |Student ID: 22438775 | Question 3: polymorphism.

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/Cardpayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/MobileMoney.php';

$payments = [
    new MobileMoney(Network::MTN, '0243659898'),
    new CardPayment('2222 4356 7765 9273'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200;
$totalFees = 0;

foreach ($payments as $payment){
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getFee($amount);
}
echo "Total fees: GHS" . number_format($totalFees, 2) . "\n";

try{
    $WrongMomp = new MobileMoney(Network::MTN, '053440');
}
catch(InvalidArgumentException $e){
    echo "Error: " .$e->getMessage() ."\n";
}
