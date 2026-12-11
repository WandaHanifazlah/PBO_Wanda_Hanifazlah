<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\Payment;

class jasa {

    use Produk;

    public function payment(Payment $payment) {

        return $payment->pay();
    }

}