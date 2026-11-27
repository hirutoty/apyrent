<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sopir;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SopirController extends Controller
{
    /**
     * Display a listing of sopir.
     */
    public function index(Request $request)
    {
        $query = Sopir::query();

        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('no_telepon', 'like', '%' . $request->search . '%')
                  ->orWhere('alamat', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status_aktif
        if ($request->status_aktif) {
            $query->where('status_aktif', $request->status_aktif);
        }

        // Filter by status_kerja (tipe kerja)
        if ($request->status_kerja) {
            $query->where('status_kerja', $request->status_kerja);
        }

        // Filter by status_bayar (langsung dari kolom sopirs)
        if ($request->status_bayar) {
            $query->where('status_bayar', $request->status_bayar);
        }

        $sopirs = $query->latest()->paginate(15);

        return view('admin.sopir.index', compact('sopirs'));
    }

    /**
     * Show the form for creating a new sopir.
     */
    public function create()
    {
        return view('admin.sopir.create');
    }

    /**
     * Store a newly created sopir in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20',
            'kk' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:50',
            'sim' => 'nullable|string|max:50',
            'jenis_sim' => 'nullable|string|max:10',
            'masa_berlaku_sim' => 'nullable|date',
            'tanggal_bergabung' => 'nullable|date',
            'tarif' => 'nullable|numeric|min:0',
            'nama_bank' => 'required|string|max:255',
            'no_rekening' => 'required|string|max:255',
            'status_aktif' => 'nullable|in:aktif,free,nonaktif',
            'status_kerja' => 'nullable|in:on-call,freelance,probation,permanent,contract',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'keluarga.*.nama_keluarga' => 'required_with:keluarga|string|max:255',
            'keluarga.*.hubungan_keluarga' => 'required_with:keluarga|string|max:100',
            'keluarga.*.jk_keluarga' => 'required_with:keluarga|in:Laki-laki,Perempuan',
            'keluarga.*.nik' => 'nullable|string|max:20',
            'keluarga.*.no_hp' => 'nullable|string|max:50',
            'keluarga.*.tempat_lahir' => 'nullable|string|max:255',
            'keluarga.*.tanggal_lahir' => 'nullable|date',
            'keluarga.*.alamat_keluarga' => 'nullable|string',
            'keluarga.*.attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ];

        $request->validate($rules);

        $sopir = new Sopir($request->except('attachments', 'keluarga'));
        $sopir->status_aktif = $request->status_aktif ?? 'free';
        $sopir->status_kerja = $request->status_kerja ?? 'on-call';
        $sopir->status_bayar = 'lunas';

        // Handle multiple file uploads
        if ($request->hasFile('attachments')) {
            $pathDir = public_path('sopir/attachments');
            if (!file_exists($pathDir)) mkdir($pathDir, 0777, true);
            
            $attachments = [];
            foreach ($request->file('attachments') as $file) {
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '_' . $originalName . '.' . $extension;
                $file->move($pathDir, $filename);
                $attachments[] = $filename;
            }
            $sopir->file_attachments = $attachments;
        }

        $sopir->save();

        // Handle keluarga data (if provided)
        if ($request->has('keluarga')) {
            foreach ($request->keluarga as $keluargaData) {
                if (empty($keluargaData['nama_keluarga'])) continue;

                $keluarga = new \App\Models\SopirKeluarga();
                $keluarga->sopir_id = $sopir->id;
                $keluarga->nama_keluarga = $keluargaData['nama_keluarga'];
                $keluarga->hubungan_keluarga = $keluargaData['hubungan_keluarga'];
                $keluarga->jk_keluarga = $keluargaData['jk_keluarga'];
                $keluarga->nik = $keluargaData['nik'] ?? null;
                $keluarga->no_hp = $keluargaData['no_hp'] ?? null;
                $keluarga->tempat_lahir = $keluargaData['tempat_lahir'] ?? null;
                $keluarga->tanggal_lahir = $keluargaData['tanggal_lahir'] ?? null;
                $keluarga->alamat_keluarga = $keluargaData['alamat_keluarga'] ?? null;

                // Handle keluarga attachments
                if (isset($keluargaData['attachments']) && is_array($keluargaData['attachments'])) {
                    $pathDir = public_path('sopir/keluarga_attachments');
                    if (!file_exists($pathDir)) mkdir($pathDir, 0777, true);
                    
                    $keluargaAttachments = [];
                    foreach ($keluargaData['attachments'] as $file) {
                        if ($file instanceof \Illuminate\Http\UploadedFile) {
                            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                            $extension = $file->getClientOriginalExtension();
                            $filename = time() . '_' . uniqid() . '_' . $originalName . '.' . $extension;
                            $file->move($pathDir, $filename);
                            $keluargaAttachments[] = $filename;
                        }
                    }
                    $keluarga->file_attachments = $keluargaAttachments;
                }

                $keluarga->save();
            }
        }

        return redirect()->route('sopir.index')
            ->with('success', 'Data sopir berhasil ditambahkan');
    }

    /**
     * Display the specified sopir.
     */
    public function show($id)
    {
        $sopir = Sopir::with('keluargas')->findOrFail($id);
        
        // Return JSON for AJAX request
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $sopir->id,
                    'nama' => $sopir->nama,
                    'nik' => $sopir->nik,
                    'kk' => $sopir->kk,
                    'jenis_kelamin' => $sopir->jenis_kelamin,
                    'tempat_lahir' => $sopir->tempat_lahir,
                    'tanggal_lahir' => $sopir->tanggal_lahir?->format('d-m-Y'),
                    'email' => $sopir->email,
                    'alamat' => $sopir->alamat,
                    'no_telepon' => $sopir->no_telepon,
                    'sim' => $sopir->sim,
                    'jenis_sim' => $sopir->jenis_sim,
                    'masa_berlaku_sim' => $sopir->masa_berlaku_sim?->format('d-m-Y'),
                    'tanggal_bergabung' => $sopir->tanggal_bergabung?->format('d-m-Y'),
                    'tarif' => $sopir->tarif ? 'Rp ' . number_format($sopir->tarif, 0, ',', '.') : null,
                    'nama_bank' => $sopir->nama_bank,
                    'no_rekening' => $sopir->no_rekening,
                    'status_aktif' => $sopir->status_aktif,
                    'status_kerja' => $sopir->status_kerja,
                    'status_bayar' => $sopir->status_bayar,
                    'attachments' => $sopir->file_attachments ?? [],
                    'keluargas' => $sopir->keluargas->map(function($k) {
                        return [
                            'id' => $k->id,
                            'nama_keluarga' => $k->nama_keluarga,
                            'hubungan_keluarga' => $k->hubungan_keluarga,
                            'jk_keluarga' => $k->jk_keluarga,
                            'nik' => $k->nik,
                            'no_hp' => $k->no_hp,
                            'tempat_lahir' => $k->tempat_lahir,
                            'tanggal_lahir' => $k->tanggal_lahir?->format('d-m-Y'),
                            'alamat_keluarga' => $k->alamat_keluarga,
                            'file_attachments' => $k->file_attachments ?? [],
                        ];
                    })
                ]
            ]);
        }

        return view('admin.sopir.show', compact('sopir'));
    }

    /**
     * Show the form for editing the specified sopir.
     */
    public function edit($id)
    {
        $sopir = Sopir::findOrFail($id);
        return view('admin.sopir.edit', compact('sopir'));
    }

    /**
     * Update the specified sopir in storage.
     */
    public function update(Request $request, $id)
    {
        $sopir = Sopir::findOrFail($id);

        $rules = [
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20',
            'kk' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:50',
            'sim' => 'nullable|string|max:50',
            'jenis_sim' => 'nullable|string|max:10',
            'masa_berlaku_sim' => 'nullable|date',
            'tanggal_bergabung' => 'nullable|date',
            'tarif' => 'nullable|numeric|min:0',
            'nama_bank' => 'required|string|max:255',
            'no_rekening' => 'required|string|max:255',
            'status_aktif' => 'nullable|in:aktif,free,nonaktif',
            'status_kerja' => 'nullable|in:on-call,freelance,probation,permanent,contract',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'keluarga.*.nama_keluarga' => 'required_with:keluarga|string|max:255',
            'keluarga.*.hubungan_keluarga' => 'required_with:keluarga|string|max:100',
            'keluarga.*.jk_keluarga' => 'required_with:keluarga|in:Laki-laki,Perempuan',
            'keluarga.*.nik' => 'nullable|string|max:20',
            'keluarga.*.no_hp' => 'nullable|string|max:50',
            'keluarga.*.tempat_lahir' => 'nullable|string|max:255',
            'keluarga.*.tanggal_lahir' => 'nullable|date',
            'keluarga.*.alamat_keluarga' => 'nullable|string',
            'keluarga.*.attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ];

        $request->validate($rules);

        $sopir->fill($request->except('attachments', 'keluarga'));

        // Handle new file uploads (append to existing)
        if ($request->hasFile('attachments')) {
            $pathDir = public_path('sopir/attachments');
            if (!file_exists($pathDir)) mkdir($pathDir, 0777, true);
            
            $existingAttachments = $sopir->file_attachments ?? [];
            $newAttachments = [];
            
            foreach ($request->file('attachments') as $file) {
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '_' . $originalName . '.' . $extension;
                $file->move($pathDir, $filename);
                $newAttachments[] = $filename;
            }
            
            $sopir->file_attachments = array_merge($existingAttachments, $newAttachments);
        }

        $sopir->save();

        // Handle keluarga data (update or create)
        if ($request->has('keluarga')) {
            $submittedIds = [];
            
            foreach ($request->keluarga as $keluargaData) {
                if (empty($keluargaData['nama_keluarga'])) continue;

                // Check if updating existing or creating new
                if (!empty($keluargaData['id'])) {
                    $keluarga = \App\Models\SopirKeluarga::find($keluargaData['id']);
                    if ($keluarga && $keluarga->sopir_id == $sopir->id) {
                        $submittedIds[] = $keluarga->id;
                    } else {
                        $keluarga = new \App\Models\SopirKeluarga();
                        $keluarga->sopir_id = $sopir->id;
                    }
                } else {
                    $keluarga = new \App\Models\SopirKeluarga();
                    $keluarga->sopir_id = $sopir->id;
                }

                $keluarga->nama_keluarga = $keluargaData['nama_keluarga'];
                $keluarga->hubungan_keluarga = $keluargaData['hubungan_keluarga'];
                $keluarga->jk_keluarga = $keluargaData['jk_keluarga'];
                $keluarga->nik = $keluargaData['nik'] ?? null;
                $keluarga->no_hp = $keluargaData['no_hp'] ?? null;
                $keluarga->tempat_lahir = $keluargaData['tempat_lahir'] ?? null;
                $keluarga->tanggal_lahir = $keluargaData['tanggal_lahir'] ?? null;
                $keluarga->alamat_keluarga = $keluargaData['alamat_keluarga'] ?? null;

                // Handle keluarga attachments (replace if new files uploaded)
                if (isset($keluargaData['attachments']) && is_array($keluargaData['attachments'])) {
                    $hasNewFiles = false;
                    foreach ($keluargaData['attachments'] as $file) {
                        if ($file instanceof \Illuminate\Http\UploadedFile) {
                            $hasNewFiles = true;
                            break;
                        }
                    }

                    if ($hasNewFiles) {
                        // Delete old attachments
                        if ($keluarga->file_attachments) {
                            foreach ($keluarga->file_attachments as $oldFile) {
                                $oldPath = public_path('sopir/keluarga_attachments/' . $oldFile);
                                if (file_exists($oldPath)) {
                                    unlink($oldPath);
                                }
                            }
                        }

                        // Upload new attachments
                        $pathDir = public_path('sopir/keluarga_attachments');
                        if (!file_exists($pathDir)) mkdir($pathDir, 0777, true);
                        
                        $keluargaAttachments = [];
                        foreach ($keluargaData['attachments'] as $file) {
                            if ($file instanceof \Illuminate\Http\UploadedFile) {
                                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                                $extension = $file->getClientOriginalExtension();
                                $filename = time() . '_' . uniqid() . '_' . $originalName . '.' . $extension;
                                $file->move($pathDir, $filename);
                                $keluargaAttachments[] = $filename;
                            }
                        }
                        $keluarga->file_attachments = $keluargaAttachments;
                    }
                }

                $keluarga->save();
                $submittedIds[] = $keluarga->id;
            }

            // Delete keluarga that were removed (not in submitted IDs)
            \App\Models\SopirKeluarga::where('sopir_id', $sopir->id)
                ->whereNotIn('id', $submittedIds)
                ->get()
                ->each(function($keluarga) {
                    // Delete attachments
                    if ($keluarga->file_attachments) {
                        foreach ($keluarga->file_attachments as $file) {
                            $filePath = public_path('sopir/keluarga_attachments/' . $file);
                            if (file_exists($filePath)) {
                                unlink($filePath);
                            }
                        }
                    }
                    $keluarga->delete();
                });
        } else {
            // If no keluarga data submitted, delete all existing keluarga
            $sopir->keluargas->each(function($keluarga) {
                if ($keluarga->file_attachments) {
                    foreach ($keluarga->file_attachments as $file) {
                        $filePath = public_path('sopir/keluarga_attachments/' . $file);
                        if (file_exists($filePath)) {
                            unlink($filePath);
                        }
                    }
                }
                $keluarga->delete();
            });
        }

        return redirect()->route('sopir.index')
            ->with('success', 'Data sopir berhasil diupdate');
    }

    /**
     * Remove the specified sopir from storage.
     */
    public function destroy($id)
    {
        $sopir = Sopir::findOrFail($id);

        // Check if sopir has active rental
        if ($sopir->isAktif()) {
            return back()->with('error', 'Sopir sedang aktif dalam rental. Tidak dapat dihapus.');
        }

        // Delete all file attachments
        if ($sopir->file_attachments) {
            foreach ($sopir->file_attachments as $file) {
                $filePath = public_path('sopir/attachments/' . $file);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $sopir->delete();

        return redirect()->route('sopir.index')
            ->with('success', 'Data sopir berhasil dihapus');
    }

    /**
     * Delete specific attachment from sopir
     */
    public function deleteAttachment(Request $request, $id)
    {
        $sopir = Sopir::findOrFail($id);
        $filename = $request->filename;

        if ($sopir->file_attachments) {
            $attachments = $sopir->file_attachments;
            
            // Remove file from array
            $attachments = array_filter($attachments, function($file) use ($filename) {
                return $file !== $filename;
            });
            
            // Delete physical file
            $filePath = public_path('sopir/attachments/' . $filename);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            $sopir->file_attachments = array_values($attachments);
            $sopir->save();
            
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    /**
     * API: Get sopir data for autosuggest
     */
    public function getSopirData($id)
    {
        $sopir = Sopir::findOrFail($id);
        
        return response()->json([
            'id' => $sopir->id,
            'nama' => $sopir->nama,
            'alamat' => $sopir->alamat,
            'no_telepon' => $sopir->no_telepon,
            'nama_bank' => $sopir->nama_bank,
            'no_rekening' => $sopir->no_rekening,
            'status_aktif' => $sopir->status_aktif,
            'status_kerja' => $sopir->status_kerja,
        ]);
    }

    /**
     * API: Search sopir for autosuggest
     */
    public function searchSopir(Request $request)
    {
        $query = $request->get('q', '');
        
        $sopirs = Sopir::where('nama', 'like', '%' . $query . '%')
            ->orWhere('no_telepon', 'like', '%' . $query . '%')
            ->limit(10)
            ->get(['id', 'nama', 'no_telepon', 'status_aktif', 'status_kerja']);

        return response()->json($sopirs);
    }

    /**
     * API: Get keluarga data for sopir (for edit modal)
     */
    public function getKeluargaData($id)
    {
        $keluargas = \App\Models\SopirKeluarga::where('sopir_id', $id)->get();
        
        $data = $keluargas->map(function($k) {
            return [
                'id' => $k->id,
                'nama_keluarga' => $k->nama_keluarga,
                'hubungan_keluarga' => $k->hubungan_keluarga,
                'jk_keluarga' => $k->jk_keluarga,
                'nik' => $k->nik,
                'no_hp' => $k->no_hp,
                'tempat_lahir' => $k->tempat_lahir,
                'tanggal_lahir' => $k->tanggal_lahir?->format('Y-m-d'),
                'alamat_keluarga' => $k->alamat_keluarga,
                'file_attachments' => $k->file_attachments ?? [],
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Update status bayar sopir menjadi lunas
     */
    public function updateStatusBayar($id)
    {
        try {
            $sopir = Sopir::findOrFail($id);
            
            $sopir->status_bayar = 'lunas';
            $sopir->save();

            return redirect()->back()->with('success', 'Status pembayaran sopir ' . $sopir->nama . ' berhasil diubah menjadi lunas.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengubah status pembayaran: ' . $e->getMessage());
        }
    }
}
