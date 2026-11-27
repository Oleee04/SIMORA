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
        Schema::create('order', function (Blueprint $table) {
            $table->char('id_order', 6)->primary();
            $table->char('id_customer', 5);
            $table->char('id_user', 5)->nullable();
            $table->decimal('subtotal', 10, 2); // total produk saja
            $table->decimal('total', 10, 2); // subtotal + ongkir
            $table->enum('status', ['pending','paid','shipped','completed','canceled'])->default('pending');
            $table->timestamps();
            $table->foreign('id_customer')->references('id_customer')->on('customer')->onDelete('cascade');
            $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order');
    }
};
