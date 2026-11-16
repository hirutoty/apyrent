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
        Schema::table('sopirs', function (Blueprint $table) {
            // Rename status_kerja menjadi status_aktif
            $table->renameColumn('status_kerja', 'status_aktif');
        });
        
        // Setelah rename, ubah tipe enum-nya
        Schema::table('sopirs', function (Blueprint $table) {
            // Ubah enum status_aktif
            DB::statement("ALTER TABLE sopirs MODIFY COLUMN status_aktif ENUM('aktif', 'free', 'nonaktif') DEFAULT 'free'");
            
            // Tambah kolom status_kerja baru
            $table->enum('status_kerja', ['on-call', 'freelance', 'probation', 'permanent', 'contract'])
                ->default('on-call')
                ->after('status_aktif');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sopirs', function (Blueprint $table) {
            // Hapus kolom status_kerja baru
            $table->dropColumn('status_kerja');
        });
        
        Schema::table('sopirs', function (Blueprint $table) {
            // Rename kembali status_aktif ke status_kerja
            $table->renameColumn('status_aktif', 'status_kerja');
        });
        
        // Kembalikan enum status_kerja ke nilai lama
        Schema::table('sopirs', function (Blueprint $table) {
            DB::statement("ALTER TABLE sopirs MODIFY COLUMN status_kerja ENUM('aktif', 'free') DEFAULT 'free'");
        });
    }
};
