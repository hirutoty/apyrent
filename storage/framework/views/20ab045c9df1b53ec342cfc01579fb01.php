<?php $__env->startSection('title', 'Service Asuransi'); ?>

<?php $__env->startSection('content'); ?>

    <?php
        $jumlahService = $data->count();
        // Total Biaya: HANYA dari kejadian yang sudah disetujui (dibayar)
        // Kejadian pending/diajukan TIDAK dihitung
        $totalBiaya = $data->sum(fn($d) => $d->kejadians->where('status', 'disetujui')->sum('biaya'));
        $jumlahBermasalah = $data->where('status', 'bermasalah')->count();
        $jumlahSelesai    = $data->where('status', 'selesai')->count();
        $jumlahTidakAktif = $data->where('status', 'tidak_aktif')->count();
        
        // Hitung jumlah dan biaya kejadian yang ditolak
        $jumlahDitolak = $data->sum(fn($d) => $d->kejadians->where('status', 'ditolak')->count());
        $biayaDitolak  = $data->sum(fn($d) => $d->kejadians->where('status', 'ditolak')->sum('biaya'));
    ?>

    <div class="space-y-6">

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Service Asuransi</h1>
                <p class="text-sm text-gray-500 mt-0.5">Data Service & Asuransi Kendaraan</p>
            </div>
            <button onclick="openModal()"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors duration-150 mt-2 sm:mt-0">
                <i class="fa fa-plus text-sm"></i>
                Tambah
            </button>
        </div>

        
        <?php echo $__env->make('admin.service._nav_tabs', ['activeTab' => 'asuransi'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <?php if (isset($component)) { $__componentOriginal1f52b9f47036049feb1cc8fcc04bab07 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'serviceAsuransiChartFilter','defaultFilter' => 'year','showCustomRange' => true,'showCategoryFilter' => false,'categories' => collect()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'serviceAsuransiChartFilter','defaultFilter' => 'year','showCustomRange' => true,'showCategoryFilter' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'categories' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect())]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07)): ?>
<?php $attributes = $__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07; ?>
<?php unset($__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f52b9f47036049feb1cc8fcc04bab07)): ?>
<?php $component = $__componentOriginal1f52b9f47036049feb1cc8fcc04bab07; ?>
<?php unset($__componentOriginal1f52b9f47036049feb1cc8fcc04bab07); ?>
<?php endif; ?>

        
        <?php if (isset($component)) { $__componentOriginal24213bb977865092d0b190b66c737a9b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal24213bb977865092d0b190b66c737a9b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'serviceAsuransiChartContainer','layout' => 'stacked','pieTitle' => 'Biaya per Status','pieId' => 'serviceAsuransiPieChart','barTitle' => 'Biaya Service Asuransi per Periode','barId' => 'serviceAsuransiBarChart','lineTitle' => 'Trend Biaya Service Asuransi','lineId' => 'serviceAsuransiLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'serviceAsuransiChartContainer','layout' => 'stacked','pieTitle' => 'Biaya per Status','pieId' => 'serviceAsuransiPieChart','barTitle' => 'Biaya Service Asuransi per Periode','barId' => 'serviceAsuransiBarChart','lineTitle' => 'Trend Biaya Service Asuransi','lineId' => 'serviceAsuransiLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal24213bb977865092d0b190b66c737a9b)): ?>
<?php $attributes = $__attributesOriginal24213bb977865092d0b190b66c737a9b; ?>
<?php unset($__attributesOriginal24213bb977865092d0b190b66c737a9b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal24213bb977865092d0b190b66c737a9b)): ?>
<?php $component = $__componentOriginal24213bb977865092d0b190b66c737a9b; ?>
<?php unset($__componentOriginal24213bb977865092d0b190b66c737a9b); ?>
<?php endif; ?>

        
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-shield-halved text-blue-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Total Service Asuransi</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo e($jumlahService); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-exclamation-triangle text-red-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Bermasalah</p>
                    <p class="text-2xl font-bold text-red-600"><?php echo e($jumlahBermasalah); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-check-circle text-green-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Selesai</p>
                    <p class="text-2xl font-bold text-green-600"><?php echo e($jumlahSelesai); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-ban text-orange-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Ditolak (PO)</p>
                    <p class="text-2xl font-bold text-orange-600"><?php echo e($jumlahDitolak); ?></p>
                    <p class="text-xs text-orange-400 font-medium mt-0.5">Rp <?php echo e(number_format($biayaDitolak, 0, ',', '.')); ?></p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-wallet text-green-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Total Biaya</p>
                    <p class="text-xl font-bold text-gray-800">Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-gray-100">
                <div>
                    <h2 class="font-semibold text-gray-800">Service Asuransi</h2>
                    <p class="text-xs text-gray-400 mt-0.5"><?php echo e($data->total()); ?> total data</p>
                </div>
                <form method="GET" action="<?php echo e(request()->url()); ?>" class="flex flex-wrap items-center gap-2">

                    
                    <div class="inline-flex rounded-lg border border-gray-200 overflow-hidden text-xs">
                        <a href="<?php echo e(request()->fullUrlWithQuery(['status' => '', 'page' => 1])); ?>"
                            class="px-3 py-1.5 font-medium transition-colors <?php echo e(!request('status') ? 'bg-blue-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50'); ?>">
                            Semua
                        </a>
                        <a href="<?php echo e(request()->fullUrlWithQuery(['status' => 'bermasalah', 'page' => 1])); ?>"
                            class="px-3 py-1.5 font-medium transition-colors border-l border-gray-200 <?php echo e(request('status') === 'bermasalah' ? 'bg-red-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50'); ?>">
                            Bermasalah
                        </a>
                        <a href="<?php echo e(request()->fullUrlWithQuery(['status' => 'selesai', 'page' => 1])); ?>"
                            class="px-3 py-1.5 font-medium transition-colors border-l border-gray-200 <?php echo e(request('status') === 'selesai' ? 'bg-green-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50'); ?>">
                            Selesai
                        </a>
                        <a href="<?php echo e(request()->fullUrlWithQuery(['status' => 'tidak_aktif', 'page' => 1])); ?>"
                            class="px-3 py-1.5 font-medium transition-colors border-l border-gray-200 <?php echo e(request('status') === 'tidak_aktif' ? 'bg-slate-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50'); ?>">
                            Tidak Aktif
                        </a>
                    </div>

                    
                    <div class="relative">
                        <i class="fa fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                        <input type="text" name="search" placeholder="Cari kendaraan..."
                            value="<?php echo e(request('search')); ?>"
                            class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 w-44">
                    </div>

                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fa fa-search text-xs"></i> Cari
                    </button>

                    <?php if(request('search') || request('status')): ?>
                        <a href="<?php echo e(route('service-asuransi.index')); ?>"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fa fa-rotate-left text-xs"></i> Reset
                        </a>
                    <?php endif; ?>

                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="w-8 px-3 py-4"></th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-5 py-4 w-10">No</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-5 py-4">Kendaraan</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-5 py-4">Asuransi</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-5 py-4">Keterangan</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-5 py-4">KM</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-5 py-4">Persetujuan</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-5 py-4">Status Kendaraan</th>
                            <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-400 px-5 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="serviceTableBody">
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $kejadianDisetujui = $d->kejadians->where('status', 'disetujui')->count();
                            $kejadianDitolak   = $d->kejadians->where('status', 'ditolak')->count();
                            $kejadianDiajukan  = $d->kejadians->whereIn('status', ['diajukan', null])->count();
                            // Tampilkan semua kejadian (disetujui, ditolak, diajukan)
                            $kejadianCount     = $kejadianDisetujui + $kejadianDitolak + $kejadianDiajukan;
                            $isPartial         = $kejadianDisetujui > 0 && $kejadianDitolak > 0;
                            $hasPending        = $kejadianDiajukan > 0;
                            
                            // PENTING: Total biaya HANYA dari yang sudah disetujui (dibayar)
                            // Kejadian pending/diajukan TIDAK dihitung ke total
                            $totalKejadian = $d->kejadians->where('status', 'disetujui')->sum('biaya');
                            
                            // Nominal pending (untuk ditampilkan terpisah, bukan dijumlahkan ke total)
                            $nominalPending = $d->kejadians->whereIn('status', ['diajukan', null])->sum('biaya');
                        ?>
                            <tr class="border-t border-gray-100 odd:bg-white even:bg-gray-50 hover:bg-blue-50/40 transition-colors duration-100 cursor-pointer"
                                onclick="toggleKejadianRow('kejadian-row-<?php echo e($d->id); ?>', this)">

                                
                                <td class="px-3 py-4 text-center">
                                    <span id="chevron-<?php echo e($d->id); ?>" class="inline-block text-gray-400 transition-transform duration-200 text-xs">
                                        <i class="fa fa-chevron-right"></i>
                                    </span>
                                </td>

                                
                                <td class="px-5 py-4 text-xs text-gray-400 font-semibold"><?php echo e($data->firstItem() + $loop->index); ?></td>

                                
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                            <i class="fa fa-car text-blue-500 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800"><?php echo e($d->kendaraan->merk ?? '-'); ?></p>
                                            <p class="text-xs text-gray-500 font-mono"><?php echo e($d->kendaraan->nopol ?? '-'); ?></p>
                                        </div>
                                    </div>
                                </td>

                                
                                <td class="px-5 py-4">
                                    <?php if($d->nama_asuransi): ?>
                                        <div class="flex flex-col gap-1">
                                            <p class="text-sm font-semibold text-gray-800"><?php echo e($d->nama_asuransi); ?></p>
                                            <?php if($d->jenisAsuransi): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-purple-50 text-purple-600 border border-purple-200 w-fit">
                                                        
                                                    <?php echo e($d->jenisAsuransi->nama_jenis); ?>

                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-300 text-sm">—</span>
                                    <?php endif; ?>
                                </td>

                                    
                                    <td class="px-5 py-4 text-sm text-gray-700 max-w-xs">
                                        <span class="line-clamp-2"><?php echo e($d->keterangan ?? '-'); ?></span>
                                    <x`/td>

                                    
                                    <td class="px-5 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        <?php echo e(number_format($d->kendaraan->kilometer_sekarang ?? $d->kilometer ?? 0, 0, ',', '.')); ?> km
                                    </td>

                                    

                                    
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <?php $prst = $d->persetujuan ?? null; ?>
                                        <?php if($isPartial): ?>
                                            
                                            <div class="flex flex-col gap-1">
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                                    <i class="fa fa-circle-half-stroke text-[10px]"></i> Partial
                                                </span>
                                                <span class="text-[10px] text-gray-400">
                                                    <?php echo e($kejadianDisetujui); ?>✓ <?php echo e($kejadianDitolak); ?>✗
                                                </span>
                                            </div>
                                        <?php elseif($prst === 'Disetujui'): ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                <i class="fa fa-check-circle text-[10px]"></i> Disetujui
                                            </span>
                                        <?php elseif($prst === 'Diajukan ke Pembayaran'): ?>
                                            <div class="flex flex-col gap-1">
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                                    <i class="fa fa-paper-plane text-[10px]"></i> Di Pembayaran
                                                </span>
                                                <?php if($hasPending): ?>
                                                    <span class="text-[10px] text-amber-600">
                                                        <?php echo e($kejadianDiajukan); ?> item pending
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        <?php elseif($prst === 'Ditolak'): ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                <i class="fa fa-times-circle text-[10px]"></i> Ditolak
                                            </span>
                                        <?php elseif($prst === 'Pending'): ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                                <i class="fa fa-clock text-[10px]"></i> Pending
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-300 text-xs">—</span>
                                        <?php endif; ?>
                                    </td>

                                    
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <?php $sk = $d->kendaraan->status_kendaraan ?? null; ?>
                                        <?php if($sk === 'bermasalah'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Bermasalah
                                            </span>
                                        <?php elseif($sk === 'tersedia'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                Tersedia
                                            </span>
                                        <?php elseif($sk === 'disewa'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                Disewa
                                            </span>
                                        <?php elseif($sk === 'service'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Service
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-300 text-xs">—</span>
                                        <?php endif; ?>
                                    </td>

                                    
                                    <td class="px-5 py-4" onclick="event.stopPropagation()">
                                            
                                            <?php if(($d->kendaraan->status_kendaraan ?? null) === 'bermasalah'): ?>
                                            <form action="<?php echo e(route('service-asuransi.reset-status-kendaraan', $d->id)); ?>" method="POST"
                                                onsubmit="return confirm('Tandai kendaraan <?php echo e(addslashes($d->kendaraan->nopol ?? '')); ?> sebagai Tersedia?')" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200 transition-colors">
                                                    <i class="fa fa-circle-check text-xs"></i> Tandai Tersedia
                                                </button>
                                            </form>
                                            <?php endif; ?>

                                            
                                            <?php if($d->persetujuan === 'Ditolak' && $d->pembayaran_id): ?>
                                            <button type="button"
                                                onclick="event.stopPropagation(); openSaAjukanUlangModal(<?php echo e($d->id); ?>, '<?php echo e(($d->kendaraan->nopol ?? '-') . ' — ' . ($d->kendaraan->merk ?? '')); ?>')"
                                                class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-amber-100 text-amber-700 hover:bg-amber-200 transition-colors">
                                                <i class="fa fa-rotate-right text-xs"></i> Ajukan Ulang
                                            </button>
                                            <?php endif; ?>

                                            
                                            

                                            <form action="<?php echo e(route('service-asuransi.destroy', $d->id)); ?>" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors">
                                                    <i class="fa fa-trash text-xs"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                
                                <tr id="kejadian-row-<?php echo e($d->id); ?>" style="display:none;" class="bg-slate-50 border-t border-slate-100">
                                    <td colspan="10" class="px-6 py-4">
                                        <?php if($kejadianCount > 0): ?>
                                            <?php
                                                // Group kejadian by DATE(tanggal) - tanggal servis, bukan tanggal_approval
                                                // Sort by tanggal DESC so newest appears first
                                                $kejadianGrouped = $d->kejadians
                                                    ->sortByDesc('tanggal')
                                                    ->groupBy(function($kej) {
                                                        // Group key: tanggal (tanggal servis/kejadian)
                                                        // Jika null, group sebagai 'pending'
                                                        return $kej->tanggal 
                                                            ? \Carbon\Carbon::parse($kej->tanggal)->format('Y-m-d')
                                                            : 'pending';
                                                    });
                                            ?>

                                            
                                            <?php $__currentLoopData = $kejadianGrouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupDate => $kejadians): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    // Format tanggal untuk header section
                                                    $dateHeader = $groupDate === 'pending' 
                                                        ? 'Belum Disetujui / Pending'
                                                        : \Carbon\Carbon::parse($groupDate)->isoFormat('dddd, D MMMM YYYY');
                                                    
                                                    // Hitung total biaya per group
                                                    $groupTotal = $kejadians->sum('biaya');
                                                    
                                                    // Get first kejadian for header info (periode)
                                                    $firstKej = $kejadians->first();
                                                ?>

                                                
                                                <div class="mb-4 <?php echo e(!$loop->first ? 'mt-6' : ''); ?>">
                                                    
                                                    <div class="px-4 py-3 grid grid-cols-3 gap-4 bg-blue-50/70 border border-blue-200 rounded-t-xl text-xs">
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                            <p class="font-semibold text-gray-800"><?php echo e($d->kendaraan->nopol ?? '-'); ?> — <?php echo e($d->kendaraan->merk ?? '-'); ?></p>
                                                        </div>
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal Service</p>
                                                            <p class="text-gray-700"><?php echo e($firstKej && $firstKej->tanggal ? \Carbon\Carbon::parse($firstKej->tanggal)->format('d M Y') : '-'); ?></p>
                                                        </div>
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Periode Berlaku</p>
                                                            <p class="text-gray-700">
                                                                <?php if($firstKej && $firstKej->periode_mulai && $firstKej->periode_selesai): ?>
                                                                    <?php echo e(\Carbon\Carbon::parse($firstKej->periode_mulai)->format('d M Y')); ?> s/d <?php echo e(\Carbon\Carbon::parse($firstKej->periode_selesai)->format('d M Y')); ?>

                                                                <?php else: ?>
                                                                    —
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                    </div>

                                                    
                                                    <div class="overflow-x-auto rounded-b-xl border-x border-b border-blue-200">
                                                        <table class="w-full text-xs">
                                                            <thead>
                                                                <tr class="bg-slate-100 text-gray-500">
                                                                    <th class="text-left px-3 py-2 font-semibold w-8">No</th>
                                                                    <th class="text-left px-3 py-2 font-semibold">Nama Kejadian</th>
                                                                    <th class="text-right px-3 py-2 font-semibold w-32">Biaya</th>
                                                                    <th class="text-left px-3 py-2 font-semibold min-w-[100px]">Tgl Approval</th>
                                                                    <th class="text-left px-3 py-2 font-semibold min-w-[180px]">Lampiran</th>
                                                                    <th class="text-left px-3 py-2 font-semibold min-w-[180px]">Bukti Bayar</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php $__currentLoopData = $kejadians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $kej): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php
                                                                $kejStatus      = $kej->status ?? 'diajukan';
                                                                $isKejDitolak   = $kejStatus === 'ditolak';
                                                                $isKejDisetujui = $kejStatus === 'disetujui';
                                                                $isKejDiajukan  = in_array($kejStatus, ['diajukan', null]);
                                                                
                                                                // Row background: merah untuk ditolak, amber untuk diajukan (pending), putih/abu untuk yang lain
                                                                $rowBg = $isKejDitolak
                                                                    ? 'bg-red-50/60'
                                                                    : ($isKejDiajukan 
                                                                        ? 'bg-amber-50/70' 
                                                                        : ($loop->even ? 'bg-white' : 'bg-slate-50'));
                                                            ?>
                                                            <tr class="border-t border-slate-100 <?php echo e($rowBg); ?>">
                                                                <td class="px-3 py-2 text-gray-400"><?php echo e($i + 1); ?></td>

                                                                
                                                                <td class="px-3 py-2">
                                                                    <div class="flex items-center gap-1.5 flex-wrap">
                                                                        <span class="font-medium text-gray-800"><?php echo e($kej->nama_kejadian); ?></span>
                                                                        <?php if($isKejDitolak): ?>
                                                                            <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-red-100 text-red-600 border border-red-200">
                                                                                <i class="fa fa-times text-[8px]"></i> Ditolak
                                                                            </span>
                                                                        <?php elseif($isKejDisetujui): ?>
                                                                            <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-green-100 text-green-700 border border-green-200">
                                                                                <i class="fa fa-check text-[8px]"></i> Disetujui
                                                                            </span>
                                                                        <?php elseif($isKejDiajukan): ?>
                                                                            <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-700 border border-amber-300">
                                                                                <i class="fa fa-clock text-[8px]"></i> Diajukan
                                                                            </span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <?php if($isKejDitolak && $kej->catatan_penolakan): ?>
                                                                        <p class="text-[10px] text-red-500 mt-0.5 italic"><?php echo e($kej->catatan_penolakan); ?></p>
                                                                    <?php endif; ?>
                                                                </td>

                                                                
                                                                <td class="px-3 py-2 text-right font-semibold <?php echo e($isKejDitolak ? 'text-red-400 line-through' : ($isKejDiajukan ? 'text-amber-600' : 'text-gray-700')); ?>">
                                                                    Rp <?php echo e(number_format($kej->biaya, 0, ',', '.')); ?>

                                                                </td>

                                                                
                                                                <td class="px-3 py-2 text-xs">
                                                                    <?php if($kej->tanggal_approval): ?>
                                                                        <span class="text-green-600 font-medium">
                                                                            <?php echo e(\Carbon\Carbon::parse($kej->tanggal_approval)->format('d M Y')); ?>

                                                                        </span>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300">—</span>
                                                                    <?php endif; ?>
                                                                </td>

                                                                
                                                                <td class="px-3 py-2">
                                                                    <?php
                                                                        $kejLamp = is_array($kej->lampiran)
                                                                            ? $kej->lampiran
                                                                            : (json_decode($kej->getRawOriginal('lampiran') ?? '[]', true) ?? []);
                                                                    ?>
                                                                    <?php if(!empty($kejLamp)): ?>
                                                                        <div class="flex flex-col gap-1 max-w-[200px]">
                                                                            <?php $__currentLoopData = $kejLamp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lamp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <?php
                                                                                    $lPath  = $lamp['path'] ?? '';
                                                                                    $lName  = $lamp['original_name'] ?? $lamp['name'] ?? basename($lPath);
                                                                                    $lExt   = strtolower($lamp['extension'] ?? pathinfo($lPath, PATHINFO_EXTENSION));
                                                                                    $lIsImg = in_array($lExt, ['jpg','jpeg','png','webp','gif']);
                                                                                    $lUrl   = $lPath
                                                                                        ? (str_starts_with($lPath, 'http') ? $lPath : asset($lPath))
                                                                                        : null;
                                                                                ?>
                                                                                <?php if($lUrl): ?>
                                                                                    <a href="<?php echo e($lUrl); ?>" target="_blank"
                                                                                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-[10px] font-medium bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 transition-colors"
                                                                                        title="<?php echo e($lName); ?>">
                                                                                        <i class="fa <?php echo e($lIsImg ? 'fa-image' : ($lExt === 'pdf' ? 'fa-file-pdf' : 'fa-file')); ?> text-[9px] flex-shrink-0"></i>
                                                                                        <span class="truncate"><?php echo e(Str::limit($lName, 18)); ?></span>
                                                                                    </a>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300 text-xs">—</span>
                                                                    <?php endif; ?>
                                                                </td>

                                                                
                                                                <td class="px-3 py-2">
                                                                    <?php if($isKejDitolak): ?>
                                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-medium bg-red-100 text-red-500 border border-red-200">
                                                                            <i class="fa fa-ban text-[9px]"></i> Tidak dibayar
                                                                        </span>
                                                                    <?php else: ?>
                                                                        <?php
                                                                            $kejBukti = is_array($kej->bukti_bayar)
                                                                                ? $kej->bukti_bayar
                                                                                : (json_decode($kej->getRawOriginal('bukti_bayar') ?? '[]', true) ?? []);
                                                                        ?>
                                                                        <?php if(!empty($kejBukti)): ?>
                                                                            <div class="flex flex-col gap-1 max-w-[200px]">
                                                                                <?php $__currentLoopData = $kejBukti; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                    <?php
                                                                                        $bkPath  = $bk['path'] ?? '';
                                                                                        $bkName  = $bk['original_name'] ?? $bk['name'] ?? basename($bkPath);
                                                                                        $bkExt   = strtolower($bk['extension'] ?? pathinfo($bkPath, PATHINFO_EXTENSION));
                                                                                        $bkIsImg = in_array($bkExt, ['jpg','jpeg','png','webp','gif']);
                                                                                        $bkUrl   = $bkPath ? asset($bkPath) : null;
                                                                                    ?>
                                                                                    <?php if($bkUrl): ?>
                                                                                        <a href="<?php echo e($bkUrl); ?>" target="_blank"
                                                                                            class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition-colors"
                                                                                            title="<?php echo e($bkName); ?>">
                                                                                            <i class="fa <?php echo e($bkIsImg ? 'fa-image' : ($bkExt === 'pdf' ? 'fa-file-pdf' : 'fa-paperclip')); ?> text-[9px] flex-shrink-0"></i>
                                                                                            <span class="truncate"><?php echo e(Str::limit($bkName, 18)); ?></span>
                                                                                        </a>
                                                                                    <?php endif; ?>
                                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                            </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300 text-xs">—</span>
                                                                        <?php endif; ?>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="bg-slate-100 border-t border-slate-200">
                                                            <td colspan="2" class="px-3 py-2 text-right text-xs font-semibold text-gray-700">Total:</td>
                                                            <td class="px-3 py-2 text-right text-xs font-bold text-gray-800">
                                                                Rp <?php echo e(number_format($groupTotal, 0, ',', '.')); ?>

                                                            </td>
                                                            <td colspan="3"></td>
                                                        </tr>
                                                    </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        <?php else: ?>
                                            <div class="text-center py-4 text-xs text-gray-400">
                                                <i class="fa fa-list text-gray-300 text-xl mb-1 block"></i>
                                                Belum ada kejadian untuk record ini
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="10" class="px-5 py-12 text-center">
                                    <p class="text-sm text-gray-500">Belum ada data service asuransi</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="py-3 border-t border-gray-100"><?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal41032d87daf360242eb88dbda6c75ed1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination','data' => ['paginator' => $data]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($data)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal41032d87daf360242eb88dbda6c75ed1)): ?>
<?php $attributes = $__attributesOriginal41032d87daf360242eb88dbda6c75ed1; ?>
<?php unset($__attributesOriginal41032d87daf360242eb88dbda6c75ed1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal41032d87daf360242eb88dbda6c75ed1)): ?>
<?php $component = $__componentOriginal41032d87daf360242eb88dbda6c75ed1; ?>
<?php unset($__componentOriginal41032d87daf360242eb88dbda6c75ed1); ?>
<?php endif; ?></div>
                <div id="noResultRow" class="hidden px-5 py-12 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center">
                            <i class="fa fa-search text-2xl text-gray-300"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-500">Tidak ada hasil yang cocok</p>
                        <p class="text-xs text-gray-400">Coba ubah kata kunci pencarian atau filter</p>
                    </div>
                </div>
            </div>

            

        </div>
    </div>


    
    <div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 overflow-y-auto py-6"
        style="backdrop-filter:blur(2px)">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl mx-4 flex flex-col">

            <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 shrink-0">
                <div>
                    <h2 id="modalTitle" class="text-base font-bold text-gray-800">Tambah Data Service Asuransi</h2>
                    <p id="modalDesc" class="text-xs text-gray-500 mt-0.5">Isi data service & asuransi kendaraan</p>
                </div>
                <button onclick="closeModal()"
                    class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <form id="form" method="POST" enctype="multipart/form-data" novalidate
                class="px-6 py-5 space-y-4 overflow-y-auto max-h-[80vh]">
                <?php echo csrf_field(); ?>

                
                <div id="fields-tambah-only">

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kendaraan</label>
                        <select name="kendaraan_id" id="kendaraan_id"
                            onchange="onKendaraanChange(this)"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                            <?php $__currentLoopData = $kendaraan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id); ?>" data-nopol="<?php echo e($k->nopol); ?>"><?php echo e($k->merk); ?> - <?php echo e($k->nopol); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Asuransi</label>
                        <select name="nama_asuransi" id="nama_asuransi" onchange="handleNamaAsuransiChange()"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                            <option value="">-- Pilih Nama Asuransi --</option>
                            <?php $__currentLoopData = $asuransi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($a->nama_asuransi); ?>"><?php echo e($a->nama_asuransi); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <p class="text-xs text-gray-400 mt-1">Pilih nama asuransi, jenis akan otomatis terisi</p>
                    </div>

                    <div id="jenisAsuransiWrapper" style="display: none;" class="mb-4">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Asuransi</label>
                        <select name="jenis_asuransi_id" id="jenis_asuransi_id"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                            <option value="">-- Pilih Jenis --</option>
                        </select>
                        <p class="text-xs text-gray-400 mt-1">Jika ada beberapa jenis, pilih yang sesuai</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kilometer</label>
                        <div class="relative">
                            <input type="number" name="kilometer" id="kilometer" placeholder="Otomatis dari kendaraan"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-blue-50">
                            <span id="km_loading" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-xs text-blue-500">
                                <i class="fa fa-spinner fa-spin"></i>
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Otomatis terisi dari kilometer sekarang kendaraan</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Biaya</label>
                        <div class="flex items-center gap-3 px-3 py-2 bg-blue-50 border border-blue-100 rounded-xl text-xs text-gray-600">
                            Total Biaya (auto-sum dari kejadian):
                            <span id="total-biaya-display" class="font-bold text-blue-700 ml-1">Rp 0</span>
                        </div>
                        <input type="hidden" name="biaya" id="biaya" value="0">
                    </div>

                    
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-semibold text-gray-600">Kejadian</label>
                            <button type="button" onclick="addKejadian()"
                                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fa fa-plus text-xs"></i> Tambah Kejadian
                            </button>
                        </div>
                        <div id="kejadian-container" class="space-y-3"></div>
                        <div id="kejadian-empty" class="text-center py-4 text-xs text-gray-400 border-2 border-dashed border-gray-200 rounded-xl">
                            <i class="fa fa-list text-gray-300 text-xl mb-1 block"></i>
                            Klik "+ Tambah Kejadian" untuk menambahkan kejadian
                        </div>
                    </div>

                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl">
                    <i class="fa fa-save text-sm"></i> Simpan
                </button>
            </form>
        </div>
    </div>


    
    <div id="modalDetailBukti" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 p-4"
        style="backdrop-filter:blur(3px)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col"
            style="animation:slideUp .2s ease">

            <div class="flex items-start justify-between px-6 py-4 border-b border-gray-100 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Detail Bukti</h2>
                    <p id="detailBuktiSubtitle" class="text-xs text-gray-500 mt-0.5"></p>
                </div>
                <button onclick="closeDetailBukti()"
                    class="text-gray-400 hover:text-red-500 transition-colors text-xl leading-none">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div id="detailBuktiContent" class="overflow-y-auto p-6 flex-1">
                
            </div>

        </div>
    </div>

    
    <div id="modalDetailAttachment" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 p-4"
        style="backdrop-filter:blur(3px)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col"
            style="animation:slideUp .2s ease">

            <div class="flex items-start justify-between px-6 py-4 border-b border-gray-100 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Detail Attachment</h2>
                    <p id="detailAttachmentSubtitle" class="text-xs text-gray-500 mt-0.5"></p>
                </div>
                <button onclick="closeDetailAttachment()"
                    class="text-gray-400 hover:text-red-500 transition-colors text-xl leading-none">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div id="detailAttachmentContent" class="overflow-y-auto p-6 flex-1">
                
            </div>

        </div>
    </div>

    
    <div id="lightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/80"
        onclick="closeLightbox()">
        <img id="lightboxImg" src="" alt="" class="max-w-[90vw] max-h-[90vh] rounded-xl shadow-2xl object-contain">
        <button onclick="closeLightbox()"
            class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/20 hover:bg-white/40 text-white flex items-center justify-center text-lg transition-colors">
            <i class="fa fa-times"></i>
        </button>
    </div>


    
    <?php if(session('success') || session('error') || $errors->any()): ?>
        <div id="alertOverlay" class="fixed inset-0 z-[9999] flex items-start justify-center pt-6"
            style="background:rgba(0,0,0,0.18);opacity:0;transition:opacity 0.2s;pointer-events:none">
            <div id="alertBox"
                class="bg-white rounded-xl shadow-xl border border-gray-100 px-5 py-4 flex items-start gap-3 w-full max-w-md mx-4"
                style="transform:translateY(-16px);transition:transform 0.25s">
                <?php if(session('success')): ?>
                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0 text-green-600 text-xl">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800">Berhasil!</p>
                        <p class="text-xs text-gray-500 mt-0.5 leading-relaxed"><?php echo e(session('success')); ?></p>
                    </div>
                <?php elseif(session('error')): ?>
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl">
                        <i class="fa fa-exclamation-circle"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800">Terjadi Kesalahan!</p>
                        <p class="text-xs text-gray-500 mt-0.5 leading-relaxed"><?php echo e(session('error')); ?></p>
                    </div>
                <?php else: ?>
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl">
                        <i class="fa fa-exclamation-circle"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800">Terjadi Kesalahan!</p>
                        <ul class="text-xs text-gray-500 mt-0.5 leading-relaxed list-disc ml-4 space-y-0.5">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <button onclick="closeAlert()"
                    class="text-gray-400 hover:text-gray-600 transition-colors text-lg leading-none mt-0.5 flex-shrink-0">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <style>
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%239ca3af'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            padding-right: 24px !important;
        }
    </style>

    <script>
    // =================================================================
    // MODAL TAMBAH / EDIT
    // =================================================================
    const modal = document.getElementById('modal');

    function setModalMode(mode) {
        document.getElementById('modalTitle').textContent = mode === 'edit' ? 'Edit Periode Asuransi' : 'Tambah Data Service Asuransi';
        document.getElementById('modalDesc').textContent  = mode === 'edit' ? 'Ubah periode mulai & selesai asuransi' : 'Isi data service & asuransi kendaraan';
        document.getElementById('fields-tambah-only').style.display = mode === 'edit' ? 'none' : '';
    }

    function openModal() {
        setModalMode('add');
        document.getElementById('form').reset();
        document.getElementById('form').action = '/admin/service-asuransi';
        const mp = document.getElementById('method-put');
        if (mp) mp.remove();
        // Reset jenis asuransi dropdown
        document.getElementById('jenisAsuransiWrapper').style.display = 'none';
        document.getElementById('jenis_asuransi_id').innerHTML = '<option value="">-- Pilih Jenis Asuransi --</option>';
        // Reset kejadian dan total biaya
        resetKejadian();
        // Auto-fill km dari kendaraan pertama
        const firstKendaraan = document.getElementById('kendaraan_id');
        if (firstKendaraan && firstKendaraan.value) {
            fetchKendaraanData(firstKendaraan.value);
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

    // =================================================================
    // AJAX KILOMETER + SLUG KETERANGAN
    // =================================================================
    function onKendaraanChange(sel) {
        const id = sel.value;
        if (!id) return;
        fetchKendaraanData(id);
    }

    function fetchKendaraanData(kendaraanId) {
        const kmInput   = document.getElementById('kilometer');
        const ketInput  = document.getElementById('keterangan');
        const loading   = document.getElementById('km_loading');
        const sel       = document.getElementById('kendaraan_id');

        if (loading) loading.classList.remove('hidden');

        fetch('/admin/service-asuransi/kendaraan/' + kendaraanId + '/data')
            .then(r => r.json())
            .then(function(data) {
                if (kmInput) kmInput.value = data.kilometer_sekarang || 0;
                if (ketInput) ketInput.value = 'servis asuransi-' + (data.nopol || '');
                if (loading) loading.classList.add('hidden');
            })
            .catch(function() {
                if (loading) loading.classList.add('hidden');
            });
    }

    // -- EDIT BUTTON --------------------------------------------------
    function openEditModal(btn) {
        setModalMode('edit');

        const serviceId = btn.dataset.id;
        const form = document.getElementById('form');
        form.action = '/admin/service-asuransi/' + serviceId;

        const existingMp = document.getElementById('method-put');
        if (existingMp) existingMp.remove();

        const input = document.createElement('input');
        input.type = 'hidden'; input.name = '_method'; input.value = 'PUT'; input.id = 'method-put';
        form.appendChild(input);

        // Set basic fields from button data
        document.getElementById('kendaraan_id').value = btn.dataset.kendaraan_id;
        document.getElementById('kilometer').value    = btn.dataset.kilometer;

        // Set nama asuransi dan render jenis dropdown
        const namaAsuransi    = btn.dataset.nama_asuransi    || '';
        const jenisAsuransiId = btn.dataset.jenis_asuransi_id || '';

        document.getElementById('nama_asuransi').value = namaAsuransi;
        renderJenisDropdown(namaAsuransi, jenisAsuransiId);

        // Reset kejadian dan fetch data kejadian from server
        resetKejadian();

        // Fetch kejadian data
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        fetch('/admin/service-asuransi/' + serviceId + '/ajukan-ulang', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
        })
        .then(r => r.json())
        .then(function(data) {
            if (!data.success) throw new Error(data.message || 'Gagal memuat data');
            
            // Populate kejadian data
            const kejadians = data.kejadians || [];
            kejadians.forEach(function(kej, idx) {
                addKejadianWithData(kej);
            });
            
            // Update total biaya display
            updateTotalBiaya();
        })
        .catch(function(err) {
            console.error('Error loading kejadian data:', err);
            alert('Gagal memuat data kejadian: ' + err.message);
        });

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }


    // =================================================================
    // GLOBAL CONFIGURATION
    // =================================================================
    const BASE_URL = '<?php echo e(url('/')); ?>';
    const STORAGE_URL = '<?php echo e(url('/storage')); ?>';

    // Helper: generate correct URL for temp vs final files
    function getFileUrl(path) {
        if (!path) return '';
        // Temp files start with purchase_order/, service_, pembayaran/
        if (path.startsWith('purchase_order/') || path.startsWith('service_') || path.startsWith('pembayaran/')) {
            return STORAGE_URL + '/' + path;
        }
        return BASE_URL + '/' + path;
    }

    // =================================================================
    // HANDLE NAMA ASURANSI & JENIS ASURANSI
    // Data jenis asuransi di-embed langsung dari Blade (tidak perlu AJAX)
    // =================================================================
    const ALL_JENIS = <?php echo json_encode($jenisAsuransi->map(fn($j) => ['id' => $j->id, 'nama_jenis' => $j->nama_jenis]), 512) ?>;

    function handleNamaAsuransiChange() {
        renderJenisDropdown(
            document.getElementById('nama_asuransi').value,
            null
        );
    }

    function renderJenisDropdown(namaAsuransi, selectedId) {
        const wrapper = document.getElementById('jenisAsuransiWrapper');
        const select  = document.getElementById('jenis_asuransi_id');

        if (!namaAsuransi) {
            wrapper.style.display = 'none';
            select.innerHTML = '<option value="">-- Pilih Jenis --</option>';
            return;
        }

        // Tampilkan semua jenis dari master (bukan filter per nama asuransi)
        let options = '<option value="">-- Pilih Jenis Asuransi --</option>';
        ALL_JENIS.forEach(function(j) {
            const sel = (selectedId && String(selectedId) === String(j.id)) ? ' selected' : '';
            options += `<option value="${j.id}"${sel}>${j.nama_jenis}</option>`;
        });
        select.innerHTML = options;
        wrapper.style.display = 'block';
    }


    // =================================================================
    // KEJADIAN DYNAMIC ROWS
    // =================================================================
    let kejadianIndex = 0;

    function resetKejadian() {
        kejadianIndex = 0;
        document.getElementById('kejadian-container').innerHTML = '';
        document.getElementById('kejadian-empty').style.display = '';
        document.getElementById('biaya').value = '0';
        document.getElementById('total-biaya-display').textContent = 'Rp 0';
    }

    function addKejadian() {
        const idx       = kejadianIndex++;
        const container = document.getElementById('kejadian-container');
        document.getElementById('kejadian-empty').style.display = 'none';

        const row = document.createElement('div');
        row.id        = 'kejadian-row-' + idx;
        row.className = 'bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3';
        row.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-gray-600">Kejadian #${idx + 1}</span>
                <button type="button" onclick="removeKejadian(${idx})"
                    class="w-6 h-6 rounded-lg bg-red-100 text-red-500 hover:bg-red-200 flex items-center justify-center text-xs transition-colors">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Kejadian <span class="text-red-400">*</span></label>
                    <input type="text" name="kejadians[${idx}][nama_kejadian]" required
                        placeholder="cth: Ganti Kaca Depan"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Biaya (Rp)</label>
                    <input type="number" name="kejadians[${idx}][biaya]" min="0" value="0"
                        onchange="recalcTotalBiaya()" oninput="recalcTotalBiaya()"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Tanggal Service <span class="text-red-400">*</span></label>
                    <input type="date" name="kejadians[${idx}][tanggal]" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Mulai</label>
                    <input type="date" name="kejadians[${idx}][periode_mulai]"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Selesai</label>
                    <input type="date" name="kejadians[${idx}][periode_selesai]"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">
                    Lampiran <span class="text-red-400">*</span> <span class="text-gray-400 font-normal text-[10px]">(wajib — foto/dokumen bukti kejadian)</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer border border-dashed border-blue-200 hover:border-blue-400 bg-white hover:bg-blue-50/40 rounded-lg px-3 py-2.5 transition-colors">
                    <i class="fa fa-paperclip text-blue-400 text-sm"></i>
                    <span class="text-xs text-gray-500">Klik untuk pilih file...</span>
                    <input type="file" name="kejadians[${idx}][lampiran][]" multiple required
                        accept="image/*,.pdf,.doc,.docx"
                        onchange="updateLampiranList(${idx}, this)"
                        class="hidden">
                </label>
                <div id="lampiran-list-${idx}" class="mt-1 space-y-1"></div>
                <p class="text-[10px] text-red-500 mt-1"><i class="fa fa-circle-exclamation"></i> Wajib upload minimal 1 lampiran per kejadian</p>
            </div>
        `;
        container.appendChild(row);
        recalcTotalBiaya();
    }

    function removeKejadian(idx) {
        document.getElementById('kejadian-row-' + idx)?.remove();
        recalcTotalBiaya();
        // Show empty state if no kejadian
        const container = document.getElementById('kejadian-container');
        if (container.children.length === 0) {
            document.getElementById('kejadian-empty').style.display = '';
        }
    }

    // Add kejadian with existing data (for edit mode)
    function addKejadianWithData(kej) {
        const idx       = kejadianIndex++;
        const container = document.getElementById('kejadian-container');
        document.getElementById('kejadian-empty').style.display = 'none';

        // Build lampiran HTML from existing files
        let lampiranHtml = '';
        const lampiranExisting = kej.lampiran_existing || [];
        if (lampiranExisting.length > 0) {
            lampiranHtml = '<div class="mt-1 space-y-0.5">' +
                lampiranExisting.map(function(lf) {
                    const path = lf.path || '';
                    const name = lf.original_name || path.split('/').pop();
                    const ext  = (lf.extension || '').toLowerCase();
                    const icon = ['jpg','jpeg','png','webp'].includes(ext) ? 'fa-image text-blue-400' : (ext === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                    const url  = lf.url || (path ? '/storage/' + path : null);
                    return url ? '<a href="' + url + '" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline"><i class="fa ' + icon + ' text-[9px]"></i><span class="truncate max-w-[200px]">' + name + '</span></a><br>' : '';
                }).join('') + '</div>';
        }

        // Hidden inputs for existing lampiran
        const hiddenLampiranInputs = lampiranExisting.map(function(lf, li) {
            const path = lf.path || '';
            const name = lf.original_name || path.split('/').pop();
            const ext  = lf.extension || path.split('.').pop();
            const size = lf.size || 0;
            if (!path) return '';
            return '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][path]"          value="' + path.replace(/"/g, '&quot;') + '">'
                 + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][original_name]" value="' + name.replace(/"/g, '&quot;') + '">'
                 + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][extension]"     value="' + ext + '">'
                 + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][size]"          value="' + size + '">';
        }).join('');

        const row = document.createElement('div');
        row.id        = 'kejadian-row-' + idx;
        row.className = 'bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3';
        row.innerHTML = `
            ${hiddenLampiranInputs}
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-gray-600">Kejadian #${idx + 1}</span>
                <button type="button" onclick="removeKejadian(${idx})"
                    class="w-6 h-6 rounded-lg bg-red-100 text-red-500 hover:bg-red-200 flex items-center justify-center text-xs transition-colors">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Kejadian <span class="text-red-400">*</span></label>
                    <input type="text" name="kejadians[${idx}][nama_kejadian]" required
                        value="${(kej.nama_kejadian || '').replace(/"/g, '&quot;')}"
                        placeholder="cth: Ganti Kaca Depan"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Biaya (Rp)</label>
                    <input type="number" name="kejadians[${idx}][biaya]" min="0" value="${kej.biaya || 0}"
                        onchange="recalcTotalBiaya()" oninput="recalcTotalBiaya()"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Tanggal Service <span class="text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="date" name="kejadians[${idx}][tanggal]" value="${kej.tanggal || ''}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Mulai <span class="text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="date" name="kejadians[${idx}][periode_mulai]" value="${kej.periode_mulai || ''}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Selesai <span class="text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="date" name="kejadians[${idx}][periode_selesai]" value="${kej.periode_selesai || ''}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">
                    Lampiran ${lampiranExisting.length > 0 ? '' : '<span class="text-red-400">*</span>'}
                    <span class="text-gray-400 font-normal text-[10px]">(${lampiranExisting.length > 0 ? 'tambah file baru jika perlu' : 'wajib — foto/dokumen bukti kejadian'})</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer border border-dashed border-blue-200 hover:border-blue-400 bg-white hover:bg-blue-50/40 rounded-lg px-3 py-2.5 transition-colors">
                    <i class="fa fa-paperclip text-blue-400 text-sm"></i>
                    <span class="text-xs text-gray-500">Klik untuk pilih file...</span>
                    <input type="file" name="kejadians[${idx}][lampiran][]" multiple
                        ${lampiranExisting.length > 0 ? '' : 'required'}
                        accept="image/*,.pdf,.doc,.docx"
                        onchange="updateLampiranList(${idx}, this)"
                        class="hidden">
                </label>
                ${lampiranHtml}
                <div id="lampiran-list-${idx}" class="mt-1 space-y-1"></div>
                ${lampiranExisting.length === 0 ? '<p class="text-[10px] text-red-500 mt-1"><i class="fa fa-circle-exclamation"></i> Wajib upload minimal 1 lampiran per kejadian</p>' : ''}
            </div>
        `;
        container.appendChild(row);
        recalcTotalBiaya();
    }

    function updateTotalBiaya() {
        recalcTotalBiaya();
    }

    function recalcTotalBiaya() {
        let total = 0;
        document.querySelectorAll('#kejadian-container [name$="[biaya]"]').forEach(inp => {
            total += parseInt(inp.value || 0);
        });
        document.getElementById('biaya').value = total;
        document.getElementById('total-biaya-display').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    function updateLampiranList(idx, input) {
        const list = document.getElementById('lampiran-list-' + idx);
        if (!list) return;
        list.innerHTML = Array.from(input.files).map(f =>
            `<div class="flex items-center gap-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded px-2 py-1">
                <i class="fa fa-paperclip text-[10px] text-gray-400"></i>
                <span class="truncate">${f.name}</span>
                <span class="ml-auto text-[10px] text-gray-400">${(f.size/1024).toFixed(0)} KB</span>
            </div>`
        ).join('');
    }

    // =================================================================
    // TOGGLE KEJADIAN ROW (EXPANDABLE)
    // =================================================================
    function toggleKejadianRow(rowId, headerTr) {
        const row = document.getElementById(rowId);
        if (!row) return;
        const id    = rowId.replace('kejadian-row-', '');
        const ch    = document.getElementById('chevron-' + id);
        const isOpen = row.style.display !== 'none';
        row.style.display = isOpen ? 'none' : '';
        if (ch) ch.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(90deg)';
    }


    // =================================================================
    // MODAL DETAIL ATTACHMENT (kept for backward compat lightbox)
    // =================================================================
    function openDetailAttachment(recordId, attachmentArr, label) {
        document.getElementById('detailAttachmentSubtitle').textContent = label || '';

        const content = document.getElementById('detailAttachmentContent');
        content.innerHTML = '';

        if (!Array.isArray(attachmentArr) || attachmentArr.length === 0) {
            content.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">Tidak ada file attachment</p>';
        } else {
            const files = attachmentArr.map(function(f) {
                const path     = (typeof f === 'object') ? (f.path || '') : f;
                const origName = (typeof f === 'object' && f.name) ? f.name : path.split('/').pop();
                return { path, name: origName };
            }).filter(f => f.path);

            const images = files.filter(f => /\.(jpg|jpeg|png|webp)$/i.test(f.path));
            const docs   = files.filter(f => !/\.(jpg|jpeg|png|webp)$/i.test(f.path));

            if (images.length > 0) {
                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-2 sm:grid-cols-3 gap-3 mb-4';

                images.forEach(function(f) {
                    const wrap = document.createElement('div');
                    wrap.className = 'group relative rounded-xl overflow-hidden border border-purple-100 bg-purple-50 cursor-pointer';
                    const fileUrl = getFileUrl(f.path);
                    wrap.onclick   = function() { openLightbox(fileUrl); };
                    wrap.innerHTML = `
                        <img src="${fileUrl}" alt="${f.name}"
                            class="w-full h-36 object-cover transition-transform duration-200 group-hover:scale-105">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors flex items-center justify-center">
                            <i class="fa fa-expand text-white opacity-0 group-hover:opacity-100 text-xl transition-opacity drop-shadow"></i>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 px-2 py-1.5 bg-gradient-to-t from-black/60 to-transparent">
                            <p class="text-[10px] text-white/90 truncate font-medium" title="${f.name}">${f.name}</p>
                            <a href="${fileUrl}" download="${f.name}" onclick="event.stopPropagation()"
                                class="text-[10px] text-white/60 hover:text-white flex items-center gap-1 mt-0.5">
                                <i class="fa fa-download text-[9px]"></i> Unduh
                            </a>
                        </div>`;
                    grid.appendChild(wrap);
                });

                content.appendChild(grid);
            }

            if (docs.length > 0) {
                if (images.length > 0) {
                    const hr = document.createElement('hr');
                    hr.className = 'border-gray-100 mb-4';
                    content.appendChild(hr);
                }

                const docList = document.createElement('div');
                docList.className = 'space-y-2';

                docs.forEach(function(f) {
                    const ext   = f.path.split('.').pop().toLowerCase();
                    const isPdf = ext === 'pdf';

                    const item = document.createElement('a');
                    item.href   = getFileUrl(f.path);
                    item.target = '_blank';
                    item.className = `flex items-center gap-3 px-4 py-3 rounded-xl border transition-colors hover:bg-gray-50 ${isPdf ? 'border-red-100 bg-red-50/40 text-red-600' : 'border-purple-100 bg-purple-50/40 text-purple-600'}`;
                    item.innerHTML = `
                        <i class="fa ${isPdf ? 'fa-file-pdf' : 'fa-file-word'} text-xl flex-shrink-0"></i>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold truncate" title="${f.name}">${f.name}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Klik untuk buka</p>
                        </div>
                        <i class="fa fa-external-link-alt text-xs text-gray-400 flex-shrink-0"></i>`;
                    docList.appendChild(item);
                });

                content.appendChild(docList);
            }
        }

        const detailModal = document.getElementById('modalDetailAttachment');
        detailModal.classList.remove('hidden');
        detailModal.classList.add('flex');
    }

    function closeDetailAttachment() {
        const m = document.getElementById('modalDetailAttachment');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }

    document.getElementById('modalDetailAttachment').addEventListener('click', function(e) {
        if (e.target === this) closeDetailAttachment();
    });


    // =================================================================
    // MODAL DETAIL BUKTI
    // =================================================================
    function openDetailBukti(recordId, buktiArr, label) {
        document.getElementById('detailBuktiSubtitle').textContent = label || '';

        const content = document.getElementById('detailBuktiContent');
        content.innerHTML = '';

        if (!Array.isArray(buktiArr) || buktiArr.length === 0) {
            content.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">Tidak ada file bukti</p>';
        } else {
            // Normalise ke {path, name}
            const files = buktiArr.map(function(f) {
                const path     = (typeof f === 'object') ? (f.path || '') : f;
                const origName = (typeof f === 'object' && f.name) ? f.name : path.split('/').pop();
                return { path, name: origName };
            }).filter(f => f.path);

            const images = files.filter(f => /\.(jpg|jpeg|png|webp)$/i.test(f.path));
            const docs   = files.filter(f => !/\.(jpg|jpeg|png|webp)$/i.test(f.path));

            // --- GRID GAMBAR ---
            if (images.length > 0) {
                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-2 sm:grid-cols-3 gap-3 mb-4';

                images.forEach(function(f) {
                    const wrap = document.createElement('div');
                    wrap.className = 'group relative rounded-xl overflow-hidden border border-gray-100 bg-gray-50 cursor-pointer';
                    const fileUrl = getFileUrl(f.path);
                    wrap.onclick   = function() { openLightbox(fileUrl); };
                    wrap.innerHTML = `
                        <img src="${fileUrl}" alt="${f.name}"
                            class="w-full h-36 object-cover transition-transform duration-200 group-hover:scale-105">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors flex items-center justify-center">
                            <i class="fa fa-expand text-white opacity-0 group-hover:opacity-100 text-xl transition-opacity drop-shadow"></i>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 px-2 py-1.5 bg-gradient-to-t from-black/60 to-transparent">
                            <p class="text-[10px] text-white/90 truncate font-medium" title="${f.name}">${f.name}</p>
                            <a href="${fileUrl}" download="${f.name}" onclick="event.stopPropagation()"
                                class="text-[10px] text-white/60 hover:text-white flex items-center gap-1 mt-0.5">
                                <i class="fa fa-download text-[9px]"></i> Unduh
                            </a>
                        </div>`;
                    grid.appendChild(wrap);
                });

                content.appendChild(grid);
            }

            // --- LIST DOKUMEN ---
            if (docs.length > 0) {
                if (images.length > 0) {
                    const hr = document.createElement('hr');
                    hr.className = 'border-gray-100 mb-4';
                    content.appendChild(hr);
                }

                const docList = document.createElement('div');
                docList.className = 'space-y-2';

                docs.forEach(function(f) {
                    const ext   = f.path.split('.').pop().toLowerCase();
                    const isPdf = ext === 'pdf';

                    const item = document.createElement('a');
                    item.href   = getFileUrl(f.path);
                    item.target = '_blank';
                    item.className = `flex items-center gap-3 px-4 py-3 rounded-xl border transition-colors hover:bg-gray-50 ${isPdf ? 'border-red-100 bg-red-50/40 text-red-600' : 'border-blue-100 bg-blue-50/40 text-blue-600'}`;
                    item.innerHTML = `
                        <i class="fa ${isPdf ? 'fa-file-pdf' : 'fa-file-word'} text-xl flex-shrink-0"></i>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold truncate" title="${f.name}">${f.name}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Klik untuk buka</p>
                        </div>
                        <i class="fa fa-external-link-alt text-xs text-gray-400 flex-shrink-0"></i>`;
                    docList.appendChild(item);
                });

                content.appendChild(docList);
            }
        }

        const detailModal = document.getElementById('modalDetailBukti');
        detailModal.classList.remove('hidden');
        detailModal.classList.add('flex');
    }

    function closeDetailBukti() {
        const m = document.getElementById('modalDetailBukti');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }

    document.getElementById('modalDetailBukti').addEventListener('click', function(e) {
        if (e.target === this) closeDetailBukti();
    });

    // =================================================================
    // LIGHTBOX
    // =================================================================
    function openLightbox(src) {
        document.getElementById('lightboxImg').src = src;
        const lb = document.getElementById('lightbox');
        lb.classList.remove('hidden');
        lb.classList.add('flex');
    }

    function closeLightbox() {
        const lb = document.getElementById('lightbox');
        lb.classList.add('hidden');
        lb.classList.remove('flex');
        document.getElementById('lightboxImg').src = '';
    }


    // =================================================================
    // POPUP ALERT
    // =================================================================
    (function() {
        const overlay = document.getElementById('alertOverlay');
        const box     = document.getElementById('alertBox');
        if (!overlay) return;
        setTimeout(function() {
            overlay.style.opacity = '1';
            overlay.style.pointerEvents = 'auto';
            box.style.transform = 'translateY(0)';
        }, 80);
        const timer = setTimeout(closeAlert, 4500);
        overlay.addEventListener('click', function(e) { if (e.target === overlay) closeAlert(); });
        function closeAlert() {
            clearTimeout(timer);
            overlay.style.opacity = '0';
            overlay.style.pointerEvents = 'none';
            box.style.transform = 'translateY(-16px)';
        }
        window.closeAlert = closeAlert;
    })();

    // =================================================================
    // STATUS MODAL
    // =================================================================
    </script>

    
    <div id="modalStatus" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/40 p-4"
        style="backdrop-filter:blur(3px)">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-auto" style="animation:slideUp .18s ease">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Ubah Status</h3>
                    <p class="text-xs text-gray-500 mt-0.5" id="statusModalDesc"></p>
                </div>
                <button onclick="closeStatusModal()" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <form id="formStatus" method="POST" action="" class="px-6 py-5 space-y-4">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Penanganan</label>
                    <select name="status" id="statusSelect"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        <option value="bermasalah"> Bermasalah — mobil masih bermasalah</option>
                        <option value="selesai"> Selesai — masalah sudah ditangani</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="button" onclick="closeStatusModal()"
                        class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-500 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition-colors">
                        <i class="fa fa-save text-xs mr-1"></i> Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
    // =================================================================
    // STATUS MODAL HANDLER
    // =================================================================
    function openStatusModal(id, currentStatus, label) {
        document.getElementById('statusModalDesc').textContent = label || '';
        document.getElementById('statusSelect').value = currentStatus || 'bermasalah';
        document.getElementById('formStatus').action = '/admin/service-asuransi/' + id + '/status';

        const m = document.getElementById('modalStatus');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }

    function closeStatusModal() {
        const m = document.getElementById('modalStatus');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }

    document.getElementById('modalStatus').addEventListener('click', function(e) {
        if (e.target === this) closeStatusModal();
    });
    </script>

    <script>
    // ========================================
    // CHART INITIALIZATION — Service Asuransi
    // ========================================
    const chartManager = new ChartManager();

    document.addEventListener('DOMContentLoaded', function() {
        initServiceAsuransiCharts({ filter_type: 'month' });

        document.addEventListener('chartFilterChange', function(e) {
            if (e.detail.filterId === 'serviceAsuransiChartFilter') {
                const filters = {
                    filter_type: e.detail.filterType,
                    start_date:  e.detail.startDate,
                    end_date:    e.detail.endDate,
                };
                updateServiceAsuransiCharts(filters);
            }
        });
    });

    async function initServiceAsuransiCharts(filters) {
        try {
            await chartManager.initChartsFromAPI('service-asuransi', {
                pie:  'serviceAsuransiPieChart',
                bar:  'serviceAsuransiBarChart',
                line: 'serviceAsuransiLineChart',
            }, filters, { accentLine: true });
        } catch (error) {
            console.error('Error loading service asuransi charts:', error);
        }
    }

    async function updateServiceAsuransiCharts(filters) {
        try {
            const isScrollable = filters.filter_type === 'custom';
            await chartManager.updateChartsFromAPI('service-asuransi', {
                pie:  'serviceAsuransiPieChart',
                bar:  'serviceAsuransiBarChart',
                line: 'serviceAsuransiLineChart',
            }, filters,
            { scrollable: isScrollable, accentLine: true },
            { scrollable: isScrollable });
        } catch (error) {
            console.error('Error updating service asuransi charts:', error);
        }
    }
    </script>


<div id="modalSaAjukanUlang" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-800">Ajukan Ulang — Service Asuransi</h3>
                <p class="text-sm text-gray-500 mt-0.5" id="saAuKendaraan">-</p>
            </div>
            <button onclick="closeSaAjukanUlangModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div id="saAuLoading" class="flex items-center justify-center py-16">
            <div class="flex flex-col items-center gap-2 text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl"></i>
                <p class="text-sm">Memuat data...</p>
            </div>
        </div>

        <div id="saAuBody" class="hidden flex-1 overflow-y-auto flex flex-col">
            <div class="px-6 pt-4 pb-2">
                <div id="saAuCatatan" class="hidden bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-xs text-red-700 mb-2"></div>
            </div>

            <form id="saAuForm" method="POST" enctype="multipart/form-data" class="flex-1 overflow-y-auto px-6 pb-4 space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="kendaraan_id"    id="saAuKendaraanId">
                <input type="hidden" name="nama_asuransi"   id="saAuNamaAsuransi">
                <input type="hidden" name="kilometer" id="saAuKilometer">

                <div class="flex items-center gap-3 px-3 py-2 bg-blue-50 border border-blue-100 rounded-xl text-xs text-gray-600">
                    Total Biaya:
                    <span id="saAuTotalBiaya" class="font-bold text-blue-700 ml-1">Rp 0</span>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-semibold text-gray-600">Daftar Kejadian</label>
                        <button type="button" onclick="addSaAuKejadian()"
                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fa fa-plus text-xs"></i> Tambah
                        </button>
                    </div>
                    <div id="saAuKejadianContainer" class="space-y-3"></div>
                </div>
            </form>

            <div class="border-t border-gray-100 px-6 py-4 flex gap-2 flex-shrink-0">
                <button type="button" onclick="closeSaAjukanUlangModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50">
                    Batal
                </button>
                <button type="button" id="saAuSubmitBtn" onclick="submitSaAjukanUlang()"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-xl py-2.5">
                    <i class="fa fa-rotate-right"></i> Ajukan Ulang
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let _saAuId = null, _saAuKejIdx = 0;

function openSaAjukanUlangModal(saId, kendaraan) {
    _saAuId = saId;
    document.getElementById('saAuKendaraan').textContent = kendaraan;
    document.getElementById('saAuLoading').classList.remove('hidden');
    document.getElementById('saAuBody').classList.add('hidden');
    const m = document.getElementById('modalSaAjukanUlang');
    m.classList.remove('hidden'); m.classList.add('flex');

    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    fetch('/admin/service-asuransi/' + saId + '/ajukan-ulang', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
    })
    .then(r => r.json())
    .then(function(data) {
        if (!data.success) throw new Error(data.message || 'Gagal memuat data');
        renderSaAuForm(data);
        document.getElementById('saAuLoading').classList.add('hidden');
        document.getElementById('saAuBody').classList.remove('hidden');
    })
    .catch(function(err) {
        document.getElementById('saAuLoading').innerHTML =
            '<div class="text-center text-red-500 py-8 px-6"><i class="fa fa-exclamation-triangle text-xl mb-2 block"></i><p class="text-sm">' + err.message + '</p></div>';
    });
}

function renderSaAuForm(data) {
    const catatanEl = document.getElementById('saAuCatatan');
    if (data.catatan_penolakan) {
        catatanEl.textContent = 'Alasan penolakan: ' + data.catatan_penolakan;
        catatanEl.classList.remove('hidden');
    } else {
        catatanEl.classList.add('hidden');
    }

    document.getElementById('saAuKendaraanId').value    = data.kendaraan_id    || '';
    document.getElementById('saAuNamaAsuransi').value   = data.nama_asuransi   || '';
    document.getElementById('saAuKilometer').value      = data.kilometer       || '';

    const container = document.getElementById('saAuKejadianContainer');
    container.innerHTML = '';
    _saAuKejIdx = 0;

    const kejadians = data.kejadians || [];
    if (kejadians.length === 0) {
        // Tampilkan placeholder jika tidak ada kejadian sama sekali
        container.innerHTML = '<p class="text-xs text-gray-400 text-center py-3 border border-dashed border-gray-200 rounded-xl">Belum ada kejadian — klik "+ Tambah" untuk menambahkan.</p>';
    } else {
        kejadians.forEach(function(kej, idx) {
            renderSaAuKejadian(container, idx, kej);
            _saAuKejIdx = idx + 1;
        });
    }
    updateSaAuTotal();
}

function renderSaAuKejadian(container, idx, kej) {
    const lampiranLama = kej.lampiran_existing || [];

    // Hidden inputs agar lampiran lama ikut terkirim ke server
    const hiddenLampiranInputs = lampiranLama.map(function(lf, li) {
        const path = lf.path || '';
        const name = lf.original_name || path.split('/').pop();
        const ext  = lf.extension || path.split('.').pop();
        const size = lf.size || 0;
        if (!path) return '';
        return '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][path]"          value="' + path.replace(/"/g, '&quot;') + '">'
             + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][original_name]" value="' + name.replace(/"/g, '&quot;') + '">'
             + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][extension]"     value="' + ext + '">'
             + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][size]"          value="' + size + '">';
    }).join('');

    let lampiranHtml = '';
    if (lampiranLama.length) {
        lampiranHtml = '<div class="mt-1 space-y-0.5">' +
            lampiranLama.map(function(lf) {
                const path = lf.path || '';
                const name = lf.original_name || path.split('/').pop();
                const ext  = (lf.extension || '').toLowerCase();
                const icon = ['jpg','jpeg','png','webp'].includes(ext) ? 'fa-image text-blue-400' : (ext === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                const url  = path ? '/storage/' + path : null;
                return url ? '<a href="' + url + '" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline"><i class="fa ' + icon + ' text-[9px]"></i><span class="truncate max-w-[200px]">' + name + '</span></a><br>' : '';
            }).join('') + '</div>';
    }

    const div = document.createElement('div');
    div.id = 'sa-au-kej-' + idx;
    div.className = 'bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3';
    div.innerHTML = `
        ${hiddenLampiranInputs}
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-600">Kejadian #${idx + 1}</span>
            <button type="button" onclick="removeSaAuKejadian(${idx})" class="w-6 h-6 rounded-lg bg-red-100 text-red-500 hover:bg-red-200 flex items-center justify-center text-xs"><i class="fa fa-times"></i></button>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Kejadian <span class="text-red-400">*</span></label>
                <input type="text" name="kejadians[${idx}][nama_kejadian]" required value="${(kej.nama_kejadian||'').replace(/"/g,'&quot;')}"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">Biaya (Rp)</label>
                <input type="number" name="kejadians[${idx}][biaya]" min="0" value="${kej.biaya||0}"
                    onchange="updateSaAuTotal()" oninput="updateSaAuTotal()"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
            </div>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">Tanggal Service <span class="text-red-400">*</span></label>
                <input type="date" name="kejadians[${idx}][tanggal]" required value="${kej.tanggal||''}"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Mulai</label>
                <input type="date" name="kejadians[${idx}][periode_mulai]" value="${kej.periode_mulai||''}"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Selesai</label>
                <input type="date" name="kejadians[${idx}][periode_selesai]" value="${kej.periode_selesai||''}"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
            </div>
        </div>
        ${lampiranLama.length ? `
        <div>
            <p class="text-xs font-semibold text-gray-500 mb-1">Lampiran</p>
            ${lampiranHtml}
        </div>` : ''}
    `;
    container.appendChild(div);
}

function removeSaAuKejadian(idx) { document.getElementById('sa-au-kej-' + idx)?.remove(); updateSaAuTotal(); }

function addSaAuKejadian() {
    const c = document.getElementById('saAuKejadianContainer');
    renderSaAuKejadian(c, _saAuKejIdx++, {});
}

function updateSaAuTotal() {
    let t = 0;
    document.querySelectorAll('#saAuKejadianContainer [name$="[biaya]"]').forEach(i => t += parseInt(i.value||0));
    document.getElementById('saAuTotalBiaya').textContent = 'Rp ' + t.toLocaleString('id-ID');
}

function updateSaAuLampiranList(idx, input) {
    const list = document.getElementById('sa-au-lampiran-' + idx);
    if (!list) return;
    list.innerHTML = Array.from(input.files).map(f =>
        '<div class="flex items-center gap-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded px-2 py-1"><i class="fa fa-paperclip text-[10px] text-gray-400"></i><span class="truncate">' + f.name + '</span></div>'
    ).join('');
}

function closeSaAjukanUlangModal() {
    document.getElementById('modalSaAjukanUlang').classList.add('hidden');
    document.getElementById('modalSaAjukanUlang').classList.remove('flex');
    _saAuId = null; _saAuKejIdx = 0;
}

async function submitSaAjukanUlang() {
    if (!_saAuId) return;
    const btn   = document.getElementById('saAuSubmitBtn');
    const form  = document.getElementById('saAuForm');
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
    const formData = new FormData(form);
    formData.append('_token', token);
    try {
        const res    = await fetch('/admin/service-asuransi/' + _saAuId + '/ajukan-ulang-submit', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) { closeSaAjukanUlangModal(); window.location.reload(); }
        else { alert(result.message || 'Terjadi kesalahan.'); btn.disabled = false; btn.innerHTML = '<i class="fa fa-rotate-right"></i> Ajukan Ulang'; }
    } catch (e) { alert('Terjadi kesalahan jaringan.'); btn.disabled = false; btn.innerHTML = '<i class="fa fa-rotate-right"></i> Ajukan Ulang'; }
}

document.getElementById('modalSaAjukanUlang')?.addEventListener('click', function(e) {
    if (e.target === this) closeSaAjukanUlangModal();
});
</script>

<?php $__env->stopSection(); ?>





<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/service/service_asuransi.blade.php ENDPATH**/ ?>