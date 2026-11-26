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
        Schema::create('sopirs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 50)->nullable();
            $table->string('nama_bank')->nullable();
            $table->string('no_rekening')->nullable();
            
            // Status bayar untuk rental tertentu akan di tabel pembayaran_sopir
            // Status kerja otomatis dari relasi rental
            $table->enum('status_kerja', ['aktif', 'free'])->default('free');
            
            $table->text('file_attachments')->nullable(); // JSON untuk multiple files
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sopirs');
    }
};
