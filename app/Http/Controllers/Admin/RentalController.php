<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\BiayaTambahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Keuangan;
use App\Models\Bukubesar;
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
        $query = Rental::with(['kendaraan', 'member', 'sopir']);

        if ($request->search) {
            $query->whereHas('member', function ($q) use ($request) {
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
                'member' => $first->member,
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
                $q->whereHas('member', function ($q2) use ($request) {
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
            'pelangganJson'    => Pelanggan::select('id', 'nama_pelanggan', 'kontak_pelanggan', 'email_pelanggan', 'jenis_pelanggan', 'alamat')->get(),
            'kendaraans'       => Kendaraan::all(),
            'sopirs'           => \App\Models\Sopir::where('status_aktif', 'aktif')->select('id', 'nama', 'no_telepon', 'alamat', 'nama_bank', 'no_rekening')->get(),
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
            'member_id'           => 'nullable|exists:member,id',
            'kontak_pelanggan'    => 'nullable|string|max:50',
            'email_pelanggan'     => 'nullable|email|max:255',
            'alamat_pelanggan'    => 'nullable|string',
            'jenis_pelanggan'     => 'required|in:perorangan,perusahaan',
            
            // Validation
            'kendaraan_id'        => 'required|array|min:1',
            'kendaraan_id.*'      => 'required|exists:kendaraan,id|distinct',
            'tanggal_mulai'       => 'required|array|min:1',
            'tanggal_mulai.*'     => 'required|date',
            'tanggal_selesai'     => 'required|array|min:1',
            'tanggal_selesai.*'   => 'required|date',
            'tipe_rental'         => 'required|array|min:1',
            'tipe_rental.*'       => 'required|in:tahun,bulan,hari',
            'durasi'              => 'required|array|min:1',
            'durasi.*'            => 'required|integer|min:1',
            
            // NEW: Biaya Dasar (editable manual dari form)
            'biaya_dasar'         => 'nullable|array',
            'biaya_dasar.*'       => 'nullable|integer|min:0',
            
            // NEW: PPN dan PPH (dalam persen)
            'ppn'                 => 'nullable|array',
            'ppn.*'               => 'nullable|numeric|min:0|max:100',
            'pph'                 => 'nullable|array',
            'pph.*'               => 'nullable|numeric|min:0|max:100',
            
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
            'kendaraan_id.required'      => 'Minimal 1 kendaraan harus dipilih',
            'kendaraan_id.*.required'    => 'Kendaraan wajib dipilih',
            'kendaraan_id.*.exists'      => 'Kendaraan tidak ditemukan',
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
            'ppn.*.numeric'              => 'PPN harus berupa angka',
            'ppn.*.max'                  => 'PPN maksimal 100%',
            'pph.*.numeric'              => 'PPH harus berupa angka',
            'pph.*.max'                  => 'PPH maksimal 100%',
        ]);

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
                // Update data pelanggan jika ada perubahan
                $member->update([
                    'kontak_pelanggan' => $request->kontak_pelanggan,
                    'email_pelanggan'  => $request->email_pelanggan,
                    'alamat'           => $request->alamat_pelanggan,
                    'jenis_pelanggan'  => $request->jenis_pelanggan,
                ]);
            } else {
                $member = Pelanggan::firstOrCreate(
                    ['nama_pelanggan' => $request->nama_pelanggan],
                    [
                        'kontak_pelanggan' => $request->kontak_pelanggan,
                        'email_pelanggan'  => $request->email_pelanggan,
                        'alamat'           => $request->alamat_pelanggan,
                        'jenis_pelanggan'  => $request->jenis_pelanggan,
                    ]
                );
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
            | 3. LOOP INSERT SEMUA KENDARAAN
            |------------------------------------------------------------------
            */
            $insertedCount = 0;
            $totalBiaya = 0;

            foreach ($request->kendaraan_id as $index => $kendaraanId) {
                $tanggalMulai = \Carbon\Carbon::parse($request->tanggal_mulai[$index]);
                $tanggalSelesai = \Carbon\Carbon::parse($request->tanggal_selesai[$index]);
                $tipeRental = $request->tipe_rental[$index];
                $durasi = (int) $request->durasi[$index];

                // Fetch kendaraan data first
                $kendaraan = Kendaraan::findOrFail($kendaraanId);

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

                // Hitung biaya dasar (untuk fallback jika biaya_dasar tidak diisi manual)
                $biayaDasarCalculated = match($tipeRental) {
                    'hari'  => $durasi * ($kendaraan->harga_sewa_per_hari ?? 0),
                    'bulan' => $durasi * ($kendaraan->harga_sewa_per_jam ?? 0), // harga_sewa_per_jam = harga bulanan
                    'tahun' => $durasi * 12 * ($kendaraan->harga_sewa_per_jam ?? 0),
                    default => 0,
                };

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
                
                // ✅ Total biaya = biaya_dasar + biaya_driver + biaya_sopir
                $totalBiayaSebelumPajak = $biayaDasar + $biayaDriver + $biayaSopir;
                
                // ✅ NEW: Hitung PPN dan PPH
                $ppnPct = isset($request->ppn[$index]) ? (float) $request->ppn[$index] : 0;
                $pphPct = isset($request->pph[$index]) ? (float) $request->pph[$index] : 0;
                
                // Hitung nominal PPN (ditambahkan)
                $ppnNominal = round($totalBiayaSebelumPajak * $ppnPct / 100);
                $afterPpn = $totalBiayaSebelumPajak + $ppnNominal;
                
                // Hitung nominal PPH (dikurangkan dari total setelah PPN)
                $pphNominal = round($afterPpn * $pphPct / 100);
                $totalBiayaItem = $afterPpn - $pphNominal;


                // Upload lampiran (multiple files, flat array)
                // Format: lampiran_kendaraan[] = array of all files for all kendaraan
                // Kita upload semua file yang ada, simpan di rental record sebagai JSON array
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

                // Simpan rental
                $rental = Rental::create([
                    'no_rental'            => $noRental,
                    'user_id'              => auth()->id() ?? 1,
                    'kendaraan_id'         => $kendaraanId,
                    'member_id'            => $member->id,
                    'tanggal_mulai'        => $tanggalMulai,
                    'tanggal_selesai'      => $tanggalSelesai,
                    
                    // Simpan durasi sesuai tipe
                    'durasi_hari'          => $tipeRental === 'hari' ? $durasi : null,
                    'durasi_bulan'         => $tipeRental === 'bulan' ? $durasi : null,
                    'durasi_tahun'         => $tipeRental === 'tahun' ? $durasi : null,
                    
                    // NEW: Status Kunci & Sopir
                    'status_kunci'         => $statusKunci,
                    'sopir_id'             => $sopirId,
                    'status_sopir'         => $statusKunci === 'dengan_sopir' ? 'belum' : 'lunas', // Lunas jika lepas kunci (tidak perlu bayar sopir)
                    'status_pembookingan'  => $statusPembookingan, // Include/Exclude (hanya untuk dengan sopir harian)
                    'biaya_bensin'         => $statusKunci === 'dengan_sopir' ? ($request->biaya_bensin[$index] ?? 0) : 0,
                    'biaya_toll'           => $statusKunci === 'dengan_sopir' ? ($request->biaya_toll[$index] ?? 0) : 0,
                    'biaya_parkir'         => $statusKunci === 'dengan_sopir' ? ($request->biaya_parkir[$index] ?? 0) : 0,
                    'uang_makan'           => $statusKunci === 'dengan_sopir' ? ($request->uang_makan[$index] ?? 0) : 0,
                    'lampiran'             => !empty($lampiranPaths) ? $lampiranPaths : null,
                    
                    // Driver (optional) - DEPRECATED
                    'nama_driver'          => $request->nama_driver[$index] ?? null,
                    'kontak_driver'        => $request->kontak_driver[$index] ?? null,
                    'biaya_driver'         => $request->biaya_driver[$index] ?? 0,
                    
                    // Tujuan (untuk harian)
                    'tujuan_perjalanan'    => $request->tujuan_perjalanan[$index] ?? null,
                    'alamat_pengantaran'   => $request->alamat_pengantaran[$index] ?? null,
                    'alamat_penjemputan'   => $request->alamat_penjemputan[$index] ?? null,
                    
                    'biaya_dasar'          => $biayaDasar,
                    'biaya_tambahan_total' => 0,
                    'total_biaya'          => $totalBiayaItem,
                    
                    // NEW: PPN dan PPH
                    'ppn'                  => $ppnPct,
                    'pph'                  => $pphPct,
                    
                    'status'               => 'booking', // Status awal booking
                    'status_pembayaran'    => 'belum_bayar',
                    
                    // Field pembayaran & dokumen NULL (diisi nanti di detail)
                    'metode_pembayaran'    => null,
                    'jenis_pembayaran'     => null,
                    'bukti_lunas'          => null,
                    'bukti_dp'             => null,
                    'invoice'              => null,
                    'kelayakan'            => null,
                ]);

                $insertedCount++;
                $totalBiaya += $totalBiayaItem;
                
                // Update status_aktif sopir jika dengan sopir (sopir sedang bekerja)
                if ($sopirId && $statusKunci === 'dengan_sopir') {
                    $sopir = \App\Models\Sopir::find($sopirId);
                    if ($sopir) {
                        $sopir->status_aktif = 'aktif';
                        $sopir->save();
                    }
                }
            }

            DB::commit();

            $message = "Berhasil membuat booking dengan No. Rental: <strong>{$noRental}</strong><br>";
            $message .= "Total {$insertedCount} kendaraan dibooking<br>";
            $message .= "Total Biaya: Rp " . number_format($totalBiaya, 0, ',', '.');

            return redirect()->route('rental.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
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
            'tujuan_perjalanan'   => 'nullable|in:dalam_kota,luar_kota',
            'alamat_pengantaran'  => 'nullable|string|max:500',
            'alamat_penjemputan'  => 'nullable|string|max:500',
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
            'tujuan_perjalanan.in'  => 'Tujuan perjalanan harus Dalam Kota atau Luar Kota',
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
            
            // Hitung total biaya sopir untuk LAPORAN (SEMUA 7 KOMPONEN)
            $totalBiayaSopirLaporan = ($request->tarif_sopir ?? 0) + ($request->harga_zona ?? 0) + ($request->akomodasi ?? 0) + ($request->biaya_bensin ?? 0) + ($request->biaya_toll ?? 0) + ($request->biaya_parkir ?? 0) + ($request->uang_makan ?? 0);
            
            // Hitung yang MASUK ke total biaya rental
            if ($rental->status_pembookingan === 'include') {
                // INCLUDE: Semua biaya sopir masuk ke total
                $biayaSopirMasukTotal = $totalBiayaSopirLaporan;
            } else {
                // EXCLUDE (atau null/default)
                // Jika biaya_sopir_aktif = false (nonaktif), hanya zona dan akomodasi yang masuk
                // Jika biaya_sopir_aktif = true (aktif), hanya zona dan akomodasi yang masuk
                $biayaSopirMasukTotal = ($request->harga_zona ?? 0) + ($request->akomodasi ?? 0); // Zona + Akomodasi
            }
            
            // Update field-field biaya sopir
            $rental->zona               = $request->zona;
            $rental->harga_zona         = $request->harga_zona ?? 0;
            $rental->akomodasi          = $request->akomodasi;
            $rental->harga_akomodasi    = $request->harga_akomodasi ?? 0;
            $rental->tarif_sopir        = $request->tarif_sopir ?? 0;
            $rental->tujuan_perjalanan  = $request->tujuan_perjalanan;
            $rental->alamat_pengantaran = $request->alamat_pengantaran;
            $rental->alamat_penjemputan = $request->alamat_penjemputan;
            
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
            
            // UPDATE TOTAL BIAYA RENTAL
            $rental->total_biaya        = $rental->biaya_dasar + $biayaSopirMasukTotal;
            
            $rental->lampiran_sopir     = !empty($existingLampiran) ? $existingLampiran : null;
            $rental->status_sopir       = 'lunas'; // Update status sopir jadi lunas

            $rental->save();

            DB::commit();
            
            // Success message dengan breakdown
            $message = 'Data biaya sopir berhasil disimpan. ';
            if ($rental->status_pembookingan === 'exclude') {
                $message .= 'Total Laporan: Rp ' . number_format($totalBiayaSopirLaporan, 0, ',', '.') . ' | ';
                $message .= 'Yang Masuk Total: Rp ' . number_format($biayaSopirMasukTotal, 0, ',', '.') . ' (Zona saja)';
            } else {
                $message .= 'Total biaya sopir: Rp ' . number_format($totalBiayaSopirLaporan, 0, ',', '.');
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
    | DETAIL
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $rental = Rental::with(['kendaraan', 'member', 'biayaTambahans', 'user'])
            ->findOrFail($id);

        // Load booking data untuk hierarchical payment logic
        $booking = null;
        if ($rental->no_rental) {
            $booking = \App\Models\Booking::where('no_rental', $rental->no_rental)->first();
        }

        return view('admin.rental.show', compact('rental', 'booking'));
    }

    /**
     * Laporan Booking - Index for specific rental
     */
    public function laporanBooking($rentalId)
    {
        $rental = Rental::with(['member', 'kendaraan'])->findOrFail($rentalId);
        
        // Get laporan bookings for this rental only
        $laporanBookings = \App\Models\LaporanBooking::where('rental_id', $rentalId)
            ->latest()
            ->paginate(20);
        
        // Prepare data for JavaScript (convert to simple array to avoid Blade arrow function issue)
        // Use items() to get collection from paginator
        $laporanData = [];
        foreach ($laporanBookings->items() as $laporan) {
            $laporanData[$laporan->id] = [
                'id' => $laporan->id,
                'rental_id' => $laporan->rental_id,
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

        return view('admin.laporan_booking.index', compact('laporanBookings', 'rental', 'laporanData'));
    }

    /**
     * Laporan Booking - Create for specific rental
     */
    public function laporanBookingCreate($rentalId)
    {
        $rental = Rental::with(['member', 'kendaraan'])->findOrFail($rentalId);
        return view('admin.laporan_booking.create', compact('rental'));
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
        $rental = Rental::findOrFail($id);
        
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
        
        return response()->json([
            'success' => true,
            'current_status' => $rental->status,
            'actions' => $currentActions,
            'rental' => [
                'id' => $rental->id,
                'no_rental' => $rental->no_rental,
                'member' => $rental->member->nama ?? '-',
                'kendaraan' => ($rental->kendaraan->merk ?? '') . ' ' . ($rental->kendaraan->nopol ?? ''),
            ],
        ]);
    }
    
    /**
     * Validate rental data completeness before status change
     */
    public function validateCompletion($id)
    {
        $rental = Rental::with(['kendaraan', 'member'])->findOrFail($id);
        $errors = [];
        $targetStatus = request('target_status');
        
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
        
        return response()->json([
            'success' => count($errors) === 0,
            'valid' => count($errors) === 0,
            'errors' => $errors,
            'missing_count' => count($errors),
            'rental_id' => $rental->id,
            'detail_url' => route('rental.show', $rental->id),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $result = DB::transaction(function () use ($request, $id) {
                $rental = Rental::findOrFail($id);
                
                // ✅ VALIDASI KELENGKAPAN DOKUMEN SEBELUM SELESAI
                if ($request->status === 'selesai') {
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

                    // Cek invoice & kelayakan
                    if (!$rental->invoice) {
                        $errors[] = 'Invoice belum diupload';
                    }
                    if (!$rental->kelayakan) {
                        $errors[] = 'Surat kelayakan belum diupload';
                    }

                    if (count($errors) > 0) {
                        throw new \Exception('Rental belum bisa diselesaikan. Kelengkapan dokumen: ' . implode(', ', $errors) . '. Silakan lengkapi di halaman detail.');
                    }
                }
                
                $oldStatus = $rental->status;
                $rental->status = $request->status;
                $rental->save();

                // ✅ LOGIC: Jika rental selesai/batal dan pakai sopir, set sopir jadi FREE (tidak aktif)
                if (in_array($request->status, ['selesai', 'batal']) && $rental->sopir_id && $rental->status_kunci === 'dengan_sopir') {
                    $sopir = \App\Models\Sopir::find($rental->sopir_id);
                    if ($sopir) {
                        $sopir->status_aktif = 'tidak aktif'; // Sopir jadi available lagi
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

            // Always return JSON for AJAX requests
            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah menjadi ' . strtoupper($request->status),
                'status'  => $request->status,
            ]);

        } catch (\Exception $e) {
            // Always return JSON for AJAX requests
            return response()->json([
                'success' => false, 
                'message' => $e->getMessage()
            ], 422);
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
        $rental->total_biaya          = $rental->biaya_dasar + $rental->biaya_tambahan_total;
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
        $query = Rental::with(['kendaraan', 'member']);

        if ($request->search) {
            $query->whereHas('member', function ($q) use ($request) {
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
        $rental = Rental::with(['member', 'kendaraan'])->findOrFail($id);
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
    | Task 8: INVOICE PDF — style sama persis dengan admin.invoice.print
    |--------------------------------------------------------------------------
    */
    public function invoicePdf($id)
    {
        // DEBUG: Force output to see if this method is called
        error_log("=== invoicePdf called for ID: " . $id . " ===");
        
        $rental = Rental::with(['member', 'kendaraan'])->findOrFail($id);
        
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
        if ($rental->member) {
            $invoice = \App\Models\Invoice::with([
                'periodes.remaks', 'kendaraan', 'kendaraans',
                'penawaran', 'kontrak', 'penawarans', 'kontraks',
            ])
            ->where('customer_name', $rental->member->nama_pelanggan)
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
}

