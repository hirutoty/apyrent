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
        Schema::create('sopir_keluargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sopir_id')->constrained('sopirs')->onDelete('cascade');
            $table->string('nama_keluarga');
            $table->string('hubungan_keluarga'); // Istri, Anak, Orang Tua, Saudara, dll
            $table->enum('jk_keluarga', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('nik', 20)->nullable();
            $table->string('no_hp', 50)->nullable();
            $table->text('alamat_keluarga')->nullable();
            $table->json('file_attachments')->nullable(); // Multiple files per anggota keluarga
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sopir_keluargas');
    }
};
