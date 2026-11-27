<?php $__env->startSection('title', 'Purchase Order Approval'); ?>
<?php $__env->startSection('content'); ?>
<div class="space-y-6 p-5">

    <?php if(session('success')): ?>
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <i class="fa fa-check-circle text-green-500"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i class="fa fa-exclamation-circle text-red-500"></i> <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('warning')): ?>
        <div class="flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
            <i class="fa fa-exclamation-triangle text-amber-500"></i> <?php echo e(session('warning')); ?>

        </div>
    <?php endif; ?>

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Purchase Order</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola approval purchase order dari pengeluaran kendaraan</p>
        </div>
    </div>

    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center">
                    <i class="fa fa-file-invoice text-indigo-600 text-sm"></i>
                </span>
                <p class="text-xs text-gray-500 font-medium">Total PO</p>
            </div>
            <h2 class="text-2xl font-bold text-indigo-600"><?php echo e($totalPO); ?></h2>
            <p class="text-xs text-gray-400 mt-1">Semua pengajuan</p>
        </div>
        <div class="bg-white rounded-2xl border border-yellow-100 p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-8 rounded-xl bg-yellow-100 flex items-center justify-center">
                    <i class="fa fa-clock text-yellow-600 text-sm"></i>
                </span>
                <p class="text-xs text-gray-500 font-medium">Pending</p>
            </div>
            <h2 class="text-2xl font-bold text-yellow-600"><?php echo e($totalPending); ?></h2>
            <p class="text-xs text-gray-400 mt-1">Rp <?php echo e(number_format($nominalPending, 0, ',', '.')); ?></p>
            <p class="text-[10px] text-gray-300 mt-0.5">item menunggu persetujuan</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-100 p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <i class="fa fa-check-circle text-emerald-600 text-sm"></i>
                </span>
                <p class="text-xs text-gray-500 font-medium">Disetujui</p>
            </div>
            <h2 class="text-2xl font-bold text-emerald-600"><?php echo e($totalApproved); ?></h2>
            <p class="text-xs text-gray-400 mt-1">Rp <?php echo e(number_format($nominalApproved, 0, ',', '.')); ?></p>
            <p class="text-[10px] text-gray-300 mt-0.5">item disetujui</p>
        </div>
        <div class="bg-white rounded-2xl border border-red-100 p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center">
                    <i class="fa fa-times-circle text-red-600 text-sm"></i>
                </span>
                <p class="text-xs text-gray-500 font-medium">Ditolak</p>
            </div>
            <h2 class="text-2xl font-bold text-red-600"><?php echo e($totalRejected); ?></h2>
            <p class="text-xs text-gray-400 mt-1">Rp <?php echo e(number_format($nominalRejected, 0, ',', '.')); ?></p>
            <p class="text-[10px] text-gray-300 mt-0.5">item ditolak</p>
        </div>
    </div>

    
    <?php
        $sourceList = $sourceTypes->keys()->map(fn($s) => ['id' => $s, 'nama' => ucfirst(str_replace('_', ' ', $s))]);
    ?>
    <?php if (isset($component)) { $__componentOriginal1f52b9f47036049feb1cc8fcc04bab07 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'poChartFilter','defaultFilter' => 'year','showCustomRange' => true,'showCategoryFilter' => true,'categories' => $sourceList]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'poChartFilter','defaultFilter' => 'year','showCustomRange' => true,'showCategoryFilter' => true,'categories' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sourceList)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'poChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status PO','pieId' => 'poPieChart','barTitle' => 'Nominal PO per Bulan','barId' => 'poBarChart','lineTitle' => 'Trend PO','lineId' => 'poLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'poChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status PO','pieId' => 'poPieChart','barTitle' => 'Nominal PO per Bulan','barId' => 'poBarChart','lineTitle' => 'Trend PO','lineId' => 'poLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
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

    
    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">

        
        <div class="border-b border-gray-200">
            <nav class="flex gap-0 -mb-px overflow-x-auto">
                <?php $__currentLoopData = [
                    ['label' => 'Semua',    'status' => 'semua',    'count' => $totalPO,       'color' => 'blue'],
                    ['label' => 'Pending',  'status' => 'Pending',  'count' => $totalPending,  'color' => 'yellow'],
                    ['label' => 'Disetujui','status' => 'Disetujui','count' => $totalApproved, 'color' => 'green'],
                    ['label' => 'Ditolak',  'status' => 'Ditolak',  'count' => $totalRejected, 'color' => 'red'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $isActive = $statusFilter === $tab['status']; ?>
                    <a href="<?php echo e(route('purchase-order.index', array_merge(request()->except('status'), ['status' => $tab['status']]))); ?>"
                        class="flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 whitespace-nowrap transition-colors
                            <?php echo e($isActive ? 'border-blue-600 text-blue-600 bg-blue-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'); ?>">
                        <span><?php echo e($tab['label']); ?></span>
                        <?php $bc = match($tab['color']){'green'=>'bg-green-100 text-green-700','red'=>'bg-red-100 text-red-700','yellow'=>'bg-yellow-100 text-yellow-700','blue'=>'bg-blue-100 text-blue-700',default=>'bg-gray-100 text-gray-700'}; ?>
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full <?php echo e($bc); ?>"><?php echo e($tab['count']); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>

        
        <div class="flex flex-wrap items-center gap-3 px-5 py-3 border-b border-gray-100 bg-gray-50/50">
            <div class="flex-1 text-xs text-gray-500">
                Menampilkan <span class="font-semibold text-gray-700"><?php echo e($data->total()); ?></span> data
            </div>

            
            <form method="GET" action="<?php echo e(route('purchase-order.index')); ?>" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="status" value="<?php echo e($statusFilter); ?>">
                <input type="hidden" name="sort" value="<?php echo e($sort); ?>">

                <span class="text-xs text-gray-500 whitespace-nowrap">Jenis:</span>
                <select name="source_type"
                    class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400">
                    <option value="">Semua Jenis</option>
                    <?php $__currentLoopData = $sourceTypes->keys(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st); ?>" <?php echo e($sourceFilter === $st ? 'selected' : ''); ?>>
                            <?php echo e(ucwords(str_replace('_', ' ', $st))); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <span class="text-xs text-gray-500 whitespace-nowrap">Tahun:</span>
                <select name="tahun"
                    class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400">
                    <option value="">Semua Tahun</option>
                    <?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $yr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($yr); ?>" <?php echo e(($tahunFilter ?? '') == $yr ? 'selected' : ''); ?>><?php echo e($yr); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <button type="submit"
                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors">
                    <i class="fa fa-filter text-xs"></i> Filter
                </button>
                <?php if($sourceFilter || $tahunFilter): ?>
                    <a href="<?php echo e(route('purchase-order.index', ['status' => $statusFilter, 'sort' => $sort])); ?>"
                        class="px-3 py-1.5 text-xs text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        Reset
                    </a>
                <?php endif; ?>
            </form>

            
            <div class="flex items-center gap-2">
                <span class="text-xs text-gray-500 whitespace-nowrap">Urutkan:</span>
                <a href="<?php echo e(route('purchase-order.index', array_merge(request()->except('sort'), ['sort' => 'terbaru']))); ?>"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors
                        <?php echo e($sort === 'terbaru' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'); ?>">
                    <i class="fa fa-sort-down"></i> Terbaru
                </a>
                <a href="<?php echo e(route('purchase-order.index', array_merge(request()->except('sort'), ['sort' => 'terlama']))); ?>"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors
                        <?php echo e($sort === 'terlama' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'); ?>">
                    <i class="fa fa-sort-up"></i> Terlama
                </a>
            </div>
        </div>

        
        <?php
            $grouped = $data->getCollection()->groupBy(function($po) {
                return ucwords(str_replace('_', ' ', $po->source_type ?? 'Lainnya'));
            });

            $jenisConfig = [
                'Gps'           => ['icon'=>'fa fa-satellite-dish', 'color'=>'green'],
                'Gps Perpanjang'=> ['icon'=>'fa fa-rotate-right',   'color'=>'green'],
                'Asuransi Kendaraan'         => ['icon'=>'fa fa-shield',      'color'=>'purple'],
                'Asuransi Kendaraan Perpanjang' => ['icon'=>'fa fa-shield',   'color'=>'purple'],
                'Pajak'         => ['icon'=>'fa fa-receipt',        'color'=>'blue'],
                'Pajak Perpanjang' => ['icon'=>'fa fa-rotate-right','color'=>'blue'],
                'Kir'           => ['icon'=>'fa fa-clipboard-check','color'=>'teal'],
                'Kir Perpanjang'=> ['icon'=>'fa fa-rotate-right',   'color'=>'teal'],
                'Stnk'          => ['icon'=>'fa fa-id-card',        'color'=>'indigo'],
                'Service Part'  => ['icon'=>'fa fa-wrench',         'color'=>'orange'],
                'Service Asuransi' => ['icon'=>'fa fa-tools',       'color'=>'orange'],
                'Service Incident' => ['icon'=>'fa fa-exclamation-triangle', 'color'=>'red'],
                'Lainnya'       => ['icon'=>'fa fa-file-invoice',   'color'=>'gray'],
            ];
            $colorMap = [
                'green'  => ['bg'=>'bg-green-50',  'border'=>'border-green-200',  'text'=>'text-green-700',  'hdr'=>'bg-green-50/40'],
                'blue'   => ['bg'=>'bg-blue-50',   'border'=>'border-blue-200',   'text'=>'text-blue-700',   'hdr'=>'bg-blue-50/40'],
                'purple' => ['bg'=>'bg-purple-50', 'border'=>'border-purple-200', 'text'=>'text-purple-700', 'hdr'=>'bg-purple-50/40'],
                'orange' => ['bg'=>'bg-orange-50', 'border'=>'border-orange-200', 'text'=>'text-orange-700', 'hdr'=>'bg-orange-50/40'],
                'teal'   => ['bg'=>'bg-teal-50',   'border'=>'border-teal-200',   'text'=>'text-teal-700',   'hdr'=>'bg-teal-50/40'],
                'indigo' => ['bg'=>'bg-indigo-50', 'border'=>'border-indigo-200', 'text'=>'text-indigo-700', 'hdr'=>'bg-indigo-50/40'],
                'gray'   => ['bg'=>'bg-gray-50',   'border'=>'border-gray-200',   'text'=>'text-gray-600',   'hdr'=>'bg-gray-50/40'],
                'red'    => ['bg'=>'bg-red-50',    'border'=>'border-red-200',    'text'=>'text-red-700',    'hdr'=>'bg-red-50/40'],
            ];
        ?>

        <?php if($data->isEmpty()): ?>
            <div class="text-center py-16 text-gray-400 text-sm">
                <i class="fa fa-inbox text-4xl mb-3 block text-gray-300"></i>
                Belum ada Purchase Order
            </div>
        <?php else: ?>
            <div class="divide-y divide-gray-100">
            <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $cfg = $jenisConfig[$jenis] ?? ['icon'=>'fa fa-file-invoice','color'=>'gray'];
                    $clr = $colorMap[$cfg['color']] ?? $colorMap['gray'];
                    $gIdx = $loop->index;

                    // Hitung nominal & count per item (bukan per PO)
                    // GPS punya gps_items di source_data — hitung tiap sub-item
                    $totalGrp        = 0; // pending + approved (ditolak tidak masuk)
                    $nominalApproved = 0;
                    $nominalRejected = 0;
                    $nominalPending  = 0;
                    $grpPending  = 0;
                    $grpApproved = 0;
                    $grpRejected = 0;
                    foreach ($items as $_po) {
                        $_sd    = $_po->source_data ?? [];
                        $_gpsI  = $_sd['gps_items'] ?? [];
                        $_dec   = $_sd['item_decisions'] ?? [];
                        $_parts = $_sd['parts'] ?? [];
                        $_kejad = $_sd['kejadians'] ?? [];
                        $_locked = array_map('intval', $_sd['locked_approved_idx'] ?? []);

                        if (!empty($_gpsI)) {
                            if (!empty($_dec)) {
                                // Sudah ada keputusan per item
                                $_decColl = collect($_dec)->keyBy(fn($d) => (int)($d['idx'] ?? -1));
                                foreach ($_gpsI as $_gi => $_gitem) {
                                    $_iNom = (int)($_gitem['biaya_sewa'] ?? 0);
                                    if ($_decColl->has((int)$_gi) && ($_decColl[(int)$_gi]['action'] ?? '') === 'approved') {
                                        $grpApproved++;
                                        $nominalApproved += $_iNom;
                                    } elseif ($_decColl->has((int)$_gi) && ($_decColl[(int)$_gi]['action'] ?? '') === 'rejected') {
                                        $grpRejected++;
                                        $nominalRejected += $_iNom;
                                    } elseif (in_array((int)$_gi, $_locked)) {
                                        // Item locked (approved dari partial sebelumnya, tidak ada di decisions lagi)
                                        $grpApproved++;
                                        $nominalApproved += $_iNom;
                                    } else {
                                        // Sisa yang belum diproses → Pending
                                        $grpPending++;
                                        $nominalPending += $_iNom;
                                    }
                                }
                            } elseif (!empty($_locked)) {
                                // PO Pending dengan locked (resubmit kedua kali) — item_decisions kosong
                                foreach ($_gpsI as $_gi => $_gitem) {
                                    $_iNom = (int)($_gitem['biaya_sewa'] ?? 0);
                                    if (in_array((int)$_gi, $_locked)) {
                                        $grpApproved++;
                                        $nominalApproved += $_iNom;
                                    } else {
                                        $grpPending++;
                                        $nominalPending += $_iNom;
                                    }
                                }
                            } else {
                                // Belum diproses — semua item ikut status PO
                                $_poNom = (int)($_po->total_harga ?? 0);
                                $cnt    = count($_gpsI);
                                if ($_po->status === 'Pending') {
                                    $grpPending     += $cnt;
                                    $nominalPending += $_poNom;
                                } elseif ($_po->status === 'Disetujui') {
                                    $grpApproved     += $cnt;
                                    $nominalApproved += $_poNom;
                                } elseif ($_po->status === 'Ditolak') {
                                    $grpRejected     += $cnt;
                                    $nominalRejected += $_poNom;
                                }
                            }
                        } elseif (!empty($_parts) && in_array($_po->source_type, ['service_part', 'service_incident'])) {
                            // service_part / service_incident: hitung per-part
                            $_decMap = collect($_dec)->keyBy(fn($d) => (int)($d['idx'] ?? -1));
                            foreach ($_parts as $_pi => $_part) {
                                $_iNom = (int)($_part['biaya'] ?? 0);
                                if ($_decMap->has((int)$_pi) && ($_decMap[(int)$_pi]['action'] ?? '') === 'approved') {
                                    $grpApproved++;
                                    $nominalApproved += $_iNom;
                                } elseif ($_decMap->has((int)$_pi) && ($_decMap[(int)$_pi]['action'] ?? '') === 'rejected') {
                                    $grpRejected++;
                                    $nominalRejected += $_iNom;
                                } elseif (in_array((int)$_pi, $_locked)) {
                                    // Item locked (approved dari partial sebelumnya, tidak ada di decisions lagi)
                                    $grpApproved++;
                                    $nominalApproved += $_iNom;
                                } elseif ($_po->status === 'Disetujui') {
                                    $grpApproved++;
                                    $nominalApproved += $_iNom;
                                } else {
                                    $grpPending++;
                                    $nominalPending += $_iNom;
                                }
                            }
                        } elseif (!empty($_kejad) && $_po->source_type === 'service_asuransi') {
                            // service_asuransi: hitung per-kejadian
                            $_decMap = collect($_dec)->keyBy(fn($d) => (int)($d['idx'] ?? -1));
                            foreach ($_kejad as $_ki => $_kej) {
                                $_iNom = (int)($_kej['biaya'] ?? 0);
                                if ($_decMap->has((int)$_ki) && ($_decMap[(int)$_ki]['action'] ?? '') === 'approved') {
                                    $grpApproved++;
                                    $nominalApproved += $_iNom;
                                } elseif ($_decMap->has((int)$_ki) && ($_decMap[(int)$_ki]['action'] ?? '') === 'rejected') {
                                    $grpRejected++;
                                    $nominalRejected += $_iNom;
                                } elseif (in_array((int)$_ki, $_locked)) {
                                    $grpApproved++;
                                    $nominalApproved += $_iNom;
                                } elseif ($_po->status === 'Disetujui') {
                                    $grpApproved++;
                                    $nominalApproved += $_iNom;
                                } else {
                                    $grpPending++;
                                    $nominalPending += $_iNom;
                                }
                            }
                        } else {
                            // Non-GPS / fallback: 1 PO = 1 item
                            $_poNom = (int)($_po->total_harga ?? 0);
                            if ($_po->status === 'Pending') {
                                $grpPending++;
                                $nominalPending += $_poNom;
                            } elseif ($_po->status === 'Disetujui') {
                                $grpApproved++;
                                $nominalApproved += $_poNom;
                            } elseif ($_po->status === 'Ditolak') {
                                $grpRejected++;
                                $nominalRejected += $_poNom;
                            }
                        }
                    }
                    $totalGrp = $nominalApproved + $nominalPending;
                ?>

                <div>
                    
                    <div class="w-full flex items-center gap-3 px-5 py-3.5 hover:bg-gray-50 transition-colors cursor-pointer <?php echo e($clr['hdr']); ?>"
                        onclick="togglePoGroup(<?php echo e($gIdx); ?>)">
                        <i id="po-grp-chevron-<?php echo e($gIdx); ?>"
                            class="fa fa-chevron-right text-[11px] text-gray-400 transition-transform duration-200 flex-shrink-0"></i>
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 <?php echo e($clr['bg']); ?> border <?php echo e($clr['border']); ?>">
                            <i class="<?php echo e($cfg['icon']); ?> <?php echo e($clr['text']); ?> text-sm"></i>
                        </span>
                        <span class="text-sm font-bold text-gray-800"><?php echo e($jenis); ?></span>
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full"><?php echo e($items->count()); ?> PO</span>

                        
                        <?php if(($statusFilter ?? '') === 'semua'): ?>
                        <span class="flex items-center gap-1">
                            <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700">
                                Pending: <?php echo e($grpPending); ?>

                            </span>
                            <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700">
                                Disetujui: <?php echo e($grpApproved); ?>

                            </span>
                            <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700">
                                Ditolak: <?php echo e($grpRejected); ?>

                            </span>
                        </span>
                        <?php endif; ?>

                    </div>

                    
                    <div id="po-grp-body-<?php echo e($gIdx); ?>" class="hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50/80 border-b border-gray-100">
                                        <th class="w-6 px-2 py-2.5"></th>
                                        <th class="text-left text-[11px] font-semibold uppercase text-gray-400 px-4 py-2.5">Kendaraan</th>
                                        <th class="text-left text-[11px] font-semibold uppercase text-gray-400 px-4 py-2.5">Vendor</th>
                                        <th class="text-left text-[11px] font-semibold uppercase text-gray-400 px-4 py-2.5">Pemohon</th>
                                        <th class="text-left text-[11px] font-semibold uppercase text-gray-400 px-4 py-2.5">Departemen</th>
                                        <th class="text-left text-[11px] font-semibold uppercase text-gray-400 px-4 py-2.5">Items</th>
                                        <th class="text-right text-[11px] font-semibold uppercase text-gray-400 px-4 py-2.5">Total Harga</th>
                                        <th class="text-left text-[11px] font-semibold uppercase text-gray-400 px-4 py-2.5">Status</th>
                                        <th class="text-center text-[11px] font-semibold uppercase text-gray-400 px-4 py-2.5">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $poIdx => $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $poRowId      = 'po-row-' . $gIdx . '-' . $poIdx;
                                        $sourceData   = $po->source_data ?? [];
                                        $allGpsItems  = $sourceData['gps_items'] ?? [];
                                        $poDecMap     = collect($sourceData['item_decisions'] ?? [])->keyBy('idx');

                                        // Filter GPS items sesuai tab
                                        $lockedApprovedIdx = array_map('intval', $sourceData['locked_approved_idx'] ?? []);
                                        if ($poDecMap->isNotEmpty()) {
                                            if ($statusFilter === 'Disetujui') {
                                                // Tab Disetujui: tampilkan approved + locked + item tanpa keputusan (pending/resubmit)
                                                // Exclude hanya yang rejected
                                                $gpsItems = collect($allGpsItems)
                                                    ->filter(fn($g, $i) =>
                                                        ($poDecMap[$i]['action'] ?? '') !== 'rejected'
                                                        || !$poDecMap->has($i)
                                                    )
                                                    ->map(fn($g, $i) => array_merge($g, ['_orig_idx' => $i]))
                                                    ->values()->all();
                                            } elseif ($statusFilter === 'Ditolak') {
                                                // Tab Ditolak: hanya yang rejected
                                                $gpsItems = collect($allGpsItems)
                                                    ->filter(fn($g, $i) => $poDecMap->has($i) && ($poDecMap[$i]['action'] ?? '') === 'rejected')
                                                    ->map(fn($g, $i) => array_merge($g, ['_orig_idx' => $i]))
                                                    ->values()->all();
                                            } elseif ($statusFilter === 'Pending') {
                                                // Tab Pending: exclude locked & approved
                                                $gpsItems = collect($allGpsItems)
                                                    ->filter(fn($g, $i) =>
                                                        !in_array($i, $lockedApprovedIdx)
                                                        && ($poDecMap[$i]['action'] ?? '') !== 'approved'
                                                    )
                                                    ->map(fn($g, $i) => array_merge($g, ['_orig_idx' => $i]))
                                                    ->values()->all();
                                            } else {
                                                // Tab Semua: tampilkan semua dengan _orig_idx
                                                $gpsItems = collect($allGpsItems)
                                                    ->map(fn($g, $i) => array_merge($g, ['_orig_idx' => $i]))
                                                    ->values()->all();
                                            }
                                        } elseif (!empty($lockedApprovedIdx)) {
                                            // Tidak ada item_decisions tapi ada locked (PO Pending resubmit kedua)
                                            if ($statusFilter === 'Disetujui') {
                                                // Tab Disetujui: hanya yang locked
                                                $gpsItems = collect($allGpsItems)
                                                    ->filter(fn($g, $i) => in_array($i, $lockedApprovedIdx))
                                                    ->map(fn($g, $i) => array_merge($g, ['_orig_idx' => $i]))
                                                    ->values()->all();
                                            } elseif ($statusFilter === 'Pending') {
                                                // Tab Pending: yang tidak locked
                                                $gpsItems = collect($allGpsItems)
                                                    ->filter(fn($g, $i) => !in_array($i, $lockedApprovedIdx))
                                                    ->map(fn($g, $i) => array_merge($g, ['_orig_idx' => $i]))
                                                    ->values()->all();
                                            } elseif ($statusFilter === 'Ditolak') {
                                                // Tab Ditolak: kosong (tidak ada rejected)
                                                $gpsItems = [];
                                            } else {
                                                $gpsItems = collect($allGpsItems)
                                                    ->map(fn($g, $i) => array_merge($g, ['_orig_idx' => $i]))
                                                    ->values()->all();
                                            }
                                        } else {
                                            // PO baru atau fallback: backend sudah mem-filter, tampilkan semua
                                            $gpsItems = collect($allGpsItems)
                                                ->map(fn($g, $i) => array_merge($g, ['_orig_idx' => $i]))
                                                ->values()->all();
                                        }

                                        $hasItems = !empty($allGpsItems) || (in_array($po->source_type, ['service_part', 'service_incident']) && !empty($sourceData['parts'])) || ($po->source_type === 'service_asuransi' && !empty($sourceData['kejadians'])) || in_array($po->source_type, ['pajak', 'pajak_perpanjang', 'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang', 'kir', 'kir_perpanjang', 'stnk']);
                                    ?>
                                    
                                    <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50/40 hover:bg-blue-50/30 transition-colors <?php echo e($hasItems ? 'cursor-pointer' : ''); ?>"
                                        <?php if($hasItems): ?> onclick="togglePoRow('<?php echo e($poRowId); ?>')" <?php endif; ?>>
                                        <td class="px-2 py-3 text-center">
                                            <?php if($hasItems): ?>
                                                <i id="chv-<?php echo e($poRowId); ?>" class="fa fa-chevron-right text-[10px] text-gray-300 transition-transform duration-200"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-700">
                                            <?php
                                                $kendaraanId = $sourceData['kendaraan_id'] ?? null;
                                                $kendaraan = $kendaraanId ? \App\Models\Kendaraan::find($kendaraanId) : null;
                                            ?>
                                            <?php if($kendaraan): ?>
                                                <span class="font-semibold"><?php echo e($kendaraan->nopol); ?></span>
                                                <span class="text-gray-400 text-[10px] block"><?php echo e($kendaraan->merk); ?></span>
                                            <?php else: ?>
                                                <span class="text-gray-400">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-700"><?php echo e($po->vendor ?? '-'); ?></td>
                                        <td class="px-4 py-3 text-xs text-gray-700"><?php echo e($po->pemohon ?? '-'); ?></td>
                                        <td class="px-4 py-3 text-xs text-gray-700"><?php echo e($po->departemen ?? '-'); ?></td>
                                        <td class="px-4 py-3 text-xs text-gray-700 text-center">
                                            <?php
                                                $_poDec   = $po->source_data['item_decisions'] ?? [];
                                                $_poGpsI  = $po->source_data['gps_items'] ?? [];
                                                $_poParts = $po->source_data['parts'] ?? [];
                                                $_poKejad = $po->source_data['kejadians'] ?? [];
                                                
                                                // Hitung badge per-item untuk source_type yang support per-item approval
                                                $supportedPerItemTypes = ['service_asuransi', 'service_part', 'service_incident', 'gps', 'gps_perpanjang'];
                                                $_showBadge = in_array($po->source_type, $supportedPerItemTypes);
                                                
                                                if ($_showBadge) {
                                                    // Tentukan total items berdasarkan source_type
                                                    if (!empty($_poGpsI)) {
                                                        $_poTotalItems = count($_poGpsI);
                                                    } elseif ($po->source_type === 'service_asuransi' && !empty($_poKejad)) {
                                                        $_poTotalItems = count($_poKejad);
                                                    } elseif (in_array($po->source_type, ['service_part','service_incident']) && !empty($_poParts)) {
                                                        $_poTotalItems = count($_poParts);
                                                    } else {
                                                        $_poTotalItems = 0;
                                                    }
                                                    
                                                    // Hitung approved dan rejected dari item_decisions
                                                    $_poDecColl  = collect($_poDec)->keyBy('idx');
                                                    $_poApproved = $_poDecColl->where('action', 'approved')->count();
                                                    $_poRejected = $_poDecColl->where('action', 'rejected')->count();

                                                    // Tambahkan locked_approved_idx yang TIDAK ada di item_decisions.
                                                    $_poLockedIdx   = $po->source_data['locked_approved_idx'] ?? [];
                                                    $_decIdxSet     = $_poDecColl->keys()->map('intval')->all();
                                                    $_lockedNotInDec = array_filter(
                                                        array_map('intval', $_poLockedIdx),
                                                        fn($i) => !in_array($i, $_decIdxSet)
                                                    );
                                                    $_poApproved += count($_lockedNotInDec);

                                                    // PO Disetujui tanpa item_decisions dan tanpa locked = full approve
                                                    // Semua items dianggap approved
                                                    if ($po->status === 'Disetujui' && $_poApproved === 0 && empty($_poDec) && empty($_poLockedIdx)) {
                                                        $_poApproved = $_poTotalItems;
                                                    }
                                                    
                                                    // Fix untuk data legacy: PO Disetujui dengan item_decisions tapi tidak ada rejected
                                                    // dan total approved + locked < total items → assume sisanya juga approved
                                                    if ($po->status === 'Disetujui' && $_poRejected === 0 && ($_poApproved < $_poTotalItems)) {
                                                        $_poApproved = $_poTotalItems;
                                                    }

                                                    // Untuk PO Pending yang muncul di tab Disetujui (partial resubmit):
                                                    // hanya tampilkan item locked (yang sudah diapprove sebelumnya)
                                                    if ($statusFilter === 'Disetujui' && $po->status === 'Pending' && !empty($_poLockedIdx)) {
                                                        // Tab Disetujui: hanya item locked yang relevan
                                                        $_poBadgeApproved = count($_poLockedIdx);
                                                        $_poBadgePending  = 0;
                                                        $_poBadgeRejected = 0;
                                                    } elseif ($statusFilter === 'Disetujui') {
                                                        // Tab Disetujui normal: hanya tampilkan item approved (locked + decisions approved)
                                                        $_poBadgeApproved = $_poApproved;
                                                        $_poBadgePending  = 0;
                                                        $_poBadgeRejected = 0;
                                                    } elseif ($statusFilter === 'Pending' && !empty($_poLockedIdx)) {
                                                        // Tab Pending: hanya tampilkan item yang belum diapprove (pending)
                                                        // Sembunyikan badge approved agar tidak membingungkan
                                                        $_pendingCount    = $_poTotalItems - count($_poLockedIdx) - $_poRejected;
                                                        $_poBadgeApproved = 0;
                                                        $_poBadgePending  = max(0, $_pendingCount);
                                                        $_poBadgeRejected = 0;
                                                    } elseif ($statusFilter === 'Ditolak') {
                                                        // Tab Ditolak: hanya tampilkan item rejected saja
                                                        $_poBadgeApproved = 0;
                                                        $_poBadgePending  = 0;
                                                        $_poBadgeRejected = $_poRejected;
                                                    } else {
                                                        $_poBadgeApproved = $_poApproved;
                                                        $_poBadgePending  = $_poTotalItems - $_poApproved - $_poRejected;
                                                        $_poBadgeRejected = $_poRejected;
                                                    }

                                                    $_poPending  = $_poTotalItems - $_poApproved - $_poRejected;
                                                    
                                                    // Badge stats
                                                    $_poBadgeStats = [
                                                        'approved' => $_poBadgeApproved,
                                                        'rejected' => $_poBadgeRejected,
                                                        'pending'  => $_poBadgePending,
                                                    ];
                                                } else {
                                                    $_poBadgeStats = null;
                                                    $_poItemCount = $po->total_barang ?? 0;
                                                }
                                            ?>
                                            
                                            <?php if($_showBadge && $_poBadgeStats): ?>
                                                
                                                <div class="flex flex-col gap-1 items-center">
                                                    <?php if($_poBadgeStats['approved'] > 0): ?>
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700">
                                                            <i class="fa fa-check text-[8px]"></i> <?php echo e($_poBadgeStats['approved']); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if($_poBadgeStats['pending'] > 0): ?>
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700">
                                                            <i class="fa fa-clock text-[8px]"></i> <?php echo e($_poBadgeStats['pending']); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if($_poBadgeStats['rejected'] > 0): ?>
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700">
                                                            <i class="fa fa-times text-[8px]"></i> <?php echo e($_poBadgeStats['rejected']); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                
                                                <span class="inline-flex items-center gap-1 text-xs font-medium text-gray-600">
                                                    <i class="fa fa-boxes text-blue-400 text-[10px]"></i>
                                                    <?php echo e(number_format($_poItemCount)); ?> item
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 text-xs font-semibold text-gray-800 text-right">
                                            <?php
                                                $_poDec2  = $po->source_data['item_decisions'] ?? [];
                                                $_poGpsI2 = $po->source_data['gps_items'] ?? [];
                                                $_poParts2 = $po->source_data['parts'] ?? [];
                                                $_poKejad2 = $po->source_data['kejadians'] ?? [];
                                                if (!empty($_poDec2) && !empty($_poGpsI2)) {
                                                    // GPS with item_decisions
                                                    $_decColl2   = collect($_poDec2)->keyBy('idx');
                                                    $_lockedIdx2 = array_map('intval', $po->source_data['locked_approved_idx'] ?? []);
                                                    
                                                    // Hitung approved: dari decisions + locked yang tidak ada di decisions
                                                    $_poNomAppr  = collect($_poGpsI2)
                                                        ->filter(fn($g, $i) =>
                                                            ($_decColl2[$i]['action'] ?? '') === 'approved'
                                                            || (in_array($i, $_lockedIdx2) && !$_decColl2->has($i))
                                                        )
                                                        ->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                    
                                                    $_poNomRej   = collect($_poGpsI2)
                                                        ->filter(fn($g, $i) => ($_decColl2[$i]['action'] ?? '') === 'rejected' && $_decColl2->has($i))
                                                        ->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                    
                                                    // Hitung pending: GPS yang tidak ada di decisions (belum diputuskan)
                                                    $_poNomPend = collect($_poGpsI2)
                                                        ->filter(fn($g, $i) => !$_decColl2->has($i) && !in_array($i, $_lockedIdx2))
                                                        ->sum(fn($g) => $g['biaya_sewa'] ?? 0);

                                                    // PO Pending yang muncul di tab Disetujui (partial resubmit):
                                                    // hanya tampilkan nominal locked (yang sudah diapprove sebelumnya)
                                                    if ($statusFilter === 'Disetujui' && $po->status === 'Pending' && !empty($_lockedIdx2)) {
                                                        $_poNomShow = collect($_poGpsI2)
                                                            ->filter(fn($g, $i) => in_array($i, $_lockedIdx2))
                                                            ->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                    } elseif ($statusFilter === 'Disetujui' && $po->status === 'Disetujui' && $_poNomRej === 0) {
                                                        // PO Fully Disetujui tanpa rejected: sum SEMUA GPS
                                                        $_poNomShow = collect($_poGpsI2)->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                    } elseif ($statusFilter === 'Pending' && $po->status === 'Pending' && !empty($_lockedIdx2)) {
                                                        // Tab Pending untuk PO resubmit: hanya tampilkan nominal pending (exclude locked)
                                                        $_poNomShow = $_poNomPend;
                                                    } elseif ($statusFilter === 'Ditolak') {
                                                        $_poNomShow = $_poNomRej;
                                                    } elseif ($statusFilter === 'semua') {
                                                        // Tab Semua: approved + pending + rejected
                                                        $_poNomShow = $_poNomAppr + $_poNomPend + $_poNomRej;
                                                    } else {
                                                        $_poNomShow = $_poNomAppr;
                                                    }
                                                } elseif (!empty($_poGpsI2) && !empty($po->source_data['locked_approved_idx'] ?? [])) {
                                                    // GPS — PO Pending setelah resubmit partial:
                                                    // item_decisions kosong tapi locked_approved_idx ada
                                                    $_lockedIdx2 = array_map('intval', $po->source_data['locked_approved_idx']);
                                                    if ($statusFilter === 'Disetujui') {
                                                        // Tab Disetujui: hanya nominal GPS yang locked
                                                        $_poNomShow = collect($_poGpsI2)
                                                            ->filter(fn($g, $i) => in_array($i, $_lockedIdx2))
                                                            ->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                    } else {
                                                        // Tab Pending/Semua: hitung GPS yang tidak locked
                                                        $_poNomShow = collect($_poGpsI2)
                                                            ->filter(fn($g, $i) => !in_array($i, $_lockedIdx2))
                                                            ->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                    }
                                                } elseif (!empty($_poDec2) && !empty($_poParts2)) {
                                                    // Service Part/Incident with item_decisions
                                                    $_decColl2   = collect($_poDec2)->keyBy('idx');
                                                    $_lockedIdx2 = array_map('intval', $po->source_data['locked_approved_idx'] ?? []);
                                                    
                                                    // Hitung approved: dari decisions + locked yang tidak ada di decisions
                                                    // IMPORTANT: Gunakan parts actual untuk mendapat biaya terbaru (setelah resubmit)
                                                    $_poNomAppr  = collect($_poParts2)
                                                        ->filter(fn($p, $i) =>
                                                            ($_decColl2[$i]['action'] ?? '') === 'approved'
                                                            || (in_array($i, $_lockedIdx2) && !$_decColl2->has($i))
                                                        )
                                                        ->sum(fn($p) => $p['biaya'] ?? 0);
                                                    
                                                    $_poNomRej   = collect($_poParts2)
                                                        ->filter(fn($p, $i) => ($_decColl2[$i]['action'] ?? '') !== 'approved' && $_decColl2->has($i))
                                                        ->sum(fn($p) => $p['biaya'] ?? 0);
                                                    
                                                    // Hitung pending: parts yang tidak ada di decisions (belum diputuskan)
                                                    $_poNomPend = collect($_poParts2)
                                                        ->filter(fn($p, $i) => !$_decColl2->has($i) && !in_array($i, $_lockedIdx2))
                                                        ->sum(fn($p) => $p['biaya'] ?? 0);

                                                    // PO Pending yang muncul di tab Disetujui (partial resubmit):
                                                    // hanya tampilkan nominal locked (yang sudah diapprove sebelumnya)
                                                    if ($statusFilter === 'Disetujui' && $po->status === 'Pending' && !empty($_lockedIdx2)) {
                                                        // Hitung dari parts actual yang locked, bukan dari nominal_approved_locked
                                                        $_poNomShow = collect($_poParts2)
                                                            ->filter(fn($p, $i) => in_array($i, $_lockedIdx2))
                                                            ->sum(fn($p) => $p['biaya'] ?? 0);
                                                    } elseif ($statusFilter === 'Disetujui' && $po->status === 'Disetujui' && $_poNomRej === 0) {
                                                        // PO Fully Disetujui tanpa rejected: sum SEMUA parts (include yang tidak ada di decisions karena bug lama)
                                                        $_poNomShow = collect($_poParts2)->sum(fn($p) => $p['biaya'] ?? 0);
                                                    } elseif ($statusFilter === 'Pending' && $po->status === 'Pending' && !empty($_lockedIdx2)) {
                                                        // Tab Pending untuk PO resubmit: hanya tampilkan nominal pending (exclude locked)
                                                        $_poNomShow = $_poNomPend;
                                                    } elseif ($statusFilter === 'Ditolak') {
                                                        $_poNomShow = $_poNomRej;
                                                    } elseif ($statusFilter === 'semua') {
                                                        // Tab Semua: approved (locked + decisions) + pending + rejected
                                                        $_poNomShow = $_poNomAppr + $_poNomPend + $_poNomRej;
                                                    } else {
                                                        $_poNomShow = $_poNomAppr;
                                                    }
                                                } elseif (!empty($_poDec2) && !empty($_poKejad2)) {
                                                    // Service Asuransi with item_decisions
                                                    $_decKejColl  = collect($_poDec2)->keyBy('idx');
                                                    $_lockedIdx2  = array_map('intval', $po->source_data['locked_approved_idx'] ?? []);
                                                    
                                                    // Hitung approved: dari decisions + locked yang tidak ada di decisions
                                                    $_poNomAppr   = collect($_poKejad2)
                                                        ->filter(fn($k, $i) =>
                                                            ($_decKejColl[$i]['action'] ?? '') === 'approved'
                                                            || (in_array($i, $_lockedIdx2) && !$_decKejColl->has($i))
                                                        )
                                                        ->sum(fn($k) => $k['biaya'] ?? 0);
                                                    $_poNomRej   = collect($_poKejad2)
                                                        ->filter(fn($k, $i) => ($_decKejColl[$i]['action'] ?? '') !== 'approved' && $_decKejColl->has($i))
                                                        ->sum(fn($k) => $k['biaya'] ?? 0);
                                                    
                                                    // Hitung pending: kejadian yang tidak ada di decisions
                                                    $_poNomPendKej = collect($_poKejad2)
                                                        ->filter(fn($k, $i) => !$_decKejColl->has($i) && !in_array($i, $_lockedIdx2))
                                                        ->sum(fn($k) => $k['biaya'] ?? 0);

                                                    // PO Pending yang muncul di tab Disetujui (partial resubmit):
                                                    // hanya tampilkan nominal locked (yang sudah diapprove sebelumnya)
                                                    if ($statusFilter === 'Disetujui' && $po->status === 'Pending' && !empty($_lockedIdx2)) {
                                                        // Hitung dari kejadian actual yang locked
                                                        $_poNomShow = collect($_poKejad2)
                                                            ->filter(fn($k, $i) => in_array($i, $_lockedIdx2))
                                                            ->sum(fn($k) => $k['biaya'] ?? 0);
                                                    } elseif ($statusFilter === 'Pending' && $po->status === 'Pending' && !empty($_lockedIdx2)) {
                                                        // Tab Pending untuk PO resubmit: hanya tampilkan nominal pending
                                                        $_poNomShow = $_poNomPendKej;
                                                    } elseif ($statusFilter === 'Ditolak') {
                                                        $_poNomShow = $_poNomRej;
                                                    } elseif ($statusFilter === 'semua') {
                                                        // Tab Semua: approved + pending + rejected
                                                        $_poNomShow = $_poNomAppr + $_poNomPendKej + $_poNomRej;
                                                    } else {
                                                        $_poNomShow = $_poNomAppr;
                                                    }
                                                } elseif (!empty($_poKejad2) && !empty($po->source_data['locked_approved_idx'] ?? [])) {
                                                    // Service Asuransi — PO Pending setelah resubmit partial:
                                                    // item_decisions kosong tapi locked_approved_idx ada
                                                    $_lockedIdx2 = array_map('intval', $po->source_data['locked_approved_idx']);
                                                    if ($statusFilter === 'Disetujui') {
                                                        // Hitung dari kejadian actual yang locked
                                                        $_poNomShow = collect($_poKejad2)
                                                            ->filter(fn($k, $i) => in_array($i, $_lockedIdx2))
                                                            ->sum(fn($k) => $k['biaya'] ?? 0);
                                                    } else {
                                                        // Tab Pending/Semua: hitung kejadian yang tidak locked
                                                        $_poNomShow = collect($_poKejad2)
                                                            ->filter(fn($k, $i) => !in_array($i, $_lockedIdx2))
                                                            ->sum(fn($k) => $k['biaya'] ?? 0);
                                                    }
                                                } elseif (!empty($_poParts2) && !empty($po->source_data['locked_approved_idx'] ?? [])) {
                                                    // Service Incident/Part — PO Pending setelah resubmit partial:
                                                    // item_decisions kosong tapi locked_approved_idx ada
                                                    $_lockedIdx2 = array_map('intval', $po->source_data['locked_approved_idx']);
                                                    if ($statusFilter === 'Disetujui') {
                                                        // Tab Disetujui: hanya nominal item yang locked (hitung dari parts actual)
                                                        $_poNomShow = collect($_poParts2)
                                                            ->filter(fn($p, $i) => in_array($i, $_lockedIdx2))
                                                            ->sum(fn($p) => $p['biaya'] ?? 0);
                                                    } else {
                                                        // Tab Pending/Semua: hitung parts yang tidak locked
                                                        $_poNomShow = collect($_poParts2)
                                                            ->filter(fn($p, $i) => !in_array($i, $_lockedIdx2))
                                                            ->sum(fn($p) => $p['biaya'] ?? 0);
                                                    }
                                                } elseif (in_array($po->source_type, ['service_part','service_incident']) && $po->status === 'Disetujui' && !empty($_poParts2)) {
                                                    // Service Incident/Part — PO Disetujui tanpa item_decisions (approve pertama kali):
                                                    // Jumlahkan semua parts karena semua dianggap approved
                                                    $_poNomShow = collect($_poParts2)->sum(fn($p) => $p['biaya'] ?? 0);
                                                } elseif (in_array($po->source_type, ['service_part','service_incident']) && $po->status === 'Pending' && !empty($_poParts2) && empty($_poDec2)) {
                                                    // Service Incident/Part — PO Pending baru dibuat (belum ada item_decisions):
                                                    // Jumlahkan semua parts
                                                    $_poNomShow = collect($_poParts2)->sum(fn($p) => $p['biaya'] ?? 0);
                                                } elseif (in_array($po->source_type, ['gps', 'gps_perpanjang']) && $po->status === 'Disetujui' && !empty($_poGpsI2)) {
                                                    // GPS — PO Disetujui tanpa item_decisions (approve pertama kali):
                                                    // Jumlahkan semua GPS items karena semua dianggap approved
                                                    $_poNomShow = collect($_poGpsI2)->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                } elseif (in_array($po->source_type, ['gps', 'gps_perpanjang']) && $po->status === 'Pending' && !empty($_poGpsI2) && empty($_poDec2) && empty($po->source_data['locked_approved_idx'] ?? [])) {
                                                    // GPS — PO Pending baru dibuat (belum ada item_decisions dan locked):
                                                    // Jumlahkan semua GPS items
                                                    $_poNomShow = collect($_poGpsI2)->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                } elseif ($po->source_type === 'service_asuransi' && $po->status === 'Pending' && !empty($_poKejad2) && empty($_poDec2) && empty($po->source_data['locked_approved_idx'] ?? [])) {
                                                    // Service Asuransi — PO Pending baru dibuat (belum ada item_decisions dan locked):
                                                    // Jumlahkan semua kejadian
                                                    $_poNomShow = collect($_poKejad2)->sum(fn($k) => $k['biaya'] ?? 0);
                                                } elseif ($po->source_type === 'service_asuransi' && $po->status === 'Disetujui' && !empty($_poKejad2) && empty($_poDec2)) {
                                                    // Service Asuransi — PO Disetujui tanpa item_decisions (approve pertama kali):
                                                    // Jumlahkan semua kejadian karena semua dianggap approved
                                                    $_poNomShow = collect($_poKejad2)->sum(fn($k) => $k['biaya'] ?? 0);
                                                } else {
                                                    $_poNomShow = $po->total_harga ?? 0;
                                                }
                                            ?>
                                            <span class="<?php echo e($statusFilter === 'Ditolak' ? 'text-red-500' : 'text-emerald-600'); ?>">
                                                Rp <?php echo e(number_format($_poNomShow, 0, ',', '.')); ?>

                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?php
                                                $_poDecForBadge  = $po->source_data['item_decisions'] ?? [];
                                                $_hasRejectedDec = collect($_poDecForBadge)->where('action','rejected')->isNotEmpty();
                                                $_hasLockedIdx   = !empty($po->source_data['locked_approved_idx'] ?? []);

                                                // PO Disetujui di tab Ditolak = ada item rejected → tampilkan "Ditolak"
                                                // PO Pending di tab Disetujui = ada locked_approved_idx → tampilkan "Disetujui"
                                                if ($po->status === 'Disetujui' && $_hasRejectedDec && $statusFilter === 'Ditolak') {
                                                    $_badgeStatus = 'Ditolak';
                                                } elseif ($po->status === 'Pending' && $_hasLockedIdx && $statusFilter === 'Disetujui') {
                                                    $_badgeStatus = 'Disetujui';
                                                } else {
                                                    $_badgeStatus = $po->status;
                                                }
                                            ?>
                                            <?php if($_badgeStatus === 'Pending'): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-yellow-100 text-yellow-700">
                                                    <i class="fa fa-clock text-[8px]"></i> Pending
                                                </span>
                                            <?php elseif($_badgeStatus === 'Disetujui'): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-green-100 text-green-700">
                                                    <i class="fa fa-check text-[8px]"></i> Disetujui
                                                </span>
                                            <?php elseif($_badgeStatus === 'Ditolak'): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-red-100 text-red-700">
                                                    <i class="fa fa-times text-[8px]"></i> Ditolak
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3" onclick="event.stopPropagation()">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button onclick="viewDetail(<?php echo e($po->id); ?>)"
                                                    class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                                    <i class="fa fa-eye text-xs"></i> Detail
                                                </button>
                                                <?php
                                                    // $hasDecisions: true hanya jika ada keputusan yang BUKAN dari item locked.
                                                    // Item locked (locked_approved_idx) tidak dihitung sebagai keputusan aktif —
                                                    // mereka sudah selesai di Pembayaran sebelumnya dan tidak boleh di-approve ulang.
                                                    // Ini memastikan tombol Approve muncul di Tab Pending setelah partial resubmit,
                                                    // meski item_decisions lama masih ada (data legacy sebelum fix).
                                                    $_lockedIdx     = array_map('intval', $po->source_data['locked_approved_idx'] ?? []);
                                                    $_activeDec     = collect($po->source_data['item_decisions'] ?? [])
                                                        ->filter(fn($d) => !in_array((int)($d['idx'] ?? -1), $_lockedIdx));
                                                    $hasDecisions   = $_activeDec->isNotEmpty();
                                                ?>
                                                <?php if($po->status === 'Pending' && auth()->user()->role === 'superadmin' && !$hasDecisions && $statusFilter !== 'Disetujui'): ?>
                                                    <?php if(in_array($po->source_type, ['gps', 'gps_perpanjang', 'service_part', 'service_incident', 'service_asuransi'])): ?>
                                                        
                                                        <button onclick="openApproveModal(<?php echo e($po->id); ?>, '<?php echo e($po->po_id); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors">
                                                            <i class="fa fa-check text-xs"></i> Aksi
                                                        </button>
                                                    <?php elseif($po->source_type === 'stnk'): ?>
                                                        
                                                        <button onclick="approveStnk(<?php echo e($po->id); ?>, '<?php echo e($po->po_id); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors">
                                                            <i class="fa fa-check text-xs"></i> Approve
                                                        </button>
                                                    <?php else: ?>
                                                        
                                                        <button onclick="openApproveSimpleModal(<?php echo e($po->id); ?>, '<?php echo e($po->po_id); ?>', '<?php echo e($po->source_type); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors">
                                                            <i class="fa fa-check text-xs"></i> Approve
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if(in_array($po->source_type, ['gps', 'gps_perpanjang', 'service_part', 'service_incident', 'service_asuransi'])): ?>
                                                        
                                                    <?php else: ?>
                                                        <button onclick="openRejectSimpleModal(<?php echo e($po->id); ?>, '<?php echo e($po->po_id); ?>', '<?php echo e($po->source_type); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors">
                                                            <i class="fa fa-times text-xs"></i> Reject
                                                        </button>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <?php
                                                    $_hasRejectedItems = collect($po->source_data['item_decisions'] ?? [])->where('action', 'rejected')->isNotEmpty();
                                                    $_showUlang = ($po->status === 'Ditolak' && ($po->can_edit || in_array($po->source_type, ['service_part', 'service_asuransi', 'service_incident', 'gps', 'gps_perpanjang'])))
                                                        || ($po->status === 'Disetujui' && $_hasRejectedItems && $statusFilter === 'Ditolak');
                                                ?>
                                                <?php if($_showUlang): ?>
                                                    <?php if(in_array($po->source_type, ['gps', 'gps_perpanjang'])): ?>
                                                        <button onclick="openResubmitModal(<?php echo e($po->id); ?>, '<?php echo e($po->po_id); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors">
                                                            <i class="fa fa-rotate-right text-xs"></i> Ulang
                                                        </button>
                                                    <?php elseif($po->source_type === 'stnk'): ?>
                                                        
                                                        <button onclick="resubmitSimple(<?php echo e($po->id); ?>, '<?php echo e($po->po_id); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors">
                                                            <i class="fa fa-rotate-right text-xs"></i> Ulang
                                                        </button>
                                                    <?php elseif($po->source_type === 'service_part'): ?>
                                                        
                                                        <button onclick="resubmitViaPO(<?php echo e($po->id); ?>)"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors">
                                                            <i class="fa fa-rotate-right text-xs"></i> Ulang
                                                        </button>
                                                    <?php elseif(in_array($po->source_type, ['service_asuransi', 'service_incident'])): ?>
                                                        
                                                        <button onclick="openResubmitServiceAsuransiModal(<?php echo e($po->id); ?>, '<?php echo e($po->po_id); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors">
                                                            <i class="fa fa-rotate-right text-xs"></i> Ulang
                                                        </button>
                                                    <?php else: ?>
                                                        
                                                        <button onclick="openResubmitSimpleModal(<?php echo e($po->id); ?>, '<?php echo e($po->po_id); ?>', '<?php echo e($po->source_type); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-medium text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors">
                                                            <i class="fa fa-rotate-right text-xs"></i> Ulang
                                                        </button>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                            </div>
                                        </td>
                                    </tr>

                                    
                                    <?php if($hasItems): ?>
                                    <?php
                                        $kendaraanId  = $sourceData['kendaraan_id'] ?? null;
                                        $kendaraan    = $kendaraanId ? \App\Models\Kendaraan::find($kendaraanId) : null;
                                        $isServicePart     = $po->source_type === 'service_part';
                                        $isServiceIncident = $po->source_type === 'service_incident';
                                        $isServiceAsuransi = $po->source_type === 'service_asuransi';

                                        if ($isServicePart || $isServiceIncident) {
                                            $allParts    = $sourceData['parts'] ?? [];
                                            $rawDecisions = $sourceData['item_decisions'] ?? [];

                                            // Deteksi apakah item_decisions menggunakan key 'idx' (PO partial lama)
                                            // atau tidak (PO rejected-only baru yang dibuat saat partial approve)
                                            $decHasIdx = !empty($rawDecisions) && isset($rawDecisions[0]['idx']);

                                            if ($decHasIdx) {
                                                // PO induk (partial approve): item_decisions punya field 'idx'
                                                $partDecMap = collect($rawDecisions)->keyBy('idx');
                                                $lockedPartIdx = array_map('intval', $sourceData['locked_approved_idx'] ?? []);
                                                if ($statusFilter === 'Disetujui') {
                                                    // Tab Disetujui:
                                                    // - PO sudah Disetujui dengan ada rejected: filter hanya approved + locked
                                                    // - PO sudah Disetujui tanpa rejected (fully approved): tampilkan semua
                                                    // - PO masih Pending (partial): hanya yang approved/locked
                                                    $hasRejectedInDec = $partDecMap->where('action', 'rejected')->isNotEmpty();
                                                    if ($po->status === 'Disetujui' && $hasRejectedInDec) {
                                                        // Ada item yang ditolak — filter ketat: hanya approved + locked
                                                        $parts = collect($allParts)
                                                            ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i])) // Simpan index asli dulu
                                                            ->filter(fn($p) =>
                                                                ($partDecMap[(int)$p['_orig_idx']]['action'] ?? '') === 'approved'
                                                                || in_array($p['_orig_idx'], $lockedPartIdx)
                                                            )
                                                            ->values()->all();
                                                    } elseif ($po->status === 'Disetujui') {
                                                        // Fully approved (tidak ada rejected) — tampilkan semua
                                                        $parts = collect($allParts)
                                                            ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i]))
                                                            ->values()->all();
                                                    } else {
                                                        $parts = collect($allParts)
                                                            ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i])) // Simpan index asli dulu
                                                            ->filter(fn($p) =>
                                                                ($partDecMap[(int)$p['_orig_idx']]['action'] ?? '') === 'approved'
                                                                || in_array($p['_orig_idx'], $lockedPartIdx)
                                                            )
                                                            ->values()->all();
                                                    }
                                                } elseif ($statusFilter === 'Ditolak') {
                                                    // Tab Ditolak: hanya tampilkan item yang explicitly rejected
                                                    // FALLBACK: Jika parts di source_data tidak lengkap, rebuild dari item_decisions
                                                    
                                                    // Rebuild parts dari decisions jika part rejected tidak ada di allParts
                                                    $rebuiltParts = [];
                                                    foreach ($rawDecisions as $dec) {
                                                        if (($dec['action'] ?? '') === 'rejected') {
                                                            $idx = (int)($dec['idx'] ?? -1);
                                                            // Ambil dari allParts jika ada (preserve ALL fields termasuk bank), atau rebuild minimal dari decision
                                                            if (isset($allParts[$idx])) {
                                                                $rebuiltParts[$idx] = $allParts[$idx]; // Preserve semua data asli
                                                            } else {
                                                                $rebuiltParts[$idx] = [
                                                                    'nama_part' => $dec['nama_part'] ?? 'N/A',
                                                                    'category_nama' => $dec['category'] ?? '-',
                                                                    'biaya' => 0,
                                                                    '_from_decision' => true,
                                                                ];
                                                            }
                                                        }
                                                    }
                                                    
                                                    $parts = collect($rebuiltParts)
                                                        ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                } else {
                                                    $parts = collect($allParts)
                                                        ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                }
                                            } elseif (!empty($sourceData['locked_approved_idx'] ?? [])) {
                                                // PO Pending setelah resubmit partial: item_decisions dikosongkan,
                                                // locked_approved_idx menandai item yang sudah approved sebelumnya.
                                                // FALLBACK FIX: Filter hanya idx yang benar-benar approved (bukan rejected)
                                                $lockedPartIdx = array_map('intval', $sourceData['locked_approved_idx']);
                                                
                                                // Jika ada item_decisions lama, cross-check locked_approved_idx dengan decisions
                                                // untuk memastikan tidak ada idx rejected yang masuk sebagai locked
                                                if (!empty($rawDecisions)) {
                                                    $decMap = collect($rawDecisions)->keyBy('idx');
                                                    $lockedPartIdx = array_values(array_filter(
                                                        $lockedPartIdx,
                                                        fn($idx) => ($decMap[$idx]['action'] ?? 'approved') === 'approved'
                                                    ));
                                                }
                                                
                                                if ($statusFilter === 'Disetujui') {
                                                    // Tab Disetujui: hanya tampilkan item yang locked/approved
                                                    $parts = collect($allParts)
                                                        ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i]))
                                                        ->filter(fn($p) => in_array($p['_orig_idx'], $lockedPartIdx))
                                                        ->values()->all();
                                                } elseif ($statusFilter === 'Pending') {
                                                    // Tab Pending: hanya tampilkan item yang BELUM locked (sedang pending)
                                                    $parts = collect($allParts)
                                                        ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i]))
                                                        ->filter(fn($p) => !in_array($p['_orig_idx'], $lockedPartIdx))
                                                        ->values()->all();
                                                } elseif ($statusFilter === 'Ditolak') {
                                                    // Tab Ditolak: tampilkan item yang TIDAK locked DAN ada di decisions sebagai rejected
                                                    // ATAU jika tidak ada decisions, ambil semua yang tidak locked
                                                    if (!empty($rawDecisions)) {
                                                        $decMap = collect($rawDecisions)->keyBy('idx');
                                                        $parts = collect($allParts)
                                                            ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i]))
                                                            ->filter(fn($p) => 
                                                                !in_array($p['_orig_idx'], $lockedPartIdx) 
                                                                && ($decMap[$p['_orig_idx']]['action'] ?? '') === 'rejected'
                                                            )
                                                            ->values()->all();
                                                    } else {
                                                        // Tidak ada decisions — asumsi semua yang tidak locked adalah rejected
                                                        $parts = collect($allParts)
                                                            ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i]))
                                                            ->filter(fn($p) => !in_array($p['_orig_idx'], $lockedPartIdx))
                                                            ->values()->all();
                                                    }
                                                } else {
                                                    $parts = collect($allParts)
                                                        ->map(fn($p, $i) => array_merge($p, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                }
                                            } elseif (!empty($rawDecisions)) {
                                                // PO baru (rejected-only / approved-only): semua decisions sudah terfilter,
                                                // parts di source_data sudah hanya berisi parts yang relevan → tampilkan semua
                                                $parts = $allParts;
                                            } else {
                                                $parts = $allParts;
                                            }

                                            $totalItems = collect($parts)->sum(fn($p) => $p['biaya'] ?? 0);
                                        } elseif ($isServiceAsuransi) {
                                            $allKejadians     = $sourceData['kejadians'] ?? [];
                                            $rawKejDecisions  = $sourceData['item_decisions'] ?? [];
                                            $lockedIdx        = array_map('intval', $sourceData['locked_approved_idx'] ?? []);
                                            $kejDecHasIdx     = !empty($rawKejDecisions) && isset($rawKejDecisions[0]['idx']);

                                            if ($kejDecHasIdx) {
                                                // PO induk (partial): filter berdasarkan item_decisions
                                                $kejDecMap = collect($rawKejDecisions)->keyBy('idx');
                                                if ($statusFilter === 'Disetujui') {
                                                    // Tab Disetujui:
                                                    // - PO sudah Disetujui dengan ada rejected: filter hanya approved + locked
                                                    // - PO sudah Disetujui tanpa rejected (fully approved): tampilkan semua
                                                    // - PO masih Pending: hanya yang approved/locked
                                                    $hasRejectedInKejDec = $kejDecMap->where('action', 'rejected')->isNotEmpty();
                                                    if ($po->status === 'Disetujui' && $hasRejectedInKejDec) {
                                                        // Ada kejadian yang ditolak — filter ketat: hanya approved + locked
                                                        $asuransiKejadians = collect($allKejadians)
                                                            ->filter(fn($k, $i) =>
                                                                ($kejDecMap[$i]['action'] ?? '') === 'approved'
                                                                || in_array($i, $lockedIdx)
                                                            )
                                                            ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                            ->values()->all();
                                                    } elseif ($po->status === 'Disetujui') {
                                                        // Fully approved — tampilkan semua
                                                        $asuransiKejadians = collect($allKejadians)
                                                            ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                            ->values()->all();
                                                    } else {
                                                        $asuransiKejadians = collect($allKejadians)
                                                            ->filter(fn($k, $i) =>
                                                                ($kejDecMap[$i]['action'] ?? '') === 'approved'
                                                                || in_array($i, $lockedIdx)
                                                            )
                                                            ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                            ->values()->all();
                                                    }
                                                } elseif ($statusFilter === 'Ditolak') {
                                                    $asuransiKejadians = collect($allKejadians)
                                                        ->filter(fn($k, $i) => $kejDecMap->has($i) && ($kejDecMap[$i]['action'] ?? '') === 'rejected')
                                                        ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                } else {
                                                    $asuransiKejadians = collect($allKejadians)
                                                        ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                }
                                            } elseif (!empty($rawKejDecisions)) {
                                                // PO baru (rejected-only / approved-only): 
                                                // Backend sudah mem-filter, tampilkan semua yang ada di allKejadians
                                                $asuransiKejadians = collect($allKejadians)
                                                    ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                    ->values()->all();
                                                $kejDecMap = collect([]);
                                            } else {
                                                // PO Pending setelah resubmit partial:
                                                // item_decisions sudah di-clear, tapi ada locked_approved_idx.
                                                if (!empty($lockedIdx) && $statusFilter === 'Pending') {
                                                    // Tab Pending: exclude item locked — hanya tampilkan yang belum diapprove
                                                    $asuransiKejadians = collect($allKejadians)
                                                        ->filter(fn($k, $i) => !in_array($i, $lockedIdx))
                                                        ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                } elseif (!empty($lockedIdx) && $statusFilter === 'Disetujui') {
                                                    // Tab Disetujui: hanya tampilkan item locked
                                                    $asuransiKejadians = collect($allKejadians)
                                                        ->filter(fn($k, $i) => in_array($i, $lockedIdx))
                                                        ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                } elseif ($statusFilter === 'Ditolak') {
                                                    // Tab Ditolak: tampilkan semua (fallback - assume all are rejected if no decisions)
                                                    $asuransiKejadians = collect($allKejadians)
                                                        ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                } else {
                                                    $asuransiKejadians = collect($allKejadians)
                                                        ->map(fn($k, $i) => array_merge($k, ['_orig_idx' => $i]))
                                                        ->values()->all();
                                                }
                                                $kejDecMap = collect([]);
                                            }
                                            $totalItems = collect($asuransiKejadians)->sum(fn($k) => $k['biaya'] ?? 0);
                                        } else {
                                            $tanggalBayar = $sourceData['tanggal_bayar'] ?? null;
                                            $tanggalHabis = $sourceData['tanggal_habis'] ?? null;
                                            $totalItems   = collect($gpsItems)->sum(fn($i) => $i['biaya_sewa'] ?? 0);
                                        }
                                    ?>
                                    <tr id="<?php echo e($poRowId); ?>" class="hidden">
                                        <td colspan="10" class="px-0 py-0">
                                            <?php if($isServicePart || $isServiceIncident): ?>
                                            
                                            <?php $expandColor = $isServiceIncident ? 'red' : 'orange'; ?>
                                            <div class="bg-<?php echo e($expandColor); ?>-50/30 border-t border-<?php echo e($expandColor); ?>-100 px-6 py-4">
                                                
                                                <div class="bg-white border border-<?php echo e($expandColor); ?>-200 rounded-xl px-4 py-3 mb-3">
                                                    <div class="flex items-center gap-6">
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                            <p class="font-semibold text-gray-800 text-sm"><?php echo e($kendaraan ? $kendaraan->nopol . ' — ' . $kendaraan->merk : '-'); ?></p>
                                                        </div>
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal PO</p>
                                                            <p class="text-gray-700 text-sm"><?php echo e($po->tanggal_po ? $po->tanggal_po->format('d M Y') : '-'); ?></p>
                                                        </div>
                                                        <?php if(!empty($sourceData['keluhan'])): ?>
                                                        <div class="flex-1">
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Keluhan</p>
                                                            <p class="text-gray-700 text-sm"><?php echo e($sourceData['keluhan']); ?></p>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                
                                                <div class="bg-white rounded-xl border border-<?php echo e($expandColor); ?>-100 overflow-hidden">
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-<?php echo e($expandColor); ?>-50 border-b border-<?php echo e($expandColor); ?>-100">
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">#</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">PO Number</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tanggal PO</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tanggal Pasang</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Part</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Posisi</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Serial Number</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Kategori</th>
                                                                <?php if($isServiceIncident): ?>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Supplier</th>
                                                                <?php endif; ?>
                                                                <?php if(!$isServiceIncident): ?>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Kondisi</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Supplier</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Service</th>
                                                                <?php endif; ?>
                                                                <?php if(!$isServiceIncident): ?>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Keterangan Limit</th>
                                                                <?php endif; ?>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase w-32">Pemilik Rekening</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase w-24">Nama Bank</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase w-28">No. Rekening</th>
                                                                <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                <th class="text-right px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Biaya</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                                // Akumulasi biaya per kategori dalam satu PO ini
                                                                // untuk menghitung sisa limit kumulatif yang benar per item
                                                                $poBatchBiayaPerCategory = [];
                                                            ?>
                                                            <?php $__currentLoopData = $parts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIdx => $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php
                                                                    $category = isset($part['category_id']) ? \App\Models\ServiceCategory::find($part['category_id']) : null;
                                                                    $catNama  = $category ? $category->nama : ($part['nama_category_baru'] ?? '-');
                                                                    $supplier = isset($part['supplier_id']) ? \App\Models\Supplier::find($part['supplier_id']) : null;
                                                                    
                                                                    // Tanggal Pasang dari part (setiap part punya tanggal pasang sendiri)
                                                                    $tglPasang = $part['tgl_pasang'] ?? null;
                                                                ?>
                                                                <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50/40">
                                                                    <td class="px-3 py-2 text-gray-400"><?php echo e($pIdx + 1); ?></td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2">
                                                                        <?php
                                                                            $_itemOrigIdx = $part['_orig_idx'] ?? $pIdx;
                                                                            $_itemPONum = $sourceData['item_po_numbers'][$_itemOrigIdx] ?? $po->po_id;
                                                                        ?>
                                                                        <span class="font-mono text-[11px] bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded border border-indigo-100"><?php echo e($_itemPONum); ?></span>
                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap">
                                                                        <?php echo e($po->tanggal_po ? $po->tanggal_po->format('d M Y') : '-'); ?>

                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap">
                                                                        <?php echo e($tglPasang ? \Carbon\Carbon::parse($tglPasang)->format('d M Y') : '-'); ?>

                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2">
                                                                        <span class="font-semibold text-gray-800"><?php echo e($part['nama_part'] ?? '-'); ?></span>
                                                                        <?php if(!empty($part['part_number']) && $part['part_number'] !== '-'): ?>
                                                                            <span class="text-gray-400 ml-1 font-mono text-[10px]">(<?php echo e($part['part_number']); ?>)</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-gray-600"><?php echo e($part['posisi'] ?? '-'); ?></td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2">
                                                                        <?php if(!empty($part['serial_number'])): ?>
                                                                            <span class="font-mono text-[11px] text-gray-700"><?php echo e($part['serial_number']); ?></span>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300 text-[10px]">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2">
                                                                        <span class="bg-<?php echo e($expandColor); ?>-100 text-<?php echo e($expandColor); ?>-700 px-1.5 py-0.5 rounded text-[10px] font-semibold"><?php echo e($catNama); ?></span>
                                                                    </td>
                                                                    <?php if($isServiceIncident): ?>
                                                                        <td class="px-3 py-2 text-gray-600"><?php echo e($supplier?->nama_supplier ?? '-'); ?></td>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if(!$isServiceIncident): ?>
                                                                    <td class="px-3 py-2 text-gray-600"><?php echo e($part['kondisi'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600"><?php echo e($supplier?->nama_supplier ?? '-'); ?></td>
                                                                    <?php
                                                                        $snap = $part['limit_snapshot'] ?? null;
                                                                    ?>
                                                                    <td class="px-3 py-2">
                                                                        <?php if($snap): ?>
                                                                        <div class="flex flex-col gap-y-1 text-[11px]">
                                                                            
                                                                            <span class="<?php echo e($snap['biaya_lewat'] ? 'text-red-600 font-bold' : 'text-gray-700'); ?>">
                                                                                Rp <?php echo e(number_format($snap['service_biaya'], 0, ',', '.')); ?>

                                                                            </span>
                                                                            
                                                                            <span class="<?php echo e($snap['tanggal_lewat'] ? 'text-red-600 font-bold' : 'text-gray-700'); ?>">
                                                                                <?php echo e($snap['service_tanggal'] ?? '—'); ?>

                                                                            </span>
                                                                            
                                                                            <span class="<?php echo e($snap['km_lewat'] ? 'text-red-600 font-bold' : 'text-gray-700'); ?>">
                                                                                KM <?php echo e(number_format($snap['service_km'], 0, ',', '.')); ?>

                                                                            </span>
                                                                        </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300 text-[10px]">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <?php endif; ?>
                                                                    <?php if(!$isServiceIncident): ?>
                                                                    <td class="px-3 py-2 text-gray-500">
                                                                        <?php if(!empty($snap)): ?>
                                                                            <?php
                                                                                // Gunakan nilai dari snapshot yang tersimpan — sudah diperbaiki via
                                                                                // command limit:refresh-snapshot. Live recalculate dihapus karena
                                                                                // tidak akurat (part bisa sudah masuk DB via jalur lain).
                                                                                $snapBiayaLewatLive = $snap['biaya_lewat'] ?? false;
                                                                                $snapBiayaSamaLive  = $snap['biaya_sama']  ?? false;

                                                                                // Render per dimensi secara terurut: Biaya → Jangka Waktu → KM
                                                                                $poDimensi = [];

                                                                                // Helper: format sisa hari → string
                                                                                $fmtSisaWaktu = function(int $h): string {
                                                                                    if ($h <= 0)  return 'sisa 0 hari';
                                                                                    if ($h <= 30) return 'sisa ' . $h . ' hari';
                                                                                    if ($h < 360) {
                                                                                        $b = (int)floor($h/30); $s = $h - $b*30;
                                                                                        return 'sisa ' . $b . ' bulan' . ($s > 0 ? ' ' . $s . ' hari' : '');
                                                                                    }
                                                                                    $t = (int)floor($h/365); $b = (int)floor(($h - $t*365)/30);
                                                                                    return 'sisa ' . $t . ' tahun' . ($b > 0 ? ' ' . $b . ' bulan' : '');
                                                                                };

                                                                                // 1. Biaya
                                                                                if (!empty($snap['limit_biaya'])) {
                                                                                    if ($snapBiayaLewatLive) {
                                                                                        $poDimensi[] = ['label' => 'Sudah melebihi limit biaya', 'color' => 'bg-red-100 text-red-700'];
                                                                                    } elseif ($snapBiayaSamaLive) {
                                                                                        $poDimensi[] = ['label' => 'Sudah mencapai batas limit biaya', 'color' => 'bg-yellow-100 text-yellow-700'];
                                                                                    } else {
                                                                                        // Hitung biaya item sebelumnya sekategori dalam PO ini
                                                                                        $poCatIdBiaya     = (int) ($part['category_id'] ?? 0);
                                                                                        $poBatchExtraBiaya = $poCatIdBiaya ? (int) ($poBatchBiayaPerCategory[$poCatIdBiaya] ?? 0) : 0;

                                                                                        $sisaBiayaLabel = '';
                                                                                        // Prioritas 1: parse dari keterangan_limit yang sudah benar (data baru via Task 1)
                                                                                        $ketLimitStr   = $part['keterangan_limit'] ?? '';
                                                                                        if (preg_match('/Belum mencapai limit biaya\s*(\([^)]+\))/i', $ketLimitStr, $m)) {
                                                                                            $sisaBiayaLabel = ' ' . $m[1];
                                                                                        } elseif (isset($snap['sisa_limit_biaya'])) {
                                                                                            // Fallback: sisa_limit_biaya dari snapshot sudah = limit - DB_total - extraBatch - item_ini (Task 1)
                                                                                            // Untuk data lama (sebelum fix), kurangi manual dengan batch extra
                                                                                            $sisaSetelah = (int) $snap['sisa_limit_biaya'] - $poBatchExtraBiaya;
                                                                                            if ($sisaSetelah >= 0) {
                                                                                                $sisaBiayaLabel = ' (sisa Rp ' . number_format($sisaSetelah, 0, ',', '.') . ')';
                                                                                            }
                                                                                        }
                                                                                        $poDimensi[] = ['label' => 'Belum mencapai limit biaya' . $sisaBiayaLabel, 'color' => 'bg-green-100 text-green-700'];
                                                                                    }
                                                                                }

                                                                                // 2. Jangka Waktu - HANYA TAMPIL JIKA ADA LIMIT LAIN
                                                                                $hasOtherLimit = !empty($snap['limit_biaya']) || !empty($snap['limit_km_target']) || !empty($snap['limit_jumlah']);
                                                                                if (!empty($snap['limit_interval_label']) && $hasOtherLimit) {
                                                                                    if (!empty($snap['tanggal_lewat'])) {
                                                                                        $poDimensi[] = ['label' => 'Sudah melebihi batas limit jangka waktu', 'color' => 'bg-red-100 text-red-700'];
                                                                                    } elseif (!empty($snap['tanggal_sama'])) {
                                                                                        $poDimensi[] = ['label' => 'Sudah mencapai batas limit jangka waktu', 'color' => 'bg-yellow-100 text-yellow-700'];
                                                                                    } else {
                                                                                        $sisaWaktuLabel = '';
                                                                                        if (!empty($snap['tgl_limit_interval'])) {
                                                                                            $hariSisa = (int) \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($snap['tgl_limit_interval'])->startOfDay(), false);
                                                                                            if ($hariSisa > 0) $sisaWaktuLabel = ' (' . $fmtSisaWaktu($hariSisa) . ')';
                                                                                        }
                                                                                        $poDimensi[] = ['label' => 'Belum mencapai limit jangka waktu' . $sisaWaktuLabel, 'color' => 'bg-green-100 text-green-700'];
                                                                                    }
                                                                                }

                                                                                // 3. KM
                                                                                if (!empty($snap['limit_km_target'])) {
                                                                                    if (!empty($snap['km_lewat'])) {
                                                                                        $poDimensi[] = ['label' => 'Sudah melebihi batas limit KM', 'color' => 'bg-red-100 text-red-700'];
                                                                                    } elseif (!empty($snap['km_sama'])) {
                                                                                        $poDimensi[] = ['label' => 'Sudah mencapai batas limit KM', 'color' => 'bg-yellow-100 text-yellow-700'];
                                                                                    } else {
                                                                                        $sisaKmLabel = isset($snap['sisa_limit_km']) ? ' (sisa ' . number_format($snap['sisa_limit_km'], 0, ',', '.') . ' km)' : '';
                                                                                        $poDimensi[] = ['label' => 'Belum mencapai batas limit KM' . $sisaKmLabel, 'color' => 'bg-green-100 text-green-700'];
                                                                                    }
                                                                                }

                                                                                // 4. Jumlah pasang
                                                                                if (!empty($snap['limit_jumlah'])) {
                                                                                    if (!empty($snap['jumlah_lewat'])) {
                                                                                        $poDimensi[] = ['label' => 'Sudah melebihi batas pemasangan part', 'color' => 'bg-red-100 text-red-700'];
                                                                                    } elseif (!empty($snap['jumlah_sama'])) {
                                                                                        $poDimensi[] = ['label' => 'Sudah mencapai batas pemasangan part', 'color' => 'bg-yellow-100 text-yellow-700'];
                                                                                    } else {
                                                                                        $sisaPasangLabel = isset($snap['sisa_pasang']) ? ' (sisa ' . $snap['sisa_pasang'] . ' pcs)' : '';
                                                                                        $poDimensi[] = ['label' => 'Belum mencapai batas pemasangan part' . $sisaPasangLabel, 'color' => 'bg-green-100 text-green-700'];
                                                                                    }
                                                                                }

                                                                                // Jika tidak ada dimensi limit sama sekali, tampilkan "Belum mencapai limit"
                                                                                if (empty($poDimensi)) {
                                                                                    $poDimensi[] = ['label' => 'Belum mencapai limit', 'color' => 'bg-green-100 text-green-700'];
                                                                                }
                                                                            ?>
                                                                            <div class="flex flex-col gap-0.5">
                                                                                <?php $__currentLoopData = $poDimensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                    <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium <?php echo e($dim['color']); ?>"><?php echo e($dim['label']); ?></span>
                                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                            </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <?php endif; ?>
                                                                    <td class="px-3 py-2 text-gray-600 w-32 break-words"><?php echo e($part['nama_rekening'] ?? ''); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600 w-24">
                                                                        <?php echo e($part['nama_bank'] ?? ''); ?>

                                                                    </td>
                                                                    <td class="px-3 py-2 font-mono text-gray-600 w-28"><?php echo e($part['no_rekening'] ?? ''); ?></td>
                                                                    <td class="px-3 py-2 text-center">
                                                                        <?php
                                                                            // Gunakan _orig_idx untuk akses lampiran dari sourceData
                                                                            $origIdx = $part['_orig_idx'] ?? $pIdx;
                                                                            $partLampiran = $sourceData['temp_files']['parts'][$origIdx]['bukti'] ?? [];
                                                                        ?>
                                                                        <?php if(!empty($partLampiran)): ?>
                                                                            <div class="flex flex-col gap-0.5">
                                                                            <?php $__currentLoopData = $partLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <?php
                                                                                    $pfUrl = isset($pf['path']) ? asset('storage/' . $pf['path']) : null;
                                                                                ?>
                                                                                <?php if($pfUrl): ?>
                                                                                    <a href="<?php echo e($pfUrl); ?>" target="_blank"
                                                                                        class="text-[11px] text-blue-600 hover:underline truncate max-w-[120px]"
                                                                                        title="<?php echo e($pf['original_name'] ?? ''); ?>"><?php echo e($pf['original_name'] ?? 'file'); ?></a>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                            </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300 text-[10px]">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td class="px-3 py-2 text-right font-bold <?php echo e($statusFilter === 'Ditolak' ? 'text-red-500' : 'text-emerald-600'); ?>">Rp <?php echo e(number_format($part['biaya'] ?? 0, 0, ',', '.')); ?></td>
                                                                </tr>
                                                                <?php
                                                                    // Akumulasikan biaya item ini untuk item berikutnya sekategori
                                                                    $poCatIdAkum = (int) ($part['category_id'] ?? 0);
                                                                    if ($poCatIdAkum) {
                                                                        $poBatchBiayaPerCategory[$poCatIdAkum] = ($poBatchBiayaPerCategory[$poCatIdAkum] ?? 0) + (int) ($part['biaya'] ?? 0);
                                                                    }
                                                                ?>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            <tr class="border-t-2 border-<?php echo e($expandColor); ?>-200 bg-<?php echo e($expandColor); ?>-50/50">
                                                                <td colspan="<?php echo e($isServiceIncident ? 11 : 14); ?>" class="px-3 py-2 text-right text-xs font-semibold text-gray-600">Total</td>
                                                                <td class="px-3 py-2 text-right text-sm font-bold <?php echo e($statusFilter === 'Ditolak' ? 'text-red-500' : 'text-emerald-600'); ?>">Rp <?php echo e(number_format($totalItems, 0, ',', '.')); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <?php elseif($isServiceAsuransi): ?>
                                            
                                            <div class="bg-blue-50/30 border-t border-blue-100 px-6 py-4">
                                                
                                                <div class="bg-white border border-blue-200 rounded-xl px-4 py-3 mb-3">
                                                    <div class="flex items-center gap-6">
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                            <p class="font-semibold text-gray-800 text-sm"><?php echo e($kendaraan ? $kendaraan->nopol . ' — ' . $kendaraan->merk : '-'); ?></p>
                                                        </div>
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal PO</p>
                                                            <p class="text-gray-700 text-sm"><?php echo e($po->tanggal_po ? $po->tanggal_po->format('d M Y') : '-'); ?></p>
                                                        </div>
                                                    </div>
                                                </div>

                                                
                                                <div class="bg-white rounded-xl border border-blue-100 overflow-hidden">
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-blue-50 border-b border-blue-100">
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">#</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">PO Number</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tanggal PO</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Service</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Periode Mulai</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Periode Selesai</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Kejadian</th>
                                                                <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Status</th>
                                                                <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                <th class="text-right px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Biaya</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $__currentLoopData = $asuransiKejadians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kjIdx => $kj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php
                                                                    // Cari decision — gunakan _orig_idx jika ada (set saat filter)
                                                                    $kjDecAction = null;
                                                                    $kjDecCatatan = null;
                                                                    if (!empty($rawKejDecisions)) {
                                                                        $kjOrigIdx  = $kj['_orig_idx'] ?? $kjIdx;
                                                                        $kjDecEntry = $kejDecHasIdx
                                                                            ? ($kejDecMap[$kjOrigIdx] ?? null)
                                                                            : ($rawKejDecisions[$kjIdx] ?? null);
                                                                        $kjDecAction  = $kjDecEntry['action'] ?? null;
                                                                        $kjDecCatatan = $kjDecEntry['catatan'] ?? null;
                                                                    }
                                                                    // Item locked (di tab Disetujui tanpa item_decisions) → paksa badge Disetujui
                                                                    if ($kjDecAction === null && !empty($lockedIdx)) {
                                                                        $kjOrigIdx = $kj['_orig_idx'] ?? $kjIdx;
                                                                        if (in_array($kjOrigIdx, $lockedIdx)) {
                                                                            $kjDecAction = 'approved';
                                                                        }
                                                                    }
                                                                    $kjRowBg = match($kjDecAction) {
                                                                        'approved' => 'bg-emerald-50/60',
                                                                        'rejected' => 'bg-red-50/60',
                                                                        default    => 'odd:bg-white even:bg-gray-50/40',
                                                                    };
                                                                    
                                                                    // Field tanggal untuk Service Asuransi
                                                                    // PENTING: Key di source_data adalah 'tanggal', bukan 'tanggal_service'
                                                                    $tglService     = $kj['tanggal'] ?? ($kj['tanggal_service'] ?? null);
                                                                    $periodeMulai   = $kj['periode_mulai'] ?? null;
                                                                    $periodeSelesai = $kj['periode_selesai'] ?? null;
                                                                ?>
                                                                <tr class="border-t border-gray-50 <?php echo e($kjRowBg); ?>">
                                                                    <td class="px-3 py-2 text-gray-400"><?php echo e($kjIdx + 1); ?></td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2">
                                                                        <?php
                                                                            $_kjOrigIdx = $kj['_orig_idx'] ?? $kjIdx;
                                                                            $_kjPONum = $sourceData['item_po_numbers'][$_kjOrigIdx] ?? $po->po_id;
                                                                        ?>
                                                                        <span class="font-mono text-[11px] bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded border border-indigo-100"><?php echo e($_kjPONum); ?></span>
                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap">
                                                                        <?php echo e($po->tanggal_po ? $po->tanggal_po->format('d M Y') : '-'); ?>

                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap">
                                                                        <?php echo e($tglService ? \Carbon\Carbon::parse($tglService)->format('d M Y') : '-'); ?>

                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap">
                                                                        <?php echo e($periodeMulai ? \Carbon\Carbon::parse($periodeMulai)->format('d M Y') : '-'); ?>

                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap">
                                                                        <?php echo e($periodeSelesai ? \Carbon\Carbon::parse($periodeSelesai)->format('d M Y') : '-'); ?>

                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 font-semibold text-gray-800">
                                                                        <?php echo e($kj['nama_kejadian'] ?? '-'); ?>

                                                                        <?php if($kjDecCatatan): ?>
                                                                            <span class="block text-[10px] font-normal text-red-500 mt-0.5"><?php echo e($kjDecCatatan); ?></span>
                                                                        <?php endif; ?>
                                                                    </td>

                                                                    
                                                                    <td class="px-3 py-2 text-center">
                                                                        <?php if($kjDecAction === 'approved'): ?>
                                                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-100 text-emerald-700"><i class="fa fa-check text-[8px]"></i> Disetujui</span>
                                                                        <?php elseif($kjDecAction === 'rejected'): ?>
                                                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-red-100 text-red-700"><i class="fa fa-times text-[8px]"></i> Ditolak</span>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300 text-[10px]">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-center">
                                                                        <?php $kjLampiran = $kj['lampiran'] ?? []; ?>
                                                                        <?php if(!empty($kjLampiran)): ?>
                                                                            <div class="flex flex-col gap-0.5 items-center">
                                                                            <?php $__currentLoopData = $kjLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kjf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <?php
                                                                                    $kjPath = $kjf['path'] ?? '';
                                                                                    $kjUrl = $kjPath 
                                                                                        ? (str_starts_with($kjPath, 'purchase_order/') || str_starts_with($kjPath, 'service_') 
                                                                                            ? \Storage::disk('public')->url($kjPath) 
                                                                                            : asset($kjPath)) 
                                                                                        : null;
                                                                                    $kjExt = strtolower($kjf['extension'] ?? pathinfo($kjPath, PATHINFO_EXTENSION));
                                                                                    $kjIcon = in_array($kjExt, ['jpg','jpeg','png','gif']) ? 'fa-image text-blue-400'
                                                                                        : ($kjExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                                ?>
                                                                                <?php if($kjUrl): ?>
                                                                                    <a href="<?php echo e($kjUrl); ?>" target="_blank"
                                                                                        class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline truncate max-w-[140px]"
                                                                                        title="<?php echo e($kjf['original_name'] ?? ''); ?>">
                                                                                        <i class="fa <?php echo e($kjIcon); ?> text-[10px]"></i>
                                                                                        <span class="truncate"><?php echo e($kjf['original_name'] ?? 'file'); ?></span>
                                                                                    </a>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                            </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300 text-[10px]">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    
                                                                    
                                                                    <td class="px-3 py-2 text-right font-bold <?php echo e($kjDecAction === 'rejected' ? 'text-red-500' : 'text-emerald-600'); ?>">Rp <?php echo e(number_format($kj['biaya'] ?? 0, 0, ',', '.')); ?></td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            <tr class="border-t-2 border-blue-200 bg-blue-50/50">
                                                                <td colspan="12" class="px-3 py-2 text-right text-xs font-semibold text-gray-600">Total</td>
                                                                <td class="px-3 py-2 text-right text-sm font-bold <?php echo e($statusFilter === 'Ditolak' ? 'text-red-500' : 'text-emerald-600'); ?>">Rp <?php echo e(number_format($totalItems, 0, ',', '.')); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <?php elseif(in_array($po->source_type, ['gps', 'gps_perpanjang'])): ?>
                                            
                                            <div class="bg-green-50/30 border-t border-green-100 px-6 py-4">
                                                <div class="flex items-center justify-between mb-3">
                                                    <div class="flex items-center gap-2">
                                                        <i class="fa fa-calendar-check text-green-600 text-xs"></i>
                                                        <span class="text-[11px] font-bold text-green-700 uppercase tracking-wide">Detail — GPS Kendaraan</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="bg-white border border-green-200 rounded-xl px-4 py-3 mb-3">
                                                    <div class="flex items-center gap-6">
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                            <p class="font-semibold text-gray-800 text-sm"><?php echo e($kendaraan ? $kendaraan->nopol . ' — ' . $kendaraan->merk : '-'); ?></p>
                                                        </div>
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal PO</p>
                                                            <p class="text-gray-700 text-sm"><?php echo e($po->tanggal_po ? $po->tanggal_po->format('d M Y') : '-'); ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bg-white rounded-xl border border-green-100 overflow-hidden">
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-green-50 border-b border-green-100">
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">#</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">PO Number</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Type GPS</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Bayar</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Berlaku s/d</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Pemilik Rekening</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Bank</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">No. Rekening</th>
                                                                <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                <th class="text-right px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Biaya Sewa</th>
                                                                <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $__currentLoopData = $gpsItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $giIdx => $gItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php
                                                                    $gpsModel  = isset($gItem['gps_id']) ? \App\Models\Gps::find($gItem['gps_id']) : null;
                                                                    // Gunakan _orig_idx untuk lookup lampiran dari temp_files
                                                                    $gpsOrigIdx = $gItem['_orig_idx'] ?? $giIdx;
                                                                    // Tentukan status item berdasarkan item_decisions
                                                                    if ($poDecMap->has($gpsOrigIdx)) {
                                                                        // Ada keputusan approval/rejection
                                                                        $gpsItemAction = $poDecMap[$gpsOrigIdx]['action'] ?? null;
                                                                    } elseif (in_array($gpsOrigIdx, $lockedApprovedIdx)) {
                                                                        // Locked approved dari cycle sebelumnya
                                                                        $gpsItemAction = 'approved';
                                                                    } else {
                                                                        // Belum ada keputusan: cek status PO
                                                                        if ($po->status === 'Pending' && empty($sourceData['item_decisions'] ?? [])) {
                                                                            // PO fresh (belum pernah di-approve)
                                                                            $gpsItemAction = 'pending';
                                                                        } elseif ($po->status === 'Disetujui' && empty($sourceData['item_decisions'] ?? []) && empty($lockedApprovedIdx)) {
                                                                            // PO full approved (legacy/simple approval tanpa partial)
                                                                            $gpsItemAction = 'approved';
                                                                        } else {
                                                                            // Edge case: default null
                                                                            $gpsItemAction = null;
                                                                        }
                                                                    }
                                                                ?>
                                                                <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50/40">
                                                                    <td class="px-3 py-2 text-gray-400"><?php echo e($giIdx + 1); ?></td>
                                                                    <td class="px-3 py-2">
                                                                        <?php
                                                                            $_gpsPONum = $sourceData['item_po_numbers'][$gpsOrigIdx] ?? $po->po_id;
                                                                        ?>
                                                                        <span class="font-mono text-[11px] bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded border border-indigo-100"><?php echo e($_gpsPONum); ?></span>
                                                                    </td>
                                                                    <td class="px-3 py-2">
                                                                        <span class="font-semibold text-gray-800"><?php echo e($gpsModel->nama_gps ?? '-'); ?></span>
                                                                        <span class="text-gray-400 ml-1">(<?php echo e($gItem['type'] ?? '-'); ?>)</span>
                                                                    </td>
                                                                    <td class="px-3 py-2 text-gray-600"><?php echo e($tanggalBayar ? \Carbon\Carbon::parse($tanggalBayar)->format('d M Y') : '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600"><?php echo e($tanggalHabis ? \Carbon\Carbon::parse($tanggalHabis)->format('d M Y') : '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600"><?php echo e($gItem['nama_pemilik'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600"><?php echo e($gItem['nama_bank'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 font-mono text-gray-600"><?php echo e($gItem['no_rekening'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-center">
                                                                        <?php
                                                                            $gpsLampiran = $sourceData['temp_files']['gps_items'][$gpsOrigIdx]['lampiran'] ?? [];
                                                                        ?>
                                                                        <?php if(!empty($gpsLampiran)): ?>
                                                                            <div class="flex flex-col gap-0.5">
                                                                            <?php $__currentLoopData = $gpsLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <?php
                                                                                    $gfUrl  = isset($gf['path']) ? asset($gf['path']) : null;
                                                                                ?>
                                                                                <?php if($gfUrl): ?>
                                                                                    <a href="<?php echo e($gfUrl); ?>" target="_blank"
                                                                                        class="text-[11px] text-blue-600 hover:underline truncate max-w-[120px]"
                                                                                        title="<?php echo e($gf['original_name'] ?? ''); ?>"><?php echo e($gf['original_name'] ?? 'file'); ?></a>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                            </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300 text-[10px]">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td class="px-3 py-2 text-right font-bold <?php echo e($gpsItemAction === 'rejected' ? 'text-red-500' : 'text-emerald-600'); ?>">Rp <?php echo e(number_format($gItem['biaya_sewa'] ?? 0, 0, ',', '.')); ?></td>
                                                                    <td class="px-3 py-2 text-center">
                                                                        <?php if($gpsItemAction === 'rejected'): ?>
                                                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-red-100 text-red-700">
                                                                                <i class="fa fa-times text-[8px]"></i> Ditolak
                                                                            </span>
                                                                        <?php elseif($gpsItemAction === 'approved'): ?>
                                                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-700">
                                                                                <i class="fa fa-check text-[8px]"></i> Disetujui
                                                                            </span>
                                                                        <?php elseif($gpsItemAction === 'pending' || is_null($gpsItemAction)): ?>
                                                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-yellow-100 text-yellow-700">
                                                                                <i class="fa fa-clock text-[8px]"></i> Pending
                                                                            </span>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300 text-[10px]">—</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            <tr class="border-t-2 border-green-200 bg-green-50/50">
                                                                <td colspan="10" class="px-3 py-2 text-right text-xs font-semibold text-gray-600">Total</td>
                                                                <td class="px-3 py-2 text-right text-sm font-bold <?php echo e($statusFilter === 'Ditolak' ? 'text-red-500' : 'text-emerald-600'); ?>">Rp <?php echo e(number_format($totalItems, 0, ',', '.')); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            
                                            
                                            <?php if(in_array($po->source_type, ['pajak', 'pajak_perpanjang', 'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang', 'kir', 'kir_perpanjang'])): ?>
                                            <?php
                                                $titleType = match($po->source_type) {
                                                    'pajak', 'pajak_perpanjang' => 'Pajak Kendaraan',
                                                    'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang' => 'Asuransi Kendaraan',
                                                    'kir', 'kir_perpanjang' => 'KIR',
                                                    default => 'Detail',
                                                };
                                                $iconColor = match($po->source_type) {
                                                    'pajak', 'pajak_perpanjang' => 'text-purple-600',
                                                    'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang' => 'text-blue-600',
                                                    'kir', 'kir_perpanjang' => 'text-orange-600',
                                                    default => 'text-gray-600',
                                                };
                                                $bgColor = match($po->source_type) {
                                                    'pajak', 'pajak_perpanjang' => 'bg-purple-50/30 border-purple-100',
                                                    'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang' => 'bg-blue-50/30 border-blue-100',
                                                    'kir', 'kir_perpanjang' => 'bg-orange-50/30 border-orange-100',
                                                    default => 'bg-gray-50/30 border-gray-100',
                                                };
                                                $borderColor = match($po->source_type) {
                                                    'pajak', 'pajak_perpanjang' => 'border-purple-100',
                                                    'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang' => 'border-blue-100',
                                                    'kir', 'kir_perpanjang' => 'border-orange-100',
                                                    default => 'border-gray-100',
                                                };
                                                
                                                // Ambil lampiran dari temp_files (PO baru) atau dari DB (PO lama)
                                                $lampiranFiles = $sourceData['temp_files']['attachments'] ?? [];
                                                if (empty($lampiranFiles)) {
                                                    $existingRecordId = $sourceData['existing_record_id'] ?? null;
                                                    $relType = match($po->source_type) {
                                                        'pajak', 'pajak_perpanjang' => 'pajak',
                                                        'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang' => 'asuransi',
                                                        'kir', 'kir_perpanjang' => 'kir',
                                                        default => null,
                                                    };
                                                    if ($existingRecordId && $relType) {
                                                        $dbAttachments = \App\Models\Attachment::where('relation_type', $relType)
                                                            ->where('relation_id', $existingRecordId)
                                                            ->get();
                                                        foreach ($dbAttachments as $att) {
                                                            $lampiranFiles[] = [
                                                                'original_name' => $att->file_name,
                                                                'path' => null,
                                                                'public_url' => asset($att->file_path),
                                                            ];
                                                        }
                                                    }
                                                }
                                            ?>
                                            <div class="<?php echo e($bgColor); ?> border-t px-6 py-4">
                                                <div class="flex items-center gap-2 mb-3">
                                                    <i class="fa fa-file-text <?php echo e($iconColor); ?> text-xs"></i>
                                                    <span class="text-[11px] font-bold <?php echo e($iconColor); ?> uppercase tracking-wide">Detail — <?php echo e($titleType); ?></span>
                                                </div>
                                                
                                                
                                                <div class="bg-white border <?php echo e($borderColor); ?> rounded-xl px-4 py-3 mb-3">
                                                    <div class="flex items-center gap-6">
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                            <p class="font-semibold text-gray-800 text-sm"><?php echo e($kendaraan ? $kendaraan->nopol . ' — ' . $kendaraan->merk : '-'); ?></p>
                                                        </div>
                                                        <div>
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal PO</p>
                                                            <p class="text-gray-700 text-sm"><?php echo e($po->tanggal_po ? $po->tanggal_po->format('d M Y') : '-'); ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                
                                                <div class="bg-white rounded-xl border <?php echo e($borderColor); ?> overflow-hidden">
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-gray-50 border-b border-gray-100">
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">PO Number</th>
                                                                <?php if(in_array($po->source_type, ['pajak', 'pajak_perpanjang'])): ?>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Jenis Pajak</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Bayar</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Jatuh Tempo</th>
                                                                <?php elseif(in_array($po->source_type, ['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'])): ?>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Perusahaan Asuransi</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Jenis Asuransi</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Mulai</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Berakhir</th>
                                                                <?php elseif(in_array($po->source_type, ['kir', 'kir_perpanjang'])): ?>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">No KTP</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama KTP</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lokasi Uji</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Bayar</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Masa Berlaku</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Penguji</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Status Uji</th>
                                                                    <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">No Uji</th>
                                                                <?php endif; ?>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Pemilik Rekening</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Bank</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">No. Rekening</th>
                                                                <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                <th class="text-right px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nominal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="border-t border-gray-50">
                                                                <td class="px-3 py-2">
                                                                    <span class="font-mono text-[11px] bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded border border-indigo-100"><?php echo e($po->po_id); ?></span>
                                                                </td>
                                                                <?php if(in_array($po->source_type, ['pajak', 'pajak_perpanjang'])): ?>
                                                                    <td class="px-3 py-2 text-gray-700"><?php echo e($sourceData['jenis_pajak'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sourceData['tanggal_bayar']) ? \Carbon\Carbon::parse($sourceData['tanggal_bayar'])->format('d M Y') : '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sourceData['jatuh_tempo']) ? \Carbon\Carbon::parse($sourceData['jatuh_tempo'])->format('d M Y') : '-'); ?></td>
                                                                <?php elseif(in_array($po->source_type, ['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'])): ?>
                                                                    <?php
                                                                        // Load relasi asuransi dan jenis asuransi
                                                                        $asuransiModel = isset($sourceData['asuransi_id']) ? \App\Models\Asuransi::find($sourceData['asuransi_id']) : null;
                                                                        $jenisAsuransiModel = isset($sourceData['jenis_asuransi_id']) ? \App\Models\JenisAsuransi::find($sourceData['jenis_asuransi_id']) : null;
                                                                    ?>
                                                                    <td class="px-3 py-2 text-gray-700"><?php echo e($asuransiModel->nama_asuransi ?? $sourceData['nama_asuransi'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-700"><?php echo e($jenisAsuransiModel->nama_jenis ?? $sourceData['jenis_asuransi'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sourceData['tgl_mulai']) ? \Carbon\Carbon::parse($sourceData['tgl_mulai'])->format('d M Y') : '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sourceData['tgl_berakhir']) ? \Carbon\Carbon::parse($sourceData['tgl_berakhir'])->format('d M Y') : '-'); ?></td>
                                                                <?php elseif(in_array($po->source_type, ['kir', 'kir_perpanjang'])): ?>
                                                                    <td class="px-3 py-2 font-mono text-gray-700"><?php echo e($sourceData['no_ktp'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-700"><?php echo e($sourceData['nama_ktp'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-700"><?php echo e($sourceData['lokasi_uji'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sourceData['tanggal_bayar']) ? \Carbon\Carbon::parse($sourceData['tanggal_bayar'])->format('d M Y') : '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sourceData['masa_berlaku']) ? \Carbon\Carbon::parse($sourceData['masa_berlaku'])->format('d M Y') : '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-700"><?php echo e($sourceData['penguji'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-700"><?php echo e($sourceData['status_uji'] ?? '-'); ?></td>
                                                                    <td class="px-3 py-2 text-gray-700"><?php echo e($sourceData['no_uji'] ?? '-'); ?></td>
                                                                <?php endif; ?>
                                                                <td class="px-3 py-2 text-gray-700"><?php echo e($sourceData['nama_rekening'] ?? $sourceData['nama_pemilik'] ?? '-'); ?></td>
                                                                <td class="px-3 py-2 text-gray-700"><?php echo e($sourceData['nama_bank'] ?? '-'); ?></td>
                                                                <td class="px-3 py-2 font-mono text-gray-700"><?php echo e($sourceData['no_rekening'] ?? '-'); ?></td>
                                                                
                                                                
                                                                <td class="px-3 py-2 text-center">
                                                                    <?php if(!empty($lampiranFiles)): ?>
                                                                        <div class="flex flex-col gap-0.5 items-center">
                                                                        <?php $__currentLoopData = $lampiranFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <?php
                                                                                $lfPath = $lf['path'] ?? '';
                                                                                $lfUrl = $lf['public_url'] ?? ($lfPath ? asset($lfPath) : null);
                                                                                $lfExt = strtolower(pathinfo($lf['original_name'] ?? '', PATHINFO_EXTENSION));
                                                                                $lfIcon = in_array($lfExt, ['jpg','jpeg','png','gif']) ? 'fa-image text-blue-400'
                                                                                    : ($lfExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                            ?>
                                                                            <?php if($lfUrl): ?>
                                                                                <a href="<?php echo e($lfUrl); ?>" target="_blank"
                                                                                    class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline truncate max-w-[140px]"
                                                                                    title="<?php echo e($lf['original_name'] ?? ''); ?>">
                                                                                    <i class="fa <?php echo e($lfIcon); ?> text-[10px]"></i>
                                                                                    <span class="truncate"><?php echo e($lf['original_name'] ?? 'file'); ?></span>
                                                                                </a>
                                                                            <?php endif; ?>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300 text-[10px]">—</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                
                                                                <td class="px-3 py-2 text-right font-bold text-emerald-600">Rp <?php echo e(number_format($sourceData['biaya'] ?? $sourceData['nominal'] ?? $po->total_harga ?? 0, 0, ',', '.')); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <?php if(false && in_array($po->source_type, ['pajak', 'pajak_perpanjang', 'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang', 'kir', 'kir_perpanjang', 'stnk'])): ?>
                                            
                                            <?php
                                                // Ambil dari temp_files (PO baru)
                                                $lampiranFilesLegacy = $sourceData['temp_files']['attachments'] ?? [];

                                                // Fallback: ambil dari tabel attachments DB (PO lama)
                                                if (empty($lampiranFilesLegacy)) {
                                                    $existingRecordId = $sourceData['existing_record_id'] ?? null;
                                                    $relType = match($po->source_type) {
                                                        'pajak', 'pajak_perpanjang'                                   => 'pajak',
                                                        'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'         => 'asuransi',
                                                        'kir', 'kir_perpanjang'                                       => 'kir',
                                                        default                                                       => null,
                                                    };
                                                    if ($existingRecordId && $relType) {
                                                        $dbAttachments = \App\Models\Attachment::where('relation_type', $relType)
                                                            ->where('relation_id', $existingRecordId)
                                                            ->get();
                                                        foreach ($dbAttachments as $att) {
                                                            $lampiranFilesLegacy[] = [
                                                                'original_name' => $att->file_name,
                                                                'path'          => null,
                                                                'public_url'    => asset($att->file_path),
                                                            ];
                                                        }
                                                    }
                                                }
                                            ?>
                                            <div class="bg-blue-50/30 border-t border-blue-100 px-6 py-4">
                                                <div class="flex items-center gap-2 mb-3">
                                                    <i class="fa fa-paperclip text-blue-600 text-xs"></i>
                                                    <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wide">Lampiran</span>
                                                </div>
                                                <?php if(!empty($lampiranFilesLegacy)): ?>
                                                    <div class="flex flex-wrap gap-2">
                                                        <?php $__currentLoopData = $lampiranFilesLegacy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php
                                                                $lfUrl = $lf['public_url']
                                                                    ?? (isset($lf['path']) ? asset($lf['path']) : null);
                                                            ?>
                                                            <?php if($lfUrl): ?>
                                                                <a href="<?php echo e($lfUrl); ?>" target="_blank"
                                                                    class="text-xs text-blue-600 hover:underline truncate max-w-[200px]"
                                                                    title="<?php echo e($lf['original_name'] ?? ''); ?>">
                                                                    <?php echo e($lf['original_name'] ?? 'file'); ?>

                                                                </a>
                                                            <?php endif; ?>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                <?php else: ?>
                                                    <p class="text-xs text-gray-400 italic">Tidak ada lampiran</p>
                                                <?php endif; ?>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?> 
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <?php if($data->hasPages()): ?>
        <div class="px-5 py-3 border-t border-gray-100">
            <?php echo e($data->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>


<div id="detailModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[92vh] overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa fa-file-invoice text-indigo-500"></i> Detail Purchase Order
                </h3>
                <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                    <span id="po_d_id" class="text-xs font-mono font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded"></span>
                    <span id="po_d_jenis" class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded"></span>
                </div>
            </div>
            <button onclick="closeDetailModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition flex items-center justify-center flex-shrink-0">
                <i class="fa fa-xmark text-sm"></i>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto" id="detailContent">
            <div class="flex items-center justify-center py-12">
                <i class="fa fa-spinner fa-spin text-2xl text-gray-400"></i>
            </div>
        </div>
    </div>
</div>


<div id="approveModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Approve Purchase Order</h3>
                <p class="text-sm text-gray-500 mt-0.5">No PO: <span id="approvePoId" class="font-mono font-semibold text-blue-600"></span></p>
            </div>
            <button onclick="closeApproveModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div id="approveModalLoading" class="flex items-center justify-center py-16">
            <div class="flex flex-col items-center gap-2 text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl"></i>
                <p class="text-sm">Memuat data item...</p>
            </div>
        </div>
        <div id="approveModalContent" class="hidden flex-1 overflow-y-auto">
            <div id="approveKendaraanInfo" class="px-6 pt-4 pb-2"></div>
            <div class="px-6 pb-2">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex gap-2">
                        <button type="button" onclick="approveSelectAll(true)"
                            class="text-[11px] text-green-600 font-medium px-2 py-0.5 bg-green-50 rounded-md border border-green-200 hover:bg-green-100">
                            Pilih Semua
                        </button>
                        <button type="button" onclick="approveSelectAll(false)"
                            class="text-[11px] text-gray-500 font-medium px-2 py-0.5 bg-gray-50 rounded-md border border-gray-200 hover:bg-gray-100">
                            Hapus Pilihan
                        </button>
                    </div>
                </div>
                <div id="approveItemList" class="space-y-2"></div>
            </div>
            <div class="px-6 pb-4 pt-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    Catatan Approval <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea id="approveCatatan" rows="2" placeholder="Catatan untuk approval ini..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"></textarea>
            </div>
            <div id="approveSummary" class="mx-6 mb-4 px-4 py-3 bg-slate-50 rounded-xl border border-slate-200 text-xs text-gray-600 hidden">
                <span id="approveSummaryText"></span>
            </div>
        </div>
        <div id="approveModalFooter" class="hidden border-t border-gray-100 px-6 py-4 flex gap-2 flex-shrink-0">
            <button type="button" onclick="closeApproveModal()"
                class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <button type="button" id="approveSubmitBtn" onclick="submitApproveItems()"
                class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-green-600 hover:bg-green-700 rounded-xl py-2.5 transition-colors">
                <i class="fa fa-check"></i> Konfirmasi Approval
            </button>
        </div>
    </div>
</div>


<div id="resubmitModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Ajukan Ulang GPS</h3>
                <p class="text-sm text-gray-500 mt-0.5">PO: <span id="resubmitPoNumber" class="font-mono font-semibold text-amber-600"></span></p>
            </div>
            <button onclick="closeResubmitModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div id="resubmitLoading" class="flex items-center justify-center py-16">
            <div class="flex flex-col items-center gap-2 text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl"></i>
                <p class="text-sm">Memuat data...</p>
            </div>
        </div>
        <form id="resubmitForm" method="POST" enctype="multipart/form-data"
              action="<?php echo e(route('gps-kendaraan.store')); ?>"
              class="hidden flex-1 overflow-y-auto flex flex-col">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="edit_purchase_order" id="resubmitPoId">
            <input type="hidden" name="kendaraan_id" id="resubmitKendaraanId">
            
            <div class="flex-1 overflow-y-auto px-6 pt-4 pb-2 space-y-4">
                <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-sm">
                    <p class="font-semibold text-gray-800" id="resubmitKendaraanInfo">-</p>
                    <p class="text-xs text-amber-600 mt-0.5" id="resubmitCatatan"></p>
                </div>
                
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                    <p class="text-xs text-blue-600 font-semibold mb-1"><i class="fa fa-info-circle"></i> Mode Edit — Ajukan Ulang</p>
                    <p class="text-xs text-gray-600">Hanya <strong>Biaya Sewa</strong>, <strong>Tanggal Ketentuan Bayar</strong>, dan <strong>Jatuh Tempo</strong> yang dapat diubah.</p>
                </div>
                
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Ketentuan Bayar <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_bayar" id="resubmitTanggalBayar" required
                            onchange="updateResubmitJatuhTempo()"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jatuh Tempo <span class="text-gray-400 font-normal">(auto +1 tahun)</span></label>
                        <input type="date" name="tanggal_habis" id="resubmitTanggalHabis" required readonly
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                    </div>
                </div>
                
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">GPS Items</p>
                    <div id="resubmitItemsContainer" class="space-y-3"></div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Keterangan</label>
                    <textarea name="keterangan" id="resubmitKeterangan" rows="2"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400"
                        placeholder="Keterangan tambahan..."></textarea>
                </div>
            </div>
            <div class="border-t border-gray-100 px-6 py-4 flex gap-2 flex-shrink-0">
                <button type="button" onclick="closeResubmitModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-xl py-2.5">
                    <i class="fa fa-rotate-right"></i> Ajukan Ulang
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>


<div id="resubmitSimpleModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h3 class="text-lg font-bold text-gray-800" id="resubmitSimpleTitle">Ajukan Ulang</h3>
                <p class="text-sm text-gray-500 mt-0.5">PO: <span id="resubmitSimplePoNumber" class="font-mono font-semibold text-amber-600"></span></p>
            </div>
            <button onclick="closeResubmitSimpleModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                <i class="fa fa-times"></i>
            </button>
        </div>

        
        <div id="resubmitSimpleLoading" class="flex items-center justify-center py-16">
            <div class="flex flex-col items-center gap-2 text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl"></i>
                <p class="text-sm">Memuat data...</p>
            </div>
        </div>

        
        <div id="resubmitSimpleBody" class="hidden flex-1 overflow-y-auto flex flex-col">
            
            <div class="px-6 pt-4 pb-2 space-y-4">
                <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-sm">
                    <p class="font-semibold text-gray-800" id="resubmitSimpleKendaraan">-</p>
                    <p class="text-xs text-amber-700 mt-0.5" id="resubmitSimpleCatatan"></p>
                </div>
            </div>

            
            <div id="resubmitSimpleFields" class="flex-1 overflow-y-auto px-6 pb-2 space-y-3"></div>

            <div class="border-t border-gray-100 px-6 py-4 flex gap-2 flex-shrink-0">
                <button type="button" onclick="closeResubmitSimpleModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="button" id="resubmitSimpleSubmitBtn" onclick="submitResubmitSimple()"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-xl py-2.5 transition-colors">
                    <i class="fa fa-rotate-right"></i> Ajukan Ulang
                </button>
            </div>
        </div>
    </div>
</div>


<div id="approveSimpleModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4" style="animation:slideUp .2s ease">
        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-sm">
                        <i class="fa fa-check"></i>
                    </span>
                    Approve Purchase Order
                </h2>
                <p id="approveSimpleSubtitle" class="text-xs text-gray-500 mt-1 ml-10"></p>
            </div>
            <button onclick="closeApproveSimpleModal()" class="text-gray-400 hover:text-red-500 text-lg transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3 text-sm text-green-700">
                <i class="fa fa-info-circle mr-1.5"></i>
                Setelah disetujui, pembayaran akan otomatis dibuat dan masuk ke daftar Pembayaran.
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan <span class="text-gray-400 font-normal">(opsional)</span></label>
                <textarea id="approveSimpleCatatan" rows="3" placeholder="Catatan persetujuan..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"></textarea>
            </div>
        </div>
        <div class="border-t border-gray-100 px-6 py-4 flex gap-2">
            <button type="button" onclick="closeApproveSimpleModal()"
                class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <button type="button" id="approveSimpleSubmitBtn" onclick="submitApproveSimple()"
                class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-green-600 hover:bg-green-700 rounded-xl py-2.5 transition-colors">
                <i class="fa fa-check"></i> Konfirmasi Approve
            </button>
        </div>
    </div>
</div>


<div id="rejectSimpleModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4" style="animation:slideUp .2s ease">
        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-sm">
                        <i class="fa fa-times"></i>
                    </span>
                    Tolak Purchase Order
                </h2>
                <p id="rejectSimpleSubtitle" class="text-xs text-gray-500 mt-1 ml-10"></p>
            </div>
            <button onclick="closeRejectSimpleModal()" class="text-gray-400 hover:text-red-500 text-lg transition-colors">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    Alasan Penolakan <span class="text-red-500">*</span>
                </label>
                <textarea id="rejectSimpleCatatan" rows="4" placeholder="Tuliskan alasan penolakan..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-red-400"></textarea>
            </div>
        </div>
        <div class="border-t border-gray-100 px-6 py-4 flex gap-2">
            <button type="button" onclick="closeRejectSimpleModal()"
                class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <button type="button" id="rejectSimpleSubmitBtn" onclick="submitRejectSimple()"
                class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl py-2.5 transition-colors">
                <i class="fa fa-times-circle"></i> Konfirmasi Tolak
            </button>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// ── GROUPED ACCORDION ─────────────────────────────────────────
function togglePoGroup(idx) {
    const body    = document.getElementById('po-grp-body-' + idx);
    const chevron = document.getElementById('po-grp-chevron-' + idx);
    if (!body) return;
    const isOpen = !body.classList.contains('hidden');
    body.classList.toggle('hidden', isOpen);
    if (chevron) chevron.style.transform = isOpen ? '' : 'rotate(90deg)';
}

// ── ROW EXPAND (detail items) ──────────────────────────────────
function togglePoRow(rowId) {
    const row     = document.getElementById(rowId);
    const chevron = document.getElementById('chv-' + rowId);
    if (!row) return;
    const isOpen = !row.classList.contains('hidden');
    row.classList.toggle('hidden', isOpen);
    if (chevron) chevron.style.transform = isOpen ? '' : 'rotate(90deg)';
}

// Auto-buka grup pertama saat halaman load
document.addEventListener('DOMContentLoaded', function () {
    // Buka semua grup jika hanya 1, atau buka grup pertama
    const firstBody = document.getElementById('po-grp-body-0');
    const firstChev = document.getElementById('po-grp-chevron-0');
    if (firstBody) {
        firstBody.classList.remove('hidden');
        if (firstChev) firstChev.style.transform = 'rotate(90deg)';
    }
});

// ── CHART ─────────────────────────────────────────────────────
const chartManager = new ChartManager();
document.addEventListener('chartFilterChange', function (e) {
    if (e.detail.filterId === 'poChartFilter') {
        const filters = {
            filter_type:   e.detail.filterType,
            start_date:    e.detail.startDate,
            end_date:      e.detail.endDate,
            specific_year: e.detail.specificYear,
        };
        if (!chartManager.hasChart('poBarChart')) {
            initPoCharts(filters);
        } else {
            updatePoCharts(filters);
        }
    }
});
async function initPoCharts(filters) {
    try {
        await chartManager.initChartsFromAPI('purchase-order', {
            pie: 'poPieChart', bar: 'poBarChart', line: 'poLineChart'
        }, filters, { accentLine: true });
    } catch (e) { console.error('Error loading PO charts:', e); }
}
async function updatePoCharts(filters) {
    try {
        const isScrollable = filters.filter_type === 'custom';
        await chartManager.updateChartsFromAPI('purchase-order', {
            pie: 'poPieChart', bar: 'poBarChart', line: 'poLineChart'
        }, filters, { scrollable: isScrollable, accentLine: true }, { scrollable: isScrollable });
    } catch (e) { console.error('Error updating PO charts:', e); }
}

// ── DETAIL MODAL ──────────────────────────────────────────────
// statusFilter dikirim dari Blade ke JS
const _currentStatusFilter = '<?php echo e($statusFilter); ?>';

function viewDetail(poId) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('detailContent');
    modal.classList.remove('hidden'); modal.classList.add('flex');
    document.getElementById('po_d_id').textContent = '';
    document.getElementById('po_d_jenis').textContent = '';
    content.innerHTML = '<div class="flex items-center justify-center py-12"><i class="fa fa-spinner fa-spin text-2xl text-gray-400"></i></div>';

    fetch('/admin/purchase-order/' + poId + '/detail?tab=' + _currentStatusFilter)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('po_d_id').textContent    = data.po.po_id || '-';
                document.getElementById('po_d_jenis').textContent = data.po.source_type_name || '';
                content.innerHTML = buildDetailContent(data);
            } else {
                content.innerHTML = '<p class="text-red-600 text-center py-8 text-sm">' + (data.message || 'Gagal memuat data') + '</p>';
            }
        })
        .catch(err => {
            content.innerHTML = '<p class="text-red-600 text-center py-8 text-sm">' + err.message + '</p>';
        });
}

function buildDetailContent(data) {
    const po      = data.po;
    const details = data.details;

    // ── Helper: file chip ────────────────────────────────────
    function fileChip(filePath, fileName, colorClass) {
        colorClass = colorClass || 'bg-blue-50 border-blue-200 text-blue-700';
        if (!filePath) return '';
        const ext   = (fileName || filePath).split('.').pop().toLowerCase();
        const isImg = ['jpg','jpeg','png','gif','webp'].includes(ext);
        const icon  = isImg ? 'fa-image' : (ext === 'pdf' ? 'fa-file-pdf' : 'fa-paperclip');
        return '<a href="' + filePath + '" target="_blank" title="' + (fileName || filePath) + '"'
            + ' class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-medium hover:opacity-80 transition-opacity ' + colorClass + ' max-w-[180px]">'
            + '<i class="fa ' + icon + ' text-[10px] flex-shrink-0"></i>'
            + '<span class="truncate">' + (fileName || 'file') + '</span></a>';
    }

    // ── Helper: info cell ────────────────────────────────────
    function infoCell(label, value) {
        if (!value || value === '-') return '';
        return '<div class="bg-gray-50 rounded-xl px-3 py-2.5">'
            + '<p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide mb-0.5">' + label + '</p>'
            + '<p class="text-sm font-medium text-gray-700">' + value + '</p>'
            + '</div>';
    }

    let html = '<div class="px-6 py-4 space-y-4">';

    // ── 1. Info utama PO ─────────────────────────────────────
    html += '<div class="grid grid-cols-2 sm:grid-cols-4 gap-3">'
        + infoCell('Tanggal PO', po.tanggal_po)
        + infoCell('Pemohon', po.pemohon)
        + infoCell('Departemen', po.departemen)
        + infoCell('Vendor', po.vendor)
        + '</div>';

    // ── 2. Info Kendaraan & Service ───────────────────────────
    const k = details.kendaraan || {};
    const kLabel = (k.nopol && k.nopol !== '-') ? (k.nopol + ' — ' + (k.merk || '')) : null;

    // Helper: format date string YYYY-MM-DD → "04 Oct 2026"
    function fmtDate(str) {
        if (!str || str === '-') return str;
        const d = new Date(str);
        if (isNaN(d.getTime())) return str;
        return d.toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' });
    }

    if (kLabel || details.tanggal_service || (details.tanggal_bayar && !isGps) || (details.tanggal_habis && !isGps)) {
        const isService   = ['service_part','service_incident','service_asuransi'].includes(details.type);
        const isServiceAsr = details.type === 'service_asuransi';
        const isGps = details.type === 'gps';
        const accentColor = isServiceAsr ? 'blue' : (isService ? 'orange' : 'green');
        html += '<div class="bg-' + accentColor + '-50/50 border border-' + accentColor + '-100 rounded-xl px-4 py-3">'
            + '<p class="text-[10px] font-bold text-' + accentColor + '-600 uppercase tracking-wide mb-2">'
            + '<i class="fa fa-car mr-1"></i> Kendaraan & Service</p>'
            + '<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">';
        if (kLabel)                 html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Kendaraan</p><p class="font-semibold text-gray-800">' + kLabel + '</p></div>';
        // PENTING: Untuk Service Asuransi, JANGAN tampilkan Tgl Service di header (sudah ada per-item)
        if (details.tanggal_service && !isServiceAsr) html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tgl Service</p><p class="text-gray-700">' + fmtDate(details.tanggal_service) + '</p></div>';
        // PENTING: Untuk GPS, JANGAN tampilkan Tgl Bayar dan Berlaku s/d di header (sudah ada di grid data GPS)
        if (details.tanggal_bayar && !isGps)  html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tgl Bayar</p><p class="text-gray-700">' + fmtDate(details.tanggal_bayar) + '</p></div>';
        if (details.tanggal_habis && !isGps)  html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Berlaku s/d</p><p class="text-gray-700">' + fmtDate(details.tanggal_habis) + '</p></div>';
        if (details.kilometer && details.kilometer !== '-') html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Kilometer</p><p class="text-gray-700">' + details.kilometer + ' km</p></div>';
        if (details.nama_asuransi && details.nama_asuransi !== '-') html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Asuransi</p><p class="text-gray-700">' + details.nama_asuransi + '</p></div>';
        html += '</div>';
        // Keluhan (untuk Service Parts/Incident) - tampilkan di bawah grid sebagai full-width
        if (isService && details.keluhan && details.keluhan !== '-') {
            html += '<div class="mt-3 pt-3 border-t border-' + accentColor + '-100"><p class="text-[10px] text-gray-400 uppercase mb-0.5">Keluhan</p><p class="text-gray-700 text-xs">' + details.keluhan + '</p></div>';
        }
        html += '</div>';
    }

    // ── 3. Keterangan / Alasan PO ────────────────────────────
    const alasanValue = po.catatan;
    const ketValue    = po.keterangan || details.keterangan;
    if (alasanValue && alasanValue !== '-') {
        html += '<div class="bg-blue-50 rounded-xl px-4 py-3 border border-blue-100">'
            + '<p class="text-[10px] text-blue-500 font-semibold uppercase tracking-wide mb-1">Alasan Permintaan</p>'
            + '<p class="text-sm text-blue-800">' + alasanValue + '</p></div>';
    } else if (ketValue && ketValue !== '-') {
        html += '<div class="bg-blue-50 rounded-xl px-4 py-3 border border-blue-100">'
            + '<p class="text-[10px] text-blue-500 font-semibold uppercase tracking-wide mb-1">Keterangan</p>'
            + '<p class="text-sm text-blue-800">' + ketValue + '</p></div>';
    }

    // ── 4. Items / Parts ──────────────────────────────────────
    const items = details.items || [];
    if (items.length > 0) {
        // Untuk GPS: tampilkan dengan style grid seperti KIR (bukan card list)
        const isGps = details.type === 'gps';
        const isRejectedTab  = _currentStatusFilter === 'Ditolak';
        const isSemua        = _currentStatusFilter === 'semua' || _currentStatusFilter === 'Pending';
        
        if (isGps) {
            // GPS: Gunakan layout grid seperti KIR
            const totalFiltered = items.reduce((sum, item) => sum + Number(item.biaya_sewa || 0), 0);
            const totalColor = isRejectedTab ? 'text-red-500' : 'text-emerald-600';
            
            items.forEach(function(item, idx) {
                html += '<div class="border border-gray-100 rounded-xl px-4 py-4 space-y-3' + (idx > 0 ? ' mt-4' : '') + '">';
                
                // Header: Hanya Status Badge (PO Number dihapus karena sudah ada di modal header)
                if (item.action) {
                    html += '<div class="flex items-center justify-end gap-2 mb-2">';
                    if (item.action === 'approved') {
                        html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700"><i class="fa fa-check text-[8px]"></i> Disetujui</span>';
                    } else if (item.action === 'rejected') {
                        html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700"><i class="fa fa-times text-[8px]"></i> Ditolak</span>';
                    } else if (item.action === 'pending') {
                        html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700"><i class="fa fa-clock text-[8px]"></i> Pending</span>';
                    }
                    html += '</div>';
                }
                
                // Grid data GPS (dengan header/label untuk setiap field)
                html += '<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">';
                // Nama GPS
                if (item.gps_name) html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Nama GPS</p><p class="font-semibold text-gray-700">' + item.gps_name + '</p></div>';
                // Type GPS
                if (item.type && item.type !== '-') html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Type GPS</p><p class="text-gray-700">' + item.type + '</p></div>';
                // Tgl Bayar (dari details, bukan per item)
                if (details.tanggal_bayar) html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tgl Bayar</p><p class="text-gray-700">' + fmtDate(details.tanggal_bayar) + '</p></div>';
                // Berlaku s/d (dari details, bukan per item)
                if (details.tanggal_habis) html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Berlaku s/d</p><p class="text-gray-700">' + fmtDate(details.tanggal_habis) + '</p></div>';
                html += '</div>';
                
                // Total Nominal
                const itemBiaya = Number(item.biaya_sewa || 0);
                const biayaColor = item.action === 'rejected' ? 'text-red-500' : 'text-emerald-600';
                html += '<div class="flex items-center justify-between bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-2">'
                    + '<span class="text-xs text-gray-500">Total Nominal</span>'
                    + '<span class="text-sm font-bold ' + biayaColor + '">Rp ' + itemBiaya.toLocaleString('id-ID') + '</span></div>';
                
                // Informasi Bank
                const hasBank = (item.nama_bank && item.nama_bank !== '-') || (item.no_rekening && item.no_rekening !== '-') || (item.nama_pemilik && item.nama_pemilik !== '-');
                if (hasBank) {
                    const bankName = item.nama_bank || '-';
                    const bankRek  = item.no_rekening || '-';
                    const namaRek  = item.nama_pemilik || '-';
                    html += '<div class="bg-amber-50 border border-amber-200 rounded-xl px-3 py-2.5">'
                        + '<p class="text-[10px] font-semibold text-amber-600 uppercase mb-1.5"><i class="bi bi-bank mr-1"></i>Informasi Bank</p>'
                        + '<div class="flex flex-wrap gap-x-5 gap-y-1 text-xs">';
                    if (namaRek !== '-') html += '<div><span class="text-[10px] text-gray-400 uppercase block">Pemilik Rekening</span><span class="font-medium text-gray-700">' + namaRek + '</span></div>';
                    if (bankName !== '-') html += '<div><span class="text-[10px] text-gray-400 uppercase block">Nama Bank</span><span class="font-medium text-gray-700">' + bankName + '</span></div>';
                    if (bankRek !== '-') html += '<div><span class="text-[10px] text-gray-400 uppercase block">No. Rekening</span><span class="font-mono font-medium text-gray-700">' + bankRek + '</span></div>';
                    html += '</div></div>';
                }
                
                // Lampiran
                const lampiranArr = item.lampiran || [];
                if (lampiranArr.length > 0) {
                    html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase mb-1.5"><i class="fa fa-paperclip mr-1"></i>Lampiran</p>'
                        + '<div class="flex flex-wrap gap-1.5">';
                    lampiranArr.forEach(function(f) {
                        html += fileChip(f.file_path, f.file_name, 'bg-blue-50 border-blue-200 text-blue-700');
                    });
                    html += '</div></div>';
                }
                
                // Catatan penolakan
                if (item.catatan_penolakan) {
                    html += '<div class="bg-red-50 border border-red-200 rounded-xl px-3 py-2">'
                        + '<p class="text-[10px] font-semibold text-red-600 uppercase mb-1">Alasan Penolakan</p>'
                        + '<p class="text-xs text-red-700">' + item.catatan_penolakan + '</p></div>';
                }
                
                html += '</div>';
            });
        } else {
            // Service/Part: gunakan layout list biasa
            html += '<div class="border border-gray-100 rounded-xl overflow-hidden">'
                + '<div class="bg-gray-50 px-4 py-2 border-b border-gray-100 flex items-center justify-between">'
                + '<p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Detail Items (' + items.length + ')</p>';
            
            const isRejectedTab  = _currentStatusFilter === 'Ditolak';
            const isSemua        = _currentStatusFilter === 'semua' || _currentStatusFilter === 'Pending';
            const totalFiltered  = items.reduce((sum, item) => {
                if (isSemua && item.action === 'rejected') return sum;
                return sum + Number(item.biaya || item.biaya_sewa || 0);
            }, 0);
            const totalColor = isRejectedTab ? 'text-red-500' : 'text-emerald-600';
            
            html += '<p class="text-sm font-bold ' + totalColor + '">Total: Rp ' + totalFiltered.toLocaleString('id-ID') + '</p>'
                + '</div>';

        items.forEach(function(item, idx) {
            const isGps          = false; // already handled in if block above
            const isServicePart  = details.type === 'service_part';
            const isServiceIncident = details.type === 'service_incident';
            const isServiceAsr   = details.type === 'service_asuransi';

            const itemName   = item.nama_part || item.gps_name || item.nama_kejadian || '-';
            const itemBiaya  = Number(item.biaya || item.biaya_sewa || 0);
            const hasBank    = (item.nama_bank && item.nama_bank !== '-') || (item.no_rekening && item.no_rekening !== '-');
            const lampiranArr = item.lampiran || [];
            const hasLampiran = lampiranArr.length > 0;

            // Biaya color sesuai status
            let biayaColor = 'text-emerald-600'; // default
            let cardBorderColor = 'border-gray-200';
            let cardBgColor = 'bg-white';
            if (item.action === 'rejected') {
                biayaColor = 'text-red-500';
                cardBorderColor = 'border-red-200';
                cardBgColor = 'bg-red-50/30';
            } else if (item.action === 'pending') {
                biayaColor = 'text-yellow-600';
                cardBorderColor = 'border-yellow-200';
                cardBgColor = 'bg-yellow-50/30';
            } else if (item.action === 'approved') {
                cardBorderColor = 'border-green-200';
                cardBgColor = 'bg-green-50/30';
            } else if (isRejectedTab) {
                biayaColor = 'text-red-500';
            }

            // Card wrapper dengan spacing
            html += '<div class="' + (idx > 0 ? 'mt-3' : '') + ' border ' + cardBorderColor + ' rounded-xl overflow-hidden ' + cardBgColor + '">';
            
            // Header card: PO Number + Biaya
            html += '<div class="bg-gradient-to-r from-gray-50 to-gray-100 px-4 py-2.5 border-b ' + cardBorderColor + ' flex items-center justify-between">';
            
            // Left: PO Number + Status badge
            html += '<div class="flex items-center gap-2">';
            if (item.po_number) {
                html += '<span class="text-[11px] font-mono font-bold px-2 py-1 rounded bg-purple-100 text-purple-700 border border-purple-200">' + item.po_number + '</span>';
            } else {
                html += '<span class="text-[11px] font-semibold text-gray-500">Item #' + (idx + 1) + '</span>';
            }
            
            // Badge status item
            if (item.action) {
                if (item.action === 'approved') {
                    html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700"><i class="fa fa-check text-[8px]"></i> Disetujui</span>';
                } else if (item.action === 'rejected') {
                    html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700"><i class="fa fa-times text-[8px]"></i> Ditolak</span>';
                } else if (item.action === 'pending') {
                    html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700"><i class="fa fa-clock text-[8px]"></i> Pending</span>';
                }
            }
            html += '</div>';
            
            // Right: Biaya
            html += '<span class="text-sm font-bold ' + biayaColor + '">Rp ' + itemBiaya.toLocaleString('id-ID') + '</span>';
            html += '</div>';

            // Body card: Detail item
            html += '<div class="px-4 py-3">';
            
            // Grid info utama part
            html += '<div class="grid grid-cols-2 gap-x-4 gap-y-3 mb-3 text-xs">';
            
            // Nama Part (full width)
            html += '<div class="col-span-2">';
            // Label dinamis: Nama Kejadian untuk Service Asuransi, Nama Part untuk lainnya
            const namaPartLabel = isServiceAsr ? 'Nama Kejadian' : 'Nama Part';
            html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-1">' + namaPartLabel + '</p>';
            html += '<div class="flex items-center gap-1.5 flex-wrap">';
            if (item.category_nama && item.category_nama !== '-') {
                html += '<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700">' + item.category_nama + '</span>';
            }
            html += '<span class="text-sm font-semibold text-gray-800">' + itemName + '</span>';
            html += '</div></div>';

            // Part Number (TIDAK untuk Service Asuransi)
            if (!isServiceAsr) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Part Number</p>';
                html += '<p class="font-mono text-gray-700 text-sm">' + (item.part_number && item.part_number !== '-' ? item.part_number : '-') + '</p>';
                html += '</div>';
            }

            // Tanggal Service (HANYA untuk Service Asuransi)
            if (isServiceAsr) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Tgl Service</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.tanggal_service ? fmtDate(item.tanggal_service) : '-') + '</p>';
                html += '</div>';
            }

            // Periode Mulai (HANYA untuk Service Asuransi)
            if (isServiceAsr) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Periode Mulai</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.periode_mulai ? fmtDate(item.periode_mulai) : '-') + '</p>';
                html += '</div>';
            }

            // Periode Selesai (HANYA untuk Service Asuransi)
            if (isServiceAsr) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Periode Selesai</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.periode_selesai ? fmtDate(item.periode_selesai) : '-') + '</p>';
                html += '</div>';
            }

            // Posisi (untuk Service Parts & Service Incident)
            if (isServicePart || isServiceIncident) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Posisi</p>';
                html += '<p class="text-blue-700 font-medium text-sm">' + (item.posisi && item.posisi !== '-' ? item.posisi : '-') + '</p>';
                html += '</div>';
            }

            // Serial Number (untuk Service Parts & Service Incident)
            if (isServicePart || isServiceIncident) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Serial Number</p>';
                html += '<p class="font-mono text-gray-700 text-sm">' + (item.serial_number && item.serial_number !== '-' ? item.serial_number : '-') + '</p>';
                html += '</div>';
            }

            // Tanggal Pasang (untuk Service Parts & Service Incident)
            if (isServicePart || isServiceIncident) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Tgl Pasang</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.tanggal_pasang ? fmtDate(item.tanggal_pasang) : '-') + '</p>';
                html += '</div>';
            }

            // Biaya (menampilkan biaya item)
            html += '<div>';
            html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Biaya (Rp)</p>';
            html += '<p class="font-bold text-emerald-600 text-sm">Rp ' + itemBiaya.toLocaleString('id-ID') + '</p>';
            html += '</div>';

            // Supplier (untuk Service Parts & Service Incident)
            if (isServicePart || isServiceIncident) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Supplier</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.supplier && item.supplier !== '-' ? item.supplier : '-') + '</p>';
                html += '</div>';
            }

            // Keterangan Limit (HANYA untuk Service Parts)
            if (isServicePart) {
                html += '<div class="col-span-2">';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Keterangan Limit</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.keterangan_limit && item.keterangan_limit !== '-' ? item.keterangan_limit : '-') + '</p>';
                html += '</div>';
            }

            html += '</div>'; // Close grid

            // Catatan penolakan
            if (item.catatan_penolakan) {
                html += '<div class="mb-3 px-3 py-2 bg-red-50 border border-red-200 rounded-lg">';
                html += '<p class="text-[10px] text-red-400 uppercase font-semibold mb-0.5">Catatan Penolakan</p>';
                html += '<p class="text-[11px] text-red-700">' + item.catatan_penolakan + '</p>';
                html += '</div>';
            }

            // ── Keterangan Limit badges ──────────────────────────────
            const ketLimitStr = item.keterangan_limit || item.keterangan || null;
            if (ketLimitStr && ketLimitStr !== '-' && isServicePart) {
                const badges = ketLimitStr.split(',').map(s => s.trim()).filter(Boolean);
                if (badges.length > 0) {
                    html += '<div class="flex flex-wrap gap-1 mb-2">';
                    badges.forEach(function(badge) {
                        const bl = badge.toLowerCase();
                        let bc = 'bg-green-100 text-green-700';
                        if (bl.includes('melebihi')) {
                            bc = 'bg-red-100 text-red-700';
                        } else if (!bl.includes('belum') && bl.includes('sudah mencapai')) {
                            bc = 'bg-yellow-100 text-yellow-700';
                        }
                        html += '<span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium ' + bc + '">' + badge.charAt(0).toUpperCase() + badge.slice(1) + '</span>';
                    });
                    html += '</div>';
                }
            }

            // Info supplier + bank per item
            const itemSupplier = item.supplier || null;
            if (itemSupplier || hasBank) {
                html += '<div class="bg-amber-50 border border-amber-200 rounded-lg px-3 py-2.5 mb-3">';
                html += '<p class="text-[10px] font-semibold text-amber-600 uppercase tracking-wide mb-2"><i class="fa fa-building mr-1"></i> Informasi Bank</p>';
                html += '<div class="grid grid-cols-2 gap-x-4 gap-y-2 text-xs">';
                
                // REMOVED: Supplier display (already shown in main details above)
                
                const namaRek = item.nama_rekening || item.nama_pemilik;
                if (namaRek && namaRek !== '-') {
                    html += '<div>';
                    html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Pemilik Rekening</p>';
                    html += '<p class="font-medium text-gray-700">' + namaRek + '</p>';
                    html += '</div>';
                }
                
                if (item.nama_bank && item.nama_bank !== '-') {
                    html += '<div>';
                    html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Nama Bank</p>';
                    html += '<p class="font-medium text-gray-700">' + item.nama_bank + '</p>';
                    html += '</div>';
                }
                
                if (item.no_rekening && item.no_rekening !== '-') {
                    html += '<div>';
                    html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">No. Rekening</p>';
                    html += '<p class="font-mono font-medium text-gray-700">' + item.no_rekening + '</p>';
                    html += '</div>';
                }
                
                html += '</div></div>';
            }

            // Lampiran per item
            if (lampiranArr.length > 0) {
                html += '<div class="bg-blue-50 border border-blue-200 rounded-lg px-3 py-2.5">';
                html += '<p class="text-[10px] font-semibold text-blue-600 uppercase tracking-wide mb-2"><i class="fa fa-paperclip mr-1"></i> Lampiran</p>';
                html += '<div class="flex flex-wrap gap-1.5">';
                lampiranArr.forEach(function(f) {
                    html += fileChip(f.file_path, f.file_name, 'bg-white border-blue-300 text-blue-700');
                });
                html += '</div></div>';
            }

            html += '</div>'; // Close card body
            html += '</div>'; // Close card wrapper
        });

        // Total row (di luar loop, tidak dalam container border lagi)
        html += '<div class="mt-3 bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-xl px-4 py-3 flex justify-between items-center">'
            + '<span class="text-sm font-semibold text-gray-600">Total Keseluruhan</span>'
            + '<span class="text-lg font-bold ' + totalColor + '">Rp ' + totalFiltered.toLocaleString('id-ID') + '</span>'
            + '</div>';
        } // end else (Service/Part)

    } else if (details.type === 'asuransi_kendaraan' || details.type === 'pajak' || details.type === 'kir') {
        // Single-item types — tampilkan info spesifik
        html += '<div class="border border-gray-100 rounded-xl px-4 py-4 space-y-3">';
        html += '<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">';
        if (details.type === 'pajak') {
            if (details.jenis_pajak)   html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Jenis Pajak</p><p class="font-semibold text-gray-700">' + details.jenis_pajak + '</p></div>';
            if (details.tanggal_bayar) html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tgl Bayar</p><p class="text-gray-700">' + details.tanggal_bayar + '</p></div>';
            if (details.jatuh_tempo)   html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Jatuh Tempo</p><p class="text-gray-700">' + details.jatuh_tempo + '</p></div>';
        } else if (details.type === 'asuransi_kendaraan') {
            if (details.perusahaan)    html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Perusahaan</p><p class="font-semibold text-gray-700">' + details.perusahaan + '</p></div>';
            if (details.jenis_asuransi)html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Jenis</p><p class="text-gray-700">' + details.jenis_asuransi + '</p></div>';
            if (details.tgl_mulai)     html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tgl Mulai</p><p class="text-gray-700">' + details.tgl_mulai + '</p></div>';
            if (details.tgl_berakhir)  html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Berlaku s/d</p><p class="text-gray-700">' + details.tgl_berakhir + '</p></div>';
        } else if (details.type === 'kir') {
            if (details.no_ktp)        html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">No. KTP</p><p class="font-mono text-gray-700">' + details.no_ktp + '</p></div>';
            if (details.nama_ktp)      html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Nama KTP</p><p class="text-gray-700">' + details.nama_ktp + '</p></div>';
            if (details.lokasi_uji)    html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Lokasi Uji</p><p class="text-gray-700">' + details.lokasi_uji + '</p></div>';
            if (details.no_uji)        html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">No. Uji</p><p class="font-mono text-gray-700">' + details.no_uji + '</p></div>';
            if (details.tanggal_bayar) html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tgl Bayar</p><p class="text-gray-700">' + details.tanggal_bayar + '</p></div>';
            if (details.masa_berlaku)  html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Berlaku s/d</p><p class="text-gray-700">' + details.masa_berlaku + '</p></div>';
            if (details.penguji)       html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Nama Penguji</p><p class="text-gray-700">' + details.penguji + '</p></div>';
            if (details.status_uji)    html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Status Uji</p><p class="text-gray-700">' + details.status_uji + '</p></div>';
        }
        html += '</div>';

        // Nominal
        const nominalVal = details.nominal || details.biaya || 0;
        if (nominalVal) {
            html += '<div class="flex items-center justify-between bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-2">'
                + '<span class="text-xs text-gray-500">Total Nominal</span>'
                + '<span class="text-sm font-bold text-emerald-600">Rp ' + Number(nominalVal).toLocaleString('id-ID') + '</span></div>';
        }

        // Bank info (single item) - urutan: Pemilik Rekening | Nama Bank | No. Rekening
        // PENTING: Tampilkan info bank untuk semua single-item types (pajak, asuransi, KIR)
        const bankName = details.nama_bank || '-';
        const bankRek  = details.no_rekening || '-';
        const namaRek  = details.nama_rekening || details.nama_pemilik || '-';
        
        // Tampilkan jika minimal salah satu field bank terisi (bukan "-")
        const hasBankInfo = (bankName !== '-') || (bankRek !== '-') || (namaRek !== '-');
        
        if (hasBankInfo) {
            html += '<div class="bg-amber-50 border border-amber-200 rounded-xl px-3 py-2.5">'
                + '<p class="text-[10px] font-semibold text-amber-600 uppercase mb-1.5"><i class="bi bi-bank mr-1"></i>Informasi Bank</p>'
                + '<div class="flex flex-wrap gap-x-5 gap-y-1 text-xs">';
            if (namaRek !== '-') html += '<div><span class="text-[10px] text-gray-400 uppercase block">Pemilik Rekening</span><span class="font-medium text-gray-700">' + namaRek + '</span></div>';
            if (bankName !== '-') html += '<div><span class="text-[10px] text-gray-400 uppercase block">Nama Bank</span><span class="font-medium text-gray-700">' + bankName + '</span></div>';
            if (bankRek  !== '-') html += '<div><span class="text-[10px] text-gray-400 uppercase block">No. Rekening</span><span class="font-mono font-medium text-gray-700">' + bankRek + '</span></div>';
            html += '</div></div>';
        }

        // Lampiran
        const lampiranArr = details.lampiran || [];
        if (lampiranArr.length > 0) {
            html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase mb-1.5"><i class="fa fa-paperclip mr-1"></i>Lampiran</p>'
                + '<div class="flex flex-wrap gap-1.5">';
            lampiranArr.forEach(function(f) {
                html += fileChip(f.file_path, f.file_name, 'bg-blue-50 border-blue-200 text-blue-700');
            });
            html += '</div></div>';
        }
        html += '</div>';
    }

    // ── 5. Info Approval ──────────────────────────────────────
    if (po.disetujui_oleh || po.tanggal_persetujuan || po.catatan_approval) {
        // Tentukan label approval berdasarkan status PO dan tab aktif
        const isPartialPO    = po.status === 'Disetujui' && _currentStatusFilter === 'Ditolak';
        const isFullRejected = po.status === 'Ditolak';
        const isApproved     = po.status === 'Disetujui' && _currentStatusFilter !== 'Ditolak';

        let apColor, apIcon, apLabel;
        if (isPartialPO) {
            // PO partial: sebagian disetujui, sebagian ditolak
            apColor = 'orange'; apIcon = 'fa-exclamation-circle'; apLabel = 'Partial — Ada Item Ditolak';
        } else if (isFullRejected) {
            apColor = 'red'; apIcon = 'fa-times-circle'; apLabel = 'Ditolak';
        } else {
            apColor = 'green'; apIcon = 'fa-check-circle'; apLabel = 'Disetujui';
        }

        html += '<div class="bg-' + apColor + '-50 border border-' + apColor + '-200 rounded-xl px-4 py-3">'
            + '<p class="text-[10px] font-semibold text-' + apColor + '-600 uppercase tracking-wide mb-2">'
            + '<i class="fa ' + apIcon + ' mr-1"></i> Info Approval — ' + apLabel + '</p>'
            + '<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">';
        if (po.disetujui_oleh)       html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Oleh</p><p class="font-semibold text-gray-700">' + po.disetujui_oleh + '</p></div>';
        if (po.tanggal_persetujuan)  html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tanggal</p><p class="text-gray-700">' + po.tanggal_persetujuan + '</p></div>';
        if (po.catatan_approval)     html += '<div class="col-span-2 sm:col-span-3"><p class="text-[10px] text-gray-400 uppercase mb-0.5">Catatan</p><p class="text-gray-700">' + po.catatan_approval + '</p></div>';
        html += '</div></div>';
    }

    html += '<div class="pb-2"><button onclick="closeDetailModal()" class="w-full text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2 hover:bg-gray-50 transition-colors">Tutup</button></div>';
    html += '</div>';
    return html;
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.replace('flex','hidden');
    document.getElementById('detailModal').classList.add('hidden');
}

// ── APPROVE MODAL ─────────────────────────────────────────────
let currentApprovePoId = null, approveItemDecisions = [], approveLockedIdx = [];
function openApproveModal(poId, poNumber) {
    currentApprovePoId = poId;
    document.getElementById('approvePoId').textContent = poNumber;
    document.getElementById('approveModalLoading').classList.remove('hidden');
    document.getElementById('approveModalContent').classList.add('hidden');
    document.getElementById('approveModalFooter').classList.add('hidden');
    document.getElementById('approveModal').classList.remove('hidden');
    document.getElementById('approveModal').classList.add('flex');
    fetch('/admin/purchase-order/' + poId + '/detail')
        .then(r => r.json())
        .then(function(data) {
            if (!data.success) throw new Error(data.message || 'Gagal memuat data');
            renderApproveItems(data);
            document.getElementById('approveModalLoading').classList.add('hidden');
            document.getElementById('approveModalContent').classList.remove('hidden');
            document.getElementById('approveModalFooter').classList.remove('hidden');
        })
        .catch(function(err) {
            document.getElementById('approveModalLoading').innerHTML = '<div class="text-center text-red-500 py-8"><p class="text-sm">' + err.message + '</p></div>';
        });
}
function renderApproveItems(data) {
    const details = data.details, items = details.items || [];
    const lockedApprovedIdx = (details.locked_approved_idx || []).map(Number);
    approveLockedIdx = lockedApprovedIdx;

    // Items yang dikembalikan server sudah terfilter (locked items tidak ada).
    // approveItemDecisions diindeks berdasarkan posisi array items (0,1,2...).
    // _original_idx per item dipakai saat submit agar server bisa lookup $gpsItems[$origIdx].
    approveItemDecisions = items.map(function() { return { action: null, catatan: '' }; });

    const k = details.kendaraan || {};
    const isServicePart     = details.type === 'service_part';
    const isServiceIncident = details.type === 'service_incident';
    const isServiceAsuransi = details.type === 'service_asuransi';

    // ── Header info kendaraan ─────────────────────────────────
    if (isServicePart || isServiceIncident) {
        document.getElementById('approveKendaraanInfo').innerHTML =
            '<div class="bg-orange-50 border border-orange-200 rounded-xl px-4 py-3 mb-3 flex items-center gap-3"><i class="fa fa-tools text-orange-600"></i>'
            + '<div class="text-sm flex-1"><div class="flex items-center gap-2 flex-wrap"><span class="font-bold text-gray-800">' + (k.nopol || '-') + '</span>'
            + '<span class="text-gray-500">' + (k.merk || '') + '</span></div>'
            + '<div class="flex gap-3 mt-0.5 text-xs text-gray-400 flex-wrap">'
            + '<span>Tgl Service: <b class="text-gray-600">' + (details.tanggal_service || '-') + '</b></span>'
            + '<span>KM: <b class="text-gray-600">' + (details.kilometer || '-') + '</b></span>'
            + (details.keluhan ? '<span>Keluhan: <b class="text-gray-600">' + details.keluhan + '</b></span>' : '')
            + '</div></div></div>';
    } else if (isServiceAsuransi) {
        document.getElementById('approveKendaraanInfo').innerHTML =
            '<div class="bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 mb-3 flex items-center gap-3"><i class="fa fa-shield-halved text-blue-600"></i>'
            + '<div class="text-sm flex-1"><div class="flex items-center gap-2 flex-wrap"><span class="font-bold text-gray-800">' + (k.nopol || '-') + '</span>'
            + '<span class="text-gray-500">' + (k.merk || '') + '</span>'
            + (details.nama_asuransi && details.nama_asuransi !== '-' ? '<span class="bg-blue-100 text-blue-700 text-[10px] font-semibold px-1.5 py-0.5 rounded">' + details.nama_asuransi + '</span>' : '')
            + '</div>'
            + '<div class="flex gap-3 mt-0.5 text-xs text-gray-400 flex-wrap">'
            + '<span>Tgl Service: <b class="text-gray-600">' + (details.tanggal_service || '-') + '</b></span>'
            + '</div></div></div>';
    } else {
        document.getElementById('approveKendaraanInfo').innerHTML =
            '<div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3 mb-3 flex items-center gap-3"><i class="fa fa-car text-green-600"></i>'
            + '<div class="text-sm"><span class="font-bold text-gray-800">' + (k.nopol || '-') + '</span>'
            + '<span class="text-gray-500 ml-2">' + (k.merk || '') + '</span>'
            + '<span class="ml-3 text-gray-400 text-xs">Tgl Bayar: <b>' + (details.tanggal_bayar || '-') + '</b></span>'
            + '<span class="ml-3 text-gray-400 text-xs">Berlaku s/d: <b>' + (details.tanggal_habis || '-') + '</b></span></div></div>';
    }

    const list = document.getElementById('approveItemList');
    list.innerHTML = '';

    // Update item count label
    const visibleCount = items.length;
    const labelEl = document.querySelector('#approveModal .text-xs.font-semibold.text-gray-500');

    items.forEach(function(item, idx) {
        // Server sudah exclude locked items — tidak ada skip check di sini.
        // Simpan _original_idx agar submit bisa menggunakan index yang benar ke $gpsItems.
        const originalIdx = item._original_idx !== undefined ? item._original_idx : idx;
        approveItemDecisions[idx]._original_idx = originalIdx;

        let itemTitle, itemSubtitle = '', itemNominal, bankInfo = '';

        if (isServiceAsuransi) {
            itemTitle   = item.nama_kejadian || '-';
            itemNominal = item.biaya || 0;
            // Lampiran per kejadian
            const lamps = item.lampiran || [];
            if (lamps.length > 0) {
                const lampHtml = lamps.map(function(lf) {
                    const ext   = (lf.file_type || '').toLowerCase();
                    const isImg = ['jpg','jpeg','png','webp','gif'].includes(ext);
                    const icon  = isImg ? 'fa-image text-blue-400' : (ext === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                    return '<a href="' + lf.file_path + '" target="_blank" class="inline-flex items-center gap-1 text-[10px] text-blue-600 hover:underline max-w-[150px] truncate">'
                        + '<i class="fa ' + icon + ' text-[9px]"></i><span class="truncate">' + (lf.file_name || 'file') + '</span></a>';
                }).join('');
                itemSubtitle = '<div class="flex flex-wrap gap-1.5 mt-1">' + lampHtml + '</div>';
            }
        } else if (isServicePart || isServiceIncident) {
            itemTitle    = item.nama_part || '-';
            itemNominal  = item.biaya || 0;
            const badgeParts = [
                item.category_nama ? '<span class="bg-orange-100 text-orange-700 px-1.5 py-0.5 rounded text-[10px] font-semibold">' + item.category_nama + '</span>' : '',
                item.part_number && item.part_number !== '-' ? '<span class="font-mono text-gray-400 text-[10px]">' + item.part_number + '</span>' : '',
                item.kondisi && item.kondisi !== '-' ? '<span class="text-gray-400 text-[10px]">· ' + item.kondisi + '</span>' : '',
            ].filter(Boolean).join(' ');
            itemSubtitle = badgeParts ? '<div class="flex flex-wrap items-center gap-1 mt-0.5">' + badgeParts + '</div>' : '';
            const bankName = item.nama_bank || '-';
            const bankRek  = item.no_rekening || '-';
            const bankAn   = item.nama_pemilik || item.nama_rekening || '-';
            const bankParts = [
                bankName !== '-' ? '<span><i class="fa fa-building text-[9px]"></i> ' + bankName + '</span>' : '',
                bankRek  !== '-' ? '<span class="font-mono">' + bankRek + '</span>' : '',
                bankAn   !== '-' ? '<span>a/n ' + bankAn + '</span>' : '',
            ].filter(Boolean);
            bankInfo = bankParts.join(' ');
        } else {
            // GPS
            itemTitle   = item.gps_name || '-';
            itemNominal = item.biaya_sewa || 0;
            const bankName = item.nama_bank || '-';
            const bankRek  = item.no_rekening || '-';
            const bankAn   = item.nama_pemilik || item.nama_rekening || '-';
            const bankParts = [
                bankName !== '-' ? '<span><i class="fa fa-building text-[9px]"></i> ' + bankName + '</span>' : '',
                bankRek  !== '-' ? '<span class="font-mono">' + bankRek + '</span>' : '',
                bankAn   !== '-' ? '<span>a/n ' + bankAn + '</span>' : '',
            ].filter(Boolean);
            bankInfo = bankParts.join(' ');
            itemSubtitle = '<span class="text-xs bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded font-mono">' + (item.type || '-') + '</span>';
        }

        const accentColor = isServiceAsuransi ? 'blue'
            : (isServicePart || isServiceIncident) ? 'orange'
            : 'green';

        const card = document.createElement('div');
        card.id = 'approve-item-card-' + idx;
        card.className = 'border border-gray-200 rounded-xl overflow-hidden transition-all bg-white';

        card.innerHTML =
            // Main row
            '<div class="flex items-start gap-3 px-4 py-3">'
            + '<div class="flex-shrink-0 mt-0.5" id="approve-item-status-' + idx + '">'
            + '<span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">'
            + '<i class="fa fa-circle text-[6px]"></i> Pending</span>'
            + '</div>'
            + '<div class="flex-1 min-w-0">'
            + '<div class="flex items-center gap-2 flex-wrap">'
            + '<span class="text-xs text-gray-400">#' + (idx + 1) + '</span>'
            + (item.po_number ? '<span class="text-[10px] font-mono font-semibold px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 border border-purple-100">' + item.po_number + '</span>' : '')
            + '<span class="font-semibold text-gray-800 text-sm">' + itemTitle + '</span>'
            + '<span class="ml-auto text-xs font-bold text-emerald-600">Rp ' + formatNumber(itemNominal) + '</span>'
            + '</div>'
            + (itemSubtitle ? itemSubtitle : '')
            + (bankInfo ? '<div class="mt-1 flex flex-wrap gap-x-3 text-[11px] text-gray-400">' + bankInfo + '</div>' : '')
            + (isServicePart && (item.keterangan_limit || item.keterangan) && (item.keterangan_limit || item.keterangan) !== '-' ? '<p class="mt-1 text-[10px] text-gray-400 italic">' + (item.keterangan_limit || item.keterangan) + '</p>' : '')
            + '</div>'
            // Tombol Approve & Reject inline
            + '<div class="flex items-center gap-2 flex-shrink-0">'
            + '<button type="button" id="approve-btn-' + idx + '" onclick="setPoItemAction(' + idx + ', \'approved\')"'
            + ' class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-green-600 border-green-300 hover:bg-green-50">'
            + '<i class="fa fa-check text-[10px]"></i> Approve</button>'
            + '<button type="button" id="reject-btn-' + idx + '" onclick="setPoItemAction(' + idx + ', \'rejected\')"'
            + ' class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-red-500 border-red-300 hover:bg-red-50">'
            + '<i class="fa fa-times text-[10px]"></i> Reject</button>'
            + '</div>'
            + '</div>'
            // Reject reason panel (hidden by default)
            + '<div id="reject-item-panel-' + idx + '" class="hidden px-4 pb-3 pt-2 border-t border-red-100 bg-red-50/20">'
            + '<label class="text-[11px] font-semibold text-red-500 mb-1.5 block">Alasan Penolakan <span class="font-normal text-red-400">(opsional)</span></label>'
            + '<textarea id="reject-catatan-' + idx + '" rows="2" placeholder="Tulis alasan penolakan item ini..." class="w-full text-xs px-3 py-2 border border-red-200 rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-red-100 bg-white"></textarea>'
            + '</div>';

        list.appendChild(card);
    });

    updateApproveSummary();
}
function setPoItemAction(idx, action) {
    if (!approveItemDecisions[idx]) return;

    // Toggle: click same action again = reset to null
    const current = approveItemDecisions[idx].action;
    approveItemDecisions[idx].action = (current === action) ? null : action;
    const newAction = approveItemDecisions[idx].action;

    const card        = document.getElementById('approve-item-card-' + idx);
    const statusBadge = document.getElementById('approve-item-status-' + idx);
    const rejectPanel = document.getElementById('reject-item-panel-' + idx);
    const approveBtn  = document.getElementById('approve-btn-' + idx);
    const rejectBtn   = document.getElementById('reject-btn-' + idx);

    if (newAction === 'approved') {
        card.className = 'border border-green-300 rounded-xl overflow-hidden transition-all bg-green-50/30';
        statusBadge.innerHTML = '<span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700"><i class="fa fa-circle-check text-[10px]"></i> Approved</span>';
        approveBtn.className  = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-green-600 text-white border-green-600 shadow-sm';
        rejectBtn.className   = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-red-500 border-red-300 hover:bg-red-50';
        rejectPanel.classList.add('hidden');
    } else if (newAction === 'rejected') {
        card.className = 'border border-red-300 rounded-xl overflow-hidden transition-all bg-red-50/30';
        statusBadge.innerHTML = '<span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700"><i class="fa fa-circle-xmark text-[10px]"></i> Rejected</span>';
        approveBtn.className  = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-green-600 border-green-300 hover:bg-green-50';
        rejectBtn.className   = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-red-600 text-white border-red-600 shadow-sm';
        rejectPanel.classList.remove('hidden');
    } else {
        // null — reset to pending
        card.className = 'border border-gray-200 rounded-xl overflow-hidden transition-all bg-white';
        statusBadge.innerHTML = '<span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500"><i class="fa fa-circle text-[6px]"></i> Pending</span>';
        approveBtn.className  = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-green-600 border-green-300 hover:bg-green-50';
        rejectBtn.className   = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-red-500 border-red-300 hover:bg-red-50';
        rejectPanel.classList.add('hidden');
    }

    updateApproveSummary();
}
function approveSelectAll(select) {
    // Semua items di approveItemDecisions sudah non-locked — tidak perlu skip check
    approveItemDecisions.forEach(function(d, idx) {
        if (select) {
            setPoItemAction_silent(idx, 'approved');
        } else {
            setPoItemAction_silent(idx, null);
        }
    });
    // Update all visuals after bulk operation
    approveItemDecisions.forEach(function(d, idx) {
        _updateItemVisual(idx, d.action);
    });
    updateApproveSummary();
}

// Internal: set action without triggering individual visual update (used by bulk ops)
function setPoItemAction_silent(idx, action) {
    if (!approveItemDecisions[idx]) return;
    approveItemDecisions[idx].action = action;
}

// Internal: update visual state of a single item card
function _updateItemVisual(idx, action) {
    const card        = document.getElementById('approve-item-card-' + idx);
    const statusBadge = document.getElementById('approve-item-status-' + idx);
    const rejectPanel = document.getElementById('reject-item-panel-' + idx);
    const approveBtn  = document.getElementById('approve-btn-' + idx);
    const rejectBtn   = document.getElementById('reject-btn-' + idx);
    if (!card) return;

    if (action === 'approved') {
        card.className = 'border border-green-300 rounded-xl overflow-hidden transition-all bg-green-50/30';
        statusBadge.innerHTML = '<span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700"><i class="fa fa-circle-check text-[10px]"></i> Approved</span>';
        approveBtn.className  = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-green-600 text-white border-green-600 shadow-sm';
        rejectBtn.className   = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-red-500 border-red-300 hover:bg-red-50';
        rejectPanel.classList.add('hidden');
    } else if (action === 'rejected') {
        card.className = 'border border-red-300 rounded-xl overflow-hidden transition-all bg-red-50/30';
        statusBadge.innerHTML = '<span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700"><i class="fa fa-circle-xmark text-[10px]"></i> Rejected</span>';
        approveBtn.className  = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-green-600 border-green-300 hover:bg-green-50';
        rejectBtn.className   = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-red-600 text-white border-red-600 shadow-sm';
        rejectPanel.classList.remove('hidden');
    } else {
        card.className = 'border border-gray-200 rounded-xl overflow-hidden transition-all bg-white';
        statusBadge.innerHTML = '<span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500"><i class="fa fa-circle text-[6px]"></i> Pending</span>';
        approveBtn.className  = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-green-600 border-green-300 hover:bg-green-50';
        rejectBtn.className   = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-white text-red-500 border-red-300 hover:bg-red-50';
        rejectPanel.classList.add('hidden');
    }
}
function updateApproveSummary() {
    // Semua items di approveItemDecisions sudah non-locked (server sudah filter)
    const approved = approveItemDecisions.filter(function(d) { return d.action === 'approved'; }).length;
    const rejected = approveItemDecisions.filter(function(d) { return d.action === 'rejected'; }).length;
    const pending  = approveItemDecisions.filter(function(d) { return d.action === null; }).length;
    const total    = approveItemDecisions.length;

    const summary = document.getElementById('approveSummary');
    const text    = document.getElementById('approveSummaryText');
    if (total > 0 && (approved > 0 || rejected > 0)) {
        summary.classList.remove('hidden');
        let parts = [];
        if (approved > 0) parts.push('<i class="fa fa-circle-check text-green-500 mr-1"></i><b>' + approved + '</b> disetujui');
        if (rejected > 0) parts.push('<i class="fa fa-circle-xmark text-red-400 mr-1"></i><b>' + rejected + '</b> ditolak');
        if (pending  > 0) parts.push('<i class="fa fa-circle text-gray-400 mr-1"></i><b>' + pending  + '</b> pending');
        text.innerHTML = parts.join(' &nbsp;·&nbsp; ');
    } else {
        summary.classList.add('hidden');
    }
}
async function submitApproveItems() {
    // Semua items di approveItemDecisions sudah non-locked (server sudah filter)
    const decided = approveItemDecisions.filter(function(d) { return d.action !== null; });
    const approved = decided.filter(function(d) { return d.action === 'approved'; });
    const rejected = decided.filter(function(d) { return d.action === 'rejected'; });

    // Must have at least 1 decided item
    if (decided.length === 0) {
        alert('Pilih minimal 1 item — klik tombol Approve atau Reject pada item yang ingin diputuskan.');
        return;
    }

    // Build confirm message
    let confirmMsg = '';
    const pendingCount = approveItemDecisions.filter(function(d) { return d.action === null; }).length;
    if (approved.length > 0 && rejected.length > 0) {
        confirmMsg = 'Approve ' + approved.length + ' item, tolak ' + rejected.length + ' item';
    } else if (approved.length > 0) {
        confirmMsg = 'Approve ' + approved.length + ' item';
    } else {
        confirmMsg = 'Tolak ' + rejected.length + ' item';
    }
    if (pendingCount > 0) {
        confirmMsg += ' (' + pendingCount + ' item belum diputuskan, akan dilewati)';
    }
    if (!confirm(confirmMsg + '?')) return;

    const btn = document.getElementById('approveSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';

    const formData = new FormData();
    const token = document.querySelector('meta[name="csrf-token"]');
    formData.append('_token', token ? token.content : '');
    formData.append('catatan', document.getElementById('approveCatatan').value);

    // Kirim keputusan menggunakan _original_idx sebagai key agar server bisa lookup
    // $gpsItems[$origIdx] dengan benar (bukan posisi array setelah filter)
    approveItemDecisions.forEach(function(d, arrayIdx) {
        if (d.action === null) return; // skip undecided
        const origIdx = d._original_idx !== undefined ? d._original_idx : arrayIdx;
        const catatan = d.action === 'rejected'
            ? ((document.getElementById('reject-catatan-' + arrayIdx) || {}).value || '')
            : '';
        formData.append('items[' + origIdx + '][action]',  d.action);
        formData.append('items[' + origIdx + '][catatan]', catatan);
    });

    try {
        const res    = await fetch('/admin/purchase-order/' + currentApprovePoId + '/approve-items', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
            window.location.href = result.redirect || window.location.href;
        } else {
            alert(result.message || 'Terjadi kesalahan.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Approval';
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Approval';
    }
}
function closeApproveModal() {
    document.getElementById('approveModal').classList.add('hidden'); document.getElementById('approveModal').classList.remove('flex');
    document.getElementById('approveCatatan').value = ''; currentApprovePoId = null; approveItemDecisions = [];
}

// ── RESUBMIT MODAL ────────────────────────────────────────────
let resubmitGpsData = [];
function openResubmitModal(poId, poNumber) {
    document.getElementById('resubmitPoNumber').textContent = poNumber;
    document.getElementById('resubmitLoading').classList.remove('hidden');
    document.getElementById('resubmitForm').classList.add('hidden');
    document.getElementById('resubmitModal').classList.remove('hidden');
    document.getElementById('resubmitModal').classList.add('flex');
    fetch('/admin/purchase-order/' + poId + '/resubmit', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({}),
    })
    .then(r => r.json())
    .then(function(data) {
        if (!data.success) throw new Error(data.message || 'Gagal memuat data');
        renderResubmitForm(data);
        document.getElementById('resubmitLoading').classList.add('hidden');
        document.getElementById('resubmitForm').classList.remove('hidden');
    })
    .catch(function(err) {
        document.getElementById('resubmitLoading').innerHTML = '<div class="text-center text-red-500 py-8"><p class="text-sm">' + err.message + '</p></div>';
    });
}
function renderResubmitForm(data) {
    document.getElementById('resubmitPoId').value        = data.po_id;
    document.getElementById('resubmitKendaraanId').value = data.kendaraan_id;
    // Set tanggal fields — sekarang visible editable fields
    document.getElementById('resubmitTanggalBayar').value = data.tanggal_bayar;
    document.getElementById('resubmitTanggalHabis').value  = data.tanggal_habis;
    document.getElementById('resubmitKeterangan').value    = data.keterangan || '';
    document.getElementById('resubmitKendaraanInfo').textContent = (data.nopol || '-') + ' — ' + (data.merk || '');
    if (data.catatan) document.getElementById('resubmitCatatan').textContent = 'Alasan ditolak: ' + data.catatan;
    resubmitGpsData = data.gps_items || [];
    const container = document.getElementById('resubmitItemsContainer');
    container.innerHTML = '';
    resubmitGpsData.forEach(function(item, idx) {
        const div = document.createElement('div');
        div.className = 'border border-gray-200 rounded-xl p-4 space-y-2 bg-gray-50/50';
        // Hidden inputs untuk field yang tidak diubah user
        div.innerHTML = '<input type="hidden" name="gps_items[' + idx + '][gps_id]"      value="' + (item.gps_id      || '') + '">'
            + '<input type="hidden" name="gps_items[' + idx + '][type]"       value="' + (item.type       || '') + '">'
            + '<input type="hidden" name="gps_items[' + idx + '][nama_bank]"  value="' + (item.nama_bank  || '') + '">'
            + '<input type="hidden" name="gps_items[' + idx + '][no_rekening]" value="' + (item.no_rekening || '') + '">'
            + '<input type="hidden" name="gps_items[' + idx + '][nama_pemilik]" value="' + (item.nama_pemilik || '') + '">'
            // Label nama GPS
            + '<div class="flex items-center gap-2">'
            + '<span class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 text-[10px] font-bold flex items-center justify-center">' + (idx + 1) + '</span>'
            + '<span class="text-xs font-semibold text-gray-700">' + (item.nama_gps || '-') + '</span>'
            + '<span class="font-mono text-[10px] bg-gray-200 text-gray-500 px-1.5 py-0.5 rounded">' + (item.type || '') + '</span>'
            + '</div>'
            // Hanya Biaya Sewa yang visible
            + '<div><label class="text-xs font-semibold text-gray-600">Biaya Sewa <span class="text-red-500">*</span></label>'
            + '<input type="number" name="gps_items[' + idx + '][biaya_sewa]" value="' + (item.biaya_sewa || 0) + '" required min="0"'
            + ' class="w-full mt-1 border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400"></div>';
        container.appendChild(div);
    });
}

// Auto-calculate Jatuh Tempo (Tanggal Ketentuan Bayar + 1 tahun)
function updateResubmitJatuhTempo() {
    const tanggalBayarEl = document.getElementById('resubmitTanggalBayar');
    const jatuhTempoEl   = document.getElementById('resubmitTanggalHabis');
    if (!tanggalBayarEl || !jatuhTempoEl) return;
    
    const tanggalBayar = tanggalBayarEl.value;
    if (!tanggalBayar) {
        jatuhTempoEl.value = '';
        return;
    }
    
    // Tambah 1 tahun
    const date = new Date(tanggalBayar);
    date.setFullYear(date.getFullYear() + 1);
    
    // Format YYYY-MM-DD
    const yyyy = date.getFullYear();
    const mm   = String(date.getMonth() + 1).padStart(2, '0');
    const dd   = String(date.getDate()).padStart(2, '0');
    jatuhTempoEl.value = yyyy + '-' + mm + '-' + dd;
}

function closeResubmitModal() {
    document.getElementById('resubmitModal').classList.replace('flex','hidden');
    document.getElementById('resubmitModal').classList.add('hidden');
}

// ── BACKDROP CLICK ────────────────────────────────────────────
document.getElementById('detailModal')?.addEventListener('click',   function(e) { if (e.target === this) closeDetailModal(); });
document.getElementById('approveModal')?.addEventListener('click',  function(e) { if (e.target === this) closeApproveModal(); });
document.getElementById('resubmitModal')?.addEventListener('click', function(e) { if (e.target === this) closeResubmitModal(); });

function formatNumber(n) { return Number(n).toLocaleString('id-ID'); }
// ── RESUBMIT via PO (pajak/asuransi/KIR → redirect ke form edit) ─
async function resubmitViaPO(poId) {
    try {
        const formData = new FormData();
        const token = document.querySelector('meta[name="csrf-token"]');
        formData.append('_token', token ? token.content : '');
        const res = await fetch('/admin/purchase-order/' + poId + '/resubmit', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success && result.redirect) {
            window.location.href = result.redirect;
        } else {
            alert(result.message || 'Terjadi kesalahan.');
        }
    } catch (e) { alert('Terjadi kesalahan jaringan.'); }
}

// ── RESUBMIT SIMPLE MODAL (pajak / asuransi_kendaraan / kir) ─────
let _resubmitSimplePoId   = null;
let _resubmitSimpleType   = null;

const _resubmitSimpleTitles = {
    pajak:                          'Ajukan Ulang — Pajak Kendaraan',
    pajak_perpanjang:               'Ajukan Ulang — Perpanjangan Pajak',
    asuransi_kendaraan:             'Ajukan Ulang — Asuransi Kendaraan',
    asuransi_kendaraan_perpanjang:  'Ajukan Ulang — Perpanjangan Asuransi',
    kir:                            'Ajukan Ulang — KIR',
    kir_perpanjang:                 'Ajukan Ulang — Perpanjangan KIR',
};

function openResubmitSimpleModal(poId, poNumber, sourceType) {
    _resubmitSimplePoId = poId;
    _resubmitSimpleType = sourceType;

    document.getElementById('resubmitSimplePoNumber').textContent = poNumber;
    document.getElementById('resubmitSimpleTitle').textContent = _resubmitSimpleTitles[sourceType] || 'Ajukan Ulang';
    document.getElementById('resubmitSimpleLoading').classList.remove('hidden');
    document.getElementById('resubmitSimpleBody').classList.add('hidden');
    document.getElementById('resubmitSimpleModal').classList.remove('hidden');
    document.getElementById('resubmitSimpleModal').classList.add('flex');

    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    fetch('/admin/purchase-order/' + poId + '/resubmit-modal', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({}),
    })
    .then(r => r.json())
    .then(function(data) {
        if (!data.success) throw new Error(data.message || 'Gagal memuat data');
        renderResubmitSimpleForm(data);
        document.getElementById('resubmitSimpleLoading').classList.add('hidden');
        document.getElementById('resubmitSimpleBody').classList.remove('hidden');
    })
    .catch(function(err) {
        document.getElementById('resubmitSimpleLoading').innerHTML =
            '<div class="text-center text-red-500 py-8 px-6"><i class="fa fa-exclamation-triangle text-xl mb-2"></i><p class="text-sm">' + err.message + '</p></div>';
    });
}

function renderResubmitSimpleForm(data) {
    document.getElementById('resubmitSimpleKendaraan').textContent = (data.nopol || '-') + ' — ' + (data.merk || '');
    const catatanEl = document.getElementById('resubmitSimpleCatatan');
    catatanEl.textContent = data.catatan ? 'Alasan ditolak: ' + data.catatan : '';

    const container = document.getElementById('resubmitSimpleFields');
    container.innerHTML = '';

    // ── Detect EDIT MODE: PO yang di-reject dan ada existing_record_id ──────
    const isEditMode = !!(data.existing_record_id || data.id);

    // Info box: Mode Edit
    let html = '';
    if (isEditMode) {
        html += '<div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-4">';
        html += '<p class="text-xs text-blue-600 font-semibold mb-1"><i class="fa fa-info-circle"></i> Mode Edit — Ajukan Ulang</p>';
        html += '<p class="text-xs text-gray-600">Hanya <strong>Biaya</strong> dan <strong>Tanggal</strong> yang dapat diubah. Data lainnya tetap sesuai pengajuan sebelumnya.</p>';
        html += '</div>';
    }

    if (['pajak', 'pajak_perpanjang'].includes(data.source_type)) {
        // PAJAK: Hidden semua field kecuali Nominal + Tanggal
        if (isEditMode) {
            html += '<input type="hidden" id="rsf_nama_pemilik" value="' + (data.nama_pemilik || '') + '">';
            html += '<input type="hidden" id="rsf_nama_bank" value="' + (data.nama_bank || '') + '">';
            html += '<input type="hidden" id="rsf_no_rekening" value="' + (data.no_rekening || '') + '">';
            
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Ketentuan Bayar <span class="text-red-500">*</span></label>';
            html += '<input type="date" id="rsf_tanggal_bayar" value="' + (data.tanggal_bayar || '') + '" onchange="updateRsfJatuhTempo()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Jatuh Tempo <span class="text-gray-400 font-normal">(auto +1 tahun)</span></label>';
            html += '<input type="date" id="rsf_jatuh_tempo" value="' + (data.jatuh_tempo || '') + '" readonly class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed"></div>';
            html += '</div>';
            
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Nominal (Rp) <span class="text-red-500">*</span></label>';
            html += '<input type="number" id="rsf_nominal" value="' + (data.nominal || '') + '" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400 bg-white"></div>';
        } else {
            // CREATE MODE: tampilkan semua field
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Nominal (Rp) <span class="text-red-500">*</span></label>';
            html += '<input type="number" id="rsf_nominal" value="' + (data.nominal || '') + '" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pemilik</label>';
            html += '<input type="text" id="rsf_nama_pemilik" value="' + (data.nama_pemilik || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Nama Bank</label>';
            html += '<input type="text" id="rsf_nama_bank" value="' + (data.nama_bank || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">No. Rekening</label>';
            html += '<input type="text" id="rsf_no_rekening" value="' + (data.no_rekening || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '</div>';
        }

    } else if (['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'].includes(data.source_type)) {
        // ASURANSI KENDARAAN: Hidden semua field kecuali Tgl Mulai, Tgl Berakhir, Biaya
        if (isEditMode) {
            html += '<input type="hidden" id="rsf_durasi_bulan" value="' + (data.durasi_bulan || '') + '">';
            html += '<input type="hidden" id="rsf_nama_bank" value="' + (data.nama_bank || '') + '">';
            html += '<input type="hidden" id="rsf_no_rekening" value="' + (data.no_rekening || '') + '">';
            html += '<input type="hidden" id="rsf_nama_rekening" value="' + (data.nama_rekening || '') + '">';
            
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Tgl Mulai <span class="text-red-500">*</span></label>';
            html += '<input type="date" id="rsf_tgl_mulai" value="' + (data.tgl_mulai || '') + '" onchange="updateRsfTglBerakhir()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Tgl Berakhir <span class="text-gray-400 font-normal">(auto +1 tahun)</span></label>';
            html += '<input type="date" id="rsf_tgl_berakhir" value="' + (data.tgl_berakhir || '') + '" readonly class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed"></div>';
            html += '</div>';
            
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Biaya (Rp) <span class="text-red-500">*</span></label>';
            html += '<input type="number" id="rsf_biaya" value="' + (data.biaya || '') + '" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400 bg-white"></div>';
        } else {
            // CREATE MODE: tampilkan semua field
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Tgl Mulai <span class="text-red-500">*</span></label>';
            html += '<input type="date" id="rsf_tgl_mulai" value="' + (data.tgl_mulai || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Tgl Berakhir <span class="text-red-500">*</span></label>';
            html += '<input type="date" id="rsf_tgl_berakhir" value="' + (data.tgl_berakhir || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '</div>';
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Durasi (bulan)</label>';
            html += '<input type="number" id="rsf_durasi_bulan" value="' + (data.durasi_bulan || '') + '" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Biaya (Rp) <span class="text-red-500">*</span></label>';
            html += '<input type="number" id="rsf_biaya" value="' + (data.biaya || '') + '" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '</div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Nama Bank</label>';
            html += '<input type="text" id="rsf_nama_bank" value="' + (data.nama_bank || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">No. Rekening</label>';
            html += '<input type="text" id="rsf_no_rekening" value="' + (data.no_rekening || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pemilik Rekening</label>';
            html += '<input type="text" id="rsf_nama_rekening" value="' + (data.nama_rekening || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '</div>';
        }

    } else {
        // KIR: Hidden semua field kecuali Tanggal Bayar, Masa Berlaku, Biaya
        if (isEditMode) {
            html += '<input type="hidden" id="rsf_no_uji" value="' + (data.no_uji || '') + '">';
            html += '<input type="hidden" id="rsf_nama_bank" value="' + (data.nama_bank || '') + '">';
            html += '<input type="hidden" id="rsf_no_rekening" value="' + (data.no_rekening || '') + '">';
            
            // Info box: Preview Estimasi (akan di-update otomatis saat ubah tanggal)
            html += '<div id="rsf_kir_preview_box" class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 mb-4">';
            html += '<p class="text-xs text-amber-700 font-semibold mb-2"><i class="fa fa-calendar-check"></i> Preview Hasil Perhitungan</p>';
            html += '<div class="grid grid-cols-2 gap-3 text-xs">';
            html += '<div><span class="text-gray-600">Tanggal Ketentuan Bayar:</span>';
            html += '<p id="rsf_preview_tanggal_ketentuan" class="font-bold text-gray-800 mt-0.5">—</p>';
            html += '<p class="text-[10px] text-gray-500 mt-0.5">Tanggal Bayar - 1 bulan</p></div>';
            html += '<div><span class="text-gray-600">Masa Berlaku Baru:</span>';
            html += '<p id="rsf_preview_masa_berlaku" class="font-bold text-gray-800 mt-0.5">—</p>';
            html += '<p class="text-[10px] text-gray-500 mt-0.5">Tanggal Bayar + 6 bulan</p></div>';
            html += '</div></div>';
            
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Bayar <span class="text-red-500">*</span></label>';
            html += '<input type="date" id="rsf_tanggal_bayar" value="' + (data.tanggal_bayar || '') + '" onchange="updateRsfMasaBerlaku()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Masa Berlaku s/d <span class="text-gray-400 font-normal">(auto +6 bulan)</span></label>';
            html += '<input type="date" id="rsf_masa_berlaku" value="' + (data.masa_berlaku || '') + '" readonly class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed"></div>';
            html += '</div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Biaya (Rp) <span class="text-red-500">*</span></label>';
            html += '<input type="number" id="rsf_biaya" value="' + (data.biaya || '') + '" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
        } else {
            // CREATE MODE: tampilkan semua field
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">No. Uji</label>';
            html += '<input type="text" id="rsf_no_uji" value="' + (data.no_uji || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Bayar <span class="text-red-500">*</span></label>';
            html += '<input type="date" id="rsf_tanggal_bayar" value="' + (data.tanggal_bayar || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '</div>';
            html += '<div class="grid grid-cols-2 gap-3">';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Masa Berlaku s/d <span class="text-red-500">*</span></label>';
            html += '<input type="date" id="rsf_masa_berlaku" value="' + (data.masa_berlaku || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Biaya (Rp) <span class="text-red-500">*</span></label>';
            html += '<input type="number" id="rsf_biaya" value="' + (data.biaya || '') + '" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '</div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">Nama Bank</label>';
            html += '<input type="text" id="rsf_nama_bank" value="' + (data.nama_bank || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
            html += '<div><label class="block text-xs font-semibold text-gray-600 mb-1">No. Rekening</label>';
            html += '<input type="text" id="rsf_no_rekening" value="' + (data.no_rekening || '') + '" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-100 bg-white"></div>';
        }
    }

    container.innerHTML = html;
    
    // ── TRIGGER AUTO-CALCULATE saat modal dibuka (untuk semua field readonly) ──
    // Ini memastikan field auto-calculate ter-update dengan benar saat modal load
    setTimeout(function() {
        if (['pajak', 'pajak_perpanjang'].includes(data.source_type)) {
            updateRsfJatuhTempo(); // Pajak: Jatuh Tempo = Tanggal Bayar + 1 tahun
        } else if (['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'].includes(data.source_type)) {
            updateRsfTglBerakhir(); // Asuransi: Tgl Berakhir = Tgl Mulai + 1 tahun
        } else if (['kir', 'kir_perpanjang'].includes(data.source_type)) {
            updateRsfMasaBerlaku(); // KIR: Masa Berlaku = Tanggal Bayar + 6 bulan
        }
    }, 50); // Small delay untuk memastikan DOM sudah ter-render
}

function closeResubmitSimpleModal() {
    document.getElementById('resubmitSimpleModal').classList.replace('flex', 'hidden');
    document.getElementById('resubmitSimpleModal').classList.add('hidden');
    _resubmitSimplePoId = null;
    _resubmitSimpleType = null;
}

// Auto-calculate Tgl Berakhir (Tgl Mulai + 1 tahun) untuk Asuransi Kendaraan
function updateRsfTglBerakhir() {
    const tglMulaiEl   = document.getElementById('rsf_tgl_mulai');
    const tglBerakhirEl = document.getElementById('rsf_tgl_berakhir');
    if (!tglMulaiEl || !tglBerakhirEl) return;
    
    const tglMulai = tglMulaiEl.value;
    if (!tglMulai) {
        tglBerakhirEl.value = '';
        return;
    }
    
    // Tambah 1 tahun
    const date = new Date(tglMulai);
    date.setFullYear(date.getFullYear() + 1);
    
    // Format YYYY-MM-DD
    const yyyy = date.getFullYear();
    const mm   = String(date.getMonth() + 1).padStart(2, '0');
    const dd   = String(date.getDate()).padStart(2, '0');
    tglBerakhirEl.value = yyyy + '-' + mm + '-' + dd;
}

// Auto-calculate Jatuh Tempo (Tanggal Bayar + 1 tahun) untuk Pajak
function updateRsfJatuhTempo() {
    const tglBayarEl     = document.getElementById('rsf_tanggal_bayar');
    const jatuhTempoEl   = document.getElementById('rsf_jatuh_tempo');
    if (!tglBayarEl || !jatuhTempoEl) return;
    
    const tglBayar = tglBayarEl.value;
    if (!tglBayar) {
        jatuhTempoEl.value = '';
        return;
    }
    
    // Tambah 1 tahun
    const date = new Date(tglBayar);
    date.setFullYear(date.getFullYear() + 1);
    
    // Format YYYY-MM-DD
    const yyyy = date.getFullYear();
    const mm   = String(date.getMonth() + 1).padStart(2, '0');
    const dd   = String(date.getDate()).padStart(2, '0');
    jatuhTempoEl.value = yyyy + '-' + mm + '-' + dd;
}

async function submitResubmitSimple() {
    if (!_resubmitSimplePoId) return;

    const btn   = document.getElementById('resubmitSimpleSubmitBtn');
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function getVal(id) {
        const el = document.getElementById('rsf_' + id);
        return el ? el.value : '';
    }

    let payload = {};
    if (['pajak', 'pajak_perpanjang'].includes(_resubmitSimpleType)) {
        payload = {
            tanggal_bayar : getVal('tanggal_bayar'),
            jatuh_tempo   : getVal('jatuh_tempo'),
            nominal       : getVal('nominal'),
            nama_pemilik  : getVal('nama_pemilik'),
            nama_bank     : getVal('nama_bank'),
            no_rekening   : getVal('no_rekening'),
        };
        if (!payload.tanggal_bayar || !payload.jatuh_tempo || !payload.nominal) { alert('Tanggal Ketentuan Bayar, Jatuh Tempo, dan Nominal wajib diisi.'); return; }
    } else if (['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'].includes(_resubmitSimpleType)) {
        payload = {
            tgl_mulai     : getVal('tgl_mulai'),
            tgl_berakhir  : getVal('tgl_berakhir'),
            durasi_bulan  : getVal('durasi_bulan'),
            biaya         : getVal('biaya'),
            nama_bank     : getVal('nama_bank'),
            no_rekening   : getVal('no_rekening'),
            nama_rekening : getVal('nama_rekening'),
        };
        if (!payload.tgl_mulai || !payload.tgl_berakhir || !payload.biaya) { alert('Tgl Mulai, Tgl Berakhir, dan Biaya wajib diisi.'); return; }
    } else {
        // kir / kir_perpanjang
        payload = {
            no_uji        : getVal('no_uji'),
            tanggal_bayar : getVal('tanggal_bayar'),
            masa_berlaku  : getVal('masa_berlaku'),
            biaya         : getVal('biaya'),
            nama_bank     : getVal('nama_bank'),
            no_rekening   : getVal('no_rekening'),
        };
        if (!payload.tanggal_bayar || !payload.masa_berlaku || !payload.biaya) { alert('Tanggal Bayar, Masa Berlaku, dan Biaya wajib diisi.'); return; }
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';

    try {
        const res = await fetch('/admin/purchase-order/' + _resubmitSimplePoId + '/resubmit-update', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(payload),
        });
        const result = await res.json();
        if (result.success) {
            closeResubmitSimpleModal();
            window.location.href = result.redirect || window.location.href;
        } else {
            alert(result.message || 'Terjadi kesalahan.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-rotate-right"></i> Ajukan Ulang';
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-rotate-right"></i> Ajukan Ulang';
    }
}

document.getElementById('resubmitSimpleModal')?.addEventListener('click', function(e) { if (e.target === this) closeResubmitSimpleModal(); });

// ── RESUBMIT SERVICE ASURANSI MODAL ───────────────────────────────────────
let _rsaPoId = null;
let _rsaIsServiceIncident = false;
let _rsaCategories = [];
let _rsaSuppliers  = [];

function openResubmitServiceAsuransiModal(poId, poNumber) {
    _rsaPoId = poId;
    document.getElementById('rsaPoNumber').textContent = poNumber;
    document.getElementById('rsaLoading').classList.remove('hidden');
    document.getElementById('rsaBody').classList.add('hidden');
    document.getElementById('modalResubmitServiceAsuransi').classList.remove('hidden');
    document.getElementById('modalResubmitServiceAsuransi').classList.add('flex');

    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';

    Promise.all([
        fetch('/admin/purchase-order/' + poId + '/resubmit', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({}),
        }).then(function(r) { return r.json(); }),
        fetch('/admin/api/service-categories', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
        }).then(function(r) { return r.json(); }).catch(function() { return { categories: [] }; }),
        fetch('/admin/api/suppliers', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
        }).then(function(r) { return r.json(); }).catch(function() { return { suppliers: [] }; }),
    ])
    .then(function(results) {
        const data     = results[0];
        const catData  = results[1];
        const suppData = results[2];

        if (!data.success) throw new Error(data.message || 'Gagal memuat data');

        _rsaCategories = catData.categories  || [];
        _rsaSuppliers  = suppData.suppliers  || [];

        renderRsaForm(data);
        document.getElementById('rsaLoading').classList.add('hidden');
        document.getElementById('rsaBody').classList.remove('hidden');
    })
    .catch(function(err) {
        document.getElementById('rsaLoading').innerHTML =
            '<div class="text-center text-red-500 py-8 px-6"><i class="fa fa-exclamation-triangle text-xl mb-2 block"></i><p class="text-sm">' + err.message + '</p></div>';
    });
}

function renderRsaForm(data) {
    // Info kendaraan + alasan
    document.getElementById('rsaKendaraan').textContent = (data.nopol || '-') + ' — ' + (data.merk || '');
    const catatanEl = document.getElementById('rsaCatatan');
    if (data.catatan) {
        catatanEl.textContent = 'Alasan penolakan: ' + data.catatan;
        catatanEl.classList.remove('hidden');
    } else {
        catatanEl.classList.add('hidden');
    }

    // Set title dan form action berdasarkan source_type
    const isServiceIncident = data.source_type === 'service_incident';
    _rsaIsServiceIncident = isServiceIncident;
    document.getElementById('rsaModalTitle').textContent = isServiceIncident
        ? 'Ajukan Ulang — Service Incident'
        : 'Ajukan Ulang — Service Asuransi';
    // Masing-masing tipe pakai endpoint tersendiri
    document.getElementById('rsaForm').action = isServiceIncident
        ? '/admin/purchase-order/' + _rsaPoId + '/resubmit-service-incident'
        : '/admin/purchase-order/' + _rsaPoId + '/resubmit-service-asuransi';

    // Update label Daftar Kejadian / Tambah Kejadian
    const labelEl = document.getElementById('rsaDaftarLabel');
    const tambahEl = document.getElementById('rsaTambahLabel');
    const totalLabelEl = document.getElementById('rsaTotalBiayaLabel');
    if (labelEl) labelEl.textContent = isServiceIncident ? 'Daftar Part' : 'Daftar Kejadian';
    if (tambahEl) tambahEl.textContent = isServiceIncident ? 'Tambah Part' : 'Tambah Kejadian';
    if (totalLabelEl) totalLabelEl.textContent = isServiceIncident ? 'Total Biaya (auto-sum dari part):' : 'Total Biaya (auto-sum dari kejadian):';

    // Hidden fields
    document.getElementById('rsa_kendaraan_id').value   = data.kendaraan_id   || '';
    document.getElementById('rsa_nama_asuransi').value  = data.nama_asuransi  || '';
    
    // Tanggal Service: untuk Service Incident edit mode, tampilkan sebagai editable field
    const tanggalServiceWrapper = document.getElementById('rsa_tanggal_service_wrapper');
    const tanggalServiceInput   = document.getElementById('rsa_tanggal_service');
    const tanggalServiceHidden  = document.getElementById('rsa_tanggal_service_hidden');
    
    if (isServiceIncident && _rsaPoId !== null) {
        // Edit mode Service Incident: tampilkan field editable
        tanggalServiceWrapper.classList.remove('hidden');
        tanggalServiceInput.value = data.tanggal_service || '';
        tanggalServiceHidden.disabled = true; // disable hidden agar tidak terkirim
    } else {
        // Service Asuransi atau create mode: hidden saja
        tanggalServiceWrapper.classList.add('hidden');
        tanggalServiceHidden.value = data.tanggal_service || '';
        tanggalServiceHidden.disabled = false;
    }
    
    document.getElementById('rsa_periode_mulai').value  = data.periode_mulai  || '';
    document.getElementById('rsa_periode_selesai').value= data.periode_selesai|| '';
    document.getElementById('rsa_kilometer').value      = data.kilometer      || '';

    // Render kejadian rows
    const container = document.getElementById('rsaKejadianContainer');
    container.innerHTML = '';
    const hasKejadians = (data.kejadians || []).length > 0;
    (data.kejadians || []).forEach(function(kej, idx) {
        renderRsaKejadian(container, idx, kej);
    });
    updateRsaTotalBiaya();
    
    // ── Hide "Tambah Kejadian" button if editing existing items ────────
    const tambahBtn = document.getElementById('rsaTambahBtn');
    if (tambahBtn) {
        if (hasKejadians) {
            tambahBtn.classList.add('hidden');
        } else {
            tambahBtn.classList.remove('hidden');
        }
    }
}

function renderRsaKejadian(container, idx, kej) {
    const div = document.createElement('div');
    div.id = 'rsa-kej-' + idx;
    div.className = 'bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3';

    // Lampiran lama
    const lampiranLama = (kej.lampiran_existing || kej.lampiran || []);

    // Hidden inputs untuk lampiran lama (agar ikut terkirim ke server)
    let hiddenLampiranInputs = lampiranLama.map(function(lf, li) {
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

    let lampiranLamaHtml = '';
    if (lampiranLama.length > 0) {
        lampiranLamaHtml = '<div class="mt-1 space-y-1">'
            + lampiranLama.map(function(lf) {
                const path = lf.path || '';
                const name = lf.original_name || path.split('/').pop();
                const ext  = (lf.extension || '').toLowerCase();
                const isImg = ['jpg','jpeg','png','webp'].includes(ext);
                const icon  = isImg ? 'fa-image text-blue-400' : (ext === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                const url   = path ? '/storage/' + path : null;
                if (!url) return '';
                return '<a href="' + url + '" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline">'
                    + '<i class="fa ' + icon + ' text-[9px]"></i><span class="truncate max-w-[200px]">' + name + '</span></a>';
            }).join('') + '</div>';
    }

    // Build HTML based on _rsaIsServiceIncident
    let fieldsHtml = '';
    
    // ── RESUBMIT MODE: Detect if editing ──────────────────
    // Untuk semua PO yang ditolak: jika ini modal ajukan ulang (_rsaPoId !== null),
    // maka mode edit — field selain Biaya dan Tanggal harus hidden/readonly.
    const isEditMode = _rsaPoId !== null;
    
    if (_rsaIsServiceIncident) {
        // ── Service Incident: Full fields ──────────────────────────────────

        // Build options Kategori
        const catOptions = _rsaCategories.map(function(c) {
            const sel = (kej.category_id && String(kej.category_id) === String(c.id)) ? ' selected' : '';
            return '<option value="' + c.id + '"' + sel + '>' + c.nama + '</option>';
        }).join('');

        // Build options Supplier
        const suppOptions = _rsaSuppliers.map(function(s) {
            const sel = (kej.supplier_id && String(kej.supplier_id) === String(s.id)) ? ' selected' : '';
            return '<option value="' + s.id + '"' + sel + '>' + s.nama_supplier + '</option>';
        }).join('');
        
        // Get category name and supplier name for read-only display
        const categoryName = kej.category_name || kej.kategori || (_rsaCategories.find(c => String(c.id) === String(kej.category_id))?.nama) || '-';
        const supplierName = kej.supplier_name || kej.supplier || (_rsaSuppliers.find(s => String(s.id) === String(kej.supplier_id))?.nama_supplier) || '-';

        // Posisi yang dipilih
        const posisiVal = (kej.posisi || '').replace(/"/g, '&quot;');
        const _posisiGroups = {
            'Eksterior Depan':      ['Bumper Depan','Kap Mesin','Lampu Depan Kiri','Lampu Depan Kanan','Spion Kiri','Spion Kanan'],
            'Eksterior Samping':    ['Pintu Depan Kiri','Pintu Depan Kanan','Pintu Belakang Kiri','Pintu Belakang Kanan','Fender Depan Kiri','Fender Depan Kanan'],
            'Eksterior Belakang':   ['Bumper Belakang','Bagasi','Lampu Belakang Kiri','Lampu Belakang Kanan'],
            'Kaca':                 ['Kaca Depan','Kaca Belakang','Kaca Pintu Depan Kiri','Kaca Pintu Depan Kanan','Kaca Pintu Belakang Kiri','Kaca Pintu Belakang Kanan'],
            'Mesin':                ['Mesin','Radiator','Aki/Battery','Filter Udara','Filter Oli'],
            'Ban & Velg':           ['Ban Depan Kiri','Ban Depan Kanan','Ban Belakang Kiri','Ban Belakang Kanan'],
            'Kaki-kaki & Suspensi': ['Shock Absorber Depan Kiri','Shock Absorber Depan Kanan','Shock Absorber Belakang Kiri','Shock Absorber Belakang Kanan'],
            'Rem':                  ['Brake Pad Depan','Brake Pad Belakang','Disc Brake Depan Kiri','Disc Brake Depan Kanan'],
            'AC & Interior':        ['Kompresor AC','Evaporator AC','Dashboard','Jok Depan Kiri','Jok Depan Kanan','Jok Belakang'],
            'Lain-lain':            ['Umum','Keseluruhan'],
        };
        const _allPosisiValues = Object.values(_posisiGroups).flat();
        const posisiIsCustom   = posisiVal && !_allPosisiValues.includes(kej.posisi || '');
        // Jika nilai lama tidak ada di daftar, tambahkan sebagai opsi pertama supaya tetap terpilih
        let posisiOptions = posisiIsCustom
            ? '<option value="' + posisiVal + '" selected>' + posisiVal + ' (sebelumnya)</option>'
            : '';
        posisiOptions += Object.entries(_posisiGroups).map(function([group, items]) {
            const opts = items.map(function(p) {
                const sel = (!posisiIsCustom && posisiVal === p) ? ' selected' : '';
                return '<option value="' + p + '"' + sel + '>' + p + '</option>';
            }).join('');
            return '<optgroup label="' + group + '">' + opts + '</optgroup>';
        }).join('');

        // Kondisi
        const kondisiOptions = ['Baik','Rusak','Perlu Ganti'].map(function(k) {
            const sel = (kej.kondisi === k) ? ' selected' : '';
            return '<option value="' + k + '"' + sel + '>' + k + '</option>';
        }).join('');

        // Default tgl_pasang dari PO jika part tidak punya
        const rsaTanggalService = document.getElementById('rsa_tanggal_service')?.value || '';
        const rsaKilometer      = document.getElementById('rsa_kilometer')?.value || '';
        const tglPasang    = kej.tgl_pasang    || rsaTanggalService || '';
        const kmPasang     = kej.kilometer_pasang !== undefined ? kej.kilometer_pasang : (rsaKilometer || '');

        // ── EDIT MODE: Hidden fields + hanya Biaya, Tgl Pasang, dan Tanggal Service yang editable ──
        if (isEditMode) {
            fieldsHtml = `
                <!-- Hidden inputs untuk semua field yang tidak boleh diubah -->
                <input type="hidden" name="kejadians[${idx}][nama_kejadian]" value="${(kej.nama_kejadian || kej.nama_part || '').replace(/"/g, '&quot;')}">
                <input type="hidden" name="kejadians[${idx}][category_id]" value="${kej.category_id || ''}">
                <input type="hidden" name="kejadians[${idx}][posisi]" value="${(kej.posisi || '').replace(/"/g, '&quot;')}">
                <input type="hidden" name="kejadians[${idx}][part_number]" value="${(kej.part_number || '').replace(/"/g, '&quot;')}">
                <input type="hidden" name="kejadians[${idx}][serial_number]" value="${(kej.serial_number || '').replace(/"/g, '&quot;')}">
                <input type="hidden" name="kejadians[${idx}][supplier_id]" value="${kej.supplier_id || ''}">
                <input type="hidden" name="kejadians[${idx}][kondisi]" value="${kej.kondisi || ''}">
                <input type="hidden" name="kejadians[${idx}][kilometer_pasang]" value="${kmPasang}">
                <input type="hidden" name="kejadians[${idx}][nama_bank]" value="${(kej.nama_bank || '').replace(/"/g, '&quot;')}">
                <input type="hidden" name="kejadians[${idx}][no_rekening]" value="${(kej.no_rekening || '').replace(/"/g, '&quot;')}">
                <input type="hidden" name="kejadians[${idx}][nama_rekening]" value="${(kej.nama_rekening || '').replace(/"/g, '&quot;')}">
                <input type="hidden" name="kejadians[${idx}][keterangan]" value="${(kej.keterangan || '').replace(/"/g, '&quot;')}">
                
                <!-- Info box saat edit mode (hanya tampilkan di part pertama) -->
                ${idx === 0 ? `
                <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-3">
                    <p class="text-xs text-blue-600 font-semibold mb-1"><i class="fa fa-info-circle"></i> Mode Edit — Ajukan Ulang</p>
                    <p class="text-xs text-gray-600">Hanya <strong>Tanggal Service</strong>, <strong>Biaya</strong>, dan <strong>Tanggal Pasang</strong> yang dapat diubah. Data lainnya tetap sesuai pengajuan sebelumnya.</p>
                </div>
                ` : ''}

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Biaya (Rp) <span class="text-red-400">*</span></label>
                        <input type="number" name="kejadians[${idx}][biaya]" min="0" required
                            value="${kej.biaya || 0}"
                            onchange="updateRsaTotalBiaya()" oninput="updateRsaTotalBiaya()"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Tgl Pasang <span class="text-red-400">*</span></label>
                        <input type="date" name="kejadians[${idx}][tgl_pasang]" required
                            value="${tglPasang}"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                </div>
            `;
        } else {
            // ── CREATE MODE: Full editable fields ──────────────────────────
            fieldsHtml = `
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Part <span class="text-red-400">*</span></label>
                    <input type="text" name="kejadians[${idx}][nama_kejadian]" required
                        value="${(kej.nama_kejadian || kej.nama_part || '').replace(/"/g, '&quot;')}"
                        placeholder="cth: Kampas Rem, Ban Depan..."
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Kategori</label>
                    <select name="kejadians[${idx}][category_id]"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                        <option value="">— Pilih Kategori —</option>
                        ${catOptions}
                    </select>
                </div>
            </div>

            <!-- Row 2: Posisi + Part Number + Serial Number -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Posisi</label>
                    <select name="kejadians[${idx}][posisi]"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                        <option value="">— Pilih Posisi —</option>
                        ${posisiOptions}
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Part Number</label>
                    <input type="text" name="kejadians[${idx}][part_number]"
                        value="${(kej.part_number || '').replace(/"/g, '&quot;')}"
                        placeholder="No. part (opsional)"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Serial Number</label>
                    <input type="text" name="kejadians[${idx}][serial_number]"
                        value="${(kej.serial_number || '').replace(/"/g, '&quot;')}"
                        placeholder="SN part (opsional)"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
            </div>

            <!-- Row 3: Tgl Pasang + KM Pasang + Kondisi -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Tgl Pasang <span class="text-red-400">*</span></label>
                    <input type="date" name="kejadians[${idx}][tgl_pasang]" required
                        value="${tglPasang}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">KM Pasang</label>
                    <input type="number" name="kejadians[${idx}][kilometer_pasang]" min="0"
                        value="${kmPasang}"
                        placeholder="0"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Kondisi</label>
                    <select name="kejadians[${idx}][kondisi]"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                        ${kondisiOptions}
                    </select>
                </div>
            </div>

            <!-- Row 4: Biaya + Supplier -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Biaya (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" name="kejadians[${idx}][biaya]" min="0" required
                        value="${kej.biaya || 0}"
                        onchange="updateRsaTotalBiaya()" oninput="updateRsaTotalBiaya()"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Supplier / Bengkel (opsional)</label>
                    <div class="flex gap-2">
                        <select name="kejadians[${idx}][supplier_id]"
                            class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                            <option value="">— Pilih Supplier/Bengkel —</option>
                            ${suppOptions}
                        </select>
                        <button type="button"
                            onclick="alert('Feature tambah supplier inline belum tersedia')"
                            class="shrink-0 px-2 py-1 text-xs font-semibold bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                            + Baru
                        </button>
                    </div>
                </div>
            </div>

            <!-- Info Pembayaran -->
            <div>
                <p class="text-xs font-semibold text-gray-500 mb-2">Info Pembayaran</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Rekening</label>
                        <input type="text" name="kejadians[${idx}][nama_rekening]"
                            value="${(kej.nama_rekening || '').replace(/"/g, '&quot;')}"
                            placeholder="cth: Budi Santoso"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Bank</label>
                        <input type="text" name="kejadians[${idx}][nama_bank]"
                            value="${(kej.nama_bank || '').replace(/"/g, '&quot;')}"
                            placeholder="cth: BCA, Mandiri..."
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">No. Rekening</label>
                        <input type="text" name="kejadians[${idx}][no_rekening]"
                            value="${(kej.no_rekening || '').replace(/"/g, '&quot;')}"
                            placeholder="cth: 1234567890"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                </div>
            </div>

            <!-- Keterangan -->
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">Keterangan</label>
                <textarea name="kejadians[${idx}][keterangan]" rows="2"
                    placeholder="Keterangan tambahan (opsional)"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">${(kej.keterangan || '')}</textarea>
            </div>

            <!-- Lampiran baru -->
            <div>
                <label class="text-xs font-semibold text-gray-500 mb-1 block">Lampiran Baru <span class="text-gray-400 font-normal">(opsional — foto kerusakan, nota bengkel, dll)</span></label>
                <input type="file" name="kejadians[${idx}][lampiran][]"
                    id="rsa-lampiran-input-${idx}"
                    multiple accept="image/*,.pdf"
                    onchange="updateRsaLampiranList(${idx}, this)"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white cursor-pointer">
                <div id="rsa-lampiran-list-${idx}" class="mt-1 space-y-1"></div>
            </div>
        `;
        }
    } else {
        // ── Service Asuransi ──────────────────────────────────────────────
        // EDIT MODE: Hidden Nama Kejadian, hanya Biaya & Tanggal yang editable
        if (isEditMode) {
            fieldsHtml = `
                <input type="hidden" name="kejadians[${idx}][id]" value="${kej.id || kej.service_kejadian_id || ''}">
                <input type="hidden" name="kejadians[${idx}][nama_kejadian]" value="${(kej.nama_kejadian || '').replace(/"/g, '&quot;')}">
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-3">
                    <p class="text-xs text-blue-600 font-semibold mb-1"><i class="fa fa-info-circle"></i> Mode Edit — Ajukan Ulang</p>
                    <p class="text-xs text-gray-600">Hanya <strong>Biaya</strong> dan <strong>Tanggal</strong> yang dapat diubah. Data lainnya tetap sesuai pengajuan sebelumnya.</p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Biaya (Rp) <span class="text-red-400">*</span></label>
                        <input type="number" name="kejadians[${idx}][biaya]" min="0" value="${kej.biaya || 0}" required
                            onchange="updateRsaTotalBiaya()" oninput="updateRsaTotalBiaya()"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Tanggal Service</label>
                        <input type="date" name="kejadians[${idx}][tanggal_service]"
                            value="${kej.tanggal_service || ''}"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Mulai</label>
                        <input type="date" name="kejadians[${idx}][periode_mulai]"
                            value="${kej.periode_mulai || ''}"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Selesai</label>
                        <input type="date" name="kejadians[${idx}][periode_selesai]"
                            value="${kej.periode_selesai || ''}"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                    </div>
                </div>
            `;
        } else {
            // CREATE MODE: Nama Kejadian editable
            fieldsHtml = `
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Nama Kejadian <span class="text-red-400">*</span></label>
                    <input type="text" name="kejadians[${idx}][nama_kejadian]" required
                        value="${(kej.nama_kejadian || '').replace(/"/g, '&quot;')}"
                        placeholder="cth: Ganti Kaca Depan"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Biaya (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" name="kejadians[${idx}][biaya]" min="0" value="${kej.biaya || 0}" required
                        onchange="updateRsaTotalBiaya()" oninput="updateRsaTotalBiaya()"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
            </div>
            
            <!-- Field tambahan: Tanggal Service, Periode Mulai, Periode Selesai -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Tanggal Service</label>
                    <input type="date" name="kejadians[${idx}][tanggal_service]"
                        value="${kej.tanggal_service || ''}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Mulai</label>
                    <input type="date" name="kejadians[${idx}][periode_mulai]"
                        value="${kej.periode_mulai || ''}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 mb-1 block">Periode Selesai</label>
                    <input type="date" name="kejadians[${idx}][periode_selesai]"
                        value="${kej.periode_selesai || ''}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
            </div>
        `;
        }
    }

    // ── Hide delete button in edit mode ───────────────────────────────
    const deleteButton = isEditMode ? '' : `
        <button type="button" onclick="removeRsaKejadian(${idx})"
            class="w-6 h-6 rounded-lg bg-red-100 text-red-500 hover:bg-red-200 flex items-center justify-center text-xs">
            <i class="fa fa-times"></i>
        </button>
    `;

    div.innerHTML = `
        ${hiddenLampiranInputs}
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-600">${_rsaIsServiceIncident ? 'Part' : 'Kejadian'} #${idx + 1}</span>
            ${deleteButton}
        </div>
        ${fieldsHtml}
        ${lampiranLama.length ? `
        <div>
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Lampiran Existing</label>
            ${lampiranLamaHtml}
        </div>` : ''}
    `;
    container.appendChild(div);
}

function removeRsaKejadian(idx) {
    document.getElementById('rsa-kej-' + idx)?.remove();
    updateRsaTotalBiaya();
}

let rsaKejadianCount = 0;
function addRsaKejadian() {
    const container = document.getElementById('rsaKejadianContainer');
    const idx = container.children.length + rsaKejadianCount++;
    renderRsaKejadian(container, idx, {});
}

function updateRsaTotalBiaya() {
    let total = 0;
    document.querySelectorAll('#rsaKejadianContainer [name$="[biaya]"]').forEach(function(inp) {
        total += parseInt(inp.value || 0);
    });
    const el = document.getElementById('rsaTotalBiaya');
    if (el) el.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

// Function to auto-calculate KIR Masa Berlaku (+6 months from Tanggal Bayar)
// + Update preview Tanggal Ketentuan Bayar dan Masa Berlaku
function updateRsfMasaBerlaku() {
    const tanggalBayar = document.getElementById('rsf_tanggal_bayar');
    const masaBerlaku = document.getElementById('rsf_masa_berlaku');
    
    if (!tanggalBayar || !masaBerlaku) return;
    
    if (!tanggalBayar.value) {
        masaBerlaku.value = '';
        // Clear preview
        const previewTglKetentuan = document.getElementById('rsf_preview_tanggal_ketentuan');
        const previewMasaBerlaku = document.getElementById('rsf_preview_masa_berlaku');
        if (previewTglKetentuan) previewTglKetentuan.textContent = '—';
        if (previewMasaBerlaku) previewMasaBerlaku.textContent = '—';
        return;
    }
    
    // Parse the input date
    const dateMasaBerlaku = new Date(tanggalBayar.value);
    
    // Add 6 months for Masa Berlaku
    dateMasaBerlaku.setMonth(dateMasaBerlaku.getMonth() + 6);
    
    // Format as YYYY-MM-DD for date input
    const mb_year = dateMasaBerlaku.getFullYear();
    const mb_month = String(dateMasaBerlaku.getMonth() + 1).padStart(2, '0');
    const mb_day = String(dateMasaBerlaku.getDate()).padStart(2, '0');
    
    masaBerlaku.value = `${mb_year}-${mb_month}-${mb_day}`;
    
    // Calculate Tanggal Ketentuan Bayar (Tanggal Bayar - 1 month)
    const dateTglKetentuan = new Date(tanggalBayar.value);
    dateTglKetentuan.setMonth(dateTglKetentuan.getMonth() - 1);
    
    // Update preview display (format DD/MM/YYYY)
    const previewTglKetentuan = document.getElementById('rsf_preview_tanggal_ketentuan');
    const previewMasaBerlaku = document.getElementById('rsf_preview_masa_berlaku');
    
    if (previewTglKetentuan) {
        const tk_day = String(dateTglKetentuan.getDate()).padStart(2, '0');
        const tk_month = String(dateTglKetentuan.getMonth() + 1).padStart(2, '0');
        const tk_year = dateTglKetentuan.getFullYear();
        previewTglKetentuan.textContent = `${tk_day}/${tk_month}/${tk_year}`;
    }
    
    if (previewMasaBerlaku) {
        previewMasaBerlaku.textContent = `${mb_day}/${mb_month}/${mb_year}`;
    }
}

// ── AUTO-INITIALIZE: Calculate readonly fields on page load (for Laravel old() values) ──
// Sama seperti form KIR/Pajak/Asuransi asli yang punya IIFE untuk handle old() values
(function() {
    // Pajak: Jatuh Tempo = Tanggal Bayar + 1 tahun
    const pajakTanggalBayar = document.getElementById('rsf_tanggal_bayar');
    const pajakJatuhTempo = document.getElementById('rsf_jatuh_tempo');
    if (pajakTanggalBayar && pajakJatuhTempo && pajakTanggalBayar.value && !pajakJatuhTempo.value) {
        const d = new Date(pajakTanggalBayar.value);
        d.setFullYear(d.getFullYear() + 1);
        pajakJatuhTempo.value = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }
    
    // Asuransi: Tgl Berakhir = Tgl Mulai + 1 tahun
    const asuransiTglMulai = document.getElementById('rsf_tgl_mulai');
    const asuransiTglBerakhir = document.getElementById('rsf_tgl_berakhir');
    if (asuransiTglMulai && asuransiTglBerakhir && asuransiTglMulai.value && !asuransiTglBerakhir.value) {
        const d = new Date(asuransiTglMulai.value);
        d.setFullYear(d.getFullYear() + 1);
        asuransiTglBerakhir.value = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }
    
    // KIR: Masa Berlaku = Tanggal Bayar + 6 bulan
    const kirTanggalBayar = document.getElementById('rsf_tanggal_bayar');
    const kirMasaBerlaku = document.getElementById('rsf_masa_berlaku');
    if (kirTanggalBayar && kirMasaBerlaku && kirTanggalBayar.value && !kirMasaBerlaku.value) {
        const d = new Date(kirTanggalBayar.value);
        d.setMonth(d.getMonth() + 6);
        kirMasaBerlaku.value = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }
})();

function updateRsaLampiranList(idx, input) {
    const list = document.getElementById('rsa-lampiran-list-' + idx);
    if (!list) return;
    list.innerHTML = Array.from(input.files).map(f =>
        '<div class="flex items-center gap-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded px-2 py-1">'
        + '<i class="fa fa-paperclip text-[10px] text-gray-400"></i>'
        + '<span class="truncate">' + f.name + '</span>'
        + '<span class="ml-auto text-[10px] text-gray-400">' + (f.size/1024).toFixed(0) + ' KB</span>'
        + '</div>'
    ).join('');
}

function closeResubmitServiceAsuransiModal() {
    document.getElementById('modalResubmitServiceAsuransi').classList.add('hidden');
    document.getElementById('modalResubmitServiceAsuransi').classList.remove('flex');
    _rsaPoId = null;
}

async function submitResubmitServiceAsuransi() {
    if (!_rsaPoId) return;
    const btn   = document.getElementById('rsaSubmitBtn');
    const form  = document.getElementById('rsaForm');
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';

    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';

    const formData = new FormData(form);
    formData.append('_token', token);

    try {
        const res    = await fetch(form.action, { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
            closeResubmitServiceAsuransiModal();
            window.location.href = result.redirect || window.location.href;
        } else {
            alert(result.message || 'Terjadi kesalahan.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-rotate-right"></i> Ajukan Ulang';
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-rotate-right"></i> Ajukan Ulang';
    }
}

document.getElementById('modalResubmitServiceAsuransi')?.addEventListener('click', function(e) {
    if (e.target === this) closeResubmitServiceAsuransiModal();
});

// ── RESUBMIT SIMPLE (STNK → reset ke Pending langsung) ───────
async function resubmitSimple(poId, poNumber) {
    if (!confirm('Ajukan ulang PO ' + poNumber + '?')) return;
    try {
        const formData = new FormData();
        const token = document.querySelector('meta[name="csrf-token"]');
        formData.append('_token', token ? token.content : '');
        const res = await fetch('/admin/purchase-order/' + poId + '/resubmit-simple', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
            window.location.href = result.redirect || window.location.href;
        } else {
            alert(result.message || 'Terjadi kesalahan.');
        }
    } catch (e) { alert('Terjadi kesalahan jaringan.'); }
}

// ── REJECT SIMPLE MODAL (non-GPS: pajak, asuransi, KIR, dll) ──
let currentRejectSimplePoId = null;

function openRejectSimpleModal(poId, poNumber, sourceType) {
    currentRejectSimplePoId = poId;
    const labels = {
        'pajak': 'Pajak Kendaraan', 'pajak_perpanjang': 'Perpanjangan Pajak',
        'asuransi_kendaraan': 'Asuransi Kendaraan', 'asuransi_kendaraan_perpanjang': 'Perpanjangan Asuransi',
        'kir': 'KIR', 'kir_perpanjang': 'Perpanjangan KIR', 'stnk': 'STNK',
    };
    const label = labels[sourceType] || sourceType;
    document.getElementById('rejectSimpleSubtitle').textContent = poNumber + ' — ' + label;
    document.getElementById('rejectSimpleCatatan').value = '';
    const btn = document.getElementById('rejectSimpleSubmitBtn');
    btn.disabled = false;
    btn.innerHTML = '<i class="fa fa-times-circle"></i> Konfirmasi Tolak';
    const m = document.getElementById('rejectSimpleModal');
    m.classList.remove('hidden'); m.classList.add('flex');
    setTimeout(() => document.getElementById('rejectSimpleCatatan').focus(), 100);
}

function closeRejectSimpleModal() {
    const m = document.getElementById('rejectSimpleModal');
    m.classList.add('hidden'); m.classList.remove('flex');
    currentRejectSimplePoId = null;
}

async function submitRejectSimple() {
    if (!currentRejectSimplePoId) return;
    const catatan = document.getElementById('rejectSimpleCatatan').value.trim();
    if (!catatan) {
        document.getElementById('rejectSimpleCatatan').focus();
        document.getElementById('rejectSimpleCatatan').classList.add('border-red-400');
        return;
    }
    document.getElementById('rejectSimpleCatatan').classList.remove('border-red-400');
    const btn = document.getElementById('rejectSimpleSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
    const formData = new FormData();
    const token = document.querySelector('meta[name="csrf-token"]');
    formData.append('_token', token ? token.content : '');
    formData.append('catatan', catatan);
    try {
        const res = await fetch('/admin/purchase-order/' + currentRejectSimplePoId + '/reject-simple', {
            method: 'POST', body: formData
        });
        const result = await res.json();
        if (result.success) {
            window.location.href = result.redirect || window.location.href;
        } else {
            alert(result.message || 'Terjadi kesalahan.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-times-circle"></i> Konfirmasi Tolak';
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-times-circle"></i> Konfirmasi Tolak';
    }
}

document.getElementById('rejectSimpleModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeRejectSimpleModal();
});

// ── APPROVE SIMPLE MODAL (non-GPS: pajak, asuransi, KIR, dll) ─
let currentApproveSimplePoId = null;

function openApproveSimpleModal(poId, poNumber, sourceType) {
    currentApproveSimplePoId = poId;
    const labels = {
        'pajak': 'Pajak Kendaraan', 'pajak_perpanjang': 'Perpanjangan Pajak',
        'asuransi_kendaraan': 'Asuransi Kendaraan', 'asuransi_kendaraan_perpanjang': 'Perpanjangan Asuransi',
        'kir': 'KIR', 'kir_perpanjang': 'Perpanjangan KIR',
    };
    const label = labels[sourceType] || sourceType;
    document.getElementById('approveSimpleSubtitle').textContent = poNumber + ' — ' + label;
    document.getElementById('approveSimpleCatatan').value = '';
    const btn = document.getElementById('approveSimpleSubmitBtn');
    btn.disabled = false;
    btn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Approve';
    const m = document.getElementById('approveSimpleModal');
    m.classList.remove('hidden'); m.classList.add('flex');
}

function closeApproveSimpleModal() {
    const m = document.getElementById('approveSimpleModal');
    m.classList.add('hidden'); m.classList.remove('flex');
    currentApproveSimplePoId = null;
}

async function submitApproveSimple() {
    if (!currentApproveSimplePoId) return;
    const btn = document.getElementById('approveSimpleSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';

    const formData = new FormData();
    const token = document.querySelector('meta[name="csrf-token"]');
    formData.append('_token', token ? token.content : '');
    formData.append('catatan', document.getElementById('approveSimpleCatatan').value);

    try {
        const res = await fetch('/admin/purchase-order/' + currentApproveSimplePoId + '/approve-simple', {
            method: 'POST', body: formData
        });
        const result = await res.json();
        if (result.success) {
            window.location.href = result.redirect || window.location.href;
        } else {
            alert(result.message || 'Terjadi kesalahan.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Approve';
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Approve';
    }
}

// Close on backdrop click
document.getElementById('approveSimpleModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeApproveSimpleModal();
});

// ── STNK: langsung approve tanpa modal ────────────────────────
async function approveStnk(poId, poNumber) {
    if (!confirm('Approve PO ' + poNumber + ' (STNK)?')) return;
    const formData = new FormData();
    const token = document.querySelector('meta[name="csrf-token"]');
    formData.append('_token', token ? token.content : '');
    try {
        const res = await fetch('/admin/purchase-order/' + poId + '/approve-simple', {
            method: 'POST', body: formData
        });
        const result = await res.json();
        if (result.success) {
            window.location.href = result.redirect || window.location.href;
        } else {
            alert(result.message || 'Terjadi kesalahan.');
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan.');
    }
}

</script>
<?php $__env->stopPush(); ?>


<div id="modalResubmitServiceAsuransi" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h3 id="rsaModalTitle" class="text-base font-bold text-gray-800">Ajukan Ulang — Service Asuransi</h3>
                <p class="text-sm text-gray-500 mt-0.5">PO: <span id="rsaPoNumber" class="font-mono font-semibold text-amber-600"></span></p>
            </div>
            <button onclick="closeResubmitServiceAsuransiModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                <i class="fa fa-times"></i>
            </button>
        </div>

        
        <div id="rsaLoading" class="flex items-center justify-center py-16">
            <div class="flex flex-col items-center gap-2 text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl"></i>
                <p class="text-sm">Memuat data...</p>
            </div>
        </div>

        
        <div id="rsaBody" class="hidden flex-1 overflow-y-auto flex flex-col">
            
            <div class="px-6 pt-4 pb-2 space-y-2">
                <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-sm">
                    <p class="font-semibold text-gray-800" id="rsaKendaraan">-</p>
                </div>
                <div id="rsaCatatan" class="hidden bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-xs text-red-700"></div>
            </div>

            <form id="rsaForm" method="POST" enctype="multipart/form-data" class="flex-1 overflow-y-auto px-6 pb-4 space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="kendaraan_id"    id="rsa_kendaraan_id">
                <input type="hidden" name="nama_asuransi"   id="rsa_nama_asuransi">
                
                
                <div id="rsa_tanggal_service_wrapper" class="hidden">
                    <label class="text-xs font-semibold text-gray-600 mb-1.5 block">Tanggal Service <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_service" id="rsa_tanggal_service" 
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
                </div>
                <input type="hidden" name="tanggal_service" id="rsa_tanggal_service_hidden">
                
                <input type="hidden" name="periode_mulai"   id="rsa_periode_mulai">
                <input type="hidden" name="periode_selesai" id="rsa_periode_selesai">
                <input type="hidden" name="kilometer"       id="rsa_kilometer">

                
                <div class="flex items-center gap-3 px-3 py-2 bg-blue-50 border border-blue-100 rounded-xl text-xs text-gray-600">
                    <span id="rsaTotalBiayaLabel">Total Biaya (auto-sum dari kejadian):</span>
                    <span id="rsaTotalBiaya" class="font-bold text-blue-700 ml-1">Rp 0</span>
                </div>

                
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label id="rsaDaftarLabel" class="text-xs font-semibold text-gray-600">Daftar Kejadian</label>
                        <button type="button" id="rsaTambahBtn" onclick="addRsaKejadian()"
                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fa fa-plus text-xs"></i> <span id="rsaTambahLabel">Tambah Kejadian</span>
                        </button>
                    </div>
                    <div id="rsaKejadianContainer" class="space-y-3"></div>
                </div>
            </form>

            <div class="border-t border-gray-100 px-6 py-4 flex gap-2 flex-shrink-0">
                <button type="button" onclick="closeResubmitServiceAsuransiModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="button" id="rsaSubmitBtn" onclick="submitResubmitServiceAsuransi()"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-xl py-2.5 transition-colors">
                    <i class="fa fa-rotate-right"></i> Ajukan Ulang
                </button>
            </div>
        </div>
    </div>
</div>





<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\apyrent\resources\views/admin/purchaseo/index.blade.php ENDPATH**/ ?>