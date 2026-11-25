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
        // Add PPN rekening fields to invoices table (check if not exists)
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'nama_bank_ppn')) {
                $table->string('nama_bank_ppn')->nullable()->after('pph');
            }
            if (!Schema::hasColumn('invoices', 'no_rekening_ppn')) {
                $table->string('no_rekening_ppn')->nullable()->after('nama_bank_ppn');
            }
            if (!Schema::hasColumn('invoices', 'nama_pemilik_ppn')) {
                $table->string('nama_pemilik_ppn')->nullable()->after('no_rekening_ppn');
            }
        });

        // Add PPN rekening fields to rentals table (check if not exists)
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'nama_bank_ppn')) {
                $table->string('nama_bank_ppn')->nullable()->after('pph');
            }
            if (!Schema::hasColumn('rentals', 'no_rekening_ppn')) {
                $table->string('no_rekening_ppn')->nullable()->after('nama_bank_ppn');
            }
            if (!Schema::hasColumn('rentals', 'nama_pemilik_ppn')) {
                $table->string('nama_pemilik_ppn')->nullable()->after('no_rekening_ppn');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['nama_bank_ppn', 'no_rekening_ppn', 'nama_pemilik_ppn']);
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['nama_bank_ppn', 'no_rekening_ppn', 'nama_pemilik_ppn']);
        });
    }
};
