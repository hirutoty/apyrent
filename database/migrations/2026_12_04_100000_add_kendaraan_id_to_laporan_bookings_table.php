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
        Schema::table('laporan_bookings', function (Blueprint $table) {
            // ✅ Cek dulu apakah kolom sudah ada
            if (!Schema::hasColumn('laporan_bookings', 'kendaraan_id')) {
                // Gunakan unsignedBigInteger untuk kompatibilitas dengan tabel kendaraan
                $table->unsignedBigInteger('kendaraan_id')->nullable()->after('rental_id');
                $table->foreign('kendaraan_id')->references('id')->on('kendaraan')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_bookings', function (Blueprint $table) {
            // Cek apakah kolom ada sebelum drop foreign key
            if (Schema::hasColumn('laporan_bookings', 'kendaraan_id')) {
                // Drop foreign key dengan nama yang benar
                $table->dropForeign(['kendaraan_id']);
                $table->dropColumn('kendaraan_id');
            }
        });
    }
};
