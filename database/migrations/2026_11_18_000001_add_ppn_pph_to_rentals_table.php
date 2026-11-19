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
            // PPN dan PPH dalam persentase (misal: 11.00 untuk 11%)
            // Menggunakan decimal(5,2) untuk support nilai seperti 11.50%, maksimal 999.99%
            $table->decimal('ppn', 5, 2)->nullable()->after('total_biaya')->comment('PPN dalam persen (%)');
            $table->decimal('pph', 5, 2)->nullable()->after('ppn')->comment('PPH dalam persen (%)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['ppn', 'pph']);
        });
    }
};
