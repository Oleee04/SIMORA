<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shippings', function (Blueprint $table) {
            $table->char('id_shippings', 5)->primary();
            $table->char('id_order', 6);
            $table->string('nama_penerima',100);
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->string('provinsi',50);
            $table->string('kota',50);
            $table->string('kode_pos',5);
            $table->string('kurir', 30);
            $table->string('noresi', 30)->nullable();
            $table->string('layanan', 30)->nullable();
            $table->decimal('ongkir', 10, 2);
            $table->string('estimasi',50);
            $table->enum('status', ['belum dikirim', 'sedang dikirim', 'sampai', 'dibatalkan'])->default('belum dikirim'); 
            $table->timestamps();

            $table->foreign('id_order')->references('id_order')->on('order')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping');
    }
};
