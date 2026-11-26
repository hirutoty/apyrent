<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BatasZona;
use App\Models\Rental;
use Illuminate\Http\Request;

class BatasZonaController extends Controller
{
    /**
     * Store a newly created batas zona.
     */
    public function store(Request $request, $rentalId)
    {
        $request->validate([
            'batas_zona' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
        ]);

        $rental = Rental::findOrFail($rentalId);

        // Upload bukti gambar
        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $filename = time() . '_zona_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/batas_zona'), $filename);
            $buktiPath = 'uploads/batas_zona/' . $filename;
        }

        BatasZona::create([
            'rental_id' => $rental->id,
            'batas_zona' => $request->batas_zona,
            'harga' => $request->harga,
            'bukti' => $buktiPath,
        ]);

        return back()->with('success', 'Batas zona berhasil ditambahkan');
    }

    /**
     * Remove the specified batas zona.
     */
    public function destroy($id)
    {
        $batasZona = BatasZona::findOrFail($id);

        // Delete bukti file if exists
        if ($batasZona->bukti && file_exists(public_path($batasZona->bukti))) {
            unlink(public_path($batasZona->bukti));
        }

        $batasZona->delete();

        return back()->with('success', 'Batas zona berhasil dihapus');
    }
}
