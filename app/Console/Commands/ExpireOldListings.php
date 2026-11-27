<?php

namespace App\Console\Commands;

use App\Models\Notifikasi;
use App\Models\Produk;
use Illuminate\Console\Command;

class ExpireOldListings extends Command
{
    protected $signature = 'simora:expire-listings';

    protected $description = 'Menandai iklan tayang yang sudah melewati masa aktif menjadi Kedaluwarsa dan mengirim notifikasi ke penjual.';

    public function handle(): int
    {
        $cutoff = now()->subDays(60);

        $expired = Produk::where('status', 'Tersedia')
            ->where('status_iklan', 'Tayang')
            ->where(function ($q) use ($cutoff) {
                $q->where(function ($q1) {
                    $q1->whereNotNull('kedaluwarsa_at')
                        ->where('kedaluwarsa_at', '<=', now());
                })->orWhere(function ($q2) use ($cutoff) {
                    $q2->whereNull('kedaluwarsa_at')
                        ->whereNotNull('reviewed_at')
                        ->where('reviewed_at', '<=', $cutoff);
                });
            })
            ->get();

        foreach ($expired as $item) {
            $item->update(['status_iklan' => 'Kedaluwarsa']);

            if ($item->id_user) {
                Notifikasi::kirim(
                    $item->id_user,
                    'status_iklan',
                    'Iklan Motor Kedaluwarsa',
                    'Masa tayang iklan "' . $item->nama_motor . '" telah berakhir. Anda dapat meninjau atau mengajukan ulang di Iklan Saya.',
                    route('iklan.saya.index', ['status' => 'Kedaluwarsa'])
                );
            }
        }

        $this->info('Iklan kedaluwarsa diperbarui: ' . $expired->count());

        return self::SUCCESS;
    }
}
