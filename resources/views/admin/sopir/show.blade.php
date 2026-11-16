@extends('admin.layouts.app')

@section('title', 'Detail Sopir - ' . $sopir->nama)

@section('content')

<div class="space-y-6">

    {{-- HEADER & BACK BUTTON --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('sopir.index') }}"
                    class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition-colors">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $sopir->nama }}</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Detail lengkap sopir dan keluarga</p>
                </div>
            </div>
        </div>
        <button onclick="openEditModal()"
            class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors duration-150">
            <i class="fa fa-edit text-sm"></i> Edit Data Sopir
        </button>
    </div>

    {{-- DATA PRIBADI --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa fa-user text-blue-500"></i> Data Pribadi
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">NIK</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->nik ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">No. KK</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->kk ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Jenis Kelamin</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->jenis_kelamin ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Tempat, Tanggal Lahir</p>
                <p class="text-sm text-gray-700 mt-1">
                    {{ $sopir->tempat_lahir ?? '-' }}{{ $sopir->tanggal_lahir ? ', ' . $sopir->tanggal_lahir->format('d-m-Y') : '' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">No Telepon</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->no_telepon }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Email</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Tanggal Bergabung</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->tanggal_bergabung?->format('d-m-Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Tarif</p>
                <p class="text-sm text-gray-700 mt-1">
                    {{ $sopir->tarif ? 'Rp ' . number_format($sopir->tarif, 0, ',', '.') : '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Status</p>
                <div class="flex gap-2 mt-1">
                    @if($sopir->status_aktif == 'aktif')
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-green-100 text-green-700">
                            <i class="bi bi-circle-fill text-[6px]"></i> Aktif
                        </span>
                    @elseif($sopir->status_aktif == 'free')
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-500">
                            <i class="bi bi-circle text-[6px]"></i> Free
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-red-100 text-red-600">
                            <i class="bi bi-x-circle text-[8px]"></i> Nonaktif
                        </span>
                    @endif
                    
                    @php
                        $statusKerjaLabels = [
                            'on-call' => 'On-Call',
                            'freelance' => 'Freelance',
                            'probation' => 'Probation',
                            'permanent' => 'Permanent',
                            'contract' => 'Contract',
                        ];
                        $statusKerjaColors = [
                            'on-call' => 'bg-blue-100 text-blue-700',
                            'freelance' => 'bg-purple-100 text-purple-700',
                            'probation' => 'bg-yellow-100 text-yellow-700',
                            'permanent' => 'bg-green-100 text-green-700',
                            'contract' => 'bg-orange-100 text-orange-700',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold {{ $statusKerjaColors[$sopir->status_kerja] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $statusKerjaLabels[$sopir->status_kerja] ?? ucfirst($sopir->status_kerja) }}
                    </span>
                </div>
            </div>
            <div class="md:col-span-3">
                <p class="text-xs font-semibold text-gray-400 uppercase">Alamat</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->alamat }}</p>
            </div>
        </div>
    </div>

    {{-- DATA SIM --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa fa-id-card text-purple-500"></i> Data SIM
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">No. SIM</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->sim ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Jenis SIM</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->jenis_sim ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Masa Berlaku SIM</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->masa_berlaku_sim?->format('d-m-Y') ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- BANK & LAMPIRAN --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa fa-university text-orange-500"></i> Data Bank & Lampiran
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">Nama Bank</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->nama_bank }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase">No Rekening</p>
                <p class="text-sm text-gray-700 mt-1">{{ $sopir->no_rekening }}</p>
            </div>
        </div>
        
        @if(!empty($sopir->file_attachments) && count($sopir->file_attachments) > 0)
            <div class="border-t border-gray-100 pt-4">
                <p class="text-xs font-semibold text-gray-600 mb-2">File Lampiran Sopir</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                    @foreach($sopir->file_attachments as $file)
                        @php
                            $isImg = preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file);
                        @endphp
                        <a href="{{ asset('sopir/attachments/' . $file) }}" target="_blank"
                            class="block border border-gray-200 rounded-lg overflow-hidden hover:border-blue-400 transition-colors">
                            @if($isImg)
                                <img src="{{ asset('sopir/attachments/' . $file) }}" alt="{{ $file }}" class="w-full h-24 object-cover">
                            @else
                                <div class="flex items-center gap-2 p-3">
                                    <i class="fa fa-file-alt text-blue-400 text-lg"></i>
                                    <span class="text-xs text-gray-600 truncate">{{ Str::limit($file, 20) }}</span>
                                </div>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- DATA KELUARGA --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <i class="fa fa-users text-green-500"></i> Data Keluarga
            </h3>
            <p class="text-xs text-gray-500">Data keluarga dikelola melalui form Edit Sopir</p>
        </div>

        @if($sopir->keluargas->count() > 0)
            <div class="space-y-3">
                @foreach($sopir->keluargas as $keluarga)
                    <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h4 class="font-semibold text-gray-800">{{ $keluarga->nama_keluarga }}</h4>
                                    <span class="text-xs px-2 py-0.5 rounded-lg bg-blue-100 text-blue-700">{{ $keluarga->hubungan_keluarga }}</span>
                                    <span class="text-xs px-2 py-0.5 rounded-lg bg-purple-100 text-purple-700">{{ $keluarga->jk_keluarga }}</span>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 text-xs text-gray-600">
                                    @if($keluarga->nik)
                                        <div><strong>NIK:</strong> {{ $keluarga->nik }}</div>
                                    @endif
                                    @if($keluarga->no_hp)
                                        <div><strong>HP:</strong> {{ $keluarga->no_hp }}</div>
                                    @endif
                                    @if($keluarga->tempat_lahir || $keluarga->tanggal_lahir)
                                        <div><strong>TTL:</strong> {{ $keluarga->tempat_lahir ?? '' }}{{ $keluarga->tanggal_lahir ? ', ' . $keluarga->tanggal_lahir->format('d-m-Y') : '' }}</div>
                                    @endif
                                    @if($keluarga->alamat_keluarga)
                                        <div class="md:col-span-3"><strong>Alamat:</strong> {{ $keluarga->alamat_keluarga }}</div>
                                    @endif
                                </div>
                                
                                @if(!empty($keluarga->file_attachments) && count($keluarga->file_attachments) > 0)
                                    <div class="mt-3 pt-3 border-t border-gray-100">
                                        <p class="text-xs font-semibold text-gray-500 mb-2">File Lampiran:</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($keluarga->file_attachments as $file)
                                                <a href="{{ asset('sopir/keluarga_attachments/' . $file) }}" target="_blank"
                                                    class="text-xs text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1">
                                                    <i class="fa fa-file-alt text-[10px]"></i>{{ Str::limit($file, 20) }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-3">
                    <i class="fa fa-users text-2xl text-gray-300"></i>
                </div>
                <p class="text-sm font-medium text-gray-500">Belum ada data keluarga</p>
                <p class="text-xs text-gray-400 mt-1">Data keluarga dapat ditambahkan melalui form Edit Sopir</p>
            </div>
        @endif
    </div>

</div>

{{-- ALERT --}}
@if (session('success') || session('error'))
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
                    <p class="text-xs text-gray-500 mt-0.5">{{ session('success') }}</p>
                </div>
            @else
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl">
                    <i class="fa fa-exclamation-circle"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800">Terjadi Kesalahan!</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ session('error') }}</p>
                </div>
            @endif
            <button onclick="closeAlert()"
                class="text-gray-400 hover:text-gray-600 text-lg leading-none mt-0.5 flex-shrink-0">
                <i class="fa fa-times"></i>
            </button>
        </div>
    </div>
@endif

<style>
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
// ── POPUP ALERT ──────────────────────────────────────────────
(function() {
    const overlay = document.getElementById('alertOverlay');
    if (!overlay) return;
    const box = document.getElementById('alertBox');
    setTimeout(() => {
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'auto';
        box.style.transform = 'translateY(0)';
    }, 80);
    const timer = setTimeout(closeAlert, 4500);
    overlay.addEventListener('click', e => { if (e.target === overlay) closeAlert(); });
    function closeAlert() {
        clearTimeout(timer);
        overlay.style.opacity = '0';
        overlay.style.pointerEvents = 'none';
        box.style.transform = 'translateY(-16px)';
    }
    window.closeAlert = closeAlert;
})();

// Redirect ke edit sopir
function openEditModal() {
    window.location.href = '{{ route("sopir.index") }}';
}
</script>

@endsection
