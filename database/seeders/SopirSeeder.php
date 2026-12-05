<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sopir;
use Illuminate\Support\Facades\DB;

class SopirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sopirs')->insert([
            [
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Merdeka No. 15, Jakarta Selatan',
                'no_telepon' => '081234567890',
                'nama_bank' => 'BCA',
                'no_rekening' => '1234567890',
                'status_bayar' => 'lunas',
                'status_aktif' => 'free', // Ubah: status_kerja → status_aktif
                'status_kerja' => 'permanent', // Ubah: nilai enum yang valid
                'file_attachments' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ahmad Wijaya',
                'alamat' => 'Jl. Sudirman No. 88, Jakarta Pusat',
                'no_telepon' => '081298765432',
                'nama_bank' => 'Mandiri',
                'no_rekening' => '9876543210',
                'status_bayar' => 'lunas',
                'status_aktif' => 'free',
                'status_kerja' => 'permanent',
                'file_attachments' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dwi Kurniawan',
                'alamat' => 'Jl. Gatot Subroto No. 25, Jakarta Barat',
                'no_telepon' => '082134567891',
                'nama_bank' => 'BNI',
                'no_rekening' => '5678901234',
                'status_bayar' => 'belum',
                'status_aktif' => 'aktif',
                'status_kerja' => 'on-call',
                'file_attachments' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Eko Prasetyo',
                'alamat' => 'Jl. Thamrin No. 101, Jakarta Utara',
                'no_telepon' => '085678901234',
                'nama_bank' => 'BRI',
                'no_rekening' => '3456789012',
                'status_bayar' => 'lunas',
                'status_aktif' => 'free',
                'status_kerja' => 'freelance',
                'file_attachments' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Fajar Ramadhan',
                'alamat' => 'Jl. HR Rasuna Said No. 77, Jakarta Timur',
                'no_telepon' => '087890123456',
                'nama_bank' => 'CIMB Niaga',
                'no_rekening' => '7890123456',
                'status_bayar' => 'belum',
                'status_aktif' => 'aktif',
                'status_kerja' => 'contract',
                'file_attachments' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->command->info('✓ 5 data sopir berhasil ditambahkan!');
    }
}
