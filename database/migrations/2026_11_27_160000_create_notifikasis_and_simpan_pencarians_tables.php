<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('notifikasis')) {
            Schema::create('notifikasis', function (Blueprint $table) {
                $table->id();
                $table->char('id_user', 5);
                $table->string('tipe', 30); // chat | tawaran | janji_cek | status_iklan
                $table->string('judul', 140);
                $table->text('pesan');
                $table->string('tautan', 255)->nullable();
                $table->timestamp('dibaca_at')->nullable();
                $table->timestamps();

                $table->index(['id_user', 'dibaca_at']);
                $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('simpan_pencarians')) {
            Schema::create('simpan_pencarians', function (Blueprint $table) {
                $table->id();
                $table->char('id_user', 5);
                $table->string('nama', 100);
                $table->json('query_params');
                $table->timestamps();

                $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('simpan_pencarians');
        Schema::dropIfExists('notifikasis');
    }
};
