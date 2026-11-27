<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penambahan kolom marketplace penjual: jenis iklan, tipe harga, kelengkapan surat,
     * serta nomor rangka & dokumen sensitif (hanya untuk admin).
     */
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            if (!Schema::hasColumn('produk', 'jenis_iklan')) {
                $table->string('jenis_iklan', 25)->default('Showroom')->after('id_user');
            }
            if (!Schema::hasColumn('produk', 'harga_nego')) {
                $table->boolean('harga_nego')->default(true)->after('harga');
            }
            if (!Schema::hasColumn('produk', 'ada_stnk')) {
                $table->boolean('ada_stnk')->default(true)->after('status_pajak');
            }
            if (!Schema::hasColumn('produk', 'ada_bpkb')) {
                $table->boolean('ada_bpkb')->default(true)->after('ada_stnk');
            }
            if (!Schema::hasColumn('produk', 'ada_faktur')) {
                $table->boolean('ada_faktur')->default(false)->after('ada_bpkb');
            }
            if (!Schema::hasColumn('produk', 'nomor_rangka')) {
                $table->string('nomor_rangka', 60)->nullable()->after('ada_faktur');
            }
            if (!Schema::hasColumn('produk', 'dokumen_surat')) {
                $table->string('dokumen_surat', 255)->nullable()->after('nomor_rangka');
            }
            if (!Schema::hasColumn('produk', 'kedaluwarsa_at')) {
                $table->timestamp('kedaluwarsa_at')->nullable()->after('reviewed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $cols = [
                'jenis_iklan',
                'harga_nego',
                'ada_stnk',
                'ada_bpkb',
                'ada_faktur',
                'nomor_rangka',
                'dokumen_surat',
                'kedaluwarsa_at',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('produk', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
