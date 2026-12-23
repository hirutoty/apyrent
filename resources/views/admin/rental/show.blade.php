@extends('admin.layouts.app')

@section('title', 'Detail Rental #' . $rental->id)

@push('styles')
    <style>
        /* FORCE OVERRIDE: Flexbox 2-column layout */
        .final-grid-container {
            display: flex !important;
            flex-direction: row !important;
            gap: 1.5rem !important;
            width: 100% !important;
            align-items: flex-start !important;
            /* OVERRIDE parent .space-y-6 */
            margin-top: 0 !important;
        }
        
        /* LEFT COLUMN: 65% width */
        .final-grid-container > div:nth-child(1) {
            flex: 0 0 65% !important;
            max-width: 65% !important;
            min-width: 0 !important;
            /* KILL all spacing from .space-y-6 */
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        
        /* RIGHT COLUMN: 33% width */
        .final-grid-container > div:nth-child(2) {
            flex: 0 0 33% !important;
            max-width: 33% !important;
            min-width: 0 !important;
            /* KILL all spacing from .space-y-6 - THIS IS THE KEY! */
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        
        /* Additional safety: prevent ANY children from inheriting space-y */
        .final-grid-container > div > * {
            margin-top: 0 !important;
        }
        .final-grid-container > div > *:not(:first-child) {
            margin-top: 1.5rem !important; /* Restore space INSIDE columns */
        }
        
        /* Mobile: Stack vertically */
        @media (max-width: 899px) {
            .final-grid-container {
                flex-direction: column !important;
            }
            
            .final-grid-container > div:nth-child(1),
            .final-grid-container > div:nth-child(2) {
                flex: 0 0 100% !important;
                max-width: 100% !important;
            }
        }
        
        .badge-Pending {
            background: #6B7280;
            color: #fff;
        }

        .badge-booking {
            background: #3B82F6;
            color: #fff;
        }

        .badge-aktif {
            background: #10B981;
            color: #fff;
        }

        .badge-selesai {
            background: #1F2937;
            color: #fff;
        }

        .badge-batal {
            background: #EF4444;
            color: #fff;
        }

        .stat-card {
            transition: transform .15s, box-shadow .15s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
        }

        .info-tile {
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .info-tile:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, .06);
        }

        .timeline-step {
            position: relative;
            padding-left: 2rem;
        }

        .timeline-step::before {
            content: '';
            position: absolute;
            left: .45rem;
            top: 1.6rem;
            width: 2px;
            height: calc(100% - .8rem);
            background: #E5E7EB;
        }

        .timeline-step:last-child::before {
            display: none;
        }

        .section-card {
            background: #fff;
            border-radius: 18px;
            border: 1px solid #F1F5F9;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .04);
            overflow: hidden;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid #F1F5F9;
            background: linear-gradient(180deg, #FAFBFC 0%, #FFFFFF 100%);
        }

        .section-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .upload-box {
            border: 1.5px dashed #E5E7EB;
            border-radius: 14px;
            transition: border-color .15s ease, background .15s ease;
        }

        .upload-box:hover {
            border-color: #93C5FD;
            background: #F8FAFF;
        }

        .btn-modern {
            border-radius: 14px;
            font-weight: 600;
            letter-spacing: .01em;
            transition: transform .12s ease, box-shadow .12s ease, background .12s ease;
        }

        .btn-modern:hover {
            transform: translateY(-1px);
        }

        .btn-modern:active {
            transform: translateY(0);
        }

        .proof-link {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .8rem;
            font-weight: 600;
            color: #2563EB;
            background: #EFF6FF;
            padding: .5rem .75rem;
            border-radius: 10px;
            transition: background .15s ease;
        }

        .proof-link:hover {
            background: #DBEAFE;
        }
        
        /* Notification Animation */
        @keyframes slide-in {
            from {
                transform: translateX(100px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
            transition: all 0.3s ease-out;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6 pb-8">

        {{-- ── PAGE HEADER ─────────────────────────────────────── --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('rental.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors text-sm">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">Detail Rental</h1>
                    <span
                        class="px-2.5 py-0.5 rounded-full text-xs font-bold shadow-sm
                    @if ($rental->status == 'Pending') badge-Pending
                    @elseif($rental->status == 'booking') badge-booking
                    @elseif($rental->status == 'aktif') badge-aktif
                    @elseif($rental->status == 'selesai') badge-selesai
                    @else badge-batal @endif">
                        {{ strtoupper($rental->status) }}
                    </span>
                    
                    {{-- BADGE: Rental dari Penawaran --}}
                    @if($hasPenawaran && $penawaran)
                        <span class="px-3 py-1 rounded-full text-xs font-bold shadow-sm bg-purple-100 text-purple-700 border border-purple-200">
                            <i class="fa fa-file-contract"></i> Dari Penawaran
                        </span>
                    @endif
                </div>
                <p class="text-sm text-gray-400 ml-6">
                    ID #{{ $rental->id }} &bull;
                    Dibuat {{ \Carbon\Carbon::parse($rental->created_at)->locale('id')->diffForHumans() }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('rental.index') }}"
                    class="btn-modern inline-flex items-center gap-2 text-sm text-gray-600 border border-gray-200 px-4 py-2 hover:bg-gray-50">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                {{-- Tombol cetak Invoice PDF - HANYA UNTUK HARIAN --}}
                @php
                    $isHarian = $rental->durasi_hari > 0 && !$rental->durasi_bulan && !$rental->durasi_tahun;
                @endphp
                @if($isHarian)
                    <a href="{{ route('rental.invoice-pdf', $rental->id) }}?v={{ time() }}" target="_blank"
                        class="btn-modern inline-flex items-center gap-2 text-sm text-white bg-red-600 hover:bg-red-700 px-4 py-2 shadow-sm">
                        <i class="fa fa-file-pdf"></i> Cetak Invoice PDF
                    </a>
                @endif
            </div>
        </div>

        {{-- INFO CARD: Rental dari Penawaran --}}
        @if($hasPenawaran && $penawaran)
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border-2 border-purple-200 rounded-2xl p-5 shadow-sm">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fa fa-file-contract text-purple-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-bold text-purple-900 mb-1">
                            <i class="fa fa-info-circle"></i> Rental ini dibuat dari Penawaran
                        </h3>
                        <p class="text-xs text-purple-700 mb-3">
                            Data pembayaran dan dokumen dikelola melalui modul Penawaran. 
                            Klik link di bawah untuk melihat detail penawaran.
                        </p>
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('penawaran.index') }}#penawaran-{{ $penawaran->id }}" 
                               class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                                <i class="fa fa-external-link-alt"></i>
                                Lihat Penawaran {{ $penawaran->no_penawaran }}
                            </a>
                            <div class="flex items-center gap-2 text-xs text-purple-700">
                                <i class="fa fa-calendar-alt"></i>
                                <span>Tanggal: {{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-purple-700">
                                <i class="fa fa-user"></i>
                                <span>Customer: {{ $penawaran->customer_name ?? $penawaran->kepada }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-semibold">
                                <span class="px-2 py-1 rounded-lg
                                    @if($penawaran->status == 'approved') bg-green-100 text-green-700
                                    @elseif($penawaran->status == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($penawaran->status == 'rejected') bg-red-100 text-red-700
                                    @else bg-gray-100 text-gray-700
                                    @endif">
                                    <i class="fa fa-tag"></i> {{ strtoupper($penawaran->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ── STAT MINI CARDS / PERHITUNGAN BIAYA & WAKTU ─────── --}}

        @php
            $sudahBayar = ($rental->nominal_dp ?? 0) + ($rental->nominal_pelunasan ?? 0);
            if ($rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas) {
                // PATOKAN: Bulanan/Tahunan pakai baseAmount (subtotal), Harian pakai total_biaya
                $sudahBayar = $baseAmount ?? $rental->total_biaya;
            }
            $sisa = max(0, ($baseAmount ?? $rental->total_biaya) - $sudahBayar);

            // Hitung sisa waktu / keterlambatan rental berdasarkan tanggal_selesai
            $now        = \Carbon\Carbon::now();
            $tglSelesai = \Carbon\Carbon::parse($rental->tanggal_selesai);
            $isOverdue  = $now->greaterThan($tglSelesai);
            $totalDetik = (int) $now->diffInSeconds($tglSelesai); // absolute
            $sisaFmt    = formatSisaWaktu($totalDetik);
            $sisaHari   = (int) floor($totalDetik / 86400); // hanya untuk cek hampirSeminggu
            $hampirSeminggu = $isOverdue && $sisaHari >= 6;
        @endphp

        {{-- ── PERINGATAN WAKTU RENTAL (khusus status aktif) ────── --}}
        @if ($rental->status == 'aktif')
            @if ($isOverdue)
                <div
                    class="flex items-start gap-3 border px-4 py-3.5 rounded-2xl
                    {{ $hampirSeminggu ? 'bg-red-100 border-red-300 text-red-800' : 'bg-red-50 border-red-200 text-red-700' }}">
                    <i class="fa fa-exclamation-triangle text-lg mt-0.5"></i>
                    <div>
                        <p class="text-sm font-bold">
                            Rental Terlambat {{ $sisaFmt }}
                        </p>
                        <p class="text-xs mt-0.5 leading-relaxed">
                            @if ($hampirSeminggu)
                                ⚠️ Keterlambatan sudah hampir 1 minggu! Segera hubungi pelanggan untuk konfirmasi
                                pengembalian kendaraan.
                            @else
                                Batas waktu pengembalian
                                ({{ \Carbon\Carbon::parse($rental->tanggal_selesai)->translatedFormat('d M Y') }})
                                telah terlewati. Segera hubungi pelanggan.
                            @endif
                        </p>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-3 bg-blue-50 border border-blue-100 text-blue-700 px-4 py-3 rounded-2xl">
                    <i class="fa fa-clock text-lg"></i>
                    <p class="text-sm font-semibold">
                        Sisa Waktu Rental: {{ $sisaFmt }}
                    </p>
                </div>
            @endif
        @endif

        {{-- ── MAIN GRID ──────────────────────────────────────── --}}
        <div class="final-grid-container">

            {{-- ════════════════ LEFT COLUMN ════════════════ --}}
            <div class="space-y-6">

                {{-- DATA RENTAL --}}
                <div class="section-card">
                    <div class="section-header">
                        <div class="flex items-center gap-3">
                            <div class="section-icon bg-blue-100 text-blue-600">
                                <i class="fa fa-car"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-800 text-sm">Data Rental</h2>
                                <p class="text-xs text-gray-400">Informasi transaksi lengkap</p>
                            </div>
                        </div>
                        <span
                            class="text-xs text-gray-400 font-mono bg-gray-100 px-2 py-1 rounded-lg">#{{ $rental->id }}</span>
                    </div>

                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                        <div class="info-tile bg-gray-50 rounded-xl p-3.5">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                                <i class="fa fa-user mr-1 text-blue-400"></i> Pelanggan
                            </p>
                            <p class="text-sm font-bold text-gray-800">{{ $rental->pelanggan->nama_pelanggan ?? '-' }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <i class="fa fa-phone mr-1"></i>{{ $rental->pelanggan->kontak_pelanggan ?? '-' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <i class="fa fa-envelope mr-1"></i>{{ $rental->pelanggan->email_pelanggan ?? '-' }}
                            </p>
                            @if ($rental->pelanggan->alamat ?? false)
                                <p class="text-xs text-gray-500 mt-0.5">
                                    <i class="fa fa-map-marker-alt mr-1"></i>{{ $rental->pelanggan->alamat }}
                                </p>
                            @endif
                        </div>

                        <div class="info-tile bg-blue-50 rounded-xl p-3.5">
                            <p class="text-xs font-semibold text-blue-400 uppercase tracking-wide mb-2">
                                <i class="fa fa-car mr-1"></i> Kendaraan
                            </p>
                            <p class="text-sm font-bold text-gray-800">{{ $rental->kendaraan->merk ?? '-' }}</p>
                            <p class="text-xs font-mono text-blue-600 bg-blue-100 inline-block px-2 py-0.5 rounded-lg mt-1">
                                {{ $rental->kendaraan->nopol ?? '-' }}
                            </p>

                        </div>

                        <div class="info-tile bg-gray-50 rounded-xl p-3.5">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                                <i class="fa fa-user-shield mr-1 text-gray-500"></i> Dibuat Oleh
                            </p>
                            <p class="text-sm font-bold text-gray-800">{{ $rental->user->name ?? '-' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $rental->user->email ?? '' }}</p>
                        </div>

                        <div class="info-tile bg-green-50 rounded-xl p-3.5">
                            <p class="text-xs font-semibold text-green-500 uppercase tracking-wide mb-2">
                                <i class="fa fa-calendar-check mr-1"></i> Mulai
                            </p>
                            <p class="text-sm font-bold text-gray-800">{{ $rental->tanggal_mulai }}</p>
                        </div>

                        <div class="info-tile bg-red-50 rounded-xl p-3.5">
                            <p class="text-xs font-semibold text-red-400 uppercase tracking-wide mb-2">
                                <i class="fa fa-calendar-times mr-1"></i> Selesai
                            </p>
                            <p class="text-sm font-bold text-gray-800">{{ $rental->tanggal_selesai }}</p>
                        </div>

                        <div class="info-tile bg-purple-50 rounded-xl p-3.5">
                            <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide mb-2">
                                <i class="fa fa-clock mr-1"></i> Durasi
                            </p>
                            <p class="text-sm font-bold text-gray-800">
                                @if ($rental->durasi_bulan)
                                    {{ $rental->durasi_bulan }} Bulan
                                @elseif($rental->durasi_hari)
                                    {{ $rental->durasi_hari }} Hari
                                @else
                                    -
                                @endif
                            </p>
                            <p class="text-xs text-purple-500 mt-0.5">
                                {{ strtoupper($rental->metode_pembayaran ?? '-') }}
                            </p>
                        </div>

                        {{-- Status Kunci (Lepas Kunci / Dengan Sopir) --}}
                        <div class="info-tile {{ $rental->status_kunci === 'dengan_sopir' ? 'bg-teal-50' : 'bg-orange-50' }} rounded-xl p-3.5">
                            <p class="text-xs font-semibold {{ $rental->status_kunci === 'dengan_sopir' ? 'text-teal-400' : 'text-orange-400' }} uppercase tracking-wide mb-2">
                                <i class="fa {{ $rental->status_kunci === 'dengan_sopir' ? 'fa-user-tie' : 'fa-key' }} mr-1"></i> Status Kunci
                            </p>
                            <p class="text-sm font-bold text-gray-800">
                                {{ $rental->status_kunci === 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci' }}
                            </p>
                            @if($rental->status_kunci === 'dengan_sopir' && $rental->sopir)
                                <p class="text-xs {{ $rental->status_kunci === 'dengan_sopir' ? 'text-teal-600' : 'text-orange-600' }} mt-0.5">
                                    {{ $rental->sopir->nama }}
                                </p>
                            @else
                                <p class="text-xs text-gray-400 mt-0.5">
                                    Self Drive
                                </p>
                            @endif
                        </div>

                    </div>
                </div>

                {{-- LAMPIRAN RENTAL --}}
                @php
                    $lampiranArray = null;
                    
                    // Parse lampiran - bisa berupa JSON string atau array
                    if (!empty($rental->lampiran)) {
                        if (is_string($rental->lampiran)) {
                            $lampiranArray = json_decode($rental->lampiran, true);
                        } elseif (is_array($rental->lampiran)) {
                            $lampiranArray = $rental->lampiran;
                        }
                    }
                    
                    // Pastikan array valid dan tidak kosong
                    $hasLampiran = is_array($lampiranArray) && count($lampiranArray) > 0;
                @endphp

                @if ($hasLampiran)
                    <div class="section-card">
                        <div class="section-header">
                            <div class="flex items-center gap-3">
                                <div class="section-icon bg-purple-100 text-purple-600">
                                    <i class="fa fa-paperclip"></i>
                                </div>
                                <div>
                                    <h2 class="font-bold text-gray-800 text-sm">Lampiran Rental</h2>
                                    <p class="text-xs text-gray-400">Dokumen pendukung rental ({{ count($lampiranArray) }} file)</p>
                                </div>
                            </div>
                                <span class="text-xs font-medium px-2 py-1 rounded-full bg-purple-100 text-purple-700">
                                    <i class="fa fa-file"></i> {{ count($lampiranArray) }} File
                                </span>
                        </div>

                        <div class="p-6">
                            <ul class="space-y-2">
                                @foreach ($lampiranArray as $index => $fileData)
                                    @php
                                        // Skip jika fileData kosong
                                        if (empty($fileData)) continue;
                                        
                                        // Support both old format (string path) and new format (array with path/name/type)
                                        if (is_string($fileData)) {
                                            $filePath = $fileData;
                                            $fileName = basename($filePath);
                                            $displayName = $fileName;
                                        } else {
                                            $filePath = $fileData['path'] ?? '';
                                            $displayName = $fileData['name'] ?? basename($filePath);
                                            $fileName = basename($filePath);
                                        }
                                        
                                        if (empty($filePath)) continue;
                                        
                                        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                        $isPdf = $fileExt === 'pdf';
                                        $isImage = in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        
                                        // Cek apakah file ada
                                        $fileExists = file_exists(public_path($filePath));
                                    @endphp
                                    
                                    <li class="flex items-center gap-2">
                                        <i class="fa {{ $isPdf ? 'fa-file-pdf text-red-500' : ($isImage ? 'fa-file-image text-blue-500' : 'fa-file text-gray-500') }} text-sm"></i>
                                        
                                        @if($fileExists)
                                            <a href="{{ asset($filePath) }}" 
                                               target="_blank" 
                                               class="text-sm text-blue-600 hover:text-blue-700 hover:underline transition-colors">
                                                {{ $displayName }}
                                            </a>
                                            
                                        @else
                                            <span class="text-sm text-gray-400 line-through">{{ $displayName }}</span>
                                            <span class="text-xs text-red-500">(File tidak ditemukan)</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- ✅ HITUNG SISA TAGIHAN DI SINI (Global untuk semua section) --}}
                @php
                    // Hitung biaya sopir untuk total
                    $biayaSopirForTotal = 0;
                    if ($rental->status_kunci === 'dengan_sopir') {
                        if ($rental->status_pembookingan === 'include') {
                            $biayaSopirForTotal = ($rental->total_biaya_sopir ?? 0);
                        } elseif ($rental->status_pembookingan === 'exclude') {
                            $biayaSopirForTotal = ($rental->zona_harga ?? 0);
                        }
                    }
                    
                    // Hitung total dengan PPN dan PPH
                    $subTotalSebelumPajak = ($rental->biaya_dasar ?? 0) + $biayaSopirForTotal;
                    $ppnPct = floatval($rental->ppn ?? 0);
                    $pphPct = floatval($rental->pph ?? 0);
                    
                    $ppnNominal = round($subTotalSebelumPajak * $ppnPct / 100);
                    $afterPpn = $subTotalSebelumPajak + $ppnNominal;
                    $pphNominal = round($afterPpn * $pphPct / 100);
                    
                    // ✅ TOTAL FINAL = Subtotal + PPN - PPH
                    $totalBiayaFinal = $subTotalSebelumPajak + $ppnNominal - $pphNominal;
                    
                    // ✅ PATOKAN LUNAS: Bulanan/Tahunan pakai subtotal, Harian pakai total final
                    $baseAmountView = in_array($rental->tipe_rental, ['bulanan', 'tahunan']) 
                        ? $subTotalSebelumPajak 
                        : $totalBiayaFinal;
                    
                    // Hitung sisa tagihan - jika lunas langsung (dari rental ATAU booking), sisa = 0
                    $isLunasRental = $rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas;
                    $isLunasBooking = isset($booking) && $booking->jenis_pembayaran == 'lunas' && $booking->bukti_lunas;
                    
                    if ($isLunasRental || $isLunasBooking) {
                        $sisaTagihan = 0;
                    } else {
                        $sisaTagihan = $baseAmountView - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0) - ($totalInvoicePayments ?? 0);
                    }
                @endphp

                {{-- DATA BIAYA SOPIR (HANYA MUNCUL JIKA DENGAN SOPIR) --}}
                @if ($rental->status_kunci === 'dengan_sopir')
                    <div class="section-card">
                        <div class="section-header">
                            <div class="flex items-center gap-3">
                                <div class="section-icon bg-teal-100 text-teal-600">
                                    <i class="fa fa-user-tie"></i>
                                </div>
                                <div>
                                    <h2 class="font-bold text-gray-800 text-sm">Data Biaya Sopir</h2>
                                    <p class="text-xs text-gray-400">Bensin, Tol, Parkir, Uang Makan & Alamat</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-medium px-2 py-1 rounded-full 
                                    {{ $rental->status_sopir === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    <i class="fa {{ $rental->status_sopir === 'lunas' ? 'fa-check-circle' : 'fa-clock' }}"></i> 
                                    {{ ucfirst($rental->status_sopir ?? 'belum') }}
                                </span>
                                
                                {{-- Tombol Bayar Sopir (Hanya untuk harian, belum lunas, ada total_biaya_sopir) --}}
                                @if($rental->tipe_rental === 'harian' && $rental->status_sopir !== 'lunas' && $rental->total_biaya_sopir > 0)
                                    <button type="button" 
                                        onclick="openModalBayarSopirRental()"
                                        class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold rounded-lg shadow-md hover:shadow-lg transition-all">
                                        <i class="fa fa-money-bill-wave"></i>
                                        Operasional Sopir
                                    </button>
                                @endif
                                
                                {{-- Button Tampilkan Bukti Operasional Sopir --}}
                                @if($rental->status_sopir === 'lunas' && $rental->bukti_tf_sopir)
                                    <button type="button" 
                                        onclick="openModalBuktiOperasionalRental()"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-all">
                                        <i class="fa fa-file-alt"></i>
                                        Tampilkan Bukti
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- DATA SOPIR (READONLY) --}}
                        @if($rental->sopir)
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-100 px-6 py-4">
                                <p class="text-xs font-bold text-gray-700 mb-3 flex items-center gap-2">
                                    <i class="fa fa-user-circle text-blue-500"></i> 
                                    Informasi Sopir
                                </p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                        <p class="text-xs text-gray-500 mb-0.5">Nama Sopir</p>
                                        <p class="text-sm font-bold text-gray-800">{{ $rental->sopir->nama }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                        <p class="text-xs text-gray-500 mb-0.5">No. Telepon</p>
                                        <p class="text-sm font-bold text-gray-800">{{ $rental->sopir->no_telepon ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                        <p class="text-xs text-gray-500 mb-0.5">Alamat</p>
                                        <p class="text-sm font-bold text-gray-800">{{ Str::limit($rental->sopir->alamat ?? '-', 30) }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                        <p class="text-xs text-gray-500 mb-0.5">Nama Bank</p>
                                        <p class="text-sm font-bold text-gray-800">{{ $rental->sopir->nama_bank ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                        <p class="text-xs text-gray-500 mb-0.5">No. Rekening</p>
                                        <p class="text-sm font-bold text-gray-800">{{ $rental->sopir->no_rekening ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                        <p class="text-xs text-gray-500 mb-0.5">Status Kerja</p>
                                        <p class="text-sm font-bold {{ $rental->sopir->status_aktif === 'aktif' ? 'text-green-600' : 'text-gray-600' }}">
                                            {{ ucfirst($rental->sopir->status_aktif ?? 'tidak aktif') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- CEK APAKAH SUDAH LUNAS (READ-ONLY) ATAU MASIH BISA EDIT --}}
                        {{-- Define variable untuk hide/show biaya sopir (untuk bulanan/tahunan exclude) --}}
                        @php
                            // Note: $sisaTagihan sudah dihitung di bagian atas (sebelum section Biaya Sopir)
                            
                            $isBulananTahunan = $rental->durasi_bulan || $rental->durasi_tahun;
                            $isExclude = $rental->status_pembookingan === 'exclude';
                            $shouldHideBiayaSopir = $isBulananTahunan && $isExclude;
                        @endphp
                        
                        @if($rental->status_sopir === 'lunas')
                            {{-- MODE READ-ONLY: DATA SUDAH TERSIMPAN --}}
                            <div class="p-6 space-y-4" id="biayaSopirReadOnly">
                                
                                {{-- Display Readonly: Tujuan & Alamat --}}
                                @if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan)
                                    <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-4 space-y-3">
                                        <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                                            <i class="fa fa-map-marked-alt text-amber-600"></i> 
                                            Informasi Perjalanan
                                        </p>
                                        
                                        @if($rental->tujuan_perjalanan)
                                            <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                <p class="text-xs text-gray-500 mb-0.5">Tujuan Perjalanan</p>
                                                <p class="text-sm font-bold text-gray-800">
                                                    {{ $rental->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota' }}
                                                </p>
                                            </div>
                                        @endif
                                        
                                        @if($rental->alamat_pengantaran)
                                            <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                <p class="text-xs text-gray-500 mb-0.5">Alamat Pengantaran</p>
                                                <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_pengantaran }}</p>
                                            </div>
                                        @endif
                                        
                                        @if($rental->alamat_penjemputan)
                                            <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                <p class="text-xs text-gray-500 mb-0.5">Alamat Penjemputan</p>
                                                <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_penjemputan }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                {{-- Data Biaya Sopir (Read-Only) --}}
                                {{-- HIDE untuk rental bulanan/tahunan dengan status exclude --}}
                                
                                @if(!$shouldHideBiayaSopir)
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    
                                    {{-- Tarif Sopir --}}
                                    @if($rental->tarif_sopir)
                                        <div class="bg-gradient-to-br from-teal-50 to-cyan-50 border border-teal-200 rounded-xl px-4 py-3">
                                            <div class="flex items-center gap-2 mb-2">
                                                <i class="fa fa-user-tie text-teal-500"></i>
                                                <p class="text-xs font-semibold text-teal-600">Tarif Sopir</p>
                                            </div>
                                            <p class="text-base font-black text-gray-800">Rp {{ number_format($rental->tarif_sopir, 0, ',', '.') }}</p>
                                        </div>
                                    @endif
                                    
                                    @if($rental->zona)
                                        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 border border-indigo-200 rounded-xl px-4 py-3">
                                            <div class="flex items-center gap-2 mb-2">
                                                <i class="fa fa-map-marked-alt text-indigo-500"></i>
                                                <p class="text-xs font-semibold text-indigo-600">Zona</p>
                                            </div>
                                            <p class="text-sm font-bold text-gray-800">{{ $rental->zona }}</p>
                                        </div>
                                    @endif
                                    
                                    <div class="bg-gradient-to-br from-pink-50 to-rose-50 border border-pink-200 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <i class="fa fa-tags text-pink-500"></i>
                                            <p class="text-xs font-semibold text-pink-600">Harga Zona</p>
                                        </div>
                                        <p class="text-base font-black text-gray-800">Rp {{ number_format($rental->harga_zona ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                    
                                    {{-- Akomodasi --}}
                                    @if($rental->akomodasi)
                                        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 border border-purple-200 rounded-xl px-4 py-3">
                                            <div class="flex items-center gap-2 mb-2">
                                                <i class="fa fa-bed text-purple-500"></i>
                                                <p class="text-xs font-semibold text-purple-600">Akomodasi</p>
                                            </div>
                                            <p class="text-base font-black text-gray-800">Rp {{ number_format($rental->akomodasi, 0, ',', '.') }}</p>
                                        </div>
                                    @endif
                                    
                                    <div class="bg-gradient-to-br from-red-50 to-orange-50 border border-red-200 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <i class="fa fa-gas-pump text-red-500"></i>
                                            <p class="text-xs font-semibold text-red-600">Bensin</p>
                                        </div>
                                        <p class="text-base font-black text-gray-800">Rp {{ number_format($rental->biaya_bensin ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                    
                                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-200 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <i class="fa fa-road text-blue-500"></i>
                                            <p class="text-xs font-semibold text-blue-600">Tol</p>
                                        </div>
                                        <p class="text-base font-black text-gray-800">Rp {{ number_format($rental->biaya_toll ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                    
                                    <div class="bg-gradient-to-br from-purple-50 to-violet-50 border border-purple-200 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <i class="fa fa-parking text-purple-500"></i>
                                            <p class="text-xs font-semibold text-purple-600">Parkir</p>
                                        </div>
                                        <p class="text-base font-black text-gray-800">Rp {{ number_format($rental->biaya_parkir ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                    
                                    <div class="bg-gradient-to-br from-amber-50 to-yellow-50 border border-amber-200 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <i class="fa fa-utensils text-amber-500"></i>
                                            <p class="text-xs font-semibold text-amber-600">Uang Makan</p>
                                        </div>
                                        <p class="text-base font-black text-gray-800">Rp {{ number_format($rental->uang_makan ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                    
                                </div>

                                {{-- Total Biaya Sopir (Read-Only) --}}
                                <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-xl px-5 py-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                                <i class="fa fa-lock text-green-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="text-xs text-green-600 font-semibold mb-0.5 flex items-center gap-2">
                                                    <i class="fa fa-check-circle"></i> Total Biaya Sopir (Tersimpan)
                                                </p>
                                                <p class="text-xs text-gray-500">Tarif Sopir + Zona + Akomodasi + Bensin + Tol + Parkir + Uang Makan</p>
                                            </div>
                                        </div>
                                        <p class="text-3xl font-black text-green-700">Rp {{ number_format($rental->total_biaya_sopir ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                
                                {{-- Tombol Edit - Selalu muncul untuk HARIAN, hidden jika rental sudah SELESAI --}}
                                @if($rental->tipe_rental === 'harian' && !in_array($rental->status_pembayaran, ['selesai', 'completed']))
                                    <div class="pt-2">
                                        <button type="button" onclick="toggleEditBiayaSopir()" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                            <i class="fa fa-edit text-lg"></i>
                                            <span>Edit Data Biaya Sopir</span>
                                        </button>
                                    </div>
                                @endif
                                @else
                                    {{-- Pesan untuk rental bulanan/tahunan exclude --}}
                                    <div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                <i class="fa fa-info-circle text-amber-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-amber-800 mb-1">
                                                    Status Pembookingan: <span class="text-amber-700">EXCLUDE</span>
                                                </p>
                                                <p class="text-xs text-gray-600">
                                                    Untuk rental <strong>{{ $rental->durasi_bulan ? 'BULANAN' : 'TAHUNAN' }}</strong> dengan status <strong>Exclude</strong>, 
                                                    detail biaya sopir tidak ditampilkan karena sifatnya hanya untuk laporan internal.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </div>

                            {{-- FORM EDIT MODE (HIDDEN BY DEFAULT) --}}
                            <div class="p-6 space-y-4" id="biayaSopirEditForm" style="display: none;">
                                <form action="{{ route('rental.updateBiayaSopir', $rental->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf

                                    {{-- ✅ READONLY DISPLAY: Karakteristik Sopir (Tujuan & Alamat) --}}
                                    @if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan)
                                        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-4 space-y-3">
                                            <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                                                <i class="fa fa-map-marked-alt text-amber-600"></i> 
                                                Karakteristik Sopir
                                            </p>
                                            
                                            @if($rental->tujuan_perjalanan)
                                                <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                    <p class="text-xs text-gray-500 mb-0.5">Tujuan Perjalanan</p>
                                                    <p class="text-sm font-bold text-gray-800">
                                                        {{ $rental->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota' }}
                                                    </p>
                                                </div>
                                            @endif
                                            
                                            @if($rental->alamat_pengantaran)
                                                <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                    <p class="text-xs text-gray-500 mb-0.5">Alamat Pengantaran</p>
                                                    <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_pengantaran }}</p>
                                                </div>
                                            @endif
                                            
                                            @if($rental->alamat_penjemputan)
                                                <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                    <p class="text-xs text-gray-500 mb-0.5">Alamat Penjemputan</p>
                                                    <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_penjemputan }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Grid Input Fields --}}
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        {{-- Tarif Sopir --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-user-tie text-teal-500"></i> Tarif Sopir (Rp/hari)
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="tarif_sopir" 
                                                    value="{{ old('tarif_sopir', $rental->tarif_sopir ?? ($rental->sopir->tarif ?? 0)) }}" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                        </div>
                                        
                                        {{-- Zona --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-map-marked-alt text-indigo-500"></i> Zona
                                            </label>
                                            <input type="text" name="zona" value="{{ old('zona', $rental->zona) }}" 
                                                placeholder="Contoh: Jakarta Pusat"
                                                class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl px-4 py-2.5 text-sm bg-white transition-all">
                                        </div>
                                        
                                        {{-- Harga Zona --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-tags text-pink-500"></i> Harga Zona
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="harga_zona" value="{{ old('harga_zona', $rental->harga_zona ?? 0) }}" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                        </div>
                                        
                                        {{-- Akomodasi --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-bed text-purple-500"></i> Akomodasi
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="harga_akomodasi" id="input_harga_akomodasi" 
                                                    value="{{ old('harga_akomodasi', $rental->harga_akomodasi ?? 0) }}" 
                                                    placeholder="0"
                                                    class="akomodasi-input w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all"
                                                    min="0"
                                                    step="1">
                                            </div>
                                        </div>
                                        
                                        {{-- Bensin --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-gas-pump text-red-500"></i> Bensin
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="biaya_bensin" value="{{ old('biaya_bensin', $rental->biaya_bensin ?? 0) }}" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                        </div>

                                        {{-- Tol --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-road text-blue-500"></i> Tol
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="biaya_toll" value="{{ old('biaya_toll', $rental->biaya_toll ?? 0) }}" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                        </div>

                                        {{-- Parkir --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-parking text-purple-500"></i> Parkir
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="biaya_parkir" value="{{ old('biaya_parkir', $rental->biaya_parkir ?? 0) }}" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                        </div>

                                        {{-- Uang Makan --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-utensils text-amber-500"></i> Uang Makan
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="uang_makan" value="{{ old('uang_makan', $rental->uang_makan ?? 0) }}" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Buttons: Simpan & Batal --}}
                                    <div class="flex gap-3 pt-2">
                                        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-cyan-600 hover:from-teal-700 hover:to-cyan-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                            <i class="fa fa-save"></i> Simpan Perubahan
                                        </button>
                                        <button type="button" onclick="toggleEditBiayaSopir()" class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                            <i class="fa fa-times"></i> Batal
                                        </button>
                                    </div>
                                </form>
                            </div>

                            {{-- JavaScript untuk Toggle Edit --}}
                            <script>
                                function toggleEditBiayaSopir() {
                                    const readOnly = document.getElementById('biayaSopirReadOnly');
                                    const editForm = document.getElementById('biayaSopirEditForm');
                                    
                                    if (readOnly.style.display === 'none') {
                                        readOnly.style.display = 'block';
                                        editForm.style.display = 'none';
                                    } else {
                                        readOnly.style.display = 'none';
                                        editForm.style.display = 'block';
                                    }
                                }
                            </script>

                        @else
                            {{-- MODE EDIT: FORM MASIH BISA DIISI --}}
                            {{-- HIDE form edit untuk rental bulanan/tahunan exclude --}}
                            @if($shouldHideBiayaSopir)
                                <div class="p-6">
                                    <div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                <i class="fa fa-info-circle text-amber-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-amber-800 mb-1">
                                                    Status Pembookingan: <span class="text-amber-700">EXCLUDE</span>
                                                </p>
                                                <p class="text-xs text-gray-600">
                                                    Untuk rental <strong>{{ $rental->durasi_bulan ? 'BULANAN' : 'TAHUNAN' }}</strong> dengan status <strong>Exclude</strong>, 
                                                    form biaya sopir tidak dapat diisi karena sifatnya hanya untuk laporan internal.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                            {{-- RENTAL BULANAN/TAHUNAN: Tampilkan Tombol Laporan Booking --}}
                            @if(in_array($rental->tipe_rental, ['bulanan', 'tahunan']))
                                {{-- SEBELUM FORM: TAMPILKAN DATA READONLY TARIF SOPIR & AKOMODASI --}}
                                @if($rental->tarif_sopir || $rental->akomodasi)
                                    <div class="bg-white border-2 border-green-200 rounded-xl p-5 m-6 mb-4">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                                    <i class="fa fa-check-circle text-green-600 text-xl"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-green-800">Data Biaya Sopir Tersimpan</p>
                                                    <p class="text-xs text-gray-600">Biaya sopir sudah tercatat dan tidak dapat diubah</p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ✅ Display Karakteristik Sopir (Tujuan & Alamat) --}}
                                        @if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan)
                                            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-4 mb-4 space-y-3">
                                                <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                                                    <i class="fa fa-map-marked-alt text-amber-600"></i> 
                                                    Karakteristik Sopir
                                                </p>
                                                
                                                @if($rental->tujuan_perjalanan)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Tujuan Perjalanan</p>
                                                        <p class="text-sm font-bold text-gray-800">
                                                            {{ $rental->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota' }}
                                                        </p>
                                                    </div>
                                                @endif
                                                
                                                @if($rental->alamat_pengantaran)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Alamat Pengantaran</p>
                                                        <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_pengantaran }}</p>
                                                    </div>
                                                @endif
                                                
                                                @if($rental->alamat_penjemputan)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Alamat Penjemputan</p>
                                                        <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_penjemputan }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            @if($rental->tarif_sopir)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Tarif Sopir</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->tarif_sopir, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->zona)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Zona</p>
                                                    <p class="text-sm font-bold text-gray-800">{{ $rental->zona }}</p>
                                                </div>
                                            @endif
                                            @if($rental->harga_zona)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Harga Zona</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->harga_zona, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->harga_akomodasi)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Akomodasi</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->harga_akomodasi, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->biaya_bensin)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Bensin</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->biaya_bensin, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->biaya_toll)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Tol</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->biaya_toll, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->biaya_parkir)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Parkir</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->biaya_parkir, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->uang_makan)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Uang Makan</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->uang_makan, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                        </div>

                                        @if($rental->total_biaya_sopir)
                                            <div class="mt-4 pt-4 border-t-2 border-dashed border-green-200">
                                                <div class="bg-gradient-to-r from-green-100 to-emerald-100 rounded-xl px-5 py-4">
                                                    <div class="flex items-center justify-between">
                                                        <p class="text-sm font-bold text-green-800">Total Biaya Sopir</p>
                                                        <p class="text-2xl font-black text-green-700">Rp {{ number_format($rental->total_biaya_sopir, 0, ',', '.') }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                <div class="p-8 text-center">
                                    <div class="max-w-md mx-auto">
                                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="fa fa-clipboard-list text-blue-600 text-3xl"></i>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-800 mb-2">Laporan Booking</h3>
                                        <p class="text-sm text-gray-600 mb-6">
                                            Untuk rental bulanan/tahunan, kelola biaya sopir melalui sistem laporan booking.
                                            Klik tombol di bawah untuk menambah dan melihat laporan.
                                        </p>
                                        <a href="{{ route('rental.laporan-booking', ['rentalId' => $rental->id, 'mode' => 'single']) }}" 
                                           class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-8 py-4 rounded-xl text-base font-bold shadow-lg hover:shadow-xl transition-all">
                                            <i class="fa fa-clipboard-list text-xl"></i>
                                            <span>Kelola Laporan Booking</span>
                                            <i class="fa fa-arrow-right text-sm"></i>
                                        </a>
                                    </div>
                                </div>
                            @else
                            {{-- RENTAL HARIAN: Tampilkan Form Biaya Sopir --}}
                            
                            {{-- SEBELUM FORM: TAMPILKAN DATA READONLY LENGKAP --}}
                            @if($rental->tarif_sopir || $rental->harga_akomodasi || $rental->total_biaya_sopir)
                                <div class="p-6 bg-gradient-to-br from-green-50 to-emerald-50">
                                    <div class="bg-white border-2 border-green-200 rounded-xl p-5 mb-4">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                                    <i class="fa fa-check-circle text-green-600 text-xl"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-green-800">Data Biaya Sopir Tersimpan</p>
                                                    <p class="text-xs text-gray-600">Biaya sopir sudah tercatat dan tidak dapat diubah</p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ✅ Display Karakteristik Sopir (Tujuan & Alamat) --}}
                                        @if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan)
                                            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-4 mb-4 space-y-3">
                                                <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                                                    <i class="fa fa-map-marked-alt text-amber-600"></i> 
                                                    Karakteristik Sopir
                                                </p>
                                                
                                                @if($rental->tujuan_perjalanan)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Tujuan Perjalanan</p>
                                                        <p class="text-sm font-bold text-gray-800">
                                                            {{ $rental->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota' }}
                                                        </p>
                                                    </div>
                                                @endif
                                                
                                                @if($rental->alamat_pengantaran)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Alamat Pengantaran</p>
                                                        <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_pengantaran }}</p>
                                                    </div>
                                                @endif
                                                
                                                @if($rental->alamat_penjemputan)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Alamat Penjemputan</p>
                                                        <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_penjemputan }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            @if($rental->tarif_sopir)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Tarif Sopir</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->tarif_sopir, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->zona)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Zona</p>
                                                    <p class="text-sm font-bold text-gray-800">{{ $rental->zona }}</p>
                                                </div>
                                            @endif
                                            @if($rental->harga_zona)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Harga Zona</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->harga_zona, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->harga_akomodasi)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Akomodasi</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->harga_akomodasi, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->biaya_bensin)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Bensin</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->biaya_bensin, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->biaya_toll)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Tol</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->biaya_toll, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->biaya_parkir)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Parkir</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->biaya_parkir, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                            @if($rental->uang_makan)
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Uang Makan</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($rental->uang_makan, 0, ',', '.') }}</p>
                                                </div>
                                            @endif
                                        </div>

                                        @if($rental->total_biaya_sopir)
                                            <div class="mt-4 pt-4 border-t-2 border-dashed border-green-200">
                                                <div class="bg-gradient-to-r from-green-100 to-emerald-100 rounded-xl px-5 py-4">
                                                    <div class="flex items-center justify-between">
                                                        <p class="text-sm font-bold text-green-800">Total Biaya Sopir</p>
                                                        <p class="text-2xl font-black text-green-700">Rp {{ number_format($rental->total_biaya_sopir, 0, ',', '.') }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                {{-- ✅ FORM INPUT: Belum ada data biaya sopir --}}
                                <div class="p-6 space-y-4">
                                    <form action="{{ route('rental.updateBiayaSopir', $rental->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                        @csrf

                                        {{-- ✅ READONLY DISPLAY: Informasi Perjalanan --}}
                                        @if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan)
                                            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-4 space-y-3">
                                                <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                                                    <i class="fa fa-map-marked-alt text-amber-600"></i> 
                                                    Informasi Perjalanan
                                                </p>
                                                
                                                @if($rental->tujuan_perjalanan)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Tujuan Perjalanan</p>
                                                        <p class="text-sm font-bold text-gray-800">
                                                            {{ $rental->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota' }}
                                                        </p>
                                                    </div>
                                                @endif
                                                
                                                @if($rental->alamat_pengantaran)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Alamat Pengantaran</p>
                                                        <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_pengantaran }}</p>
                                                    </div>
                                                @endif
                                                
                                                @if($rental->alamat_penjemputan)
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Alamat Penjemputan</p>
                                                        <p class="text-sm font-bold text-gray-800">{{ $rental->alamat_penjemputan }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        {{-- Grid Input Fields --}}
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            {{-- Tarif Sopir --}}
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-user-tie text-teal-500"></i> Tarif Sopir (Rp/hari)
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="tarif_sopir" value="0" placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>
                                            
                                            {{-- Zona --}}
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-map-marked-alt text-indigo-500"></i> Zona
                                                </label>
                                                <input type="text" name="zona" placeholder="Contoh: Jakarta Pusat"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl px-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                            
                                            {{-- Harga Zona --}}
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-tags text-pink-500"></i> Harga Zona
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="harga_zona" value="0" placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>
                                            
                                            {{-- Akomodasi --}}
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-bed text-purple-500"></i> Akomodasi
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="harga_akomodasi" value="0" placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>
                                            
                                            {{-- Bensin --}}
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-gas-pump text-red-500"></i> Bensin
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="biaya_bensin" value="0" placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>

                                            {{-- Tol --}}
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-road text-blue-500"></i> Tol
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="biaya_toll" value="0" placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>

                                            {{-- Parkir --}}
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-parking text-purple-500"></i> Parkir
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="biaya_parkir" value="0" placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>

                                            {{-- Uang Makan --}}
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-utensils text-amber-500"></i> Uang Makan
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="uang_makan" value="0" placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Buttons: Simpan --}}
                                        <div class="flex gap-3 pt-2">
                                            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-cyan-600 hover:from-teal-700 hover:to-cyan-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                                <i class="fa fa-save"></i> Simpan Data Biaya Sopir
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                            
                        @endif {{-- End Harian form / Bulanan-Tahunan button --}}
                        @endif {{-- End hide form untuk bulanan/tahunan exclude --}}
                        @endif {{-- Close @else from line 551 (status_sopir lunas vs MODE EDIT) --}}
                        
                        {{-- Display Lampiran Sopir --}}
                        @php
                            $lampiranSopirArray = null;
                            
                            if (!empty($rental->lampiran_sopir)) {
                                if (is_string($rental->lampiran_sopir)) {
                                    $lampiranSopirArray = json_decode($rental->lampiran_sopir, true);
                                } elseif (is_array($rental->lampiran_sopir)) {
                                    $lampiranSopirArray = $rental->lampiran_sopir;
                                }
                            }
                            
                            $hasLampiranSopir = is_array($lampiranSopirArray) && count($lampiranSopirArray) > 0;
                        @endphp

                        @if ($hasLampiranSopir)
                            <div class="border-t border-gray-100 px-6 py-4 bg-gray-50 hidden">
                                <p class="text-xs font-bold text-gray-700 mb-3 flex items-center gap-2">
                                    <i class="fa fa-paperclip text-teal-500"></i> 
                                    Lampiran Bukti ({{ count($lampiranSopirArray) }} file)
                                </p>
                                <ul class="space-y-2">
                                    @foreach ($lampiranSopirArray as $index => $fileData)
                                        @php
                                            if (empty($fileData)) continue;
                                            
                                            if (is_string($fileData)) {
                                                $filePath = $fileData;
                                                $displayName = basename($filePath);
                                            } else {
                                                $filePath = $fileData['path'] ?? '';
                                                $displayName = $fileData['name'] ?? basename($filePath);
                                            }
                                            
                                            if (empty($filePath)) continue;
                                            
                                            $fileExt = strtolower(pathinfo($displayName, PATHINFO_EXTENSION));
                                            $isPdf = $fileExt === 'pdf';
                                            $isImage = in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                            $fileExists = file_exists(public_path($filePath));
                                        @endphp
                                        
                                        <li class="flex items-center gap-2">
                                            <i class="fa {{ $isPdf ? 'fa-file-pdf text-red-500' : ($isImage ? 'fa-file-image text-blue-500' : 'fa-file text-gray-500') }} text-sm"></i>
                                            
                                            @if($fileExists)
                                                <a href="{{ asset($filePath) }}" 
                                                   target="_blank" 
                                                   class="text-sm text-blue-600 hover:text-blue-700 hover:underline transition-colors">
                                                    {{ $displayName }}
                                                </a>
                                                <span class="text-xs text-gray-400">({{ strtoupper($fileExt) }})</span>
                                            @else
                                                <span class="text-sm text-gray-400 line-through">{{ $displayName }}</span>
                                                <span class="text-xs text-red-500">(File tidak ditemukan)</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif {{-- Close @else from line 1008 (MODE EDIT) --}}
                        
                    </div>
                @endif {{-- Close @if($rental->status_kunci === 'dengan_sopir') from line 438 --}}

                {{-- ═══════════ MODAL BUKTI OPERASIONAL SOPIR ═══════════ --}}
                @if($rental->status_sopir === 'lunas' && $rental->bukti_tf_sopir)
                    <div id="modalBuktiOperasionalRental" class="fixed inset-0 bg-black bg-opacity-60 hidden z-50 flex items-center justify-center p-4">
                        <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden">
                            {{-- Modal Header --}}
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 flex items-center justify-between">
                                <div class="flex items-center gap-3 text-white">
                                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                        <i class="fa fa-file-invoice text-2xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold">Bukti Transfer Operasional Sopir</h3>
                                        <p class="text-sm opacity-90 mt-0.5">
                                            <i class="fa fa-car mr-1"></i>{{ $rental->kendaraan->no_pol ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                                <button onclick="closeModalBuktiOperasionalRental()" class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-2.5 transition-all duration-200">
                                    <i class="fa fa-times text-2xl"></i>
                                </button>
                            </div>

                            {{-- Modal Body --}}
                            <div class="overflow-y-auto max-h-[calc(90vh-200px)] p-6">
                                @php
                                    $buktFiles = is_array($rental->bukti_tf_sopir) 
                                        ? $rental->bukti_tf_sopir 
                                        : explode(',', $rental->bukti_tf_sopir);
                                    $buktFiles = array_filter(array_map('trim', $buktFiles));
                                @endphp
                                
                                @if(count($buktFiles) > 0)
                                    <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-4 mb-5">
                                        <div class="flex items-center gap-2 text-blue-800 mb-1">
                                            <i class="fa fa-info-circle"></i>
                                            <span class="font-semibold text-sm">Total Dokumen: {{ count($buktFiles) }} file</span>
                                        </div>
                                        <p class="text-xs text-blue-600">Klik pada dokumen untuk melihat file dalam tab baru</p>
                                    </div>

                                    <div class="space-y-3">
                                        @foreach($buktFiles as $index => $file)
                                            @php
                                                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                $isPdf = $extension === 'pdf';
                                            @endphp
                                            
                                            <a href="{{ asset('storage/bukti_pembayaran/' . $file) }}" 
                                               target="_blank" 
                                               class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-gray-100 hover:from-blue-50 hover:to-indigo-50 border-2 border-gray-200 hover:border-blue-400 rounded-xl transition-all duration-200 group shadow-sm hover:shadow-md">
                                                
                                                {{-- Number Badge --}}
                                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 group-hover:from-blue-600 group-hover:to-indigo-700 rounded-lg flex items-center justify-center shadow-md">
                                                    <span class="text-white font-bold text-lg">{{ $index + 1 }}</span>
                                                </div>
                                                
                                                {{-- File Icon & Info --}}
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center gap-2 mb-1">
                                                        @if($isImage)
                                                            <i class="fa fa-image text-green-600 text-lg"></i>
                                                            <span class="text-xs font-semibold text-green-700 bg-green-100 px-2 py-0.5 rounded">Gambar</span>
                                                        @elseif($isPdf)
                                                            <i class="fa fa-file-pdf text-red-600 text-lg"></i>
                                                            <span class="text-xs font-semibold text-red-700 bg-red-100 px-2 py-0.5 rounded">PDF</span>
                                                        @else
                                                            <i class="fa fa-file text-gray-600 text-lg"></i>
                                                            <span class="text-xs font-semibold text-gray-700 bg-gray-100 px-2 py-0.5 rounded">File</span>
                                                        @endif
                                                    </div>
                                                    <p class="text-sm font-medium text-gray-800 group-hover:text-blue-700 truncate">
                                                        {{ basename($file) }}
                                                    </p>
                                                    <p class="text-xs text-gray-500 mt-0.5">{{ strtoupper($extension) }} Document</p>
                                                </div>
                                                
                                                {{-- Action Icon --}}
                                                <div class="flex-shrink-0">
                                                    <div class="w-10 h-10 bg-blue-100 group-hover:bg-blue-500 rounded-lg flex items-center justify-center transition-all duration-200">
                                                        <i class="fa fa-external-link-alt text-blue-600 group-hover:text-white transition-colors duration-200"></i>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-12">
                                        <i class="fa fa-folder-open text-gray-300 text-6xl mb-4"></i>
                                        <p class="text-gray-500 font-medium">Tidak ada dokumen</p>
                                    </div>
                                @endif
                            </div>

                            {{-- Modal Footer --}}
                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 flex justify-between items-center border-t-2 border-gray-200">
                                <p class="text-xs text-gray-600">
                                    <i class="fa fa-shield-alt text-blue-600 mr-1"></i>
                                    Dokumen ini bersifat rahasia dan hanya untuk keperluan internal
                                </p>
                                <button onclick="closeModalBuktiOperasionalRental()" class="bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white px-6 py-2.5 rounded-lg font-bold transition-all duration-200 shadow-md hover:shadow-lg">
                                    <i class="fa fa-times mr-2"></i>Tutup
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                        function openModalBuktiOperasionalRental() {
                            document.getElementById('modalBuktiOperasionalRental').classList.remove('hidden');
                            document.body.style.overflow = 'hidden';
                        }

                        function closeModalBuktiOperasionalRental() {
                            document.getElementById('modalBuktiOperasionalRental').classList.add('hidden');
                            document.body.style.overflow = 'auto';
                        }

                        // Close modal when clicking outside
                        document.getElementById('modalBuktiOperasionalRental')?.addEventListener('click', function(e) {
                            if (e.target === this) {
                                closeModalBuktiOperasionalRental();
                            }
                        });

                        // Close modal with ESC key
                        document.addEventListener('keydown', function(e) {
                            if (e.key === 'Escape') {
                                closeModalBuktiOperasionalRental();
                            }
                        });
                    </script>
                @endif

                {{-- TIMELINE STATUS --}}
                <div class="section-card">
                    <div class="section-header">
                        <div class="flex items-center gap-3">
                            <div class="section-icon bg-purple-100 text-purple-600">
                                <i class="fa fa-history"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-800 text-sm">Alur Status Rental</h2>
                                <p class="text-xs text-gray-400">Progres tahapan transaksi</p>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-5">
                        @php
                            $steps = [
                                [
                                    'key' => 'Pending',
                                    'label' => 'Pending',
                                    'desc' => 'Rental baru masuk, menunggu pembayaran',
                                    'color' => 'gray',
                                    'icon' => 'fa-hourglass-half',
                                ],
                                [
                                    'key' => 'booking',
                                    'label' => 'Booking',
                                    'desc' => 'Pembayaran dikonfirmasi, kendaraan dipesan',
                                    'color' => 'blue',
                                    'icon' => 'fa-calendar-check',
                                ],
                                [
                                    'key' => 'aktif',
                                    'label' => 'Aktif',
                                    'desc' => 'Kendaraan sedang digunakan',
                                    'color' => 'green',
                                    'icon' => 'fa-car',
                                ],
                                [
                                    'key' => 'selesai',
                                    'label' => 'Selesai',
                                    'desc' => 'Rental telah selesai',
                                    'color' => 'purple',
                                    'icon' => 'fa-flag-checkered',
                                ],
                            ];
                            $order = ['Pending' => 0, 'booking' => 1, 'aktif' => 2, 'selesai' => 3, 'batal' => -1];
                            $currentIdx = $order[$rental->status] ?? -1;

                            $colorMap = [
                                'gray' => [
                                    'bg' => 'bg-gray-100',
                                    'text' => 'text-gray-500',
                                    'dot' => 'bg-gray-400',
                                    'ring' => 'ring-gray-200',
                                ],
                                'blue' => [
                                    'bg' => 'bg-blue-100',
                                    'text' => 'text-blue-600',
                                    'dot' => 'bg-blue-500',
                                    'ring' => 'ring-blue-200',
                                ],
                                'green' => [
                                    'bg' => 'bg-green-100',
                                    'text' => 'text-green-600',
                                    'dot' => 'bg-green-500',
                                    'ring' => 'ring-green-200',
                                ],
                                'purple' => [
                                    'bg' => 'bg-purple-100',
                                    'text' => 'text-purple-600',
                                    'dot' => 'bg-purple-500',
                                    'ring' => 'ring-purple-200',
                                ],
                            ];
                        @endphp

                        @if ($rental->status == 'batal')
                            <div
                                class="flex items-center gap-3 bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl">
                                <i class="fa fa-times-circle text-lg"></i>
                                <div>
                                    <p class="text-sm font-bold">Rental Dibatalkan</p>
                                    <p class="text-xs text-red-400 mt-0.5">Transaksi ini telah dibatalkan dan tidak dapat
                                        dilanjutkan.</p>
                                </div>
                            </div>
                        @else
                            <div class="flex items-start gap-0 overflow-x-auto pb-2">
                                @foreach ($steps as $idx => $step)
                                    @php
                                        $c = $colorMap[$step['color']];
                                        $done = $idx < $currentIdx;
                                        $active = $idx == $currentIdx;
                                        $future = $idx > $currentIdx;
                                    @endphp
                                    <div class="flex-1 min-w-[120px] flex flex-col items-center text-center relative">
                                        {{-- connector line left --}}
                                        @if ($idx > 0)
                                            <div
                                                class="absolute top-4 left-0 w-1/2 h-0.5
                                        {{ $done || $active ? 'bg-green-300' : 'bg-gray-200' }}">
                                            </div>
                                        @endif
                                        {{-- connector line right --}}
                                        @if ($idx < count($steps) - 1)
                                            <div
                                                class="absolute top-4 right-0 w-1/2 h-0.5
                                        {{ $done ? 'bg-green-300' : 'bg-gray-200' }}">
                                            </div>
                                        @endif

                                        {{-- dot --}}
                                        <div
                                            class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center mb-2
                                    {{ $done ? 'bg-green-500' : ($active ? $c['bg'] . ' ring-2 ' . $c['ring'] : 'bg-gray-100') }}">
                                            @if ($done)
                                                <i class="fa fa-check text-white text-xs"></i>
                                            @else
                                                <i
                                                    class="fa {{ $step['icon'] }} text-xs {{ $active ? $c['text'] : 'text-gray-300' }}"></i>
                                            @endif
                                        </div>

                                        <p
                                            class="text-xs font-bold {{ $done ? 'text-green-600' : ($active ? $c['text'] : 'text-gray-300') }}">
                                            {{ $step['label'] }}
                                        </p>
                                        <p
                                            class="text-xs {{ $active ? 'text-gray-500' : 'text-gray-300' }} mt-0.5 px-1 leading-tight hidden sm:block">
                                            {{ $step['desc'] }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            </div> {{-- Close LEFT COLUMN lg:w-[65%] --}}

            {{-- ════════════════ RIGHT COLUMN ════════════════ --}}
            <div class="space-y-6">

                {{-- RINGKASAN BIAYA (EDITABLE) --}}
                <div class="section-card">
                    {{-- Note: $sisaTagihan sudah dihitung di bagian atas (section Biaya Sopir) --}}
                    
                    <div class="section-header">
                        <div class="flex items-center gap-3">
                            <div class="section-icon bg-green-100 text-green-600">
                                <i class="fa fa-wallet"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-800 text-sm">Ringkasan Biaya</h2>
                                <p class="text-xs text-gray-400">Klik "Edit" untuk mengubah biaya</p>
                            </div>
                        </div>
                        @php
                            // Deteksi tipe rental dari durasi
                            $isBulananTahunan = ($rental->durasi_tahun > 0) || ($rental->durasi_bulan > 0);
                        @endphp
                        {{-- Tombol Edit - HIDDEN untuk bulanan/tahunan dan jika pembayaran sudah LUNAS --}}
                        @if(!$isBulananTahunan && $sisaTagihan > 0)
                            <button type="button" onclick="toggleEditRingkasanBiaya()" id="btnEditRingkasan" class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors font-semibold">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                        @endif
                    </div>
                    
                    @php
                        // Hitung biaya sopir yang masuk ke ringkasan biaya
                        $biayaSopirDisplay = 0;
                        if ($rental->status_kunci === 'dengan_sopir') {
                            if ($rental->status_pembookingan === 'include') {
                                // INCLUDE: 6 komponen (TANPA tarif_sopir, karena dibayar terpisah via TF sopir)
                                $biayaSopirDisplay = ($rental->harga_zona ?? 0) + 
                                                    ($rental->harga_akomodasi ?? 0) + 
                                                    ($rental->biaya_bensin ?? 0) + 
                                                    ($rental->biaya_toll ?? 0) + 
                                                    ($rental->biaya_parkir ?? 0) + 
                                                    ($rental->uang_makan ?? 0);
                            } else {
                                // EXCLUDE (atau null/default): Hanya zona masuk
                                $biayaSopirDisplay = ($rental->harga_zona ?? 0);
                            }
                        }
                        
                        // Hitung PPN dan PPH untuk ringkasan
                        $subTotalSebelumPajak = $rental->biaya_dasar + $biayaSopirDisplay;
                        $ppnPct = floatval($rental->ppn ?? 0);
                        $pphPct = floatval($rental->pph ?? 0);
                        
                        // Kalkulasi PPN/PPH
                        $ppnNominal = round($subTotalSebelumPajak * $ppnPct / 100);
                        $afterPpn = $subTotalSebelumPajak + $ppnNominal;
                        $pphNominal = round($afterPpn * $pphPct / 100);
                        
                        // (sisaTagihan sudah dihitung di atas)
                    @endphp
                    
                    {{-- MODE READ-ONLY --}}
                    <div id="ringkasanReadOnly" class="px-5 py-4 space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
                            <span class="text-sm text-gray-500">
                                Biaya Kendaraan
                                @php
                                    // Hitung biaya per unit dan durasi
                                    $biayaPerUnit = 0;
                                    $durasiText = '';
                                    
                                    if ($rental->durasi_tahun > 0) {
                                        $biayaPerUnit = $rental->biaya_dasar / $rental->durasi_tahun;
                                        $durasiText = $rental->durasi_tahun . ' Tahun';
                                    } elseif ($rental->durasi_bulan > 0) {
                                        $biayaPerUnit = $rental->biaya_dasar / $rental->durasi_bulan;
                                        $durasiText = $rental->durasi_bulan . ' Bulan';
                                    } elseif ($rental->durasi_hari > 0) {
                                        $biayaPerUnit = $rental->biaya_dasar / $rental->durasi_hari;
                                        $durasiText = $rental->durasi_hari . ' Hari';
                                    } else {
                                        $biayaPerUnit = $rental->biaya_dasar;
                                        $durasiText = '1 Unit';
                                    }
                                @endphp
                                <span class="text-xs text-gray-400 font-normal ml-1">
                                    (Rp {{ number_format($biayaPerUnit, 0, ',', '.') }} x {{ $durasiText }})
                                </span>
                            </span>
                            <span class="text-sm font-semibold text-gray-800">Rp {{ number_format($rental->biaya_dasar) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
                            <span class="text-sm text-gray-500">
                                Biaya Driver
                                @if($rental->status_pembookingan === 'exclude')
                                    <span class="text-xs text-amber-600">(Zona)</span>
                                @endif
                            </span>
                            <span class="text-sm font-semibold {{ $biayaSopirDisplay > 0 ? 'text-orange-600' : 'text-gray-800' }}">
                                Rp {{ number_format($biayaSopirDisplay, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        {{-- PPN - Selalu ditampilkan untuk semua tipe rental --}}
                        <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100 bg-green-50 px-3 rounded-lg">
                            <span class="text-sm text-gray-500 flex items-center gap-2">
                                <i class="fa fa-plus-circle text-green-600"></i>
                                PPN ({{ number_format($ppnPct, 2) }}%)
                            </span>
                            <span class="text-sm font-semibold text-green-600">
                                + Rp {{ number_format($ppnNominal, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        {{-- PPH - Selalu ditampilkan untuk semua tipe rental --}}
                        <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100 bg-red-50 px-3 rounded-lg">
                            <span class="text-sm text-gray-500 flex items-center gap-2">
                                <i class="fa fa-minus-circle text-red-600"></i>
                                PPH ({{ number_format($pphPct, 2) }}%)
                            </span>
                            <span class="text-sm font-semibold text-red-600">
                                - Rp {{ number_format($pphNominal, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        {{-- INFO REKENING PPN (Editable - Hanya untuk tipe harian) --}}
                        {{-- Hidden untuk bulanan/tahunan, karena rekening di-manage per invoice --}}
                        @if($rental->tipe_rental === 'harian')
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 my-2">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fa fa-university text-blue-600 text-xs"></i>
                                            <h4 class="text-xs font-bold text-blue-700 uppercase">Rekening PPN</h4>
                                        </div>
                                        {{-- Tombol Edit - HIDDEN ketika sudah LUNAS --}}
                                        @if($sisaTagihan > 0)
                                            <button type="button" onclick="toggleEditRekeningPpn()" 
                                                class="text-xs px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                                                <i class="fa fa-edit"></i> Edit
                                            </button>
                                        @endif
                                    </div>
                                    
                                    {{-- READONLY VIEW --}}
                                    <div id="rekeningPpnReadonly" class="grid grid-cols-1 gap-2">
                                        <div class="flex justify-between items-center">
                                            <span class="text-xs text-gray-600">Nama Bank:</span>
                                            <span class="text-xs font-semibold text-gray-800">{{ $rental->nama_bank_ppn ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-xs text-gray-600">No. Rekening:</span>
                                            <span class="text-xs font-semibold text-gray-800">{{ $rental->no_rekening_ppn ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-xs text-gray-600">Nama Pemilik:</span>
                                            <span class="text-xs font-semibold text-gray-800">{{ $rental->nama_pemilik_ppn ?? '-' }}</span>
                                        </div>
                                    </div>
                                    
                                    {{-- EDIT FORM (Hidden by default) --}}
                                    <form id="formEditRekeningPpn" class="hidden" 
                                        action="{{ route('rental.updateRekeningPpn', $rental->id) }}" 
                                        method="POST">
                                        @csrf
                                        @method('PATCH')
                                        
                                        <div class="space-y-2">
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Bank</label>
                                                <input type="text" name="nama_bank_ppn" 
                                                    value="{{ $rental->nama_bank_ppn }}" 
                                                    placeholder="Contoh: BCA, Mandiri, BNI"
                                                    class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded px-2 py-1.5 text-xs">
                                            </div>
                                            
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">No. Rekening</label>
                                                <input type="text" name="no_rekening_ppn" 
                                                    value="{{ $rental->no_rekening_ppn }}" 
                                                    placeholder="Nomor rekening"
                                                    class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded px-2 py-1.5 text-xs">
                                            </div>
                                            
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Pemilik</label>
                                                <input type="text" name="nama_pemilik_ppn" 
                                                    value="{{ $rental->nama_pemilik_ppn }}" 
                                                    placeholder="Nama pemilik rekening"
                                                    class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded px-2 py-1.5 text-xs">
                                            </div>
                                            
                                            <div class="flex gap-2 pt-2">
                                                <button type="submit" 
                                                    class="flex-1 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold py-1.5 px-3 rounded transition">
                                                    <i class="fa fa-save"></i> Simpan
                                                </button>
                                                <button type="button" onclick="toggleEditRekeningPpn()" 
                                                    class="flex-1 bg-gray-400 hover:bg-gray-500 text-white text-xs font-semibold py-1.5 px-3 rounded transition">
                                                    <i class="fa fa-times"></i> Batal
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif

                        {{-- Pembayaran via Invoice (jika ada) --}}
                        @if(isset($totalInvoicePaymentsDisplay) && $totalInvoicePaymentsDisplay > 0)
                            <div class="py-2 border-b border-dashed border-gray-100">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm text-gray-500 font-semibold">
                                        <i class="fa fa-file-invoice text-blue-500"></i>
                                        Pembayaran via Invoice
                                    </span>
                                    <span class="text-sm font-semibold text-green-600">- Rp {{ number_format($totalInvoicePaymentsDisplay, 0, ',', '.') }}</span>
                                </div>
                                
                                {{-- Detail per Invoice (untuk kendaraan ini) --}}
                                @if(isset($invoicePaymentBreakdown) && count($invoicePaymentBreakdown) > 0)
                                    @foreach($invoicePaymentBreakdown as $idx => $payment)
                                        <div class="pl-4 mt-1">
                                            <div class="flex justify-between items-center">
                                                <span class="text-xs text-blue-600 flex items-center gap-1">
                                                    <i class="fa fa-file-invoice-dollar"></i>
                                                    {{ $payment['invoice_no'] }} ({{ $payment['vehicle_count'] }} unit) PPN {{ number_format($ppnPersen, 0) }}%, PPH {{ number_format($pphPersen, 0) }}%
                                                </span>
                                                <span class="text-xs font-medium text-blue-600">
                                                    Rp {{ number_format($payment['grand_total_paid'], 0, ',', '.') }}
                                                </span>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-0.5 italic">
                                                {{ $payment['vehicle_name'] ?? 'N/A' }}: Rp {{ number_format($payment['grand_total_paid'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @endif
                        
                        {{-- Total --}}
                        <div class="pt-2 rounded-xl bg-gradient-to-br from-green-50 to-emerald-50 px-4 py-3">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-bold text-gray-700">
                                        @if($isBulananTahunan)
                                            Total (untuk informasi)
                                        @else
                                            Total
                                        @endif
                                    </span>
                                    @php
                                        // Hitung total terbayar - jika lunas langsung (dari rental ATAU booking), pakai total biaya
                                        $isLunasRental = $rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas;
                                        $isLunasBooking = isset($booking) && $booking->jenis_pembayaran == 'lunas' && $booking->bukti_lunas;
                                        
                                        if ($isLunasRental || $isLunasBooking) {
                                            $totalTerbayar = $totalBiayaFinal;
                                        } else {
                                            $totalTerbayar = ($rental->nominal_dp ?? 0) + ($rental->nominal_pelunasan ?? 0) + ($totalInvoicePayments ?? 0);
                                        }
                                        $isLunas = $totalTerbayar >= $totalBiayaFinal;
                                    @endphp
                                    @if($isLunas)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-600 text-white text-xs font-bold rounded-full shadow-md">
                                            <i class="fa fa-check-circle"></i>
                                            <span>LUNAS</span>
                                        </span>
                                    @endif
                                </div>
                                <span class="text-2xl font-black text-green-600">Rp {{ number_format($totalBiayaFinal) }}</span>
                            </div>
                        </div>
                        
                        {{-- INFO: Patokan LUNAS untuk Bulanan/Tahunan --}}
                        @if($isBulananTahunan)
                            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mt-2">
                                <div class="flex items-start gap-2">
                                    <i class="fa fa-info-circle text-amber-600 mt-0.5"></i>
                                    <div class="text-xs text-amber-800">
                                        <strong>Catatan Rental Bulanan/Tahunan:</strong>
                                        <ul class="list-disc list-inside mt-1 space-y-0.5">
                                            <li>Patokan status <strong>LUNAS</strong> menggunakan <strong>Subtotal</strong> (tanpa pajak) = Rp {{ number_format($subTotalSebelumPajak, 0, ',', '.') }}</li>
                                            <li>PPN dan PPH di atas hanya untuk informasi/referensi</li>
                                            <li>Pembayaran dilakukan per periode via Invoice</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    {{-- MODE EDIT --}}
                    <form action="{{ route('rental.updateRingkasanBiaya', $rental->id) }}" method="POST" id="ringkasanEditForm" style="display: none;" class="px-5 py-4 space-y-4">
                        @csrf
                        
                        {{-- Info Banner --}}
                        <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                            <p class="text-xs text-blue-700">
                                <i class="fa fa-info-circle"></i> 
                                Total akan dihitung otomatis: <strong>Subtotal + PPN - PPH</strong>
                            </p>
                        </div>
                        
                        {{-- Biaya Kendaraan --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                <i class="fa fa-car text-blue-500"></i> Biaya Kendaraan
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                <input type="number" name="biaya_dasar" id="editBiayaDasar" value="{{ $rental->biaya_dasar }}" 
                                    required min="0"
                                    oninput="hitungUlangTotal()"
                                    class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-lg pl-12 pr-4 py-2.5 text-sm">
                            </div>
                        </div>
                        
                        {{-- Biaya Driver --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                <i class="fa fa-user-tie text-orange-500"></i> Biaya Driver
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                <input type="number" name="biaya_driver" id="editBiayaDriver" value="{{ $biayaSopirDisplay }}" 
                                    min="0"
                                    oninput="hitungUlangTotal()"
                                    class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-lg pl-12 pr-4 py-2.5 text-sm">
                            </div>
                        </div>
                        
                        {{-- PPN --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                <i class="fa fa-plus-circle text-green-500"></i> PPN (%)
                            </label>
                            <div class="relative">
                                <input type="number" name="ppn" id="editPPN" value="{{ $ppnPct }}" 
                                    min="0" max="100" step="0.01"
                                    oninput="hitungUlangTotal()"
                                    class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-lg px-4 py-2.5 text-sm pr-10">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">%</span>
                            </div>
                            <p class="text-xs text-green-600 mt-1" id="ppnNominalPreview">Nominal: Rp 0</p>
                        </div>
                        
                        {{-- PPH --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                <i class="fa fa-minus-circle text-red-500"></i> PPH (%)
                            </label>
                            <div class="relative">
                                <input type="number" name="pph" id="editPPH" value="{{ $pphPct }}" 
                                    min="0" max="100" step="0.01"
                                    oninput="hitungUlangTotal()"
                                    class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-lg px-4 py-2.5 text-sm pr-10">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">%</span>
                            </div>
                            <p class="text-xs text-red-600 mt-1" id="pphNominalPreview">Nominal: Rp 0</p>
                        </div>
                        
                        {{-- Divider: Rekening PPN --}}
                        <div class="border-t border-gray-200 pt-4">
                            <h4 class="text-xs font-bold text-blue-700 mb-3 flex items-center gap-2">
                                <i class="fa fa-university"></i> Rekening PPN (Opsional)
                            </h4>
                            
                            {{-- Nama Bank --}}
                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Bank</label>
                                <input type="text" name="nama_bank_ppn" value="{{ $rental->nama_bank_ppn }}" 
                                    placeholder="Contoh: BCA, Mandiri, BNI"
                                    class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-lg px-3 py-2 text-sm">
                            </div>
                            
                            {{-- No. Rekening --}}
                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">No. Rekening</label>
                                <input type="text" name="no_rekening_ppn" value="{{ $rental->no_rekening_ppn }}" 
                                    placeholder="Nomor rekening"
                                    class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-lg px-3 py-2 text-sm">
                            </div>
                            
                            {{-- Nama Pemilik --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Pemilik</label>
                                <input type="text" name="nama_pemilik_ppn" value="{{ $rental->nama_pemilik_ppn }}" 
                                    placeholder="Nama pemilik rekening"
                                    class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                        
                        {{-- Total Preview --}}
                        <div class="pt-3 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 px-4 py-4 border-2 border-blue-200">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-bold text-gray-700">Total (Preview)</span>
                                <span class="text-2xl font-black text-blue-600" id="totalPreview">Rp {{ number_format($totalBiayaFinal) }}</span>
                            </div>
                        </div>
                        
                        {{-- Buttons --}}
                        <div class="flex gap-3 pt-2">
                            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                <i class="fa fa-save"></i> Simpan
                            </button>
                            <button type="button" onclick="toggleEditRingkasanBiaya()" class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                <i class="fa fa-times"></i> Batal
                            </button>
                        </div>
                    </form>
                    
                    {{-- Sisa Payment Info (selalu tampil) --}}
                    <div class="px-5 pb-4">
                        @if ($rental->nominal_dp)
                            <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
                                <span class="text-sm text-gray-500">DP Terbayar</span>
                                <span class="text-sm font-semibold text-blue-600">- Rp {{ number_format($rental->nominal_dp) }}</span>
                            </div>
                            
                            {{-- ✅ INVOICE PAYMENTS BREAKDOWN (RENTAL - 1 KENDARAAN) --}}
                            @php
                                $invoicePayments = $rental->getInvoicePaymentSummary();
                            @endphp
                            @if(count($invoicePayments) > 0)
                                <div class="mt-2 pl-4 border-l-2 border-blue-200">
                                    <div class="text-xs font-semibold text-gray-600 mb-2">
                                        <i class="fa fa-file-invoice text-blue-500"></i> Pembayaran via Invoice:
                                    </div>
                                    @foreach($invoicePayments as $idx => $payment)
                                        <div class="mb-2 p-2 bg-blue-50 rounded-lg">
                                            <div class="flex justify-between items-center">
                                                <span class="text-xs text-blue-700 font-bold">
                                                    #{{ $idx + 1 }} {{ $payment['invoice_no'] }} ({{ $payment['vehicle_count'] }} unit) PPN {{ number_format($ppnPersen, 0) }}%, PPH {{ number_format($pphPersen, 0) }}%
                                                </span>
                                                <span class="text-xs font-bold text-blue-600">
                                                    Rp {{ number_format($payment['grand_total_paid'], 0, ',', '.') }}
                                                </span>
                                            </div>
                                            <div class="flex justify-between items-center mt-1 text-xs text-gray-500">
                                                <span>{{ $payment['vehicle_count'] }} kendaraan</span>
                                                <span class="font-semibold text-blue-600">
                                                    Per kendaraan: Rp {{ number_format($payment['per_vehicle_display'], 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                        
                        @if ($rental->nominal_pelunasan)
                            <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
                                <span class="text-sm text-gray-500">Pelunasan Terbayar</span>
                                <span class="text-sm font-semibold text-green-600">- Rp {{ number_format($rental->nominal_pelunasan) }}</span>
                            </div>
                        @endif
                        
                        @if ($rental->jenis_pembayaran === 'lunas' || ($rental->jenis_pembayaran === 'dp' && $rental->bukti_pelunasan))
                            <div class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-green-100 border-2 border-green-400 rounded-lg text-sm font-bold text-green-700">
                                <i class="fa fa-check-circle"></i>
                                LUNAS
                            </div>
                        @else
                            @php
                                // Cek apakah ada pembayaran via DP/Pelunasan langsung
                                $totalDirectPayment = ($rental->nominal_dp ?? 0) + ($rental->nominal_pelunasan ?? 0);
                                
                                // Cek payment status
                                if ($sisaTagihan == 0) {
                                    $paymentStatus = 'paid'; // LUNAS
                                } elseif ($totalDirectPayment > 0 || ($totalInvoicePayments ?? 0) > 0) {
                                    $paymentStatus = 'partial'; // PARTIAL
                                } else {
                                    $paymentStatus = 'unpaid'; // BELUM BAYAR
                                }
                                
                                // Tentukan apakah via Invoice atau Direct
                                $isViaInvoice = ($totalInvoicePayments ?? 0) > 0 && $totalDirectPayment == 0;
                            @endphp
                            @if($paymentStatus === 'paid')
                                <div class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-green-100 border-2 border-green-400 rounded-lg text-sm font-bold text-green-700">
                                    <i class="fa fa-check-circle"></i>
                                    LUNAS @if($isViaInvoice)(via Invoice)@endif
                                </div>
                            @elseif($paymentStatus === 'partial')
                                <div class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-orange-100 border-2 border-orange-400 rounded-lg text-sm font-bold text-orange-700">
                                    <i class="fa fa-clock"></i>
                                    PARTIAL
                                </div>
                            @endif
                        @endif
                        
                        @if ($sisaTagihan > 0)
                            <div class="flex justify-between items-center bg-red-50 px-3 py-2.5 rounded-xl mt-3">
                                <span class="text-xs font-semibold text-red-500">Sisa Tagihan</span>
                                <span class="text-sm font-bold text-red-600">Rp {{ number_format($sisaTagihan) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                {{-- EDIT DP & PELUNASAN - HIDDEN untuk bulanan/tahunan DAN ketika sudah LUNAS --}}
                @if(!$isBulananTahunan && $sisaTagihan > 0)
                    <div class="section-card">
                        <div class="section-header">
                            <div class="flex items-center gap-3">
                                <div class="section-icon bg-purple-100 text-purple-600">
                                    <i class="fa fa-money-bill-wave"></i>
                                </div>
                                <div>
                                    <h2 class="font-bold text-gray-800 text-sm">Edit DP & Pelunasan</h2>
                                    <p class="text-xs text-gray-400">Kelola pembayaran rental</p>
                                </div>
                            </div>
                            <button type="button" onclick="toggleEditPayment()" id="btnEditPayment" class="text-xs bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors font-semibold">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                        </div>
                    
                    {{-- MODE READ-ONLY --}}
                    <div id="paymentReadOnly" class="px-5 py-4 space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
                            <span class="text-sm text-gray-500">
                                <i class="fa fa-coins text-blue-500 mr-1"></i> DP Terbayar
                            </span>
                            <span class="text-sm font-semibold text-blue-600">Rp {{ number_format($rental->nominal_dp ?? 0) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
                            <span class="text-sm text-gray-500">
                                <i class="fa fa-wallet text-green-500 mr-1"></i> Pelunasan Terbayar
                            </span>
                            <span class="text-sm font-semibold text-green-600">Rp {{ number_format($rental->nominal_pelunasan ?? 0) }}</span>
                        </div>
                        
                        <div class="pt-2 rounded-xl bg-gradient-to-br from-purple-50 to-indigo-50 px-4 py-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-bold text-gray-700">Sisa Tagihan</span>
                                <span class="text-xl font-black text-purple-600">
                                    Rp {{ number_format(max(0, $rental->total_biaya - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0))) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    {{-- MODE EDIT --}}
                    <form action="{{ route('rental.updatePayment', $rental->id) }}" method="POST" id="paymentEditForm" style="display: none;" class="px-5 py-4 space-y-4">
                        @csrf
                        
                        {{-- Info Banner --}}
                        <div class="bg-purple-50 border border-purple-200 rounded-lg px-4 py-3">
                            <p class="text-xs text-purple-700">
                                <i class="fa fa-info-circle"></i> 
                                Perubahan akan dicatat ke <strong>Cashflow</strong> (Keuangan & Buku Besar) secara otomatis
                            </p>
                        </div>
                        
                        {{-- DP --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                <i class="fa fa-coins text-blue-500"></i> DP Terbayar
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                <input type="number" name="nominal_dp" id="editNominalDp" value="{{ $rental->nominal_dp ?? 0 }}" 
                                    min="0" step="1000"
                                    oninput="hitungSisaTagihan()"
                                    class="w-full border-2 border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 rounded-lg pl-12 pr-4 py-2.5 text-sm">
                            </div>
                        </div>
                        
                        {{-- Pelunasan --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                <i class="fa fa-wallet text-green-500"></i> Pelunasan Terbayar
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                <input type="number" name="nominal_pelunasan" id="editNominalPelunasan" value="{{ $rental->nominal_pelunasan ?? 0 }}" 
                                    min="0" step="1000"
                                    oninput="hitungSisaTagihan()"
                                    class="w-full border-2 border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 rounded-lg pl-12 pr-4 py-2.5 text-sm">
                            </div>
                        </div>
                        
                        {{-- Sisa Tagihan Preview --}}
                        <div class="pt-3 rounded-xl bg-gradient-to-br from-purple-50 to-indigo-50 px-4 py-4 border-2 border-purple-200">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-bold text-gray-700">Sisa Tagihan (Preview)</span>
                                <span class="text-xl font-black text-purple-600" id="sisaTagihanPreview">
                                    Rp {{ number_format(max(0, $rental->total_biaya - ($rental->nominal_dp ?? 0) - ($rental->nominal_pelunasan ?? 0))) }}
                                </span>
                            </div>
                        </div>
                        
                        {{-- Buttons --}}
                        <div class="flex gap-3 pt-2">
                            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                <i class="fa fa-save"></i> Simpan & Catat Cashflow
                            </button>
                            <button type="button" onclick="toggleEditPayment()" class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                <i class="fa fa-times"></i> Batal
                            </button>
                        </div>
                    </form>
                </div>
                @endif
                
                {{-- Edit Total Manual (Backup) - HIDDEN untuk bulanan/tahunan DAN ketika sudah LUNAS --}}
                @if(!$isBulananTahunan && $sisaTagihan > 0)
                    <div class="section-card">
                        <div class="section-header">
                            <div class="flex items-center gap-3">
                                <div class="section-icon bg-yellow-100 text-yellow-600">
                                    <i class="fa fa-edit"></i>
                                </div>
                                <div>
                                    <h2 class="font-bold text-gray-800 text-sm">Edit Total Manual</h2>
                                    <p class="text-xs text-gray-400">Override total biaya (backup)</p>
                                </div>
                            </div>
                            <button type="button" onclick="toggleEditTotalBiaya()" class="text-xs bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded-lg transition-colors">
                                <i class="fa fa-edit"></i> Ubah
                            </button>
                        </div>
                        
                        <div class="px-5 py-4">
                            <!-- FORM EDIT TOTAL BIAYA (hidden by default) -->
                            <form action="{{ route('rental.updateTotalBiaya', $rental->id) }}" method="POST" id="editTotalBiayaForm" style="display: none;" class="mt-3 pt-3 border-t border-green-200">
                                @csrf
                                <div class="flex items-end gap-2">
                                    <div class="flex-1">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Edit Total Biaya Manual</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                            <input type="number" name="total_biaya" value="{{ $rental->total_biaya }}" required min="0" 
                                                class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-lg pl-10 pr-4 py-2 text-sm">
                                        </div>
                                    </div>
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="button" onclick="toggleEditTotalBiaya()" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                {{-- PEMBAYARAN & DOKUMEN (HIDDEN jika rental dari penawaran ATAU tipe bulanan/tahunan) --}}
                @if(!$hasPenawaran && !in_array($booking->tipe ?? '', ['bulanan', 'tahunan']))
                <div class="section-card">
                    <div class="section-header">
                        <div class="flex items-center gap-3">
                            <div class="section-icon bg-indigo-100 text-indigo-600">
                                <i class="fa fa-file-invoice"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-800 text-sm">Pembayaran & Dokumen</h2>
                                @php
                                    // Hierarchical Logic: Prioritas data dari Booking
                                    $isFromBooking = $booking && $booking->metode_pembayaran;
                                @endphp
                                @if($isFromBooking)
                                    <p class="text-xs text-blue-400">Data dari Detail Booking</p>
                                @else
                                    <p class="text-xs text-gray-400">Isi yang diperlukan, simpan kapan saja</p>
                                @endif
                            </div>
                        </div>
                        @php
                            // Check dari booking dulu, kalau tidak ada baru dari rental
                            $dataSource = $isFromBooking ? $booking : $rental;
                            $allFilled = $dataSource->metode_pembayaran && $dataSource->jenis_pembayaran && 
                                         ($dataSource->bukti_lunas || $dataSource->bukti_dp) && 
                                         $dataSource->invoice && $dataSource->kelayakan;
                        @endphp
                        @if($allFilled)
                            <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                <i class="fa fa-check-circle"></i> Semua Lengkap
                            </span>
                        @else
                            <span class="text-xs px-2 py-1 rounded-full bg-yellow-100 text-yellow-600 font-semibold">
                                <i class="fa fa-exclamation-circle"></i> Belum Lengkap
                            </span>
                        @endif
                    </div>
                    
                    @if($isFromBooking)
                        {{-- READONLY: Data dari Detail Booking --}}
                        <div class="px-5 py-4 space-y-4">
                            {{-- Info Banner --}}
                            <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <i class="fa fa-info-circle text-blue-600 text-lg"></i>
                                    <div class="flex-1">
                                        <p class="text-xs font-bold text-blue-700">Data Pembayaran Diisi dari Detail Booking</p>
                                        <p class="text-xs text-blue-600 mt-0.5">Data berikut hanya bisa diedit dari halaman Detail Booking.</p>
                                    </div>
                                </div>
                            </div>

                            {{-- 1. METODE PEMBAYARAN --}}
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                    <div class="flex items-center gap-2">
                                        <i class="fa fa-credit-card text-indigo-500"></i>
                                        <span class="text-sm font-bold text-gray-700">1. Metode Pembayaran</span>
                                    </div>
                                    <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                        <i class="fa fa-check-circle"></i> Tersimpan
                                    </span>
                                </div>
                                <div class="p-4">
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 flex items-center gap-3">
                                        <i class="fa fa-lock text-blue-600 text-lg"></i>
                                        <div class="flex-1">
                                            <p class="text-xs text-blue-600 font-semibold mb-0.5">Metode:</p>
                                            <p class="text-sm font-bold text-gray-800">{{ strtoupper($booking->metode_pembayaran) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 2. JENIS PEMBAYARAN & BUKTI --}}
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                    <div class="flex items-center gap-2">
                                        <i class="fa fa-money-bill-wave text-green-500"></i>
                                        <span class="text-sm font-bold text-gray-700">2. Jenis Pembayaran & Bukti</span>
                                    </div>
                                    @if($booking->jenis_pembayaran && ($booking->bukti_lunas || $booking->bukti_dp))
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                            <i class="fa fa-check-circle"></i> Tersimpan
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <div class="space-y-3">
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                                            <p class="text-xs text-blue-600 font-semibold mb-0.5">Jenis: <span class="text-sm font-bold text-gray-800">{{ strtoupper($booking->jenis_pembayaran ?? '-') }}</span></p>
                                        </div>
                                        @if($booking->jenis_pembayaran === 'lunas' && $booking->bukti_lunas)
                                            <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                <p class="text-xs font-bold text-green-600 mb-2">Bukti Lunas:</p>
                                                <a href="{{ asset($booking->bukti_lunas) }}" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                    <i class="fa fa-file"></i> {{ basename($booking->bukti_lunas) }}
                                                </a>
                                            </div>
                                        @endif
                                        @if($booking->jenis_pembayaran === 'dp')
                                            @if($booking->nominal_dp)
                                                <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-blue-600 mb-1">Nominal DP: <span class="text-sm font-bold text-blue-700">Rp {{ number_format($booking->nominal_dp, 0, ',', '.') }}</span></p>
                                                </div>
                                            @endif
                                            @if($booking->bukti_dp)
                                                <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                    <p class="text-xs font-bold text-blue-600 mb-2">Bukti DP:</p>
                                                    <a href="{{ asset($booking->bukti_dp) }}" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                        <i class="fa fa-file"></i> {{ basename($booking->bukti_dp) }}
                                                    </a>
                                                </div>
                                            @endif
                                            @if($booking->bukti_pelunasan)
                                                <div class="bg-white border border-green-200 rounded-lg p-3">
                                                    <p class="text-xs font-bold text-green-600 mb-2"><i class="fa fa-check-circle"></i> Bukti Pelunasan:</p>
                                                    <a href="{{ asset($booking->bukti_pelunasan) }}" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                        <i class="fa fa-file"></i> {{ basename($booking->bukti_pelunasan) }}
                                                    </a>
                                                    @if($booking->nominal_pelunasan)
                                                        <p class="text-xs text-green-600 mt-2">Nominal: Rp {{ number_format($booking->nominal_pelunasan, 0, ',', '.') }}</p>
                                                    @endif
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- 3. INVOICE --}}
                            @if($booking->invoice)
                                <div class="border border-gray-200 rounded-xl overflow-hidden">
                                    <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                        <div class="flex items-center gap-2">
                                            <i class="fa fa-file-invoice text-indigo-500"></i>
                                            <span class="text-sm font-bold text-gray-700">3. Invoice</span>
                                        </div>
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                            <i class="fa fa-check-circle"></i> Tersimpan
                                        </span>
                                    </div>
                                    <div class="p-4">
                                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                                            <p class="text-xs font-bold text-indigo-600 mb-2">File Invoice:</p>
                                            <a href="{{ asset($booking->invoice) }}" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                <i class="fa fa-file"></i> {{ basename($booking->invoice) }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- 4. KELAYAKAN --}}
                            @if($booking->kelayakan)
                                <div class="border border-gray-200 rounded-xl overflow-hidden">
                                    <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                        <div class="flex items-center gap-2">
                                            <i class="fa fa-shield-alt text-purple-500"></i>
                                            <span class="text-sm font-bold text-gray-700">4. Kelayakan</span>
                                        </div>
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                            <i class="fa fa-check-circle"></i> Tersimpan
                                        </span>
                                    </div>
                                    <div class="p-4">
                                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                                            <p class="text-xs font-bold text-purple-600 mb-2">File Kelayakan:</p>
                                            <a href="{{ asset($booking->kelayakan) }}" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                <i class="fa fa-file"></i> {{ basename($booking->kelayakan) }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        {{-- FORM INPUT: Data bisa diisi dari Detail Rental --}}
                    <form action="{{ route('rental.updatePembayaranDokumen', $rental->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="px-5 py-4 space-y-4">

                            {{-- 1. METODE PEMBAYARAN --}}
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                    <div class="flex items-center gap-2">
                                        <i class="fa fa-credit-card text-indigo-500"></i>
                                        <span class="text-sm font-bold text-gray-700">1. Metode Pembayaran</span>
                                    </div>
                                    @if($rental->metode_pembayaran)
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                            <i class="fa fa-check-circle"></i> Tersimpan
                                        </span>
                                    @else
                                        <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                                            <i class="fa fa-circle"></i> Belum Diisi
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    @if($rental->metode_pembayaran)
                                        {{-- READ ONLY --}}
                                        <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3 flex items-center gap-3">
                                            <i class="fa fa-lock text-green-600 text-lg"></i>
                                            <div class="flex-1">
                                                <p class="text-xs text-green-600 font-semibold mb-0.5">Tersimpan:</p>
                                                <p class="text-sm font-bold text-gray-800">{{ strtoupper($rental->metode_pembayaran) }}</p>
                                            </div>
                                        </div>
                                    @else
                                        {{-- INPUT --}}
                                        <select name="metode_pembayaran" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white">
                                            <option value="">-- Pilih Metode Pembayaran --</option>
                                            <option value="tunai">Tunai</option>
                                            <option value="transfer">Transfer</option>
                                        </select>
                                    @endif
                                </div>
                            </div>

                            {{-- 2. JENIS PEMBAYARAN & BUKTI --}}
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                    <div class="flex items-center gap-2">
                                        <i class="fa fa-money-bill-wave text-green-500"></i>
                                        <span class="text-sm font-bold text-gray-700">2. Jenis Pembayaran & Bukti Transfer</span>
                                    </div>
                                    @if($rental->jenis_pembayaran && ($rental->bukti_lunas || $rental->bukti_dp))
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                            <i class="fa fa-check-circle"></i> Tersimpan
                                        </span>
                                    @else
                                        <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                                            <i class="fa fa-circle"></i> Belum Diisi
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    @if($rental->jenis_pembayaran)
                                        {{-- READ ONLY --}}
                                        <div class="space-y-3">
                                            <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                                                <p class="text-xs text-green-600 font-semibold mb-0.5">Jenis: <span class="text-sm font-bold text-gray-800">{{ strtoupper($rental->jenis_pembayaran) }}</span></p>
                                            </div>
                                            @if($rental->jenis_pembayaran === 'lunas' && $rental->bukti_lunas)
                                                <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                    <p class="text-xs font-bold text-green-600 mb-2">Bukti Lunas:</p>
                                                    <button type="button" onclick="openSlideshow([{path:'{{ asset($rental->bukti_lunas) }}', name:'{{ basename($rental->bukti_lunas) }}'}], 0)" class="proof-link">
                                                        <i class="bi bi-image"></i> {{ basename($rental->bukti_lunas) }}
                                                    </button>
                                                </div>
                                            @endif
                                            @if($rental->jenis_pembayaran === 'dp')
                                                @if($rental->nominal_dp)
                                                    <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                                                        <p class="text-xs text-blue-600 mb-1">Nominal DP: <span class="text-sm font-bold text-blue-700">Rp {{ number_format($rental->nominal_dp, 0, ',', '.') }}</span></p>
                                                    </div>
                                                @endif
                                                @if($rental->bukti_dp)
                                                    <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                        <p class="text-xs font-bold text-blue-600 mb-2">Bukti DP:</p>
                                                        <button type="button" onclick="openSlideshow([{path:'{{ asset($rental->bukti_dp) }}', name:'{{ basename($rental->bukti_dp) }}'}], 0)" class="proof-link">
                                                            <i class="bi bi-image"></i> {{ basename($rental->bukti_dp) }}
                                                        </button>
                                                    </div>
                                                @endif
                                                
                                                {{-- Bukti Pelunasan --}}
                                                @if($rental->bukti_pelunasan)
                                                    <div class="bg-white border border-green-200 rounded-lg p-3">
                                                        <p class="text-xs font-bold text-green-600 mb-2"><i class="fa fa-check-circle"></i> Bukti Pelunasan:</p>
                                                        <button type="button" onclick="openSlideshow([{path:'{{ asset($rental->bukti_pelunasan) }}', name:'{{ basename($rental->bukti_pelunasan) }}'}], 0)" class="proof-link">
                                                            <i class="bi bi-image"></i> {{ basename($rental->bukti_pelunasan) }}
                                                        </button>
                                                        @if($rental->nominal_pelunasan)
                                                            <p class="text-xs text-green-600 mt-2">Nominal: Rp {{ number_format($rental->nominal_pelunasan, 0, ',', '.') }}</p>
                                                        @endif
                                                    </div>
                                                @else
                                                    {{-- Info: Pelunasan bisa diupload di section bawah --}}
                                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg px-4 py-3">
                                                        <div class="flex items-center gap-3">
                                                            <i class="fa fa-arrow-down text-yellow-600 text-xl"></i>
                                                            <div class="flex-1">
                                                                <p class="text-xs font-bold text-yellow-700 mb-1"><i class="fa fa-exclamation-triangle"></i> Pelunasan Belum Diupload</p>
                                                                @php $sisaPelunasan = $rental->total_biaya - ($rental->nominal_dp ?? 0); @endphp
                                                                <p class="text-xs text-gray-600">Sisa: <span class="font-bold text-red-600">Rp {{ number_format($sisaPelunasan, 0, ',', '.') }}</span></p>
                                                                <p class="text-xs text-blue-600 mt-1"><i class="fa fa-info-circle"></i> Scroll ke bawah untuk upload pelunasan</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    @else
                                        {{-- INPUT --}}
                                        <div class="space-y-3">
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Jenis Pembayaran</label>
                                                <select name="jenis_pembayaran" id="jenis_pembayaran_select" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white">
                                                    <option value="">-- Pilih Jenis --</option>
                                                    <option value="lunas">Lunas</option>
                                                    <option value="dp">DP (Down Payment)</option>
                                                </select>
                                            </div>

                                            {{-- Nominal DP --}}
                                            <div id="nominal_dp_wrapper" style="display: none;">
                                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nominal DP</label>
                                                <input type="number" name="nominal_dp" id="nominal_dp_input" placeholder="Masukkan nominal DP" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white">
                                                <p class="text-xs text-gray-500 mt-1">Total biaya: Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}</p>
                                            </div>

                                            {{-- Upload Bukti Lunas --}}
                                            <div id="bukti_lunas_wrapper" style="display: none;">
                                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Bukti Lunas</label>
                                                <input type="file" name="bukti_lunas" id="bukti_lunas_input" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                            </div>

                                            {{-- Upload Bukti DP --}}
                                            <div id="bukti_dp_wrapper" style="display: none;">
                                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Bukti DP</label>
                                                <input type="file" name="bukti_dp" id="bukti_dp_input" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                            </div>

                                            {{-- Upload Bukti Pelunasan (untuk DP) --}}
                                            <div id="bukti_pelunasan_wrapper" style="display: none;">
                                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Bukti Pelunasan (opsional)</label>
                                                <input type="file" name="bukti_pelunasan" id="bukti_pelunasan_input" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                                <p class="text-xs text-gray-500 mt-1">Upload jika pelunasan sudah selesai</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- 3. INVOICE --}}
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                    <div class="flex items-center gap-2">
                                        <i class="fa fa-file-invoice text-indigo-500"></i>
                                        <span class="text-sm font-bold text-gray-700">3. Invoice</span>
                                    </div>
                                    @if($rental->invoice || (!empty($booking) && $booking->invoice))
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                            <i class="fa fa-check-circle"></i> Tersimpan
                                        </span>
                                    @else
                                        <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                                            <i class="fa fa-circle"></i> Belum Diisi
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    @if($rental->invoice)
                                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                                            <p class="text-xs font-bold text-indigo-600 mb-2">File Invoice (dari rental):</p>
                                            <button type="button" onclick="openSlideshow([{path:'{{ asset($rental->invoice) }}', name:'{{ basename($rental->invoice) }}'}], 0)" class="proof-link">
                                                <i class="bi bi-image"></i> {{ basename($rental->invoice) }}
                                            </button>
                                        </div>
                                    @elseif(!empty($booking) && $booking->invoice)
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                            <p class="text-xs font-bold text-blue-600 mb-2">File Invoice (dari booking):</p>
                                            <button type="button" onclick="openSlideshow([{path:'{{ asset($booking->invoice) }}', name:'{{ basename($booking->invoice) }}'}], 0)" class="proof-link">
                                                <i class="bi bi-image"></i> {{ basename($booking->invoice) }}
                                            </button>
                                            <p class="text-xs text-blue-600 mt-2"><i class="fa fa-info-circle"></i> Menggunakan invoice dari detail booking</p>
                                        </div>
                                    @else
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Invoice</label>
                                            <input type="file" name="invoice" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF (Max 5MB)</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- 4. SURAT KELAYAKAN --}}
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                    <div class="flex items-center gap-2">
                                        <i class="fa fa-file-shield text-teal-500"></i>
                                        <span class="text-sm font-bold text-gray-700">4. Surat Kelayakan</span>
                                    </div>
                                    @if($rental->kelayakan || (!empty($booking) && $booking->kelayakan))
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                            <i class="fa fa-check-circle"></i> Tersimpan
                                        </span>
                                    @else
                                        <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                                            <i class="fa fa-circle"></i> Belum Diisi
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    @if($rental->kelayakan)
                                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                                            <p class="text-xs font-bold text-teal-600 mb-2">File Kelayakan (dari rental):</p>
                                            <button type="button" onclick="openSlideshow([{path:'{{ asset($rental->kelayakan) }}', name:'{{ basename($rental->kelayakan) }}'}], 0)" class="proof-link">
                                                <i class="bi bi-image"></i> {{ basename($rental->kelayakan) }}
                                            </button>
                                        </div>
                                    @elseif(!empty($booking) && $booking->kelayakan)
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                            <p class="text-xs font-bold text-blue-600 mb-2">File Kelayakan (dari booking):</p>
                                            <button type="button" onclick="openSlideshow([{path:'{{ asset($booking->kelayakan) }}', name:'{{ basename($booking->kelayakan) }}'}], 0)" class="proof-link">
                                                <i class="bi bi-image"></i> {{ basename($booking->kelayakan) }}
                                            </button>
                                            <p class="text-xs text-blue-600 mt-2"><i class="fa fa-info-circle"></i> Menggunakan surat kelayakan dari detail booking</p>
                                        </div>
                                    @else
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Surat Kelayakan</label>
                                            <input type="file" name="kelayakan" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF (Max 5MB)</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- TOMBOL SIMPAN (hanya muncul jika masih ada yang belum diisi) --}}
                            @if(!$allFilled)
                                <div class="pt-2">
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm py-3 rounded-lg font-bold shadow-sm transition-colors">
                                        <i class="fa fa-save"></i> Simpan Data Yang Diisi
                                    </button>
                                    <p class="text-xs text-gray-500 mt-2 text-center italic">
                                        <i class="fa fa-info-circle"></i> Isi yang diperlukan saja, yang sudah disimpan tidak akan berubah
                                    </p>
                                </div>
                            @endif

                        </div>
                    </form>

                    {{-- JavaScript untuk toggle jenis pembayaran --}}
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const jenisSelect = document.getElementById('jenis_pembayaran_select');
                            if (!jenisSelect) return;

                            jenisSelect.addEventListener('change', function() {
                                const jenis = this.value;
                                const nominalDpWrapper = document.getElementById('nominal_dp_wrapper');
                                const buktiLunasWrapper = document.getElementById('bukti_lunas_wrapper');
                                const buktiDpWrapper = document.getElementById('bukti_dp_wrapper');
                                const buktiPelunasanWrapper = document.getElementById('bukti_pelunasan_wrapper');
                                const nominalDpInput = document.getElementById('nominal_dp_input');
                                const buktiLunasInput = document.getElementById('bukti_lunas_input');
                                const buktiDpInput = document.getElementById('bukti_dp_input');

                                if (jenis === 'lunas') {
                                    nominalDpWrapper.style.display = 'none';
                                    buktiDpWrapper.style.display = 'none';
                                    buktiPelunasanWrapper.style.display = 'none';
                                    buktiLunasWrapper.style.display = 'block';
                                    if (nominalDpInput) nominalDpInput.removeAttribute('required');
                                    if (buktiDpInput) buktiDpInput.removeAttribute('required');
                                    if (buktiLunasInput) buktiLunasInput.setAttribute('required', 'required');
                                } else if (jenis === 'dp') {
                                    nominalDpWrapper.style.display = 'block';
                                    buktiDpWrapper.style.display = 'block';
                                    buktiPelunasanWrapper.style.display = 'block';
                                    buktiLunasWrapper.style.display = 'none';
                                    if (nominalDpInput) nominalDpInput.setAttribute('required', 'required');
                                    if (buktiDpInput) buktiDpInput.setAttribute('required', 'required');
                                    if (buktiLunasInput) buktiLunasInput.removeAttribute('required');
                                } else {
                                    nominalDpWrapper.style.display = 'none';
                                    buktiLunasWrapper.style.display = 'none';
                                    buktiDpWrapper.style.display = 'none';
                                    buktiPelunasanWrapper.style.display = 'none';
                                    if (nominalDpInput) nominalDpInput.removeAttribute('required');
                                    if (buktiLunasInput) buktiLunasInput.removeAttribute('required');
                                    if (buktiDpInput) buktiDpInput.removeAttribute('required');
                                }
                            });
                        });
                    </script>
                    @endif {{-- Close conditional: $isFromBooking --}}

                </div>
                @endif {{-- END: Hide Pembayaran & Dokumen jika rental dari penawaran ATAU tipe bulanan/tahunan --}}

                {{-- FORM PELUNASAN (TERPISAH, HANYA MUNCUL JIKA DP BELUM LUNAS DAN BUKAN TIPE BULANAN/TAHUNAN) --}}
                @if(!in_array($booking->tipe ?? '', ['bulanan', 'tahunan']) && $rental->jenis_pembayaran === 'dp' && $rental->bukti_dp && !$rental->bukti_pelunasan)
                    <div class="section-card">
                        <div class="section-header">
                            <div class="flex items-center gap-3">
                                <div class="section-icon bg-yellow-100 text-yellow-600">
                                    <i class="fa fa-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <h2 class="font-bold text-gray-800 text-sm">Upload Pelunasan</h2>
                                    <p class="text-xs text-gray-400">Sisa pembayaran dari DP</p>
                                </div>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-600 font-semibold">
                                <i class="fa fa-clock"></i> Menunggu Pelunasan
                            </span>
                        </div>

                        <div class="p-5">
                            @php $sisaPelunasan = $rental->total_biaya - ($rental->nominal_dp ?? 0); @endphp
                            
                            <form action="{{ route('rental.updatePelunasan', $rental->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <input type="hidden" name="nominal_pelunasan" value="{{ $sisaPelunasan }}">
                                
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fa fa-file-upload"></i> Upload Bukti Pelunasan
                                    </label>
                                    <p class="text-xs text-blue-600 mb-2 bg-blue-50 border border-blue-200 rounded-lg px-3 py-2">
                                        <i class="fa fa-info-circle"></i> 
                                        <strong>Nominal Pelunasan yang akan dikirim ke Cashflow:</strong> 
                                        <span class="font-bold text-blue-700">Rp {{ number_format($sisaPelunasan, 0, ',', '.') }}</span>
                                    </p>
                                    <input type="file" 
                                           name="bukti_pelunasan" 
                                           required 
                                           accept="image/*,application/pdf" 
                                           class="w-full border-2 border-gray-300 hover:border-green-400 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-xl px-4 py-3 text-sm bg-white transition-all">
                                    <p class="text-xs text-gray-500 mt-2"><i class="fa fa-info-circle"></i> Format: JPG, PNG, PDF (Max 5MB)</p>
                                </div>

                                <button type="submit" class="w-full inline-flex items-center justify-center gap-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-bold py-3.5 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                    <i class="fa fa-check-circle text-lg"></i> 
                                    <span>Konfirmasi Pelunasan</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                {{-- UPDATE STATUS (dipindah ke bawah Bukti Pembayaran, kolom kanan) --}}
                <div class="section-card">
                    <div class="section-header">
                        <div class="flex items-center gap-3">
                            <div class="section-icon bg-gray-100 text-gray-600">
                                <i class="fa fa-exchange-alt"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-800 text-sm">Update Status</h2>
                                <p class="text-xs text-gray-400">Kelola tahapan rental</p>
                            </div>
                        </div>
                    </div>
                    <div class="px-5 py-4 space-y-3">

                        @if ($rental->status == 'selesai')
                            <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
                                <i class="fa fa-check-circle text-green-500 text-lg"></i>
                                <p class="text-sm font-semibold">Rental sudah selesai</p>
                            </div>
                        @elseif($rental->status == 'batal')
                            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl">
                                <i class="fa fa-times-circle text-red-500 text-lg"></i>
                                <p class="text-sm font-semibold">Rental telah dibatalkan</p>
                            </div>
                        @else
                            {{-- Validasi Kelengkapan Dokumen untuk Selesai - HANYA untuk tipe HARIAN --}}
                            @php
                                // Cek tipe rental
                                $tipeSewa = $booking->tipe ?? 'harian';
                                $isTipeHarian = $tipeSewa === 'harian';
                                
                                // Cek apakah rental dari penawaran (untuk bypass dokumen)
                                $isFromPenawaran = $hasPenawaran;
                                $bypassDokumen = $hasPenawaran && $penawaran;
                                
                                // Validasi dokumen - HANYA untuk tipe HARIAN dan BUKAN dari penawaran
                                $readyToFinish = true;
                                $missingDocs = [];
                                
                                if ($isTipeHarian && !$bypassDokumen) {
                                    // Validasi hanya untuk tipe HARIAN yang BUKAN dari penawaran
                                    
                                    // 1. Cek metode pembayaran (fallback ke booking)
                                    $hasMetode = !empty($rental->metode_pembayaran) || (!empty($booking) && !empty($booking->metode_pembayaran));
                                    if (!$hasMetode) { 
                                        $missingDocs[] = 'Metode Pembayaran'; 
                                        $readyToFinish = false; 
                                    }
                                    
                                    // 2. Cek jenis pembayaran (fallback ke booking)
                                    $hasJenis = !empty($rental->jenis_pembayaran) || (!empty($booking) && !empty($booking->jenis_pembayaran));
                                    if (!$hasJenis) { 
                                        $missingDocs[] = 'Jenis Pembayaran'; 
                                        $readyToFinish = false; 
                                    }
                                    
                                    // 3. Cek bukti pembayaran (cek rental dulu, fallback ke booking)
                                    $jenisPembayaran = $rental->jenis_pembayaran ?? $booking->jenis_pembayaran ?? null;
                                    if ($jenisPembayaran === 'lunas') {
                                        $hasBuktiLunas = !empty($rental->bukti_lunas) || (!empty($booking) && !empty($booking->bukti_lunas));
                                        if (!$hasBuktiLunas) {
                                            $missingDocs[] = 'Bukti Lunas';
                                            $readyToFinish = false;
                                        }
                                    }
                                    if ($jenisPembayaran === 'dp') {
                                        $hasBuktiDp = !empty($rental->bukti_dp) || (!empty($booking) && !empty($booking->bukti_dp));
                                        $hasBuktiPelunasan = !empty($rental->bukti_pelunasan) || (!empty($booking) && !empty($booking->bukti_pelunasan));
                                        
                                        if (!$hasBuktiDp) { 
                                            $missingDocs[] = 'Bukti DP'; 
                                            $readyToFinish = false; 
                                        }
                                        if (!$hasBuktiPelunasan) { 
                                            $missingDocs[] = 'Bukti Pelunasan'; 
                                            $readyToFinish = false; 
                                        }
                                    }
                                    
                                    // 4. Cek invoice (fallback ke booking)
                                    $hasInvoice = !empty($rental->invoice) || (!empty($booking) && !empty($booking->invoice));
                                    if (!$hasInvoice) { 
                                        $missingDocs[] = 'Invoice'; 
                                        $readyToFinish = false; 
                                    }
                                    
                                    // 5. Cek kelayakan (fallback ke booking)
                                    $hasKelayakan = !empty($rental->kelayakan) || (!empty($booking) && !empty($booking->kelayakan));
                                    if (!$hasKelayakan) { 
                                        $missingDocs[] = 'Surat Kelayakan'; 
                                        $readyToFinish = false; 
                                    }
                                }
                                // Untuk bulanan/tahunan ATAU dari penawaran, $readyToFinish = true (tidak perlu validasi)
                            @endphp
                            
                            {{-- Info khusus untuk tipe bulanan/tahunan ATAU dari penawaran --}}
                            @if(!$isTipeHarian || $bypassDokumen)
                                <div class="flex items-start gap-3 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl mb-3">
                                    <i class="fa fa-info-circle mt-0.5 flex-shrink-0"></i>
                                    <p class="text-xs">
                                        @if(!$isTipeHarian)
                                            <strong>Tipe {{ ucfirst($tipeSewa) }}:</strong> Tidak memerlukan validasi dokumen pembayaran.
                                        @elseif($bypassDokumen)
                                            <strong>Dari Penawaran:</strong> Validasi dokumen pembayaran di-bypass.
                                        @endif
                                    </p>
                                </div>
                            @endif

                            {{-- BOOKING → AKTIF --}}
                            @if ($rental->status == 'booking')
                                {{-- ✅ BOOKING → AKTIF: Tidak perlu validasi pembayaran --}}
                                <form action="{{ route('rental.updateStatus', $rental->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="aktif">
                                    <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm py-2.5 shadow-sm">
                                        <i class="bi bi-check-circle"></i> Aktifkan Rental
                                    </button>
                                </form>
                            @endif

                            {{-- AKTIF → SELESAI --}}
                            @if ($rental->status == 'aktif')
                                @if($readyToFinish)
                                    <form action="{{ route('rental.updateStatus', $rental->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-gray-800 hover:bg-gray-900 text-white text-sm py-2.5 shadow-sm">
                                            <i class="bi bi-flag"></i> Selesaikan Rental
                                        </button>
                                    </form>
                                @else
                                    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                                        <div class="flex items-start gap-3 mb-3">
                                            <i class="fa fa-exclamation-circle text-red-500 mt-0.5 flex-shrink-0"></i>
                                            <div class="flex-1">
                                                <p class="text-sm font-bold text-red-700">Belum Bisa Diselesaikan</p>
                                                <p class="text-xs text-red-600 mt-1">Lengkapi dokumen berikut:</p>
                                            </div>
                                        </div>
                                        <ul class="space-y-1 ml-6">
                                            @foreach($missingDocs as $doc)
                                                <li class="text-xs text-red-600 flex items-center gap-2">
                                                    <i class="fa fa-times-circle text-[10px]"></i>
                                                    {{ $doc }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            @endif

                            {{-- BATALKAN (HIDDEN jika dari penawaran) --}}
                            @if(!$isFromPenawaran && in_array($rental->status, ['booking', 'aktif']))
                                <form action="{{ route('rental.updateStatus', $rental->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan rental ini?')">
                                    @csrf
                                    <input type="hidden" name="status" value="batal">
                                    <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200">
                                        <i class="bi bi-x-circle"></i> Batalkan Rental
                                    </button>
                                </form>
                            @endif

                        @endif
                    </div>
                </div>

            </div> {{-- Close RIGHT COLUMN .space-y-6 --}}

        </div> {{-- Close MAIN GRID .final-grid-container --}}

    </div> {{-- Close .space-y-6.pb-8 wrapper @section('content') --}}

    {{-- ── POPUP ALERT ──────────────────────────────────────── --}}
    @if (session('success') || session('error') || $errors->any())
        <div id="alertOverlay" class="fixed inset-0 z-[9999] flex items-start justify-center pt-6"
            style="background:rgba(0,0,0,0.18);opacity:0;transition:opacity .2s;pointer-events:none">
            <div id="alertBox"
                class="bg-white rounded-2xl shadow-2xl border border-gray-100 px-5 py-4 flex items-start gap-3 w-full max-w-md mx-4"
                style="transform:translateY(-16px);transition:transform .25s">
                @if (session('success'))
                    <div
                        class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center flex-shrink-0 text-green-600 text-xl">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800">Berhasil!</p>
                        <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                    </div>
                @else
                    <div
                        class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0 text-red-500 text-xl">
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
                    class="text-gray-300 hover:text-gray-600 transition-colors text-lg leading-none mt-0.5 flex-shrink-0">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
    @endif
    
    {{-- ════════════════ MODAL BAYAR SOPIR (RENTAL HARIAN) ════════════════ --}}
    @if($rental->status_kunci === 'dengan_sopir' && $rental->tipe_rental === 'harian' && $rental->status_sopir !== 'lunas' && $rental->total_biaya_sopir > 0)
        {{-- Modal Backdrop --}}
        <div id="modalBayarSopirRental" class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4" onclick="if(event.target === this) closeModalBayarSopirRental()">
            <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden" onclick="event.stopPropagation()">
                {{-- Modal Header --}}
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-5 flex items-center justify-between">
                    <div class="flex items-center gap-3 text-white">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <i class="fa fa-money-bill-wave text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">Bayar Operasional Sopir</h3>
                            <p class="text-sm opacity-90 mt-0.5">
                                <i class="fa fa-car mr-1"></i>{{ $rental->kendaraan->merk ?? '-' }} ({{ $rental->kendaraan->nopol ?? '-' }})
                            </p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModalBayarSopirRental()" class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-2.5 transition-all duration-200">
                        <i class="fa fa-times text-2xl"></i>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="overflow-y-auto max-h-[calc(90vh-200px)] p-6">
                    <form action="{{ route('rental.bayarSopir', $rental->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5" id="formBayarSopir">
                        @csrf

                        {{-- Info Sopir (Readonly) --}}
                        @if($rental->sopir)
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-5">
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                                        <i class="fa fa-user-circle text-white text-xl"></i>
                                    </div>
                                    <span class="text-sm font-bold text-blue-800">Informasi Sopir</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="bg-white rounded-lg px-4 py-3 border border-blue-100 shadow-sm">
                                        <p class="text-xs text-gray-500 mb-1">Nama Sopir</p>
                                        <p class="text-sm font-bold text-gray-800">{{ $rental->sopir->nama }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-4 py-3 border border-blue-100 shadow-sm">
                                        <p class="text-xs text-gray-500 mb-1">Nama Bank</p>
                                        <p class="text-sm font-bold text-gray-800">{{ $rental->sopir->nama_bank ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg px-4 py-3 border border-blue-100 shadow-sm sm:col-span-2">
                                        <p class="text-xs text-gray-500 mb-1">No. Rekening</p>
                                        <p class="text-sm font-bold text-gray-800">{{ $rental->sopir->no_rekening ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Input TF Sopir --}}
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl p-5">
                            <label class="flex items-center gap-2 text-sm font-bold text-green-800 mb-3">
                                <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                                    <i class="fa fa-money-bill-alt text-white"></i>
                                </div>
                                Total Pembayaran
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-base font-bold text-gray-600">Rp</span>
                                <input type="number" 
                                    name="tf_sopir" 
                                    value="{{ $rental->total_biaya_sopir }}" 
                                    required
                                    min="0"
                                    step="1000"
                                    placeholder="0"
                                    class="w-full border-2 border-green-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-xl pl-14 pr-4 py-3.5 text-base font-bold bg-white transition-all shadow-sm">
                            </div>
                            <p class="text-xs text-green-700 mt-2 flex items-start gap-1.5">
                                <i class="fa fa-info-circle mt-0.5"></i>
                                <span>Mencakup: Tarif Sopir, Zona, Akomodasi, Bensin, Tol, Parkir, dan Uang Makan</span>
                            </p>
                        </div>

                        {{-- Upload Bukti Transfer --}}
                        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border-2 border-indigo-200 rounded-xl p-5">
                            <label class="flex items-center gap-2 text-sm font-bold text-indigo-800 mb-3">
                                <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center">
                                    <i class="fa fa-file-upload text-white"></i>
                                </div>
                                Upload Bukti Transfer
                                <span class="text-red-500">*</span>
                            </label>
                            <input type="file" 
                                name="bukti_tf_sopir[]" 
                                required
                                multiple
                                accept="image/jpeg,image/jpg,image/png,application/pdf"
                                class="w-full border-2 border-indigo-300 hover:border-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 rounded-xl px-4 py-3 text-sm bg-white transition-all shadow-sm file:mr-4 file:py-2.5 file:px-5 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-indigo-500 file:text-white hover:file:bg-indigo-600 file:transition-all">
                            <p class="text-xs text-indigo-700 mt-2 flex items-start gap-1.5">
                                <i class="fa fa-info-circle mt-0.5"></i>
                                <span>Format: JPG, PNG, PDF | Max 5MB per file | Bisa pilih lebih dari 1 file</span>
                            </p>
                        </div>
                    </form>
                </div>

                {{-- Modal Footer --}}
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 flex gap-3 border-t-2 border-gray-200">
                    <button type="submit" form="formBayarSopir" class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white text-sm font-bold py-3 rounded-lg shadow-md hover:shadow-lg transition-all">
                        <i class="fa fa-check-circle text-lg"></i>
                        Kirim Pembayaran
                    </button>
                    <button type="button" onclick="closeModalBayarSopirRental()" class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white text-sm font-bold py-3 rounded-lg shadow-md hover:shadow-lg transition-all">
                        <i class="fa fa-times text-lg"></i>
                        Batal
                    </button>
                </div>
            </div>
        </div>

        {{-- JavaScript untuk Modal --}}
        <script>
            function openModalBayarSopirRental() {
                document.getElementById('modalBayarSopirRental').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeModalBayarSopirRental() {
                document.getElementById('modalBayarSopirRental').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Close modal on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeModalBayarSopirRental();
                }
            });
        </script>
    @endif
@endsection

@push('scripts')
    <script>
        (function() {
            var o = document.getElementById('alertOverlay');
            var b = document.getElementById('alertBox');
            if (!o) return;
            setTimeout(function() {
                o.style.opacity = '1';
                o.style.pointerEvents = 'auto';
                b.style.transform = 'translateY(0)';
            }, 80);
            var t = setTimeout(closeAlert, 4500);
            o.addEventListener('click', function(e) {
                if (e.target === o) closeAlert();
            });

            function closeAlert() {
                clearTimeout(t);
                o.style.opacity = '0';
                o.style.pointerEvents = 'none';
                b.style.transform = 'translateY(-16px)';
            }
            window.closeAlert = closeAlert;
        })();

        document.addEventListener('DOMContentLoaded', function() {
            const totalBiaya = Number({{ $rental->total_biaya ?? 0 }});
            const dp = Number({{ $rental->nominal_dp ?? 0 }});
            const pelunasanInput = document.getElementById('nominal_pelunasan');
            if (pelunasanInput) {
                const sisa = totalBiaya - dp;
                pelunasanInput.value = (sisa > 0 ? sisa : 0);
            }

            // Auto-calculate Total Biaya Sopir (SEMUA 7 komponen)
            const inputTarifSopir = document.querySelector('input[name="tarif_sopir"]');
            const inputHargaZona = document.querySelector('input[name="harga_zona"]');
            const inputAkomodasi = document.querySelector('input[name="harga_akomodasi"]');
            const inputBensin = document.querySelector('input[name="biaya_bensin"]');
            const inputTol = document.querySelector('input[name="biaya_toll"]');
            const inputParkir = document.querySelector('input[name="biaya_parkir"]');
            const inputMakan = document.querySelector('input[name="uang_makan"]');
            const displayTotal = document.getElementById('totalBiayaSopirDisplay');
            
            if (inputTarifSopir && inputHargaZona && inputAkomodasi && inputBensin && inputTol && inputParkir && inputMakan && displayTotal) {
                function hitungTotalSopir() {
                    const tarifSopir = parseInt(inputTarifSopir.value) || 0;
                    const hargaZona = parseInt(inputHargaZona.value) || 0;
                    const akomodasi = parseInt(inputAkomodasi.value) || 0;
                    const bensin = parseInt(inputBensin.value) || 0;
                    const tol = parseInt(inputTol.value) || 0;
                    const parkir = parseInt(inputParkir.value) || 0;
                    const makan = parseInt(inputMakan.value) || 0;
                    
                    const total = tarifSopir + hargaZona + akomodasi + bensin + tol + parkir + makan;
                    displayTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
                }
                
                // Add event listeners to all input fields
                inputTarifSopir.addEventListener('input', hitungTotalSopir);
                inputHargaZona.addEventListener('input', hitungTotalSopir);
                inputAkomodasi.addEventListener('input', hitungTotalSopir);
                inputBensin.addEventListener('input', hitungTotalSopir);
                inputTol.addEventListener('input', hitungTotalSopir);
                inputParkir.addEventListener('input', hitungTotalSopir);
                inputMakan.addEventListener('input', hitungTotalSopir);
                
                // Trigger calculation saat halaman load (untuk memastikan nilai awal)
                hitungTotalSopir();
                
                // Pastikan nilai 0 dikirim jika field kosong sebelum submit
                const form = inputAkomodasi.closest('form');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        // Pastikan semua field number yang kosong diisi dengan 0
                        const numberFields = [inputTarifSopir, inputHargaZona, inputAkomodasi, inputBensin, inputTol, inputParkir, inputMakan];
                        numberFields.forEach(function(field) {
                            if (!field.value || field.value === '' || field.value === null) {
                                field.value = '0';
                            }
                        });
                        console.log('Form submit - harga_akomodasi value:', inputAkomodasi.value);
                    });
                }
            }
        });

        // Toggle Edit Total Biaya Form
        function toggleEditTotalBiaya() {
            const displayDiv = document.getElementById('totalBiayaDisplay');
            const formDiv = document.getElementById('editTotalBiayaForm');
            
            if (formDiv.style.display === 'none') {
                formDiv.style.display = 'block';
            } else {
                formDiv.style.display = 'none';
            }
        }

        // Toggle Biaya Tambahan Fields (EXCLUDE checkbox)
        const checkboxBiayaSopirAktif = document.getElementById('biaya_sopir_aktif');
        if (checkboxBiayaSopirAktif) {
            checkboxBiayaSopirAktif.addEventListener('change', function() {
                const isAktif = this.checked;
                const biayaTambahanFields = document.querySelectorAll('.biaya-tambahan-field');
                const requiredStars = document.querySelectorAll('.required-if-aktif');
                const biayaInputs = [
                    document.querySelector('.akomodasi-input'),
                    document.querySelector('.biaya-bensin-input'),
                    document.querySelector('.biaya-toll-input'),
                    document.querySelector('.biaya-parkir-input'),
                    document.querySelector('.uang-makan-input')
                ];

                if (isAktif) {
                    // AKTIF: Show all fields, make required
                    biayaTambahanFields.forEach(field => {
                        field.style.display = 'block';
                    });
                    requiredStars.forEach(star => {
                        star.style.display = 'inline';
                    });
                    biayaInputs.forEach(input => {
                        if (input) input.setAttribute('required', 'required');
                    });
                } else {
                    // NONAKTIF: Hide fields, remove required, reset values to 0
                    biayaTambahanFields.forEach(field => {
                        field.style.display = 'none';
                    });
                    requiredStars.forEach(star => {
                        star.style.display = 'none';
                    });
                    biayaInputs.forEach(input => {
                        if (input) {
                            input.removeAttribute('required');
                            input.value = 0;
                        }
                    });
                }
            });

            // Trigger on page load
            checkboxBiayaSopirAktif.dispatchEvent(new Event('change'));
        }
        
        // ═══════════════════════════════════════════════════════════
        // NEW: Toggle Edit Ringkasan Biaya & Auto-Calculate Total
        // ═══════════════════════════════════════════════════════════
        function toggleEditRingkasanBiaya() {
            const readOnly = document.getElementById('ringkasanReadOnly');
            const editForm = document.getElementById('ringkasanEditForm');
            const btnEdit = document.getElementById('btnEditRingkasan');
            
            if (editForm.style.display === 'none') {
                // Switch to EDIT mode
                readOnly.style.display = 'none';
                editForm.style.display = 'block';
                btnEdit.innerHTML = '<i class="fa fa-times"></i> Batal';
                btnEdit.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                btnEdit.classList.add('bg-gray-500', 'hover:bg-gray-600');
                
                // Trigger initial calculation
                hitungUlangTotal();
            } else {
                // Switch to READ-ONLY mode
                readOnly.style.display = 'block';
                editForm.style.display = 'none';
                btnEdit.innerHTML = '<i class="fa fa-edit"></i> Edit';
                btnEdit.classList.remove('bg-gray-500', 'hover:bg-gray-600');
                btnEdit.classList.add('bg-blue-600', 'hover:bg-blue-700');
            }
        }
        
        function hitungUlangTotal() {
            // Get input values
            const biayaDasar = parseFloat(document.getElementById('editBiayaDasar').value) || 0;
            const biayaDriver = parseFloat(document.getElementById('editBiayaDriver').value) || 0;
            const ppnPersen = parseFloat(document.getElementById('editPPN').value) || 0;
            const pphPersen = parseFloat(document.getElementById('editPPH').value) || 0;
            
            // Calculate
            const subtotal = biayaDasar + biayaDriver;
            const ppnNominal = Math.round(subtotal * ppnPersen / 100);
            const afterPpn = subtotal + ppnNominal;
            const pphNominal = Math.round(afterPpn * pphPersen / 100);
            const totalBiaya = afterPpn - pphNominal;
            
            // Update preview displays
            document.getElementById('ppnNominalPreview').textContent = 
                'Nominal: Rp ' + ppnNominal.toLocaleString('id-ID');
            document.getElementById('pphNominalPreview').textContent = 
                'Nominal: Rp ' + pphNominal.toLocaleString('id-ID');
            document.getElementById('totalPreview').textContent = 
                'Rp ' + totalBiaya.toLocaleString('id-ID');
        }
    </script>
@endpush


<script>
// ══════════════════════════════════════════════════════════════
// JAVASCRIPT FUNCTIONS FOR EDITABLE SECTIONS
// ══════════════════════════════════════════════════════════════

// ────────────────────────────────────────────────────────────
// 1. TOGGLE EDIT RINGKASAN BIAYA
// ────────────────────────────────────────────────────────────
function toggleEditRingkasanBiaya() {
    const readOnly = document.getElementById('ringkasanReadOnly');
    const editForm = document.getElementById('ringkasanEditForm');
    const btnEdit = document.getElementById('btnEditRingkasan');
    
    if (readOnly.style.display === 'none') {
        // Switch back to read-only mode
        readOnly.style.display = 'block';
        editForm.style.display = 'none';
        btnEdit.innerHTML = '<i class="fa fa-edit"></i> Edit';
    } else {
        // Switch to edit mode
        readOnly.style.display = 'none';
        editForm.style.display = 'block';
        btnEdit.innerHTML = '<i class="fa fa-times"></i> Tutup';
        
        // Trigger calculation on first open
        hitungUlangTotal();
    }
}

// ────────────────────────────────────────────────────────────
// 2. HITUNG ULANG TOTAL (FOR RINGKASAN BIAYA EDIT)
// ────────────────────────────────────────────────────────────
function hitungUlangTotal() {
    // Get input values
    const biayaDasar = parseFloat(document.getElementById('editBiayaDasar').value) || 0;
    const biayaDriver = parseFloat(document.getElementById('editBiayaDriver').value) || 0;
    const ppnPct = parseFloat(document.getElementById('editPPN').value) || 0;
    const pphPct = parseFloat(document.getElementById('editPPH').value) || 0;
    
    // Calculate subtotal before tax
    const subtotal = biayaDasar + biayaDriver;
    
    // Calculate PPN (added)
    const ppnNominal = Math.round(subtotal * ppnPct / 100);
    
    // Calculate PPH (subtracted from subtotal + PPN)
    const afterPpn = subtotal + ppnNominal;
    const pphNominal = Math.round(afterPpn * pphPct / 100);
    
    // Calculate final total
    const totalFinal = afterPpn - pphNominal;
    
    // Update preview displays
    document.getElementById('ppnNominalPreview').textContent = 'Nominal: Rp ' + ppnNominal.toLocaleString('id-ID');
    document.getElementById('pphNominalPreview').textContent = 'Nominal: Rp ' + pphNominal.toLocaleString('id-ID');
    document.getElementById('totalPreview').textContent = 'Rp ' + totalFinal.toLocaleString('id-ID');
}

// ────────────────────────────────────────────────────────────
// 3. TOGGLE EDIT TOTAL BIAYA (MANUAL OVERRIDE)
// ────────────────────────────────────────────────────────────
function toggleEditTotalBiaya() {
    const form = document.getElementById('editTotalBiayaForm');
    if (form.style.display === 'none') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}

// ────────────────────────────────────────────────────────────
// 4. TOGGLE EDIT PAYMENT (DP & PELUNASAN)
// ────────────────────────────────────────────────────────────
function toggleEditPayment() {
    const readOnly = document.getElementById('paymentReadOnly');
    const editForm = document.getElementById('paymentEditForm');
    const btnEdit = document.getElementById('btnEditPayment');
    
    if (readOnly.style.display === 'none') {
        // Switch back to read-only mode
        readOnly.style.display = 'block';
        editForm.style.display = 'none';
        btnEdit.innerHTML = '<i class="fa fa-edit"></i> Edit';
    } else {
        // Switch to edit mode
        readOnly.style.display = 'none';
        editForm.style.display = 'block';
        btnEdit.innerHTML = '<i class="fa fa-times"></i> Tutup';
        
        // Trigger calculation on first open
        hitungSisaTagihan();
    }
}

// ────────────────────────────────────────────────────────────
// 6. TOGGLE EDIT REKENING PPN
// ────────────────────────────────────────────────────────────
function toggleEditRekeningPpn() {
    const readOnly = document.getElementById('rekeningPpnReadonly');
    const editForm = document.getElementById('formEditRekeningPpn');
    
    if (readOnly.style.display === 'none') {
        // Switch back to read-only mode
        readOnly.style.display = 'block';
        editForm.style.display = 'none';
    } else {
        // Switch to edit mode
        readOnly.style.display = 'none';
        editForm.style.display = 'block';
    }
}

// ────────────────────────────────────────────────────────────
// 5. HITUNG SISA TAGIHAN (FOR PAYMENT EDIT)
// ────────────────────────────────────────────────────────────
function hitungSisaTagihan() {
    // Get total biaya from rental data (passed from PHP)
    const totalBiaya = {{ $rental->total_biaya }};
    
    // Get DP and Pelunasan input values
    const nominalDp = parseFloat(document.getElementById('editNominalDp').value) || 0;
    const nominalPelunasan = parseFloat(document.getElementById('editNominalPelunasan').value) || 0;
    
    // Calculate sisa tagihan
    const sisaTagihan = Math.max(0, totalBiaya - nominalDp - nominalPelunasan);
    
    // Update preview display
    document.getElementById('sisaTagihanPreview').textContent = 'Rp ' + sisaTagihan.toLocaleString('id-ID');
}

// ══════════════════════════════════════════════════════════════
// AUTO-INIT: Add event listeners when DOM is ready
// ══════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    // No auto-init needed, functions are called onclick from buttons
    console.log('Rental detail page: JavaScript functions loaded');
});
</script>
