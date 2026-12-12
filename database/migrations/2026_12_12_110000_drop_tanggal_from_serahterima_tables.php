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
        // Drop tanggal column from serahterima_book
        Schema::table('serahterima_book', function (Blueprint $table) {
            $table->dropColumn('tanggal');
        });

        // Drop tanggal column from serahterima_kontrak
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            $table->dropColumn('tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore tanggal column to serahterima_book
        Schema::table('serahterima_book', function (Blueprint $table) {
            $table->date('tanggal')->nullable()->after('id_rental');
        });

        // Restore tanggal column to serahterima_kontrak
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            $table->date('tanggal')->nullable()->after('id_rental');
        });
    }
};
