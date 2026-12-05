<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PembayaranSopir;
use App\Models\Sopir;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranSopirController extends Controller
{
    /**
     * Display a listing of pembayaran sopir.
     */
    public function index(Request $request)
    {
        $query = PembayaranSopir::with(['sopir', 'rental.kendaraan', 'rental.member']);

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

        $rental = Rental::findOrFail($rentalId);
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
        $pembayaran = PembayaranSopir::with(['sopir', 'rental.kendaraan', 'rental.member'])
            ->findOrFail($id);

        return view('admin.pembayaran-sopir.show', compact('pembayaran'));
    }
}
