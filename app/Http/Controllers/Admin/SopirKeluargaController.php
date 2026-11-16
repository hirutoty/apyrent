<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SopirKeluarga;
use App\Models\Sopir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SopirKeluargaController extends Controller
{
    /**
     * Store a newly created keluarga
     */
    public function store(Request $request)
    {
        $request->validate([
            'sopir_id' => 'required|exists:sopirs,id',
            'nama_keluarga' => 'required|string|max:255',
            'hubungan_keluarga' => 'required|string|max:255',
            'jk_keluarga' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'nik' => 'nullable|string|max:20',
            'no_hp' => 'nullable|string|max:50',
            'alamat_keluarga' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $keluarga = new SopirKeluarga($request->except('attachments'));

        // Handle multiple file uploads
        if ($request->hasFile('attachments')) {
            $attachments = [];
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/sopir_keluarga_attachments', $filename);
                $attachments[] = $filename;
            }
            $keluarga->file_attachments = $attachments;
        }

        $keluarga->save();

        return redirect()->back()->with('success', 'Data keluarga berhasil ditambahkan');
    }

    /**
     * Show the specified keluarga
     */
    public function show($id)
    {
        $keluarga = SopirKeluarga::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $keluarga->id,
                'sopir_id' => $keluarga->sopir_id,
                'nama_keluarga' => $keluarga->nama_keluarga,
                'hubungan_keluarga' => $keluarga->hubungan_keluarga,
                'jk_keluarga' => $keluarga->jk_keluarga,
                'tempat_lahir' => $keluarga->tempat_lahir,
                'tanggal_lahir' => $keluarga->tanggal_lahir?->format('Y-m-d'),
                'nik' => $keluarga->nik,
                'no_hp' => $keluarga->no_hp,
                'alamat_keluarga' => $keluarga->alamat_keluarga,
                'attachments' => $keluarga->file_attachments ?? [],
            ]
        ]);
    }

    /**
     * Update the specified keluarga
     */
    public function update(Request $request, $id)
    {
        $keluarga = SopirKeluarga::findOrFail($id);

        $request->validate([
            'nama_keluarga' => 'required|string|max:255',
            'hubungan_keluarga' => 'required|string|max:255',
            'jk_keluarga' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'nik' => 'nullable|string|max:20',
            'no_hp' => 'nullable|string|max:50',
            'alamat_keluarga' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $keluarga->fill($request->except('attachments'));

        // Handle new file uploads (append to existing)
        if ($request->hasFile('attachments')) {
            $existingAttachments = $keluarga->file_attachments ?? [];
            $newAttachments = [];
            
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/sopir_keluarga_attachments', $filename);
                $newAttachments[] = $filename;
            }
            
            $keluarga->file_attachments = array_merge($existingAttachments, $newAttachments);
        }

        $keluarga->save();

        return redirect()->back()->with('success', 'Data keluarga berhasil diupdate');
    }

    /**
     * Remove the specified keluarga
     */
    public function destroy($id)
    {
        $keluarga = SopirKeluarga::findOrFail($id);

        // Delete all file attachments
        if ($keluarga->file_attachments) {
            foreach ($keluarga->file_attachments as $file) {
                Storage::delete('public/sopir_keluarga_attachments/' . $file);
            }
        }

        $keluarga->delete();

        return redirect()->back()->with('success', 'Data keluarga berhasil dihapus');
    }

    /**
     * Delete specific attachment from keluarga
     */
    public function deleteAttachment(Request $request, $id)
    {
        $keluarga = SopirKeluarga::findOrFail($id);
        $filename = $request->filename;

        if ($keluarga->file_attachments) {
            $attachments = $keluarga->file_attachments;
            
            // Remove file from array
            $attachments = array_filter($attachments, function($file) use ($filename) {
                return $file !== $filename;
            });
            
            // Delete physical file
            Storage::delete('public/sopir_keluarga_attachments/' . $filename);
            
            $keluarga->file_attachments = array_values($attachments);
            $keluarga->save();
            
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}
