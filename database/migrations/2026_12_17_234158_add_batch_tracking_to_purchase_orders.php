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
        Schema::table('purchase_orders', function (Blueprint $table) {
            // Add batch_id for tracking POs from same submission (if not exists)
            if (!Schema::hasColumn('purchase_orders', 'batch_id')) {
                $table->string('batch_id', 50)->nullable()->after('po_id');
                $table->index('batch_id');
            }
            
            // Drop total_barang - not relevant anymore (1 PO = 1 item)
            if (Schema::hasColumn('purchase_orders', 'total_barang')) {
                $table->dropColumn('total_barang');
            }
            
            // Add linked record reference (bi-directional) if not exists
            if (!Schema::hasColumn('purchase_orders', 'linked_record_id')) {
                $table->unsignedBigInteger('linked_record_id')->nullable()->after('pembayaran_id');
            }
            if (!Schema::hasColumn('purchase_orders', 'linked_record_type')) {
                $table->string('linked_record_type', 100)->nullable()->after('linked_record_id');
            }
            
            // Add index if not exists
            $indexes = collect(DB::select("SHOW INDEX FROM purchase_orders WHERE Key_name = 'idx_po_linked_record'"));
            if ($indexes->isEmpty()) {
                $table->index(['linked_record_type', 'linked_record_id'], 'idx_po_linked_record');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropIndex('purchase_orders_batch_id_index');
            $table->dropColumn('batch_id');
            
            $table->integer('total_barang')->nullable();
            
            $table->dropIndex('idx_po_linked_record');
            $table->dropColumn(['linked_record_id', 'linked_record_type']);
        });
    }
};
