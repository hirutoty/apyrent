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
        // ALTER invoice_periodes table
        Schema::table('invoice_periodes', function (Blueprint $table) {
            // Add new columns only if they don't exist
            if (!Schema::hasColumn('invoice_periodes', 'periode_name')) {
                $table->string('periode_name')->nullable()->after('invoice_id');
            }
            
            if (!Schema::hasColumn('invoice_periodes', 'status')) {
                $table->enum('status', ['active', 'paid', 'cancelled'])->default('active')->after('periode_akhir');
            }
        });

        // Rename columns in invoice_periodes (do this separately to avoid conflicts)
        if (Schema::hasColumn('invoice_periodes', 'periode_awal') && !Schema::hasColumn('invoice_periodes', 'start_date')) {
            Schema::table('invoice_periodes', function (Blueprint $table) {
                $table->renameColumn('periode_awal', 'start_date');
            });
        }
        
        if (Schema::hasColumn('invoice_periodes', 'periode_akhir') && !Schema::hasColumn('invoice_periodes', 'end_date')) {
            Schema::table('invoice_periodes', function (Blueprint $table) {
                $table->renameColumn('periode_akhir', 'end_date');
            });
        }

        // ALTER invoice_remaks table
        Schema::table('invoice_remaks', function (Blueprint $table) {
            // Add new columns only if they don't exist
            if (!Schema::hasColumn('invoice_remaks', 'description')) {
                $table->text('description')->nullable()->after(Schema::hasColumn('invoice_remaks', 'remaks') ? 'remaks' : 'item_name');
            }
            
            if (!Schema::hasColumn('invoice_remaks', 'subtotal')) {
                $table->decimal('subtotal', 15, 2)->default(0)->after('price');
            }
        });

        // Rename column in invoice_remaks only if needed
        if (Schema::hasColumn('invoice_remaks', 'remaks') && !Schema::hasColumn('invoice_remaks', 'item_name')) {
            Schema::table('invoice_remaks', function (Blueprint $table) {
                $table->renameColumn('remaks', 'item_name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse invoice_remaks
        Schema::table('invoice_remaks', function (Blueprint $table) {
            $table->renameColumn('item_name', 'remaks');
        });

        Schema::table('invoice_remaks', function (Blueprint $table) {
            $table->dropColumn(['description', 'subtotal']);
        });

        // Reverse invoice_periodes
        Schema::table('invoice_periodes', function (Blueprint $table) {
            $table->renameColumn('start_date', 'periode_awal');
            $table->renameColumn('end_date', 'periode_akhir');
        });

        Schema::table('invoice_periodes', function (Blueprint $table) {
            $table->dropColumn(['periode_name', 'status']);
        });
    }
};
