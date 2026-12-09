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
        Schema::table('rentals', function (Blueprint $table) {
            // Change bukti_tf_sopir from VARCHAR(255) to TEXT to support multiple file paths
            $table->text('bukti_tf_sopir')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            // Revert back to VARCHAR(255)
            $table->string('bukti_tf_sopir', 255)->nullable()->change();
        });
    }
};
