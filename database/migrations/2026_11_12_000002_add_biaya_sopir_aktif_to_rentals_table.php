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
            $table->boolean('biaya_sopir_aktif')
                  ->default(true)
                  ->after('status_pembookingan')
                  ->comment('Toggle untuk aktifkan input biaya sopir tambahan (bensin,tol,parkir,makan) - khusus untuk EXCLUDE');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn('biaya_sopir_aktif');
        });
    }
};
