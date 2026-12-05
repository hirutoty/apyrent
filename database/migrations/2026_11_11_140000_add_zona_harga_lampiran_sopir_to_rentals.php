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
            $table->string('zona')->nullable()->after('status_sopir');
            $table->integer('harga')->nullable()->after('zona');
            $table->json('lampiran_sopir')->nullable()->after('lampiran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['zona', 'harga', 'lampiran_sopir']);
        });
    }
};
