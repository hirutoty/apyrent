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
        // Add purchase_order_id to service_parts table (missed in previous migration)
        if (Schema::hasTable('service_parts') && !Schema::hasColumn('service_parts', 'purchase_order_id')) {
            Schema::table('service_parts', function (Blueprint $table) {
                // Add after pembayaran_id if exists
                if (Schema::hasColumn('service_parts', 'pembayaran_id')) {
                    $table->unsignedBigInteger('purchase_order_id')->nullable()->after('pembayaran_id');
                } else {
                    $table->unsignedBigInteger('purchase_order_id')->nullable();
                }
            });
            
            // Check if foreign key exists
            $fkExists = collect(DB::select("
                SELECT CONSTRAINT_NAME 
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'service_parts' 
                AND COLUMN_NAME = 'purchase_order_id'
                AND REFERENCED_TABLE_NAME = 'purchase_orders'
            "))->isNotEmpty();
            
            // Add foreign key if not exists
            if (!$fkExists) {
                Schema::table('service_parts', function (Blueprint $table) {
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
        if (Schema::hasTable('service_parts') && Schema::hasColumn('service_parts', 'purchase_order_id')) {
            Schema::table('service_parts', function (Blueprint $table) {
                // Drop foreign key first
                $table->dropForeign(['purchase_order_id']);
                // Then drop column
                $table->dropColumn('purchase_order_id');
            });
        }
    }
};
