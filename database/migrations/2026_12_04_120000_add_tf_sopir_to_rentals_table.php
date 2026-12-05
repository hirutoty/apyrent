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
            $table->decimal('tf_sopir', 15, 2)->nullable()->after('total_biaya_sopir');
            $table->string('bukti_tf_sopir')->nullable()->after('tf_sopir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['tf_sopir', 'bukti_tf_sopir']);
        });
    }
};
