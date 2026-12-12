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
        // Add fields to serahterima_book
        Schema::table('serahterima_book', function (Blueprint $table) {
            $table->time('jam_keluar')->nullable()->after('tanggal');
            $table->time('jam_masuk')->nullable()->after('jam_keluar');
            $table->string('kondisi_kendaraan_masuk')->nullable()->after('jam_masuk');
            $table->string('kondisi_kendaraan_keluar')->nullable()->after('kondisi_kendaraan_masuk');
            $table->integer('kilometer_masuk')->nullable()->after('kondisi_kendaraan_keluar');
            $table->integer('kilometer_keluar')->nullable()->after('kilometer_masuk');
            $table->string('indikator_bbm_keluar')->nullable()->after('kilometer_keluar')->comment('Level BBM saat keluar (1/4, 1/2, 3/4, Full, Empty)');
            $table->string('indikator_bbm_masuk')->nullable()->after('indikator_bbm_keluar')->comment('Level BBM saat masuk (1/4, 1/2, 3/4, Full, Empty)');
            $table->string('nama_penerima_keluar')->nullable()->after('indikator_bbm_masuk');
            $table->string('nama_penerima_masuk')->nullable()->after('nama_penerima_keluar');
            $table->string('nama_penyerah_keluar')->nullable()->after('nama_penerima_masuk');
            $table->string('nama_penyerah_masuk')->nullable()->after('nama_penyerah_keluar');
            $table->string('no_telp')->nullable()->after('nama_penyerah_masuk');
            $table->date('tanggal_keluar')->nullable()->after('no_telp');
            $table->date('tanggal_masuk')->nullable()->after('tanggal_keluar');
            $table->text('catatan_masuk')->nullable()->after('file_keluar');
            $table->text('catatan_keluar')->nullable()->after('catatan_masuk');
        });

        // Add fields to serahterima_kontrak
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            $table->time('jam_keluar')->nullable()->after('tanggal');
            $table->time('jam_masuk')->nullable()->after('jam_keluar');
            $table->string('kondisi_kendaraan_masuk')->nullable()->after('jam_masuk');
            $table->string('kondisi_kendaraan_keluar')->nullable()->after('kondisi_kendaraan_masuk');
            $table->integer('kilometer_masuk')->nullable()->after('kondisi_kendaraan_keluar');
            $table->integer('kilometer_keluar')->nullable()->after('kilometer_masuk');
            $table->string('indikator_bbm_keluar')->nullable()->after('kilometer_keluar')->comment('Level BBM saat keluar (1/4, 1/2, 3/4, Full, Empty)');
            $table->string('indikator_bbm_masuk')->nullable()->after('indikator_bbm_keluar')->comment('Level BBM saat masuk (1/4, 1/2, 3/4, Full, Empty)');
            $table->string('nama_penerima_keluar')->nullable()->after('indikator_bbm_masuk');
            $table->string('nama_penerima_masuk')->nullable()->after('nama_penerima_keluar');
            $table->string('nama_penyerah_keluar')->nullable()->after('nama_penerima_masuk');
            $table->string('nama_penyerah_masuk')->nullable()->after('nama_penyerah_keluar');
            $table->string('no_telp')->nullable()->after('nama_penyerah_masuk');
            $table->date('tanggal_keluar')->nullable()->after('no_telp');
            $table->date('tanggal_masuk')->nullable()->after('tanggal_keluar');
            $table->text('catatan_masuk')->nullable()->after('file_keluar');
            $table->text('catatan_keluar')->nullable()->after('catatan_masuk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove fields from serahterima_book
        Schema::table('serahterima_book', function (Blueprint $table) {
            $table->dropColumn([
                'jam_keluar',
                'jam_masuk',
                'kondisi_kendaraan_masuk',
                'kondisi_kendaraan_keluar',
                'kilometer_masuk',
                'kilometer_keluar',
                'indikator_bbm_keluar',
                'indikator_bbm_masuk',
                'nama_penerima_keluar',
                'nama_penerima_masuk',
                'nama_penyerah_keluar',
                'nama_penyerah_masuk',
                'no_telp',
                'tanggal_keluar',
                'tanggal_masuk',
                'catatan_masuk',
                'catatan_keluar',
            ]);
        });

        // Remove fields from serahterima_kontrak
        Schema::table('serahterima_kontrak', function (Blueprint $table) {
            $table->dropColumn([
                'jam_keluar',
                'jam_masuk',
                'kondisi_kendaraan_masuk',
                'kondisi_kendaraan_keluar',
                'kilometer_masuk',
                'kilometer_keluar',
                'indikator_bbm_keluar',
                'indikator_bbm_masuk',
                'nama_penerima_keluar',
                'nama_penerima_masuk',
                'nama_penyerah_keluar',
                'nama_penyerah_masuk',
                'no_telp',
                'tanggal_keluar',
                'tanggal_masuk',
                'catatan_masuk',
                'catatan_keluar',
            ]);
        });
    }
};
