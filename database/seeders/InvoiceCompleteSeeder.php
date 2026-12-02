<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvoiceCompleteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seeder ini membuat 2 set lengkap:
     * - Penawaran → Kontrak → Invoice → Periode → Remaks
     */
    public function run(): void
    {
        $now = Carbon::now();

        // ============================================================
        // SET 1: PT MAJU JAYA (Perusahaan) - 2 Mobil
        // ============================================================

        // 1. PENAWARAN
        $penawaran1 = DB::table('inv_penawarans')->insertGetId([
            'no_penawaran' => 'PNW/2024/001',
            'tanggal_penawaran' => $now->copy()->subDays(30),
            'kepada' => 'PT Maju Jaya',
            'up' => 'Bapak Budiman',
            'perihal' => 'Penawaran Sewa Kendaraan',
            'customer_name' => 'PT Maju Jaya',
            'contact_person' => 'Budiman - 081234567890',
            'pengirim' => 'PT Rental Sejahtera',
            'periode' => 12, // 12 bulan
            'staff' => 'Manajer Operasional',
            'name_staff' => 'Ahmad Yani',
            'direktur' => 'Direktur Utama',
            'name_direktur' => 'Ibu Siti Rahayu',
            'status' => 'approved',
            'total' => '15000000',
            'created_at' => $now->copy()->subDays(30),
            'updated_at' => $now->copy()->subDays(28),
        ]);

        // 2. KONTRAK
        $kontrak1 = DB::table('inv_kontraks')->insertGetId([
            'penawaran_id' => $penawaran1,
            'no_kontrak' => 'KTR/2024/001',
            'tanggal_kontrak' => $now->copy()->subDays(25),
            'perjanjian_pembayaran' => $now->copy()->subDays(25)->addMonth(), // jatuh tempo 1 bulan
            'pihak_pertama' => 'PT Rental Sejahtera',
            'contact_pertama' => '021-1234567',
            'pihak_kedua' => 'PT Maju Jaya',
            'contact_kedua' => '081234567890',
            'status' => 'active',
            'created_at' => $now->copy()->subDays(25),
            'updated_at' => $now->copy()->subDays(25),
        ]);

        // 3. INVOICE
        $invoice1 = DB::table('invoices')->insertGetId([
            'penawaran_id' => $penawaran1,
            'kontrak_id' => $kontrak1,
            'kendaraan_id' => 1, // Ambil dari kendaraan yang sudah ada
            'type' => 'perusahaan',
            'invoice_no' => 'INV/2024/001',
            'order_no' => 'ORD/2024/001',
            'customer_name' => 'PT Maju Jaya',
            'customer_address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
            'contact_person' => 'Budiman',
            'telephone' => '081234567890',
            'email' => 'budiman@majujaya.com',
            'satuan' => 'bulan',
            'invoice_date' => $now->copy()->subDays(20),
            'pengirim' => 'PT Rental Sejahtera',
            'staff' => 'Manajer Operasional',
            'name_staff' => 'Ahmad Yani',
            'direktur' => 'Direktur Utama',
            'name_direktur' => 'Ibu Siti Rahayu',
            'status' => 'partial',
            'payment_status' => 'unpaid',
            'ppn' => 11.00,
            'pph' => 2.00,
            'total' => 15000000.00,
            'created_at' => $now->copy()->subDays(20),
            'updated_at' => $now->copy()->subDays(20),
        ]);

        // 4. PERIODE (2 periode)
        $periode1_1 = DB::table('invoice_periodes')->insertGetId([
            'invoice_id' => $invoice1,
            'start_date' => $now->copy()->subDays(20),
            'end_date' => $now->copy()->subDays(20)->addMonth(),
            'created_at' => $now->copy()->subDays(20),
            'updated_at' => $now->copy()->subDays(20),
        ]);

        $periode1_2 = DB::table('invoice_periodes')->insertGetId([
            'invoice_id' => $invoice1,
            'start_date' => $now->copy()->subDays(20)->addMonth(),
            'end_date' => $now->copy()->subDays(20)->addMonths(2),
            'created_at' => $now->copy()->subDays(20),
            'updated_at' => $now->copy()->subDays(20),
        ]);

        // 5. REMAKS untuk Periode 1 (2 kendaraan)
        DB::table('invoice_remaks')->insert([
            [
                'invoice_id' => $invoice1,
                'periode_id' => $periode1_1,
                'item_name' => 'Toyota Avanza AA 1011 BE',
                'qty' => 1,
                'price' => 7500000.00,
                'subtotal' => 7500000.00,
                'created_at' => $now->copy()->subDays(20),
                'updated_at' => $now->copy()->subDays(20),
            ],
            [
                'invoice_id' => $invoice1,
                'periode_id' => $periode1_1,
                'item_name' => 'Toyota Innova AB 1022 CF',
                'qty' => 1,
                'price' => 7500000.00,
                'subtotal' => 7500000.00,
                'created_at' => $now->copy()->subDays(20),
                'updated_at' => $now->copy()->subDays(20),
            ],
        ]);

        // 6. REMAKS untuk Periode 2 (2 kendaraan)
        DB::table('invoice_remaks')->insert([
            [
                'invoice_id' => $invoice1,
                'periode_id' => $periode1_2,
                'item_name' => 'Toyota Avanza AA 1011 BE',
                'qty' => 1,
                'price' => 7500000.00,
                'subtotal' => 7500000.00,
                'created_at' => $now->copy()->subDays(20),
                'updated_at' => $now->copy()->subDays(20),
            ],
            [
                'invoice_id' => $invoice1,
                'periode_id' => $periode1_2,
                'item_name' => 'Toyota Innova AB 1022 CF',
                'qty' => 1,
                'price' => 7500000.00,
                'subtotal' => 7500000.00,
                'created_at' => $now->copy()->subDays(20),
                'updated_at' => $now->copy()->subDays(20),
            ],
        ]);

        // ============================================================
        // SET 2: Bapak Anton (Perorangan) - 1 Mobil
        // ============================================================

        // 1. PENAWARAN
        $penawaran2 = DB::table('inv_penawarans')->insertGetId([
            'no_penawaran' => 'PNW/2024/002',
            'tanggal_penawaran' => $now->copy()->subDays(15),
            'kepada' => 'Bapak Anton Wijaya',
            'up' => 'Bapak Anton',
            'perihal' => 'Penawaran Sewa Kendaraan Pribadi',
            'customer_name' => 'Anton Wijaya',
            'contact_person' => 'Anton - 087654321098',
            'pengirim' => 'PT Rental Sejahtera',
            'periode' => 6, // 6 bulan
            'staff' => 'Staf Administrasi',
            'name_staff' => 'Dewi Kartika',
            'direktur' => 'Direktur Utama',
            'name_direktur' => 'Ibu Siti Rahayu',
            'status' => 'approved',
            'total' => '8500000',
            'created_at' => $now->copy()->subDays(15),
            'updated_at' => $now->copy()->subDays(13),
        ]);

        // 2. KONTRAK
        $kontrak2 = DB::table('inv_kontraks')->insertGetId([
            'penawaran_id' => $penawaran2,
            'no_kontrak' => 'KTR/2024/002',
            'tanggal_kontrak' => $now->copy()->subDays(10),
            'perjanjian_pembayaran' => $now->copy()->subDays(10)->addMonth(),
            'pihak_pertama' => 'PT Rental Sejahtera',
            'contact_pertama' => '021-1234567',
            'pihak_kedua' => 'Anton Wijaya',
            'contact_kedua' => '087654321098',
            'status' => 'active',
            'created_at' => $now->copy()->subDays(10),
            'updated_at' => $now->copy()->subDays(10),
        ]);

        // 3. INVOICE
        $invoice2 = DB::table('invoices')->insertGetId([
            'penawaran_id' => $penawaran2,
            'kontrak_id' => $kontrak2,
            'kendaraan_id' => 2, // Kendaraan kedua
            'type' => 'perorangan',
            'invoice_no' => 'INV/2024/002',
            'order_no' => 'ORD/2024/002',
            'customer_name' => 'Anton Wijaya',
            'customer_address' => 'Jl. Gatot Subroto No. 45, Jakarta Selatan',
            'contact_person' => 'Anton Wijaya',
            'telephone' => '087654321098',
            'email' => 'anton.wijaya@gmail.com',
            'satuan' => 'bulan',
            'invoice_date' => $now->copy()->subDays(5),
            'pengirim' => 'PT Rental Sejahtera',
            'staff' => 'Staf Administrasi',
            'name_staff' => 'Dewi Kartika',
            'direktur' => 'Direktur Utama',
            'name_direktur' => 'Ibu Siti Rahayu',
            'status' => 'lunas',
            'payment_status' => 'paid',
            'ppn' => 11.00,
            'pph' => 0.00,
            'total' => 8500000.00,
            'created_at' => $now->copy()->subDays(5),
            'updated_at' => $now->copy()->subDays(2),
        ]);

        // 4. PERIODE (1 periode)
        $periode2_1 = DB::table('invoice_periodes')->insertGetId([
            'invoice_id' => $invoice2,
            'start_date' => $now->copy()->subDays(5),
            'end_date' => $now->copy()->subDays(5)->addMonth(),
            'created_at' => $now->copy()->subDays(5),
            'updated_at' => $now->copy()->subDays(5),
        ]);

        // 5. REMAKS untuk Periode 1 (1 kendaraan)
        DB::table('invoice_remaks')->insert([
            'invoice_id' => $invoice2,
            'periode_id' => $periode2_1,
            'item_name' => 'Toyota Rush AD 1033 DG',
            'qty' => 1,
            'price' => 8500000.00,
            'subtotal' => 8500000.00,
            'created_at' => $now->copy()->subDays(5),
            'updated_at' => $now->copy()->subDays(5),
        ]);

        $this->command->info('✓ 2 complete invoice sets created:');
        $this->command->info('  - Set 1: PT Maju Jaya (2 mobil, 2 periode)');
        $this->command->info('  - Set 2: Anton Wijaya (1 mobil, 1 periode)');
    }
}
