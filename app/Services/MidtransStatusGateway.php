<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Transaction;

class MidtransStatusGateway
{
    public function getStatus(string $orderId): object
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');

        return (object) Transaction::status($orderId);
    }
}
