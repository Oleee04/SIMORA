<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Penambahan aman nilai 'Dipesan' pada ENUM produk.status agar penguncian unit saat checkout tidak terpotong
        DB::statement("ALTER TABLE `produk` MODIFY COLUMN `status` ENUM('Tersedia', 'Dipesan', 'Terjual') NOT NULL DEFAULT 'Tersedia'");
    }

    public function down(): void
    {
        DB::table('produk')->where('status', 'Dipesan')->update(['status' => 'Tersedia']);
        DB::statement("ALTER TABLE `produk` MODIFY COLUMN `status` ENUM('Tersedia', 'Terjual') NOT NULL DEFAULT 'Tersedia'");
    }
};
