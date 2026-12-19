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
        Schema::table('pelanggans', function (Blueprint $table) {
            // =====================================
            // 1. RELASI
            // =====================================
            $table->unsignedBigInteger('company_id')->nullable()->after('id');
            $table->unsignedBigInteger('branch_id')->nullable()->after('company_id');
            $table->unsignedBigInteger('user_id')->nullable()->after('branch_id');

            // =====================================
            // 2. IDENTITAS PELANGGAN
            // =====================================
            $table->string('kode_customer')->unique()->nullable()->after('user_id');
            $table->string('nama_panggilan')->nullable()->after('nama_pelanggan');
            $table->string('nama_perusahaan')->nullable()->after('nama_panggilan');
            $table->string('jabatan')->nullable()->after('nama_perusahaan');

            // =====================================
            // 3. DOKUMEN IDENTITAS
            // =====================================
            $table->text('id_card')->nullable()->after('no_ktp');          // scan KTP
            $table->text('sim')->nullable()->after('id_card');              // scan SIM
            $table->text('npwp')->nullable()->after('sim');                 // scan NPWP
            $table->text('foto_dengan_ktp')->nullable()->after('npwp');     // selfie dengan KTP
            $table->text('kk')->nullable()->after('foto_dengan_ktp');       // scan KK
            $table->text('copy_pbb')->nullable()->after('kk');              // scan PBB
            $table->text('surat_sewa_tempat')->nullable()->after('copy_pbb');
            $table->text('copy_rekening_listrik')->nullable()->after('surat_sewa_tempat');
            
            // Dokumen khusus badan usaha
            $table->string('nib')->nullable()->after('copy_rekening_listrik');
            $table->string('nomor_akta')->nullable()->after('nib');
            $table->string('nomor_siup')->nullable()->after('nomor_akta');
            $table->string('nomor_nib')->nullable()->after('nomor_siup');

            // =====================================
            // 4. KONTAK
            // =====================================
            $table->string('no_whatsapp', 25)->nullable()->after('kontak_pelanggan');
            $table->string('website')->nullable()->after('email_pelanggan');

            // =====================================
            // 5. ALAMAT
            // =====================================
            $table->unsignedBigInteger('province_id')->nullable()->after('alamat');
            $table->unsignedBigInteger('city_id')->nullable()->after('province_id');
            $table->string('kode_pos', 10)->nullable()->after('city_id');
            $table->string('negara')->default('Indonesia')->after('kode_pos');

            // =====================================
            // 6. INFORMASI KEUANGAN
            // =====================================
            $table->decimal('limit_kredit', 18, 2)->default(0)->nullable()->after('negara');
            $table->decimal('saldo_piutang', 18, 2)->default(0)->nullable()->after('limit_kredit');
            $table->unsignedInteger('termin_pembayaran')->default(0)->nullable()->after('saldo_piutang');
            $table->enum('metode_pembayaran', [
                'cash',
                'transfer',
                'tempo',
                'kartu',
                'lainnya',
            ])->default('cash')->nullable()->after('termin_pembayaran');

            // =====================================
            // 7. INFORMASI TAMBAHAN
            // =====================================
            $table->string('sumber_customer')->nullable()->after('metode_pembayaran');
            $table->text('catatan')->nullable()->after('sumber_customer');
            $table->text('dokumen_tambahan')->nullable()->after('catatan');

            // =====================================
            // 8. STATUS
            // =====================================
            $table->enum('status', [
                'aktif',
                'nonaktif',
                'blacklist',
            ])->default('aktif')->after('dokumen_tambahan');
        });

        // =====================================
        // 9. MODIFY EXISTING COLUMN
        // Tambah pilihan di jenis_pelanggan
        // =====================================
        DB::statement("ALTER TABLE pelanggans MODIFY COLUMN jenis_pelanggan ENUM('perorangan', 'perusahaan', 'instansi', 'pemerintah', 'lainnya') DEFAULT 'perorangan'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            // Drop kolom yang ditambahkan (reverse order)
            $table->dropColumn([
                'status',
                'dokumen_tambahan',
                'catatan',
                'sumber_customer',
                'metode_pembayaran',
                'termin_pembayaran',
                'saldo_piutang',
                'limit_kredit',
                'negara',
                'kode_pos',
                'city_id',
                'province_id',
                'website',
                'no_whatsapp',
                'nomor_nib',
                'nomor_siup',
                'nomor_akta',
                'nib',
                'copy_rekening_listrik',
                'surat_sewa_tempat',
                'copy_pbb',
                'kk',
                'foto_dengan_ktp',
                'npwp',
                'sim',
                'id_card',
                'jabatan',
                'nama_perusahaan',
                'nama_panggilan',
                'kode_customer',
                'user_id',
                'branch_id',
                'company_id',
            ]);
        });

        // Kembalikan jenis_pelanggan ke enum awal
        DB::statement("ALTER TABLE pelanggans MODIFY COLUMN jenis_pelanggan ENUM('perorangan', 'perusahaan') DEFAULT 'perorangan'");
    }
};
