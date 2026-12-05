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
        Schema::table('sopirs', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->after('nama');
            $table->string('kk', 20)->nullable()->after('nik');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('kk');
            $table->string('tempat_lahir')->nullable()->after('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('email')->nullable()->after('tanggal_lahir');
            $table->string('sim', 50)->nullable()->after('no_telepon');
            $table->string('jenis_sim', 10)->nullable()->after('sim');
            $table->date('masa_berlaku_sim')->nullable()->after('jenis_sim');
            $table->date('tanggal_bergabung')->nullable()->after('masa_berlaku_sim');
            $table->decimal('tarif', 15, 2)->nullable()->after('tanggal_bergabung');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sopirs', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'kk',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'email',
                'sim',
                'jenis_sim',
                'masa_berlaku_sim',
                'tanggal_bergabung',
                'tarif',
            ]);
        });
    }
};
