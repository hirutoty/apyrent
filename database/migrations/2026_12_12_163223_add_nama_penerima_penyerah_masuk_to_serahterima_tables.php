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
        // Add columns to serahterima_book table
        Schema::table('serahterima_book', function (Blueprint $table) {
            if (!Schema::hasColumn('serahterima_book', 'nama_penerima_masuk')) {
                $table->string('nama_penerima_masuk', 255)->nullable()->after('nama_penyerah_keluar');
            }
            if (!Schema::hasColumn('serahterima_book', 'nama_penyerah_masuk')) {
                $table->string('nama_penyerah_masuk', 255)->nullable()->after('nama_penerima_masuk');
            }
        });

        // Add columns to serahterima_kontrak table
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            if (!Schema::hasColumn('serahterima_kontrak', 'nama_penerima_masuk')) {
                $table->string('nama_penerima_masuk', 255)->nullable()->after('nama_penyerah_keluar');
            }
            if (!Schema::hasColumn('serahterima_kontrak', 'nama_penyerah_masuk')) {
                $table->string('nama_penyerah_masuk', 255)->nullable()->after('nama_penerima_masuk');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove columns from serahterima_book table
        Schema::table('serahterima_book', function (Blueprint $table) {
            if (Schema::hasColumn('serahterima_book', 'nama_penerima_masuk')) {
                $table->dropColumn('nama_penerima_masuk');
            }
            if (Schema::hasColumn('serahterima_book', 'nama_penyerah_masuk')) {
                $table->dropColumn('nama_penyerah_masuk');
            }
        });

        // Remove columns from serahterima_kontrak table
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            if (Schema::hasColumn('serahterima_kontrak', 'nama_penerima_masuk')) {
                $table->dropColumn('nama_penerima_masuk');
            }
            if (Schema::hasColumn('serahterima_kontrak', 'nama_penyerah_masuk')) {
                $table->dropColumn('nama_penyerah_masuk');
            }
        });
    }
};
