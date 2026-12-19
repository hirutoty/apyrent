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
        // Rename member_id to pelanggan_id di tabel rentals
        Schema::table('rentals', function (Blueprint $table) {
            $table->renameColumn('member_id', 'pelanggan_id');
        });

        // Rename member_id to pelanggan_id di tabel virtual_accounts
        Schema::table('virtual_accounts', function (Blueprint $table) {
            $table->renameColumn('member_id', 'pelanggan_id');
        });

        // Rename member_id to pelanggan_id di tabel aging_ars
        Schema::table('aging_ars', function (Blueprint $table) {
            $table->renameColumn('member_id', 'pelanggan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan pelanggan_id ke member_id di tabel rentals
        Schema::table('rentals', function (Blueprint $table) {
            $table->renameColumn('pelanggan_id', 'member_id');
        });

        // Kembalikan pelanggan_id ke member_id di tabel virtual_accounts
        Schema::table('virtual_accounts', function (Blueprint $table) {
            $table->renameColumn('pelanggan_id', 'member_id');
        });

        // Kembalikan pelanggan_id ke member_id di tabel aging_ars
        Schema::table('aging_ars', function (Blueprint $table) {
            $table->renameColumn('pelanggan_id', 'member_id');
        });
    }
};
