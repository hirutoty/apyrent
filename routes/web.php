<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// ── Legal ────────────────────────────────────────────────────
use App\Http\Controllers\Admin\LegalDocumentController;
use App\Http\Controllers\Admin\KontrakAktifController;
use App\Http\Controllers\Admin\ReviewLegalController;
use App\Http\Controllers\Admin\HakHukumController;
use App\Http\Controllers\Admin\LitigasiController;
use App\Http\Controllers\Admin\SertifikasiPerizinanController;
use App\Http\Controllers\Admin\DaftarNotarisController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\JenisController;
use App\Http\Controllers\Admin\KirController;
use App\Http\Controllers\Admin\KirHistoryController;
use App\Http\Controllers\Admin\LaporanKehilanganController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MemberKendaraanController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceHistoryController;
use App\Http\Controllers\Admin\ServiceDetailController;
use App\Http\Controllers\Admin\ServiceAsuransiController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceIncidentController;
use App\Http\Controllers\Admin\ReminderServiceController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AsuransiController;
use App\Http\Controllers\Admin\AsuransiHistoryController;
use App\Http\Controllers\Admin\AsuransiKendaraanController;
use App\Http\Controllers\Admin\JenisAsuransiController;
use App\Http\Controllers\Admin\GpsController;
use App\Http\Controllers\Admin\GpsKendaraanController;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\HutangVendorController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\BudgetingController;
use App\Http\Controllers\Admin\KonsolidasiController;
use App\Http\Controllers\Admin\EfakturController;
use App\Http\Controllers\Admin\BupotController;
use App\Http\Controllers\Admin\RekonsiliasiController;
use App\Http\Controllers\Admin\IntegrasiController;
use App\Http\Controllers\Admin\VirtualController;
use App\Http\Controllers\Admin\BukubesarController;
use App\Http\Controllers\Admin\GpsKendaraanHistoryController;
use App\Http\Controllers\Admin\PajakController;
use App\Http\Controllers\Admin\ChartDataController;

// ── Serve Temp Files Route (with authentication) ────────────
Route::get('/storage/{path}', function ($path) {
    // Only authenticated users can access temp files
    if (!auth()->check()) {
        abort(403, 'Unauthorized');
    }
    
    $fullPath = storage_path('app/public/' . $path);
    
    if (!file_exists($fullPath)) {
        abort(404);
    }
    
    return response()->file($fullPath);
})->where('path', '.*')->middleware('auth');

use App\Http\Controllers\Admin\PajakHistoryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StnkController;
use App\Http\Controllers\Admin\StnkHistoryController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PenawaranKendaraanController;
use App\Http\Controllers\Admin\InvPenawaranController;
use App\Http\Controllers\Admin\InvKontrakController;
use App\Http\Controllers\Admin\DataLeasingController;
use App\Http\Controllers\Admin\DataKontrakController;
use App\Http\Controllers\Admin\InvoicesController;
use App\Http\Controllers\Admin\InvoicePeriodeController;
use App\Http\Controllers\Admin\PaymentsController;
use App\Http\Controllers\Admin\SummaryController;
use App\Http\Controllers\Admin\ReminderController;
use App\Http\Controllers\Admin\ProcurementoController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\VendoreoController;
use App\Http\Controllers\Admin\Aging_ApsController;
use App\Http\Controllers\Admin\AgingARController;
// Marketing
use App\Http\Controllers\Admin\KampanyeController;
use App\Http\Controllers\Admin\OtomatisasiController;
use App\Http\Controllers\Admin\SegmentasiController;
use App\Http\Controllers\Admin\LoyaltyController;
use App\Http\Controllers\Admin\AfiliasiController;
use App\Http\Controllers\Admin\SosmedpController;
use App\Http\Controllers\Admin\TrackingutmController;
use App\Http\Controllers\Admin\AdsIntegrationController;
// Sales
use App\Http\Controllers\Admin\CrmProspekController;
use App\Http\Controllers\Admin\PenawaranSalesController;
use App\Http\Controllers\Admin\SalesOrderController;
use App\Http\Controllers\Admin\PricelistDiskonController;
use App\Http\Controllers\Admin\TargetPenjualanController;
use App\Http\Controllers\Admin\KomisiSalesController;
use App\Http\Controllers\Admin\ReturPenjualanController;
use App\Http\Controllers\Admin\SignatureDokumenController;

// Project
use App\Http\Controllers\Admin\IndukProyekController;
use App\Http\Controllers\Admin\ProjectPlanningController;
use App\Http\Controllers\Admin\ProjectTimelineController;
use App\Http\Controllers\Admin\ProjectCostController;
use App\Http\Controllers\Admin\ProjectRiskController;
use App\Http\Controllers\Admin\DokumenProyekController;
use App\Http\Controllers\Admin\PembelianProyekController;

// Purchase
use App\Http\Controllers\Admin\RequestforQuotationController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\VendorPricelistController;
use App\Http\Controllers\Admin\ApprovalWorkflowController;
use App\Http\Controllers\Admin\DropshippingController;
use App\Http\Controllers\Admin\VendorPerformanceController;
// IT Technology
use App\Http\Controllers\Admin\ItassetManagementController;
use App\Http\Controllers\Admin\SoftwareLicenseController;
use App\Http\Controllers\Admin\HelpdeskSupportController;
use App\Http\Controllers\Admin\UserAccessController;
use App\Http\Controllers\Admin\NetworkMonitoringController;
use App\Http\Controllers\Admin\CybersecurityController;
use App\Http\Controllers\Admin\EmailDomainController;
use App\Http\Controllers\Admin\ServerCloudController;
use App\Http\Controllers\Admin\SystemBackupController;
use App\Http\Controllers\Admin\ProjectManagementController;
use App\Http\Controllers\Admin\DevopsController;
use App\Http\Controllers\Admin\PolicyComplianceController;
// HRD
use App\Http\Controllers\Admin\StrukturOrganisasiController;
use App\Http\Controllers\Admin\DepartemenController;
use App\Http\Controllers\Admin\SkillMatrixController;
use App\Http\Controllers\Admin\PresensiController;
use App\Http\Controllers\Admin\ShiftLemburController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\CutiIzinController;
use App\Http\Controllers\Admin\KpiAppraisalController;
use App\Http\Controllers\Admin\ResignOffboardingController;
use App\Http\Controllers\Admin\HrdFileController;
// Asset Management
use App\Http\Controllers\Admin\Asset\IndukAssetController;
use App\Http\Controllers\Admin\Asset\PergerakanAssetController;
use App\Http\Controllers\Admin\Asset\PemeliharaanAssetController;
use App\Http\Controllers\Admin\Asset\PenyusutanAssetController;
use App\Http\Controllers\Admin\Asset\PerolehanAssetController;
use App\Http\Controllers\Admin\Asset\AssetDihapuskanController;
use App\Http\Controllers\Admin\Asset\DokumentasiAssetController;
use App\Http\Controllers\Admin\Asset\PenanggungJawabController;
use App\Http\Controllers\Admin\Asset\AuditAssetController;
// User
use App\Http\Controllers\User\ProfileController;


Route::redirect('/', '/index');

Route::view('/index', 'index');

// ── TEMPORARY: Debug Data Leasing View (DELETE after use) ────────────────────
Route::get('/debug-data-leasing', function () {
    // Render view yang sama dengan controller tapi dengan data hardcoded
    $leasingQuery = \App\Models\DataLeasing::with('dataKontrak')->latest();
    $leasings = $leasingQuery->paginate(15, ['*'], 'leasing_page')->withQueryString();
    
    $dataKontraks = \App\Models\DataKontrak::with('kendaraan')->latest()->get();
    $kendaraans   = \App\Models\Kendaraan::orderBy('merk')->get();
    
    $kontrakQuery = \App\Models\DataKontrak::with(['kendaraan', 'attachments'])->latest();
    $kontraks = $kontrakQuery->paginate(15, ['*'], 'kontrak_page')->withQueryString();
    
    // Debug info
    echo "<!-- DEBUG INFO -->";
    echo "<!-- Total Leasings: " . $leasings->total() . " -->";
    echo "<!-- Leasings Count: " . $leasings->count() . " -->";
    echo "<!-- First Item: " . ($leasings->first() ? $leasings->first()->no_kontrak : 'NULL') . " -->";
    echo "<!-- -->";
    
    return view('admin.data_leasing.index', compact(
        'leasings',
        'dataKontraks',
        'kendaraans',
        'kontraks'
    ));
});

Route::get('/login', [LoginController::class, 'index'])
  ->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);

Route::get('/register', [RegisterController::class, 'index'])
  ->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::post('/logout', [LoginController::class, 'logout'])
  ->name('logout');

Route::middleware(['auth'])->group(function () {

  Route::get('/profil', [ProfileController::class, 'index'])
    ->name('profil.index');

  Route::put('/profil', [ProfileController::class, 'update'])
    ->name('profil.update');
});



Route::middleware(['auth', 'check.status'])->prefix('admin')->group(function () {
  // Laporan
  Route::get('/supplier/pdf', [SupplierController::class, 'pdf'])
    ->name('supplier.export.pdf');
  
  // API untuk list master data (dipakai modal resubmit service incident)
  Route::get('/api/service-categories', function () {
      $categories = \App\Models\ServiceCategory::select('id', 'nama')->orderBy('nama')->get();
      return response()->json(['categories' => $categories]);
  })->name('api.service-categories');

  Route::get('/api/suppliers', function () {
      $suppliers = \App\Models\Supplier::select('id', 'nama_supplier')->orderBy('nama_supplier')->get();
      return response()->json(['suppliers' => $suppliers]);
  })->name('api.suppliers');

  // API untuk create supplier via AJAX
  Route::post('/supplier/api/store', [SupplierController::class, 'storeApi'])
    ->name('supplier.api.store');

  Route::get(
    '/kendaraan/{merk}/export-pdf',
    [KendaraanController::class, 'exportPdf']
  )->name('kendaraan.export.pdf');

  Route::get(
    '/kendaraan/export/merk',
    [KendaraanController::class, 'exportMerkPdf']
  )->name('kendaraan.export.merk');

  Route::get('/keuangan/export/pdf', [KeuanganController::class, 'exportPdf'])
    ->name('keuangan.export.pdf');
  Route::get('/keuangan/export/excel', [KeuanganController::class, 'exportExcel'])
    ->name('keuangan.export.excel');
  Route::get('/keuangan/{id}/detail', [KeuanganController::class, 'getDetail'])
    ->name('keuangan.detail');
    
  Route::get(
    'gps-kendaraan/export/pdf',
    [GpsKendaraanController::class, 'exportPdf']
  )->name('gps-kendaraan.export.pdf');

  Route::get('/admin/history/{kendaraan}/export-pdf', [HistoryController::class, 'exportPdf'])
    ->name('history.export.pdf');

  Route::post('gps-kendaraan/kendaraan/{kendaraanId}/perpanjang-semua', [GpsKendaraanController::class, 'perpanjangKendaraan'])
    ->middleware('throttle:5,1')
    ->name('gps-kendaraan.perpanjang-semua');

  Route::post('gps-kendaraan/{id}/perpanjang', [GpsKendaraanController::class, 'perpanjang'])
    ->middleware('throttle:5,1')
    ->name('gps-kendaraan.perpanjang');

  Route::post('gps-kendaraan/{id}/ajukan-ulang', [GpsKendaraanController::class, 'ajukanUlang'])
    ->name('gps-kendaraan.ajukan-ulang');

  Route::post('gps-kendaraan/{id}/update-biaya', [GpsKendaraanController::class, 'updateBiaya'])
    ->name('gps-kendaraan.update-biaya');

  Route::post('gps-kendaraan/perpanjang/{pembayaranId}/ajukan-ulang', [GpsKendaraanController::class, 'ajukanUlangPerpanjang'])
    ->name('gps-kendaraan.perpanjang.ajukan-ulang');

  Route::get('gps-kendaraan/{id}/attachments', [GpsKendaraanController::class, 'getAttachments'])
    ->name('gps-kendaraan.attachments');

  Route::resource('gps-kendaraan-history', GpsKendaraanHistoryController::class)
    ->only('index');
  Route::delete('/admin/gpskendaraan/pajak/{id}', [GpsKendaraanHistoryController::class, 'destroy'])
    ->name('history.gpskendaraan.destroy');
  Route::get('gps-kendaraan-history/export', [GpsKendaraanHistoryController::class, 'exportPdf'])
    ->name('gps-kendaraan-history.export');

  Route::get(
    'asuransi-kendaraan/export-pdf',
    [AsuransiKendaraanController::class, 'exportPdf']
)->name('asuransi-kendaraan.export.pdf'); // ← tambahkan ini


  // Taruh SEBELUM Route::resource('asuransi-kendaraan', ...)
  Route::post('asuransi-kendaraan/{id}/perpanjang', [AsuransiKendaraanController::class, 'perpanjang'])
    ->name('asuransi-kendaraan.perpanjang');
  Route::get('asuransi-kendaraan/{id}/detail', [AsuransiKendaraanController::class, 'detail'])
    ->name('asuransi-kendaraan.detail');
  Route::get('asuransi-kendaraan/ajukan-ulang/{pembayaranId}', [AsuransiKendaraanController::class, 'ajukanUlangForm'])
    ->name('asuransi-kendaraan.ajukan-ulang');
  Route::get('asuransi-kendaraan/{id}/resubmit-data', [AsuransiKendaraanController::class, 'resubmitData'])
    ->name('asuransi-kendaraan.resubmit-data');
  Route::post('asuransi-kendaraan/{id}/resubmit-submit', [AsuransiKendaraanController::class, 'resubmitSubmit'])
    ->name('asuransi-kendaraan.resubmit-submit');

  Route::get(
    'asuransi-history',
    [AsuransiHistoryController::class, 'index']
  )->name('history.asuransi.index');
  Route::delete('/admin/history/asuransi/{id}', [AsuransiHistoryController::class, 'destroy'])
    ->name('history.asuransi.destroy');
  Route::get('/admin/asuransi/history-pdf', [AsuransiHistoryController::class, 'exportPdf'])
    ->name('history.asuransi.export');

  Route::get('/pajak/export-pdf', [PajakController::class, 'exportPdf'])
    ->name('pajak.export.pdf');
  Route::get('/admin/history-pajak/export-pdf', [PajakHistoryController::class, 'exportPdf'])
    ->name('history.pajak.export');
  Route::get('/pajak-history', [PajakHistoryController::class, 'index'])
    ->name('history.pajak.index');
  Route::post(
    'pajak/{id}/perpanjang',
    [PajakController::class, 'perpanjang']
  )->middleware('throttle:5,1')->name('pajak.perpanjang');
  Route::get('/pajak/ajukan-ulang/{pembayaranId}', [PajakController::class, 'ajukanUlangForm'])
    ->name('pajak.ajukan-ulang');
  Route::get('/pajak/{id}/resubmit-data', [PajakController::class, 'resubmitData'])
    ->name('pajak.resubmit-data');
  Route::post('/pajak/{id}/resubmit-submit', [PajakController::class, 'resubmitSubmit'])
    ->name('pajak.resubmit-submit');
  Route::delete('/admin/history/pajak/{id}', [PajakHistoryController::class, 'destroy'])
    ->name('history.pajak.destroy');



  Route::get('/user/export-pdf', [UserController::class, 'exportPdf'])
    ->name('user.export.pdf');

  Route::get('/pelanggan/pdf', [PelangganController::class, 'pdf']);

  Route::get('/members/pdf', [MemberController::class, 'pdf'])->name('members.pdf');

  Route::get('/admin/rental/pdf', [RentalController::class, 'pdf'])
    ->name('rental.pdf');
  Route::get('/rental/{id}/invoice', [RentalController::class, 'invoice'])
    ->name('rental.invoice');
  // Task 8: Cetak invoice PDF dari halaman rental (same style as invoices.print)
  Route::get('/rental/{id}/invoice-pdf', [RentalController::class, 'invoicePdf'])
    ->name('rental.invoice-pdf');

  Route::get('/hutang-vendor/pdf', [HutangVendorController::class, 'pdf'])
    ->name('hutang-vendor.pdf');

  Route::get('/hutang-vendor/excel', [HutangVendorController::class, 'exportExcel'])
    ->name('hutang-vendor.export.excel');

  Route::get('/budgeting/pdf', [BudgetingController::class, 'pdf'])
    ->name('budgeting.pdf');
  Route::get('/budgeting/excel', [BudgetingController::class, 'exportExcel'])
    ->name('budgeting.export.excel');

  Route::get('/konsolidasi/pdf', [KonsolidasiController::class, 'pdf'])
    ->name('konsolidasi.pdf');
  Route::get('/konsolidasi/excel', [KonsolidasiController::class, 'exportExcel'])
    ->name('konsolidasi.export.excel');

  Route::get('/efaktur/pdf', [EfakturController::class, 'pdf'])
    ->name('efaktur.pdf');
  Route::get('/efaktur/excel', [EfakturController::class, 'exportExcel'])
    ->name('efaktur.export.excel');

  Route::get('/bupot/pdf', [BupotController::class, 'pdf'])
    ->name('bupot.pdf');
  Route::get('/bupot/excel', [BupotController::class, 'exportExcel'])
    ->name('bupot.export.excel');

  Route::get('/rekonsiliasi/pdf', [RekonsiliasiController::class, 'pdf'])
    ->name('rekonsiliasi.pdf');
  Route::get('/rekonsiliasi/excel', [RekonsiliasiController::class, 'exportExcel'])
    ->name('rekonsiliasi.export.excel');

  Route::get('/virtual-account/pdf', [VirtualController::class, 'pdf'])
    ->name('virtual.pdf');
  Route::get('/virtual/excel', [VirtualController::class, 'exportExcel'])
    ->name('virtual.export.excel');

  // ── INTEGRASI BANK ─────────────────────────────────────
  Route::get('/integrasi-bank', [IntegrasiController::class, 'index'])
    ->name('integrasi-bank.index');

  // Rekonsiliasi via integrasi
  Route::post('/integrasi-bank/rekonsiliasi', [IntegrasiController::class, 'rekonsiliasiStore'])
    ->name('integrasi-bank.rekonsiliasi.store');
  Route::put('/integrasi-bank/rekonsiliasi/{id}', [IntegrasiController::class, 'rekonsiliasiUpdate'])
    ->name('integrasi-bank.rekonsiliasi.update');
  Route::delete('/integrasi-bank/rekonsiliasi/{id}', [IntegrasiController::class, 'rekonsiliasiDestroy'])
    ->name('integrasi-bank.rekonsiliasi.destroy');
  Route::get('/integrasi-bank/rekonsiliasi/pdf', [IntegrasiController::class, 'rekonsiliasiPdf'])
    ->name('integrasi-bank.rekonsiliasi.pdf');
  Route::get('/integrasi-bank/rekonsiliasi/excel', [IntegrasiController::class, 'rekonsiliasiExcel'])
    ->name('integrasi-bank.rekonsiliasi.excel');

  // Virtual Account via integrasi
  Route::post('/integrasi-bank/virtual', [IntegrasiController::class, 'virtualStore'])
    ->name('integrasi-bank.virtual.store');
  Route::put('/integrasi-bank/virtual/{id}', [IntegrasiController::class, 'virtualUpdate'])
    ->name('integrasi-bank.virtual.update');
  Route::delete('/integrasi-bank/virtual/{id}', [IntegrasiController::class, 'virtualDestroy'])
    ->name('integrasi-bank.virtual.destroy');
  Route::get('/integrasi-bank/virtual/pdf', [IntegrasiController::class, 'virtualPdf'])
    ->name('integrasi-bank.virtual.pdf');
  Route::get('/integrasi-bank/virtual/excel', [IntegrasiController::class, 'virtualExcel'])
    ->name('integrasi-bank.virtual.excel');

  Route::get('/bukubesar/pdf', [BukubesarController::class, 'pdf'])
    ->name('bukubesar.pdf');
  Route::get('/bukubesar/excel', [BukubesarController::class, 'exportExcel'])
    ->name('bukubesar.export.excel');
  Route::get('/bukubesar/csv', [BukubesarController::class, 'exportCsv'])
    ->name('bukubesar.export.csv');

  Route::get('/bukubesar/laba-rugi/csv', [BukubesarController::class, 'exportCsvLabaRugi'])
    ->name('bukubesar.laba-rugi.csv');
  Route::get('/bukubesar/laba-rugi/excel', [BukubesarController::class, 'exportExcelLabaRugi'])
    ->name('bukubesar.laba-rugi.excel');
  Route::get('/bukubesar/laba-rugi/pdf', [BukubesarController::class, 'pdfLabaRugi'])
    ->name('bukubesar.laba-rugi.pdf');

  Route::get('/service-detail/pdf', [ServiceDetailController::class, 'pdf'])
    ->name('service-detail.pdf');


  Route::get('/kir/pdf', [KirController::class, 'pdf'])
    ->name('kir.pdf');

  Route::get('/kir/kendaraan/{id}/detail', [KirController::class, 'getKendaraanDetail'])
    ->name('kir.kendaraan.detail');

  Route::patch('kir/{id}/status', [KirController::class, 'updateStatusUji'])
    ->name('kir.update-status');

  Route::get('/admin/history-kir/export-pdf', [KirHistoryController::class, 'exportPdf'])
    ->name('history.kir.export');

  Route::post('kir/{id}/perpanjang', [KirController::class, 'perpanjang'])
    ->middleware('throttle:5,1')
    ->name('kir.perpanjang');
  Route::get('/kir/ajukan-ulang/{id}', [KirController::class, 'ajukanUlangForm'])
    ->name('kir.ajukan-ulang');
  Route::get('/kir/{id}/resubmit-data', [KirController::class, 'resubmitData'])
    ->name('kir.resubmit-data');
  Route::post('/kir/{id}/resubmit-submit', [KirController::class, 'resubmitSubmit'])
    ->name('kir.resubmit-submit');
  Route::get('/kir-history', [KirHistoryController::class, 'index'])
    ->name('history.kir.index');


  Route::get('/service-history/pdf', [ServiceHistoryController::class, 'pdf'])
    ->name('service-history.pdf');
  Route::post('/service-history/check-limit-status', [ServiceHistoryController::class, 'checkLimitStatus'])
    ->name('service-history.check-limit-status');
  Route::get('/service-history/limit-rules/{kendaraan_id}', [ServiceHistoryController::class, 'getLimitRules'])
    ->name('service-history.limit-rules');
  Route::get('/service-history/part-lama-km', [ServiceHistoryController::class, 'getPartLamaKm'])
    ->name('service-history.part-lama-km');
  Route::get('/service-history/limit-biaya-kumulatif', [ServiceHistoryController::class, 'getLimitBiayaKumulatif'])
    ->name('service-history.limit-biaya-kumulatif');
  Route::post('/service-history/perpanjang-part/{part_id}', [ServiceHistoryController::class, 'perpanjangPart'])
    ->name('service-history.perpanjang-part');
  Route::post('/service-history/{id}/terpasang', [ServiceHistoryController::class, 'terpasang'])
    ->name('service-history.terpasang');
  Route::post('/service-history/{id}/terpasang-aktif', [ServiceHistoryController::class, 'terpasangAktif'])
    ->name('service-history.terpasang-aktif');
  Route::delete('/admin/history/kir/{id}', [KirHistoryController::class, 'destroy'])
    ->name('history.kir.destroy');



  Route::get('/admin/stnk/export/pdf', [StnkController::class, 'exportPdf'])
    ->name('stnk.export.pdf');
  Route::delete('/admin/stnk-history/{id}', [StnkHistoryController::class, 'destroy'])
    ->name('stnk-history.destroy');
  Route::post('stnk/{id}/perpanjang', [StnkController::class, 'perpanjang'])
    ->name('stnk.perpanjang');
  Route::resource('stnk-history', StnkHistoryController::class)
    ->only('index');
  Route::get('/stnk-history/export/pdf', [StnkHistoryController::class, 'exportPdf'])
    ->name('stnk-history.export.pdf');


  Route::resource('procuremento', ProcurementoController::class) // Pengadaan - Procurements
    ->except(['create', 'edit', 'show']); // Form CRUD With Modal

  Route::resource('pembayaran', PembayaranController::class) // Pembayaran
    ->except(['show']); // Multiple items structure dengan create.blade.php dan edit.blade.php

  Route::get('pembayaran/{pembayaran}/details', [PembayaranController::class, 'details'])
    ->name('pembayaran.details');

  Route::post('pembayaran/{pembayaran}/ajukan', [PembayaranController::class, 'ajukan'])
    ->name('pembayaran.ajukan');

  Route::post('pembayaran/{pembayaran}/status', [PembayaranController::class, 'updateStatusInline'])
    ->name('pembayaran.status');

  // Setujui pembayaran service (dengan upload bukti)
  Route::post('pembayaran/{pembayaran}/approve-service', [PembayaranController::class, 'approveService'])
    ->name('pembayaran.approve-service');

  // ── Approval Workflow Routes (Pengeluaran Kendaraan) ────────────────────────
  Route::get('pembayaran/{pembayaran}/approval-modal', [PembayaranController::class, 'showApprovalModal'])
    ->name('pembayaran.approval-modal');
  
  Route::post('pembayaran/{pembayaran}/approve', [PembayaranController::class, 'approve'])
    ->name('pembayaran.approve');
  
  Route::post('pembayaran/{pembayaran}/reject', [PembayaranController::class, 'reject'])
    ->name('pembayaran.reject');

  // Per-item approval (GPS multi-item)
  Route::post('pembayaran/{pembayaran}/approve-items', [PembayaranController::class, 'approveItems'])
    ->name('pembayaran.approve-items');

  // Per-item approval (GPS multi-item)
  Route::post('pembayaran/{pembayaran}/approve-items', [PembayaranController::class, 'approveItems'])
    ->name('pembayaran.approve-items');
  
  Route::post('pembayaran/bulk-approve', [PembayaranController::class, 'bulkApprove'])
    ->name('pembayaran.bulk-approve');
  
  Route::post('pembayaran/bulk-reject', [PembayaranController::class, 'bulkReject'])
    ->name('pembayaran.bulk-reject');
  
  Route::delete('pembayaran/{pembayaran}/withdraw', [PembayaranController::class, 'withdraw'])
    ->name('pembayaran.withdraw');
  
  Route::get('pembayaran/{pembayaran}/edit-rejected', [PembayaranController::class, 'editRejected'])
    ->name('pembayaran.edit-rejected');

  // Resubmit rejected items (inline modal — service_part, service_incident, service_asuransi)
  Route::get('pembayaran/{pembayaran}/rejected-items', [PembayaranController::class, 'rejectedItems'])
    ->name('pembayaran.rejected-items');

  // Get source data untuk modal edit (pajak, kir, asuransi_kendaraan)
  Route::get('pembayaran/{pembayaran}/source-data', [PembayaranController::class, 'getSourceData'])
    ->name('pembayaran.source-data');

  Route::get('pembayaran/{pembayaran}/approval-items', [PembayaranController::class, 'approvalItems'])
    ->name('pembayaran.approval-items');

  Route::post('pembayaran/{pembayaran}/resubmit-rejected-items', [PembayaranController::class, 'resubmitRejectedItems'])
    ->name('pembayaran.resubmit-rejected-items');

  // AJAX endpoints untuk form pembayaran service
  Route::get('pembayaran/api/kendaraan-service', [PembayaranController::class, 'apiKendaraan'])
    ->name('pembayaran.api.kendaraan');
  Route::get('pembayaran/api/category-limit', [PembayaranController::class, 'apiCategoryLimit'])
    ->name('pembayaran.api.category-limit');
  Route::post('pembayaran/{pembayaran}/terpasang', [PembayaranController::class, 'terpasang'])
    ->name('pembayaran.terpasang');

  Route::resource('vendoreo', VendoreoController::class) // Manajemen Vendor
    ->except(['create', 'edit', 'show']); // Form CRUD With Modal

  Route::post('/rental/{id}/update-status', [RentalController::class, 'updateStatus'])
    ->name('rental.update-status');
  Route::post('/rental/{id}/update-status2', [RentalController::class, 'toogletatus'])->name('rental.update-status2');
  
  // Status workflow management
  Route::get('/rental/{id}/status-actions', [RentalController::class, 'getStatusActions'])
    ->name('rental.status-actions');
  Route::get('/rental/{id}/validate-completion', [RentalController::class, 'validateCompletion'])
    ->name('rental.validate-completion');
  
  Route::post('/rental/{id}/update-pembayaran-dokumen', [RentalController::class, 'updatePembayaranDokumen'])
    ->name('rental.updatePembayaranDokumen');
  Route::post('/rental/{id}/update-pelunasan', [RentalController::class, 'updatePelunasan'])
    ->name('rental.updatePelunasan');
  Route::post('/rental/{id}/update-biaya-sopir', [RentalController::class, 'updateBiayaSopir'])
    ->name('rental.updateBiayaSopir');
  Route::post('/rental/{id}/update-total-biaya', [RentalController::class, 'updateTotalBiaya'])
    ->name('rental.updateTotalBiaya');

  // Booking routes
  Route::get('/booking/{no_rental}', [App\Http\Controllers\Admin\BookingController::class, 'showBooking'])
    ->name('booking.show');
  Route::post('/booking/{no_rental}/update-pembayaran-dokumen', [App\Http\Controllers\Admin\BookingController::class, 'updatePembayaranDokumen'])
    ->name('booking.updatePembayaranDokumen');
  Route::post('/booking/{no_rental}/update-pelunasan', [App\Http\Controllers\Admin\BookingController::class, 'updatePelunasan'])
    ->name('booking.updatePelunasan');
  Route::post('/booking/{no_rental}/update-status-bulk', [App\Http\Controllers\Admin\BookingController::class, 'updateStatusBulk'])
    ->name('booking.updateStatusBulk');
  Route::get('/booking/{no_rental}/invoice-pdf', [App\Http\Controllers\Admin\BookingController::class, 'invoiceBookingPdf'])
    ->name('booking.invoicePdf');

  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  // Test Chart System (Development only)
  Route::get('/test-chart', function () {
      return view('admin.test-chart');
  })->name('test-chart');

  // Chart Data API
  Route::get('/api/chart-data/{page}', [App\Http\Controllers\Admin\ChartDataController::class, 'getData'])
    ->name('chart.data');

  // API endpoint untuk ceklist kondisi - ambil data kendaraan
  Route::get('api/kendaraan/{id}', [KendaraanController::class, 'getKendaraanData'])
    ->name('api.kendaraan.show');

  Route::resource('kendaraan', KendaraanController::class);

  // Service History per Kendaraan
  Route::get(
    '/kendaraan/{id}/service-history',
    [KendaraanController::class, 'serviceHistory']
  )->name('kendaraan.service-history');

  // Pajak / Asuransi / KIR / GPS History per Kendaraan
  Route::get(
    '/kendaraan/{id}/pajak-history',
    [PajakHistoryController::class, 'kendaraan']
  )->name('kendaraan.pajak-history');

  Route::get(
    '/kendaraan/{id}/asuransi-history',
    [AsuransiHistoryController::class, 'kendaraan']
  )->name('kendaraan.asuransi-history');

  Route::get(
    '/kendaraan/{id}/kir-history',
    [KirHistoryController::class, 'kendaraan']
  )->name('kendaraan.kir-history');

  Route::get(
    '/kendaraan/{id}/gps-history',
    [GpsKendaraanHistoryController::class, 'kendaraan']
  )->name('kendaraan.gps-history');

  Route::patch(
    '/kendaraan/{kendaraan}/status',
    [KendaraanController::class, 'updateStatus']
  )->name('kendaraan.updateStatus');

  Route::delete(
    '/kendaraan/{kendaraan}/foto-masalah',
    [KendaraanController::class, 'deleteFotoMasalah']
  )->name('kendaraan.foto-masalah.delete');



  Route::resource('jenis', JenisController::class);

  Route::resource('kir', KirController::class);

  Route::resource('pelanggan', PelangganController::class)->except(['show']);

  // ── Sopir Routes ──────────────────────────────────────────
  Route::get('/sopir/search', [App\Http\Controllers\Admin\SopirController::class, 'searchSopir'])
      ->name('sopir.search');
  Route::get('/api/sopir/{id}', [App\Http\Controllers\Admin\SopirController::class, 'getSopirData'])
      ->name('sopir.get');
  Route::post('/sopir/{id}/delete-attachment', [App\Http\Controllers\Admin\SopirController::class, 'deleteAttachment'])
      ->name('sopir.delete-attachment');
  Route::resource('sopir', App\Http\Controllers\Admin\SopirController::class);

  Route::get('/members/search', [MemberController::class, 'search'])->name('members.search');
  Route::resource('members', MemberController::class)->except(['create', 'edit']);
  Route::delete('/members/{id}/stnk', [MemberController::class, 'destroyStnk'])->name('members.stnk.destroy');
  Route::delete('/members/{id}/attachment', [MemberController::class, 'destroyAttachment'])->name('members.attachment.destroy');

  Route::resource('member-rental', MemberKendaraanController::class);


  Route::resource('service', ServiceController::class);

  // ── Ceklist Kondisi Routes ──────────────────────────────────
  Route::get('ceklist-kondisi', [App\Http\Controllers\Admin\CeklistKondisiController::class, 'index'])
      ->name('ceklist-kondisi.index');
  Route::get('ceklist-kondisi/create/{kendaraan}', [App\Http\Controllers\Admin\CeklistKondisiController::class, 'create'])
      ->name('ceklist-kondisi.create');
  Route::post('ceklist-kondisi', [App\Http\Controllers\Admin\CeklistKondisiController::class, 'store'])
      ->name('ceklist-kondisi.store');
  Route::get('ceklist-kondisi/{id}', [App\Http\Controllers\Admin\CeklistKondisiController::class, 'show'])
      ->name('ceklist-kondisi.show');
  Route::get('ceklist-kondisi/{id}/print', [App\Http\Controllers\Admin\CeklistKondisiController::class, 'print'])
      ->name('ceklist-kondisi.print');
  Route::delete('ceklist-kondisi/{id}', [App\Http\Controllers\Admin\CeklistKondisiController::class, 'destroy'])
      ->name('ceklist-kondisi.destroy');

  // Route tambahan Service History — HARUS di atas resource agar tidak bentrok dengan {service_history} param
  Route::post('service-history/categories', [ServiceHistoryController::class, 'storeCategory'])
      ->name('service-history.storeCategory');
  Route::delete('service-history/attachment/{id}', [ServiceHistoryController::class, 'destroyAttachment'])
      ->name('service-history.attachment.destroy');
  Route::delete('service-parts/{id}/bukti', [ServiceHistoryController::class, 'deletePartBukti'])
      ->name('service-parts.bukti.delete');
  Route::put('service-parts/{id}/status', [ServiceHistoryController::class, 'updatePartStatus'])
      ->name('service-parts.update-status');
  Route::get('service-history/kendaraan/{id}/data', [ServiceHistoryController::class, 'getKendaraanData'])
      ->name('service-history.kendaraan-data');

  Route::post('service-history/{id}/approve', [ServiceHistoryController::class, 'approve'])
      ->name('service-history.approve');
  Route::post('service-history/{id}/reject', [ServiceHistoryController::class, 'reject'])
      ->name('service-history.reject');

  // Approve / Reject per part (superadmin only)
  Route::middleware(['role:superadmin'])->group(function () {
      Route::post('service-parts/{id}/approve', [ServiceHistoryController::class, 'approvePart'])
          ->name('service-parts.approve');
      Route::post('service-parts/{id}/reject', [ServiceHistoryController::class, 'rejectPart'])
          ->name('service-parts.reject');
  });

  Route::resource('service-history', ServiceHistoryController::class);
  Route::put('service-history/{id}/status', [ServiceHistoryController::class, 'updateStatus'])
    ->name('service-history.update-status');

  Route::resource('service-detail', ServiceDetailController::class);
  Route::put('service/service-detail/{id}/status', [ServiceDetailController::class, 'updateStatus']);
  Route::delete('service-detail/{id}/bukti', [ServiceDetailController::class, 'deleteBukti'])
      ->name('service-detail.bukti.delete');
  Route::delete('service-detail/{id}/attachment', [ServiceDetailController::class, 'deleteAttachment'])
      ->name('service-detail.attachment.delete');

  // Service Asuransi
  Route::resource('service-asuransi', ServiceAsuransiController::class);
  Route::get('service-asuransi/kendaraan/{id}/data', [ServiceAsuransiController::class, 'getKendaraanData'])
      ->name('service-asuransi.kendaraan-data');
  Route::delete('service-asuransi/{id}/bukti', [ServiceAsuransiController::class, 'deleteBukti'])
      ->name('service-asuransi.bukti.delete');
  Route::delete('service-asuransi/{id}/attachment', [ServiceAsuransiController::class, 'deleteAttachment'])
      ->name('service-asuransi.attachment.delete');
  Route::put('service-asuransi/{id}/status', [ServiceAsuransiController::class, 'updateStatus'])
      ->name('service-asuransi.status');
  Route::post('service-asuransi/{id}/ajukan-ulang', [ServiceAsuransiController::class, 'ajukanUlang'])
      ->name('service-asuransi.ajukan-ulang');
  Route::post('service-asuransi/{id}/ajukan-ulang-submit', [ServiceAsuransiController::class, 'ajukanUlangSubmit'])
      ->name('service-asuransi.ajukan-ulang-submit');
  Route::post('service-asuransi/{id}/reset-status-kendaraan', [ServiceAsuransiController::class, 'resetStatusKendaraan'])
      ->name('service-asuransi.reset-status-kendaraan');

  // Reminder Service
  Route::resource('reminder-service', ReminderServiceController::class);
  Route::put('reminder-service/{id}/status', [ReminderServiceController::class, 'updateStatus'])
      ->name('reminder-service.update-status');

  // ── SERVICE INCIDENT ──────────────────────────────────────────────────────
  Route::get('service-incident/create', [ServiceIncidentController::class, 'create'])
      ->name('service-incident.create');
  Route::delete('service-incident-parts/{id}/bukti', [ServiceIncidentController::class, 'deletePartBukti'])
      ->name('service-incident-parts.bukti.delete');
  Route::put('service-incident-parts/{id}/status', [ServiceIncidentController::class, 'updatePartStatus'])
      ->name('service-incident-parts.update-status');
  Route::post('service-incident-parts/{id}/diganti', [ServiceIncidentController::class, 'markDiganti'])
      ->name('service-incident-parts.diganti');
  Route::post('service-incident/{id}/terpasang', [ServiceIncidentController::class, 'terpasang'])
      ->name('service-incident.terpasang');
  Route::delete('service-incident/attachment/{id}', [ServiceIncidentController::class, 'destroyAttachment'])
      ->name('service-incident.attachment.destroy');
  Route::middleware(['role:superadmin'])->group(function () {
      Route::post('service-incident-parts/{id}/approve', [ServiceIncidentController::class, 'approvePart'])
          ->name('service-incident-parts.approve');
      Route::post('service-incident-parts/{id}/reject', [ServiceIncidentController::class, 'rejectPart'])
          ->name('service-incident-parts.reject');
  });
  Route::resource('service-incident', ServiceIncidentController::class)->except(['edit', 'show']);
  Route::put('service-incident/{id}/status', [ServiceIncidentController::class, 'updateStatus'])
      ->name('service-incident.update-status');
  // Resubmit dari PO yang ditolak
  Route::post('service-incident/{poId}/resubmit', [ServiceIncidentController::class, 'resubmit'])
      ->name('service-incident.resubmit');
  // Ajukan ulang dari Pembayaran yang ditolak (AJAX load data + submit)
  Route::get('service-incident/{id}/ajukan-ulang',  [ServiceIncidentController::class, 'ajukanUlang'])
      ->name('service-incident.ajukan-ulang');
  Route::post('service-incident/{id}/ajukan-ulang', [ServiceIncidentController::class, 'ajukanUlangSubmit'])
      ->name('service-incident.ajukan-ulang.submit');

  // Service Categories CRUD + Limit Rules
  // Service Categories - Superadmin Only
  Route::middleware(['role:superadmin'])->group(function () {
      // Ajax endpoint HARUS di atas resource agar tidak bentrok dengan {service_category} param
      Route::get('service-categories/limit-for',       [ServiceCategoryController::class, 'getLimitFor'])
          ->withoutMiddleware('role:superadmin') // Allow all users untuk get limit (dipake di form)
          ->name('service-categories.limit-for');
      Route::resource('service-categories', ServiceCategoryController::class)->except(['show', 'create', 'edit']);
      Route::post('service-categories/{id}/limits',    [ServiceCategoryController::class, 'storeLimitRule'])
          ->name('service-categories.limits.store');
      Route::put('service-categories/limits/{limitId}', [ServiceCategoryController::class, 'updateLimitRule'])
          ->name('service-categories.limits.update');
      Route::delete('service-categories/limits/{limitId}', [ServiceCategoryController::class, 'destroyLimitRule'])
          ->name('service-categories.limits.destroy');
      Route::post('service-categories/limits/{limitId}/geser-km', [ServiceCategoryController::class, 'geserLimitKm'])
          ->name('service-categories.limits.geser-km');
      Route::post('service-categories/limits/{limitId}/reset', [ServiceCategoryController::class, 'resetLimit'])
          ->name('service-categories.limits.reset');
  });



  Route::resource('supplier', SupplierController::class);

  Route::resource('user', UserController::class);

  Route::resource('asuransi', AsuransiController::class);

  Route::resource('jenis-asuransi', JenisAsuransiController::class);

  Route::resource('asuransi-kendaraan', AsuransiKendaraanController::class);

  Route::resource('gps', GpsController::class);

  Route::resource('history', historyController::class);

  Route::resource('gps-kendaraan', GpskendaraanController::class);

  Route::resource('stnk', StnkController::class);


  Route::resource('keuangan', KeuanganController::class);

  Route::post('rental/{id}/status', [RentalController::class, 'updateStatus'])
    ->name('rental.updateStatus');

  Route::post('/rental/{id}/update-pembayaran-dokumen', [RentalController::class, 'updatePembayaranDokumen'])
    ->name('rental.updatePembayaranDokumen');

  // Routes lama (masih bisa dipakai jika mau per item)
  Route::post('/rental/{id}/update-metode-pembayaran', [RentalController::class, 'updateMetodePembayaran'])
    ->name('rental.updateMetodePembayaran');

  Route::post('/rental/{id}/update-jenis-pembayaran', [RentalController::class, 'updateJenisPembayaran'])
    ->name('rental.updateJenisPembayaran');

  Route::post('/rental/{id}/update-invoice', [RentalController::class, 'updateInvoice'])
    ->name('rental.updateInvoice');

  Route::post('/rental/{id}/update-kelayakan', [RentalController::class, 'updateKelayakan'])
    ->name('rental.updateKelayakan');

  Route::post('/rental/{id}/pelunasan', [RentalController::class, 'pelunasan'])
    ->name('rental.pelunasan');

  Route::post(
    'rental/{id}/tambah-biaya',
    [RentalController::class, 'tambahBiaya']
  )->name('rental.tambahBiaya');


  Route::post('/admin/rental/{id}/upload-bukti', [RentalController::class, 'uploadBuktiTf'])
    ->name('rental.uploadBuktiTf');

  Route::resource('rental', RentalController::class)
    ->except(['create', 'edit']);

  // Laporan Booking - Scoped to specific rental
  Route::get('/rental/{rentalId}/laporan-booking', [RentalController::class, 'laporanBooking'])
    ->name('rental.laporan-booking');
  Route::get('/rental/{rentalId}/laporan-booking/create', [RentalController::class, 'laporanBookingCreate'])
    ->name('rental.laporan-booking.create');

  // ── LAPORAN BOOKING ────────────────────────────────────────
  Route::resource('laporan-booking', \App\Http\Controllers\Admin\LaporanBookingController::class)
    ->except(['index', 'create']);
  Route::delete('/laporan-booking/{id}/delete-lampiran', [\App\Http\Controllers\Admin\LaporanBookingController::class, 'deleteLampiran'])
    ->name('laporan-booking.delete-lampiran');

  // ── SOPIR (Driver Management) ────────────────────────────────────────
  Route::resource('sopir', \App\Http\Controllers\Admin\SopirController::class);
  Route::delete('/sopir/{id}/delete-attachment', [\App\Http\Controllers\Admin\SopirController::class, 'deleteAttachment'])
    ->name('sopir.delete-attachment');
  
  // API endpoints for sopir autosuggest
  Route::get('/admin/sopir/search', [\App\Http\Controllers\Admin\SopirController::class, 'searchSopir'])
    ->name('sopir.search');
  Route::get('/admin/sopir/{id}/data', [\App\Http\Controllers\Admin\SopirController::class, 'getSopirData'])
    ->name('sopir.get-data');
  
  // API endpoint for keluarga data (for edit modal)
  Route::get('/sopir/{id}/keluarga', [\App\Http\Controllers\Admin\SopirController::class, 'getKeluargaData'])
    ->name('sopir.keluarga');

  // ── SOPIR KELUARGA ────────────────────────────────────────
  Route::post('/sopir-keluarga', [\App\Http\Controllers\Admin\SopirKeluargaController::class, 'store'])
    ->name('sopir-keluarga.store');
  Route::get('/sopir-keluarga/{id}', [\App\Http\Controllers\Admin\SopirKeluargaController::class, 'show'])
    ->name('sopir-keluarga.show');
  Route::put('/sopir-keluarga/{id}', [\App\Http\Controllers\Admin\SopirKeluargaController::class, 'update'])
    ->name('sopir-keluarga.update');
  Route::delete('/sopir-keluarga/{id}', [\App\Http\Controllers\Admin\SopirKeluargaController::class, 'destroy'])
    ->name('sopir-keluarga.destroy');
  Route::post('/sopir-keluarga/{id}/delete-attachment', [\App\Http\Controllers\Admin\SopirKeluargaController::class, 'deleteAttachment'])
    ->name('sopir-keluarga.delete-attachment');

  // ── PEMBAYARAN SOPIR ────────────────────────────────────────
  Route::post('/rental/{rentalId}/sopir/pembayaran', [\App\Http\Controllers\Admin\PembayaranSopirController::class, 'store'])
    ->name('pembayaran-sopir.store');
  Route::get('/pembayaran-sopir', [\App\Http\Controllers\Admin\PembayaranSopirController::class, 'index'])
    ->name('pembayaran-sopir.index');
  Route::get('/pembayaran-sopir/{id}', [\App\Http\Controllers\Admin\PembayaranSopirController::class, 'show'])
    ->name('pembayaran-sopir.show');

  // ── BATAS ZONA ────────────────────────────────────────
  Route::post('/rental/{rentalId}/batas-zona', [\App\Http\Controllers\Admin\BatasZonaController::class, 'store'])
    ->name('batas-zona.store');
  Route::delete('/batas-zona/{id}', [\App\Http\Controllers\Admin\BatasZonaController::class, 'destroy'])
    ->name('batas-zona.destroy');

  // ── SERAH TERIMA ────────────────────────────────────────
  Route::get('serahterima', [App\Http\Controllers\Admin\SerahterimaController::class, 'index'])
    ->name('serahterima.index');
  
  // Booking routes
  Route::post('serahterima/booking', [App\Http\Controllers\Admin\SerahterimaController::class, 'storeBooking'])
    ->name('serahterima.booking.store');
  Route::put('serahterima/booking/{id}', [App\Http\Controllers\Admin\SerahterimaController::class, 'updateBooking'])
    ->name('serahterima.booking.update');
  Route::delete('serahterima/booking/{id}', [App\Http\Controllers\Admin\SerahterimaController::class, 'destroyBooking'])
    ->name('serahterima.booking.destroy');
  
  // Kontrak routes
  Route::post('serahterima/kontrak', [App\Http\Controllers\Admin\SerahterimaController::class, 'storeKontrak'])
    ->name('serahterima.kontrak.store');
  Route::put('serahterima/kontrak/{id}', [App\Http\Controllers\Admin\SerahterimaController::class, 'updateKontrak'])
    ->name('serahterima.kontrak.update');
  Route::delete('serahterima/kontrak/{id}', [App\Http\Controllers\Admin\SerahterimaController::class, 'destroyKontrak'])
    ->name('serahterima.kontrak.destroy');

  Route::resource('hutang-vendor', HutangVendorController::class);

  Route::resource('budgeting', BudgetingController::class);

  Route::resource('konsolidasi', KonsolidasiController::class);

  Route::resource('efaktur', EfakturController::class);

  Route::resource('bupot', BupotController::class);

  Route::resource('rekonsiliasi', RekonsiliasiController::class);

  Route::resource('virtual', VirtualController::class);

  Route::resource('bukubesar', BukubesarController::class);

  Route::resource('pajak', PajakController::class);

  Route::resource('aging_ap', Aging_ApsController::class);

  Route::post('/aging-ar/{id}/bayar', [AgingArController::class, 'bayar'])->name('aging_ar.bayar');
  Route::get('/aging_ar/lunas', [AgingArController::class, 'lunas'])->name('aging_ar.lunas.index');
  Route::get('/aging_ar/reminder', [AgingArController::class, 'reminder'])
    ->name('aging_ar.reminder');
  Route::resource('aging_ar', AgingARController::class)
    ->except(['show']);





  Route::get('invoice/{id}/print', [InvoicesController::class, 'print'])
    ->name('invoices.print');
  Route::post('invoice/{id}/recalculate-summary', [InvoicesController::class, 'recalculateSummary'])
    ->name('invoices.recalculateSummary');
  Route::post('invoice/{id}/send-email', [InvoicesController::class, 'sendEmail'])
    ->name('invoices.email');
  Route::get('invoices/ttd-library', [InvoicesController::class, 'ttdLibrary'])
    ->name('invoices.ttd-library');
  Route::get('invoices/export/excel', [InvoicesController::class, 'exportExcel'])
    ->name('invoices.export.excel');
  Route::get('invoices/lookup-kontrak', [InvoicesController::class, 'lookupKontrak'])
    ->name('invoices.lookup-kontrak');
  Route::get('invoices/{invoice}/compute-total', [InvoicesController::class, 'getComputedTotal'])
    ->name('invoices.compute-total');
  Route::resource('invoices', InvoicesController::class);

  // Task 5: Tambah pembayaran cicilan langsung dari detail invoice
  Route::post('invoices/{invoice}/payments', [InvoicesController::class, 'addPayment'])
    ->name('invoices.payments.store');

  // ── PERIODE & REMAKS (nested, AJAX) ────────────────────────
  Route::prefix('invoices/{invoice}/periodes')->group(function () {
    Route::get('/',                                      [InvoicePeriodeController::class, 'index'])        ->name('invoices.periodes.index');
    Route::post('/',                                     [InvoicePeriodeController::class, 'store'])        ->name('invoices.periodes.store');
    Route::put('/{periode}',                             [InvoicePeriodeController::class, 'update'])       ->name('invoices.periodes.update');
    Route::delete('/{periode}',                          [InvoicePeriodeController::class, 'destroy'])      ->name('invoices.periodes.destroy');
    Route::post('/{periode}/remaks',                     [InvoicePeriodeController::class, 'storeRemak'])   ->name('invoices.periodes.remaks.store');
    Route::put('/{periode}/remaks/{remak}',              [InvoicePeriodeController::class, 'updateRemak'])  ->name('invoices.periodes.remaks.update');
    Route::delete('/{periode}/remaks/{remak}',           [InvoicePeriodeController::class, 'destroyRemak']) ->name('invoices.periodes.remaks.destroy');
  });

  Route::get('/payments/pdf', [PaymentsController::class, 'exportPdf'])
    ->name('payments.pdf');
  Route::get('/payments/export/excel', [PaymentsController::class, 'exportExcel'])
    ->name('payments.export.excel');
  Route::resource('payments', PaymentsController::class);


  Route::resource('summary', SummaryController::class);
  Route::delete('/summary/destroy-by-kontrak/{kontrak_id}', [SummaryController::class, 'destroyByKontrak'])
    ->name('summary.destroyByKontrak');
  Route::get('/summary/kontrak/{kontrak_id}/detail', [SummaryController::class, 'detailKontrak'])
    ->name('summary.detailKontrak');
  Route::get('/admin/summary/pdf', [SummaryController::class, 'exportPdf'])
    ->name('summary.pdf');
  Route::get('/summary/export/excel', [SummaryController::class, 'exportExcel'])
    ->name('summary.export.excel');

  Route::get('/reminders/pdf', [ReminderController::class, 'exportPdf'])
    ->name('reminders.pdf');
  Route::get('/reminders/export/excel', [ReminderController::class, 'exportExcel'])
    ->name('reminders.export.excel');
  Route::resource('reminders', ReminderController::class);


  // ── PENAWARAN ─── custom routes HARUS sebelum resource ──────────────
  Route::get('/penawaran/customer-search', [InvPenawaranController::class, 'customerSearch'])
    ->name('penawaran.customer-search');
  Route::get('/penawaran/rental-bookings', [InvPenawaranController::class, 'getRentalBookings'])
    ->name('penawaran.rental-bookings');
  Route::get('/penawaran/rental/{noRental}', [InvPenawaranController::class, 'getRentalByNoRental'])
    ->name('penawaran.rental-detail');
  Route::get('/admin/penawaran/pdf', [InvPenawaranController::class, 'exportPdf'])
    ->name('penawaran.pdf');
  Route::get('/penawaran/export/excel', [InvPenawaranController::class, 'exportExcel'])
    ->name('penawaran.export.excel');
  Route::post('penawaran/{id}/approve', [InvPenawaranController::class, 'approve'])
    ->name('penawaran.approve');
  Route::get('penawaran/{id}/download-draft', [InvPenawaranController::class, 'downloadDraft'])
    ->name('penawaran.download-draft');
  Route::post('/penawaran/{id}/reject', [InvPenawaranController::class, 'reject'])
    ->name('penawaran.reject');
  Route::get('penawaran/{id}/print', [InvPenawaranController::class, 'printView'])
    ->name('penawaran.print');
  Route::resource('penawaran', InvPenawaranController::class)
    ->except(['create', 'show']);

  Route::get('/kontrak/pdf', [InvKontrakController::class, 'pdf'])
    ->name('kontrak.pdf');
  Route::get('/kontrak/export/excel', [InvKontrakController::class, 'exportExcel'])
    ->name('kontrak.export.excel');
  Route::get('/kontrak/{id}/regenerate-draft', [InvKontrakController::class, 'regenerateDraft'])
    ->name('kontrak.regenerate-draft');
  Route::get('/kontrak/{id}/draft-print', [InvKontrakController::class, 'draftPrint'])
    ->name('kontrak.draft-print');

  // Approve & Selesai workflow
  Route::post('/kontrak/{id}/approve', [InvKontrakController::class, 'approve'])
    ->name('kontrak.approve');
  Route::post('/kontrak/{id}/selesai', [InvKontrakController::class, 'selesai'])
    ->name('kontrak.selesai');

  // AJAX: get penawaran detail untuk auto-fill form
  Route::get('/kontrak/penawaran/{id}/detail', [InvKontrakController::class, 'getPenawaranDetail'])
    ->name('kontrak.penawaran.detail');

  Route::resource('kontrak', InvKontrakController::class);

  // ── DATA LEASING ────────────────────────────────────────────────────
  Route::get('/data-leasing/template', [DataLeasingController::class, 'exportTemplate'])
    ->name('data-leasing.template');
  Route::get('/data-leasing/export', [DataLeasingController::class, 'exportData'])
    ->name('data-leasing.export');
  Route::get('/data-leasing/export-full', [DataLeasingController::class, 'exportLeasing'])
    ->name('data-leasing.export-full');
  Route::get('/data-kontrak/export-full', [DataKontrakController::class, 'exportKontrak'])
    ->name('data-kontrak.export-full');
  Route::post('/data-leasing/import', [DataLeasingController::class, 'import'])
    ->name('data-leasing.import');
  Route::get('/data-leasing/data-kontrak/{id}/detail', [DataLeasingController::class, 'getDataKontrakDetail'])
    ->name('data-leasing.data-kontrak-detail');
  Route::resource('data-leasing', DataLeasingController::class)
    ->except(['create', 'edit', 'show']);

  // ── CHART DATA API ──────────────────────────────────────────────────
  Route::get('/admin/chart-data/{page}', [ChartDataController::class, 'getData'])
    ->name('chart-data');

  // ── DATA KONTRAK ─────────────────────────────────────────────────────
  Route::get('/data-kontrak/generate-no', [DataKontrakController::class, 'generateNoKontrak'])
    ->name('data-kontrak.generate-no');
  Route::get('/data-kontrak/kendaraan/{id}/detail', [DataKontrakController::class, 'getKendaraanDetail'])
    ->name('data-kontrak.kendaraan-detail');
  Route::delete('/data-kontrak/attachment/{id}', [DataKontrakController::class, 'destroyAttachment'])
    ->name('data-kontrak.attachment.destroy');
  Route::resource('data-kontrak', DataKontrakController::class)
    ->except(['create', 'edit', 'show']);

  Route::get('/setting', [SettingController::class, 'index'])
    ->name('setting.index');

  Route::post('/setting', [SettingController::class, 'update'])
    ->name('setting.update');

  // ── LEGAL ────────────────────────────────────────────────────
  Route::get('legal-document/pdf', [LegalDocumentController::class, 'pdf'])->name('legal-document.pdf');
  Route::resource('legal-document', LegalDocumentController::class)->except(['create', 'edit']);

  Route::get('kontrak-aktif/pdf', [KontrakAktifController::class, 'pdf'])->name('kontrak-aktif.pdf');
  Route::resource('kontrak-aktif', KontrakAktifController::class)->except(['create', 'edit']);

  Route::get('review-legal/pdf', [ReviewLegalController::class, 'pdf'])->name('review-legal.pdf');
  Route::resource('review-legal', ReviewLegalController::class)->except(['create', 'edit']);

  Route::get('hak-hukum/pdf', [HakHukumController::class, 'pdf'])->name('hak-hukum.pdf');
  Route::resource('hak-hukum', HakHukumController::class)->except(['create', 'edit']);

  Route::get('litigasi/pdf', [LitigasiController::class, 'pdf'])->name('litigasi.pdf');
  Route::resource('litigasi', LitigasiController::class)->except(['create', 'edit']);

  Route::get('sertifikasi-perizinan/pdf', [SertifikasiPerizinanController::class, 'pdf'])->name('sertifikasi-perizinan.pdf');
  Route::resource('sertifikasi-perizinan', SertifikasiPerizinanController::class)->except(['create', 'edit']);

  Route::get('daftar-notaris/pdf', [DaftarNotarisController::class, 'pdf'])->name('daftar-notaris.pdf');
  Route::resource('daftar-notaris', DaftarNotarisController::class)->except(['create', 'edit']);

  

  // BUG
  // Schedule::command('app:reminder-pajak-command')
  // ->everyMinute();


  // attachment
  Route::delete('/pajak/attachment/{id}', [PajakController::class, 'destroyAttachment'])->name('pajak.attachment.destroy');
  Route::delete('/gps-kendaraan/attachment/{id}', [GpsKendaraanController::class, 'destroyAttachment'])->name('gps.attachment.destroy');
  Route::delete('/asuransi-kendaraan/attachment/{id}', [AsuransiKendaraanController::class, 'destroyAttachment'])->name('asuransi.attachment.destroy');
  Route::delete('/kir/attachment/{id}', [KirController::class, 'destroyAttachment'])->name('kir.attachment.destroy');
  Route::delete('/service-history/attachment/{id}', [ServiceHistoryController::class, 'destroyAttachment'])->name('service-history.attachment.destroy');

  // ── DETAIL AJAX (modal per-record) ──────────────────────────────────────
  Route::get('/pajak/{id}/detail',             [PajakController::class,             'detail'])->name('pajak.detail');
  Route::get('/asuransi-kendaraan/{id}/detail',[AsuransiKendaraanController::class, 'detail'])->name('asuransi-kendaraan.detail');
  Route::get('/gps-kendaraan/{id}/detail',     [GpsKendaraanController::class,      'detail'])->name('gps-kendaraan.detail');
  Route::get('/kir/{id}/detail',               [KirController::class,               'detail'])->name('kir.detail');

  // AutoSuggest
  Route::get('/ajax/pelanggan', [AgingArController::class, 'searchMember']);
  Route::get('/ajax/invoices', [AgingArController::class, 'searchInvoice']);

  // ── PURCHASE ───────────────────────────────────────────────
  Route::resource('requestfor-quotation', RequestforQuotationController::class)->except(['create', 'edit', 'show']);
  
  // Purchase Order routes dengan approval actions
  Route::prefix('purchase-order')->name('purchase-order.')->group(function () {
      Route::get('/', [PurchaseOrderController::class, 'index'])->name('index');
      Route::post('/', [PurchaseOrderController::class, 'store'])->name('store');
      Route::get('/{id}/detail', [PurchaseOrderController::class, 'detail'])->name('detail');
      Route::post('/{id}/approve', [PurchaseOrderController::class, 'approve'])->name('approve');
      Route::post('/{id}/approve-items', [PurchaseOrderController::class, 'approveItems'])->name('approve-items');
      Route::post('/{id}/approve-simple', [PurchaseOrderController::class, 'approveSimple'])->name('approve-simple');
      Route::post('/{id}/reject', [PurchaseOrderController::class, 'reject'])->name('reject');
      Route::post('/{id}/reject-simple', [PurchaseOrderController::class, 'rejectSimple'])->name('reject-simple');
      Route::post('/{id}/resubmit', [PurchaseOrderController::class, 'resubmit'])->name('resubmit');
      Route::post('/{id}/resubmit-simple', [PurchaseOrderController::class, 'resubmitSimple'])->name('resubmit-simple');
      Route::post('/{id}/resubmit-modal', [PurchaseOrderController::class, 'resubmitModal'])->name('resubmit-modal');
      Route::post('/{id}/resubmit-update', [PurchaseOrderController::class, 'resubmitUpdate'])->name('resubmit-update');
      Route::post('/{id}/resubmit-service-asuransi', [PurchaseOrderController::class, 'resubmitServiceAsuransi'])->name('resubmit-service-asuransi');
      Route::post('/{id}/resubmit-service-incident', [PurchaseOrderController::class, 'resubmitServiceIncident'])->name('resubmit-service-incident');
      Route::post('/{id}/resubmit-gps-partial', [PurchaseOrderController::class, 'resubmitGpsPartial'])->name('resubmit-gps-partial');
      Route::put('/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->name('update');
      Route::delete('/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->name('destroy');
  });
  
  Route::resource('vendor-pricelist', VendorPricelistController::class)->except(['create', 'edit', 'show']);
  Route::resource('approval-workflow', ApprovalWorkflowController::class)->except(['create', 'edit', 'show']);
  Route::resource('dropshipping', DropshippingController::class)->except(['create', 'edit', 'show']);
  Route::resource('vendor-performance', VendorPerformanceController::class)->except(['create', 'edit', 'show']);

  // ── IT TECHNOLOGY ──────────────────────────────────────────
  Route::resource('assetm', ItassetManagementController::class)->except(['create', 'edit', 'show']);
  Route::resource('softwarel', SoftwareLicenseController::class)->except(['create', 'edit', 'show']);
  Route::resource('helpdesk', HelpdeskSupportController::class)->except(['create', 'edit', 'show']);
  Route::resource('useraccess', UserAccessController::class)->except(['create', 'edit', 'show']);
  Route::resource('networkm', NetworkMonitoringController::class)->except(['create', 'edit', 'show']);
  Route::resource('cybers', CybersecurityController::class)->except(['create', 'edit', 'show']);
  Route::resource('emaild', EmailDomainController::class)->except(['create', 'edit', 'show']);
  Route::resource('serverc', ServerCloudController::class)->except(['create', 'edit', 'show']);
  Route::resource('systemb', SystemBackupController::class)->except(['create', 'edit', 'show']);
  Route::resource('projectm', ProjectManagementController::class)->except(['create', 'edit', 'show']);
  Route::resource('devops', DevopsController::class)->except(['create', 'edit', 'show']);
  Route::resource('policyc', PolicyComplianceController::class)->except(['create', 'edit', 'show']);

  // ── HRD ────────────────────────────────────────────────────
  Route::resource('struktur', StrukturOrganisasiController::class)->except(['create', 'edit', 'show']);
  Route::resource('departemen', DepartemenController::class)->except(['create', 'edit', 'show']);
  Route::resource('skills', SkillMatrixController::class)->except(['create', 'edit', 'show']);
  Route::resource('presensi', PresensiController::class)->except(['create', 'edit', 'show']);
  Route::resource('shift', ShiftLemburController::class)->except(['create', 'edit', 'show']);
  Route::resource('payroll', PayrollController::class)->except(['create', 'edit', 'show']);
  Route::resource('cuti', CutiIzinController::class)->except(['create', 'edit', 'show']);
  Route::resource('kpi', KpiAppraisalController::class)->except(['create', 'edit', 'show']);
  Route::resource('resign', ResignOffboardingController::class)->except(['create', 'edit', 'show']);
  Route::resource('hrd-file', HrdFileController::class)->except(['create', 'edit', 'show']);

  // ── SALES ────────────────────────────────────────────────────────────────
  Route::get('crm-prospek/pdf', [CrmProspekController::class, 'pdf'])->name('crm-prospek.pdf');
  Route::resource('crm-prospek', CrmProspekController::class)->except(['create', 'edit']);

  Route::get('penawaran-sales/pdf', [PenawaranSalesController::class, 'pdf'])->name('penawaran-sales.pdf');
  Route::resource('penawaran-sales', PenawaranSalesController::class)->except(['create', 'edit']);

  Route::get('sales-order/pdf', [SalesOrderController::class, 'pdf'])->name('sales-order.pdf');
  Route::resource('sales-order', SalesOrderController::class)->except(['create', 'edit']);

  Route::get('pricelist-diskon/pdf', [PricelistDiskonController::class, 'pdf'])->name('pricelist-diskon.pdf');
  Route::resource('pricelist-diskon', PricelistDiskonController::class)->except(['create', 'edit']);

  Route::get('target-penjualan/pdf', [TargetPenjualanController::class, 'pdf'])->name('target-penjualan.pdf');
  Route::resource('target-penjualan', TargetPenjualanController::class)->except(['create', 'edit']);

  Route::get('komisi-sales/pdf', [KomisiSalesController::class, 'pdf'])->name('komisi-sales.pdf');
  Route::resource('komisi-sales', KomisiSalesController::class)->except(['create', 'edit']);

  Route::get('retur-penjualan/pdf', [ReturPenjualanController::class, 'pdf'])->name('retur-penjualan.pdf');
  Route::resource('retur-penjualan', ReturPenjualanController::class)->except(['create', 'edit']);

  Route::get('signature-dokumen/pdf', [SignatureDokumenController::class, 'pdf'])->name('signature-dokumen.pdf');
  Route::resource('signature-dokumen', SignatureDokumenController::class)->except(['create', 'edit']);

  // ── MARKETING ───────────────────────────────────────────────────────────
  Route::get('kampanye/pdf', [KampanyeController::class, 'pdf'])->name('kampanye.pdf');
  Route::resource('kampanye', KampanyeController::class)->except(['create', 'edit']);

  Route::get('otomatisasi/pdf', [OtomatisasiController::class, 'pdf'])->name('otomatisasi.pdf');
  Route::resource('otomatisasi', OtomatisasiController::class)->except(['create', 'edit', 'show']);

  Route::get('segmentasi/pdf', [SegmentasiController::class, 'pdf'])->name('segmentasi.pdf');
  Route::resource('segmentasi', SegmentasiController::class)->except(['create', 'edit', 'show']);

  Route::get('loyalty/pdf', [LoyaltyController::class, 'pdf'])->name('loyalty.pdf');
  Route::resource('loyalty', LoyaltyController::class)->except(['create', 'edit', 'show']);

  Route::get('afiliasi/pdf', [AfiliasiController::class, 'pdf'])->name('afiliasi.pdf');
  Route::resource('afiliasi', AfiliasiController::class)->except(['create', 'edit', 'show']);

  Route::get('sosmedp/pdf', [SosmedpController::class, 'pdf'])->name('sosmedp.pdf');
  Route::resource('sosmedp', SosmedpController::class)->except(['create', 'edit', 'show']);

  Route::get('trackingutm/pdf', [TrackingutmController::class, 'pdf'])->name('trackingutm.pdf');
  Route::resource('trackingutm', TrackingutmController::class)->except(['create', 'edit', 'show']);

  Route::get('adsintegration/pdf', [AdsIntegrationController::class, 'pdf'])->name('adsintegration.pdf');
  Route::resource('adsintegration', AdsIntegrationController::class)->except(['create', 'edit', 'show']);

  // ── PROJECT ─────────────────────────────────────────────────────────────
  Route::prefix('project')->name('project.')->group(function () {
    Route::get('induk-proyek/pdf', [IndukProyekController::class, 'pdf'])->name('induk-proyek.pdf');
    Route::resource('induk-proyek', IndukProyekController::class)->except(['create', 'edit']);

    Route::get('planning/pdf', [ProjectPlanningController::class, 'pdf'])->name('planning.pdf');
    Route::resource('planning', ProjectPlanningController::class)->except(['create', 'edit']);

    Route::get('timeline/pdf', [ProjectTimelineController::class, 'pdf'])->name('timeline.pdf');
    Route::resource('timeline', ProjectTimelineController::class)->except(['create', 'edit']);

    Route::get('cost/pdf', [ProjectCostController::class, 'pdf'])->name('cost.pdf');
    Route::resource('cost', ProjectCostController::class)->except(['create', 'edit']);

    Route::get('risk/pdf', [ProjectRiskController::class, 'pdf'])->name('risk.pdf');
    Route::resource('risk', ProjectRiskController::class)->except(['create', 'edit']);

    Route::get('dokumen/pdf', [DokumenProyekController::class, 'pdf'])->name('dokumen.pdf');
    Route::resource('dokumen', DokumenProyekController::class)->except(['create', 'edit']);

    Route::get('pembelian/pdf', [PembelianProyekController::class, 'pdf'])->name('pembelian.pdf');
    Route::resource('pembelian', PembelianProyekController::class)->except(['create', 'edit']);
  });
  // ── ASSET MANAGEMENT ──────────────────────────────────────────────────────
  Route::resource('asset/induk',        IndukAssetController::class,        ['as' => 'asset'])->except(['create', 'edit', 'show']);
  Route::resource('asset/pergerakan',   PergerakanAssetController::class,   ['as' => 'asset'])->except(['create', 'edit', 'show']);
  Route::resource('asset/pemeliharaan', PemeliharaanAssetController::class, ['as' => 'asset'])->except(['create', 'edit', 'show']);
  Route::resource('asset/penyusutan',   PenyusutanAssetController::class,   ['as' => 'asset'])->except(['create', 'edit', 'show']);
  Route::resource('asset/perolehan',    PerolehanAssetController::class,    ['as' => 'asset'])->except(['create', 'edit', 'show']);
  Route::resource('asset/dihapuskan',   AssetDihapuskanController::class,   ['as' => 'asset'])->except(['create', 'edit', 'show']);
  Route::resource('asset/dokumentasi',  DokumentasiAssetController::class,  ['as' => 'asset'])->except(['create', 'edit', 'show']);
  Route::resource('asset/pj',           PenanggungJawabController::class,   ['as' => 'asset'])->except(['create', 'edit', 'show']);
  Route::resource('asset/audit',        AuditAssetController::class,        ['as' => 'asset'])->except(['create', 'edit', 'show']);

  // ── CHART DATA (centralized AJAX endpoint) ──────────────────────────────
  Route::get('/chart-data/{page}', [\App\Http\Controllers\Admin\ChartDataController::class, 'getData'])
    ->name('chart-data');

  // ── LAPORAN KEHILANGAN ───────────────────────────────────────────────────
  Route::get('/laporan-kehilangan',                      [LaporanKehilanganController::class, 'index'])             ->name('laporan-kehilangan.index');
  Route::get('/laporan-kehilangan/create',               [LaporanKehilanganController::class, 'create'])            ->name('laporan-kehilangan.create');
  Route::post('/laporan-kehilangan',                     [LaporanKehilanganController::class, 'store'])             ->name('laporan-kehilangan.store');
  Route::post('/laporan-kehilangan/tambah-laporan',      [LaporanKehilanganController::class, 'tambahLaporanIndex'])->name('laporan-kehilangan.tambah-laporan-index');
  Route::get('/laporan-kehilangan/{id}',                 [LaporanKehilanganController::class, 'show'])              ->name('laporan-kehilangan.show');
  Route::post('/laporan-kehilangan/{id}/status',         [LaporanKehilanganController::class, 'updateStatus'])      ->name('laporan-kehilangan.update-status');
  Route::post('/laporan-kehilangan/{id}/tambah-laporan', [LaporanKehilanganController::class, 'tambahLaporan'])     ->name('laporan-kehilangan.tambah-laporan');
  Route::delete('/laporan-kehilangan/{id}',              [LaporanKehilanganController::class, 'destroy'])           ->name('laporan-kehilangan.destroy');
});


// DEBUG ROUTE - HAPUS SETELAH SELESAI
Route::get('/debug-booking-data', function() {
    $items = DB::table('inv_penawaran_items')
        ->select('id', 'penawaran_id', 'rental_id', 'kendaraan_id')
        ->latest('id')
        ->take(5)
        ->get();
    
    $rentals = DB::table('rentals')
        ->select('id', 'no_rental', 'status', 'kendaraan_id', 'member_id')
        ->latest('id')
        ->take(5)
        ->get();
    
    $penawarans = DB::table('inv_penawarans')
        ->select('id', 'no_penawaran', 'status')
        ->latest('id')
        ->take(5)
        ->get();
    
    return response()->json([
        'inv_penawaran_items' => $items,
        'rentals' => $rentals,
        'penawarans' => $penawarans,
    ], 200, [], JSON_PRETTY_PRINT);
});
