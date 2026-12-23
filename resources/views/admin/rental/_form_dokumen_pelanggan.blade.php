{{-- ===============================================
     FORM DOKUMEN PELANGGAN (Conditional)
     - Muncul di tiap kendaraan SETELAH checkbox lepas kunci/dengan sopir
     - Kendaraan 1: Input penuh
     - Kendaraan 2+: Auto-fill dari kendaraan 1 (readonly)
     =============================================== --}}

<div class="dokumen-pelanggan-section hidden md:col-span-2 bg-gradient-to-r from-cyan-50 to-blue-50 border-2 border-cyan-300 rounded-xl p-4 space-y-4">
    <div class="flex items-center gap-2 mb-3 pb-2 border-b border-cyan-200">
        <div class="w-10 h-10 bg-cyan-500 rounded-lg flex items-center justify-center">
            <i class="fa fa-id-card text-white text-lg"></i>
        </div>
        <div class="flex-1">
            <p class="text-sm font-bold text-cyan-800">Dokumen & Data Pelanggan</p>
            <p class="text-xs text-cyan-600 dokumen-subtitle">Hanya untuk rental <strong>Lepas Kunci</strong></p>
        </div>
        <span class="dokumen-sync-badge hidden text-[10px] px-2 py-1 bg-blue-100 text-blue-700 rounded-full font-semibold">
            <i class="fa fa-sync-alt"></i> Auto sync dari kendaraan 1
        </span>
    </div>

    {{-- SECTION 1: PERORANGAN --}}
    <div class="dokumen-perorangan-fields space-y-3">
        <p class="text-xs font-bold text-gray-700 bg-white/70 rounded px-2 py-1 border border-cyan-200">
            <i class="fa fa-user text-cyan-600"></i> Dokumen Perorangan
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            {{-- No. KTP --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    No. KTP <span class="text-red-500">*</span>
                </label>
                <input type="text" name="pelanggan_no_ktp" class="pelanggan-no-ktp w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="16 digit NIK" maxlength="16" required>
            </div>

            {{-- Scan KTP --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan KTP <span class="text-red-500">*</span>
                </label>
                <input type="file" name="pelanggan_id_card" class="pelanggan-id-card w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf" required>
                <small class="text-xs text-gray-500">Format: JPG, PNG, PDF</small>
            </div>

            {{-- Scan SIM --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan SIM <span class="text-red-500">*</span>
                </label>
                <input type="file" name="pelanggan_sim" class="pelanggan-sim w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf" required>
                <small class="text-xs text-gray-500">Format: JPG, PNG, PDF</small>
            </div>

            {{-- Scan NPWP --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan NPWP <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="pelanggan_npwp" class="pelanggan-npwp w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Foto dengan KTP --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Foto Dengan KTP <span class="text-red-500">*</span>
                </label>
                <input type="file" name="pelanggan_foto_dengan_ktp" class="pelanggan-foto-dengan-ktp w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*" required>
                <small class="text-xs text-gray-500">Selfie memegang KTP</small>
            </div>

            {{-- Scan KK --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan KK <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="pelanggan_kk" class="pelanggan-kk w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Copy PBB --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Copy PBB <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="pelanggan_copy_pbb" class="pelanggan-copy-pbb w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Surat Sewa Tempat --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Surat Sewa Tempat <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="pelanggan_surat_sewa_tempat" class="pelanggan-surat-sewa-tempat w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Copy Rekening Listrik --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Copy Rekening Listrik <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="pelanggan_copy_rekening_listrik" class="pelanggan-copy-rekening-listrik w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>
        </div>
    </div>

    {{-- SECTION 2: PERUSAHAAN (Hidden by default) --}}
    <div class="dokumen-perusahaan-fields hidden space-y-3">
        <p class="text-xs font-bold text-gray-700 bg-white/70 rounded px-2 py-1 border border-cyan-200">
            <i class="fa fa-building text-cyan-600"></i> Data & Dokumen Perusahaan
        </p>

        {{-- Row 1: Nama Perusahaan, Jabatan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Nama Perusahaan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="pelanggan_nama_perusahaan" class="pelanggan-nama-perusahaan w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="PT. ABC Indonesia">
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Jabatan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="pelanggan_jabatan" class="pelanggan-jabatan w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="Direktur, Manager, dll">
            </div>
        </div>

        {{-- Row 2: Kontak, WhatsApp --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    No. Telepon <span class="text-red-500">*</span>
                </label>
                <input type="text" name="pelanggan_kontak_perusahaan" class="pelanggan-kontak-perusahaan w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="08xxxxxxxxxx" maxlength="15">
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    No. WhatsApp <span class="text-red-500">*</span>
                </label>
                <input type="text" name="pelanggan_no_whatsapp" class="pelanggan-no-whatsapp w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="08xxxxxxxxxx" maxlength="15">
            </div>
        </div>

        {{-- Row 3: No KTP, Website --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    No. KTP Penanggung Jawab <span class="text-red-500">*</span>
                </label>
                <input type="text" name="pelanggan_no_ktp_perusahaan" class="pelanggan-no-ktp-perusahaan w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="16 digit NIK" maxlength="16">
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Website <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="url" name="pelanggan_website" class="pelanggan-website w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="https://www.example.com">
            </div>
        </div>

        {{-- Alamat Lengkap --}}
        <div>
            <label class="text-xs font-semibold text-gray-700 mb-1 block">
                Alamat Lengkap <span class="text-red-500">*</span>
            </label>
            <textarea name="pelanggan_alamat_perusahaan" class="pelanggan-alamat-perusahaan w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                rows="2" placeholder="Alamat lengkap perusahaan..."></textarea>
        </div>

        {{-- Row 4: Provinsi, Kota, Kode Pos --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Provinsi <span class="text-red-500">*</span>
                </label>
                <select name="pelanggan_province_id" class="pelanggan-province-id w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    onchange="loadCitiesForPelanggan(this)">
                    <option value="">-- Pilih Provinsi --</option>
                    {{-- Data provinsi akan di-load dari API atau seeder --}}
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Kota/Kabupaten <span class="text-red-500">*</span>
                </label>
                <select name="pelanggan_city_id" class="pelanggan-city-id w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm">
                    <option value="">-- Pilih Kota --</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Kode Pos <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="text" name="pelanggan_kode_pos" class="pelanggan-kode-pos w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="12345" maxlength="10">
            </div>
        </div>

        {{-- Row 5: Negara, Sumber Customer --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Negara <span class="text-red-500">*</span>
                </label>
                <select name="pelanggan_negara" class="pelanggan-negara w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm">
                    <option value="Indonesia" selected>Indonesia</option>
                    <option value="Malaysia">Malaysia</option>
                    <option value="Singapura">Singapura</option>
                    <option value="Thailand">Thailand</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Sumber Customer <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="text" name="pelanggan_sumber_customer" class="pelanggan-sumber-customer w-full border-2 border-cyan-300 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 rounded-lg px-3 py-2 text-sm" 
                    placeholder="Referral, Marketing, Website, dll">
            </div>
        </div>

        {{-- Dokumen Perusahaan --}}
        <p class="text-xs font-bold text-gray-700 bg-white/70 rounded px-2 py-1 border border-cyan-200 mt-3">
            <i class="fa fa-file-alt text-cyan-600"></i> Dokumen Legal Perusahaan
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            {{-- Scan KTP --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan KTP PJ <span class="text-red-500">*</span>
                </label>
                <input type="file" name="pelanggan_id_card_perusahaan" class="pelanggan-id-card-perusahaan w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Scan SIM --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan SIM PJ <span class="text-red-500">*</span>
                </label>
                <input type="file" name="pelanggan_sim_perusahaan" class="pelanggan-sim-perusahaan w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Scan NPWP --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan NPWP Perusahaan <span class="text-red-500">*</span>
                </label>
                <input type="file" name="pelanggan_npwp_perusahaan" class="pelanggan-npwp-perusahaan w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Nomor Akta --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan Akta Pendirian <span class="text-red-500">*</span>
                </label>
                <input type="file" name="pelanggan_nomor_akta" class="pelanggan-nomor-akta w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Nomor SIUP --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan SIUP <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="pelanggan_nomor_siup" class="pelanggan-nomor-siup w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>

            {{-- Nomor NIB --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 mb-1 block">
                    Scan NIB <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="pelanggan_nomor_nib" class="pelanggan-nomor-nib w-full border-2 border-cyan-300 rounded-lg px-2 py-1.5 text-xs" 
                    accept="image/*,.pdf">
            </div>
        </div>
    </div>

    {{-- Info Note --}}
    <p class="text-xs text-cyan-700 bg-cyan-100 rounded px-3 py-2 border border-cyan-300">
        <i class="fa fa-info-circle"></i> <strong>Catatan:</strong> 
        <span class="dokumen-note-first">Data ini akan tersimpan ke database pelanggan dan bisa dilengkapi/diubah nanti di menu Master Pelanggan.</span>
        <span class="dokumen-note-sync hidden">Data otomatis mengikuti yang diinput di kendaraan pertama.</span>
    </p>
</div>
