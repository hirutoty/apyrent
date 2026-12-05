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
        Schema::table('inv_penawarans', function (Blueprint $table) {
            // ✅ Cek dulu apakah kolom sudah ada
            if (!Schema::hasColumn('inv_penawarans', 'grand_total')) {
                // Menambahkan kolom grand_total setelah kolom total
                // grand_total = sum of (price × qty × durasi) dari semua items
                $table->decimal('grand_total', 15, 2)->nullable()->after('total');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inv_penawarans', function (Blueprint $table) {
            $table->dropColumn('grand_total');
        });
    }
};
