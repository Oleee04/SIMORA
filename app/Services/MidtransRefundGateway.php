<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Transaction;

class MidtransRefundGateway
{
    public function refund(string $transactionId, string $refundKey, int $amount, string $reason): object
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        return (object) Transaction::refund($transactionId, [
            'refund_key' => $refundKey,
            'amount' => $amount,
            'reason' => mb_substr($reason, 0, 255),
        ]);
    }
}
