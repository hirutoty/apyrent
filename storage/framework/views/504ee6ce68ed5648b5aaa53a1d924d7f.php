

<?php $__env->startSection('title', 'History Rental - ' . $kendaraan->merk); ?>

<?php $__env->startSection('content'); ?>

    <div class="space-y-6">

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">History Rental</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    <?php echo e($kendaraan->merk); ?> &mdash;
                    <span
                        class="font-mono bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs"><?php echo e($kendaraan->nopol); ?></span>
                </p>
            </div>
            <a href="<?php echo e(route('history.index')); ?>"
                class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-xl transition-colors duration-150 mt-2 sm:mt-0">
                <i class="fa fa-arrow-left text-sm"></i>
                Kembali
            </a>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4 w-fit">
            <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                <i class="fa fa-history text-blue-500 text-lg"></i>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Total Rental</p>
                <p class="text-2xl font-bold text-blue-600"><?php echo e($rentals->total()); ?></p>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

            
            <div
                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-gray-100">
                <div>
                    <h2 class="font-semibold text-gray-800 text-base">Daftar Transaksi Rental</h2>
                    <p class="text-xs text-gray-400 mt-0.5"><?php echo e($rentals->total()); ?> total transaksi</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form method="GET" class="flex flex-wrap items-center gap-1.5">
                        
                        <div class="relative">
                            <i class="fa fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                                placeholder="Cari pelanggan..."
                                class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 w-44">
                        </div>
                        
                        <div class="relative">
                            <i class="fa fa-filter absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                            <select name="status"
                                class="pl-7 pr-6 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 appearance-none bg-white cursor-pointer">
                                <option value="">Semua Status</option>
                                <option value="pending"  <?php echo e(request('status') == 'pending'  ? 'selected' : ''); ?>>Pending</option>
                                <option value="booking"  <?php echo e(request('status') == 'booking'  ? 'selected' : ''); ?>>Booking</option>
                                <option value="aktif"    <?php echo e(request('status') == 'aktif'    ? 'selected' : ''); ?>>Aktif</option>
                                <option value="selesai"  <?php echo e(request('status') == 'selesai'  ? 'selected' : ''); ?>>Selesai</option>
                                <option value="batal"    <?php echo e(request('status') == 'batal'    ? 'selected' : ''); ?>>Batal</option>
                            </select>
                        </div>
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white bg-gray-800 rounded-lg hover:bg-gray-700 transition-colors">
                            Cari
                        </button>
                        <?php if(request('search') || request('status')): ?>
                        <a href="<?php echo e(route('history.show', $kendaraan->id)); ?>"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg bg-white hover:bg-gray-50 transition-colors">
                            Reset
                        </a>
                        <?php endif; ?>
                    </form>
                    <button onclick="window.location.reload()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg odd:bg-white even:bg-gray-100 hover:bg-blue-50/50 transition-colors">
                        <i class="fa fa-sync text-xs"></i> Refresh
                    </button>
                    <a href="<?php echo e(route('history.export.pdf', $kendaraan->id)); ?>" target="_blank"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-red-500 text-red-500 rounded-lg bg-transparent hover:bg-red-500 hover:text-white transition-colors">
                        <i class="fa fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No
                            </th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">ID
                            </th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Pelanggan</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Kontak Pelanggan</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Jenis Pelanggan</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Nama Driver
                            </th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Tanggal</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Durasi</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Jenis Sewa</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Tujuan</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Pengantaran</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Penjemputan</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Total</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Bukti Pembayaran</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Status Pembayaran</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody id="rentalTableBody">
                        <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-t border-gray-50 transition-colors duration-100 <?php echo e($r->status == 'aktif' ? 'bg-blue-200/50 hover:bg-blue-50' : 'hover:bg-gray-50'); ?>">

                                
                                <td class="px-4 py-3.5 text-xs text-gray-400 font-medium"><?php echo e($rentals->firstItem() + $loop->index); ?></td>

                                
                                <td class="px-4 py-3.5">
                                    <span
                                        class="font-mono text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded">#<?php echo e($r->id); ?></span>
                                </td>

                                
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-7 h-7 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                            <?php echo e(strtoupper(substr($r->member->nama_pelanggan ?? 'U', 0, 2))); ?>

                                        </div>
                                        <span class="text-sm text-gray-700"><?php echo e($r->member->nama_pelanggan ?? '-'); ?></span>
                                    </div>
                                </td>

                                
                                
                                <td class="px-4 py-3.5">
                                    <span class="text-xs text-gray-400">
                                        <?php echo e($r->member->kontak_pelanggan ?? '-'); ?>

                                    </span>
                                </td>

                                <td class="px-4 py-3.5">
                                    <span class="text-xs text-gray-400">
                                        <?php echo e($r->member->jenis_pelanggan ?? '-'); ?>

                                    </span>
                                </td>
                                
                                    <td class="px-4 py-3.5">
                                        <?php echo e($r->nama_driver ?? '-'); ?>

                                    </td>

                                <td class="px-4 py-3.5">
                                    <div class="text-sm text-gray-700">
                                        <?php echo e(\Carbon\Carbon::parse($r->tanggal_mulai)->format('d-m-Y H:i')); ?>

                                    </div>

                                    <div class="text-xs text-gray-400">
                                        <?php echo e(\Carbon\Carbon::parse($r->tanggal_selesai)->format('d-m-Y H:i')); ?>

                                    </div>
                                </td>

                                <td class="px-4 py-3.5">
                                    <div class="text-sm text-gray-700">
                                        <?php if($r->durasi_jam): ?>
                                            <?php echo e($r->durasi_jam); ?> Jam
                                        <?php elseif($r->durasi_hari): ?>
                                            <?php echo e($r->durasi_hari); ?> Hari
                                        <?php elseif($r->durasi_bulan): ?>
                                            <?php echo e($r->durasi_bulan); ?> Bulan
                                        <?php elseif($r->durasi_tahun): ?>
                                            <?php echo e($r->durasi_tahun); ?> Tahun
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="text-xs text-gray-400">
                                        <?php if($r->durasi_jam): ?>
                                            Jam
                                        <?php elseif($r->durasi_hari): ?>
                                            Harian
                                        <?php elseif($r->durasi_bulan): ?>
                                            Bulanan
                                        <?php elseif($r->durasi_tahun): ?>
                                            Tahunan
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5">
                                    <?php if($r->tujuan_perjalanan): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold
                                            <?php echo e($r->tujuan_perjalanan === 'luar_kota' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700'); ?>">
                                            
                                            <?php echo e($r->tujuan_perjalanan === 'dalam_kota' ? 'Dalam Kota' : 'Luar Kota'); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-300">-</span>
                                    <?php endif; ?>
                                </td>

                                
                                <td class="px-4 py-3.5 text-xs text-gray-600 max-w-[150px]">
                                    <?php if($r->alamat_pengantaran): ?>
                                        <div class="flex items-start gap-1">
                                            
                                            <span><?php echo e($r->alamat_pengantaran); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-300">-</span>
                                    <?php endif; ?>
                                </td>

                                
                                <td class="px-4 py-3.5 text-xs text-gray-600 max-w-[150px]">
                                    <?php if($r->alamat_penjemputan): ?>
                                        <div class="flex items-start gap-1">
                                        
                                            <span><?php echo e($r->alamat_penjemputan); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-300">-</span>
                                    <?php endif; ?>
                                </td>




                                
                                <td class="px-4 py-3.5">
                                    <div class="text-sm font-bold text-blue-600">Rp <?php echo e(number_format($r->total_biaya)); ?>

                                    </div>
                                    <div class="text-xs text-gray-400 mt-0.5">
                                        Driver: Rp <?php echo e(number_format($r->biaya_driver)); ?><br>
                                    </div>
                                </td>

                                
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-col gap-1.5">
                                        <?php if($r->bukti_lunas): ?>
                                            <button type="button"
                                                onclick="openSlideshow([{path:'<?php echo e(asset($r->bukti_lunas)); ?>', name:'Bukti Lunas'}], 0)"
                                                class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:text-blue-800 hover:underline">
                                                <i class="bi bi-image text-[10px]"></i>
                                                Lunas: <?php echo e(basename($r->bukti_lunas)); ?>

                                            </button>
                                        <?php endif; ?>
                                        <?php if($r->bukti_dp): ?>
                                            <button type="button"
                                                onclick="openSlideshow([{path:'<?php echo e(asset($r->bukti_dp)); ?>', name:'Bukti DP'}], 0)"
                                                class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:text-blue-800 hover:underline">
                                                <i class="bi bi-image text-[10px]"></i>
                                                DP: <?php echo e(basename($r->bukti_dp)); ?>

                                            </button>
                                        <?php endif; ?>
                                        <?php if($r->bukti_pelunasan): ?>
                                            <button type="button"
                                                onclick="openSlideshow([{path:'<?php echo e(asset($r->bukti_pelunasan)); ?>', name:'Bukti Pelunasan'}], 0)"
                                                class="inline-flex items-center gap-1 text-[11px] text-green-600 hover:text-green-800 hover:underline">
                                                <i class="bi bi-image text-[10px]"></i>
                                                Pelunasan: <?php echo e(basename($r->bukti_pelunasan)); ?>

                                            </button>
                                        <?php endif; ?>
                                        <?php if(!$r->bukti_lunas && !$r->bukti_dp && !$r->bukti_pelunasan): ?>
                                            <span class="text-xs text-gray-300">-</span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5">
                                    <?php if(!empty($r->bukti_lunas) || !empty($r->bukti_pelunasan)): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-700">
                                            LUNAS
                                        </span>
                                    <?php elseif(!empty($r->bukti_dp)): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-yellow-100 text-yellow-700">
                                            CICILAN / DP
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-red-100 text-red-600">
                                            BELUM LUNAS
                                        </span>
                                    <?php endif; ?>
                                </td>

                                
                                <td class="px-4 py-3.5">
                                    <span
                                        class="px-2.5 py-1 text-xs font-semibold rounded-full
                                    <?php if($r->status == 'pending'): ?> bg-gray-100 text-gray-600
                                    <?php elseif($r->status == 'booking'): ?> bg-blue-100 text-blue-600
                                    <?php elseif($r->status == 'aktif'): ?> bg-green-100 text-green-600
                                    <?php elseif($r->status == 'selesai'): ?> bg-gray-800 text-white
                                    <?php else: ?> bg-red-100 text-red-600 <?php endif; ?>">
                                        <?php echo e(strtoupper($r->status)); ?>

                                    </span>
                                </td>


                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center">
                                            <i class="fa fa-history text-2xl text-gray-300"></i>
                                        </div>
                                        <p class="text-sm font-medium text-gray-500">Belum ada data rental</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="py-3 border-t border-gray-100">
                    <?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal41032d87daf360242eb88dbda6c75ed1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination','data' => ['paginator' => $rentals]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rentals)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal41032d87daf360242eb88dbda6c75ed1)): ?>
<?php $attributes = $__attributesOriginal41032d87daf360242eb88dbda6c75ed1; ?>
<?php unset($__attributesOriginal41032d87daf360242eb88dbda6c75ed1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal41032d87daf360242eb88dbda6c75ed1)): ?>
<?php $component = $__componentOriginal41032d87daf360242eb88dbda6c75ed1; ?>
<?php unset($__componentOriginal41032d87daf360242eb88dbda6c75ed1); ?>
<?php endif; ?>
                </div>

            </div>

        </div>

    </div>


    <style>
        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%239ca3af'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            padding-right: 24px !important;
        }
    </style>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/history/show.blade.php ENDPATH**/ ?>