<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'username' => 'testuser'
            ],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('admin123'),

                'no_telp' => '08123456789',
                'foto' => null,

                'role' => 'superadmin',
                'status' => 'aktif',
            ]
        );

        $this->call([
            // ═══════════════════════════════════════════════════════════
            // 🎯 DEMO SEEDER - Master Data + Operasi (Uncomment untuk demo)
            // ═══════════════════════════════════════════════════════════
            // MasterOperasiDemoSeeder::class,  // ← Aktifkan untuk demo lengkap
            
            // ═══════════════════════════════════════════════════════════
            // 📦 SEEDERS LAMA (untuk development)
            // ═══════════════════════════════════════════════════════════
             JenisSeeder::class,
             KendaraanSeeder::class,
            // StnkSeeder::class,               // Tambah: butuh Kendaraan
            // StnkHistorySeeder::class,        // Tambah: butuh Stnk & Kendaraan
            // DataKontrakSeeder::class,
            // DataLeasingSeeder::class,
            TestRentalSeeder::class,          // Test: 3 kendaraan + 3 member + 3 jenis (harga 20000)
            // AnggaranProyekSeeder::class,
            // JenisAsuransiSeeder::class,
            // AsuransiSeeder::class,
            // // AsuransiKendaraanSeeder::class,
            // // PajakKendaraanSeeder::class,
             GpsSeeder::class,
              GpsKendaraanSeeder::class,
            // SupplierSeeder::class,
            // // ServiceSeeder::class,
            // // ServiceHistorySeeder::class,
            // // ServiceDetailSeeder::class,
            // // ServiceDummySeeder::class,
             KirSeeder::class,
            // MemberSeeder::class,             // Tambah: standalone, tidak ada dependency
            // PelangganSeeder::class,
            // RentalSeeder::class,
            SopirSeeder::class,              // Tambah: Data Sopir
            // // KeuanganSeeder::class,
            // HutangVendorSeeder::class,
            // BupotSeeder::class,
            // RekonsiliasiBankSeeder::class,
            // // VirtualAccountSeeder::class,  // SKIP: status enum mismatch
            // BukubesarSeeder::class,
            // EfakturSeeder::class,
            // LaporanKeuanganSeeder::class,
            SettingSeeder::class,
            InvoiceCompleteSeeder::class,    // Tambah: Penawaran → Kontrak → Invoice → Periode → Remaks
            InvSummarySeeder::class,         // Tambah: Invoice Summary
            // ProcurementoSeeder::class,
            // // PembayaranSeeder::class,
            // VendoreoSeeder::class,
            // // Sales Seeders
            // CrmProspekSeeder::class,
            // PenawaranSalesSeeder::class,
            // SalesOrderSeeder::class,
            // PricelistDiskonSeeder::class,
            // TargetPenjualanSeeder::class,
            // KomisiSalesSeeder::class,
            // ReturPenjualanSeeder::class,
            // SignatureDokumenSeeder::class,
            // // Marketing Seeders
            // KampanyeSeeder::class,
            // OtomatisasiSeeder::class,
            // SegmentasiSeeder::class,
            // LoyaltySeeder::class,
            // AfiliasiSeeder::class,
            // SosmedpSeeder::class,
            // TrackingutmSeeder::class,
            // AdsIntegrationSeeder::class,
            // // Project Seeders
            // IndukProyekSeeder::class,
            // ProjectPlanningSeeder::class,
            // ProjectTimelineSeeder::class,
            // ProjectCostSeeder::class,
            // ProjectRiskSeeder::class,
            // DokumenProyekSeeder::class,
            // PembelianProyekSeeder::class,
            // // Purchase
            // RequestforQuotationSeeder::class,
            // // PurchaseOrderSeeder::class,
            // VendorPricelistSeeder::class,
            // ApprovalWorkflowSeeder::class,
            // DropshippingSeeder::class,
            // VendorPerformanceSeeder::class,
            // // IT Technology
            // ItTechnologySeeder::class,
            // // HRD
            // DepartemenSeeder::class,
            // StrukturOrganisasiSeeder::class,
            // SkillMatrixSeeder::class,
            // PresensiSeeder::class,
            // ShiftLemburSeeder::class,
            // PayrollSeeder::class,
            // CutiIzinSeeder::class,
            // KpiAppraisalSeeder::class,
            // ResignOffboardingSeeder::class,
            // HrdFileSeeder::class,
        ]);
    }
}
