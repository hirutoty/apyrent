

<?php $__env->startSection('title', 'Service Kendaraan'); ?>

<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<?php
    $totalService   = $data->total();
    $totalBiaya     = $data->sum('total_biaya');
    $totalAktif     = $data->where('status', 'aktif')->count();
    $totalTerpasang = $data->where('status', 'terpasang')->count();
?>

<div class="space-y-6">

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Service Kendaraan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Riwayat Service & Tracking Part Terpasang</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('service-history.create')); ?>"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors duration-150">
                <i class="fa fa-plus text-sm"></i> Tambah Service
            </a>
        </div>
    </div>

    
    <?php echo $__env->make('admin.service._nav_tabs', ['activeTab' => 'history'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php if (isset($component)) { $__componentOriginal1f52b9f47036049feb1cc8fcc04bab07 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'serviceHistoryChartFilter','defaultFilter' => 'year','showCustomRange' => true,'showCategoryFilter' => true,'categories' => $categories]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'serviceHistoryChartFilter','defaultFilter' => 'year','showCustomRange' => true,'showCategoryFilter' => true,'categories' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($categories)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'serviceHistoryChartContainer','layout' => 'stacked','pieTitle' => 'Biaya per Kategori','pieId' => 'serviceHistoryPieChart','barTitle' => 'Biaya Service per Periode','barId' => 'serviceHistoryBarChart','lineTitle' => 'Trend Biaya Service','lineId' => 'serviceHistoryLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'serviceHistoryChartContainer','layout' => 'stacked','pieTitle' => 'Biaya per Kategori','pieId' => 'serviceHistoryPieChart','barTitle' => 'Biaya Service per Periode','barId' => 'serviceHistoryBarChart','lineTitle' => 'Trend Biaya Service','lineId' => 'serviceHistoryLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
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

    
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500">Total Service</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-1"><?php echo e($totalService); ?></h3>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500">Total Biaya</p>
            <h3 class="text-sm font-bold text-green-600 mt-1">Rp <?php echo e(number_format($totalBiaya, 0, ',', '.')); ?></h3>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500">Aktif</p>
            <h3 class="text-2xl font-bold text-blue-600 mt-1"><?php echo e($totalAktif); ?></h3>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500">Terpasang</p>
            <h3 class="text-2xl font-bold text-emerald-600 mt-1"><?php echo e($totalTerpasang); ?></h3>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500">Hampir Limit</p>
            <h3 class="text-2xl font-bold text-yellow-600 mt-1"><?php echo e($hampir); ?></h3>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-xs text-slate-500">Limit Habis</p>
            <h3 class="text-2xl font-bold text-red-600 mt-1"><?php echo e($habis); ?></h3>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        
        <div class="flex flex-col gap-3 px-5 py-4 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-gray-800">Riwayat Service</h2>
                    <p class="text-xs text-gray-400 mt-0.5"><?php echo e($data->total()); ?> data</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="<?php echo e(route('service-history.pdf', ['bulan' => request('bulan'), 'category_id' => request('category_id')])); ?>"
                        target="_blank"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-red-500 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                        <i class="fa fa-file-pdf"></i> PDF
                    </a>
                    <button onclick="expandAllRows()"
                        class="px-3 py-1.5 text-xs font-medium text-blue-600 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors">
                        <i class="fa fa-chevron-down text-xs mr-1"></i> Buka Semua
                    </button>
                    <button onclick="collapseAllRows()"
                        class="px-3 py-1.5 text-xs font-medium text-gray-500 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fa fa-chevron-right text-xs mr-1"></i> Tutup Semua
                    </button>
                </div>
            </div>

            
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="approval_status" value="<?php echo e(request('approval_status')); ?>">
                <input type="month" name="bulan" value="<?php echo e(request('bulan', now()->format('Y-m'))); ?>"
                    class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">

                <select name="kendaraan_id"
                    class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">Semua Kendaraan</option>
                    <?php $__currentLoopData = $kendaraan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k->id); ?>" <?php echo e(request('kendaraan_id') == $k->id ? 'selected' : ''); ?>>
                            <?php echo e($k->merk); ?> - <?php echo e($k->nopol); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <select name="category_id"
                    class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                            <?php echo e($cat->nama); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <button type="submit"
                    class="px-3 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                    Filter
                </button>
                <?php if(request('bulan') || request('category_id') || request('kendaraan_id')): ?>
                    <a href="<?php echo e(url('/admin/service-history')); ?>"
                        class="px-3 py-1.5 text-xs text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="w-8 px-3 py-3"></th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-4 py-3">Kendaraan</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-4 py-3">KM</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-4 py-3">Parts</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400 px-4 py-3">Total Biaya</th>
                        <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-400 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $partCount     = $d->parts->where('status', '!=', 'Diganti')->count();
                            $partLimit     = $d->parts->where('status', 'Limit')->count();
                            $rowId         = 'parts-row-' . $d->id;
                            // Highlight: apakah row ini punya part ditolak dari pembayaran yang di-highlight?
                            $isHighlighted = $highlightPembayaran > 0
                                && (int)$d->pembayaran_id === $highlightPembayaran
                                && $d->parts->whereIn('persetujuan', ['Ditolak', 'Ditolak Pembayaran'])->count() > 0;
                        ?>

                        
                        <tr id="<?php echo e($isHighlighted ? 'sh-highlight-row' : ''); ?>"
                            class="border-t border-gray-100 hover:bg-blue-50/30 transition-colors cursor-pointer <?php echo e($isHighlighted ? 'ring-2 ring-amber-400 bg-amber-50/40' : ''); ?>"
                            onclick="togglePartsRow('<?php echo e($rowId); ?>', this)">
                            <td class="px-3 py-4 text-center">
                                <span id="chevron-<?php echo e($d->id); ?>"
                                    class="inline-block text-gray-400 transition-transform duration-200 text-xs">
                                    <i class="fa fa-chevron-right"></i>
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-1.5">
                                    <div>
                                        <div class="font-semibold text-gray-800 text-sm"><?php echo e($d->kendaraan?->merk ?? '-'); ?></div>
                                        <div class="text-xs text-gray-500 font-mono"><?php echo e($d->kendaraan?->nopol ?? '-'); ?></div>
                                    </div>
                                    <?php if($d->kendaraan && $d->kendaraan->trashed()): ?>
                                        <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded text-[9px] font-bold bg-red-100 text-red-700 uppercase tracking-wide">
                                            <i class="fa fa-trash text-[8px]"></i> Dihapus
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-600 whitespace-nowrap">
                                <?php echo e(number_format($d->kendaraan->kilometer_sekarang ?? $d->kilometer, 0, ',', '.')); ?> km
                            </td>
                            <td class="px-4 py-4">
                                <?php if($partCount > 0): ?>
                                    <div class="flex items-center gap-1.5">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            <i class="fa fa-cogs text-[10px]"></i> <?php echo e($partCount); ?> Part
                                        </span>
                                        <?php if($partLimit > 0): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                <i class="fa fa-exclamation text-[10px]"></i> <?php echo e($partLimit); ?> Limit
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-800">Rp <?php echo e(number_format($d->total_biaya, 0, ',', '.')); ?></span>
                            </td>
                            <td class="px-4 py-4" onclick="event.stopPropagation()">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="<?php echo e(route('kendaraan.service-history', $d->kendaraan_id)); ?>"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-purple-100 text-purple-600 hover:bg-purple-200 transition-colors"
                                        title="Lihat detail service kendaraan ini">
                                        Detail
                                    </a>
                                    
                                    <?php if($d->kendaraan && $d->kendaraan->shouldShowCeklistButton()): ?>
                                        <button type="button" onclick="openCeklistModal(<?php echo e($d->kendaraan_id); ?>)"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors">
                                            <i class="bi bi-clipboard-check-fill text-xs"></i> Ceklist Kondisi
                                        </button>
                                    <?php endif; ?>
                                    
                                    <?php
                                        $bisaTerpasang = $d->status === 'aktif'
                                            && in_array(auth()->user()->role, ['superadmin', 'operasi']);
                                    ?>
                                    <?php if($bisaTerpasang): ?>
                                        <form action="<?php echo e(route('service-history.terpasang-aktif', $d->id)); ?>" method="POST"
                                            onsubmit="return confirm('Tandai semua part sebagai Terpasang? Part lama akan diarsipkan sebagai Diganti.')" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200 transition-colors">
                                                <i class="fa fa-wrench text-xs"></i> Terpasang
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form action="<?php echo e(route('service-history.destroy', $d->id)); ?>" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors">
                                            <i class="fa fa-trash text-xs"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        
                        <tr id="<?php echo e($rowId); ?>" style="display:none;" class="bg-slate-50 border-t border-slate-100">
                            <td colspan="10" class="px-6 py-4">
                                <?php if($partCount > 0): ?>
                                    
                                    <?php if($d->keluhan): ?>
                                        <div class="mb-3 flex items-start gap-2">
                                            <span class="text-xs font-semibold text-gray-500 shrink-0 mt-0.5">Keluhan:</span>
                                            <span class="text-xs text-gray-700"><?php echo e($d->keluhan); ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                                        <?php
                                            $partsAktif    = $d->parts->where('status', '!=', 'Diganti');
                                            $partsDiganti  = $d->parts->where('status', 'Diganti');
                                        ?>

                                        
                                        <table class="w-full text-xs">
                                            <thead>
                                                <tr class="bg-slate-100 text-gray-500">
                                                    <th class="text-left px-3 py-2 font-semibold">Part</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Kategori</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Supplier</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Part No.</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Serial No.</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Posisi</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Tgl Pasang</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Interval</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Tgl Limit</th>
                                                    
                                                    <th class="text-left px-3 py-2 font-semibold">Kondisi</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Status</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Persetujuan</th>
                                                    <th class="text-left px-3 py-2 font-semibold min-w-[100px]">Tgl Approval</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Keterangan Limit</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Info Pembayaran</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Lampiran</th>
                                                    <th class="text-left px-3 py-2 font-semibold">Bukti Bayar</th>
                                                    <th class="text-right px-3 py-2 font-semibold">Biaya</th>
                                                    <th class="text-center px-3 py-2 font-semibold">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_2 = true; $__currentLoopData = $partsAktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                    <?php
                                                        $rowBgClass = match($part->status) {
                                                            'Limit'       => 'bg-red-50',
                                                            'Proses'      => 'bg-amber-50',
                                                            'tidak_aktif' => 'bg-slate-50',
                                                            'aktif'       => 'bg-blue-50/40',
                                                            default       => 'bg-white'
                                                        };
                                                    ?>
                                                    <tr class="border-t border-slate-100 <?php echo e($rowBgClass); ?>">
                                                        <td class="px-3 py-2 font-medium text-gray-800"><?php echo e($part->nama_part); ?></td>
                                                        <td class="px-3 py-2 text-gray-500"><?php echo e($part->category?->nama ?? '—'); ?></td>
                                                        <td class="px-3 py-2 text-gray-600"><?php echo e($part->supplier?->nama_supplier ?? '—'); ?></td>
                                                        <td class="px-3 py-2 font-mono text-gray-600"><?php echo e($part->part_number ?: '—'); ?></td>
                                                        <td class="px-3 py-2 font-mono text-gray-600"><?php echo e($part->serial_number ?: '—'); ?></td>
                                                        <td class="px-3 py-2 text-gray-600"><?php echo e($part->posisi ?: '—'); ?></td>
                                                        <td class="px-3 py-2 whitespace-nowrap text-gray-600">
                                                            <?php echo e($part->tgl_pasang ? \Carbon\Carbon::parse($part->tgl_pasang)->format('d M Y') : '—'); ?>

                                                        </td>
                                                        <td class="px-3 py-2 whitespace-nowrap text-gray-600">
                                                            <?php echo e($part->interval_nilai); ?> <?php echo e($part->interval_satuan); ?>

                                                        </td>
                                                        <td class="px-3 py-2 whitespace-nowrap <?php echo e($part->status === 'Limit' ? 'text-red-600 font-semibold' : 'text-gray-600'); ?>">
                                                            <?php
                                                                $tglLimitCarbon  = $part->tanggal_limit ? \Carbon\Carbon::parse($part->tanggal_limit)->startOfDay() : null;
                                                                $hariIniCarbon   = now()->startOfDay();
                                                                $sisaHariPart    = $tglLimitCarbon ? (int) $hariIniCarbon->diffInDays($tglLimitCarbon, false) : null;
                                                                $partIsWarning   = $tglLimitCarbon && $sisaHariPart !== null
                                                                    && $sisaHariPart >= 0
                                                                    && $sisaHariPart <= $batasReminder
                                                                    && $part->status === 'Terpasang';
                                                                $partIsLimitDate = $tglLimitCarbon && $sisaHariPart !== null && $sisaHariPart < 0;
                                                            ?>
                                                            <?php echo e($tglLimitCarbon ? $tglLimitCarbon->format('d M Y') : '—'); ?>

                                                            <?php if($partIsLimitDate): ?>
                                                                <div class="mt-0.5">
                                                                    <span class="inline-flex items-center gap-1 text-[10px] font-medium text-red-600 bg-red-50 border border-red-200 px-1.5 py-0.5 rounded-full w-fit">
                                                                        <i class="fa fa-circle-exclamation text-[9px]"></i>
                                                                        Terlambat <?php echo e(abs($sisaHariPart)); ?> hari
                                                                    </span>
                                                                </div>
                                                            <?php elseif($partIsWarning): ?>
                                                                <div class="mt-0.5">
                                                                    <?php if($sisaHariPart === 0): ?>
                                                                        <span class="inline-flex items-center gap-1 text-[10px] font-medium text-red-500 bg-red-50 border border-red-200 px-1.5 py-0.5 rounded-full w-fit">
                                                                            <i class="fa fa-triangle-exclamation text-[9px]"></i> Berakhir Hari Ini
                                                                        </span>
                                                                    <?php elseif($sisaHariPart === 1): ?>
                                                                        <span class="inline-flex items-center gap-1 text-[10px] font-medium text-amber-600 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded-full w-fit">
                                                                            <i class="fa fa-triangle-exclamation text-[9px]"></i> Berakhir Besok
                                                                        </span>
                                                                    <?php else: ?>
                                                                        <span class="inline-flex items-center gap-1 text-[10px] font-medium text-amber-600 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded-full w-fit">
                                                                            <i class="fa fa-triangle-exclamation text-[9px]"></i> Sisa <?php echo e($sisaHariPart); ?> hari
                                                                        </span>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <?php
                                                            $limitKey     = $d->kendaraan_id . '_' . $part->category_id;
                                                            $limitRule    = $categoryLimitsMap[$limitKey] ?? null;
                                                            $limitKm      = $limitRule ? (int) ($limitRule->limit_km ?? 0) : 0;
                                                            // limit_km adalah nilai absolut target KM (bukan selisih),
                                                            // sehingga $kmTarget langsung = limit_km
                                                            $kmTarget     = $limitKm > 0 ? $limitKm : null;
                                                            $kmSekarang   = (int) ($d->kendaraan?->kilometer_sekarang ?? 0);
                                                            $kmSudahLewat = $kmTarget !== null && $kmSekarang >= $kmTarget;
                                                        ?>
                                                        
                                                        <td class="px-3 py-2">
                                                            <?php
                                                                $kondisiColor = match($part->kondisi) {
                                                                    'Rusak'       => 'bg-red-100 text-red-700',
                                                                    'Perlu Ganti' => 'bg-amber-100 text-amber-700',
                                                                    default       => 'bg-emerald-100 text-emerald-700',
                                                                };
                                                            ?>
                                                            <span class="px-1.5 py-0.5 rounded text-xs font-medium <?php echo e($kondisiColor); ?>"><?php echo e($part->kondisi); ?></span>
                                                        </td>
                                                        <td class="px-3 py-2">
                                                            <?php if($part->status === 'Limit'): ?>
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-red-100 text-red-700" title="Part melewati tanggal limit, perlu diganti">
                                                                    <i class="fa fa-exclamation-triangle text-[9px]"></i> Limit
                                                                </span>
                                                            <?php elseif($part->status === 'tidak_aktif'): ?>
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-500 border border-slate-300 cursor-default" title="Disetujui keuangan, belum dipasang secara fisik">
                                                                    <i class="fa fa-pause text-[9px]"></i> Tidak Aktif
                                                                </span>
                                                            <?php elseif($part->status === 'aktif'): ?>
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-700 border border-blue-300 cursor-default" title="Pembayaran disetujui, siap dipasang">
                                                                    <i class="fa fa-check-circle text-[9px]"></i> Aktif
                                                                </span>
                                                            <?php elseif($part->status === 'Proses'): ?>
                                                                <?php if($part->persetujuan !== 'Disetujui'): ?>
                                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-400 border border-amber-200 cursor-not-allowed" title="Tidak bisa diubah — menunggu approval keuangan">
                                                                        <i class="fa fa-lock text-[9px]"></i> Proses
                                                                    </span>
                                                                <?php else: ?>
                                                                    <button type="button"
                                                                        onclick="event.stopPropagation(); openModalPartStatus(<?php echo e($part->id); ?>, 'Proses')"
                                                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-amber-100 text-amber-700 hover:bg-amber-200 transition-colors cursor-pointer">
                                                                        <i class="fa fa-clock text-[9px]"></i> Proses
                                                                    </button>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                
                                                                <div class="flex items-center gap-1 flex-wrap">
                                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-emerald-100 text-emerald-700 cursor-default">
                                                                        <i class="fa fa-check text-[9px]"></i> Terpasang
                                                                    </span>
                                                                    <?php if($limitRule): ?>
                                                                        
                                                                        <button type="button"
                                                                            id="btn-ganti-limit-<?php echo e($part->id); ?>"
                                                                            data-part-id="<?php echo e($part->id); ?>"
                                                                            data-limit-id="<?php echo e($limitRule->id); ?>"
                                                                            data-kategori="<?php echo e(addslashes(optional($limitRule->category)->nama ?? '')); ?>"
                                                                            data-limit-km="<?php echo e($limitRule->limit_km ?? 0); ?>"
                                                                            data-limit-price="<?php echo e($limitRule->limit_price ?? 0); ?>"
                                                                            data-limit-jumlah="<?php echo e($limitRule->jumlah ?? 0); ?>"
                                                                            data-limit-nilai="<?php echo e($limitRule->limit_nilai ?? 0); ?>"
                                                                            data-limit-satuan="<?php echo e($limitRule->limit_satuan ?? 'bulan'); ?>"
                                                                            onclick="event.stopPropagation(); _triggerGantiLimit(<?php echo e($part->id); ?>)"
                                                                            class="btn-ganti-limit hidden inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-violet-100 text-violet-700 hover:bg-violet-200 border border-violet-300 transition-colors">
                                                                            <i class="bi bi-speedometer2 text-[9px]"></i> Perbarui Limit
                                                                        </button>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="px-3 py-2">
                                                            <?php if($part->persetujuan === 'Disetujui'): ?>
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"><i class="fa fa-check text-[9px]"></i> Disetujui</span>
                                                            <?php elseif($part->persetujuan === 'Diajukan ke Pembayaran'): ?>
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200"><i class="fa fa-paper-plane text-[9px]"></i> Diajukan ke Pembayaran</span>
                                                            <?php elseif($part->persetujuan === 'Ditolak Pembayaran'): ?>
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200"><i class="fa fa-ban text-[9px]"></i> Ditolak Pembayaran</span>
                                                            <?php elseif($part->persetujuan === 'Ditolak'): ?>
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-red-50 text-red-700 border border-red-200"><i class="fa fa-times text-[9px]"></i> Ditolak</span>
                                                            <?php else: ?>
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-semibold bg-yellow-50 text-yellow-700 border border-yellow-200"><i class="fa fa-clock text-[9px]"></i> Pending</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="px-3 py-2">
                                                            <?php if($part->tanggal_approval): ?>
                                                                <span class="text-xs text-green-600 font-medium">
                                                                    <?php echo e(\Carbon\Carbon::parse($part->tanggal_approval)->format('d M Y H:i')); ?>

                                                                </span>
                                                            <?php else: ?>
                                                                <span class="text-gray-300 text-xs">—</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="px-3 py-2">
                                                            <?php
                                                                $ketLimit = $part->keterangan_limit;
                                                                $ketBadges = ($ketLimit && $ketLimit !== '-')
                                                                    ? array_filter(array_map('trim', explode(',', $ketLimit)))
                                                                    : [];
                                                            ?>
                                                            <?php if(!empty($ketBadges)): ?>
                                                                <div class="flex flex-col gap-0.5">
                                                                <?php $__currentLoopData = $ketBadges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <?php
                                                                        $bl = strtolower($badge);
                                                                        $bc = match(true) {
                                                                            str_contains($bl, 'melebihi')                                                  => 'bg-red-100 text-red-700',
                                                                            !str_contains($bl, 'belum') && str_contains($bl, 'sudah mencapai')             => 'bg-yellow-100 text-yellow-700',
                                                                            default                                                                        => 'bg-green-100 text-green-700',
                                                                        };
                                                                    ?>
                                                                    <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium <?php echo e($bc); ?>"><?php echo e(ucfirst($badge)); ?></span>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-gray-300">—</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="px-3 py-2">
                                                            <?php if($part->nama_rekening || $part->nama_bank || $part->no_rekening): ?>
                                                                <div class="flex flex-col gap-0.5">
                                                                    <?php if($part->nama_rekening): ?><span class="text-xs text-gray-700 font-medium"><i class="fa fa-user text-[9px] text-gray-400 mr-1"></i><?php echo e($part->nama_rekening); ?></span><?php endif; ?>
                                                                    <?php if($part->nama_bank): ?><span class="text-xs text-gray-500"><i class="fa fa-university text-[9px] text-gray-400 mr-1"></i><?php echo e($part->nama_bank); ?></span><?php endif; ?>
                                                                    <?php if($part->no_rekening): ?><span class="text-xs font-mono text-gray-600 bg-gray-100 px-1.5 py-0.5 rounded text-[10px]"><?php echo e($part->no_rekening); ?></span><?php endif; ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-gray-300">—</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="px-3 py-2">
                                                            <?php $buktiData = is_string($part->bukti) ? json_decode($part->bukti, true) : $part->bukti; ?>
                                                            <?php if($buktiData && count($buktiData) > 0): ?>
                                                                <div class="flex flex-col gap-1">
                                                                    <?php $__currentLoopData = $buktiData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <a href="<?php echo e(asset($file['path'] ?? '')); ?>" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:underline truncate max-w-[160px]" title="<?php echo e($file['name'] ?? ''); ?>">
                                                                            <i class="fa fa-paperclip text-[10px] flex-shrink-0"></i><span class="truncate"><?php echo e($file['name'] ?? basename($file['path'] ?? '')); ?></span>
                                                                        </a>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </div>
                                                            <?php else: ?> —
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="px-3 py-2">
                                                            <?php $buktiBayarData = is_string($part->bukti_pembayaran) ? json_decode($part->bukti_pembayaran, true) : $part->bukti_pembayaran; ?>
                                                            <?php if($buktiBayarData && count($buktiBayarData) > 0): ?>
                                                                <div class="flex flex-col gap-1">
                                                                    <?php $__currentLoopData = $buktiBayarData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <?php
                                                                            $fp  = $file['path'] ?? '';
                                                                            $fu  = asset($fp);
                                                                            $rn  = $file['original_name'] ?? $file['name'] ?? basename($fp);
                                                                            $fn  = preg_replace('/^\d+_\d+_/', '', $rn) ?: $rn;
                                                                        ?>
                                                                        <a href="<?php echo e($fu); ?>" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-emerald-600 hover:underline truncate max-w-[160px]" title="<?php echo e($fn); ?>">
                                                                            <i class="fa fa-receipt text-[10px] flex-shrink-0"></i><span class="truncate"><?php echo e($fn); ?></span>
                                                                        </a>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </div>
                                                            <?php else: ?> —
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="px-3 py-2 text-right font-semibold whitespace-nowrap text-gray-700">
                                                            <?php
                                                                $mapKey2  = ($d->kendaraan_id ?? 0) . '_' . ($part->category_id ?? 0);
                                                                $lr2      = $categoryLimitsMap->get($mapKey2);
                                                                $mel2     = $lr2 && $lr2->limit_price && $part->biaya > $lr2->limit_price;
                                                            ?>
                                                            Rp <?php echo e(number_format($part->biaya, 0, ',', '.')); ?>

                                                            <?php if($mel2): ?>
                                                                <span class="inline-flex items-center gap-0.5 ml-1 bg-red-100 text-red-600 text-[10px] font-bold px-1.5 py-0.5 rounded-md" title="Melebihi batas harga kategori"><i class="fa fa-triangle-exclamation text-[9px]"></i> Limit</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        
                                                        <td class="px-3 py-2 text-center whitespace-nowrap" onclick="event.stopPropagation()">
                                                            <?php if($part->status === 'aktif' && in_array(auth()->user()->role, ['superadmin', 'operasi'])): ?>
                                                                <form action="<?php echo e(route('service-parts.update-status', $part->id)); ?>" method="POST" onsubmit="return confirm('Tandai part ini sebagai Terpasang?')" class="inline">
                                                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                                    <input type="hidden" name="status" value="Terpasang">
                                                                    <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold bg-emerald-100 text-emerald-700 hover:bg-emerald-200 transition-colors">
                                                                        <i class="fa fa-wrench text-[9px]"></i> Pasang
                                                                    </button>
                                                                </form>
                                                            <?php elseif($part->persetujuan === 'Disetujui' && $part->status === 'tidak_aktif'): ?>
                                                                <form action="<?php echo e(route('service-parts.update-status', $part->id)); ?>" method="POST" onsubmit="return confirm('Tandai part ini sebagai Terpasang?')" class="inline">
                                                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                                    <input type="hidden" name="status" value="Terpasang">
                                                                    <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold bg-emerald-100 text-emerald-700 hover:bg-emerald-200 transition-colors">
                                                                        <i class="fa fa-wrench text-[9px]"></i> Terpasang
                                                                    </button>
                                                                </form>
                                                            <?php elseif($part->persetujuan === 'Pending' && auth()->user()->role === 'superadmin' && $part->status !== 'tidak_aktif'): ?>
                                                                <div class="flex items-center justify-center gap-1">
                                                                    <form action="<?php echo e(route('service-parts.approve', $part->id)); ?>" method="POST" class="inline">
                                                                        <?php echo csrf_field(); ?>
                                                                        <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold bg-emerald-100 text-emerald-700 hover:bg-emerald-200 transition-colors">
                                                                            <i class="fa fa-check text-[9px]"></i> Setuju
                                                                        </button>
                                                                    </form>
                                                                    <form action="<?php echo e(route('service-parts.reject', $part->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Yakin tolak part ini?')">
                                                                        <?php echo csrf_field(); ?>
                                                                        <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-700 hover:bg-red-200 transition-colors">
                                                                            <i class="fa fa-times text-[9px]"></i> Tolak
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            <?php else: ?>
                                                                <?php if($part->persetujuan === 'Ditolak Pembayaran' && $d->pembayaran_id): ?>
                                                                    <a href="<?php echo e(route('pembayaran.rejected-items', $d->pembayaran_id)); ?>"
                                                                        class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold bg-amber-100 text-amber-700 hover:bg-amber-200 transition-colors">
                                                                        <i class="fa fa-rotate-right text-[9px]"></i> Ajukan Ulang
                                                                    </a>
                                                                <?php elseif($part->persetujuan === 'Ditolak' && $d->pembayaran_id): ?>
                                                                    <a href="<?php echo e(route('service-history.index', ['highlight_pembayaran' => $d->pembayaran_id])); ?>"
                                                                        class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold bg-amber-100 text-amber-700 hover:bg-amber-200 transition-colors">
                                                                        <i class="fa fa-rotate-right text-[9px]"></i> Ajukan Ulang
                                                                    </a>
                                                                <?php else: ?>
                                                                    <span class="text-xs text-gray-300">—</span>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                    <tr>
                                                        <td colspan="20" class="px-3 py-3 text-center text-xs text-gray-400">Belum ada part aktif</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                            <tfoot>
                                                <tr class="bg-slate-100 border-t border-slate-200">
                                                    <td colspan="18" class="px-3 py-2 text-right text-xs font-semibold text-gray-700">Total Biaya Parts Aktif:</td>
                                                    <td colspan="2" class="px-3 py-2 text-right text-xs font-bold text-gray-800">
                                                        Rp <?php echo e(number_format($partsAktif->sum('biaya'), 0, ',', '.')); ?>

                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>

                                        
                                        <?php if($partsDiganti->count() > 0): ?>
                                            <div class="border-t border-slate-200">
                                                
                                                <button type="button"
                                                    onclick="toggleRiwayat('riwayat-<?php echo e($d->id); ?>')"
                                                    class="w-full flex items-center justify-between px-4 py-2.5 bg-gray-50 hover:bg-gray-100 transition-colors text-left">
                                                    <span class="flex items-center gap-2 text-xs font-semibold text-gray-500">
                                                        <i class="fa fa-history text-gray-400"></i>
                                                        Riwayat Part Diganti
                                                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-gray-200 text-gray-600 text-[10px] font-bold"><?php echo e($partsDiganti->count()); ?></span>
                                                    </span>
                                                    <i id="icon-riwayat-<?php echo e($d->id); ?>" class="fa fa-chevron-down text-gray-400 text-xs transition-transform duration-200"></i>
                                                </button>

                                                
                                                <div id="riwayat-<?php echo e($d->id); ?>" style="display:none;">
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-gray-100 text-gray-400">
                                                                <th class="text-left px-3 py-2 font-semibold">Part</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Kategori</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Supplier</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Posisi</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Tgl Pasang</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Tgl Diganti</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Interval</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Tgl Limit</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Keterangan Limit</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Lampiran</th>
                                                                <th class="text-left px-3 py-2 font-semibold">Bukti Bayar</th>
                                                                <th class="text-right px-3 py-2 font-semibold">Biaya</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $__currentLoopData = $partsDiganti; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr class="border-t border-gray-100 bg-gray-50">
                                                                    <td class="px-3 py-2 text-gray-400 line-through">
                                                                        <?php echo e($part->nama_part); ?>

                                                                        <span class="ml-1 no-underline text-[10px] bg-gray-200 text-gray-500 px-1 py-0.5 rounded" style="text-decoration:none !important">
                                                                            <i class="fa fa-exchange-alt"></i> Diganti
                                                                        </span>
                                                                    </td>
                                                                    <td class="px-3 py-2 text-gray-400"><?php echo e($part->category?->nama ?? '—'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-400"><?php echo e($part->supplier?->nama_supplier ?? '—'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-400"><?php echo e($part->posisi ?: '—'); ?></td>
                                                                    <td class="px-3 py-2 whitespace-nowrap text-gray-400">
                                                                        <?php echo e($part->tgl_pasang ? \Carbon\Carbon::parse($part->tgl_pasang)->format('d M Y') : '—'); ?>

                                                                    </td>
                                                                    <td class="px-3 py-2 whitespace-nowrap text-gray-400">
                                                                        <?php echo e($part->replaced_at ? $part->replaced_at->format('d M Y') : '—'); ?>

                                                                    </td>
                                                                    <td class="px-3 py-2 whitespace-nowrap text-gray-400">
                                                                        <?php echo e($part->interval_nilai); ?> <?php echo e($part->interval_satuan); ?>

                                                                    </td>
                                                                    <td class="px-3 py-2 whitespace-nowrap text-gray-400">
                                                                        <?php echo e($part->tanggal_limit ? \Carbon\Carbon::parse($part->tanggal_limit)->format('d M Y') : '—'); ?>

                                                                    </td>
                                                                    <td class="px-3 py-2 text-gray-400"><?php echo e($part->keterangan_limit ?: '—'); ?></td>
                                                                    <td class="px-3 py-2">
                                                                        <?php $buktiRw = is_string($part->bukti) ? json_decode($part->bukti, true) : $part->bukti; ?>
                                                                        <?php if($buktiRw && count($buktiRw) > 0): ?>
                                                                            <div class="flex flex-col gap-1">
                                                                                <?php $__currentLoopData = $buktiRw; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                    <a href="<?php echo e(asset($file['path'] ?? '')); ?>" target="_blank" class="inline-flex items-center gap-1 text-xs text-gray-400 hover:text-blue-600 hover:underline truncate max-w-[140px]">
                                                                                        <i class="fa fa-paperclip text-[9px] flex-shrink-0"></i>
                                                                                        <span class="truncate"><?php echo e($file['name'] ?? basename($file['path'] ?? '')); ?></span>
                                                                                    </a>
                                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                            </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                        
                                                                       
                                                                    
                                                                    <td class="px-3 py-2">
                                                                        <?php
                                                                            $buktiBayarRw = is_string($part->bukti_pembayaran) ? json_decode($part->bukti_pembayaran, true) : $part->bukti_pembayaran;
                                                                        ?>
                                                                        <?php if($buktiBayarRw && count($buktiBayarRw) > 0): ?>
                                                                            <div class="flex flex-col gap-1">
                                                                                <?php $__currentLoopData = $buktiBayarRw; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                    <?php
                                                                                        $fp  = $file['path'] ?? '';
                                                                                        $fu  = str_starts_with($fp, 'pembayaran/') ? \Illuminate\Support\Facades\Storage::url($fp) : asset($fp);
                                                                                        $rn  = $file['original_name'] ?? $file['name'] ?? basename($fp);
                                                                                        $fn  = preg_replace('/^\d+_\d+_/', '', $rn) ?: $rn;
                                                                                    ?>
                                                                                    <a href="<?php echo e($fu); ?>" target="_blank" class="inline-flex items-center gap-1 text-xs text-gray-400 hover:text-emerald-600 hover:underline truncate max-w-[140px]" title="<?php echo e($fn); ?>">
                                                                                        <i class="fa fa-receipt text-[9px] flex-shrink-0"></i>
                                                                                        <span class="truncate"><?php echo e($fn); ?></span>
                                                                                    </a>
                                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                            </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td class="px-3 py-2 text-right font-semibold whitespace-nowrap text-gray-400">
                                                                        Rp <?php echo e(number_format($part->biaya, 0, ',', '.')); ?>

                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    
                                    <div class="mt-3 flex flex-wrap gap-2 text-xs text-gray-500">
                                        <?php if($d->bukti_pembayaran): ?>
                                            <button type="button"
                                                onclick="openSlideshow([{path:'<?php echo e(asset($d->bukti_pembayaran)); ?>', name:'Lampiran'}], 0)"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg font-medium bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                                <i class="bi bi-image"></i> Lampiran
                                            </button>
                                        <?php endif; ?>
                                        <?php if($d->attachments->isNotEmpty()): ?>
                                            <?php
                                                $shAtts = $d->attachments->map(fn($a) => ['path' => asset($a->file_path), 'name' => $a->file_name])->values()->toArray();
                                            ?>
                                            <button type="button"
                                                onclick="openSlideshow(JSON.parse(this.dataset.imgs),0)"
                                                data-imgs="<?php echo json_encode($shAtts, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES); ?>"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg font-medium bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                                <i class="bi bi-images"></i> Lampiran (<?php echo e($d->attachments->count()); ?>)
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4 text-xs text-gray-400">
                                        <i class="fa fa-cogs text-gray-300 text-2xl mb-2 block"></i>
                                        Belum ada data part untuk service ini
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center">
                                        <i class="fa fa-screwdriver-wrench text-2xl text-gray-300"></i>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada data Service History</p>
                                    <a href="<?php echo e(route('service-history.create')); ?>"
                                        class="text-xs text-blue-600 hover:underline">Tambah service pertama</a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-gray-100">
            <?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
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
<?php endif; ?>
        </div>
    </div>
</div>


<div id="modalStatus" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden">
        <div class="px-6 pt-6 pb-4 flex items-center gap-4">
            <div id="msvc-icon" class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0 text-xl bg-blue-100 text-blue-600">
                <i class="fa fa-gear"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-800">Ubah Status Service</h2>
                <p id="msvc-desc" class="text-xs text-gray-400 mt-0.5"></p>
            </div>
        </div>
        <div class="px-6 pb-2 space-y-2">
            <label class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer hover:border-amber-200 hover:bg-amber-50 has-[:checked]:border-amber-400 has-[:checked]:bg-amber-50">
                <input type="radio" name="msvc_status" value="proses" class="hidden">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                    <i class="fa fa-clock text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Proses</p>
                    <p class="text-xs text-gray-400">Service sedang berjalan</p>
                </div>
            </label>
            <label class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer hover:border-emerald-200 hover:bg-emerald-50 has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50">
                <input type="radio" name="msvc_status" value="selesai" class="hidden">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <i class="fa fa-check-circle text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Selesai</p>
                    <p class="text-xs text-gray-400">Service telah diselesaikan</p>
                </div>
            </label>
        </div>
        <div class="px-6 py-4 flex gap-3">
            <button onclick="closeStatusModal()" class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-xl hover:bg-gray-50">Batal</button>
            <button onclick="submitStatus()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl flex items-center justify-center gap-2">
                <i class="fa fa-check text-xs"></i> Simpan
            </button>
        </div>
    </div>
</div>


<div id="modalApproval" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden">
        <div class="px-6 pt-6 pb-4 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0 text-xl">
                <i class="fa fa-paper-plane"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-800">Approval Request Part</h2>
                <p class="text-xs text-gray-400 mt-0.5">Pilih tindakan untuk request ini</p>
            </div>
        </div>

        
        <div class="px-6 pb-2 space-y-2">
            <p class="text-xs font-semibold text-gray-600 mb-2">Jika disetujui, set status service:</p>
            <label class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer hover:border-amber-200 hover:bg-amber-50 has-[:checked]:border-amber-400 has-[:checked]:bg-amber-50">
                <input type="radio" name="approval_status_service" value="proses" class="hidden">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                    <i class="fa fa-clock text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Proses</p>
                    <p class="text-xs text-gray-400">Service sedang berjalan</p>
                </div>
            </label>
            <label class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer hover:border-emerald-200 hover:bg-emerald-50 has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50">
                <input type="radio" name="approval_status_service" value="selesai" class="hidden">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <i class="fa fa-check-circle text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Selesai</p>
                    <p class="text-xs text-gray-400">Service telah diselesaikan</p>
                </div>
            </label>
        </div>

        <div class="px-6 py-4 flex gap-2">
            <button onclick="closeApprovalModal()" class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-xl hover:bg-gray-50">Batal</button>
            <button onclick="submitReject()" class="flex-1 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2.5 rounded-xl flex items-center justify-center gap-1">
                <i class="fa fa-times text-xs"></i> Tolak
            </button>
            <button onclick="submitApprove()" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2.5 rounded-xl flex items-center justify-center gap-1">
                <i class="fa fa-check text-xs"></i> Setuju
            </button>
        </div>
    </div>
</div>


<?php if(session('success') || session('error') || session('warning_jumlah') || $errors->any()): ?>
<div id="alertOverlay" class="fixed inset-0 z-[9999] flex items-start justify-center pt-6"
    style="background:rgba(0,0,0,0.18);opacity:0;transition:opacity 0.2s;pointer-events:none">
    <div id="alertBox" class="bg-white rounded-xl shadow-xl border border-gray-100 px-5 py-4 flex items-start gap-3 w-full max-w-md mx-4"
        style="transform:translateY(-16px);transition:transform 0.25s">
        <?php if(session('success') && session('warning_jumlah')): ?>
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0 text-amber-500 text-xl"><i class="fa fa-triangle-exclamation"></i></div>
            <div class="flex-1"><p class="text-sm font-bold text-gray-800">Sebagian Berhasil</p><p class="text-xs text-gray-500 mt-0.5"><?php echo e(session('success')); ?></p><p class="text-xs text-amber-600 mt-1"><?php echo e(session('warning_jumlah')); ?></p></div>
        <?php elseif(session('success')): ?>
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0 text-green-600 text-xl"><i class="fa fa-check-circle"></i></div>
            <div class="flex-1"><p class="text-sm font-bold text-gray-800">Berhasil!</p><p class="text-xs text-gray-500 mt-0.5"><?php echo e(session('success')); ?></p></div>
        <?php elseif(session('error')): ?>
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl"><i class="fa fa-exclamation-circle"></i></div>
            <div class="flex-1"><p class="text-sm font-bold text-gray-800">Error!</p><p class="text-xs text-gray-500 mt-0.5"><?php echo e(session('error')); ?></p></div>
        <?php elseif(session('warning_jumlah')): ?>
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0 text-amber-500 text-xl"><i class="fa fa-triangle-exclamation"></i></div>
            <div class="flex-1"><p class="text-sm font-bold text-gray-800">Peringatan</p><p class="text-xs text-gray-500 mt-0.5"><?php echo e(session('warning_jumlah')); ?></p></div>
        <?php else: ?>
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl"><i class="fa fa-exclamation-circle"></i></div>
            <div class="flex-1"><p class="text-sm font-bold text-gray-800">Validasi Error!</p><ul class="text-xs text-gray-500 mt-0.5 list-disc ml-4"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>
        <button onclick="closeAlert()" class="text-gray-400 hover:text-gray-600 text-lg"><i class="fa fa-times"></i></button>
    </div>
</div>
<?php endif; ?>

<style>
@keyframes slideUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
</style>

<script>
// Expandable rows
function togglePartsRow(rowId, headerTr) {
    const row    = document.getElementById(rowId);
    const id     = rowId.replace('parts-row-', '');
    const ch     = document.getElementById('chevron-' + id);
    const isOpen = row.style.display !== 'none';

    row.style.display  = isOpen ? 'none' : '';
    if (ch) ch.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(90deg)';
}

function toggleRiwayat(riwayatId) {
    const el   = document.getElementById(riwayatId);
    const icon = document.getElementById('icon-' + riwayatId);
    if (!el) return;
    const isOpen = el.style.display !== 'none';
    el.style.display = isOpen ? 'none' : '';
    if (icon) icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}

function expandAllRows() {
    document.querySelectorAll('[id^="parts-row-"]').forEach(row => {
        row.style.display = '';
        const id = row.id.replace('parts-row-', '');
        const ch = document.getElementById('chevron-' + id);
        if (ch) ch.style.transform = 'rotate(90deg)';
    });
}

function collapseAllRows() {
    document.querySelectorAll('[id^="parts-row-"]').forEach(row => {
        row.style.display = 'none';
        const id = row.id.replace('parts-row-', '');
        const ch = document.getElementById('chevron-' + id);
        if (ch) ch.style.transform = 'rotate(0deg)';
    });
}

// Status modal
let _statusId = null;
function ubahStatus(id, current) {
    if (current === 'limit') return; // status limit hanya diubah oleh sistem
    _statusId = id;
    document.getElementById('msvc-desc').textContent = 'Status saat ini: ' + (current === 'proses' ? 'Proses' : 'Selesai');
    document.querySelectorAll('input[name="msvc_status"]').forEach(r => r.checked = r.value === current);
    const m = document.getElementById('modalStatus');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeStatusModal() {
    const m = document.getElementById('modalStatus');
    m.classList.add('hidden'); m.classList.remove('flex');
}
function submitStatus() {
    const sel = document.querySelector('input[name="msvc_status"]:checked');
    if (!sel) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/service-history/' + _statusId + '/status';
    form.innerHTML = '<input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">'
        + '<input type="hidden" name="_method" value="PUT">'
        + '<input type="hidden" name="status" value="' + sel.value + '">';
    document.body.appendChild(form);
    form.submit();
}
document.getElementById('modalStatus').addEventListener('click', e => { if (e.target === document.getElementById('modalStatus')) closeStatusModal(); });

// Toggle Part Detail (Keterangan & Bukti)
function togglePartDetail(partId) {
    const detailRow = document.getElementById('detail-' + partId);
    const icon = document.getElementById('icon-' + partId);
    
    if (detailRow.classList.contains('hidden')) {
        detailRow.classList.remove('hidden');
        if (icon) icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
    } else {
        detailRow.classList.add('hidden');
        if (icon) icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
    }
}

// Approval Modal
let _approvalId = null;

function openApprovalModal(id) {
    _approvalId = id;
    document.querySelectorAll('input[name="approval_status_service"]').forEach(r => r.checked = false);
    const m = document.getElementById('modalApproval');
    m.classList.remove('hidden'); m.classList.add('flex');
}

// Alias untuk tombol approve dari expandable row (baris part)
function openPartApprovalModal(id) {
    openApprovalModal(id);
}

// Alias untuk tombol tolak dari expandable row (baris part)
function submitPartReject(id) {
    _approvalId = id;
    submitReject();
}

function closeApprovalModal() {
    const m = document.getElementById('modalApproval');
    m.classList.add('hidden'); m.classList.remove('flex');
}

function submitApprove() {
    const sel = document.querySelector('input[name="approval_status_service"]:checked');
    if (!sel) {
        alert('Pilih status service terlebih dahulu.');
        return;
    }
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/service-history/${_approvalId}/approve`;
    form.innerHTML = `<input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                      <input type="hidden" name="status" value="${sel.value}">`;
    document.body.appendChild(form);
    form.submit();
}

function submitReject() {
    if (!confirm('Yakin ingin menolak request ini?')) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/service-history/${_approvalId}/reject`;
    form.innerHTML = `<input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">`;
    document.body.appendChild(form);
    form.submit();
}

document.getElementById('modalApproval').addEventListener('click', e => {
    if (e.target === document.getElementById('modalApproval')) closeApprovalModal();
});

// Delete Part Bukti
function deletePartBukti(partId, filePath) {
    if (!confirm('Hapus file bukti ini?')) return;
    
    fetch(`/admin/service-parts/${partId}/bukti`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        body: JSON.stringify({ file_path: filePath })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Gagal menghapus file: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan saat menghapus file');
    });
}

// Alert
(function() {
    const overlay = document.getElementById('alertOverlay');
    const box = document.getElementById('alertBox');
    if (!overlay) return;
    setTimeout(() => { overlay.style.opacity='1'; overlay.style.pointerEvents='auto'; box.style.transform='translateY(0)'; }, 80);
    const timer = setTimeout(closeAlert, 4500);
    overlay.addEventListener('click', e => { if (e.target===overlay) closeAlert(); });
    function closeAlert() { clearTimeout(timer); overlay.style.opacity='0'; overlay.style.pointerEvents='none'; box.style.transform='translateY(-16px)'; }
    window.closeAlert = closeAlert;
})();
</script>


<div id="modal-part-status"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h3 class="font-bold text-gray-800 text-base">Ubah Status Part</h3>
                <p id="mps-current" class="text-xs text-gray-400 mt-0.5"></p>
            </div>
            <button onclick="closeModalPartStatus()"
                class="p-1.5 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="px-6 py-5 space-y-3">
            
            <label id="mps-opt-proses"
                class="flex items-start gap-3 p-3 rounded-xl border-2 cursor-pointer transition-all select-none border-gray-200 hover:border-amber-300 hover:bg-amber-50">
                <input type="radio" name="mps_status" value="Proses" class="hidden">
                <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fa fa-clock text-amber-600"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Proses</p>
                    <p class="text-xs text-gray-400">Service sedang berjalan</p>
                </div>
            </label>
            
            <label id="mps-opt-terpasang"
                class="flex items-start gap-3 p-3 rounded-xl border-2 cursor-pointer transition-all select-none border-gray-200 hover:border-emerald-300 hover:bg-emerald-50">
                <input type="radio" name="mps_status" value="Terpasang" class="hidden">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fa fa-check text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">Selesai (Terpasang)</p>
                    <p class="text-xs text-gray-400">Part sudah terpasang</p>
                </div>
            </label>
        </div>
        <div class="flex justify-end gap-2 px-6 pb-5">
            <button type="button" onclick="closeModalPartStatus()"
                class="px-4 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                Batal
            </button>
            <button type="button" onclick="submitPartStatus()"
                class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors">
                <i class="fa fa-floppy-disk text-xs mr-1"></i> Simpan
            </button>
        </div>
    </div>
</div>

<script>
// ── Modal Edit Status Part ─────────────────────────────────────────────────
var _mpsPartId = null;

function openModalPartStatus(partId, currentStatus) {
    _mpsPartId = partId;
    document.getElementById('mps-current').textContent = 'Status saat ini: ' + currentStatus;

    // Untuk status tidak_aktif, hanya tampilkan opsi Terpasang
    var isNotAktif = currentStatus === 'tidak_aktif';
    var optProses    = document.getElementById('mps-opt-proses');
    var optTerpasang = document.getElementById('mps-opt-terpasang');

    if (isNotAktif) {
        // Sembunyikan opsi Proses, hanya bisa Terpasang
        if (optProses) optProses.style.display = 'none';
    } else {
        if (optProses) optProses.style.display = '';
    }

    // Highlight opsi aktif
    var labels = { 'Proses': 'mps-opt-proses', 'Terpasang': 'mps-opt-terpasang' };
    Object.keys(labels).forEach(function(val) {
        var lbl = document.getElementById(labels[val]);
        var radio = lbl.querySelector('input[type="radio"]');
        radio.checked = (val === currentStatus);
        if (val === currentStatus) {
            lbl.classList.add('border-blue-500', 'bg-blue-50');
            lbl.classList.remove('border-gray-200');
        } else {
            lbl.classList.remove('border-blue-500', 'bg-blue-50');
            lbl.classList.add('border-gray-200');
        }
    });

    // Click label → highlight
    document.querySelectorAll('input[name="mps_status"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('input[name="mps_status"]').forEach(function(r) {
                var l = r.closest('label');
                if (r.checked) {
                    l.classList.add('border-blue-500', 'bg-blue-50');
                    l.classList.remove('border-gray-200');
                } else {
                    l.classList.remove('border-blue-500', 'bg-blue-50');
                    l.classList.add('border-gray-200');
                }
            });
        });
    });

    var m = document.getElementById('modal-part-status');
    m.classList.remove('hidden'); m.classList.add('flex');
}

function closeModalPartStatus() {
    var m = document.getElementById('modal-part-status');
    m.classList.add('hidden'); m.classList.remove('flex');
    _mpsPartId = null;
}

function submitPartStatus() {
    var sel = document.querySelector('input[name="mps_status"]:checked');
    if (!sel || !_mpsPartId) return;

    var form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/service-parts/' + _mpsPartId + '/status';

    var csrf = document.createElement('input');
    csrf.type = 'hidden'; csrf.name = '_token';
    csrf.value = '<?php echo e(csrf_token()); ?>';
    form.appendChild(csrf);

    var method = document.createElement('input');
    method.type = 'hidden'; method.name = '_method'; method.value = 'PUT';
    form.appendChild(method);

    var status = document.createElement('input');
    status.type = 'hidden'; status.name = 'status'; status.value = sel.value;
    form.appendChild(status);

    document.body.appendChild(form);
    form.submit();
}

// Tutup modal saat klik backdrop
document.getElementById('modal-part-status').addEventListener('click', function(e) {
    if (e.target === this) closeModalPartStatus();
});

// ========================================
// CHART INITIALIZATION
// ========================================
const chartManager = new ChartManager();

document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts with default filter (month)
    initServiceHistoryCharts({ filter_type: 'month' });
    
    // Listen for filter changes
    document.addEventListener('chartFilterChange', function(e) {
        if (e.detail.filterId === 'serviceHistoryChartFilter') {
            const filters = {
                filter_type: e.detail.filterType,
                start_date: e.detail.startDate,
                end_date: e.detail.endDate,
                category_id: e.detail.categoryId ?? ''
            };
            updateServiceHistoryCharts(filters);
        }
    });
});

async function initServiceHistoryCharts(filters) {
    try {
        await chartManager.initChartsFromAPI('service-history', {
            pie: 'serviceHistoryPieChart',
            bar: 'serviceHistoryBarChart',
            line: 'serviceHistoryLineChart'
        }, filters, { accentLine: true });
    } catch (error) {
        console.error('Error loading service history charts:', error);
    }
}

async function updateServiceHistoryCharts(filters) {
    try {
        const isScrollable = filters.filter_type === 'custom';
        const barOptions  = { scrollable: isScrollable, accentLine: true };
        const lineOptions = { scrollable: isScrollable };
        await chartManager.updateChartsFromAPI('service-history', {
            pie: 'serviceHistoryPieChart',
            bar: 'serviceHistoryBarChart',
            line: 'serviceHistoryLineChart'
        }, filters, barOptions, lineOptions);
    } catch (error) {
        console.error('Error updating service history charts:', error);
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// AJAX: Cek status limit untuk semua part Terpasang yang punya limit rule
// Dijalankan saat halaman selesai load — 1 request global, show/hide tombol
// ─────────────────────────────────────────────────────────────────────────────

// Store AJAX result agar bisa dipakai saat tombol diklik
var _limitStatusMap = {};

document.addEventListener('DOMContentLoaded', function() {
    // Kumpulkan semua part_id dari tombol ganti-limit
    var buttons = document.querySelectorAll('button.btn-ganti-limit[data-part-id]');
    if (!buttons.length) return;

    var partIds = Array.from(buttons).map(function(btn) {
        return parseInt(btn.dataset.partId);
    }).filter(Boolean);

    if (!partIds.length) return;

    // Kirim 1 AJAX request
    fetch('/admin/service-history/check-limit-status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ part_ids: partIds })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        _limitStatusMap = data;

        // Per part: show/hide tombol berdasarkan ada_tercapai
        Object.keys(data).forEach(function(partId) {
            var info = data[partId];
            var btn  = document.getElementById('btn-ganti-limit-' + partId);
            if (!btn) return;

            if (info.has_limit && info.ada_tercapai) {
                btn.classList.remove('hidden');
            } else {
                btn.classList.add('hidden');
            }
        });
    })
    .catch(function(err) {
        console.warn('checkLimitStatus gagal:', err);
        // Fallback: sembunyikan semua tombol (tidak tampilkan jika AJAX gagal)
    });
});

/**
 * Dipanggil saat tombol Ganti Limit diklik.
 * Gunakan data dari AJAX response jika ada, fallback ke data-* attribute.
 */
function _triggerGantiLimit(partId) {
    var btn  = document.getElementById('btn-ganti-limit-' + partId);
    var info = _limitStatusMap[partId];

    if (info && info.has_limit) {
        // Gunakan data lengkap dari AJAX
        // Input pre-fill pakai sisa (sisa_km, sisa_price, sisa_jumlah)
        // Label info di bawah input pakai nilai asli kategori (limit_km, limit_price, limit_jumlah)
        openModalGantiLimitFromAjax({
            limit_id:                info.limit_id,
            kategori_nama:           info.kategori_nama,
            // Input: nilai sisa (null → kosong)
            input_km:                info.sisa_km,
            input_price:             info.sisa_price,
            input_jumlah:            info.sisa_jumlah,
            // Label info: nilai asli dari kategori
            limit_km:                info.limit_km,
            limit_price:             info.limit_price,
            limit_jumlah:            info.limit_jumlah,
            limit_nilai:             info.limit_nilai,
            limit_satuan:            info.limit_satuan,
            sisa_hari_interval:      info.sisa_hari_interval,
            tgl_awal_interval_fmt:   info.tgl_awal_interval_fmt,
            tgl_limit_interval_fmt:  info.tgl_limit_interval_fmt,
        });
    } else if (btn) {
        // Fallback: pakai data-* attribute dari Blade (tidak ada data sisa → pakai nilai asli)
        openModalGantiLimit(
            parseInt(btn.dataset.limitId),
            btn.dataset.kategori || '',
            parseInt(btn.dataset.limitKm)    || 0,
            parseInt(btn.dataset.limitPrice) || 0,
            parseInt(btn.dataset.limitJumlah)|| 0,
            parseInt(btn.dataset.limitNilai) || 0,
            btn.dataset.limitSatuan          || 'bulan'
        );
    }
}
</script>


<div id="modal-perpanjang-part"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 p-4 overflow-y-auto"
    style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl my-6" style="animation:slideUp .2s ease">

        
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-orange-100 flex items-center justify-center text-orange-600">
                        <i class="fa fa-rotate-right text-sm"></i>
                    </span>
                    Perpanjang / Ganti Part
                </h2>
                <p class="text-xs text-gray-500 mt-0.5 ml-10">Pengajuan akan dikirim ke PO untuk disetujui</p>
            </div>
            <button onclick="closeModalPerpanjangPart()"
                class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center transition-colors">
                <i class="fa fa-times text-sm"></i>
            </button>
        </div>

        
        <div class="px-6 pt-4 pb-2">
            <div class="flex items-center gap-3 px-4 py-3 bg-orange-50 border border-orange-100 rounded-xl">
                <div class="w-8 h-8 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-car text-orange-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800" id="mpp-kendaraan-label">-</p>
                    <p class="text-xs text-orange-600 mt-0.5" id="mpp-part-label">-</p>
                </div>
            </div>
        </div>

        
        <form id="form-perpanjang-part" method="POST" enctype="multipart/form-data"
              action="/admin/service-history/perpanjang-part/0">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="replace_part_id" id="mpp-replace-part-id" value="">
            <input type="hidden" name="kendaraan_id" id="mpp-kendaraan-id" value="">

            <div class="px-6 py-4 space-y-4">

                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Nama Part <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_part" id="mpp-nama-part" required
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 focus:border-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Kategori
                            <span class="text-[10px] font-normal text-gray-400 ml-1">(tidak dapat diubah)</span>
                        </label>
                        <input type="text" id="mpp-category-display" readonly
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                        <input type="hidden" name="category_id" id="mpp-category-id">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Posisi
                            <span class="text-[10px] font-normal text-gray-400 ml-1">(tidak dapat diubah)</span>
                        </label>
                        <input type="text" id="mpp-posisi-display" readonly
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                        <input type="hidden" name="posisi" id="mpp-posisi">
                    </div>
                </div>

                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Tgl Pasang Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tgl_pasang" id="mpp-tgl-pasang" required
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 focus:border-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">KM Pasang</label>
                        <input type="number" name="kilometer_pasang" id="mpp-km-pasang" min="0"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 focus:border-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Interval
                            <span class="text-[10px] font-normal text-gray-400 ml-1">(tidak dapat diubah)</span>
                        </label>
                        <div class="flex gap-2">
                            <input type="number" name="interval_nilai" id="mpp-interval-nilai" required min="1"
                                readonly
                                class="w-20 border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                            <select name="interval_satuan" id="mpp-interval-satuan"
                                disabled
                                class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                                <option value="hari">Hari</option>
                                <option value="minggu">Minggu</option>
                                <option value="bulan" selected>Bulan</option>
                                <option value="tahun">Tahun</option>
                            </select>
                            
                            <input type="hidden" name="interval_satuan" id="mpp-interval-satuan-hidden">
                        </div>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Biaya (Rp)</label>
                        <input type="number" name="biaya" id="mpp-biaya" min="0"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 focus:border-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Part Number</label>
                        <input type="text" name="part_number" id="mpp-part-number"
                            placeholder="opsional"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 focus:border-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Serial Number</label>
                        <input type="text" name="serial_number" id="mpp-serial-number"
                            placeholder="SN part baru"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 focus:border-orange-400">
                    </div>
                </div>

                
                <div class="border border-dashed border-orange-200 rounded-xl p-3 bg-orange-50/40 space-y-3">
                    <p class="text-[10px] font-semibold text-orange-600 uppercase tracking-wide flex items-center gap-1.5">
                        <i class="fa fa-university text-[10px]"></i> Info Pembayaran
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Rekening</label>
                            <input type="text" name="nama_rekening" id="mpp-nama-rekening" placeholder="cth: Budi Santoso"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 bg-white">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Bank</label>
                            <input type="text" name="nama_bank" id="mpp-nama-bank" placeholder="cth: BCA, Mandiri..."
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 bg-white">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-500 mb-1 block">No. Rekening</label>
                            <input type="text" name="no_rekening" id="mpp-no-rekening" placeholder="cth: 1234567890"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 bg-white">
                        </div>
                    </div>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Supplier / Bengkel <span class="text-gray-400 text-[10px] font-normal">(opsional)</span>
                    </label>
                    <select name="supplier_id" id="mpp-supplier-id"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-100 focus:border-orange-400">
                        <option value="">-- Pilih Supplier --</option>
                        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sup->id); ?>"><?php echo e($sup->nama_supplier); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Lampiran <span class="text-red-500">*</span>
                        <span class="text-[10px] font-normal text-gray-400 ml-1">(nota bengkel, foto, dll)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer border border-dashed border-orange-300 hover:border-orange-400 bg-gray-50 hover:bg-orange-50/40 rounded-lg px-3 py-2.5 transition-colors group">
                        <i class="fa fa-paperclip text-orange-400 group-hover:text-orange-500 text-sm"></i>
                        <span class="text-xs text-gray-500 group-hover:text-orange-600">Klik untuk pilih file...</span>
                        <input type="file" name="bukti[]" id="mpp-bukti" multiple
                            accept="image/*,video/mp4,video/mov"
                            onchange="updateMppBuktiList()"
                            class="hidden">
                    </label>
                    <p class="text-[10px] text-gray-400 mt-1">Format: JPG, PNG, MP4, MOV</p>
                    <div id="mpp-bukti-list" class="mt-2 space-y-1"></div>
                </div>

            </div>

            
            <div class="flex gap-3 px-6 py-4 border-t border-gray-100">
                <button type="button" onclick="closeModalPerpanjangPart()"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit" id="mpp-submit-btn"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors">
                    <i class="fa fa-paper-plane text-sm"></i> Ajukan ke PO
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ── Modal Perpanjang Part ──────────────────────────────────────────────────
function openModalPerpanjangPart(partId, namaPart, categoryNama, categoryId, posisi, intervalNilai, intervalSatuan, biaya, kendaraanId, kendaraanLabel, kmSekarang, partNumber, serialNumber, namaRekening, namaBank, noRekening, supplierId) {
    document.getElementById('mpp-kendaraan-label').textContent = kendaraanLabel;
    document.getElementById('mpp-part-label').textContent      = namaPart + (posisi ? ' — ' + posisi : '');

    // Form action
    document.getElementById('form-perpanjang-part').action = '/admin/service-history/perpanjang-part/' + partId;

    // Hidden fields
    document.getElementById('mpp-replace-part-id').value = partId;
    document.getElementById('mpp-kendaraan-id').value    = kendaraanId;

    // Pre-fill fields dari data part lama (sementara, akan diupdate oleh fetch limit rule)
    document.getElementById('mpp-nama-part').value        = namaPart;
    document.getElementById('mpp-category-display').value = categoryNama || '-';
    document.getElementById('mpp-category-id').value      = categoryId || '';
    document.getElementById('mpp-posisi-display').value   = posisi || '-';
    document.getElementById('mpp-posisi').value           = posisi || '';
    document.getElementById('mpp-biaya').value            = biaya || 0;
    document.getElementById('mpp-km-pasang').value        = kmSekarang || '';
    document.getElementById('mpp-part-number').value      = partNumber || '';
    document.getElementById('mpp-serial-number').value    = serialNumber || '';
    // Info pembayaran dari part lama
    document.getElementById('mpp-nama-rekening').value    = namaRekening || '';
    document.getElementById('mpp-nama-bank').value        = namaBank || '';
    document.getElementById('mpp-no-rekening').value      = noRekening || '';
    // Supplier dari part lama
    var supSelect = document.getElementById('mpp-supplier-id');
    if (supSelect) {
        Array.from(supSelect.options).forEach(function(opt) {
            opt.selected = supplierId && opt.value == supplierId;
        });
    }

    // Set interval sementara dari data part lama (fallback)
    _mppSetInterval(intervalNilai || 12, intervalSatuan || 'bulan');

    // Tgl pasang = hari ini
    var today = new Date();
    var yyyy  = today.getFullYear();
    var mm    = String(today.getMonth() + 1).padStart(2, '0');
    var dd    = String(today.getDate()).padStart(2, '0');
    document.getElementById('mpp-tgl-pasang').value = yyyy + '-' + mm + '-' + dd;

    // Reset lampiran
    document.getElementById('mpp-bukti-list').innerHTML = '';

    // Fetch interval terbaru dari ServiceCategoryLimit
    if (kendaraanId && categoryId) {
        fetch('/admin/service-categories/limit-for?kendaraan_id=' + kendaraanId + '&category_id=' + categoryId, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.limit_nilai) {
                // Ada rule terbaru → pakai dari ServiceCategoryLimit
                _mppSetInterval(parseInt(data.limit_nilai), data.limit_satuan || 'bulan');
            }
            // Jika tidak ada rule, tetap pakai fallback dari part lama
        })
        .catch(function() { /* silent — tetap pakai fallback */ });
    }

    var m = document.getElementById('modal-perpanjang-part');
    m.classList.remove('hidden'); m.classList.add('flex');
}

/** Helper: set nilai interval ke semua field display/hidden di modal perpanjang */
function _mppSetInterval(nilai, satuan) {
    var labelMap = { hari: 'Hari', minggu: 'Minggu', bulan: 'Bulan', tahun: 'Tahun' };

    var nilaiEl  = document.getElementById('mpp-interval-nilai');
    var satEl    = document.getElementById('mpp-interval-satuan');
    var satHid   = document.getElementById('mpp-interval-satuan-hidden');

    if (nilaiEl) nilaiEl.value = nilai;
    if (satHid)  satHid.value  = satuan;
    if (satEl) {
        Array.from(satEl.options).forEach(function(opt) {
            opt.selected = opt.value === satuan;
        });
    }
}

function closeModalPerpanjangPart() {
    var modal = document.getElementById('modal-perpanjang-part');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function updateMppBuktiList() {
    var input  = document.getElementById('mpp-bukti');
    var listEl = document.getElementById('mpp-bukti-list');
    if (!input || !listEl) return;

    listEl.innerHTML = '';
    Array.from(input.files).forEach(function(file, idx) {
        var size = file.size < 1024 * 1024
            ? (file.size / 1024).toFixed(1) + ' KB'
            : (file.size / 1024 / 1024).toFixed(1) + ' MB';
        var isImg = file.type.startsWith('image/');
        var icon  = isImg ? '<i class="fa fa-image text-orange-400 text-xs w-4 text-center"></i>'
                          : '<i class="fa fa-film text-purple-400 text-xs w-4 text-center"></i>';
        var item = document.createElement('div');
        item.className = 'flex items-center gap-2 bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs';
        item.innerHTML = icon
            + '<span class="flex-1 truncate text-gray-700 font-medium">' + file.name + '</span>'
            + '<span class="text-gray-400 text-[10px]">' + size + '</span>';
        listEl.appendChild(item);
    });
}

// Submit dengan konfirmasi
document.getElementById('form-perpanjang-part').addEventListener('submit', function(e) {
    var bukti = document.getElementById('mpp-bukti');
    if (!bukti || bukti.files.length === 0) {
        e.preventDefault();
        alert('Lampiran wajib diisi.');
        return;
    }
    var btn = document.getElementById('mpp-submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin text-sm"></i> Mengirim...';
});

// Tutup saat klik backdrop
document.getElementById('modal-perpanjang-part').addEventListener('click', function(e) {
    if (e.target === this) closeModalPerpanjangPart();
});
</script>


<div id="modal-ganti-limit"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl mx-auto my-6">

        
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-violet-100 flex items-center justify-center text-violet-600 text-sm">
                        <i class="bi bi-speedometer2"></i>
                    </span>
                    Perbarui Limit
                </h3>
                <p id="ganti-limit-subtitle" class="text-xs text-gray-400 mt-0.5 ml-9"></p>
            </div>
            <button onclick="closeModalGantiLimit()"
                class="p-1.5 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
                <i class="fa fa-times"></i>
            </button>
        </div>

        
        <div id="gl-info-interval" class="mx-6 mt-4 hidden">
            <div class="flex items-start gap-2 px-4 py-3 bg-violet-50 border border-violet-100 rounded-xl text-xs text-violet-800">
                <i class="fa fa-calendar-alt mt-0.5 flex-shrink-0 text-violet-500"></i>
                <div>
                    <span class="font-semibold">Info Interval:</span>
                    Dihitung dari <span id="gl-info-tgl-awal" class="font-medium">—</span>
                    → batas: <span id="gl-info-tgl-limit" class="font-medium">—</span>
                </div>
            </div>
        </div>

        <form id="form-ganti-limit" method="POST" action="">
            <?php echo csrf_field(); ?>
            <div class="px-6 py-4 space-y-5">

                
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-sm font-medium text-gray-700">
                            Sisa Interval <span class="text-red-500">*</span>
                            <span class="text-[10px] font-normal text-gray-400 ml-1">(hari tersisa dari interval)</span>
                        </label>
                        
                        <button type="button" id="gl-btn-reset-interval"
                            onclick="gantiLimitResetInterval()"
                            class="inline-flex items-center gap-1 text-[10px] font-semibold px-2.5 py-1 rounded-lg bg-amber-100 text-amber-700 hover:bg-amber-200 border border-amber-200 transition-colors">
                            <i class="fa fa-rotate-right text-[9px]"></i> Reset Interval
                        </button>
                    </div>
                    
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input type="number" name="limit_nilai" id="ganti-limit-nilai"
                                min="1" step="1" required readonly
                                placeholder="—"
                                class="w-full border border-gray-200 rounded-xl px-3.5 pr-14 py-2.5 text-sm bg-gray-50 text-gray-600 cursor-not-allowed outline-none"
                                style="cursor:not-allowed">
                            <span id="gl-satuan-label" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-medium">hari</span>
                        </div>
                        <select name="limit_satuan" id="ganti-limit-satuan"
                            disabled
                            class="w-28 border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 text-gray-400 cursor-not-allowed outline-none">
                            <option value="hari">Hari</option>
                            <option value="minggu">Minggu</option>
                            <option value="bulan" selected>Bulan</option>
                            <option value="tahun">Tahun</option>
                        </select>
                        
                        <input type="hidden" name="limit_satuan" id="ganti-limit-satuan-hidden">
                    </div>
                    
                    <p id="gl-info-interval-label" class="text-xs text-gray-400 mt-1.5 hidden">
                        <i class="fa fa-info-circle text-[10px] mr-1"></i>
                        <span id="gl-info-interval-text"></span>
                    </p>
                    
                    <p id="gl-reset-info" class="text-[10px] text-amber-600 mt-1 hidden">
                        <i class="fa fa-triangle-exclamation text-[9px] mr-0.5"></i>
                        Mode reset aktif — masukkan interval baru dalam satuan yang dipilih.
                    </p>
                </div>

                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Limit KM</label>
                    <div class="relative">
                        <input type="number" name="limit_km" id="ganti-limit-km-input"
                            min="0" step="1" placeholder="kosongkan jika tidak ada"
                            class="w-full border border-gray-200 rounded-xl px-3.5 pr-12 py-2.5 text-sm focus:ring-2 focus:ring-violet-400 focus:border-transparent outline-none transition">
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-medium">km</span>
                    </div>
                    <p id="gl-info-km-label" class="text-xs text-gray-400 mt-1.5 hidden">
                        <i class="fa fa-info-circle text-[10px] mr-1"></i>
                        <span id="gl-info-km-text"></span>
                    </p>
                </div>

                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Batas Harga (Limit Price)</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-medium">Rp</span>
                        <input type="number" name="limit_price" id="ganti-limit-price-input"
                            min="0" step="1" placeholder="kosongkan jika tidak ada"
                            class="w-full border border-gray-200 rounded-xl pl-10 pr-3.5 py-2.5 text-sm focus:ring-2 focus:ring-violet-400 focus:border-transparent outline-none transition">
                    </div>
                    <p id="gl-info-price-label" class="text-xs text-gray-400 mt-1.5 hidden">
                        <i class="fa fa-info-circle text-[10px] mr-1"></i>
                        <span id="gl-info-price-text"></span>
                    </p>
                </div>

                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah Maksimal Part</label>
                    <div class="relative">
                        <input type="number" name="jumlah" id="ganti-limit-jumlah-input"
                            min="0" step="1" placeholder="kosongkan jika tidak ada"
                            class="w-full border border-gray-200 rounded-xl px-3.5 pr-12 py-2.5 text-sm focus:ring-2 focus:ring-violet-400 focus:border-transparent outline-none transition">
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-medium">pcs</span>
                    </div>
                    <p id="gl-info-jumlah-label" class="text-xs text-gray-400 mt-1.5 hidden">
                        <i class="fa fa-info-circle text-[10px] mr-1"></i>
                        <span id="gl-info-jumlah-text"></span>
                    </p>
                </div>

            </div>

            <div class="flex justify-end gap-2 px-6 py-4 border-t border-gray-100">
                <button type="button" onclick="closeModalGantiLimit()"
                    class="px-4 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-white bg-violet-600 rounded-xl hover:bg-violet-700 transition-colors">
                    <i class="bi bi-speedometer2 text-xs mr-1"></i> Simpan Limit
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ─────────────────────────────────────────────────────────────────────────────
// State flag: apakah mode reset interval aktif
// ─────────────────────────────────────────────────────────────────────────────
var _glResetMode = false;
// Nilai asli satuan (dipakai saat restore)
var _glSatuanAsli = 'bulan';

/**
 * Buka modal Ganti Limit.
 * Data lengkap dikirim dari AJAX checkLimitStatus via openModalGantiLimitFromAjax().
 */
function openModalGantiLimit(limitId, kategoriNama, kmLama, priceLama, jumlahLama, nilaiLama, satuanLama) {
    // Fallback: dipanggil dari Blade langsung (sebelum AJAX) — pakai data lama
    _openGantiLimitModal({
        limit_id:           limitId,
        kategori_nama:      kategoriNama,
        limit_km:           kmLama,
        limit_price:        priceLama,
        limit_jumlah:       jumlahLama,
        limit_nilai:        nilaiLama,
        limit_satuan:       satuanLama,
        sisa_hari_interval: null,
        tgl_awal_interval_fmt: null,
        tgl_limit_interval_fmt: null,
    });
}

/**
 * Dipanggil oleh JS setelah AJAX response — membawa data sisa lengkap.
 */
function openModalGantiLimitFromAjax(data) {
    _openGantiLimitModal(data);
}

function _openGantiLimitModal(data) {
    _glResetMode  = false;
    _glSatuanAsli = data.limit_satuan || 'bulan';

    document.getElementById('form-ganti-limit').action =
        '/admin/service-categories/limits/' + data.limit_id + '/geser-km';
    document.getElementById('ganti-limit-subtitle').textContent = 'Kategori: ' + (data.kategori_nama || '');

    // ── Info interval banner ───────────────────────────────────────────────
    var infoBox = document.getElementById('gl-info-interval');
    if (data.tgl_awal_interval_fmt && data.tgl_limit_interval_fmt) {
        document.getElementById('gl-info-tgl-awal').textContent  = data.tgl_awal_interval_fmt;
        document.getElementById('gl-info-tgl-limit').textContent = data.tgl_limit_interval_fmt;
        infoBox.classList.remove('hidden');
    } else {
        infoBox.classList.add('hidden');
    }

    // ── Input sisa hari (readonly) ─────────────────────────────────────────
    var inputNilai   = document.getElementById('ganti-limit-nilai');
    var selectSatuan = document.getElementById('ganti-limit-satuan');
    var hiddenSatuan = document.getElementById('ganti-limit-satuan-hidden');
    var satuanLabel  = document.getElementById('gl-satuan-label');
    var resetInfo    = document.getElementById('gl-reset-info');

    // Sisa hari dari tanggal_limit, atau fallback ke nilai lama
    var sisaHari = data.sisa_hari_interval;
    if (sisaHari !== null && sisaHari !== undefined) {
        inputNilai.value = sisaHari;
        // Tampilkan dalam satuan "hari" karena ini adalah sisa hari absolut
        satuanLabel.textContent = 'hari';
        selectSatuan.value      = 'hari';
        hiddenSatuan.value      = 'hari';
    } else {
        inputNilai.value       = data.limit_nilai > 0 ? data.limit_nilai : '';
        satuanLabel.textContent = data.limit_satuan || 'bulan';
        selectSatuan.value      = data.limit_satuan || 'bulan';
        hiddenSatuan.value      = data.limit_satuan || 'bulan';
    }

    // Mode readonly
    _setIntervalReadonly(true);
    resetInfo.classList.add('hidden');

    // ── KM ────────────────────────────────────────────────────────────────
    var inputKm = document.getElementById('ganti-limit-km-input');
    // input_km = sisa KM (dari AJAX), fallback ke limit_km jika tidak ada sisa
    var sisaKm  = (data.input_km !== undefined && data.input_km !== null) ? data.input_km : data.limit_km;
    inputKm.value = sisaKm > 0 ? sisaKm : '';
    _setInfoLabel('gl-info-km-label', 'gl-info-km-text',
        data.limit_km > 0
            ? 'Limit KM saat ini: ' + Number(data.limit_km).toLocaleString('id-ID') + ' km'
            : null
    );

    // ── Price ──────────────────────────────────────────────────────────────
    var inputPrice = document.getElementById('ganti-limit-price-input');
    // input_price = sisa budget (dari AJAX), fallback ke limit_price jika tidak ada sisa
    var sisaPrice  = (data.input_price !== undefined && data.input_price !== null) ? data.input_price : data.limit_price;
    inputPrice.value = sisaPrice > 0 ? sisaPrice : '';
    _setInfoLabel('gl-info-price-label', 'gl-info-price-text',
        data.limit_price > 0
            ? 'Limit harga saat ini: Rp ' + Number(data.limit_price).toLocaleString('id-ID')
            : null
    );

    // ── Jumlah ────────────────────────────────────────────────────────────
    var inputJumlah = document.getElementById('ganti-limit-jumlah-input');
    // input_jumlah = sisa slot (dari AJAX), fallback ke limit_jumlah jika tidak ada sisa
    var sisaJumlah  = (data.input_jumlah !== undefined && data.input_jumlah !== null) ? data.input_jumlah : data.limit_jumlah;
    inputJumlah.value = sisaJumlah > 0 ? sisaJumlah : '';
    _setInfoLabel('gl-info-jumlah-label', 'gl-info-jumlah-text',
        data.limit_jumlah > 0
            ? 'Jumlah maks saat ini: ' + data.limit_jumlah + ' pcs'
            : null
    );

    // ── Info interval label ────────────────────────────────────────────────
    var satuanMap = { hari:'hari', minggu:'minggu', bulan:'bulan', tahun:'tahun' };
    _setInfoLabel('gl-info-interval-label', 'gl-info-interval-text',
        (data.limit_nilai > 0)
            ? 'Interval saat ini: ' + data.limit_nilai + ' ' + (satuanMap[data.limit_satuan] || 'bulan')
            : null
    );

    var el = document.getElementById('modal-ganti-limit');
    el.classList.remove('hidden'); el.classList.add('flex');
}

/** Helper: tampilkan atau sembunyikan label info di bawah input */
function _setInfoLabel(labelId, textId, text) {
    var label = document.getElementById(labelId);
    var span  = document.getElementById(textId);
    if (!label || !span) return;
    if (text) {
        span.textContent = text;
        label.classList.remove('hidden');
    } else {
        label.classList.add('hidden');
    }
}

/** Helper: set readonly state untuk input interval */
function _setIntervalReadonly(readonly) {
    var inputNilai   = document.getElementById('ganti-limit-nilai');
    var selectSatuan = document.getElementById('ganti-limit-satuan');

    if (readonly) {
        inputNilai.readOnly = true;
        inputNilai.classList.add('bg-gray-50', 'text-gray-600', 'cursor-not-allowed');
        inputNilai.classList.remove('bg-white', 'text-gray-800', 'focus:ring-2', 'focus:ring-violet-400');
        inputNilai.style.cursor = 'not-allowed';
        selectSatuan.disabled = true;
        selectSatuan.classList.add('bg-gray-50', 'text-gray-400', 'cursor-not-allowed');
    } else {
        inputNilai.readOnly = false;
        inputNilai.classList.remove('bg-gray-50', 'text-gray-600', 'cursor-not-allowed');
        inputNilai.classList.add('bg-white', 'text-gray-800', 'focus:ring-2', 'focus:ring-violet-400');
        inputNilai.style.cursor = '';
        selectSatuan.disabled = false;
        selectSatuan.classList.remove('bg-gray-50', 'text-gray-400', 'cursor-not-allowed');
    }
}

/**
 * Tombol Reset Interval — aktifkan mode edit untuk interval.
 * Input berubah: sisa hari → kosong, satuan kembali ke satuan asli kategori, bisa diedit.
 */
function gantiLimitResetInterval() {
    _glResetMode = true;
    _setIntervalReadonly(false);

    var inputNilai   = document.getElementById('ganti-limit-nilai');
    var selectSatuan = document.getElementById('ganti-limit-satuan');
    var hiddenSatuan = document.getElementById('ganti-limit-satuan-hidden');
    var satuanLabel  = document.getElementById('gl-satuan-label');
    var resetInfo    = document.getElementById('gl-reset-info');
    var btnReset     = document.getElementById('gl-btn-reset-interval');

    // Kosongkan input — user ketik interval baru
    inputNilai.value = '';
    inputNilai.placeholder = 'cth: 6';

    // Kembalikan satuan ke satuan asli kategori
    selectSatuan.value  = _glSatuanAsli;
    hiddenSatuan.value  = _glSatuanAsli;
    satuanLabel.textContent = _glSatuanAsli;

    // Update hidden satuan saat select berubah
    selectSatuan.onchange = function() {
        hiddenSatuan.value      = this.value;
        satuanLabel.textContent = this.value;
    };

    resetInfo.classList.remove('hidden');
    btnReset.classList.add('opacity-50', 'cursor-not-allowed');
    btnReset.disabled = true;

    inputNilai.focus();
}

function closeModalGantiLimit() {
    var el = document.getElementById('modal-ganti-limit');
    el.classList.add('hidden'); el.classList.remove('flex');
    _glResetMode = false;
}

document.getElementById('modal-ganti-limit').addEventListener('click', function(e) {
    if (e.target === this) closeModalGantiLimit();
});


<?php if($highlightPembayaran > 0): ?>
document.addEventListener('DOMContentLoaded', function() {
    const hlRow = document.getElementById('sh-highlight-row');
    if (!hlRow) return;

    // Auto-expand baris (simulasi klik toggle)
    hlRow.click();

    // Scroll ke baris setelah expand
    setTimeout(function() {
        hlRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 300);
});
<?php endif; ?>
</script>


<?php echo $__env->make('admin.service.ceklist_kondisi._modal_create', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/service/service_history.blade.php ENDPATH**/ ?>