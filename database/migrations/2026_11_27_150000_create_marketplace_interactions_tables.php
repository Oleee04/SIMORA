<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user', function (Blueprint $table) {
            if (!Schema::hasColumn('user', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('status');
            }
        });

        if (!Schema::hasTable('percakapans')) {
            Schema::create('percakapans', function (Blueprint $table) {
                $table->id();
                $table->char('id_produk', 6);
                $table->char('pembeli_id', 5);
                $table->char('penjual_id', 5);
                $table->timestamp('last_message_at')->nullable();
                $table->timestamps();

                $table->unique(['id_produk', 'pembeli_id']);
                $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
                $table->foreign('pembeli_id')->references('id_user')->on('user')->onDelete('cascade');
                $table->foreign('penjual_id')->references('id_user')->on('user')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('pesans')) {
            Schema::create('pesans', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('percakapan_id');
                $table->char('pengirim_id', 5);
                $table->text('isi');
                $table->decimal('harga_tawaran', 12, 2)->nullable();
                $table->string('status_tawaran', 20)->nullable();
                $table->timestamp('dibaca_at')->nullable();
                $table->timestamps();

                $table->foreign('percakapan_id')->references('id')->on('percakapans')->onDelete('cascade');
                $table->foreign('pengirim_id')->references('id_user')->on('user')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('janji_ceks')) {
            Schema::create('janji_ceks', function (Blueprint $table) {
                $table->id();
                $table->char('id_produk', 6);
                $table->char('pembeli_id', 5);
                $table->char('penjual_id', 5);
                $table->date('tanggal_cek');
                $table->string('jam_cek', 10);
                $table->string('lokasi_cek', 180);
                $table->text('catatan')->nullable();
                $table->string('status', 20)->default('menunggu');
                $table->timestamps();

                $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
                $table->foreign('pembeli_id')->references('id_user')->on('user')->onDelete('cascade');
                $table->foreign('penjual_id')->references('id_user')->on('user')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('favorits')) {
            Schema::create('favorits', function (Blueprint $table) {
                $table->id();
                $table->char('id_user', 5);
                $table->char('id_produk', 6);
                $table->timestamps();

                $table->unique(['id_user', 'id_produk']);
                $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');
                $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('ulasan_penjuals')) {
            Schema::create('ulasan_penjuals', function (Blueprint $table) {
                $table->id();
                $table->char('penjual_id', 5);
                $table->char('pembeli_id', 5);
                $table->char('id_produk', 6)->nullable();
                $table->unsignedTinyInteger('rating');
                $table->text('komentar')->nullable();
                $table->timestamps();

                $table->foreign('penjual_id')->references('id_user')->on('user')->onDelete('cascade');
                $table->foreign('pembeli_id')->references('id_user')->on('user')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('laporans')) {
            Schema::create('laporans', function (Blueprint $table) {
                $table->id();
                $table->char('pelapor_id', 5);
                $table->string('target_tipe', 20); // iklan | penjual
                $table->string('target_id', 20);
                $table->string('alasan', 100);
                $table->text('detail')->nullable();
                $table->string('status', 20)->default('baru'); // baru | diproses | selesai
                $table->text('catatan_admin')->nullable();
                $table->char('ditangani_oleh', 5)->nullable();
                $table->timestamps();

                $table->foreign('pelapor_id')->references('id_user')->on('user')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
        Schema::dropIfExists('ulasan_penjuals');
        Schema::dropIfExists('favorits');
        Schema::dropIfExists('janji_ceks');
        Schema::dropIfExists('pesans');
        Schema::dropIfExists('percakapans');

        Schema::table('user', function (Blueprint $table) {
            if (Schema::hasColumn('user', 'is_verified')) {
                $table->dropColumn('is_verified');
            }
        });
    }
};
