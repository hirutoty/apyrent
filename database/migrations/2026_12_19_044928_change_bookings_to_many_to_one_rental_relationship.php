<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * TUJUAN: Mengubah relasi Rental-Booking dari 1:1 menjadi Many:1
     * - Hapus foreign key rental_id (tidak diperlukan lagi)
     * - Tetap gunakan no_rental untuk grouping multiple rentals
     * - Data lama tetap aman, hanya struktur yang berubah
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Drop foreign key constraint dan kolom rental_id
            // Sekarang booking tidak lagi tied ke satu rental, tapi ke no_rental
            $table->dropForeign(['rental_id']);
            $table->dropColumn('rental_id');
            
            // Pastikan no_rental memiliki index untuk performa query
            // Index ini sudah ada di migration sebelumnya, tapi kita pastikan
            if (!Schema::hasColumn('bookings', 'no_rental')) {
                $table->string('no_rental')->index()->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     * 
     * ROLLBACK: Kembalikan ke struktur 1:1 (hanya untuk emergency)
     * Note: Ini akan error jika ada booking dengan multiple rentals
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Tambahkan kembali rental_id
            $table->foreignId('rental_id')
                ->after('id')
                ->constrained('rentals')
                ->cascadeOnDelete();
        });
    }
};
