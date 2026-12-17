<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

use Pbo\Marketplace\payment;

class Qris extends payment {
    public function pay() {
        return "Bayar Via QRIS";
    }
}