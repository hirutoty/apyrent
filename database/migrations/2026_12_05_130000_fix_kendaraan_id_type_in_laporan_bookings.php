<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cek apakah kolom ada dan tipe datanya salah
        if (Schema::hasColumn('laporan_bookings', 'kendaraan_id')) {
            Schema::table('laporan_bookings', function (Blueprint $table) {
                // Cek apakah foreign key ada di information_schema sebelum di-drop
                $foreignExists = DB::select("
                    SELECT CONSTRAINT_NAME
                    FROM information_schema.TABLE_CONSTRAINTS
                    WHERE TABLE_SCHEMA = DATABASE()
                      AND TABLE_NAME = 'laporan_bookings'
                      AND CONSTRAINT_NAME = 'laporan_bookings_kendaraan_id_foreign'
                      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
                ");

                if (!empty($foreignExists)) {
                    $table->dropForeign(['kendaraan_id']);
                }

                // Drop kolom lama
                $table->dropColumn('kendaraan_id');
            });
            
            // Tambah ulang dengan tipe data yang benar
            Schema::table('laporan_bookings', function (Blueprint $table) {
                $table->unsignedBigInteger('kendaraan_id')->nullable()->after('rental_id');
                $table->foreign('kendaraan_id')->references('id')->on('kendaraan')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_bookings', function (Blueprint $table) {
            $table->dropForeign(['kendaraan_id']);
            $table->dropColumn('kendaraan_id');
        });
    }
};
