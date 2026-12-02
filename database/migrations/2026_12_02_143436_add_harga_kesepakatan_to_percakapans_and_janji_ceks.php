<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('percakapans') && !Schema::hasColumn('percakapans', 'harga_kesepakatan')) {
            Schema::table('percakapans', function (Blueprint $table) {
                $table->decimal('harga_kesepakatan', 12, 2)->nullable()->after('pembeli_id');
            });
        }

        if (Schema::hasTable('janji_ceks') && !Schema::hasColumn('janji_ceks', 'harga_tawaran')) {
            Schema::table('janji_ceks', function (Blueprint $table) {
                $table->decimal('harga_tawaran', 12, 2)->nullable()->after('catatan');
            });
        }

        if (Schema::hasTable('percakapans') && Schema::hasTable('pesans')) {
            DB::table('percakapans')
                ->select('id')
                ->orderBy('id')
                ->chunkById(100, function ($percakapans) {
                    foreach ($percakapans as $percakapan) {
                        $latestOffer = DB::table('pesans')
                            ->where('percakapan_id', $percakapan->id)
                            ->whereNotNull('harga_tawaran')
                            ->orderByDesc('id')
                            ->first(['harga_tawaran', 'status_tawaran']);

                        if ($latestOffer && $latestOffer->status_tawaran === 'diterima') {
                            DB::table('percakapans')
                                ->where('id', $percakapan->id)
                                ->update(['harga_kesepakatan' => $latestOffer->harga_tawaran]);
                        }
                    }
                });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('percakapans') && Schema::hasColumn('percakapans', 'harga_kesepakatan')) {
            Schema::table('percakapans', function (Blueprint $table) {
                $table->dropColumn('harga_kesepakatan');
            });
        }

        if (Schema::hasTable('janji_ceks') && Schema::hasColumn('janji_ceks', 'harga_tawaran')) {
            Schema::table('janji_ceks', function (Blueprint $table) {
                $table->dropColumn('harga_tawaran');
            });
        }
    }
};
