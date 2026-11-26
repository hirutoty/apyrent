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
            // Status kunci: lepas kunci atau dengan sopir
            $table->enum('status_kunci', ['lepas_kunci', 'dengan_sopir'])
                ->default('lepas_kunci')
                ->after('status');
            
            // Foreign key ke sopir (nullable karena bisa lepas kunci)
            $table->foreignId('sopir_id')
                ->nullable()
                ->after('status_kunci')
                ->constrained('sopirs')
                ->nullOnDelete();
            
            // Status pembayaran sopir
            $table->enum('status_sopir', ['lunas', 'belum'])
                ->default('belum')
                ->after('sopir_id');
            
            // Biaya-biaya untuk sopir (hanya berlaku jika dengan sopir)
            $table->bigInteger('biaya_bensin')->default(0)->after('status_sopir');
            $table->bigInteger('biaya_toll')->default(0)->after('biaya_bensin');
            $table->bigInteger('biaya_parkir')->default(0)->after('biaya_toll');
            $table->bigInteger('uang_makan')->default(0)->after('biaya_parkir');
            
            // Lampiran/attachment (JSON untuk multiple files)
            $table->text('lampiran')->nullable()->after('uang_makan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropForeign(['sopir_id']);
            $table->dropColumn([
                'status_kunci',
                'sopir_id',
                'status_sopir',
                'biaya_bensin',
                'biaya_toll',
                'biaya_parkir',
                'uang_makan',
                'lampiran',
            ]);
        });
    }
};
