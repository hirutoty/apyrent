
<?php $__env->startSection('title', 'Data Kontrak Kendaraan'); ?>
<?php $__env->startSection('content'); ?>
<div class="space-y-6 p-5">

    
    <?php if(session('success')): ?>
    <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
        <i class="fa fa-check-circle text-green-500"></i> <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>
    <?php if(session('warning')): ?>
    <div class="flex items-center gap-3 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-700">
        <i class="fa fa-exclamation-triangle text-yellow-500"></i> <?php echo e(session('warning')); ?>

    </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
    <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <i class="fa fa-exclamation-circle text-red-500"></i> <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Kontrak Kendaraan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola data kontrak penawaran</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('kontrak.pdf', request()->query())); ?>" target="_blank"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-red-500 text-red-500 rounded-lg bg-transparent hover:bg-red-500 hover:text-white transition-colors">
                <i class="fa fa-file-pdf"></i> Export PDF
            </a>
            <a href="<?php echo e(route('kontrak.export.excel', request()->query())); ?>"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-green-600 text-green-600 rounded-lg bg-transparent hover:bg-green-600 hover:text-white transition-colors">
                <i class="fa fa-file-excel"></i> Export Excel
            </a>
            <button onclick="initCreateKetentuan(); openModal('modalCreate')"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
                <i class="fa fa-check-circle text-sm"></i> Approve Kontrak
            </button>
        </div>
    </div>

    
    <div class="border-b border-gray-200">
        <nav class="flex gap-0 -mb-px overflow-x-auto">
            <?php
                $navItems = [
                    ['label' => 'Summary',   'url' => '/admin/summary',   'icon' => 'bi bi-bar-chart-line'],
                    ['label' => 'Penawaran', 'url' => '/admin/penawaran', 'icon' => 'bi bi-file-earmark-richtext'],
                    ['label' => 'Kontrak',   'url' => '/admin/kontrak',   'icon' => 'bi bi-file-earmark-lock'],
                    ['label' => 'Invoice',   'url' => '/admin/invoices',  'icon' => 'bi bi-receipt-cutoff'],
                    ['label' => 'Payments',  'url' => '/admin/payments',  'icon' => 'bi bi-credit-card-2-front'],
                    ['label' => 'Reminders', 'url' => '/admin/reminders', 'icon' => 'bi bi-bell'],
                ];
            ?>
            <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $isActive = request()->is(ltrim($item['url'], '/')) || request()->is(ltrim($item['url'], '/') . '/*'); ?>
                <a href="<?php echo e($item['url']); ?>"
                    class="flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 whitespace-nowrap transition-colors
                        <?php echo e($isActive ? 'border-blue-600 text-blue-600 bg-blue-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'); ?>">
                    <i class="<?php echo e($item['icon']); ?>"></i> <?php echo e($item['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
    </div>

    
    <?php if (isset($component)) { $__componentOriginal1f52b9f47036049feb1cc8fcc04bab07 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'kontrakChartFilter','defaultFilter' => 'year','showCustomRange' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'kontrakChartFilter','defaultFilter' => 'year','showCustomRange' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'kontrakChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status Kontrak','pieId' => 'kontrakPieChart','barTitle' => 'Jumlah Kontrak per Periode','barId' => 'kontrakBarChart','lineTitle' => 'Trend Kontrak','lineId' => 'kontrakLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'kontrakChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status Kontrak','pieId' => 'kontrakPieChart','barTitle' => 'Jumlah Kontrak per Periode','barId' => 'kontrakBarChart','lineTitle' => 'Trend Kontrak','lineId' => 'kontrakLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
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

    
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Total Kontrak</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2"><?php echo e($stats['total']); ?></h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Pending</p>
            <h2 class="text-3xl font-bold text-yellow-500 mt-2"><?php echo e($stats['pending']); ?></h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Active</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2"><?php echo e($stats['active']); ?></h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Selesai-Belum Lunas</p>
            <h2 class="text-3xl font-bold text-orange-500 mt-2"><?php echo e($stats['selesai_belum']); ?></h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Expired / Terminated</p>
            <h2 class="text-3xl font-bold text-red-500 mt-2"><?php echo e($stats['expired']); ?></h2>
        </div>
    </div>

    
    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">

        
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 py-3 border-b border-gray-100 bg-gray-50/50">
            <form method="GET" class="flex gap-2 flex-1 flex-wrap">
                <div class="relative flex-1 min-w-[180px]">
                    <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari no kontrak / pihak..."
                        class="w-full pl-8 pr-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <select name="status" class="border border-gray-200 rounded-lg px-3 py-1.5 text-xs text-gray-600 focus:outline-none">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = ['pending','approved','active','completed','selesai-belum lunas','rejected','expired','terminated']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($st); ?>" <?php echo e(request('status') == $st ? 'selected' : ''); ?>><?php echo e(ucfirst($st)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button class="bg-gray-800 text-white text-xs px-4 py-1.5 rounded-lg">Cari</button>
            </form>
        </div>

        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No Kontrak</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Penawaran</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Kendaraan</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Durasi & Periode</th>
                        <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Status</th>
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Perjanjian</th>
                        <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $kontraks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $no => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50/50 hover:bg-blue-50/40 transition-colors">

                        <td class="px-4 py-3.5 text-xs text-gray-400"><?php echo e($kontraks->firstItem() + $no); ?></td>

                        
                        <td class="px-4 py-3.5">
                            <span class="font-mono text-xs font-semibold text-blue-700"><?php echo e($k->no_kontrak); ?></span>
                            <div class="text-[10px] text-gray-400 mt-0.5"><?php echo e($k->tanggal_kontrak?->format('d M Y')); ?></div>
                            <!-- 
                            <?php if($k->file_draft): ?>
                            <a href="/<?php echo e($k->file_draft); ?>" target="_blank"
                                class="inline-flex items-center gap-1 mt-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-red-50 text-red-600 border border-red-200 hover:bg-red-100">
                                <i class="fa fa-file-pdf text-[10px]"></i> Draft
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('kontrak.regenerate-draft', $k->id)); ?>"
                                class="inline-flex items-center gap-1 mt-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-blue-50 text-blue-600 border border-blue-200 hover:bg-blue-100"
                                title="Regenerate & Download Draft PDF">
                                <i class="fa fa-sync text-[10px]"></i> Regen
                            </a> -->
                            <a href="<?php echo e(route('kontrak.draft-print', $k->id)); ?>" target="_blank"
                                class="inline-flex items-center gap-1 mt-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-green-50 text-green-600 border border-green-200 hover:bg-green-100"
                                title="Buka halaman print (Ctrl+P)">
                                <i class="fa fa-print text-[10px]"></i> Print
                            </a>
                        </td>

                        
                        <td class="px-4 py-3.5 text-xs text-gray-600">
                            <?php echo e($k->penawaran->no_penawaran ?? '-'); ?>

                            <div class="text-[10px] text-gray-400 mt-0.5"><?php echo e($k->pihak_kedua); ?></div>
                        </td>

                        
                        <td class="px-4 py-3.5">
                            <?php if($k->penawaran && $k->penawaran->items->isNotEmpty()): ?>
                                <div class="flex flex-col gap-1">
                                <?php $__currentLoopData = $k->penawaran->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemNo => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($item->kendaraan): ?>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[10px] font-bold text-gray-400 w-4"><?php echo e($itemNo + 1); ?>.</span>
                                        <span class="text-xs font-semibold text-gray-800"><?php echo e($item->kendaraan->merk); ?> – <?php echo e($item->kendaraan->nopol); ?></span>
                                        <?php
                                            $stc = match($item->kendaraan->status_kendaraan ?? '') {
                                                'tersedia'          => 'bg-green-100 text-green-700',
                                                'disewa'            => 'bg-blue-100 text-blue-700',
                                                'selesai-belum lunas' => 'bg-orange-100 text-orange-700',
                                                default             => 'bg-gray-100 text-gray-600',
                                            };
                                        ?>
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold <?php echo e($stc); ?>">
                                            <?php echo e(ucfirst($item->kendaraan->status_kendaraan ?? '-')); ?>

                                        </span>
                                    </div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs">-</span>
                            <?php endif; ?>
                        </td>

                        
                        <td class="px-4 py-3.5 text-xs text-gray-600">
                            <?php
                                $items = $k->penawaran?->items ?? collect();
                                $hasPerjanjian = $k->perjanjian_pembayaran;
                                $mulaiRental = $hasPerjanjian
                                    ? \Carbon\Carbon::parse($k->perjanjian_pembayaran)
                                    : ($k->tanggal_kontrak ?? null);
                            ?>
                            <?php if($items->isNotEmpty()): ?>
                                <div class="flex flex-col gap-1">
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $durVal = (int) ($item->durasi ?? 1);
                                        $durSat = strtolower(trim($item->satuan_durasi ?? 'bulan'));
                                        if (!in_array($durSat, ['hari','bulan','tahun'])) $durSat = 'bulan';
                                        $selesaiItem = $mulaiRental ? match($durSat) {
                                            'hari'  => \Carbon\Carbon::parse($mulaiRental)->addDays($durVal),
                                            'tahun' => \Carbon\Carbon::parse($mulaiRental)->addYears($durVal),
                                            default => \Carbon\Carbon::parse($mulaiRental)->addMonths($durVal),
                                        } : null;
                                        $satLabel = match($durSat) { 'tahun' => 'Thn', 'hari' => 'Hr', default => 'Bln' };
                                    ?>
                                    <div class="flex items-start gap-1.5">
                                        <i class="fa fa-car text-gray-300 text-[10px] mt-0.5 flex-shrink-0"></i>
                                        <div class="min-w-0">
                                            <span class="font-semibold text-indigo-700"><?php echo e($durVal); ?> <?php echo e($satLabel); ?></span>
                                            <?php if($item->kendaraan): ?>
                                            <span class="text-[10px] text-gray-400 ml-1"><?php echo e($item->kendaraan->nopol); ?></span>
                                            <?php endif; ?>
                                            <?php if($mulaiRental && $selesaiItem): ?>
                                            <div class="text-[10px] text-gray-400 leading-tight">
                                                <?php echo e(\Carbon\Carbon::parse($mulaiRental)->format('d M Y')); ?> –<br>
                                                <?php echo e($selesaiItem->format('d M Y')); ?>

                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                
                                <?php if($k->durasi_value): ?>
                                <span class="font-semibold text-indigo-700"><?php echo e($k->durasi_value); ?> <?php echo e($k->durasi_satuan); ?></span>
                                <?php endif; ?>
                                <?php if($mulaiRental && $k->tanggal_selesai): ?>
                                <div class="text-[10px] text-gray-400 mt-0.5">
                                    <?php echo e(\Carbon\Carbon::parse($mulaiRental)->format('d M Y')); ?> –<br>
                                    <?php echo e($k->tanggal_selesai->format('d M Y')); ?>

                                </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>

                        
                        <td class="px-4 py-3.5 text-center">
                            <?php
                                $sc = match($k->status) {
                                    'active'              => 'bg-green-100 text-green-700',
                                    'approved'            => 'bg-indigo-100 text-indigo-700',
                                    'completed'           => 'bg-blue-100 text-blue-700',
                                    'pending'             => 'bg-yellow-100 text-yellow-700',
                                    'rejected'            => 'bg-red-100 text-red-600',
                                    'expired'             => 'bg-gray-100 text-gray-600',
                                    'terminated'          => 'bg-gray-800 text-white',
                                    'selesai-belum lunas' => 'bg-orange-100 text-orange-700',
                                    default               => 'bg-gray-100 text-gray-600',
                                };
                            ?>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($sc); ?>">
                                <?php echo e(ucfirst($k->status)); ?>

                            </span>
                        </td>

                        
                        <td class="px-4 py-3.5">
                            <div class="flex flex-col gap-1">
                                <span class="text-xs text-gray-700"><?php echo e($k->perjanjian_pembayaran?->format('d M Y') ?? '-'); ?></span>
                                <?php if($k->showReminder && $k->isExpired): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-[10px] font-semibold w-fit">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Terlambat <?php echo e(abs($k->sisaHari)); ?> hari
                                </span>
                                <?php elseif($k->showReminder && $k->isSoon): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700 text-[10px] font-semibold w-fit animate-pulse">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                    <?php if($k->sisaHari == 0): ?> Jatuh Tempo Hari Ini
                                    <?php elseif($k->sisaHari == 1): ?> Besok
                                    <?php else: ?> <?php echo e($k->sisaHari); ?> hari lagi
                                    <?php endif; ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </td>

                        
                        <td class="px-4 py-3.5">
                            <div class="flex items-center justify-center gap-1.5 flex-wrap">

                                
                                <button onclick='openDetailModal(<?php echo json_encode($k->load("penawaran.items.kendaraan"), 15, 512) ?>)'
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-indigo-100 text-indigo-700 hover:bg-indigo-200">
                                    <i class="fa fa-eye text-xs"></i>
                                </button>

                                
                                <?php if(in_array($k->status, ['pending', 'approved'])): ?>
                                <button type="button"
                                    onclick="openApproveModal(this)"
                                    data-id="<?php echo e($k->id); ?>"
                                    data-no="<?php echo e($k->no_kontrak); ?>"
                                    data-customer="<?php echo e($k->penawaran?->customer_name); ?>"
                                    data-contact="<?php echo e($k->penawaran?->contact_person); ?>"
                                    data-ktp="<?php echo e($k->no_ktp_kedua); ?>"
                                    data-email="<?php echo e($k->email_kedua); ?>"
                                    data-jenis="<?php echo e($k->jenis_pelanggan); ?>"
                                    data-alamat="<?php echo e($k->alamat_kedua); ?>"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200">
                                    <i class="fa fa-upload text-xs"></i> Approve
                                </button>
                                <?php endif; ?>

                                
                                <?php if($k->status === 'active'): ?>
                                <form action="<?php echo e(route('kontrak.selesai', $k->id)); ?>" method="POST" class="inline"
                                    onsubmit="return confirm('Tandai kontrak ini selesai? Sistem akan memeriksa status pembayaran.')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-teal-100 text-teal-700 hover:bg-teal-200">
                                        <i class="fa fa-flag-checkered text-xs"></i> Selesai
                                    </button>
                                </form>
                                <?php endif; ?>

                                
                                <button onclick='openEditModal(<?php echo json_encode($k, 15, 512) ?>)'
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-700 hover:bg-yellow-200">
                                    <i class="fa fa-edit text-xs"></i>
                                </button>

                                
                                <form action="<?php echo e(route('kontrak.destroy', $k->id)); ?>" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus kontrak ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200">
                                        <i class="fa fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-12 text-gray-400 text-sm">
                            <i class="fa fa-inbox text-3xl mb-3 block text-gray-300"></i>
                            Belum ada data kontrak
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
            <div class="py-3 border-t border-gray-100"><?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal41032d87daf360242eb88dbda6c75ed1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination','data' => ['paginator' => $kontraks]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kontraks)]); ?>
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
        </div>

    </div>
</div>



<div id="modalCreate" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl max-h-[95vh] overflow-y-auto mx-4">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div class="flex gap-0">
                <button type="button" id="createTab1Btn" onclick="switchCreateTab(1)"
                    class="px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tl-lg">
                    <i class="fa fa-file-alt mr-1"></i> Data
                </button>
                <button type="button" id="createTab2Btn" onclick="switchCreateTab(2)" disabled
                    class="px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-400 cursor-not-allowed rounded-tr-lg">
                    <i class="fa fa-list-alt mr-1"></i> Ketentuan
                </button>
            </div>
            <button onclick="closeModal('modalCreate')" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50">&times;</button>
        </div>
        <form action="<?php echo e(route('kontrak.store')); ?>" method="POST" id="formCreateKontrak">
            <?php echo csrf_field(); ?>
            
            <div id="createTabContent1">
            <div class="px-6 py-5 space-y-4">

            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Penawaran <span class="text-red-500">*</span></label>
                <select name="penawaran_id" id="create_penawaran_id"
                    onchange="fetchPenawaranDetail(this.value)"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    <option value="">-- Pilih Penawaran --</option>
                    <?php $__currentLoopData = $penawarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p->id); ?>"><?php echo e($p->no_penawaran); ?> – <?php echo e($p->customer_name ?? $p->kepada); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            
            <div id="preview_penawaran" class="hidden">
                <div class="rounded-xl border border-blue-200 bg-blue-50/50 p-4 space-y-3">
                    <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide flex items-center gap-2">
                        <i class="fa fa-car"></i> Data Kendaraan dari Penawaran
                    </p>
                    <div id="preview_kendaraan_list" class="space-y-2"></div>

                    <div class="pt-2 border-t border-blue-200">
                        <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide mb-2">
                            <i class="fa fa-clock"></i> Durasi Sewa per Kendaraan
                        </p>
                        <div id="preview_durasi_list" class="space-y-2"></div>
                        <input type="hidden" name="durasi_value" id="hidden_durasi_value">
                        <input type="hidden" name="durasi_satuan" id="hidden_durasi_satuan">
                    </div>

                    <div class="pt-2 border-t border-blue-200">
                        <p class="text-xs font-semibold text-gray-500 mb-1">Total Nilai Penawaran</p>
                        <p class="text-sm font-bold text-green-700" id="preview_total">-</p>
                    </div>
                </div>
            </div>

            
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Kontrak <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_kontrak" id="create_tanggal_kontrak"
                        min="<?php echo e(date('Y-m-d')); ?>"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"
                        required value="<?php echo e(now()->format('Y-m-d')); ?>">
                    <p class="text-[10px] text-gray-400 mt-1">Tanggal terbit dokumen kontrak</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Perjanjian Pembayaran <span class="text-red-500">*</span></label>
                    <input type="date" name="perjanjian_pembayaran" id="create_perjanjian_pembayaran"
                        onchange="calcTanggalSelesai()"
                        min="<?php echo e(date('Y-m-d')); ?>"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    <p class="text-[10px] text-gray-400 mt-1">Rental mulai dari tanggal ini</p>
                </div>
            </div>

            
            <div id="selesai_per_kendaraan" class="hidden">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    <i class="fa fa-calendar-check text-indigo-500"></i> Estimasi Tanggal Selesai per Kendaraan
                </label>
                <div id="list_selesai_kendaraan" class="space-y-1.5"></div>
                <p class="text-[10px] text-gray-400 mt-1">Dihitung dari perjanjian pembayaran + durasi masing-masing kendaraan</p>
            </div>

            
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pihak Pertama <span class="text-red-500">*</span></label>
                    <input type="text" name="pihak_pertama" id="create_pihak_pertama"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">No KTP Pihak Pertama <span class="text-red-500">*</span></label>
                    <input type="text" name="contact_pertama"
                        inputmode="numeric" maxlength="16"
                        oninput="this.value=this.value.replace(/\D/g,'').slice(0,16)"
                        placeholder="16 digit No KTP"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                </div>
            </div>

            
            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Pelanggan <span class="text-red-500">*</span></label>
                    <select name="jenis_pelanggan" id="create_jenis_pelanggan"
                        onchange="togglePerwakilanFields('create')"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                        <option value="perorangan">Perorangan</option>
                        <option value="perusahaan" selected>Perusahaan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pihak Kedua <span class="text-red-500">*</span></label>
                    <input type="text" name="pihak_kedua" id="create_pihak_kedua"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kontak Pihak Kedua <span class="text-red-500">*</span></label>
                    <input type="text" name="contact_kedua" id="create_contact_kedua"
                        inputmode="numeric" maxlength="15"
                        oninput="this.value=this.value.replace(/\D/g,'').slice(0,15)"
                        placeholder="08xx-xxxx-xxxx"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                </div>

                
                <div id="create_perwakilan_wrapper" class="col-span-2 grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Diwakili Oleh <span class="text-red-500">*</span></label>
                        <input type="text" name="perwakilan_pihak_kedua" id="create_perwakilan_pihak_kedua"
                            placeholder="Nama perwakilan perusahaan..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jabatan <span class="text-red-500">*</span></label>
                        <input type="text" name="jabatan_pihak_kedua" id="create_jabatan_pihak_kedua"
                            placeholder="Misal: Direktur Utama"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">No KTP Pihak Kedua <span class="text-red-500">*</span></label>
                    <input type="text" name="no_ktp_kedua" id="create_no_ktp_kedua"
                        inputmode="numeric" maxlength="16"
                        oninput="this.value=this.value.replace(/\D/g,'').slice(0,16)"
                        placeholder="16 digit No KTP"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Pihak Kedua (Optional)</label>
                    <input type="email" name="email_kedua" id="create_email_kedua"
                        placeholder="email@example.com"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"
                        novalidate>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Pihak Kedua <span class="text-red-500">*</span></label>
                    <textarea name="alamat_kedua" id="create_alamat_kedua" rows="2"
                        placeholder="Alamat lengkap..."
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required></textarea>
                </div>
            </div>

            </div>
            <div class="border-t border-gray-100 px-6 py-4 flex justify-between items-center">
                <button type="button" onclick="closeModal('modalCreate')"
                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">Batal</button>
                <button type="button" onclick="goToCreateTab2()"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl">
                    Selanjutnya <i class="fa fa-arrow-right text-xs"></i>
                </button>
            </div>
            </div>

            
            <div id="createTabContent2" class="hidden">
            <div class="px-6 py-5 space-y-4">

                <div class="rounded-xl bg-blue-50 border border-blue-200 px-4 py-3 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fa fa-file-contract text-blue-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-blue-800 mb-0.5">Editor Ketentuan Kontrak</p>
                        <p class="text-[11px] text-blue-600 leading-relaxed">
                            Edit isi ketentuan dalam dua bahasa. Default sudah terisi otomatis — ubah sesuai kebutuhan.
                            Setelah disimpan, <strong>draft PDF</strong> otomatis di-generate.
                        </p>
                    </div>
                </div>

                
                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold text-blue-700 mb-1.5 uppercase tracking-wide">
                        <i class="fa fa-language"></i> Ketentuan Bahasa Indonesia
                    </label>
                    <textarea
                        name="ketentuan_id"
                        id="create_ketentuan_id"
                        rows="22"
                        placeholder="Ketik isi ketentuan kontrak dalam Bahasa Indonesia..."
                        class="w-full border border-blue-200 rounded-xl px-4 py-3 text-xs font-mono leading-relaxed
                               focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-400
                               resize-y bg-white text-gray-800"></textarea>
                </div>

                
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="flex items-center gap-1.5 text-xs font-bold text-green-700 uppercase tracking-wide">
                            <i class="fa fa-globe"></i> Contract Terms (English)
                        </label>
                    </div>
                    <textarea
                        name="ketentuan_en"
                        id="create_ketentuan_en"
                        rows="22"
                        placeholder="Ketik isi ketentuan kontrak dalam Bahasa Inggris..."
                        class="w-full border border-green-200 rounded-xl px-4 py-3 text-xs font-mono leading-relaxed
                               focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-400
                               resize-y bg-white text-gray-800"></textarea>
                </div>

            </div>
            <div class="border-t border-gray-100 px-6 py-4 flex justify-between items-center">
                <button type="button" onclick="switchCreateTab(1)"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                    <i class="fa fa-arrow-left text-xs"></i> Kembali
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl">
                    <i class="fa fa-save text-xs"></i> Simpan & Generate Draft
                </button>
            </div>
            </div>

        </form>
    </div>
</div>


<div id="modalApprove" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-[95%] max-w-lg max-h-[95vh] overflow-y-auto">

        
        <div class="flex items-start justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800">Approve Kontrak</h2>
                <p id="approve_subtitle" class="text-xs text-gray-400 mt-0.5">–</p>
            </div>
            <button onclick="closeModal('modalApprove')"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 flex-shrink-0">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form id="approveForm" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="px-6 py-5 space-y-5">

                
                <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-xs text-amber-700 flex items-start gap-2">
                    <i class="fa fa-info-circle flex-shrink-0 mt-0.5"></i>
                    <span>Pastikan file PDF kontrak sudah ditandatangani oleh kedua pihak sebelum di-approve.</span>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        File Kontrak <span class="text-red-500">*</span>
                    </label>
                    <input type="file" id="approve_file_input" name="file_kontrak" accept=".pdf"
                        onchange="onApproveFileChange(this)"
                        required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <p class="text-[10px] text-gray-400 mt-1">Format: PDF saja. Maks 10MB.</p>
                    <p id="approve_file_error" class="text-[10px] text-red-500 mt-1 hidden">Harap pilih file PDF kontrak terlebih dahulu.</p>

                    <div id="approveFilePreview" class="hidden mt-2 rounded-xl bg-green-50 border border-green-200 px-4 py-2.5 flex items-center gap-3">
                        <i class="fa fa-file-pdf text-green-600 flex-shrink-0"></i>
                        <p id="approveFileName" class="text-xs font-semibold text-green-700 truncate flex-1"></p>
                        <i class="fa fa-check-circle text-green-500 flex-shrink-0"></i>
                    </div>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Attachment <span class="text-xs text-gray-400 font-normal">(opsional, bisa lebih dari 1)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer border border-dashed border-gray-300 hover:border-blue-400 bg-gray-50 hover:bg-blue-50/40 rounded-lg px-3 py-2.5 transition-colors group">
                        <i class="fa fa-paperclip text-gray-400 group-hover:text-blue-500 text-sm transition-colors"></i>
                        <span class="text-xs text-gray-500 group-hover:text-blue-600">Klik untuk pilih file attachment...</span>
                        <input type="file" id="approve_attachments" name="attachments[]" multiple
                            class="hidden"
                            onchange="renderApproveAttachmentList(this)">
                    </label>
                    <div id="approveAttachmentList" class="mt-2 space-y-1"></div>
                </div>

            </div>

            
            <div class="border-t border-gray-100 px-6 py-4 flex justify-between items-center">
                <button type="button" onclick="closeModal('modalApprove')"
                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" id="approveSubmitBtn"
                    class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-colors">
                    <i class="fa fa-check text-xs"></i> Approve Kontrak
                </button>
            </div>

        </form>
    </div>
</div>



<div id="modalEdit" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 overflow-auto">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl max-h-[95vh] overflow-y-auto mx-4 my-6">

        
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div class="flex gap-0">
                <button type="button" id="editTab1Btn" onclick="switchEditTab(1)"
                    class="px-4 py-2 text-sm font-semibold rounded-tl-lg border-b-2 border-blue-600 text-blue-600 bg-blue-50/50">
                    <i class="fa fa-file-alt mr-1 text-xs"></i> Data Kontrak
                </button>
                <button type="button" id="editTab2Btn" onclick="switchEditTab(2); document.getElementById('edit_ketentuan_edited').value='1';"
                    class="px-4 py-2 text-sm font-semibold rounded-tr-lg border-b-2 border-transparent text-gray-400 hover:text-gray-600">
                    <i class="fa fa-list-alt mr-1 text-xs"></i> Ketentuan Pasal
                </button>
            </div>
            <button onclick="closeModal('modalEdit')"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50">&times;</button>
        </div>

        <form id="editForm" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            
            <input type="hidden" name="ketentuan_edited" id="edit_ketentuan_edited" value="0">

            
            <div id="editTab1" class="px-6 py-5 space-y-4">

                
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">No Kontrak</label>
                    <input type="text" name="no_kontrak" id="edit_no_kontrak"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Penawaran</label>
                    <select name="penawaran_id" id="edit_penawaran_id"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                        <?php $__currentLoopData = $penawarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($p->id); ?>"><?php echo e($p->no_penawaran); ?> – <?php echo e($p->customer_name ?? $p->kepada); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Kontrak</label>
                        <input type="date" name="tanggal_kontrak" id="edit_tanggal_kontrak"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Perjanjian Pembayaran <span class="text-red-500">*</span></label>
                        <input type="date" name="perjanjian_pembayaran" id="edit_perjanjian_pembayaran"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>
                </div>

                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pihak Pertama <span class="text-red-500">*</span></label>
                        <input type="text" name="pihak_pertama" id="edit_pihak_pertama"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">No KTP Pihak Pertama <span class="text-red-500">*</span></label>
                        <input type="text" name="contact_pertama" id="edit_contact_pertama"
                            inputmode="numeric" maxlength="16"
                            oninput="this.value=this.value.replace(/\D/g,'').slice(0,16)"
                            placeholder="16 digit No KTP"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>
                </div>

                
                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Pelanggan <span class="text-red-500">*</span></label>
                        <select name="jenis_pelanggan" id="edit_jenis_pelanggan"
                            onchange="togglePerwakilanFields('edit')"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                            <option value="">-- Pilih --</option>
                            <option value="perorangan">Perorangan</option>
                            <option value="perusahaan">Perusahaan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pihak Kedua <span class="text-red-500">*</span></label>
                        <input type="text" name="pihak_kedua" id="edit_pihak_kedua"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kontak Pihak Kedua <span class="text-red-500">*</span></label>
                        <input type="text" name="contact_kedua" id="edit_contact_kedua"
                            inputmode="numeric" maxlength="15"
                            oninput="this.value=this.value.replace(/\D/g,'').slice(0,15)"
                            placeholder="08xx-xxxx-xxxx"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>

                    
                    <div id="edit_perwakilan_wrapper" class="col-span-2 grid grid-cols-2 gap-3 hidden">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Diwakili Oleh <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="perwakilan_pihak_kedua" id="edit_perwakilan_pihak_kedua"
                                placeholder="Nama perwakilan perusahaan..."
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Jabatan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="jabatan_pihak_kedua" id="edit_jabatan_pihak_kedua"
                                placeholder="Misal: Direktur Utama"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">No KTP Pihak Kedua <span class="text-red-500">*</span></label>
                        <input type="text" name="no_ktp_kedua" id="edit_no_ktp_kedua"
                            inputmode="numeric" maxlength="16"
                            oninput="this.value=this.value.replace(/\D/g,'').slice(0,16)"
                            placeholder="16 digit No KTP"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Pihak Kedua (Optional)</label>
                        <input type="email" name="email_kedua" id="edit_email_kedua"
                            placeholder="email@example.com"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"
                            novalidate>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Pihak Kedua <span class="text-red-500">*</span></label>
                        <textarea name="alamat_kedua" id="edit_alamat_kedua" rows="2"
                            placeholder="Alamat lengkap..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" required></textarea>
                    </div>
                </div>

            </div>

            
            <div id="editTab2" class="hidden px-6 py-5 space-y-4">

                <div class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fa fa-pencil-alt text-amber-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-amber-800 mb-0.5">Editor Ketentuan Kontrak</p>
                        <p class="text-[11px] text-amber-700 leading-relaxed">
                            Perubahan langsung mengupdate <strong>draft PDF</strong> saat disimpan.
                            Edit isi ketentuan dalam dua bahasa sesuai kebutuhan.
                        </p>
                    </div>
                </div>

                
                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold text-blue-700 mb-1.5 uppercase tracking-wide">
                        <i class="fa fa-language"></i> Ketentuan Bahasa Indonesia
                    </label>
                    <textarea
                        name="ketentuan_id"
                        id="edit_ketentuan_id"
                        rows="22"
                        placeholder="Ketik isi ketentuan kontrak dalam Bahasa Indonesia..."
                        class="w-full border border-blue-200 rounded-xl px-4 py-3 text-xs font-mono leading-relaxed
                               focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-400
                               resize-y bg-white text-gray-800"></textarea>
                </div>

                
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="flex items-center gap-1.5 text-xs font-bold text-green-700 uppercase tracking-wide">
                            <i class="fa fa-globe"></i> Contract Terms (English)
                        </label>
                    </div>
                    <textarea
                        name="ketentuan_en"
                        id="edit_ketentuan_en"
                        rows="22"
                        placeholder="Ketik isi ketentuan kontrak dalam Bahasa Inggris..."
                        class="w-full border border-green-200 rounded-xl px-4 py-3 text-xs font-mono leading-relaxed
                               focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-400
                               resize-y bg-white text-gray-800"></textarea>
                </div>

            </div>

            
            <div class="flex justify-between gap-2 px-6 py-4 border-t border-gray-100">
                <button type="button" onclick="closeModal('modalEdit')"
                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl">
                    <i class="fa fa-save text-xs"></i> Update
                </button>
            </div>

        </form>
    </div>
</div>


<div id="modalDetail" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl max-h-[92vh] overflow-y-auto mx-4">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-800">Detail Kontrak</h2>
            <button onclick="closeModal('modalDetail')" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50">&times;</button>
        </div>
        <div class="px-6 py-5 space-y-4 text-sm">
            <div class="grid grid-cols-2 gap-x-4 gap-y-3">
                <div><p class="text-xs text-gray-400">No Kontrak</p><p id="d_no_kontrak" class="font-semibold text-gray-800 mt-0.5 font-mono">-</p></div>
                <div><p class="text-xs text-gray-400">Status</p><p id="d_status" class="mt-0.5">-</p></div>
                <div><p class="text-xs text-gray-400">Penawaran</p><p id="d_penawaran" class="text-gray-700 mt-0.5">-</p></div>
                <div><p class="text-xs text-gray-400">Perjanjian Pembayaran</p><p id="d_perjanjian" class="text-gray-700 mt-0.5">-</p></div>
                <div><p class="text-xs text-gray-400">Pihak Pertama</p><p id="d_pihak1" class="text-gray-700 mt-0.5">-</p></div>
                <div><p class="text-xs text-gray-400">Pihak Kedua</p><p id="d_pihak2" class="text-gray-700 mt-0.5">-</p></div>
            </div>

            
            <div class="border-t border-gray-100 pt-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Durasi & Periode Sewa</p>
                <div class="flex gap-4 flex-wrap">
                    <div><p class="text-xs text-gray-400">Durasi</p><p id="d_durasi" class="font-bold text-indigo-700 text-sm mt-0.5">-</p></div>
                    <div><p class="text-xs text-gray-400">Mulai</p><p id="d_tgl_mulai" class="text-gray-700 text-sm mt-0.5">-</p></div>
                    <div><p class="text-xs text-gray-400">Selesai</p><p id="d_tgl_selesai" class="text-gray-700 text-sm mt-0.5">-</p></div>
                </div>
            </div>

            
            <div class="border-t border-gray-100 pt-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Kendaraan</p>
                <div id="d_kendaraan_list" class="flex flex-col gap-2"></div>
            </div>

            
            <div class="border-t border-gray-100 pt-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">File Dokumen</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div id="d_file_draft_wrap"></div>
                    <div id="d_file_kontrak_wrap"></div>
                    <div id="d_file_persyaratan_wrap"></div>
                </div>
                
                <div id="d_file_attachments_wrap" class="mt-3 hidden">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Attachment</p>
                    <div id="d_file_attachments_list" class="flex flex-wrap gap-2"></div>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-100 px-6 py-4 flex justify-end">
            <button onclick="closeModal('modalDetail')" class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">Tutup</button>
        </div>
    </div>
</div>


<script>
    // ── Modal helpers ──────────────────────────────
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).classList.add('flex');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.getElementById(id).classList.remove('flex');
    }

    // ── Fetch detail penawaran via AJAX ────────────
    let _penawaranCache = {};

    function fetchPenawaranDetail(penawaranId) {
        if (!penawaranId) {
            _currentItems = [];
            document.getElementById('preview_penawaran').classList.add('hidden');
            document.getElementById('selesai_per_kendaraan').classList.add('hidden');
            return;
        }
        if (_penawaranCache[penawaranId]) {
            renderPenawaranPreview(_penawaranCache[penawaranId]);
            return;
        }
        fetch(`/admin/kontrak/penawaran/${penawaranId}/detail`)
            .then(r => r.json())
            .then(data => {
                _penawaranCache[penawaranId] = data;
                renderPenawaranPreview(data);
            })
            .catch(() => console.error('Gagal fetch penawaran detail'));
    }

    function renderPenawaranPreview(data) {
        const items = data.items || [];
        _currentItems = items; // simpan ke cache untuk calcTanggalSelesai

        // ── Durasi per item ──────────────────────────
        // Konversi semua durasi ke hari untuk menentukan yang terpanjang
        const toDays = (val, sat) => {
            val = parseInt(val) || 1;
            if (sat === 'tahun') return val * 365;
            if (sat === 'bulan') return val * 30;
            return val; // hari
        };

        let maxDays   = 0;
        let maxVal    = 1;
        let maxSat    = 'bulan';

        const durasiListEl = document.getElementById('preview_durasi_list');
        if (items.length > 0) {
            durasiListEl.innerHTML = items.map(item => {
                if (!item.kendaraan) return '';
                const durVal = parseInt(item.durasi) || (data.periode || 1);
                const durSat = (item.satuan_durasi || 'bulan').toLowerCase();
                const days   = toDays(durVal, durSat);
                if (days > maxDays) { maxDays = days; maxVal = durVal; maxSat = durSat; }
                const label  = `${item.kendaraan.merk || '-'} ${item.kendaraan.nopol || ''}`.trim();
                const satLabel = durSat === 'tahun' ? 'Tahun' : durSat === 'bulan' ? 'Bulan' : 'Hari';
                return `<div class="flex items-center justify-between bg-white border border-blue-200 rounded-lg px-3 py-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <i class="fa fa-car text-blue-400 text-xs flex-shrink-0"></i>
                        <span class="text-xs text-gray-700 truncate">${label}</span>
                    </div>
                    <span class="ml-3 flex-shrink-0 text-sm font-bold text-indigo-700">
                        ${durVal} <span class="text-xs font-normal text-indigo-500">${satLabel}</span>
                    </span>
                </div>`;
            }).join('');
        } else {
            durasiListEl.innerHTML = '<p class="text-xs text-gray-400">Tidak ada item</p>';
        }

        // Set hidden: pakai durasi terpanjang sebagai patokan kontrak
        document.getElementById('hidden_durasi_value').value = maxVal;
        document.getElementById('hidden_durasi_satuan').value = maxSat;

        // Kalkulasi ulang tanggal selesai jika perjanjian sudah diisi
        calcTanggalSelesai();

        // Total
        const total = data.total ? 'Rp ' + parseFloat(data.total).toLocaleString('id-ID', {minimumFractionDigits:0}) : '-';
        document.getElementById('preview_total').textContent = total;

        // Daftar kendaraan
        const listEl = document.getElementById('preview_kendaraan_list');
        const statusColors = {
            'tersedia': 'bg-green-100 text-green-700',
            'disewa':   'bg-blue-100 text-blue-700',
        };
        if (data.items && data.items.length > 0) {
            listEl.innerHTML = data.items.map(item => {
                const k = item.kendaraan;
                if (!k) return '';
                const stClass = statusColors[k.status_kendaraan] || 'bg-gray-100 text-gray-600';
                return `<div class="flex items-center gap-2 bg-white border border-gray-200 rounded-lg px-3 py-2">
                    <i class="fa fa-car text-blue-400 text-xs flex-shrink-0"></i>
                    <div class="flex-1 min-w-0">
                        <span class="text-xs font-semibold text-gray-800">${k.merk || '-'}</span>
                        <span class="font-mono text-xs text-blue-600 ml-1">${k.nopol || '-'}</span>
                        ${k.warna ? `<span class="text-[10px] text-gray-400 ml-1">${k.warna}</span>` : ''}
                        ${k.tahun_pembuatan ? `<span class="text-[10px] text-gray-400 ml-1">(${k.tahun_pembuatan})</span>` : ''}
                    </div>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold flex-shrink-0 ${stClass}">
                        ${k.status_kendaraan || '-'}
                    </span>
                    <span class="text-[10px] text-gray-400 flex-shrink-0">Qty: ${item.qty || 1}</span>
                </div>`;
            }).join('');
        } else {
            listEl.innerHTML = '<p class="text-xs text-gray-400">Tidak ada kendaraan di penawaran ini</p>';
        }

        document.getElementById('preview_penawaran').classList.remove('hidden');
    }

    // ── Hitung tanggal selesai otomatis per kendaraan ──────────
    // Mulai = perjanjian_pembayaran (langsung, tanpa +1 hari)
    // Selesai = mulai + durasi per item
    let _currentItems = []; // cache items dari penawaran terakhir

    function calcTanggalSelesai() {
        const perjanjianStr = document.getElementById('create_perjanjian_pembayaran').value;
        const selesaiWrap   = document.getElementById('selesai_per_kendaraan');
        const selesaiList   = document.getElementById('list_selesai_kendaraan');

        if (!perjanjianStr || _currentItems.length === 0) {
            selesaiWrap.classList.add('hidden');
            return;
        }

        const opts = { day: 'numeric', month: 'long', year: 'numeric' };

        // Mulai = perjanjian (langsung)
        const mulai = new Date(perjanjianStr);

        const rows = _currentItems.map(item => {
            if (!item.kendaraan) return '';
            const durVal = parseInt(item.durasi) || 1;
            const durSat = (item.satuan_durasi || 'bulan').toLowerCase();
            const satLabel = durSat === 'tahun' ? 'Tahun' : durSat === 'bulan' ? 'Bulan' : 'Hari';
            const label  = `${item.kendaraan.merk || '-'} – ${item.kendaraan.nopol || ''}`.trim();

            let selesai = new Date(mulai);
            if (durSat === 'hari')       selesai.setDate(selesai.getDate() + durVal);
            else if (durSat === 'tahun') selesai.setFullYear(selesai.getFullYear() + durVal);
            else                         selesai.setMonth(selesai.getMonth() + durVal);

            return `<div class="flex items-center justify-between bg-indigo-50 border border-indigo-200 rounded-lg px-3 py-2">
                <div class="flex items-center gap-2 min-w-0">
                    <i class="fa fa-car text-indigo-400 text-xs flex-shrink-0"></i>
                    <span class="text-xs font-semibold text-gray-800 truncate">${label}</span>
                    <span class="text-[10px] text-indigo-500 flex-shrink-0">(${durVal} ${satLabel})</span>
                </div>
                <span class="ml-3 flex-shrink-0 text-xs font-bold text-indigo-700">
                    ${mulai.toLocaleDateString('id-ID', opts)} – ${selesai.toLocaleDateString('id-ID', opts)}
                </span>
            </div>`;
        }).filter(Boolean).join('');

        selesaiList.innerHTML = rows || '<p class="text-xs text-gray-400">Tidak ada kendaraan</p>';
        selesaiWrap.classList.remove('hidden');
    }

    // ── Approve modal ──────────────────────────────
    function openApproveModal(btn) {
        const id        = btn.dataset.id;
        const noKontrak = btn.dataset.no;
        document.getElementById('approveForm').action = `/admin/kontrak/${id}/approve`;
        document.getElementById('approve_subtitle').textContent = noKontrak;

        // Reset file input & preview
        const fi = document.getElementById('approve_file_input');
        if (fi) fi.value = '';
        const preview = document.getElementById('approveFilePreview');
        if (preview) preview.classList.add('hidden');
        const err = document.getElementById('approve_file_error');
        if (err) err.classList.add('hidden');

        // Reset attachment list
        const attInput = document.getElementById('approve_attachments');
        if (attInput) attInput.value = '';
        const attList = document.getElementById('approveAttachmentList');
        if (attList) attList.innerHTML = '';

        openModal('modalApprove');
    }

    function renderApproveAttachmentList(input) {
        const listEl = document.getElementById('approveAttachmentList');
        if (!listEl) return;
        const files = Array.from(input.files);
        listEl.innerHTML = '';
        files.forEach(function(file) {
            const size = file.size < 1024 * 1024
                ? (file.size / 1024).toFixed(1) + ' KB'
                : (file.size / 1024 / 1024).toFixed(1) + ' MB';
            const item = document.createElement('div');
            item.className = 'flex items-center gap-2 bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs';
            item.innerHTML =
                '<i class="fa fa-paperclip text-gray-400 text-[10px] w-4 text-center flex-shrink-0"></i>' +
                '<span class="flex-1 truncate text-gray-700 font-medium" title="' + file.name + '">' + file.name + '</span>' +
                '<span class="text-gray-400 text-[10px] flex-shrink-0">' + size + '</span>';
            listEl.appendChild(item);
        });
    }

    function switchCreateTab(tab) {
        const t1Btn = document.getElementById('createTab1Btn');
        const t2Btn = document.getElementById('createTab2Btn');
        const c1    = document.getElementById('createTabContent1');
        const c2    = document.getElementById('createTabContent2');
        if (tab === 1) {
            t1Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tl-lg';
            t2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-400 cursor-not-allowed rounded-tr-lg';
            c1.classList.remove('hidden'); c2.classList.add('hidden');
        } else {
            t1Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-blue-600 rounded-tl-lg';
            t2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tr-lg';
            c1.classList.add('hidden'); c2.classList.remove('hidden');
        }
    }

    function goToCreateTab2() {
        // Validasi field wajib di Tab 1
        const required = [
            'create_penawaran_id',
            'create_tanggal_kontrak',
            'create_perjanjian_pembayaran',
            'create_pihak_pertama',
            'create_pihak_kedua',
            'create_contact_kedua',
            'create_no_ktp_kedua',
            'create_alamat_kedua',
        ];
        let valid = true;
        required.forEach(id => {
            const el = document.getElementById(id);
            if (!el || !el.value.trim()) {
                if (el) el.classList.add('border-red-400');
                valid = false;
            } else {
                if (el) el.classList.remove('border-red-400');
            }
        });

        // Validasi tambahan: contact_pertama (No KTP Pihak Pertama)
        const contactPertama = document.getElementById('create_contact_pertama') || document.querySelector('[name="contact_pertama"]');
        if (contactPertama && !contactPertama.value.trim()) {
            contactPertama.classList.add('border-red-400');
            valid = false;
        } else if (contactPertama) {
            contactPertama.classList.remove('border-red-400');
        }

        // Validasi jenis_pelanggan (select)
        const jenisSel = document.getElementById('create_jenis_pelanggan');
        if (jenisSel && !jenisSel.value) {
            jenisSel.classList.add('border-red-400');
            valid = false;
        } else if (jenisSel) {
            jenisSel.classList.remove('border-red-400');
        }

        // Validasi Diwakili Oleh & Jabatan — selalu wajib
        const perwakilanEl = document.getElementById('create_perwakilan_pihak_kedua');
        const jabatanEl    = document.getElementById('create_jabatan_pihak_kedua');
        if (perwakilanEl && !perwakilanEl.value.trim()) {
            perwakilanEl.classList.add('border-red-400');
            // Pastikan wrapper terlihat agar user tahu ada error
            const wrapper = document.getElementById('create_perwakilan_wrapper');
            if (wrapper) wrapper.classList.remove('hidden');
            valid = false;
        } else if (perwakilanEl) {
            perwakilanEl.classList.remove('border-red-400');
        }
        if (jabatanEl && !jabatanEl.value.trim()) {
            jabatanEl.classList.add('border-red-400');
            const wrapper = document.getElementById('create_perwakilan_wrapper');
            if (wrapper) wrapper.classList.remove('hidden');
            valid = false;
        } else if (jabatanEl) {
            jabatanEl.classList.remove('border-red-400');
        }

        if (!valid) { alert('Harap lengkapi semua field yang wajib diisi terlebih dahulu.'); return; }

        // ── Auto-resolve placeholder kontrak-spesifik di textarea Tab 2 ──
        const taId = document.getElementById('create_ketentuan_id');
        const taEn = document.getElementById('create_ketentuan_en');

        // Hanya resolve jika textarea masih default (belum diedit manual)
        // Cek apakah nilai textarea sama dengan defaultKetentuan (artinya belum diubah user)
        const isIdDefault = taId && (taId.value === defaultKetentuan.id || taId.value.trim() === '');
        const isEnDefault = taEn && (taEn.value === defaultKetentuan.en || taEn.value.trim() === '');

        if (isIdDefault && taId) {
            taId.value = resolveKontrakPlaceholders(defaultKetentuan.id);
        }
        if (isEnDefault && taEn) {
            taEn.value = resolveKontrakPlaceholders(defaultKetentuan.en);
        }

        // Aktifkan tab 2
        const t2Btn = document.getElementById('createTab2Btn');
        if (t2Btn) { t2Btn.disabled = false; t2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-600 hover:text-blue-600 rounded-tr-lg'; }
        switchCreateTab(2);
    }

    function switchApproveTab(tab) {
        const tab1Btn  = document.getElementById('approveTab1Btn');
        const tab2Btn  = document.getElementById('approveTab2Btn');
        const content1 = document.getElementById('approveTabContent1');
        const content2 = document.getElementById('approveTabContent2');
        if (tab === 1) {
            tab1Btn.className  = 'px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tl-lg';
            tab2Btn.className  = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-400 cursor-not-allowed rounded-tr-lg';
            content1.classList.remove('hidden');
            content2.classList.add('hidden');
        } else {
            tab1Btn.className  = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-blue-600 rounded-tl-lg';
            tab2Btn.className  = 'px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tr-lg';
            content1.classList.add('hidden');
            content2.classList.remove('hidden');
        }
    }

    function onApproveFileChange(input) {
        const preview  = document.getElementById('approveFilePreview');
        const nameEl   = document.getElementById('approveFileName');
        const errEl    = document.getElementById('approve_file_error');
        if (input.files && input.files[0]) {
            if (nameEl)  nameEl.textContent = input.files[0].name;
            if (preview) preview.classList.remove('hidden');
            if (errEl)   errEl.classList.add('hidden');
        } else {
            if (preview) preview.classList.add('hidden');
        }
    }

    function goToApproveTab2() {
        const fi  = document.getElementById('approve_file_input');
        const err = document.getElementById('approve_file_error');
        if (!fi || !fi.files || fi.files.length === 0) {
            if (err) err.classList.remove('hidden');
            fi?.classList.add('border-red-400');
            return;
        }
        if (err) err.classList.add('hidden');
        fi.classList.remove('border-red-400');
        // Aktifkan tab 2
        const tab2Btn = document.getElementById('approveTab2Btn');
        if (tab2Btn) tab2Btn.disabled = false;
        switchApproveTab(2);
    }

    function onApproveTncChange(cb) {
        const submitBtn = document.getElementById('approveSubmitBtn');
        if (!submitBtn) return;
        if (cb.checked) {
            submitBtn.disabled = false;
            submitBtn.className = 'inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-all cursor-pointer';
        } else {
            submitBtn.disabled = true;
            submitBtn.className = 'inline-flex items-center gap-2 bg-gray-200 text-gray-400 text-sm font-semibold px-5 py-2 rounded-xl cursor-not-allowed transition-all';
        }
    }

    // ══════════════════════════════════════════════════════
    // KETENTUAN EDITOR  —  default plain text dari PHP helper
    // ══════════════════════════════════════════════════════
    // Default ketentuan kontrak — placeholder sudah teresolusi dari setting
    const defaultKetentuan = <?php echo json_encode($defaultKetentuan, 15, 512) ?>;

    // Ketentuan per kontrak — sudah fully resolved server-side (setting + kontrak-spesifik)
    // Key = kontrak ID, value = { id: '...', en: '...' }
    const resolvedKetentuan = <?php echo json_encode($resolvedKetentuan, 15, 512) ?>;
    // DEBUG — hapus setelah dicek
    console.log('[resolvedKetentuan]', resolvedKetentuan);

    // Map placeholder → nilai nyata (untuk resolve teks lama di textarea Edit)
    <?php
        $jsReplacements = [
            '{NAMA_PERUSAHAAN}'    => $setting?->nama_perusahaan    ?? 'PT. Anugerah Panca Yoga',
            '{ALAMAT_PERUSAHAAN}'  => $setting?->alamat             ?? 'Jl. Catur No. 16, Menteng Dalam, Tebet, Jakarta Selatan 12870',
            '{TELEPON_PERUSAHAAN}' => $setting?->telepon            ?? '021 - 83792927',
            '{FAX_PERUSAHAAN}'     => $setting?->fax                ?? '021 - 8354565',
            '{NAMA_BANK}'          => $setting?->nama_bank          ?? 'BCA',
            '{NO_REKENING}'        => $setting?->nomor_rekening     ?? '272-1420-878',
            '{ATAS_NAMA}'          => $setting?->atas_nama_rekening ?? $setting?->nama_perusahaan ?? 'PT. Anugerah Panca Yoga',
            '{PPN}'                => (string)($setting?->ppn_default ?? 11),
            '{PPH}'                => (string)($setting?->pph_default ?? 2),
        ];
    ?>
    const settingReplacements = <?php echo json_encode($jsReplacements, 15, 512) ?>;

    /**
     * Ganti semua placeholder setting dalam teks dengan nilai nyata.
     * Digunakan saat mengisi textarea Edit modal agar tidak tampil literal.
     */
    function resolveSettingPlaceholders(text) {
        if (!text) return text;
        let result = text;
        for (const [key, val] of Object.entries(settingReplacements)) {
            // Escape karakter { dan } agar RegExp aman
            const escaped = key.replace(/[{()}]/g, '\\$&');
            result = result.split(key).join(val);
        }
        return result;
    }

    /**
     * Format tanggal ke bahasa Indonesia atau English tanpa library eksternal.
     * @param {Date} date - Objek Date
     * @param {string} lang - 'id' atau 'en'
     * @returns {string} - Format: "26 Agustus 2026" atau "26 August 2026"
     */
    function formatTanggalIndonesia(date, lang = 'id') {
        if (!date || !(date instanceof Date) || isNaN(date)) return '';
        
        const bulanId = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const bulanEn = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        
        const day   = date.getDate();
        const month = lang === 'en' ? bulanEn[date.getMonth()] : bulanId[date.getMonth()];
        const year  = date.getFullYear();
        
        return `${day} ${month} ${year}`;
    }

    /**
     * Ganti placeholder kontrak-spesifik dalam teks dengan nilai dari form Create Tab 1.
     * Placeholder: {DURASI}, {TANGGAL_MULAI}, {TANGGAL_SELESAI}, {TANGGAL_MULAI_EN}, {TANGGAL_SELESAI_EN},
     *              {NAMA_PIHAK_KEDUA}, {ALAMAT_PIHAK_KEDUA}, {KONTAK_PIHAK_KEDUA}
     * @param {string} text - Teks yang mengandung placeholder kontrak-spesifik
     * @returns {string} - Teks dengan placeholder tergantikan
     */
    function resolveKontrakPlaceholders(text) {
        if (!text) return text;

        // Ambil data dari form Tab 1
        const tglKontrakStr = document.getElementById('create_tanggal_kontrak')?.value || '';
        const durasiValue   = parseInt(document.getElementById('hidden_durasi_value')?.value) || 1;
        const durasiSatuan  = (document.getElementById('hidden_durasi_satuan')?.value || 'bulan').toLowerCase();
        const namaPihak2    = document.getElementById('create_pihak_kedua')?.value || '';
        const alamatPihak2  = document.getElementById('create_alamat_kedua')?.value || '';
        const kontakPihak2  = document.getElementById('create_contact_kedua')?.value || '';

        if (!tglKontrakStr) {
            // Jika tanggal kontrak belum diisi, kembalikan teks original tanpa replace
            return text;
        }

        // Parse tanggal mulai
        const mulai = new Date(tglKontrakStr);
        if (isNaN(mulai)) return text;

        // Hitung tanggal selesai berdasarkan durasi (sama seperti logik calcTanggalSelesai)
        let selesai = new Date(mulai);
        if (durasiSatuan === 'hari') {
            selesai.setDate(selesai.getDate() + durasiValue);
        } else if (durasiSatuan === 'tahun') {
            selesai.setFullYear(selesai.getFullYear() + durasiValue);
        } else {
            // bulan (default)
            selesai.setMonth(selesai.getMonth() + durasiValue);
        }

        // Format tanggal
        const mulaiId   = formatTanggalIndonesia(mulai, 'id');
        const selesaiId = formatTanggalIndonesia(selesai, 'id');
        const mulaiEn   = formatTanggalIndonesia(mulai, 'en');
        const selesaiEn = formatTanggalIndonesia(selesai, 'en');

        // Format durasi string: "12 Bulan", "2 Tahun", "30 Hari"
        const satuanLabel = durasiSatuan === 'tahun' ? 'Tahun' : durasiSatuan === 'hari' ? 'Hari' : 'Bulan';
        const durasiStr   = `${durasiValue} ${satuanLabel}`;

        // Build replacement map
        const replacements = {
            '{DURASI}':             durasiStr,
            '{TANGGAL_MULAI}':      mulaiId,
            '{TANGGAL_SELESAI}':    selesaiId,
            '{TANGGAL_MULAI_EN}':   mulaiEn,
            '{TANGGAL_SELESAI_EN}': selesaiEn,
            '{NAMA_PIHAK_KEDUA}':   namaPihak2,
            '{ALAMAT_PIHAK_KEDUA}': alamatPihak2,
            '{KONTAK_PIHAK_KEDUA}': kontakPihak2,
        };

        let result = text;
        for (const [key, val] of Object.entries(replacements)) {
            result = result.split(key).join(val);
        }

        return result;
    }

    // ── Init Create modal Tab 2 ────────────────────────
    function initCreateKetentuan() {
        switchCreateTab(1);
        const t2Btn = document.getElementById('createTab2Btn');
        if (t2Btn) {
            t2Btn.disabled = true;
            t2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-400 cursor-not-allowed rounded-tr-lg';
        }
        // Pastikan field perwakilan tampil sesuai jenis_pelanggan default (perusahaan)
        togglePerwakilanFields('create');
        // Isi textarea dengan default konten
        const taId = document.getElementById('create_ketentuan_id');
        const taEn = document.getElementById('create_ketentuan_en');
        if (taId) taId.value = defaultKetentuan.id;
        if (taEn) taEn.value = defaultKetentuan.en;
    }

    /**
     * Toggle visibility field perwakilan perusahaan berdasarkan jenis_pelanggan
     * @param {string} prefix - 'create', 'approve', atau 'edit'
     */
    function togglePerwakilanFields(prefix) {
        const jenisPelanggan = document.getElementById(`${prefix}_jenis_pelanggan`)?.value;
        const perwakilanWrapper = document.getElementById(`${prefix}_perwakilan_wrapper`);
        const perwakilanInput = document.getElementById(`${prefix}_perwakilan_pihak_kedua`);
        const jabatanInput = document.getElementById(`${prefix}_jabatan_pihak_kedua`);

        if (jenisPelanggan === 'perusahaan') {
            // Show fields dan set required
            if (perwakilanWrapper) perwakilanWrapper.classList.remove('hidden');
            if (perwakilanInput) perwakilanInput.setAttribute('required', 'required');
            if (jabatanInput) jabatanInput.setAttribute('required', 'required');
        } else {
            // Hide fields dan remove required
            if (perwakilanWrapper) perwakilanWrapper.classList.add('hidden');
            if (perwakilanInput) {
                perwakilanInput.removeAttribute('required');
                perwakilanInput.value = ''; // Clear value
            }
            if (jabatanInput) {
                jabatanInput.removeAttribute('required');
                jabatanInput.value = ''; // Clear value
            }
        }
    }

    // ── switchEditTab ──────────────────────────────
    function switchEditTab(tab) {
        const t1 = document.getElementById('editTab1');
        const t2 = document.getElementById('editTab2');
        const b1 = document.getElementById('editTab1Btn');
        const b2 = document.getElementById('editTab2Btn');

        if (tab === 1) {
            t1.classList.remove('hidden');
            t2.classList.add('hidden');
            b1.className = 'px-4 py-2 text-sm font-semibold rounded-tl-lg border-b-2 border-blue-600 text-blue-600 bg-blue-50/50';
            b2.className = 'px-4 py-2 text-sm font-semibold rounded-tr-lg border-b-2 border-transparent text-gray-400 hover:text-gray-600';
        } else {
            t2.classList.remove('hidden');
            t1.classList.add('hidden');
            b2.className = 'px-4 py-2 text-sm font-semibold rounded-tr-lg border-b-2 border-blue-600 text-blue-600 bg-blue-50/50';
            b1.className = 'px-4 py-2 text-sm font-semibold rounded-tl-lg border-b-2 border-transparent text-gray-400 hover:text-gray-600';
        }
    }

    // ── Edit modal ─────────────────────────────────
    function openEditModal(data) {
        document.getElementById('editForm').action = `/admin/kontrak/${data.id}`;
        document.getElementById('edit_penawaran_id').value          = data.penawaran_id ?? '';
        document.getElementById('edit_no_kontrak').value            = data.no_kontrak ?? '';
        document.getElementById('edit_tanggal_kontrak').value       = data.tanggal_kontrak ? data.tanggal_kontrak.substring(0,10) : '';
        document.getElementById('edit_perjanjian_pembayaran').value = data.perjanjian_pembayaran ? data.perjanjian_pembayaran.substring(0,10) : '';
        document.getElementById('edit_pihak_pertama').value         = data.pihak_pertama ?? '';
        document.getElementById('edit_contact_pertama').value       = data.contact_pertama ?? '';
        document.getElementById('edit_pihak_kedua').value           = data.pihak_kedua ?? '';
        document.getElementById('edit_contact_kedua').value         = data.contact_kedua ?? '';
        document.getElementById('edit_no_ktp_kedua').value          = data.no_ktp_kedua ?? '';
        document.getElementById('edit_email_kedua').value           = data.email_kedua ?? '';
        document.getElementById('edit_jenis_pelanggan').value       = data.jenis_pelanggan ?? '';
        document.getElementById('edit_alamat_kedua').value          = data.alamat_kedua ?? '';
        
        // ── Pre-fill perwakilan fields ──
        document.getElementById('edit_perwakilan_pihak_kedua').value = data.perwakilan_pihak_kedua ?? '';
        document.getElementById('edit_jabatan_pihak_kedua').value    = data.jabatan_pihak_kedua ?? '';
        
        const validStatuses = ['dibuat','pending','approved','active','rejected','expired','completed','terminated','selesai-belum lunas'];
        // Status tidak lagi diubah dari form edit — baris berikut dihapus

        // ── Trigger toggle untuk show/hide field perwakilan based on jenis_pelanggan ──
        togglePerwakilanFields('edit');

        // ── Populate Tab 2: textarea ketentuan ──
        const taId = document.getElementById('edit_ketentuan_id');
        const taEn = document.getElementById('edit_ketentuan_en');
        const resolved = resolvedKetentuan[data.id] ?? null;
        if (taId) taId.value = resolved ? resolved.id : defaultKetentuan.id;
        if (taEn) taEn.value = resolved ? resolved.en : defaultKetentuan.en;

        // Reset flag ketentuan_edited — default tidak diedit
        const flagEdited = document.getElementById('edit_ketentuan_edited');
        if (flagEdited) flagEdited.value = '0';

        switchEditTab(1);
        openModal('modalEdit');
    }

    /**
     * Konversi array pasal JSON ke plain text — versi JS dari KontrakHelper::pasalToPlainText()
     * Format: judul pasal di atas, poin bernomor, dipisah baris kosong antar pasal.
     */
    function convertPasalToPlainText(pasalArr) {
        const buildText = (lang) => {
            const lines = [];
            (pasalArr || []).forEach((pasal) => {
                const judul = lang === 'en'
                    ? (pasal.judul_en || pasal.judul_id || '')
                    : (pasal.judul_id || '');

                // Judul (bisa multiline, pisah \n)
                judul.split('\n').forEach(line => {
                    if (line.trim()) lines.push(line.trim().toUpperCase());
                });

                const poin = pasal.poin || [];
                const tipe = pasal.tipe || 'list';

                poin.forEach((p, i) => {
                    const text = lang === 'en' ? (p.en || p.id || '') : (p.id || '');
                    if (!text.trim()) return;
                    if (tipe === 'paragraf') {
                        lines.push(text);
                    } else if (tipe === 'sublist') {
                        lines.push(String.fromCharCode(97 + i) + '. ' + text);
                    } else {
                        lines.push((i + 1) + '. ' + text);
                    }
                });

                lines.push(''); // baris kosong antar pasal
            });

            // Buang trailing baris kosong
            while (lines.length && lines[lines.length - 1].trim() === '') lines.pop();
            return lines.join('\n');
        };

        return { id: buildText('id'), en: buildText('en') };
    }

    // ── Detail modal ───────────────────────────────
    function openDetailModal(data) {
        const fmt = (d) => {
            if (!d) return '-';
            const dt = new Date(d);
            return dt.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        };
        const fileLink = (path, label) => {
            if (!path) return `<p class="text-xs text-gray-400 mb-1">${label}</p><span class="text-xs text-gray-400">Tidak ada file</span>`;
            const parts  = path.split('/');
            const raw    = parts[parts.length - 1];
            const idx    = raw.indexOf('_');
            const fname  = idx !== -1 ? raw.substring(idx + 1) : raw;
            const isRed  = label.includes('Draft') ? 'bg-red-50 text-red-700 border-red-200' : 'bg-blue-50 text-blue-700 border-blue-200';
            return `<p class="text-xs text-gray-400 mb-1">${label}</p>
                <a href="/${path}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium ${isRed} border transition-colors max-w-full hover:opacity-80">
                    <i class="fa fa-file-pdf text-xs flex-shrink-0"></i>
                    <span class="truncate">${fname}</span>
                </a>`;
        };

        document.getElementById('d_no_kontrak').textContent   = data.no_kontrak ?? '-';
        document.getElementById('d_penawaran').textContent    = data.penawaran?.no_penawaran ?? '-';
        document.getElementById('d_perjanjian').textContent   = fmt(data.perjanjian_pembayaran);
        document.getElementById('d_pihak1').textContent       = data.pihak_pertama ?? '-';
        document.getElementById('d_pihak2').textContent       = data.pihak_kedua ?? '-';
        document.getElementById('d_durasi').textContent       = data.durasi_value ? `${data.durasi_value} ${data.durasi_satuan}` : '-';
        document.getElementById('d_tgl_mulai').textContent    = fmt(data.tanggal_kontrak);
        document.getElementById('d_tgl_selesai').textContent  = fmt(data.tanggal_selesai);

        // Status badge
        const statusColors = {
            'active':              'bg-green-100 text-green-700',
            'approved':            'bg-indigo-100 text-indigo-700',
            'completed':           'bg-blue-100 text-blue-700',
            'pending':             'bg-yellow-100 text-yellow-700',
            'rejected':            'bg-red-100 text-red-600',
            'expired':             'bg-gray-100 text-gray-600',
            'terminated':          'bg-gray-800 text-white',
            'selesai-belum lunas': 'bg-orange-100 text-orange-700',
        };
        const st = data.status ?? '-';
        const stClass = statusColors[st] || 'bg-gray-100 text-gray-600';
        document.getElementById('d_status').innerHTML =
            `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold ${stClass}">${st.charAt(0).toUpperCase() + st.slice(1)}</span>`;

        // Kendaraan
        const kList = document.getElementById('d_kendaraan_list');
        const items = data.penawaran?.items ?? [];
        if (items.length === 0) {
            kList.innerHTML = '<p class="text-xs text-gray-400">Tidak ada kendaraan</p>';
        } else {
            kList.innerHTML = items.map(item => {
                const k = item.kendaraan;
                if (!k) return '';
                const kStColors = {'tersedia':'bg-green-100 text-green-700','disewa':'bg-blue-100 text-blue-700','selesai-belum lunas':'bg-orange-100 text-orange-700'};
                const kStClass = kStColors[k.status_kendaraan] || 'bg-gray-100 text-gray-600';
                return `<div class="flex items-center gap-2 p-2.5 rounded-lg bg-gray-50 border border-gray-100">
                    <i class="fa fa-car text-gray-400 text-xs"></i>
                    <span class="text-xs font-semibold text-gray-800">${k.merk ?? '-'}</span>
                    <span class="font-mono text-xs text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded">${k.nopol ?? '-'}</span>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold ${kStClass}">${k.status_kendaraan ?? '-'}</span>
                </div>`;
            }).join('');
        }

        // File
        document.getElementById('d_file_draft_wrap').innerHTML        = fileLink(data.file_draft,         'Draft PDF');
        document.getElementById('d_file_kontrak_wrap').innerHTML      = fileLink(data.file_kontrak,       'File Kontrak TTD');
        document.getElementById('d_file_persyaratan_wrap').innerHTML  = fileLink(data.file_persyaratan,   'File Persyaratan');

        // Attachments
        const attachWrap = document.getElementById('d_file_attachments_wrap');
        const attachList = document.getElementById('d_file_attachments_list');
        let attachments = data.file_attachments;
        if (typeof attachments === 'string') {
            try { attachments = JSON.parse(attachments); } catch (e) { attachments = []; }
        }
        if (!Array.isArray(attachments)) attachments = [];
        if (attachments && attachments.length > 0) {
            attachList.innerHTML = attachments.map(att => {
                const name = att.name ?? att.path?.split('/').pop() ?? 'file';
                const path = att.path ?? '';
                const ext  = name.split('.').pop().toLowerCase();
                const isPdf = ext === 'pdf';
                return `<a href="/${path}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200 transition-colors hover:opacity-80 max-w-[200px]">
                            <i class="fa ${isPdf ? 'fa-file-pdf' : 'fa-file'} text-xs flex-shrink-0"></i>
                            <span class="truncate">${name}</span>
                        </a>`;
            }).join('');
            attachWrap.classList.remove('hidden');
        } else {
            attachList.innerHTML = '';
            attachWrap.classList.add('hidden');
        }

        openModal('modalDetail');
    }

    // ── Customer autosuggest (tambah kontrak & approve) ──────────
    const _customerSearchUrl = "<?php echo e(route('penawaran.customer-search')); ?>";
    let _customerTimer = null;

    function setupCustomerAutosuggest(inputEl, listEl, noKtpEl, alamatEl, jenisEl, emailEl, contactEl) {
        if (!inputEl || !listEl) return;
        inputEl.addEventListener('input', function () {
            clearTimeout(_customerTimer);
            const q = this.value.trim();
            if (q.length < 1) { listEl.classList.add('hidden'); return; }
            _customerTimer = setTimeout(() => {
                fetch(_customerSearchUrl + '?q=' + encodeURIComponent(q))
                    .then(r => r.json())
                    .then(results => {
                        listEl.innerHTML = '';
                        if (!results.length) { listEl.classList.add('hidden'); return; }
                        results.forEach(member => {
                            const li = document.createElement('li');
                            li.className = 'px-3 py-2 cursor-pointer hover:bg-blue-50 text-gray-700 text-sm';
                            li.textContent = member.nama_pelanggan;
                            li.addEventListener('mousedown', function (e) {
                                e.preventDefault();
                                inputEl.value = member.nama_pelanggan;
                                if (noKtpEl)   noKtpEl.value   = member.no_ktp          ?? '';
                                if (alamatEl)  alamatEl.value  = member.alamat           ?? '';
                                if (jenisEl)   jenisEl.value   = member.jenis_pelanggan  ?? '';
                                if (emailEl)   emailEl.value   = member.email_pelanggan  ?? '';
                                if (contactEl) contactEl.value = member.kontak_pelanggan ?? '';
                                listEl.classList.add('hidden');
                            });
                            listEl.appendChild(li);
                        });
                        listEl.classList.remove('hidden');
                    })
                    .catch(() => listEl.classList.add('hidden'));
            }, 300);
        });
        inputEl.addEventListener('blur', () => setTimeout(() => listEl.classList.add('hidden'), 200));
        inputEl.addEventListener('focus', function () {
            if (this.value.trim().length > 0) this.dispatchEvent(new Event('input'));
        });
    }

    // Aktifkan autosuggest untuk form tambah kontrak
    setupCustomerAutosuggest(
        document.getElementById('create_customer_name'),
        document.getElementById('create_customer_list'),
        document.getElementById('create_no_ktp_kedua'),
        document.getElementById('create_alamat_kedua'),
        document.getElementById('create_jenis_pelanggan'),
        document.getElementById('create_email_kedua'),
        document.getElementById('create_contact_kedua')
    );
</script>

<script>
// ========================================
// CHART INITIALIZATION — KONTRAK
// ========================================
const kontrakChartManager = new ChartManager();

document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('chartFilterChange', function (e) {
        if (e.detail.filterId === 'kontrakChartFilter') {
            const filters = {
                filter_type: e.detail.filterType,
                start_date:  e.detail.startDate,
                end_date:    e.detail.endDate,
            };
            if (e.detail.specificYear) filters.specific_year = e.detail.specificYear;
            if (!kontrakChartManager.hasChart('kontrakBarChart')) {
                initKontrakCharts(filters);
            } else {
                updateKontrakCharts(filters);
            }
        }
    });
});

async function initKontrakCharts(filters) {
    try {
        await kontrakChartManager.initChartsFromAPI('kontrak', {
            pie:  'kontrakPieChart',
            bar:  'kontrakBarChart',
            line: 'kontrakLineChart',
        }, filters, { accentLine: true });
    } catch (error) {
        console.error('Error loading kontrak charts:', error);
    }
}

async function updateKontrakCharts(filters) {
    try {
        const isScrollable = filters.filter_type === 'custom';
        await kontrakChartManager.updateChartsFromAPI('kontrak', {
            pie:  'kontrakPieChart',
            bar:  'kontrakBarChart',
            line: 'kontrakLineChart',
        }, filters, { scrollable: isScrollable, accentLine: true }, { scrollable: isScrollable });
    } catch (error) {
        console.error('Error updating kontrak charts:', error);
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/kontrak/index.blade.php ENDPATH**/ ?>