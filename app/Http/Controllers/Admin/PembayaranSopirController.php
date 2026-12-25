<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PembayaranSopir;
use App\Models\Sopir;
use App\Models\Rental;
use App\Models\Keuangan;
use App\Models\Bukubesar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranSopirController extends Controller
{
    /**
     * Display a listing of pembayaran sopir.
     */
    public function index(Request $request)
    {
        $query = PembayaranSopir::with(['sopir', 'rental.kendaraan', 'rental.pelanggan']);

        if ($request->search) {
            $query->whereHas('sopir', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $pembayarans = $query->latest()->paginate(15);

        return view('admin.pembayaran-sopir.index', compact('pembayarans'));
    }

    /**
     * Store a newly created pembayaran sopir.
     */
    public function store(Request $request, $rentalId)
    {
        $request->validate([
            'sopir_id' => 'required|exists:sopirs,id',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_pembayaran' => 'required|date',
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $rental = Rental::with(['kendaraan', 'sopir'])->findOrFail($rentalId);
        $sopir = Sopir::findOrFail($request->sopir_id);

        DB::beginTransaction();
        try {
            // Upload bukti transfer
            $buktiPath = null;
            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/pembayaran_sopir'), $filename);
                $buktiPath = 'uploads/pembayaran_sopir/' . $filename;
            }

            // Create pembayaran record
            $pembayaran = PembayaranSopir::create([
                'sopir_id' => $sopir->id,
                'rental_id' => $rental->id,
                'nama_sopir' => $sopir->nama,
                'alamat' => $sopir->alamat,
                'nama_bank' => $sopir->nama_bank,
                'no_rekening' => $sopir->no_rekening,
                'jumlah_bayar' => $request->jumlah_bayar,
                'bukti_transfer' => $buktiPath,
                'status' => 'terkirim',
                'tanggal_pembayaran' => $request->tanggal_pembayaran,
            ]);

            // Update status_sopir rental menjadi lunas
            $rental->status_sopir = 'lunas';
            $rental->save();

            // ===================================================================
            // CATAT CASHFLOW: Keuangan (Pengeluaran) & Bukubesar (Beban)
            // ===================================================================
            $kodeJurnal = 'SOPIR-' . $rental->id;
            
            // Cek duplikasi
            if (!Keuangan::where('reference', $kodeJurnal)->exists()) {
                // Build keterangan: #NamaSopir, NoRental, MerkMobil
                $keterangan = '#' . $sopir->nama . ', ' . $rental->no_rental . ', ' . optional($rental->kendaraan)->merk;
                
                // 1. Keuangan: Pengeluaran
                $lastSaldo = (float) DB::table('keuangans')
                    ->lockForUpdate()
                    ->orderBy('id', 'desc')
                    ->value('saldo') ?? 0;
                
                Keuangan::create([
                    'tanggal'     => now()->toDateString(),
                    'reference'   => $kodeJurnal,
                    'user_id'     => auth()->id(),
                    'divisi'      => 'Keuangan',
                    'kategori'    => 'Pengeluaran',
                    'metode'      => 'Transfer',
                    'keterangan'  => $keterangan,
                    'pemasukan'   => 0,
                    'pengeluaran' => $request->jumlah_bayar,
                    'saldo'       => $lastSaldo - $request->jumlah_bayar,
                    'sumber'      => 'auto',
                ]);

                // 2. Buku Besar: Beban (Debit)
                $saldoBB = (float) DB::table('bukubesars')
                    ->lockForUpdate()
                    ->orderBy('id', 'desc')
                    ->value('saldo') ?? 0;
                
                Bukubesar::create([
                    'kode_jurnal' => $kodeJurnal,
                    'transaksi'   => $keterangan,
                    'kategori'    => 'Beban',
                    'tanggal'     => now()->toDateString(),
                    'debit'       => $request->jumlah_bayar,
                    'kredit'      => 0,
                    'saldo'       => $saldoBB - $request->jumlah_bayar,
                    'keterangan'  => 'Pembayaran sopir rental',
                ]);
            }

            DB::commit();

            return back()->with('success', 'Pembayaran sopir berhasil dicatat');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified pembayaran sopir.
     */
    public function show($id)
    {
        $pembayaran = PembayaranSopir::with(['sopir', 'rental.kendaraan', 'rental.pelanggan'])
            ->findOrFail($id);

        return view('admin.pembayaran-sopir.show', compact('pembayaran'));
    }
}
