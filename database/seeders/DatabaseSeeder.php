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
            // 📦 MASTER DATA SEEDERS
            // ═══════════════════════════════════════════════════════════
            SettingSeeder::class,
            JenisSeeder::class,
            KendaraanSeeder::class,
            SopirSeeder::class,
            MemberSeeder::class,
            PelangganSeeder::class,
            StnkSeeder::class,
            StnkHistorySeeder::class,
            
            // ═══════════════════════════════════════════════════════════
            // � OPERASIONAL KENDARAAN
            // ═══════════════════════════════════════════════════════════
            PajakKendaraanSeeder::class,
            AsuransiSeeder::class,
            JenisAsuransiSeeder::class,
            AsuransiKendaraanSeeder::class,
            KirSeeder::class,
            GpsSeeder::class,
            GpsKendaraanSeeder::class,
            
            // ═══════════════════════════════════════════════════════════
            // 📋 RENTAL & BOOKING
            // ═══════════════════════════════════════════════════════════
            TestRentalSeeder::class,          // Test: 3 kendaraan + 3 member + 3 jenis
            RentalSeeder::class,
            InvoiceCompleteSeeder::class,     // Penawaran → Kontrak → Invoice → Periode
            InvSummarySeeder::class,          // Invoice Summary
            
            // ═══════════════════════════════════════════════════════════
            // 🔧 SERVICE & MAINTENANCE
            // ═══════════════════════════════════════════════════════════
            SupplierSeeder::class,
            ServiceSeeder::class,
            ServiceHistorySeeder::class,
            ServiceDetailSeeder::class,
            // ServiceDummySeeder::class,
            
            // ═══════════════════════════════════════════════════════════
            // 💰 KEUANGAN & PEMBAYARAN
            // ═══════════════════════════════════════════════════════════
            KeuanganSeeder::class,
            PembayaranSeeder::class,
            HutangVendorSeeder::class,
            BukubesarSeeder::class,
            BupotSeeder::class,
            EfakturSeeder::class,
            RekonsiliasiBankSeeder::class,
            LaporanKeuanganSeeder::class,
            // VirtualAccountSeeder::class,   // SKIP: status enum mismatch
            
            // ═══════════════════════════════════════════════════════════
            // 🏢 LEASING & KONTRAK
            // ═══════════════════════════════════════════════════════════
            DataLeasingSeeder::class,
            DataKontrakSeeder::class,
            
            // ═══════════════════════════════════════════════════════════
            // 📦 PURCHASE & PROCUREMENT
            // ═══════════════════════════════════════════════════════════
            ProcurementoSeeder::class,
            VendoreoSeeder::class,
            PurchaseOrderSeeder::class,
            RequestforQuotationSeeder::class,
            VendorPricelistSeeder::class,
            ApprovalWorkflowSeeder::class,
            DropshippingSeeder::class,
            VendorPerformanceSeeder::class,
            
            // ═══════════════════════════════════════════════════════════
            // 💼 SALES & MARKETING
            // ═══════════════════════════════════════════════════════════
            CrmProspekSeeder::class,
            PenawaranSalesSeeder::class,
            SalesOrderSeeder::class,
            PricelistDiskonSeeder::class,
            TargetPenjualanSeeder::class,
            KomisiSalesSeeder::class,
            ReturPenjualanSeeder::class,
            SignatureDokumenSeeder::class,
            KampanyeSeeder::class,
            OtomatisasiSeeder::class,
            SegmentasiSeeder::class,
            LoyaltySeeder::class,
            AfiliasiSeeder::class,
            SosmedpSeeder::class,
            TrackingutmSeeder::class,
            AdsIntegrationSeeder::class,
            
            // ═══════════════════════════════════════════════════════════
            // 📊 PROJECT MANAGEMENT
            // ═══════════════════════════════════════════════════════════
            AnggaranProyekSeeder::class,
            IndukProyekSeeder::class,
            ProjectPlanningSeeder::class,
            ProjectTimelineSeeder::class,
            ProjectCostSeeder::class,
            ProjectRiskSeeder::class,
            DokumenProyekSeeder::class,
            PembelianProyekSeeder::class,
            
            // ═══════════════════════════════════════════════════════════
            // 👥 HRD & PAYROLL
            // ═══════════════════════════════════════════════════════════
            DepartemenSeeder::class,
            StrukturOrganisasiSeeder::class,
            SkillMatrixSeeder::class,
            PresensiSeeder::class,
            ShiftLemburSeeder::class,
            PayrollSeeder::class,
            CutiIzinSeeder::class,
            KpiAppraisalSeeder::class,
            ResignOffboardingSeeder::class,
            HrdFileSeeder::class,
            
            // ═══════════════════════════════════════════════════════════
            // 💻 IT & TECHNOLOGY
            // ═══════════════════════════════════════════════════════════
            ItTechnologySeeder::class,
        ]);
    }
}
