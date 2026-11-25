<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoicePeriode;
use App\Models\InvoiceRemak;
use Illuminate\Http\Request;

class InvoicePeriodeController extends Controller
{
    // ============================================================
    //  PERIODE
    // ============================================================
    
    /**
     * POST /admin/invoices/{invoice}/periodes/generate
     * Auto-generate invoice periods berdasarkan durasi rental/kontrak
     */
    public function generate(Invoice $invoice)
    {
        // Ambil rental/kontrak terkait untuk mendapat durasi
        $rental = null;
        $durasi = 0;
        $tipeRental = null;
        $tanggalMulai = null;
        
        // Priority 1: Dari kontrak
        if ($invoice->kontrak_id) {
            $kontrak = \App\Models\InvKontrak::find($invoice->kontrak_id);
            if ($kontrak && $kontrak->no_rental) {
                $rental = \App\Models\Rental::where('no_rental', $kontrak->no_rental)->first();
            }
        }
        
        // Priority 2: Dari penawaran
        if (!$rental && $invoice->penawaran_id) {
            $penawaran = \App\Models\InvPenawaran::find($invoice->penawaran_id);
            if ($penawaran && $penawaran->no_rental) {
                $rental = \App\Models\Rental::where('no_rental', $penawaran->no_rental)->first();
            }
        }
        
        // Priority 3: Dari no_rental langsung
        if (!$rental && $invoice->no_rental) {
            $rental = \App\Models\Rental::where('no_rental', $invoice->no_rental)->first();
        }
        
        if (!$rental) {
            return response()->json([
                'message' => 'Tidak dapat menemukan data rental terkait invoice ini.',
            ], 404);
        }
        
        // Ambil durasi dan tipe rental
        $tipeRental = $rental->tipe_rental ?? 'bulanan';
        $tanggalMulai = $rental->tanggal_mulai ? \Carbon\Carbon::parse($rental->tanggal_mulai) : now();
        
        if ($tipeRental === 'bulanan') {
            $durasi = $rental->durasi_bulan ?? 1;
        } elseif ($tipeRental === 'tahunan') {
            $durasi = ($rental->durasi_tahun ?? 1) * 12; // Convert tahun ke bulan
        } elseif ($tipeRental === 'harian') {
            $durasi = ceil(($rental->durasi_hari ?? 1) / 30); // Convert hari ke bulan (rounded up)
        } else {
            $durasi = 1;
        }
        
        if ($durasi <= 0) {
            return response()->json([
                'message' => 'Durasi rental tidak valid.',
            ], 400);
        }
        
        // Hapus periode lama jika ada
        $invoice->periodes()->each(function ($periode) {
            $periode->remaks()->delete();
            $periode->delete();
        });
        
        // Generate periode baru (1 bulan per periode, FULL MONTH)
        $createdPeriodes = [];
        $currentStart = $tanggalMulai->copy();
        
        for ($i = 0; $i < $durasi; $i++) {
            $periodeAwal = $currentStart->copy();
            $periodeAkhir = $currentStart->copy()->addMonth()->subDay(); // Full 1 bulan minus 1 hari
            
            $periode = $invoice->periodes()->create([
                'periode_awal' => $periodeAwal->toDateString(),
                'periode_akhir' => $periodeAkhir->toDateString(),
            ]);
            
            // Auto-create remaks untuk setiap kendaraan di invoice
            $kendaraans = $invoice->kendaraans ?? collect();
            foreach ($kendaraans as $kendaraan) {
                $periode->remaks()->create([
                    'invoice_id' => $invoice->id,
                    'remaks' => ($kendaraan->merk ?? 'Kendaraan') . ' ' . ($kendaraan->nopol ?? ''),
                    'qty' => 1,
                    'price' => $rental->biaya_perkendaraan ?? 0,
                ]);
            }
            
            $createdPeriodes[] = $periode->load('remaks');
            
            // Move to next month
            $currentStart->addMonth();
        }
        
        return response()->json([
            'message' => "{$durasi} periode berhasil di-generate.",
            'periodes' => $createdPeriodes,
        ], 201);
    }

    /** GET /admin/invoices/{invoice}/periodes — list semua periode */
    public function index(Invoice $invoice)
    {
        $periodes = $invoice->periodes()->with('remaks')->orderBy('periode_awal')->get();
        return response()->json($periodes);
    }

    /** POST /admin/invoices/{invoice}/periodes */
    public function store(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'periode_awal'  => 'nullable|date',
            'periode_akhir' => 'nullable|date',
        ]);

        // Fallback ke hari ini jika tanggal tidak dikirim
        $validated['periode_awal']  = $validated['periode_awal']  ?? now()->toDateString();
        $validated['periode_akhir'] = $validated['periode_akhir'] ?? $validated['periode_awal'];

        $periode = $invoice->periodes()->create($validated);

        return response()->json([
            'message' => 'Periode berhasil ditambahkan.',
            'periode' => $periode->load('remaks'),
        ], 201);
    }

    /** PUT /admin/invoices/{invoice}/periodes/{periode} */
    public function update(Request $request, Invoice $invoice, InvoicePeriode $periode)
    {
        abort_unless($periode->invoice_id === $invoice->id, 403);

        $validated = $request->validate([
            'periode_awal'  => 'required|date',
            'periode_akhir' => 'nullable|date|after_or_equal:periode_awal',
        ]);

        $periode->update($validated);

        return response()->json([
            'message' => 'Periode berhasil diperbarui.',
            'periode' => $periode->fresh('remaks'),
        ]);
    }

    /** DELETE /admin/invoices/{invoice}/periodes/{periode} */
    public function destroy(Invoice $invoice, InvoicePeriode $periode)
    {
        abort_unless($periode->invoice_id === $invoice->id, 403);

        // Hapus semua remaks terkait dulu
        $periode->remaks()->delete();
        $periode->delete();

        return response()->json(['message' => 'Periode berhasil dihapus.']);
    }

    // ============================================================
    //  REMAKS
    // ============================================================

    /** POST /admin/invoices/{invoice}/periodes/{periode}/remaks */
    public function storeRemak(Request $request, Invoice $invoice, InvoicePeriode $periode)
    {
        abort_unless($periode->invoice_id === $invoice->id, 403);

        $validated = $request->validate([
            'remaks' => 'nullable|string|max:500',
            'qty'    => 'required|numeric|min:0',
            'price'  => 'required|numeric|min:0',
        ]);

        // Fallback label jika remaks kosong
        $validated['remaks'] = $validated['remaks'] ?: 'Item';

        $remak = $periode->remaks()->create(array_merge($validated, [
            'invoice_id' => $invoice->id,
        ]));

        return response()->json([
            'message' => 'Remaks berhasil ditambahkan.',
            'remak'   => $remak,
        ], 201);
    }

    /** PUT /admin/invoices/{invoice}/periodes/{periode}/remaks/{remak} */
    public function updateRemak(Request $request, Invoice $invoice, InvoicePeriode $periode, InvoiceRemak $remak)
    {
        abort_unless($remak->periode_id === $periode->id, 403);
        abort_unless($periode->invoice_id === $invoice->id, 403);

        $validated = $request->validate([
            'remaks' => 'required|string|max:500',
            'qty'    => 'required|numeric|min:0',
            'price'  => 'required|numeric|min:0',
        ]);

        $remak->update($validated);

        return response()->json([
            'message' => 'Remaks berhasil diperbarui.',
            'remak'   => $remak->fresh(),
        ]);
    }

    /** DELETE /admin/invoices/{invoice}/periodes/{periode}/remaks/{remak} */
    public function destroyRemak(Invoice $invoice, InvoicePeriode $periode, InvoiceRemak $remak)
    {
        abort_unless($remak->periode_id === $periode->id, 403);
        abort_unless($periode->invoice_id === $invoice->id, 403);

        $remak->delete();

        return response()->json(['message' => 'Remaks berhasil dihapus.']);
    }
}
