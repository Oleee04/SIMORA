<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Memperlebar kolom harga (decimal 10,2 -> 15,2) agar mendukung harga motor >= Rp 100 juta,
     * serta menyelaraskan panjang nama_motor dan nama_penjual dengan validasi form.
     */
    public function up(): void
    {
        if (!in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        if (Schema::hasTable('produk')) {
            DB::statement('ALTER TABLE `produk` MODIFY COLUMN `harga` DECIMAL(15, 2) NOT NULL');
            DB::statement('ALTER TABLE `produk` MODIFY COLUMN `nama_motor` VARCHAR(150) NOT NULL');
            if (Schema::hasColumn('produk', 'nama_penjual')) {
                DB::statement('ALTER TABLE `produk` MODIFY COLUMN `nama_penjual` VARCHAR(150) NULL');
            }
        }

        if (Schema::hasTable('order')) {
            DB::statement('ALTER TABLE `order` MODIFY COLUMN `subtotal` DECIMAL(15, 2) NOT NULL');
            DB::statement('ALTER TABLE `order` MODIFY COLUMN `total` DECIMAL(15, 2) NOT NULL');
        }

        if (Schema::hasTable('order_item')) {
            DB::statement('ALTER TABLE `order_item` MODIFY COLUMN `harga` DECIMAL(15, 2) NOT NULL');
        }

        if (Schema::hasTable('shippings')) {
            DB::statement('ALTER TABLE `shippings` MODIFY COLUMN `ongkir` DECIMAL(15, 2) NOT NULL');
        }
    }

    public function down(): void
    {
        if (!in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        // Tidak memperkecil kembali kolom harga jika sudah ada data >= 100 juta agar tidak gagal saat rollback
    }
};
