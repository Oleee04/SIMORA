<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('topsis_kriterias')) {
            Schema::create('topsis_kriterias', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 10)->unique();
                $table->string('nama', 100);
                $table->decimal('bobot', 5, 4);
                $table->enum('atribut', ['benefit', 'cost']);
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });

            $now = now();
            DB::table('topsis_kriterias')->insert([
                [
                    'kode' => 'C1',
                    'nama' => 'Tahun',
                    'bobot' => 0.2000,
                    'atribut' => 'benefit',
                    'deskripsi' => 'Usia dan kebaruan unit motor. Semakin muda tahun pembuatan, semakin tinggi nilainya.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'kode' => 'C2',
                    'nama' => 'Kondisi',
                    'bobot' => 0.3000,
                    'atribut' => 'benefit',
                    'deskripsi' => 'Kelayakan mesin, CVT/transmisi, kelistrikan, rangka, dan bodi motor.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'kode' => 'C3',
                    'nama' => 'Harga',
                    'bobot' => 0.4000,
                    'atribut' => 'cost',
                    'deskripsi' => 'Harga penawaran motor bekas. Sebagai kriteria Cost, harga lebih ekonomis lebih diutamakan.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'kode' => 'C4',
                    'nama' => 'Kapasitas',
                    'bobot' => 0.1000,
                    'atribut' => 'benefit',
                    'deskripsi' => 'Kapasitas mesin (CC) untuk mendukung akselerasi dan kenyamanan berkendara.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('topsis_kriterias');
    }
};
