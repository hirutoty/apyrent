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
        Schema::table('pembayarans', function (Blueprint $table) {
            // Add linked record reference (bi-directional) if not exists
            if (!Schema::hasColumn('pembayarans', 'linked_record_id')) {
                $table->unsignedBigInteger('linked_record_id')->nullable()->after('target_id');
            }
            if (!Schema::hasColumn('pembayarans', 'linked_record_type')) {
                $table->string('linked_record_type', 100)->nullable()->after('linked_record_id');
            }
            
            // Add index if not exists
            $indexes = collect(DB::select("SHOW INDEX FROM pembayarans WHERE Key_name = 'idx_pembayaran_linked_record'"));
            if ($indexes->isEmpty()) {
                $table->index(['linked_record_type', 'linked_record_id'], 'idx_pembayaran_linked_record');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropIndex('idx_pembayaran_linked_record');
            $table->dropColumn(['linked_record_id', 'linked_record_type']);
        });
    }
};
