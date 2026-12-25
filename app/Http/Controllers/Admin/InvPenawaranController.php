<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\InvPenawaran;
use App\Models\InvPenawaranItem;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Setting;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class InvPenawaranController
{
    public function index(Request $request)
{
    // Update otomatis menjadi expired
    InvPenawaran::whereNotIn('status', ['approved', 'rejected', 'expired'])
        ->get()
        ->each(function ($penawaran) {

            $satuan = $penawaran->periode_satuan ?? 'bulan';
            $base   = Carbon::parse($penawaran->tanggal_penawaran)->startOfDay();

            $expiredDate = $satuan === 'hari'
                ? $base->addDays($penawaran->periode)
                : $base->addMonths($penawaran->periode);

            if (now()->startOfDay()->gt($expiredDate)) {
                $penawaran->update([
                    'status' => 'expired'
                ]);
            }
        });

    $query = InvPenawaran::with('items.kendaraan')->latest();

    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('no_penawaran', 'like', '%' . $request->search . '%')
                ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                ->orWhere('kepada', 'like', '%' . $request->search . '%');
        });
    }

    $penawarans = $query->paginate(10)->withQueryString();

    // Ambil kendaraan yang tersedia/disewa + kendaraan yang ada di rental booking
    $rentalKendaraanIds = \App\Models\Rental::where('status', 'booking')
        ->pluck('kendaraan_id')
        ->unique()
        ->toArray();
    
    $kendaraans = Kendaraan::where(function($q) use ($rentalKendaraanIds) {
            $q->whereIn('status_kendaraan', ['tersedia', 'disewa'])
              ->orWhereIn('id', $rentalKendaraanIds);
        })
        ->orderBy('nopol')
        ->get();

    $kendaraanJson = $kendaraans->map(fn($k) => [
        'id'    => $k->id,
        'nama'  => $k->merk . ' - ' . $k->nopol,
        'merk'  => $k->merk,
        'tahun' => $k->tahun_pembuatan ?? '',
        'harga' => (int) ($k->harga_sewa_per_hari ?? 0),
        'harga_bulan' => (int) ($k->harga_sewa_per_bulan ?? 0),
        'karoseri' => $k->karoseri ?? '',
    ])->values()->toArray();

    // Setting reminder
    $setting = Setting::first();
        // Base64 logo untuk DomPDF
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        $logoSrc  = '';
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

    $reminder = match ($setting->satuan_reminder) {
        'hari'   => $setting->batas_reminder,
        'minggu' => $setting->batas_reminder * 7,
        'bulan'  => $setting->batas_reminder * 30,
        'tahun'  => $setting->batas_reminder * 365,
        default  => $setting->batas_reminder,
    };

    // Hitung reminder tiap penawaran
    foreach ($penawarans as $p) {

        $satuan = $p->periode_satuan ?? 'bulan';
        $base   = Carbon::parse($p->tanggal_penawaran)->startOfDay();

        $p->tanggalBerakhir = $satuan === 'hari'
            ? $base->copy()->addDays($p->periode)
            : $base->copy()->addMonths($p->periode);

        $p->sisaHari = (int) now()->startOfDay()
            ->diffInDays($p->tanggalBerakhir, false);

        // Hitung sisa jam dari waktu sekarang ke tanggal berakhir (tepat, tanpa endOfDay)
        $p->sisaJam = (int) now()->diffInHours($p->tanggalBerakhir, false);

        // Tidak dihitung jika sudah selesai
        if (in_array($p->status, ['approved', 'rejected', 'expired'])) {

            $p->isExpired = false;
            $p->isSoon = false;

        } else {

            $p->isExpired = $p->sisaHari < 0;
            $p->isSoon = !$p->isExpired && $p->sisaHari <= $reminder;

        }
    }

    // Stats dari seluruh database (tidak terpengaruh pagination)
    $stats = [
        'total'    => InvPenawaran::count(),
        'approved' => InvPenawaran::whereIn('status', ['approved', 'active'])->count(),
        'pending'  => InvPenawaran::where('status', 'pending')->count(),
        'expired'  => InvPenawaran::whereIn('status', ['expired', 'rejected'])->count(),
    ];

    return view('admin.penawaran.index', compact(
        'penawarans',
        'kendaraans',
        'kendaraanJson',
        'reminder',
        'stats'
    ));
}

    /**
     * AJAX endpoint: cari member berdasarkan nama (autosuggest)
     */
    public function customerSearch(Request $request)
    {
        $q = $request->input('q', '');

        $results = Pelanggan::when($q, fn($query) =>
                $query->where('nama_pelanggan', 'like', '%' . $q . '%')
            )
            ->orderBy('nama_pelanggan')
            ->limit(20)
            ->get(['id', 'nama_pelanggan', 'alamat', 'no_ktp', 'jenis_pelanggan', 'email_pelanggan', 'kontak_pelanggan']);

        return response()->json($results);
    }

    public function store(Request $request)
    {
        $noPenawaran = $this->generateNoPenawaran();

        $request->validate([
            'tanggal_penawaran' => 'required|date',
            'kepada'            => 'required|string|max:255',
            'perihal'           => 'required|string|max:500',
            'periode'           => 'required|integer|min:1',
            'periode_satuan'    => 'required|in:bulan,hari',
            'staff'             => 'required|string',
            'name_staff'        => 'required|string|max:255',
            'kendaraan_id'      => 'required|array|min:1',
            'kendaraan_id.*'    => 'required|exists:kendaraan,id|distinct',
            'rental_id'         => 'required|array|min:1', // ✅ WAJIB ADA
            'rental_id.*'       => 'nullable|string', // ✅ Bisa array JSON string untuk grouped
            'rental_ids'        => 'nullable|array', // ✅ NEW: Array of arrays untuk grouped items
            'rental_ids.*'      => 'nullable|array',
            'qty'               => 'required|array|min:1',
            'qty.*'             => 'required|numeric|min:1',
            'price'             => 'required|array|min:1',
            'price.*'           => 'required|numeric|min:0',
        ], [
            'kepada.required'         => 'Field Kepada wajib diisi.',
            'perihal.required'        => 'Field Perihal wajib diisi.',
            'periode.required'        => 'Masa penawaran wajib diisi.',
            'staff.required'          => 'Jabatan Staff wajib dipilih.',
            'name_staff.required'     => 'Nama Staff wajib diisi.',
            'kendaraan_id.required'   => 'Minimal satu kendaraan harus dipilih.',
            'kendaraan_id.*.distinct' => 'Terdapat kendaraan yang sama. Setiap kendaraan hanya boleh dipilih sekali.',
            'rental_id.required'      => 'Penawaran harus dibuat dari Rental Booking. Pilih No Rental terlebih dahulu!',
            'rental_id.*.required'    => 'Setiap item harus terhubung dengan Rental Booking.',
        ]);

        $total = 0;
        $grandTotal = 0;
        foreach ($request->price as $i => $price) {
            $qty = $request->qty[$i];
            $durasi = $request->durasi[$i] ?? 1; // default 1 jika tidak ada durasi
            
            $total += ($qty * $price);
            $grandTotal += ($qty * $price * $durasi);
        }

        DB::transaction(function () use ($request, $total, $grandTotal, $noPenawaran) {

            // Customer akan dilengkapi saat approve kontrak
            if ($request->customer_name) {
                Pelanggan::firstOrCreate(
                    ['nama_pelanggan' => $request->customer_name],
                    [
                        'kontak_pelanggan' => null,
                        'email_pelanggan'  => null,
                        'alamat'           => null,
                        'no_ktp'           => null,
                        'jenis_pelanggan'  => 'perorangan',
                    ]
                );
            }

            // ✅ AUTO-POPULATE no_rental dari rental_id pertama
            $noRental = null;
            if ($request->filled('rental_id') && count($request->rental_id) > 0) {
                $firstRental = \App\Models\Rental::find($request->rental_id[0]);
                $noRental = $firstRental->no_rental ?? null;
            }

            $penawaran = InvPenawaran::create([
                'no_rental'         => $noRental, // ✅ ADDED: Link to rental/booking
                'no_penawaran'      => $noPenawaran,
                'tanggal_penawaran' => $request->tanggal_penawaran,
                'kepada'            => $request->kepada,
                'up'                => $request->up,
                'perihal'           => $request->perihal,
                'customer_name'     => $request->customer_name ?? null,
                'contact_person'    => null,
                'email_person'      => null,
                'alamat'            => null,
                'no_ktp'            => null,
                'jenis_pelanggan'   => null,
                'pengirim'          => null,
                'periode'           => $request->periode,
                'periode_satuan'    => $request->periode_satuan ?? 'bulan',
                'staff'             => $request->staff,
                'name_staff'        => $request->name_staff,
                'direktur'          => null,
                'name_direktur'     => null,
                'total'             => $total,
                'grand_total'       => $grandTotal, // ✅ price × qty × durasi
                'ketentuan'         => $this->parseKetentuan($request),
            ]);

            foreach ($request->kendaraan_id as $i => $kendaraan) {
                // ✅ NEW: Handle grouped rental_ids (bisa single atau array)
                $rentalIdsForItem = [];
                
                // Cek apakah ada rental_ids (array of arrays dari frontend)
                if (isset($request->rental_ids) && isset($request->rental_ids[$i])) {
                    $rentalIdsForItem = is_array($request->rental_ids[$i]) 
                        ? $request->rental_ids[$i] 
                        : json_decode($request->rental_ids[$i], true) ?? [];
                } 
                // Fallback ke rental_id biasa (single)
                elseif (isset($request->rental_id[$i])) {
                    $singleId = $request->rental_id[$i];
                    // Jika rental_id adalah JSON array string
                    if (is_string($singleId) && str_starts_with($singleId, '[')) {
                        $rentalIdsForItem = json_decode($singleId, true) ?? [$singleId];
                    } else {
                        $rentalIdsForItem = [$singleId];
                    }
                }
                
                // Ambil rental_id pertama sebagai primary
                $primaryRentalId = count($rentalIdsForItem) > 0 ? $rentalIdsForItem[0] : null;
                
                // Create penawaran item dengan rental_id pertama
                InvPenawaranItem::create([
                    'penawaran_id'  => $penawaran->id,
                    'rental_id'     => $primaryRentalId,
                    'kendaraan_id'  => $kendaraan,
                    'qty'           => $request->qty[$i],
                    'tahun_unit'    => $request->tahun_unit[$i] ?? null,
                    'price'         => $request->price[$i],
                    'durasi'        => $request->durasi[$i] ?? null,
                    'satuan_durasi' => $request->satuan_durasi[$i] ?? null,
                ]);
                
                // ✅ NEW: Update biaya_perkendaraan di SEMUA rental yang di-group
                if (count($rentalIdsForItem) > 0) {
                    foreach ($rentalIdsForItem as $rentalId) {
                        $rental = \App\Models\Rental::find($rentalId);
                        if (!$rental) continue;
                        
                        // Update biaya_perkendaraan
                        $rental->biaya_perkendaraan = $request->price[$i];
                        
                        // ✅ Recalculate biaya_dasar berdasarkan biaya_perkendaraan baru × durasi
                        $durasi = 0;
                        if ($rental->durasi_hari) {
                            $durasi = $rental->durasi_hari;
                        } elseif ($rental->durasi_bulan) {
                            $durasi = $rental->durasi_bulan;
                        } elseif ($rental->durasi_tahun) {
                            $durasi = $rental->durasi_tahun;
                        }
                        
                        $newBiayaDasar = $request->price[$i] * $durasi;
                        $rental->biaya_dasar = $newBiayaDasar;
                        
                        // ✅ Recalculate subtotal (biaya_dasar + biaya_driver + biaya_sopir)
                        $biayaDriver = $rental->biaya_driver ?? 0;
                        $biayaSopir = ($rental->biaya_bensin ?? 0) + ($rental->biaya_toll ?? 0) 
                                    + ($rental->biaya_parkir ?? 0) + ($rental->uang_makan ?? 0);
                        
                        // Jika status_pembookingan = exclude, hanya zona yang masuk subtotal
                        if ($rental->status_pembookingan === 'exclude') {
                            $biayaSopir = $rental->harga_zona ?? 0; // HANYA ZONA
                        }
                        
                        $newSubtotal = $newBiayaDasar + $biayaDriver + $biayaSopir;
                        $rental->subtotal = $newSubtotal;
                        
                        // ✅ Recalculate total_biaya (subtotal + PPN - PPH)
                        $ppnPersen = $rental->ppn ?? 0;
                        $pphPersen = $rental->pph ?? 0;
                        
                        $ppnNominal = round($newSubtotal * $ppnPersen / 100);
                        $afterPpn = $newSubtotal + $ppnNominal;
                        $pphNominal = round($afterPpn * $pphPersen / 100);
                        $newTotalBiaya = $afterPpn - $pphNominal;
                        
                        $rental->total_biaya = $newTotalBiaya;
                        $rental->save();
                        
                        // ✅ Update booking juga (if exists) - gunakan no_rental karena rental_id sudah dihapus
                        $booking = \App\Models\Booking::where('no_rental', $rental->no_rental)->first();
                        if ($booking) {
                            $booking->biaya_kendaraan = $newBiayaDasar;
                            $booking->ppn_nominal = $ppnNominal;
                            $booking->pph_nominal = $pphNominal;
                            $booking->subtotal = $newSubtotal;
                            $booking->total_biaya = $newTotalBiaya;
                            $booking->sisa_tagihan = $newTotalBiaya - ($booking->total_pembayaran ?? 0);
                            $booking->save();
                        }
                    }
                }
            }
        });

        // Set status pending dan generate draft PDF setelah transaksi commit
        $created = InvPenawaran::with('items.kendaraan')
            ->where('no_penawaran', $noPenawaran)->firstOrFail();
        $created->update(['status' => 'pending']);

        // Upload gambar tanda tangan jika ada
        if ($request->hasFile('ttd_image')) {
            $dir = public_path('uploads/ttd');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file     = $request->file('ttd_image');
            $filename = 'ttd_' . $created->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $created->update(['ttd_image' => 'uploads/ttd/' . $filename]);
        }
        try {
            $pdfPath = $this->generatePenawaranPdf($created);
            $created->update(['file_penawaran' => $pdfPath]);
        } catch (\Exception $e) {
            \Log::warning('PDF generation failed: ' . $e->getMessage());
        }

        // Clear chart cache
        \Cache::forget('chart_penawaran');

        return back()->with('success', 'Penawaran berhasil ditambahkan. Draft PDF sudah digenerate.');
    }

    public function edit($id)
    {
        $penawaran = InvPenawaran::with('items.kendaraan')->findOrFail($id);

        return response()->json([
            'id' => $penawaran->id,
            'no_penawaran' => $penawaran->no_penawaran,
            'tanggal_penawaran' => optional($penawaran->tanggal_penawaran)->format('Y-m-d'),
            'kepada' => $penawaran->kepada,
            'up' => $penawaran->up,
            'perihal' => $penawaran->perihal,
            'customer_name' => $penawaran->customer_name,
            'contact_person' => $penawaran->contact_person,
            'email_person' => $penawaran->email_person,
            'alamat' => $penawaran->alamat,
            'no_ktp' => $penawaran->no_ktp,
            'jenis_pelanggan' => $penawaran->jenis_pelanggan,
            'pengirim' => $penawaran->pengirim,
            'staff' => $penawaran->staff,
            'name_staff' => $penawaran->name_staff,
            'ttd_image' => $penawaran->ttd_image,
            'direktur' => $penawaran->direktur,
            'name_direktur' => $penawaran->name_direktur,
            'periode' => $penawaran->periode,
            'periode_satuan' => $penawaran->periode_satuan ?? 'bulan',
            'items' => $penawaran->items,
            'ketentuan' => $penawaran->ketentuan ?? [],
            'status' => $penawaran->status,
            'file_penawaran' => $penawaran->file_penawaran,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_penawaran' => 'required|date',
            'kepada'            => 'required|string|max:255',
            'perihal'           => 'required|string|max:500',
            'periode'           => 'required|integer|min:1',
            'periode_satuan'    => 'required|in:bulan,hari',
            'staff'             => 'required|string',
            'name_staff'        => 'required|string|max:255',
            'kendaraan_id'      => 'required|array|min:1',
            'kendaraan_id.*'    => 'required|exists:kendaraan,id|distinct',
            'rental_id'         => 'nullable|array',
            'rental_id.*'       => 'nullable|exists:rentals,id',
            'qty'               => 'required|array|min:1',
            'qty.*'             => 'required|numeric|min:1',
            'price'             => 'required|array|min:1',
            'price.*'           => 'required|numeric|min:0',
        ], [
            'kepada.required'         => 'Field Kepada wajib diisi.',
            'perihal.required'        => 'Field Perihal wajib diisi.',
            'periode.required'        => 'Masa penawaran wajib diisi.',
            'staff.required'          => 'Jabatan Staff wajib dipilih.',
            'name_staff.required'     => 'Nama Staff wajib diisi.',
            'kendaraan_id.required'   => 'Minimal satu kendaraan harus dipilih.',
            'kendaraan_id.*.distinct' => 'Terdapat kendaraan yang sama. Setiap kendaraan hanya boleh dipilih sekali.',
        ]);

        $total = 0;
        $grandTotal = 0;
        foreach ($request->price as $i => $price) {
            $qty = $request->qty[$i];
            $durasi = $request->durasi[$i] ?? 1; // default 1 jika tidak ada durasi
            
            $total += ($qty * $price);
            $grandTotal += ($qty * $price * $durasi);
        }

        DB::transaction(function () use ($request, $id, $total, $grandTotal) {

            $penawaran = InvPenawaran::findOrFail($id);

            // Simpan customer jika belum ada (detail kontak sekarang ada di kontrak)
            Pelanggan::firstOrCreate(
                ['nama_pelanggan' => $request->customer_name]
            );

            // Update data penawaran
            $penawaran->update([
                'no_penawaran'      => $request->no_penawaran,
                'tanggal_penawaran' => $request->tanggal_penawaran,
                'kepada'            => $request->kepada,
                'up'                => $request->up,
                'perihal'           => $request->perihal,
                'customer_name'     => $request->customer_name,
                'periode'           => $request->periode,
                'periode_satuan'    => $request->periode_satuan ?? 'bulan',
                'staff'             => $request->staff,
                'name_staff'        => $request->name_staff,
                'total'             => $total,
                'grand_total'       => $grandTotal, // ✅ price × qty × durasi
                'ketentuan'         => $this->parseKetentuan($request),
            ]);

            // ✅ FIX: Simpan mapping kendaraan → rental_id SEBELUM delete
            $oldRentalMapping = $penawaran->items()
                ->whereNotNull('rental_id')
                ->pluck('rental_id', 'kendaraan_id')
                ->toArray();
            
            // 🔍 DEBUG: Log mapping lama
            \Log::info('UPDATE: Old rental mapping', [
                'penawaran_id' => $id,
                'mapping' => $oldRentalMapping,
                'items_before_delete' => $penawaran->items()->get()->toArray()
            ]);

            // Hapus item lama
            $penawaran->items()->delete();

            // Simpan item baru dengan rental_id yang di-preserve
            $insertedItems = [];
            foreach ($request->kendaraan_id as $i => $kendaraan) {
                // ✅ Gunakan rental_id dari request ATAU dari mapping lama
                $rentalId = $request->rental_id[$i] ?? ($oldRentalMapping[$kendaraan] ?? null);
                
                $item = InvPenawaranItem::create([
                    'penawaran_id'  => $penawaran->id,
                    'rental_id'     => $rentalId, // ✅ Preserved rental_id
                    'kendaraan_id'  => $kendaraan,
                    'qty'           => $request->qty[$i],
                    'tahun_unit'    => $request->tahun_unit[$i] ?? null,
                    'price'         => $request->price[$i],
                    'durasi'        => $request->durasi[$i] ?? null,
                    'satuan_durasi' => $request->satuan_durasi[$i] ?? null,
                ]);
                
                $insertedItems[] = $item->toArray();
                
                // ✅ NEW: Update biaya_perkendaraan di rental jika ada perubahan harga
                if ($rentalId) {
                    $rental = \App\Models\Rental::find($rentalId);
                    if ($rental) {
                        // Update biaya_perkendaraan
                        $rental->biaya_perkendaraan = $request->price[$i];
                        
                        // ✅ Recalculate biaya_dasar berdasarkan biaya_perkendaraan baru × durasi
                        $durasi = 0;
                        if ($rental->durasi_hari) {
                            $durasi = $rental->durasi_hari;
                        } elseif ($rental->durasi_bulan) {
                            $durasi = $rental->durasi_bulan;
                        } elseif ($rental->durasi_tahun) {
                            $durasi = $rental->durasi_tahun;
                        }
                        
                        $newBiayaDasar = $request->price[$i] * $durasi;
                        $rental->biaya_dasar = $newBiayaDasar;
                        
                        // ✅ Recalculate subtotal (biaya_dasar + biaya_driver + biaya_sopir)
                        $biayaDriver = $rental->biaya_driver ?? 0;
                        $biayaSopir = ($rental->biaya_bensin ?? 0) + ($rental->biaya_toll ?? 0) 
                                    + ($rental->biaya_parkir ?? 0) + ($rental->uang_makan ?? 0);
                        
                        // Jika status_pembookingan = exclude, hanya zona yang masuk subtotal
                        if ($rental->status_pembookingan === 'exclude') {
                            $biayaSopir = $rental->harga_zona ?? 0; // HANYA ZONA
                        }
                        
                        $newSubtotal = $newBiayaDasar + $biayaDriver + $biayaSopir;
                        $rental->subtotal = $newSubtotal;
                        
                        // ✅ Recalculate total_biaya (subtotal + PPN - PPH)
                        $ppnPersen = $rental->ppn ?? 0;
                        $pphPersen = $rental->pph ?? 0;
                        
                        $ppnNominal = round($newSubtotal * $ppnPersen / 100);
                        $afterPpn = $newSubtotal + $ppnNominal;
                        $pphNominal = round($afterPpn * $pphPersen / 100);
                        $newTotalBiaya = $afterPpn - $pphNominal;
                        
                        $rental->total_biaya = $newTotalBiaya;
                        $rental->save();
                        
                        // ✅ Update booking juga (if exists) - gunakan no_rental karena rental_id sudah dihapus
                        $booking = \App\Models\Booking::where('no_rental', $rental->no_rental)->first();
                        if ($booking) {
                            $booking->biaya_kendaraan = $newBiayaDasar;
                            $booking->ppn_nominal = $ppnNominal;
                            $booking->pph_nominal = $pphNominal;
                            $booking->subtotal = $newSubtotal;
                            $booking->total_biaya = $newTotalBiaya;
                            $booking->sisa_tagihan = $newTotalBiaya - ($booking->total_pembayaran ?? 0);
                            $booking->save();
                        }
                    }
                }
            }
            
            // 🔍 DEBUG: Log items baru
            \Log::info('UPDATE: New items inserted', [
                'penawaran_id' => $id,
                'items' => $insertedItems,
                'request_rental_ids' => $request->rental_id ?? 'NOT SET'
            ]);

            // Ubah status hanya jika belum approved atau rejected
            if (!in_array($penawaran->status, ['approved', 'rejected'])) {
                $periode = (int) $request->input('periode');
                $satuan  = $request->input('periode_satuan', 'bulan');

                $base    = Carbon::parse($request->tanggal_penawaran);
                $expired = $satuan === 'hari'
                    ? $base->addDays($periode)
                    : $base->addMonths($periode);

                $penawaran->update([
                    'status' => now()->gt($expired) ? 'expired' : 'pending'
                ]);
            }
        });

        // Upload gambar tanda tangan jika ada (update)
        $updated = InvPenawaran::with('items.kendaraan')->findOrFail($id);
        if ($request->hasFile('ttd_image')) {
            $dir = public_path('uploads/ttd');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file     = $request->file('ttd_image');
            $filename = 'ttd_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            // Hapus file lama jika ada
            $oldPath = $updated->ttd_image ? public_path($updated->ttd_image) : null;
            if ($oldPath && file_exists($oldPath)) @unlink($oldPath);
            $updated->update(['ttd_image' => 'uploads/ttd/' . $filename]);
            $updated->refresh();
        }

        // Regenerate draft PDF setelah update
        try {
            $pdfPath = $this->generatePenawaranPdf($updated);
            $updated->update(['file_penawaran' => $pdfPath]);
        } catch (\Exception $e) {
            \Log::warning('PDF regeneration failed: ' . $e->getMessage());
        }

        // Clear chart cache
        \Cache::forget('chart_penawaran');

        return back()->with('success', 'Data berhasil diperbarui. Draft PDF sudah diperbarui.');
    }

    public function destroy($id)
    {
        $penawaran = InvPenawaran::findOrFail($id);
        $penawaran->delete();

        // Clear chart cache
        \Cache::forget('chart_penawaran');

        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function printView($id)
    {
        $penawaran = InvPenawaran::with('items.kendaraan')->findOrFail($id);
        $setting   = \App\Models\Setting::first();

        $logoSrc  = '';
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        return view('admin.penawaran.print', compact('penawaran', 'setting', 'logoSrc'));
    }

    public function downloadDraft($id)
    {
        $penawaran = InvPenawaran::with('items.kendaraan')->findOrFail($id);

        // Regenerate on demand if file missing
        if (!$penawaran->file_penawaran || !file_exists(public_path($penawaran->file_penawaran))) {
            try {
                $path = $this->generatePenawaranPdf($penawaran);
                $penawaran->update(['file_penawaran' => $path]);
                $penawaran->refresh();
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal generate PDF: ' . $e->getMessage());
            }
        }

        return response()->file(public_path($penawaran->file_penawaran));
    }

    private function generatePenawaranPdf(InvPenawaran $penawaran): string
    {
        $penawaran->loadMissing('items.kendaraan');
        $setting  = Setting::first();
        $logoSrc  = '';
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        $dir = public_path('uploads/penawaran');
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $filename = 'draft_' . $penawaran->no_penawaran . '.pdf';
        $path     = $dir . '/' . $filename;

        Pdf::loadView('admin.penawaran.penawaran_letter', compact('penawaran', 'setting', 'logoSrc'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi'                  => 96,
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled'         => true,
                'isRemoteEnabled'      => true,
                'defaultFont'          => 'Times New Roman',
                'margin_top'           => 0,
                'margin_bottom'        => 0,
                'margin_left'          => 0,
                'margin_right'         => 0,
            ])
            ->save($path);

        return 'uploads/penawaran/' . $filename;
    }

    private function parseKetentuan(Request $request): ?array
    {
        $plain = trim($request->input('ketentuan_plain', ''));
        if ($plain === '') {
            return null; // null → blade akan pakai default
        }

        $lines  = explode("\n", $plain);
        $result = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue; // abaikan baris kosong

            if (str_starts_with($line, '- ')) {
                // Sub-item dari poin terakhir
                $subText = trim(substr($line, 2));
                if ($subText !== '' && !empty($result)) {
                    $result[count($result) - 1]['sub'][] = $subText;
                }
            } else {
                // Poin baru
                $result[] = ['teks' => $line, 'sub' => []];
            }
        }

        return empty($result) ? null : $result;
    }

    private function generateNoPenawaran(): string
    {
        $prefix = 'PNW-' . date('Ym') . '-';

        $last = InvPenawaran::where('no_penawaran', 'like', $prefix . '%')
            ->latest('id')
            ->first();

        if (!$last) {
            return $prefix . '0001';
        }

        $number = (int) substr($last->no_penawaran, -4);

        return $prefix . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * ============================================================
     * APPROVE PENAWARAN
     * ============================================================
     * Logika:
     * - Kendaraan yang MASIH ADA di penawaran items → rental status = 'aktif'
     * - Kendaraan yang DIHAPUS (tidak ada di items) → rental status = 'batal'
     * - Update kendaraan status_kendaraan sesuai
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'file_penawaran' => 'required|file|mimes:pdf|max:10240',
        ], [
            'file_penawaran.required' => 'File penawaran yang sudah ditandatangani wajib diupload.',
            'file_penawaran.mimes'    => 'File harus berformat PDF.',
        ]);

        DB::beginTransaction();

        try {
            $penawaran = InvPenawaran::with('items')->findOrFail($id);

            if ($penawaran->items->isEmpty()) {
                return back()->with('error', 'Item penawaran kosong');
            }

            // ✅ FIX: Ambil no_rental dari penawaran, lalu approve rental sesuai TOTAL QTY di penawaran items
            $noRental = $penawaran->no_rental;
            
            \Log::info('APPROVE: Starting approval for no_rental', ['no_rental' => $noRental]);
            
            // ✅ SAFETY CHECK: no_rental harus ada
            if (!$noRental) {
                throw new \Exception(
                    'Penawaran ini tidak terhubung dengan Rental Booking. ' .
                    'Penawaran harus dibuat dari Rental Booking yang sudah ada. ' .
                    'Silakan buat Rental Booking terlebih dahulu, lalu buat penawaran baru dari menu Rental.'
                );
            }
            
            // ✅ NEW: Hitung TOTAL QTY dari semua penawaran items (untuk support edit qty)
            // Misal: 2 kendaraan awalnya, user edit jadi 1, maka totalQty = 1
            $totalQty = $penawaran->items->sum('qty');
            
            \Log::info('APPROVE: Total qty from penawaran items', ['total_qty' => $totalQty]);
            
            // ✅ Ambil SEMUA rental dengan no_rental yang sama, ordered by id ASC (FIFO)
            $allRentalsWithNoRental = \App\Models\Rental::where('no_rental', $noRental)
                ->where('status', 'booking') // Hanya rental yang masih booking
                ->orderBy('id', 'asc') // FIFO: rental pertama di-approve duluan
                ->get();
            
            if ($allRentalsWithNoRental->isEmpty()) {
                throw new \Exception('Tidak ada rental booking yang bisa di-approve untuk No Rental: ' . $noRental);
            }
            
            // ✅ Approve rental sebanyak totalQty (FIFO)
            $approvedRentals = $allRentalsWithNoRental->take($totalQty);
            $approvedRentalIds = $approvedRentals->pluck('id')->toArray();
            
            // ✅ Sisanya di-cancel
            $cancelledRentals = $allRentalsWithNoRental->skip($totalQty);
            $cancelledRentalIds = $cancelledRentals->pluck('id')->toArray();
            
            \Log::info('APPROVE: Rental distribution', [
                'total_rentals' => $allRentalsWithNoRental->count(),
                'total_qty' => $totalQty,
                'approved_count' => count($approvedRentalIds),
                'approved_ids' => $approvedRentalIds,
                'cancelled_count' => count($cancelledRentalIds),
                'cancelled_ids' => $cancelledRentalIds,
            ]);
            
            // 2. Set id_penawaran di tabel bookings (hanya untuk rental yang approved)
            // ✅ Karena rental_id dihapus dari bookings, kita pakai no_rental untuk matching
            $approvedNoRentals = \App\Models\Rental::whereIn('id', $approvedRentalIds)
                ->pluck('no_rental')
                ->unique()
                ->toArray();
            
            $bookingsToUpdate = \App\Models\Booking::whereIn('no_rental', $approvedNoRentals)->get();
            
            foreach ($bookingsToUpdate as $booking) {
                $booking->id_penawaran = $penawaran->id;
                $booking->timestamps = false; // Disable auto-timestamp
                $booking->save();
                $booking->timestamps = true;
            }
            
            \Log::info('APPROVE: Updated bookings with id_penawaran', [
                'count' => $bookingsToUpdate->count(),
                'id_penawaran' => $penawaran->id
            ]);
            
            // 3. Update rental yang APPROVED → aktif
            if (count($approvedRentalIds) > 0) {
                $updatedCount = \App\Models\Rental::whereIn('id', $approvedRentalIds)
                    ->update(['status' => 'aktif']);
                
                \Log::info('APPROVE: Updated rentals to aktif', ['count' => $updatedCount, 'ids' => $approvedRentalIds]);
                
                // 4. Update kendaraan yang approved → disewa
                $approvedKendaraanIds = \App\Models\Rental::whereIn('id', $approvedRentalIds)
                    ->pluck('kendaraan_id')
                    ->toArray();
                
                $updatedKendaraan = Kendaraan::whereIn('id', $approvedKendaraanIds)
                    ->update(['status_kendaraan' => 'disewa']);
                
                \Log::info('APPROVE: Updated kendaraan to disewa', ['count' => $updatedKendaraan, 'ids' => $approvedKendaraanIds]);
            }
            
            // 5. Cancel rental yang TIDAK approved (jika user edit qty jadi lebih kecil)
            if (count($cancelledRentalIds) > 0) {
                // Update status rental → batal
                \App\Models\Rental::whereIn('id', $cancelledRentalIds)
                    ->update(['status' => 'batal']);
                
                // Kembalikan status kendaraan → tersedia
                $cancelledKendaraanIds = $cancelledRentals->pluck('kendaraan_id')->toArray();
                
                $freedKendaraan = Kendaraan::whereIn('id', $cancelledKendaraanIds)
                    ->update(['status_kendaraan' => 'tersedia']);
                
                \Log::info('APPROVE: Cancelled rentals & freed kendaraan', [
                    'cancelled_count' => count($cancelledRentalIds),
                    'cancelled_rental_ids' => $cancelledRentalIds,
                    'freed_kendaraan_count' => $freedKendaraan,
                    'freed_kendaraan_ids' => $cancelledKendaraanIds,
                ]);
            }

            // 6. Simpan file yang sudah ditandatangani
            $file     = $request->file('file_penawaran');
            $filename = time() . '_signed_' . $penawaran->no_penawaran . '.' . $file->getClientOriginalExtension();
            $dir      = public_path('uploads/penawaran');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file->move($dir, $filename);

            // 7. Update status penawaran
            $penawaran->update([
                'status'          => 'approved',
                'file_penawaran'  => 'uploads/penawaran/' . $filename,
            ]);

            DB::commit();

            // Clear chart cache
            \Cache::forget('chart_penawaran');

            // ✅ Pesan success dengan informasi lengkap
            $message = 'Penawaran berhasil di-approve.';
            
            if (count($approvedRentalIds) > 0) {
                $message .= " {$updatedCount} rental diaktifkan.";
            }
            
            if (count($cancelledRentalIds) > 0) {
                $message .= " {$cancelledCount} rental dibatalkan (qty dikurangi dari penawaran).";
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('APPROVE ERROR', ['msg' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Gagal approve: ' . $e->getMessage());
        }
    }

    /**
     * ============================================================
     * REJECT PENAWARAN
     * ============================================================
     * Logika:
     * - SEMUA rental dengan no_rental yang sama → status = 'batal'
     * - Semua kendaraan terkait → status_kendaraan = 'tersedia'
     */
    public function reject($id)
    {
        DB::beginTransaction();

        try {
            $penawaran = InvPenawaran::with('items')->findOrFail($id);

            // Jangan bisa reject jika sudah approved
            if ($penawaran->status == 'approved') {
                return back()->with('error', 'Penawaran yang sudah di-approve tidak dapat di-reject.');
            }

            // 1. Ambil SEMUA rental_id dari penawaran items
            // FIX: Gunakan collection items yang sudah di-load, bukan query builder
            $rentalIds = $penawaran->items
                ->whereNotNull('rental_id')
                ->pluck('rental_id')
                ->unique()
                ->toArray();

            \Log::info('REJECT: Rental IDs to cancel', ['ids' => $rentalIds]);

            if (count($rentalIds) > 0) {
                // 2. Ambil NO_RENTAL
                $sampleRental = \App\Models\Rental::find($rentalIds[0]);
                
                if ($sampleRental) {
                    $noRental = $sampleRental->no_rental;
                    \Log::info('REJECT: No Rental', ['no_rental' => $noRental]);
                    
                    // 3. Batalkan SEMUA rental dengan no_rental yang sama
                    $cancelledCount = \App\Models\Rental::where('no_rental', $noRental)
                        ->update(['status' => 'batal']);
                    
                    \Log::info('REJECT: Cancelled rentals', ['count' => $cancelledCount]);
                    
                    // 4. Kembalikan status kendaraan → tersedia
                    $kendaraanIds = \App\Models\Rental::where('no_rental', $noRental)
                        ->pluck('kendaraan_id')
                        ->toArray();
                    
                    $updatedKendaraan = Kendaraan::whereIn('id', $kendaraanIds)
                        ->update(['status_kendaraan' => 'tersedia']);
                    
                    \Log::info('REJECT: Updated kendaraan to tersedia', ['count' => $updatedKendaraan, 'ids' => $kendaraanIds]);
                }
            }

            // 5. Update status penawaran
            $penawaran->update(['status' => 'rejected']);

            DB::commit();

            // Clear chart cache
            \Cache::forget('chart_penawaran');

            return back()->with('success', 'Penawaran berhasil ditolak. Semua rental terkait telah dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('REJECT ERROR', [
                'msg' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Gagal reject: ' . $e->getMessage());
        }
    }

    public function exportExcel(Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PenawaranExport($request->search),
            'Penawaran-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $query = InvPenawaran::with('items.kendaraan')->latest();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('no_penawaran', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('kepada', 'like', '%' . $request->search . '%');
            });
        }

        $penawarans = $query->get();
        $setting    = Setting::first();
        // Base64 logo untuk DomPDF
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        $logoSrc  = '';
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.penawaran.pdf', [
            'penawarans' => $penawarans,
            'setting'    => $setting,
            'logoSrc'    => $logoSrc,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Daftar-Penawaran-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Get rental bookings untuk dropdown di form penawaran
     * Group by no_rental untuk avoid duplikat
     * ✅ FILTER: Hanya tampilkan rental dengan tipe_rental = 'bulanan' atau 'tahunan'
     * ✅ AUTO-GROUP: Kendaraan dengan merk sama + nopol NULL → dijadikan 1 item dengan qty
     */
    public function getRentalBookings()
    {
        $rentals = \App\Models\Rental::with(['kendaraan', 'pelanggan'])
            ->where('status', 'booking')
            ->whereIn('tipe_rental', ['bulanan', 'tahunan']) // ✅ FILTER: hanya bulanan & tahunan
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('no_rental') // Group by no_rental
            ->map(function ($group) {
                // ✅ NEW: Group kendaraan dengan merk sama + nopol NULL
                $grouped = [];
                $processed = [];
                
                foreach ($group as $rental) {
                    if (in_array($rental->id, $processed)) {
                        continue; // Skip jika sudah diproses
                    }
                    
                    $kendaraan = $rental->kendaraan;
                    $merk = $kendaraan->merk ?? '';
                    $nopol = $kendaraan->nopol;
                    
                    // ✅ Jika nopol NULL dan merk ada, cari kendaraan serupa di group yang sama
                    if (is_null($nopol) && !empty($merk)) {
                        $tahun = $kendaraan->tahun_pembuatan ?? '';
                        $karoseri = $kendaraan->karoseri ?? '';
                        
                        \Log::info('DEBUG GROUPING', [
                            'current_rental_id' => $rental->id,
                            'merk' => $merk,
                            'tahun' => $tahun,
                            'karoseri' => $karoseri,
                            'nopol' => $nopol,
                            'processed_ids' => $processed,
                            'total_in_group' => $group->count()
                        ]);
                        
                        // ✅ UPDATED: Cari semua rental dengan merk, tahun, dan karoseri sama + nopol NULL di group ini
                        $similarRentals = $group->filter(function($r) use ($merk, $tahun, $karoseri) {
                            if (!$r->kendaraan || !is_null($r->kendaraan->nopol)) {
                                return false;
                            }
                            
                            $rTahun = $r->kendaraan->tahun_pembuatan ?? '';
                            $rKaroseri = $r->kendaraan->karoseri ?? '';
                            
                            return $r->kendaraan->merk === $merk 
                                && $rTahun === $tahun
                                && $rKaroseri === $karoseri;
                        });
                        
                        \Log::info('AFTER FIRST FILTER', [
                            'similar_count' => $similarRentals->count(),
                            'similar_ids' => $similarRentals->pluck('id')->toArray()
                        ]);
                        
                        // Filter out yang sudah diproses
                        $similarRentals = $similarRentals->filter(function($r) use ($processed) {
                            return !in_array($r->id, $processed);
                        });
                        
                        \Log::info('AFTER SECOND FILTER', [
                            'final_count' => $similarRentals->count(),
                            'final_ids' => $similarRentals->pluck('id')->toArray()
                        ]);
                        
                        $qty = $similarRentals->count();
                        $rentalIds = $similarRentals->pluck('id')->toArray();
                        
                        // Skip jika tidak ada rental (sudah semua diproses)
                        if ($qty === 0) {
                            \Log::info('SKIP: qty = 0');
                            continue;
                        }
                        
                        // Ambil data dari rental pertama sebagai representative
                        $firstRental = $similarRentals->first();
                        
                        // ✅ Build display name dengan info merk, tahun, dan karoseri
                        $displayParts = [$merk];
                        if (!empty($tahun)) $displayParts[] = $tahun;
                        if (!empty($karoseri)) $displayParts[] = $karoseri;
                        $displayName = implode(' - ', $displayParts) . ' (' . $qty . ' unit)';
                        
                        $grouped[] = [
                            'id' => $firstRental->id,
                            'rental_ids' => $rentalIds, // ✅ Array of rental IDs yang di-group
                            'no_rental' => $firstRental->no_rental,
                            'kendaraan_id' => $firstRental->kendaraan_id,
                            'tipe_rental' => $firstRental->tipe_rental,
                            'member_name' => $firstRental->pelanggan->nama_pelanggan ?? '',
                            'tanggal_mulai' => $firstRental->tanggal_mulai ? \Carbon\Carbon::parse($firstRental->tanggal_mulai)->format('d M Y') : '',
                            'tanggal_selesai' => $firstRental->tanggal_selesai ? \Carbon\Carbon::parse($firstRental->tanggal_selesai)->format('d M Y') : '',
                            'durasi_hari' => $firstRental->durasi_hari ?? 0,
                            'durasi_bulan' => $firstRental->durasi_bulan ?? 0,
                            'durasi_tahun' => $firstRental->durasi_tahun ?? 0,
                            'biaya_dasar' => $firstRental->biaya_dasar,
                            'biaya_perkendaraan' => $firstRental->biaya_perkendaraan ?? 0,
                            'total_biaya' => $firstRental->total_biaya,
                            'qty' => $qty, // ✅ Jumlah unit dengan merk, tahun, dan karoseri sama
                            'is_grouped' => true, // ✅ Flag untuk frontend
                            'display_name' => $displayName, // ✅ Display name dengan merk, tahun, karoseri
                        ];
                        
                        \Log::info('GROUPED ITEM CREATED', [
                            'qty' => $qty,
                            'rental_ids' => $rentalIds,
                            'display_name' => $merk . ' (' . $qty . ' unit)'
                        ]);
                        
                        // Mark semua rental ini sebagai sudah diproses
                        $processed = array_merge($processed, $rentalIds);
                        
                    } else {
                        // Kendaraan dengan nopol (tidak di-group)
                        $grouped[] = [
                            'id' => $rental->id,
                            'rental_ids' => [$rental->id], // ✅ Single rental
                            'no_rental' => $rental->no_rental,
                            'kendaraan_id' => $rental->kendaraan_id,
                            'tipe_rental' => $rental->tipe_rental,
                            'member_name' => $rental->pelanggan->nama_pelanggan ?? '',
                            'tanggal_mulai' => $rental->tanggal_mulai ? \Carbon\Carbon::parse($rental->tanggal_mulai)->format('d M Y') : '',
                            'tanggal_selesai' => $rental->tanggal_selesai ? \Carbon\Carbon::parse($rental->tanggal_selesai)->format('d M Y') : '',
                            'durasi_hari' => $rental->durasi_hari ?? 0,
                            'durasi_bulan' => $rental->durasi_bulan ?? 0,
                            'durasi_tahun' => $rental->durasi_tahun ?? 0,
                            'biaya_dasar' => $rental->biaya_dasar,
                            'biaya_perkendaraan' => $rental->biaya_perkendaraan ?? 0,
                            'total_biaya' => $rental->total_biaya,
                            'qty' => 1, // ✅ Single unit
                            'is_grouped' => false,
                            'display_name' => ($kendaraan->merk ?? '') . ' - ' . ($nopol ?? 'No Plat'),
                        ];
                        
                        $processed[] = $rental->id;
                    }
                }
                
                return $grouped;
            });

        \Log::info('FINAL RESPONSE', [
            'total_groups' => $rentals->count(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $rentals
        ]);
    }

    /**
     * Get rental detail by no_rental
     */
    public function getRentalByNoRental($noRental)
    {
        $rental = \App\Models\Rental::with(['kendaraan', 'pelanggan'])
            ->where('no_rental', $noRental)
            ->where('status', 'booking')
            ->first();

        if (!$rental) {
            return response()->json([
                'success' => false,
                'message' => 'Rental tidak ditemukan atau status bukan booking'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $rental->id,
                'no_rental' => $rental->no_rental,
                'kendaraan_id' => $rental->kendaraan_id,
                'kendaraan_nama' => $rental->kendaraan->nama_kendaraan ?? '',
                'kendaraan_plat' => $rental->kendaraan->plat_nomor ?? '',
                'kendaraan_tahun' => $rental->kendaraan->tahun_kendaraan ?? '',
                'kendaraan_merk' => $rental->kendaraan->merk_kendaraan ?? '',
                'kendaraan_warna' => $rental->kendaraan->warna_kendaraan ?? '',
                'member_name' => $rental->pelanggan->nama_pelanggan ?? '',
                'member_contact' => $rental->pelanggan->kontak_pelanggan ?? '',
                'tanggal_mulai' => $rental->tanggal_mulai,
                'tanggal_selesai' => $rental->tanggal_selesai,
                'durasi_hari' => $rental->durasi_hari ?? 0,
                'durasi_bulan' => $rental->durasi_bulan ?? 0,
                'biaya_dasar' => $rental->biaya_dasar,
                'total_biaya' => $rental->total_biaya,
            ]
        ]);
    }
}


