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
        // Update serahterima_book - Drop old columns
        Schema::table('serahterima_book', function (Blueprint $table) {
            if (Schema::hasColumn('serahterima_book', 'kondisi_kendaraan')) {
                $table->dropColumn('kondisi_kendaraan');
            }
            if (Schema::hasColumn('serahterima_book', 'kilometer')) {
                $table->dropColumn('kilometer');
            }
        });
        
        // Update serahterima_book - Add new columns
        Schema::table('serahterima_book', function (Blueprint $table) {
            if (!Schema::hasColumn('serahterima_book', 'kondisi_kendaraan_keluar')) {
                $table->text('kondisi_kendaraan_keluar')->nullable()->after('jam_masuk');
            }
            if (!Schema::hasColumn('serahterima_book', 'kondisi_kendaraan_masuk')) {
                $table->text('kondisi_kendaraan_masuk')->nullable()->after('kondisi_kendaraan_keluar');
            }
            if (!Schema::hasColumn('serahterima_book', 'kilometer_keluar')) {
                $table->integer('kilometer_keluar')->nullable()->after('kondisi_kendaraan_masuk');
            }
            if (!Schema::hasColumn('serahterima_book', 'kilometer_masuk')) {
                $table->integer('kilometer_masuk')->nullable()->after('kilometer_keluar');
            }
        });

        // Update serahterima_kontrak - Drop old columns
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            if (Schema::hasColumn('serahterima_kontrak', 'kondisi_kendaraan')) {
                $table->dropColumn('kondisi_kendaraan');
            }
            if (Schema::hasColumn('serahterima_kontrak', 'kilometer')) {
                $table->dropColumn('kilometer');
            }
        });
        
        // Update serahterima_kontrak - Add new columns
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            if (!Schema::hasColumn('serahterima_kontrak', 'kondisi_kendaraan_keluar')) {
                $table->text('kondisi_kendaraan_keluar')->nullable()->after('jam_masuk');
            }
            if (!Schema::hasColumn('serahterima_kontrak', 'kondisi_kendaraan_masuk')) {
                $table->text('kondisi_kendaraan_masuk')->nullable()->after('kondisi_kendaraan_keluar');
            }
            if (!Schema::hasColumn('serahterima_kontrak', 'kilometer_keluar')) {
                $table->integer('kilometer_keluar')->nullable()->after('kondisi_kendaraan_masuk');
            }
            if (!Schema::hasColumn('serahterima_kontrak', 'kilometer_masuk')) {
                $table->integer('kilometer_masuk')->nullable()->after('kilometer_keluar');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore serahterima_book - Drop new columns
        Schema::table('serahterima_book', function (Blueprint $table) {
            if (Schema::hasColumn('serahterima_book', 'kondisi_kendaraan_keluar')) {
                $table->dropColumn('kondisi_kendaraan_keluar');
            }
            if (Schema::hasColumn('serahterima_book', 'kondisi_kendaraan_masuk')) {
                $table->dropColumn('kondisi_kendaraan_masuk');
            }
            if (Schema::hasColumn('serahterima_book', 'kilometer_keluar')) {
                $table->dropColumn('kilometer_keluar');
            }
            if (Schema::hasColumn('serahterima_book', 'kilometer_masuk')) {
                $table->dropColumn('kilometer_masuk');
            }
        });
        
        // Restore serahterima_book - Add old columns
        Schema::table('serahterima_book', function (Blueprint $table) {
            if (!Schema::hasColumn('serahterima_book', 'kondisi_kendaraan')) {
                $table->text('kondisi_kendaraan')->nullable()->after('jam_masuk');
            }
            if (!Schema::hasColumn('serahterima_book', 'kilometer')) {
                $table->integer('kilometer')->nullable()->after('kondisi_kendaraan');
            }
        });

        // Restore serahterima_kontrak - Drop new columns
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            if (Schema::hasColumn('serahterima_kontrak', 'kondisi_kendaraan_keluar')) {
                $table->dropColumn('kondisi_kendaraan_keluar');
            }
            if (Schema::hasColumn('serahterima_kontrak', 'kondisi_kendaraan_masuk')) {
                $table->dropColumn('kondisi_kendaraan_masuk');
            }
            if (Schema::hasColumn('serahterima_kontrak', 'kilometer_keluar')) {
                $table->dropColumn('kilometer_keluar');
            }
            if (Schema::hasColumn('serahterima_kontrak', 'kilometer_masuk')) {
                $table->dropColumn('kilometer_masuk');
            }
        });
        
        // Restore serahterima_kontrak - Add old columns
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            if (!Schema::hasColumn('serahterima_kontrak', 'kondisi_kendaraan')) {
                $table->text('kondisi_kendaraan')->nullable()->after('jam_masuk');
            }
            if (!Schema::hasColumn('serahterima_kontrak', 'kilometer')) {
                $table->integer('kilometer')->nullable()->after('kondisi_kendaraan');
            }
        });
    }
};
