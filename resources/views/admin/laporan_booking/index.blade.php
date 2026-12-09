@extends('admin.layouts.app')

@section('title', 'Laporan Booking - ' . $rental->no_rental)

@section('content')
<div class="container mx-auto px-4 py-6">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan Booking</h1>
            <p class="text-sm text-gray-500 mt-1">Rental: <span class="font-semibold text-blue-600">{{ $rental->no_rental }}</span> - {{ $rental->member->nama ?? 'N/A' }}</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="openCreateModal()" 
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                <i class="fa fa-plus"></i> Tambah Laporan
            </button>
            <a href="{{ route('rental.show', $rental->id) }}" 
               class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Info Rental Card --}}
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-md p-5 mb-4 text-white">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs opacity-90 mb-1">No Rental</p>
                <p class="text-lg font-bold">{{ $rental->no_rental }}</p>
            </div>
            <div>
                <p class="text-xs opacity-90 mb-1">Pelanggan</p>
                <p class="text-sm font-semibold">{{ $rental->member->nama_pelanggan ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs opacity-90 mb-1">Kendaraan</p>
                <p class="text-sm font-semibold">{{ optional($rental->kendaraan)->merk ?? 'N/A' }} - {{ optional($rental->kendaraan)->nopol ?? '' }}</p>
            </div>
            <div>
                <p class="text-xs opacity-90 mb-1">Durasi</p>
                <p class="text-sm font-semibold">
                    @if($rental->durasi_bulan)
                        {{ $rental->durasi_bulan }} Bulan
                    @elseif($rental->durasi_tahun)
                        {{ $rental->durasi_tahun }} Tahun
                    @else
                        {{ $rental->durasi_hari }} Hari
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tanggal</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Kendaraan</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Jumlah Laporan</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Saldo</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Pengeluaran</th>
                        <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Lampiran</th>
                        <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($laporanBookings as $index => $laporan)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $laporanBookings->firstItem() + $index }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $laporan->tanggal->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                @if($laporan->kendaraan)
                                    <div class="text-sm">
                                        <p class="font-semibold text-gray-800">{{ $laporan->kendaraan->merk ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $laporan->kendaraan->nopol ?? '-' }}</p>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-sm text-gray-800 line-clamp-2">{{ Str::limit($laporan->jumlah_laporan, 60) }}</p>
                                
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-800">
                                Rp {{ number_format($laporan->saldo, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-sm font-bold text-green-600">
                                Rp {{ number_format($laporan->pengeluaran, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                @if($laporan->lampiran && count($laporan->lampiran) > 0)
                                    <div class="flex flex-col gap-1">
                                        @foreach($laporan->lampiran as $file)
                                            <a href="/{{ $file['path'] }}" target="_blank" 
                                               class="text-xs text-blue-600 hover:text-blue-800 hover:underline truncate max-w-xs"
                                               title="{{ $file['name'] }}">
                                                {{ Str::limit($file['name'], 30) }}
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button onclick="openDetailModal({{ $laporan->id }})" 
                                       class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors">
                                        <i class="fa fa-eye text-xs"></i> Detail
                                    </button>
                                    <button onclick="openEditModal({{ $laporan->id }})" 
                                       class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition-colors">
                                        <i class="fa fa-edit text-xs"></i> Edit
                                    </button>
                                    <button onclick="confirmDelete({{ $laporan->id }})" 
                                                class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors">
                                            <i class="fa fa-trash text-xs"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                <i class="fa fa-inbox text-3xl mb-2"></i>
                                <p class="text-sm">Belum ada laporan booking untuk rental ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($laporanBookings->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $laporanBookings->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Create --}}
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-800">Tambah Laporan Booking</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="createForm" action="{{ route('laporan-booking.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="rental_id" value="{{ $rental->id }}">
            <input type="hidden" name="mode" value="{{ $mode }}">
            
            {{-- Info Rental --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <span class="text-gray-600">No Rental:</span>
                        <span class="font-semibold text-gray-800 ml-2">{{ $rental->no_rental }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Pelanggan:</span>
                        <span class="font-semibold text-gray-800 ml-2">{{ $rental->member->nama_pelanggan ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            {{-- Pilih Kendaraan (hanya untuk mode 'all') --}}
            @if($mode === 'all')
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-car text-blue-500"></i> Pilih Kendaraan <span class="text-red-500">*</span>
                </label>
                <select name="kendaraan_id" required
                        class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">-- Pilih Kendaraan --</option>
                    @foreach($rentalsInGroup as $r)
                        <option value="{{ $r->kendaraan_id }}" {{ $r->id == $rental->id ? 'selected' : '' }}>
                            {{ optional($r->kendaraan)->merk ?? 'N/A' }} - {{ optional($r->kendaraan)->nopol ?? 'N/A' }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1.5">Pilih kendaraan dari grup booking {{ $rental->no_rental }}</p>
            </div>
            @else
            {{-- Hidden field untuk mode 'single' --}}
            <input type="hidden" name="kendaraan_id" value="{{ $rental->kendaraan_id }}">
            @endif

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-calendar text-green-500"></i> Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-file-alt text-purple-500"></i> Judul Laporan <span class="text-red-500">*</span>
                </label>
                <textarea name="jumlah_laporan" rows="4" required
                          placeholder="Contoh: Sudah terisi 50 liter bensin untuk perjalanan Jakarta-Bandung"
                          class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 resize-none">{{ old('jumlah_laporan') }}</textarea>
                <p class="text-xs text-gray-500 mt-1.5">Jelaskan detail laporan (bensin, tol, parkir, dll)</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-money-bill-wave text-orange-500"></i> Saldo <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                    <input type="number" name="saldo" value="{{ old('saldo', 0) }}" required min="0" step="1000"
                           placeholder="0"
                           class="w-full border-2 border-gray-200 rounded-lg pl-12 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-calculator text-teal-500"></i> Pengeluaran <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                    <input type="number" name="pengeluaran" value="{{ old('pengeluaran', 0) }}" required min="0" step="1000"
                           placeholder="0"
                           class="w-full border-2 border-gray-200 rounded-lg pl-12 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <p class="text-xs text-gray-500 mt-1.5">Total akumulasi pengeluaran sampai saat ini</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-paperclip text-red-500"></i> Lampiran <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="lampiran[]" multiple
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                <p class="text-xs text-gray-500 mt-1.5">Semua jenis file diperbolehkan. Max: 10MB per file.</p>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                <button type="submit" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-bold transition-colors">
                    <i class="fa fa-save mr-2"></i>Simpan Laporan
                </button>
                <button type="button" onclick="closeCreateModal()" 
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg text-sm font-semibold transition-colors">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL: DETAIL (Single Modal, Remove Duplicates) --}}
<div id="modalDetail" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-800">Detail Laporan Booking</h3>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa fa-times text-xl"></i>
            </button>
        </div>
        
        <div id="detailContent" class="p-6">
            <!-- Content will be injected here -->
        </div>
    </div>
</div>

{{-- MODAL: EDIT (Single Modal, Remove Duplicates) --}}
<div id="modalEdit" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-800">Edit Laporan Booking</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa fa-times text-xl"></i>
            </button>
        </div>
        
        <div id="editContent" class="p-6">
            <!-- Content will be injected here -->
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Data dari PHP (sudah disiapkan di controller untuk menghindari Blade arrow function issue)
const LAPORAN_DATA = @json($laporanData ?? []);
const MODE = '{{ $mode }}'; // Store mode globally

console.log('LAPORAN_DATA:', LAPORAN_DATA); // Debug: cek isi data
console.log('MODE:', MODE); // Debug: cek mode
console.log('LAPORAN_DATA keys:', Object.keys(LAPORAN_DATA)); // Debug: cek ID yang ada
console.log('LAPORAN_DATA first item:', LAPORAN_DATA[Object.keys(LAPORAN_DATA)[0]]); // Debug: cek isi item pertama

const RENTAL_DATA = {
    id: {{ $rental->id }},
    no_rental: '{{ $rental->no_rental }}',
    member_nama: '{{ $rental->member->nama_pelanggan ?? "N/A" }}'
};

console.log('RENTAL_DATA:', RENTAL_DATA); // Debug: cek isi rental

// Show success/error messages
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: false
    });
@endif

// Create Modal
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
}

// Detail Modal
function openDetailModal(id) {
    console.log('openDetailModal called with ID:', id); // Debug
    console.log('Data for ID:', LAPORAN_DATA[id]); // Debug
    
    const data = LAPORAN_DATA[id];
    if (!data) {
        console.error('Data not found for ID:', id);
        alert('Data tidak ditemukan!');
        return;
    }
    
    let lampiranHtml = '<span class="text-gray-400 text-xs">Tidak ada lampiran</span>';
    if (data.lampiran && data.lampiran.length > 0) {
        lampiranHtml = '<div class="flex flex-col gap-1.5">';
        data.lampiran.forEach(file => {
            const ext = (file.type || '').toLowerCase();
            const isImg = ['jpg','jpeg','png','gif','webp'].includes(ext);
            const icon = isImg ? 'fa-image text-blue-500' : (ext === 'pdf' ? 'fa-file-pdf text-red-500' : 'fa-paperclip text-gray-500');
            lampiranHtml += `<a href="/${file.path}" target="_blank" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800"><i class="fa ${icon} text-xs"></i>${file.name}</a>`;
        });
        lampiranHtml += '</div>';
    }
    
    const content = `
        <div class="space-y-4">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-gray-600">No Rental:</span> <span class="font-semibold">${RENTAL_DATA.no_rental}</span></div>
                    <div><span class="text-gray-600">Pelanggan:</span> <span class="font-semibold">${RENTAL_DATA.member_nama}</span></div>
                </div>
            </div>
            
            <div><label class="text-xs font-bold text-gray-500 uppercase">Tanggal</label><p class="text-sm text-gray-800 mt-1">${data.tanggal_display}</p></div>
            <div><label class="text-xs font-bold text-gray-500 uppercase">Judul Laporan</label><p class="text-sm text-gray-800 mt-1 whitespace-pre-wrap">${data.jumlah_laporan}</p></div>
            <div><label class="text-xs font-bold text-gray-500 uppercase">Saldo</label><p class="text-sm font-semibold text-gray-800 mt-1">Rp ${data.saldo_display}</p></div>
            <div><label class="text-xs font-bold text-gray-500 uppercase">Pengeluaran</label><p class="text-sm font-bold text-green-600 mt-1">Rp ${data.pengeluaran_display}</p></div>
            <div><label class="text-xs font-bold text-gray-500 uppercase">Lampiran</label><div class="mt-2">${lampiranHtml}</div></div>
        </div>
    `;
    
    // Inject content ke modal yang BENAR (bukan detailModal tapi modalDetail)
    const detailContentEl = document.getElementById('detailContent');
    if (!detailContentEl) {
        console.error('Element #detailContent not found!');
        return;
    }
    
    detailContentEl.innerHTML = content;
    
    const modalEl = document.getElementById('modalDetail');
    if (!modalEl) {
        console.error('Element #modalDetail not found!');
        return;
    }
    
    modalEl.classList.remove('hidden');
    modalEl.classList.add('flex');
    
    console.log('Modal opened successfully'); // Debug
}

function closeDetailModal() {
    document.getElementById('modalDetail').classList.add('hidden');
    document.getElementById('modalDetail').classList.remove('flex');
}

// Edit Modal
function openEditModal(id) {
    const data = LAPORAN_DATA[id];
    if (!data) return;
    
    let lampiranHtml = '';
    if (data.lampiran && data.lampiran.length > 0) {
        lampiranHtml = '<div class="mb-3"><label class="text-xs font-semibold text-gray-600 mb-1.5 block">Lampiran Saat Ini</label><div class="space-y-1.5">';
        data.lampiran.forEach((file, idx) => {
            const ext = (file.type || '').toLowerCase();
            const isImg = ['jpg','jpeg','png','gif','webp'].includes(ext);
            const icon = isImg ? 'fa-image text-blue-500' : (ext === 'pdf' ? 'fa-file-pdf text-red-500' : 'fa-paperclip text-gray-500');
            lampiranHtml += `
                <div class="flex items-center justify-between px-3 py-2 bg-gray-50 rounded-lg">
                    <a href="/${file.path}" target="_blank" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800">
                        <i class="fa ${icon} text-xs"></i>${file.name}
                    </a>
                    <button type="button" onclick="deleteLampiran(${data.id}, ${idx})" class="text-red-500 hover:text-red-700 text-xs"><i class="fa fa-trash"></i></button>
                </div>
            `;
        });
        lampiranHtml += '</div></div>';
    }
    
    const content = `
        <form id="formEdit" action="/admin/laporan-booking/${data.id}" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="rental_id" value="${data.rental_id}">
            <input type="hidden" name="mode" value="${MODE}">
            
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-gray-600">No Rental:</span> <span class="font-semibold">${RENTAL_DATA.no_rental}</span></div>
                    <div><span class="text-gray-600">Pelanggan:</span> <span class="font-semibold">${RENTAL_DATA.member_nama}</span></div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" value="${data.tanggal}" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Judul Laporan <span class="text-red-500">*</span></label>
                <textarea name="jumlah_laporan" rows="4" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 resize-none">${data.jumlah_laporan}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Saldo <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                    <input type="number" name="saldo" value="${data.saldo}" required min="0" step="1000" class="w-full border-2 border-gray-200 rounded-lg pl-12 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Pengeluaran <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                    <input type="number" name="pengeluaran" value="${data.pengeluaran}" required min="0" step="1000" class="w-full border-2 border-gray-200 rounded-lg pl-12 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>

            ${lampiranHtml}

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tambah Lampiran <span class="text-gray-400 font-normal">(opsional)</span></label>
                <input type="file" name="lampiran[]" multiple class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                <p class="text-xs text-gray-500 mt-1.5">Semua jenis file diperbolehkan. Max: 10MB per file.</p>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-bold transition-colors"><i class="fa fa-save mr-2"></i>Update Laporan</button>
                <button type="button" onclick="closeEditModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg text-sm font-semibold transition-colors">Batal</button>
            </div>
        </form>
    `;
    
    document.getElementById('editContent').innerHTML = content;
    document.getElementById('modalEdit').classList.remove('hidden');
    document.getElementById('modalEdit').classList.add('flex');
}

function closeEditModal() {
    document.getElementById('modalEdit').classList.add('hidden');
    document.getElementById('modalEdit').classList.remove('flex');
}

// Delete Lampiran
function deleteLampiran(laporanId, fileIndex) {
    if (!confirm('Hapus lampiran ini?')) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/laporan-booking/${laporanId}/delete-lampiran`;
    
    const token = document.createElement('input');
    token.type = 'hidden';
    token.name = '_token';
    token.value = document.querySelector('meta[name="csrf-token"]').content;
    
    const index = document.createElement('input');
    index.type = 'hidden';
    index.name = 'file_index';
    index.value = fileIndex;
    
    form.appendChild(token);
    form.appendChild(index);
    document.body.appendChild(form);
    form.submit();
}

// Delete Confirmation
function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/laporan-booking/${id}`;
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            
            const modeInput = document.createElement('input');
            modeInput.type = 'hidden';
            modeInput.name = 'mode';
            modeInput.value = MODE;
            
            const rentalInput = document.createElement('input');
            rentalInput.type = 'hidden';
            rentalInput.name = 'rental_id';
            rentalInput.value = RENTAL_DATA.id;
            
            form.appendChild(csrfInput);
            form.appendChild(methodInput);
            form.appendChild(modeInput);
            form.appendChild(rentalInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Close modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeCreateModal();
        closeDetailModal();
        closeEditModal();
    }
});

// Click outside to close
document.getElementById('modalDetail')?.addEventListener('click', e => {
    if (e.target.id === 'modalDetail') closeDetailModal();
});
document.getElementById('modalEdit')?.addEventListener('click', e => {
    if (e.target.id === 'modalEdit') closeEditModal();
});
</script>
@endpush
