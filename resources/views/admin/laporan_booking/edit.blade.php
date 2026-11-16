@extends('admin.layouts.app')

@section('title', 'Edit Laporan Booking')

@section('content')
<div class="container mx-auto px-4 py-6">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Laporan Booking</h1>
            <p class="text-sm text-gray-500 mt-1">Ubah data laporan booking</p>
        </div>
        <a href="{{ route('laporan-booking.index') }}" 
           class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Alert Error --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
            <p class="font-semibold mb-2"><i class="fa fa-exclamation-circle mr-2"></i>Terjadi Kesalahan:</p>
            <ul class="list-disc ml-6 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('laporan-booking.update', $laporanBooking->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            {{-- No Rental --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-hashtag text-blue-500"></i> No Rental <span class="text-red-500">*</span>
                </label>
                <select name="rental_id" id="rental_id" required
                        class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">-- Pilih No Rental --</option>
                    @foreach($rentals as $rental)
                        <option value="{{ $rental->id }}" {{ old('rental_id', $laporanBooking->rental_id) == $rental->id ? 'selected' : '' }}>
                            {{ $rental->no_rental }} - {{ $rental->member->nama ?? 'N/A' }} ({{ $rental->kendaraan->no_polisi ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-calendar text-green-500"></i> Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $laporanBooking->tanggal->format('Y-m-d')) }}" required
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>

            {{-- Jumlah Laporan --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-file-alt text-purple-500"></i> Judul Laporan <span class="text-red-500">*</span>
                </label>
                <textarea name="jumlah_laporan" rows="4" required
                          placeholder="Contoh: Sudah terisi 50 liter bensin untuk perjalanan Jakarta-Bandung"
                          class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 resize-none">{{ old('jumlah_laporan', $laporanBooking->jumlah_laporan) }}</textarea>
                <p class="text-xs text-gray-500 mt-1.5">Jelaskan detail laporan (bensin, tol, parkir, dll)</p>
            </div>

            {{-- Harga Sewa --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-money-bill-wave text-orange-500"></i> Harga Sewa <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                    <input type="number" name="harga_sewa" id="harga_sewa" value="{{ old('harga_sewa', $laporanBooking->harga_sewa) }}" required min="0" step="1000"
                           placeholder="0"
                           class="w-full border-2 border-gray-200 rounded-lg pl-12 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>

            {{-- Total Harga Sewa --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-calculator text-teal-500"></i> Total Harga Sewa <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                    <input type="number" name="total_harga_sewa" id="total_harga_sewa" value="{{ old('total_harga_sewa', $laporanBooking->total_harga_sewa) }}" required min="0" step="1000"
                           placeholder="0"
                           class="w-full border-2 border-gray-200 rounded-lg pl-12 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <p class="text-xs text-gray-500 mt-1.5">Total akumulasi harga sewa sampai saat ini</p>
            </div>

            {{-- Lampiran Existing --}}
            @if($laporanBooking->lampiran && count($laporanBooking->lampiran) > 0)
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa fa-paperclip text-red-500"></i> Lampiran Saat Ini
                    </label>
                    <div class="border-2 border-gray-200 rounded-lg p-4 space-y-2">
                        @foreach($laporanBooking->lampiran as $index => $file)
                            <div class="flex items-center justify-between bg-gray-50 px-3 py-2 rounded-lg">
                                <div class="flex items-center gap-2">
                                    <i class="fa {{ str_ends_with($file['type'] ?? '', 'pdf') ? 'fa-file-pdf text-red-500' : 'fa-file-image text-blue-500' }} text-sm"></i>
                                    <a href="{{ asset($file['path']) }}" target="_blank" class="text-sm text-blue-600 hover:underline">
                                        {{ $file['name'] ?? 'File ' . ($index + 1) }}
                                    </a>
                                </div>
                                <form action="{{ route('laporan-booking.delete-lampiran', $laporanBooking->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="file_index" value="{{ $index }}">
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Lampiran Baru --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-paperclip text-red-500"></i> Tambah Lampiran Baru <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="lampiran[]" id="lampiran" multiple
                       accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                <p class="text-xs text-gray-500 mt-1.5">Format: JPG, PNG, PDF, DOC, DOCX. Max: 5MB per file. File baru akan ditambahkan ke lampiran yang sudah ada.</p>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-200">
            <button type="submit" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-bold transition-colors">
                <i class="fa fa-save mr-2"></i>Update Laporan Booking
            </button>
            <a href="{{ route('laporan-booking.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg text-sm font-semibold transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
