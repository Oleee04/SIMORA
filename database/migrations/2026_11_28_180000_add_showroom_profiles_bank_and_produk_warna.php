<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Profil Showroom & Rekening Bank Penjual (Role 4)
        if (!Schema::hasTable('showroom_profiles')) {
            Schema::create('showroom_profiles', function (Blueprint $table) {
                $table->id();
                $table->string('id_user', 50)->unique();
                $table->string('nama_showroom', 150);
                $table->string('slug', 160)->unique()->nullable();
                $table->text('deskripsi')->nullable();
                $table->string('alamat', 255)->nullable();
                $table->string('kota', 100)->nullable();
                $table->string('jam_operasional', 120)->nullable();
                $table->string('kontak_wa', 30)->nullable();
                $table->string('logo', 255)->nullable();
                $table->string('nama_bank', 80)->nullable();
                $table->string('nomor_rekening', 60)->nullable();
                $table->string('atas_nama_rekening', 120)->nullable();
                $table->decimal('saldo_tersedia', 15, 2)->default(0);
                $table->decimal('saldo_ditahan', 15, 2)->default(0);
                $table->timestamps();
            });
        }

        // 2. Penambahan kolom warna, warna_hex, dan model_motor pada tabel produk
        Schema::table('produk', function (Blueprint $table) {
            if (!Schema::hasColumn('produk', 'model_motor')) {
                $table->string('model_motor', 100)->nullable()->after('merk_id');
            }
            if (!Schema::hasColumn('produk', 'warna')) {
                $table->string('warna', 50)->nullable()->after('transmisi');
            }
            if (!Schema::hasColumn('produk', 'warna_hex')) {
                $table->string('warna_hex', 16)->nullable()->after('warna');
            }
        });

        // 3. Buat profil showroom default untuk semua user Role 4 yang belum punya profil
        $sellers = DB::table('user')->where('role', '4')->get();
        foreach ($sellers as $seller) {
            $exists = DB::table('showroom_profiles')->where('id_user', $seller->id_user)->exists();
            if (!$exists) {
                $slug = Str::slug($seller->nama) . '-' . strtolower($seller->id_user);
                DB::table('showroom_profiles')->insert([
                    'id_user' => $seller->id_user,
                    'nama_showroom' => $seller->nama,
                    'slug' => $slug,
                    'deskripsi' => 'Showroom motor bekas terverifikasi di Marketplace SIMORA. Menyediakan unit berkualitas dengan surat lengkap.',
                    'alamat' => 'Jl. Menteng Raya No. 45, Jakarta Pusat',
                    'kota' => 'Jakarta Pusat',
                    'jam_operasional' => 'Senin - Minggu, 09:00 - 18:00 WIB',
                    'kontak_wa' => $seller->hp ?? '081234567890',
                    'saldo_tersedia' => 0,
                    'saldo_ditahan' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 4. Backfill aman kolom warna, warna_hex, dan model_motor untuk unit eksisting
        $colorMap = [
            'ABU ABU' => ['Abu-Abu', '#64748b'],
            'ABU-ABU' => ['Abu-Abu', '#64748b'],
            'MERAH' => ['Merah', '#dc2626'],
            'BIRU' => ['Biru', '#1d4ed8'],
            'HITAM' => ['Hitam', '#111827'],
            'PUTIH' => ['Putih', '#f8fafc'],
            'SILVER' => ['Silver', '#94a3b8'],
            'COKLAT' => ['Coklat', '#78350f'],
            'HIJAU' => ['Hijau', '#15803d'],
            'KUNING' => ['Kuning', '#eab308'],
            'ORANYE' => ['Oranye', '#ea580c'],
            'ORANGE' => ['Oranye', '#ea580c'],
            'GREY' => ['Abu-Abu', '#64748b'],
            'GRAY' => ['Abu-Abu', '#64748b'],
            'BLACK' => ['Hitam', '#111827'],
            'WHITE' => ['Putih', '#f8fafc'],
            'RED' => ['Merah', '#dc2626'],
            'BLUE' => ['Biru', '#1d4ed8'],
            'GREEN' => ['Hijau', '#15803d'],
            'GOLD' => ['Emas', '#ca8a04'],
            'UNGU' => ['Ungu', '#7e22ce'],
            'PINK' => ['Pink', '#db2777'],
        ];

        $produks = DB::table('produk')->select('id_produk', 'nama_motor', 'model_motor', 'warna')->get();
        foreach ($produks as $p) {
            if (!empty($p->warna) && !empty($p->model_motor)) {
                continue;
            }
            $upper = strtoupper(trim((string) $p->nama_motor));
            $detectedColor = 'Standar';
            $detectedHex = '#111827';
            $modelClean = trim((string) $p->nama_motor);

            foreach ($colorMap as $keyword => [$label, $hex]) {
                if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/i', $upper)) {
                    $detectedColor = $label;
                    $detectedHex = $hex;
                    $modelClean = trim(preg_replace('/\b' . preg_quote($keyword, '/') . '\b/i', '', $modelClean));
                    $modelClean = trim(preg_replace('/\s+/', ' ', $modelClean));
                    break;
                }
            }

            if ($modelClean === '') {
                $modelClean = trim((string) $p->nama_motor);
            }

            DB::table('produk')
                ->where('id_produk', $p->id_produk)
                ->update([
                    'model_motor' => $p->model_motor ?: $modelClean,
                    'warna' => $p->warna ?: $detectedColor,
                    'warna_hex' => $detectedHex,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            if (Schema::hasColumn('produk', 'warna_hex')) {
                $table->dropColumn('warna_hex');
            }
            if (Schema::hasColumn('produk', 'warna')) {
                $table->dropColumn('warna');
            }
            if (Schema::hasColumn('produk', 'model_motor')) {
                $table->dropColumn('model_motor');
            }
        });
        Schema::dropIfExists('showroom_profiles');
    }
};
