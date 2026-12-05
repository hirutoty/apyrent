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
        // Add no_rental column to inv_penawarans table
        if (!Schema::hasColumn('inv_penawarans', 'no_rental')) {
            Schema::table('inv_penawarans', function (Blueprint $table) {
                $table->string('no_rental', 255)->nullable()->after('id')->index();
            });
        }
        
        // Add no_rental column to inv_kontraks table
        if (!Schema::hasColumn('inv_kontraks', 'no_rental')) {
            Schema::table('inv_kontraks', function (Blueprint $table) {
                $table->string('no_rental', 255)->nullable()->after('penawaran_id')->index();
            });
        }

        // Add no_rental column to invoices table (if not exists - check first)
        if (!Schema::hasColumn('invoices', 'no_rental')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->string('no_rental', 255)->nullable()->after('kontrak_id')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inv_penawarans', function (Blueprint $table) {
            if (Schema::hasColumn('inv_penawarans', 'no_rental')) {
                $table->dropColumn('no_rental');
            }
        });
        
        Schema::table('inv_kontraks', function (Blueprint $table) {
            $table->dropColumn('no_rental');
        });

        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'no_rental')) {
                $table->dropColumn('no_rental');
            }
        });
    }
};
