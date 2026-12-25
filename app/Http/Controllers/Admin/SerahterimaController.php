<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SerahterimaBook;
use App\Models\SerahterimaKontrak;
use App\Models\Rental;
use App\Models\InvKontrak;
use App\Models\Kendaraan;
use Illuminate\Support\Facades\Storage;

class SerahterimaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'booking'); // default tab

        if ($tab === 'booking') {
            $query = SerahterimaBook::with(['rental.kendaraan', 'rental.pelanggan'])->latest('tanggal_keluar');

            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('tanggal_keluar', 'like', "%{$s}%")
                        ->orWhere('tanggal_masuk', 'like', "%{$s}%")
                        ->orWhereHas('rental.kendaraan', fn($k) => $k->where('nopol', 'like', "%{$s}%"))
                        ->orWhereHas('rental.pelanggan', fn($m) => $m->where('nama_pelanggan', 'like', "%{$s}%"));
                });
            }

            $dataBooking = $query->paginate(15)->withQueryString();
            $dataKontrak = collect();

            // Summary untuk booking
            $totalBooking = SerahterimaBook::count();
            $totalFileMasuk = SerahterimaBook::whereNotNull('file_masuk')->count();
            $totalFileKeluar = SerahterimaBook::whereNotNull('file_keluar')->count();
        } else {
            $query = SerahterimaKontrak::with(['kontrak', 'rental.kendaraan', 'rental.pelanggan'])->latest('tanggal_keluar');

            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('tanggal_keluar', 'like', "%{$s}%")
                        ->orWhere('tanggal_masuk', 'like', "%{$s}%")
                        ->orWhereHas('rental.kendaraan', fn($k) => $k->where('nopol', 'like', "%{$s}%"))
                        ->orWhereHas('rental.pelanggan', fn($m) => $m->where('namapelanggan', 'like', "%{$s}%"))
                        ->orWhereHas('kontrak', fn($kt) => $kt->where('no_kontrak', 'like', "%{$s}%"));
                });
            }

            $dataKontrak = $query->paginate(15)->withQueryString();
            $dataBooking = collect();

            // Summary untuk kontrak
            $totalBooking = SerahterimaKontrak::count();
            $totalFileMasuk = SerahterimaKontrak::whereNotNull('file_masuk')->count();
            $totalFileKeluar = SerahterimaKontrak::whereNotNull('file_keluar')->count();
        }

        // Data untuk dropdown
        // Booking: Semua rental dengan detail kendaraan
        $rentalsForBooking = Rental::with('kendaraan', 'member')
            ->whereNotNull('no_rental')
            ->latest()
            ->get();
        
        // Kontrak: Unique by no_rental (cuma tampilkan no_rental tanpa detail)
        $rentalsForKontrak = Rental::with('kendaraan', 'member')
            ->whereNotNull('no_rental')
            ->get()
            ->unique('no_rental')
            ->sortByDesc('id')
            ->values();
        
        $kontraks = InvKontrak::with(['penawaran.items.kendaraan'])
            ->whereIn('status', ['active', 'approved'])
            ->latest()
            ->get();

        return view('admin.serahterima.index', compact(
            'dataBooking',
            'dataKontrak',
            'tab',
            'rentalsForBooking',
            'rentalsForKontrak',
            'kontraks',
            'totalBooking',
            'totalFileMasuk',
            'totalFileKeluar'
        ));
    }

    /**
     * Store booking serah terima
     */
    public function storeBooking(Request $request)
    {
        $request->validate([
            'id_rental' => 'required|exists:rentals,id',
            'file_keluar' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            // ✅ NEW: 12 Fields validation
            'jam_keluar' => 'nullable|date_format:H:i',
            'jam_masuk' => 'nullable|date_format:H:i',
            'kondisi_kendaraan_keluar' => 'nullable|string|max:500',
            'kondisi_kendaraan_masuk' => 'nullable|string|max:500',
            'kilometer_keluar' => 'nullable|integer|min:0',
            'kilometer_masuk' => 'nullable|integer|min:0',
            'indikator_bbm_keluar' => 'nullable|string|max:50',
            'indikator_bbm_masuk' => 'nullable|string|max:50',
            'nama_penerima_keluar' => 'nullable|string|max:255',
            'nama_penyerah_keluar' => 'nullable|string|max:255',
 'nama_penerima_masuk' => 'nullable|string|max:255',
 'nama_penyerah_masuk' => 'nullable|string|max:255',
 'no_telp' => 'nullable|string|max:20',
            'tanggal_keluar' => 'nullable|date',
            'tanggal_masuk' => 'nullable|date',
            'catatan_keluar' => 'nullable|string',
            'catatan_masuk' => 'nullable|string',
        ], [
            'id_rental.required' => 'Rental wajib dipilih',
            'id_rental.exists' => 'Rental tidak ditemukan',
            'file_keluar.mimes' => 'File keluar harus berformat PDF, JPG, JPEG, atau PNG',
            'file_keluar.max' => 'File keluar maksimal 5MB',
            'jam_keluar.date_format' => 'Format jam keluar tidak valid (HH:MM)',
            'jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM)',
            'kilometer_keluar.integer' => 'Kilometer keluar harus berupa angka',
            'kilometer_keluar.min' => 'Kilometer keluar tidak boleh negatif',
            'kilometer_masuk.integer' => 'Kilometer masuk harus berupa angka',
            'kilometer_masuk.min' => 'Kilometer masuk tidak boleh negatif',
        ]);

        $data = $request->only([
            'id_rental',
            // ✅ NEW: Include 12 new fields
            'jam_keluar',
            'jam_masuk',
            'kondisi_kendaraan_keluar',
            'kondisi_kendaraan_masuk',
            'kilometer_keluar',
            'kilometer_masuk',
            'indikator_bbm_keluar',
            'indikator_bbm_masuk',
            'nama_penerima_keluar',
            'nama_penyerah_keluar',
            'nama_penerima_masuk',
            'nama_penyerah_masuk',
            'no_telp',
            'tanggal_keluar',
            'tanggal_masuk',
            'catatan_keluar',
            'catatan_masuk',
        ]);

        // Upload file keluar
        if ($request->hasFile('file_keluar')) {
            $data['file_keluar'] = $request->file('file_keluar')->store('serahterima/booking', 'public');
        }

        SerahterimaBook::create($data);

        return redirect()->route('serahterima.index', ['tab' => 'booking'])
            ->with('success', 'Data serah terima booking berhasil ditambahkan');
    }

    /**
     * Store multiple booking serah terima
     */
    public function storeMultipleBooking(Request $request)
    {
        $request->validate([
            'rentals' => 'required|array|min:1',
            'rentals.*.id_rental' => 'required|exists:rentals,id|distinct',
            'rentals.*.file_keluar' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'rentals.*.jam_keluar' => 'nullable|date_format:H:i',
            'rentals.*.jam_masuk' => 'nullable|date_format:H:i',
            'rentals.*.kondisi_kendaraan_keluar' => 'nullable|string|max:500',
            'rentals.*.kondisi_kendaraan_masuk' => 'nullable|string|max:500',
            'rentals.*.kilometer_keluar' => 'nullable|integer|min:0',
            'rentals.*.kilometer_masuk' => 'nullable|integer|min:0',
            'rentals.*.indikator_bbm_keluar' => 'nullable|string|max:50',
            'rentals.*.indikator_bbm_masuk' => 'nullable|string|max:50',
            'rentals.*.nama_penerima_keluar' => 'nullable|string|max:255',
            'rentals.*.nama_penyerah_keluar' => 'nullable|string|max:255',
            'rentals.*.nama_penerima_masuk' => 'nullable|string|max:255',
            'rentals.*.nama_penyerah_masuk' => 'nullable|string|max:255',
            'rentals.*.no_telp' => 'nullable|string|max:20',
            'rentals.*.tanggal_keluar' => 'nullable|date',
            'rentals.*.tanggal_masuk' => 'nullable|date',
            'rentals.*.catatan_keluar' => 'nullable|string',
            'rentals.*.catatan_masuk' => 'nullable|string',
        ], [
            'rentals.required' => 'Minimal harus ada 1 rental',
            'rentals.*.id_rental.required' => 'Rental wajib dipilih',
            'rentals.*.id_rental.exists' => 'Rental tidak ditemukan',
            'rentals.*.id_rental.distinct' => 'Rental tidak boleh duplikat dalam 1 form',
            'rentals.*.file_keluar.mimes' => 'File keluar harus berformat PDF, JPG, JPEG, atau PNG',
            'rentals.*.file_keluar.max' => 'File keluar maksimal 5MB',
            'rentals.*.jam_keluar.date_format' => 'Format jam keluar tidak valid (HH:MM)',
            'rentals.*.jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM)',
            'rentals.*.kilometer_keluar.integer' => 'Kilometer keluar harus berupa angka',
            'rentals.*.kilometer_keluar.min' => 'Kilometer keluar tidak boleh negatif',
            'rentals.*.kilometer_masuk.integer' => 'Kilometer masuk harus berupa angka',
            'rentals.*.kilometer_masuk.min' => 'Kilometer masuk tidak boleh negatif',
        ]);

        $successCount = 0;
        
        foreach ($request->rentals as $index => $rentalData) {
            $data = [
                'id_rental' => $rentalData['id_rental'],
                'jam_keluar' => $rentalData['jam_keluar'] ?? null,
                'jam_masuk' => $rentalData['jam_masuk'] ?? null,
                'kondisi_kendaraan_keluar' => $rentalData['kondisi_kendaraan_keluar'] ?? null,
                'kondisi_kendaraan_masuk' => $rentalData['kondisi_kendaraan_masuk'] ?? null,
                'kilometer_keluar' => $rentalData['kilometer_keluar'] ?? null,
                'kilometer_masuk' => $rentalData['kilometer_masuk'] ?? null,
                'indikator_bbm_keluar' => $rentalData['indikator_bbm_keluar'] ?? null,
                'indikator_bbm_masuk' => $rentalData['indikator_bbm_masuk'] ?? null,
                'nama_penerima_keluar' => $rentalData['nama_penerima_keluar'] ?? null,
                'nama_penyerah_keluar' => $rentalData['nama_penyerah_keluar'] ?? null,
                'nama_penerima_masuk' => $rentalData['nama_penerima_masuk'] ?? null,
                'nama_penyerah_masuk' => $rentalData['nama_penyerah_masuk'] ?? null,
                'no_telp' => $rentalData['no_telp'] ?? null,
                'tanggal_keluar' => $rentalData['tanggal_keluar'] ?? null,
                'tanggal_masuk' => $rentalData['tanggal_masuk'] ?? null,
                'catatan_keluar' => $rentalData['catatan_keluar'] ?? null,
                'catatan_masuk' => $rentalData['catatan_masuk'] ?? null,
            ];

            // Upload file keluar jika ada
            if ($request->hasFile("rentals.$index.file_keluar")) {
                $data['file_keluar'] = $request->file("rentals.$index.file_keluar")
                    ->store('serahterima/booking', 'public');
            }

            SerahterimaBook::create($data);
            $successCount++;
        }

        return redirect()->route('serahterima.index', ['tab' => 'booking'])
            ->with('success', "Berhasil menambahkan $successCount data serah terima booking");
    }

    /**
     * Update booking serah terima
     */
    public function updateBooking(Request $request, $id)
    {
        $request->validate([
            'id_rental' => 'required|exists:rentals,id',
            'file_masuk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_keluar' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            // ✅ NEW: 12 Fields validation
            'jam_keluar' => 'nullable|date_format:H:i',
            'jam_masuk' => 'nullable|date_format:H:i',
            'kondisi_kendaraan_keluar' => 'nullable|string|max:500',
            'kondisi_kendaraan_masuk' => 'nullable|string|max:500',
            'kilometer_keluar' => 'nullable|integer|min:0',
            'kilometer_masuk' => 'nullable|integer|min:0',
            'indikator_bbm_keluar' => 'nullable|string|max:50',
            'indikator_bbm_masuk' => 'nullable|string|max:50',
            'nama_penerima_keluar' => 'nullable|string|max:255',
            'nama_penyerah_keluar' => 'nullable|string|max:255',
 'nama_penerima_masuk' => 'nullable|string|max:255',
 'nama_penyerah_masuk' => 'nullable|string|max:255',
 'no_telp' => 'nullable|string|max:20',
            'tanggal_keluar' => 'nullable|date',
            'tanggal_masuk' => 'nullable|date',
            'catatan_keluar' => 'nullable|string',
            'catatan_masuk' => 'nullable|string',
        ], [
            'id_rental.required' => 'Rental wajib dipilih',
            'id_rental.exists' => 'Rental tidak ditemukan',
            'file_masuk.mimes' => 'File masuk harus berformat PDF, JPG, JPEG, atau PNG',
            'file_masuk.max' => 'File masuk maksimal 5MB',
            'file_keluar.mimes' => 'File keluar harus berformat PDF, JPG, JPEG, atau PNG',
            'file_keluar.max' => 'File keluar maksimal 5MB',
            'jam_keluar.date_format' => 'Format jam keluar tidak valid (HH:MM)',
            'jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM)',
            'kilometer_keluar.integer' => 'Kilometer keluar harus berupa angka',
            'kilometer_keluar.min' => 'Kilometer keluar tidak boleh negatif',
            'kilometer_masuk.integer' => 'Kilometer masuk harus berupa angka',
            'kilometer_masuk.min' => 'Kilometer masuk tidak boleh negatif',
        ]);

        $serahterima = SerahterimaBook::findOrFail($id);

        $data = $request->only([
            'id_rental',
            // ✅ NEW: Include all fields including nama_penerima_masuk & nama_penyerah_masuk
            'jam_keluar',
            'jam_masuk',
            'kondisi_kendaraan_keluar',
            'kondisi_kendaraan_masuk',
            'kilometer_keluar',
            'kilometer_masuk',
            'indikator_bbm_keluar',
            'indikator_bbm_masuk',
            'nama_penerima_keluar',
            'nama_penyerah_keluar',
            'nama_penerima_masuk',
            'nama_penyerah_masuk',
            'no_telp',
            'tanggal_keluar',
            'tanggal_masuk',
            'catatan_keluar',
            'catatan_masuk',
        ]);

        // Upload file masuk
        if ($request->hasFile('file_masuk')) {
            // Hapus file lama
            if ($serahterima->file_masuk) {
                Storage::disk('public')->delete($serahterima->file_masuk);
            }
            $data['file_masuk'] = $request->file('file_masuk')->store('serahterima/booking', 'public');
        }

        // Upload file keluar
        if ($request->hasFile('file_keluar')) {
            // Hapus file lama
            if ($serahterima->file_keluar) {
                Storage::disk('public')->delete($serahterima->file_keluar);
            }
            $data['file_keluar'] = $request->file('file_keluar')->store('serahterima/booking', 'public');
        }

        $serahterima->update($data);

        return redirect()->route('serahterima.index', ['tab' => 'booking'])
            ->with('success', 'Data serah terima booking berhasil diupdate');
    }

    /**
     * Delete booking serah terima
     */
    public function destroyBooking($id)
    {
        $serahterima = SerahterimaBook::findOrFail($id);

        // Hapus file
        if ($serahterima->file_masuk) {
            Storage::disk('public')->delete($serahterima->file_masuk);
        }
        if ($serahterima->file_keluar) {
            Storage::disk('public')->delete($serahterima->file_keluar);
        }

        $serahterima->delete();

        return redirect()->route('serahterima.index', ['tab' => 'booking'])
            ->with('success', 'Data serah terima booking berhasil dihapus');
    }

    /**
     * Store kontrak serah terima
     */
    public function storeKontrak(Request $request)
    {
        $request->validate([
            'idkontrak' => 'nullable|exists:inv_kontraks,id',
            'id_rental' => 'required|exists:rentals,id',
            'file_keluar' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            // ✅ NEW: 12 Fields validation
            'jam_keluar' => 'nullable|date_format:H:i',
            'jam_masuk' => 'nullable|date_format:H:i',
            'kondisi_kendaraan_keluar' => 'nullable|string|max:500',
            'kondisi_kendaraan_masuk' => 'nullable|string|max:500',
            'kilometer_keluar' => 'nullable|integer|min:0',
            'kilometer_masuk' => 'nullable|integer|min:0',
            'indikator_bbm_keluar' => 'nullable|string|max:50',
            'indikator_bbm_masuk' => 'nullable|string|max:50',
            'nama_penerima_keluar' => 'nullable|string|max:255',
            'nama_penyerah_keluar' => 'nullable|string|max:255',
 'nama_penerima_masuk' => 'nullable|string|max:255',
 'nama_penyerah_masuk' => 'nullable|string|max:255',
 'no_telp' => 'nullable|string|max:20',
            'tanggal_keluar' => 'nullable|date',
            'tanggal_masuk' => 'nullable|date',
            'catatan_keluar' => 'nullable|string',
            'catatan_masuk' => 'nullable|string',
        ], [
            'idkontrak.exists' => 'Kontrak tidak ditemukan',
            'id_rental.required' => 'Rental wajib dipilih',
            'id_rental.exists' => 'Rental tidak ditemukan',
            'file_keluar.mimes' => 'File keluar harus berformat PDF, JPG, JPEG, atau PNG',
            'file_keluar.max' => 'File keluar maksimal 5MB',
            'jam_keluar.date_format' => 'Format jam keluar tidak valid (HH:MM)',
            'jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM)',
            'kilometer_keluar.integer' => 'Kilometer keluar harus berupa angka',
            'kilometer_keluar.min' => 'Kilometer keluar tidak boleh negatif',
            'kilometer_masuk.integer' => 'Kilometer masuk harus berupa angka',
            'kilometer_masuk.min' => 'Kilometer masuk tidak boleh negatif',
        ]);

        $data = $request->only([
            'idkontrak', 
            'id_rental',
            // ✅ NEW: Include all fields including nama_penerima_masuk & nama_penyerah_masuk
            'jam_keluar',
            'jam_masuk',
            'kondisi_kendaraan_keluar',
            'kondisi_kendaraan_masuk',
            'kilometer_keluar',
            'kilometer_masuk',
            'indikator_bbm_keluar',
            'indikator_bbm_masuk',
            'nama_penerima_keluar',
            'nama_penyerah_keluar',
            'nama_penerima_masuk',
            'nama_penyerah_masuk',
            'no_telp',
            'tanggal_keluar',
            'tanggal_masuk',
            'catatan_keluar',
            'catatan_masuk',
        ]);

        // Upload file keluar
        if ($request->hasFile('file_keluar')) {
            $data['file_keluar'] = $request->file('file_keluar')->store('serahterima/kontrak', 'public');
        }

        SerahterimaKontrak::create($data);

        return redirect()->route('serahterima.index', ['tab' => 'kontrak'])
            ->with('success', 'Data serah terima kontrak berhasil ditambahkan');
    }

    /**
     * Store multiple kontrak serah terima
     */
    public function storeMultipleKontrak(Request $request)
    {
        $request->validate([
            'rentals' => 'required|array|min:1',
            'rentals.*.idkontrak' => 'nullable|exists:inv_kontraks,id',
            'rentals.*.id_rental' => 'required|exists:rentals,id|distinct',
            'rentals.*.file_keluar' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'rentals.*.jam_keluar' => 'nullable|date_format:H:i',
            'rentals.*.jam_masuk' => 'nullable|date_format:H:i',
            'rentals.*.kondisi_kendaraan_keluar' => 'nullable|string|max:500',
            'rentals.*.kondisi_kendaraan_masuk' => 'nullable|string|max:500',
            'rentals.*.kilometer_keluar' => 'nullable|integer|min:0',
            'rentals.*.kilometer_masuk' => 'nullable|integer|min:0',
            'rentals.*.indikator_bbm_keluar' => 'nullable|string|max:50',
            'rentals.*.indikator_bbm_masuk' => 'nullable|string|max:50',
            'rentals.*.nama_penerima_keluar' => 'nullable|string|max:255',
            'rentals.*.nama_penyerah_keluar' => 'nullable|string|max:255',
            'rentals.*.nama_penerima_masuk' => 'nullable|string|max:255',
            'rentals.*.nama_penyerah_masuk' => 'nullable|string|max:255',
            'rentals.*.no_telp' => 'nullable|string|max:20',
            'rentals.*.tanggal_keluar' => 'nullable|date',
            'rentals.*.tanggal_masuk' => 'nullable|date',
            'rentals.*.catatan_keluar' => 'nullable|string',
            'rentals.*.catatan_masuk' => 'nullable|string',
        ], [
            'rentals.required' => 'Minimal harus ada 1 rental',
            'rentals.*.idkontrak.exists' => 'Kontrak tidak ditemukan',
            'rentals.*.id_rental.required' => 'Rental wajib dipilih',
            'rentals.*.id_rental.exists' => 'Rental tidak ditemukan',
            'rentals.*.id_rental.distinct' => 'Rental tidak boleh duplikat dalam 1 form',
            'rentals.*.file_keluar.mimes' => 'File keluar harus berformat PDF, JPG, JPEG, atau PNG',
            'rentals.*.file_keluar.max' => 'File keluar maksimal 5MB',
            'rentals.*.jam_keluar.date_format' => 'Format jam keluar tidak valid (HH:MM)',
            'rentals.*.jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM)',
            'rentals.*.kilometer_keluar.integer' => 'Kilometer keluar harus berupa angka',
            'rentals.*.kilometer_keluar.min' => 'Kilometer keluar tidak boleh negatif',
            'rentals.*.kilometer_masuk.integer' => 'Kilometer masuk harus berupa angka',
            'rentals.*.kilometer_masuk.min' => 'Kilometer masuk tidak boleh negatif',
        ]);

        $successCount = 0;
        
        foreach ($request->rentals as $index => $rentalData) {
            $data = [
                'idkontrak' => $rentalData['idkontrak'] ?? null,
                'id_rental' => $rentalData['id_rental'],
                'jam_keluar' => $rentalData['jam_keluar'] ?? null,
                'jam_masuk' => $rentalData['jam_masuk'] ?? null,
                'kondisi_kendaraan_keluar' => $rentalData['kondisi_kendaraan_keluar'] ?? null,
                'kondisi_kendaraan_masuk' => $rentalData['kondisi_kendaraan_masuk'] ?? null,
                'kilometer_keluar' => $rentalData['kilometer_keluar'] ?? null,
                'kilometer_masuk' => $rentalData['kilometer_masuk'] ?? null,
                'indikator_bbm_keluar' => $rentalData['indikator_bbm_keluar'] ?? null,
                'indikator_bbm_masuk' => $rentalData['indikator_bbm_masuk'] ?? null,
                'nama_penerima_keluar' => $rentalData['nama_penerima_keluar'] ?? null,
                'nama_penyerah_keluar' => $rentalData['nama_penyerah_keluar'] ?? null,
                'nama_penerima_masuk' => $rentalData['nama_penerima_masuk'] ?? null,
                'nama_penyerah_masuk' => $rentalData['nama_penyerah_masuk'] ?? null,
                'no_telp' => $rentalData['no_telp'] ?? null,
                'tanggal_keluar' => $rentalData['tanggal_keluar'] ?? null,
                'tanggal_masuk' => $rentalData['tanggal_masuk'] ?? null,
                'catatan_keluar' => $rentalData['catatan_keluar'] ?? null,
                'catatan_masuk' => $rentalData['catatan_masuk'] ?? null,
            ];

            // Upload file keluar jika ada
            if ($request->hasFile("rentals.$index.file_keluar")) {
                $data['file_keluar'] = $request->file("rentals.$index.file_keluar")
                    ->store('serahterima/kontrak', 'public');
            }

            SerahterimaKontrak::create($data);
            $successCount++;
        }

        return redirect()->route('serahterima.index', ['tab' => 'kontrak'])
            ->with('success', "Berhasil menambahkan $successCount data serah terima kontrak");
    }

    /**
     * Update kontrak serah terima
     */
    public function updateKontrak(Request $request, $id)
    {
        $request->validate([
            'idkontrak' => 'nullable|exists:inv_kontraks,id',
            'id_rental' => 'required|exists:rentals,id',
            'file_masuk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_keluar' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            // ✅ NEW: 12 Fields validation
            'jam_keluar' => 'nullable|date_format:H:i',
            'jam_masuk' => 'nullable|date_format:H:i',
            'kondisi_kendaraan_keluar' => 'nullable|string|max:500',
            'kondisi_kendaraan_masuk' => 'nullable|string|max:500',
            'kilometer_keluar' => 'nullable|integer|min:0',
            'kilometer_masuk' => 'nullable|integer|min:0',
            'indikator_bbm_keluar' => 'nullable|string|max:50',
            'indikator_bbm_masuk' => 'nullable|string|max:50',
            'nama_penerima_keluar' => 'nullable|string|max:255',
            'nama_penyerah_keluar' => 'nullable|string|max:255',
 'nama_penerima_masuk' => 'nullable|string|max:255',
 'nama_penyerah_masuk' => 'nullable|string|max:255',
 'no_telp' => 'nullable|string|max:20',
            'tanggal_keluar' => 'nullable|date',
            'tanggal_masuk' => 'nullable|date',
            'catatan_keluar' => 'nullable|string',
            'catatan_masuk' => 'nullable|string',
        ], [
            'idkontrak.exists' => 'Kontrak tidak ditemukan',
            'id_rental.required' => 'Rental wajib dipilih',
            'id_rental.exists' => 'Rental tidak ditemukan',
            'file_masuk.mimes' => 'File masuk harus berformat PDF, JPG, JPEG, atau PNG',
            'file_masuk.max' => 'File masuk maksimal 5MB',
            'file_keluar.mimes' => 'File keluar harus berformat PDF, JPG, JPEG, atau PNG',
            'file_keluar.max' => 'File keluar maksimal 5MB',
            'jam_keluar.date_format' => 'Format jam keluar tidak valid (HH:MM)',
            'jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM)',
            'kilometer_keluar.integer' => 'Kilometer keluar harus berupa angka',
            'kilometer_keluar.min' => 'Kilometer keluar tidak boleh negatif',
            'kilometer_masuk.integer' => 'Kilometer masuk harus berupa angka',
            'kilometer_masuk.min' => 'Kilometer masuk tidak boleh negatif',
        ]);

        $serahterima = SerahterimaKontrak::findOrFail($id);

        $data = $request->only([
            'idkontrak', 
            'id_rental',
            // ✅ NEW: Include all fields including nama_penerima_masuk & nama_penyerah_masuk
            'jam_keluar',
            'jam_masuk',
            'kondisi_kendaraan_keluar',
            'kondisi_kendaraan_masuk',
            'kilometer_keluar',
            'kilometer_masuk',
            'indikator_bbm_keluar',
            'indikator_bbm_masuk',
            'nama_penerima_keluar',
            'nama_penyerah_keluar',
            'nama_penerima_masuk',
            'nama_penyerah_masuk',
            'no_telp',
            'tanggal_keluar',
            'tanggal_masuk',
            'catatan_keluar',
            'catatan_masuk',
        ]);

        // Upload file masuk
        if ($request->hasFile('file_masuk')) {
            // Hapus file lama
            if ($serahterima->file_masuk) {
                Storage::disk('public')->delete($serahterima->file_masuk);
            }
            $data['file_masuk'] = $request->file('file_masuk')->store('serahterima/kontrak', 'public');
        }

        // Upload file keluar
        if ($request->hasFile('file_keluar')) {
            // Hapus file lama
            if ($serahterima->file_keluar) {
                Storage::disk('public')->delete($serahterima->file_keluar);
            }
            $data['file_keluar'] = $request->file('file_keluar')->store('serahterima/kontrak', 'public');
        }

        $serahterima->update($data);

        return redirect()->route('serahterima.index', ['tab' => 'kontrak'])
            ->with('success', 'Data serah terima kontrak berhasil diupdate');
    }

    /**
     * Delete kontrak serah terima
     */
    public function destroyKontrak($id)
    {
        $serahterima = SerahterimaKontrak::findOrFail($id);

        // Hapus file
        if ($serahterima->file_masuk) {
            Storage::disk('public')->delete($serahterima->file_masuk);
        }
        if ($serahterima->file_keluar) {
            Storage::disk('public')->delete($serahterima->file_keluar);
        }

        $serahterima->delete();

        return redirect()->route('serahterima.index', ['tab' => 'kontrak'])
            ->with('success', 'Data serah terima kontrak berhasil dihapus');
    }

    /**
     * Update data masuk booking only
     */
    public function updateMasukBooking(Request $request, $id)
    {
        $request->validate([
            'file_masuk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'jam_masuk' => 'nullable|date_format:H:i',
            'kondisi_kendaraan_masuk' => 'nullable|string|max:500',
            'kilometer_masuk' => 'nullable|integer|min:0',
            'indikator_bbm_masuk' => 'nullable|string|max:50',
            'nama_penerima_masuk' => 'nullable|string|max:255',
            'nama_penyerah_masuk' => 'nullable|string|max:255',
            'tanggal_masuk' => 'nullable|date',
            'catatan_masuk' => 'nullable|string',
        ], [
            'file_masuk.mimes' => 'File masuk harus berformat PDF, JPG, JPEG, atau PNG',
            'file_masuk.max' => 'File masuk maksimal 5MB',
            'jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM)',
            'kilometer_masuk.integer' => 'Kilometer masuk harus berupa angka',
            'kilometer_masuk.min' => 'Kilometer masuk tidak boleh negatif',
        ]);

        $serahterima = SerahterimaBook::findOrFail($id);

        $data = $request->only([
            'jam_masuk',
            'kondisi_kendaraan_masuk',
            'kilometer_masuk',
            'indikator_bbm_masuk',
            'nama_penerima_masuk',
            'nama_penyerah_masuk',
            'tanggal_masuk',
            'catatan_masuk',
        ]);

        // Upload file masuk
        if ($request->hasFile('file_masuk')) {
            // Hapus file lama
            if ($serahterima->file_masuk) {
                Storage::disk('public')->delete($serahterima->file_masuk);
            }
            $data['file_masuk'] = $request->file('file_masuk')->store('serahterima/booking', 'public');
        }

        $serahterima->update($data);

        return redirect()->route('serahterima.index', ['tab' => 'booking'])
            ->with('success', 'Data masuk booking berhasil diupdate');
    }

    /**
     * Update data masuk kontrak only
     */
    public function updateMasukKontrak(Request $request, $id)
    {
        $request->validate([
            'file_masuk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'jam_masuk' => 'nullable|date_format:H:i',
            'kondisi_kendaraan_masuk' => 'nullable|string|max:500',
            'kilometer_masuk' => 'nullable|integer|min:0',
            'indikator_bbm_masuk' => 'nullable|string|max:50',
            'nama_penerima_masuk' => 'nullable|string|max:255',
            'nama_penyerah_masuk' => 'nullable|string|max:255',
            'tanggal_masuk' => 'nullable|date',
            'catatan_masuk' => 'nullable|string',
        ], [
            'file_masuk.mimes' => 'File masuk harus berformat PDF, JPG, JPEG, atau PNG',
            'file_masuk.max' => 'File masuk maksimal 5MB',
            'jam_masuk.date_format' => 'Format jam masuk tidak valid (HH:MM)',
            'kilometer_masuk.integer' => 'Kilometer masuk harus berupa angka',
            'kilometer_masuk.min' => 'Kilometer masuk tidak boleh negatif',
        ]);

        $serahterima = SerahterimaKontrak::findOrFail($id);

        $data = $request->only([
            'jam_masuk',
            'kondisi_kendaraan_masuk',
            'kilometer_masuk',
            'indikator_bbm_masuk',
            'nama_penerima_masuk',
            'nama_penyerah_masuk',
            'tanggal_masuk',
            'catatan_masuk',
        ]);

        // Upload file masuk
        if ($request->hasFile('file_masuk')) {
            // Hapus file lama
            if ($serahterima->file_masuk) {
                Storage::disk('public')->delete($serahterima->file_masuk);
            }
            $data['file_masuk'] = $request->file('file_masuk')->store('serahterima/kontrak', 'public');
        }

        $serahterima->update($data);

        return redirect()->route('serahterima.index', ['tab' => 'kontrak'])
            ->with('success', 'Data masuk kontrak berhasil diupdate');
    }
}

