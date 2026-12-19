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
        // Make service_history_id nullable in service_parts
        // Reason: With new split system (1 PO = 1 item), ServicePart is created immediately
        // before ServiceHistory exists, linked only to PurchaseOrder initially
        
        if (Schema::hasTable('service_parts')) {
            // Check if column exists and is NOT NULL
            $column = DB::select("SHOW COLUMNS FROM service_parts WHERE Field = 'service_history_id'");
            
            if (!empty($column) && $column[0]->Null === 'NO') {
                // Column exists and is NOT NULL, make it nullable
                DB::statement("ALTER TABLE service_parts MODIFY COLUMN service_history_id BIGINT UNSIGNED NULL");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to NOT NULL (but only if safe - no NULL values exist)
        if (Schema::hasTable('service_parts')) {
            $nullCount = DB::table('service_parts')->whereNull('service_history_id')->count();
            
            if ($nullCount === 0) {
                // Safe to revert
                DB::statement("ALTER TABLE service_parts MODIFY COLUMN service_history_id BIGINT UNSIGNED NOT NULL");
            } else {
                \Log::warning("Cannot revert service_history_id to NOT NULL: {$nullCount} NULL values exist");
            }
        }
    }
};
