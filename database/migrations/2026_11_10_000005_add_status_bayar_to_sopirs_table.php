<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sopirs', function (Blueprint $table) {
            // Tambah status_bayar jika belum ada
            if (!Schema::hasColumn('sopirs', 'status_bayar')) {
                $table->enum('status_bayar', ['lunas', 'belum'])->default('lunas')->after('status_kerja');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sopirs', function (Blueprint $table) {
            if (Schema::hasColumn('sopirs', 'status_bayar')) {
                $table->dropColumn('status_bayar');
            }
        });
    }
};
