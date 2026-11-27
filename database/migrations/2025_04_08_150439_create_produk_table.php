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
        Schema::create('produk', function (Blueprint $table) {
            $table->char('id_produk', 6)->primary(); 
            $table->char('id_user', 5);
            
            // Motor details
            $table->string('nama_motor', 100); 
            $table->enum('merk', ['Yamaha', 'Honda', 'Suzuki', 'Kawasaki', 'Benelli', 'Yadea']); 
            $table->string('tipe', 50)->nullable(); 

            // Motor specifications
            $table->integer('tahun'); 
            $table->integer('kapasitas_mesin'); 
            $table->enum('kondisi', ['sangat baik', 'Baik', 'Cukup', 'Perlu Perhatian']); 

            // Sale details
            $table->decimal('harga', 10, 2);
            $table->enum('status', ['Tersedia', 'Terjual'])->default('Tersedia');

            // Additional info
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable(); 
            
            // Adding the 'km' column to track mileage
            $table->integer('km')->nullable();  // Jarak tempuh motor (dalam kilometer)

            $table->timestamps(); // Created at and updated at timestamps

            // Foreign key constraint for user_id
            $table->foreign('id_user')->references('id_user')->on('user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};