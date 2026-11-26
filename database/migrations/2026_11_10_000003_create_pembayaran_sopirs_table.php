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
        Schema::create('pembayaran_sopirs', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('sopir_id')
                ->constrained('sopirs')
                ->cascadeOnDelete();
            
            $table->foreignId('rental_id')
                ->constrained('rentals')
                ->cascadeOnDelete();
            
            // Data sopir (auto-filled dari sopir)
            $table->string('nama_sopir');
            $table->text('alamat')->nullable();
            $table->string('nama_bank')->nullable();
            $table->string('no_rekening')->nullable();
            
            // Pembayaran details
            $table->bigInteger('jumlah_bayar')->default(0);
            $table->string('bukti_transfer')->nullable(); // File path
            
            $table->enum('status', ['pending', 'terkirim', 'diterima'])
                ->default('terkirim');
            
            $table->date('tanggal_pembayaran')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_sopirs');
    }
};
