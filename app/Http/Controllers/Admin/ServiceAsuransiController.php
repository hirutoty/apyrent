<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceAsuransi;
use App\Models\Kendaraan;
use App\Models\Asuransi;
use App\Models\JenisAsuransi;
use App\Models\PurchaseOrder;

class ServiceAsuransiController extends Controller
{
    public function index(Request $request)
    {
        // Tampilkan hanya yang sudah melewati PO (bukan Pending di PO)
        // Sama dengan logika GpsKendaraanController::index()
        // PERBAIKAN: Data lama (persetujuan = NULL) juga ditampilkan sebagai "Disetujui" (approved by default)
        $query = ServiceAsuransi::with(['kendaraan', 'jenisAsuransi', 'kejadians', 'pembayaran.approvals', 'pembayaran.latestApproval'])
            ->where(function ($q) {
                // Data baru: sudah melewati PO (bukan Pending)
                $q->where(function ($q2) {
                    $q2->whereNotNull('persetujuan')
                       ->where('persetujuan', '!=', 'Pending')
                       ->where(function ($q3) {
                           $q3->whereNotIn('persetujuan', ['Ditolak', 'Ditolak Pembayaran'])
                              ->orWhereNotNull('pembayaran_id'); // Ditolak di Pembayaran → tampilkan
                       });
                })
                // Data lama: persetujuan NULL (langsung approved tanpa PO)
                ->orWhereNull('persetujuan');
            })
            ->latest();

        // Filter pencarian: nopol atau merk kendaraan
        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('kendaraan', function ($q) use ($s) {
                $q->where('nopol', 'like', "%{$s}%")
                  ->orWhere('merk', 'like', "%{$s}%");
            });
        }

        // Filter status - BEFORE grouping untuk filter by individual record status
        $statusFilter = null;
        if ($request->filled('status') && in_array($request->status, ['bermasalah', 'selesai', 'tidak_aktif'])) {
            $statusFilter = $request->status;
            $query->where('status', $statusFilter);
        }

        // Fetch all matching records (belum paginate)
        $allRecords = $query->get();

        // ── GROUP BY: kendaraan_id + nama_asuransi + jenis_asuransi_id ──────
        $grouped = $allRecords->groupBy(function ($item) {
            return implode('|', [
                $item->kendaraan_id,
                $item->nama_asuransi ?? '',
                $item->jenis_asuransi_id ?? '',
            ]);
        });

        // ── MERGE: Aggregate kejadians, status priority, etc ─────────────────
        $mergedData = $grouped->map(function ($group) {
            // Ambil record pertama sebagai base (latest)
            $base = $group->first();
            
            // Aggregate semua kejadian dari semua records dalam group
            $allKejadians = $group->flatMap(fn($record) => $record->kejadians);
            
            // Status priority: bermasalah > tidak_aktif > selesai
            $hasBermasalah = $group->contains('status', 'bermasalah');
            $hasTidakAktif = $group->contains('status', 'tidak_aktif');
            $mergedStatus  = $hasBermasalah ? 'bermasalah' : ($hasTidakAktif ? 'tidak_aktif' : 'selesai');
            
            // Persetujuan: priority Disetujui > Diajukan ke Pembayaran > others
            $persetujuanList = $group->pluck('persetujuan')->filter()->unique();
            $mergedPersetujuan = $persetujuanList->contains('Disetujui') 
                ? 'Disetujui' 
                : ($persetujuanList->contains('Diajukan ke Pembayaran') ? 'Diajukan ke Pembayaran' : $base->persetujuan);
            
            // Create merged object (use base as template, override with merged data)
            $merged = clone $base;
            $merged->status = $mergedStatus;
            $merged->persetujuan = $mergedPersetujuan;
            
            // Replace kejadians relation with merged collection
            $merged->setRelation('kejadians', $allKejadians);
            
            // Store original records for per-kejadian actions (disimpan sebagai custom attribute)
            $merged->original_records = $group;
            
            return $merged;
        })->values(); // Reset keys to 0,1,2...

        // ── PAGINATION: Manual pagination after grouping ──────────────────────
        $perPage     = 15;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $currentItems = $mergedData->slice(($currentPage - 1) * $perPage, $perPage)->values();
        
        $data = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $mergedData->count(),
            $perPage,
            $currentPage,
            [
                'path'  => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        // Hitung jumlah & total nominal pengajuan yang ditolak di level PO
        $poDitolak     = PurchaseOrder::where('source_type', 'service_asuransi')
            ->where('status', 'Ditolak')
            ->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(total_harga), 0) as total')
            ->first();
        $jumlahDitolak = $poDitolak->jumlah ?? 0;
        $biayaDitolak  = $poDitolak->total  ?? 0;

        $kendaraan     = Kendaraan::orderBy('merk')->get();
        $asuransi      = Asuransi::orderBy('nama_asuransi')->get();
        $jenisAsuransi = JenisAsuransi::orderBy('nama_jenis')->get();

        return view('admin.service.service_asuransi', compact('data', 'kendaraan', 'asuransi', 'jenisAsuransi', 'jumlahDitolak', 'biayaDitolak'));
    }

    /**
     * AJAX: ambil kilometer_sekarang dari kendaraan
     */
    public function getKendaraanData($id)
    {
        $k = Kendaraan::findOrFail($id);
        return response()->json([
            'kilometer_sekarang' => $k->kilometer_sekarang ?? 0,
            'nopol'              => $k->nopol,
            'merk'               => $k->merk,
        ]);
    }

    public function store(Request $request, \App\Services\PengeluaranInterceptorService $interceptor)
    {
        $request->validate([
            'kendaraan_id'                  => 'required|exists:kendaraan,id',
            'nama_asuransi'                 => 'nullable|string|max:255',
            'jenis_asuransi_id'             => 'nullable|exists:jenis_asuransi,id',
            'kilometer'                     => 'required|numeric',
            'biaya'                         => 'nullable|numeric',
            'kejadians'                     => 'required|array|min:1',
            'kejadians.*.nama_kejadian'     => 'required|string|max:255',
            'kejadians.*.tanggal'           => 'required|date',
            'kejadians.*.periode_mulai'     => 'nullable|date',
            'kejadians.*.periode_selesai'   => 'nullable|date|after_or_equal:kejadians.*.periode_mulai',
            'kejadians.*.biaya'             => 'nullable|integer|min:0',
            'kejadians.*.lampiran'          => 'required|array|min:1',
            'kejadians.*.lampiran.*'        => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        try {
            // Buat slug keterangan otomatis: servis asuransi-nopol
            $kendaraan = Kendaraan::findOrFail($request->kendaraan_id);
            $nopol     = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $kendaraan->nopol));
            $keterangan = 'servis asuransi-' . $kendaraan->nopol;

            // ── Check if this is a resubmit (from rejected PO) ──────────────
            if ($request->filled('edit_purchase_order')) {
                $poId            = $request->input('edit_purchase_order');
                $approvalService = app(\App\Services\PurchaseOrderApprovalService::class);
                $po = PurchaseOrder::findOrFail($poId);
                $po = $approvalService->resubmit($po, $request->all(), $request);

                return redirect()
                    ->route('service-asuransi.index')
                    ->with('success', 'Service asuransi berhasil diajukan ulang. Menunggu approval Superadmin.');
            }

            // ── Step 1: Intercept data ───────────────────────────────────────
            // Inject keterangan ke request sebelum intercept
            $request->merge(['keterangan' => $keterangan]);
            $interceptedData = $interceptor->intercept($request, 'service_asuransi');

            // ── Step 2: Save ke Purchase Order - SPLIT per kejadian (1 kejadian = 1 PO)
            $purchaseOrders = $interceptor->saveToPurchaseOrderSplit($interceptedData, 'service_asuransi');

            // ── Step 3: Create ServiceAsuransi records IMMEDIATELY with status "Menunggu Approve PO"
            $createdRecords = [];
            
            foreach ($purchaseOrders as $index => $po) {
                // Extract single kejadian from source_data
                $kejadianData = $po->source_data['kejadians'][0] ?? null;
                
                if (!$kejadianData) {
                    throw new \Exception("Kejadian data tidak ditemukan di PO {$po->po_id}");
                }
                
                // Create ServiceAsuransi record immediately
                $serviceAsuransi = ServiceAsuransi::create([
                    'purchase_order_id' => $po->id,
                    'kendaraan_id'      => $request->kendaraan_id,
                    'nama_asuransi'     => $kejadianData['nama_kejadian'] ?? 'Service Asuransi',
                    'jenis_asuransi_id' => $request->jenis_asuransi_id ?? null,
                    'tanggal_service'   => $kejadianData['tanggal'] ?? now()->toDateString(),
                    'periode_mulai'     => $kejadianData['periode_mulai'] ?? null,
                    'periode_selesai'   => $kejadianData['periode_selesai'] ?? null,
                    'kilometer'         => $request->kilometer ?? 0,
                    'biaya'             => $kejadianData['biaya'] ?? 0,
                    'keterangan'        => $keterangan,
                    'status'            => 'tidak_aktif', // Will be aktif after payment approved
                    'persetujuan'       => 'Menunggu Approve PO', // NEW STATUS
                ]);
                
                $createdRecords[] = $serviceAsuransi;
                
                // ── Step 4: Upload lampiran per-kejadian ke temp storage ─────────
                $lampiranPaths = [];
                $fileKey = "kejadians.{$index}.lampiran";
                if ($request->hasFile($fileKey)) {
                    $files = $request->file($fileKey);
                    if (!is_array($files)) $files = [$files];
                    foreach ($files as $li => $file) {
                        if (!$file->isValid()) continue;
                        $ts         = time();
                        $storedName = "{$ts}_{$index}_{$li}_{$file->getClientOriginalName()}";
                        $tempDir    = "purchase_order/temp/{$po->id}/kejadians/0"; // Always 0 since split
                        $path       = $file->storeAs($tempDir, $storedName, 'public');
                        $lampiranPaths[] = [
                            'path'          => $path,
                            'original_name' => $file->getClientOriginalName(),
                            'size'          => $file->getSize(),
                            'extension'     => $file->getClientOriginalExtension(),
                        ];
                    }
                }
                
                // ── Step 5: Update PO source_data with files and linked_record ─────
                $sourceData = $po->source_data;
                $sourceData['kejadians'][0]['lampiran'] = $lampiranPaths;
                $sourceData['keterangan'] = $keterangan;
                
                $po->update([
                    'source_data'        => $sourceData,
                    'linked_record_id'   => $serviceAsuransi->id,
                    'linked_record_type' => 'service_asuransi',
                ]);
            }

            $recordCount = count($createdRecords);
            $poCount = count($purchaseOrders);
            
            return redirect()
                ->route('service-asuransi.index')
                ->with('success', "Berhasil membuat {$recordCount} Service Asuransi dan {$poCount} Purchase Order. Status: Menunggu Approve PO dari Superadmin.");

        } catch (\Exception $e) {
            \Log::error('Error service asuransi store: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat mengajukan. Silakan coba lagi.');
        }
    }

    public function update(Request $request, $id)
    {
        $data = ServiceAsuransi::findOrFail($id);

        $request->validate([
            'kendaraan_id'                  => 'required|exists:kendaraan,id',
            'nama_asuransi'                 => 'nullable|string|max:255',
            'jenis_asuransi_id'             => 'nullable|exists:jenis_asuransi,id',
            'kilometer'                     => 'required|numeric',
            'kejadians'                     => 'required|array|min:1',
            'kejadians.*.nama_kejadian'     => 'required|string|max:255',
            'kejadians.*.tanggal'           => 'required|date',
            'kejadians.*.periode_mulai'     => 'nullable|date',
            'kejadians.*.periode_selesai'   => 'nullable|date|after_or_equal:kejadians.*.periode_mulai',
            'kejadians.*.biaya'             => 'nullable|integer|min:0',
        ]);

        try {
            // Regenerate keterangan slug jika kendaraan berubah
            $kendaraan  = Kendaraan::findOrFail($request->kendaraan_id);
            $keterangan = 'servis asuransi-' . $kendaraan->nopol;

            // Hitung total biaya dari kejadian
            $biayaTotal = 0;
            foreach (($request->kejadians ?? []) as $kej) {
                $biayaTotal += (int) ($kej['biaya'] ?? 0);
            }

            // Update service asuransi header
            $data->update([
                'kendaraan_id'      => $request->kendaraan_id,
                'nama_asuransi'     => $request->nama_asuransi ?: null,
                'jenis_asuransi_id' => $request->jenis_asuransi_id ?: null,
                'kilometer'         => $request->kilometer,
                'biaya'             => $biayaTotal,
                'keterangan'        => $keterangan,
            ]);

            // Delete existing kejadians
            \App\Models\ServiceAsuransiKejadian::where('service_asuransi_id', $id)->delete();

            // Recreate kejadians with new data
            foreach ($request->kejadians as $idx => $kej) {
                $lampiranPaths = [];

                // Handle existing lampiran (lampiran_lama)
                if (!empty($kej['lampiran_lama'])) {
                    foreach ($kej['lampiran_lama'] as $lf) {
                        if (!empty($lf['path'])) {
                            $lampiranPaths[] = [
                                'path'          => $lf['path'],
                                'original_name' => $lf['original_name'] ?? basename($lf['path']),
                                'extension'     => $lf['extension'] ?? pathinfo($lf['path'], PATHINFO_EXTENSION),
                                'size'          => (int)($lf['size'] ?? 0),
                            ];
                        }
                    }
                }

                // Handle new uploaded lampiran
                $fileKey = "kejadians.{$idx}.lampiran";
                if ($request->hasFile($fileKey)) {
                    $files = $request->file($fileKey);
                    if (!is_array($files)) $files = [$files];
                    foreach ($files as $file) {
                        if (!$file->isValid()) continue;
                        $path = $file->store('service-asuransi-kejadian', 'public');
                        $lampiranPaths[] = [
                            'path'          => $path,
                            'original_name' => $file->getClientOriginalName(),
                            'size'          => $file->getSize(),
                            'extension'     => $file->getClientOriginalExtension(),
                        ];
                    }
                }

                // Create kejadian with tanggal, periode, and updated lampiran
                \App\Models\ServiceAsuransiKejadian::create([
                    'service_asuransi_id' => $id,
                    'nama_kejadian'       => $kej['nama_kejadian'],
                    'biaya'               => (int)($kej['biaya'] ?? 0),
                    'tanggal'             => $kej['tanggal'],
                    'periode_mulai'       => $kej['periode_mulai'] ?? null,
                    'periode_selesai'     => $kej['periode_selesai'] ?? null,
                    'lampiran'            => !empty($lampiranPaths) ? $lampiranPaths : null,
                    'status'              => $kej['status'] ?? 'diajukan',
                ]);
            }

            return back()->with('success', 'Data berhasil diupdate');

        } catch (\Exception $e) {
            \Log::error('Error updating service asuransi: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat mengupdate. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        $data = ServiceAsuransi::findOrFail($id);

        foreach ($this->normalizeFileArray($data->getRawOriginal('bukti')) as $f) {
            $path = is_array($f) ? ($f['path'] ?? '') : $f;
            if ($path && file_exists(public_path($path))) unlink(public_path($path));
        }

        foreach ($this->normalizeFileArray($data->getRawOriginal('attachment')) as $f) {
            $path = is_array($f) ? ($f['path'] ?? '') : $f;
            if ($path && file_exists(public_path($path))) unlink(public_path($path));
        }

        $data->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    public function deleteBukti(Request $request, $id)
    {
        $request->validate(['file_path' => 'required|string']);

        $data = ServiceAsuransi::findOrFail($id);
        $path = $request->file_path;

        $buktiList = array_values(array_filter(
            $this->normalizeFileArray($data->getRawOriginal('bukti')),
            fn($f) => (is_array($f) ? ($f['path'] ?? '') : $f) !== $path
        ));

        if ($path && file_exists(public_path($path))) unlink(public_path($path));

        $data->update(['bukti' => !empty($buktiList) ? $buktiList : null]);

        return back()->with('success', 'File bukti berhasil dihapus');
    }

    public function deleteAttachment(Request $request, $id)
    {
        $request->validate(['file_path' => 'required|string']);

        $data = ServiceAsuransi::findOrFail($id);
        $path = $request->file_path;

        $attachmentList = array_values(array_filter(
            $this->normalizeFileArray($data->getRawOriginal('attachment')),
            fn($f) => (is_array($f) ? ($f['path'] ?? '') : $f) !== $path
        ));

        if ($path && file_exists(public_path($path))) unlink(public_path($path));

        $data->update(['attachment' => !empty($attachmentList) ? $attachmentList : null]);

        return back()->with('success', 'File attachment berhasil dihapus');
    }

    /**
     * AJAX: load data service asuransi untuk modal ajukan ulang (dari halaman Pembayaran)
     * GET: /admin/service-asuransi/{id}/ajukan-ulang (via POST untuk AJAX load)
     */
    public function ajukanUlang(Request $request, $id)
    {
        $data = ServiceAsuransi::with(['kendaraan', 'jenisAsuransi', 'kejadians'])->findOrFail($id);

        // Harus status Ditolak/Ditolak Pembayaran dan punya pembayaran
        if (!in_array($data->persetujuan, ['Ditolak', 'Ditolak Pembayaran']) || !$data->pembayaran_id) {
            return response()->json(['success' => false, 'message' => 'Record ini tidak dapat diajukan ulang.'], 422);
        }

        $pembayaran = \App\Models\Pembayaran::with('latestApproval')->find($data->pembayaran_id);
        $catatan    = $pembayaran?->latestApproval?->catatan ?? $pembayaran?->catatan ?? null;

        // Kumpulkan lampiran lama per kejadian dari source_data pembayaran
        $sourceData = $pembayaran ? ($pembayaran->source_data ?? []) : [];
        $tempFiles  = $sourceData['temp_files'] ?? [];

        // Helper: bangun daftar lampiran yang sudah ada untuk satu kejadian
        $buildLampiran = function (array $lampiranModel, array $tempKejFiles) {
            $lampiranExisting = [];
            $seenPaths = [];

            // Prioritaskan lampiran yang tersimpan di model kejadian
            foreach ($lampiranModel as $lf) {
                $path = $lf['path'] ?? '';
                if (!$path) continue;
                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                if ($url && !in_array($path, $seenPaths)) {
                    $seenPaths[] = $path;
                    $lampiranExisting[] = [
                        'path'          => $path,
                        'original_name' => $lf['original_name'] ?? $lf['name'] ?? basename($path),
                        'extension'     => $lf['extension'] ?? pathinfo($path, PATHINFO_EXTENSION),
                        'url'           => $url,
                    ];
                }
            }

            // Fallback: ambil dari temp_files source_data jika belum ada
            foreach ($tempKejFiles as $tf) {
                $path = $tf['path'] ?? '';
                if (!$path || in_array($path, $seenPaths)) continue;
                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                if ($url) {
                    $seenPaths[] = $path;
                    $lampiranExisting[] = [
                        'path'          => $path,
                        'original_name' => $tf['original_name'] ?? basename($path),
                        'extension'     => $tf['extension'] ?? pathinfo($path, PATHINFO_EXTENSION),
                        'url'           => $url,
                    ];
                }
            }

            return $lampiranExisting;
        };

        // Bangun daftar kejadian dari relasi Eloquent
        $kejadians = $data->kejadians->map(function ($kej, $idx) use ($tempFiles, $buildLampiran) {
            $tempKejFiles = $tempFiles['kejadians'][$idx] ?? [];
            return [
                'id'                => $kej->id,
                'nama_kejadian'     => $kej->nama_kejadian,
                'biaya'             => $kej->biaya,
                'tanggal'           => $kej->tanggal,
                'periode_mulai'     => $kej->periode_mulai,
                'periode_selesai'   => $kej->periode_selesai,
                'lampiran_existing' => $buildLampiran($kej->lampiran ?? [], $tempKejFiles),
            ];
        })->values();

        // Fallback: jika kejadian di DB kosong, coba bangun dari source_data pembayaran
        if ($kejadians->isEmpty() && !empty($sourceData['kejadians'])) {
            $kejadians = collect($sourceData['kejadians'])->map(function ($kej, $idx) use ($tempFiles, $buildLampiran) {
                $tempKejFiles = $tempFiles['kejadians'][$idx] ?? [];
                $lampiranModel = $kej['lampiran'] ?? [];
                return [
                    'id'                => null,
                    'nama_kejadian'     => $kej['nama_kejadian'] ?? '',
                    'biaya'             => (int)($kej['biaya'] ?? 0),
                    'tanggal'           => $kej['tanggal'] ?? null,
                    'periode_mulai'     => $kej['periode_mulai'] ?? null,
                    'periode_selesai'   => $kej['periode_selesai'] ?? null,
                    'lampiran_existing' => $buildLampiran($lampiranModel, $tempKejFiles),
                ];
            })->values();
        }

        return response()->json([
            'success'           => true,
            'id'                => $data->id,
            'pembayaran_id'     => $data->pembayaran_id,
            'kendaraan_id'      => $data->kendaraan_id,
            'kendaraan'         => ($data->kendaraan->nopol ?? '-') . ' — ' . ($data->kendaraan->merk ?? ''),
            'nama_asuransi'     => $data->nama_asuransi ?? '-',
            'tanggal_service'   => $data->tanggal_service,
            'periode_mulai'     => $data->periode_mulai,
            'periode_selesai'   => $data->periode_selesai,
            'kilometer'         => $data->kilometer,
            'catatan_penolakan' => $catatan,
            'kejadians'         => $kejadians,
        ]);
    }

    /**
     * POST: submit ajukan ulang service asuransi (dari halaman Pembayaran)
     */
    public function ajukanUlangSubmit(Request $request, $id)
    {
        $data = ServiceAsuransi::with('kejadians')->findOrFail($id);

        if (!in_array($data->persetujuan, ['Ditolak', 'Ditolak Pembayaran']) || !$data->pembayaran_id) {
            return response()->json(['success' => false, 'message' => 'Record ini tidak dapat diajukan ulang.'], 422);
        }

        $request->validate([
            'kejadians'                 => 'required|array|min:1',
            'kejadians.*.nama_kejadian' => 'required|string|max:255',
            'kejadians.*.biaya'         => 'nullable|integer|min:0',
        ]);

        try {
            $pembayaran = \App\Models\Pembayaran::findOrFail($data->pembayaran_id);
            $sourceData = $pembayaran->source_data ?? [];
            $tempFiles  = $sourceData['temp_files'] ?? [];

            $kejadians    = $request->input('kejadians', []);
            $biayaTotal   = collect($kejadians)->sum(fn($k) => (int)($k['biaya'] ?? 0));

            // Upload lampiran baru per kejadian
            foreach ($kejadians as $idx => $kej) {
                $fileKey = "kejadians.{$idx}.lampiran";
                if ($request->hasFile($fileKey)) {
                    $files = $request->file($fileKey);
                    if (!is_array($files)) $files = [$files];
                    foreach ($files as $li => $file) {
                        if (!$file->isValid()) continue;
                        $storedName = time() . "_{$idx}_{$li}_" . $file->getClientOriginalName();
                        $tempDir    = "purchase_order/temp/" . ($pembayaran->po_id ?? $pembayaran->id) . "/kejadians/{$idx}";
                        $path       = $file->storeAs($tempDir, $storedName, 'public');
                        $tempFiles['kejadians'][$idx][] = [
                            'path'          => $path,
                            'original_name' => $file->getClientOriginalName(),
                            'size'          => $file->getSize(),
                            'extension'     => $file->getClientOriginalExtension(),
                        ];
                    }
                }
            }

            // ── Bangun $newKejadians dari request (item yang diresubmit) ──────
            $newKejadians = array_map(function ($kej, $idx) use ($tempFiles) {
                $lampiranLama = array_values(array_filter(
                    array_map(function ($lf) {
                        $path = $lf['path'] ?? '';
                        if (!$path) return null;
                        return [
                            'path'          => $path,
                            'original_name' => $lf['original_name'] ?? basename($path),
                            'extension'     => $lf['extension'] ?? pathinfo($path, PATHINFO_EXTENSION),
                            'size'          => (int)($lf['size'] ?? 0),
                        ];
                    }, $kej['lampiran_lama'] ?? [])
                ));
                $newLampiran = $tempFiles['kejadians'][$idx] ?? [];
                return [
                    'nama_kejadian'  => $kej['nama_kejadian'] ?? '',
                    'biaya'          => (int)($kej['biaya'] ?? 0),
                    'lampiran'       => array_merge($lampiranLama, $newLampiran),
                    'tanggal'        => $kej['tanggal'] ?? null,
                    'periode_mulai'  => $kej['periode_mulai'] ?? null,
                    'periode_selesai'=> $kej['periode_selesai'] ?? null,
                ];
            }, $kejadians, array_keys($kejadians));

            // ── Gabungkan kejadian approved lama + kejadian yang diresubmit ──────
            // Kejadian yang sudah approved tetap dipertahankan di source_data Pembayaran
            // dengan index aslinya, sehingga approvalItems() dapat mem-filter dengan tepat.
            $oldAllKejadians   = $sourceData['kejadians'] ?? [];
            $approvedDecisionsPembayaran = collect($sourceData['item_decisions'] ?? [])
                ->where('action', 'approved')
                ->keyBy('idx');

            // Bangun source_data.kejadians yang lengkap:
            //   - Index approved: pakai data lama (sudah punya bukti_bayar_admin dsb)
            //   - Index yang diresubmit: pakai $newKejadians
            $mergedKejadians = $oldAllKejadians; // mulai dari semua kejadian lama
            // Tentukan index apa saja yang diresubmit (berurutan dari request)
            $resubmitIdxMap = []; // request idx → original source_data idx
            $resubmitCount  = 0;
            foreach ($oldAllKejadians as $origIdx => $oldKej) {
                if (!$approvedDecisionsPembayaran->has($origIdx)) {
                    // Bukan approved → ini yang diresubmit; ambil dari newKejadians urutan ke-N
                    if (isset($newKejadians[$resubmitCount])) {
                        $mergedKejadians[$origIdx] = $newKejadians[$resubmitCount];
                        $resubmitIdxMap[$origIdx]  = $resubmitCount;
                    }
                    $resubmitCount++;
                }
                // Yang approved → biarkan index lama tetap ada di $mergedKejadians
            }

            // item_decisions: pertahankan yang approved, hapus yang rejected
            // (item rejected sekarang diresubmit → tidak ada entry di item_decisions lagi)
            // PENTING: Jangan gunakan array_values() agar idx asli tetap dipertahankan
            $preservedItemDecisions = collect($sourceData['item_decisions'] ?? [])
                ->where('action', 'approved')
                ->values() // reindex ke 0,1,2... tapi pertahankan struktur field 'idx'
                ->all();

            $newSourceData = array_merge($sourceData, [
                'kejadians'           => $mergedKejadians,
                'item_decisions'      => $preservedItemDecisions,
                'temp_files'          => $tempFiles,
                // Pastikan service_asuransi_id selalu ada di source_data Pembayaran
                // agar showApprovalModal dapat menggunakan fallback DB filter
                'service_asuransi_id' => $sourceData['service_asuransi_id'] ?? $data->id,
            ]);

            // Hitung biaya total: approved lama + yang baru diresubmit
            $biayaApprovedLama = collect($mergedKejadians)
                ->filter(fn($kej, $idx) => $approvedDecisionsPembayaran->has($idx))
                ->sum(fn($kej) => (int)($kej['biaya'] ?? 0));
            $nominalTotal = $biayaApprovedLama + $biayaTotal;

            // Reset pembayaran ke Diajukan
            $pembayaran->update([
                'source_data'       => $newSourceData,
                'nominal'           => $nominalTotal,
                'status'            => 'Diajukan',
                'can_edit'          => false,
                'catatan'           => null,
                'terakhir_diajukan' => now(),
            ]);

            // Reset service_asuransi ke Diajukan ke Pembayaran
            $data->update([
                'biaya'        => $nominalTotal,
                'persetujuan'  => 'Diajukan ke Pembayaran',
            ]);

            // ── Sync PO terkait ─────────────────────────────────────────────
            $po = \App\Models\PurchaseOrder::where('pembayaran_id', $pembayaran->id)->first();
            if ($po) {
                $poSourceData                    = $po->source_data ?? [];
                // Gunakan index asli (bukan array_values) agar index kejadian konsisten
                // dengan item_decisions dan filter di showApprovalModal
                $poSourceData['kejadians']        = $mergedKejadians;
                $poSourceData['item_decisions']   = $preservedItemDecisions;
                // Pastikan service_asuransi_id tetap ada di PO source_data
                if (!isset($poSourceData['service_asuransi_id'])) {
                    $poSourceData['service_asuransi_id'] = $data->id;
                }
                $po->update([
                    'source_data' => $poSourceData,
                    'total_harga' => $nominalTotal,
                    'can_edit'    => false,
                ]);
            }

            // Update kejadian di tabel — JANGAN hapus yang sudah disetujui
            // Hanya hapus yang status = 'ditolak' atau 'diajukan' (yang diresubmit)
            \App\Models\ServiceAsuransiKejadian::where('service_asuransi_id', $id)
                ->whereIn('status', ['ditolak', 'diajukan'])
                ->delete();
            foreach ($newKejadians as $kej) {
                \App\Models\ServiceAsuransiKejadian::create([
                    'service_asuransi_id' => $id,
                    'nama_kejadian'       => $kej['nama_kejadian'],
                    'biaya'               => (int)($kej['biaya'] ?? 0),
                    'lampiran'            => !empty($kej['lampiran']) ? $kej['lampiran'] : null,
                    'status'              => 'diajukan',
                    'tanggal'             => $kej['tanggal'] ?? null,
                    'periode_mulai'       => $kej['periode_mulai'] ?? null,
                    'periode_selesai'     => $kej['periode_selesai'] ?? null,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Service asuransi berhasil diajukan ulang. Menunggu approval.',
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => implode(' ', array_merge(...array_values($e->errors())))], 422);
        } catch (\Exception $e) {
            \Log::error('Error ajukanUlang service asuransi: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reset status_kendaraan dari 'bermasalah' → 'tersedia' secara manual.
     * Dipanggil via tombol "Tandai Tersedia" di halaman service asuransi.
     */
    public function resetStatusKendaraan($id)
    {
        $data      = ServiceAsuransi::with('kendaraan')->findOrFail($id);
        $kendaraan = $data->kendaraan;

        if (!$kendaraan) {
            return back()->with('error', 'Kendaraan tidak ditemukan.');
        }

        if ($kendaraan->status_kendaraan !== 'bermasalah') {
            return back()->with('info', 'Status kendaraan saat ini bukan Bermasalah, tidak ada perubahan.');
        }

        // Cek apakah masih ada service asuransi lain yang bermasalah pada kendaraan yang sama
        $masihAdaBermasalah = ServiceAsuransi::where('kendaraan_id', $kendaraan->id)
            ->where('id', '!=', $id)
            ->where('status', 'bermasalah')
            ->exists();

        if ($masihAdaBermasalah) {
            return back()->with('error', 'Kendaraan masih memiliki service asuransi lain yang berstatus Bermasalah. Selesaikan semua terlebih dahulu.');
        }

        $kendaraan->update(['status_kendaraan' => 'tersedia']);

        return back()->with('success', 'Status kendaraan ' . ($kendaraan->nopol ?? '') . ' berhasil diubah menjadi Tersedia.');
    }

    public function updateStatus(Request $request, $id)
    {
        $data = ServiceAsuransi::with('kendaraan')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:bermasalah,selesai',
        ]);

        $updateData = ['status' => $request->status];

        if ($request->status === 'selesai') {
            $updateData['periode_selesai'] = now()->toDateString();
        }

        $data->update($updateData);

        if ($data->kendaraan) {
            if ($request->status === 'selesai') {
                $masihBermasalah = ServiceAsuransi::where('kendaraan_id', $data->kendaraan_id)
                    ->where('id', '!=', $id)
                    ->where('status', 'bermasalah')
                    ->exists();

                $kendaraanUpdate = [];

                if (!$masihBermasalah) {
                    $kendaraanUpdate['status_kendaraan'] = 'tersedia';
                }

                // Update kilometer & tanggal terakhir service dari data service asuransi.
                // Gunakan pola yang sama dengan service history dan pembayaran:
                // - kilometer_sekarang hanya diupdate jika nilai baru lebih besar
                // - km_terakhir_service dan tanggal_terakhir_service selalu diupdate
                $kmBaru = (int) ($data->kilometer ?? 0);
                if ($kmBaru > 0 && $kmBaru > (int) ($data->kendaraan->kilometer_sekarang ?? 0)) {
                    $kendaraanUpdate['kilometer_sekarang']  = $kmBaru;
                    $kendaraanUpdate['km_terakhir_service'] = $kmBaru;
                }

                if (!empty($data->tanggal_service)) {
                    $tglExisting = $data->kendaraan->tanggal_terakhir_service
                        ? \Carbon\Carbon::parse($data->kendaraan->tanggal_terakhir_service)
                        : null;
                    $tglBaru = \Carbon\Carbon::parse($data->tanggal_service);
                    if (!$tglExisting || $tglBaru->gte($tglExisting)) {
                        $kendaraanUpdate['tanggal_terakhir_service'] = $data->tanggal_service;
                    }
                }

                if (!empty($kendaraanUpdate)) {
                    $data->kendaraan->update($kendaraanUpdate);
                }
            } else {
                $data->kendaraan->update(['status_kendaraan' => 'bermasalah']);
            }
        }

        return back()->with('success', 'Status berhasil diperbarui menjadi ' . ($request->status === 'selesai' ? 'Selesai' : 'Bermasalah'));
    }

    // ── HELPERS ─────────────────────────────────────────────────────────────

    private function normalizeFileArray(mixed $value): array
    {
        if (empty($value)) return [];
        if (is_array($value)) return $value;
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function uploadBuktiFiles(Request $request): array
    {
        $items = [];
        if (!$request->hasFile('bukti')) return $items;

        $destination = public_path('service-asuransi');
        if (!file_exists($destination)) mkdir($destination, 0777, true);

        foreach ($request->file('bukti') as $file) {
            if (!$file->isValid()) continue;
            $originalName = $file->getClientOriginalName();
            $filename     = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $filename);
            $items[] = ['path' => 'service-asuransi/' . $filename, 'name' => $originalName];
        }

        return $items;
    }

    private function uploadAttachmentFiles(Request $request): array
    {
        $items = [];
        if (!$request->hasFile('attachment')) return $items;

        $destination = public_path('service-asuransi-attachment');
        if (!file_exists($destination)) mkdir($destination, 0777, true);

        foreach ($request->file('attachment') as $file) {
            if (!$file->isValid()) continue;
            $originalName = $file->getClientOriginalName();
            $filename     = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $filename);
            $items[] = ['path' => 'service-asuransi-attachment/' . $filename, 'name' => $originalName];
        }

        return $items;
    }
}
