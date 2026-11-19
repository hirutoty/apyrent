{{-- FORM TAMBAH RENTAL MULTI-VEHICLE --}}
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

    {{-- GRAND TOTAL --}}
    <div class="bg-gradient-to-r from-purple-50 to-purple-100 border border-purple-200 rounded-xl p-4 mb-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-600 font-semibold">Grand Total Booking</p>
                <p class="text-xs text-gray-500 mt-0.5">Total biaya semua kendaraan</p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-bold text-purple-700">Rp <span id="grandTotal">0</span></p>
                <p class="text-xs text-purple-600 mt-0.5"><span id="totalKendaraanCount">0</span> kendaraan</p>
            </div>
        </div>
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
            {{-- Kendaraan --}}
            <div class="md:col-span-2">
                <label class="text-xs font-semibold text-gray-600 mb-1 block">
                    Pilih Kendaraan <span class="text-red-500">*</span>
                </label>
                <select name="kendaraan_id[]" class="kendaraan-select w-full border rounded-lg px-3 py-2 text-sm" required onchange="updateHargaKendaraan(this)">
                    <option value="">-- Pilih Kendaraan --</option>
                    @foreach($kendaraans as $k)
                        <option value="{{ $k->id }}" data-hari="{{ $k->harga_sewa_per_hari }}" data-bulan="{{ $k->harga_sewa_per_jam }}">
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
                <label class="text-xs font-semibold text-gray-600 mb-1 block">Tipe Rental <span class="text-red-500">*</span></label>
                <select name="tipe_rental[]" class="tipe-rental w-full border rounded-lg px-3 py-2 text-sm" required onchange="toggleDurasiFields(this)">
                    <option value="bulan" selected>Per Bulan</option>
                    <option value="hari">Per Hari</option>
                    <option value="tahun">Per Tahun</option>
                </select>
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
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 cursor-pointer bg-green-50 hover:bg-green-100 border-2 border-green-200 rounded-xl px-4 py-3 transition-all group">
                            <input type="radio" name="status_pembookingan[]" value="include" class="status-pembookingan-radio w-4 h-4 text-green-600 mt-0.5" required disabled>
                            <div class="flex-1">
                                <p class="font-bold text-sm text-green-700 mb-1">Include</p>
                                <p class="text-xs text-gray-600 leading-relaxed">Semua biaya sopir (zona + bensin + tol + parkir + makan) <strong>masuk</strong> ke total biaya rental</p>
                            </div>
                        </label>
                        
                        <label class="flex items-start gap-3 cursor-pointer bg-amber-50 hover:bg-amber-100 border-2 border-amber-200 rounded-xl px-4 py-3 transition-all group">
                            <input type="radio" name="status_pembookingan[]" value="exclude" class="status-pembookingan-radio w-4 h-4 text-amber-600 mt-0.5" required disabled>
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
                    Biaya Kendaraan <span class="text-gray-500 font-normal">(otomatis, bisa diedit)</span>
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
                    <button type="button" onclick="toggleEditBiaya(this)" 
                        class="btn-edit-biaya px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-lg transition-colors">
                        <i class="fa fa-edit"></i> Edit Manual
                    </button>
                </div>
            </div>

            {{-- PPN dan PPH (NEW) --}}
            <div class="md:col-span-2 bg-purple-50 rounded-lg p-3 border border-purple-200">
                <p class="text-xs font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <i class="fa fa-percent text-purple-600"></i> Pajak (PPN & PPH)
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    {{-- PPN --}}
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">
                            PPN (%) <span class="text-gray-400 font-normal">- ditambahkan</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="ppn[]" class="ppn-input w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-200" 
                                placeholder="0" min="0" max="100" step="0.01" value="{{ $setting->ppn_default ?? 0 }}" oninput="updateRingkasanBiaya(this)">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">%</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Default: {{ number_format($setting->ppn_default ?? 0, 2) }}%</p>
                    </div>

                    {{-- PPH --}}
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block font-medium">
                            PPH (%) <span class="text-gray-400 font-normal">- dikurangkan</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="pph[]" class="pph-input w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-200" 
                                placeholder="0" min="0" max="100" step="0.01" value="{{ $setting->pph_default ?? 0 }}" oninput="updateRingkasanBiaya(this)">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">%</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Default: {{ number_format($setting->pph_default ?? 0, 2) }}%</p>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Biaya (NEW) --}}
            <div class="md:col-span-2 bg-blue-50 rounded-lg p-3 border border-blue-200">
                <p class="text-xs font-semibold text-gray-700 mb-2">Ringkasan Biaya</p>
                <div class="space-y-1 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Biaya Sewa:</span>
                        <span class="font-semibold text-gray-800 ringkasan-sewa">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">PPN (<span class="ringkasan-ppn-pct">0</span>%):</span>
                        <span class="font-semibold text-green-600 ringkasan-ppn">+ Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">PPH (<span class="ringkasan-pph-pct">0</span>%):</span>
                        <span class="font-semibold text-red-600 ringkasan-pph">- Rp 0</span>
                    </div>
                    <div class="flex justify-between border-t border-blue-300 pt-1.5 mt-1.5">
                        <span class="font-bold text-gray-800">Total:</span>
                        <span class="font-bold text-blue-700 text-base ringkasan-total">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
let kendaraanCounter = 0;
let selectedKendaraanIds = new Set();

// Data booked dates dari controller
const bookedDates = @json($bookedDates ?? []);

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
    
    document.getElementById('kendaraan-list').appendChild(clone);
    
    // Update dropdown: hide kendaraan yang sudah dipilih
    updateKendaraanDropdowns();
    
    kendaraanCounter++;
    
    updateTotalKendaraan();
    updateGrandTotal();
}

// Hapus kendaraan
function hapusKendaraan(btn) {
    if (document.querySelectorAll('.kendaraan-item').length <= 1) {
        alert('Minimal harus ada 1 kendaraan!');
        return;
    }
    
    const item = btn.closest('.kendaraan-item');
    const select = item.querySelector('.kendaraan-select');
    if (select && select.value) {
        selectedKendaraanIds.delete(parseInt(select.value));
    }
    
    item.remove();
    updateItemNumbers();
    updateKendaraanDropdowns();
    updateTotalKendaraan();
    updateGrandTotal();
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
            if (tipeRental === 'hari') {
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
            // Disable radio buttons status_pembookingan agar tidak di-validate
            const pembookinganRadios = item.querySelectorAll('.status-pembookingan-radio');
            pembookinganRadios.forEach(radio => {
                radio.disabled = true;
                radio.checked = false;
            });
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
        if (tipe === 'hari') {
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
    
    // Trigger update tanggal selesai jika tanggal mulai dan durasi sudah ada
    const tanggalMulaiInput = item.querySelector('.tanggal-mulai');
    if (tanggalMulaiInput.value) {
        updateTanggalSelesaiItem(tanggalMulaiInput);
    }
    
    hitungTotalItem(select);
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
    
    // Setup flatpickr dengan disabled dates untuk kendaraan ini
    setupDatePickerForKendaraan(select);
    
    hitungTotalItem(select);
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
    const option = select.options[select.selectedIndex];
    const tipe = item.querySelector('.tipe-rental').value;
    const durasi = parseInt(item.querySelector('.durasi').value) || 0;
    
    // Trigger update tanggal selesai jika tanggal mulai sudah ada dan durasi berubah
    const tanggalMulaiInput = item.querySelector('.tanggal-mulai');
    if (tanggalMulaiInput.value && durasi > 0) {
        updateTanggalSelesaiItem(tanggalMulaiInput);
    }
    
    const biayaDasarInput = item.querySelector('.biaya-dasar-input');
    
    if (!select.value || !durasi) {
        biayaDasarInput.value = 0;
        item.querySelector('.formula-biaya').textContent = 'Menunggu input...';
        updateRingkasanBiaya(element);
        return;
    }
    
    const hargaHari = parseInt(option.getAttribute('data-hari')) || 0;
    const hargaBulan = parseInt(option.getAttribute('data-bulan')) || 0;
    
    let biayaDasar = 0;
    let formula = '';
    
    if (tipe === 'hari') {
        biayaDasar = durasi * hargaHari;
        formula = `Sewa: ${durasi} hari × Rp ${hargaHari.toLocaleString('id-ID')} = Rp ${biayaDasar.toLocaleString('id-ID')}`;
    } else if (tipe === 'bulan') {
        biayaDasar = durasi * hargaBulan;
        formula = `${durasi} bulan × Rp ${hargaBulan.toLocaleString('id-ID')}`;
    } else if (tipe === 'tahun') {
        biayaDasar = durasi * 12 * hargaBulan;
        formula = `${durasi} tahun × 12 × Rp ${hargaBulan.toLocaleString('id-ID')}`;
    }
    
    // Only auto-fill if field is readonly (not in edit mode)
    if (biayaDasarInput.readOnly) {
        biayaDasarInput.value = biayaDasar;
    }
    
    item.querySelector('.formula-biaya').textContent = formula;
    
    updateRingkasanBiaya(element);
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
    
    if (tipe === 'hari') {
        date.setDate(date.getDate() + durasi);
    } else if (tipe === 'bulan') {
        date.setMonth(date.getMonth() + durasi);
    } else if (tipe === 'tahun') {
        date.setFullYear(date.getFullYear() + durasi);
    }
    
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    
    item.querySelector('.tanggal-selesai').value = `${year}-${month}-${day}T${hours}:${minutes}`;
}

// Update grand total
function updateGrandTotal() {
    let total = 0;
    document.querySelectorAll('.kendaraan-item').forEach(item => {
        const biayaDasar = parseInt(item.querySelector('.biaya-dasar-input').value) || 0;
        const ppnPct = parseFloat(item.querySelector('.ppn-input').value) || 0;
        const pphPct = parseFloat(item.querySelector('.pph-input').value) || 0;
        
        // Hitung PPN dan PPH
        const ppnNominal = Math.round(biayaDasar * ppnPct / 100);
        const afterPpn = biayaDasar + ppnNominal;
        const pphNominal = Math.round(afterPpn * pphPct / 100);
        const totalItem = afterPpn - pphNominal;
        
        total += totalItem;
    });
    
    document.getElementById('grandTotal').textContent = total.toLocaleString('id-ID');
}

// Update ringkasan biaya per item
function updateRingkasanBiaya(element) {
    const item = element.closest('.kendaraan-item');
    const biayaDasar = parseInt(item.querySelector('.biaya-dasar-input').value) || 0;
    const ppnPct = parseFloat(item.querySelector('.ppn-input').value) || 0;
    const pphPct = parseFloat(item.querySelector('.pph-input').value) || 0;
    
    // Hitung PPN dan PPH
    const ppnNominal = Math.round(biayaDasar * ppnPct / 100);
    const afterPpn = biayaDasar + ppnNominal;
    const pphNominal = Math.round(afterPpn * pphPct / 100);
    const totalItem = afterPpn - pphNominal;
    
    // Update tampilan ringkasan
    item.querySelector('.ringkasan-sewa').textContent = 'Rp ' + biayaDasar.toLocaleString('id-ID');
    item.querySelector('.ringkasan-ppn-pct').textContent = ppnPct.toFixed(2);
    item.querySelector('.ringkasan-ppn').textContent = '+ Rp ' + ppnNominal.toLocaleString('id-ID');
    item.querySelector('.ringkasan-pph-pct').textContent = pphPct.toFixed(2);
    item.querySelector('.ringkasan-pph').textContent = '- Rp ' + pphNominal.toLocaleString('id-ID');
    item.querySelector('.ringkasan-total').textContent = 'Rp ' + totalItem.toLocaleString('id-ID');
    
    // Update grand total
    updateGrandTotal();
}

// Listen to manual input changes
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('biaya-dasar-input')) {
        const item = e.target.closest('.kendaraan-item');
        updateRingkasanBiaya(e.target);
    }
});


// Update jumlah kendaraan
function updateTotalKendaraan() {
    const count = document.querySelectorAll('.kendaraan-item').length;
    document.getElementById('totalKendaraanCount').textContent = count;
}

// Init: tambah 1 kendaraan default
document.addEventListener('DOMContentLoaded', function() {
    tambahKendaraan();
    
    // Update nama radio button untuk item pertama juga
    const firstItem = document.querySelector('.kendaraan-item');
    if (firstItem) {
        const radioButtons = firstItem.querySelectorAll('.status-kunci');
        const uniqueName = 'status_kunci_temp_0';
        radioButtons.forEach(radio => {
            radio.name = uniqueName;
        });
    }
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
        return;
    }
    
    // Fill data from selected option
    item.querySelector('.sopir-id').value = select.value;
    item.querySelector('.sopir-phone').value = option.getAttribute('data-phone') || '-';
    item.querySelector('.sopir-address').value = option.getAttribute('data-address') || '-';
    item.querySelector('.sopir-bank').value = option.getAttribute('data-bank') || '-';
    item.querySelector('.sopir-rekening').value = option.getAttribute('data-rekening') || '-';
}

// Select sopir dari autosuggest (deprecated - not used anymore)
function selectSopir(id, nama, phone, element) {
    const item = element.closest('.kendaraan-item');
    item.querySelector('.sopir-id').value = id;
    item.querySelector('.sopir-search').value = nama;
    item.querySelector('.sopir-phone').value = phone;
    item.querySelector('.sopir-result').classList.add('hidden');
}

</script>
