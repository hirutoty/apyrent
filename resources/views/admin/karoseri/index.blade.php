@extends('admin.layouts.app')

@section('title', 'Karoseri Kendaraan')

@section('content')

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Karoseri Kendaraan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola data karoseri kendaraan</p>
        </div>
        <button onclick="openModal()"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors duration-150">
            <i class="fa fa-plus text-sm"></i>
            Tambah Karoseri
        </button>
    </div>

    {{-- SUMMARY CARD --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Karoseri</p>
                    <h2 class="text-3xl font-bold text-blue-600 mt-2">{{ $data->total() }}</h2>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <i class="fa fa-truck text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-gray-800 text-base">Daftar Karoseri Kendaraan</h2>
                <p class="text-xs text-gray-400 mt-0.5">{{ $data->total() }} total karoseri</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="relative">
                    <i class="fa fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" placeholder="Cari karoseri..."
                        oninput="filterTable(this.value)"
                        class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 w-44">
                </div>
                <button onclick="window.location.reload()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-blue-50/50 transition-colors">
                    <i class="fa fa-sync text-xs"></i> Refresh
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3 w-12">No</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Nama Karoseri</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Dibuat Oleh</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tanggal</th>
                        <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody id="karoseriTableBody">
                    @forelse($data as $i => $d)
                        <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50 hover:bg-blue-50/50 transition-colors duration-100"
                            data-search="{{ strtolower($d->nama_karoseri) }}">

                            <td class="px-4 py-3.5 text-xs text-gray-400 font-semibold">
                                {{ ($data->currentPage() - 1) * $data->perPage() + $i + 1 }}
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                        <i class="fa fa-truck text-blue-400 text-xs"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-800">{{ $d->nama_karoseri }}</span>
                                </div>
                            </td>

                            <td class="px-4 py-3.5 text-sm text-gray-600">
                                {{ $d->user?->name ?? '-' }}
                            </td>

                            <td class="px-4 py-3.5 text-xs text-gray-400">
                                {{ $d->created_at->format('d M Y') }}
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition-colors"
                                        data-id="{{ $d->id }}"
                                        data-nama="{{ $d->nama_karoseri }}"
                                        onclick="triggerEdit(this)">
                                        <i class="fa fa-edit text-xs"></i> Edit
                                    </button>
                                    <button
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors"
                                        data-id="{{ $d->id }}"
                                        data-nama="{{ $d->nama_karoseri }}"
                                        onclick="triggerHapus(this)">
                                        <i class="fa fa-trash text-xs"></i> Hapus
                                    </button>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center">
                                        <i class="fa fa-truck text-2xl text-gray-300"></i>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada data karoseri</p>
                                    <p class="text-xs text-gray-400">Klik "Tambah Karoseri" untuk menambahkan data baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="py-3 border-t border-gray-100"><x-pagination :paginator="$data" /></div>
        </div>

    </div>

</div>


{{-- ======================================
    MODAL TAMBAH / EDIT
======================================--}}
<div id="karoseriModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 id="modalTitle" class="text-base font-bold text-gray-800">Tambah Karoseri</h2>
                <p class="text-xs text-gray-500 mt-0.5">Isi data karoseri kendaraan</p>
            </div>
            <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form id="karoseriForm" action="{{ route('karoseri.store') }}" method="POST" class="px-6 py-5 space-y-4">
            @csrf
            <div id="methodContainer"></div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    Nama Karoseri <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_karoseri" id="f_nama_karoseri" required
                    placeholder="Contoh: Box, Tangki, Flatbed, Dump, Minibus..."
                    value="{{ old('nama_karoseri') }}"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors duration-150 flex items-center justify-center gap-2">
                <i class="fa fa-save text-sm"></i> Simpan Data
            </button>
        </form>

    </div>
</div>


{{-- ======================================
    MODAL KONFIRMASI HAPUS
======================================--}}
<div id="hapusModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4"
         style="animation:slideUp .2s ease">

        <div class="px-6 py-6 text-center">
            <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4">
                <i class="fa fa-trash text-2xl text-red-500"></i>
            </div>
            <h2 class="text-base font-bold text-gray-800 mb-1">Hapus Karoseri?</h2>
            <p class="text-sm text-gray-500 mb-1">Anda akan menghapus karoseri:</p>
            <p id="hapusNama" class="text-sm font-semibold text-red-600 mb-4">-</p>
            <p class="text-xs text-gray-400 mb-6">Kendaraan yang menggunakan karoseri ini akan dilepas relasinya (karoseri menjadi kosong).</p>

            <form id="hapusForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex gap-3">
                    <button type="button" onclick="closeHapusModal()"
                        class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>


{{-- ======================================
    POPUP ALERT
======================================--}}
@if (session('success') || session('error') || $errors->any())
<div id="alertOverlay"
     class="fixed inset-0 z-[9999] flex items-start justify-center pt-6"
     style="background:rgba(0,0,0,0.18);opacity:0;transition:opacity 0.2s;pointer-events:none">

    <div id="alertBox"
         class="bg-white rounded-xl shadow-xl border border-gray-100 px-5 py-4 flex items-start gap-3 w-full max-w-md mx-4"
         style="transform:translateY(-16px);transition:transform 0.25s">

        @if(session('success'))
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0 text-green-600 text-xl">
                <i class="fa fa-check-circle"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-gray-800">Berhasil!</p>
                <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ session('success') }}</p>
            </div>
        @else
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl">
                <i class="fa fa-exclamation-circle"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-gray-800">Terjadi Kesalahan!</p>
                <ul class="text-xs text-gray-500 mt-0.5 leading-relaxed list-disc ml-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button onclick="closeAlert()"
                class="text-gray-400 hover:text-gray-600 transition-colors text-lg leading-none mt-0.5 flex-shrink-0">
            <i class="fa fa-times"></i>
        </button>

    </div>
</div>
@endif


{{-- STYLE & SCRIPT --}}
<style>
@keyframes slideUp {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
}
</style>

<script>
// ── MODAL TAMBAH / EDIT ──────────────────────────────────
const karoseriModal  = document.getElementById('karoseriModal');
const karoseriForm   = document.getElementById('karoseriForm');
const methodContainer = document.getElementById('methodContainer');

function openModal() {
    document.getElementById('modalTitle').innerText = 'Tambah Karoseri';
    karoseriForm.action = '{{ route('karoseri.store') }}';
    methodContainer.innerHTML = '';
    karoseriForm.reset();
    karoseriModal.classList.remove('hidden');
    karoseriModal.classList.add('flex');
    document.getElementById('f_nama_karoseri').focus();
}

function closeModal() {
    karoseriModal.classList.add('hidden');
    karoseriModal.classList.remove('flex');
}

karoseriModal.addEventListener('click', function(e) {
    if (e.target === karoseriModal) closeModal();
});

function triggerEdit(btn) {
    document.getElementById('modalTitle').innerText = 'Edit Karoseri';
    karoseriForm.action = '/admin/karoseri/' + btn.dataset.id;
    methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('f_nama_karoseri').value = btn.dataset.nama;
    karoseriModal.classList.remove('hidden');
    karoseriModal.classList.add('flex');
    document.getElementById('f_nama_karoseri').focus();
}

// Auto-reopen modal pada error validasi
@if ($errors->any() && !session('success'))
document.addEventListener('DOMContentLoaded', function() {
    openModal();
});
@endif

// ── MODAL HAPUS ──────────────────────────────────────────
const hapusModal = document.getElementById('hapusModal');
const hapusForm  = document.getElementById('hapusForm');

function triggerHapus(btn) {
    document.getElementById('hapusNama').innerText = btn.dataset.nama;
    hapusForm.action = '/admin/karoseri/' + btn.dataset.id;
    hapusModal.classList.remove('hidden');
    hapusModal.classList.add('flex');
}

function closeHapusModal() {
    hapusModal.classList.add('hidden');
    hapusModal.classList.remove('flex');
}

hapusModal.addEventListener('click', function(e) {
    if (e.target === hapusModal) closeHapusModal();
});

// ── FILTER TABEL ─────────────────────────────────────────
function filterTable(q) {
    document.querySelectorAll('#karoseriTableBody tr[data-search]').forEach(function(row) {
        row.style.display = row.dataset.search.includes(q.toLowerCase()) ? '' : 'none';
    });
}

// ── POPUP ALERT ──────────────────────────────────────────
(function () {
    var overlay = document.getElementById('alertOverlay');
    var box     = document.getElementById('alertBox');
    if (!overlay) return;

    setTimeout(function () {
        overlay.style.opacity       = '1';
        overlay.style.pointerEvents = 'auto';
        box.style.transform         = 'translateY(0)';
    }, 80);

    var timer = setTimeout(closeAlert, 4500);

    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closeAlert();
    });

    function closeAlert() {
        clearTimeout(timer);
        overlay.style.opacity       = '0';
        overlay.style.pointerEvents = 'none';
        box.style.transform         = 'translateY(-16px)';
    }
    window.closeAlert = closeAlert;
})();
</script>

@endsection
