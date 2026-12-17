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
        // Add purchase_order_id column to all linked record tables if not exists
        // Foreign key references purchase_orders.id (auto increment), not po_id (VARCHAR)
        
        $tables = [
            'gps_kendaraan',
            'pajak_kendaraans',
            'asuransi_kendaraan',
            'kir',
            'stnk',
            'service_history',
            'service_asuransi',
            'service_incidents'
        ];
        
        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            
            // Add column if not exists
            if (!Schema::hasColumn($tableName, 'purchase_order_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    // Add after pembayaran_id if exists, otherwise just add
                    if (Schema::hasColumn($tableName, 'pembayaran_id')) {
                        $table->unsignedBigInteger('purchase_order_id')->nullable()->after('pembayaran_id');
                    } else {
                        $table->unsignedBigInteger('purchase_order_id')->nullable();
                    }
                });
            }
            
            // Check if foreign key exists
            $fkExists = collect(DB::select("
                SELECT CONSTRAINT_NAME 
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = ? 
                AND COLUMN_NAME = 'purchase_order_id'
                AND REFERENCED_TABLE_NAME = 'purchase_orders'
            ", [$tableName]))->isNotEmpty();
            
            // Add foreign key if not exists
            if (!$fkExists) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreign('purchase_order_id')
                        ->references('id')
                        ->on('purchase_orders')
                        ->onDelete('set null');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'gps_kendaraan',
            'pajak_kendaraans',
            'asuransi_kendaraan',
            'kir',
            'stnk',
            'service_history',
            'service_asuransi',
            'service_incidents'
        ];
        
        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            
            if (Schema::hasColumn($tableName, 'purchase_order_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    // Drop foreign key first
                    $table->dropForeign(['purchase_order_id']);
                    // Then drop column
                    $table->dropColumn('purchase_order_id');
                });
            }
        }
    }
};
