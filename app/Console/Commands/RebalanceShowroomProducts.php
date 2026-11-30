<?php

namespace App\Console\Commands;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RebalanceShowroomProducts extends Command
{
    protected $signature = 'simora:rebalance-showrooms';
    protected $description = 'Trim Menteng Motor Showroom to 5 products and ensure Dadap Showroom has 5 products (idempotent).';

    public function handle(): int
    {
        $menteng = User::with('showroomProfile')
            ->where('role', '4')
            ->where(function ($q) {
                $q->where('id_user', 'UM009')
                    ->orWhere('nama', 'like', '%Menteng Motor%')
                    ->orWhereHas('showroomProfile', fn ($sq) => $sq->where('nama_showroom', 'like', '%Menteng Motor%'));
            })
            ->first();

        $dadap = User::with('showroomProfile')
            ->where('role', '4')
            ->where(function ($q) {
                $q->where('nama', 'like', '%Dadap%')
                    ->orWhereHas('showroomProfile', fn ($sq) => $sq->where('nama_showroom', 'like', '%Dadap%'));
            })
            ->first();

        if (!$menteng) {
            $this->info('Menteng Motor Showroom tidak ditemukan. Skip.');
            return self::SUCCESS;
        }

        $mentengProducts = Produk::where('id_user', $menteng->id_user)
            ->orderByDesc('updated_at')
            ->get();

        $dadapCount = $dadap ? Produk::where('id_user', $dadap->id_user)->count() : 0;

        // Idempotent: jika Menteng sudah <= 5 dan Dadap sudah >= 5 (atau belum ada), jangan ubah apa-apa
        if ($mentengProducts->count() <= 5 && (!$dadap || $dadapCount >= 5)) {
            $this->info("Sudah seimbang (Menteng: {$mentengProducts->count()}, Dadap: {$dadapCount}). Skip.");
            return self::SUCCESS;
        }

        $orderedIds = DB::getSchemaBuilder()->hasTable('order_item')
            ? DB::table('order_item')->pluck('id_produk')->filter()->unique()->all()
            : [];
        $chatIds = DB::getSchemaBuilder()->hasTable('percakapans')
            ? DB::table('percakapans')->pluck('id_produk')->filter()->unique()->all()
            : [];

        DB::transaction(function () use ($menteng, $dadap, $mentengProducts, $dadapCount, $orderedIds, $chatIds) {
            // 1. Pilih 5 produk terbaik untuk dipertahankan di Menteng Motor Showroom
            $keepIds = [];
            foreach ($mentengProducts as $p) {
                if (in_array($p->id_produk, $orderedIds, true) || in_array($p->id_produk, $chatIds, true)) {
                    $keepIds[] = $p->id_produk;
                }
            }
            $keepIds = array_values(array_unique($keepIds));

            // Lengkapi sampai 5 unit dari produk tayang dengan model beragam
            $seenModels = [];
            foreach ($mentengProducts as $p) {
                if (count($keepIds) >= 5) {
                    break;
                }
                if (in_array($p->id_produk, $keepIds, true)) {
                    continue;
                }
                $modelKey = strtolower(trim((string) ($p->model_motor ?: $p->nama_motor)));
                if ($p->status_iklan === 'Tayang' && !isset($seenModels[$modelKey])) {
                    $keepIds[] = $p->id_produk;
                    $seenModels[$modelKey] = true;
                }
            }
            foreach ($mentengProducts as $p) {
                if (count($keepIds) >= 5) {
                    break;
                }
                if (!in_array($p->id_produk, $keepIds, true)) {
                    $keepIds[] = $p->id_produk;
                }
            }

            // 2. Pindahkan hingga 5 produk berfoto & beragam ke Dadap Showroom jika Dadap < 5 unit
            $movedIds = [];
            if ($dadap && $dadapCount < 5) {
                $need = 5 - $dadapCount;
                $dadapProfile = $dadap->showroomProfile;
                $dadapName = optional($dadapProfile)->nama_showroom ?: $dadap->nama;
                $dadapKota = optional($dadapProfile)->kota ?: 'Tangerang';
                $dadapKontak = optional($dadapProfile)->kontak_wa ?: $dadap->hp;

                $dadapSeenModels = [];
                $candidates = $mentengProducts->filter(function ($p) use ($keepIds, $orderedIds) {
                    return !in_array($p->id_produk, $keepIds, true)
                        && !in_array($p->id_produk, $orderedIds, true);
                });

                // Prioritaskan unit yang berbeda model & berstatus Tayang
                foreach ($candidates as $p) {
                    if (count($movedIds) >= $need) {
                        break;
                    }
                    $modelKey = strtolower(trim((string) ($p->model_motor ?: $p->nama_motor)));
                    if (!isset($dadapSeenModels[$modelKey])) {
                        $movedIds[] = $p->id_produk;
                        $dadapSeenModels[$modelKey] = true;
                    }
                }
                foreach ($candidates as $p) {
                    if (count($movedIds) >= $need) {
                        break;
                    }
                    if (!in_array($p->id_produk, $movedIds, true)) {
                        $movedIds[] = $p->id_produk;
                    }
                }

                if (!empty($movedIds)) {
                    Produk::whereIn('id_produk', $movedIds)->update([
                        'id_user' => $dadap->id_user,
                        'nama_penjual' => $dadapName,
                        'kota_penjual' => $dadapKota,
                        'kontak_penjual' => $dadapKontak,
                        'status' => 'Tersedia',
                        'status_iklan' => 'Tayang',
                        'updated_at' => now(),
                    ]);
                }
            }

            // 3. Hapus sisa produk Menteng Motor Showroom yang tidak dipertahankan & tidak dipakai order_item
            $deleteIds = $mentengProducts->pluck('id_produk')
                ->reject(fn ($id) => in_array($id, $keepIds, true) || in_array($id, $movedIds, true) || in_array($id, $orderedIds, true))
                ->values()
                ->all();

            if (!empty($deleteIds)) {
                DB::table('foto_produk')->whereIn('id_produk', $deleteIds)->delete();
                if (DB::getSchemaBuilder()->hasTable('favorits')) {
                    DB::table('favorits')->whereIn('id_produk', $deleteIds)->delete();
                }
                if (DB::getSchemaBuilder()->hasTable('janji_ceks')) {
                    DB::table('janji_ceks')->whereIn('id_produk', $deleteIds)->delete();
                }
                Produk::whereIn('id_produk', $deleteIds)->delete();
            }

            $this->info('Rebalance selesai. Menteng dipertahankan: ' . count($keepIds) . ', dipindah ke Dadap: ' . count($movedIds) . ', dihapus: ' . count($deleteIds));
        });

        return self::SUCCESS;
    }
}
