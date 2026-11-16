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
        Schema::table('rentals', function (Blueprint $table) {
            // Ubah metode_pembayaran dan jenis_pembayaran jadi nullable
            $table->enum('metode_pembayaran', ['tunai', 'transfer'])->nullable()->change();
            $table->enum('jenis_pembayaran', ['lunas', 'dp'])->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            // Kembalikan ke default
            $table->enum('metode_pembayaran', ['tunai', 'transfer'])->default('transfer')->change();
            $table->enum('jenis_pembayaran', ['lunas', 'dp'])->default('lunas')->change();
        });
    }
};
