<?php

namespace App\Console\Commands;

use App\Services\EscrowService;
use Illuminate\Console\Command;

class ExpirePendingOrders extends Command
{
    protected $signature = 'simora:expire-orders';

    protected $description = 'Melepas stok dan menutup pesanan yang belum dibayar setelah batas waktu.';

    public function handle(EscrowService $escrow): int
    {
        $count = $escrow->releaseExpiredOrders();

        $this->info('Pesanan kedaluwarsa diperbarui: ' . $count);

        return self::SUCCESS;
    }
}
