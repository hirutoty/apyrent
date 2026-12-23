<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Booking;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\BiayaTambahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Keuangan;
use App\Models\Bukubesar;
use App\Models\Sopir;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use App\Models\Setting;

class RentalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST + MODAL CREATE
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        // Query dasar untuk mendapatkan data rental
        $query = Rental::with(['kendaraan', 'pelanggan', 'sopir']);

        if ($request->search) {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%' . $request->search . '%');
            })->orWhereHas('kendaraan', function ($q) use ($request) {
                $q->where('merk', 'like', '%' . $request->search . '%')
                    ->orWhere('nopol', 'like', '%' . $request->search . '%');
            })->orWhere('no_rental', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Ambil data dan group by no_rental
        $allRentalsForPage = $query->latest()->get();
        
        // Group by no_rental untuk tampilan expand row
        $groupedRentals = $allRentalsForPage->groupBy('no_rental')->map(function($group) {
            $first = $group->first();
            return (object) [
                'no_rental' => $first->no_rental,
                'member' => $first->pelanggan,
                'created_at' => $first->created_at,
                'total_kendaraan' => $group->count(),
                'total_biaya' => $group->sum('total_biaya'),
                'status' => $first->status, // Status dari rental pertama
                'items' => $group, // Detail per kendaraan
            ];
        })->values();
        
        // Manual pagination untuk grouped data
        $currentPage = $request->get('page', 1);
        $perPage = 15;
        $currentPageData = $groupedRentals->forPage($currentPage, $perPage);
        
        $rentals = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageData,
            $groupedRentals->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Calculate summary
        $totalKendaraan = $groupedRentals->sum('total_kendaraan');
        $totalPendapatan = $groupedRentals->sum('total_biaya');

        // ── SUMMARY AGGREGATE (count per rental individual, bukan per group) ──
        $summaryQuery    = Rental::query();
        if ($request->search) {
            $summaryQuery->where(function ($q) use ($request) {
                $q->whereHas('pelanggan', function ($q2) use ($request) {
                    $q2->where('nama_pelanggan', 'like', '%' . $request->search . '%');
                })->orWhereHas('kendaraan', function ($q2) use ($request) {
                    $q2->where('merk', 'like', '%' . $request->search . '%')
                        ->orWhere('nopol', 'like', '%' . $request->search . '%');
                })->orWhere('no_rental', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->status) {
            $summaryQuery->where('status', $request->status);
        }
        
        // Total rental = jumlah row rental (per item/kendaraan)
        $totalRental     = (clone $summaryQuery)->count();
        $totalPendapatan = (clone $summaryQuery)->sum('total_biaya');
        
        // Count status per rental individual (bukan per group)
        $countPending    = (clone $summaryQuery)->where('status', 'Pending')->count();
        $countBooking    = (clone $summaryQuery)->where('status', 'booking')->count();
        $countAktif      = (clone $summaryQuery)->where('status', 'aktif')->count();
        $countSelesai    = (clone $summaryQuery)->where('status', 'selesai')->count();
        $countBatal      = (clone $summaryQuery)->where('status', 'batal')->count();

        $setting = Setting::first();
        // Base64 logo untuk DomPDF
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        $logoSrc  = '';
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        // 🔥 KONVERSI REMINDER DINAMIS
        // Note: Untuk grouped view, reminder/terlambat logic ada di masing-masing item
        // Tidak perlu loop di level grup karena $rentals sekarang berisi grouped object stdClass
        $reminderHari = match ($setting->satuan_reminder ?? 'hari') {
            'hari'   => $setting->batas_reminder ?? 0,
            'minggu' => ($setting->batas_reminder ?? 0) * 7,
            'bulan'  => ($setting->batas_reminder ?? 0) * 30,
            'tahun'  => ($setting->batas_reminder ?? 0) * 365,
            default  => $setting->batas_reminder ?? 0,
        };

        // Apply reminder logic ke individual rentals di dalam group items
        foreach ($rentals->getCollection() as $group) {
            foreach ($group->items as $rental) {
                $rental->reminder = false;
                $rental->terlambat = false;
                $rental->sisa = null;

                if ($rental->tanggal_selesai && $rental->tanggal_mulai) {
                    $now = \Carbon\Carbon::now();
                    $end = \Carbon\Carbon::parse($rental->tanggal_selesai);

                    $diffSeconds = $end->timestamp - $now->timestamp;

                    if ($diffSeconds < 0) {
                        $rental->terlambat = true;
                        $rental->sisa = $this->formatSisa(abs($diffSeconds));
                    } else {
                        if ($diffSeconds <= ($reminderHari * 86400)) {
                            $rental->reminder = true;
                        }
                        $rental->sisa = $this->formatSisa($diffSeconds);
                    }
                }
            }
        }

        $bookedDates = Rental::whereNotIn('status', ['batal'])
            ->select('kendaraan_id', 'tanggal_mulai', 'tanggal_selesai')
            ->get()
            ->groupBy('kendaraan_id')
            ->map(fn($rows) => $rows->map(fn($r) => [
                'mulai'   => $r->tanggal_mulai ? Carbon::parse($r->tanggal_mulai)->format('Y-m-d') : null,
                'selesai' => $r->tanggal_selesai ? Carbon::parse($r->tanggal_selesai)->format('Y-m-d') : null,
            ])->filter(fn($r) => $r['mulai'] && $r['selesai'])->values())
            ->toArray();

        // ── HITUNG DATA CHART PEMBAYARAN ──
        $allRentals = Rental::all();
        
        // Total Pembayaran = Total Pendapatan (sum dari total_biaya semua rental)
        $totalSemuaPembayaran = $totalPendapatan;
        
        // 1. Total Lunas = rental yang LUNAS penuh (jenis_pembayaran 'lunas' ATAU ada bukti_pelunasan)
        $totalLunas = $allRentals->filter(function($r) {
            // Lunas jika: bayar langsung lunas ATAU DP yang sudah upload pelunasan
            return ($r->jenis_pembayaran === 'lunas' && $r->bukti_lunas) || 
                   ($r->bukti_pelunasan);
        })->sum('total_biaya');
        
        // 2. Total DP = nominal_dp dari rental yang BELUM pelunasan (hanya yang masih menunggak)
        $totalDp = $allRentals->filter(function($r) {
            // Hanya hitung DP yang BELUM upload pelunasan
            return ($r->jenis_pembayaran === 'dp' || $r->bukti_dp) && 
                   $r->nominal_dp > 0 && 
                   !$r->bukti_pelunasan;
        })->sum('nominal_dp');
        
        // 3. Belum Bayar = sisa tagihan dari rental DP yang BELUM pelunasan
        $totalBelumBayar = $allRentals->filter(function($r) {
            return ($r->jenis_pembayaran === 'dp' || $r->bukti_dp) && !$r->bukti_pelunasan;
        })->sum(function($r) {
            $sudahBayar = ($r->nominal_dp ?? 0);
            $sisa = max(0, $r->total_biaya - $sudahBayar);
            return $sisa;
        });

        return view('admin.rental.index_new', [
            'rentals'          => $rentals,
            'totalKendaraan'   => $totalKendaraan,
            'totalPendapatan'  => $totalPendapatan,
            'totalRental'      => $totalRental,
            'countPending'     => $countPending,
            'countBooking'     => $countBooking,
            'countAktif'       => $countAktif,
            'countSelesai'     => $countSelesai,
            'countBatal'       => $countBatal,
            'members'          => Pelanggan::all(),
            'pelangganJson'    => Pelanggan::select(
                                    'id', 'nama_pelanggan', 'kontak_pelanggan', 'email_pelanggan',
                                    'jenis_pelanggan', 'alamat',
                                    // Field identitas
                                    'no_ktp', 'nama_perusahaan', 'jabatan', 'no_whatsapp',
                                    'website', 'kode_pos', 'negara', 'sumber_customer', 'catatan',
                                    // Path file (untuk indikator sudah ada)
                                    'id_card', 'sim', 'npwp', 'foto_dengan_ktp',
                                    'kk', 'copy_pbb', 'surat_sewa_tempat', 'copy_rekening_listrik',
                                    'nomor_akta', 'nomor_siup', 'nomor_nib'
                                )->get(),
            'kendaraans'       => Kendaraan::all(),
            'jenis'            => \App\Models\Jenis::all(), // ✅ NEW: Data jenis untuk dropdown manual input
            'sopirs'           => \App\Models\Sopir::where('status_aktif', 'free')->select('id', 'nama', 'no_telepon', 'alamat', 'nama_bank', 'no_rekening')->get(),
            'bookedDates'      => $bookedDates,
            'setting'          => $setting,
            // Data chart pembayaran
            'totalLunas'       => $totalLunas,
            'totalDp'          => $totalDp,
            'totalBelumBayar'  => $totalBelumBayar,
            'totalSemuaPembayaran' => $totalSemuaPembayaran,
        ]);
    }

    private function formatSisa($seconds)
    {
        $seconds = (int) $seconds;
        if ($seconds <= 0)  return '0 jam';
        $hari = (int) floor($seconds / 86400);
        if ($hari >= 1)     return $hari . ' hari';
        $jam  = (int) floor($seconds / 3600);
        if ($jam  >= 1)     return $jam  . ' jam';
        return '< 1 jam';
    }

    /*
    |--------------------------------------------------------------------------
    | STORE DATA - MULTI KENDARAAN SUPPORT
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            // Data Pelanggan
            'nama_pelanggan'      => 'required_without:member_id|string|max:255',
            'member_id'           => 'nullable|exists:pelanggans,id',
            'kontak_pelanggan'    => 'nullable|string|max:50',
            'email_pelanggan'     => 'nullable|email|max:255',
            'alamat_pelanggan'    => 'nullable|string',
            'jenis_pelanggan'     => 'required|in:perorangan,perusahaan',
            
            // ✅ NEW: Manual Kendaraan Input
            'is_manual_kendaraan'   => 'nullable|array',
            'is_manual_kendaraan.*' => 'nullable|in:0,1',
            'manual_merk'           => 'nullable|array',
            'manual_merk.*'         => 'required_if:is_manual_kendaraan.*,1|string|max:255',
            'manual_jenis_id'       => 'nullable|array',
            'manual_jenis_id.*'     => 'required_if:is_manual_kendaraan.*,1|exists:jenis,id',
            'manual_karoseri'       => 'nullable|array',
            'manual_karoseri.*'     => 'nullable|string|max:255',
            'manual_tahun'          => 'nullable|array',
            'manual_tahun.*'        => 'required_if:is_manual_kendaraan.*,1|integer|min:1901|max:2155',
            
            // ✅ FIX: kendaraan_id sekarang nullable (bisa kosong untuk manual mode)
            'kendaraan_id'        => 'nullable|array',
            'kendaraan_id.*'      => 'nullable|distinct',
            'tanggal_mulai'       => 'required|array|min:1',
            'tanggal_mulai.*'     => 'required|date',
            'tanggal_selesai'     => 'required|array|min:1',
            'tanggal_selesai.*'   => 'required|date',
            'tipe_rental'         => 'required|array|min:1',
            'tipe_rental.*'       => 'required|in:tahunan,bulanan,harian',
            'durasi'              => 'required|array|min:1',
            'durasi.*'            => 'required|integer|min:1',
            
            // ✅ NEW: Biaya Per Kendaraan (rate per periode, editable)
            'biaya_perkendaraan'  => 'required|array|min:1',
            'biaya_perkendaraan.*' => 'required|numeric|min:0',
            
            // NEW: Biaya Dasar (editable manual dari form)
            'biaya_dasar'         => 'nullable|array',
            'biaya_dasar.*'       => 'nullable|integer|min:0',
            
            // NEW: PPN dan PPH (dalam persen) - GLOBAL untuk semua kendaraan
            'ppn_persen_global'   => 'nullable|numeric|min:0|max:100',
            'pph_persen_global'   => 'nullable|numeric|min:0|max:100',
            
            // Field rekening PPN (nullable)
            'nama_bank_ppn'       => 'nullable|string|max:255',
            'no_rekening_ppn'     => 'nullable|string|max:255',
            'nama_pemilik_ppn'    => 'nullable|string|max:255',
            
            // Status Kunci & Sopir (NEW)
            'status_kunci'        => 'nullable|array',
            'status_kunci.*'      => 'nullable|in:lepas_kunci,dengan_sopir',
            'sopir_id'            => 'nullable|array',
            'sopir_id.*'          => 'nullable|exists:sopirs,id',
            
            // Biaya Sopir (NEW)
            'biaya_bensin'        => 'nullable|array',
            'biaya_bensin.*'      => 'nullable|numeric|min:0',
            'biaya_toll'          => 'nullable|array',
            'biaya_toll.*'        => 'nullable|numeric|min:0',
            'biaya_parkir'        => 'nullable|array',
            'biaya_parkir.*'      => 'nullable|numeric|min:0',
            'uang_makan'          => 'nullable|array',
            'uang_makan.*'        => 'nullable|numeric|min:0',
            
            // Status Pembookingan (WAJIB untuk dengan sopir harian)
            'status_pembookingan' => 'nullable|array',
            'status_pembookingan.*' => 'nullable|in:include,exclude',
            
            // Lampiran (NEW) - per kendaraan, multiple files
            // Simple flat array: lampiran_kendaraan[] = all files for all kendaraan
            'lampiran_kendaraan'    => 'nullable|array',
            'lampiran_kendaraan.*'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',

            // ✅ NEW: Dokumen identitas pelanggan (array per kendaraan, hanya index 0 yang dipakai)
            'plg_no_ktp'                   => 'nullable|array',
            'plg_no_ktp.*'                 => 'nullable|string|max:20',
            'plg_no_ktp_perusahaan'        => 'nullable|array',
            'plg_no_ktp_perusahaan.*'      => 'nullable|string|max:20',
            'plg_nama_perusahaan'          => 'nullable|array',
            'plg_nama_perusahaan.*'        => 'nullable|string|max:255',
            'plg_jabatan'                  => 'nullable|array',
            'plg_jabatan.*'                => 'nullable|string|max:255',
            'plg_kontak_perusahaan'        => 'nullable|array',
            'plg_kontak_perusahaan.*'      => 'nullable|string|max:50',
            'plg_no_whatsapp'              => 'nullable|array',
            'plg_no_whatsapp.*'            => 'nullable|string|max:50',
            'plg_website'                  => 'nullable|array',
            'plg_website.*'                => 'nullable|string|max:255',
            'plg_alamat'                   => 'nullable|array',
            'plg_alamat.*'                 => 'nullable|string',
            'plg_province_id'              => 'nullable|array',
            'plg_province_id.*'            => 'nullable|string|max:100',
            'plg_city_id'                  => 'nullable|array',
            'plg_city_id.*'                => 'nullable|string|max:100',
            'plg_kode_pos'                 => 'nullable|array',
            'plg_kode_pos.*'               => 'nullable|string|max:10',
            'plg_negara'                   => 'nullable|array',
            'plg_negara.*'                 => 'nullable|string|max:100',
            'plg_sumber_customer'          => 'nullable|array',
            'plg_sumber_customer.*'        => 'nullable|string|max:255',
            // File dokumen identitas
            'plg_id_card'                  => 'nullable|array',
            'plg_id_card.*'                => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_sim'                      => 'nullable|array',
            'plg_sim.*'                    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_npwp'                     => 'nullable|array',
            'plg_npwp.*'                   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_foto_dengan_ktp'          => 'nullable|array',
            'plg_foto_dengan_ktp.*'        => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
            'plg_kk'                       => 'nullable|array',
            'plg_kk.*'                     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_copy_pbb'                 => 'nullable|array',
            'plg_copy_pbb.*'               => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_surat_sewa_tempat'        => 'nullable|array',
            'plg_surat_sewa_tempat.*'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_copy_rekening_listrik'    => 'nullable|array',
            'plg_copy_rekening_listrik.*'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_id_card_perusahaan'       => 'nullable|array',
            'plg_id_card_perusahaan.*'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_sim_perusahaan'           => 'nullable|array',
            'plg_sim_perusahaan.*'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_npwp_perusahaan'          => 'nullable|array',
            'plg_npwp_perusahaan.*'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_nomor_akta'               => 'nullable|array',
            'plg_nomor_akta.*'             => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_nomor_siup'               => 'nullable|array',
            'plg_nomor_siup.*'             => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'plg_nomor_nib'                => 'nullable|array',
            'plg_nomor_nib.*'              => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            
            // Driver (optional, per kendaraan) - DEPRECATED, diganti sopir
            'nama_driver'         => 'nullable|array',
            'nama_driver.*'       => 'nullable|string|max:255',
            'kontak_driver'       => 'nullable|array',
            'kontak_driver.*'     => 'nullable|string|max:50',
            'biaya_driver'        => 'nullable|array',
            'biaya_driver.*'      => 'nullable|numeric|min:0',
            
            // Tujuan (untuk harian)
            'tujuan_perjalanan'   => 'nullable|array',
            'tujuan_perjalanan.*' => 'nullable|in:dalam_kota,luar_kota',
            'alamat_pengantaran'  => 'nullable|array',
            'alamat_pengantaran.*' => 'nullable|string',
            'alamat_penjemputan'  => 'nullable|array',
            'alamat_penjemputan.*' => 'nullable|string',
        ], [
            // ✅ REMOVED: 'kendaraan_id.required' message (tidak lagi wajib karena ada manual mode)
            'kendaraan_id.*.distinct'    => 'Tidak boleh memilih kendaraan yang sama',
            'tanggal_mulai.*.required'   => 'Tanggal mulai wajib diisi',
            'tanggal_selesai.*.required' => 'Tanggal selesai wajib diisi',
            'tipe_rental.*.required'     => 'Tipe rental wajib dipilih',
            'durasi.*.required'          => 'Durasi wajib diisi',
            'durasi.*.min'               => 'Durasi minimal 1',
            'jenis_pelanggan.required'   => 'Jenis pelanggan wajib dipilih',
            'lampiran_kendaraan.*.file'  => 'Lampiran harus berupa file',
            'lampiran_kendaraan.*.mimes' => 'Lampiran harus berupa: jpg, jpeg, png, pdf, doc, docx',
            'lampiran_kendaraan.*.max'   => 'Ukuran lampiran maksimal 5MB',
            'ppn_persen_global.numeric'  => 'PPN harus berupa angka',
            'ppn_persen_global.max'      => 'PPN maksimal 100%',
            'pph_persen_global.numeric'  => 'PPH harus berupa angka',
            'pph_persen_global.max'      => 'PPH maksimal 100%',
        ]);

        // ✅ NEW: Custom validation - minimal ada 1 kendaraan (existing atau manual)
        $totalKendaraan = count($request->kendaraan_id ?? []);
        $hasAtLeastOne = false;
        
        foreach (range(0, $totalKendaraan - 1) as $index) {
            $isManual = isset($request->is_manual_kendaraan[$index]) && $request->is_manual_kendaraan[$index] == '1';
            $hasExisting = isset($request->kendaraan_id[$index]) && !empty($request->kendaraan_id[$index]);
            
            if ($isManual || $hasExisting) {
                $hasAtLeastOne = true;
                break;
            }
        }
        
        if (!$hasAtLeastOne) {
            return back()->withErrors(['kendaraan_id' => 'Minimal harus ada 1 kendaraan (pilih dari dropdown atau input manual)'])->withInput();
        }

        // Validasi manual REMOVED - sudah ditangani Laravel validation

        DB::beginTransaction();

        try {
            /*
            |------------------------------------------------------------------
            | 1. PREPARE MEMBER/PELANGGAN
            |------------------------------------------------------------------
            */
            if ($request->member_id) {
                $member = Pelanggan::findOrFail($request->member_id);
            } else {
                // Cari berdasarkan nama, buat baru jika tidak ada
                $member = Pelanggan::firstOrNew(
                    ['nama_pelanggan' => $request->nama_pelanggan]
                );
            }

            // Selalu update field dasar (baik pelanggan baru maupun existing)
            $member->fill(array_filter([
                'kontak_pelanggan' => $request->kontak_pelanggan ?: null,
                'email_pelanggan'  => $request->email_pelanggan  ?: null,
                'alamat'           => $request->alamat_pelanggan ?: null,
                'jenis_pelanggan'  => $request->jenis_pelanggan  ?: null,
            ], fn($v) => $v !== null));
            $member->save();

            /*
            |------------------------------------------------------------------
            | 1b. UPDATE DOKUMEN IDENTITAS PELANGGAN (dari kendaraan pertama)
            |     Hanya jika status_kunci[0] = lepas_kunci
            |------------------------------------------------------------------
            */
            $firstStatusKunci = $request->status_kunci[0] ?? 'lepas_kunci';
            if ($firstStatusKunci === 'lepas_kunci') {
                $pelangganUpdateData = [];
                $uploadDir = public_path('uploads/pelanggan');
                if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

                // Field dari form perorangan / perusahaan (semua optional)
                // CATATAN: province_id & city_id di-skip karena kolom DB bertipe INT (FK ke tabel
                // provinces/cities yang belum ada). Provinsi/kota disimpan sebagai bagian alamat.
                $textFields = [
                    'plg_no_ktp'            => 'no_ktp',
                    'plg_no_ktp_perusahaan' => 'no_ktp',
                    'plg_nama_perusahaan'   => 'nama_perusahaan',
                    'plg_jabatan'           => 'jabatan',
                    'plg_kontak_perusahaan' => 'kontak_pelanggan',
                    'plg_no_whatsapp'       => 'no_whatsapp',
                    'plg_website'           => 'website',
                    'plg_alamat'            => 'alamat',
                    'plg_kode_pos'          => 'kode_pos',
                    'plg_negara'            => 'negara',
                    'plg_sumber_customer'   => 'sumber_customer',
                ];

                // Gabungkan nama provinsi & kota ke dalam catatan
                $provNama = '';
                $kotaNama = '';
                $provArr  = $request->input('plg_province_id', []);
                $cityArr  = $request->input('plg_city_id', []);
                $provVal  = is_array($provArr) ? ($provArr[0] ?? '') : $provArr;
                $cityVal  = is_array($cityArr) ? ($cityArr[0] ?? '') : $cityArr;
                if ($provVal || $cityVal) {
                    // Konversi province ID ke nama via data static
                    $provinsiMap = [
                        'aceh'=>'Aceh','sumut'=>'Sumatera Utara','sumbar'=>'Sumatera Barat',
                        'riau'=>'Riau','kepri'=>'Kepulauan Riau','jambi'=>'Jambi',
                        'sumsel'=>'Sumatera Selatan','babel'=>'Kepulauan Bangka Belitung',
                        'bengkulu'=>'Bengkulu','lampung'=>'Lampung','banten'=>'Banten',
                        'dki'=>'DKI Jakarta','jabar'=>'Jawa Barat','jateng'=>'Jawa Tengah',
                        'diy'=>'DI Yogyakarta','jatim'=>'Jawa Timur','bali'=>'Bali',
                        'ntb'=>'Nusa Tenggara Barat','ntt'=>'Nusa Tenggara Timur',
                        'kalbar'=>'Kalimantan Barat','kalteng'=>'Kalimantan Tengah',
                        'kalsel'=>'Kalimantan Selatan','kaltim'=>'Kalimantan Timur',
                        'kalut'=>'Kalimantan Utara','sulut'=>'Sulawesi Utara',
                        'sulteng'=>'Sulawesi Tengah','sulsel'=>'Sulawesi Selatan',
                        'sultra'=>'Sulawesi Tenggara','sulbar'=>'Sulawesi Barat',
                        'gorontalo'=>'Gorontalo','maluku'=>'Maluku','malut'=>'Maluku Utara',
                        'papua'=>'Papua','papbar'=>'Papua Barat',
                    ];
                    $provNama = $provinsiMap[$provVal] ?? $provVal;
                    $kotaNama = $cityVal;
                    $pelangganUpdateData['catatan'] = trim("Provinsi: {$provNama}" . ($kotaNama ? ", Kota: {$kotaNama}" : ''));
                }

                foreach ($textFields as $reqKey => $dbCol) {
                    // Ambil dari index [0] (kendaraan pertama)
                    $values = $request->input($reqKey, []);
                    $val = is_array($values) ? ($values[0] ?? null) : $values;
                    if (!empty($val)) {
                        $pelangganUpdateData[$dbCol] = $val;
                    }
                }

                // File uploads (index [0])
                $fileFields = [
                    'plg_id_card'                => 'id_card',
                    'plg_sim'                    => 'sim',
                    'plg_npwp'                   => 'npwp',
                    'plg_foto_dengan_ktp'        => 'foto_dengan_ktp',
                    'plg_kk'                     => 'kk',
                    'plg_copy_pbb'               => 'copy_pbb',
                    'plg_surat_sewa_tempat'      => 'surat_sewa_tempat',
                    'plg_copy_rekening_listrik'  => 'copy_rekening_listrik',
                    'plg_id_card_perusahaan'     => 'id_card',
                    'plg_sim_perusahaan'         => 'sim',
                    'plg_npwp_perusahaan'        => 'npwp',
                    'plg_nomor_akta'             => 'nomor_akta',
                    'plg_nomor_siup'             => 'nomor_siup',
                    'plg_nomor_nib'              => 'nomor_nib',
                ];

                foreach ($fileFields as $reqKey => $dbCol) {
                    $files = $request->file($reqKey);
                    $file = is_array($files) ? ($files[0] ?? null) : $files;
                    if ($file && $file->isValid()) {
                        // Hapus file lama jika ada
                        $oldPath = $member->$dbCol ?? null;
                        if ($oldPath && file_exists(public_path($oldPath))) {
                            @unlink(public_path($oldPath));
                        }
                        $filename = time() . '_' . $reqKey . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->move($uploadDir, $filename);
                        $pelangganUpdateData[$dbCol] = 'uploads/pelanggan/' . $filename;
                    }
                }

                if (!empty($pelangganUpdateData)) {
                    $member->update($pelangganUpdateData);
                }
            }

            /*
            |------------------------------------------------------------------
            | 2. GENERATE NO_RENTAL (Format: RNT-YYYYMMDD-001)
            |------------------------------------------------------------------
            */
            $prefix = 'RNT-' . now()->format('Ymd') . '-';
            $lastRental = Rental::where('no_rental', 'like', $prefix . '%')
                ->orderByRaw('CAST(SUBSTRING(no_rental, -3) AS UNSIGNED) DESC')
                ->first();
            
            $nextNumber = $lastRental 
                ? ((int) substr($lastRental->no_rental, -3)) + 1 
                : 1;
            
            $noRental = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            /*
            |------------------------------------------------------------------
            | 3. LOOP INSERT SEMUA KENDARAAN (PASS 1: Hitung subtotal dulu)
            |------------------------------------------------------------------
            */
            $insertedCount = 0;
            $subtotalSebelumPajak = 0; // Total biaya semua kendaraan sebelum PPN/PPH
            $rentalDataTemp = []; // Temporary storage untuk data rental

            // Get PPN & PPH global (untuk semua kendaraan)
            $ppnPctGlobal = isset($request->ppn_persen_global) ? (float) $request->ppn_persen_global : 0;
            $pphPctGlobal = isset($request->pph_persen_global) ? (float) $request->pph_persen_global : 0;

            // PASS 1: Loop pertama untuk hitung subtotal dan simpan data sementara
            $totalItems = count($request->tanggal_mulai ?? []); // ✅ FIX: Loop berdasarkan tanggal_mulai, bukan kendaraan_id
            
            for ($index = 0; $index < $totalItems; $index++) {
                // ✅ NEW: Cek apakah mode manual untuk item ini
                $isManualMode = isset($request->is_manual_kendaraan[$index]) && $request->is_manual_kendaraan[$index] == '1';
                
                // ✅ NEW: Jika manual mode, create kendaraan baru dulu
                if ($isManualMode) {
                    $kendaraan = Kendaraan::create([
                        'user_id' => auth()->id() ?? 1,
                        'jenis_id' => $request->manual_jenis_id[$index],
                        'merk' => $request->manual_merk[$index],
                        'karoseri' => $request->manual_karoseri[$index] ?? null, // ✅ NEW: Tambah karoseri
                        'tahun_perakitan' => $request->manual_tahun[$index] ?? null,
                        'tahun_pembuatan' => $request->manual_tahun[$index] ?? null, // ✅ Set sama untuk kedua field
                        'nopol' => null, // ✅ NULL - bisa diisi manual nanti di master kendaraan
                        'nama_pemilik' => auth()->user()->name ?? 'System', // Auto-fill from auth
                        'harga_sewa_per_hari' => 0, // Default, bisa diubah nanti
                        'harga_sewa_per_bulan' => 0, // Default, bisa diubah nanti
                        'status_kendaraan' => 'tersedia',
                    ]);
                    
                    // Update kendaraanId untuk proses selanjutnya
                    $kendaraanId = $kendaraan->id;
                    
                    \Log::info('✅ Manual Kendaraan Created', [
                        'kendaraan_id' => $kendaraan->id,
                        'merk' => $kendaraan->merk,
                        'jenis_id' => $kendaraan->jenis_id,
                        'tahun' => $kendaraan->tahun_perakitan,
                        'karoseri' => $kendaraan->karoseri,
                        'nopol' => $kendaraan->nopol,
                    ]);
                } else {
                    // Existing mode: ambil dari request
                    $kendaraanId = $request->kendaraan_id[$index] ?? null;
                    
                    if (!$kendaraanId) {
                        throw new \Exception('Kendaraan tidak valid pada item #' . ($index + 1));
                    }
                    
                    // Fetch kendaraan data first (existing mode)
                    $kendaraan = Kendaraan::findOrFail($kendaraanId);
                }
                
                $tanggalMulai = \Carbon\Carbon::parse($request->tanggal_mulai[$index]);
                $tanggalSelesai = \Carbon\Carbon::parse($request->tanggal_selesai[$index]);
                $tipeRental = $request->tipe_rental[$index];
                $durasi = (int) $request->durasi[$index];

                // Validasi: Cek bentrok tanggal
                $bentrok = Rental::where('kendaraan_id', $kendaraanId)
                    ->whereNotIn('status', ['batal'])
                    ->where(function($q) use ($tanggalMulai, $tanggalSelesai) {
                        $q->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
                          ->orWhereBetween('tanggal_selesai', [$tanggalMulai, $tanggalSelesai])
                          ->orWhere(function($q2) use ($tanggalMulai, $tanggalSelesai) {
                              $q2->where('tanggal_mulai', '<=', $tanggalMulai)
                                 ->where('tanggal_selesai', '>=', $tanggalSelesai);
                          });
                    })
                    ->exists();

                if ($bentrok) {
                    throw new \Exception('Kendaraan ' . ($kendaraan->merk ?? '') . ' (' . ($kendaraan->nopol ?? '') . ') sudah dibooking di tanggal tersebut');
                }

                // ✅ NEW LOGIC: Hitung biaya dasar dari biaya_perkendaraan × durasi
                // Prioritas:
                // 1. Gunakan input biaya_dasar manual dari user (jika sudah edit)
                // 2. Fallback: hitung dari biaya_perkendaraan × durasi
                // 3. Fallback terakhir: hitung dari rate di kendaraan (backward compatibility)
                
                $biayaPerKendaraan = isset($request->biaya_perkendaraan[$index]) && $request->biaya_perkendaraan[$index] > 0
                    ? (float) $request->biaya_perkendaraan[$index]
                    : match($tipeRental) {
                        'harian'  => ($kendaraan->harga_sewa_per_hari ?? 0),
                        'bulanan' => ($kendaraan->harga_sewa_per_bulan ?? 0),
                        'tahunan' => ($kendaraan->harga_sewa_per_bulan ?? 0) * 12,
                        default => 0,
                    };
                
                $biayaDasarCalculated = $biayaPerKendaraan * $durasi;

                // Biaya driver (DEPRECATED - backward compatibility)
                $biayaDriver = 0;
                if ($tipeRental === 'hari' && isset($request->biaya_driver[$index])) {
                    $biayaDriver = (float) $request->biaya_driver[$index] * $durasi;
                }

                // NEW: Status Kunci & Sopir
                $statusKunci = $request->status_kunci[$index] ?? 'lepas_kunci';
                $sopirId = null;
                $biayaSopir = 0;
                
                // NEW: Status Pembookingan (untuk semua tipe rental dengan sopir)
                $statusPembookingan = null;
                if ($statusKunci === 'dengan_sopir') {
                    $statusPembookingan = $request->status_pembookingan[$index] ?? null;
                    \Log::info("🔵 RentalController store - Kendaraan #{$index}: status_pembookingan = " . ($statusPembookingan ?? 'NULL'));
                }
                
                if ($statusKunci === 'dengan_sopir') {
                    $sopirId = $request->sopir_id[$index] ?? null;
                    
                    // Hitung biaya sopir detail
                    $biayaBensin = (float)($request->biaya_bensin[$index] ?? 0);
                    $biayaToll = (float)($request->biaya_toll[$index] ?? 0);
                    $biayaParkir = (float)($request->biaya_parkir[$index] ?? 0);
                    $uangMakan = (float)($request->uang_makan[$index] ?? 0);
                    
                    $totalBiayaSopirDetail = $biayaBensin + $biayaToll + $biayaParkir + $uangMakan;
                    
                    // Logic: Jika INCLUDE, masukkan biaya sopir ke total. Jika EXCLUDE, tidak masuk (zona diisi nanti)
                    if ($statusPembookingan === 'include') {
                        $biayaSopir = $totalBiayaSopirDetail;
                    } else {
                        // EXCLUDE: biaya sopir tidak masuk ke total (zona & harga zona diisi nanti di detail)
                        $biayaSopir = 0;
                    }
                } else {
                    $biayaSopir = 0;
                }

                // ✅ PRIORITAS: Gunakan biaya_dasar dari input manual user, fallback ke auto calculation
                $isManualEdit = isset($request->biaya_dasar[$index]) && $request->biaya_dasar[$index] > 0;
                $biayaDasar = $isManualEdit
                    ? (int) $request->biaya_dasar[$index]
                    : $biayaDasarCalculated;
                
                // ✅ Total biaya item = biaya_dasar + biaya_driver + biaya_sopir (tanpa PPN/PPH dulu)
                $totalBiayaItem = $biayaDasar + $biayaDriver + $biayaSopir;
                
                // Tambahkan ke subtotal global (sebelum PPN/PPH)
                $subtotalSebelumPajak += $totalBiayaItem;

                // Upload lampiran (multiple files, flat array)
                $lampiranPaths = [];
                
                if ($request->hasFile('lampiran_kendaraan')) {
                    $pathDir = public_path('uploads/rental');
                    if (!file_exists($pathDir)) {
                        mkdir($pathDir, 0777, true);
                    }
                    
                    $files = $request->file('lampiran_kendaraan');
                    
                    foreach ($files as $file) {
                        if ($file && $file->isValid()) {
                            $originalName = $file->getClientOriginalName();
                            $extension = $file->getClientOriginalExtension();
                            $filename = time() . '_' . uniqid() . '.' . $extension;
                            
                            $file->move($pathDir, $filename);
                            
                            $lampiranPaths[] = [
                                'path' => 'uploads/rental/' . $filename,
                                'name' => $originalName,
                                'type' => $extension,
                            ];
                        }
                    }
                }

                // Simpan data sementara untuk pass 2
                $rentalDataTemp[] = [
                    'kendaraan_id' => $kendaraanId,
                    'kendaraan' => $kendaraan,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                    'tipe_rental' => $tipeRental,
                    'durasi' => $durasi,
                    'biaya_perkendaraan' => $biayaPerKendaraan, // ✅ NEW: Store rate
                    'biaya_dasar' => $biayaDasar,
                    'biaya_driver' => $biayaDriver,
                    'biaya_sopir' => $biayaSopir,
                    'total_biaya_item' => $totalBiayaItem, // Belum include PPN/PPH
                    'status_kunci' => $statusKunci,
                    'sopir_id' => $sopirId,
                    'status_pembookingan' => $statusPembookingan,
                    'lampiran' => $lampiranPaths,
                    'index' => $index,
                ];
            }

            // Hitung PPN & PPH dari subtotal semua kendaraan
            $ppnNominalGlobal = round($subtotalSebelumPajak * $ppnPctGlobal / 100);
            $afterPpnGlobal = $subtotalSebelumPajak + $ppnNominalGlobal;
            $pphNominalGlobal = round($afterPpnGlobal * $pphPctGlobal / 100);
            $grandTotal = $afterPpnGlobal - $pphNominalGlobal;

            // Hitung PPN & PPH dari subtotal semua kendaraan
            $ppnNominalGlobal = round($subtotalSebelumPajak * $ppnPctGlobal / 100);
            $afterPpnGlobal = $subtotalSebelumPajak + $ppnNominalGlobal;
            $pphNominalGlobal = round($afterPpnGlobal * $pphPctGlobal / 100);
            $grandTotal = $afterPpnGlobal - $pphNominalGlobal;

            /*
            |------------------------------------------------------------------
            | 4. BUAT 1 BOOKING DULU (Many-to-One)
            |------------------------------------------------------------------
            | ✅ PERUBAHAN BESAR: Buat 1 booking untuk semua rentals
            | - Booking meng-aggregate total dari semua rentals
            | - Rentals kemudian di-link via no_rental (bukan rental_id)
            */
            
            \Log::info("🟢 RentalController store - Creating ONE booking for {$insertedCount} rentals");
            
            $booking = Booking::create([
                // ❌ REMOVED: 'rental_id' - tidak dipakai lagi
                'no_rental' => $noRental,
                'biaya_kendaraan' => $subtotalSebelumPajak, // Sum biaya_dasar semua rentals
                'biaya_driver' => array_sum(array_column($rentalDataTemp, 'biaya_driver')) + array_sum(array_column($rentalDataTemp, 'biaya_sopir')),
                'biaya_tambahan' => 0, // Bisa diisi nanti
                'ppn_persen' => $ppnPctGlobal,
                'pph_persen' => $pphPctGlobal,
                'ppn_nominal' => $ppnNominalGlobal, // Global total PPN
                'pph_nominal' => $pphNominalGlobal, // Global total PPH
                'subtotal' => $subtotalSebelumPajak, // Sum subtotal semua rentals
                'total_biaya' => $grandTotal, // Grand total setelah PPN/PPH
                'sisa_tagihan' => $grandTotal, // Default belum bayar
                'status_pembayaran' => 'belum_bayar',
                'status_dokumen' => 'belum_lengkap',
                'user_id' => auth()->id() ?? 1,
            ]);
            
            \Log::info("✅ RentalController store - Booking created: ID = {$booking->id}, no_rental = {$noRental}");
            
            /*
            |------------------------------------------------------------------
            | 5. PASS 2: Simpan semua rentals (linked via no_rental)
            |------------------------------------------------------------------
            */
            foreach ($rentalDataTemp as $data) {
                $index = $data['index'];
                
                // Hitung porsi PPN/PPH untuk item ini (proporsional berdasarkan biaya)
                $porsi = $subtotalSebelumPajak > 0 ? ($data['total_biaya_item'] / $subtotalSebelumPajak) : 0;
                $ppnNominalItem = round($ppnNominalGlobal * $porsi);
                $pphNominalItem = round($pphNominalGlobal * $porsi);
                
                // Total biaya final item (sudah include PPN/PPH)
                $totalBiayaFinal = $data['total_biaya_item'] + $ppnNominalItem - $pphNominalItem;

                // Simpan rental
                \Log::info("🟢 RentalController store - About to create rental for kendaraan_id: {$data['kendaraan_id']}");
                
                $rental = Rental::create([
                    'no_rental'            => $noRental, // ✅ Link ke booking via no_rental
                    'user_id'              => auth()->id() ?? 1,
                    'kendaraan_id'         => $data['kendaraan_id'],
                    'pelanggan_id'         => $member->id,
                    'tanggal_mulai'        => $data['tanggal_mulai'],
                    'tanggal_selesai'      => $data['tanggal_selesai'],
                    
                    // ✅ NEW: Tipe Rental & Biaya Per Kendaraan
                    'tipe_rental'          => $data['tipe_rental'],
                    'biaya_perkendaraan'   => $data['biaya_perkendaraan'],
                    
                    // Simpan durasi sesuai tipe
                    'durasi_hari'          => $data['tipe_rental'] === 'harian' ? $data['durasi'] : null,
                    'durasi_bulan'         => $data['tipe_rental'] === 'bulanan' ? $data['durasi'] : null,
                    'durasi_tahun'         => $data['tipe_rental'] === 'tahunan' ? $data['durasi'] : null,
                    
                    // NEW: Status Kunci & Sopir
                    'status_kunci'         => $data['status_kunci'],
                    'sopir_id'             => $data['sopir_id'],
                    'status_sopir'         => $data['status_kunci'] === 'dengan_sopir' ? 'belum' : 'lunas',
                    'status_pembookingan'  => $data['status_pembookingan'],
                    'biaya_bensin'         => $data['status_kunci'] === 'dengan_sopir' ? ($request->biaya_bensin[$index] ?? 0) : 0,
                    'biaya_toll'           => $data['status_kunci'] === 'dengan_sopir' ? ($request->biaya_toll[$index] ?? 0) : 0,
                    'biaya_parkir'         => $data['status_kunci'] === 'dengan_sopir' ? ($request->biaya_parkir[$index] ?? 0) : 0,
                    'uang_makan'           => $data['status_kunci'] === 'dengan_sopir' ? ($request->uang_makan[$index] ?? 0) : 0,
                    'lampiran'             => !empty($data['lampiran']) ? $data['lampiran'] : null,
                    
                    // Driver (optional) - DEPRECATED
                    'nama_driver'          => $request->nama_driver[$index] ?? null,
                    'kontak_driver'        => $request->kontak_driver[$index] ?? null,
                    'biaya_driver'         => $request->biaya_driver[$index] ?? 0,
                    
                    // Tujuan (untuk harian)
                    'tujuan_perjalanan'    => $request->tujuan_perjalanan[$index] ?? null,
                    'alamat_pengantaran'   => $request->alamat_pengantaran[$index] ?? null,
                    'alamat_penjemputan'   => $request->alamat_penjemputan[$index] ?? null,
                    
                    'biaya_dasar'          => $data['biaya_dasar'],
                    'biaya_tambahan_total' => 0,
                    'subtotal'             => $data['total_biaya_item'], // ✅ SET SUBTOTAL (biaya murni sebelum PPN/PPH)
                    'total_biaya'          => $totalBiayaFinal, // ✅ Simpan nilai final (sudah + PPN - PPH)
                    
                    // NEW: PPN dan PPH - simpan persen global
                    'ppn'                  => $ppnPctGlobal,
                    'pph'                  => $pphPctGlobal,
                    
                    // Field rekening PPN (nullable)
                    'nama_bank_ppn'        => $request->nama_bank_ppn,
                    'no_rekening_ppn'      => $request->no_rekening_ppn,
                    'nama_pemilik_ppn'     => $request->nama_pemilik_ppn,
                    
                    'status'               => 'booking',
                    'status_pembayaran'    => 'belum_bayar',
                    
                    'metode_pembayaran'    => null,
                    'jenis_pembayaran'     => null,
                    'bukti_lunas'          => null,
                    'bukti_dp'             => null,
                    'invoice'              => null,
                    'kelayakan'            => null,
                ]);

                \Log::info("✅ RentalController store - Rental created successfully: ID = {$rental->id}");
                
                // ✅ UPDATE: Set status_bayar sopir menjadi 'belum' jika rental dengan sopir
                if ($data['status_kunci'] === 'dengan_sopir' && $data['sopir_id']) {
                    $sopir = \App\Models\Sopir::find($data['sopir_id']);
                    if ($sopir) {
                        $sopir->update(['status_bayar' => 'belum']);
                        \Log::info("✅ RentalController store - Sopir #{$sopir->id} status_bayar updated to 'belum'");
                    }
                }
                
                $insertedCount++;
                
                // ❌ REMOVED: Tidak lagi buat booking per rental!
                // Booking sudah dibuat sebelumnya (1 untuk semua rentals)
                
                // Update status_aktif sopir jika dengan sopir
                if ($data['sopir_id'] && $data['status_kunci'] === 'dengan_sopir') {
                    $sopir = \App\Models\Sopir::find($data['sopir_id']);
                    if ($sopir) {
                        $sopir->status_aktif = 'aktif';
                        $sopir->save();
                    }
                }
            }

            // Hitung PPN & PPH dari subtotal semua kendaraan (untuk success message)
            $ppnNominalGlobal = round($subtotalSebelumPajak * $ppnPctGlobal / 100);
            $afterPpnGlobal = $subtotalSebelumPajak + $ppnNominalGlobal;
            $pphNominalGlobal = round($afterPpnGlobal * $pphPctGlobal / 100);
            $grandTotal = $afterPpnGlobal - $pphNominalGlobal;

            DB::commit();

            $message = "✅ Berhasil membuat 1 BOOKING dengan No. Rental: <strong>{$noRental}</strong><br>";
            $message .= "📦 Total <strong>{$insertedCount} kendaraan</strong> dalam booking ini<br>";
            $message .= "━━━━━━━━━━━━━━━━━━━━━━━<br>";
            $message .= "Subtotal: Rp " . number_format($subtotalSebelumPajak, 0, ',', '.') . "<br>";
            if ($ppnPctGlobal > 0) {
                $message .= "PPN ({$ppnPctGlobal}%): +Rp " . number_format($ppnNominalGlobal, 0, ',', '.') . "<br>";
            }
            if ($pphPctGlobal > 0) {
                $message .= "PPH ({$pphPctGlobal}%): -Rp " . number_format($pphNominalGlobal, 0, ',', '.') . "<br>";
            }
            $message .= "━━━━━━━━━━━━━━━━━━━━━━━<br>";
            $message .= "<strong>💰 Grand Total: Rp " . number_format($grandTotal, 0, ',', '.') . "</strong>";

            return redirect()->route('rental.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error("❌ RentalController store EXCEPTION: " . $e->getMessage());
            \Log::error("❌ Stack trace: " . $e->getTraceAsString());
            return back()
                ->withInput()
                ->with('error', 'Gagal membuat booking: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PEMBAYARAN & DOKUMEN - SATU TOMBOL SIMPAN
    |--------------------------------------------------------------------------
    */
    public function updatePembayaranDokumen(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        // Validasi hanya untuk field yang diisi (tidak wajib semua)
        $request->validate([
            'metode_pembayaran' => 'nullable|in:tunai,transfer',
            'jenis_pembayaran'  => 'nullable|in:lunas,dp',
            'nominal_dp'        => 'required_if:jenis_pembayaran,dp|nullable|numeric|min:0',
            'bukti_lunas'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'bukti_dp'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'invoice'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'kelayakan'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $hasChanges = false;

            // 1. Update Metode Pembayaran (jika belum diisi dan ada input baru)
            if (!$rental->metode_pembayaran && $request->metode_pembayaran) {
                $rental->metode_pembayaran = $request->metode_pembayaran;
                $hasChanges = true;
            }

            // 2. Update Jenis Pembayaran & Bukti (jika belum diisi dan ada input baru)
            if (!$rental->jenis_pembayaran && $request->jenis_pembayaran) {
                $rental->jenis_pembayaran = $request->jenis_pembayaran;

                // Upload bukti pembayaran
                if ($request->jenis_pembayaran === 'lunas' && $request->hasFile('bukti_lunas')) {
                    $file = $request->file('bukti_lunas');
                    $filename = time() . '_lunas_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/pembayaran'), $filename);
                    $rental->bukti_lunas = 'uploads/pembayaran/' . $filename;
                    $rental->status_pembayaran = 'lunas';
                    
                    // Catat ke Keuangan & Buku Besar
                    $this->catatPembayaranLunas($rental);
                }

                if ($request->jenis_pembayaran === 'dp') {
                    $rental->nominal_dp = $request->nominal_dp;
                    if ($request->hasFile('bukti_dp')) {
                        $file = $request->file('bukti_dp');
                        $filename = time() . '_dp_' . $file->getClientOriginalName();
                        $file->move(public_path('uploads/pembayaran'), $filename);
                        $rental->bukti_dp = 'uploads/pembayaran/' . $filename;
                    }
                    $rental->status_pembayaran = 'dp';
                    
                    // Catat ke Keuangan & Buku Besar
                    $this->catatPembayaranDP($rental, $request->nominal_dp);
                    
                    // ✅ AUTO-SYNC: Sync DP Rental ke Booking
                    $rental->syncDpToBooking();
                }

                $hasChanges = true;
            }

            // 3. Upload Invoice (jika belum diisi dan ada file baru)
            if (!$rental->invoice && $request->hasFile('invoice')) {
                $file = $request->file('invoice');
                $filename = time() . '_invoice_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/invoice'), $filename);
                $rental->invoice = 'uploads/invoice/' . $filename;
                $hasChanges = true;
            }

            // 4. Upload Kelayakan (jika belum diisi dan ada file baru)
            if (!$rental->kelayakan && $request->hasFile('kelayakan')) {
                $file = $request->file('kelayakan');
                $filename = time() . '_kelayakan_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/kelayakan'), $filename);
                $rental->kelayakan = 'uploads/kelayakan/' . $filename;
                $hasChanges = true;
            }

            if ($hasChanges) {
                $rental->save();
                DB::commit();
                return back()->with('success', 'Data yang diisi berhasil disimpan');
            } else {
                DB::rollback();
                return back()->with('info', 'Tidak ada data baru yang disimpan (semua field sudah diisi atau tidak ada perubahan)');
            }

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE METODE PEMBAYARAN (DEPRECATED - pakai updatePembayaranDokumen)
    |--------------------------------------------------------------------------
    */
    public function updateMetodePembayaran(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        if ($rental->metode_pembayaran) {
            return back()->with('error', 'Metode pembayaran sudah disimpan dan tidak bisa diubah');
        }

        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,transfer',
        ]);

        $rental->metode_pembayaran = $request->metode_pembayaran;
        $rental->save();

        return back()->with('success', 'Metode pembayaran berhasil disimpan');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE JENIS PEMBAYARAN & BUKTI
    |--------------------------------------------------------------------------
    */
    public function updateJenisPembayaran(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        if ($rental->jenis_pembayaran) {
            return back()->with('error', 'Jenis pembayaran sudah disimpan dan tidak bisa diubah');
        }

        $request->validate([
            'jenis_pembayaran'  => 'required|in:lunas,dp',
            'nominal_dp'        => 'required_if:jenis_pembayaran,dp|nullable|numeric|min:0',
            'bukti_lunas'       => 'required_if:jenis_pembayaran,lunas|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'bukti_dp'          => 'required_if:jenis_pembayaran,dp|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'jenis_pembayaran.required'  => 'Jenis pembayaran wajib dipilih',
            'nominal_dp.required_if'     => 'Nominal DP wajib diisi',
            'bukti_lunas.required_if'    => 'Bukti lunas wajib diupload',
            'bukti_dp.required_if'       => 'Bukti DP wajib diupload',
        ]);

        DB::beginTransaction();
        try {
            $rental->jenis_pembayaran = $request->jenis_pembayaran;

            // Upload bukti pembayaran
            if ($request->jenis_pembayaran === 'lunas' && $request->hasFile('bukti_lunas')) {
                $file = $request->file('bukti_lunas');
                $filename = time() . '_lunas_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/pembayaran'), $filename);
                $rental->bukti_lunas = 'uploads/pembayaran/' . $filename;
                $rental->status_pembayaran = 'lunas';
                
                // Catat ke Keuangan & Buku Besar
                $this->catatPembayaranLunas($rental);
            }

            if ($request->jenis_pembayaran === 'dp') {
                $rental->nominal_dp = $request->nominal_dp;
                if ($request->hasFile('bukti_dp')) {
                    $file = $request->file('bukti_dp');
                    $filename = time() . '_dp_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/pembayaran'), $filename);
                    $rental->bukti_dp = 'uploads/pembayaran/' . $filename;
                }
                $rental->status_pembayaran = 'dp';
                
                // Catat ke Keuangan & Buku Besar
                $this->catatPembayaranDP($rental, $request->nominal_dp);
                
                // ✅ AUTO-SYNC: Sync DP Rental ke Booking
                $rental->syncDpToBooking();
            }

            $rental->save();

            DB::commit();
            return back()->with('success', 'Jenis pembayaran dan bukti berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE INVOICE
    |--------------------------------------------------------------------------
    */
    public function updateInvoice(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        if ($rental->invoice) {
            return back()->with('error', 'Invoice sudah diupload dan tidak bisa diubah');
        }

        $request->validate([
            'invoice' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($request->hasFile('invoice')) {
            $file = $request->file('invoice');
            $filename = time() . '_invoice_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/invoice'), $filename);
            $rental->invoice = 'uploads/invoice/' . $filename;
            $rental->save();
        }

        return back()->with('success', 'Invoice berhasil diupload');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE KELAYAKAN
    |--------------------------------------------------------------------------
    */
    public function updateKelayakan(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        if ($rental->kelayakan) {
            return back()->with('error', 'Surat kelayakan sudah diupload dan tidak bisa diubah');
        }

        $request->validate([
            'kelayakan' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($request->hasFile('kelayakan')) {
            $file = $request->file('kelayakan');
            $filename = time() . '_kelayakan_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/kelayakan'), $filename);
            $rental->kelayakan = 'uploads/kelayakan/' . $filename;
            $rental->save();
        }

        return back()->with('success', 'Surat kelayakan berhasil diupload');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: CATAT PEMBAYARAN LUNAS
    |--------------------------------------------------------------------------
    */
    private function catatPembayaranLunas($rental)
    {
        // Tentukan status sopir
        $statusSopir = ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir') 
            ? '(Dengan Sopir)' 
            : '(Tanpa Sopir)';
        
        $kodeJurnal = 'PYM-' . $rental->id;
        if (!Keuangan::where('reference', $kodeJurnal)->exists()) {
            $lastSaldo = (float) DB::table('keuangans')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
            Keuangan::create([
                'tanggal'     => now()->toDateString(),
                'reference'   => $kodeJurnal,
                'user_id'     => auth()->id(),
                'divisi'      => 'Keuangan',
                'kategori'    => 'Pemasukan',
                'metode'      => ucfirst($rental->metode_pembayaran),
                'keterangan'  => 'Pembayaran Lunas Rental #' . $rental->id . ' - ' . optional($rental->kendaraan)->merk . ' ' . optional($rental->kendaraan)->nopol . ' ' . $statusSopir,
                'pemasukan'   => $rental->total_biaya,
                'pengeluaran' => 0,
                'saldo'       => $lastSaldo + $rental->total_biaya,
                'sumber'      => 'auto',
            ]);
        }
        
        if (!Bukubesar::where('kode_jurnal', $kodeJurnal)->exists()) {
            $saldoBB = (float) DB::table('bukubesars')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
            Bukubesar::create([
                'kode_jurnal' => $kodeJurnal,
                'transaksi'   => 'Pembayaran Lunas Rental #' . $rental->id,
                'kategori'    => 'Pendapatan',
                'tanggal'     => now()->toDateString(),
                'debit'       => 0,
                'kredit'      => $rental->total_biaya,
                'saldo'       => $saldoBB + $rental->total_biaya,
                'aktivitas'   => 'Operasi',
                'keterangan'  => 'Pembayaran Lunas - ' . optional($rental->kendaraan)->merk . ' (' . optional($rental->kendaraan)->nopol . ') - ' . ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir' ? 'Dengan Sopir' : 'Tanpa Sopir'),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: CATAT PEMBAYARAN DP
    |--------------------------------------------------------------------------
    */
    private function catatPembayaranDP($rental, $nominalDp)
    {
        // Tentukan status sopir
        $statusSopir = ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir') 
            ? '(Dengan Sopir)' 
            : '(Tanpa Sopir)';
        
        $kodeJurnal = 'DP-' . $rental->id;
        if (!Keuangan::where('reference', $kodeJurnal)->exists()) {
            $lastSaldo = (float) DB::table('keuangans')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
            Keuangan::create([
                'tanggal'     => now()->toDateString(),
                'reference'   => $kodeJurnal,
                'user_id'     => auth()->id(),
                'divisi'      => 'Keuangan',
                'kategori'    => 'Pemasukan',
                'metode'      => ucfirst($rental->metode_pembayaran),
                'keterangan'  => 'DP Rental #' . $rental->id . ' - ' . optional($rental->kendaraan)->merk . ' ' . optional($rental->kendaraan)->nopol . ' ' . $statusSopir,
                'pemasukan'   => $nominalDp,
                'pengeluaran' => 0,
                'saldo'       => $lastSaldo + $nominalDp,
                'sumber'      => 'auto',
            ]);
        }
        
        if (!Bukubesar::where('kode_jurnal', $kodeJurnal)->exists()) {
            $saldoBB = (float) DB::table('bukubesars')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
            Bukubesar::create([
                'kode_jurnal' => $kodeJurnal,
                'transaksi'   => 'DP Rental #' . $rental->id,
                'kategori'    => 'Pendapatan',
                'tanggal'     => now()->toDateString(),
                'debit'       => 0,
                'kredit'      => $nominalDp,
                'saldo'       => $saldoBB + $nominalDp,
                'aktivitas'   => 'Operasi',
                'keterangan'  => 'DP Rental - ' . optional($rental->kendaraan)->merk . ' (' . optional($rental->kendaraan)->nopol . ') - ' . ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir' ? 'Dengan Sopir' : 'Tanpa Sopir'),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PELUNASAN (Terpisah dari form pembayaran & dokumen)
    |--------------------------------------------------------------------------
    */
    public function updatePelunasan(Request $request, $id)
    {
        \Log::info('updatePelunasan called', [
            'rental_id' => $id,
            'has_file' => $request->hasFile('bukti_pelunasan'),
            'nominal' => $request->nominal_pelunasan
        ]);

        $rental = Rental::findOrFail($id);

        if ($rental->bukti_pelunasan) {
            return back()->with('error', 'Bukti pelunasan sudah diupload dan tidak bisa diubah');
        }

        $request->validate([
            'bukti_pelunasan'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'nominal_pelunasan' => 'required|numeric|min:0',
        ]);

        // Validasi nominal: harus sama atau lebih besar dari sisa tagihan
        $sudahBayar = $rental->nominal_dp ?? 0;
        $sisa       = $rental->total_biaya - $sudahBayar;

        // Gunakan nilai dari request (bukan hidden field yang mungkin salah)
        $nominalPelunasan = (float) $request->nominal_pelunasan;
        
        if ($nominalPelunasan < $sisa) {
            return back()->with('error',
                'Nominal pelunasan (Rp ' . number_format($nominalPelunasan, 0, ',', '.') .
                ') kurang dari sisa tagihan (Rp ' . number_format($sisa, 0, ',', '.') . ')'
            );
        }

        DB::beginTransaction();
        try {
            \Log::info('Pelunasan Upload Started', [
                'rental_id' => $rental->id,
                'nominal_pelunasan' => $nominalPelunasan,
                'sisa_tagihan' => $sisa,
                'has_file' => $request->hasFile('bukti_pelunasan')
            ]);

            if ($request->hasFile('bukti_pelunasan')) {
                $file     = $request->file('bukti_pelunasan');
                $filename = time() . '_pelunasan_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/pembayaran'), $filename);
                $rental->bukti_pelunasan = 'uploads/pembayaran/' . $filename;
            }

            $rental->nominal_pelunasan = $nominalPelunasan;
            $rental->status_pembayaran = 'lunas';
            $saved = $rental->save();
            
            \Log::info('Rental Saved', [
                'saved' => $saved,
                'bukti_pelunasan' => $rental->bukti_pelunasan,
                'nominal_pelunasan' => $rental->nominal_pelunasan,
                'status_pembayaran' => $rental->status_pembayaran
            ]);

            // Catat pelunasan ke Keuangan
            $kodeJurnal = 'PLS-' . $rental->id;
            
            // Tentukan status sopir
            $statusSopir = ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir') 
                ? '(Dengan Sopir)' 
                : '(Tanpa Sopir)';
            
            if (!Keuangan::where('reference', $kodeJurnal)->exists()) {
                $lastSaldo = (float) DB::table('keuangans')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
                Keuangan::create([
                    'tanggal'     => now()->toDateString(),
                    'reference'   => $kodeJurnal,
                    'user_id'     => auth()->id(),
                    'divisi'      => 'Keuangan',
                    'kategori'    => 'Pemasukan',
                    'metode'      => ucfirst($rental->metode_pembayaran ?? 'Cash'),
                    'keterangan'  => 'Pelunasan Rental #' . $rental->id . ' - ' . optional($rental->kendaraan)->merk . ' ' . optional($rental->kendaraan)->nopol . ' ' . $statusSopir,
                    'pemasukan'   => $request->nominal_pelunasan,
                    'pengeluaran' => 0,
                    'saldo'       => $lastSaldo + $request->nominal_pelunasan,
                    'sumber'      => 'auto',
                ]);
            }
            
            // Catat pelunasan ke Buku Besar
            if (!Bukubesar::where('kode_jurnal', $kodeJurnal)->exists()) {
                $saldoBBTerakhir = (float) DB::table('bukubesars')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
                Bukubesar::create([
                    'kode_jurnal' => $kodeJurnal,
                    'transaksi'   => 'Pelunasan Rental #' . $rental->id . ' - ' . optional($rental->kendaraan)->merk . ' ' . optional($rental->kendaraan)->nopol,
                    'kategori'    => 'Pendapatan',
                    'tanggal'     => now()->toDateString(),
                    'debit'       => 0,
                    'kredit'      => $request->nominal_pelunasan,
                    'saldo'       => $saldoBBTerakhir + $request->nominal_pelunasan,
                    'aktivitas'   => 'Operasi',
                    'keterangan'  => 'Pelunasan Rental - ' . optional($rental->kendaraan)->merk . ' (' . optional($rental->kendaraan)->nopol . ') - ' . ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir' ? 'Dengan Sopir' : 'Tanpa Sopir'),
                ]);
            }

            DB::commit();
            
            \Log::info('Pelunasan Success', [
                'rental_id' => $rental->id,
                'keuangan_created' => Keuangan::where('reference', 'PLS-' . $rental->id)->exists(),
                'bukubesar_created' => Bukubesar::where('kode_jurnal', 'PLS-' . $rental->id)->exists()
            ]);
            
            return back()->with('success', 'Pelunasan berhasil diupload dan dicatat');
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Pelunasan Failed', [
                'rental_id' => $rental->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Gagal menyimpan pelunasan: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE BIAYA SOPIR (Hanya untuk status_kunci = dengan_sopir)
    |--------------------------------------------------------------------------
    */
    public function updateBiayaSopir(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        // Validasi: hanya bisa update jika status_kunci = dengan_sopir
        if ($rental->status_kunci !== 'dengan_sopir') {
            return back()->with('error', 'Update biaya sopir hanya tersedia untuk rental dengan sopir');
        }

        $request->validate([
            'zona'                => 'nullable|string|max:255',
            'harga_zona'          => 'nullable|integer|min:0',
            'akomodasi'           => 'nullable|string|max:255',
            'harga_akomodasi'     => 'nullable|integer|min:0',
            'tarif_sopir'         => 'nullable|numeric|min:0',
            'biaya_bensin'        => 'nullable|numeric|min:0',
            'biaya_toll'          => 'nullable|numeric|min:0',
            'biaya_parkir'        => 'nullable|numeric|min:0',
            'uang_makan'          => 'nullable|numeric|min:0',
            'lampiran_sopir'      => 'nullable|array',
            'lampiran_sopir.*'    => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ], [
            'zona.max'              => 'Zona maksimal 255 karakter',
            'harga_zona.integer'    => 'Harga zona harus berupa angka',
            'akomodasi.max'         => 'Akomodasi maksimal 255 karakter',
            'harga_akomodasi.integer' => 'Harga akomodasi harus berupa angka',
            'tarif_sopir.numeric'   => 'Tarif sopir harus berupa angka',
            'biaya_bensin.numeric'  => 'Biaya bensin harus berupa angka',
            'biaya_toll.numeric'    => 'Biaya tol harus berupa angka',
            'biaya_parkir.numeric'  => 'Biaya parkir harus berupa angka',
            'uang_makan.numeric'    => 'Uang makan harus berupa angka',
            'lampiran_sopir.*.file' => 'Lampiran harus berupa file',
            'lampiran_sopir.*.mimes'=> 'Lampiran harus berupa: jpg, jpeg, png, pdf, doc, docx',
            'lampiran_sopir.*.max'  => 'Ukuran lampiran maksimal 5MB',
        ]);

        DB::beginTransaction();
        try {
            // Upload lampiran sopir jika ada (append to existing)
            $existingLampiran = $rental->lampiran_sopir ?? [];
            if ($request->hasFile('lampiran_sopir')) {
                $pathDir = public_path('uploads/rental/sopir');
                if (!file_exists($pathDir)) {
                    mkdir($pathDir, 0777, true);
                }
                
                $files = $request->file('lampiran_sopir');
                
                foreach ($files as $file) {
                    if ($file && $file->isValid()) {
                        $originalName = $file->getClientOriginalName();
                        $extension = $file->getClientOriginalExtension();
                        $filename = time() . '_' . uniqid() . '.' . $extension;
                        
                        $file->move($pathDir, $filename);
                        
                        $existingLampiran[] = [
                            'path' => 'uploads/rental/sopir/' . $filename,
                            'name' => $originalName,
                            'type' => $extension,
                        ];
                    }
                }
            }
            
            // Update toggle biaya sopir aktif (khusus exclude)
            if ($request->has('biaya_sopir_aktif')) {
                $rental->biaya_sopir_aktif = $request->biaya_sopir_aktif == '1';
            }
            
            // 🔵 DEBUG: Log semua nilai yang diterima dari form
            \Log::info('🔵 updateBiayaSopir - Form Values Received', [
                'rental_id' => $rental->id,
                'tarif_sopir' => $request->tarif_sopir,
                'harga_zona' => $request->harga_zona,
                'harga_akomodasi' => $request->harga_akomodasi,
                'biaya_bensin' => $request->biaya_bensin,
                'biaya_toll' => $request->biaya_toll,
                'biaya_parkir' => $request->biaya_parkir,
                'uang_makan' => $request->uang_makan,
                'status_pembookingan' => $rental->status_pembookingan,
            ]);
            
            // Hitung total biaya sopir untuk LAPORAN (6 KOMPONEN - TANPA tarif_sopir)
            $totalBiayaSopirLaporan = ($request->harga_zona ?? 0) + ($request->harga_akomodasi ?? 0) + ($request->biaya_bensin ?? 0) + ($request->biaya_toll ?? 0) + ($request->biaya_parkir ?? 0) + ($request->uang_makan ?? 0);
            
            \Log::info('🔵 updateBiayaSopir - Calculation Result', [
                'totalBiayaSopirLaporan' => $totalBiayaSopirLaporan,
                'breakdown' => [
                    'tarif_sopir' => ($request->tarif_sopir ?? 0) . ' (TIDAK DIHITUNG)',
                    'harga_zona' => ($request->harga_zona ?? 0),
                    'harga_akomodasi' => ($request->harga_akomodasi ?? 0),
                    'biaya_bensin' => ($request->biaya_bensin ?? 0),
                    'biaya_toll' => ($request->biaya_toll ?? 0),
                    'biaya_parkir' => ($request->biaya_parkir ?? 0),
                    'uang_makan' => ($request->uang_makan ?? 0),
                ],
            ]);
            
            // Hitung yang MASUK ke total biaya rental
            if ($rental->status_pembookingan === 'include') {
                // INCLUDE: 6 komponen masuk ke total rental (TANPA tarif_sopir)
                $biayaSopirMasukTotal = $totalBiayaSopirLaporan;
            } else {
                // EXCLUDE (atau null/default)
                // Hanya ZONA saja yang masuk ke total biaya rental
                $biayaSopirMasukTotal = ($request->harga_zona ?? 0); // HANYA ZONA
            }
            
            // Update field-field biaya sopir
            $rental->zona               = $request->zona;
            $rental->harga_zona         = $request->harga_zona ?? 0;
            $rental->akomodasi          = $request->akomodasi;
            $rental->harga_akomodasi    = $request->harga_akomodasi ?? 0;
            $rental->tarif_sopir        = $request->tarif_sopir ?? 0;
            
            // ❌ REMOVED: Karakteristik sopir tidak di-update di sini (harus update di form edit rental utama)
            // $rental->tujuan_perjalanan  = $request->tujuan_perjalanan;
            // $rental->alamat_pengantaran = $request->alamat_pengantaran;
            // $rental->alamat_penjemputan = $request->alamat_penjemputan;
            
            // Untuk EXCLUDE nonaktif, bensin/tol/parkir/makan di-set 0
            if ($rental->status_pembookingan === 'exclude' && !$rental->biaya_sopir_aktif) {
                $rental->biaya_bensin   = 0;
                $rental->biaya_toll     = 0;
                $rental->biaya_parkir   = 0;
                $rental->uang_makan     = 0;
            } else {
                $rental->biaya_bensin   = $request->biaya_bensin ?? 0;
                $rental->biaya_toll     = $request->biaya_toll ?? 0;
                $rental->biaya_parkir   = $request->biaya_parkir ?? 0;
                $rental->uang_makan     = $request->uang_makan ?? 0;
            }
            
            $rental->total_biaya_sopir  = $totalBiayaSopirLaporan; // Simpan full amount untuk laporan
            
            // UPDATE TOTAL BIAYA RENTAL (INCLUDE PPN & PPH)
            $subtotal = $rental->biaya_dasar + $biayaSopirMasukTotal;
            $ppnPct = floatval($rental->ppn ?? 0);
            $pphPct = floatval($rental->pph ?? 0);
            
            $ppnNominal = round($subtotal * $ppnPct / 100);
            $afterPpn = $subtotal + $ppnNominal;
            $pphNominal = round($afterPpn * $pphPct / 100);
            
            $rental->total_biaya = $subtotal + $ppnNominal - $pphNominal;
            
            $rental->lampiran_sopir     = !empty($existingLampiran) ? $existingLampiran : null;
            // ❌ REMOVED: Jangan auto-set status_sopir jadi lunas, harus edit manual

            $rental->save();

            // ✅ PENTING: Recalculate Booking setelah biaya sopir diupdate
            $booking = Booking::where('no_rental', $rental->no_rental)->first();
            if ($booking) {
                // Ambil semua rentals dalam booking yang sama untuk recalculate
                $allRentals = Rental::where('no_rental', $rental->no_rental)
                    ->where('status', '!=', 'batal')
                    ->get();
                
                // 1. Biaya Kendaraan = sum biaya_dasar
                $booking->biaya_kendaraan = $allRentals->sum('biaya_dasar');
                
                // 2. Biaya Driver = sum total_biaya_sopir
                $booking->biaya_driver = $allRentals->sum(function($r) {
                    $biayaSopir = 0;
                    if ($r->status_kunci === 'dengan_sopir' && $r->total_biaya_sopir) {
                        if ($r->status_pembookingan === 'include') {
                            $biayaSopir = $r->total_biaya_sopir ?? 0;
                        } else {
                            // EXCLUDE: Hanya zona masuk ke total
                            $biayaSopir = ($r->harga_zona ?? 0);
                        }
                    }
                    return $biayaSopir;
                });
                
                // 3. Ambil PPN dan PPH dari rental pertama
                $firstRental = $allRentals->first();
                $booking->ppn_persen = floatval($firstRental->ppn ?? 0);
                $booking->pph_persen = floatval($firstRental->pph ?? 0);
                
                // 4. Hitung Subtotal sebelum pajak
                $booking->subtotal = $booking->biaya_kendaraan + $booking->biaya_driver;
                
                // 5. Hitung PPN dan PPH nominal
                $booking->ppn_nominal = round($booking->subtotal * $booking->ppn_persen / 100);
                $afterPpn = $booking->subtotal + $booking->ppn_nominal;
                $booking->pph_nominal = round($afterPpn * $booking->pph_persen / 100);
                
                // 6. Total Biaya Akhir
                $booking->total_biaya = $afterPpn - $booking->pph_nominal;
                
                // 7. Hitung Sisa Tagihan
                $dpBooking = $booking->nominal_dp ?? 0;
                $dpRentals = $allRentals->sum('nominal_dp');
                $totalDp = $dpBooking > 0 ? $dpBooking : $dpRentals;
                
                $pelunasanBooking = $booking->nominal_pelunasan ?? 0;
                $pelunasanRentals = $allRentals->sum('nominal_pelunasan');
                $totalPelunasan = $pelunasanBooking > 0 ? $pelunasanBooking : $pelunasanRentals;
                
                $booking->sisa_tagihan = max(0, $booking->total_biaya - $totalDp - $totalPelunasan);
                
                $booking->save();
                
                \Log::info('✅ Booking Recalculated after Biaya Sopir Update', [
                    'booking_id' => $booking->id,
                    'biaya_driver' => $booking->biaya_driver,
                    'subtotal' => $booking->subtotal,
                    'total_biaya' => $booking->total_biaya,
                ]);
            }

            DB::commit();
            
            // Success message dengan breakdown
            $message = 'Data biaya sopir berhasil disimpan. ';
            if ($rental->status_pembookingan === 'exclude') {
                $message .= 'Total Biaya Sopir: Rp ' . number_format($totalBiayaSopirLaporan, 0, ',', '.') . ' | ';
                $message .= 'Yang Masuk ke Total Rental: Rp ' . number_format($biayaSopirMasukTotal, 0, ',', '.') . ' (HANYA Zona)';
            } else {
                $message .= 'Total biaya sopir: Rp ' . number_format($totalBiayaSopirLaporan, 0, ',', '.') . ' (6 komponen: zona, akomodasi, bensin, tol, parkir, makan)';
            }
            
            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan data biaya sopir: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE TOTAL BIAYA (Manual Edit)
    |--------------------------------------------------------------------------
    */
    public function updateTotalBiaya(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        $request->validate([
            'total_biaya' => 'required|numeric|min:0',
        ], [
            'total_biaya.required' => 'Total biaya wajib diisi',
            'total_biaya.numeric'  => 'Total biaya harus berupa angka',
            'total_biaya.min'      => 'Total biaya minimal 0',
        ]);

        DB::beginTransaction();
        try {
            $oldTotal = $rental->total_biaya;
            $newTotal = $request->total_biaya;
            
            $rental->total_biaya = $newTotal;
            $rental->save();

            DB::commit();
            
            return back()->with('success', 
                'Total biaya berhasil diupdate dari Rp ' . number_format($oldTotal, 0, ',', '.') . 
                ' menjadi Rp ' . number_format($newTotal, 0, ',', '.')
            );

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal mengupdate total biaya: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE REKENING PPN
    |--------------------------------------------------------------------------
    | PATCH /admin/rental/{id}/rekening-ppn
    | Update informasi rekening bank untuk PPN
    */
    public function updateRekeningPpn(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        $request->validate([
            'nama_bank_ppn'    => 'nullable|string|max:255',
            'no_rekening_ppn'  => 'nullable|string|max:255',
            'nama_pemilik_ppn' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $rental->update([
                'nama_bank_ppn'    => $request->nama_bank_ppn,
                'no_rekening_ppn'  => $request->no_rekening_ppn,
                'nama_pemilik_ppn' => $request->nama_pemilik_ppn,
            ]);

            DB::commit();
            
            return back()->with('success', 'Data Rekening PPN berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal mengupdate rekening PPN: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PELUNASAN (Deprecated - menggunakan updatePelunasan)
    |--------------------------------------------------------------------------
    */
    public function pelunasan(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        $request->validate([
            'bukti_pelunasan'   => 'required|file',
            'nominal_pelunasan' => 'required|numeric|min:0',
        ]);

        // Validasi nominal: tidak boleh kurang dari sisa tagihan
        $sudahBayar = $rental->nominal_dp ?? 0;
        $sisa       = $rental->total_biaya - $sudahBayar;

        if ((float) $request->nominal_pelunasan < (float) $sisa) {
            return back()->with('error',
                'Nominal pelunasan (Rp ' . number_format($request->nominal_pelunasan, 0, ',', '.') .
                ') kurang dari sisa tagihan (Rp ' . number_format($sisa, 0, ',', '.') . ')'
            );
        }

        DB::beginTransaction();
        try {
            if ($request->hasFile('bukti_pelunasan')) {
                $file     = $request->file('bukti_pelunasan');
                $filename = time() . '_pelunasan_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/pembayaran'), $filename);
                $rental->bukti_pelunasan = 'uploads/pembayaran/' . $filename;
            }

            $rental->nominal_pelunasan = $request->nominal_pelunasan;
            $rental->status_pembayaran = 'lunas';
            $rental->status            = 'aktif';
            $rental->save();

            // Langsung catat pelunasan ke Keuangan (tidak perlu tunggu rental selesai)
            $kodeJurnal = 'PLS-' . $rental->id;
            
            // Tentukan status sopir
            $statusSopir = ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir') 
                ? '(Dengan Sopir)' 
                : '(Tanpa Sopir)';
            
            if (!Keuangan::where('reference', $kodeJurnal)->exists()) {
                $lastSaldo = (float) DB::table('keuangans')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
                Keuangan::create([
                    'tanggal'     => now()->toDateString(),
                    'reference'   => $kodeJurnal,
                    'user_id'     => auth()->id(),
                    'divisi'      => 'Keuangan',
                    'kategori'    => 'Pemasukan',
                    'metode'      => 'Cash',
                    'keterangan'  => 'Pelunasan Rental #' . $rental->id . ' - ' . optional($rental->kendaraan)->merk . ' ' . optional($rental->kendaraan)->nopol . ' ' . $statusSopir,
                    'pemasukan'   => $request->nominal_pelunasan,
                    'pengeluaran' => 0,
                    'saldo'       => $lastSaldo + $request->nominal_pelunasan,
                    'sumber'      => 'auto',
                ]);
            }
            
            // Catat pelunasan ke Buku Besar juga
            if (!Bukubesar::where('kode_jurnal', $kodeJurnal)->exists()) {
                $saldoBBTerakhir = (float) DB::table('bukubesars')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
                Bukubesar::create([
                    'kode_jurnal' => $kodeJurnal,
                    'transaksi'   => 'Pelunasan Rental #' . $rental->id . ' - ' . optional($rental->kendaraan)->merk . ' ' . optional($rental->kendaraan)->nopol,
                    'kategori'    => 'Pendapatan',
                    'tanggal'     => now()->toDateString(),
                    'debit'       => 0,
                    'kredit'      => $request->nominal_pelunasan,
                    'saldo'       => $saldoBBTerakhir + $request->nominal_pelunasan,
                    'aktivitas'   => 'Operasi',
                    'keterangan'  => 'Pelunasan Rental - ' . optional($rental->kendaraan)->merk . ' (' . optional($rental->kendaraan)->nopol . ') - ' . ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir' ? 'Dengan Sopir' : 'Tanpa Sopir'),
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pelunasan berhasil dicatat');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS SOPIR (MANUAL MARK AS LUNAS)
    |--------------------------------------------------------------------------
    */
    public function updateStatusSopir(Request $request, $id)
    {
        try {
            $rental = Rental::findOrFail($id);
            
            // Validasi: hanya bisa update jika dengan sopir dan status masih 'belum'
            if ($rental->status_kunci !== 'dengan_sopir') {
                return back()->with('error', 'Rental ini tidak menggunakan sopir.');
            }
            
            if ($rental->status_sopir === 'lunas') {
                return back()->with('error', 'Status sopir sudah lunas, tidak bisa diubah lagi.');
            }
            
            // Update status sopir jadi lunas
            $rental->status_sopir = 'lunas';
            $rental->save();
            
            return back()->with('success', '✅ Status pembayaran sopir berhasil ditandai LUNAS!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update status sopir: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $rental = Rental::with(['kendaraan', 'pelanggan', 'biayaTambahans', 'user', 'penawaranItem.penawaran'])
            ->findOrFail($id);

        // Load booking data untuk hierarchical payment logic
        $booking = null;
        if ($rental->no_rental) {
            $booking = \App\Models\Booking::where('no_rental', $rental->no_rental)->first();
        }

        // Hitung total payment dari invoice untuk RENTAL INI SAJA (via method di model Rental)
        $invoicePaymentBreakdown = $rental->getInvoicePaymentSummary();
        // ✅ FIX: Gunakan 'total_paid' untuk pengurangan sisa tagihan (subtotal tanpa PPN/PPH)
        // tapi simpan juga grand_total untuk display di UI
        $totalInvoicePayments = collect($invoicePaymentBreakdown)->sum('total_paid');
        $totalInvoicePaymentsDisplay = collect($invoicePaymentBreakdown)->sum('grand_total_paid');

        // Check apakah rental ini dari penawaran
        $penawaran = $rental->getPenawaran();
        $hasPenawaran = !is_null($penawaran);

        // ✅ PATOKAN LUNAS: Bulanan/Tahunan pakai SUBTOTAL, Harian pakai TOTAL_BIAYA
        $rentalSubtotal = $rental->calculateSubtotal();
        $baseAmount = in_array($rental->tipe_rental, ['bulanan', 'tahunan']) ? $rentalSubtotal : $rental->total_biaya;
        
        // Ambil PPN dan PPH persen dari rental
        $ppnPersen = floatval($rental->ppn ?? 0);
        $pphPersen = floatval($rental->pph ?? 0);
        
        // Hitung sisa tagihan rental (untuk hide tombol saat lunas)
        // ✅ HIERARCHICAL PAYMENT LOGIC: Cek pembayaran dari rental ATAU booking
        $totalDp = $rental->nominal_dp ?? 0;
        $totalPelunasan = $rental->nominal_pelunasan ?? 0;
        
        // ✅ TAMBAHAN: Cek apakah pembayaran LUNAS langsung dari rental atau booking
        $isLunasLangsung = false;
        
        // Cek lunas dari rental
        if ($rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas) {
            $isLunasLangsung = true;
        }
        
        // Cek lunas dari booking (fallback jika rental tidak ada)
        if (!$isLunasLangsung && $booking && $booking->jenis_pembayaran == 'lunas' && $booking->bukti_lunas) {
            $isLunasLangsung = true;
        }
        
        // Hitung sisa tagihan - jika lunas langsung (dari rental ATAU booking), sisa = 0
        if ($isLunasLangsung) {
            $sisaTagihan = 0;
        } else {
            $sisaTagihan = max(0, $baseAmount - $totalDp - $totalPelunasan - $totalInvoicePayments);
        }

        return view('admin.rental.show', compact(
            'rental', 
            'booking', 
            'penawaran', 
            'hasPenawaran',
            'totalInvoicePayments',
            'totalInvoicePaymentsDisplay',
            'invoicePaymentBreakdown',
            'sisaTagihan',
            'baseAmount',
            'rentalSubtotal',
            'ppnPersen',
            'pphPersen'
        ));
    }

    /**
     * Laporan Booking - Index for specific rental
     * @param int $rentalId
     * @param string $mode 'single' = per kendaraan (readonly), 'all' = semua kendaraan (bisa pilih)
     */
    public function laporanBooking($rentalId, $mode = 'single')
    {
        $rental = Rental::with(['pelanggan', 'kendaraan'])->findOrFail($rentalId);
        
        // Get all rentals with the same no_rental (booking group)
        // Filter: 
        // 1. Hanya rental yang aktif/approved (exclude draft & batal)
        // 2. Hanya rental dengan status_pembookingan = 'include'
        $rentalsInGroup = Rental::with('kendaraan')
            ->where('no_rental', $rental->no_rental)
            ->whereNotIn('status', ['draft', 'batal'])
            ->where('status_pembookingan', 'include')
            ->get();
        
        if ($mode === 'all') {
            // MODE: Semua Kendaraan - Ambil laporan dari semua rental dalam grup
            $rentalIdsInGroup = $rentalsInGroup->pluck('id')->toArray();
            
            $laporanBookings = \App\Models\LaporanBooking::with(['kendaraan', 'rental'])
                ->whereIn('rental_id', $rentalIdsInGroup)
                ->latest()
                ->paginate(20);
        } else {
            // MODE: Per Kendaraan - Hanya ambil laporan untuk rental_id DAN kendaraan_id ini
            // Double filter untuk memastikan hanya 1 kendaraan yang muncul
            $laporanBookings = \App\Models\LaporanBooking::with(['kendaraan', 'rental'])
                ->where('rental_id', $rentalId)
                ->where('kendaraan_id', $rental->kendaraan_id)
                ->latest()
                ->paginate(20);
            
            // DEBUG: Log query dan hasil
            \Log::info('=== LAPORAN BOOKING MODE SINGLE DEBUG ===');
            \Log::info('Rental ID yang dicari: ' . $rentalId);
            \Log::info('Kendaraan ID yang dicari: ' . $rental->kendaraan_id);
            \Log::info('Total laporan ditemukan: ' . $laporanBookings->total());
            foreach ($laporanBookings as $lap) {
                \Log::info("Laporan ID {$lap->id}: rental_id={$lap->rental_id}, kendaraan_id={$lap->kendaraan_id}, kendaraan=" . ($lap->kendaraan ? $lap->kendaraan->merk . ' ' . $lap->kendaraan->nopol : 'NULL'));
            }
        }
        
        // Prepare data for JavaScript
        $laporanData = [];
        foreach ($laporanBookings->items() as $laporan) {
            $laporanData[$laporan->id] = [
                'id' => $laporan->id,
                'rental_id' => $laporan->rental_id,
                'kendaraan_id' => $laporan->kendaraan_id,
                'kendaraan_nama' => $laporan->kendaraan ? ($laporan->kendaraan->merk . ' - ' . $laporan->kendaraan->nopol) : null,
                'tanggal' => $laporan->tanggal->format('Y-m-d'),
                'tanggal_display' => $laporan->tanggal->format('d M Y'),
                'jumlah_laporan' => $laporan->jumlah_laporan,
                'saldo' => $laporan->saldo,
                'saldo_display' => number_format($laporan->saldo, 0, ',', '.'),
                'pengeluaran' => $laporan->pengeluaran,
                'pengeluaran_display' => number_format($laporan->pengeluaran, 0, ',', '.'),
                'lampiran' => $laporan->lampiran,
            ];
        }

        return view('admin.laporan_booking.index', compact('laporanBookings', 'rental', 'laporanData', 'rentalsInGroup', 'mode'));
    }

    /**
     * Laporan Booking - Create for specific rental
     */
    public function laporanBookingCreate($rentalId)
    {
        $rental = Rental::with(['pelanggan', 'kendaraan'])->findOrFail($rentalId);
        
        // Get all rentals with the same no_rental (booking group)
        $rentalsInGroup = Rental::with('kendaraan')
            ->where('no_rental', $rental->no_rental)
            ->get();
        
        return view('admin.laporan_booking.create', compact('rental', 'rentalsInGroup'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS
    |--------------------------------------------------------------------------
    */
    // Di RentalController.php — method updateStatus()
    /*
    |--------------------------------------------------------------------------
    | STATUS WORKFLOW MANAGEMENT
    |--------------------------------------------------------------------------
    */
    
    /**
     * Get available actions for current rental status
     */
    public function getStatusActions($id)
    {
        $rental = Rental::with('penawaranItem.penawaran')->findOrFail($id);
        
        // Cek apakah rental dari penawaran
        $penawaran = $rental->getPenawaran();
        $isFromPenawaran = !is_null($penawaran);
        
        $actions = [
            'pending' => [
                'next' => ['booking', 'batal'],
                'labels' => ['Konfirmasi Booking', 'Batalkan'],
                'colors' => ['blue', 'red'],
                'icons' => ['check', 'times'],
            ],
            'booking' => [
                'next' => ['aktif', 'batal'],
                'labels' => ['Aktivasi Rental', 'Batalkan'],
                'colors' => ['green', 'red'],
                'icons' => ['play', 'times'],
            ],
            'aktif' => [
                'next' => ['selesai', 'batal'],
                'labels' => ['Selesaikan Rental', 'Batalkan'],
                'colors' => ['indigo', 'red'],
                'icons' => ['flag-checkered', 'times'],
            ],
        ];
        
        $currentActions = $actions[strtolower($rental->status)] ?? null;
        
        if (!$currentActions) {
            return response()->json([
                'success' => false,
                'message' => 'Status ' . $rental->status . ' tidak memiliki aksi lanjutan',
            ], 400);
        }
        
        // FILTER: Hide tombol "Batal" jika rental dari penawaran
        if ($isFromPenawaran) {
            $batalIndex = array_search('batal', $currentActions['next']);
            if ($batalIndex !== false) {
                // Remove batal action
                array_splice($currentActions['next'], $batalIndex, 1);
                array_splice($currentActions['labels'], $batalIndex, 1);
                array_splice($currentActions['colors'], $batalIndex, 1);
                array_splice($currentActions['icons'], $batalIndex, 1);
            }
        }
        
        return response()->json([
            'success' => true,
            'current_status' => $rental->status,
            'actions' => $currentActions,
            'is_from_penawaran' => $isFromPenawaran,
            'rental' => [
                'id' => $rental->id,
                'no_rental' => $rental->no_rental,
                'member' => $rental->pelanggan->nama_pelanggan ?? '-',
                'kendaraan' => ($rental->kendaraan->merk ?? '') . ' ' . ($rental->kendaraan->nopol ?? ''),
            ],
        ]);
    }
    
    /**
     * Validate rental data completeness before status change
     */
    public function validateCompletion($id)
    {
        $rental = Rental::with(['kendaraan', 'pelanggan', 'penawaranItem.penawaran'])->findOrFail($id);
        $errors = [];
        $targetStatus = request('target_status');
        
        // Cek apakah rental dari penawaran
        $penawaran = $rental->getPenawaran();
        $isFromPenawaran = !is_null($penawaran);
        
        // Cek tipe rental (bulanan/tahunan = bypass validasi)
        $isBulananTahunan = ($rental->durasi_tahun > 0) || ($rental->durasi_bulan > 0);
        
        // Bypass jika dari penawaran ATAU tipe bulanan/tahunan
        $bypassDokumen = $isFromPenawaran || $isBulananTahunan;
        
        // Hanya validasi jika BUKAN dari penawaran DAN BUKAN tipe bulanan/tahunan
        if (!$bypassDokumen) {
            // Validasi untuk BOOKING → AKTIF
            if ($targetStatus === 'aktif') {
                if (!$rental->metode_pembayaran) {
                    $errors[] = ['field' => 'metode_pembayaran', 'message' => 'Metode pembayaran belum diisi'];
                }
                if (!$rental->jenis_pembayaran) {
                    $errors[] = ['field' => 'jenis_pembayaran', 'message' => 'Jenis pembayaran belum dipilih'];
                }
                
                // Cek bukti pembayaran
                if ($rental->jenis_pembayaran === 'lunas' && !$rental->bukti_lunas) {
                    $errors[] = ['field' => 'bukti_lunas', 'message' => 'Bukti pembayaran lunas belum diupload'];
                }
                if ($rental->jenis_pembayaran === 'dp' && !$rental->bukti_dp) {
                    $errors[] = ['field' => 'bukti_dp', 'message' => 'Bukti DP belum diupload'];
                }
            }
            
            // Validasi untuk AKTIF → SELESAI
            if ($targetStatus === 'selesai') {
                if (!$rental->metode_pembayaran) {
                    $errors[] = ['field' => 'metode_pembayaran', 'message' => 'Metode pembayaran belum diisi'];
                }
                if (!$rental->jenis_pembayaran) {
                    $errors[] = ['field' => 'jenis_pembayaran', 'message' => 'Jenis pembayaran belum dipilih'];
                }
                
                // Cek bukti pembayaran sesuai jenis
                if ($rental->jenis_pembayaran === 'lunas' && !$rental->bukti_lunas) {
                    $errors[] = ['field' => 'bukti_lunas', 'message' => 'Bukti pembayaran lunas belum diupload'];
                }
                if ($rental->jenis_pembayaran === 'dp') {
                    if (!$rental->bukti_dp) {
                        $errors[] = ['field' => 'bukti_dp', 'message' => 'Bukti DP belum diupload'];
                    }
                    if (!$rental->bukti_pelunasan) {
                        $errors[] = ['field' => 'bukti_pelunasan', 'message' => 'Bukti pelunasan belum diupload'];
                    }
                    if ($rental->status_pembayaran !== 'lunas') {
                        $errors[] = ['field' => 'status_pembayaran', 'message' => 'Pembayaran belum lunas'];
                    }
                }
                
                // Cek dokumen lainnya
                if (!$rental->invoice) {
                    $errors[] = ['field' => 'invoice', 'message' => 'Invoice belum diupload'];
                }
                if (!$rental->kelayakan) {
                    $errors[] = ['field' => 'kelayakan', 'message' => 'Surat kelayakan belum diupload'];
                }
            }
        }
        
        return response()->json([
            'success' => count($errors) === 0,
            'valid' => count($errors) === 0,
            'errors' => $errors,
            'missing_count' => count($errors),
            'rental_id' => $rental->id,
            'detail_url' => route('rental.show', $rental->id),
            'bypass_dokumen' => $bypassDokumen,
            'is_from_penawaran' => $isFromPenawaran,
            'is_bulanan_tahunan' => $isBulananTahunan,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $result = DB::transaction(function () use ($request, $id) {
                $rental = Rental::with('penawaranItem.penawaran')->findOrFail($id);
                
                // ✅ VALIDASI KELENGKAPAN DOKUMEN SEBELUM SELESAI
                // ⚠️ BYPASS validasi jika rental dari penawaran ATAU tipe bulanan/tahunan ATAU sudah LUNAS
                if ($request->status === 'selesai') {
                    // Cek apakah rental dari penawaran
                    $penawaran = $rental->getPenawaran();
                    $isFromPenawaran = !is_null($penawaran);
                    
                    // Cek tipe rental (bulanan/tahunan = bypass validasi)
                    $isBulananTahunan = ($rental->durasi_tahun > 0) || ($rental->durasi_bulan > 0);
                    
                    // Cek apakah sudah LUNAS (payment status = paid)
                    $booking = \App\Models\Booking::where('no_rental', $rental->no_rental)->first();
                    $rentals = \App\Models\Rental::where('no_rental', $rental->no_rental)->get();
                    
                    // Hitung total biaya dan total terbayar (hanya DP + Pelunasan, tidak termasuk invoice)
                    $totalBiaya = $rentals->sum('total_biaya') ?? 0;
                    $totalDp = $booking ? ($booking->jumlah_dp ?? 0) : 0;
                    $totalPelunasan = $booking ? ($booking->jumlah_pelunasan ?? 0) : 0;
                    
                    $totalTerbayar = $totalDp + $totalPelunasan;
                    $isLunas = ($totalTerbayar >= $totalBiaya && $totalBiaya > 0);
                    
                    // Bypass jika dari penawaran ATAU tipe bulanan/tahunan ATAU sudah LUNAS
                    $bypassDokumen = $isFromPenawaran || $isBulananTahunan || $isLunas;
                    
                    // Log untuk debugging
                    \Log::info('UPDATE STATUS VALIDATION', [
                        'rental_id' => $rental->id,
                        'penawaran' => $penawaran ? $penawaran->id : null,
                        'isFromPenawaran' => $isFromPenawaran,
                        'isBulananTahunan' => $isBulananTahunan,
                        'isLunas' => $isLunas,
                        'totalBiaya' => $totalBiaya,
                        'totalTerbayar' => $totalTerbayar,
                        'bypassDokumen' => $bypassDokumen,
                        'durasi_bulan' => $rental->durasi_bulan,
                        'durasi_tahun' => $rental->durasi_tahun,
                    ]);
                    
                    // Hanya validasi jika BUKAN bypass
                    if (!$bypassDokumen) {
                        $errors = [];

                        // Cek metode pembayaran & jenis pembayaran
                        if (!$rental->metode_pembayaran) {
                            $errors[] = 'Metode pembayaran belum diisi';
                        }
                        if (!$rental->jenis_pembayaran) {
                            $errors[] = 'Jenis pembayaran belum diisi';
                        }

                        // Cek bukti pembayaran sesuai jenis
                        if ($rental->jenis_pembayaran === 'lunas' && !$rental->bukti_lunas) {
                            $errors[] = 'Bukti pembayaran lunas belum diupload';
                        }
                        if ($rental->jenis_pembayaran === 'dp') {
                            if (!$rental->bukti_dp) {
                                $errors[] = 'Bukti DP belum diupload';
                            }
                            if (!$rental->bukti_pelunasan) {
                                $errors[] = 'Bukti pelunasan belum diupload';
                            }
                        }

                        // Cek invoice & kelayakan - FALLBACK ke BOOKING jika rental kosong
                        $hasInvoice = !empty($rental->invoice) || (!empty($booking) && !empty($booking->invoice));
                        $hasKelayakan = !empty($rental->kelayakan) || (!empty($booking) && !empty($booking->kelayakan));
                        
                        if (!$hasInvoice) {
                            $errors[] = 'Invoice belum diupload';
                        }
                        if (!$hasKelayakan) {
                            $errors[] = 'Surat kelayakan belum diupload';
                        }

                        if (count($errors) > 0) {
                            throw new \Exception('Rental belum bisa diselesaikan. Kelengkapan dokumen: ' . implode(', ', $errors) . '. Silakan lengkapi di halaman detail.');
                        }
                    }
                }
                
                $oldStatus = $rental->status;
                $rental->status = $request->status;
                $rental->save();

                // ✅ LOGIC: Jika rental selesai/batal dan pakai sopir, set sopir jadi FREE
                if (in_array($request->status, ['selesai', 'batal']) && $rental->sopir_id && $rental->status_kunci === 'dengan_sopir') {
                    $sopir = \App\Models\Sopir::find($rental->sopir_id);
                    if ($sopir) {
                        $sopir->status_aktif = 'free'; // Sopir jadi available lagi
                        $sopir->save();
                    }
                }

                // Update status kendaraan
                $kendaraan = Kendaraan::find($rental->kendaraan_id);
                if ($kendaraan) {
                    if ($request->status === 'aktif') {
                        $kendaraan->status_kendaraan = 'disewa';
                    }
                    if (in_array($request->status, ['selesai', 'batal'])) {
                        $kendaraan->status_kendaraan = 'tersedia';
                    }
                    $kendaraan->save();
                }

                // Update status_aktif sopir (sopir sedang bekerja atau tidak)
                if ($rental->sopir_id) {
                    $sopir = \App\Models\Sopir::find($rental->sopir_id);
                    if ($sopir) {
                        // Jika status rental selesai atau batal, cek apakah sopir masih ada rental aktif/booking lain
                        if (in_array($request->status, ['selesai', 'batal'])) {
                            $hasActiveRental = \App\Models\Rental::where('sopir_id', $rental->sopir_id)
                                ->where('id', '!=', $rental->id)
                                ->whereIn('status', ['booking', 'aktif'])
                                ->exists();
                            
                            // Jika tidak ada rental aktif lain, ubah status_aktif ke 'free'
                            if (!$hasActiveRental) {
                                $sopir->status_aktif = 'free';
                                $sopir->save();
                            }
                        }
                        // Jika status booking atau aktif, set status_aktif ke 'aktif'
                        elseif (in_array($request->status, ['booking', 'aktif'])) {
                            $sopir->status_aktif = 'aktif';
                            $sopir->save();
                        }
                    }
                }

                if ($request->status === 'selesai') {
                    // JANGAN catat ke Keuangan dan Buku Besar lagi
                    // Sudah dicatat saat pembayaran masuk:
                    // 1. Lunas → dicatat saat updatePembayaran (PYM-{id})
                    // 2. DP → dicatat saat updatePembayaran (DP-{id})
                    // 3. Pelunasan → dicatat saat upload pelunasan (PLS-{id})
                }
                
                return [
                    'success' => true,
                    'old_status' => $oldStatus,
                    'new_status' => $request->status
                ];
            });

            // Return redirect dengan flash message
            return redirect()->back()->with('success', 'Status berhasil diubah menjadi ' . strtoupper($request->status));

        } catch (\Exception $e) {
            // Return redirect dengan error message
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $rental = Rental::findOrFail($id);

        if (in_array(strtolower($rental->status), ['aktif', 'booking'])) {
            return back()->with('error', 'Rental yang sedang aktif atau booking tidak dapat dihapus. Ubah status ke Batal terlebih dahulu.');
        }

        $kendaraan = Kendaraan::find($rental->kendaraan_id);
        if ($kendaraan) {
            $kendaraan->status_kendaraan = 'tersedia';
            $kendaraan->save();
        }
        $rental->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAH BIAYA TAMBAHAN
    |--------------------------------------------------------------------------
    */
    public function tambahBiaya(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        $biayaTambahan = BiayaTambahan::create([
            'kendaraan_id'  => $rental->kendaraan_id,
            'nama_tambahan' => $request->nama_tambahan,
            'biaya'         => $request->biaya,
        ]);

        $jumlah   = $request->jumlah;
        $subtotal = $request->biaya * $jumlah;

        $rental->biayaTambahans()->attach($biayaTambahan->id, [
            'jumlah'   => $jumlah,
            'subtotal' => $subtotal,
        ]);

        $rental->biaya_tambahan_total += $subtotal;
        
        // UPDATE TOTAL BIAYA RENTAL (INCLUDE PPN & PPH)
        $biayaSopir = 0;
        if ($rental->status_kunci === 'dengan_sopir') {
            if ($rental->status_pembookingan === 'include') {
                $biayaSopir = $rental->total_biaya_sopir ?? 0;
            } elseif ($rental->status_pembookingan === 'exclude') {
                $biayaSopir = $rental->harga_zona ?? 0; // HANYA ZONA
            }
        }
        
        $subtotalRental = $rental->biaya_dasar + $biayaSopir + $rental->biaya_tambahan_total;
        $ppnPct = floatval($rental->ppn ?? 0);
        $pphPct = floatval($rental->pph ?? 0);
        
        $ppnNominal = round($subtotalRental * $ppnPct / 100);
        $afterPpn = $subtotalRental + $ppnNominal;
        $pphNominal = round($afterPpn * $pphPct / 100);
        
        $rental->total_biaya = $subtotalRental + $ppnNominal - $pphNominal;
        $rental->save();

        return back()->with('success', 'Biaya tambahan berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | UPLOAD BUKTI TRANSFER (show page)
    |--------------------------------------------------------------------------
    */
    public function uploadBuktiTf(Request $request, $id)
    {
        $request->validate([
            'jenis_pembayaran' => 'required|in:lunas,dp',
            'bukti_lunas'      => [
                Rule::requiredIf($request->jenis_pembayaran == 'lunas'),
                'file',
                'mimes:jpg,jpeg,png,pdf',
            ],
            'nominal_dp'       => [
                Rule::requiredIf($request->jenis_pembayaran == 'dp'),
                'numeric',
            ],
            'bukti_dp'         => [
                Rule::requiredIf($request->jenis_pembayaran == 'dp'),
                'file',
                'mimes:jpg,jpeg,png,pdf',
            ],
        ]);

        $rental = Rental::findOrFail($id);

        if ($request->jenis_pembayaran == 'lunas') {
            if ($request->hasFile('bukti_lunas')) {
                $file     = $request->file('bukti_lunas');
                $filename = time() . '_lunas_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/pembayaran'), $filename);
                $rental->bukti_lunas = 'uploads/pembayaran/' . $filename;
            }
            $rental->status_pembayaran = 'lunas';
            $rental->jenis_pembayaran  = 'lunas';
        }

        if ($request->jenis_pembayaran == 'dp') {
            if ($request->hasFile('bukti_dp')) {
                $file     = $request->file('bukti_dp');
                $filename = time() . '_dp_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/pembayaran'), $filename);
                $rental->bukti_dp = 'uploads/pembayaran/' . $filename;
            }
            $rental->nominal_dp        = $request->nominal_dp ?? 0;
            $rental->status_pembayaran = 'dp';
            $rental->jenis_pembayaran  = 'dp';
        }

        $autoBooking = false;
        if (strtolower($rental->status) === 'pending') {
            $rental->status = 'booking';
            $autoBooking    = true;
        }

        $rental->save();

        $message = 'Bukti pembayaran berhasil diupload';
        if ($autoBooking) {
            $message .= ' & status otomatis berubah menjadi Booking.';
        }

        return back()->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | PDF EXPORT
    |--------------------------------------------------------------------------
    */
    public function pdf(Request $request)
    {
        $query = Rental::with(['kendaraan', 'pelanggan']);

        if ($request->search) {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%' . $request->search . '%');
            })->orWhereHas('kendaraan', function ($q) use ($request) {
                $q->where('merk', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $rentals = $query->latest()->get();
        $setting = Setting::first();
        // Base64 logo untuk DomPDF
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        $logoSrc  = '';
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('admin.rental.pdf', compact('rentals', 'setting', 'logoSrc'))
            ->setPaper('A4', 'landscape');

        return $pdf->stream('data-rental.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | INVOICE (PDF rental lama — cetak dari view rental.invoice)
    |--------------------------------------------------------------------------
    */
    public function invoice($id)
    {
        $rental = Rental::with(['pelanggan', 'kendaraan'])->findOrFail($id);
        $setting = Setting::first();
        // Base64 logo untuk DomPDF
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        $logoSrc  = '';
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('admin.rental.invoice', compact('rental', 'setting', 'logoSrc'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('invoice.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PAYMENT (DP & PELUNASAN) - NEW FEATURE
    |--------------------------------------------------------------------------
    */
    public function updatePayment(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        $request->validate([
            'nominal_dp'        => 'nullable|numeric|min:0',
            'nominal_pelunasan' => 'nullable|numeric|min:0',
        ], [
            'nominal_dp.numeric'        => 'DP harus berupa angka',
            'nominal_dp.min'            => 'DP minimal 0',
            'nominal_pelunasan.numeric' => 'Pelunasan harus berupa angka',
            'nominal_pelunasan.min'     => 'Pelunasan minimal 0',
        ]);

        DB::beginTransaction();
        try {
            $oldDp = $rental->nominal_dp ?? 0;
            $oldPelunasan = $rental->nominal_pelunasan ?? 0;
            
            $newDp = (float) ($request->nominal_dp ?? 0);
            $newPelunasan = (float) ($request->nominal_pelunasan ?? 0);
            
            // Hitung perubahan
            $diffDp = $newDp - $oldDp;
            $diffPelunasan = $newPelunasan - $oldPelunasan;
            
            // Update rental
            $rental->nominal_dp = $newDp;
            $rental->nominal_pelunasan = $newPelunasan;
            
            // Update status pembayaran
            $totalBayar = $newDp + $newPelunasan;
            if ($totalBayar >= $rental->total_biaya) {
                $rental->status_pembayaran = 'lunas';
            } elseif ($totalBayar > 0) {
                $rental->status_pembayaran = 'dp';
            } else {
                $rental->status_pembayaran = 'belum_bayar';
            }
            
            $rental->save();
            
            // Catat perubahan ke cashflow
            $messages = [];
            
            if ($diffDp != 0) {
                $this->catatPembayaranKeKeuangan($rental, 'dp', $diffDp, $newDp);
                $messages[] = 'DP: ' . ($diffDp > 0 ? '+' : '') . 'Rp ' . number_format(abs($diffDp), 0, ',', '.');
            }
            
            if ($diffPelunasan != 0) {
                $this->catatPembayaranKeKeuangan($rental, 'pelunasan', $diffPelunasan, $newPelunasan);
                $messages[] = 'Pelunasan: ' . ($diffPelunasan > 0 ? '+' : '') . 'Rp ' . number_format(abs($diffPelunasan), 0, ',', '.');
            }

            DB::commit();
            
            $sisaTagihan = max(0, $rental->total_biaya - $newDp - $newPelunasan);
            $message = 'Pembayaran berhasil diupdate dan dicatat ke Cashflow<br>';
            if (!empty($messages)) {
                $message .= 'Perubahan: ' . implode(' | ', $messages) . '<br>';
            }
            $message .= 'Sisa Tagihan: Rp ' . number_format($sisaTagihan, 0, ',', '.');
            
            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal mengupdate pembayaran: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: CATAT PEMBAYARAN KE CASHFLOW (DP/PELUNASAN)
    |--------------------------------------------------------------------------
    */
    private function catatPembayaranKeKeuangan($rental, $jenis, $diff, $nominal)
    {
        // Skip jika tidak ada perubahan
        if ($diff == 0) return;
        
        // Tentukan status sopir untuk keterangan
        $statusSopir = ($rental->sopir_id || $rental->nama_driver || $rental->status_kunci === 'dengan_sopir') 
            ? '(Dengan Sopir)' 
            : '(Tanpa Sopir)';
        
        // Kode jurnal unik berdasarkan timestamp
        $timestamp = now()->format('YmdHis');
        $kodeJurnal = strtoupper($jenis === 'dp' ? 'DP' : 'PLS') . '-EDIT-' . $rental->id . '-' . $timestamp;
        
        // Keterangan detail
        $action = $diff > 0 ? 'Penambahan' : 'Pengurangan';
        $keterangan = $action . ' ' . ucfirst($jenis) . ' Rental #' . $rental->id . ' - ' . 
                     optional($rental->kendaraan)->merk . ' ' . 
                     optional($rental->kendaraan)->nopol . ' ' . $statusSopir . 
                     ' (Total ' . ucfirst($jenis) . ': Rp ' . number_format($nominal, 0, ',', '.') . ')';
        
        try {
            // Catat ke Keuangan (Cashflow)
            $lastSaldo = (float) DB::table('keuangans')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
            
            // Jika diff positif = pemasukan, jika negatif = pengeluaran (koreksi)
            if ($diff > 0) {
                Keuangan::create([
                    'tanggal'     => now()->toDateString(),
                    'reference'   => $kodeJurnal,
                    'user_id'     => auth()->id(),
                    'divisi'      => 'Keuangan',
                    'kategori'    => 'Pemasukan',
                    'metode'      => ucfirst($rental->metode_pembayaran ?? 'Cash'),
                    'keterangan'  => $keterangan,
                    'pemasukan'   => abs($diff),
                    'pengeluaran' => 0,
                    'saldo'       => $lastSaldo + abs($diff),
                    'sumber'      => 'auto',
                ]);
            } else {
                // Koreksi (pengurangan) dicatat sebagai pengeluaran
                Keuangan::create([
                    'tanggal'     => now()->toDateString(),
                    'reference'   => $kodeJurnal,
                    'user_id'     => auth()->id(),
                    'divisi'      => 'Keuangan',
                    'kategori'    => 'Pengeluaran',
                    'metode'      => ucfirst($rental->metode_pembayaran ?? 'Cash'),
                    'keterangan'  => $keterangan . ' (Koreksi)',
                    'pemasukan'   => 0,
                    'pengeluaran' => abs($diff),
                    'saldo'       => $lastSaldo - abs($diff),
                    'sumber'      => 'auto',
                ]);
            }
            
            // Catat ke Buku Besar
            $saldoBBTerakhir = (float) DB::table('bukubesars')->lockForUpdate()->orderBy('id', 'desc')->value('saldo') ?? 0;
            
            if ($diff > 0) {
                Bukubesar::create([
                    'kode_jurnal' => $kodeJurnal,
                    'transaksi'   => $action . ' ' . ucfirst($jenis) . ' Rental #' . $rental->id,
                    'kategori'    => 'Pendapatan',
                    'tanggal'     => now()->toDateString(),
                    'debit'       => 0,
                    'kredit'      => abs($diff),
                    'saldo'       => $saldoBBTerakhir + abs($diff),
                    'aktivitas'   => 'Operasi',
                    'keterangan'  => $keterangan,
                ]);
            } else {
                // Koreksi (pengurangan) - dicatat sebagai Beban
                Bukubesar::create([
                    'kode_jurnal' => $kodeJurnal,
                    'transaksi'   => $action . ' ' . ucfirst($jenis) . ' Rental #' . $rental->id,
                    'kategori'    => 'Beban',
                    'tanggal'     => now()->toDateString(),
                    'debit'       => abs($diff),
                    'kredit'      => 0,
                    'saldo'       => $saldoBBTerakhir - abs($diff),
                    'aktivitas'   => 'Operasi',
                    'keterangan'  => $keterangan,
                ]);
            }
            
            \Log::info('Pembayaran Edit Rental ke Cashflow Success', [
                'rental_id' => $rental->id,
                'jenis' => $jenis,
                'diff' => $diff,
                'nominal' => $nominal,
                'kode_jurnal' => $kodeJurnal
            ]);
        } catch (\Exception $e) {
            \Log::error('Pembayaran Edit Rental ke Cashflow Failed', [
                'rental_id' => $rental->id,
                'jenis' => $jenis,
                'error' => $e->getMessage()
            ]);
            throw $e; // Re-throw untuk rollback transaction
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Task 8: INVOICE PDF — style sama persis dengan admin.invoice.print
    |--------------------------------------------------------------------------
    */
    public function invoicePdf($id)
    {
        // DEBUG: Force output to see if this method is called
        error_log("=== invoicePdf called for ID: " . $id . " ===");
        
        $rental = Rental::with(['pelanggan', 'kendaraan'])->findOrFail($id);
        
        // DEBUG: Log rental data
        error_log("Rental nama_driver: " . ($rental->nama_driver ?? 'NULL'));
        error_log("Rental harga_zona: " . ($rental->harga_zona ?? 'NULL'));
        error_log("Rental harga_akomodasi: " . ($rental->harga_akomodasi ?? 'NULL'));

        // 1. Cek apakah rental punya file invoice langsung (upload manual)
        // DISABLED: Selalu generate dari template, tidak pakai file upload
        /*
        if ($rental->invoice && file_exists(public_path($rental->invoice))) {
            return response()->file(public_path($rental->invoice));
        }
        */

        // 2. Cari Invoice record yang terhubung ke rental via customer_name
        // DISABLED: Selalu gunakan template rental, tidak redirect ke invoice
        /*
        $invoice = null;
        if ($rental->pelanggan) {
            $invoice = \App\Models\Invoice::with([
                'periodes.remaks', 'kendaraan', 'kendaraans',
                'penawaran', 'kontrak', 'penawarans', 'kontraks',
            ])
            ->where('customer_name', $rental->pelanggan->nama_pelanggan ?? '')
            ->latest()
            ->first();
        }

        if ($invoice) {
            // Delegate ke InvoicesController@print agar output identik
            $ctrl = new \App\Http\Controllers\Admin\InvoicesController();
            return $ctrl->print($invoice->id);
        }
        */

        // 3. Generate PDF invoice langsung dari data rental
        $setting = \App\Models\Setting::first();
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        $logoSrc  = '';
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        // Hitung subTotal: kendaraan + driver + biaya tambahan
        $durasi = $rental->durasi_tahun ?? $rental->durasi_bulan ?? $rental->durasi_hari ?? 1;
        $biayaDasar      = (float) ($rental->biaya_dasar ?? 0);
        $biayaDriver     = (float) ($rental->biaya_driver ?? 0); // Sudah total dari DB, jangan dikali lagi
        $biayaTambahan   = (float) ($rental->biaya_tambahan_total ?? 0);
        $subTotal        = $biayaDasar + $biayaDriver + $biayaTambahan;

        // Terapkan PPN dari setting
        $ppnPct          = floatval($setting?->ppn_default ?? 0);
        $ppnNom          = round($subTotal * $ppnPct / 100);
        $afterPpn        = (int) ($subTotal + $ppnNom);
        
        // Kurangi dengan DP jika ada
        $nominalDp       = (float) ($rental->nominal_dp ?? 0);
        $grandTotal      = (int) ($afterPpn - $nominalDp);
        $terbilang       = ucwords(trim($this->penyebutRental($grandTotal))) . ' Rupiah';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.rental.invoice-pdf-v2', [
            'rental'    => $rental,
            'setting'   => $setting,
            'logoSrc'   => $logoSrc,
            'terbilang' => $terbilang,
        ])
        ->setPaper('a4', 'portrait')
        ->setOptions([
            'dpi'                  => 96,
            'isHtml5ParserEnabled' => true,
            'defaultFont'          => 'Times New Roman',
            'isPhpEnabled'         => true,
            'margin_top'           => 0,
            'margin_bottom'        => 0,
            'margin_left'          => 0,
            'margin_right'         => 0,
            'isRemoteEnabled'      => true,
        ]);

        return $pdf->stream('Invoice-Rental-' . $rental->id . '.pdf');
    }

    private function penyebutRental(int $n): string
    {
        $n = abs($n);
        $h = ['','Satu','Dua','Tiga','Empat','Lima','Enam','Tujuh','Delapan','Sembilan','Sepuluh','Sebelas'];
        if ($n < 12)                return ' ' . $h[$n];
        elseif ($n < 20)            return $this->penyebutRental($n - 10) . ' Belas';
        elseif ($n < 100)           return $this->penyebutRental(intdiv($n, 10)) . ' Puluh' . $this->penyebutRental($n % 10);
        elseif ($n < 200)           return ' Seratus' . $this->penyebutRental($n - 100);
        elseif ($n < 1000)          return $this->penyebutRental(intdiv($n, 100)) . ' Ratus' . $this->penyebutRental($n % 100);
        elseif ($n < 2000)          return ' Seribu' . $this->penyebutRental($n - 1000);
        elseif ($n < 1000000)       return $this->penyebutRental(intdiv($n, 1000)) . ' Ribu' . $this->penyebutRental($n % 1000);
        elseif ($n < 1000000000)    return $this->penyebutRental(intdiv($n, 1000000)) . ' Juta' . $this->penyebutRental($n % 1000000);
        elseif ($n < 1000000000000) return $this->penyebutRental(intdiv($n, 1000000000)) . ' Miliar' . $this->penyebutRental($n % 1000000000);
        return '';
    }

    public function toogletatus(Request $request, $id)
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $rental = Rental::findOrFail($id);
                
                // ✅ VALIDASI: Jika dari aktif → selesai DAN pembayaran DP (bukan full)
                // Cek apakah sudah upload pelunasan
                if ($request->status === 'selesai' && $rental->status === 'aktif') {
                    // Cek apakah rental ini pakai DP (ada DP tapi bukan full payment)
                    $pakaiDP = ($rental->jenis_pembayaran === 'dp' || $rental->bukti_dp) && !$rental->bukti_lunas;
                    
                    if ($pakaiDP && !$rental->bukti_pelunasan) {
                        throw new \Exception('Rental ini masih DP. Silakan upload bukti pelunasan terlebih dahulu di halaman detail.');
                    }
                }
                
                $rental->status = $request->status;
                $rental->save();

                $kendaraan = Kendaraan::find($rental->kendaraan_id);
                if ($kendaraan) {
                    if ($request->status === 'aktif') {
                        $kendaraan->status_kendaraan = 'disewa';
                    }
                    if (in_array($request->status, ['selesai', 'batal'])) {
                        $kendaraan->status_kendaraan = 'tersedia';
                    }
                    $kendaraan->save();
                }

                if ($request->status === 'selesai') {
                    // JANGAN catat ke Keuangan dan Buku Besar lagi
                    // Pembayaran sudah dicatat saat:
                    // 1. DP/Full payment → dicatat saat create rental (DP-{id} atau FULL-{id})
                    // 2. Pelunasan → dicatat saat upload pelunasan (PLS-{id})
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah menjadi ' . strtoupper($request->status),
                'status'  => $request->status,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
    /*
    |--------------------------------------------------------------------------
    | UPDATE RINGKASAN BIAYA (EDITABLE: Biaya Dasar, Biaya Driver, PPN, PPH)
    |--------------------------------------------------------------------------
    */
    public function updateRingkasanBiaya(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        
        // Validation
        $request->validate([
            'biaya_dasar' => 'required|numeric|min:0',
            'biaya_driver' => 'nullable|numeric|min:0',
            'ppn' => 'nullable|numeric|min:0|max:100',
            'pph' => 'nullable|numeric|min:0|max:100',
            
            // Field rekening PPN (nullable)
            'nama_bank_ppn'    => 'nullable|string|max:255',
            'no_rekening_ppn'  => 'nullable|string|max:255',
            'nama_pemilik_ppn' => 'nullable|string|max:255',
        ], [
            'biaya_dasar.required' => 'Biaya kendaraan wajib diisi',
            'biaya_dasar.min' => 'Biaya kendaraan minimal 0',
            'biaya_driver.min' => 'Biaya driver minimal 0',
            'ppn.max' => 'PPN maksimal 100%',
            'pph.max' => 'PPH maksimal 100%',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Get values
            $biayaDasar = (float) $request->biaya_dasar;
            $biayaDriver = (float) ($request->biaya_driver ?? 0);
            $ppnPersen = (float) ($request->ppn ?? 0);
            $pphPersen = (float) ($request->pph ?? 0);
            
            // Calculate total
            $subtotal = $biayaDasar + $biayaDriver;
            $ppnNominal = round($subtotal * ($ppnPersen / 100));
            $afterPpn = $subtotal + $ppnNominal;
            $pphNominal = round($afterPpn * ($pphPersen / 100));
            $totalBiaya = $afterPpn - $pphNominal;
            
            // Update rental
            $rental->update([
                'biaya_dasar' => $biayaDasar,
                'biaya_driver' => $biayaDriver,
                'ppn' => $ppnPersen,
                'pph' => $pphPersen,
                'total_biaya' => $totalBiaya,
                
                // Field rekening PPN
                'nama_bank_ppn' => $request->nama_bank_ppn,
                'no_rekening_ppn' => $request->no_rekening_ppn,
                'nama_pemilik_ppn' => $request->nama_pemilik_ppn,
            ]);
            
            DB::commit();
            
            return redirect()->back()->with('success', 'Ringkasan biaya berhasil diupdate!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('updateRingkasanBiaya error', [
                'rental_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Gagal update ringkasan biaya: ' . $e->getMessage());
        }
    }

    /**
     * Bayar Sopir - Create cashflow entry for driver payment
     * POST /admin/rental/{id}/bayar-sopir
     */
    public function bayarSopir(Request $request, $id)
    {
        $rental = Rental::with(['kendaraan', 'sopir'])->findOrFail($id);

        // Validasi: hanya untuk rental harian dengan sopir
        if ($rental->tipe_rental !== 'harian') {
            return back()->with('error', 'Pembayaran sopir hanya tersedia untuk rental harian');
        }

        if ($rental->status_kunci !== 'dengan_sopir') {
            return back()->with('error', 'Rental ini tidak menggunakan sopir');
        }

        $request->validate([
            'tf_sopir'            => 'required|numeric|min:0',
            'bukti_tf_sopir'      => 'required|array|min:1',
            'bukti_tf_sopir.*'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'tf_sopir.required'           => 'Nominal pembayaran sopir wajib diisi',
            'tf_sopir.numeric'            => 'Nominal harus berupa angka',
            'tf_sopir.min'                => 'Nominal minimal 0',
            'bukti_tf_sopir.required'     => 'Minimal 1 bukti transfer sopir wajib diupload',
            'bukti_tf_sopir.array'        => 'Bukti transfer harus dalam format array',
            'bukti_tf_sopir.min'          => 'Minimal upload 1 file bukti transfer',
            'bukti_tf_sopir.*.required'   => 'Setiap bukti transfer wajib diisi',
            'bukti_tf_sopir.*.file'       => 'Bukti transfer harus berupa file',
            'bukti_tf_sopir.*.mimes'      => 'Format file harus: jpg, jpeg, png, pdf',
            'bukti_tf_sopir.*.max'        => 'Ukuran file maksimal 5MB per file',
        ]);

        DB::beginTransaction();
        try {
            // Upload multiple bukti transfer ke storage/app/public/bukti_pembayaran
            $buktPaths = [];
            if ($request->hasFile('bukti_tf_sopir')) {
                foreach ($request->file('bukti_tf_sopir') as $file) {
                    $filename = time() . '_tf_sopir_' . uniqid() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('bukti_pembayaran', $filename, 'public');
                    $buktPaths[] = $filename; // Store only filename, not full path
                }
            }

            // Update rental - set status_sopir jadi 'lunas' otomatis
            $rental->tf_sopir = $request->tf_sopir;
            $rental->bukti_tf_sopir = implode(',', $buktPaths); // Store as comma-separated string
            $rental->status_sopir = 'lunas'; // ✅ AUTO SET ke LUNAS saat simpan (di rentals)
            $rental->save();

            // ✅ UPDATE status_bayar di tabel sopirs juga
            if ($rental->sopir_id) {
                $sopir = Sopir::find($rental->sopir_id);
                if ($sopir) {
                    $sopir->status_bayar = 'lunas'; // ✅ Kolom di tabel sopirs = status_bayar
                    $sopir->save();
                }
            }

            // ✅ Create cashflow entry ke tabel Keuangan
            $kodeJurnal = 'TFSPR-' . $rental->id . '-' . time();
            
            // Format keterangan: "Operasional Sopir dan Tarif Sopir - GrandMax (AD 1192 BV) - No rental 098030303 - Sopir Agung Wijaya"
            $merkKendaraan = $rental->kendaraan->merk ?? 'Unknown';
            $nopol = $rental->kendaraan->nopol ?? '-';
            $noRental = $rental->no_rental;
            $namaSopir = $rental->sopir->nama ?? 'Tidak Ada Sopir';
            
            $keterangan = sprintf(
                'Operasional Sopir dan Tarif Sopir - %s (%s) - No rental %s - Sopir %s',
                $merkKendaraan,
                $nopol,
                $noRental,
                $namaSopir
            );
            
            // Get last saldo
            $lastSaldo = (float) DB::table('keuangans')
                ->lockForUpdate()
                ->orderBy('id', 'desc')
                ->value('saldo') ?? 0;
            
            // Create cashflow entry (PENGELUARAN)
            Keuangan::create([
                'tanggal'     => now()->toDateString(),
                'reference'   => $kodeJurnal,
                'user_id'     => auth()->id(),
                'divisi'      => 'Keuangan',
                'kategori'    => 'Pengeluaran',
                'metode'      => 'Transfer',
                'keterangan'  => $keterangan,
                'pemasukan'   => 0,
                'pengeluaran' => $request->tf_sopir,
                'saldo'       => $lastSaldo - $request->tf_sopir,
                'sumber'      => 'auto',
                // 'lampiran' => $buktPath, // ✅ REMOVED: bukti sudah disimpan di rentals.bukti_tf_sopir
            ]);
            
            // ✅ REMOVED: Buku Besar entry - kolom kategori ENUM terbatas
            // Data pembayaran sopir sudah tercatat di:
            // 1. rentals (tf_sopir, bukti_tf_sopir, status_sopir)
            // 2. keuangans (cashflow pengeluaran dengan kategori 'Pengeluaran')

            DB::commit();
            
            return back()->with('success', 
                'Pembayaran sopir berhasil dicatat! ' .
                'Rp ' . number_format($request->tf_sopir, 0, ',', '.') .
                ' telah masuk ke cashflow pengeluaran. ' .
                count($buktPaths) . ' bukti transfer berhasil diupload.'
            );

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('❌ Bayar Sopir Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan pembayaran sopir: ' . $e->getMessage());
        }
    }
}
