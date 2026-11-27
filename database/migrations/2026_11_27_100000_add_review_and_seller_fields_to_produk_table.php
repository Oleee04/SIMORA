<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            if (!Schema::hasColumn('produk', 'nama_penjual')) {
                $table->string('nama_penjual', 100)->nullable()->after('id_user');
            }
            if (!Schema::hasColumn('produk', 'kota_penjual')) {
                $table->string('kota_penjual', 100)->nullable()->after('nama_penjual');
            }
            if (!Schema::hasColumn('produk', 'kontak_penjual')) {
                $table->string('kontak_penjual', 30)->nullable()->after('kota_penjual');
            }
            if (!Schema::hasColumn('produk', 'status_iklan')) {
                $table->string('status_iklan', 30)->default('Tayang')->after('status');
            }
            if (!Schema::hasColumn('produk', 'alasan_tolak')) {
                $table->text('alasan_tolak')->nullable()->after('status_iklan');
            }
            if (!Schema::hasColumn('produk', 'reviewed_by')) {
                $table->char('reviewed_by', 5)->nullable()->after('alasan_tolak');
            }
            if (!Schema::hasColumn('produk', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
        });

        // Sinkronkan data lama agar produk yang sudah Terjual memiliki status_iklan = 'Terjual'
        DB::table('produk')
            ->where('status', 'Terjual')
            ->update(['status_iklan' => 'Terjual']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $columns = [
                'nama_penjual',
                'kota_penjual',
                'kontak_penjual',
                'status_iklan',
                'alasan_tolak',
                'reviewed_by',
                'reviewed_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('produk', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
