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
        Schema::create('customer', function (Blueprint $table) {
            $table->char('id_customer', 5)->primary();
            $table->char('id_user', 5);
            $table->string('google_id')->nullable();
            $table->text('google_token')->nullable();
            $table->string('alamat')->nullable();
            $table->string('kode_pos',10)->nullable();
            $table->timestamps();
            $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer');
    }
};
