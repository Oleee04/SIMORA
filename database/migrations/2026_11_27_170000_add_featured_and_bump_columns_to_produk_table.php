<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            if (!Schema::hasColumn('produk', 'is_unggulan')) {
                $table->boolean('is_unggulan')->default(false)->after('status_iklan');
            }
            if (!Schema::hasColumn('produk', 'unggulan_sampai')) {
                $table->timestamp('unggulan_sampai')->nullable()->after('is_unggulan');
            }
            if (!Schema::hasColumn('produk', 'terakhir_disundul_at')) {
                $table->timestamp('terakhir_disundul_at')->nullable()->after('unggulan_sampai');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            foreach (['is_unggulan', 'unggulan_sampai', 'terakhir_disundul_at'] as $col) {
                if (Schema::hasColumn('produk', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
