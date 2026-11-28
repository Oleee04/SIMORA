<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom escrow, serah terima, sengketa, refund, dan penjual_id pada tabel order
        Schema::table('order', function (Blueprint $table) {
            if (!Schema::hasColumn('order', 'penjual_id')) {
                $table->string('penjual_id', 50)->nullable()->after('id_user');
            }
            if (!Schema::hasColumn('order', 'status_transaksi')) {
                $table->string('status_transaksi', 35)->default('Menunggu Pembayaran')->after('status');
            }
            if (!Schema::hasColumn('order', 'komisi_persen')) {
                $table->decimal('komisi_persen', 5, 2)->default(0)->after('total');
            }
            if (!Schema::hasColumn('order', 'komisi_nominal')) {
                $table->decimal('komisi_nominal', 15, 2)->default(0)->after('komisi_persen');
            }
            if (!Schema::hasColumn('order', 'dana_bersih_penjual')) {
                $table->decimal('dana_bersih_penjual', 15, 2)->default(0)->after('komisi_nominal');
            }
            if (!Schema::hasColumn('order', 'expired_at')) {
                $table->timestamp('expired_at')->nullable();
            }
            if (!Schema::hasColumn('order', 'dibayar_at')) {
                $table->timestamp('dibayar_at')->nullable();
            }
            if (!Schema::hasColumn('order', 'escrow_held_at')) {
                $table->timestamp('escrow_held_at')->nullable();
            }
            if (!Schema::hasColumn('order', 'serah_terima_at')) {
                $table->timestamp('serah_terima_at')->nullable();
            }
            if (!Schema::hasColumn('order', 'bukti_serah_terima')) {
                $table->string('bukti_serah_terima', 255)->nullable();
            }
            if (!Schema::hasColumn('order', 'catatan_serah_terima')) {
                $table->text('catatan_serah_terima')->nullable();
            }
            if (!Schema::hasColumn('order', 'dikonfirmasi_at')) {
                $table->timestamp('dikonfirmasi_at')->nullable();
            }
            if (!Schema::hasColumn('order', 'escrow_released_at')) {
                $table->timestamp('escrow_released_at')->nullable();
            }
            if (!Schema::hasColumn('order', 'sengketa_alasan')) {
                $table->text('sengketa_alasan')->nullable();
            }
            if (!Schema::hasColumn('order', 'sengketa_bukti')) {
                $table->string('sengketa_bukti', 255)->nullable();
            }
            if (!Schema::hasColumn('order', 'sengketa_dibuka_oleh')) {
                $table->string('sengketa_dibuka_oleh', 50)->nullable();
            }
            if (!Schema::hasColumn('order', 'sengketa_dibuka_at')) {
                $table->timestamp('sengketa_dibuka_at')->nullable();
            }
            if (!Schema::hasColumn('order', 'keputusan_admin')) {
                $table->text('keputusan_admin')->nullable();
            }
            if (!Schema::hasColumn('order', 'diputuskan_oleh')) {
                $table->string('diputuskan_oleh', 50)->nullable();
            }
            if (!Schema::hasColumn('order', 'diputuskan_at')) {
                $table->timestamp('diputuskan_at')->nullable();
            }
            if (!Schema::hasColumn('order', 'refund_alasan')) {
                $table->text('refund_alasan')->nullable();
            }
            if (!Schema::hasColumn('order', 'refund_bukti')) {
                $table->string('refund_bukti', 255)->nullable();
            }
            if (!Schema::hasColumn('order', 'refund_at')) {
                $table->timestamp('refund_at')->nullable();
            }
        });

        // Backfill status_transaksi untuk order lama agar konsisten
        DB::table('order')->where('status', 'pending')->update(['status_transaksi' => 'Menunggu Pembayaran']);
        DB::table('order')->where('status', 'paid')->update(['status_transaksi' => 'Dibayar']);
        DB::table('order')->where('status', 'shipped')->update(['status_transaksi' => 'Serah Terima']);
        DB::table('order')->where('status', 'completed')->update(['status_transaksi' => 'Selesai']);
        DB::table('order')->where('status', 'canceled')->update(['status_transaksi' => 'Dibatalkan']);

        // 2. Tabel riwayat saldo showroom permanen (append-only, tidak boleh dihapus)
        if (!Schema::hasTable('saldo_ledgers')) {
            Schema::create('saldo_ledgers', function (Blueprint $table) {
                $table->id();
                $table->string('id_user', 50)->index();
                $table->string('id_order', 20)->nullable()->index();
                $table->unsignedBigInteger('pencairan_id')->nullable()->index();
                $table->string('tipe', 40);
                $table->decimal('nominal', 15, 2);
                $table->decimal('saldo_tersedia_sebelum', 15, 2)->default(0);
                $table->decimal('saldo_tersedia_sesudah', 15, 2)->default(0);
                $table->decimal('saldo_ditahan_sebelum', 15, 2)->default(0);
                $table->decimal('saldo_ditahan_sesudah', 15, 2)->default(0);
                $table->string('keterangan', 255);
                $table->string('idempotency_key', 120)->nullable()->unique();
                $table->string('created_by', 50)->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        // 3. Tabel pengajuan pencairan dana showroom
        if (!Schema::hasTable('pencairan_danas')) {
            Schema::create('pencairan_danas', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pencairan', 30)->unique();
                $table->string('id_user', 50)->index();
                $table->decimal('nominal', 15, 2);
                $table->string('nama_bank', 80);
                $table->string('nomor_rekening', 60);
                $table->string('atas_nama_rekening', 120);
                $table->string('status', 30)->default('menunggu'); // menunggu, selesai, ditolak
                $table->string('bukti_transfer', 255)->nullable();
                $table->text('catatan_admin')->nullable();
                $table->string('diproses_oleh', 50)->nullable();
                $table->timestamp('diproses_at')->nullable();
                $table->timestamps();
            });
        }

        // 4. Tabel pengaturan platform (komisi awal = 0%)
        if (!Schema::hasTable('platform_settings')) {
            Schema::create('platform_settings', function (Blueprint $table) {
                $table->string('key', 80)->primary();
                $table->string('value', 255);
                $table->string('updated_by', 50)->nullable();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            });

            DB::table('platform_settings')->insert([
                'key' => 'komisi_persen',
                'value' => '0',
                'updated_by' => 'SYSTEM',
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
        Schema::dropIfExists('pencairan_danas');
        Schema::dropIfExists('saldo_ledgers');
    }
};
