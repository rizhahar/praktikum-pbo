<?php

namespace pbo\marketplace;

require_once ('./Payment.php');

use pbo\marketplace\payment;

class Qris extends payment
{
    public function pay()
    {
        return "bayar via QRIS";
    }
}