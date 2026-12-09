

<?php $__env->startSection('title', 'Detail Booking - ' . $no_rental); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        /* FORCE OVERRIDE: Flexbox 2-column layout */
        .final-grid-container {
            display: flex !important;
            flex-direction: row !important;
            gap: 1.5rem !important;
            width: 100% !important;
            align-items: flex-start !important;
            margin-top: 0 !important;
            position: relative !important;
        }
        
        /* LEFT COLUMN: 65% width */
        .final-grid-container > div:nth-child(1) {
            flex: 0 0 65% !important;
            max-width: 65% !important;
            min-width: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        
        /* RIGHT COLUMN: 33% width */
        .final-grid-container > div:nth-child(2) {
            flex: 0 0 33% !important;
            max-width: 33% !important;
            min-width: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        
        .final-grid-container > div > * {
            margin-top: 0 !important;
        }
        .final-grid-container > div > *:not(:first-child) {
            margin-top: 1.5rem !important;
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

        .info-tile {
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .info-tile:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, .06);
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

        .vehicle-divider {
            height: 2px;
            background: linear-gradient(to right, #E5E7EB 0%, #3B82F6 50%, #E5E7EB 100%);
            margin: 0.5rem 0;
        }

        /* Vehicle header 65% width */
        .vehicle-header-wrapper {
            width: 65%;
        }

        @media (max-width: 899px) {
            .vehicle-header-wrapper {
                width: 100%;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    
    <?php
        // Hitung total terbayar - jika lunas langsung, otomatis lunas
        if (isset($isLunasLangsung) && $isLunasLangsung) {
            $totalTerbayar = $baseAmount ?? 0; // Otomatis lunas
        } else {
            $totalTerbayar = ($totalDp ?? 0) + ($totalPelunasan ?? 0) + ($totalInvoicePayments ?? 0);
        }
        
        // Determine payment status GLOBAL untuk SEMUA rental
        // PATOKAN: Bulanan/Tahunan pakai baseAmount (subtotal), Harian pakai totalBiaya
        if ($totalTerbayar >= ($baseAmount ?? 0)) {
            $globalPaymentStatus = 'paid'; // LUNAS
        } elseif ($totalTerbayar > 0) {
            $globalPaymentStatus = 'partial'; // PARTIAL
        } else {
            $globalPaymentStatus = 'unpaid'; // BELUM BAYAR
        }
    ?>

    
    <?php if(session('success')): ?>
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
            <div class="flex items-center gap-2">
                <i class="fa fa-check-circle"></i>
                <span class="font-medium"><?php echo e(session('success')); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
            <div class="flex items-center gap-2">
                <i class="fa fa-exclamation-circle"></i>
                <span class="font-medium"><?php echo e(session('error')); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
            <div class="flex items-start gap-2">
                <i class="fa fa-exclamation-triangle mt-0.5"></i>
                <div class="flex-1">
                    <p class="font-bold mb-1">Terdapat kesalahan:</p>
                    <ul class="list-disc list-inside text-sm">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="space-y-6 pb-8">

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h1 class="text-3xl font-black text-gray-800">Detail Booking</h1>
                    
                    
                    <?php if($hasPenawaran && $penawaran): ?>
                        <span class="px-3 py-1 rounded-full text-xs font-bold shadow-sm bg-purple-100 text-purple-700 border border-purple-200">
                            <i class="fa fa-file-contract"></i> Dari Penawaran
                        </span>
                    <?php endif; ?>
                </div>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fa fa-hashtag text-blue-500"></i> 
                    <span class="font-semibold"><?php echo e($no_rental); ?></span> 
                    · <?php echo e($rentals->count()); ?> Kendaraan
                </p>
            </div>
            
            
            <div class="flex items-center gap-2">
                <?php
                    // Deteksi tipe rental dari rental pertama
                    $firstRental = $rentals->first();
                    $isHarian = $firstRental && $firstRental->durasi_hari > 0 && !$firstRental->durasi_bulan && !$firstRental->durasi_tahun;
                ?>
                
                <?php if($isHarian): ?>
                    <a href="<?php echo e(route('booking.invoicePdf', $no_rental)); ?>?v=<?php echo e(time()); ?>" target="_blank"
                       class="inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold rounded-xl transition-all shadow-lg hover:shadow-xl">
                        <i class="fa fa-file-invoice text-lg"></i>
                        Cetak Invoice Booking
                    </a>
                <?php endif; ?>
                
                
                <?php if(in_array($firstRental->tipe_rental, ['bulanan', 'tahunan'])): ?>
                <a href="<?php echo e(route('rental.laporan-booking-all', $firstRental->id)); ?>" 
                   class="inline-flex items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-md hover:shadow-lg">
                    <i class="fa fa-clipboard-list"></i>
                    Laporan Booking Semua Kendaraan
                </a>
                <?php endif; ?>
                
                <a href="<?php echo e(route('rental.index')); ?>" 
                   class="inline-flex items-center gap-2 px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>

        
        <?php if($hasPenawaran && $penawaran): ?>
            <?php
                // Build list kendaraan untuk text
                $kendaraanList = $rentals->map(function($rental) {
                    $merk = $rental->kendaraan->merk ?? 'Unknown';
                    $nopol = $rental->kendaraan->nopol ?? '-';
                    return $merk . ' (' . $nopol . ')';
                })->toArray();
                
                // Format text
                if (count($kendaraanList) == 1) {
                    $kendaraanText = $kendaraanList[0];
                } elseif (count($kendaraanList) == 2) {
                    $kendaraanText = $kendaraanList[0] . ' dan ' . $kendaraanList[1];
                } else {
                    $lastKendaraan = array_pop($kendaraanList);
                    $kendaraanText = implode(', ', $kendaraanList) . ', dan ' . $lastKendaraan;
                }
            ?>
            
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border-2 border-purple-200 rounded-2xl p-5 shadow-sm">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fa fa-file-contract text-purple-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-bold text-purple-900 mb-1">
                            <i class="fa fa-info-circle"></i> Rental kendaraan <?php echo e($kendaraanText); ?> dibuat dari Penawaran
                        </h3>
                        <p class="text-xs text-purple-700 mb-3">
                            Data pembayaran dan dokumen dikelola melalui modul Penawaran. 
                            Klik link di bawah untuk melihat detail penawaran.
                        </p>
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="<?php echo e(route('penawaran.index')); ?>#penawaran-<?php echo e($penawaran->id); ?>" 
                               class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                                <i class="fa fa-external-link-alt"></i>
                                Lihat Penawaran <?php echo e($penawaran->no_penawaran); ?>

                            </a>
                            <div class="flex items-center gap-2 text-xs text-purple-700">
                                <i class="fa fa-calendar-alt"></i>
                                <span>Tanggal: <?php echo e(\Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d M Y')); ?></span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-purple-700">
                                <i class="fa fa-user"></i>
                                <span>Customer: <?php echo e($penawaran->customer_name ?? $penawaran->kepada); ?></span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-semibold">
                                <span class="px-2 py-1 rounded-lg
                                    <?php if($penawaran->status == 'approved'): ?> bg-green-100 text-green-700
                                    <?php elseif($penawaran->status == 'pending'): ?> bg-yellow-100 text-yellow-700
                                    <?php elseif($penawaran->status == 'rejected'): ?> bg-red-100 text-red-700
                                    <?php else: ?> bg-gray-100 text-gray-700
                                    <?php endif; ?>">
                                    <i class="fa fa-tag"></i> <?php echo e(strtoupper($penawaran->status)); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if(false && $hasPenawaran && $penawaran): ?>
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border-2 border-purple-200 rounded-2xl p-5 shadow-sm">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fa fa-file-contract text-purple-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <?php
                            // Build list kendaraan
                            $kendaraanList = $rentals->map(function($rental) {
                                $merk = $rental->kendaraan->merk ?? 'Unknown';
                                $nopol = $rental->kendaraan->nopol ?? '-';
                                return $merk . ' (' . $nopol . ')';
                            })->toArray();
                            
                            // Format text
                            if (count($kendaraanList) == 1) {
                                $kendaraanText = $kendaraanList[0];
                            } elseif (count($kendaraanList) == 2) {
                                $kendaraanText = $kendaraanList[0] . ' dan ' . $kendaraanList[1];
                            } else {
                                $lastKendaraan = array_pop($kendaraanList);
                                $kendaraanText = implode(', ', $kendaraanList) . ', dan ' . $lastKendaraan;
                            }
                        ?>
                        
                        <h3 class="text-sm font-bold text-purple-900 mb-1">
                            <i class="fa fa-info-circle"></i> Rental kendaraan <span class="text-purple-700"><?php echo e($kendaraanText); ?></span> dibuat dari Penawaran
                        </h3>
                        <p class="text-xs text-purple-700 mb-3">
                            Data pembayaran dan dokumen dikelola melalui modul Penawaran. 
                            Klik link di bawah untuk melihat detail penawaran.
                        </p>
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="<?php echo e(route('penawaran.index')); ?>#penawaran-<?php echo e($penawaran->id); ?>" 
                               class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold rounded-xl transition-all shadow-sm hover:shadow-md">
                                <i class="fa fa-external-link-alt"></i>
                                Lihat Penawaran <?php echo e($penawaran->no_penawaran); ?>

                            </a>
                            <div class="flex items-center gap-2 text-xs text-purple-700">
                                <i class="fa fa-calendar-alt"></i>
                                <span>Tanggal: <?php echo e(\Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d M Y')); ?></span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-purple-700">
                                <i class="fa fa-user"></i>
                                <span>Customer: <?php echo e($penawaran->customer_name ?? $penawaran->kepada); ?></span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-semibold">
                                <span class="px-2 py-1 rounded-lg
                                    <?php if($penawaran->status == 'approved'): ?> bg-green-100 text-green-700
                                    <?php elseif($penawaran->status == 'pending'): ?> bg-yellow-100 text-yellow-700
                                    <?php elseif($penawaran->status == 'rejected'): ?> bg-red-100 text-red-700
                                    <?php else: ?> bg-gray-100 text-gray-700
                                    <?php endif; ?>">
                                    <i class="fa fa-tag"></i> <?php echo e(strtoupper($penawaran->status)); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <?php $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rentalIndex => $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
            <?php if($rentalIndex > 0): ?>
                
                <div class="vehicle-divider" style="width: 65%;"></div>
            <?php endif; ?>

            
            <div class="vehicle-header-wrapper">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-white rounded-xl flex items-center justify-center">
                                <span class="text-2xl font-black text-blue-600"><?php echo e($rentalIndex + 1); ?></span>
                            </div>
                            <div>
                                <h2 class="text-xl font-black text-white"><?php echo e($rental->kendaraan->merk ?? '-'); ?></h2>
                                <p class="text-sm font-mono font-semibold text-blue-100 mt-1">
                                    <i class="fa fa-id-card mr-1"></i><?php echo e($rental->kendaraan->nopol ?? '-'); ?>

                                </p>
                            </div>
                        </div>
                        <a href="<?php echo e(route('rental.show', $rental->id)); ?>" 
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-blue-600 hover:bg-blue-50 font-semibold rounded-xl transition-all shadow-md hover:shadow-lg">
                            <i class="fa fa-eye"></i>
                            Detail Rental
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="final-grid-container" style="<?php echo e($rentalIndex > 0 ? 'display: block !important;' : ''); ?>">

                
                <div class="space-y-6">

                    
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
                            <span class="text-xs text-gray-400 font-mono bg-gray-100 px-2 py-1 rounded-lg">#<?php echo e($rental->id); ?></span>
                        </div>

                        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <div class="info-tile bg-gray-50 rounded-xl p-3.5">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                                    <i class="fa fa-user mr-1 text-blue-400"></i> Pelanggan
                                </p>
                                <p class="text-sm font-bold text-gray-800"><?php echo e($rental->member->nama_pelanggan ?? '-'); ?></p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    <i class="fa fa-phone mr-1"></i><?php echo e($rental->member->kontak_pelanggan ?? '-'); ?>

                                </p>
                                <?php if($rental->member->email_pelanggan): ?>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        <i class="fa fa-envelope mr-1"></i><?php echo e($rental->member->email_pelanggan); ?>

                                    </p>
                                <?php endif; ?>
                                <?php if($rental->member->alamat): ?>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        <i class="fa fa-map-marker-alt mr-1"></i><?php echo e($rental->member->alamat); ?>

                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="info-tile bg-blue-50 rounded-xl p-3.5">
                                <p class="text-xs font-semibold text-blue-400 uppercase tracking-wide mb-2">
                                    <i class="fa fa-car mr-1"></i> Kendaraan
                                </p>
                                <p class="text-sm font-bold text-gray-800"><?php echo e($rental->kendaraan->merk ?? '-'); ?></p>
                                <p class="text-xs font-mono text-blue-600 bg-blue-100 inline-block px-2 py-0.5 rounded-lg mt-1">
                                    <?php echo e($rental->kendaraan->nopol ?? '-'); ?>

                                </p>
                            </div>

                            <div class="info-tile bg-gray-50 rounded-xl p-3.5">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                                    <i class="fa fa-user-shield mr-1 text-gray-500"></i> Dibuat Oleh
                                </p>
                                <p class="text-sm font-bold text-gray-800"><?php echo e($rental->user->name ?? '-'); ?></p>
                                <p class="text-xs text-gray-400 mt-0.5"><?php echo e($rental->user->email ?? ''); ?></p>
                            </div>

                            <div class="info-tile bg-green-50 rounded-xl p-3.5">
                                <p class="text-xs font-semibold text-green-500 uppercase tracking-wide mb-2">
                                    <i class="fa fa-calendar-check mr-1"></i> Mulai
                                </p>
                                <p class="text-sm font-bold text-gray-800"><?php echo e($rental->tanggal_mulai); ?></p>
                            </div>

                            <div class="info-tile bg-red-50 rounded-xl p-3.5">
                                <p class="text-xs font-semibold text-red-400 uppercase tracking-wide mb-2">
                                    <i class="fa fa-calendar-times mr-1"></i> Selesai
                                </p>
                                <p class="text-sm font-bold text-gray-800"><?php echo e($rental->tanggal_selesai); ?></p>
                            </div>

                            <div class="info-tile bg-purple-50 rounded-xl p-3.5">
                                <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide mb-2">
                                    <i class="fa fa-clock mr-1"></i> Durasi
                                </p>
                                <p class="text-sm font-bold text-gray-800">
                                    <?php if($rental->durasi_tahun): ?>
                                        <?php echo e($rental->durasi_tahun); ?> Tahun
                                    <?php elseif($rental->durasi_bulan): ?>
                                        <?php echo e($rental->durasi_bulan); ?> Bulan
                                    <?php elseif($rental->durasi_hari): ?>
                                        <?php echo e($rental->durasi_hari); ?> Hari
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </p>
                                <p class="text-xs text-purple-500 mt-0.5">
                                    <?php echo e(strtoupper($rental->metode_pembayaran ?? '-')); ?>

                                </p>
                            </div>

                            <div class="info-tile <?php echo e($rental->status_kunci === 'dengan_sopir' ? 'bg-teal-50' : 'bg-orange-50'); ?> rounded-xl p-3.5">
                                <p class="text-xs font-semibold <?php echo e($rental->status_kunci === 'dengan_sopir' ? 'text-teal-400' : 'text-orange-400'); ?> uppercase tracking-wide mb-2">
                                    <i class="fa <?php echo e($rental->status_kunci === 'dengan_sopir' ? 'fa-user-tie' : 'fa-key'); ?> mr-1"></i> Status Kunci
                                </p>
                                <p class="text-sm font-bold text-gray-800">
                                    <?php echo e($rental->status_kunci === 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci'); ?>

                                </p>
                                <?php if($rental->status_kunci === 'dengan_sopir' && $rental->sopir): ?>
                                    <p class="text-xs <?php echo e($rental->status_kunci === 'dengan_sopir' ? 'text-teal-600' : 'text-orange-600'); ?> mt-0.5">
                                        <?php echo e($rental->sopir->nama); ?>

                                    </p>
                                <?php else: ?>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        Self Drive
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <?php if($rental->status_kunci === 'dengan_sopir'): ?>
                        <div class="section-card" style="margin-top: -50px;">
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
                                        <?php echo e($rental->status_sopir === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'); ?>">
                                        <i class="fa <?php echo e($rental->status_sopir === 'lunas' ? 'fa-check-circle' : 'fa-clock'); ?>"></i> 
                                        <?php echo e(ucfirst($rental->status_sopir ?? 'belum')); ?>

                                    </span>
                                    
                                    
                                    <?php if($rental->status_sopir === 'lunas' && $rental->bukti_tf_sopir): ?>
                                        <button type="button" 
                                            onclick="openModalBuktiOperasional_<?php echo e($rental->id); ?>()"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-all">
                                            <i class="fa fa-file-alt"></i>
                                            Tampilkan Bukti
                                        </button>
                                    <?php endif; ?>
                                    
                                    
                                    <?php if($rental->tipe_rental === 'harian' && $rental->status_sopir !== 'lunas' && $rental->total_biaya_sopir > 0): ?>
                                        <button type="button" 
                                            onclick="openModalBayarSopir_<?php echo e($rental->id); ?>()"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold rounded-lg shadow-md hover:shadow-lg transition-all">
                                            <i class="fa fa-money-bill-wave"></i>
                                            Operasional Sopir
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                            
                            <?php if($rental->sopir): ?>
                                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-100 px-6 py-4">
                                    <p class="text-xs font-bold text-gray-700 mb-3 flex items-center gap-2">
                                        <i class="fa fa-user-circle text-blue-500"></i> 
                                        Informasi Sopir
                                    </p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                        <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                            <p class="text-xs text-gray-500 mb-0.5">Nama Sopir</p>
                                            <p class="text-sm font-bold text-gray-800"><?php echo e($rental->sopir->nama); ?></p>
                                        </div>
                                        <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                            <p class="text-xs text-gray-500 mb-0.5">No. Telepon</p>
                                            <p class="text-sm font-bold text-gray-800"><?php echo e($rental->sopir->no_telepon ?? '-'); ?></p>
                                        </div>
                                        <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                            <p class="text-xs text-gray-500 mb-0.5">Alamat</p>
                                            <p class="text-sm font-bold text-gray-800"><?php echo e(Str::limit($rental->sopir->alamat ?? '-', 30)); ?></p>
                                        </div>
                                        <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                            <p class="text-xs text-gray-500 mb-0.5">Nama Bank</p>
                                            <p class="text-sm font-bold text-gray-800"><?php echo e($rental->sopir->nama_bank ?? '-'); ?></p>
                                        </div>
                                        <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                            <p class="text-xs text-gray-500 mb-0.5">No. Rekening</p>
                                            <p class="text-sm font-bold text-gray-800"><?php echo e($rental->sopir->no_rekening ?? '-'); ?></p>
                                        </div>
                                        <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                            <p class="text-xs text-gray-500 mb-0.5">Status Kerja</p>
                                            <p class="text-sm font-bold <?php echo e($rental->sopir->status_aktif === 'aktif' ? 'text-green-600' : 'text-gray-600'); ?>">
                                                <?php echo e(ucfirst($rental->sopir->status_aktif ?? 'tidak aktif')); ?>

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php
                                $isBulananTahunan = $rental->durasi_bulan || $rental->durasi_tahun;
                                $isExclude = $rental->status_pembookingan === 'exclude';
                                $shouldHideBiayaSopir = $isBulananTahunan && $isExclude;
                                
                                // Check if biaya sopir already filled
                                $isBiayaSopirFilled = $rental->tarif_sopir || $rental->zona || $rental->harga_zona || 
                                                     $rental->biaya_bensin || $rental->biaya_toll || 
                                                     $rental->biaya_parkir || $rental->uang_makan;
                            ?>

                            <?php if($shouldHideBiayaSopir): ?>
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
                                                    Untuk rental <strong><?php echo e($rental->durasi_bulan ? 'BULANAN' : 'TAHUNAN'); ?></strong> dengan status <strong>Exclude</strong>, 
                                                    form biaya sopir tidak dapat diisi karena sifatnya hanya untuk laporan internal.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php elseif($isBiayaSopirFilled): ?>
                                
                                <div class="p-6 bg-gradient-to-br from-green-50 to-emerald-50" id="biayaSopirReadOnly_<?php echo e($rental->id); ?>">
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

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <?php if($rental->tarif_sopir): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Tarif Sopir</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($rental->tarif_sopir, 0, ',', '.')); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($rental->zona): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Zona</p>
                                                    <p class="text-sm font-bold text-gray-800"><?php echo e($rental->zona); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($rental->harga_zona): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Harga Zona</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($rental->harga_zona, 0, ',', '.')); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($rental->harga_akomodasi): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Akomodasi</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($rental->harga_akomodasi, 0, ',', '.')); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($rental->biaya_bensin): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Bensin</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($rental->biaya_bensin, 0, ',', '.')); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($rental->biaya_toll): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Tol</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($rental->biaya_toll, 0, ',', '.')); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($rental->biaya_parkir): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Parkir</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($rental->biaya_parkir, 0, ',', '.')); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($rental->uang_makan): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Uang Makan</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($rental->uang_makan, 0, ',', '.')); ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        
                                        <?php if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan): ?>
                                            <div class="mt-4 bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-4 space-y-3">
                                                <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                                                    <i class="fa fa-map-marked-alt text-amber-600"></i> 
                                                    Informasi Perjalanan
                                                </p>
                                                
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                    <?php if($rental->tujuan_perjalanan): ?>
                                                        <div class="bg-white rounded-lg px-4 py-3 border border-amber-100">
                                                            <p class="text-xs text-gray-500 mb-1">Tujuan Perjalanan</p>
                                                            <p class="text-sm font-bold text-gray-800">
                                                                <?php echo e($rental->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota'); ?>

                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <?php if($rental->alamat_pengantaran): ?>
                                                        <div class="bg-white rounded-lg px-4 py-3 border border-amber-100">
                                                            <p class="text-xs text-gray-500 mb-1">Alamat Pengantaran</p>
                                                            <p class="text-sm font-bold text-gray-800"><?php echo e($rental->alamat_pengantaran); ?></p>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <?php if($rental->alamat_penjemputan): ?>
                                                        <div class="bg-white rounded-lg px-4 py-3 border border-amber-100">
                                                            <p class="text-xs text-gray-500 mb-1">Alamat Penjemputan</p>
                                                            <p class="text-sm font-bold text-gray-800"><?php echo e($rental->alamat_penjemputan); ?></p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if($rental->total_biaya_sopir): ?>
                                            <div class="mt-4 pt-4 border-t-2 border-dashed border-green-200">
                                                <div class="bg-gradient-to-r from-green-100 to-emerald-100 rounded-xl px-5 py-4">
                                                    <div class="flex items-center justify-between">
                                                        <p class="text-sm font-bold text-green-800">Total Biaya Sopir</p>
                                                        <p class="text-2xl font-black text-green-700">Rp <?php echo e(number_format($rental->total_biaya_sopir, 0, ',', '.')); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        
                                        <?php if($rental->tipe_rental === 'harian' && !in_array($rental->status_pembayaran, ['selesai', 'completed', 'lunas'])): ?>
                                            <div class="mt-4 pt-2">
                                                <button type="button" onclick="toggleEditBiayaSopir_<?php echo e($rental->id); ?>()" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                                    <i class="fa fa-edit text-lg"></i>
                                                    <span>Edit Data Biaya Sopir</span>
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                
                                <div class="p-6 space-y-4" id="biayaSopirEditForm_<?php echo e($rental->id); ?>" style="display: none;">
                                    <form action="<?php echo e(route('rental.updateBiayaSopir', $rental->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                                        <?php echo csrf_field(); ?>

                                        
                                        <?php if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan): ?>
                                            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-4 space-y-3">
                                                <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                                                    <i class="fa fa-map-marked-alt text-amber-600"></i> 
                                                    Informasi Perjalanan
                                                </p>
                                                
                                                <?php if($rental->tujuan_perjalanan): ?>
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Tujuan Perjalanan</p>
                                                        <p class="text-sm font-bold text-gray-800">
                                                            <?php echo e($rental->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota'); ?>

                                                        </p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if($rental->alamat_pengantaran): ?>
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Alamat Pengantaran</p>
                                                        <p class="text-sm font-bold text-gray-800"><?php echo e($rental->alamat_pengantaran); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if($rental->alamat_penjemputan): ?>
                                                    <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                        <p class="text-xs text-gray-500 mb-0.5">Alamat Penjemputan</p>
                                                        <p class="text-sm font-bold text-gray-800"><?php echo e($rental->alamat_penjemputan); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>

                                        
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-user-tie text-teal-500"></i> Tarif Sopir (Rp/hari)
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="tarif_sopir" 
                                                        value="<?php echo e(old('tarif_sopir', $rental->tarif_sopir ?? ($rental->sopir->tarif ?? 0))); ?>" 
                                                        placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>
                                            
                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-map-marked-alt text-indigo-500"></i> Zona
                                                </label>
                                                <input type="text" name="zona" value="<?php echo e(old('zona', $rental->zona)); ?>" 
                                                    placeholder="Contoh: Jakarta Pusat"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl px-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                            
                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-tags text-pink-500"></i> Harga Zona
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="harga_zona" value="<?php echo e(old('harga_zona', $rental->harga_zona ?? 0)); ?>" 
                                                        placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>
                                            
                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-bed text-purple-500"></i> Akomodasi
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="harga_akomodasi" value="<?php echo e(old('harga_akomodasi', $rental->harga_akomodasi ?? 0)); ?>" 
                                                        placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>
                                            
                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-gas-pump text-red-500"></i> Bensin
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="biaya_bensin" value="<?php echo e(old('biaya_bensin', $rental->biaya_bensin ?? 0)); ?>" 
                                                        placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>

                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-road text-blue-500"></i> Tol
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="biaya_toll" value="<?php echo e(old('biaya_toll', $rental->biaya_toll ?? 0)); ?>" 
                                                        placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>

                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-parking text-purple-500"></i> Parkir
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="biaya_parkir" value="<?php echo e(old('biaya_parkir', $rental->biaya_parkir ?? 0)); ?>" 
                                                        placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>

                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-utensils text-amber-500"></i> Uang Makan
                                                </label>
                                                <div class="relative">
                                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                    <input type="number" name="uang_makan" value="<?php echo e(old('uang_makan', $rental->uang_makan ?? 0)); ?>" 
                                                        placeholder="0"
                                                        class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                                </div>
                                            </div>
                                        </div>

                                        
                                        <div class="flex gap-3 pt-2">
                                            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-cyan-600 hover:from-teal-700 hover:to-cyan-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                                <i class="fa fa-save"></i> Simpan Perubahan
                                            </button>
                                            <button type="button" onclick="toggleEditBiayaSopir_<?php echo e($rental->id); ?>()" class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                                <i class="fa fa-times"></i> Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                
                                <script>
                                    function toggleEditBiayaSopir_<?php echo e($rental->id); ?>() {
                                        const readOnly = document.getElementById('biayaSopirReadOnly_<?php echo e($rental->id); ?>');
                                        const editForm = document.getElementById('biayaSopirEditForm_<?php echo e($rental->id); ?>');
                                        
                                        if (readOnly.style.display === 'none') {
                                            readOnly.style.display = 'block';
                                            editForm.style.display = 'none';
                                        } else {
                                            readOnly.style.display = 'none';
                                            editForm.style.display = 'block';
                                        }
                                    }
                                </script>
                            <?php else: ?>
                                
                                <?php if($rental->durasi_bulan || $rental->durasi_tahun): ?>
                                    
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
                                            <a href="<?php echo e(url('/admin/rental/' . $rental->id . '/laporan-booking/single')); ?>" 
                                               class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-8 py-4 rounded-xl text-base font-bold shadow-lg hover:shadow-xl transition-all">
                                                <i class="fa fa-clipboard-list text-xl"></i>
                                                <span>Kelola Laporan Booking</span>
                                                <i class="fa fa-arrow-right text-sm"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    
                                <form action="<?php echo e(route('rental.updateBiayaSopir', $rental->id)); ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                                    <?php echo csrf_field(); ?>

                                    
                                    <?php if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan): ?>
                                        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-xl p-4 space-y-3">
                                            <p class="text-xs font-bold text-amber-700 mb-2 flex items-center gap-2">
                                                <i class="fa fa-map-marked-alt text-amber-600"></i> 
                                                Informasi Perjalanan
                                            </p>
                                            
                                            <?php if($rental->tujuan_perjalanan): ?>
                                                <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                    <p class="text-xs text-gray-500 mb-0.5">Tujuan Perjalanan</p>
                                                    <p class="text-sm font-bold text-gray-800">
                                                        <?php echo e($rental->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota'); ?>

                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if($rental->alamat_pengantaran): ?>
                                                <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                    <p class="text-xs text-gray-500 mb-0.5">Alamat Pengantaran</p>
                                                    <p class="text-sm font-bold text-gray-800"><?php echo e($rental->alamat_pengantaran); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if($rental->alamat_penjemputan): ?>
                                                <div class="bg-white rounded-lg px-3 py-2 border border-amber-100">
                                                    <p class="text-xs text-gray-500 mb-0.5">Alamat Penjemputan</p>
                                                    <p class="text-sm font-bold text-gray-800"><?php echo e($rental->alamat_penjemputan); ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    
                                    <?php if($rental->status_pembookingan === 'exclude'): ?>
                                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl px-5 py-4">
                                            <div class="flex items-center gap-4">
                                                <div class="flex items-center">
                                                    <input type="checkbox" id="biaya_sopir_aktif_<?php echo e($rental->id); ?>" name="biaya_sopir_aktif" value="1"
                                                           class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                                </div>
                                                <div class="flex-1">
                                                    <label for="biaya_sopir_aktif_<?php echo e($rental->id); ?>" class="text-sm font-bold text-blue-800 cursor-pointer">
                                                        Aktifkan Input Biaya Sopir Tambahan
                                                    </label>
                                                    <p class="text-xs text-gray-600 mt-1">
                                                        Centang untuk mengisi Akomodasi, Bensin, Tol, Parkir, dan Uang Makan.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-user-tie text-teal-500"></i> Tarif Sopir (Rp/hari)
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="tarif_sopir" 
                                                    value="<?php echo e(old('tarif_sopir', $rental->tarif_sopir ?? ($rental->sopir->tarif ?? 0))); ?>" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                        </div>
                                        
                                        
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-map-marked-alt text-indigo-500"></i> Zona
                                            </label>
                                            <input type="text" name="zona" value="<?php echo e(old('zona', $rental->zona)); ?>" 
                                                placeholder="Contoh: Jakarta Pusat"
                                                class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl px-4 py-2.5 text-sm bg-white transition-all">
                                        </div>
                                        
                                        
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-tags text-pink-500"></i> Harga Zona
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="harga_zona" value="<?php echo e(old('harga_zona', $rental->harga_zona ?? 0)); ?>" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="biaya-tambahan-field-<?php echo e($rental->id); ?>">
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-bed text-purple-500"></i> Akomodasi
                                                <?php if($rental->status_pembookingan === 'include'): ?>
                                                    <span class="text-red-500">*</span>
                                                <?php endif; ?>
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="harga_akomodasi" value="<?php echo e(old('harga_akomodasi', $rental->harga_akomodasi ?? 0)); ?>" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all"
                                                    <?php echo e($rental->status_pembookingan === 'include' ? 'required' : ''); ?>>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="biaya-tambahan-field-<?php echo e($rental->id); ?>">
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-gas-pump text-red-500"></i> Bensin
                                                <?php if($rental->status_pembookingan === 'include'): ?>
                                                    <span class="text-red-500">*</span>
                                                <?php endif; ?>
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="biaya_bensin" value="<?php echo e(old('biaya_bensin', $rental->biaya_bensin ?? 0)); ?>" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all"
                                                    <?php echo e($rental->status_pembookingan === 'include' ? 'required' : ''); ?>>
                                            </div>
                                        </div>

                                        
                                        <div class="biaya-tambahan-field-<?php echo e($rental->id); ?>">
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-road text-blue-500"></i> Tol
                                                <?php if($rental->status_pembookingan === 'include'): ?>
                                                    <span class="text-red-500">*</span>
                                                <?php endif; ?>
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="biaya_toll" value="<?php echo e(old('biaya_toll', $rental->biaya_toll ?? 0)); ?>" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all"
                                                    <?php echo e($rental->status_pembookingan === 'include' ? 'required' : ''); ?>>
                                            </div>
                                        </div>

                                        
                                        <div class="biaya-tambahan-field-<?php echo e($rental->id); ?>">
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-parking text-purple-500"></i> Parkir
                                                <?php if($rental->status_pembookingan === 'include'): ?>
                                                    <span class="text-red-500">*</span>
                                                <?php endif; ?>
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="biaya_parkir" value="<?php echo e(old('biaya_parkir', $rental->biaya_parkir ?? 0)); ?>" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all"
                                                    <?php echo e($rental->status_pembookingan === 'include' ? 'required' : ''); ?>>
                                            </div>
                                        </div>

                                        
                                        <div class="biaya-tambahan-field-<?php echo e($rental->id); ?>">
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-utensils text-amber-500"></i> Uang Makan
                                                <?php if($rental->status_pembookingan === 'include'): ?>
                                                    <span class="text-red-500">*</span>
                                                <?php endif; ?>
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="uang_makan" value="<?php echo e(old('uang_makan', $rental->uang_makan ?? 0)); ?>" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all"
                                                    <?php echo e($rental->status_pembookingan === 'include' ? 'required' : ''); ?>>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <?php if($sisaTagihan > 0): ?>
                                        <div class="pt-2">
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-cyan-600 hover:from-teal-700 hover:to-cyan-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                                <i class="fa fa-save"></i> Simpan Data Biaya Sopir
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </form>

                                
                                <?php if($rental->status_pembookingan === 'exclude'): ?>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const checkbox = document.getElementById('biaya_sopir_aktif_<?php echo e($rental->id); ?>');
                                            const fields = document.querySelectorAll('.biaya-tambahan-field-<?php echo e($rental->id); ?>');
                                            
                                            function toggleFields() {
                                                const isChecked = checkbox.checked;
                                                fields.forEach(field => {
                                                    const input = field.querySelector('input');
                                                    if (isChecked) {
                                                        field.style.opacity = '1';
                                                        input.removeAttribute('disabled');
                                                    } else {
                                                        field.style.opacity = '0.5';
                                                        input.setAttribute('disabled', 'disabled');
                                                        input.value = 0; // Reset to 0 when disabled
                                                    }
                                                });
                                            }
                                            
                                            checkbox.addEventListener('change', toggleFields);
                                            toggleFields(); // Initial state (unchecked = disabled)
                                        });
                                    </script>
                                <?php endif; ?>
                                <?php endif; ?> 
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($rental->status_sopir === 'lunas' && $rental->bukti_tf_sopir): ?>
                        <div id="modalBuktiOperasional_<?php echo e($rental->id); ?>" class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center p-4" onclick="if(event.target === this) closeModalBuktiOperasional_<?php echo e($rental->id); ?>()">
                            <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden" onclick="event.stopPropagation()">
                                
                                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 flex items-center justify-between">
                                    <div class="flex items-center gap-3 text-white">
                                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                            <i class="fa fa-file-invoice text-2xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold">Bukti Transfer Operasional Sopir</h3>
                                            <p class="text-sm opacity-90 mt-0.5">
                                                <i class="fa fa-car mr-1"></i><?php echo e($rental->kendaraan->merk ?? '-'); ?> (<?php echo e($rental->kendaraan->nopol ?? '-'); ?>)
                                            </p>
                                        </div>
                                    </div>
                                    <button type="button" onclick="closeModalBuktiOperasional_<?php echo e($rental->id); ?>()" class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-2.5 transition-all duration-200">
                                        <i class="fa fa-times text-2xl"></i>
                                    </button>
                                </div>

                                
                                <div class="overflow-y-auto max-h-[calc(90vh-200px)] p-6">
                                    <?php
                                        $buktFiles = is_string($rental->bukti_tf_sopir) ? explode(',', $rental->bukti_tf_sopir) : (is_array($rental->bukti_tf_sopir) ? $rental->bukti_tf_sopir : [$rental->bukti_tf_sopir]);
                                        $buktFiles = array_filter(array_map('trim', $buktFiles));
                                    ?>
                                    
                                    <?php if(count($buktFiles) > 0): ?>
                                        <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-4 mb-5">
                                            <div class="flex items-center gap-2 text-blue-800 mb-1">
                                                <i class="fa fa-info-circle"></i>
                                                <span class="font-semibold text-sm">Total Dokumen: <?php echo e(count($buktFiles)); ?> file</span>
                                            </div>
                                            <p class="text-xs text-blue-600">Klik pada dokumen untuk melihat file dalam tab baru</p>
                                        </div>

                                        <div class="space-y-3">
                                            <?php $__currentLoopData = $buktFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                    $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                    $isPdf = $extension === 'pdf';
                                                ?>
                                                
                                                <a href="<?php echo e(asset('storage/bukti_pembayaran/' . $file)); ?>" 
                                                   target="_blank" 
                                                   class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-gray-100 hover:from-blue-50 hover:to-indigo-50 border-2 border-gray-200 hover:border-blue-400 rounded-xl transition-all duration-200 group shadow-sm hover:shadow-md">
                                                    
                                                    
                                                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 group-hover:from-blue-600 group-hover:to-indigo-700 rounded-lg flex items-center justify-center shadow-md">
                                                        <span class="text-white font-bold text-lg"><?php echo e($index + 1); ?></span>
                                                    </div>
                                                    
                                                    
                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex items-center gap-2 mb-1">
                                                            <?php if($isImage): ?>
                                                                <i class="fa fa-image text-green-600 text-lg"></i>
                                                                <span class="text-xs font-semibold text-green-700 bg-green-100 px-2 py-0.5 rounded">Gambar</span>
                                                            <?php elseif($isPdf): ?>
                                                                <i class="fa fa-file-pdf text-red-600 text-lg"></i>
                                                                <span class="text-xs font-semibold text-red-700 bg-red-100 px-2 py-0.5 rounded">PDF</span>
                                                            <?php else: ?>
                                                                <i class="fa fa-file text-gray-600 text-lg"></i>
                                                                <span class="text-xs font-semibold text-gray-700 bg-gray-100 px-2 py-0.5 rounded">File</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <p class="text-sm font-medium text-gray-800 group-hover:text-blue-700 truncate">
                                                            <?php echo e(basename($file)); ?>

                                                        </p>
                                                        <p class="text-xs text-gray-500 mt-0.5"><?php echo e(strtoupper($extension)); ?> Document</p>
                                                    </div>
                                                    
                                                    
                                                    <div class="flex-shrink-0">
                                                        <div class="w-10 h-10 bg-blue-100 group-hover:bg-blue-500 rounded-lg flex items-center justify-center transition-all duration-200">
                                                            <i class="fa fa-external-link-alt text-blue-600 group-hover:text-white transition-colors duration-200"></i>
                                                        </div>
                                                    </div>
                                                </a>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-12">
                                            <i class="fa fa-folder-open text-gray-300 text-6xl mb-4"></i>
                                            <p class="text-gray-500 font-medium">Tidak ada dokumen</p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                
                                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 flex justify-between items-center border-t-2 border-gray-200">
                                    <p class="text-xs text-gray-600">
                                        <i class="fa fa-shield-alt text-blue-600 mr-1"></i>
                                        Dokumen ini bersifat rahasia dan hanya untuk keperluan internal
                                    </p>
                                    <button type="button" 
                                        onclick="closeModalBuktiOperasional_<?php echo e($rental->id); ?>()"
                                        class="bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white px-6 py-2.5 rounded-lg font-bold transition-all duration-200 shadow-md hover:shadow-lg">
                                        <i class="fa fa-times mr-2"></i>Tutup
                                    </button>
                                </div>
                            </div>
                        </div>

                        
                        <script>
                            function openModalBuktiOperasional_<?php echo e($rental->id); ?>() {
                                document.getElementById('modalBuktiOperasional_<?php echo e($rental->id); ?>').classList.remove('hidden');
                                document.body.style.overflow = 'hidden';
                            }

                            function closeModalBuktiOperasional_<?php echo e($rental->id); ?>() {
                                document.getElementById('modalBuktiOperasional_<?php echo e($rental->id); ?>').classList.add('hidden');
                                document.body.style.overflow = 'auto';
                            }

                            // Close on ESC key
                            document.addEventListener('keydown', function(e) {
                                if (e.key === 'Escape') {
                                    closeModalBuktiOperasional_<?php echo e($rental->id); ?>();
                                }
                            });
                        </script>
                    <?php endif; ?>

                    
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
                            <?php
                                $currentStatus = $rental->status;
                                
                                // Check kelengkapan dokumen untuk RENTAL INI (bukan dari booking atau rental lain)
                                $isMetodeLengkap = false;
                                $isJenisLengkap = false;
                                $isBuktiLengkap = false;
                                $isInvoiceLengkap = false;
                                $isKelayakanLengkap = false;
                                
                                // Prioritas 1: Cek dari BOOKING
                                if ($booking) {
                                    $isMetodeLengkap = !empty($booking->metode_pembayaran);
                                    $isJenisLengkap = !empty($booking->jenis_pembayaran);
                                    
                                    if ($booking->jenis_pembayaran === 'lunas') {
                                        $isBuktiLengkap = !empty($booking->bukti_lunas);
                                    } elseif ($booking->jenis_pembayaran === 'dp') {
                                        $isBuktiLengkap = !empty($booking->bukti_dp) && !empty($booking->bukti_pelunasan);
                                    }
                                    
                                    $isInvoiceLengkap = !empty($booking->invoice);
                                    $isKelayakanLengkap = !empty($booking->kelayakan);
                                }
                                
                                // Prioritas 2: Jika booking kosong/tidak lengkap, cek dari RENTAL INI SENDIRI
                                if (!$isMetodeLengkap || !$isJenisLengkap || !$isBuktiLengkap || !$isInvoiceLengkap || !$isKelayakanLengkap) {
                                    $isMetodeLengkap = !empty($rental->metode_pembayaran) || $isMetodeLengkap;
                                    $isJenisLengkap = !empty($rental->jenis_pembayaran) || $isJenisLengkap;
                                    
                                    if ($rental->jenis_pembayaran === 'lunas') {
                                        $isBuktiLengkap = !empty($rental->bukti_lunas) || $isBuktiLengkap;
                                    } elseif ($rental->jenis_pembayaran === 'dp') {
                                        $isBuktiLengkap = (!empty($rental->bukti_dp) && !empty($rental->bukti_pelunasan)) || $isBuktiLengkap;
                                    }
                                    
                                    $isInvoiceLengkap = !empty($rental->invoice) || $isInvoiceLengkap;
                                    $isKelayakanLengkap = !empty($rental->kelayakan) || $isKelayakanLengkap;
                                }
                                
                                $isDokumenLengkap = $isMetodeLengkap && $isJenisLengkap && $isBuktiLengkap && $isInvoiceLengkap && $isKelayakanLengkap;
                                
                                // Jika rental dari penawaran, bypass syarat dokumen lengkap
                                $bypassDokumen = $hasPenawaran && $penawaran;
                                
                                // ══════════════════════════════════════════════════════════
                                // HITUNG PAYMENT STATUS PER RENTAL (bukan global booking)
                                // ══════════════════════════════════════════════════════════
                                $rentalTotalBiaya = $rental->total_biaya ?? 0;
                                
                                // Hitung total terbayar untuk rental INI secara spesifik
                                $rentalTotalTerbayar = 0;
                                
                                // 1. DP dari booking (jika ada) - distribusi proporsional per rental
                                if ($booking && $totalDp > 0 && $totalBiaya > 0) {
                                    $rentalTotalTerbayar += ($rentalTotalBiaya / $totalBiaya) * $totalDp;
                                }
                                
                                // 2. Pelunasan dari booking (jika ada) - distribusi proporsional per rental
                                if ($booking && $totalPelunasan > 0 && $totalBiaya > 0) {
                                    $rentalTotalTerbayar += ($rentalTotalBiaya / $totalBiaya) * $totalPelunasan;
                                }
                                
                                // 3. Pembayaran invoice - distribusi proporsional per rental
                                // (karena invoice payment breakdown sudah dihitung di controller)
                                if ($totalInvoicePayments > 0 && $totalBiaya > 0) {
                                    $rentalTotalTerbayar += ($rentalTotalBiaya / $totalBiaya) * $totalInvoicePayments;
                                }
                                
                                // Tentukan payment status untuk RENTAL INI
                                if ($rentalTotalTerbayar >= $rentalTotalBiaya) {
                                    $rentalPaymentStatus = 'paid'; // LUNAS
                                } elseif ($rentalTotalTerbayar > 0) {
                                    $rentalPaymentStatus = 'partial'; // PARTIAL
                                } else {
                                    $rentalPaymentStatus = 'unpaid'; // BELUM BAYAR
                                }
                            ?>

                            
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl px-4 py-3">
                                <p class="text-xs text-blue-600 font-semibold mb-1">Status Saat Ini:</p>
                                <div class="flex items-center gap-2">
                                    <?php
                                        $statusBadge = [
                                            'Pending' => ['class' => 'bg-gray-100 text-gray-700', 'icon' => 'fa-hourglass-half'],
                                            'booking' => ['class' => 'bg-blue-100 text-blue-700', 'icon' => 'fa-calendar-check'],
                                            'aktif' => ['class' => 'bg-green-100 text-green-700', 'icon' => 'fa-car'],
                                            'selesai' => ['class' => 'bg-purple-100 text-purple-700', 'icon' => 'fa-flag-checkered'],
                                            'batal' => ['class' => 'bg-red-100 text-red-700', 'icon' => 'fa-times-circle'],
                                        ];
                                        $badge = $statusBadge[$currentStatus] ?? ['class' => 'bg-gray-100 text-gray-700', 'icon' => 'fa-circle'];
                                    ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-bold <?php echo e($badge['class']); ?>">
                                        <i class="fa <?php echo e($badge['icon']); ?>"></i>
                                        <?php echo e(ucfirst($currentStatus)); ?>

                                    </span>
                                </div>
                            </div>

                            
                            <?php if(!$bypassDokumen && !$isDokumenLengkap && isset($rentalPaymentStatus) && $rentalPaymentStatus !== 'paid' && $currentStatus === 'aktif'): ?>
                                <div class="flex items-start gap-3 bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-xl">
                                    <i class="fa fa-exclamation-triangle mt-0.5 flex-shrink-0"></i>
                                    <div class="flex-1">
                                        <p class="text-xs font-bold mb-1">Dokumen Belum Lengkap</p>
                                        <p class="text-xs">
                                            Lengkapi dokumen pembayaran terlebih dahulu sebelum menyelesaikan rental.
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            
                            <?php if($currentStatus === 'Pending'): ?>
                                
                                <?php if($isDokumenLengkap || $bypassDokumen): ?>
                                    <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Konfirmasi booking untuk rental ini?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="booking">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-600 text-sm py-2.5 border border-blue-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-calendar-check"></i> Konfirmasi Booking
                                        </button>
                                    </form>
                                <?php endif; ?>

                                
                                <?php if(isset($rentalPaymentStatus) && $rentalPaymentStatus !== 'paid'): ?>
                                    <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan rental ini?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="batal">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-times-circle"></i> Batalkan Rental
                                        </button>
                                    </form>
                                <?php endif; ?>

                            <?php elseif($currentStatus === 'booking'): ?>
                                
                                
                                
                                <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Aktifkan rental ini? Kendaraan akan berstatus DISEWA.')">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="status" value="aktif">
                                    <?php if(isset($rentalPaymentStatus) && $rentalPaymentStatus === 'paid'): ?>
                                        
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-green-100 hover:bg-green-200 text-green-700 text-sm py-2.5 border-2 border-green-400 rounded-lg font-bold transition-colors">
                                            <i class="fa fa-car"></i> Aktifkan Rental
                                        </button>
                                    <?php else: ?>
                                        
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-green-50 hover:bg-green-100 text-green-600 text-sm py-2.5 border border-green-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-car"></i> Aktifkan Rental
                                        </button>
                                    <?php endif; ?>
                                </form>

                                
                                <?php if(isset($rentalPaymentStatus) && $rentalPaymentStatus !== 'paid'): ?>
                                    <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan rental ini?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="batal">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-times-circle"></i> Batalkan Rental
                                        </button>
                                    </form>
                                <?php endif; ?>

                            <?php elseif($currentStatus === 'aktif'): ?>
                                
                                
                                <?php if($isDokumenLengkap || $bypassDokumen || (isset($rentalPaymentStatus) && $rentalPaymentStatus === 'paid')): ?>
                                    <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Selesaikan rental ini? Kendaraan akan kembali TERSEDIA.')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-green-100 hover:bg-green-200 text-green-700 text-sm py-2.5 border-2 border-green-400 rounded-lg font-bold transition-colors">
                                            <i class="fa fa-check-circle"></i> Selesaikan Rental
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="bg-orange-50 border border-orange-200 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <i class="fa fa-lock text-orange-600"></i>
                                            <p class="text-xs text-orange-700">
                                                <strong>Rental tidak bisa diselesaikan.</strong><br>
                                                Lengkapi semua dokumen pembayaran atau lunasi pembayaran terlebih dahulu.
                                            </p>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            <?php elseif($currentStatus === 'selesai'): ?>
                                <div class="bg-purple-50 border border-purple-200 rounded-xl px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <i class="fa fa-check-circle text-purple-600 text-xl"></i>
                                        <div class="flex-1">
                                            <p class="text-sm font-bold text-purple-700 mb-0.5">Rental Selesai</p>
                                            <p class="text-xs text-purple-600">Transaksi telah diselesaikan. Kendaraan tersedia untuk rental baru.</p>
                                        </div>
                                    </div>
                                </div>

                            <?php elseif($currentStatus === 'batal'): ?>
                                <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <i class="fa fa-times-circle text-red-600 text-xl"></i>
                                        <div class="flex-1">
                                            <p class="text-sm font-bold text-red-700 mb-0.5">Rental Dibatalkan</p>
                                            <p class="text-xs text-red-600">Transaksi ini telah dibatalkan dan tidak dapat dilanjutkan.</p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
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
                            <?php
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
                            ?>

                            <?php if($rental->status == 'batal'): ?>
                                <div class="flex items-center gap-3 bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl">
                                    <i class="fa fa-times-circle text-lg"></i>
                                    <div>
                                        <p class="text-sm font-bold">Rental Dibatalkan</p>
                                        <p class="text-xs text-red-400 mt-0.5">Transaksi ini telah dibatalkan dan tidak dapat dilanjutkan.</p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="flex items-start gap-0 overflow-x-auto pb-2">
                                    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $c = $colorMap[$step['color']];
                                            $done = $idx < $currentIdx;
                                            $active = $idx == $currentIdx;
                                            $future = $idx > $currentIdx;
                                        ?>
                                        <div class="flex-1 min-w-[120px] flex flex-col items-center text-center relative">
                                            <?php if($idx > 0): ?>
                                                <div class="absolute top-4 left-0 w-1/2 h-0.5 <?php echo e($done || $active ? 'bg-green-300' : 'bg-gray-200'); ?>"></div>
                                            <?php endif; ?>
                                            <?php if($idx < count($steps) - 1): ?>
                                                <div class="absolute top-4 right-0 w-1/2 h-0.5 <?php echo e($done ? 'bg-green-300' : 'bg-gray-200'); ?>"></div>
                                            <?php endif; ?>

                                            <div class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center mb-2 <?php echo e($done ? 'bg-green-500' : ($active ? $c['bg'] . ' ring-2 ' . $c['ring'] : 'bg-gray-100')); ?>">
                                                <?php if($done): ?>
                                                    <i class="fa fa-check text-white text-xs"></i>
                                                <?php else: ?>
                                                    <i class="fa <?php echo e($step['icon']); ?> text-xs <?php echo e($active ? $c['text'] : 'text-gray-300'); ?>"></i>
                                                <?php endif; ?>
                                            </div>

                                            <p class="text-xs font-bold <?php echo e($done ? 'text-green-600' : ($active ? $c['text'] : 'text-gray-300')); ?>">
                                                <?php echo e($step['label']); ?>

                                            </p>
                                            <p class="text-xs <?php echo e($active ? 'text-gray-500' : 'text-gray-300'); ?> mt-0.5 px-1 leading-tight hidden sm:block">
                                                <?php echo e($step['desc']); ?>

                                            </p>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

                
                <?php if($rental->status_kunci === 'dengan_sopir' && $rental->tipe_rental === 'harian' && $rental->status_sopir !== 'lunas' && $rental->total_biaya_sopir > 0): ?>
                    
                    <div id="modalBayarSopir_<?php echo e($rental->id); ?>" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4" onclick="if(event.target === this) closeModalBayarSopir_<?php echo e($rental->id); ?>()">
                        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                            
                            <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 border-b border-blue-700 flex items-center justify-between rounded-t-2xl">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                                        <i class="fa fa-money-bill-wave text-blue-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">Operasional Sopir</h3>
                                        <p class="text-xs text-blue-100"><?php echo e($rental->kendaraan->merk ?? '-'); ?> (<?php echo e($rental->kendaraan->nopol ?? '-'); ?>)</p>
                                    </div>
                                </div>
                                <button type="button" onclick="closeModalBayarSopir_<?php echo e($rental->id); ?>()" class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-2 transition-all">
                                    <i class="fa fa-times text-xl"></i>
                                </button>
                            </div>

                            
                            <div class="p-6">
                                <form action="<?php echo e(route('rental.bayarSopir', $rental->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-5">
                                    <?php echo csrf_field(); ?>

                                    
                                    <?php if($rental->sopir): ?>
                                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-4">
                                            <p class="text-xs font-bold text-blue-700 mb-3 flex items-center gap-2">
                                                <i class="fa fa-user-circle text-blue-600"></i>
                                                Informasi Sopir
                                            </p>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                                    <p class="text-xs text-gray-500 mb-0.5">Nama Sopir</p>
                                                    <p class="text-sm font-bold text-gray-800"><?php echo e($rental->sopir->nama); ?></p>
                                                </div>
                                                <div class="bg-white rounded-lg px-3 py-2 border border-blue-100">
                                                    <p class="text-xs text-gray-500 mb-0.5">Nama Bank</p>
                                                    <p class="text-sm font-bold text-gray-800"><?php echo e($rental->sopir->nama_bank ?? '-'); ?></p>
                                                </div>
                                                <div class="bg-white rounded-lg px-3 py-2 border border-blue-100 sm:col-span-2">
                                                    <p class="text-xs text-gray-500 mb-0.5">No. Rekening</p>
                                                    <p class="text-sm font-bold text-gray-800"><?php echo e($rental->sopir->no_rekening ?? '-'); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">
                                            <i class="fa fa-money-bill-alt text-green-600"></i> Total Pembayaran (Rp)
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                            <input type="number" 
                                                name="tf_sopir" 
                                                value="<?php echo e($rental->total_biaya_sopir); ?>" 
                                                required
                                                min="0"
                                                step="1000"
                                                placeholder="Masukkan nominal transfer"
                                                class="w-full border-2 border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-xl pl-12 pr-4 py-3 text-sm font-bold bg-white transition-all">
                                        </div>
                                        <p class="text-xs text-gray-500 mt-2">
                                            <i class="fa fa-info-circle"></i> Operasional sopir, Bensin, Zona, Akomodasi, Bensin, Tol Parkir, Uang Makan
                                        </p>
                                    </div>

                                    
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">
                                            <i class="fa fa-file-upload text-indigo-600"></i> Upload Bukti Transfer
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <input type="file" 
                                            name="bukti_tf_sopir[]" 
                                            required
                                            multiple
                                            accept="image/jpeg,image/jpg,image/png,application/pdf"
                                            class="w-full border-2 border-gray-300 hover:border-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 rounded-xl px-4 py-3 text-sm bg-white transition-all file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                        <p class="text-xs text-gray-500 mt-2">
                                            <i class="fa fa-info-circle"></i> Format: JPG, PNG, PDF (Max 5MB per file) - Bisa pilih lebih dari 1 file
                                        </p>
                                    </div>

                                    
                                    <div class="hidden bg-amber-50 border border-amber-200 rounded-xl p-4">
                                        <p class="text-xs font-bold text-amber-700 mb-2">
                                            <i class="fa fa-receipt text-amber-600"></i> Preview Keterangan Cashflow:
                                        </p>
                                        <p class="text-sm text-gray-800 font-mono bg-white border border-amber-200 rounded-lg px-3 py-2">
                                            Operasional Sopir dan Tarif Sopir - <?php echo e($rental->kendaraan->merk ?? 'Unknown'); ?> (<?php echo e($rental->kendaraan->nopol ?? '-'); ?>) - No rental <?php echo e($rental->no_rental); ?> - Sopir <?php echo e($rental->sopir->nama ?? '-'); ?>

                                        </p>
                                    </div>

                                    
                                    <div class="flex gap-3 pt-4">
                                        <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white text-sm font-bold py-3.5 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                            <i class="fa fa-check-circle text-lg"></i>
                                            Kirim Pembayaran
                                        </button>
                                        <button type="button" onclick="closeModalBayarSopir_<?php echo e($rental->id); ?>()" class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-bold py-3.5 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                            <i class="fa fa-times text-lg"></i>
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    
                    <script>
                        function openModalBayarSopir_<?php echo e($rental->id); ?>() {
                            document.getElementById('modalBayarSopir_<?php echo e($rental->id); ?>').classList.remove('hidden');
                            document.body.style.overflow = 'hidden'; // Prevent body scroll
                        }

                        function closeModalBayarSopir_<?php echo e($rental->id); ?>() {
                            document.getElementById('modalBayarSopir_<?php echo e($rental->id); ?>').classList.add('hidden');
                            document.body.style.overflow = 'auto'; // Restore body scroll
                        }

                        // Close modal on ESC key
                        document.addEventListener('keydown', function(e) {
                            if (e.key === 'Escape') {
                                closeModalBayarSopir_<?php echo e($rental->id); ?>();
                            }
                        });
                    </script>
                <?php endif; ?>

                
                <?php if($rentalIndex === 0): ?>
                    <?php
                        // Deteksi apakah ada campuran tipe dalam booking ini
                        $allTipesSame = true;
                        $firstTipe = $booking->tipe ?? 'harian';
                        
                        foreach ($rentals as $rental) {
                            $rentalTipe = $rental->tipe ?? 'harian';
                            if ($rentalTipe !== $firstTipe) {
                                $allTipesSame = false;
                                break;
                            }
                        }
                        
                        // Jika ada campuran tipe (tidak semua sama), set flag
                        $hasMixedTypes = !$allTipesSame;
                    ?>
                    
                    <div class="space-y-6">
                        
                        
                        <div class="section-card">
                            <div class="section-header">
                                <div class="flex items-center gap-3">
                                    <div class="section-icon bg-green-100 text-green-600">
                                        <i class="fa fa-money-bill-wave"></i>
                                    </div>
                                    <div>
                                        <h2 class="font-bold text-gray-800 text-sm">Ringkasan Biaya</h2>
                                        <p class="text-xs text-gray-400">Total Semua Kendaraan</p>
                                    </div>
                                    <?php
                                        // Deteksi tipe dari durasi rental pertama
                                        $detectedTipe = 'harian';
                                        if ($firstRental->durasi_tahun > 0) {
                                            $detectedTipe = 'tahunan';
                                        } elseif ($firstRental->durasi_bulan > 0) {
                                            $detectedTipe = 'bulanan';
                                        }
                                        $isBulananTahunan = in_array($detectedTipe, ['bulanan', 'tahunan']);
                                    ?>
                                </div>
                                
                                
                                <?php if(!$isBulananTahunan && isset($globalPaymentStatus) && $globalPaymentStatus !== 'paid'): ?>
                                    <button type="button" 
                                        onclick="toggleEditRingkasanBooking()" 
                                        id="btnEditRingkasanBooking"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg shadow-md hover:shadow-lg transition-all">
                                        <i class="fa fa-edit"></i>
                                        <span>Edit</span>
                                    </button>
                                <?php endif; ?>
                            </div>

                            
                            <div id="ringkasanBookingReadOnly" class="px-5 py-4">
                                <div class="space-y-3">
                                    
                                    <?php $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $kendaraanInfo = $rental->kendaraan->merk ?? 'Unknown';
                                            $nopol = $rental->kendaraan->nopol ?? '-';
                                            $dpRental = $rental->nominal_dp ?? 0;
                                        ?>
                                        
                                        <div class="border-l-4 border-blue-400 pl-3 py-1">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-sm text-gray-700 font-medium">
                                                    <?php echo e($kendaraanInfo); ?> (<?php echo e($nopol); ?>)
                                                    <?php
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
                                                    ?>
                                                    <span class="text-xs text-gray-500 font-normal ml-1">
                                                        (Rp <?php echo e(number_format($biayaPerUnit, 0, ',', '.')); ?> x <?php echo e($durasiText); ?>)
                                                    </span>
                                                </span>
                                                <span class="text-sm font-semibold text-gray-800">
                                                    Rp <?php echo e(number_format($rental->biaya_dasar, 0, ',', '.')); ?>

                                                </span>
                                            </div>
                                            
                                            <?php if($dpRental > 0): ?>
                                                <div class="flex justify-between items-center pl-4">
                                                    <span class="text-xs text-blue-600 flex items-center gap-1">
                                                        <i class="fa fa-arrow-turn-down-right"></i>
                                                        DP Terbayar (Detail Rental)
                                                    </span>
                                                    <span class="text-xs font-semibold text-blue-600">
                                                        - Rp <?php echo e(number_format($dpRental, 0, ',', '.')); ?>

                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    
                                    <div class="border-t-2 border-gray-200 pt-3 mt-2"></div>
                                    
                                    
                                    <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
                                        <span class="text-sm text-gray-500">Biaya Kendaraan (Sewa Murni)</span>
                                        <span class="text-sm font-semibold text-gray-800">Rp <?php echo e(number_format($totalBiayaKendaraan, 0, ',', '.')); ?></span>
                                    </div>
                                    
                                    <?php
                                        // Cek apakah ada rental dengan status EXCLUDE untuk menampilkan label
                                        $hasExclude = $rentals->contains('status_pembookingan', 'exclude');
                                    ?>
                                    <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100">
                                        <span class="text-sm text-gray-500">
                                            Biaya Driver
                                            <?php if($hasExclude): ?>
                                                <span class="text-xs text-amber-600">(Zona)</span>
                                            <?php endif; ?>
                                        </span>
                                        <span class="text-sm font-semibold <?php echo e($totalBiayaDriver > 0 ? 'text-orange-600' : 'text-gray-800'); ?>">
                                            Rp <?php echo e(number_format($totalBiayaDriver, 0, ',', '.')); ?>

                                        </span>
                                    </div>
                                    
                                    
                                    <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-200 bg-blue-50 px-3 rounded-lg">
                                        <span class="text-sm text-gray-700 font-bold">Subtotal</span>
                                        <span class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
                                    </div>

                                    
                                    <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100 <?php echo e($ppnPersen > 0 ? 'bg-green-50' : 'bg-gray-50'); ?> px-3 rounded-lg">
                                        <span class="text-sm <?php echo e($ppnPersen > 0 ? 'text-gray-700' : 'text-gray-400'); ?> flex items-center gap-2">
                                            <i class="fa fa-plus-circle <?php echo e($ppnPersen > 0 ? 'text-green-600' : 'text-gray-400'); ?>"></i>
                                            PPN (<?php echo e(number_format($ppnPersen, 2)); ?>%)
                                        </span>
                                        <span class="text-sm font-semibold <?php echo e($ppnPersen > 0 ? 'text-green-600' : 'text-gray-400'); ?>">
                                            + Rp <?php echo e(number_format($ppnNominal, 0, ',', '.')); ?>

                                        </span>
                                    </div>

                                    
                                    <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100 <?php echo e($pphPersen > 0 ? 'bg-red-50' : 'bg-gray-50'); ?> px-3 rounded-lg">
                                        <span class="text-sm <?php echo e($pphPersen > 0 ? 'text-gray-700' : 'text-gray-400'); ?> flex items-center gap-2">
                                            <i class="fa fa-minus-circle <?php echo e($pphPersen > 0 ? 'text-red-600' : 'text-gray-400'); ?>"></i>
                                            PPH (<?php echo e(number_format($pphPersen, 2)); ?>%)
                                        </span>
                                        <span class="text-sm font-semibold <?php echo e($pphPersen > 0 ? 'text-red-600' : 'text-gray-400'); ?>">
                                            - Rp <?php echo e(number_format($pphNominal, 0, ',', '.')); ?>

                                        </span>
                                    </div>
                                    
                                    
                                    
                                    <?php if(!$isBulananTahunan && $ppnPersen > 0): ?>
                                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 my-2">
                                                
                                                <div id="rekeningPpnReadOnly">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <div class="flex items-center gap-2">
                                                            <i class="fa fa-university text-blue-600 text-xs"></i>
                                                            <h4 class="text-xs font-bold text-blue-700 uppercase">Rekening Pembayaran</h4>
                                                        </div>
                                                        
                                                        <?php if(isset($globalPaymentStatus) && $globalPaymentStatus !== 'paid'): ?>
                                                            <button type="button" onclick="toggleEditRekeningPpnBooking()" 
                                                                class="inline-flex items-center gap-1 px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded transition-all">
                                                                <i class="fa fa-edit"></i>
                                                                <span>Edit</span>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="grid grid-cols-1 gap-2">
                                                        <div class="flex justify-between items-center">
                                                            <span class="text-xs text-gray-600">Nama Bank:</span>
                                                            <span class="text-xs font-semibold text-gray-800"><?php echo e($firstRental->nama_bank_ppn ?? '-'); ?></span>
                                                        </div>
                                                        <div class="flex justify-between items-center">
                                                            <span class="text-xs text-gray-600">No. Rekening:</span>
                                                            <span class="text-xs font-semibold text-gray-800"><?php echo e($firstRental->no_rekening_ppn ?? '-'); ?></span>
                                                        </div>
                                                        <div class="flex justify-between items-center">
                                                            <span class="text-xs text-gray-600">Nama Pemilik:</span>
                                                            <span class="text-xs font-semibold text-gray-800"><?php echo e($firstRental->nama_pemilik_ppn ?? '-'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                
                                                <?php if($sisaTagihan > 0): ?>
                                                    <div id="rekeningPpnEditForm" style="display: none;">
                                                        <form action="<?php echo e(route('booking.updateRekeningPpn', $no_rental)); ?>" method="POST">
                                                            <?php echo csrf_field(); ?>
                                                            <div class="flex items-center justify-between mb-3">
                                                                <div class="flex items-center gap-2">
                                                                    <i class="fa fa-university text-blue-600 text-xs"></i>
                                                                    <h4 class="text-xs font-bold text-blue-700 uppercase">Edit Rekening Pembayaran</h4>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="space-y-2">
                                                                <div>
                                                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Bank</label>
                                                                    <input type="text" name="nama_bank_ppn" 
                                                                        value="<?php echo e($firstRental->nama_bank_ppn); ?>" 
                                                                        placeholder="Contoh: BCA, Mandiri, BNI"
                                                                        class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded px-2 py-1.5 text-xs">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-xs font-semibold text-gray-700 mb-1">No. Rekening</label>
                                                                    <input type="text" name="no_rekening_ppn" 
                                                                        value="<?php echo e($firstRental->no_rekening_ppn); ?>" 
                                                                        placeholder="Nomor rekening"
                                                                        class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded px-2 py-1.5 text-xs">
                                                                </div>
                                                                <div>
                                                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Pemilik</label>
                                                                    <input type="text" name="nama_pemilik_ppn" 
                                                                        value="<?php echo e($firstRental->nama_pemilik_ppn); ?>" 
                                                                        placeholder="Nama pemilik rekening"
                                                                        class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded px-2 py-1.5 text-xs">
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="flex gap-2 mt-3">
                                                                <button type="submit" 
                                                                    class="flex-1 inline-flex items-center justify-center gap-1 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold py-2 rounded transition-all">
                                                                    <i class="fa fa-save"></i>
                                                                    Simpan
                                                                </button>
                                                                <button type="button" onclick="toggleEditRekeningPpnBooking()" 
                                                                    class="flex-1 inline-flex items-center justify-center gap-1 bg-gray-500 hover:bg-gray-600 text-white text-xs font-semibold py-2 rounded transition-all">
                                                                    <i class="fa fa-times"></i>
                                                                    Batal
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            
                                            <script>
                                                function toggleEditRekeningPpnBooking() {
                                                    const readOnly = document.getElementById('rekeningPpnReadOnly');
                                                    const editForm = document.getElementById('rekeningPpnEditForm');
                                                    
                                                    if (readOnly.style.display === 'none') {
                                                        readOnly.style.display = 'block';
                                                        editForm.style.display = 'none';
                                                    } else {
                                                        readOnly.style.display = 'none';
                                                        editForm.style.display = 'block';
                                                    }
                                                }
                                            </script>
                                        <?php endif; ?> 

                                    
                                    
                                    <?php if($totalDp > 0): ?>
                                        <div class="py-2 border-b border-dashed border-gray-100">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-sm text-gray-500 font-semibold">DP Terbayar</span>
                                                <span class="text-sm font-semibold text-blue-600">- Rp <?php echo e(number_format($totalDp, 0, ',', '.')); ?></span>
                                            </div>
                                            
                                            
                                            <div class="flex justify-between items-center pl-4 mt-1">
                                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                                    <i class="fa fa-arrow-turn-down-right"></i>
                                                    DP dari <?php echo e($rentals->where('nominal_dp', '>', 0)->count()); ?> Rental
                                                    <?php if($rentals->where('nominal_dp', '>', 0)->count() > 1): ?>
                                                        (@ Rp <?php echo e(number_format($rentals->where('nominal_dp', '>', 0)->first()->nominal_dp ?? 0, 0, ',', '.')); ?>/unit)
                                                    <?php endif; ?>
                                                </span>
                                                <span class="text-xs font-medium text-gray-600">
                                                    Rp <?php echo e(number_format($totalDpRentals, 0, ',', '.')); ?>

                                                </span>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    
                                    <?php if(isset($totalInvoicePaymentsDisplay) && $totalInvoicePaymentsDisplay > 0): ?>
                                        <div class="py-2 border-b border-dashed border-gray-100">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-sm text-gray-500 font-semibold">
                                                    <i class="fa fa-file-invoice text-blue-500"></i>
                                                    Pembayaran via Invoice
                                                </span>
                                                <span class="text-sm font-semibold text-green-600">- Rp <?php echo e(number_format($totalInvoicePaymentsDisplay, 0, ',', '.')); ?></span>
                                            </div>
                                            
                                            
                                            <?php if(isset($invoicePaymentBreakdown) && count($invoicePaymentBreakdown) > 0): ?>
                                                <?php $__currentLoopData = $invoicePaymentBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        // Hitung periode terbayar berdasarkan proporsi pembayaran
                                                        $invoice = $payment['invoice'];
                                                        $totalPeriode = isset($payment['periode_count']) ? $payment['periode_count'] : 1;
                                                        $grandTotal = $invoice->computeTotal();
                                                        $paymentPercentage = $grandTotal > 0 ? ($payment['grand_total_paid'] / $grandTotal) : 0;
                                                        $periodeTerbayar = round($totalPeriode * $paymentPercentage, 1);
                                                    ?>
                                                    <div class="flex justify-between items-center pl-4 mt-1">
                                                        <span class="text-xs text-blue-600 flex items-center gap-1">
                                                            <i class="fa fa-file-invoice-dollar"></i>
                                                            <?php echo e($payment['invoice_no']); ?> 
                                                            (<?php echo e($payment['vehicle_count']); ?> unit
                                                            <?php if($totalPeriode > 1): ?>
                                                                <span class="text-orange-600 font-semibold">
                                                                    - <?php echo e($periodeTerbayar); ?> dari <?php echo e($totalPeriode); ?> periode
                                                                </span>
                                                            <?php endif; ?>
                                                            ) PPN <?php echo e(number_format($ppnPersen, 0)); ?>%, PPH <?php echo e(number_format($pphPersen, 0)); ?>%
                                                        </span>
                                                        <span class="text-xs font-medium text-blue-600">
                                                            Rp <?php echo e(number_format($payment['grand_total_paid'], 0, ',', '.')); ?>

                                                        </span>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    
                                    
                                    <?php if($totalPelunasan > 0): ?>
                                        <div class="py-2 border-b border-dashed border-gray-100">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-sm text-gray-500 font-semibold">Pelunasan Terbayar</span>
                                                <span class="text-sm font-semibold text-green-600">- Rp <?php echo e(number_format($totalPelunasan, 0, ',', '.')); ?></span>
                                            </div>
                                            
                                            
                                            <?php
                                                // Hitung rental yang sudah pelunasan: nominal_pelunasan > 0 ATAU lunas langsung
                                                $rentalPelunasanCount = $rentals->filter(function($rental) {
                                                    return ($rental->nominal_pelunasan > 0) || 
                                                           ($rental->jenis_pembayaran == 'lunas' && $rental->bukti_lunas);
                                                })->count();
                                            ?>
                                            <div class="flex justify-between items-center pl-4 mt-1">
                                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                                    <i class="fa fa-arrow-turn-down-right"></i>
                                                    Pelunasan dari <?php echo e($rentalPelunasanCount); ?> Rental
                                                  
                                                </span>
                                                <span class="text-xs font-medium text-gray-600">
                                                    Rp <?php echo e(number_format($totalPelunasanRentals, 0, ',', '.')); ?>

                                                </span>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    
                                    <div class="pt-2 rounded-xl bg-gradient-to-br from-green-50 to-emerald-50 px-4 py-3">
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm font-bold text-gray-700">
                                                <?php if($isBulananTahunan): ?>
                                                    Total (untuk informasi)
                                                <?php else: ?>
                                                    Total
                                                <?php endif; ?>
                                            </span>
                                            <div class="flex items-center gap-3">
                                                <span class="text-2xl font-black text-green-600">Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></span>
                                                
                                                
                                                <?php if($globalPaymentStatus === 'paid'): ?>
                                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-green-100 border-2 border-green-400 rounded-lg text-xs font-bold text-green-700">
                                                        <i class="fa fa-check-circle"></i>
                                                        LUNAS
                                                    </span>
                                                <?php elseif($globalPaymentStatus === 'partial'): ?>
                                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-orange-100 border-2 border-orange-400 rounded-lg text-xs font-bold text-orange-700">
                                                        <i class="fa fa-clock"></i>
                                                        PARTIAL
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-100 border-2 border-gray-400 rounded-lg text-xs font-bold text-gray-700">
                                                        <i class="fa fa-times-circle"></i>
                                                        BELUM BAYAR
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                        </div>
                                    </div>

                                    
                                    <?php if($sisaTagihan > 0): ?>
                                        <div class="pt-2 rounded-xl bg-gradient-to-br from-red-50 to-pink-50 px-4 py-3">
                                            <div class="flex justify-between items-center">
                                                <span class="text-sm font-bold text-gray-700">Sisa Tagihan</span>
                                                <span class="text-xl font-black text-red-600">Rp <?php echo e(number_format($sisaTagihan, 0, ',', '.')); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    
                                    <?php if($isBulananTahunan): ?>
                                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mt-2">
                                            <div class="flex items-start gap-2">
                                                <i class="fa fa-info-circle text-amber-600 mt-0.5"></i>
                                                <div class="text-xs text-amber-800">
                                                    <strong>Catatan Rental Bulanan/Tahunan:</strong>
                                                    <ul class="list-disc list-inside mt-1 space-y-0.5">
                                                        <li>Patokan status <strong>LUNAS</strong> menggunakan <strong>Subtotal</strong> (tanpa pajak) = Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></li>
                                                        <li>PPN dan PPH di atas hanya untuk informasi/referensi</li>
                                                        <li>Pembayaran dilakukan per periode via Invoice</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            
                            <div id="ringkasanBookingEditForm" class="px-5 py-4" style="display: none;">
                                <form action="<?php echo e(route('booking.updateRingkasan', $no_rental)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <div class="space-y-4">
                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fa fa-car text-blue-600"></i> Biaya Kendaraan (Rp)
                                            </label>
                                            <input type="number" 
                                                   name="biaya_kendaraan" 
                                                   id="inputBiayaKendaraan" 
                                                   step="1000" 
                                                   min="0"
                                                   value="<?php echo e(old('biaya_kendaraan', $totalBiayaKendaraan)); ?>"
                                                   placeholder="0"
                                                   oninput="calculateBookingTotals()"
                                                   class="w-full border-2 border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-xl px-4 py-3 text-sm bg-white transition-all">
                                            <p class="text-xs text-gray-500 mt-1">Total biaya sewa kendaraan murni</p>
                                        </div>

                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fa fa-user-tie text-blue-600"></i> Biaya Driver (Rp)
                                            </label>
                                            <input type="number" 
                                                   name="biaya_driver" 
                                                   id="inputBiayaDriver" 
                                                   step="1000" 
                                                   min="0"
                                                   value="<?php echo e(old('biaya_driver', $totalBiayaDriver)); ?>"
                                                   placeholder="0"
                                                   oninput="calculateBookingTotals()"
                                                   class="w-full border-2 border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-xl px-4 py-3 text-sm bg-white transition-all">
                                            <p class="text-xs text-gray-500 mt-1">Total biaya sopir</p>
                                        </div>

                                        
                                        <div class="bg-blue-50 border-2 border-blue-200 rounded-lg px-4 py-3">
                                            <div class="flex justify-between items-center">
                                                <span class="text-sm font-bold text-gray-700">Subtotal</span>
                                                <span id="subtotalPreview" class="text-lg font-bold text-blue-600">Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
                                            </div>
                                            <input type="hidden" name="subtotal" id="inputSubtotal" value="<?php echo e($subtotal); ?>">
                                        </div>

                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fa fa-plus-circle text-green-600"></i> PPN (%)
                                            </label>
                                            <input type="number" 
                                                   name="ppn_persen" 
                                                   id="inputPpnBooking" 
                                                   step="0.01" 
                                                   min="0" 
                                                   max="100"
                                                   value="<?php echo e(old('ppn_persen', $ppnPersen)); ?>"
                                                   placeholder="0.00"
                                                   oninput="calculateBookingTotals()"
                                                   class="w-full border-2 border-gray-200 focus:border-green-400 focus:ring-2 focus:ring-green-100 rounded-xl px-4 py-3 text-sm bg-white transition-all">
                                            <p class="text-xs text-gray-500 mt-1">
                                                Nominal: <span id="ppnNominalPreview" class="font-semibold text-green-600">Rp <?php echo e(number_format($ppnNominal, 0, ',', '.')); ?></span>
                                            </p>
                                        </div>

                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fa fa-minus-circle text-red-600"></i> PPH (%)
                                            </label>
                                            <input type="number" 
                                                   name="pph_persen" 
                                                   id="inputPphBooking" 
                                                   step="0.01" 
                                                   min="0" 
                                                   max="100"
                                                   value="<?php echo e(old('pph_persen', $pphPersen)); ?>"
                                                   placeholder="0.00"
                                                   oninput="calculateBookingTotals()"
                                                   class="w-full border-2 border-gray-200 focus:border-red-400 focus:ring-2 focus:ring-red-100 rounded-xl px-4 py-3 text-sm bg-white transition-all">
                                            <p class="text-xs text-gray-500 mt-1">
                                                Nominal: <span id="pphNominalPreview" class="font-semibold text-red-600">Rp <?php echo e(number_format($pphNominal, 0, ',', '.')); ?></span>
                                            </p>
                                        </div>

                                        
                                        <?php if(false && !$isBulananTahunan): ?>
                                            <div>
                                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-money-bill text-blue-600"></i> DP Booking (Rp)
                                                </label>
                                                <input type="number" 
                                                       name="nominal_dp" 
                                                       id="inputDpBooking" 
                                                       step="1000" 
                                                       min="0"
                                                       value="<?php echo e(old('nominal_dp', $totalDpBooking)); ?>"
                                                       placeholder="0"
                                                       oninput="calculateBookingTotals()"
                                                       class="w-full border-2 border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-xl px-4 py-3 text-sm bg-white transition-all">
                                                <p class="text-xs text-gray-500 mt-1">DP khusus untuk booking (terpisah dari DP rentals)</p>
                                            </div>
                                        <?php endif; ?>

                                        
                                        <?php if(false): ?>
                                            <div>
                                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                                    <i class="fa fa-check-circle text-blue-600"></i> Pelunasan Booking (Rp)
                                                </label>
                                                <input type="number" 
                                                       name="nominal_pelunasan" 
                                                       id="inputPelunasanBooking" 
                                                       step="1000" 
                                                       min="0"
                                                       value="<?php echo e(old('nominal_pelunasan', $totalPelunasanBooking)); ?>"
                                                       placeholder="0"
                                                       oninput="calculateBookingTotals()"
                                                       class="w-full border-2 border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 rounded-xl px-4 py-3 text-sm bg-white transition-all">
                                                <p class="text-xs text-gray-500 mt-1">Pelunasan khusus untuk booking (terpisah dari pelunasan rentals)</p>
                                            </div>
                                        <?php endif; ?>

                                        
                                        <div class="bg-gray-100 border-2 border-gray-200 rounded-xl px-4 py-4 space-y-3">
                                            
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-bold text-gray-700">Total Biaya</span>
                                                
                                                <?php if(!$isBulananTahunan && $sisaTagihan > 0): ?>
                                                    <button type="button" 
                                                        onclick="toggleManualTotal()" 
                                                        id="btnToggleManualTotal"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-600 hover:bg-gray-700 text-white text-xs font-bold rounded-lg transition-all">
                                                        <i class="fa fa-edit"></i>
                                                        <span id="btnToggleManualTotalText">Edit Manual</span>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                            
                                            
                                            <div id="totalPreviewMode" class="space-y-2">
                                                <div class="flex justify-between items-center">
                                                    <span class="text-xs text-gray-500">Auto-calculate</span>
                                                    <span id="totalBiayaPreview" class="text-2xl font-black text-gray-800">Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></span>
                                                </div>
                                                <div class="flex justify-between items-center text-gray-600 text-xs border-t border-gray-300 pt-2">
                                                    <span>Sisa Tagihan</span>
                                                    <span id="sisaTagihanPreview" class="font-bold">Rp <?php echo e(number_format($sisaTagihan, 0, ',', '.')); ?></span>
                                                </div>
                                            </div>
                                            
                                            
                                            <div id="totalEditMode" style="display: none;">
                                                <div class="space-y-3">
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                                            <i class="fa fa-pen"></i>
                                                            Input Total Manual
                                                        </label>
                                                        <input type="number" 
                                                               id="inputTotalBiayaManual" 
                                                               step="1000" 
                                                               min="0"
                                                               value="<?php echo e($totalBiaya); ?>"
                                                               placeholder="Masukkan total manual"
                                                               oninput="updateManualTotal()"
                                                               class="w-full border-2 border-gray-300 focus:border-gray-500 focus:ring-2 focus:ring-gray-200 rounded-lg px-4 py-2.5 text-sm bg-white text-gray-800 placeholder-gray-400 font-bold transition-all">
                                                        <p class="text-xs text-gray-500 mt-1.5">
                                                            <i class="fa fa-info-circle"></i> Total akan diubah sesuai input manual Anda
                                                        </p>
                                                    </div>
                                                    <div class="flex justify-between items-center text-gray-600 text-xs border-t border-gray-300 pt-2">
                                                        <span>Sisa Tagihan</span>
                                                        <span id="sisaTagihanManualPreview" class="font-bold text-gray-800">Rp <?php echo e(number_format($sisaTagihan, 0, ',', '.')); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            
                                            <input type="hidden" name="total_biaya" id="inputTotalBiaya" value="<?php echo e($totalBiaya); ?>">
                                        </div>

                                        
                                        <div class="flex gap-3">
                                            <button type="submit" 
                                                class="flex-1 inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-3 rounded-xl shadow-md hover:shadow-lg transition-all">
                                                <i class="fa fa-save"></i>
                                                Simpan Semua Perubahan
                                            </button>
                                            <button type="button" 
                                                onclick="toggleEditRingkasanBooking()" 
                                                class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-bold py-3 rounded-xl shadow-md hover:shadow-lg transition-all">
                                                <i class="fa fa-times"></i>
                                                Batal
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        
                        <?php
                            // Cek apakah ADA rental yang sudah diisi dari detail rental (bukan dari booking)
                            $hasRentalFilledIndividually = false;
                            foreach ($rentals as $r) {
                                // Cek apakah rental ini diisi secara individual (punya data sendiri, bukan fallback dari booking)
                                $hasOwnMetode = !empty($r->metode_pembayaran);
                                $hasOwnJenis = !empty($r->jenis_pembayaran);
                                $hasOwnInvoice = !empty($r->invoice);
                                $hasOwnKelayakan = !empty($r->kelayakan);
                                
                                // Jika ada salah satu field yang diisi di rental, berarti user sudah mulai isi dari rental
                                if ($hasOwnMetode || $hasOwnJenis || $hasOwnInvoice || $hasOwnKelayakan) {
                                    $hasRentalFilledIndividually = true;
                                    break;
                                }
                            }
                        ?>
                        
                        <?php if(!$hasPenawaran && !in_array($booking->tipe, ['bulanan', 'tahunan']) && !$hasMixedTypes && !$hasRentalFilledIndividually): ?>
                        <div class="section-card">
                            <div class="section-header">
                                <div class="flex items-center gap-3">
                                    <div class="section-icon bg-indigo-100 text-indigo-600">
                                        <i class="fa fa-file-invoice-dollar"></i>
                                    </div>
                                    <div>
                                        <h2 class="font-bold text-gray-800 text-sm">Pembayaran & Dokumen</h2>
                                        <p class="text-xs text-gray-400">Kelengkapan data transaksi</p>
                                    </div>
                                </div>
                            </div>

                            <?php
                                $allFilled = $booking && $booking->metode_pembayaran && $booking->jenis_pembayaran && 
                                            ($booking->bukti_lunas || $booking->bukti_dp) && 
                                            $booking->invoice && $booking->kelayakan;
                            ?>

                            <form action="<?php echo e(route('booking.updatePembayaranDokumen', $no_rental)); ?>" method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                
                                <div class="p-5 space-y-4">
                                    
                                    
                                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                                        <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                            <div class="flex items-center gap-2">
                                                <i class="fa fa-credit-card text-blue-500"></i>
                                                <span class="text-sm font-bold text-gray-700">1. Metode Pembayaran</span>
                                            </div>
                                            <?php if($booking && $booking->metode_pembayaran): ?>
                                                <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                                    <i class="fa fa-check-circle"></i> Tersimpan
                                                </span>
                                            <?php else: ?>
                                                <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                                                    <i class="fa fa-circle"></i> Belum Diisi
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="p-4">
                                            <?php if($booking && $booking->metode_pembayaran): ?>
                                                <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-green-600 font-semibold">Metode: <span class="text-sm font-bold text-gray-800"><?php echo e(strtoupper($booking->metode_pembayaran)); ?></span></p>
                                                </div>
                                            <?php else: ?>
                                                <select name="metode_pembayaran" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white">
                                                    <option value="">-- Pilih Metode --</option>
                                                    <option value="tunai">Tunai</option>
                                                    <option value="transfer">Transfer</option>
                                                </select>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    
                                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                                        <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                            <div class="flex items-center gap-2">
                                                <i class="fa fa-money-check-alt text-green-500"></i>
                                                <span class="text-sm font-bold text-gray-700">2. Jenis Pembayaran</span>
                                            </div>
                                            <?php if($booking && $booking->jenis_pembayaran): ?>
                                                <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                                    <i class="fa fa-check-circle"></i> Tersimpan
                                                </span>
                                            <?php else: ?>
                                                <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                                                    <i class="fa fa-circle"></i> Belum Diisi
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="p-4">
                                            <?php if($booking && $booking->jenis_pembayaran): ?>
                                                
                                                <div class="space-y-3">
                                                    <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                                                        <p class="text-xs text-green-600 font-semibold mb-0.5">Jenis: <span class="text-sm font-bold text-gray-800"><?php echo e(strtoupper($booking->jenis_pembayaran)); ?></span></p>
                                                    </div>
                                                    <?php if($booking->jenis_pembayaran === 'lunas' && $booking->bukti_lunas): ?>
                                                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                            <p class="text-xs font-bold text-green-600 mb-2">Bukti Lunas:</p>
                                                            <a href="<?php echo e(asset($booking->bukti_lunas)); ?>" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                                <i class="fa fa-file"></i> <?php echo e(basename($booking->bukti_lunas)); ?>

                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if($booking->jenis_pembayaran === 'dp'): ?>
                                                        <?php if($booking->nominal_dp): ?>
                                                            <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                                                                <p class="text-xs text-blue-600 mb-1">Nominal DP: <span class="text-sm font-bold text-blue-700">Rp <?php echo e(number_format($booking->nominal_dp, 0, ',', '.')); ?></span></p>
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php if($booking->bukti_dp): ?>
                                                            <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                                <p class="text-xs font-bold text-blue-600 mb-2">Bukti DP:</p>
                                                                <a href="<?php echo e(asset($booking->bukti_dp)); ?>" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                                    <i class="fa fa-file"></i> <?php echo e(basename($booking->bukti_dp)); ?>

                                                                </a>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        
                                                        <?php if($booking->bukti_pelunasan): ?>
                                                            <div class="bg-white border border-green-200 rounded-lg p-3">
                                                                <p class="text-xs font-bold text-green-600 mb-2"><i class="fa fa-check-circle"></i> Bukti Pelunasan:</p>
                                                                <a href="<?php echo e(asset($booking->bukti_pelunasan)); ?>" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                                    <i class="fa fa-file"></i> <?php echo e(basename($booking->bukti_pelunasan)); ?>

                                                                </a>
                                                                <?php if($booking->nominal_pelunasan): ?>
                                                                    <p class="text-xs text-green-600 mt-2">Nominal: Rp <?php echo e(number_format($booking->nominal_pelunasan, 0, ',', '.')); ?></p>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg px-4 py-3">
                                                                <p class="text-xs font-bold text-yellow-700 mb-1"><i class="fa fa-exclamation-triangle"></i> Pelunasan Belum Diupload</p>
                                                                <p class="text-xs text-blue-600"><i class="fa fa-info-circle"></i> Upload pelunasan di bawah jika sudah bayar</p>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                
                                                <div class="space-y-3">
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Jenis Pembayaran</label>
                                                        <select name="jenis_pembayaran" id="booking_jenis_pembayaran_select" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white">
                                                            <option value="">-- Pilih Jenis --</option>
                                                            <option value="lunas">Lunas</option>
                                                            <option value="dp">DP (Down Payment)</option>
                                                        </select>
                                                    </div>

                                                    
                                                    <div id="booking_nominal_dp_wrapper" style="display: none;">
                                                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nominal DP</label>
                                                        <input type="number" name="nominal_dp" id="booking_nominal_dp_input" placeholder="Masukkan nominal DP" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white">
                                                        <p class="text-xs text-gray-500 mt-1">Total biaya: Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></p>
                                                    </div>

                                                    
                                                    <div id="booking_bukti_lunas_wrapper" style="display: none;">
                                                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Bukti Lunas</label>
                                                        <input type="file" name="bukti_lunas" id="booking_bukti_lunas_input" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                                    </div>

                                                    
                                                    <div id="booking_bukti_dp_wrapper" style="display: none;">
                                                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Bukti DP</label>
                                                        <input type="file" name="bukti_dp" id="booking_bukti_dp_input" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                                    </div>

                                                    
                                                    <div id="booking_bukti_pelunasan_wrapper" style="display: none;">
                                                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Bukti Pelunasan (opsional)</label>
                                                        <input type="file" name="bukti_pelunasan" id="booking_bukti_pelunasan_input" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                                        <input type="number" name="nominal_pelunasan" placeholder="Nominal pelunasan" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-white mt-2">
                                                        <p class="text-xs text-gray-500 mt-1">Upload jika pelunasan sudah selesai</p>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    
                                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                                        <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                            <div class="flex items-center gap-2">
                                                <i class="fa fa-file-invoice text-indigo-500"></i>
                                                <span class="text-sm font-bold text-gray-700">3. Invoice</span>
                                            </div>
                                            <?php if($booking && $booking->invoice): ?>
                                                <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                                    <i class="fa fa-check-circle"></i> Tersimpan
                                                </span>
                                            <?php else: ?>
                                                <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                                                    <i class="fa fa-circle"></i> Belum Diisi
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="p-4">
                                            <?php if($booking && $booking->invoice): ?>
                                                <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                    <p class="text-xs font-bold text-indigo-600 mb-2">File Invoice:</p>
                                                    <a href="<?php echo e(asset($booking->invoice)); ?>" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                        <i class="fa fa-file"></i> <?php echo e(basename($booking->invoice)); ?>

                                                    </a>
                                                </div>
                                            <?php else: ?>
                                                <div>
                                                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Invoice</label>
                                                    <input type="file" name="invoice" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF (Max 5MB)</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    
                                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                                        <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                            <div class="flex items-center gap-2">
                                                <i class="fa fa-file-shield text-teal-500"></i>
                                                <span class="text-sm font-bold text-gray-700">4. Surat Kelayakan</span>
                                            </div>
                                            <?php if($booking && $booking->kelayakan): ?>
                                                <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-600 font-semibold">
                                                    <i class="fa fa-check-circle"></i> Tersimpan
                                                </span>
                                            <?php else: ?>
                                                <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                                                    <i class="fa fa-circle"></i> Belum Diisi
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="p-4">
                                            <?php if($booking && $booking->kelayakan): ?>
                                                <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                    <p class="text-xs font-bold text-teal-600 mb-2">File Kelayakan:</p>
                                                    <a href="<?php echo e(asset($booking->kelayakan)); ?>" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                                        <i class="fa fa-file"></i> <?php echo e(basename($booking->kelayakan)); ?>

                                                    </a>
                                                </div>
                                            <?php else: ?>
                                                <div>
                                                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Upload Surat Kelayakan</label>
                                                    <input type="file" name="kelayakan" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF (Max 5MB)</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    
                                    <?php if(!$allFilled): ?>
                                        <div class="pt-2">
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm py-3 rounded-lg font-bold shadow-sm transition-colors">
                                                <i class="fa fa-save"></i> Simpan Data Yang Diisi
                                            </button>
                                            <p class="text-xs text-gray-500 mt-2 text-center italic">
                                                <i class="fa fa-info-circle"></i> Isi yang diperlukan saja, yang sudah disimpan tidak akan berubah
                                            </p>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </form>

                            
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const jenisSelect = document.getElementById('booking_jenis_pembayaran_select');
                                    if (!jenisSelect) return;

                                    jenisSelect.addEventListener('change', function() {
                                        const jenis = this.value;
                                        const nominalDpWrapper = document.getElementById('booking_nominal_dp_wrapper');
                                        const buktiLunasWrapper = document.getElementById('booking_bukti_lunas_wrapper');
                                        const buktiDpWrapper = document.getElementById('booking_bukti_dp_wrapper');
                                        const buktiPelunasanWrapper = document.getElementById('booking_bukti_pelunasan_wrapper');
                                        const nominalDpInput = document.getElementById('booking_nominal_dp_input');
                                        const buktiLunasInput = document.getElementById('booking_bukti_lunas_input');
                                        const buktiDpInput = document.getElementById('booking_bukti_dp_input');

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

                            
                            <script>
                                // Toggle Edit Ringkasan Biaya Booking
                                function toggleEditRingkasanBooking() {
                                    const readOnly = document.getElementById('ringkasanBookingReadOnly');
                                    const editForm = document.getElementById('ringkasanBookingEditForm');
                                    const btnEdit = document.getElementById('btnEditRingkasanBooking');
                                    
                                    if (editForm.style.display === 'none') {
                                        // Switch to EDIT mode
                                        readOnly.style.display = 'none';
                                        editForm.style.display = 'block';
                                        
                                        // Update button text & icon
                                        if (btnEdit) {
                                            btnEdit.innerHTML = '<i class="fa fa-times"></i><span>Batal</span>';
                                            btnEdit.classList.remove('bg-green-600', 'hover:bg-green-700');
                                            btnEdit.classList.add('bg-red-600', 'hover:bg-red-700');
                                        }
                                    } else {
                                        // Switch to READONLY mode
                                        readOnly.style.display = 'block';
                                        editForm.style.display = 'none';
                                        
                                        // Update button text & icon
                                        if (btnEdit) {
                                            btnEdit.innerHTML = '<i class="fa fa-edit"></i><span>Edit</span>';
                                            btnEdit.classList.remove('bg-red-600', 'hover:bg-red-700');
                                            btnEdit.classList.add('bg-green-600', 'hover:bg-green-700');
                                        }
                                    }
                                }

                                // Auto-calculate PPN/PPH Nominal & Total
                                document.addEventListener('DOMContentLoaded', function() {
                                    const inputPpn = document.getElementById('inputPpnBooking');
                                    const inputPph = document.getElementById('inputPphBooking');
                                    const ppnPreview = document.getElementById('ppnNominalPreview');
                                    const pphPreview = document.getElementById('pphNominalPreview');
                                    const totalPreview = document.getElementById('totalPreview');
                                    
                                    if (!inputPpn || !inputPph) return;
                                    
                                    const subtotal = <?php echo e($subtotal); ?>;
                                    
                                    function hitungUlang() {
                                        const ppnPersen = parseFloat(inputPpn.value) || 0;
                                        const ppnNominal = Math.round(subtotal * ppnPersen / 100);
                                        const afterPpn = subtotal + ppnNominal;
                                        
                                        const pphPersen = parseFloat(inputPph.value) || 0;
                                        const pphNominal = Math.round(afterPpn * pphPersen / 100);
                                        
                                        const total = afterPpn - pphNominal;
                                        
                                        // Update preview
                                        if (ppnPreview) ppnPreview.textContent = 'Rp ' + ppnNominal.toLocaleString('id-ID');
                                        if (pphPreview) pphPreview.textContent = 'Rp ' + pphNominal.toLocaleString('id-ID');
                                        if (totalPreview) totalPreview.textContent = 'Rp ' + total.toLocaleString('id-ID');
                                    }
                                    
                                    inputPpn.addEventListener('input', hitungUlang);
                                    inputPph.addEventListener('input', hitungUlang);
                                    
                                    // Trigger on load
                                    hitungUlang();
                                });
                            </script>

                        </div>
                        <?php endif; ?> 

                        
                        
                        <?php if(!in_array($booking->tipe, ['bulanan', 'tahunan']) && !$hasMixedTypes && $booking && $booking->jenis_pembayaran === 'dp' && $booking->bukti_dp && !$booking->bukti_pelunasan && $sisaTagihan > 0): ?>
                            <div class="section-card">
                                <div class="section-header">
                                    <div class="flex items-center gap-3">
                                        <div class="section-icon bg-yellow-100 text-yellow-600">
                                            <i class="fa fa-exclamation-triangle"></i>
                                        </div>
                                        <div>
                                            <h2 class="font-bold text-gray-800 text-sm">Upload Pelunasan Booking</h2>
                                            <p class="text-xs text-gray-400">Sisa pembayaran dari DP Booking</p>
                                        </div>
                                    </div>
                                    <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-600 font-semibold">
                                        <i class="fa fa-clock"></i> Menunggu Pelunasan
                                    </span>
                                </div>

                                <div class="p-5">
                                    <?php 
                                        $sisaPelunasanBooking = $totalBiaya - ($booking->nominal_dp ?? 0) - $totalDpRentals;
                                    ?>
                                    
                                    <form action="<?php echo e(route('booking.updatePelunasan', $no_rental)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="nominal_pelunasan" value="<?php echo e($sisaPelunasanBooking); ?>">
                                        
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fa fa-file-upload"></i> Upload Bukti Pelunasan
                                            </label>
                                            <p class="text-xs text-blue-600 mb-2 bg-blue-50 border border-blue-200 rounded-lg px-3 py-2">
                                                <i class="fa fa-info-circle"></i> 
                                                <strong>Nominal Pelunasan yang akan dikirim ke Cashflow:</strong> 
                                                <span class="font-bold text-blue-700">Rp <?php echo e(number_format($sisaPelunasanBooking, 0, ',', '.')); ?></span>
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
                                            <span>Kirim Pelunasan</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>

                        
                        <!-- <?php if($booking): ?>
                            <div class="section-card">
                                <div class="section-header">
                                    <div class="flex items-center gap-3">
                                        <div class="section-icon bg-blue-100 text-blue-600">
                                            <i class="fa fa-file-alt"></i>
                                        </div>
                                        <div>
                                            <h2 class="font-bold text-gray-800 text-sm">Status Dokumen</h2>
                                            <p class="text-xs text-gray-400">Kelengkapan berkas</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-5 py-4 space-y-3">
                                    <div class="flex items-center justify-between py-2">
                                        <span class="text-sm text-gray-600">Kelengkapan:</span>
                                        <?php if($booking->status_dokumen === 'lengkap'): ?>
                                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                                <i class="fa fa-check-circle"></i>
                                                Lengkap
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                                <i class="fa fa-exclamation-circle"></i>
                                                Belum Lengkap
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="flex items-center justify-between py-2">
                                        <span class="text-sm text-gray-600">Pembayaran:</span>
                                        <?php
                                            $paymentStatus = [
                                                'belum_bayar' => ['text' => 'Belum Bayar', 'class' => 'bg-red-100 text-red-700'],
                                                'dp' => ['text' => 'DP', 'class' => 'bg-blue-100 text-blue-700'],
                                                'lunas' => ['text' => 'Lunas', 'class' => 'bg-green-100 text-green-700'],
                                            ];
                                            $status = $paymentStatus[$booking->status_pembayaran] ?? ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-700'];
                                        ?>
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold <?php echo e($status['class']); ?>">
                                            <i class="fa fa-circle text-[6px]"></i>
                                            <?php echo e($status['text']); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?> -->

                        
                        <?php if(!$hasMixedTypes): ?>
                        <div class="section-card">
                            <div class="section-header">
                                <div class="flex items-center gap-3">
                                    <div class="section-icon bg-gray-100 text-gray-600">
                                        <i class="fa fa-exchange-alt"></i>
                                    </div>
                                    <div>
                                        <h2 class="font-bold text-gray-800 text-sm">Update Status (Semua)</h2>
                                        <p class="text-xs text-gray-400">Kelola tahapan rental semua kendaraan</p>
                                    </div>
                                </div>
                                <span class="text-xs px-2 py-1 rounded-full bg-indigo-100 text-indigo-700 font-semibold">
                                    <i class="fa fa-layer-group"></i> <?php echo e($rentals->count()); ?> Unit
                                </span>
                            </div>
                            <div class="px-5 py-4 space-y-3">
                                <?php
                                    // Get status dari rental pertama sebagai referensi (asumsi semua rental punya status sama)
                                    $currentBulkStatus = $firstRental->status;
                                    
                                    // Cek apakah booking dari penawaran
                                    $isFromPenawaran = $hasPenawaran;
                                    
                                    // Cek tipe rental (harian, bulanan, tahunan)
                                    $tipeSewa = $booking->tipe ?? 'harian';
                                    $isTipeHarian = $tipeSewa === 'harian';
                                    
                                    // Check kelengkapan dokumen untuk bulk - HANYA untuk tipe HARIAN
                                    // Untuk bulanan/tahunan ATAU dari penawaran, langsung set TRUE (tidak perlu validasi dokumen)
                                    $isBulkDokumenLengkap = true; // Default TRUE untuk bulanan/tahunan/penawaran
                                    
                                    if ($isTipeHarian && !$isFromPenawaran && $booking) {
                                        // PERTAMA: Cek apakah sudah LUNAS - jika LUNAS, langsung TRUE
                                        if (isset($globalPaymentStatus) && $globalPaymentStatus === 'paid') {
                                            $isBulkDokumenLengkap = true;
                                        } else {
                                            // Cek dokumen di BOOKING level
                                            $isMetodeLengkap = !empty($booking->metode_pembayaran);
                                            $isJenisLengkap = !empty($booking->jenis_pembayaran);
                                            $isBuktiLengkap = false;
                                            
                                            if ($booking->jenis_pembayaran === 'lunas') {
                                                $isBuktiLengkap = !empty($booking->bukti_lunas);
                                            } elseif ($booking->jenis_pembayaran === 'dp') {
                                                $isBuktiLengkap = !empty($booking->bukti_dp) && !empty($booking->bukti_pelunasan);
                                            }
                                            
                                            $isInvoiceLengkap = !empty($booking->invoice);
                                            $isKelayakanLengkap = !empty($booking->kelayakan);
                                            $isBookingDokumenLengkap = $isMetodeLengkap && $isJenisLengkap && $isBuktiLengkap && $isInvoiceLengkap && $isKelayakanLengkap;
                                            
                                            // Cek juga dokumen di RENTAL level (per kendaraan)
                                            $allRentalsDokumenLengkap = true;
                                            foreach ($rentals as $r) {
                                                $rentalMetode = !empty($r->metode_pembayaran);
                                                $rentalJenis = !empty($r->jenis_pembayaran);
                                                $rentalBukti = false;
                                                
                                                if ($r->jenis_pembayaran === 'lunas') {
                                                    $rentalBukti = !empty($r->bukti_lunas);
                                                } elseif ($r->jenis_pembayaran === 'dp') {
                                                    $rentalBukti = !empty($r->bukti_dp) && !empty($r->bukti_pelunasan);
                                                }
                                                
                                                $rentalInvoice = !empty($r->invoice);
                                                $rentalKelayakan = !empty($r->kelayakan);
                                                $isRentalDokumenLengkap = $rentalMetode && $rentalJenis && $rentalBukti && $rentalInvoice && $rentalKelayakan;
                                                
                                                if (!$isRentalDokumenLengkap) {
                                                    $allRentalsDokumenLengkap = false;
                                                    break;
                                                }
                                            }
                                            
                                            // Bulk dianggap lengkap jika BOOKING lengkap ATAU SEMUA RENTAL lengkap
                                            $isBulkDokumenLengkap = $isBookingDokumenLengkap || $allRentalsDokumenLengkap;
                                        }
                                    }
                                ?>

                                
                                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl px-4 py-3">
                                    <p class="text-xs text-blue-600 font-semibold mb-1">Status Saat Ini (Semua Kendaraan):</p>
                                    <div class="flex items-center gap-2">
                                        <?php
                                            $statusBadge = [
                                                'Pending' => ['class' => 'bg-gray-100 text-gray-700', 'icon' => 'fa-hourglass-half'],
                                                'booking' => ['class' => 'bg-blue-100 text-blue-700', 'icon' => 'fa-calendar-check'],
                                                'aktif' => ['class' => 'bg-green-100 text-green-700', 'icon' => 'fa-car'],
                                                'selesai' => ['class' => 'bg-purple-100 text-purple-700', 'icon' => 'fa-flag-checkered'],
                                                'batal' => ['class' => 'bg-red-100 text-red-700', 'icon' => 'fa-times-circle'],
                                            ];
                                            $badge = $statusBadge[$currentBulkStatus] ?? ['class' => 'bg-gray-100 text-gray-700', 'icon' => 'fa-circle'];
                                        ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-bold <?php echo e($badge['class']); ?>">
                                            <i class="fa <?php echo e($badge['icon']); ?>"></i>
                                            <?php echo e(ucfirst($currentBulkStatus)); ?>

                                        </span>
                                    </div>
                                </div>

                                
                                
                                
                                <?php if($isTipeHarian && !$isFromPenawaran && !$isBulkDokumenLengkap && isset($globalPaymentStatus) && $globalPaymentStatus !== 'paid' && $currentBulkStatus === 'aktif'): ?>
                                    <div class="flex items-start gap-3 bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-xl">
                                        <i class="fa fa-exclamation-triangle mt-0.5 flex-shrink-0"></i>
                                        <p class="text-xs">Lengkapi data pembayaran terlebih dahulu sebelum menyelesaikan rental.</p>
                                    </div>
                                <?php endif; ?>

                                
                                <?php if(!$isTipeHarian): ?>
                                    <div class="flex items-start gap-3 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl">
                                        <i class="fa fa-info-circle mt-0.5 flex-shrink-0"></i>
                                        <p class="text-xs"><strong>Tipe <?php echo e(ucfirst($tipeSewa)); ?>:</strong> Tidak memerlukan validasi dokumen pembayaran.</p>
                                    </div>
                                <?php endif; ?>

                                
                                <?php if($currentBulkStatus === 'Pending'): ?>
                                    
                                    <?php if($isBulkDokumenLengkap): ?>
                                        <form action="<?php echo e(route('booking.updateStatusBulk', $no_rental)); ?>" method="POST" onsubmit="return confirm('Konfirmasi booking untuk SEMUA <?php echo e($rentals->count()); ?> kendaraan?')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="booking">
                                            <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-600 text-sm py-2.5 border border-blue-200 rounded-lg font-semibold transition-colors">
                                                <i class="fa fa-calendar-check"></i> Konfirmasi Booking Semua
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    
                                    <?php if(!$isFromPenawaran && isset($globalPaymentStatus) && $globalPaymentStatus !== 'paid'): ?>
                                        <form action="<?php echo e(route('booking.updateStatusBulk', $no_rental)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan SEMUA <?php echo e($rentals->count()); ?> kendaraan?')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="batal">
                                            <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200 rounded-lg font-semibold transition-colors">
                                                <i class="fa fa-times-circle"></i> Batalkan Semua Rental
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                <?php elseif($currentBulkStatus === 'booking'): ?>
                                    
                                    
                                    
                                    <form action="<?php echo e(route('booking.updateStatusBulk', $no_rental)); ?>" method="POST" onsubmit="return confirm('Aktifkan SEMUA <?php echo e($rentals->count()); ?> rental? Kendaraan akan berstatus DISEWA.')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="aktif">
                                        <?php if(isset($globalPaymentStatus) && $globalPaymentStatus === 'paid'): ?>
                                            
                                            <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-green-100 hover:bg-green-200 text-green-700 text-sm py-2.5 border-2 border-green-400 rounded-lg font-bold transition-colors">
                                                <i class="fa fa-car"></i> Aktifkan Semua Rental
                                            </button>
                                        <?php else: ?>
                                            
                                            <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-green-50 hover:bg-green-100 text-green-600 text-sm py-2.5 border border-green-200 rounded-lg font-semibold transition-colors">
                                                <i class="fa fa-car"></i> Aktifkan Semua Rental
                                            </button>
                                        <?php endif; ?>
                                    </form>

                                    
                                    <?php if(!$isFromPenawaran && isset($globalPaymentStatus) && $globalPaymentStatus !== 'paid'): ?>
                                        <form action="<?php echo e(route('booking.updateStatusBulk', $no_rental)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan SEMUA <?php echo e($rentals->count()); ?> kendaraan?')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="batal">
                                            <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200 rounded-lg font-semibold transition-colors">
                                                <i class="fa fa-times-circle"></i> Batalkan Semua Rental
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                <?php elseif($currentBulkStatus === 'aktif'): ?>
                                    
                                    <?php if($isBulkDokumenLengkap): ?>
                                        <form action="<?php echo e(route('booking.updateStatusBulk', $no_rental)); ?>" method="POST" onsubmit="return confirm('Selesaikan SEMUA <?php echo e($rentals->count()); ?> rental? Kendaraan akan kembali TERSEDIA.')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="selesai">
                                            <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-purple-50 hover:bg-purple-100 text-purple-600 text-sm py-2.5 border border-purple-200 rounded-lg font-semibold transition-colors">
                                                <i class="fa fa-flag-checkered"></i> Selesaikan Semua Rental
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        
                                        <?php if($isTipeHarian): ?>
                                            <div class="bg-orange-50 border border-orange-200 rounded-xl px-4 py-3">
                                                <div class="flex items-center gap-3">
                                                    <i class="fa fa-lock text-orange-600"></i>
                                                    <p class="text-xs text-orange-700">
                                                        <strong>Rental tidak bisa diselesaikan.</strong><br>
                                                        Lengkapi semua dokumen pembayaran terlebih dahulu.
                                                    </p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                <?php elseif($currentBulkStatus === 'selesai'): ?>
                                    <div class="bg-purple-50 border border-purple-200 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <i class="fa fa-check-circle text-purple-600 text-xl"></i>
                                            <div class="flex-1">
                                                <p class="text-sm font-bold text-purple-700 mb-0.5">Semua Rental Selesai</p>
                                                <p class="text-xs text-purple-600"><?php echo e($rentals->count()); ?> kendaraan telah diselesaikan dan tersedia untuk rental baru.</p>
                                            </div>
                                        </div>
                                    </div>

                                <?php elseif($currentBulkStatus === 'batal'): ?>
                                    <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <i class="fa fa-times-circle text-red-600 text-xl"></i>
                                            <div class="flex-1">
                                                <p class="text-sm font-bold text-red-700 mb-0.5">Semua Rental Dibatalkan</p>
                                                <p class="text-xs text-red-600"><?php echo e($rentals->count()); ?> kendaraan telah dibatalkan.</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?> 

                    </div>
                <?php endif; ?> 

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
<?php $__env->stopSection(); ?>



<script>
    function calculateBookingTotals() {
        // Get input values
        const biayaKendaraan = parseFloat(document.getElementById('inputBiayaKendaraan')?.value) || 0;
        const biayaDriver = parseFloat(document.getElementById('inputBiayaDriver')?.value) || 0;
        const ppnPersen = parseFloat(document.getElementById('inputPpnBooking')?.value) || 0;
        const pphPersen = parseFloat(document.getElementById('inputPphBooking')?.value) || 0;
        const dpBooking = parseFloat(document.getElementById('inputDpBooking')?.value) || 0;
        const pelunasanBooking = parseFloat(document.getElementById('inputPelunasanBooking')?.value) || 0;
        
        // Get DP & Pelunasan dari Rentals (readonly, dari server)
        const dpRentals = <?php echo e($totalDpRentals); ?>;
        const pelunasanRentals = <?php echo e($totalPelunasanRentals); ?>;
        
        // Calculate Subtotal (Biaya Kendaraan + Biaya Driver)
        const subtotal = biayaKendaraan + biayaDriver;
        
        // Calculate PPN (ditambahkan ke subtotal)
        const ppnNominal = Math.round(subtotal * ppnPersen / 100);
        const afterPpn = subtotal + ppnNominal;
        
        // Calculate PPH (dikurangkan dari subtotal+PPN)
        const pphNominal = Math.round(afterPpn * pphPersen / 100);
        const total = afterPpn - pphNominal;
        
        // Calculate Sisa Tagihan (Total - semua DP - semua Pelunasan)
        const totalDpTerbayar = dpBooking + dpRentals;
        const totalPelunasanTerbayar = pelunasanBooking + pelunasanRentals;
        const sisa = Math.max(0, total - totalDpTerbayar - totalPelunasanTerbayar);
        
        // Update preview displays
        const subtotalPreview = document.getElementById('subtotalPreview');
        const ppnPreview = document.getElementById('ppnNominalPreview');
        const pphPreview = document.getElementById('pphNominalPreview');
        const totalPreview = document.getElementById('totalBiayaPreview');
        const sisaPreview = document.getElementById('sisaTagihanPreview');
        
        if (subtotalPreview) subtotalPreview.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        if (ppnPreview) ppnPreview.textContent = 'Rp ' + ppnNominal.toLocaleString('id-ID');
        if (pphPreview) pphPreview.textContent = 'Rp ' + pphNominal.toLocaleString('id-ID');
        if (totalPreview) totalPreview.textContent = 'Rp ' + total.toLocaleString('id-ID');
        if (sisaPreview) sisaPreview.textContent = 'Rp ' + sisa.toLocaleString('id-ID');
        
        // Update hidden input values (untuk dikirim ke server)
        const inputSubtotal = document.getElementById('inputSubtotal');
        const inputTotalBiaya = document.getElementById('inputTotalBiaya');
        
        if (inputSubtotal) inputSubtotal.value = subtotal;
        
        // Hanya update total jika BUKAN dalam mode manual
        const isManualMode = document.getElementById('totalEditMode')?.style.display !== 'none';
        if (!isManualMode && inputTotalBiaya) {
            inputTotalBiaya.value = total;
        }
    }
    
    // Toggle Manual Total (Opsi 2: Auto-calculate vs Manual Input)
    let isManualTotalMode = false;
    
    function toggleManualTotal() {
        const previewMode = document.getElementById('totalPreviewMode');
        const editMode = document.getElementById('totalEditMode');
        const btnText = document.getElementById('btnToggleManualTotalText');
        const inputManual = document.getElementById('inputTotalBiayaManual');
        const inputHidden = document.getElementById('inputTotalBiaya');
        
        if (!previewMode || !editMode || !btnText || !inputManual || !inputHidden) return;
        
        isManualTotalMode = !isManualTotalMode;
        
        if (isManualTotalMode) {
            // SWITCH TO MANUAL MODE
            previewMode.style.display = 'none';
            editMode.style.display = 'block';
            btnText.textContent = 'Auto Calculate';
            
            // Set manual input dengan nilai auto-calculate saat ini
            inputManual.value = inputHidden.value;
        } else {
            // SWITCH TO AUTO MODE
            previewMode.style.display = 'block';
            editMode.style.display = 'none';
            btnText.textContent = 'Edit Manual';
            
            // Re-calculate dengan nilai auto
            calculateBookingTotals();
        }
    }
    
    // Update Manual Total (dipanggil saat user ketik di input manual)
    function updateManualTotal() {
        const inputManual = document.getElementById('inputTotalBiayaManual');
        const inputHidden = document.getElementById('inputTotalBiaya');
        const sisaManualPreview = document.getElementById('sisaTagihanManualPreview');
        
        if (!inputManual || !inputHidden || !sisaManualPreview) return;
        
        const totalManual = parseFloat(inputManual.value) || 0;
        
        // Get DP & Pelunasan
        const dpBooking = parseFloat(document.getElementById('inputDpBooking')?.value) || 0;
        const pelunasanBooking = parseFloat(document.getElementById('inputPelunasanBooking')?.value) || 0;
        const dpRentals = <?php echo e($totalDpRentals); ?>;
        const pelunasanRentals = <?php echo e($totalPelunasanRentals); ?>;
        
        const totalDpTerbayar = dpBooking + dpRentals;
        const totalPelunasanTerbayar = pelunasanBooking + pelunasanRentals;
        const sisaManual = Math.max(0, totalManual - totalDpTerbayar - totalPelunasanTerbayar);
        
        // Update preview
        sisaManualPreview.textContent = 'Rp ' + sisaManual.toLocaleString('id-ID');
        
        // Update hidden input (ini yang dikirim ke server)
        inputHidden.value = totalManual;
    }
</script>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/booking/show_booking.blade.php ENDPATH**/ ?>