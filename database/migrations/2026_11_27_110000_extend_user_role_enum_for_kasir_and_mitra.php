<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menambah nilai role baru tanpa mengubah nilai lama:
     * 0 = Admin, 1 = SuperAdmin, 2 = Customer, 3 = Kasir, 4 = Mitra Showroom.
     */
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE `user` MODIFY `role` ENUM('0','1','2','3','4') NOT NULL DEFAULT '0'");
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            // Kembalikan hanya bila tidak ada data yang memakai role baru, agar tidak ada data hilang.
            $dipakai = DB::table('user')->whereIn('role', ['3', '4'])->exists();
            if (!$dipakai) {
                DB::statement("ALTER TABLE `user` MODIFY `role` ENUM('0','1','2') NOT NULL DEFAULT '0'");
            }
        }
    }
};
