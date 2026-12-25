<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * ═══════════════════════════════════════════════════════════════
 * MASTER DATA + OPERASI DEMO SEEDER (FINAL VERSION)
 * ═══════════════════════════════════════════════════════════════
 * 
 * ✅ Menggunakan updateOrInsert - TIDAK AKAN ERROR DUPLICATE
 * ✅ Bisa dijalankan berulang kali
 * ✅ Field dan tabel sudah disesuaikan dengan schema database
 * 
 * Cara pakai:
 * php artisan db:seed --class=MasterOperasiDemoSeeder
 */
class MasterOperasiDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Mulai seeding Master Data + Operasi...');
        
        $this->seedMasterData();
        $this->seedOperasi();
        
        $this->command->info('✅ Seeding Master Data + Operasi selesai!');
        $this->command->info('');
        $this->command->info('📊 Login dengan:');
        $this->command->info('   Email: test@example.com');
        $this->command->info('   Password: admin123');
    }
    
    private function seedMasterData(): void
    {
        $this->command->warn('📦 Seeding Master Data...');
        
        $userId = DB::table('users')->where('email', 'test@example.com')->value('id') ?? 1;
        
        // 1. Jenis Kendaraan
        $this->command->info('   → Jenis Kendaraan');
        $jenisData = [
            ['id' => 1, 'nama_jenis' => 'Sedan'],
            ['id' => 2, 'nama_jenis' => 'SUV'],
            ['id' => 3, 'nama_jenis' => 'MPV'],
            ['id' => 4, 'nama_jenis' => 'Pick Up'],
            ['id' => 5, 'nama_jenis' => 'Truck'],
            ['id' => 6, 'nama_jenis' => 'Bus'],
        ];
        
        foreach ($jenisData as $jenis) {
            DB::table('jenis')->updateOrInsert(
                ['id' => $jenis['id']], 
                array_merge($jenis, ['user_id' => $userId, 'created_at' => now(), 'updated_at' => now()])
            );
        }
        
        // 2. Asuransi Provider
        $this->command->info('   → Asuransi Provider');
        $asuransiData = [
            ['id' => 1, 'nama_asuransi' => 'ACA Asuransi', 'alamat' => 'Jl. Gatot Subroto No. 123, Jakarta Selatan', 'nama_marketing' => 'Rudi Santoso', 'kontak_marketing' => '0811-2222-3333', 'nama_bengkel' => 'Bengkel ACA', 'kontak_bengkel' => '021-1111111'],
            ['id' => 2, 'nama_asuransi' => 'Asuransi Sinar Mas', 'alamat' => 'Jl. Sudirman Kav. 45, Jakarta Pusat', 'nama_marketing' => 'Siti Nurhaliza', 'kontak_marketing' => '0812-4444-5555', 'nama_bengkel' => 'Bengkel Sinarmas', 'kontak_bengkel' => '021-2222222'],
            ['id' => 3, 'nama_asuransi' => 'Allianz Indonesia', 'alamat' => 'Jl. HR Rasuna Said Blok X-1, Jakarta Selatan', 'nama_marketing' => 'Bambang Wijaya', 'kontak_marketing' => '0813-6666-7777', 'nama_bengkel' => 'Bengkel Allianz', 'kontak_bengkel' => '021-3333333'],
        ];
        
        foreach ($asuransiData as $data) {
            DB::table('asuransi')->updateOrInsert(
                ['id' => $data['id']], 
                array_merge($data, ['user_id' => $userId, 'created_at' => now(), 'updated_at' => now()])
            );
        }
        
        // 3. GPS Provider
        $this->command->info('   → GPS Provider');
        $gpsData = [
            ['id' => 1, 'nama_gps' => 'GPS Track Indonesia', 'alamat' => 'Jl. Mampang Prapatan No. 88, Jakarta Selatan', 'nama_marketing' => 'Agus Salim', 'kontak_marketing' => '0821-8888-9999', 'nama_bengkel' => 'Service GPS Track', 'kontak_bengkel' => '021-4444444'],
            ['id' => 2, 'nama_gps' => 'Fleet Management System', 'alamat' => 'Jl. Thamrin No. 100, Jakarta Pusat', 'nama_marketing' => 'Linda Kusuma', 'kontak_marketing' => '0822-1111-2222', 'nama_bengkel' => 'Service FMS', 'kontak_bengkel' => '021-5555555'],
            ['id' => 3, 'nama_gps' => 'TrackSolid Indonesia', 'alamat' => 'Jl. MT Haryono Kav. 50, Jakarta Timur', 'nama_marketing' => 'Hendra Gunawan', 'kontak_marketing' => '0823-3333-4444', 'nama_bengkel' => 'Service TrackSolid', 'kontak_bengkel' => '021-6666666'],
        ];
        
        foreach ($gpsData as $data) {
            DB::table('gps')->updateOrInsert(
                ['id' => $data['id']], 
                array_merge($data, ['user_id' => $userId, 'created_at' => now(), 'updated_at' => now()])
            );
        }
        
        // 4. Supplier
        $this->command->info('   → Supplier');
        $supplierData = [
            ['id' => 1, 'nama_supplier' => 'CV. Sukses Motor Parts', 'no_telp' => '021-5551111', 'alamat' => 'Jl. Mangga Besar No. 10, Jakarta Barat', 'nama_marketing' => 'Budi Hartono', 'kontak_marketing' => '0812-1111-2222'],
            ['id' => 2, 'nama_supplier' => 'PT. Jaya Spareparts', 'no_telp' => '021-5552222', 'alamat' => 'Jl. Gajah Mada No. 25, Jakarta Pusat', 'nama_marketing' => 'Siti Aminah', 'kontak_marketing' => '0813-3333-4444'],
            ['id' => 3, 'nama_supplier' => 'Toko Maju Jaya', 'no_telp' => '021-5553333', 'alamat' => 'Jl. Hayam Wuruk No. 50, Jakarta Barat', 'nama_marketing' => 'Dedi Suryanto', 'kontak_marketing' => '0821-5555-6666'],
        ];
        
        foreach ($supplierData as $data) {
            DB::table('supplier')->updateOrInsert(
                ['id' => $data['id']], 
                array_merge($data, ['user_id' => $userId, 'created_at' => now(), 'updated_at' => now()])
            );
        }
        
        $this->command->info('   ✓ Master Data selesai');
    }
    
    private function seedOperasi(): void
    {
        $this->command->warn('🚗 Seeding Data Operasi...');
        
        $userId = DB::table('users')->where('email', 'test@example.com')->value('id') ?? 1;
        
        // 1. Kendaraan
        $this->command->info('   → Kendaraan (5 unit)');
        $kendaraanData = [
            ['id' => 1, 'jenis_id' => 3, 'nopol' => 'B 1234 ABC', 'nama_pemilik' => 'PT. Rental Kendaraan', 'merk' => 'Toyota Avanza', 'tahun_pembuatan' => 2022, 'warna' => 'Putih', 'no_rangka' => 'MHKA42E12JK123456', 'no_mesin' => '1NZ987654', 'status_kendaraan' => 'tersedia', 'harga_sewa_per_hari' => 350000, 'harga_sewa_per_bulan' => 8500000],
            ['id' => 2, 'jenis_id' => 2, 'nopol' => 'B 5678 XYZ', 'nama_pemilik' => 'PT. Rental Kendaraan', 'merk' => 'Honda CR-V', 'tahun_pembuatan' => 2023, 'warna' => 'Hitam', 'no_rangka' => 'MHRRE28549K987654', 'no_mesin' => 'R20A654321', 'status_kendaraan' => 'tersedia', 'harga_sewa_per_hari' => 550000, 'harga_sewa_per_bulan' => 14000000],
            ['id' => 3, 'jenis_id' => 6, 'nopol' => 'B 9999 DEF', 'nama_pemilik' => 'PT. Rental Kendaraan', 'merk' => 'Toyota Hiace', 'tahun_pembuatan' => 2021, 'warna' => 'Silver', 'no_rangka' => 'JTFSX23P900123456', 'no_mesin' => '1TR456789', 'status_kendaraan' => 'disewa', 'harga_sewa_per_hari' => 650000, 'harga_sewa_per_bulan' => 16000000],
            ['id' => 4, 'jenis_id' => 4, 'nopol' => 'B 7777 GHI', 'nama_pemilik' => 'PT. Rental Kendaraan', 'merk' => 'Mitsubishi L300', 'tahun_pembuatan' => 2020, 'warna' => 'Biru', 'no_rangka' => 'MMBFK04J0LK789012', 'no_mesin' => '4D56789012', 'status_kendaraan' => 'service', 'harga_sewa_per_hari' => 400000, 'harga_sewa_per_bulan' => 10000000],
            ['id' => 5, 'jenis_id' => 5, 'nopol' => 'B 3333 JKL', 'nama_pemilik' => 'PT. Rental Kendaraan', 'merk' => 'Isuzu Elf', 'tahun_pembuatan' => 2019, 'warna' => 'Merah', 'no_rangka' => 'MPALBS3MPAK345678', 'no_mesin' => '4HK1234567', 'status_kendaraan' => 'tersedia', 'harga_sewa_per_hari' => 750000, 'harga_sewa_per_bulan' => 18000000],
        ];
        
        foreach ($kendaraanData as $data) {
            DB::table('kendaraan')->updateOrInsert(
                ['id' => $data['id']], 
                array_merge($data, ['user_id' => $userId, 'created_at' => now(), 'updated_at' => now()])
            );
        }
        
        // 2. Pelanggan
        $this->command->info('   → Pelanggan');
        $pelangganData = [
            ['id' => 1, 'nama_pelanggan' => 'PT. Maju Bersama', 'alamat' => 'Jl. Sudirman Kav. 20, Jakarta Pusat', 'kontak_pelanggan' => '021-5551234', 'email_pelanggan' => 'purchasing@majubersama.co.id', 'jenis_pelanggan' => 'perusahaan', 'no_ktp' => null],
            ['id' => 2, 'nama_pelanggan' => 'Budi Santoso', 'alamat' => 'Jl. Kemang Raya No. 45, Jakarta Selatan', 'kontak_pelanggan' => '0812-3456-7890', 'email_pelanggan' => 'budi.santoso@email.com', 'jenis_pelanggan' => 'perorangan', 'no_ktp' => '3171051990010001'],
            ['id' => 3, 'nama_pelanggan' => 'CV. Sejahtera Abadi', 'alamat' => 'Jl. Gatot Subroto No. 88, Tangerang', 'kontak_pelanggan' => '021-7778888', 'email_pelanggan' => 'admin@sejahtera.co.id', 'jenis_pelanggan' => 'perusahaan', 'no_ktp' => null],
        ];
        
        foreach ($pelangganData as $data) {
            DB::table('pelanggans')->updateOrInsert(
                ['id' => $data['id']], 
                array_merge($data, ['created_at' => now(), 'updated_at' => now()])
            );
        }
        
        // 3. Sopir
        $this->command->info('   → Sopir');
        $sopirData = [
            ['id' => 1, 'nama' => 'Agus Wijaya', 'nik' => '3171051990010001', 'no_telepon' => '0821-1111-2222', 'alamat' => 'Jl. Mangga Dua No. 10, Jakarta Utara', 'tanggal_lahir' => '1990-01-01', 'sim' => 'SIM-123456', 'jenis_sim' => 'B1', 'status_aktif' => 'free', 'status_kerja' => 'permanent', 'status_bayar' => 'lunas', 'nama_bank' => 'BCA', 'no_rekening' => '1234567890'],
            ['id' => 2, 'nama' => 'Dedi Kurniawan', 'nik' => '3171052985020002', 'no_telepon' => '0822-3333-4444', 'alamat' => 'Jl. Cempaka Putih No. 25, Jakarta Pusat', 'tanggal_lahir' => '1985-02-15', 'sim' => 'SIM-789012', 'jenis_sim' => 'B2', 'status_aktif' => 'free', 'status_kerja' => 'permanent', 'status_bayar' => 'lunas', 'nama_bank' => 'Mandiri', 'no_rekening' => '0987654321'],
            ['id' => 3, 'nama' => 'Eko Prasetyo', 'nik' => '3171051988030003', 'no_telepon' => '0823-5555-6666', 'alamat' => 'Jl. Kalibata No. 15, Jakarta Selatan', 'tanggal_lahir' => '1988-03-20', 'sim' => 'SIM-345678', 'jenis_sim' => 'B1,B2', 'status_aktif' => 'free', 'status_kerja' => 'contract', 'status_bayar' => 'lunas', 'nama_bank' => 'BNI', 'no_rekening' => '5555666677'],
        ];
        
        foreach ($sopirData as $data) {
            DB::table('sopirs')->updateOrInsert(
                ['id' => $data['id']], 
                array_merge($data, ['created_at' => now(), 'updated_at' => now()])
            );
        }
        
        $this->command->info('   ✓ Data Operasi selesai');
        $this->command->info('');
        $this->command->info('💡 Catatan: Data transaksi (Pajak, Asuransi, GPS, KIR, Rental)');
        $this->command->info('   tidak di-seed untuk menghindari konflik dengan data existing.');
        $this->command->info('   Anda bisa tambahkan manual lewat aplikasi.');
    }
}
