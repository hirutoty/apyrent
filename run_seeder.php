<?php
// Jalankan file ini via: php run_seeder.php dari root project
// Lalu hapus file ini setelah selesai

define('LARAVEL_START', microtime(true));

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    // Cek apakah tabel sopirs ada
    if (!Schema::hasTable('sopirs')) {
        echo "ERROR: Tabel sopirs belum ada. Jalankan migrate dulu!\n";
        exit(1);
    }

    // Cek apakah kolom status_bayar ada
    if (!Schema::hasColumn('sopirs', 'status_bayar')) {
        echo "NOTICE: Kolom status_bayar belum ada. Menjalankan migration...\n";
        $kernel->call('migrate', ['--path' => 'database/migrations/2026_11_10_000005_add_status_bayar_to_sopirs_table.php']);
        echo "Migration status_bayar selesai.\n";
    }

    // Cek jumlah data
    $count = DB::table('sopirs')->count();
    echo "Data sopir saat ini: {$count}\n";

    if ($count >= 5) {
        echo "Sudah ada {$count} data sopir. Skip seeder.\n";
        exit(0);
    }

    // Insert 5 data sopir
    $data = [
        [
            'nama'            => 'Budi Santoso',
            'alamat'          => 'Jl. Merdeka No. 15, Jakarta Selatan',
            'no_telepon'      => '081234567890',
            'nama_bank'       => 'BCA',
            'no_rekening'     => '1234567890',
            'status_bayar'    => 'lunas',
            'status_kerja'    => 'free',
            'file_attachments'=> json_encode([]),
            'created_at'      => now(),
            'updated_at'      => now(),
        ],
        [
            'nama'            => 'Ahmad Wijaya',
            'alamat'          => 'Jl. Sudirman No. 88, Jakarta Pusat',
            'no_telepon'      => '081298765432',
            'nama_bank'       => 'Mandiri',
            'no_rekening'     => '9876543210',
            'status_bayar'    => 'lunas',
            'status_kerja'    => 'free',
            'file_attachments'=> json_encode([]),
            'created_at'      => now(),
            'updated_at'      => now(),
        ],
        [
            'nama'            => 'Dwi Kurniawan',
            'alamat'          => 'Jl. Gatot Subroto No. 25, Jakarta Barat',
            'no_telepon'      => '082134567891',
            'nama_bank'       => 'BNI',
            'no_rekening'     => '5678901234',
            'status_bayar'    => 'belum',
            'status_kerja'    => 'aktif',
            'file_attachments'=> json_encode([]),
            'created_at'      => now(),
            'updated_at'      => now(),
        ],
        [
            'nama'            => 'Eko Prasetyo',
            'alamat'          => 'Jl. Thamrin No. 101, Jakarta Utara',
            'no_telepon'      => '085678901234',
            'nama_bank'       => 'BRI',
            'no_rekening'     => '3456789012',
            'status_bayar'    => 'lunas',
            'status_kerja'    => 'free',
            'file_attachments'=> json_encode([]),
            'created_at'      => now(),
            'updated_at'      => now(),
        ],
        [
            'nama'            => 'Fajar Ramadhan',
            'alamat'          => 'Jl. HR Rasuna Said No. 77, Jakarta Timur',
            'no_telepon'      => '087890123456',
            'nama_bank'       => 'CIMB Niaga',
            'no_rekening'     => '7890123456',
            'status_bayar'    => 'belum',
            'status_kerja'    => 'aktif',
            'file_attachments'=> json_encode([]),
            'created_at'      => now(),
            'updated_at'      => now(),
        ],
    ];

    DB::table('sopirs')->insert($data);
    echo "SUCCESS: 5 data sopir berhasil diinsert!\n";

    $newCount = DB::table('sopirs')->count();
    echo "Total data sopir sekarang: {$newCount}\n";

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
