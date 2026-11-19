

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
        
        /* RIGHT COLUMN: 33% width - STICKY POSITION */
        .final-grid-container > div:nth-child(2) {
            flex: 0 0 33% !important;
            max-width: 33% !important;
            min-width: 0 !important;
            margin-top: 0 !important;
            margin-bottom: -100rem !important;
            position: sticky !important;
            top: 20px !important;
            align-self: flex-start !important;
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
                <h1 class="text-3xl font-black text-gray-800">Detail Booking</h1>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fa fa-hashtag text-blue-500"></i> 
                    <span class="font-semibold"><?php echo e($no_rental); ?></span> 
                    · <?php echo e($rentals->count()); ?> Kendaraan
                </p>
            </div>
            
            
            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('booking.invoicePdf', $no_rental)); ?>" target="_blank"
                   class="inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold rounded-xl transition-all shadow-lg hover:shadow-xl">
                    <i class="fa fa-file-invoice text-lg"></i>
                    Cetak Invoice Booking
                </a>
                <a href="<?php echo e(route('rental.index')); ?>" 
                   class="inline-flex items-center gap-2 px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
                </div>

        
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
                                <span class="text-xs font-medium px-2 py-1 rounded-full 
                                    <?php echo e($rental->status_sopir === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'); ?>">
                                    <i class="fa <?php echo e($rental->status_sopir === 'lunas' ? 'fa-check-circle' : 'fa-clock'); ?>"></i> 
                                    <?php echo e(ucfirst($rental->status_sopir ?? 'belum')); ?>

                                </span>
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
                                            <?php if($rental->akomodasi): ?>
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 mb-1">Akomodasi</p>
                                                    <p class="text-sm font-bold text-gray-800">Rp <?php echo e(number_format($rental->akomodasi, 0, ',', '.')); ?></p>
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
                                        
                                        
                                        <div class="mt-4 pt-2">
                                            <button type="button" onclick="toggleEditBiayaSopir_<?php echo e($rental->id); ?>()" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                                <i class="fa fa-edit text-lg"></i>
                                                <span>Edit Data Biaya Sopir</span>
                                            </button>
                                        </div>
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
                                                    <input type="number" name="akomodasi" value="<?php echo e(old('akomodasi', $rental->akomodasi ?? 0)); ?>" 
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
                                                           <?php echo e(old('biaya_sopir_aktif', $rental->biaya_sopir_aktif ?? true) ? 'checked' : ''); ?>

                                                           class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                                </div>
                                                <div class="flex-1">
                                                    <label for="biaya_sopir_aktif_<?php echo e($rental->id); ?>" class="text-sm font-bold text-blue-800 cursor-pointer">
                                                        Aktifkan Input Biaya Sopir Tambahan
                                                    </label>
                                                    <p class="text-xs text-gray-600 mt-1">
                                                        Centang untuk mengisi Bensin, Tol, Parkir, dan Uang Makan.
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
                                        
                                        
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2">
                                                <i class="fa fa-bed text-purple-500"></i> Akomodasi
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                                                <input type="number" name="akomodasi" value="<?php echo e(old('akomodasi', $rental->akomodasi ?? 0)); ?>" 
                                                    placeholder="0"
                                                    class="w-full border-2 border-gray-200 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 rounded-xl pl-12 pr-4 py-2.5 text-sm bg-white transition-all">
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

                                    
                                    <div class="pt-2">
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-cyan-600 hover:from-teal-700 hover:to-cyan-700 text-white text-sm font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">
                                            <i class="fa fa-save"></i> Simpan Data Biaya Sopir
                                        </button>
                                    </div>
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
                                                    }
                                                });
                                            }
                                            
                                            checkbox.addEventListener('change', toggleFields);
                                            toggleFields(); // Initial state
                                        });
                                    </script>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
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
                                
                                // Check kelengkapan dokumen untuk validasi
                                $isMetodeLengkap = !empty($rental->metode_pembayaran);
                                $isJenisLengkap = !empty($rental->jenis_pembayaran);
                                $isBuktiLengkap = false;
                                
                                if ($rental->jenis_pembayaran === 'lunas') {
                                    $isBuktiLengkap = !empty($rental->bukti_lunas);
                                } elseif ($rental->jenis_pembayaran === 'dp') {
                                    $isBuktiLengkap = !empty($rental->bukti_dp) && !empty($rental->bukti_pelunasan);
                                }
                                
                                $isInvoiceLengkap = !empty($rental->invoice);
                                $isKelayakanLengkap = !empty($rental->kelayakan);
                                $isDokumenLengkap = $isMetodeLengkap && $isJenisLengkap && $isBuktiLengkap && $isInvoiceLengkap && $isKelayakanLengkap;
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

                            
                            <?php if(!$isDokumenLengkap && in_array($currentStatus, ['Pending', 'booking', 'aktif'])): ?>
                                <div class="flex items-start gap-3 bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-xl">
                                    <i class="fa fa-exclamation-triangle mt-0.5 flex-shrink-0"></i>
                                    <div class="flex-1">
                                        <p class="text-xs font-bold mb-1">Dokumen Belum Lengkap</p>
                                        <p class="text-xs">
                                            <?php if($currentStatus === 'Pending'): ?>
                                                Lengkapi data pembayaran terlebih dahulu sebelum mengubah status ke Booking atau Aktif.
                                            <?php else: ?>
                                                Lengkapi dokumen pembayaran di kolom kanan untuk menyelesaikan rental.
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            
                            <?php if($currentStatus === 'Pending'): ?>
                                
                                <?php if($isDokumenLengkap): ?>
                                    <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Konfirmasi booking untuk rental ini?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="booking">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-600 text-sm py-2.5 border border-blue-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-calendar-check"></i> Konfirmasi Booking
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan rental ini?')">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="status" value="batal">
                                    <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200 rounded-lg font-semibold transition-colors">
                                        <i class="fa fa-times-circle"></i> Batalkan Rental
                                    </button>
                                </form>

                            <?php elseif($currentStatus === 'booking'): ?>
                                
                                <?php if($isDokumenLengkap): ?>
                                    <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Aktifkan rental ini? Kendaraan akan berstatus DISEWA.')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="aktif">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-green-50 hover:bg-green-100 text-green-600 text-sm py-2.5 border border-green-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-car"></i> Aktifkan Rental
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan rental ini?')">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="status" value="batal">
                                    <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200 rounded-lg font-semibold transition-colors">
                                        <i class="fa fa-times-circle"></i> Batalkan Rental
                                    </button>
                                </form>

                            <?php elseif($currentStatus === 'aktif'): ?>
                                
                                <?php if($isDokumenLengkap): ?>
                                    <form action="<?php echo e(route('rental.updateStatus', $rental->id)); ?>" method="POST" onsubmit="return confirm('Selesaikan rental ini? Kendaraan akan kembali TERSEDIA.')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-purple-50 hover:bg-purple-100 text-purple-600 text-sm py-2.5 border border-purple-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-flag-checkered"></i> Selesaikan Rental
                                        </button>
                                    </form>
                                <?php else: ?>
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

                
                <?php if($rentalIndex === 0): ?>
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
                                </div>
                            </div>

                            <div class="px-5 py-4 space-y-3">
                                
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

                                
                                <?php if($ppnPersen > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100 bg-green-50 px-3 rounded-lg">
                                        <span class="text-sm text-gray-500 flex items-center gap-2">
                                            <i class="fa fa-plus-circle text-green-600"></i>
                                            PPN (<?php echo e(number_format($ppnPersen, 2)); ?>%)
                                        </span>
                                        <span class="text-sm font-semibold text-green-600">
                                            + Rp <?php echo e(number_format($ppnNominal, 0, ',', '.')); ?>

                                        </span>
                                    </div>
                                <?php endif; ?>

                                
                                <?php if($pphPersen > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-100 bg-red-50 px-3 rounded-lg">
                                        <span class="text-sm text-gray-500 flex items-center gap-2">
                                            <i class="fa fa-minus-circle text-red-600"></i>
                                            PPH (<?php echo e(number_format($pphPersen, 2)); ?>%)
                                        </span>
                                        <span class="text-sm font-semibold text-red-600">
                                            - Rp <?php echo e(number_format($pphNominal, 0, ',', '.')); ?>

                                        </span>
                                    </div>
                                <?php endif; ?>

                                
                                <?php if($totalDp > 0): ?>
                                    <div class="py-2 border-b border-dashed border-gray-100">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-sm text-gray-500 font-semibold">DP Terbayar</span>
                                            <span class="text-sm font-semibold text-blue-600">- Rp <?php echo e(number_format($totalDp, 0, ',', '.')); ?></span>
                                        </div>
                                        
                                        
                                        <?php if($totalDpBooking > 0): ?>
                                            <div class="flex justify-between items-center pl-4 mt-1">
                                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                                    <i class="fa fa-arrow-turn-down-right"></i>
                                                    DP Booking
                                                </span>
                                                <span class="text-xs font-medium text-gray-600">
                                                    Rp <?php echo e(number_format($totalDpBooking, 0, ',', '.')); ?>

                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        
                                        <?php if($totalDpRentals > 0): ?>
                                            <div class="flex justify-between items-center pl-4 mt-1">
                                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                                    <i class="fa fa-arrow-turn-down-right"></i>
                                                    DP dari <?php echo e($rentals->where('nominal_dp', '>', 0)->count()); ?> Rental
                                                </span>
                                                <span class="text-xs font-medium text-gray-600">
                                                    Rp <?php echo e(number_format($totalDpRentals, 0, ',', '.')); ?>

                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                
                                <?php if($totalPelunasan > 0): ?>
                                    <div class="py-2 border-b border-dashed border-gray-100">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-sm text-gray-500 font-semibold">Pelunasan Terbayar</span>
                                            <span class="text-sm font-semibold text-green-600">- Rp <?php echo e(number_format($totalPelunasan, 0, ',', '.')); ?></span>
                                        </div>
                                        
                                        
                                        <?php if($totalPelunasanBooking > 0): ?>
                                            <div class="flex justify-between items-center pl-4 mt-1">
                                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                                    <i class="fa fa-arrow-turn-down-right"></i>
                                                    Pelunasan Booking
                                                </span>
                                                <span class="text-xs font-medium text-gray-600">
                                                    Rp <?php echo e(number_format($totalPelunasanBooking, 0, ',', '.')); ?>

                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        
                                        <?php if($totalPelunasanRentals > 0): ?>
                                            <div class="flex justify-between items-center pl-4 mt-1">
                                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                                    <i class="fa fa-arrow-turn-down-right"></i>
                                                    Pelunasan dari <?php echo e($rentals->where('nominal_pelunasan', '>', 0)->count()); ?> Rental
                                                </span>
                                                <span class="text-xs font-medium text-gray-600">
                                                    Rp <?php echo e(number_format($totalPelunasanRentals, 0, ',', '.')); ?>

                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                
                                <div class="pt-2 rounded-xl bg-gradient-to-br from-green-50 to-emerald-50 px-4 py-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm font-bold text-gray-700">Total</span>
                                        <div class="flex items-center gap-3">
                                            <span class="text-2xl font-black text-green-600">Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></span>
                                            
                                            
                                            <?php if($booking && (($booking->jenis_pembayaran === 'lunas' && $booking->bukti_lunas) || ($booking->jenis_pembayaran === 'dp' && $booking->bukti_pelunasan))): ?>
                                                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-green-100 border-2 border-green-400 rounded-lg text-xs font-bold text-green-700">
                                                    <i class="fa fa-check-circle"></i>
                                                    LUNAS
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
                            </div>
                        </div>

                        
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

                        </div>

                        
                        <?php if($booking && $booking->jenis_pembayaran === 'dp' && $booking->bukti_dp && !$booking->bukti_pelunasan): ?>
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
                                    
                                    <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-200 rounded-xl p-4 mb-4">
                                        <div class="flex items-center gap-3 mb-3">
                                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                                <i class="fa fa-money-bill-wave text-red-600 text-xl"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-xs text-red-600 font-semibold mb-1">Sisa Tagihan</p>
                                                <p class="text-2xl font-black text-red-700">Rp <?php echo e(number_format($sisaPelunasanBooking, 0, ',', '.')); ?></p>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2 text-xs">
                                            <div class="bg-white bg-opacity-50 rounded-lg px-3 py-2">
                                                <p class="text-gray-600 mb-0.5">Total Biaya</p>
                                                <p class="font-bold text-gray-800">Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></p>
                                            </div>
                                            <div class="bg-white bg-opacity-50 rounded-lg px-3 py-2">
                                                <p class="text-gray-600 mb-0.5">DP Booking</p>
                                                <p class="font-bold text-green-600">Rp <?php echo e(number_format($booking->nominal_dp ?? 0, 0, ',', '.')); ?></p>
                                            </div>
                                            <div class="bg-white bg-opacity-50 rounded-lg px-3 py-2">
                                                <p class="text-gray-600 mb-0.5">DP Rentals</p>
                                                <p class="font-bold text-blue-600">Rp <?php echo e(number_format($totalDpRentals, 0, ',', '.')); ?></p>
                                            </div>
                                        </div>
                                    </div>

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

                        
                        <?php if($booking): ?>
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
                        <?php endif; ?>

                        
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
                                    
                                    // Check kelengkapan dokumen untuk bulk
                                    // Cek dari data booking (karena booking menyimpan data pembayaran untuk semua kendaraan)
                                    $isBulkDokumenLengkap = false;
                                    if ($booking) {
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
                                        $isBulkDokumenLengkap = $isMetodeLengkap && $isJenisLengkap && $isBuktiLengkap && $isInvoiceLengkap && $isKelayakanLengkap;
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

                                
                                <?php if(!$isBulkDokumenLengkap && in_array($currentBulkStatus, ['Pending', 'booking', 'aktif'])): ?>
                                    <div class="flex items-start gap-3 bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-xl">
                                        <i class="fa fa-exclamation-triangle mt-0.5 flex-shrink-0"></i>
                                        <p class="text-xs">Lengkapi data pembayaran terlebih dahulu sebelum mengubah status rental.</p>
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

                                    <form action="<?php echo e(route('booking.updateStatusBulk', $no_rental)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan SEMUA <?php echo e($rentals->count()); ?> kendaraan?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="batal">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-times-circle"></i> Batalkan Semua Rental
                                        </button>
                                    </form>

                                <?php elseif($currentBulkStatus === 'booking'): ?>
                                    
                                    <?php if($isBulkDokumenLengkap): ?>
                                        <form action="<?php echo e(route('booking.updateStatusBulk', $no_rental)); ?>" method="POST" onsubmit="return confirm('Aktifkan SEMUA <?php echo e($rentals->count()); ?> rental? Kendaraan akan berstatus DISEWA.')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="aktif">
                                            <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-green-50 hover:bg-green-100 text-green-600 text-sm py-2.5 border border-green-200 rounded-lg font-semibold transition-colors">
                                                <i class="fa fa-car"></i> Aktifkan Semua Rental
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <form action="<?php echo e(route('booking.updateStatusBulk', $no_rental)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan SEMUA <?php echo e($rentals->count()); ?> kendaraan?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="batal">
                                        <button type="submit" class="btn-modern w-full inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2.5 border border-red-200 rounded-lg font-semibold transition-colors">
                                            <i class="fa fa-times-circle"></i> Batalkan Semua Rental
                                        </button>
                                    </form>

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

                    </div>
                <?php endif; ?>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/booking/show_booking.blade.php ENDPATH**/ ?>