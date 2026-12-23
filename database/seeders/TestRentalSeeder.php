<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jenis;
use App\Models\Kendaraan;
use App\Models\Member;
use Carbon\Carbon;

class TestRentalSeeder extends Seeder
{
    /**
     * Seed 3 kendaraan, 3 member, dan 3 jenis kendaraan dengan harga 20000
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Buat 3 Jenis Kendaraan
        echo "Creating 3 jenis kendaraan...\n";
        
        $jenisAvanza = Jenis::create([
            'user_id' => 1,
            'nama_jenis' => 'Toyota Avanza - Test',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $jenisXenia = Jenis::create([
            'user_id' => 1,
            'nama_jenis' => 'Daihatsu Xenia - Test',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $jenisErtiga = Jenis::create([
            'user_id' => 1,
            'nama_jenis' => 'Suzuki Ertiga - Test',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        echo "✓ 3 jenis kendaraan created (IDs: {$jenisAvanza->id}, {$jenisXenia->id}, {$jenisErtiga->id})\n\n";

        // 2. Buat 3 Member
        echo "Creating 3 members...\n";

        $member1 = Member::create([
            'nama' => 'Budi Santoso Test',
            'kontak' => '081234567890',
            'email' => 'budi.test@gmail.com',
            'jenis_member' => 'perorangan',
            'alamat' => 'Jl. Sudirman No. 123, Jakarta',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $member2 = Member::create([
            'nama' => 'PT Maju Jaya Test',
            'kontak' => '021-5551234',
            'email' => 'info@majujayatest.com',
            'jenis_member' => 'perusahaan',
            'alamat' => 'Jl. Gatot Subroto No. 45, Jakarta',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $member3 = Member::create([
            'nama' => 'Siti Rahayu Test',
            'kontak' => '082345678901',
            'email' => 'siti.test@gmail.com',
            'jenis_member' => 'perorangan',
            'alamat' => 'Jl. Thamrin No. 78, Jakarta',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        echo "✓ 3 members created (IDs: {$member1->id}, {$member2->id}, {$member3->id})\n\n";

        // 3. Buat 3 Kendaraan dengan harga 20000
        echo "Creating 3 kendaraan with price 20000...\n";

        $kendaraan1 = Kendaraan::create([
            'user_id' => 1,
            'jenis_id' => $jenisAvanza->id,
            'nopol' => 'B 1234 TEST',
            'foto' => null,
            'nama_pemilik' => 'Test Owner 1',
            'alamat' => 'Jakarta',
            'merk' => 'Toyota Avanza',
            'tahun_pembuatan' => 2020,
            'tahun_perakitan' => 2020,
            'isi_silinder' => '1500 CC',
            'warna' => 'Putih',
            'no_rangka' => 'NRTEST001',
            'no_mesin' => 'NMTEST001',
            'no_bpkb' => 'BPKBTEST001',
            'warna_tnkb' => 'Hitam',
            'bahan_bakar' => 'Pertalite',
            'kode_lokasi' => 'B',
            'no_urut_pendaftaran' => '001234',
            'harga_sewa_per_hari' => 20000,
            'harga_sewa_per_bulan' => 20000,
            'batas_biaya' => 1000000,
            'dokumen' => null,
            'masa_berlaku' => $now->copy()->addYears(1),
            'kilometer_sekarang' => 50000,
            'limit_km_service' => 5000,
            'limit_biaya_bulanan_service' => 0,
            'limit_biaya_tahunan_service' => 0,
            'km_terakhir_service' => 48000,
            'tanggal_terakhir_service' => $now->copy()->subMonths(2),
            'status_service' => 'aman',
            'status_kendaraan' => 'tersedia',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $kendaraan2 = Kendaraan::create([
            'user_id' => 1,
            'jenis_id' => $jenisXenia->id,
            'nopol' => 'B 5678 TEST',
            'foto' => null,
            'nama_pemilik' => 'Test Owner 2',
            'alamat' => 'Jakarta',
            'merk' => 'Daihatsu Xenia',
            'tahun_pembuatan' => 2021,
            'tahun_perakitan' => 2021,
            'isi_silinder' => '1300 CC',
            'warna' => 'Silver',
            'no_rangka' => 'NRTEST002',
            'no_mesin' => 'NMTEST002',
            'no_bpkb' => 'BPKBTEST002',
            'warna_tnkb' => 'Hitam',
            'bahan_bakar' => 'Pertamax',
            'kode_lokasi' => 'B',
            'no_urut_pendaftaran' => '005678',
            'harga_sewa_per_hari' => 20000,
            'harga_sewa_per_bulan' => 20000,
            'batas_biaya' => 1000000,
            'dokumen' => null,
            'masa_berlaku' => $now->copy()->addYears(1),
            'kilometer_sekarang' => 30000,
            'limit_km_service' => 5000,
            'limit_biaya_bulanan_service' => 0,
            'limit_biaya_tahunan_service' => 0,
            'km_terakhir_service' => 27000,
            'tanggal_terakhir_service' => $now->copy()->subMonths(1),
            'status_service' => 'aman',
            'status_kendaraan' => 'tersedia',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $kendaraan3 = Kendaraan::create([
            'user_id' => 1,
            'jenis_id' => $jenisErtiga->id,
            'nopol' => 'B 9012 TEST',
            'foto' => null,
            'nama_pemilik' => 'Test Owner 3',
            'alamat' => 'Jakarta',
            'merk' => 'Suzuki Ertiga',
            'tahun_pembuatan' => 2022,
            'tahun_perakitan' => 2022,
            'isi_silinder' => '1500 CC',
            'warna' => 'Hitam',
            'no_rangka' => 'NRTEST003',
            'no_mesin' => 'NMTEST003',
            'no_bpkb' => 'BPKBTEST003',
            'warna_tnkb' => 'Hitam',
            'bahan_bakar' => 'Pertalite',
            'kode_lokasi' => 'B',
            'no_urut_pendaftaran' => '009012',
            'harga_sewa_per_hari' => 20000,
            'harga_sewa_per_bulan' => 20000,
            'batas_biaya' => 1000000,
            'dokumen' => null,
            'masa_berlaku' => $now->copy()->addYears(1),
            'kilometer_sekarang' => 15000,
            'limit_km_service' => 5000,
            'limit_biaya_bulanan_service' => 0,
            'limit_biaya_tahunan_service' => 0,
            'km_terakhir_service' => 12000,
            'tanggal_terakhir_service' => $now->copy()->subWeeks(3),
            'status_service' => 'aman',
            'status_kendaraan' => 'tersedia',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        echo "✓ 3 kendaraan created with price 20000 (IDs: {$kendaraan1->id}, {$kendaraan2->id}, {$kendaraan3->id})\n";
        echo "  - {$kendaraan1->nopol} - {$kendaraan1->merk} (Jenis ID: {$jenisAvanza->id})\n";
        echo "  - {$kendaraan2->nopol} - {$kendaraan2->merk} (Jenis ID: {$jenisXenia->id})\n";
        echo "  - {$kendaraan3->nopol} - {$kendaraan3->merk} (Jenis ID: {$jenisErtiga->id})\n\n";

        echo "✓ Test rental data seeding completed!\n";
        echo "\nSummary:\n";
        echo "- 3 Jenis Kendaraan created\n";
        echo "- 3 Members created\n";
        echo "- 3 Kendaraan created (all with price Rp 20.000)\n";
    }
}
