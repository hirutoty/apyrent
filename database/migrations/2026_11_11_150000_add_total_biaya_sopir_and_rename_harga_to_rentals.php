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
            // Tambah kolom total_biaya_sopir (auto-calculated dari bensin+tol+parkir+makan)
            $table->bigInteger('total_biaya_sopir')->default(0)->after('uang_makan');
            
            // Rename kolom harga → harga_zona
            $table->renameColumn('harga', 'harga_zona');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn('total_biaya_sopir');
            $table->renameColumn('harga_zona', 'harga');
        });
    }
};
