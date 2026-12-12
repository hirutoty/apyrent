{{-- FORM TAMBAH RENTAL MULTI-VEHICLE --}}

{{-- VERSION: 2026-11-26 17:15:00 - FIX STATUS PEMBOOKINGAN --}}
{{-- ✅ CSS untuk notification animation --}}
<style>
@keyframes slide-left {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.animate-slide-left {
    animation: slide-left 0.3s ease-out;
}
</style>

<form id="rentalStoreForm" action="{{ route('rental.store') }}" method="POST" enctype="multipart/form-data" class="px-6 py-5 max-h-[calc(100vh-200px)] overflow-y-auto">
    @csrf

    {{-- ===============================================
         SECTION 1: DATA PELANGGAN (Tetap 1)
         =============================================== --}}
    <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-4 mb-5">
        <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
            <i class="fa fa-user-circle text-blue-600"></i> Data Pelanggan
        </h3>
        {{-- Baris 1: Nama | Nomor | Email | Jenis --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-3">
            <div class="relative">
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Nama Pelanggan <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan"
                    class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Ketik nama..."
                    autocomplete="off" required value="{{ old('nama_pelanggan') }}">
                <input type="hidden" name="member_id" id="member_id">
                <div id="member-result"
                    class="absolute z-50 w-full bg-white border rounded shadow hidden max-h-40 overflow-y-auto mt-1">
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Kontak <span class="text-red-500">*</span>
                </label>
                <input type="number" name="kontak_pelanggan" id="kontak_pelanggan" maxlength="15"
                    placeholder="08xxxxxxxxxx" class="w-full border rounded-lg px-3 py-2 text-sm"
                    required value="{{ old('kontak_pelanggan') }}">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Email <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="email" name="email_pelanggan" id="email_pelanggan"
                    placeholder="email@example.com" class="w-full border rounded-lg px-3 py-2 text-sm"
                    value="{{ old('email_pelanggan') }}">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Jenis Pelanggan <span class="text-red-500">*</span>
                </label>
                <select name="jenis_pelanggan" id="jenis_pelanggan"
                    class="w-full border rounded-lg px-3 py-2 text-sm" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="perorangan" {{ old('jenis_pelanggan') == 'perorangan' ? 'selected' : '' }}>Perorangan</option>
                    <option value="perusahaan" {{ old('jenis_pelanggan') == 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
                </select>
            </div>
        </div>
        {{-- Baris 2: Alamat (full width) --}}
        <div>
            <label class="text-xs font-semibold text-gray-600 mb-1 block">
                Alamat <span class="text-red-500">*</span>
            </label>
            <textarea name="alamat_pelanggan" id="alamat_pelanggan" rows="2"
                class="w-full border rounded-lg px-3 py-2 text-sm"
                placeholder="Alamat lengkap..." required>{{ old('alamat_pelanggan') }}</textarea>
        </div>
    </div>

    {{-- ===============================================
         SECTION 2: DAFTAR KENDARAAN (Dynamic Multiple)
         =============================================== --}}
    <div class="mb-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <i class="fa fa-car text-green-600"></i> Data Kendaraan
            </h3>
            <button type="button" onclick="tambahKendaraan()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-lg transition-colors">
                <i class="fa fa-plus"></i> Tambah Kendaraan
            </button>
        </div>

        {{-- Container untuk list kendaraan --}}
        <div id="kendaraan-list" class="space-y-4">
            {{-- Item kendaraan akan ditambahkan via JS --}}
        </div>
    </div>

    {{-- GRAND TOTAL (Tampil untuk semua tipe rental) --}}
    <div id="ringkasanTotalBookingSection" class="bg-gradient-to-r from-purple-50 to-purple-100 border border-purple-200 rounded-xl p-5 mb-5">
        <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa fa-calculator text-purple-600"></i> Ringkasan Total Booking
        </h3>
        
        {{-- Ringkasan Biaya --}}
        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-700 font-medium">Subtotal (<span id="totalKendaraanCount">0</span> kendaraan):</span>
                <span class="text-lg font-bold text-gray-800">Rp <span id="subtotalBeforeTax">0</span></span>
            </div>
            
            <div class="border-t border-purple-200 pt-3 space-y-2">
                <div class="flex justify-between items-center text-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-700">PPN:</span>
                        <div class="relative inline-block w-24">
                            <input type="number" id="ppn_persen_global" name="ppn_persen_global" 
                                class="w-full border border-gray-300 rounded px-2 py-1 text-xs text-center focus:outline-none focus:ring-2 focus:ring-purple-300" 
                                placeholder="0" min="0" max="100" step="0.01" value="0" oninput="updateGrandTotal()">
                            <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-gray-500">%</span>
                        </div>
                    </div>
                    <span class="text-base font-semibold text-green-600">+ Rp <span id="ppnNominal">0</span></span>
                </div>
                
                <div class="flex justify-between items-center text-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-700">PPH:</span>
                        <div class="relative inline-block w-24">
                            <input type="number" id="pph_persen_global" name="pph_persen_global" 
                                class="w-full border border-gray-300 rounded px-2 py-1 text-xs text-center focus:outline-none focus:ring-2 focus:ring-purple-300" 
                                placeholder="0" min="0" max="100" step="0.01" value="0" oninput="updateGrandTotal()">
                            <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-gray-500">%</span>
                        </div>
                    </div>
                    <span class="text-base font-semibold text-red-600">- Rp <span id="pphNominal">0</span></span>
                </div>
            </div>
            
            {{-- SECTION REKENING PEMBAYARAN (Selalu Muncul) --}}
            <div id="rental_ppn_rekening_section" class="border-t border-purple-200 pt-3 mt-3">
                <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa fa-university text-green-600 text-sm"></i>
                        <h4 class="text-xs font-bold text-green-700 uppercase">Rekening Pembayaran</h4>
                        <span class="text-xs text-gray-500 font-normal">(Data rekening untuk pembayaran rental)</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">
                                Nama Bank <span class="text-gray-400 font-normal">(opsional)</span>
                            </label>
                            <input type="text" name="nama_bank_ppn" id="rental_nama_bank_ppn" placeholder="Contoh: BCA, Mandiri, BNI"
                                class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">
                                No. Rekening <span class="text-gray-400 font-normal">(opsional)</span>
                            </label>
                            <input type="text" name="no_rekening_ppn" id="rental_no_rekening_ppn" placeholder="Nomor rekening"
                                class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">
                                Nama Pemilik <span class="text-gray-400 font-normal">(opsional)</span>
                            </label>
                            <input type="text" name="nama_pemilik_ppn" id="rental_nama_pemilik_ppn" placeholder="Nama pemilik rekening"
                                class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t-2 border-purple-300 pt-3 flex justify-between items-center">
                <span class="text-base font-bold text-gray-800">GRAND TOTAL:</span>
                <span class="text-3xl font-bold text-purple-700">Rp <span id="grandTotal">0</span></span>
            </div>
        </div>
        
        <p class="text-xs text-gray-600 bg-white/50 rounded px-3 py-2 border border-purple-200">
            <i class="fa fa-info-circle text-purple-600"></i> 
            <strong>Catatan:</strong> PPN ditambahkan ke subtotal, PPH dikurangkan dari (subtotal + PPN)
        </p>
    </div>

    {{-- SUBMIT BUTTONS --}}
    <div class="flex justify-end gap-2 border-t border-gray-100 pt-4">
        <button type="button" onclick="closeModal()"
            class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
            Batal
        </button>
        <button type="submit"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-colors duration-150">
            <i class="fa fa-save text-sm"></i> Simpan Booking
        </button>
    </div>
</form>

{{-- TEMPLATE KENDARAAN ITEM (Hidden, untuk cloning via JS) --}}
<template id="template-kendaraan-item">
    <div class="kendaraan-item border border-gray-200 rounded-xl p-4 bg-white relative" data-index="0">
        {{-- Header item --}}
        <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-100">
            <h4 class="text-sm font-bold text-gray-700">Kendaraan <span class="item-number">1</span></h4>
            <button type="button" onclick="hapusKendaraan(this)"
                class="text-red-500 hover:text-red-700 text-xs font-semibold px-2 py-1 rounded hover:bg-red-50 transition-colors">
                <i class="fa fa-trash"></i> Hapus
            </button>
        </div>

        {{-- Form fields --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            {{-- ✅ NEW: Checkbox Toggle Manual Input --}}
            <div class="md:col-span-2 bg-amber-50 border border-amber-200 rounded-lg p-3 mb-2">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="checkbox-manual-kendaraan w-4 h-4 text-blue-600 rounded mr-2" onchange="toggleManualKendaraanInput(this)">
                    <span class="text-xs font-semibold text-amber-800">
                        <i class="fa fa-plus-circle text-amber-600"></i> Belum ada kendaraan? Input kendaraan manual
                    </span>
                </label>
            </div>

            {{-- ✅ NEW: Manual Input Section (Hidden by default) --}}
            <div class="manual-kendaraan-section hidden md:col-span-2 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-xl p-4 space-y-3">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                        <i class="fa fa-car text-white text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-green-800">Input Kendaraan Baru</p>
                        <p class="text-xs text-green-600">Kendaraan akan otomatis ditambahkan ke stok</p>
                    </div>
                </div>

                {{-- Hidden flag untuk backend --}}
                <input type="hidden" name="is_manual_kendaraan[]" class="is-manual-flag" value="0">

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    {{-- Merk --}}
                    <div>
                        <label class="text-xs font-bold text-gray-700 mb-1 block">
                            Merk Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="manual_merk[]" class="manual-merk-input w-full border-2 border-green-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-lg px-3 py-2 text-sm" placeholder="Contoh: Avanza, Xenia" disabled>
                    </div>

                    {{-- Jenis Kendaraan --}}
                    <div>
                        <label class="text-xs font-bold text-gray-700 mb-1 block">
                            Jenis Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <select name="manual_jenis_id[]" class="manual-jenis-input w-full border-2 border-green-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-lg px-3 py-2 text-sm" disabled>
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenis as $j)
                                <option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tahun --}}
                    <div>
                        <label class="text-xs font-bold text-gray-700 mb-1 block">
                            Tahun <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="manual_tahun[]" class="manual-tahun-input w-full border-2 border-green-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-lg px-3 py-2 text-sm" placeholder="Contoh: 2024" min="1901" max="2155" disabled>
                    </div>

                    {{-- User ID (Readonly) --}}
                    <div>
                        <label class="text-xs font-bold text-gray-700 mb-1 block">
                            User ID <span class="text-gray-400 text-xs">(otomatis)</span>
                        </label>
                        <div class="relative">
                            <input type="text" value="{{ auth()->user()->name ?? 'User' }}" class="w-full border-2 border-gray-300 bg-gray-100 rounded-lg px-3 py-2 text-sm font-semibold text-gray-600" readonly>
                            <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                <i class="fa fa-lock text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-green-700 bg-green-100 rounded px-3 py-2 border border-green-300">
                    <i class="fa fa-info-circle"></i> <strong>Catatan:</strong> Kendaraan akan otomatis dibuat dengan status "Tersedia" dan data minimal. Anda bisa melengkapi data kendaraan nanti di menu Master Kendaraan.
                </p>
            </div>

            {{-- Kendaraan Existing (Hidden saat manual mode active) --}}
            <div class="kendaraan-existing-section md:col-span-2">
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Pilih Kendaraan <span class="text-red-500">*</span>
                </label>
                <select name="kendaraan_id[]" class="kendaraan-select w-full border rounded-lg px-3 py-2 text-sm" required onchange="updateHargaKendaraan(this)">
                    <option value="">-- Pilih Kendaraan --</option>
                    @foreach($kendaraans as $k)
                        <option value="{{ $k->id }}" 
                            data-harian="{{ $k->harga_sewa_per_hari ?? 0 }}" 
                            data-bulanan="{{ $k->harga_sewa_per_jam ?? 0 }}"
                            data-tahunan="{{ ($k->harga_sewa_per_jam ?? 0) * 12 }}">
                            {{ $k->merk }} - {{ $k->nopol }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal Mulai --}}
            <div>
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Tanggal Mulai <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" name="tanggal_mulai[]" class="tanggal-mulai w-full border rounded-lg px-3 py-2 text-sm" required onchange="updateTanggalSelesaiItem(this)">
            </div>

            {{-- Tipe Rental --}}
            <div>
                <label class="text-xs font-semibold text-gray-600 mb-1 flex items-center gap-2">
                    Tipe Rental <span class="text-red-500">*</span>
                    <span class="tipe-locked-badge hidden text-[10px] px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full font-semibold">
                        <i class="fa fa-lock"></i> Mengikuti kendaraan 1
                    </span>
                </label>
                <select name="tipe_rental[]" class="tipe-rental w-full border rounded-lg px-3 py-2 text-sm" required onchange="handleTipeRentalChange(this)">
                    <option value="bulanan" selected>Per Bulan</option>
                    <option value="harian">Per Hari</option>
                    <option value="tahunan">Per Tahun</option>
                </select>
            </div>

            {{-- Biaya Per Kendaraan (Rate per periode) --}}
            <div>
                <label class="text-xs font-semibold text-gray-600 mb-1 flex items-center gap-1">
                    Biaya Kendaraan <span class="text-red-500">*</span>
                    <span class="text-xs text-gray-400 font-normal">(auto, bisa diedit)</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Rp</span>
                    <input type="number" name="biaya_perkendaraan[]" class="biaya-perkendaraan w-full border border-blue-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 rounded-lg pl-10 pr-3 py-2 text-sm font-semibold text-blue-700 bg-blue-50" 
                        placeholder="0" min="0" required oninput="hitungTotalItem(this)">
                </div>
                <small class="text-xs text-gray-500 mt-0.5 block rate-info">Auto dari data kendaraan</small>
            </div>

            {{-- Durasi --}}
            <div>
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Durasi <span class="text-red-500">*</span>
                </label>
                <input type="number" name="durasi[]" class="durasi w-full border rounded-lg px-3 py-2 text-sm" min="1" required placeholder="Jumlah" oninput="hitungTotalItem(this)">
            </div>

            {{-- Tanggal Selesai (readonly, calculated) --}}
            <div>
                <label class="text-xs font-semibold text-gray-600 mb-1 block">Tanggal Selesai</label>
                <input type="datetime-local" name="tanggal_selesai[]" class="tanggal-selesai w-full border rounded-lg px-3 py-2 text-sm bg-gray-50" readonly>
            </div>

            {{-- Status Kunci (NEW) --}}
            <div class="md:col-span-2 bg-indigo-50 rounded-lg p-3 border border-indigo-100">
                <p class="text-xs font-semibold text-gray-700 mb-2">Status Kunci</p>
                <div class="flex gap-4 status-kunci-group">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="radio" name="status_kunci_temp" value="lepas_kunci" class="status-kunci mr-2" checked onchange="toggleSopirSection(this)">
                        <span class="text-sm">Lepas Kunci</span>
                    </label>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="radio" name="status_kunci_temp" value="dengan_sopir" class="status-kunci mr-2" onchange="toggleSopirSection(this)">
                        <span class="text-sm">Dengan Sopir</span>
                    </label>
                </div>
                <input type="hidden" name="status_kunci[]" class="status-kunci-hidden" value="lepas_kunci">
            </div>

            {{-- Sopir Section sudah ada di bawah dengan input tujuan/alamat di dalamnya --}}

            {{-- Sopir Section (muncul jika dengan_sopir) --}}
            <div class="sopir-section hidden md:col-span-2 bg-blue-50 rounded-lg p-4 border border-blue-100 space-y-3">
                <p class="text-xs font-semibold text-gray-700 mb-2 flex items-center gap-2">
                    <i class="fa fa-user-tie text-blue-600"></i> Data Sopir & Informasi Perjalanan
                </p>
                
                {{-- Sopir Dropdown --}}
                <div>
                    <label class="text-xs text-gray-600 mb-1 block font-medium">
                        Pilih Sopir <span class="text-red-500">*</span>
                    </label>
                    <select class="sopir-select w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-200" onchange="fillSopirData(this)">
                        <option value="">-- Pilih Sopir --</option>
                        @foreach($sopirs as $sopir)
                            <option value="{{ $sopir->id }}" 
                                data-phone="{{ $sopir->no_telepon }}"
                                data-address="{{ $sopir->alamat }}"
                                data-bank="{{ $sopir->nama_bank }}"
                                data-rekening="{{ $sopir->no_rekening }}">
                                {{ $sopir->nama }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="sopir_id[]" class="sopir-id">
                </div>

                {{-- Row 1: No Telepon & Alamat --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">No. Telepon</label>
                        <input type="text" class="sopir-phone w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50" readonly placeholder="Auto filled">
                    </div>
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">Alamat</label>
                        <input type="text" class="sopir-address w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50" readonly placeholder="Auto filled">
                    </div>
                </div>

                {{-- Row 2: Bank & No Rekening --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">Nama Bank</label>
                        <input type="text" class="sopir-bank w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50" readonly placeholder="Auto filled">
                    </div>
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">No. Rekening</label>
                        <input type="text" class="sopir-rekening w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50" readonly placeholder="Auto filled">
                    </div>
                </div>

                {{-- SECTION TUJUAN PERJALANAN (PINDAH KE SINI) --}}
                <div class="informasi-perjalanan-section hidden bg-amber-50 rounded-lg p-3 border border-amber-200 space-y-3">
                    <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                        <i class="fa fa-map-marked-alt text-amber-600"></i> 
                        Informasi Perjalanan <span class="text-gray-500 font-normal text-[10px]">(hanya untuk rental harian)</span>
                    </p>
                    
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">
                            Tujuan Perjalanan <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <select name="tujuan_perjalanan[]" class="tujuan-perjalanan w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="">-- Pilih Tujuan --</option>
                            <option value="dalam_kota">Dalam Kota</option>
                            <option value="luar_kota">Luar Kota</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">
                            Alamat Pengantaran <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <textarea name="alamat_pengantaran[]" class="alamat-pengantaran w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" rows="2" placeholder="Alamat tujuan pengantaran..."></textarea>
                    </div>

                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">
                            Alamat Penjemputan <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <textarea name="alamat_penjemputan[]" class="alamat-penjemputan w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" rows="2" placeholder="Alamat awal penjemputan..."></textarea>
                    </div>
                </div>

                <p class="text-xs text-gray-500 mt-2 italic bg-yellow-50 border border-yellow-200 rounded px-2 py-1.5">
                    <i class="fa fa-info-circle text-yellow-600"></i> Data biaya sopir (bensin, tol, parkir, uang makan, dll) dapat diisi di halaman detail rental setelah booking dibuat.
                </p>

                {{-- Status Pembookingan (WAJIB untuk dengan sopir harian) --}}
                <div class="status-pembookingan-wrapper hidden mt-3">
                    <label class="text-xs font-bold text-gray-700 mb-2 block">
                        <i class="fa fa-clipboard-check text-indigo-600"></i> 
                        Status Pembookingan Sopir <span class="text-red-500">*</span>
                    </label>
                    
                    {{-- Hidden input yang akan di-submit ke server --}}
                    <input type="hidden" name="status_pembookingan[]" class="status-pembookingan-value" value="">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 cursor-pointer bg-green-50 hover:bg-green-100 border-2 border-green-200 rounded-xl px-4 py-3 transition-all group">
                            <input type="radio" name="status_pembookingan_display[]" value="include" class="status-pembookingan-radio w-4 h-4 text-green-600 mt-0.5" disabled>
                            <div class="flex-1">
                                <p class="font-bold text-sm text-green-700 mb-1">Include</p>
                                <p class="text-xs text-gray-600 leading-relaxed">Semua biaya sopir (zona + bensin + tol + parkir + makan) <strong>masuk</strong> ke total biaya rental</p>
                            </div>
                        </label>
                        
                        <label class="flex items-start gap-3 cursor-pointer bg-amber-50 hover:bg-amber-100 border-2 border-amber-200 rounded-xl px-4 py-3 transition-all group">
                            <input type="radio" name="status_pembookingan_display[]" value="exclude" class="status-pembookingan-radio w-4 h-4 text-amber-600 mt-0.5" disabled>
                            <div class="flex-1">
                                <p class="font-bold text-sm text-amber-700 mb-1">Exclude</p>
                                <p class="text-xs text-gray-600 leading-relaxed">Hanya <strong>zona</strong> yang masuk ke total, sisanya untuk laporan saja</p>
                            </div>
                        </label>
                    </div>
                    
                    <p class="text-xs text-gray-500 mt-2 bg-blue-50 border border-blue-200 rounded px-2 py-1.5">
                        <i class="fa fa-info-circle text-blue-600"></i> 
                        <strong>Catatan:</strong> Detail biaya (bensin, tol, parkir, makan) bisa diisi nanti di halaman detail rental
                    </p>
                </div>
            </div>

            {{-- Lampiran (NEW) --}}
            <div class="md:col-span-2">
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Lampiran <span class="text-gray-400 font-normal">(opsional, multiple files)</span>
                </label>
                <input type="file" name="lampiran_kendaraan[]" class="lampiran-input w-full border rounded px-2 py-1.5 text-sm" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                <small class="text-xs text-gray-500">Format: JPG, PNG, PDF, DOC, DOCX. Max: 5MB per file</small>
            </div>

            {{-- Biaya Kendaraan (Editable) --}}
            <div class="md:col-span-2 bg-green-50 rounded-lg p-3 border border-green-200">
                <label class="text-xs font-semibold text-gray-700 mb-2 block">
                    Biaya Total <span class="text-gray-500 font-normal">(otomatis, tidak bisa diedit)</span>
                </label>
                <div class="flex items-center gap-3">
                    <div class="flex-1">
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-600 font-semibold">Rp</span>
                            <input type="number" name="biaya_dasar[]" class="biaya-dasar-input w-full border-2 border-green-300 focus:border-green-500 focus:ring-2 focus:ring-green-100 rounded-lg pl-10 pr-4 py-2.5 text-base font-bold text-green-700 bg-white" 
                                placeholder="0" min="0" readonly>
                        </div>
                        <p class="text-xs text-gray-500 mt-1.5 formula-biaya">Menunggu input...</p>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</template>

<script>
let kendaraanCounter = 0;
let selectedKendaraanIds = new Set();
let globalTipeRental = null; // ✅ NEW: Track tipe rental global

// Data booked dates dari controller
const bookedDates = @json($bookedDates ?? []);

// ✅ NEW: Handle tipe rental change dengan sinkronisasi
function handleTipeRentalChange(select) {
    const item = select.closest('.kendaraan-item');
    const selectedTipe = select.value;
    const allItems = document.querySelectorAll('.kendaraan-item');
    const isFirstItem = item === allItems[0];
    
    // Jika ini kendaraan pertama, set global tipe rental
    if (isFirstItem) {
        globalTipeRental = selectedTipe;
        
        // Update semua kendaraan lainnya ke tipe yang sama
        allItems.forEach((otherItem, index) => {
            if (index > 0) {
                const otherSelect = otherItem.querySelector('.tipe-rental');
                otherSelect.value = selectedTipe;
                
                // Trigger update untuk kendaraan lainnya
                toggleDurasiFields(otherSelect);
                updateBiayaPerKendaraan(otherSelect);
            }
        });
        
        // Show notification
        if (allItems.length > 1) {
            const tipeName = selectedTipe === 'harian' ? 'Harian' : (selectedTipe === 'bulanan' ? 'Bulanan' : 'Tahunan');
            showNotification(`Semua kendaraan diubah ke tipe ${tipeName}`, 'info');
        }
    } else {
        // Jika bukan kendaraan pertama, kembalikan ke global tipe
        if (globalTipeRental && selectedTipe !== globalTipeRental) {
            select.value = globalTipeRental;
            const tipeName = globalTipeRental === 'harian' ? 'Harian' : (globalTipeRental === 'bulanan' ? 'Bulanan' : 'Tahunan');
            showNotification(`Tipe rental harus sama untuk semua kendaraan: ${tipeName}`, 'warning');
            return;
        }
    }
    
    // Trigger original functions
    toggleDurasiFields(select);
    updateBiayaPerKendaraan(select);
}

// ✅ NEW: Show notification helper
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-20 right-5 z-50 px-4 py-3 rounded-lg shadow-lg text-white text-sm font-medium animate-slide-left ${
        type === 'warning' ? 'bg-amber-500' : 
        type === 'error' ? 'bg-red-500' : 
        'bg-blue-500'
    }`;
    notification.innerHTML = `
        <div class="flex items-center gap-2">
            <i class="fa ${type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Tambah kendaraan baru
function tambahKendaraan() {
    const template = document.getElementById('template-kendaraan-item');
    const clone = template.content.cloneNode(true);
    const item = clone.querySelector('.kendaraan-item');
    
    item.setAttribute('data-index', kendaraanCounter);
    item.querySelector('.item-number').textContent = kendaraanCounter + 1;
    
    // Update radio button name untuk unique per item
    const radioButtons = item.querySelectorAll('.status-kunci');
    const uniqueName = 'status_kunci_temp_' + kendaraanCounter;
    radioButtons.forEach(radio => {
        radio.name = uniqueName;
    });
    
    // Update radio button name untuk status_pembookingan display
    const pembookinganRadios = item.querySelectorAll('.status-pembookingan-radio');
    const uniquePembookinganName = 'status_pembookingan_display_' + kendaraanCounter;
    pembookinganRadios.forEach(radio => {
        radio.name = uniquePembookinganName;
    });
    
    document.getElementById('kendaraan-list').appendChild(clone);
    
    // ✅ NEW: Jika bukan kendaraan pertama, set tipe rental sesuai global dan show badge
    const allItems = document.querySelectorAll('.kendaraan-item');
    const newItem = allItems[allItems.length - 1]; // Item yang baru ditambahkan
    const tipeRentalSelect = newItem.querySelector('.tipe-rental');
    const badge = newItem.querySelector('.tipe-locked-badge');
    
    if (kendaraanCounter > 0 && globalTipeRental) {
        tipeRentalSelect.value = globalTipeRental;
        
        // Show badge untuk kendaraan kedua dan seterusnya
        if (badge) {
            badge.classList.remove('hidden');
        }
        
        // Trigger update untuk item baru
        toggleDurasiFields(tipeRentalSelect);
    } else if (kendaraanCounter === 0) {
        // Ini kendaraan pertama, set global tipe rental
        globalTipeRental = tipeRentalSelect.value;
    }
    
    // Update dropdown: hide kendaraan yang sudah dipilih
    updateKendaraanDropdowns();
    
    // ✅ Update sopir availability (disable yang sudah dipilih)
    updateSopirAvailability();
    
    kendaraanCounter++;
    
    updateTotalKendaraan();
    updateGrandTotal();
    
    // ✅ NEW: Check visibility Ringkasan Total Booking
    toggleRingkasanTotalBooking();
}

// Hapus kendaraan
function hapusKendaraan(btn) {
    if (document.querySelectorAll('.kendaraan-item').length <= 1) {
        alert('Minimal harus ada 1 kendaraan!');
        return;
    }
    
    const item = btn.closest('.kendaraan-item');
    const allItemsBefore = document.querySelectorAll('.kendaraan-item');
    const isFirstItem = item === allItemsBefore[0];
    
    const select = item.querySelector('.kendaraan-select');
    if (select && select.value) {
        selectedKendaraanIds.delete(parseInt(select.value));
    }
    
    item.remove();
    
    // ✅ NEW: Jika kendaraan pertama dihapus, update global tipe rental dari kendaraan baru pertama
    if (isFirstItem) {
        const newFirstItem = document.querySelector('.kendaraan-item');
        if (newFirstItem) {
            const newFirstTipeSelect = newFirstItem.querySelector('.tipe-rental');
            globalTipeRental = newFirstTipeSelect.value;
        }
    }
    
    updateItemNumbers();
    updateKendaraanDropdowns();
    updateTotalKendaraan();
    updateGrandTotal();
    
    // ✅ Update sopir availability setelah hapus item
    updateSopirAvailability();
    
    // ✅ NEW: Check visibility Ringkasan Total Booking
    toggleRingkasanTotalBooking();
}

// Update nomor urut item
function updateItemNumbers() {
    document.querySelectorAll('.kendaraan-item').forEach((item, index) => {
        item.querySelector('.item-number').textContent = index + 1;
    });
}

// Update dropdown kendaraan: hide yang sudah dipilih
function updateKendaraanDropdowns() {
    document.querySelectorAll('.kendaraan-select').forEach(select => {
        const currentValue = select.value;
        
        // Loop semua option
        Array.from(select.options).forEach(option => {
            if (!option.value) return; // Skip option kosong
            
            const optionId = parseInt(option.value);
            
            // Hide jika sudah dipilih di select lain (kecuali nilai current select ini)
            if (selectedKendaraanIds.has(optionId) && optionId !== parseInt(currentValue)) {
                option.style.display = 'none';
                option.disabled = true;
            } else {
                option.style.display = '';
                option.disabled = false;
            }
        });
    });
}

// Toggle sopir section berdasarkan status kunci
function toggleSopirSection(radio) {
    const item = radio.closest('.kendaraan-item');
    const sopirSection = item.querySelector('.sopir-section');
    const statusPembookinganWrapper = item.querySelector('.status-pembookingan-wrapper');
    const informasiPerjalananSection = item.querySelector('.informasi-perjalanan-section');
    const statusKunci = item.querySelector('.status-kunci:checked').value;
    const tipeRental = item.querySelector('.tipe-rental').value;
    
    // Update hidden input untuk dikirim ke server
    const hiddenInput = item.querySelector('.status-kunci-hidden');
    if (hiddenInput) {
        hiddenInput.value = statusKunci;
    }
    
    if (statusKunci === 'dengan_sopir') {
        sopirSection.classList.remove('hidden');
        // Show status pembookingan untuk semua tipe rental dengan sopir
        if (statusPembookinganWrapper) {
            statusPembookinganWrapper.classList.remove('hidden');
            // Enable radio buttons status_pembookingan
            const pembookinganRadios = item.querySelectorAll('.status-pembookingan-radio');
            pembookinganRadios.forEach(radio => radio.disabled = false);
        }
        
        // Show/hide informasi perjalanan berdasarkan tipe rental
        if (informasiPerjalananSection) {
            if (tipeRental === 'harian') {
                informasiPerjalananSection.classList.remove('hidden');
            } else {
                informasiPerjalananSection.classList.add('hidden');
            }
        }
    } else {
        sopirSection.classList.add('hidden');
        // Hide status pembookingan
        if (statusPembookinganWrapper) {
            statusPembookinganWrapper.classList.add('hidden');
            // Disable radio buttons status_pembookingan dan clear value
            const pembookinganRadios = item.querySelectorAll('.status-pembookingan-radio');
            pembookinganRadios.forEach(radio => {
                radio.disabled = true;
                radio.checked = false;
            });
            // Clear hidden input value
            const hiddenInput = item.querySelector('.status-pembookingan-value');
            if (hiddenInput) {
                hiddenInput.value = '';
            }
        }
        // Reset sopir fields - PENTING: Set empty string bukan hapus
        const sopirIdInput = item.querySelector('.sopir-id');
        if (sopirIdInput) {
            sopirIdInput.value = ''; // Tetap kirim empty string ke server
        }
        const sopirSelect = item.querySelector('.sopir-select');
        if (sopirSelect) sopirSelect.value = '';
        item.querySelector('.sopir-phone').value = '';
        item.querySelector('.sopir-address').value = '';
        item.querySelector('.sopir-bank').value = '';
        item.querySelector('.sopir-rekening').value = '';
        
        // ✅ Update sopir availability setelah reset sopir
        updateSopirAvailability();
    }
    
    hitungTotalItem(radio);
}

// Toggle durasi fields
function toggleDurasiFields(select) {
    const item = select.closest('.kendaraan-item');
    const tipe = select.value;
    const statusKunci = item.querySelector('.status-kunci:checked')?.value;
    const statusPembookinganWrapper = item.querySelector('.status-pembookingan-wrapper');
    const informasiPerjalananSection = item.querySelector('.informasi-perjalanan-section');
    
    // Show status pembookingan jika dengan sopir (semua tipe rental)
    if (statusKunci === 'dengan_sopir' && statusPembookinganWrapper) {
        statusPembookinganWrapper.classList.remove('hidden');
    }
    
    // Toggle Informasi Perjalanan: hanya tampil untuk rental HARIAN
    if (informasiPerjalananSection) {
        if (tipe === 'harian') {
            informasiPerjalananSection.classList.remove('hidden');
        } else {
            informasiPerjalananSection.classList.add('hidden');
            // Reset nilai fields ketika hidden
            const tujuanInput = item.querySelector('.tujuan-perjalanan');
            const alamatPengantaranInput = item.querySelector('.alamat-pengantaran');
            const alamatPenjemputanInput = item.querySelector('.alamat-penjemputan');
            
            if (tujuanInput) tujuanInput.value = '';
            if (alamatPengantaranInput) alamatPengantaranInput.value = '';
            if (alamatPenjemputanInput) alamatPenjemputanInput.value = '';
        }
    }
    
    // ✅ Update biaya per kendaraan saat tipe rental berubah
    updateBiayaPerKendaraan(select);
    
    // Trigger update tanggal selesai jika tanggal mulai dan durasi sudah ada
    const tanggalMulaiInput = item.querySelector('.tanggal-mulai');
    if (tanggalMulaiInput.value) {
        updateTanggalSelesaiItem(tanggalMulaiInput);
    }
    
    // ✅ NEW: Toggle Ringkasan Total Booking Section
    toggleRingkasanTotalBooking();
    
    hitungTotalItem(select);
}

// ✅ UPDATED: Section Ringkasan Total Booking sekarang selalu tampil untuk semua tipe rental
// Function ini sekarang tidak melakukan apa-apa (kept for backward compatibility)
function toggleRingkasanTotalBooking() {
    const section = document.getElementById('ringkasanTotalBookingSection');
    if (!section) return;
    
    // Selalu tampilkan section untuk semua tipe rental
    section.classList.remove('hidden');
}

// Update harga kendaraan saat pilih kendaraan
function updateHargaKendaraan(select) {
    const newId = parseInt(select.value);
    const oldId = parseInt(select.getAttribute('data-old-value') || 0);
    
    // Validasi: tidak boleh pilih kendaraan yang sama
    if (newId && selectedKendaraanIds.has(newId)) {
        alert('Kendaraan sudah dipilih! Pilih kendaraan lain.');
        select.value = oldId || '';
        return;
    }
    
    // Update set
    if (oldId) selectedKendaraanIds.delete(oldId);
    if (newId) selectedKendaraanIds.add(newId);
    
    select.setAttribute('data-old-value', newId);
    
    // Update dropdown lain
    updateKendaraanDropdowns();
    
    // Auto-populate biaya_perkendaraan sesuai tipe rental
    updateBiayaPerKendaraan(select);
    
    // Setup flatpickr dengan disabled dates untuk kendaraan ini
    setupDatePickerForKendaraan(select);
    
    hitungTotalItem(select);
}

// Update biaya per kendaraan berdasarkan tipe rental
function updateBiayaPerKendaraan(element) {
    const item = element.closest('.kendaraan-item');
    const select = item.querySelector('.kendaraan-select');
    const option = select.options[select.selectedIndex];
    const tipe = item.querySelector('.tipe-rental').value;
    const biayaPerKendaraanInput = item.querySelector('.biaya-perkendaraan');
    const rateInfo = item.querySelector('.rate-info');
    
    if (!select.value) {
        biayaPerKendaraanInput.value = 0;
        rateInfo.textContent = 'Pilih kendaraan dulu';
        return;
    }
    
    const harian = parseInt(option.getAttribute('data-harian')) || 0;
    const bulanan = parseInt(option.getAttribute('data-bulanan')) || 0;
    const tahunan = parseInt(option.getAttribute('data-tahunan')) || 0;
    
    let rate = 0;
    let tipeName = '';
    
    if (tipe === 'harian') {
        rate = harian;
        tipeName = 'harian';
    } else if (tipe === 'bulanan') {
        rate = bulanan;
        tipeName = 'bulanan';
    } else if (tipe === 'tahunan') {
        rate = tahunan;
        tipeName = 'tahunan';
    }
    
    biayaPerKendaraanInput.value = rate;
    rateInfo.textContent = `Rp ${rate.toLocaleString('id-ID')} per ${tipeName}`;
    
    // Trigger recalculate biaya dasar
    hitungTotalItem(element);
}

// Setup flatpickr dengan disabled dates
function setupDatePickerForKendaraan(kendaraanSelect) {
    const item = kendaraanSelect.closest('.kendaraan-item');
    const tanggalMulaiInput = item.querySelector('.tanggal-mulai');
    const kendaraanId = kendaraanSelect.value;
    
    if (!kendaraanId) return;
    
    // Get booked dates untuk kendaraan ini
    const bookedDatesForKendaraan = bookedDates[kendaraanId] || [];
    
    // Destroy existing flatpickr jika ada
    if (tanggalMulaiInput._flatpickr) {
        tanggalMulaiInput._flatpickr.destroy();
    }
    
    // Setup flatpickr dengan disable dates
    flatpickr(tanggalMulaiInput, {
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        time_24hr: true,
        minDate: "today",
        disable: bookedDatesForKendaraan.map(range => {
            return {
                from: range.mulai,
                to: range.selesai
            };
        }),
        locale: {
            firstDayOfWeek: 1
        },
        onChange: function(selectedDates, dateStr, instance) {
            updateTanggalSelesaiItem(tanggalMulaiInput);
        }
    });
}

// Hitung total per item
function hitungTotalItem(element) {
    const item = element.closest('.kendaraan-item');
    const select = item.querySelector('.kendaraan-select');
    const isManualMode = item.querySelector('.is-manual-flag')?.value === '1';
    const tipe = item.querySelector('.tipe-rental').value;
    const durasi = parseInt(item.querySelector('.durasi').value) || 0;
    const biayaPerKendaraan = parseInt(item.querySelector('.biaya-perkendaraan').value) || 0;
    
    // Trigger update tanggal selesai jika tanggal mulai sudah ada dan durasi berubah
    const tanggalMulaiInput = item.querySelector('.tanggal-mulai');
    if (tanggalMulaiInput.value && durasi > 0) {
        updateTanggalSelesaiItem(tanggalMulaiInput);
    }
    
    const biayaDasarInput = item.querySelector('.biaya-dasar-input');
    
    // ✅ FIX: Validasi berbeda untuk manual mode vs existing mode
    if (isManualMode) {
        // Manual mode: hanya butuh durasi & biaya per kendaraan
        if (!durasi || !biayaPerKendaraan) {
            biayaDasarInput.value = 0;
            item.querySelector('.formula-biaya').textContent = 'Menunggu input biaya & durasi...';
            updateGrandTotal();
            return;
        }
    } else {
        // Existing mode: harus pilih kendaraan dulu
        if (!select.value || !durasi || !biayaPerKendaraan) {
            biayaDasarInput.value = 0;
            item.querySelector('.formula-biaya').textContent = 'Menunggu input...';
            updateGrandTotal();
            return;
        }
    }
    
    // ✅ NEW FORMULA: biaya_dasar = biaya_perkendaraan × durasi
    const biayaDasar = biayaPerKendaraan * durasi;
    let tipeName = tipe === 'harian' ? 'hari' : (tipe === 'bulanan' ? 'bulan' : 'tahun');
    const formula = `Rp ${biayaPerKendaraan.toLocaleString('id-ID')} × ${durasi} ${tipeName} = Rp ${biayaDasar.toLocaleString('id-ID')}`;
    
    // Always update biaya dasar (karena di manual mode, biaya_dasar readonly = true)
    biayaDasarInput.value = biayaDasar;
    
    item.querySelector('.formula-biaya').textContent = formula;
    
    updateGrandTotal();
}

// Toggle edit mode untuk biaya
function toggleEditBiaya(btn) {
    const item = btn.closest('.kendaraan-item');
    const input = item.querySelector('.biaya-dasar-input');
    
    if (input.readOnly) {
        // Enable edit mode
        input.readOnly = false;
        input.classList.remove('bg-white');
        input.classList.add('bg-yellow-50', 'border-yellow-400');
        btn.innerHTML = '<i class="fa fa-calculator"></i> Auto';
        btn.classList.remove('bg-green-600', 'hover:bg-green-700');
        btn.classList.add('bg-yellow-600', 'hover:bg-yellow-700');
        input.focus();
        input.select();
    } else {
        // Back to auto mode
        input.readOnly = true;
        input.classList.remove('bg-yellow-50', 'border-yellow-400');
        input.classList.add('bg-white');
        btn.innerHTML = '<i class="fa fa-edit"></i> Edit Manual';
        btn.classList.remove('bg-yellow-600', 'hover:bg-yellow-700');
        btn.classList.add('bg-green-600', 'hover:bg-green-700');
        
        // Recalculate
        hitungTotalItem(input);
    }
}


// Update tanggal selesai per item
function updateTanggalSelesaiItem(input) {
    const item = input.closest('.kendaraan-item');
    const tanggalMulai = item.querySelector('.tanggal-mulai').value;
    const tipe = item.querySelector('.tipe-rental').value;
    const durasi = parseInt(item.querySelector('.durasi').value) || 0;
    
    if (!tanggalMulai || !durasi) return;
    
    const date = new Date(tanggalMulai);
    
    if (tipe === 'harian') {
        date.setDate(date.getDate() + durasi);
    } else if (tipe === 'bulanan') {
        date.setMonth(date.getMonth() + durasi);
    } else if (tipe === 'tahunan') {
        date.setFullYear(date.getFullYear() + durasi);
    }
    
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    
    item.querySelector('.tanggal-selesai').value = `${year}-${month}-${day}T${hours}:${minutes}`;
}

// Update grand total dengan PPN & PPH
function updateGrandTotal() {
    // Hitung subtotal (semua kendaraan)
    let subtotal = 0;
    document.querySelectorAll('.kendaraan-item').forEach(item => {
        const biayaDasar = parseInt(item.querySelector('.biaya-dasar-input').value) || 0;
        subtotal += biayaDasar;
    });
    
    // Get PPN & PPH persen (global, satu untuk semua)
    const ppnPct = parseFloat(document.getElementById('ppn_persen_global')?.value) || 0;
    const pphPct = parseFloat(document.getElementById('pph_persen_global')?.value) || 0;
    
    // Hitung PPN & PPH nominal
    const ppnNominal = Math.round(subtotal * ppnPct / 100);
    const afterPpn = subtotal + ppnNominal;
    const pphNominal = Math.round(afterPpn * pphPct / 100);
    const grandTotal = afterPpn - pphNominal;
    
    // Update display
    document.getElementById('subtotalBeforeTax').textContent = subtotal.toLocaleString('id-ID');
    document.getElementById('ppnNominal').textContent = ppnNominal.toLocaleString('id-ID');
    document.getElementById('pphNominal').textContent = pphNominal.toLocaleString('id-ID');
    document.getElementById('grandTotal').textContent = grandTotal.toLocaleString('id-ID');
}

// Toggle Rental PPN Rekening Section - REMOVED (Selalu tampil sekarang)

// Listen to manual input changes on biaya dasar
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('biaya-dasar-input')) {
        updateGrandTotal();
    }
    
    // ✅ NEW: Auto-calculate saat user input biaya kendaraan atau durasi (untuk manual mode)
    if (e.target.classList.contains('biaya-perkendaraan') || e.target.classList.contains('durasi')) {
        hitungTotalItem(e.target);
    }
});


// Update jumlah kendaraan
function updateTotalKendaraan() {
    const count = document.querySelectorAll('.kendaraan-item').length;
    document.getElementById('totalKendaraanCount').textContent = count;
}

// Init: tambah 1 kendaraan default
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 DOMContentLoaded fired!');
    
    tambahKendaraan();
    
    // Update nama radio button untuk item pertama juga
    const firstItem = document.querySelector('.kendaraan-item');
    if (firstItem) {
        console.log('✅ First item found:', firstItem);
        
        const radioButtons = firstItem.querySelectorAll('.status-kunci');
        const uniqueName = 'status_kunci_temp_0';
        radioButtons.forEach(radio => {
            radio.name = uniqueName;
        });
        
        // Update nama radio button status_pembookingan untuk item pertama
        const pembookinganRadios = firstItem.querySelectorAll('.status-pembookingan-radio');
        console.log('📻 Found pembookingan radios:', pembookinganRadios.length);
        
        const uniquePembookinganName = 'status_pembookingan_display_0';
        pembookinganRadios.forEach(radio => {
            radio.name = uniquePembookinganName;
            console.log('  → Set radio name to:', uniquePembookinganName, 'value:', radio.value);
        });
    }
    
    // ✅ Event delegation untuk status_pembookingan radio buttons
    const kendaraanList = document.getElementById('kendaraan-list');
    console.log('📋 Kendaraan list:', kendaraanList);
    
    kendaraanList.addEventListener('change', function(e) {
        console.log('🔄 Change event fired on:', e.target);
        
        if (e.target.classList.contains('status-pembookingan-radio')) {
            console.log('✅ Status pembookingan radio detected!');
            
            const item = e.target.closest('.kendaraan-item');
            const hiddenInput = item.querySelector('.status-pembookingan-value');
            
            console.log('  → Hidden input:', hiddenInput);
            console.log('  → Radio value:', e.target.value);
            
            // Update hidden input dengan nilai radio button yang dipilih
            if (hiddenInput) {
                hiddenInput.value = e.target.value;
                console.log('✅ Status pembookingan updated:', e.target.value);
                console.log('  → Hidden input value now:', hiddenInput.value);
            } else {
                console.error('❌ Hidden input NOT found!');
            }
        }
    });
    
    console.log('✅ Event listener attached to kendaraan-list');
});

// Fill sopir data when selected from dropdown
function fillSopirData(select) {
    const item = select.closest('.kendaraan-item');
    const option = select.options[select.selectedIndex];
    
    if (!select.value) {
        // Reset jika tidak ada yang dipilih
        item.querySelector('.sopir-id').value = '';
        item.querySelector('.sopir-phone').value = '';
        item.querySelector('.sopir-address').value = '';
        item.querySelector('.sopir-bank').value = '';
        item.querySelector('.sopir-rekening').value = '';
    } else {
        // Fill data from selected option
        item.querySelector('.sopir-id').value = select.value;
        item.querySelector('.sopir-phone').value = option.getAttribute('data-phone') || '-';
        item.querySelector('.sopir-address').value = option.getAttribute('data-address') || '-';
        item.querySelector('.sopir-bank').value = option.getAttribute('data-bank') || '-';
        item.querySelector('.sopir-rekening').value = option.getAttribute('data-rekening') || '-';
    }
    
    // Update availability sopir di dropdown lain
    updateSopirAvailability();
}

// Update sopir availability - disable sopir yang sudah dipilih di kendaraan lain
function updateSopirAvailability() {
    // Ambil semua sopir yang sudah dipilih
    const selectedSopirIds = [];
    document.querySelectorAll('.sopir-select').forEach(select => {
        if (select.value) {
            selectedSopirIds.push(select.value);
        }
    });
    
    // Loop semua dropdown sopir
    document.querySelectorAll('.sopir-select').forEach(select => {
        const currentValue = select.value;
        
        // Loop semua option di dropdown ini
        Array.from(select.options).forEach(option => {
            if (option.value === '') return; // Skip empty option
            
            const sopirId = option.value;
            const isCurrentSelection = sopirId === currentValue;
            const isSelectedElsewhere = selectedSopirIds.includes(sopirId) && !isCurrentSelection;
            
            if (isSelectedElsewhere) {
                // Sopir sudah dipilih di kendaraan lain → disable
                option.disabled = true;
                option.textContent = option.textContent.replace(' (Sudah dipilih)', '') + ' (Sudah dipilih)';
            } else {
                // Sopir available → enable
                option.disabled = false;
                option.textContent = option.textContent.replace(' (Sudah dipilih)', '');
            }
        });
    });
}

// Select sopir dari autosuggest (deprecated - not used anymore)
function selectSopir(id, nama, phone, element) {
    const item = element.closest('.kendaraan-item');
    item.querySelector('.sopir-id').value = id;
    item.querySelector('.sopir-search').value = nama;
    item.querySelector('.sopir-phone').value = phone;
    item.querySelector('.sopir-result').classList.add('hidden');
}

// ✅ NEW: Toggle Manual Kendaraan Input
function toggleManualKendaraanInput(checkbox) {
    const item = checkbox.closest('.kendaraan-item');
    const manualSection = item.querySelector('.manual-kendaraan-section');
    const existingSection = item.querySelector('.kendaraan-existing-section');
    const isManualFlag = item.querySelector('.is-manual-flag');
    
    // Manual inputs
    const manualMerkInput = item.querySelector('.manual-merk-input');
    const manualJenisInput = item.querySelector('.manual-jenis-input');
    const manualTahunInput = item.querySelector('.manual-tahun-input');
    
    // Existing kendaraan select
    const kendaraanSelect = item.querySelector('.kendaraan-select');
    
    if (checkbox.checked) {
        // MODE: Manual Input
        manualSection.classList.remove('hidden');
        existingSection.classList.add('hidden');
        
        // Enable manual inputs + set required
        manualMerkInput.disabled = false;
        manualMerkInput.required = true;
        manualJenisInput.disabled = false;
        manualJenisInput.required = true;
        manualTahunInput.disabled = false;
        manualTahunInput.required = true;
        
        // Disable existing select + remove required
        kendaraanSelect.disabled = true;
        kendaraanSelect.required = false;
        kendaraanSelect.value = ''; // Clear selection
        
        // Set flag = 1 (manual mode)
        isManualFlag.value = '1';
        
        // Reset harga kendaraan ke 0 (user bisa edit manual nanti)
        const biayaPerKendaraanInput = item.querySelector('.biaya-perkendaraan');
        biayaPerKendaraanInput.value = 0;
        biayaPerKendaraanInput.readOnly = false; // Allow manual edit
        
        // Update info
        const rateInfo = item.querySelector('.rate-info');
        rateInfo.textContent = 'Input manual - isi biaya sesuai kebutuhan';
        
    } else {
        // MODE: Existing Kendaraan
        manualSection.classList.add('hidden');
        existingSection.classList.remove('hidden');
        
        // Disable manual inputs + remove required
        manualMerkInput.disabled = true;
        manualMerkInput.required = false;
        manualMerkInput.value = ''; // Clear input
        manualJenisInput.disabled = true;
        manualJenisInput.required = false;
        manualJenisInput.value = ''; // Clear input
        manualTahunInput.disabled = true;
        manualTahunInput.required = false;
        manualTahunInput.value = ''; // Clear input
        
        // Enable existing select + set required
        kendaraanSelect.disabled = false;
        kendaraanSelect.required = true;
        
        // Set flag = 0 (existing mode)
        isManualFlag.value = '0';
        
        // Reset biaya ke readonly
        const biayaPerKendaraanInput = item.querySelector('.biaya-perkendaraan');
        biayaPerKendaraanInput.value = 0;
        biayaPerKendaraanInput.readOnly = true;
        
        // Update info
        const rateInfo = item.querySelector('.rate-info');
        rateInfo.textContent = 'Pilih kendaraan untuk auto-fill biaya';
    }
    
    // Recalculate total
    hitungTotalItem(checkbox);
}

</script>
