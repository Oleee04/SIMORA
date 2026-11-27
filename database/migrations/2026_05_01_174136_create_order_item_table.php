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
        Schema::create('order_item', function (Blueprint $table) {
            $table->char('id_orderItem', 6)->primary();
            $table->char('id_order', 6);
            $table->char('id_produk', 6);
            $table->integer('quantity');
            $table->decimal('harga',10,2);
            $table->timestamps();
            $table->foreign('id_order')->references('id_order')->on('order')->onDelete('cascade');
            $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item');
    }
};
