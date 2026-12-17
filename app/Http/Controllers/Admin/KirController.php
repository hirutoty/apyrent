<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kir;
use App\Models\Kendaraan;
use App\Models\Setting;
use App\Models\KirHistory;
use App\Models\Attachment;
use App\Models\Keuangan;
use App\Models\Bukubesar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KirController extends Controller
{
    /**
     * AJAX: Ambil data pemilik & jenis kendaraan berdasarkan kendaraan_id
     */
    public function getKendaraanDetail($id)
    {
        $kendaraan = Kendaraan::with(['member', 'jenis'])->findOrFail($id);

        return response()->json([
            'nama_pemilik'    => $kendaraan->member->nama ?? '-',
            'jenis_kendaraan' => $kendaraan->jenis->nama_jenis ?? '-',
        ]);
    }

    public function index(Request $request)    {
        $setting = Setting::first();
        // Base64 logo untuk DomPDF
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        $logoSrc  = '';
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        $satuanReminder = $setting->satuan_reminder ?? 'hari';
        $batasReminder  = $setting->batas_reminder  ?? 0;

        $reminder = match ($satuanReminder) {
            'hari'   => $batasReminder,
            'minggu' => $batasReminder * 7,
            'bulan'  => $batasReminder * 30,
            'tahun'  => $batasReminder * 365,
            default  => $batasReminder,
        };

        // Auto-update: record aktif yang masa berlakunya sudah lewat → expired
        Kir::where('status_aktif', 'aktif')
            ->where('masa_berlaku', '<', now()->toDateString())
            ->update(['status_aktif' => 'expired']);

        // Tampilkan KIR yang:
        // - Sudah melewati PO (bukan Pending = menunggu PO approval)
        // - Jika Ditolak: hanya tampilkan yang sudah sampai tahap Pembayaran (punya pembayaran_id)
        $query = Kir::with(['kendaraan', 'attachments'])
            ->whereNotNull('persetujuan')
            ->where('persetujuan', '!=', 'Pending')
            ->where(function ($q) {
                $q->where('persetujuan', '!=', 'Ditolak')
                  ->orWhereNotNull('pembayaran_id'); // Ditolak di Pembayaran → tampilkan
            })
            ->latest();

        // Server-side search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('no_uji', 'like', "%{$s}%")
                  ->orWhereHas('kendaraan', fn($k) =>
                      $k->withTrashed()
                        ->where('nopol', 'like', "%{$s}%")
                        ->orWhere('merk', 'like', "%{$s}%")
                  );
            });
        }

        // Filter persetujuan
        if ($request->filled('persetujuan')) {
            $query->where('persetujuan', $request->persetujuan);
        }
        }

        // Filter status_aktif (aktif / nonaktif / expired)
        if ($request->filled('status_aktif') && in_array($request->status_aktif, ['aktif', 'nonaktif', 'expired'])) {
            $query->where('status_aktif', $request->status_aktif);
        }
        
        // Filter status_uji (backward compatibility - untuk filter jenis uji)
        if ($request->filled('status') && in_array($request->status, ['aktif', 'nonaktif'])) {
            if ($request->status === 'aktif') {
                $query->where('masa_berlaku', '>=', now()->toDateString());
            } else {
                $query->where('masa_berlaku', '<', now()->toDateString());
            }
        }

        // Filter tahun masa berlaku
        if ($request->filled('tahun')) {
            $query->whereYear('masa_berlaku', $request->tahun);
        }

        // Filter bulan masa berlaku (format Y-m dari input type="month")
        if ($request->filled('bulan')) {
            [$y, $m] = array_pad(explode('-', $request->bulan), 2, null);
            if ($y) $query->whereYear('masa_berlaku', $y);
            if ($m) $query->whereMonth('masa_berlaku', $m);
        }

        // Filter hari masa berlaku
        if ($request->filled('hari')) {
            $query->whereDay('masa_berlaku', $request->hari);
        }

        $data = $query->paginate(15)->withQueryString();

        return view('admin.kir.index', [
            'data'      => $data,
            'kendaraan' => Kendaraan::all(),
            'reminder'  => $reminder,
        ]);
    }

    /**
     * Helper: simpan banyak attachment sekaligus.
     *
     * @param  array   $files        Array file dari $request->file(...)
     * @param  int     $relationId   ID record target (kir aktif atau history)
     * @param  string  $relationType Tipe relasi, default 'kir'
     */
    private function simpanAttachments($files, $relationId, $relationType = 'kir', $historyId = null)
    {
        $pathDir = public_path('kir/attachments');
        if (!file_exists($pathDir)) mkdir($pathDir, 0777, true);

        foreach ($files as $file) {
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // ambil data SEBELUM file dipindah
            $originalName = $file->getClientOriginalName();
            $extension    = $file->getClientOriginalExtension();
            $size         = $file->getSize();

            $file->move($pathDir, $filename);

            Attachment::create([
                'relation_type' => $relationType,
                'relation_id'   => $relationId,
                'file_name'     => $originalName,
                'file_path'     => 'kir/attachments/' . $filename,
                'file_type'     => $extension,
                'file_size'     => $size,
            ]);

            if ($historyId) {
                Attachment::create([
                    'relation_type' => $relationType . '_history',
                    'relation_id'   => $historyId,
                    'file_name'     => $originalName,
                    'file_path'     => 'kir/attachments/' . $filename,
                    'file_type'     => $extension,
                    'file_size'     => $size,
                ]);
            }
        }
    }

    public function store(Request $request, \App\Services\PengeluaranInterceptorService $interceptor)
    {
        $isResubmit = $request->filled('edit_purchase_order') || $request->filled('edit_pembayaran');

        // Backend fallback: hitung masa_berlaku dari tanggal_bayar + 6 bulan
        // (jika field kosong karena JS tidak berjalan)
        if (empty($request->masa_berlaku) && $request->filled('tanggal_bayar')) {
            $request->merge([
                'masa_berlaku' => Carbon::parse($request->tanggal_bayar)->addMonths(6)->format('Y-m-d'),
            ]);
        }

        $request->validate([
            'kendaraan_id'       => 'required|exists:kendaraan,id',
            'no_ktp'             => $isResubmit ? 'nullable|string|max:255' : 'required|string|max:255',
            'nama_ktp'           => $isResubmit ? 'nullable|string|max:255' : 'required|string|max:255',
            'lokasi_uji'         => $isResubmit ? 'nullable|string|max:255' : 'required|string|max:255',
            'penguji'            => 'nullable|string|max:255',
            'status_uji'         => $isResubmit ? 'nullable|in:uji berkala,uji pertama' : 'required|in:uji berkala,uji pertama',
            'no_uji'             => $isResubmit ? 'nullable|string|max:255' : 'required|string|max:255',
            'tanggal_bayar'      => $isResubmit ? 'nullable|date' : 'required|date',
            'masa_berlaku'       => $isResubmit ? 'nullable|date' : 'required|date',
            'biaya'              => $isResubmit ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'bukti_attachment'   => $isResubmit ? 'nullable|array' : 'required|array|min:1',
            'bukti_attachment.*' => 'file|max:5120',
        ], [
            'kendaraan_id.required'  => 'Kendaraan wajib dipilih',
            'no_ktp.required'        => 'No KTP wajib diisi',
            'nama_ktp.required'      => 'Nama KTP wajib diisi',
            'lokasi_uji.required'    => 'Lokasi uji wajib diisi',
            'status_uji.required'    => 'Status uji wajib dipilih',
            'status_uji.in'          => 'Status uji tidak valid',
            'no_uji.required'        => 'Nomor uji wajib diisi',
            'tanggal_bayar.required' => 'Tanggal ketentuan bayar wajib diisi',
            'masa_berlaku.required'  => 'Masa berlaku wajib diisi',
            'biaya.required'         => 'Biaya KIR wajib diisi',
            'bukti_attachment.required' => 'Lampiran wajib diupload minimal 1 file',
            'bukti_attachment.min'      => 'Lampiran wajib diupload minimal 1 file',
        ]);

        $kendaraan = Kendaraan::findOrFail($request->kendaraan_id);

        // ── RESUBMIT PO: edit_purchase_order diisi (dari halaman Ajukan Ulang setelah PO ditolak) ──
        if ($request->filled('edit_purchase_order')) {
            $poId = (int) $request->input('edit_purchase_order');

            try {
                $po = \App\Models\PurchaseOrder::findOrFail($poId);

                if ($po->status !== 'Ditolak') {
                    return redirect()
                        ->route('kir.index')
                        ->with('error', 'Purchase Order ini tidak dapat diajukan ulang (status: ' . $po->status . ').');
                }

                $sourceData = $po->source_data ?? [];
                $existingId = $sourceData['existing_record_id'] ?? null;

                // Update record KIR — hanya reset persetujuan, data lain tetap
                if ($existingId) {
                    Kir::where('id', $existingId)->update([
                        'persetujuan' => 'Pending',
                    ]);
                }

                // Update source_data PO — tanpa perubahan data
                $newSourceData = array_merge($sourceData, [
                    'existing_record_id' => $existingId,
                ]);

                $po->update([
                    'source_data'         => $newSourceData,
                    'total_harga'         => $request->biaya,
                    'status'              => 'Pending',
                    'catatan_approval'    => null,
                    'disetujui_oleh'      => null,
                    'tanggal_persetujuan' => null,
                    'can_edit'            => false,
                    'terakhir_diajukan'   => now(),
                ]);

                return redirect()
                    ->route('purchase-order.index', ['status' => 'Pending'])
                    ->with('success', 'KIR berhasil diajukan ulang ke Purchase Order. Menunggu approval Superadmin.');

            } catch (\Exception $e) {
                \Log::error('Error resubmit PO KIR: ' . $e->getMessage());
                return redirect()
                    ->route('kir.ajukan-ulang', $poId)
                    ->withInput()
                    ->with('error', 'Terjadi kesalahan saat mengajukan ulang: ' . $e->getMessage());
            }
        }

        // ── RESUBMIT PEMBAYARAN: edit_pembayaran diisi (dari halaman Ajukan Ulang setelah Pembayaran ditolak) ──
        if ($request->filled('edit_pembayaran')) {
            $pembayaranId = (int) $request->input('edit_pembayaran');

            try {
                $pembayaran = \App\Models\Pembayaran::findOrFail($pembayaranId);

                if (!in_array($pembayaran->status, ['Ditolak', 'Pending'])) {
                    return redirect()
                        ->route('kir.index')
                        ->with('error', 'Pengajuan ini tidak dapat diajukan ulang (status: ' . $pembayaran->status . ').');
                }

                $sourceData = $pembayaran->source_data ?? [];

                $pembayaran->update([
                    'source_data'       => $sourceData,
                    'status'            => 'Diajukan',
                    'can_edit'          => false,
                    'terakhir_diajukan' => now(),
                ]);

                $existingId = $sourceData['existing_record_id'] ?? null;
                if ($existingId) {
                    Kir::where('id', $existingId)->update([
                        'persetujuan' => 'Diajukan ke Pembayaran',
                    ]);
                }

                // Lampiran tidak diupload di sini; upload hanya oleh superadmin saat approve

                return redirect()
                    ->route('kir.index')
                    ->with('success', 'KIR berhasil diajukan ulang ke pembayaran. Menunggu approval Superadmin.');

            } catch (\Exception $e) {
                \Log::error('Error resubmit KIR: ' . $e->getMessage());
                return redirect()
                    ->route('kir.ajukan-ulang', $pembayaranId)
                    ->withInput()
                    ->with('error', 'Terjadi kesalahan saat mengajukan ulang: ' . $e->getMessage());
            }
        }

        $exists = Kir::where('kendaraan_id', $kendaraan->id)
            ->whereIn('persetujuan', ['Pending', 'Diajukan ke Pembayaran', 'Disetujui'])
            ->exists();
        if ($exists) {
            return back()->with('error', 'Kendaraan ' . $kendaraan->nopol . ' sudah memiliki data KIR aktif atau sedang dalam proses approval.');
        }

        try {
            // ===========================================================================
            // NEW FLOW: Kirim ke Purchase Order (bukan langsung Pembayaran)
            // ===========================================================================

            // Step 1: Intercept & prepare data
            $interceptedData = $interceptor->intercept($request, 'kir');

            // Step 2: Create Purchase Order - SPLIT (single item jadi 1 PO)
            $purchaseOrders = $interceptor->saveToPurchaseOrderSplit($interceptedData, 'kir');
            $po = $purchaseOrders[0]; // KIR always single item, so only 1 PO

            // Step 3: Create KIR record IMMEDIATELY with status "Menunggu Approve PO"
            $kir = Kir::create([
                'purchase_order_id' => $po->id,
                'pembayaran_id'     => null,
                'kendaraan_id'      => $request->kendaraan_id,
                'no_ktp'            => $request->no_ktp,
                'nama_ktp'          => $request->nama_ktp,
                'lokasi_uji'        => $request->lokasi_uji,
                'penguji'           => $request->penguji,
                'status_uji'        => $request->status_uji,
                'no_uji'            => $request->no_uji,
                'masa_berlaku'      => $request->masa_berlaku,
                'biaya'             => $request->biaya,
                'tanggal_bayar'     => null, // Will be filled after payment approved
                'tanggal_buat'      => now()->toDateString(),
                'status'            => 'tidak_aktif',
                'status_aktif'      => 'tidak_aktif',      // Will be aktif after payment approved
                'persetujuan'       => 'Menunggu Approve PO', // NEW STATUS
                'tanggal_approval'  => null,
                'nama_rekening'     => $request->nama_rekening,
                'nama_bank'         => $request->nama_bank,
                'no_rekening'       => $request->no_rekening,
            ]);

            // Step 4: Save attachments to DB
            if ($request->hasFile('bukti_attachment')) {
                $this->simpanAttachments($request->file('bukti_attachment'), $kir->id);
            }

            // Step 5: Inject attachments to PO source_data for display
            $sourceData = $po->source_data;
            $sourceData['existing_record_id'] = $kir->id; // Keep for backward compat
            
            $dbAttachments = \App\Models\Attachment::where('relation_type', 'kir')
                ->where('relation_id', $kir->id)
                ->get();
            if ($dbAttachments->isNotEmpty()) {
                $sourceData['temp_files']['attachments'] = $dbAttachments->map(fn($att) => [
                    'original_name' => $att->file_name,
                    'path'          => $att->file_path,
                    'public_url'    => asset($att->file_path),
                    'size'          => $att->file_size,
                    'extension'     => $att->file_type,
                ])->toArray();
            }
            
            // Step 6: Update PO with linked_record reference (bi-directional)
            $po->update([
                'source_data'        => $sourceData,
                'linked_record_id'   => $kir->id,
                'linked_record_type' => 'kir',
            ]);

            return redirect()
                ->route('kir.index')
                ->with('success', 'Data KIR berhasil dibuat. Status: Menunggu Approve PO dari Superadmin.');

        } catch (\Exception $e) {
            \Log::error('Error store KIR: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
        }
    }

    /**
     * Halaman ajukan ulang KIR yang ditolak (dedicated page)
     * Handles both: PO ditolak dan Pembayaran ditolak
     */
    /**
     * AJAX: Load data KIR untuk pre-fill modal Ajukan Ulang
     */
    public function resubmitData($id)
    {
        try {
            $kir = Kir::with(['kendaraan', 'attachments'])->findOrFail($id);

            if ($kir->persetujuan !== 'Ditolak' || !$kir->pembayaran_id) {
                return response()->json(['success' => false, 'message' => 'Record ini tidak dapat diajukan ulang.'], 422);
            }

            $pembayaran = \App\Models\Pembayaran::find($kir->pembayaran_id);
            $catatan    = $pembayaran?->catatan ?? $pembayaran?->keterangan ?? null;

            // Ambil nama lampiran pertama jika ada (untuk ditampilkan di modal)
            $lampiranNama = $kir->attachments->first()?->file_name ?? null;

            return response()->json([
                'success'       => true,
                'id'            => $kir->id,
                'pembayaran_id' => $kir->pembayaran_id,
                'kendaraan'     => ($kir->kendaraan->nopol ?? '-') . ' — ' . ($kir->kendaraan->merk ?? ''),
                'no_kir'        => $kir->no_uji,   // field di form pakai no_kir
                'no_uji'        => $kir->no_uji,
                'tanggal_bayar' => $kir->tanggal_bayar ? \Carbon\Carbon::parse($kir->tanggal_bayar)->format('Y-m-d') : null,
                'masa_berlaku'  => $kir->masa_berlaku  ? \Carbon\Carbon::parse($kir->masa_berlaku)->format('Y-m-d')  : null,
                'biaya'         => $kir->biaya,
                'lokasi_uji'    => $kir->lokasi_uji,
                'penguji'       => $kir->penguji,
                'nama_bank'     => $kir->nama_bank     ?? null,
                'no_rekening'   => $kir->no_rekening   ?? null,
                'nama_pemilik'  => $kir->nama_rekening ?? null,  // field di form pakai nama_pemilik
                'nama_rekening' => $kir->nama_rekening ?? null,
                'lampiran'      => $lampiranNama,
                'catatan_penolakan' => $catatan,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Submit Ajukan Ulang KIR dari modal
     */
    public function resubmitSubmit(Request $request, $id)
    {
        try {
            $kir = Kir::findOrFail($id);

            if ($kir->persetujuan !== 'Ditolak' || !$kir->pembayaran_id) {
                return response()->json(['success' => false, 'message' => 'Record ini tidak dapat diajukan ulang.'], 422);
            }

            // ✅ FASE 1 FIX: Strip format rupiah dari biaya
            $biayaClean = (int) str_replace([',', '.'], '', $request->biaya);

            $request->validate([
                'tanggal_bayar' => 'required|date',
                'masa_berlaku'  => 'required|date',
                'biaya'         => 'required|numeric|min:0',
            ]);

            // Update record KIR
            $kir->update([
                'no_uji'        => $request->no_uji        ?? $kir->no_uji,
                'tanggal_bayar' => $request->tanggal_bayar,
                'masa_berlaku'  => $request->masa_berlaku,
                'biaya'         => $biayaClean, // ✅ gunakan cleaned value
                'lokasi_uji'    => $request->lokasi_uji    ?? $kir->lokasi_uji,
                'penguji'       => $request->penguji       ?? $kir->penguji,
                'persetujuan'   => 'Diajukan ke Pembayaran',
            ]);

            // Simpan lampiran baru (akumulatif)
            if ($request->hasFile('lampiran')) {
                $this->simpanAttachments($request->file('lampiran'), $kir->id);
            }

            // Reset Pembayaran ke Diajukan
            $pembayaran = \App\Models\Pembayaran::find($kir->pembayaran_id);
            if ($pembayaran) {
                // Update source_data dengan auto-sync nominal
                $pembayaran->updateSourceDataWithSync([
                    'no_uji'        => $request->no_uji        ?? $kir->no_uji,
                    'tanggal_bayar' => $request->tanggal_bayar,
                    'masa_berlaku'  => $request->masa_berlaku,
                    'biaya'         => $biayaClean, // ✅ gunakan cleaned value
                    'lokasi_uji'    => $request->lokasi_uji    ?? $kir->lokasi_uji,
                    'penguji'       => $request->penguji       ?? $kir->penguji,
                    'nama_bank'     => $request->nama_bank     ?? $kir->nama_bank,
                    'no_rekening'   => $request->no_rekening   ?? $kir->no_rekening,
                    'nama_rekening' => $request->nama_rekening ?? $kir->nama_rekening,
                ]);
                
                // Update status dan metadata
                $pembayaran->nama_bank         = $request->nama_bank     ?? $pembayaran->nama_bank;
                $pembayaran->no_rekening       = $request->no_rekening   ?? $pembayaran->no_rekening;
                $pembayaran->nama_rekening     = $request->nama_rekening ?? $pembayaran->nama_rekening;
                $pembayaran->status            = 'Diajukan';
                $pembayaran->can_edit          = false;
                $pembayaran->terakhir_diajukan = now();
                $pembayaran->save();

                // Update PO terkait jika ada (agar nominal di PO juga ikut berubah)
                $po = \App\Models\PurchaseOrder::where('source_type', 'kir')
                    ->where(function ($q) use ($kir) {
                        $q->whereJsonContains('source_data->existing_record_id', $kir->id)
                          ->orWhere('source_data->existing_record_id', (string) $kir->id);
                    })
                    ->first();
                if ($po) {
                    $poSourceData = $po->source_data ?? [];
                    $poSourceData = array_merge($poSourceData, [
                        'biaya'         => $biayaClean, // ✅ gunakan cleaned value
                        'tanggal_bayar' => $request->tanggal_bayar,
                        'masa_berlaku'  => $request->masa_berlaku,
                        'nama_bank'     => $request->nama_bank     ?? ($poSourceData['nama_bank'] ?? null),
                        'no_rekening'   => $request->no_rekening   ?? ($poSourceData['no_rekening'] ?? null),
                        'nama_rekening' => $request->nama_rekening ?? ($poSourceData['nama_rekening'] ?? null),
                    ]);
                    $po->update([
                        'source_data' => $poSourceData,
                        'total_harga' => $biayaClean, // ✅ gunakan cleaned value
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'KIR berhasil diajukan ulang. Menunggu approval.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => implode(' ', array_merge(...array_values($e->errors())))], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function ajukanUlangForm($id)
    {
        $pembayaran = \App\Models\Pembayaran::find($id);
        $isPo = false;
        $po   = null;

        if (!$pembayaran) {
            $po   = \App\Models\PurchaseOrder::find($id);
            $isPo = true;
        }

        if (!$pembayaran && !$po) {
            return redirect()->route('kir.index')->with('error', 'Data tidak ditemukan.');
        }

        if ($isPo) {
            if ($po->status !== 'Ditolak') {
                return redirect()->route('kir.index')->with('error', 'Hanya pengajuan yang ditolak yang dapat diedit.');
            }
            $sourceData      = $po->source_data ?? [];
            $existingId      = $sourceData['existing_record_id'] ?? null;
            $kir             = $existingId ? Kir::with(['kendaraan', 'attachments'])->findOrFail($existingId) : null;
            $rejectionReason = $po->catatan_approval ?? null;
            $editPoId        = $po->id;
            $editPembayaranId = null;
        } else {
            if ($pembayaran->status !== 'Ditolak') {
                return redirect()->route('kir.index')->with('error', 'Hanya pengajuan yang ditolak yang dapat diedit.');
            }
            $sourceData      = $pembayaran->source_data ?? [];
            $existingId      = $sourceData['existing_record_id'] ?? null;
            $kir             = $existingId ? Kir::with(['kendaraan', 'attachments'])->findOrFail($existingId) : null;
            $rejectionReason = $pembayaran->latestApproval?->catatan ?? null;
            $editPoId        = null;
            $editPembayaranId = $pembayaran->id;
        }

        if (!$kir) {
            return redirect()->route('kir.index')->with('error', 'Data KIR tidak ditemukan.');
        }

        $kendaraan = Kendaraan::all();

        return view('admin.kir.ajukan-ulang', compact(
            'kir',
            'editPoId',
            'editPembayaranId',
            'rejectionReason',
            'kendaraan'
        ));
    }


    /**
     * Update hanya status_uji
     */
    public function updateStatusUji(Request $request, $id)
    {
        $request->validate([
            'status_uji' => 'required|in:uji berkala,uji pertama',
        ], [
            'status_uji.required' => 'Status uji wajib dipilih',
            'status_uji.in'       => 'Status uji tidak valid',
        ]);

        $kir = Kir::findOrFail($id);
        $kir->update(['status_uji' => $request->status_uji]);

        return back()->with('success', 'Status uji berhasil diperbarui');
    }

    public function update(Request $request, $id)
    {
        $kir = Kir::findOrFail($id);

        $request->validate([
            'biaya'       => 'required|numeric|min:0',
            'nama_bank'   => 'nullable|string|max:255',
            'no_rekening' => 'nullable|string|max:100',
        ]);

        $kir->update([
            'biaya'         => $request->biaya,
            'nama_rekening' => $request->nama_rekening,
            'nama_bank'     => $request->nama_bank,
            'no_rekening'   => $request->no_rekening,
        ]);

        return back()->with('success', 'Data KIR berhasil diupdate');
    }

    public function destroy($id)
    {
        $kir = Kir::findOrFail($id);

        if ($kir->image && file_exists(public_path($kir->image))) {
            unlink(public_path($kir->image));
        }

        // hapus semua file attachment terkait
        foreach ($kir->attachments as $att) {
            if (file_exists(public_path($att->file_path))) {
                unlink(public_path($att->file_path));
            }
            $att->delete();
        }

        $kir->delete();

        return back()->with(
            'success',
            'Data KIR berhasil dihapus'
        );
    }

    /**
     * Hapus 1 attachment tertentu
     */
    public function destroyAttachment($id)
    {
        $attachment = Attachment::where('relation_type', 'kir')->findOrFail($id);

        if (file_exists(public_path($attachment->file_path))) {
            unlink(public_path($attachment->file_path));
        }

        $attachment->delete();

        return back()->with('success', 'Lampiran berhasil dihapus');
    }




    /**
     * AJAX: detail per record KIR + chart perpanjangan Jan-Des
     */
    public function detail(Request $request, $id)
    {
        $kir   = Kir::with(['kendaraan','attachments'])->findOrFail($id);
        $tahun = (int) $request->input('tahun', now()->year);

        $histories = KirHistory::where('kir_id', $id)
            ->orderBy('diperpanjang_pada', 'desc')
            ->get()
            ->map(fn($h) => [
                'id'               => $h->id,
                'no_uji'           => $h->no_uji,
                'biaya'            => $h->biaya,
                'masa_berlaku'     => $h->masa_berlaku ? \Carbon\Carbon::parse($h->masa_berlaku)->format('d M Y') : '-',
                'tanggal_bayar'    => isset($h->tanggal_bayar) ? \Carbon\Carbon::parse($h->tanggal_bayar)->format('d M Y') : '-',
                'image'            => $h->image ? asset($h->image) : null,
                'diperpanjang_pada'=> $h->diperpanjang_pada ? \Carbon\Carbon::parse($h->diperpanjang_pada)->format('d M Y') : '-',
            ]);

        $bulanLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
        $chartData   = [];
        for ($b = 1; $b <= 12; $b++) {
            $chartData[] = (float) KirHistory::where('kir_id', $id)
                ->whereYear('diperpanjang_pada', $tahun)
                ->whereMonth('diperpanjang_pada', $b)
                ->sum('biaya');
        }

        $availableYears = KirHistory::where('kir_id', $id)
            ->selectRaw('YEAR(diperpanjang_pada) as yr')
            ->whereNotNull('diperpanjang_pada')
            ->distinct()
            ->orderBy('yr', 'desc')
            ->pluck('yr');

        return response()->json([
            'success' => true,
            'record'  => [
                'id'          => $kir->id,
                'nopol'       => $kir->kendaraan->nopol ?? '-',
                'merk'        => $kir->kendaraan->merk ?? '-',
                'no_uji'      => $kir->no_uji,
                'no_ktp'      => $kir->no_ktp,
                'nama_ktp'    => $kir->nama_ktp,
                'lokasi_uji'  => $kir->lokasi_uji,
                'penguji'     => $kir->penguji,
                'status_uji'  => $kir->status_uji,
                'biaya'       => $kir->biaya,
                'masa_berlaku'=> $kir->masa_berlaku ? \Carbon\Carbon::parse($kir->masa_berlaku)->format('d M Y') : '-',
                'tanggal_bayar'=> $kir->tanggal_bayar ? \Carbon\Carbon::parse($kir->tanggal_bayar)->format('d M Y') : '-',
                'image'       => $kir->image ? asset($kir->image) : null,
            ],
            'histories'       => $histories,
            'chart'           => [
                'labels' => $bulanLabels,
                'data'   => $chartData,
                'tahun'  => $tahun,
            ],
            'available_years' => $availableYears,
        ]);
    }

    public function pdf(Request $request)
    {
        $search = $request->search;

        $data = Kir::with(['kendaraan', 'attachments'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('kendaraan', function ($q) use ($search) {
                    $q->where('nopol', 'like', "%$search%")
                        ->orWhere('merk', 'like', "%$search%");
                })
                    ->orWhere('no_uji', 'like', "%$search%");
            })
            ->get();

        $setting = Setting::first();
        // Base64 logo untuk DomPDF
        $logoPath = $setting?->logo ? public_path($setting->logo) : public_path('images/icon.png');
        $logoSrc  = '';
        if (file_exists($logoPath)) {
            $mime    = mime_content_type($logoPath) ?: 'image/png';
            $logoSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('admin.kir.pdf', compact('data', 'search', 'setting', 'logoSrc'));

        return $pdf->stream('data-kir.pdf');
    }

    public function perpanjang(Request $request, $id, \App\Services\PengeluaranInterceptorService $interceptor)
    {
        $request->validate([
            'no_uji'             => 'required',
            'biaya'              => 'required|numeric|min:0',
            'tanggal_bayar'      => 'nullable|date',
            'image'              => 'nullable|file|max:5120',
            'bukti_attachment'   => 'nullable|array',
            'bukti_attachment.*' => 'file|max:5120',
            'nama_bank'          => 'nullable|string|max:255',
            'no_rekening'        => 'nullable|string|max:100',
            'nama_pemilik'       => 'nullable|string|max:255',
            'informasi'          => 'nullable|string',
        ]);

        $kir = Kir::findOrFail($id);

        // Cek: masa berlaku masih > 30 hari ke depan, perpanjangan belum diperlukan
        if ($kir->masa_berlaku && Carbon::parse($kir->masa_berlaku)->diffInDays(now(), false) < -30) {
            return back()->with('error', 'Masa berlaku KIR masih panjang (> 30 hari), perpanjangan belum diperlukan.');
        }

        // ===========================================================================
        // APPROVAL WORKFLOW: Perpanjang melalui Pembayaran untuk approval
        // ===========================================================================
        
        try {
            // ✅ FASE 1 FIX: Strip format rupiah (koma) dari input biaya sebelum dikirim ke service
            $request->merge([
                'biaya' => (int) str_replace([',', '.'], '', $request->biaya)
            ]);
            
            $pembayaran = $interceptor->perpanjangViaPembayaran($request, 'kir', $kir);
            
            return redirect()
                ->route('kir.index')
                ->with('success', 'Pengajuan perpanjangan KIR berhasil dikirim. Menunggu approval dari Superadmin.');
                
        } catch (\Exception $e) {
            \Log::error('Error perpanjang KIR via Pembayaran: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengajukan perpanjangan. Silakan coba lagi.');
        }
    }
}