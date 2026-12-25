@extends('admin.layouts.app')

@section('title', 'Rental - Multi Vehicle Booking')

<style>
    /* Override Flatpickr disabled dates */
    .flatpickr-calendar .flatpickr-day.disabled,
    .flatpickr-calendar .flatpickr-day.disabled:hover,
    .flatpickr-calendar .flatpickr-day.flatpickr-disabled,
    .flatpickr-calendar .flatpickr-day.flatpickr-disabled:hover {
        background: #fee2e2 !important;
        color: #dc2626 !important;
        cursor: not-allowed !important;
        text-decoration: line-through;
    }
</style>

@section('content')

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Rental</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola transaksi rental kendaraan (multi-vehicle booking)</p>
        </div>
        <button onclick="openModal()"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors duration-150">
            <i class="fa fa-plus text-sm"></i>
            Tambah Booking
        </button>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Booking</p>
                    <h2 class="text-3xl font-bold text-blue-600 mt-2">{{ $rentals->total() }}</h2>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <i class="bi bi-receipt text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Kendaraan</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-2">{{ $totalKendaraan ?? 0 }}</h2>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center">
                    <i class="bi bi-car-front text-2xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pendapatan</p>
                    <h2 class="text-2xl font-bold text-purple-600 mt-2">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h2>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-purple-50 flex items-center justify-center">
                    <i class="bi bi-wallet2 text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- TAB NAVIGATION --}}
        <div class="flex items-center gap-1 px-5 pt-4 border-b border-gray-100 overflow-x-auto">
            @php
                $tabs = [
                    ['key' => '', 'label' => 'Semua'],
                    ['key' => 'Pending', 'label' => 'Pending'],
                    ['key' => 'booking', 'label' => 'Booking'],
                    ['key' => 'aktif', 'label' => 'Aktif'],
                    ['key' => 'selesai', 'label' => 'Selesai'],
                    ['key' => 'batal', 'label' => 'Batal'],
                ];
                $activeStatus = request('status', '');
            @endphp

            @foreach ($tabs as $tab)
                <a href="{{ request()->fullUrlWithQuery(['status' => $tab['key'], 'page' => 1]) }}"
                    class="flex items-center gap-1.5 px-4 py-2.5 text-xs font-semibold rounded-t-lg whitespace-nowrap transition-all duration-150 border-b-2 -mb-px
                    {{ $activeStatus === $tab['key']
                        ? 'border-blue-500 text-blue-600 bg-blue-50/60'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>

        {{-- FILTER BAR --}}
        <form method="GET" action="{{ request()->url() }}"
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-3 bg-gray-50/50 border-b border-gray-100">

            @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif

            <div class="relative flex-1 max-w-xs">
                <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" placeholder="Cari No. Rental / Pelanggan..."
                    value="{{ request('search') }}"
                    class="w-full pl-8 pr-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fa fa-search text-xs"></i> Cari
                </button>
                @if(request()->hasAny(['search']))
                    <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => 1]) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fa fa-rotate-left text-xs"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- TABLE WITH EXPAND ROW --}}
        @include('admin.rental._table_grouped')

        {{-- TABLE FOOTER --}}
        <div class="px-5 py-3 border-t border-gray-100">
            <p class="text-xs text-gray-400">{{ $rentals->total() }} total booking</p>
        </div>

    </div>

</div>

{{-- MODAL TAMBAH RENTAL --}}
<div id="modalRental" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 overflow-y-auto py-6"
    style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-4 my-auto max-h-[90vh] overflow-hidden flex flex-col">

        {{-- HEADER --}}
        <div class="flex items-start justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800">Tambah Booking Rental</h2>
                <p class="text-xs text-gray-500 mt-0.5">Multi-vehicle booking dalam 1 nomor rental</p>
            </div>
            <button onclick="closeModal()" type="button"
                class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none">
                <i class="fa fa-times"></i>
            </button>
        </div>

        {{-- FORM --}}
        <div class="flex-1 overflow-y-auto">
            @include('admin.rental._form_multi_vehicle')
        </div>
    </div>
</div>

{{-- POPUP ALERT --}}
@if (session('success') || session('error') || $errors->any())
    <div id="alertOverlay" class="fixed inset-0 z-[9999] flex items-start justify-center pt-6"
        style="background:rgba(0,0,0,0.18);opacity:0;transition:opacity 0.2s;pointer-events:none">
        <div id="alertBox"
            class="bg-white rounded-xl shadow-xl border border-gray-100 px-5 py-4 flex items-start gap-3 w-full max-w-md mx-4"
            style="transform:translateY(-16px);transition:transform 0.25s">

            @if (session('success'))
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0 text-green-600 text-xl">
                    <i class="fa fa-check-circle"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800">Berhasil!</p>
                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{!! session('success') !!}</p>
                </div>
            @else
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl">
                    <i class="fa fa-exclamation-circle"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800">Terjadi Kesalahan!</p>
                    @if (session('error'))
                        <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ session('error') }}</p>
                    @else
                        <ul class="text-xs text-gray-500 mt-0.5 leading-relaxed list-disc ml-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            <button onclick="closeAlert()"
                class="text-gray-400 hover:text-gray-600 transition-colors text-lg leading-none mt-0.5 flex-shrink-0">
                <i class="fa fa-times"></i>
            </button>
        </div>
    </div>
@endif

<style>
@keyframes slideUp {
    from { opacity: 0; transform: translateY(16px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
// Modal functions
const modalRental = document.getElementById('modalRental');

function openModal() {
    modalRental?.classList.remove('hidden');
    modalRental?.classList.add('flex');
}

function closeModal() {
    modalRental?.classList.add('hidden');
    modalRental?.classList.remove('flex');
}

modalRental?.addEventListener('click', function(e) {
    if (e.target === modalRental) closeModal();
});

// Auto-reopen modal on validation error
@if ($errors->any() && !session('success'))
document.addEventListener('DOMContentLoaded', function() {
    if (modalRental) {
        modalRental.classList.remove('hidden');
        modalRental.classList.add('flex');
    }
});
@endif

// Alert popup
(function() {
    const overlay = document.getElementById('alertOverlay');
    const box = document.getElementById('alertBox');
    if (!overlay || !box) return;
    
    setTimeout(function() {
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'auto';
        box.style.transform = 'translateY(0)';
    }, 80);
    
    const timer = setTimeout(closeAlert, 5000);
    
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeAlert();
    });
    
    function closeAlert() {
        clearTimeout(timer);
        overlay.style.opacity = '0';
        overlay.style.pointerEvents = 'none';
        box.style.transform = 'translateY(-16px)';
    }
    
    window.closeAlert = closeAlert;
})();

// Member autocomplete
const members = @json($pelangganJson ?? []);
const memberInput = document.getElementById('nama_pelanggan');
const memberResult = document.getElementById('member-result');

if (memberInput && memberResult) {
    memberInput.addEventListener('keyup', function() {
        const keyword = this.value.toLowerCase().trim();
        const currentMemberId = document.getElementById('member_id').value;
        
        // ✅ RESET DATA: Jika nama berubah dan berbeda dari member yang terpilih, reset semua
        if (currentMemberId) {
            const selectedMember = members.find(m => m.id == currentMemberId);
            if (selectedMember && memberInput.value.toLowerCase() !== selectedMember.nama_pelanggan.toLowerCase()) {
                // Nama berubah, reset data
                document.getElementById('member_id').value = '';
                document.getElementById('kontak_pelanggan').value = '';
                document.getElementById('alamat_pelanggan').value = '';
                document.getElementById('email_pelanggan').value = '';
                document.getElementById('jenis_pelanggan').value = '';
                
                // ✅ Clear data identitas pelanggan di section data identitas
                if (typeof clearIdentitasPelanggan === 'function') {
                    clearIdentitasPelanggan();
                }
                
                // Trigger sync untuk clear data di section pelanggan
                if (typeof onSection1PelangganChange === 'function') {
                    onSection1PelangganChange();
                }
            }
        }
        
        memberResult.innerHTML = '';
        
        if (keyword.length < 2) {
            memberResult.classList.add('hidden');
            return;
        }
        
        const filtered = members.filter(function(m) {
            return m.nama_pelanggan && m.nama_pelanggan.toLowerCase().includes(keyword);
        });
        
        if (filtered.length === 0) {
            memberResult.innerHTML = '<div class="px-3 py-2 text-gray-500 text-xs">Pelanggan baru akan dibuat</div>';
            memberResult.classList.remove('hidden');
            return;
        }
        
        filtered.forEach(function(member) {
            const item = document.createElement('div');
            item.className = 'px-3 py-2 hover:bg-blue-50 cursor-pointer text-xs border-b border-gray-100';
            item.innerHTML = '<strong>' + member.nama_pelanggan + '</strong><br><small class="text-gray-500">' + (member.kontak_pelanggan ?? '') + '</small>';
            item.onclick = function() {
                document.getElementById('member_id').value = member.id;
                memberInput.value = member.nama_pelanggan;
                document.getElementById('kontak_pelanggan').value = member.kontak_pelanggan ?? '';
                document.getElementById('alamat_pelanggan').value = member.alamat ?? '';
                document.getElementById('email_pelanggan').value = member.email_pelanggan ?? '';
                document.getElementById('jenis_pelanggan').value = member.jenis_pelanggan ?? '';
                memberResult.classList.add('hidden');

                // Trigger sync ke section identitas kendaraan
                if (typeof onSection1PelangganChange === 'function') {
                    onSection1PelangganChange();
                }

                // Prefill field identitas di kendaraan pertama (setelah section muncul)
                setTimeout(function() {
                    prefillIdentitasFromMember(member);
                }, 80);
            };
            memberResult.appendChild(item);
        });
        
        memberResult.classList.remove('hidden');
    });
    
    document.addEventListener('click', function(e) {
        if (!memberInput.contains(e.target) && !memberResult.contains(e.target)) {
            memberResult.classList.add('hidden');
        }
    });
}

/**
 * ✅ NEW: Clear/reset semua data identitas pelanggan di section data identitas
 */
function clearIdentitasPelanggan() {
    const firstItem = document.querySelector('.kendaraan-item');
    if (!firstItem) return;

    const pelangganSection = firstItem.querySelector('.pelanggan-section');
    if (!pelangganSection || pelangganSection.classList.contains('hidden')) return;

    // Clear semua text input, textarea, select yang syncable
    firstItem.querySelectorAll('.plg-syncable').forEach(el => {
        el.value = '';
        // Trigger sync ke kendaraan lain
        el.dispatchEvent(new Event('input'));
    });

    // Clear semua file input dan badge
    firstItem.querySelectorAll('.plg-file-wrapper').forEach(wrapper => {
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
    const provSelect = firstItem.querySelector('.plg-province');
    const citySelect = firstItem.querySelector('.plg-city');
    if (provSelect) provSelect.value = '';
    if (citySelect) {
        citySelect.innerHTML = '<option value="">-- Pilih Provinsi dulu --</option>';
        citySelect.value = '';
    }
}

/**
 * Prefill field identitas di kendaraan pertama dari data pelanggan existing
 */
function prefillIdentitasFromMember(member) {
    const firstItem = document.querySelector('.kendaraan-item');
    if (!firstItem) return;

    const pelangganSection = firstItem.querySelector('.pelanggan-section');
    if (!pelangganSection || pelangganSection.classList.contains('hidden')) return;

    // Map field pelanggan → selector input di form
    const textMap = {
        'no_ktp'           : '.plg-no-ktp',
        'no_ktp'           : '.plg-no-ktp-perusahaan',  // sama field, keduanya diisi
        'nama_perusahaan'  : '.plg-nama-perusahaan',
        'jabatan'          : '.plg-jabatan',
        'kontak_pelanggan' : '.plg-kontak-perusahaan',
        'no_whatsapp'      : '.plg-no-whatsapp',
        'website'          : '.plg-website',
        'alamat'           : '.plg-alamat',
        'kode_pos'         : '.plg-kode-pos',
        'negara'           : '.plg-negara',
        'sumber_customer'  : '.plg-sumber-customer',
    };

    // Isi text fields
    for (const [memberKey, selector] of Object.entries(textMap)) {
        const val = member[memberKey] ?? '';
        if (!val) continue;
        firstItem.querySelectorAll(selector).forEach(el => {
            el.value = val;
            // Trigger sync ke kendaraan lain
            el.dispatchEvent(new Event('input'));
        });
    }

    // No KTP khusus (perorangan & perusahaan pakai selector berbeda)
    const noKtp = member.no_ktp ?? '';
    if (noKtp) {
        ['.plg-no-ktp', '.plg-no-ktp-perusahaan'].forEach(sel => {
            const el = firstItem.querySelector(sel);
            if (el) { el.value = noKtp; el.dispatchEvent(new Event('input')); }
        });
    }

    // File fields: tampilkan badge "File sudah ada" jika ada path
    const fileMap = {
        'id_card'               : '.plg-id-card, .plg-id-card-perusahaan',
        'sim'                   : '.plg-sim, .plg-sim-perusahaan',
        'npwp'                  : '.plg-npwp, .plg-npwp-perusahaan',
        'foto_dengan_ktp'       : '.plg-foto-ktp',
        'kk'                    : '.plg-kk',
        'copy_pbb'              : '.plg-copy-pbb',
        'surat_sewa_tempat'     : '.plg-surat-sewa',
        'copy_rekening_listrik' : '.plg-rekening-listrik',
        'nomor_akta'            : '.plg-nomor-akta',
        'nomor_siup'            : '.plg-nomor-siup',
        'nomor_nib'             : '.plg-nomor-nib',
    };

    for (const [memberKey, selectors] of Object.entries(fileMap)) {
        const path = member[memberKey] ?? '';
        selectors.split(',').forEach(sel => {
            const fileInput = firstItem.querySelector(sel.trim());
            if (!fileInput) return;
            const wrapper = fileInput.closest('.plg-file-wrapper');
            if (!wrapper) return;

            // Hapus badge lama jika ada
            wrapper.querySelector('.plg-existing-file-badge')?.remove();

            const fileNameSpan = wrapper.querySelector('.plg-file-name');

            if (path) {
                const badge = document.createElement('div');
                badge.className = 'plg-existing-file-badge flex items-center gap-1 mt-0.5 text-[10px] text-green-600';
                badge.innerHTML = '<i class="fa fa-check-circle flex-shrink-0"></i>'
                    + '<span class="font-medium">Tersimpan</span>'
                    + '<span class="text-gray-400">· ganti jika perlu</span>'
                    + ' <a href="/' + path + '" target="_blank" class="ml-1 text-blue-500 hover:text-blue-700 hover:underline font-medium">'
                    + '<i class="fa fa-eye"></i> Lihat</a>';
                wrapper.appendChild(badge);
                if (fileNameSpan) {
                    fileNameSpan.textContent = '(sudah ada)';
                    fileNameSpan.classList.remove('text-gray-400');
                    fileNameSpan.classList.add('text-green-600');
                }
            }
        });
    }
}
</script>

@endsection
