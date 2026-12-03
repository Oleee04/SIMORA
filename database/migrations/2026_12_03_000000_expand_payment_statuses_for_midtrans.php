<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `payments` MODIFY `status` ENUM('pending','paid','failed','expired') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        $hasExpandedStatuses = DB::table('payments')
            ->whereIn('status', ['failed', 'expired'])
            ->exists();

        if ($hasExpandedStatuses) {
            throw new RuntimeException('Cannot remove failed/expired payment statuses while records use them.');
        }

        DB::statement("ALTER TABLE `payments` MODIFY `status` ENUM('pending','paid') NOT NULL DEFAULT 'pending'");
    }
};
