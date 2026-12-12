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
        // Update serahterima_book
        Schema::table('serahterima_book', function (Blueprint $table) {
            // Drop old catatan column if exists
            if (Schema::hasColumn('serahterima_book', 'catatan')) {
                $table->dropColumn('catatan');
            }
        });
        
        Schema::table('serahterima_book', function (Blueprint $table) {
            // Add new columns if not exists
            if (!Schema::hasColumn('serahterima_book', 'catatan_keluar')) {
                $table->text('catatan_keluar')->nullable()->after('no_telp');
            }
            if (!Schema::hasColumn('serahterima_book', 'catatan_masuk')) {
                $table->text('catatan_masuk')->nullable()->after('catatan_keluar');
            }
        });

        // Update serahterima_kontrak
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            // Drop old catatan column if exists
            if (Schema::hasColumn('serahterima_kontrak', 'catatan')) {
                $table->dropColumn('catatan');
            }
        });
        
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            // Add new columns if not exists
            if (!Schema::hasColumn('serahterima_kontrak', 'catatan_keluar')) {
                $table->text('catatan_keluar')->nullable()->after('no_telp');
            }
            if (!Schema::hasColumn('serahterima_kontrak', 'catatan_masuk')) {
                $table->text('catatan_masuk')->nullable()->after('catatan_keluar');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore serahterima_book
        Schema::table('serahterima_book', function (Blueprint $table) {
            // Drop new columns if exist
            if (Schema::hasColumn('serahterima_book', 'catatan_keluar')) {
                $table->dropColumn('catatan_keluar');
            }
            if (Schema::hasColumn('serahterima_book', 'catatan_masuk')) {
                $table->dropColumn('catatan_masuk');
            }
        });
        
        Schema::table('serahterima_book', function (Blueprint $table) {
            // Restore old catatan column if not exists
            if (!Schema::hasColumn('serahterima_book', 'catatan')) {
                $table->text('catatan')->nullable()->after('no_telp');
            }
        });

        // Restore serahterima_kontrak
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            // Drop new columns if exist
            if (Schema::hasColumn('serahterima_kontrak', 'catatan_keluar')) {
                $table->dropColumn('catatan_keluar');
            }
            if (Schema::hasColumn('serahterima_kontrak', 'catatan_masuk')) {
                $table->dropColumn('catatan_masuk');
            }
        });
        
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            // Restore old catatan column if not exists
            if (!Schema::hasColumn('serahterima_kontrak', 'catatan')) {
                $table->text('catatan')->nullable()->after('no_telp');
            }
        });
    }
};
