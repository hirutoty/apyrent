@extends('admin.layouts.app')

@section('title', 'Serah Terima')

@section('content')

<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Serah Terima</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola data serah terima kendaraan</p>
        </div>
        <button onclick="openModalMultiple()"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors duration-150">
            <i class="fa fa-plus text-sm"></i>
            Tambah Serah Terima
        </button>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Data</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalBooking }}</h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">
                    <i class="fa fa-file-alt text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">File Masuk</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $totalFileMasuk }}</h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fa fa-file-import text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">File Keluar</p>
                    <h3 class="text-3xl font-bold text-purple-600 mt-2">{{ $totalFileKeluar }}</h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center">
                    <i class="fa fa-file-export text-2xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TAB NAVIGATION --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex border-b border-gray-200">
            <a href="{{ route('serahterima.index', ['tab' => 'booking']) }}"
               class="px-6 py-3 text-sm font-medium {{ $tab === 'booking' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }} transition-colors">
                <i class="fa fa-calendar-check mr-2"></i>Booking
            </a>
            <a href="{{ route('serahterima.index', ['tab' => 'kontrak']) }}"
               class="px-6 py-3 text-sm font-medium {{ $tab === 'kontrak' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }} transition-colors">
                <i class="fa fa-file-contract mr-2"></i>Kontrak
            </a>
        </div>

        {{-- SEARCH BAR --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-gray-800 text-base">
                    {{ $tab === 'booking' ? 'Serah Terima Booking' : 'Serah Terima Kontrak' }}
                </h2>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ $tab === 'booking' ? $dataBooking->total() : $dataKontrak->total() }} total data
                </p>
            </div>
            <form method="GET" action="{{ request()->url() }}" class="flex items-center gap-2">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="relative">
                    <i class="fa fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                    <input type="text" name="search" placeholder="Cari tanggal, nopol, penyewa..."
                        value="{{ request('search') }}"
                        class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 w-56">
                </div>
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fa fa-search text-xs"></i> Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('serahterima.index', ['tab' => $tab]) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fa fa-rotate-left text-xs"></i> Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- TABLE BOOKING --}}
        @if($tab === 'booking')
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tgl Keluar</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tgl Masuk</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Kendaraan</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Penyewa</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">File Masuk</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">File Keluar</th>
                        <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataBooking as $d)
                        <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-100 hover:bg-blue-50/50 transition-colors duration-100">
                            <td class="px-4 py-3.5 text-xs text-gray-400 font-medium">{{ $dataBooking->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3.5">
                                <span class="text-sm font-medium text-gray-700">
                                    {{ $d->tanggal_keluar ? $d->tanggal_keluar->format('d M Y') : '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($d->tanggal_masuk)
                                    <span class="text-sm font-medium text-green-700">
                                        {{ $d->tanggal_masuk->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-700">
                                        <i class="fa fa-clock text-xs"></i> Belum Kembali
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                        <i class="fa fa-car text-blue-400 text-xs"></i>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-gray-800">{{ $d->rental->kendaraan->nopol ?? '-' }}</span>
                                        <span class="text-xs text-gray-500">{{ $d->rental->kendaraan->merk ?? '' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($d->rental->pelanggan->nama_pelanggan ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-gray-700">{{ $d->rental->pelanggan->nama_pelanggan ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($d->file_masuk)
                                    <a href="{{ Storage::url($d->file_masuk) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-800 hover:underline transition-colors">
                                        <i class="fa fa-file text-xs"></i>
                                        <span class="font-medium">{{ basename($d->file_masuk) }}</span>
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($d->file_keluar)
                                    <a href="{{ Storage::url($d->file_keluar) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-800 hover:underline transition-colors">
                                        <i class="fa fa-file text-xs"></i>
                                        <span class="font-medium">{{ basename($d->file_keluar) }}</span>
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1.5">
                                     @if($d->tanggal_masuk)
                                        {{-- Badge Lengkap jika sudah ada data masuk --}}
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-semibold bg-green-500 text-white">
                                            <i class="fa fa-check-circle text-xs"></i> Lengkap
                                        </span>
                                    @else
                                        {{-- Tombol Data Masuk jika belum ada data masuk --}}
                                        <button
                                            class="btn-update-masuk-booking inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-green-100 text-green-600 hover:bg-green-200 transition-colors"
                                            data-id="{{ $d->id }}"
                                            data-id_rental="{{ $d->id_rental }}"
                                            data-nopol="{{ $d->rental->kendaraan->nopol ?? '-' }}"
                                            data-penyewa="{{ $d->rental->pelanggan->nama_pelanggan ?? '-' }}"
                                            data-jam_masuk="{{ $d->jam_masuk }}"
                                            data-kondisi_kendaraan_masuk="{{ $d->kondisi_kendaraan_masuk }}"
                                            data-kilometer_masuk="{{ $d->kilometer_masuk }}"
                                            data-indikator_bbm_masuk="{{ $d->indikator_bbm_masuk }}"
                                            data-nama_penerima_masuk="{{ $d->nama_penerima_masuk }}"
                                            data-nama_penyerah_masuk="{{ $d->nama_penyerah_masuk }}"
                                            data-tanggal_masuk="{{ $d->tanggal_masuk?->format('Y-m-d') }}"
                                            data-catatan_masuk="{{ $d->catatan_masuk }}"
                                            data-file_masuk="{{ $d->file_masuk ? 'Ada' : '' }}"
                                            title="Update data kendaraan masuk">
                                            <i class="fa fa-sign-in-alt text-xs"></i> Data Masuk
                                        </button>
                                    @endif
                                    
                                    <button
                                        class="btn-edit-booking inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition-colors"
                                        data-id="{{ $d->id }}"
                                        data-id_rental="{{ $d->id_rental }}"
                                        data-jam_keluar="{{ $d->jam_keluar }}"
                                        data-jam_masuk="{{ $d->jam_masuk }}"
                                        data-kondisi_kendaraan_keluar="{{ $d->kondisi_kendaraan_keluar }}"
                                        data-kondisi_kendaraan_masuk="{{ $d->kondisi_kendaraan_masuk }}"
                                        data-kilometer_keluar="{{ $d->kilometer_keluar }}"
                                        data-kilometer_masuk="{{ $d->kilometer_masuk }}"
                                        data-indikator_bbm_keluar="{{ $d->indikator_bbm_keluar }}"
                                        data-indikator_bbm_masuk="{{ $d->indikator_bbm_masuk }}"
                                        data-nama_penerima_keluar="{{ $d->nama_penerima_keluar }}"
                                        data-nama_penyerah_keluar="{{ $d->nama_penyerah_keluar }}"
                                        data-nama_penerima_masuk="{{ $d->nama_penerima_masuk }}"
                                        data-nama_penyerah_masuk="{{ $d->nama_penyerah_masuk }}"
                                        data-no_telp="{{ $d->no_telp }}"
                                        data-tanggal_keluar="{{ $d->tanggal_keluar?->format('Y-m-d') }}"
                                        data-tanggal_masuk="{{ $d->tanggal_masuk?->format('Y-m-d') }}"
                                        data-catatan_keluar="{{ $d->catatan_keluar }}"
                                        data-catatan_masuk="{{ $d->catatan_masuk }}"
                                        data-file_masuk="{{ $d->file_masuk ? 'Ada' : '' }}"
                                        data-file_keluar="{{ $d->file_keluar ? 'Ada' : '' }}">
                                        <i class="fa fa-edit text-xs"></i> Edit
                                    </button>
                                    
                                    <button
                                        class="btn-detail-booking inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors"
                                        data-id="{{ $d->id }}"
                                        data-no_rental="{{ $d->rental->no_rental ?? '-' }}"
                                        data-nopol="{{ $d->rental->kendaraan->nopol ?? '-' }}"
                                        data-merk="{{ $d->rental->kendaraan->merk ?? '-' }}"
                                        data-penyewa="{{ $d->rental->pelanggan->nama_pelanggan ?? '-' }}"
                                        data-tanggal_keluar="{{ $d->tanggal_keluar?->format('d/m/Y') }}"
                                        data-jam_keluar="{{ $d->jam_keluar }}"
                                        data-tanggal_masuk="{{ $d->tanggal_masuk?->format('d/m/Y') }}"
                                        data-jam_masuk="{{ $d->jam_masuk }}"
                                        data-nama_penerima_keluar="{{ $d->nama_penerima_keluar }}"
                                        data-nama_penyerah_keluar="{{ $d->nama_penyerah_keluar }}"
                                        data-nama_penerima_masuk="{{ $d->nama_penerima_masuk }}"
                                        data-nama_penyerah_masuk="{{ $d->nama_penyerah_masuk }}"
                                        data-kondisi_kendaraan_keluar="{{ $d->kondisi_kendaraan_keluar }}"
                                        data-kondisi_kendaraan_masuk="{{ $d->kondisi_kendaraan_masuk }}"
                                        data-kilometer_keluar="{{ $d->kilometer_keluar }}"
                                        data-kilometer_masuk="{{ $d->kilometer_masuk }}"
                                        data-indikator_bbm_keluar="{{ $d->indikator_bbm_keluar }}"
                                        data-indikator_bbm_masuk="{{ $d->indikator_bbm_masuk }}"
                                        data-catatan_keluar="{{ $d->catatan_keluar }}"
                                        data-catatan_masuk="{{ $d->catatan_masuk }}"
                                        data-no_telp="{{ $d->no_telp }}"
                                        data-file_masuk="{{ $d->file_masuk }}"
                                        data-file_keluar="{{ $d->file_keluar }}">
                                        <i class="fa fa-eye text-xs"></i> Detail
                                    </button>
                                    
                                    <form action="{{ route('serahterima.booking.destroy', $d->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors">
                                            <i class="fa fa-trash text-xs"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center">
                                        <i class="fa fa-file-alt text-2xl text-gray-300"></i>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada data serah terima booking</p>
                                    <p class="text-xs text-gray-400">Klik "Tambah Serah Terima" untuk menambahkan data baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($dataBooking->isNotEmpty())
            <div class="py-3 border-t border-gray-100">
                <x-pagination :paginator="$dataBooking" />
            </div>
            @endif
        </div>
        @endif

        {{-- TABLE KONTRAK --}}
        @if($tab === 'kontrak')
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tgl Keluar</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tgl Masuk</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No Kontrak</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3 hidden">Kendaraan</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Penyewa</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">File Masuk</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">File Keluar</th>
                        <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataKontrak as $d)
                        <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-100 hover:bg-blue-50/50 transition-colors duration-100">
                            <td class="px-4 py-3.5 text-xs text-gray-400 font-medium">{{ $dataKontrak->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3.5">
                                <span class="text-sm font-medium text-gray-700">
                                    {{ $d->tanggal_keluar ? $d->tanggal_keluar->format('d M Y') : '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($d->tanggal_masuk)
                                    <span class="text-sm font-medium text-green-700">
                                        {{ $d->tanggal_masuk->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-700">
                                        <i class="fa fa-clock text-xs"></i> Belum Kembali
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="text-sm text-gray-700">{{ $d->kontrak->no_kontrak ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 hidden">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                        <i class="fa fa-car text-blue-400 text-xs"></i>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-gray-800">{{ $d->rental->kendaraan->nopol ?? '-' }}</span>
                                        <span class="text-xs text-gray-500">{{ $d->rental->kendaraan->merk ?? '' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($d->rental->pelanggan->nama_pelanggan ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-gray-700">{{ $d->rental->pelanggan->nama_pelanggan ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($d->file_masuk)
                                    <a href="{{ Storage::url($d->file_masuk) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-800 hover:underline transition-colors">
                                        <i class="fa fa-file text-xs"></i>
                                        <span class="font-medium">{{ basename($d->file_masuk) }}</span>
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($d->file_keluar)
                                    <a href="{{ Storage::url($d->file_keluar) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-800 hover:underline transition-colors">
                                        <i class="fa fa-file text-xs"></i>
                                        <span class="font-medium">{{ basename($d->file_keluar) }}</span>
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button
                                        class="btn-edit-kontrak inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition-colors"
                                        data-id="{{ $d->id }}"
                                        data-idkontrak="{{ $d->idkontrak }}"
                                        data-id_rental="{{ $d->id_rental }}"
                                        data-jam_keluar="{{ $d->jam_keluar }}"
                                        data-jam_masuk="{{ $d->jam_masuk }}"
                                        data-kondisi_kendaraan_keluar="{{ $d->kondisi_kendaraan_keluar }}"
                                        data-kondisi_kendaraan_masuk="{{ $d->kondisi_kendaraan_masuk }}"
                                        data-kilometer_keluar="{{ $d->kilometer_keluar }}"
                                        data-kilometer_masuk="{{ $d->kilometer_masuk }}"
                                        data-indikator_bbm_keluar="{{ $d->indikator_bbm_keluar }}"
                                        data-indikator_bbm_masuk="{{ $d->indikator_bbm_masuk }}"
                                        data-nama_penerima_keluar="{{ $d->nama_penerima_keluar }}"
                                        data-nama_penyerah_keluar="{{ $d->nama_penyerah_keluar }}"
                                        data-nama_penerima_masuk="{{ $d->nama_penerima_masuk }}"
                                        data-nama_penyerah_masuk="{{ $d->nama_penyerah_masuk }}"
                                        data-no_telp="{{ $d->no_telp }}"
                                        data-tanggal_keluar="{{ $d->tanggal_keluar?->format('Y-m-d') }}"
                                        data-tanggal_masuk="{{ $d->tanggal_masuk?->format('Y-m-d') }}"
                                        data-catatan_keluar="{{ $d->catatan_keluar }}"
                                        data-catatan_masuk="{{ $d->catatan_masuk }}"
                                        data-file_masuk="{{ $d->file_masuk ? 'Ada' : '' }}"
                                        data-file_keluar="{{ $d->file_keluar ? 'Ada' : '' }}">
                                        <i class="fa fa-edit text-xs"></i> Edit
                                    </button>
                                    
                                    @if($d->tanggal_masuk)
                                        {{-- Badge Lengkap jika sudah ada data masuk --}}
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-semibold bg-green-500 text-white">
                                            <i class="fa fa-check-circle text-xs"></i> Lengkap
                                        </span>
                                    @else
                                        {{-- Tombol Data Masuk jika belum ada data masuk --}}
                                        <button
                                            class="btn-update-masuk-kontrak inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-green-100 text-green-600 hover:bg-green-200 transition-colors"
                                            data-id="{{ $d->id }}"
                                            data-id_rental="{{ $d->id_rental }}"
                                            data-no_kontrak="{{ $d->kontrak->no_kontrak ?? '-' }}"
                                            data-nopol="{{ $d->rental->kendaraan->nopol ?? '-' }}"
                                            data-penyewa="{{ $d->rental->pelanggan->nama_pelanggan ?? '-' }}"
                                            data-jam_masuk="{{ $d->jam_masuk }}"
                                            data-kondisi_kendaraan_masuk="{{ $d->kondisi_kendaraan_masuk }}"
                                            data-kilometer_masuk="{{ $d->kilometer_masuk }}"
                                            data-indikator_bbm_masuk="{{ $d->indikator_bbm_masuk }}"
                                            data-nama_penerima_masuk="{{ $d->nama_penerima_masuk }}"
                                            data-nama_penyerah_masuk="{{ $d->nama_penyerah_masuk }}"
                                            data-tanggal_masuk="{{ $d->tanggal_masuk?->format('Y-m-d') }}"
                                            data-catatan_masuk="{{ $d->catatan_masuk }}"
                                            data-file_masuk="{{ $d->file_masuk ? 'Ada' : '' }}"
                                            title="Update data kendaraan masuk">
                                            <i class="fa fa-sign-in-alt text-xs"></i> Data Masuk
                                        </button>
                                    @endif
                                    
                                    <button
                                        class="btn-detail-kontrak inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors"
                                        data-id="{{ $d->id }}"
                                        data-no_kontrak="{{ $d->kontrak->no_kontrak ?? '-' }}"
                                        data-no_rental="{{ $d->rental->no_rental ?? '-' }}"
                                        data-nopol="{{ $d->rental->kendaraan->nopol ?? '-' }}"
                                        data-merk="{{ $d->rental->kendaraan->merk ?? '-' }}"
                                        data-penyewa="{{ $d->rental->pelanggan->nama_pelanggan ?? '-' }}"
                                        data-tanggal_keluar="{{ $d->tanggal_keluar?->format('d/m/Y') }}"
                                        data-jam_keluar="{{ $d->jam_keluar }}"
                                        data-tanggal_masuk="{{ $d->tanggal_masuk?->format('d/m/Y') }}"
                                        data-jam_masuk="{{ $d->jam_masuk }}"
                                        data-nama_penerima_keluar="{{ $d->nama_penerima_keluar }}"
                                        data-nama_penyerah_keluar="{{ $d->nama_penyerah_keluar }}"
                                        data-nama_penerima_masuk="{{ $d->nama_penerima_masuk }}"
                                        data-nama_penyerah_masuk="{{ $d->nama_penyerah_masuk }}"
                                        data-kondisi_kendaraan_keluar="{{ $d->kondisi_kendaraan_keluar }}"
                                        data-kondisi_kendaraan_masuk="{{ $d->kondisi_kendaraan_masuk }}"
                                        data-kilometer_keluar="{{ $d->kilometer_keluar }}"
                                        data-kilometer_masuk="{{ $d->kilometer_masuk }}"
                                        data-indikator_bbm_keluar="{{ $d->indikator_bbm_keluar }}"
                                        data-indikator_bbm_masuk="{{ $d->indikator_bbm_masuk }}"
                                        data-catatan_keluar="{{ $d->catatan_keluar }}"
                                        data-catatan_masuk="{{ $d->catatan_masuk }}"
                                        data-no_telp="{{ $d->no_telp }}"
                                        data-file_masuk="{{ $d->file_masuk }}"
                                        data-file_keluar="{{ $d->file_keluar }}">
                                        <i class="fa fa-eye text-xs"></i> Detail
                                    </button>
                                    
                                    <form action="{{ route('serahterima.kontrak.destroy', $d->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors">
                                            <i class="fa fa-trash text-xs"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center">
                                        <i class="fa fa-file-contract text-2xl text-gray-300"></i>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada data serah terima kontrak</p>
                                    <p class="text-xs text-gray-400">Klik "Tambah Serah Terima" untuk menambahkan data baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($dataKontrak->isNotEmpty())
            <div class="py-3 border-t border-gray-100">
                <x-pagination :paginator="$dataKontrak" />
            </div>
            @endif
        </div>
        @endif

    </div>

</div>

{{-- MODAL TAMBAH/EDIT BOOKING --}}
<div id="modalBooking"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <div>
                <h2 id="modalBookingTitle" class="text-base font-bold text-gray-800">Tambah Serah Terima Booking</h2>
                <p class="text-xs text-gray-500 mt-0.5">Isi data serah terima booking</p>
            </div>
            <button onclick="closeModalBooking()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form id="formBooking" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            @csrf
            <div id="method-container-booking"></div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Rental <span class="text-red-500">*</span></label>
                <select name="id_rental" id="id_rental" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">-- Pilih Rental --</option>
                    @foreach($rentalsForBooking as $r)
                        <option value="{{ $r->id }}">{{ $r->no_rental }} - {{ $r->kendaraan->merk ?? '-' }} {{ $r->kendaraan->nopol ?? '-' }}</option>
                    @endforeach
                </select>
            </div>

            {{-- SECTION: DATA KELUAR --}}
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-4 space-y-3">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <i class="fa fa-sign-out-alt text-blue-600"></i> Data Kendaraan Keluar
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" id="tanggal_keluar_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Keluar</label>
                        <input type="time" name="jam_keluar" id="jam_keluar_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penerima Keluar</label>
                        <input type="text" name="nama_penerima_keluar" id="nama_penerima_keluar_booking"
                            placeholder="Nama penerima kendaraan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penyerah Keluar</label>
                        <input type="text" name="nama_penyerah_keluar" id="nama_penyerah_keluar_booking"
                            placeholder="Nama yang menyerahkan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Indikator BBM Keluar</label>
                        <select name="indikator_bbm_keluar" id="indikator_bbm_keluar_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                            <option value="">-- Pilih Level BBM --</option>
                            <option value="full">Full</option>
                            <option value="3/4">3/4</option>
                            <option value="1/2">1/2</option>
                            <option value="1/4">1/4</option>
                            <option value="kosong">Kosong</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Keluar</label>
                        <textarea name="catatan_keluar" id="catatan_keluar_booking" rows="2"
                            placeholder="Catatan saat kendaraan keluar..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer Keluar</label>
                        <input type="number" name="kilometer_keluar" id="kilometer_keluar_booking" min="0"
                            placeholder="Contoh: 50000"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                        <input type="text" name="no_telp" id="no_telp_booking"
                            placeholder="Contoh: 081234567890"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan Keluar</label>
                        <textarea name="kondisi_kendaraan_keluar" id="kondisi_kendaraan_keluar_booking" rows="2"
                            placeholder="Deskripsi kondisi kendaraan saat keluar..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                </div>
            </div>

            {{-- SECTION: DATA MASUK --}}
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-4 space-y-3">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <i class="fa fa-sign-in-alt text-green-600"></i> Data Kendaraan Masuk
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penerima Masuk</label>
                        <input type="text" name="nama_penerima_masuk" id="nama_penerima_masuk_booking"
                            placeholder="Nama yang menerima kendaraan kembali"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penyerah Masuk</label>
                        <input type="text" name="nama_penyerah_masuk" id="nama_penyerah_masuk_booking"
                            placeholder="Nama yang mengembalikan kendaraan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer Masuk</label>
                        <input type="number" name="kilometer_masuk" id="kilometer_masuk_booking" min="0"
                            placeholder="Contoh: 50500"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Indikator BBM Masuk</label>
                        <select name="indikator_bbm_masuk" id="indikator_bbm_masuk_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                            <option value="">-- Pilih Level BBM --</option>
                            <option value="full">Full</option>
                            <option value="3/4">3/4</option>
                            <option value="1/2">1/2</option>
                            <option value="1/4">1/4</option>
                            <option value="kosong">Kosong</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan Masuk</label>
                        <textarea name="kondisi_kendaraan_masuk" id="kondisi_kendaraan_masuk_booking" rows="2"
                            placeholder="Deskripsi kondisi kendaraan saat masuk..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Masuk</label>
                        <textarea name="catatan_masuk" id="catatan_masuk_booking" rows="2"
                            placeholder="Catatan saat kendaraan masuk..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                </div>
            </div>

            <div class="hidden">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">File Masuk</label>
                <input type="file" name="file_masuk" id="file_masuk_booking" accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                <p class="text-xs text-gray-400 mt-1">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
                <p id="file_masuk_info" class="text-xs text-green-600 mt-1 hidden"></p>
            </div>

            <div class="hidden">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">File Keluar</label>
                <input type="file" name="file_keluar" id="file_keluar_booking" accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                <p class="text-xs text-gray-400 mt-1">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
                <p id="file_keluar_info" class="text-xs text-green-600 mt-1 hidden"></p>
            </div>

            <div class="flex gap-3 pt-1">
                <button type="button" onclick="closeModalBooking()"
                    class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors flex items-center justify-center gap-2">
                    <i class="fa fa-save text-sm"></i> Simpan
                </button>
            </div>
        </form>

    </div>
</div>

{{-- MODAL TAMBAH/EDIT KONTRAK --}}
<div id="modalKontrak"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <div>
                <h2 id="modalKontrakTitle" class="text-base font-bold text-gray-800">Tambah Serah Terima Kontrak</h2>
                <p class="text-xs text-gray-500 mt-0.5">Isi data serah terima kontrak</p>
            </div>
            <button onclick="closeModalKontrak()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form id="formKontrak" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            @csrf
            <div id="method-container-kontrak"></div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kontrak (Optional)</label>
                <select name="idkontrak" id="idkontrak"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">-- Pilih Kontrak (Opsional) --</option>
                    @foreach($kontraks as $k)
                        <option value="{{ $k->id }}">{{ $k->no_kontrak }} - {{ $k->kendaraan->nopol ?? '-' }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Rental <span class="text-red-500">*</span></label>
                <select name="id_rental" id="id_rental_kontrak" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">-- Pilih No Rental --</option>
                    @foreach($rentalsForKontrak as $r)
                        <option value="{{ $r->id }}">{{ $r->no_rental }}</option>
                    @endforeach
                </select>
            </div>

            {{-- SECTION: DATA KELUAR --}}
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-4 space-y-3">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <i class="fa fa-sign-out-alt text-blue-600"></i> Data Kendaraan Keluar
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" id="tanggal_keluar_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Keluar</label>
                        <input type="time" name="jam_keluar" id="jam_keluar_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penerima Keluar</label>
                        <input type="text" name="nama_penerima_keluar" id="nama_penerima_keluar_kontrak"
                            placeholder="Nama penerima kendaraan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penyerah Keluar</label>
                        <input type="text" name="nama_penyerah_keluar" id="nama_penyerah_keluar_kontrak"
                            placeholder="Nama yang menyerahkan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Indikator BBM Keluar</label>
                        <select name="indikator_bbm_keluar" id="indikator_bbm_keluar_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                            <option value="">-- Pilih Level BBM --</option>
                            <option value="full">Full</option>
                            <option value="3/4">3/4</option>
                            <option value="1/2">1/2</option>
                            <option value="1/4">1/4</option>
                            <option value="kosong">Kosong</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Keluar</label>
                        <textarea name="catatan_keluar" id="catatan_keluar_kontrak" rows="2"
                            placeholder="Catatan saat kendaraan keluar..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer Keluar</label>
                        <input type="number" name="kilometer_keluar" id="kilometer_keluar_kontrak" min="0"
                            placeholder="Contoh: 50000"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                        <input type="text" name="no_telp" id="no_telp_kontrak"
                            placeholder="Contoh: 081234567890"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan Keluar</label>
                        <textarea name="kondisi_kendaraan_keluar" id="kondisi_kendaraan_keluar_kontrak" rows="2"
                            placeholder="Deskripsi kondisi kendaraan saat keluar..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                </div>
            </div>

            {{-- SECTION: DATA MASUK --}}
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-4 space-y-3">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <i class="fa fa-sign-in-alt text-green-600"></i> Data Kendaraan Masuk
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penerima Masuk</label>
                        <input type="text" name="nama_penerima_masuk" id="nama_penerima_masuk_kontrak"
                            placeholder="Nama yang menerima kendaraan kembali"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penyerah Masuk</label>
                        <input type="text" name="nama_penyerah_masuk" id="nama_penyerah_masuk_kontrak"
                            placeholder="Nama yang mengembalikan kendaraan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer Masuk</label>
                        <input type="number" name="kilometer_masuk" id="kilometer_masuk_kontrak" min="0"
                            placeholder="Contoh: 50500"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Indikator BBM Masuk</label>
                        <select name="indikator_bbm_masuk" id="indikator_bbm_masuk_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                            <option value="">-- Pilih Level BBM --</option>
                            <option value="full">Full</option>
                            <option value="3/4">3/4</option>
                            <option value="1/2">1/2</option>
                            <option value="1/4">1/4</option>
                            <option value="kosong">Kosong</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan Masuk</label>
                        <textarea name="kondisi_kendaraan_masuk" id="kondisi_kendaraan_masuk_kontrak" rows="2"
                            placeholder="Deskripsi kondisi kendaraan saat masuk..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Masuk</label>
                        <textarea name="catatan_masuk" id="catatan_masuk_kontrak" rows="2"
                            placeholder="Catatan saat kendaraan masuk..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                </div>
            </div>

            <div class="hidden">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">File Masuk</label>
                <input type="file" name="file_masuk" id="file_masuk_kontrak" accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                <p class="text-xs text-gray-400 mt-1">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
                <p id="file_masuk_info_kontrak" class="text-xs text-green-600 mt-1 hidden"></p>
            </div>

            {{-- SECTION: DATA KENDARAAN --}}
            <div class="bg-gradient-to-r from-amber-50 to-amber-100 border border-amber-200 rounded-xl p-4 space-y-3">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <i class="fa fa-car text-amber-600"></i> Kondisi & Detail Kendaraan
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer</label>
                        <input type="number" name="kilometer" id="kilometer_kontrak" min="0"
                            placeholder="Contoh: 50000"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                        <input type="text" name="no_telp" id="no_telp_kontrak"
                            placeholder="Contoh: 081234567890"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan</label>
                        <textarea name="kondisi_kendaraan" id="kondisi_kendaraan_kontrak" rows="2"
                            placeholder="Deskripsi kondisi kendaraan..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
                    </div>
                </div>
            </div>

            <div class="hidden">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">File Keluar</label>
                <input type="file" name="file_keluar" id="file_keluar_kontrak" accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                <p class="text-xs text-gray-400 mt-1">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
                <p id="file_keluar_info_kontrak" class="text-xs text-green-600 mt-1 hidden"></p>
            </div>

            <div class="flex gap-3 pt-1">
                <button type="button" onclick="closeModalKontrak()"
                    class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors flex items-center justify-center gap-2">
                    <i class="fa fa-save text-sm"></i> Simpan
                </button>
            </div>
        </form>

    </div>
</div>

{{-- MODAL TAMBAH MULTIPLE BOOKING --}}
<div id="modalMultipleBooking"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <div>
                <h2 class="text-base font-bold text-gray-800">Tambah Multiple Serah Terima Booking</h2>
                <p class="text-xs text-gray-500 mt-0.5">Tambahkan beberapa rental sekaligus (hanya data keluar)</p>
            </div>
            <button onclick="closeModalMultipleBooking()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form id="formMultipleBooking" method="POST" action="{{ route('serahterima.booking.store.multiple') }}" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            @csrf
            
            <div id="multipleRentalsContainer" class="space-y-4">
                {{-- Dynamic rental rows akan ditambahkan via JavaScript --}}
            </div>

            <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                <button type="button" onclick="addRentalRow()" 
                    class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-medium">
                    <i class="fa fa-plus-circle"></i>
                    Tambah Rental Lain
                </button>
                <span class="text-xs text-gray-500">Total: <span id="totalRentalsCount">0</span> rental</span>
            </div>

            <div class="flex gap-3 pt-1 border-t border-gray-200">
                <button type="button" onclick="closeModalMultipleBooking()"
                    class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors flex items-center justify-center gap-2">
                    <i class="fa fa-save text-sm"></i> Simpan Semua
                </button>
            </div>
        </form>

    </div>
</div>

{{-- MODAL TAMBAH MULTIPLE KONTRAK --}}
<div id="modalMultipleKontrak"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <div>
                <h2 class="text-base font-bold text-gray-800">Tambah Multiple Serah Terima Kontrak</h2>
                <p class="text-xs text-gray-500 mt-0.5">Tambahkan beberapa rental sekaligus (hanya data keluar)</p>
            </div>
            <button onclick="closeModalMultipleKontrak()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form id="formMultipleKontrak" method="POST" action="{{ route('serahterima.kontrak.store.multiple') }}" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            @csrf
            
            <div id="multipleRentalsContainerKontrak" class="space-y-4">
                {{-- Dynamic rental rows akan ditambahkan via JavaScript --}}
            </div>

            <div class="hidden flex justify-between items-center pt-2 border-t border-gray-200">
                <button type="button" onclick="addRentalRowKontrak()"
                    class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-medium">
                    <i class="fa fa-plus-circle"></i>
                    Tambah Rental Lain
                </button>
                <span class="text-xs text-gray-500">Total: <span id="totalRentalsCountKontrak">0</span> rental</span>
            </div>


            <div class="flex gap-3 pt-1 border-t border-gray-200">
                <button type="button" onclick="closeModalMultipleKontrak()"
                    class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors flex items-center justify-center gap-2">
                    <i class="fa fa-save text-sm"></i> Simpan Semua
                </button>
            </div>
        </form>

    </div>
</div>

{{-- MODAL UPDATE DATA MASUK BOOKING --}}
<div id="modalUpdateMasukBooking"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <div>
                <h2 class="text-base font-bold text-gray-800">Update Data Masuk (Booking)</h2>
                <p class="text-xs text-gray-500 mt-0.5">Update data kendaraan yang dikembalikan</p>
            </div>
            <button onclick="closeModalUpdateMasukBooking()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form id="formUpdateMasukBooking" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            @csrf
            @method('PUT')

            {{-- Info Rental --}}
            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-gray-500">Nopol:</span>
                        <span id="info_nopol_booking" class="font-semibold text-gray-800 ml-1">-</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Penyewa:</span>
                        <span id="info_penyewa_booking" class="font-semibold text-gray-800 ml-1">-</span>
                    </div>
                </div>
            </div>

            {{-- SECTION: DATA MASUK --}}
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-4 space-y-3">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <i class="fa fa-sign-in-alt text-green-600"></i> Data Kendaraan Masuk
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk_upd_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk_upd_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penerima Masuk</label>
                        <input type="text" name="nama_penerima_masuk" id="nama_penerima_masuk_upd_booking"
                            placeholder="Nama penerima kendaraan kembali"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penyerah Masuk</label>
                        <input type="text" name="nama_penyerah_masuk" id="nama_penyerah_masuk_upd_booking"
                            placeholder="Nama yang mengembalikan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer Masuk</label>
                        <input type="number" name="kilometer_masuk" id="kilometer_masuk_upd_booking" min="0"
                            placeholder="Contoh: 50500"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Indikator BBM Masuk</label>
                        <select name="indikator_bbm_masuk" id="indikator_bbm_masuk_upd_booking"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                            <option value="">-- Pilih Level BBM --</option>
                            <option value="full">Full</option>
                            <option value="3/4">3/4</option>
                            <option value="1/2">1/2</option>
                            <option value="1/4">1/4</option>
                            <option value="kosong">Kosong</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan Masuk</label>
                        <textarea name="kondisi_kendaraan_masuk" id="kondisi_kendaraan_masuk_upd_booking" rows="2"
                            placeholder="Deskripsi kondisi kendaraan saat masuk..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Masuk</label>
                        <textarea name="catatan_masuk" id="catatan_masuk_upd_booking" rows="2"
                            placeholder="Catatan tambahan saat kendaraan dikembalikan..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">File Masuk</label>
                        <input type="file" name="file_masuk" accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                        <p class="text-xs text-gray-400 mt-1">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
                        <p id="file_masuk_info_upd_booking" class="hidden text-xs text-green-600 mt-1"></p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="button" onclick="closeModalUpdateMasukBooking()"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 shadow-sm transition-colors">
                    <i class="fa fa-save mr-1.5"></i> Simpan
                </button>
            </div>
        </form>

    </div>
</div>

{{-- MODAL UPDATE DATA MASUK KONTRAK --}}
<div id="modalUpdateMasukKontrak"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <div>
                <h2 class="text-base font-bold text-gray-800">Update Data Masuk (Kontrak)</h2>
                <p class="text-xs text-gray-500 mt-0.5">Update data kendaraan yang dikembalikan</p>
            </div>
            <button onclick="closeModalUpdateMasukKontrak()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form id="formUpdateMasukKontrak" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            @csrf
            @method('PUT')

            {{-- Info Rental --}}
            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-gray-500">No Kontrak:</span>
                        <span id="info_no_kontrak" class="font-semibold text-gray-800 ml-1">-</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Nopol:</span>
                        <span id="info_nopol_kontrak" class="font-semibold text-gray-800 ml-1">-</span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-gray-500">Penyewa:</span>
                        <span id="info_penyewa_kontrak" class="font-semibold text-gray-800 ml-1">-</span>
                    </div>
                </div>
            </div>

            {{-- SECTION: DATA MASUK --}}
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-4 space-y-3">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                    <i class="fa fa-sign-in-alt text-green-600"></i> Data Kendaraan Masuk
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk_upd_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="jam_masuk_upd_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penerima Masuk</label>
                        <input type="text" name="nama_penerima_masuk" id="nama_penerima_masuk_upd_kontrak"
                            placeholder="Nama penerima kendaraan kembali"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penyerah Masuk</label>
                        <input type="text" name="nama_penyerah_masuk" id="nama_penyerah_masuk_upd_kontrak"
                            placeholder="Nama yang mengembalikan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer Masuk</label>
                        <input type="number" name="kilometer_masuk" id="kilometer_masuk_upd_kontrak" min="0"
                            placeholder="Contoh: 50500"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Indikator BBM Masuk</label>
                        <select name="indikator_bbm_masuk" id="indikator_bbm_masuk_upd_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                            <option value="">-- Pilih Level BBM --</option>
                            <option value="full">Full</option>
                            <option value="3/4">3/4</option>
                            <option value="1/2">1/2</option>
                            <option value="1/4">1/4</option>
                            <option value="kosong">Kosong</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan Masuk</label>
                        <textarea name="kondisi_kendaraan_masuk" id="kondisi_kendaraan_masuk_upd_kontrak" rows="2"
                            placeholder="Deskripsi kondisi kendaraan saat masuk..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Masuk</label>
                        <textarea name="catatan_masuk" id="catatan_masuk_upd_kontrak" rows="2"
                            placeholder="Catatan tambahan saat kendaraan dikembalikan..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"></textarea>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">File Masuk</label>
                        <input type="file" name="file_masuk" accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                        <p class="text-xs text-gray-400 mt-1">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
                        <p id="file_masuk_info_upd_kontrak" class="hidden text-xs text-green-600 mt-1"></p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="button" onclick="closeModalUpdateMasukKontrak()"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 shadow-sm transition-colors">
                    <i class="fa fa-save mr-1.5"></i> Simpan
                </button>
            </div>
        </form>

    </div>
</div>

{{-- POPUP ALERT --}}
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
                    @if(session('error'))
                        <li>{{ session('error') }}</li>
                    @endif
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

<style>
@keyframes slideUp {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
}
</style>

<script>
const currentTab = '{{ $tab }}';
const modalBooking = document.getElementById('modalBooking');
const modalKontrak = document.getElementById('modalKontrak');

// ── MODAL BOOKING ──────────────────────────────────
function openModalTambah() {
    if (currentTab === 'booking') {
        openModalBooking();
    } else {
        openModalKontrak();
    }
}

function openModalBooking() {
    document.getElementById('modalBookingTitle').innerText = 'Tambah Serah Terima Booking';
    document.getElementById('formBooking').action = '{{ route("serahterima.booking.store") }}';
    document.getElementById('formBooking').reset();
    document.getElementById('method-container-booking').innerHTML = '';
    document.getElementById('file_keluar_info').classList.add('hidden');
    modalBooking.classList.remove('hidden');
    modalBooking.classList.add('flex');
}

function closeModalBooking() {
    modalBooking.classList.add('hidden');
    modalBooking.classList.remove('flex');
}

modalBooking.addEventListener('click', function (e) {
    if (e.target === modalBooking) closeModalBooking();
});

document.querySelectorAll('.btn-edit-booking').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('modalBookingTitle').innerText = 'Edit Serah Terima Booking';
        document.getElementById('formBooking').action = '/admin/serahterima/booking/' + this.dataset.id;
        document.getElementById('method-container-booking').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('id_rental').value = this.dataset.id_rental;
        
        // Fill 12 new fields
        document.getElementById('jam_keluar_booking').value = this.dataset.jam_keluar || '';
        document.getElementById('jam_masuk_booking').value = this.dataset.jam_masuk || '';
        document.getElementById('kondisi_kendaraan_keluar_booking').value = this.dataset.kondisi_kendaraan_keluar || '';
        document.getElementById('kondisi_kendaraan_masuk_booking').value = this.dataset.kondisi_kendaraan_masuk || '';
        document.getElementById('kilometer_keluar_booking').value = this.dataset.kilometer_keluar || '';
        document.getElementById('kilometer_masuk_booking').value = this.dataset.kilometer_masuk || '';
        document.getElementById('indikator_bbm_keluar_booking').value = this.dataset.indikator_bbm_keluar || '';
        document.getElementById('indikator_bbm_masuk_booking').value = this.dataset.indikator_bbm_masuk || '';
        document.getElementById('nama_penerima_keluar_booking').value = this.dataset.nama_penerima_keluar || '';
        document.getElementById('nama_penyerah_keluar_booking').value = this.dataset.nama_penyerah_keluar || '';
        document.getElementById('nama_penerima_masuk_booking').value = this.dataset.nama_penerima_masuk || '';
        document.getElementById('nama_penyerah_masuk_booking').value = this.dataset.nama_penyerah_masuk || '';
        document.getElementById('no_telp_booking').value = this.dataset.no_telp || '';
        document.getElementById('tanggal_keluar_booking').value = this.dataset.tanggal_keluar || '';
        document.getElementById('tanggal_masuk_booking').value = this.dataset.tanggal_masuk || '';
        document.getElementById('catatan_keluar_booking').value = this.dataset.catatan_keluar || '';
        document.getElementById('catatan_masuk_booking').value = this.dataset.catatan_masuk || '';
        
        // Info file existing (only file_keluar)
        if (this.dataset.file_keluar) {
            document.getElementById('file_keluar_info').innerText = '✓ File keluar sudah ada';
            document.getElementById('file_keluar_info').classList.remove('hidden');
        }
        
        modalBooking.classList.remove('hidden');
        modalBooking.classList.add('flex');
    });
});

// ── MODAL KONTRAK ──────────────────────────────────
function openModalKontrak() {
    document.getElementById('modalKontrakTitle').innerText = 'Tambah Serah Terima Kontrak';
    document.getElementById('formKontrak').action = '{{ route("serahterima.kontrak.store") }}';
    document.getElementById('formKontrak').reset();
    document.getElementById('method-container-kontrak').innerHTML = '';
    document.getElementById('file_keluar_info_kontrak').classList.add('hidden');
    modalKontrak.classList.remove('hidden');
    modalKontrak.classList.add('flex');
}

function closeModalKontrak() {
    modalKontrak.classList.add('hidden');
    modalKontrak.classList.remove('flex');
}

modalKontrak.addEventListener('click', function (e) {
    if (e.target === modalKontrak) closeModalKontrak();
});

document.querySelectorAll('.btn-edit-kontrak').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('modalKontrakTitle').innerText = 'Edit Serah Terima Kontrak';
        document.getElementById('formKontrak').action = '/admin/serahterima/kontrak/' + this.dataset.id;
        document.getElementById('method-container-kontrak').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('idkontrak').value = this.dataset.idkontrak || '';
        document.getElementById('id_rental_kontrak').value = this.dataset.id_rental;
        
        // Fill 12 new fields
        document.getElementById('jam_keluar_kontrak').value = this.dataset.jam_keluar || '';
        document.getElementById('jam_masuk_kontrak').value = this.dataset.jam_masuk || '';
        document.getElementById('kondisi_kendaraan_keluar_kontrak').value = this.dataset.kondisi_kendaraan_keluar || '';
        document.getElementById('kondisi_kendaraan_masuk_kontrak').value = this.dataset.kondisi_kendaraan_masuk || '';
        document.getElementById('kilometer_keluar_kontrak').value = this.dataset.kilometer_keluar || '';
        document.getElementById('kilometer_masuk_kontrak').value = this.dataset.kilometer_masuk || '';
        document.getElementById('indikator_bbm_keluar_kontrak').value = this.dataset.indikator_bbm_keluar || '';
        document.getElementById('indikator_bbm_masuk_kontrak').value = this.dataset.indikator_bbm_masuk || '';
        document.getElementById('nama_penerima_keluar_kontrak').value = this.dataset.nama_penerima_keluar || '';
        document.getElementById('nama_penyerah_keluar_kontrak').value = this.dataset.nama_penyerah_keluar || '';
        document.getElementById('nama_penerima_masuk_kontrak').value = this.dataset.nama_penerima_masuk || '';
        document.getElementById('nama_penyerah_masuk_kontrak').value = this.dataset.nama_penyerah_masuk || '';
        document.getElementById('no_telp_kontrak').value = this.dataset.no_telp || '';
        document.getElementById('tanggal_keluar_kontrak').value = this.dataset.tanggal_keluar || '';
        document.getElementById('tanggal_masuk_kontrak').value = this.dataset.tanggal_masuk || '';
        document.getElementById('catatan_keluar_kontrak').value = this.dataset.catatan_keluar || '';
        document.getElementById('catatan_masuk_kontrak').value = this.dataset.catatan_masuk || '';
        
        // Info file existing (only file_keluar)
        if (this.dataset.file_keluar) {
            document.getElementById('file_keluar_info_kontrak').innerText = '✓ File keluar sudah ada';
            document.getElementById('file_keluar_info_kontrak').classList.remove('hidden');
        }
        
        modalKontrak.classList.remove('hidden');
        modalKontrak.classList.add('flex');
    });
});

// ── MODAL MULTIPLE BOOKING ──────────────────────────────────
const modalMultipleBooking = document.getElementById('modalMultipleBooking');
let rentalRowIndex = 0;
const selectedRentals = new Set();

const rentalsData = {!! json_encode($rentalsForBooking) !!};

function openModalMultiple() {
    const currentTab = '{{ $tab }}';
    if (currentTab === 'booking') {
        openModalMultipleBooking();
    } else {
        openModalMultipleKontrak();
    }
}

function openModalMultipleBooking() {
    rentalRowIndex = 0;
    selectedRentals.clear();
    document.getElementById('multipleRentalsContainer').innerHTML = '';
    addRentalRow(); // Tambah 1 row pertama
    modalMultipleBooking.classList.remove('hidden');
    modalMultipleBooking.classList.add('flex');
}

function closeModalMultipleBooking() {
    modalMultipleBooking.classList.add('hidden');
    modalMultipleBooking.classList.remove('flex');
}

modalMultipleBooking.addEventListener('click', function (e) {
    if (e.target === modalMultipleBooking) closeModalMultipleBooking();
});

function addRentalRow() {
    const container = document.getElementById('multipleRentalsContainer');
    const index = rentalRowIndex++;
    
    const row = document.createElement('div');
    row.className = 'border border-gray-200 rounded-xl p-4 bg-gray-50 rental-row';
    row.dataset.index = index;
    
    row.innerHTML = `
        <div class="flex items-start justify-between mb-3">
            <h3 class="text-sm font-bold text-gray-700">Rental #${index + 1}</h3>
            ${index > 0 ? `<button type="button" onclick="removeRentalRow(${index})" class="text-red-500 hover:text-red-700 text-xs"><i class="fa fa-trash"></i> Hapus</button>` : ''}
        </div>
        
        <div class="space-y-3">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Rental <span class="text-red-500">*</span></label>
                <select name="rentals[${index}][id_rental]" required onchange="handleRentalSelect(${index}, this.value)"
                    class="rental-select w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">-- Pilih Rental --</option>
                    ${rentalsData.map(r => `<option value="${r.id}">${r.no_rental} - ${r.kendaraan?.merk || '-'} ${r.kendaraan?.nopol || '-'}</option>`).join('')}
                </select>
            </div>
            
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Keluar</label>
                    <input type="date" name="rentals[${index}][tanggal_keluar]" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Keluar</label>
                    <input type="time" name="rentals[${index}][jam_keluar]" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer Keluar</label>
                    <input type="number" name="rentals[${index}][kilometer_keluar]" min="0" placeholder="Contoh: 50000" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">BBM Keluar</label>
                    <select name="rentals[${index}][indikator_bbm_keluar]" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        <option value="">-- Pilih --</option>
                        <option value="full">Full</option>
                        <option value="3/4">3/4</option>
                        <option value="1/2">1/2</option>
                        <option value="1/4">1/4</option>
                        <option value="kosong">Kosong</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penerima Keluar</label>
                    <input type="text" name="rentals[${index}][nama_penerima_keluar]" placeholder="Nama penerima kendaraan" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penyerah Keluar</label>
                    <input type="text" name="rentals[${index}][nama_penyerah_keluar]" placeholder="Nama yang menyerahkan" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                    <input type="text" name="rentals[${index}][no_telp]" placeholder="Contoh: 081234567890" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan Keluar</label>
                <textarea name="rentals[${index}][kondisi_kendaraan_keluar]" rows="2" placeholder="Deskripsi kondisi kendaraan saat keluar..." class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Keluar</label>
                <textarea name="rentals[${index}][catatan_keluar]" rows="2" placeholder="Catatan tambahan..." class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">File Keluar</label>
                <input type="file" name="rentals[${index}][file_keluar]" accept=".pdf,.jpg,.jpeg,.png" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                <p class="text-xs text-gray-400 mt-1">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
            </div>
        </div>
    `;
    
    container.appendChild(row);
    updateTotalCount();
}

function removeRentalRow(index) {
    const row = document.querySelector(`.rental-row[data-index="${index}"]`);
    if (row) {
        const select = row.querySelector('.rental-select');
        if (select && select.value) {
            selectedRentals.delete(parseInt(select.value));
            updateAllRentalSelects();
        }
        row.remove();
        updateTotalCount();
    }
}

function handleRentalSelect(index, value) {
    // Remove old value if exists
    const row = document.querySelector(`.rental-row[data-index="${index}"]`);
    const oldValue = row.dataset.selectedRental;
    if (oldValue) {
        selectedRentals.delete(parseInt(oldValue));
    }
    
    // Add new value
    if (value) {
        selectedRentals.add(parseInt(value));
        row.dataset.selectedRental = value;
    }
    
    // Update all selects to disable selected options
    updateAllRentalSelects();
}

function updateAllRentalSelects() {
    document.querySelectorAll('.rental-select').forEach(select => {
        const currentValue = select.value;
        select.querySelectorAll('option').forEach(option => {
            if (option.value && option.value !== currentValue) {
                option.disabled = selectedRentals.has(parseInt(option.value));
            }
        });
    });
}

function updateTotalCount() {
    document.getElementById('totalRentalsCount').textContent = document.querySelectorAll('.rental-row').length;
}

// ── MODAL MULTIPLE KONTRAK ──────────────────────────────────
const modalMultipleKontrak = document.getElementById('modalMultipleKontrak');
let rentalRowIndexKontrak = 0;
const selectedRentalsKontrak = new Set();

const kontraksData = {!! json_encode($kontraks) !!};
const rentalsDataKontrak = {!! json_encode($rentalsForKontrak) !!};

// ── MODAL UPDATE DATA MASUK BOOKING ──────────────────────────────────
const modalUpdateMasukBooking = document.getElementById('modalUpdateMasukBooking');

function closeModalUpdateMasukBooking() {
    modalUpdateMasukBooking.classList.add('hidden');
    modalUpdateMasukBooking.classList.remove('flex');
}

modalUpdateMasukBooking.addEventListener('click', function (e) {
    if (e.target === modalUpdateMasukBooking) closeModalUpdateMasukBooking();
});

document.querySelectorAll('.btn-update-masuk-booking').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        document.getElementById('formUpdateMasukBooking').action = '/admin/serahterima/booking/' + id + '/update-masuk';
        
        // Fill info
        document.getElementById('info_nopol_booking').innerText = this.dataset.nopol || '-';
        document.getElementById('info_penyewa_booking').innerText = this.dataset.penyewa || '-';
        
        // Fill form data masuk
        document.getElementById('tanggal_masuk_upd_booking').value = this.dataset.tanggal_masuk || '';
        document.getElementById('jam_masuk_upd_booking').value = this.dataset.jam_masuk || '';
        document.getElementById('nama_penerima_masuk_upd_booking').value = this.dataset.nama_penerima_masuk || '';
        document.getElementById('nama_penyerah_masuk_upd_booking').value = this.dataset.nama_penyerah_masuk || '';
        document.getElementById('kilometer_masuk_upd_booking').value = this.dataset.kilometer_masuk || '';
        document.getElementById('indikator_bbm_masuk_upd_booking').value = this.dataset.indikator_bbm_masuk || '';
        document.getElementById('kondisi_kendaraan_masuk_upd_booking').value = this.dataset.kondisi_kendaraan_masuk || '';
        document.getElementById('catatan_masuk_upd_booking').value = this.dataset.catatan_masuk || '';
        
        // Info file existing
        const fileInfo = document.getElementById('file_masuk_info_upd_booking');
        if (this.dataset.file_masuk) {
            fileInfo.innerText = '✓ File masuk sudah ada';
            fileInfo.classList.remove('hidden');
        } else {
            fileInfo.classList.add('hidden');
        }
        
        modalUpdateMasukBooking.classList.remove('hidden');
        modalUpdateMasukBooking.classList.add('flex');
    });
});

// ── MODAL UPDATE DATA MASUK KONTRAK ──────────────────────────────────
const modalUpdateMasukKontrak = document.getElementById('modalUpdateMasukKontrak');

function closeModalUpdateMasukKontrak() {
    modalUpdateMasukKontrak.classList.add('hidden');
    modalUpdateMasukKontrak.classList.remove('flex');
}

modalUpdateMasukKontrak.addEventListener('click', function (e) {
    if (e.target === modalUpdateMasukKontrak) closeModalUpdateMasukKontrak();
});

document.querySelectorAll('.btn-update-masuk-kontrak').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        document.getElementById('formUpdateMasukKontrak').action = '/admin/serahterima/kontrak/' + id + '/update-masuk';
        
        // Fill info
        document.getElementById('info_no_kontrak').innerText = this.dataset.no_kontrak || '-';
        document.getElementById('info_nopol_kontrak').innerText = this.dataset.nopol || '-';
        document.getElementById('info_penyewa_kontrak').innerText = this.dataset.penyewa || '-';
        
        // Fill form data masuk
        document.getElementById('tanggal_masuk_upd_kontrak').value = this.dataset.tanggal_masuk || '';
        document.getElementById('jam_masuk_upd_kontrak').value = this.dataset.jam_masuk || '';
        document.getElementById('nama_penerima_masuk_upd_kontrak').value = this.dataset.nama_penerima_masuk || '';
        document.getElementById('nama_penyerah_masuk_upd_kontrak').value = this.dataset.nama_penyerah_masuk || '';
        document.getElementById('kilometer_masuk_upd_kontrak').value = this.dataset.kilometer_masuk || '';
        document.getElementById('indikator_bbm_masuk_upd_kontrak').value = this.dataset.indikator_bbm_masuk || '';
        document.getElementById('kondisi_kendaraan_masuk_upd_kontrak').value = this.dataset.kondisi_kendaraan_masuk || '';
        document.getElementById('catatan_masuk_upd_kontrak').value = this.dataset.catatan_masuk || '';
        
        // Info file existing
        const fileInfo = document.getElementById('file_masuk_info_upd_kontrak');
        if (this.dataset.file_masuk) {
            fileInfo.innerText = '✓ File masuk sudah ada';
            fileInfo.classList.remove('hidden');
        } else {
            fileInfo.classList.add('hidden');
        }
        
        modalUpdateMasukKontrak.classList.remove('hidden');
        modalUpdateMasukKontrak.classList.add('flex');
    });
});

function openModalMultipleKontrak() {
    rentalRowIndexKontrak = 0;
    selectedRentalsKontrak.clear();
    document.getElementById('multipleRentalsContainerKontrak').innerHTML = '';
    addRentalRowKontrak(); // Tambah 1 row pertama
    modalMultipleKontrak.classList.remove('hidden');
    modalMultipleKontrak.classList.add('flex');
}

function closeModalMultipleKontrak() {
    modalMultipleKontrak.classList.add('hidden');
    modalMultipleKontrak.classList.remove('flex');
}

modalMultipleKontrak.addEventListener('click', function (e) {
    if (e.target === modalMultipleKontrak) closeModalMultipleKontrak();
});

function addRentalRowKontrak() {
    const container = document.getElementById('multipleRentalsContainerKontrak');
    const index = rentalRowIndexKontrak++;
    
    const row = document.createElement('div');
    row.className = 'border border-gray-200 rounded-xl p-4 bg-gray-50 rental-row-kontrak';
    row.dataset.index = index;
    
    row.innerHTML = `
        <div class="flex items-start justify-between mb-3">
            <h3 class="text-sm font-bold text-gray-700">Rental #${index + 1}</h3>
            ${index > 0 ? `<button type="button" onclick="removeRentalRowKontrak(${index})" class="text-red-500 hover:text-red-700 text-xs"><i class="fa fa-trash"></i> Hapus</button>` : ''}
        </div>
        
        <div class="space-y-3">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kontrak (Optional)</label>
                <select name="rentals[${index}][idkontrak]" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">-- Pilih Kontrak (Opsional) --</option>
                    ${kontraksData.map(k => `<option value="${k.id}">${k.no_kontrak} - ${k.kendaraan?.nopol || '-'}</option>`).join('')}
                </select>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Rental <span class="text-red-500">*</span></label>
                <select name="rentals[${index}][id_rental]" required onchange="handleRentalSelectKontrak(${index}, this.value)"
                    class="rental-select-kontrak w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">-- Pilih No Rental --</option>
                    ${rentalsDataKontrak.map(r => `<option value="${r.id}">${r.no_rental}</option>`).join('')}
                </select>
            </div>
            
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Keluar</label>
                    <input type="date" name="rentals[${index}][tanggal_keluar]" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Keluar</label>
                    <input type="time" name="rentals[${index}][jam_keluar]" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer Keluar</label>
                    <input type="number" name="rentals[${index}][kilometer_keluar]" min="0" placeholder="Contoh: 50000" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">BBM Keluar</label>
                    <select name="rentals[${index}][indikator_bbm_keluar]" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        <option value="">-- Pilih --</option>
                        <option value="full">Full</option>
                        <option value="3/4">3/4</option>
                        <option value="1/2">1/2</option>
                        <option value="1/4">1/4</option>
                        <option value="kosong">Kosong</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penerima Keluar</label>
                    <input type="text" name="rentals[${index}][nama_penerima_keluar]" placeholder="Nama penerima kendaraan" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Penyerah Keluar</label>
                    <input type="text" name="rentals[${index}][nama_penyerah_keluar]" placeholder="Nama yang menyerahkan" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                    <input type="text" name="rentals[${index}][no_telp]" placeholder="Contoh: 081234567890" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi Kendaraan Keluar</label>
                <textarea name="rentals[${index}][kondisi_kendaraan_keluar]" rows="2" placeholder="Deskripsi kondisi kendaraan saat keluar..." class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Keluar</label>
                <textarea name="rentals[${index}][catatan_keluar]" rows="2" placeholder="Catatan tambahan..." class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"></textarea>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">File Keluar</label>
                <input type="file" name="rentals[${index}][file_keluar]" accept=".pdf,.jpg,.jpeg,.png" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                <p class="text-xs text-gray-400 mt-1">PDF, JPG, JPEG, PNG (Max: 5MB)</p>
            </div>
        </div>
    `;
    
    container.appendChild(row);
    updateTotalCountKontrak();
}

function removeRentalRowKontrak(index) {
    const row = document.querySelector(`.rental-row-kontrak[data-index="${index}"]`);
    if (row) {
        const select = row.querySelector('.rental-select-kontrak');
        if (select && select.value) {
            selectedRentalsKontrak.delete(parseInt(select.value));
            updateAllRentalSelectsKontrak();
        }
        row.remove();
        updateTotalCountKontrak();
    }
}

function handleRentalSelectKontrak(index, value) {
    const row = document.querySelector(`.rental-row-kontrak[data-index="${index}"]`);
    const oldValue = row.dataset.selectedRental;
    if (oldValue) {
        selectedRentalsKontrak.delete(parseInt(oldValue));
    }
    
    if (value) {
        selectedRentalsKontrak.add(parseInt(value));
        row.dataset.selectedRental = value;
    }
    
    updateAllRentalSelectsKontrak();
}

function updateAllRentalSelectsKontrak() {
    document.querySelectorAll('.rental-select-kontrak').forEach(select => {
        const currentValue = select.value;
        select.querySelectorAll('option').forEach(option => {
            if (option.value && option.value !== currentValue) {
                option.disabled = selectedRentalsKontrak.has(parseInt(option.value));
            }
        });
    });
}

function updateTotalCountKontrak() {
    document.getElementById('totalRentalsCountKontrak').textContent = document.querySelectorAll('.rental-row-kontrak').length;
}

// ── ESCAPE KEY ──────────────────────────────────
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeModalBooking();
        closeModalKontrak();
        closeModalMultipleBooking();
        closeModalMultipleKontrak();
        closeModalUpdateMasukBooking();
        closeModalUpdateMasukKontrak();
        closeModalDetailBooking();
        closeModalDetailKontrak();
    }
});

// ── POPUP ALERT ──────────────────────────────────
(function () {
    var overlay = document.getElementById('alertOverlay');
    var box = document.getElementById('alertBox');
    if (!overlay) return;

    setTimeout(function () {
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'auto';
        box.style.transform = 'translateY(0)';
    }, 80);

    var timer = setTimeout(closeAlert, 4500);

    overlay.addEventListener('click', function (e) {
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
</script>

{{-- MODAL DETAIL BOOKING --}}
<div id="modalDetailBooking"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <div>
                <h2 class="text-base font-bold text-gray-800">Detail Serah Terima Booking</h2>
                <p class="text-xs text-gray-500 mt-0.5">Informasi lengkap serah terima</p>
            </div>
            <button onclick="closeModalDetailBooking()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-5 space-y-4">
            {{-- Info Rental --}}
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-info-circle text-blue-600"></i> Informasi Rental
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-xs text-gray-500">No. Rental:</span>
                        <p id="detail_no_rental_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Kendaraan:</span>
                        <p id="detail_kendaraan_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Penyewa:</span>
                        <p id="detail_penyewa_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">No. Telepon:</span>
                        <p id="detail_no_telp_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                </div>
            </div>

            {{-- Data Keluar --}}
            <div class="bg-gradient-to-r from-orange-50 to-orange-100 border border-orange-200 rounded-xl p-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-sign-out-alt text-orange-600"></i> Data Kendaraan Keluar
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-xs text-gray-500">Tanggal Keluar:</span>
                        <p id="detail_tanggal_keluar_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Jam Keluar:</span>
                        <p id="detail_jam_keluar_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penerima:</span>
                        <p id="detail_penerima_keluar_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penyerah:</span>
                        <p id="detail_penyerah_keluar_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Kilometer:</span>
                        <p id="detail_km_keluar_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">BBM:</span>
                        <p id="detail_bbm_keluar_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Kondisi Kendaraan:</span>
                        <p id="detail_kondisi_keluar_booking" class="text-sm text-gray-700 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Catatan:</span>
                        <p id="detail_catatan_keluar_booking" class="text-sm text-gray-700 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">File Keluar:</span>
                        <div id="detail_file_keluar_booking" class="mt-1">-</div>
                    </div>
                </div>
            </div>

            {{-- Data Masuk --}}
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-sign-in-alt text-green-600"></i> Data Kendaraan Masuk
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-xs text-gray-500">Tanggal Masuk:</span>
                        <p id="detail_tanggal_masuk_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Jam Masuk:</span>
                        <p id="detail_jam_masuk_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penerima:</span>
                        <p id="detail_penerima_masuk_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penyerah:</span>
                        <p id="detail_penyerah_masuk_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Kilometer:</span>
                        <p id="detail_km_masuk_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">BBM:</span>
                        <p id="detail_bbm_masuk_booking" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Kondisi Kendaraan:</span>
                        <p id="detail_kondisi_masuk_booking" class="text-sm text-gray-700 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Catatan:</span>
                        <p id="detail_catatan_masuk_booking" class="text-sm text-gray-700 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">File Masuk:</span>
                        <div id="detail_file_masuk_booking" class="mt-1">-</div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" onclick="closeModalDetailBooking()"
                    class="px-6 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Tutup
                </button>
            </div>
        </div>

    </div>
</div>

{{-- MODAL DETAIL KONTRAK --}}
<div id="modalDetailKontrak"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4"
     style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto"
         style="animation:slideUp .2s ease">

        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <div>
                <h2 class="text-base font-bold text-gray-800">Detail Serah Terima Kontrak</h2>
                <p class="text-xs text-gray-500 mt-0.5">Informasi lengkap serah terima</p>
            </div>
            <button onclick="closeModalDetailKontrak()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="px-6 py-5 space-y-4">
            {{-- Info Rental --}}
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-info-circle text-blue-600"></i> Informasi Rental & Kontrak
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-xs text-gray-500">No. Kontrak:</span>
                        <p id="detail_no_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">No. Rental:</span>
                        <p id="detail_no_rental_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div class="hidden">
                        <span class="text-xs text-gray-500">Kendaraan:</span>
                        <p id="detail_kendaraan_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penyewa:</span>
                        <p id="detail_penyewa_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">No. Telepon:</span>
                        <p id="detail_no_telp_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                </div>
            </div>

            {{-- Data Keluar --}}
            <div class="bg-gradient-to-r from-orange-50 to-orange-100 border border-orange-200 rounded-xl p-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-sign-out-alt text-orange-600"></i> Data Kendaraan Keluar
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-xs text-gray-500">Tanggal Keluar:</span>
                        <p id="detail_tanggal_keluar_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Jam Keluar:</span>
                        <p id="detail_jam_keluar_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penerima:</span>
                        <p id="detail_penerima_keluar_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penyerah:</span>
                        <p id="detail_penyerah_keluar_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Kilometer:</span>
                        <p id="detail_km_keluar_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">BBM:</span>
                        <p id="detail_bbm_keluar_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Kondisi Kendaraan:</span>
                        <p id="detail_kondisi_keluar_kontrak" class="text-sm text-gray-700 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Catatan:</span>
                        <p id="detail_catatan_keluar_kontrak" class="text-sm text-gray-700 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">File Keluar:</span>
                        <div id="detail_file_keluar_kontrak" class="mt-1">-</div>
                    </div>
                </div>
            </div>

            {{-- Data Masuk --}}
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-sign-in-alt text-green-600"></i> Data Kendaraan Masuk
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-xs text-gray-500">Tanggal Masuk:</span>
                        <p id="detail_tanggal_masuk_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Jam Masuk:</span>
                        <p id="detail_jam_masuk_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penerima:</span>
                        <p id="detail_penerima_masuk_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Penyerah:</span>
                        <p id="detail_penyerah_masuk_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">Kilometer:</span>
                        <p id="detail_km_masuk_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500">BBM:</span>
                        <p id="detail_bbm_masuk_kontrak" class="text-sm font-semibold text-gray-800 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Kondisi Kendaraan:</span>
                        <p id="detail_kondisi_masuk_kontrak" class="text-sm text-gray-700 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">Catatan:</span>
                        <p id="detail_catatan_masuk_kontrak" class="text-sm text-gray-700 mt-0.5">-</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-500">File Masuk:</span>
                        <div id="detail_file_masuk_kontrak" class="mt-1">-</div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" onclick="closeModalDetailKontrak()"
                    class="px-6 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Tutup
                </button>
            </div>
        </div>

    </div>
</div>

<script>
// ── MODAL DETAIL BOOKING ──────────────────────────────────
const modalDetailBooking = document.getElementById('modalDetailBooking');

function closeModalDetailBooking() {
    modalDetailBooking.classList.add('hidden');
    modalDetailBooking.classList.remove('flex');
}

modalDetailBooking.addEventListener('click', function (e) {
    if (e.target === modalDetailBooking) closeModalDetailBooking();
});

document.querySelectorAll('.btn-detail-booking').forEach(btn => {
    btn.addEventListener('click', function () {
        // Info Rental
        document.getElementById('detail_no_rental_booking').innerText = this.dataset.no_rental || '-';
        document.getElementById('detail_kendaraan_booking').innerText = (this.dataset.nopol || '-') + ' - ' + (this.dataset.merk || '-');
        document.getElementById('detail_penyewa_booking').innerText = this.dataset.penyewa || '-';
        document.getElementById('detail_no_telp_booking').innerText = this.dataset.no_telp || '-';
        
        // Data Keluar
        document.getElementById('detail_tanggal_keluar_booking').innerText = this.dataset.tanggal_keluar || '-';
        document.getElementById('detail_jam_keluar_booking').innerText = this.dataset.jam_keluar || '-';
        document.getElementById('detail_penerima_keluar_booking').innerText = this.dataset.nama_penerima_keluar || '-';
        document.getElementById('detail_penyerah_keluar_booking').innerText = this.dataset.nama_penyerah_keluar || '-';
        document.getElementById('detail_km_keluar_booking').innerText = this.dataset.kilometer_keluar ? this.dataset.kilometer_keluar + ' km' : '-';
        document.getElementById('detail_bbm_keluar_booking').innerText = this.dataset.indikator_bbm_keluar || '-';
        document.getElementById('detail_kondisi_keluar_booking').innerText = this.dataset.kondisi_kendaraan_keluar || '-';
        document.getElementById('detail_catatan_keluar_booking').innerText = this.dataset.catatan_keluar || '-';
        
        // File Keluar
        const fileKeluarDiv = document.getElementById('detail_file_keluar_booking');
        if (this.dataset.file_keluar) {
            const fileName = this.dataset.file_keluar.split('/').pop();
            fileKeluarDiv.innerHTML = '<a href="/storage/' + this.dataset.file_keluar + '" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors"><i class="fa fa-file"></i> ' + fileName + '</a>';
        } else {
            fileKeluarDiv.innerHTML = '<span class="text-sm text-gray-400">Tidak ada file</span>';
        }
        
        // Data Masuk
        document.getElementById('detail_tanggal_masuk_booking').innerText = this.dataset.tanggal_masuk || '-';
        document.getElementById('detail_jam_masuk_booking').innerText = this.dataset.jam_masuk || '-';
        document.getElementById('detail_penerima_masuk_booking').innerText = this.dataset.nama_penerima_masuk || '-';
        document.getElementById('detail_penyerah_masuk_booking').innerText = this.dataset.nama_penyerah_masuk || '-';
        document.getElementById('detail_km_masuk_booking').innerText = this.dataset.kilometer_masuk ? this.dataset.kilometer_masuk + ' km' : '-';
        document.getElementById('detail_bbm_masuk_booking').innerText = this.dataset.indikator_bbm_masuk || '-';
        document.getElementById('detail_kondisi_masuk_booking').innerText = this.dataset.kondisi_kendaraan_masuk || '-';
        document.getElementById('detail_catatan_masuk_booking').innerText = this.dataset.catatan_masuk || '-';
        
        // File Masuk
        const fileMasukDiv = document.getElementById('detail_file_masuk_booking');
        if (this.dataset.file_masuk) {
            const fileNameMasuk = this.dataset.file_masuk.split('/').pop();
            fileMasukDiv.innerHTML = '<a href="/storage/' + this.dataset.file_masuk + '" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition-colors"><i class="fa fa-file"></i> ' + fileNameMasuk + '</a>';
        } else {
            fileMasukDiv.innerHTML = '<span class="text-sm text-gray-400">Tidak ada file</span>';
        }
        
        modalDetailBooking.classList.remove('hidden');
        modalDetailBooking.classList.add('flex');
    });
});

// ── MODAL DETAIL KONTRAK ──────────────────────────────────
const modalDetailKontrak = document.getElementById('modalDetailKontrak');

function closeModalDetailKontrak() {
    modalDetailKontrak.classList.add('hidden');
    modalDetailKontrak.classList.remove('flex');
}

modalDetailKontrak.addEventListener('click', function (e) {
    if (e.target === modalDetailKontrak) closeModalDetailKontrak();
});

document.querySelectorAll('.btn-detail-kontrak').forEach(btn => {
    btn.addEventListener('click', function () {
        // Info Rental & Kontrak
        document.getElementById('detail_no_kontrak').innerText = this.dataset.no_kontrak || '-';
        document.getElementById('detail_no_rental_kontrak').innerText = this.dataset.no_rental || '-';
        document.getElementById('detail_kendaraan_kontrak').innerText = (this.dataset.nopol || '-') + ' - ' + (this.dataset.merk || '-');
        document.getElementById('detail_penyewa_kontrak').innerText = this.dataset.penyewa || '-';
        document.getElementById('detail_no_telp_kontrak').innerText = this.dataset.no_telp || '-';
        
        // Data Keluar
        document.getElementById('detail_tanggal_keluar_kontrak').innerText = this.dataset.tanggal_keluar || '-';
        document.getElementById('detail_jam_keluar_kontrak').innerText = this.dataset.jam_keluar || '-';
        document.getElementById('detail_penerima_keluar_kontrak').innerText = this.dataset.nama_penerima_keluar || '-';
        document.getElementById('detail_penyerah_keluar_kontrak').innerText = this.dataset.nama_penyerah_keluar || '-';
        document.getElementById('detail_km_keluar_kontrak').innerText = this.dataset.kilometer_keluar ? this.dataset.kilometer_keluar + ' km' : '-';
        document.getElementById('detail_bbm_keluar_kontrak').innerText = this.dataset.indikator_bbm_keluar || '-';
        document.getElementById('detail_kondisi_keluar_kontrak').innerText = this.dataset.kondisi_kendaraan_keluar || '-';
        document.getElementById('detail_catatan_keluar_kontrak').innerText = this.dataset.catatan_keluar || '-';
        
        // File Keluar
        const fileKeluarDiv = document.getElementById('detail_file_keluar_kontrak');
        if (this.dataset.file_keluar) {
            const fileName = this.dataset.file_keluar.split('/').pop();
            fileKeluarDiv.innerHTML = '<a href="/storage/' + this.dataset.file_keluar + '" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors"><i class="fa fa-file"></i> ' + fileName + '</a>';
        } else {
            fileKeluarDiv.innerHTML = '<span class="text-sm text-gray-400">Tidak ada file</span>';
        }
        
        // Data Masuk
        document.getElementById('detail_tanggal_masuk_kontrak').innerText = this.dataset.tanggal_masuk || '-';
        document.getElementById('detail_jam_masuk_kontrak').innerText = this.dataset.jam_masuk || '-';
        document.getElementById('detail_penerima_masuk_kontrak').innerText = this.dataset.nama_penerima_masuk || '-';
        document.getElementById('detail_penyerah_masuk_kontrak').innerText = this.dataset.nama_penyerah_masuk || '-';
        document.getElementById('detail_km_masuk_kontrak').innerText = this.dataset.kilometer_masuk ? this.dataset.kilometer_masuk + ' km' : '-';
        document.getElementById('detail_bbm_masuk_kontrak').innerText = this.dataset.indikator_bbm_masuk || '-';
        document.getElementById('detail_kondisi_masuk_kontrak').innerText = this.dataset.kondisi_kendaraan_masuk || '-';
        document.getElementById('detail_catatan_masuk_kontrak').innerText = this.dataset.catatan_masuk || '-';
        
        // File Masuk
        const fileMasukDiv = document.getElementById('detail_file_masuk_kontrak');
        if (this.dataset.file_masuk) {
            const fileNameMasuk = this.dataset.file_masuk.split('/').pop();
            fileMasukDiv.innerHTML = '<a href="/storage/' + this.dataset.file_masuk + '" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition-colors"><i class="fa fa-file"></i> ' + fileNameMasuk + '</a>';
        } else {
            fileMasukDiv.innerHTML = '<span class="text-sm text-gray-400">Tidak ada file</span>';
        }
        
        modalDetailKontrak.classList.remove('hidden');
        modalDetailKontrak.classList.add('flex');
    });
});
</script>

@endsection
