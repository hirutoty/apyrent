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
        // Add new statuses to persetujuan enum in all relevant tables
        // New statuses: 'Menunggu Approve PO', 'Menunggu Approve Pembayaran'
        
        $tables = [
            'gps_kendaraan',
            'pajak_kendaraans',
            'asuransi_kendaraan',
            'kir',
            'service_parts',
            'service_asuransi',
            'service_incidents',
        ];
        
        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            
            // Check if column exists
            if (!Schema::hasColumn($table, 'persetujuan')) {
                continue;
            }
            
            // Modify enum to add new statuses
            DB::statement("
                ALTER TABLE `{$table}` 
                MODIFY COLUMN `persetujuan` ENUM(
                    'Pending',
                    'Menunggu Approve PO',
                    'Diajukan ke Pembayaran',
                    'Menunggu Approve Pembayaran',
                    'Disetujui',
                    'Ditolak',
                    'Ditolak Pembayaran'
                ) DEFAULT NULL
            ");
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
            'service_parts',
            'service_asuransi',
            'service_incidents',
        ];
        
        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            
            if (!Schema::hasColumn($table, 'persetujuan')) {
                continue;
            }
            
            // Remove new statuses (back to original)
            DB::statement("
                ALTER TABLE `{$table}` 
                MODIFY COLUMN `persetujuan` ENUM(
                    'Pending',
                    'Diajukan ke Pembayaran',
                    'Disetujui',
                    'Ditolak',
                    'Ditolak Pembayaran'
                ) DEFAULT NULL
            ");
        }
    }
};
