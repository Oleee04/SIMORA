<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Migrasi aman merk ENUM -> tabel merks + kolom pencarian/filter marketplace.
     * Tidak menghapus kolom lama atau data existing.
     */
    public function up(): void
    {
        if (!Schema::hasTable('merks')) {
            Schema::create('merks', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 60)->unique();
                $table->string('slug', 80)->unique();
                $table->boolean('is_utama')->default(false);
                $table->unsignedInteger('urutan')->default(100);
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        // 1. Seed 5 merk utama untuk tirai 3D + katalog
        $now = now();
        $merkUtama = [
            ['nama' => 'Honda', 'urutan' => 1],
            ['nama' => 'Yamaha', 'urutan' => 2],
            ['nama' => 'Suzuki', 'urutan' => 3],
            ['nama' => 'Kawasaki', 'urutan' => 4],
            ['nama' => 'Vespa', 'urutan' => 5],
        ];

        foreach ($merkUtama as $item) {
            DB::table('merks')->updateOrInsert(
                ['nama' => $item['nama']],
                [
                    'slug' => Str::slug($item['nama']),
                    'is_utama' => true,
                    'urutan' => $item['urutan'],
                    'aktif' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // 2. Seed semua merk existing dari tabel produk agar tidak ada data yang hilang
        $existingMerks = DB::table('produk')
            ->whereNotNull('merk')
            ->where('merk', '!=', '')
            ->distinct()
            ->pluck('merk');

        $urutanLain = 20;
        foreach ($existingMerks as $namaMerk) {
            $namaMerk = trim((string) $namaMerk);
            if ($namaMerk === '') {
                continue;
            }
            $exists = DB::table('merks')->where('nama', $namaMerk)->exists();
            if (!$exists) {
                DB::table('merks')->insert([
                    'nama' => $namaMerk,
                    'slug' => Str::slug($namaMerk),
                    'is_utama' => false,
                    'urutan' => $urutanLain++,
                    'aktif' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 3. Tambahkan kolom merk_id dan kolom filter pencarian pada tabel produk
        Schema::table('produk', function (Blueprint $table) {
            if (!Schema::hasColumn('produk', 'merk_id')) {
                $table->unsignedBigInteger('merk_id')->nullable()->after('merk');
                $table->foreign('merk_id')->references('id')->on('merks')->nullOnDelete();
            }
            if (!Schema::hasColumn('produk', 'transmisi')) {
                $table->string('transmisi', 30)->nullable()->after('tipe');
            }
            if (!Schema::hasColumn('produk', 'status_pajak')) {
                $table->string('status_pajak', 20)->nullable()->after('kondisi');
            }
            if (!Schema::hasColumn('produk', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('kota_penjual');
            }
            if (!Schema::hasColumn('produk', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });

        // 4. Backfill produk.merk_id dari kecocokan nama merk
        $allMerks = DB::table('merks')->get(['id', 'nama']);
        foreach ($allMerks as $m) {
            DB::table('produk')
                ->where('merk', $m->nama)
                ->whereNull('merk_id')
                ->update(['merk_id' => $m->id]);
        }

        // 5. Ubah kolom produk.merk dari ENUM ke VARCHAR(60) agar mendukung merk dinamis dari tabel merks tanpa kehilangan data
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE `produk` MODIFY `merk` VARCHAR(60) NOT NULL");
        }
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            if (Schema::hasColumn('produk', 'merk_id')) {
                $table->dropForeign(['merk_id']);
                $table->dropColumn('merk_id');
            }
            foreach (['transmisi', 'status_pajak', 'latitude', 'longitude'] as $col) {
                if (Schema::hasColumn('produk', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('merks');
    }
};
