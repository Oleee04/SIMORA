<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel log audit akses chat oleh Admin (wajib tercatat saat Admin membuka chat karena laporan)
        if (!Schema::hasTable('chat_access_logs')) {
            Schema::create('chat_access_logs', function (Blueprint $table) {
                $table->id();
                $table->string('admin_id', 50);
                $table->unsignedBigInteger('percakapan_id');
                $table->unsignedBigInteger('laporan_id');
                $table->string('alasan', 255)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['admin_id', 'percakapan_id']);
                $table->index('laporan_id');
            });
        }

        // 2. Pindahkan semua akun Super Admin (role 1) menjadi Admin (role 0)
        DB::table('user')
            ->where('role', '1')
            ->update(['role' => '0', 'updated_at' => now()]);

        // 3. Pastikan ada Showroom default terverifikasi (Role 4) untuk menampung unit motor lama
        $defaultShowroomId = 'UM009';
        $existingShowroom = DB::table('user')
            ->where('email', 'showroom.menteng@simora.id')
            ->orWhere('id_user', $defaultShowroomId)
            ->first();

        if (!$existingShowroom) {
            // Cari nomor urut tertinggi agar id_user unik
            $maxNum = DB::table('user')
                ->selectRaw('MAX(CAST(SUBSTRING(id_user, 3) AS UNSIGNED)) AS max_number')
                ->value('max_number') ?? 8;
            $nextNum = max(9, ((int) $maxNum) + 1);
            $defaultShowroomId = 'UM' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);

            DB::table('user')->insert([
                'id_user' => $defaultShowroomId,
                'nama' => 'Menteng Motor Showroom',
                'email' => 'showroom.menteng@simora.id',
                'role' => '4',
                'status' => 1,
                'is_verified' => 1,
                'hp' => '081234567890',
                'password' => Hash::make('Showroom123!'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $defaultShowroomId = $existingShowroom->id_user;
        }

        // 4. Alihkan kepemilikan unit motor yang dimiliki Admin (0) atau Customer (2) ke Showroom default
        // Sesuai aturan: Admin tidak berjualan, Customer adalah pembeli. Data unit tetap utuh (tidak dihapus).
        $nonSellerIds = DB::table('user')
            ->whereIn('role', ['0', '1', '2', '3'])
            ->pluck('id_user')
            ->toArray();

        if (!empty($nonSellerIds)) {
            DB::table('produk')
                ->whereIn('id_user', $nonSellerIds)
                ->update([
                    'id_user' => $defaultShowroomId,
                    'jenis_iklan' => 'Showroom',
                    'nama_penjual' => 'Menteng Motor Showroom',
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Hanya hapus tabel baru yang ditambahkan oleh migrasi ini; data lama tidak disentuh
        Schema::dropIfExists('chat_access_logs');
    }
};
