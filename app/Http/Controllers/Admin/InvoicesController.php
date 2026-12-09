<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Invoice;
use App\Models\InvPenawaran;
use App\Models\InvKontrak;
use App\Models\InvSummary;
use App\Models\Kendaraan;
use App\Models\Rental;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceMail;
use App\Services\RemoveBgService;


class InvoicesController extends Controller
{
    /**
     * Lookup kontrak by no_kontrak and return customer + relasi data for auto-fill.
     * GET /admin/invoices/lookup-kontrak?no={no_kontrak}
     */
    public function lookupKontrak(Request $request)
    {
        $no = trim($request->input('no', ''));

        if (!$no) {
            return response()->json(['found' => false]);
        }

        $kontrak = InvKontrak::with('penawaran.items.kendaraan')
            ->where('no_kontrak', $no)
            ->first();

        if (!$kontrak) {
            return response()->json(['found' => false]);
        }

        $penawaran = $kontrak->penawaran;

        $customerName = $penawaran?->customer_name ?? $kontrak->pihak_kedua;

        // Kendaraan dari item penawaran (deduplicated by kendaraan_id)
        $kendaraans = [];
        $kendaraanIds = [];
        if ($penawaran) {
            foreach ($penawaran->items as $item) {
                if ($item->kendaraan && !in_array($item->kendaraan->id, $kendaraanIds)) {
                    $kendaraans[] = [
                        'id'    => $item->kendaraan->id,
                        'label' => $item->kendaraan->merk . ' - ' . $item->kendaraan->nopol,
                    ];
                    $kendaraanIds[] = $item->kendaraan->id;
                }
            }
        }

        // Ambil data dari item penawaran — buat 1 periode saja (awal s/d selesai kontrak)
        $periodeAwal  = $kontrak->perjanjian_pembayaran
            ? \Carbon\Carbon::parse($kontrak->perjanjian_pembayaran)
            : (\Carbon\Carbon::parse($kontrak->tanggal_kontrak) ?? now());
        $periodeAkhir = $kontrak->tanggal_selesai
            ? \Carbon\Carbon::parse($kontrak->tanggal_selesai)
            : $periodeAwal->copy()->addMonths($kontrak->durasi_value ?? 1);

        $durasiValue  = (int) ($kontrak->durasi_value ?? 1);
        $durasiSatuan = strtolower($kontrak->durasi_satuan ?? 'bulan'); // bulan, hari, tahun

        // Setiap item penawaran = 1 periode sendiri (tanggal dihitung dari durasi per item)
        $rentalDetails = [];

        // Kumpulkan item dengan info durasi masing-masing
        $itemsWithDurasi = [];
        if ($penawaran && $penawaran->items->isNotEmpty()) {
            foreach ($penawaran->items as $item) {
                if ($item->kendaraan) {
                    $label = $item->kendaraan->merk . ' ' . $item->kendaraan->nopol;
                } elseif ($item->kendaraan_id) {
                    $kdr   = \App\Models\Kendaraan::find($item->kendaraan_id);
                    $label = $kdr ? $kdr->merk . ' ' . $kdr->nopol : 'Kendaraan #' . $item->kendaraan_id;
                } else {
                    $label = 'Item #' . ($item->id ?? count($itemsWithDurasi) + 1);
                }

                $itemDurasi = (int) ($item->durasi ?? $kontrak->durasi_value ?? 1);
                $itemSatuan = strtolower(trim($item->satuan_durasi ?? $kontrak->durasi_satuan ?? 'bulan'));
                if (!in_array($itemSatuan, ['hari', 'bulan', 'tahun'])) $itemSatuan = 'bulan';

                // Tanggal selesai item (inklusif = hari terakhir sewa)
                $itemSelesai = match ($itemSatuan) {
                    'hari'  => $periodeAwal->copy()->addDays($itemDurasi)->subDay(),
                    'tahun' => $periodeAwal->copy()->addYears($itemDurasi)->subDay(),
                    default => $periodeAwal->copy()->addMonths($itemDurasi)->subDay(),
                };

                $itemsWithDurasi[] = [
                    'kendaraan'    => $label,
                    'qty'          => $item->qty ?? 1,
                    'price'        => (float) ($item->price ?? 0),
                    'item_selesai' => $itemSelesai, // Carbon instance
                ];
            }
        }

        // Buat periode per bulan — remaks per periode hanya berisi kendaraan yang masih aktif
        $rentalDetails = [];
        $cursor   = $periodeAwal->copy();
        $endDate  = $periodeAkhir->copy();
        $periodeNo = 0;

        while ($cursor->lt($endDate)) { // ✅ Ubah lte jadi lt — stop SEBELUM cursor reach endDate
            $periodeEnd = $cursor->copy()->addMonth()->subDay();
            if ($periodeEnd->gt($endDate)) {
                $periodeEnd = $endDate->copy();
            }

            // Filter: hanya item yang tanggal selesainya >= tanggal mulai periode ini
            $remaksUntukPeriode = array_values(array_filter(
                $itemsWithDurasi,
                fn($item) => $item['item_selesai']->gte($cursor)
            ));

            // Hapus key 'item_selesai' (Carbon) sebelum masuk JSON
            $remakItems = array_map(fn($item) => [
                'kendaraan' => $item['kendaraan'],
                'qty'       => $item['qty'],
                'price'     => $item['price'],
            ], $remaksUntukPeriode);

            $rentalDetails[] = [
                'tanggal_mulai'   => $cursor->format('Y-m-d'),
                'tanggal_selesai' => $periodeEnd->format('Y-m-d'),
                'remak_items'     => $remakItems,
                'biaya_driver'    => 0,
                'nama_driver'     => null,
                'durasi_nilai'    => 1,
            ];

            $cursor->addMonth();
            $periodeNo++;
            if ($periodeNo >= 120) break;
        }

        // Satuan dari item penawaran pertama
        $satuanItem = $penawaran?->items->first();
        $satuanVal  = '';
        if ($satuanItem) {
            $sat = $satuanItem->satuan_durasi ?? '';
            $satuanVal = $sat ? ('Car Rent/' . ucfirst($sat)) : 'Car Rent/Day';
        }

        // Total dari penawaran — per periode/bulan (tidak dikali jumlah periode)
        $totalVal        = (float) ($penawaran?->total ?? 0);
        $totalPerPeriode = $totalVal;
        $jumlahPeriode   = count($rentalDetails);

        // PPN & PPH dari setting
        $setting = \App\Models\Setting::first();
        $ppnVal  = $setting?->ppn_default ?? 0;
        $pphVal  = $setting?->pph_default ?? 0;

        return response()->json([
            'found'              => true,
            'kontrak_id'         => $kontrak->id,
            'no_kontrak'         => $kontrak->no_kontrak,
            'penawaran_id'       => $penawaran?->id,
            'no_penawaran'       => $penawaran?->no_penawaran,
            'customer_name'      => $customerName,
            'type'               => $kontrak->jenis_pelanggan ?? $penawaran?->jenis_pelanggan ?? 'perorangan',
            'customer_address'   => $kontrak->alamat_kedua ?? $penawaran?->alamat ?? '',
            'telephone'          => $kontrak->contact_kedua ?? $penawaran?->contact_person ?? '',
            'email'              => $kontrak->email_kedua ?? $penawaran?->email_person ?? '',
            'contact_person'     => $customerName,
            'kendaraans'         => $kendaraans,
            'rental_details'     => $rentalDetails,
            'total_per_periode'  => $totalPerPeriode,
            'jumlah_periode'     => $jumlahPeriode,
            // Informasi invoice
            'satuan'           => $satuanVal,
            'pengirim'         => $penawaran?->pengirim ?? '',
            'ppn'              => $ppnVal,
            'pph'              => $pphVal,
            'total'            => $totalVal,
            // Penandatangan
            'staff'            => $penawaran?->staff ?? '',
            'name_staff'       => $penawaran?->name_staff ?? '',
            'direktur'         => $penawaran?->direktur ?? '',
            'name_direktur'    => $penawaran?->name_direktur ?? '',
            // Jumlah invoice yang sudah dibuat untuk kontrak ini (untuk menentukan periode aktif)
            'existing_invoice_count' => Invoice::where('kontrak_id', $kontrak->id)->count(),
            // Jumlah invoice yang sudah PAID (untuk menentukan yang dicoret hijau)
            'paid_invoice_count'     => \App\Models\InvSummary::where('kontrak_id', $kontrak->id)
                ->where('payment_status', 'paid')->count(),
            // Total periode yang sudah ter-cover oleh invoice PAID (dicoret hijau)
            'paid_periodes_count'    => (function() use ($kontrak) {
                $total = 0;
                $paidSummaries = \App\Models\InvSummary::where('kontrak_id', $kontrak->id)
                    ->where('payment_status', 'paid')
                    ->get();
                foreach ($paidSummaries as $s) {
                    $total += max((int)($s->periode_count ?? 1), 1);
                }
                return $total;
            })(),
            // Total periode yang sudah ter-cover oleh SEMUA invoice (paid + unpaid) — dicoret biru
            'covered_periodes_count' => (function() use ($kontrak) {
                $invoices = Invoice::where('kontrak_id', $kontrak->id)
                    ->withCount('periodes')
                    ->get();
                if ($invoices->isEmpty()) return 0;
                $total = 0;
                foreach ($invoices as $inv) {
                    $summaryCount = \App\Models\InvSummary::where('invoice_id', $inv->id)
                        ->value('periode_count') ?? 1;
                    $dbCount = $inv->periodes_count ?? 0;
                    $total += max((int)$summaryCount, (int)$dbCount, 1);
                }
                return $total;
            })(),
            // Debug info
            '_debug' => [
                'penawaran_found'   => $penawaran !== null,
                'items_count'       => $penawaran ? $penawaran->items->count() : 0,
                'rental_details_count' => count($rentalDetails),
                'periode_awal'      => $periodeAwal,
                'periode_akhir'     => $periodeAkhir,
            ],
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Invoice::with([
            'penawaran',
            'kontrak',
            'kendaraan',
            'penawarans',
            'kontraks',
            'kendaraans',
            'periodes.remaks',  // ✅ Load periodes dan remaks untuk kolom kendaraan
        ])->latest();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_no', 'like', '%' . $request->search . '%')
                    ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                    ->orWhere('order_no', 'like', '%' . $request->search . '%');
            });
        }

        $invoices = $query->paginate(15)->withQueryString();

        // dropdown untuk modal tambah/edit
        $penawarans = InvPenawaran::latest()->get();
        $kontraks   = InvKontrak::with('penawaran')->latest()->get();
        $kendaraans = Kendaraan::orderBy('merk')->get();
        $setting    = Setting::first();

        // Stats dari seluruh database (tidak terpengaruh pagination)
        $stats = [
            'total'   => Invoice::count(),
            'lunas'   => Invoice::where('status', 'lunas')->count(),
            'partial' => Invoice::where('status', 'partial')->count(),
            'overdue' => Invoice::where('status', 'overdue')->count(),
        ];

        return view('admin.invoice.index', compact(
            'invoices',
            'penawarans',
            'kontraks',
            'kendaraans',
            'setting',
            'stats'
        ));
    }

    /**
     * Generate nomor invoice otomatis: INV-YYYYMM-0001
     */
    private function generateInvoiceNo(): string
    {
        $prefix = 'INV-' . now()->format('Ym') . '-';

        $last = Invoice::where('invoice_no', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;

        if ($last) {
            $lastNumber = (int) substr($last->invoice_no, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        }

        return $prefix . sprintf('%04d', $nextNumber);
    }

    /**
     * Show the form for creating a new resource.
     * (tetap disediakan kalau dibutuhkan halaman terpisah)
     */
    public function create()
    {
        $penawarans = InvPenawaran::latest()->get();
        $kontraks   = InvKontrak::latest()->get();
        $kendaraans = Kendaraan::orderBy('merk')->get();

        return view('admin.invoices.create', compact(
            'penawarans',
            'kontraks',
            'kendaraans'
        ));
    }

    /**
     * Store a newly created resource in storage.
     * Selalu return JSON jika request adalah AJAX (dari modal "Simpan & Lanjut ke Periode").
     */
    public function store(Request $request)
    {
        $isAjax = $request->wantsJson() || $request->ajax();

        // Validasi manual agar error bisa dikembalikan sebagai JSON 422
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'penawaran_ids'  => 'nullable|array',
            'penawaran_ids.*'=> 'nullable|exists:inv_penawarans,id',
            'kontrak_ids'    => 'nullable|array',
            'kontrak_ids.*'  => 'nullable|exists:inv_kontraks,id',
            'kendaraan_ids'  => 'nullable|array',
            'kendaraan_ids.*'=> 'nullable|exists:kendaraan,id',

            'type'         => 'required|in:perorangan,perusahaan',
            'order_no'     => 'nullable|string|max:255',

            'invoice_date' => 'required|date',

            'customer_name'    => 'required|string|max:255',
            'customer_address' => 'nullable|string',
            'contact_person'   => 'nullable|string|max:255',
            'telephone'        => 'nullable|string|max:50',
            'email'            => 'nullable|string|max:50',

            'satuan'   => 'nullable|string|max:100',
            'pengirim' => 'nullable|string|max:255',

            'staff'         => 'nullable|string|max:255',
            'name_staff'    => 'nullable|string|max:255',
            'direktur'      => 'nullable|string|max:255',
            'name_direktur' => 'nullable|string|max:255',

            'ttd_staff'    => 'nullable|image|max:2048',
            'ttd_direktur' => 'nullable|image|max:2048',

            'status'         => 'nullable|in:draft,partial,overdue,lunas',
            'payment_status' => 'nullable|in:unpaid,paid',

            'ppn'   => 'nullable|numeric',
            'pph'   => 'nullable|numeric',
            'total' => 'nullable|numeric',
            
            // Field rekening PPN (nullable)
            'nama_bank_ppn'    => 'nullable|string|max:255',
            'no_rekening_ppn'  => 'nullable|string|max:255',
            'nama_pemilik_ppn' => 'nullable|string|max:255',
            
            // Field no_rental (nullable, bisa diisi manual atau auto dari kontrak)
            'no_rental' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal: ' . $validator->errors()->first(),
                    'errors'  => $validator->errors(),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        try {
        $penawaranIds = array_filter($request->input('penawaran_ids', []), fn($v) => !empty($v));
        $kontrakIds   = array_filter($request->input('kontrak_ids',   []), fn($v) => !empty($v));
        $kendaraanIds = array_filter($request->input('kendaraan_ids', []), fn($v) => !empty($v));

        // Bersihkan dari validated array (pivot ditangani terpisah)
        unset($validated['penawaran_ids'], $validated['kontrak_ids'], $validated['kendaraan_ids']);

        // Backward-compat: isi kolom FK lama dengan nilai pertama jika ada
        $validated['penawaran_id'] = !empty($penawaranIds) ? $penawaranIds[0] : null;
        $validated['kontrak_id']   = !empty($kontrakIds)   ? $kontrakIds[0]   : null;
        $validated['kendaraan_id'] = !empty($kendaraanIds) ? $kendaraanIds[0] : null;

        // ✅ AUTO-SET no_rental: Priority 1 = kontrak.no_rental, Priority 2 = penawaran.no_rental, Priority 3 = manual input
        $noRental = $request->input('no_rental'); // Manual input (lowest priority)
        
        // Priority 1: Ambil dari Kontrak (paling reliable)
        if (!$noRental && !empty($kontrakIds)) {
            $kontrak = \App\Models\InvKontrak::find($kontrakIds[0]);
            $noRental = $kontrak->no_rental ?? null;
        }
        
        // Priority 2: Ambil dari Penawaran (fallback jika kontrak belum ada)
        if (!$noRental && !empty($penawaranIds)) {
            $penawaran = \App\Models\InvPenawaran::find($penawaranIds[0]);
            $noRental = $penawaran->no_rental ?? null;
        }
        
        $validated['no_rental'] = $noRental;
        $validated['invoice_no'] = $this->generateInvoiceNo();

        $removeBg = new RemoveBgService();

        if ($request->hasFile('ttd_staff')) {
            $validated['ttd_staff'] = $removeBg->uploadAndRemoveBg($request->file('ttd_staff'));
        } elseif ($request->filled('ttd_staff_path')) {
            $validated['ttd_staff'] = $request->input('ttd_staff_path');
        }

        if ($request->hasFile('ttd_direktur')) {
            $validated['ttd_direktur'] = $removeBg->uploadAndRemoveBg($request->file('ttd_direktur'));
        } elseif ($request->filled('ttd_direktur_path')) {
            $validated['ttd_direktur'] = $request->input('ttd_direktur_path');
        }

        $invoice = Invoice::create($validated);

        // Auto-update total dari remaks (akan diisi setelah user tambah remaks)
        // Di sini kita sync invoice->total agar konsisten dengan computeTotal di syncSummary
        // Note: total akan akurat setelah remaks ditambahkan

        // Sync pivot relations
        $invoice->penawarans()->sync($penawaranIds);
        $invoice->kontraks()->sync($kontrakIds);
        $invoice->kendaraans()->sync($kendaraanIds);

        // Task 4: Auto-create InvSummary saat invoice baru dibuat
        // paid_amount selalu 0 — akan diupdate saat payment dilakukan
        // Hitung total dari remaks invoice (sesuai kendaraan aktif di periode ini)
        $invoice->load('periodes.remaks');
        $totalAmount = $invoice->computeTotal();
        if ($totalAmount <= 0) {
            $totalAmount = (float) ($validated['total'] ?? 0);
        }

        // ✅ FIX: Hitung periode_count dari jumlah periodes yang sudah di-attach ke invoice
        // Ambil dari request jika ada (backward compatibility), tapi prioritaskan count dari DB
        $periodeCount = $invoice->periodes()->count();
        
        // Fallback: jika belum ada periodes, cek dari request atau default 1
        if ($periodeCount <= 0) {
            $periodeCount = (int) ($request->input('periode_count') ?? 1);
        }
        if ($periodeCount <= 0) $periodeCount = 1;

        InvSummary::updateOrCreate(
            ['invoice_id' => $invoice->id],
            [
                'penawaran_id'     => $invoice->penawaran_id,
                'kontrak_id'       => $invoice->kontrak_id,
                'type'             => $invoice->type,
                'total_amount'     => $totalAmount,
                'paid_amount'      => 0,
                'remaining_amount' => $totalAmount,
                'payment_status'   => 'unpaid',
                'periode_count'    => $periodeCount,
            ]
        );

        // Jika request AJAX/JSON (dari modal), kembalikan JSON dengan invoice_id
        if ($isAjax) {
            return response()->json([
                'success'    => true,
                'message'    => 'Invoice berhasil ditambahkan.',
                'invoice_id' => $invoice->id,
                'invoice_no' => $invoice->invoice_no,
            ], 201);
        }

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice berhasil ditambahkan.');

        } catch (\Exception $e) {
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                ], 500);
            }
            return back()->with('error', $e->getMessage())->withInput();
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $invoice = Invoice::with([
            'penawaran',
            'kontrak',
            'kendaraan',
            'periodes.remaks',
        ])->findOrFail($id);

        // Task 5: load payments untuk ditampilkan di halaman detail
        $payments = \App\Models\InvoicePayment::where('invoice_id', $id)
            ->orderBy('payment_date')
            ->get();

        $totalPaid      = $payments->where('status', 'Verified')->sum('amount');
        $invoiceTotal   = $invoice->computeTotal();
        $remaining      = max(0, $invoiceTotal - $totalPaid);
        $isLunas        = $remaining <= 0 && $invoiceTotal > 0;
        $verifiedCount  = $payments->where('status', 'Verified')->count();

        return view('admin.invoice.show', compact(
            'invoice', 'payments', 'totalPaid', 'invoiceTotal', 'remaining', 'isLunas', 'verifiedCount'
        ));
    }

    /**
     * Task 5: Tambah pembayaran cicilan dari halaman detail invoice.
     * Route: POST /admin/invoices/{invoice}/payments
     */
    public function addPayment(Request $request, string $invoice)
    {
        $inv = Invoice::findOrFail($invoice);

        $request->validate([
            'amount'          => 'required|numeric|min:1',
            'payment_date'    => 'required|date',
            'method'          => 'required|string|max:100',
            'file_pembayaran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        \DB::beginTransaction();
        try {
            // Generate transaction ID
            $prefix = 'TRX-' . now()->format('Ymd') . '-';
            $last   = \App\Models\InvoicePayment::where('transaction_id', 'like', $prefix . '%')
                ->latest('id')->first();
            $num    = $last ? intval(substr($last->transaction_id, -5)) + 1 : 1;
            $trxId  = $prefix . str_pad($num, 5, '0', STR_PAD_LEFT);

            $data = [
                'invoice_id'   => $inv->id,
                'amount'       => $request->amount,
                'payment_date' => $request->payment_date,
                'method'       => $request->method,
                'transaction_id' => $trxId,
                'status'       => 'Verified',
            ];

            if ($request->hasFile('file_pembayaran')) {
                $file     = $request->file('file_pembayaran');
                $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                if (!file_exists(public_path('uploads/payment'))) {
                    mkdir(public_path('uploads/payment'), 0755, true);
                }
                $file->move(public_path('uploads/payment'), $namaFile);
                $data['file_pembayaran'] = 'uploads/payment/' . $namaFile;
            }

            $payment = \App\Models\InvoicePayment::create($data);

            // Sync summary & invoice status
            $paymentsController = new \App\Http\Controllers\Admin\PaymentsController();
            $syncMethod = new \ReflectionMethod($paymentsController, 'syncSummary');
            $syncMethod->setAccessible(true);
            $syncMethod->invoke($paymentsController, $inv->id);

            // Post ke keuangan & buku besar
            $payment->load('invoice');
            $createFin = new \ReflectionMethod($paymentsController, 'createFinanceTransaction');
            $createFin->setAccessible(true);
            $createFin->invoke($paymentsController, $payment);

            $postBB = new \ReflectionMethod($paymentsController, 'postBukuBesar');
            $postBB->setAccessible(true);
            $postBB->invoke($paymentsController, $payment);

            // ✅ Sync payment to Rental/Booking (UPDATE: gunakan subtotal tanpa PPN/PPH)
            if (!empty($inv->no_rental)) {
                $booking = \App\Models\Booking::where('no_rental', $inv->no_rental)->first();
                if ($booking) {
                    // Update booking DP dengan total payment yang sudah dibayar
                    // PENTING: Gunakan subtotal invoice (tanpa PPN/PPH) untuk sync ke rental/booking
                    $totalPaidSubtotal = 0;
                    
                    $allInvoices = \App\Models\Invoice::where('no_rental', $inv->no_rental)->get();
                    foreach ($allInvoices as $invoice) {
                        $totalPaidForInvoice = \App\Models\InvoicePayment::where('invoice_id', $invoice->id)
                            ->where('status', 'Verified')
                            ->sum('amount');
                        
                        // Convert payment (dengan PPN/PPH) ke subtotal (tanpa PPN/PPH)
                        // Formula: subtotal = paid / (1 + ppn%) * (1 - pph%)
                        // Simplified: subtotal ≈ paid / (1 + (ppn - pph) / 100)
                        $invoiceSubtotal = $invoice->getSubtotalForRental();
                        $invoiceGrandTotal = $invoice->computeTotal();
                        
                        if ($invoiceGrandTotal > 0) {
                            // Proporsi: payment terhadap grand total, lalu apply ke subtotal
                            $paymentSubtotal = round(($totalPaidForInvoice / $invoiceGrandTotal) * $invoiceSubtotal);
                            $totalPaidSubtotal += $paymentSubtotal;
                        }
                    }
                    
                    $booking->nominal_dp = $totalPaidSubtotal;
                    $booking->save();
                    
                    // Distribute ke semua rental (equal split)
                    $booking->distributeDpToRentals();
                }
            }

            \DB::commit();

            return redirect()
                ->route('invoices.show', $inv->id)
                ->with('success', 'Pembayaran berhasil ditambahkan.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * Mendukung response JSON untuk modal edit (fetch AJAX).
     */
    public function edit(Request $request, string $id)
    {
        $invoice = Invoice::with(['penawarans', 'kontraks', 'kendaraans'])->findOrFail($id);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'invoice'       => $invoice,
                'penawaran_ids' => $invoice->penawarans->pluck('id'),
                'kontrak_ids'   => $invoice->kontraks->pluck('id'),
                'kendaraan_ids' => $invoice->kendaraans->pluck('id'),
            ]);
        }

        $penawarans = InvPenawaran::latest()->get();
        $kontraks   = InvKontrak::latest()->get();
        $kendaraans = Kendaraan::orderBy('merk')->get();

        return view('admin.invoices.edit', compact(
            'invoice',
            'penawarans',
            'kontraks',
            'kendaraans'
        ));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validated = $request->validate([
            'invoice_no'     => 'nullable|string|max:255',
            'penawaran_ids'  => 'nullable|array',
            'penawaran_ids.*'=> 'nullable|exists:inv_penawarans,id',
            'kontrak_ids'    => 'nullable|array',
            'kontrak_ids.*'  => 'nullable|exists:inv_kontraks,id',
            'kendaraan_ids'  => 'nullable|array',
            'kendaraan_ids.*'=> 'nullable|exists:kendaraan,id',

            'type'         => 'required|in:perorangan,perusahaan',

            'invoice_date' => 'required|date',

            'customer_name'    => 'required|string|max:255',
            'customer_address' => 'nullable|string',
            'contact_person'   => 'nullable|string|max:255',
            'telephone'        => 'nullable|string|max:50',
            'email'            => 'nullable|string|max:50',

            'satuan'   => 'nullable|string|max:100',
            'pengirim' => 'nullable|string|max:255',

            'staff'         => 'nullable|string|max:255',
            'name_staff'    => 'nullable|string|max:255',
            'direktur'      => 'nullable|string|max:255',
            'name_direktur' => 'nullable|string|max:255',

            'ttd_staff'    => 'nullable|image|max:2048',
            'ttd_direktur' => 'nullable|image|max:2048',

            'status'         => 'nullable|in:draft,partial,overdue,lunas',
            'payment_status' => 'nullable|in:unpaid,paid',

            'ppn'   => 'nullable|numeric',
            'pph'   => 'nullable|numeric',
            'total' => 'nullable|numeric',
            
            // Field rekening PPN (nullable)
            'nama_bank_ppn'    => 'nullable|string|max:255',
            'no_rekening_ppn'  => 'nullable|string|max:255',
            'nama_pemilik_ppn' => 'nullable|string|max:255',
        ]);

        // Filter nilai kosong dari array relasi
        $penawaranIds = array_filter($request->input('penawaran_ids', []), fn($v) => !empty($v));
        $kontrakIds   = array_filter($request->input('kontrak_ids',   []), fn($v) => !empty($v));
        $kendaraanIds = array_filter($request->input('kendaraan_ids', []), fn($v) => !empty($v));

        unset($validated['penawaran_ids'], $validated['kontrak_ids'], $validated['kendaraan_ids']);

        // Backward-compat: kolom FK lama diisi nilai pertama
        $validated['penawaran_id'] = !empty($penawaranIds) ? $penawaranIds[0] : null;
        $validated['kontrak_id']   = !empty($kontrakIds)   ? $kontrakIds[0]   : null;
        $validated['kendaraan_id'] = !empty($kendaraanIds) ? $kendaraanIds[0] : null;

        // invoice_no tidak boleh diubah
        unset($validated['invoice_no']);

        $removeBg = new RemoveBgService();

        // Upload TTD Staff
        if ($request->hasFile('ttd_staff')) {
            if ($invoice->ttd_staff && \Storage::disk('public')->exists($invoice->ttd_staff)) {
                \Storage::disk('public')->delete($invoice->ttd_staff);
            }
            $validated['ttd_staff'] = $removeBg->uploadAndRemoveBg($request->file('ttd_staff'));
        } elseif ($request->filled('ttd_staff_path')) {
            $validated['ttd_staff'] = $request->input('ttd_staff_path');
        } else {
            unset($validated['ttd_staff']);
        }

        // Upload TTD Direktur
        if ($request->hasFile('ttd_direktur')) {
            if ($invoice->ttd_direktur && \Storage::disk('public')->exists($invoice->ttd_direktur)) {
                \Storage::disk('public')->delete($invoice->ttd_direktur);
            }
            $validated['ttd_direktur'] = $removeBg->uploadAndRemoveBg($request->file('ttd_direktur'));
        } elseif ($request->filled('ttd_direktur_path')) {
            $validated['ttd_direktur'] = $request->input('ttd_direktur_path');
        } else {
            unset($validated['ttd_direktur']);
        }

        $invoice->update($validated);

        // Auto-update total dari remaks (akan diisi setelah user tambah remaks)
        // Di sini kita sync invoice->total agar konsisten dengan computeTotal di syncSummary
        // Note: total akan akurat setelah remaks ditambahkan

        // Sync pivot relations
        $invoice->penawarans()->sync($penawaranIds);
        $invoice->kontraks()->sync($kontrakIds);
        $invoice->kendaraans()->sync($kendaraanIds);

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $invoice = Invoice::findOrFail($id);

        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice berhasil dihapus.');
    }


    /**
     * List file TTD yang sudah ada di storage sebagai library.
     * Gabungkan file dari Storage::disk('public') dan dari public/uploads/ttd/
     * Dipakai oleh modal invoice via AJAX.
     */
    public function ttdLibrary()
    {
        $seen   = [];
        $result = [];

        // Sumber 1: Storage::disk('public') → storage/app/public/uploads/ttd/
        $storageFiles = \Storage::disk('public')->files('uploads/ttd');
        foreach ($storageFiles as $path) {
            $name = basename($path);
            if (isset($seen[$name])) continue;
            $seen[$name] = true;
            $result[] = [
                'path' => $path,
                'url'  => asset('storage/' . $path),
                'name' => $name,
            ];
        }

        // Sumber 2: public/uploads/ttd/ (upload langsung, tidak via Storage)
        $publicDir = public_path('uploads/ttd');
        if (is_dir($publicDir)) {
            foreach (glob($publicDir . '/*.{png,jpg,jpeg,webp,gif}', GLOB_BRACE) as $absPath) {
                $name = basename($absPath);
                if (isset($seen[$name])) continue;
                $seen[$name] = true;
                $result[] = [
                    'path' => 'uploads/ttd/' . $name,
                    'url'  => asset('uploads/ttd/' . $name),
                    'name' => $name,
                ];
            }
        }

        return response()->json(array_values($result));
    }

    /**
     * Konversi path gambar ke data URI base64 untuk DomPDF.
     * DomPDF tidak bisa akses file via path biasa, harus embed base64.
     */
    private function imgToBase64(string $path): string
    {
        if (!file_exists($path) || !is_readable($path)) {
            return '';
        }
        $mime = mime_content_type($path) ?: 'image/png';
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }

    /**
     * Resolve path gambar TTD/logo — coba beberapa kemungkinan lokasi.
     * File bisa tersimpan di:
     *   1. storage/app/public/... (via Storage::disk('public'))
     *   2. public/... (upload langsung ke public folder)
     */
    private function resolveFilePath(string $relativePath): string
    {
        if (empty($relativePath)) {
            return '';
        }

        // Kemungkinan 1: via Storage::disk('public') → storage/app/public/
        $storagePath = storage_path('app/public/' . ltrim($relativePath, '/'));
        if (file_exists($storagePath) && is_readable($storagePath)) {
            return $storagePath;
        }

        // Kemungkinan 2: langsung di public/
        $publicPath = public_path(ltrim($relativePath, '/'));
        if (file_exists($publicPath) && is_readable($publicPath)) {
            return $publicPath;
        }

        return '';
    }

    /**
     * Siapkan variabel base64 untuk logo dan TTD agar bisa dipakai di Blade DomPDF.
     */
    private function resolveImageBase64(Invoice $invoice, ?Setting $setting): array
    {
        // Logo: pakai logo dari setting, fallback ke images/icon.png
        $logoPath = '';
        if ($setting?->logo) {
            $logoPath = $this->resolveFilePath($setting->logo);
        }
        if (!$logoPath) {
            $logoPath = public_path('images/icon.png');
        }

        // TTD Staff
        $ttdStaffPath = $invoice->ttd_staff
            ? $this->resolveFilePath($invoice->ttd_staff)
            : '';

        // TTD Direktur
        $ttdDirekturPath = $invoice->ttd_direktur
            ? $this->resolveFilePath($invoice->ttd_direktur)
            : '';

        return [
            'logoSrc'        => $this->imgToBase64($logoPath),
            'ttdStaffSrc'    => $ttdStaffPath    ? $this->imgToBase64($ttdStaffPath)    : '',
            'ttdDirekturSrc' => $ttdDirekturPath ? $this->imgToBase64($ttdDirekturPath) : '',
        ];
    }

    public function exportExcel(Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\InvoiceExport($request->search),
            'Invoice-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * AJAX: Kembalikan grand total invoice (dari computeTotal) untuk auto-fill Summary.
     * GET /admin/invoices/{id}/compute-total
     */
    public function getComputedTotal(string $id)
    {
        $invoice = Invoice::with(['periodes.remaks'])->findOrFail($id);
        return response()->json([
            'grand_total' => $invoice->computeTotal(),
            'ppn'         => floatval($invoice->ppn ?? 0),
            'pph'         => floatval($invoice->pph ?? 0),
        ]);
    }

    public function print($id)
    {
        $invoice = Invoice::with(['periodes.remaks', 'kendaraan', 'kendaraans', 'penawaran.items', 'kontrak', 'penawarans', 'kontraks'])->findOrFail($id);
        $setting = Setting::first();
        
        // DEBUG: Log invoice details
        \Log::info("Invoice ID: {$id}, Customer: {$invoice->customer_name}");
        
        // Cari rental terkait dengan prioritas:
        // 1. Match kendaraan_id yang sama dengan invoice
        // 2. Match customer_name
        // 3. Rental terbaru yang aktif/selesai
        $rental = null;
        
        // Kumpulkan kendaraan_ids dari invoice
        $kendaraanIds = [];
        if ($invoice->kendaraan_id) {
            $kendaraanIds[] = $invoice->kendaraan_id;
        }
        foreach ($invoice->kendaraans as $kendaraan) {
            $kendaraanIds[] = $kendaraan->id;
        }
        $kendaraanIds = array_unique($kendaraanIds);
        
        if (!empty($kendaraanIds) && $invoice->customer_name) {
            // Prioritas 1: Match kendaraan + customer
            $rental = \App\Models\Rental::with('member', 'kendaraan', 'sopir')
                ->whereHas('member', function($q) use ($invoice) {
                    $q->where('nama_pelanggan', $invoice->customer_name);
                })
                ->whereIn('kendaraan_id', $kendaraanIds)
                ->whereIn('status', ['aktif', 'selesai', 'booking'])
                ->orderByRaw("FIELD(status, 'aktif', 'selesai', 'booking')")
                ->orderBy('id', 'desc')
                ->first();
        }
        
        // Fallback: hanya match customer (seperti kode lama)
        if (!$rental && $invoice->customer_name) {
            $rental = \App\Models\Rental::with('member', 'kendaraan', 'sopir')
                ->whereHas('member', function($q) use ($invoice) {
                    $q->where('nama_pelanggan', $invoice->customer_name);
                })
                ->whereIn('status', ['aktif', 'selesai', 'booking'])
                ->orderBy('id', 'desc')
                ->first();
        }
        
        // DEBUG: Log rental details
        if ($rental) {
            \Log::info("Rental found - ID: {$rental->id}, Status: {$rental->status}, Driver: " . ($rental->nama_driver ?? 'NULL') . ", Biaya Driver: " . ($rental->biaya_driver ?? 0));
            \Log::info("Zona: " . ($rental->harga_zona ?? 0) . ", Akomodasi: " . ($rental->harga_akomodasi ?? 0));
            \Log::info("Uang Makan: " . ($rental->uang_makan ?? 0) . ", Bensin: " . ($rental->biaya_bensin ?? 0));
            \Log::info("Tol: " . ($rental->biaya_toll ?? 0) . ", Parkir: " . ($rental->biaya_parkir ?? 0));
        } else {
            \Log::warning("Rental NOT found for customer: {$invoice->customer_name}, Kendaraan IDs: " . implode(',', $kendaraanIds));
        }


        // ✅ FIX: Tampilkan SEMUA periode (bukan hanya periode pertama)
        // Sortir periodes berdasarkan start_date
        $allPeriodes = $invoice->periodes->sortBy('start_date');
        $invoice->setRelation('periodes', $allPeriodes);
        
        // Jika tidak ada periode, generate virtual periode dari kendaraans + kontrak
        if ($allPeriodes->isEmpty()) {
            // Fallback: periodes kosong → generate virtual periode dari kendaraans + kontrak
            $kontrak  = $invoice->kontrak ?? $invoice->kontraks->first();
            $penawaran = $invoice->penawaran ?? $invoice->penawarans->first();

            // Hitung urutan invoice ini dalam kontrak (untuk menentukan periode ke-N)
            $invoiceIdx = 0;
            if ($kontrak) {
                $invoiceIdx = Invoice::where('kontrak_id', $kontrak->id)
                    ->where('id', '<=', $invoice->id)
                    ->count() - 1;
            }

            // Tentukan tanggal mulai periode (perjanjian_pembayaran + N bulan)
            $mulaiBase = $kontrak?->perjanjian_pembayaran
                ? \Carbon\Carbon::parse($kontrak->perjanjian_pembayaran)
                : \Carbon\Carbon::parse($kontrak?->tanggal_kontrak ?? $invoice->invoice_date ?? now());

            $periodeAwal  = $mulaiBase->copy()->addMonths($invoiceIdx);
            $periodeAkhir = $periodeAwal->copy()->addMonth()->subDay();

            // Buat virtual remaks dari kendaraans yang masih aktif di periode ini
            $virtualRemaks = collect();
            if ($penawaran) {
                foreach ($penawaran->items as $item) {
                    if (! $item->kendaraan) continue;

                    // Cek apakah kendaraan masih aktif di periode ini
                    $itemDurasi = (int) ($item->durasi ?? 1);
                    $itemSatuan = strtolower($item->satuan_durasi ?? 'bulan');
                    $itemSelesai = match ($itemSatuan) {
                        'tahun' => $mulaiBase->copy()->addYears($itemDurasi)->subDay(),
                        'hari'  => $mulaiBase->copy()->addDays($itemDurasi)->subDay(),
                        default => $mulaiBase->copy()->addMonths($itemDurasi)->subDay(),
                    };

                    if ($itemSelesai->lt($periodeAwal)) continue; // sudah selesai

                    $virtualRemaks->push((object)[
                        'remaks' => $item->kendaraan->merk . ' ' . $item->kendaraan->nopol,
                        'qty'    => $item->qty ?? 1,
                        'price'  => (float) ($item->price ?? 0),
                    ]);
                }
            }

            // Fallback ke kendaraans invoice jika tidak ada penawaran
            if ($virtualRemaks->isEmpty()) {
                $kendaraanList = $invoice->kendaraans->isNotEmpty()
                    ? $invoice->kendaraans
                    : ($invoice->kendaraan ? collect([$invoice->kendaraan]) : collect());
                foreach ($kendaraanList as $kd) {
                    $virtualRemaks->push((object)[
                        'remaks' => $kd->merk . ' ' . $kd->nopol,
                        'qty'    => 1,
                        'price'  => (float) ($invoice->total ?? 0),
                    ]);
                }
            }

            // Buat virtual periode object
            $virtualPeriode = (object)[
                'periode_awal'  => $periodeAwal->toDateString(),
                'periode_akhir' => $periodeAkhir->toDateString(),
                'remaks'        => $virtualRemaks,
            ];

            $invoice->setRelation('periodes', collect([$virtualPeriode]));
        }

        // Hitung subTotal dari remaks
        $subTotal = 0;
        foreach ($invoice->periodes as $periode) {
            foreach ($periode->remaks as $item) {
                $subTotal += $item->qty * ($item->price ?? 0);
            }
        }

        // Pakai PPN dari $invoice->ppn (persentase per-invoice)
        // agar konsisten dengan kalkulasi di halaman detail (show.blade.php)
        $ppnPct     = floatval($invoice->ppn ?? 0);
        $pphPct     = floatval($invoice->pph ?? 0);
        $ppnNom     = round($subTotal * $ppnPct / 100);
        // PPh hanya pajangan, tidak mengurangi grand total
        $grandTotal = $subTotal + $ppnNom;

        $terbilang = ucwords(trim($this->penyebut((int) $grandTotal))) . ' Rupiah';

        $images = $this->resolveImageBase64($invoice, $setting);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.invoice.print', [
            'invoice'        => $invoice,
            'rental'         => $rental, // Pass rental untuk ambil biaya sopir
            'setting'        => $setting,
            'ppn_pct'        => $ppnPct,
            'pph_pct'        => $pphPct,
            'grand_total'    => $grandTotal,
            'terbilang'      => $terbilang,
            'ttdStaffSrc'    => $images['ttdStaffSrc'],
            'ttdDirekturSrc' => $images['ttdDirekturSrc'],
            'logoSrc'        => $images['logoSrc'],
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

        return $pdf->stream('Invoice-' . $invoice->invoice_no . '.pdf');
    }

    /**
     * Helper terbilang.
     */
    private function penyebut(int $n): string
    {
        $n = abs($n);
        $h = ['','Satu','Dua','Tiga','Empat','Lima','Enam','Tujuh','Delapan','Sembilan','Sepuluh','Sebelas'];
        if ($n < 12)                return ' ' . $h[$n];
        elseif ($n < 20)            return $this->penyebut($n - 10) . ' Belas';
        elseif ($n < 100)           return $this->penyebut(intdiv($n, 10)) . ' Puluh' . $this->penyebut($n % 10);
        elseif ($n < 200)           return ' Seratus' . $this->penyebut($n - 100);
        elseif ($n < 1000)          return $this->penyebut(intdiv($n, 100)) . ' Ratus' . $this->penyebut($n % 100);
        elseif ($n < 2000)          return ' Seribu' . $this->penyebut($n - 1000);
        elseif ($n < 1000000)       return $this->penyebut(intdiv($n, 1000)) . ' Ribu' . $this->penyebut($n % 1000);
        elseif ($n < 1000000000)    return $this->penyebut(intdiv($n, 1000000)) . ' Juta' . $this->penyebut($n % 1000000);
        elseif ($n < 1000000000000) return $this->penyebut(intdiv($n, 1000000000)) . ' Miliar' . $this->penyebut($n % 1000000000);
        return '';
    }

    public function sendEmail($id)
    {
        $invoice = Invoice::with(['periodes.remaks', 'kendaraan', 'kendaraans', 'penawaran', 'kontrak'])->findOrFail($id);
        $setting = Setting::first();

        $toEmails = array_unique(array_filter([
            $invoice->email,
            $setting?->email,
        ]));

        if (empty($toEmails)) {
            return back()->with('error', 'Email tujuan kosong.');
        }

        $images = $this->resolveImageBase64($invoice, $setting);

        try {
            foreach ($toEmails as $email) {
                Mail::to($email)->send(new InvoiceMail($invoice, $setting, $images));
            }

            $invoice->update(['last_email_sent_at' => now()]);

            return back()->with('success', 'Email + PDF berhasil dikirim ke ' . $invoice->customer_name . '.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /* ─────────────────────────────────────────────
       RECALCULATE SUMMARY — dipanggil setelah periodes/remaks selesai disimpan
    ───────────────────────────────────────────── */
    public function recalculateSummary(Request $request, $id)
    {
        $invoice = Invoice::with('periodes.remaks')->findOrFail($id);

        $totalAmount = $invoice->computeTotal();
        if ($totalAmount <= 0) {
            $totalAmount = (float) $invoice->total;
        }

        // ✅ FIX: Prioritas count dari DB periodes, bukan dari request
        // Hitung dari jumlah periodes yang sudah di-attach ke invoice
        $periodeCount = $invoice->periodes->count();
        
        // Fallback: jika belum ada periodes, cek dari request atau default 1
        if ($periodeCount <= 0) {
            $periodeCount = (int) ($request->input('periode_count') ?? 1);
        }
        if ($periodeCount <= 0) $periodeCount = 1;

        $summary = \App\Models\InvSummary::where('invoice_id', $id)->first();
        if ($summary) {
            $summary->update([
                'total_amount'     => $totalAmount,
                'remaining_amount' => max(0, $totalAmount - (float) $summary->paid_amount),
                'periode_count'    => $periodeCount,
            ]);
        }

        // Juga update kolom total di invoice
        $invoice->update(['total' => $totalAmount]);

        return response()->json(['success' => true, 'total' => $totalAmount, 'periode_count' => $periodeCount]);
    }
    public static function computeSummaryTotal(Invoice $invoice): float
    {
        // Load relasi yang dibutuhkan
        if (! $invoice->relationLoaded('penawarans')) {
            $invoice->load('penawarans.items');
        }

        $setting  = Setting::first();
        $ppnPct   = (float) ($setting?->ppn_default ?? 0); // misal 11 = 11%

        $subtotal = 0.0;

        // Kumpulkan semua penawaran yang terkait ke invoice ini
        $penawarans = $invoice->penawarans;

        // Fallback: jika pakai FK lama (penawaran_id tunggal)
        if ($penawarans->isEmpty() && $invoice->penawaran_id) {
            $penawarans = collect([InvPenawaran::with('items')->find($invoice->penawaran_id)]);
        }

        foreach ($penawarans as $penawaran) {
            if (! $penawaran) continue;

            $items = $penawaran->relationLoaded('items')
                ? $penawaran->items
                : $penawaran->items()->get();

            foreach ($items as $item) {
                $price  = (float) ($item->price  ?? 0);
                $qty    = (int)   ($item->qty    ?? 1);
                $durasi = (int)   ($item->durasi ?? 1);
                $satuan = strtolower(trim($item->satuan_durasi ?? 'bulan'));

                // Total per invoice = price × qty untuk 1 periode saja (bukan dikali semua bulan)
                // Setiap invoice mewakili 1 periode pembayaran
                $subtotal += $price * $qty;
            }
        }

        // Jika tidak ada item dari penawaran, fallback ke invoice->total tersimpan
        if ($subtotal <= 0) {
            return (float) $invoice->total;
        }

        $ppnNom = round($subtotal * $ppnPct / 100);
        return $subtotal + $ppnNom;
    }
}
