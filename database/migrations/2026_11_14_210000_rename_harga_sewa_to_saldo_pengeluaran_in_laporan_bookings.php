<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Rename columns using raw SQL (works without doctrine/dbal)
        DB::statement('ALTER TABLE laporan_bookings CHANGE harga_sewa saldo DECIMAL(15,2) NOT NULL');
        DB::statement('ALTER TABLE laporan_bookings CHANGE total_harga_sewa pengeluaran DECIMAL(15,2) NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert column names
        DB::statement('ALTER TABLE laporan_bookings CHANGE saldo harga_sewa DECIMAL(15,2) NOT NULL');
        DB::statement('ALTER TABLE laporan_bookings CHANGE pengeluaran total_harga_sewa DECIMAL(15,2) NOT NULL');
    }
};
