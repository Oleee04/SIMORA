<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `payments` MODIFY `status` ENUM('pending','paid','failed','expired','refunded') NOT NULL DEFAULT 'pending'");

        Schema::table('payments', function (Blueprint $table) {
            $table->string('midtrans_transaction_id')->nullable()->after('no_invoice');
        });
    }

    public function down(): void
    {
        if (DB::table('payments')->where('status', 'refunded')->exists()) {
            throw new RuntimeException('Cannot remove refunded payment status while records use it.');
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('midtrans_transaction_id');
        });

        DB::statement("ALTER TABLE `payments` MODIFY `status` ENUM('pending','paid','failed','expired') NOT NULL DEFAULT 'pending'");
    }
};
