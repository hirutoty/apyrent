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
        Schema::create('batas_zonas', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('rental_id')
                ->constrained('rentals')
                ->cascadeOnDelete();
            
            $table->string('batas_zona'); // Nama zona/wilayah
            $table->bigInteger('harga')->default(0); // Biaya zona
            $table->string('bukti')->nullable(); // Path gambar bukti
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batas_zonas');
    }
};
