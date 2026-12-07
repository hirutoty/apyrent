<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanBooking;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = LaporanBooking::with(['rental.member', 'rental.kendaraan']);

        // Filter by rental
        if ($request->filled('rental_id')) {
            $query->where('rental_id', $request->rental_id);
        }

        // Filter by date range
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $laporanBookings = $query->latest()->paginate(20);
        
        // Get rentals for filter dropdown
        $rentals = Rental::with('member')->latest()->get();

        return view('admin.laporan_booking.index', compact('laporanBookings', 'rentals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rentals = Rental::with(['member', 'kendaraan'])->latest()->get();
        return view('admin.laporan_booking.create', compact('rentals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \Log::info('=== LAPORAN BOOKING STORE START ===');
        \Log::info('Request Data', $request->all());
        
        $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'kendaraan_id' => 'nullable|exists:kendaraan,id',
            'tanggal' => 'required|date',
            'jumlah_laporan' => 'required|string',
            'dengan_sopir' => 'nullable|boolean',
            'nama_sopir' => 'required_if:dengan_sopir,1|nullable|string|max:255',
            'saldo' => 'required|numeric|min:0',
            'pengeluaran' => 'required|numeric|min:0',
            'lampiran' => 'nullable|array',
            'lampiran.*' => 'nullable|file|max:10240', // 10MB max, semua tipe file
        ], [
            'rental_id.required' => 'Kendaraan wajib dipilih',
            'rental_id.exists' => 'Kendaraan tidak valid',
            'tanggal.required' => 'Tanggal wajib diisi',
            'tanggal.date' => 'Tanggal tidak valid',
            'jumlah_laporan.required' => 'Jumlah Laporan wajib diisi',
            'nama_sopir.required_if' => 'Nama Sopir wajib diisi jika memilih Dengan Sopir',
            'saldo.required' => 'Saldo wajib diisi',
            'saldo.numeric' => 'Saldo harus berupa angka',
            'pengeluaran.required' => 'Pengeluaran wajib diisi',
            'pengeluaran.numeric' => 'Pengeluaran harus berupa angka',
            'lampiran.*.file' => 'Lampiran harus berupa file',
            'lampiran.*.max' => 'Ukuran lampiran maksimal 10MB',
        ]);

        \Log::info('Validation passed');

        DB::beginTransaction();
        try {
            // Handle file uploads
            $lampiranFiles = [];
            if ($request->hasFile('lampiran')) {
                $pathDir = public_path('uploads/laporan_booking');
                if (!file_exists($pathDir)) {
                    mkdir($pathDir, 0777, true);
                }
                
                foreach ($request->file('lampiran') as $file) {
                    if ($file && $file->isValid()) {
                        $originalName = $file->getClientOriginalName();
                        $extension = $file->getClientOriginalExtension();
                        $filename = time() . '_' . uniqid() . '.' . $extension;
                        
                        $file->move($pathDir, $filename);
                        
                        $lampiranFiles[] = [
                            'path' => 'uploads/laporan_booking/' . $filename,
                            'name' => $originalName,
                            'type' => $extension,
                        ];
                    }
                }
            }

            // Get rental dan ambil kendaraan_id
            // Jika ada kendaraan_id di request (mode 'all'), gunakan itu
            // Jika tidak (mode 'single'), ambil dari rental
            $selectedRental = \App\Models\Rental::findOrFail($request->rental_id);
            $kendaraanId = $request->input('kendaraan_id') ?? $selectedRental->kendaraan_id;
            
            LaporanBooking::create([
                'rental_id' => $request->rental_id,
                'kendaraan_id' => $kendaraanId,
                'tanggal' => $request->tanggal,
                'jumlah_laporan' => $request->jumlah_laporan,
                'saldo' => $request->saldo,
                'pengeluaran' => $request->pengeluaran,
                'lampiran' => !empty($lampiranFiles) ? $lampiranFiles : null,
            ]);

            \Log::info('Data saved to database');

            // ===== AUTO CREATE CASHFLOW ENTRY =====
            $rental = \App\Models\Rental::with(['kendaraan', 'sopir'])->findOrFail($request->rental_id);
            
            // Get current authenticated user
            $currentUser = auth()->user();
            
            // Map role to divisi
            $divisiMap = [
                'superadmin' => 'Superadmin',
                'keuangan' => 'Keuangan',
                'produksi' => 'Produksi',
            ];
            $divisi = $divisiMap[$currentUser->role] ?? 'Keuangan'; // Default ke Keuangan jika role tidak ada di map
            
            // Format keterangan: "Operasional Sopir dan Tarif Sopir - [Merk] - [No Rental] - [Nama Sopir]"
            $keterangan = sprintf(
                'Operasional Sopir dan Tarif Sopir - %s - %s - %s',
                $rental->kendaraan->merk ?? 'N/A',
                $rental->no_rental,
                $rental->sopir->nama ?? 'Tidak Ada Sopir'
            );
            
            // Create entry in keuangan table
            \App\Models\Keuangan::create([
                'reference' => 'LBKG-' . date('YmdHis') . '-' . $request->rental_id,
                'tanggal' => $request->tanggal,
                'user_id' => $currentUser->id,
                'divisi' => $divisi,
                'keterangan' => $keterangan,
                'kategori' => 'Pengeluaran',
                'pemasukan' => 0,
                'pengeluaran' => $request->pengeluaran,
                'sumber' => 'manual', // Karena diinput manual oleh user
            ]);
            
            \Log::info('Cashflow entry created', [
                'keterangan' => $keterangan, 
                'pengeluaran' => $request->pengeluaran,
                'user_id' => $currentUser->id,
                'divisi' => $divisi
            ]);

            DB::commit();
            \Log::info('Transaction committed successfully');
            
            // Redirect berdasarkan mode
            $mode = $request->input('mode', 'single');
            if ($mode === 'all') {
                return redirect()->route('rental.laporan-booking-all', $request->rental_id)
                    ->with('success', 'Laporan Booking berhasil ditambahkan');
            } else {
                return redirect()->route('rental.laporan-booking', $request->rental_id)
                    ->with('success', 'Laporan Booking berhasil ditambahkan');
            }
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Store failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Gagal menambahkan Laporan Booking: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $laporanBooking = LaporanBooking::with(['rental.member', 'rental.kendaraan'])->findOrFail($id);
        return view('admin.laporan_booking.show', compact('laporanBooking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $laporanBooking = LaporanBooking::with(['rental.member', 'rental.kendaraan'])->findOrFail($id);
        $rentals = Rental::with(['member', 'kendaraan'])->latest()->get();
        return view('admin.laporan_booking.edit', compact('laporanBooking', 'rentals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $laporanBooking = LaporanBooking::findOrFail($id);

        $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'kendaraan_id' => 'nullable|exists:kendaraan,id',
            'tanggal' => 'required|date',
            'jumlah_laporan' => 'required|string',
            'dengan_sopir' => 'nullable|boolean',
            'nama_sopir' => 'required_if:dengan_sopir,1|nullable|string|max:255',
            'saldo' => 'required|numeric|min:0',
            'pengeluaran' => 'required|numeric|min:0',
            'lampiran' => 'nullable|array',
            'lampiran.*' => 'nullable|file|max:10240', // 10MB max, semua tipe file
        ], [
            'rental_id.required' => 'No Rental wajib dipilih',
            'rental_id.exists' => 'No Rental tidak valid',
            'tanggal.required' => 'Tanggal wajib diisi',
            'tanggal.date' => 'Tanggal tidak valid',
            'jumlah_laporan.required' => 'Jumlah Laporan wajib diisi',
            'nama_sopir.required_if' => 'Nama Sopir wajib diisi jika memilih Dengan Sopir',
            'saldo.required' => 'Saldo wajib diisi',
            'saldo.numeric' => 'Saldo harus berupa angka',
            'pengeluaran.required' => 'Pengeluaran wajib diisi',
            'pengeluaran.numeric' => 'Pengeluaran harus berupa angka',
            'lampiran.*.file' => 'Lampiran harus berupa file',
            'lampiran.*.max' => 'Ukuran lampiran maksimal 10MB',
        ]);

        DB::beginTransaction();
        try {
            // Handle file uploads (append to existing)
            $existingLampiran = $laporanBooking->lampiran ?? [];
            if ($request->hasFile('lampiran')) {
                $pathDir = public_path('uploads/laporan_booking');
                if (!file_exists($pathDir)) {
                    mkdir($pathDir, 0777, true);
                }
                
                foreach ($request->file('lampiran') as $file) {
                    if ($file && $file->isValid()) {
                        $originalName = $file->getClientOriginalName();
                        $extension = $file->getClientOriginalExtension();
                        $filename = time() . '_' . uniqid() . '.' . $extension;
                        
                        $file->move($pathDir, $filename);
                        
                        $existingLampiran[] = [
                            'path' => 'uploads/laporan_booking/' . $filename,
                            'name' => $originalName,
                            'type' => $extension,
                        ];
                    }
                }
            }

            $laporanBooking->update([
                'rental_id' => $request->rental_id,
                'kendaraan_id' => $request->kendaraan_id,
                'tanggal' => $request->tanggal,
                'jumlah_laporan' => $request->jumlah_laporan,
                'saldo' => $request->saldo,
                'pengeluaran' => $request->pengeluaran,
                'lampiran' => !empty($existingLampiran) ? $existingLampiran : null,
            ]);

            DB::commit();
            
            // Redirect berdasarkan mode
            $mode = $request->input('mode', 'single');
            if ($mode === 'all') {
                return redirect()->route('rental.laporan-booking-all', $laporanBooking->rental_id)
                    ->with('success', 'Laporan Booking berhasil diupdate');
            } else {
                return redirect()->route('rental.laporan-booking', $laporanBooking->rental_id)
                    ->with('success', 'Laporan Booking berhasil diupdate');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal mengupdate Laporan Booking: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $laporanBooking = LaporanBooking::findOrFail($id);
            $rentalId = $request->input('rental_id', $laporanBooking->rental_id);
            $mode = $request->input('mode', 'single');
            
            // Delete files
            if ($laporanBooking->lampiran) {
                foreach ($laporanBooking->lampiran as $file) {
                    $filePath = public_path($file['path'] ?? '');
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
            }

            $laporanBooking->delete();

            DB::commit();
            
            // Redirect berdasarkan mode
            if ($mode === 'all') {
                return redirect()->route('rental.laporan-booking-all', $rentalId)
                    ->with('success', 'Laporan Booking berhasil dihapus');
            } else {
                return redirect()->route('rental.laporan-booking', $rentalId)
                    ->with('success', 'Laporan Booking berhasil dihapus');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus Laporan Booking: ' . $e->getMessage());
        }
    }

    /**
     * Delete lampiran file
     */
    public function deleteLampiran(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $laporanBooking = LaporanBooking::findOrFail($id);
            $lampiran = $laporanBooking->lampiran ?? [];
            $fileIndex = $request->input('file_index');

            if (isset($lampiran[$fileIndex])) {
                // Delete file
                $filePath = public_path($lampiran[$fileIndex]['path'] ?? '');
                if (file_exists($filePath)) {
                    unlink($filePath);
                }

                // Remove from array
                unset($lampiran[$fileIndex]);
                $lampiran = array_values($lampiran); // Re-index array

                $laporanBooking->update([
                    'lampiran' => !empty($lampiran) ? $lampiran : null,
                ]);
            }

            DB::commit();
            return back()->with('success', 'File lampiran berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus file: ' . $e->getMessage());
        }
    }
}
