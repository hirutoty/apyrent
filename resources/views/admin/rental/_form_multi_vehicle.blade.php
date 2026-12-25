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
                        <select name="manual_jenis_id[]" class="manual-jenis-input w-full border-2 border-green-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-lg px-3 py-2 text-sm" disabled onchange="toggleKaroseriRental(this)">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenis as $j)
                                <option value="{{ $j->id }}" data-nama="{{ $j->nama_jenis }}">{{ $j->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Karoseri (hanya tampil jika jenis = Truk/Pickup) --}}
                    <div class="karoseri-wrapper-rental" style="display:none;">
                        <label class="text-xs font-bold text-gray-700 mb-1 block">
                            Karoseri
                        </label>
                        <input type="text" name="manual_karoseri[]" class="manual-karoseri-input w-full border-2 border-green-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-lg px-3 py-2 text-sm" placeholder="Box, Tangki, Dump..." disabled>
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
                            data-bulanan="{{ $k->harga_sewa_per_bulan ?? 0 }}"
                            data-tahunan="{{ ($k->harga_sewa_per_bulan ?? 0) * 12 }}">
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

            {{-- ═══════════════════════════════════════════════════════════
                 DATA PELANGGAN SECTION (NEW) - Hanya tampil saat Lepas Kunci
                 ═══════════════════════════════════════════════════════════ --}}
            <div class="pelanggan-section hidden md:col-span-2 bg-gradient-to-r from-teal-50 to-cyan-50 border border-teal-200 rounded-xl p-4 space-y-3">
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-teal-500 rounded-lg flex items-center justify-center">
                            <i class="fa fa-id-card text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-teal-800">
                                Data Identitas:
                                <span class="pelanggan-nama-display font-semibold text-teal-900 italic">—</span>
                            </p>
                            <p class="text-xs text-teal-600">Dokumen identitas untuk rental lepas kunci</p>
                        </div>
                    </div>
                    {{-- Sync badge (tampil di kendaraan 2+) --}}
                    <span class="pelanggan-sync-badge hidden text-[10px] px-2 py-0.5 bg-teal-100 text-teal-700 rounded-full font-semibold border border-teal-300">
                        <i class="fa fa-sync-alt"></i> Disinkronkan dari kendaraan 1
                    </span>
                </div>

                {{-- FORM PERORANGAN (muncul jika jenis_pelanggan = perorangan) --}}
                    <div class="form-perorangan hidden space-y-3">
                        <p class="text-xs font-bold text-gray-600 uppercase tracking-wide border-b border-teal-200 pb-1 mb-2">
                            <i class="fa fa-user text-teal-600"></i> Data Perorangan
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">No. KTP</label>
                                <input type="text" name="plg_no_ktp[]" class="plg-syncable plg-no-ktp w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="16 digit NIK" maxlength="16" disabled>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            @php
                                $fileFieldsPerorangan = [
                                    ['name' => 'plg_id_card', 'class' => 'plg-id-card', 'label' => 'KTP / ID Card', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                    ['name' => 'plg_sim', 'class' => 'plg-sim', 'label' => 'SIM', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                    ['name' => 'plg_npwp', 'class' => 'plg-npwp', 'label' => 'NPWP', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                    ['name' => 'plg_foto_dengan_ktp', 'class' => 'plg-foto-ktp', 'label' => 'Foto + KTP', 'accept' => '.jpg,.jpeg,.png'],
                                    ['name' => 'plg_kk', 'class' => 'plg-kk', 'label' => 'Kartu Keluarga', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                    ['name' => 'plg_copy_pbb', 'class' => 'plg-copy-pbb', 'label' => 'Copy PBB', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                    ['name' => 'plg_surat_sewa_tempat', 'class' => 'plg-surat-sewa', 'label' => 'Surat Sewa', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                    ['name' => 'plg_copy_rekening_listrik', 'class' => 'plg-rekening-listrik', 'label' => 'Rek. Listrik', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                ]
                            @endphp
                            @foreach($fileFieldsPerorangan as $f)
                            <div class="plg-file-wrapper bg-white border border-gray-200 rounded-lg p-2 flex flex-col gap-1">
                                <span class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">{{ $f['label'] }}</span>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <span class="flex-shrink-0 text-[10px] px-2 py-1 bg-teal-50 hover:bg-teal-100 border border-teal-300 rounded text-teal-700 font-medium transition-colors">
                                        <i class="fa fa-upload"></i> Pilih
                                    </span>
                                    <span class="plg-file-name text-[10px] text-gray-400 truncate">Belum dipilih</span>
                                    <input type="file" name="{{ $f['name'] }}[]" class="{{ $f['class'] }} sr-only" accept="{{ $f['accept'] }}" disabled
                                        onchange="updateFileName(this)">
                                </label>
                                <p class="plg-file-sync-note hidden text-[10px] text-teal-600 flex items-center gap-1">
                                    <i class="fa fa-lock"></i> Sama dengan kendaraan 1
                                </p>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- FORM PERUSAHAAN --}}
                    <div class="form-perusahaan hidden space-y-3">
                        <p class="text-xs font-bold text-gray-600 uppercase tracking-wide border-b border-teal-200 pb-1 mb-2">
                            <i class="fa fa-building text-teal-600"></i> Data Perusahaan
                        </p>
                        {{-- Row 1: Nama Perusahaan, Jabatan --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">Nama Perusahaan <span class="text-red-500">*</span></label>
                                <input type="text" name="plg_nama_perusahaan[]" class="plg-syncable plg-nama-perusahaan w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="PT / CV / UD..." disabled>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">Jabatan PIC</label>
                                <input type="text" name="plg_jabatan[]" class="plg-syncable plg-jabatan w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="Direktur, Manager..." disabled>
                            </div>
                        </div>
                        {{-- Row 2: Kontak, No WA --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">Kontak PIC</label>
                                <input type="text" name="plg_kontak_perusahaan[]" class="plg-syncable plg-kontak-perusahaan w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="08xxxxxxxxxx" disabled>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">No. WhatsApp</label>
                                <input type="text" name="plg_no_whatsapp[]" class="plg-syncable plg-no-whatsapp w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="08xxxxxxxxxx" disabled>
                            </div>
                        </div>
                        {{-- Row 3: No KTP, Website --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">No. KTP PIC</label>
                                <input type="text" name="plg_no_ktp_perusahaan[]" class="plg-syncable plg-no-ktp-perusahaan w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="16 digit NIK" maxlength="16" disabled>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">Website</label>
                                <input type="text" name="plg_website[]" class="plg-syncable plg-website w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="https://..." disabled>
                            </div>
                        </div>
                        {{-- Row 4: Dokumen file --}}
                        @php
                            $fileFieldsPerusahaan = [
                                ['name' => 'plg_id_card_perusahaan', 'class' => 'plg-id-card-perusahaan', 'label' => 'KTP PIC', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                ['name' => 'plg_sim_perusahaan', 'class' => 'plg-sim-perusahaan', 'label' => 'SIM PIC', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                ['name' => 'plg_npwp_perusahaan', 'class' => 'plg-npwp-perusahaan', 'label' => 'NPWP', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                ['name' => 'plg_nomor_akta', 'class' => 'plg-nomor-akta', 'label' => 'Nomor Akta', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                ['name' => 'plg_nomor_siup', 'class' => 'plg-nomor-siup', 'label' => 'Nomor SIUP', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                                ['name' => 'plg_nomor_nib', 'class' => 'plg-nomor-nib', 'label' => 'Nomor NIB', 'accept' => '.jpg,.jpeg,.png,.pdf'],
                            ]
                        @endphp
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            @foreach($fileFieldsPerusahaan as $f)
                            <div class="plg-file-wrapper bg-white border border-gray-200 rounded-lg p-2 flex flex-col gap-1">
                                <span class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">{{ $f['label'] }}</span>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <span class="flex-shrink-0 text-[10px] px-2 py-1 bg-teal-50 hover:bg-teal-100 border border-teal-300 rounded text-teal-700 font-medium transition-colors">
                                        <i class="fa fa-upload"></i> Pilih
                                    </span>
                                    <span class="plg-file-name text-[10px] text-gray-400 truncate">Belum dipilih</span>
                                    <input type="file" name="{{ $f['name'] }}[]" class="{{ $f['class'] }} sr-only" accept="{{ $f['accept'] }}" disabled
                                        onchange="updateFileName(this)">
                                </label>
                                <p class="plg-file-sync-note hidden text-[10px] text-teal-600 flex items-center gap-1">
                                    <i class="fa fa-lock"></i> Sama dengan kendaraan 1
                                </p>
                            </div>
                            @endforeach
                        </div>
                        {{-- Row 5: Alamat --}}
                        <div>
                            <label class="text-xs font-medium text-gray-600 mb-1 block">Alamat Perusahaan</label>
                            <textarea name="plg_alamat[]" class="plg-syncable plg-alamat w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" rows="2" placeholder="Alamat lengkap perusahaan..." disabled></textarea>
                        </div>
                        {{-- Row 6: Provinsi, Kota, Kode Pos, Negara --}}
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">Provinsi</label>
                                <select name="plg_province_id[]" class="plg-syncable plg-province w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" onchange="loadCitiesByProvince(this)" disabled>
                                    <option value="">-- Pilih Provinsi --</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">Kota / Kabupaten</label>
                                <select name="plg_city_id[]" class="plg-syncable plg-city w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" disabled>
                                    <option value="">-- Pilih Provinsi dulu --</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">Kode Pos</label>
                                <input type="text" name="plg_kode_pos[]" class="plg-syncable plg-kode-pos w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="12345" maxlength="10" disabled>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600 mb-1 block">Negara</label>
                                <select name="plg_negara[]" class="plg-syncable plg-negara w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" disabled>
                                    <option value="Indonesia" selected>Indonesia</option>
                                    <option value="Malaysia">Malaysia</option>
                                    <option value="Singapore">Singapore</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        {{-- Row 7: Sumber Customer --}}
                        <div>
                            <label class="text-xs font-medium text-gray-600 mb-1 block">Sumber Customer</label>
                            <input type="text" name="plg_sumber_customer[]" class="plg-syncable plg-sumber-customer w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="Referral, Social Media, Website..." disabled>
                        </div>
                    </div>

                <p class="text-xs text-teal-700 bg-teal-50 rounded px-3 py-2 border border-teal-200">
                    <i class="fa fa-info-circle text-teal-600"></i>
                    <strong>Info:</strong> Data identitas ini akan disimpan ke profil pelanggan. Hanya tersedia saat rental <strong>Lepas Kunci</strong>.
                </p>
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
    
    // ✅ NEW: Init pelanggan section untuk item baru
    const newItemForPelanggan = document.querySelectorAll('.kendaraan-item');
    initPelangganSectionForItem(newItemForPelanggan[newItemForPelanggan.length - 1]);
    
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
        
        // ✅ NEW: Sembunyikan data pelanggan saat dengan sopir
        togglePelangganSection(item, 'dengan_sopir');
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
        
        // ✅ NEW: Tampilkan data pelanggan saat lepas kunci
        togglePelangganSection(item, 'lepas_kunci');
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

    // ✅ NEW: Listen perubahan nama & jenis pelanggan di Section 1
    const namaPelangganInput = document.getElementById('nama_pelanggan');
    const jenisPelangganSelect = document.getElementById('jenis_pelanggan');

    if (namaPelangganInput) {
        namaPelangganInput.addEventListener('input', onSection1PelangganChange);
        // Juga handle saat di-fill via autocomplete (autosuggest set value via JS)
        namaPelangganInput.addEventListener('change', onSection1PelangganChange);
    }
    if (jenisPelangganSelect) {
        jenisPelangganSelect.addEventListener('change', onSection1PelangganChange);
    }

    // ✅ Trigger sekali saat init — baca nilai yang mungkin sudah ada (mis. old() dari Laravel)
    setTimeout(onSection1PelangganChange, 50);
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

// ═══════════════════════════════════════════════════════════════
// PELANGGAN SECTION - DATA IDENTITAS PELANGGAN (LEPAS KUNCI)
// ═══════════════════════════════════════════════════════════════

/**
 * Update nama file yang tampil di sebelah tombol Pilih
 */
function updateFileName(input) {
    const label = input.closest('label');
    if (!label) return;
    const nameSpan = label.querySelector('.plg-file-name');
    if (!nameSpan) return;
    if (input.files && input.files[0]) {
        const name = input.files[0].name;
        // Truncate jika terlalu panjang
        nameSpan.textContent = name.length > 20 ? name.substring(0, 18) + '…' : name;
        nameSpan.classList.remove('text-gray-400');
        nameSpan.classList.add('text-gray-700');
        // Hapus badge "File tersimpan" jika ada
        input.closest('.plg-file-wrapper')?.querySelector('.plg-existing-file-badge')?.remove();
    } else {
        nameSpan.textContent = 'Belum dipilih';
        nameSpan.classList.add('text-gray-400');
        nameSpan.classList.remove('text-gray-700');
    }
}

// Data provinsi Indonesia (static)
const PROVINSI_INDONESIA = [
    { id: 'aceh', name: 'Aceh', cities: ['Banda Aceh','Sabang','Langsa','Lhokseumawe','Subulussalam','Aceh Besar','Aceh Utara','Aceh Timur','Aceh Selatan','Aceh Barat'] },
    { id: 'sumut', name: 'Sumatera Utara', cities: ['Medan','Binjai','Gunungsitoli','Padangsidimpuan','Pematangsiantar','Sibolga','Tanjungbalai','Tebing Tinggi','Deli Serdang','Karo'] },
    { id: 'sumbar', name: 'Sumatera Barat', cities: ['Padang','Bukittinggi','Payakumbuh','Pariaman','Sawahlunto','Solok','Padangpanjang','Agam','Pasaman','Tanah Datar'] },
    { id: 'riau', name: 'Riau', cities: ['Pekanbaru','Dumai','Bengkalis','Kampar','Pelalawan','Rokan Hilir','Rokan Hulu','Siak','Indragiri Hulu','Indragiri Hilir'] },
    { id: 'kepri', name: 'Kepulauan Riau', cities: ['Tanjungpinang','Batam','Bintan','Karimun','Lingga','Natuna','Anambas'] },
    { id: 'jambi', name: 'Jambi', cities: ['Jambi','Sungai Penuh','Batanghari','Bungo','Kerinci','Merangin','Muaro Jambi','Sarolangun','Tanjung Jabung Barat','Tanjung Jabung Timur'] },
    { id: 'sumsel', name: 'Sumatera Selatan', cities: ['Palembang','Lubuklinggau','Pagar Alam','Prabumulih','Banyuasin','Empat Lawang','Lahat','Muara Enim','Musi Banyuasin','Musi Rawas'] },
    { id: 'babel', name: 'Kepulauan Bangka Belitung', cities: ['Pangkalpinang','Bangka','Bangka Barat','Bangka Selatan','Bangka Tengah','Belitung','Belitung Timur'] },
    { id: 'bengkulu', name: 'Bengkulu', cities: ['Bengkulu','Bengkulu Selatan','Bengkulu Tengah','Bengkulu Utara','Kaur','Kepahiang','Lebong','Mukomuko','Rejang Lebong','Seluma'] },
    { id: 'lampung', name: 'Lampung', cities: ['Bandar Lampung','Metro','Lampung Barat','Lampung Selatan','Lampung Tengah','Lampung Timur','Lampung Utara','Mesuji','Pesawaran','Pringsewu'] },
    { id: 'banten', name: 'Banten', cities: ['Serang','Cilegon','Tangerang','Tangerang Selatan','Lebak','Pandeglang','Tangerang Kab.'] },
    { id: 'dki', name: 'DKI Jakarta', cities: ['Jakarta Pusat','Jakarta Utara','Jakarta Barat','Jakarta Selatan','Jakarta Timur','Kepulauan Seribu'] },
    { id: 'jabar', name: 'Jawa Barat', cities: ['Bandung','Bekasi','Bogor','Cimahi','Cirebon','Depok','Sukabumi','Tasikmalaya','Bandung Barat','Garut'] },
    { id: 'jateng', name: 'Jawa Tengah', cities: ['Semarang','Magelang','Pekalongan','Salatiga','Surakarta','Tegal','Banjarnegara','Banyumas','Batang','Blora'] },
    { id: 'diy', name: 'DI Yogyakarta', cities: ['Yogyakarta','Bantul','Gunungkidul','Kulon Progo','Sleman'] },
    { id: 'jatim', name: 'Jawa Timur', cities: ['Surabaya','Batu','Blitar','Kediri','Madiun','Malang','Mojokerto','Pasuruan','Probolinggo','Bangkalan'] },
    { id: 'bali', name: 'Bali', cities: ['Denpasar','Badung','Bangli','Buleleng','Gianyar','Jembrana','Karangasem','Klungkung','Tabanan'] },
    { id: 'ntb', name: 'Nusa Tenggara Barat', cities: ['Mataram','Bima','Dompu','Lombok Barat','Lombok Tengah','Lombok Timur','Lombok Utara','Sumbawa','Sumbawa Barat'] },
    { id: 'ntt', name: 'Nusa Tenggara Timur', cities: ['Kupang','Alor','Belu','Ende','Flores Timur','Lembata','Manggarai','Manggarai Barat','Manggarai Timur','Nagekeo'] },
    { id: 'kalbar', name: 'Kalimantan Barat', cities: ['Pontianak','Singkawang','Bengkayang','Kapuas Hulu','Kayong Utara','Ketapang','Kubu Raya','Landak','Melawi','Mempawah'] },
    { id: 'kalteng', name: 'Kalimantan Tengah', cities: ['Palangka Raya','Barito Selatan','Barito Timur','Barito Utara','Gunung Mas','Kapuas','Katingan','Kotawaringin Barat','Kotawaringin Timur','Lamandau'] },
    { id: 'kalsel', name: 'Kalimantan Selatan', cities: ['Banjarmasin','Banjarbaru','Balangan','Banjar','Barito Kuala','Hulu Sungai Selatan','Hulu Sungai Tengah','Hulu Sungai Utara','Kotabaru','Tabalong'] },
    { id: 'kaltim', name: 'Kalimantan Timur', cities: ['Samarinda','Balikpapan','Bontang','Berau','Kutai Barat','Kutai Kartanegara','Kutai Timur','Mahakam Ulu','Paser','Penajam Paser Utara'] },
    { id: 'kalut', name: 'Kalimantan Utara', cities: ['Tarakan','Bulungan','Malinau','Nunukan','Tana Tidung'] },
    { id: 'sulut', name: 'Sulawesi Utara', cities: ['Manado','Bitung','Kotamobagu','Tomohon','Bolaang Mongondow','Bolaang Mongondow Selatan','Bolaang Mongondow Timur','Bolaang Mongondow Utara','Kepulauan Sangihe','Kepulauan Siau Tagulandang Biaro'] },
    { id: 'sulteng', name: 'Sulawesi Tengah', cities: ['Palu','Banggai','Banggai Kepulauan','Banggai Laut','Buol','Donggala','Morowali','Morowali Utara','Parigi Moutong','Poso'] },
    { id: 'sulsel', name: 'Sulawesi Selatan', cities: ['Makassar','Palopo','Parepare','Bantaeng','Barru','Bone','Bulukumba','Enrekang','Gowa','Jeneponto'] },
    { id: 'sultra', name: 'Sulawesi Tenggara', cities: ['Kendari','Baubau','Bombana','Buton','Buton Selatan','Buton Tengah','Buton Utara','Kolaka','Kolaka Timur','Kolaka Utara'] },
    { id: 'sulbar', name: 'Sulawesi Barat', cities: ['Mamuju','Majene','Mamasa','Mamuju Tengah','Pasangkayu','Polewali Mandar'] },
    { id: 'gorontalo', name: 'Gorontalo', cities: ['Gorontalo','Boalemo','Bone Bolango','Gorontalo Utara','Pohuwato'] },
    { id: 'maluku', name: 'Maluku', cities: ['Ambon','Tual','Buru','Buru Selatan','Kepulauan Aru','Maluku Barat Daya','Maluku Tengah','Maluku Tenggara','Maluku Tenggara Barat','Seram Bagian Barat'] },
    { id: 'malut', name: 'Maluku Utara', cities: ['Sofifi','Tidore Kepulauan','Halmahera Barat','Halmahera Tengah','Halmahera Timur','Halmahera Selatan','Halmahera Utara','Kepulauan Sula','Pulau Morotai','Pulau Taliabu'] },
    { id: 'papua', name: 'Papua', cities: ['Jayapura','Asmat','Biak Numfor','Boven Digoel','Deiyai','Dogiyai','Intan Jaya','Jayapura Kab.','Jayawijaya','Keerom'] },
    { id: 'papbar', name: 'Papua Barat', cities: ['Manokwari','Fakfak','Kaimana','Manokwari Selatan','Maybrat','Pegunungan Arfak','Raja Ampat','Sorong','Sorong Selatan','Tambrauw','Teluk Bintuni','Teluk Wondama'] },
];

/**
 * Isi dropdown provinsi pada elemen select yang diberikan
 */
function populateProvinsiDropdown(selectEl, selectedValue) {
    selectEl.innerHTML = '<option value="">-- Pilih Provinsi --</option>';
    PROVINSI_INDONESIA.forEach(p => {
        const opt = document.createElement('option');
        opt.value = p.id;
        opt.textContent = p.name;
        if (selectedValue && selectedValue === p.id) opt.selected = true;
        selectEl.appendChild(opt);
    });
}

/**
 * Isi dropdown kota berdasarkan provinsi yang dipilih
 */
function loadCitiesByProvince(selectEl) {
    const item = selectEl.closest('.kendaraan-item');
    const citySelect = item.querySelector('.plg-city');
    const provinsiId = selectEl.value;

    citySelect.innerHTML = '<option value="">-- Pilih Kota --</option>';
    if (!provinsiId) return;

    const provinsi = PROVINSI_INDONESIA.find(p => p.id === provinsiId);
    if (!provinsi) return;

    provinsi.cities.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c;
        opt.textContent = c;
        citySelect.appendChild(opt);
    });
}

/**
 * Toggle show/hide section data pelanggan berdasarkan status kunci
 * Dipanggil dari toggleSopirSection() yang sudah ada
 */
function togglePelangganSection(item, statusKunci) {
    const pelangganSection = item.querySelector('.pelanggan-section');
    if (!pelangganSection) return;

    if (statusKunci === 'lepas_kunci') {
        pelangganSection.classList.remove('hidden');
        // Sinkronkan nama dan jenis dari Section 1
        syncNamaJenisDariSection1(item);
    } else {
        pelangganSection.classList.add('hidden');
        resetPelangganForm(item);
    }

    // Update sync badge di kendaraan 2+
    updatePelangganSyncBadge(item);
}

/**
 * Baca nama & jenis dari Section 1 (form atas) lalu apply ke item kendaraan
 */
function syncNamaJenisDariSection1(item) {
    const namaPelanggan = document.getElementById('nama_pelanggan')?.value ?? '';
    const jenisPelanggan = document.getElementById('jenis_pelanggan')?.value ?? '';
    const memberId = document.getElementById('member_id')?.value ?? ''; // ✅ CEK MEMBER ID

    // Tampilkan nama di header section
    const namaDisplay = item.querySelector('.pelanggan-nama-display');
    if (namaDisplay) namaDisplay.textContent = namaPelanggan || '—';

    // Langsung terapkan jenis ke form
    applyJenisPelangganToItem(item, jenisPelanggan);

    // Tentukan apakah item ini kendaraan pertama
    const allItems = document.querySelectorAll('.kendaraan-item');
    const isFirst = item === allItems[0];

    if (isFirst) {
        // Kendaraan 1: aktifkan semua input (tidak readonly)
        setPelangganItemMode(item, 'editable');
        
        // ✅ CLEAR DATA: Jika tidak ada member_id (pelanggan baru), reset semua field identitas
        if (!memberId) {
            clearAllIdentitasFields(item);
        }
        
        // Pasang event listener sync ke kendaraan lain
        attachPelangganSyncListeners(item);
    } else {
        // Kendaraan 2+: readonly, sync dari kendaraan 1
        setPelangganItemMode(item, 'readonly');
        // Langsung salin nilai dari kendaraan 1
        copyPelangganValuesFromFirst(item);
    }
}

/**
 * ✅ NEW: Clear semua field identitas di item (tanpa sync ke kendaraan lain)
 */
function clearAllIdentitasFields(item) {
    // Clear semua text input, textarea, select yang syncable
    item.querySelectorAll('.plg-syncable').forEach(el => {
        el.value = '';
    });

    // Clear semua file input dan badge
    item.querySelectorAll('.plg-file-wrapper').forEach(wrapper => {
        // Hapus badge "File tersimpan" jika ada
        wrapper.querySelector('.plg-existing-file-badge')?.remove();
        
        // Reset file input
        const fileInput = wrapper.querySelector('input[type="file"]');
        if (fileInput) {
            fileInput.value = '';
            // Update file name span
            const fileNameSpan = wrapper.querySelector('.plg-file-name');
            if (fileNameSpan) {
                fileNameSpan.textContent = 'Belum dipilih';
                fileNameSpan.classList.add('text-gray-400');
                fileNameSpan.classList.remove('text-gray-700');
            }
        }
    });

    // Reset dropdown provinsi & kota
    const provSelect = item.querySelector('.plg-province');
    const citySelect = item.querySelector('.plg-city');
    if (provSelect) provSelect.value = '';
    if (citySelect) {
        citySelect.innerHTML = '<option value="">-- Pilih Provinsi dulu --</option>';
        citySelect.value = '';
    }
}

/**
 * Set mode editable/readonly pada semua input text pelanggan di item
 */
function setPelangganItemMode(item, mode) {
    const isReadonly = mode === 'readonly';

    // Input text & textarea & select syncable → readonly atau editable
    item.querySelectorAll('.plg-syncable').forEach(el => {
        if (isReadonly) {
            el.setAttribute('readonly', true);
            el.classList.add('bg-gray-50', 'cursor-not-allowed');
            // Select tidak bisa readonly via attr, disable saja
            if (el.tagName === 'SELECT') {
                el.disabled = true;
            }
        } else {
            el.removeAttribute('readonly');
            el.classList.remove('bg-gray-50', 'cursor-not-allowed');
            if (el.tagName === 'SELECT') {
                el.disabled = false;
            }
        }
    });

    // File input di kendaraan 2+: sembunyikan tombol pilih, tampilkan note
    item.querySelectorAll('.plg-file-wrapper').forEach(wrapper => {
        const fileLabel = wrapper.querySelector('label');
        const syncNote  = wrapper.querySelector('.plg-file-sync-note');
        const badge     = wrapper.querySelector('.plg-existing-file-badge');
        if (isReadonly) {
            if (fileLabel) fileLabel.classList.add('hidden');
            if (badge)     badge.classList.add('hidden');
            if (syncNote)  syncNote.classList.remove('hidden');
        } else {
            if (fileLabel) fileLabel.classList.remove('hidden');
            if (syncNote)  syncNote.classList.add('hidden');
        }
    });
}

/**
 * Pasang event listener pada input kendaraan 1 agar saat berubah,
 * nilai disalin ke semua kendaraan lain secara real-time
 */
function attachPelangganSyncListeners(firstItem) {
    // Hindari pasang listener ganda
    if (firstItem._plgSyncAttached) return;
    firstItem._plgSyncAttached = true;

    firstItem.querySelectorAll('.plg-syncable').forEach(sourceEl => {
        const handler = () => syncPelangganTextToOthers(firstItem, sourceEl);
        sourceEl.addEventListener('input', handler);
        sourceEl.addEventListener('change', handler);
    });
}

/**
 * Salin nilai satu field dari kendaraan 1 ke semua kendaraan lain
 */
function syncPelangganTextToOthers(firstItem, sourceEl) {
    // Ambil class identifier (selain plg-syncable dan class utility)
    const identClass = Array.from(sourceEl.classList).find(c =>
        c.startsWith('plg-') && c !== 'plg-syncable'
    );
    if (!identClass) return;

    const sourceValue = sourceEl.value;
    const allItems = document.querySelectorAll('.kendaraan-item');

    allItems.forEach((targetItem, idx) => {
        if (idx === 0) return; // skip kendaraan 1
        const targetSection = targetItem.querySelector('.pelanggan-section');
        if (!targetSection || targetSection.classList.contains('hidden')) return;

        const targetEl = targetItem.querySelector('.' + identClass);
        if (targetEl && targetEl.value !== sourceValue) {
            targetEl.value = sourceValue;
            // Untuk plg-province: trigger populate kota juga
            if (identClass === 'plg-province') {
                loadCitiesByProvince(targetEl);
                // Setelah kota ter-populate, salin nilai kota juga
                setTimeout(() => {
                    const sourceCity = firstItem.querySelector('.plg-city');
                    const targetCity = targetItem.querySelector('.plg-city');
                    if (sourceCity && targetCity) targetCity.value = sourceCity.value;
                }, 50);
            }
        }
    });
}

/**
 * Salin semua nilai text dari kendaraan 1 ke item target (saat init atau tambah kendaraan)
 */
function copyPelangganValuesFromFirst(targetItem) {
    const allItems = document.querySelectorAll('.kendaraan-item');
    const firstItem = allItems[0];
    if (!firstItem || firstItem === targetItem) return;

    firstItem.querySelectorAll('.plg-syncable').forEach(sourceEl => {
        const identClass = Array.from(sourceEl.classList).find(c =>
            c.startsWith('plg-') && c !== 'plg-syncable'
        );
        if (!identClass) return;
        const targetEl = targetItem.querySelector('.' + identClass);
        if (targetEl) targetEl.value = sourceEl.value;
    });

    // Populate kota di target jika provinsi sudah dipilih
    const targetProvince = targetItem.querySelector('.plg-province');
    if (targetProvince && targetProvince.value) {
        loadCitiesByProvince(targetProvince);
        setTimeout(() => {
            const sourceCity = firstItem.querySelector('.plg-city');
            const targetCity = targetItem.querySelector('.plg-city');
            if (sourceCity && targetCity) targetCity.value = sourceCity.value;
        }, 50);
    }
}

/**
 * Tampilkan form yang sesuai berdasarkan jenis pelanggan
 */
function applyJenisPelangganToItem(item, jenis) {
    const formPerorangan = item.querySelector('.form-perorangan');
    const formPerusahaan = item.querySelector('.form-perusahaan');
    if (!formPerorangan || !formPerusahaan) return;

    if (jenis === 'perorangan') {
        formPerorangan.classList.remove('hidden');
        formPerusahaan.classList.add('hidden');
        setFormPeroranganEnabled(item, true);
        setFormPerusahaanEnabled(item, false);
    } else if (jenis === 'perusahaan') {
        formPerorangan.classList.add('hidden');
        formPerusahaan.classList.remove('hidden');
        setFormPerusahaanEnabled(item, true);
        setFormPeroranganEnabled(item, false);
        const provSelect = item.querySelector('.plg-province');
        if (provSelect && provSelect.options.length <= 1) {
            populateProvinsiDropdown(provSelect, '');
        }
    } else {
        formPerorangan.classList.add('hidden');
        formPerusahaan.classList.add('hidden');
        setFormBaruEnabled(item, false);
    }
}

/**
 * Dipanggil saat user mengubah jenis_pelanggan atau nama_pelanggan di Section 1.
 * Update semua kendaraan yang sedang menampilkan pelanggan section.
 */
function onSection1PelangganChange() {
    document.querySelectorAll('.kendaraan-item').forEach(item => {
        const pelangganSection = item.querySelector('.pelanggan-section');
        if (pelangganSection && !pelangganSection.classList.contains('hidden')) {
            syncNamaJenisDariSection1(item);
        }
    });
}

/**
 * Enable/disable semua input di form perorangan
 */
function setFormPeroranganEnabled(item, enabled) {
    const fields = item.querySelectorAll('.form-perorangan input, .form-perorangan textarea, .form-perorangan select');
    fields.forEach(f => f.disabled = !enabled);
}

/**
 * Enable/disable semua input di form perusahaan
 */
function setFormPerusahaanEnabled(item, enabled) {
    const fields = item.querySelectorAll('.form-perusahaan input, .form-perusahaan textarea, .form-perusahaan select');
    fields.forEach(f => f.disabled = !enabled);
}

/**
 * Enable/disable semua input di kedua form
 */
function setFormBaruEnabled(item, enabled) {
    setFormPeroranganEnabled(item, enabled);
    setFormPerusahaanEnabled(item, enabled);
}

/**
 * Reset semua field pada pelanggan section
 */
function resetPelangganForm(item) {
    const pelangganSection = item.querySelector('.pelanggan-section');
    if (!pelangganSection) return;

    // Sembunyikan form
    pelangganSection.querySelector('.form-perorangan')?.classList.add('hidden');
    pelangganSection.querySelector('.form-perusahaan')?.classList.add('hidden');

    // Disable semua input
    setFormBaruEnabled(item, false);
}

/**
 * Update badge "Disinkronkan dari kendaraan 1" di kendaraan ke-2+
 */
function updatePelangganSyncBadge(item) {
    const allItems = document.querySelectorAll('.kendaraan-item');
    const isFirst = item === allItems[0];
    const badge = item.querySelector('.pelanggan-sync-badge');
    if (!badge) return;

    if (!isFirst) {
        badge.classList.remove('hidden');
    } else {
        badge.classList.add('hidden');
    }
}

/**
 * Jika item ini adalah kendaraan pertama, sync state pelanggan ke semua kendaraan lainnya.
 * Tidak diperlukan lagi karena semua driven dari Section 1 — kept for compatibility.
 */
function syncPelangganFromFirstIfFirst(sourceItem) {
    // No-op: sync sekarang dilakukan via onSection1PelangganChange()
}

/**
 * Inisialisasi pelanggan section saat kendaraan baru ditambah
 * Dipanggil dari tambahKendaraan() setelah append item
 */
function initPelangganSectionForItem(item) {
    const allItems = document.querySelectorAll('.kendaraan-item');

    // Populate provinsi dropdown
    const provSelect = item.querySelector('.plg-province');
    if (provSelect) populateProvinsiDropdown(provSelect, '');

    // Update sync badge
    updatePelangganSyncBadge(item);

    // Toggle berdasarkan status kunci default (lepas_kunci)
    const statusKunci = item.querySelector('.status-kunci:checked')?.value ?? 'lepas_kunci';
    togglePelangganSection(item, statusKunci);
}

// ═══════════════════════════════════════════════════════════════
// END PELANGGAN SECTION
// ═══════════════════════════════════════════════════════════════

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
    const manualKaroseriInput = item.querySelector('.manual-karoseri-input');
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
        
        // Karoseri: enable tapi tidak required (akan di-toggle berdasarkan jenis)
        if (manualKaroseriInput) {
            manualKaroseriInput.disabled = false;
        }
        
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
        
        // Trigger toggle karoseri jika jenis sudah dipilih
        toggleKaroseriRental(manualJenisInput);
        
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
        
        // Disable karoseri juga
        if (manualKaroseriInput) {
            manualKaroseriInput.disabled = true;
            manualKaroseriInput.value = '';
        }
        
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

// ✅ NEW: Toggle karoseri field di form rental berdasarkan jenis kendaraan
function toggleKaroseriRental(selectElement) {
    const item = selectElement.closest('.kendaraan-item');
    const karoseriWrapper = item.querySelector('.karoseri-wrapper-rental');
    const karoseriInput = item.querySelector('.manual-karoseri-input');
    
    if (!karoseriWrapper || !karoseriInput) return;
    
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const namaJenis = selectedOption.getAttribute('data-nama') || '';
    
    // Cek apakah jenis mengandung kata 'truk', 'truck', atau 'pickup' (case insensitive)
    if (namaJenis.toLowerCase().includes('truk') || 
        namaJenis.toLowerCase().includes('truck') || 
        namaJenis.toLowerCase().includes('pickup')) {
        karoseriWrapper.style.display = '';
        // Hanya enable jika manual mode active
        const checkbox = item.querySelector('.checkbox-manual-kendaraan');
        if (checkbox && checkbox.checked) {
            karoseriInput.disabled = false;
        }
    } else {
        karoseriWrapper.style.display = 'none';
        karoseriInput.value = '';
        karoseriInput.disabled = true;
    }
}

</script>
