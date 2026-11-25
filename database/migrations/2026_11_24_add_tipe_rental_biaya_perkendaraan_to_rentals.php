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
            // Tambah kolom tipe_rental (harian, bulanan, tahunan)
            $table->string('tipe_rental', 20)->nullable()->after('kendaraan_id');
            
            // Tambah kolom biaya_perkendaraan (rate per periode, editable)
            $table->decimal('biaya_perkendaraan', 15, 2)->nullable()->after('tipe_rental');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['tipe_rental', 'biaya_perkendaraan']);
        });
    }
};
