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
        Schema::create('ulasan', function (Blueprint $table) {
            $table->char('id_ulasan', 6)->primary();
            $table->char('id_orderItem', 6);
            $table->char('id_user', 5);
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->foreign('id_orderItem')
                ->references('id_orderItem')
                ->on('order_item')
                ->onDelete('cascade');

            $table->foreign('id_user')
                ->references('id_user')
                ->on('user')
                ->onDelete('cascade');

            // Satu motor yang sudah dibeli hanya boleh diberi satu ulasan
            $table->unique('id_orderItem');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};