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
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('id_penawaran')->nullable()->after('rental_id');
            
            // Optional: Add foreign key constraint
            $table->foreign('id_penawaran')
                ->references('id')
                ->on('inv_penawarans')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['id_penawaran']);
            $table->dropColumn('id_penawaran');
        });
    }
};
