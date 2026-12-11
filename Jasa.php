<?php

namespace pbo\marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use pbo\marketplace\produk;
use pbo\marketplace\payment;

class Jasa 
{
    use produk;
    
    public function payment(payment $payment)
    {
        return $payment->pay();
    }
}