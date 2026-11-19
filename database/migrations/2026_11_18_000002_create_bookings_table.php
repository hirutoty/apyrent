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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke rental
            $table->foreignId('rental_id')
                ->constrained('rentals')
                ->cascadeOnDelete();
            
            $table->string('no_rental')->index();
            
            // ═══════════════════════════════════════════════════════════
            // RINGKASAN BIAYA
            // ═══════════════════════════════════════════════════════════
            
            // Biaya dasar
            $table->bigInteger('biaya_kendaraan')->default(0)->comment('Biaya sewa kendaraan dasar');
            $table->bigInteger('biaya_driver')->default(0)->comment('Total biaya driver/sopir');
            $table->bigInteger('biaya_tambahan')->default(0)->comment('Biaya tambahan lainnya');
            
            // Pajak (PPN & PPH)
            $table->decimal('ppn_persen', 5, 2)->default(0)->comment('PPN dalam persen (%)');
            $table->decimal('pph_persen', 5, 2)->default(0)->comment('PPH dalam persen (%)');
            $table->bigInteger('ppn_nominal')->default(0)->comment('Nominal PPN yang ditambahkan');
            $table->bigInteger('pph_nominal')->default(0)->comment('Nominal PPH yang dikurangkan');
            
            // Total dan pembayaran
            $table->bigInteger('subtotal')->default(0)->comment('Subtotal sebelum pajak');
            $table->bigInteger('total_biaya')->default(0)->comment('Total akhir setelah PPN dan PPH');
            $table->bigInteger('nominal_dp')->nullable()->comment('Nominal Down Payment');
            $table->bigInteger('nominal_pelunasan')->nullable()->comment('Nominal Pelunasan');
            $table->bigInteger('sisa_tagihan')->default(0)->comment('Sisa yang belum dibayar');
            
            // ═══════════════════════════════════════════════════════════
            // PEMBAYARAN & DOKUMEN
            // ═══════════════════════════════════════════════════════════
            
            // Metode & Jenis Pembayaran
            $table->enum('metode_pembayaran', ['tunai', 'transfer'])->nullable()->comment('Metode pembayaran');
            $table->enum('jenis_pembayaran', ['lunas', 'dp'])->nullable()->comment('Jenis pembayaran: Lunas atau DP');
            
            // Upload Files - Bukti Pembayaran
            $table->string('bukti_lunas')->nullable()->comment('File bukti pembayaran lunas');
            $table->string('bukti_dp')->nullable()->comment('File bukti DP');
            $table->string('bukti_pelunasan')->nullable()->comment('File bukti pelunasan (untuk DP)');
            
            // Upload Files - Dokumen Rental
            $table->string('invoice')->nullable()->comment('File invoice');
            $table->string('kelayakan')->nullable()->comment('File surat kelayakan');
            
            // Status
            $table->enum('status_pembayaran', ['belum_bayar', 'dp', 'lunas'])->default('belum_bayar')->comment('Status pembayaran');
            $table->enum('status_dokumen', ['belum_lengkap', 'lengkap'])->default('belum_lengkap')->comment('Status kelengkapan dokumen');
            
            // ═══════════════════════════════════════════════════════════
            // METADATA
            // ═══════════════════════════════════════════════════════════
            
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->comment('User yang membuat/update booking');
            $table->text('catatan')->nullable()->comment('Catatan tambahan');
            
            $table->timestamps();
            
            // Indexes
            $table->index(['rental_id', 'no_rental']);
            $table->index('status_pembayaran');
            $table->index('status_dokumen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
