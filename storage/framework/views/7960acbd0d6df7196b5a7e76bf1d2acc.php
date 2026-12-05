
<?php $__env->startSection('title', 'Pembayaran'); ?>
<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal822a5a169a74ac43a1e85fe5812662fb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal822a5a169a74ac43a1e85fe5812662fb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.approval-modal','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('approval-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal822a5a169a74ac43a1e85fe5812662fb)): ?>
<?php $attributes = $__attributesOriginal822a5a169a74ac43a1e85fe5812662fb; ?>
<?php unset($__attributesOriginal822a5a169a74ac43a1e85fe5812662fb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal822a5a169a74ac43a1e85fe5812662fb)): ?>
<?php $component = $__componentOriginal822a5a169a74ac43a1e85fe5812662fb; ?>
<?php unset($__componentOriginal822a5a169a74ac43a1e85fe5812662fb); ?>
<?php endif; ?>

<div class="space-y-6 p-5">

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pembayaran</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola pengajuan permintaan pembelian barang &amp; jasa</p>
        </div>
        <!-- <a href="<?php echo e(route('pembayaran.create')); ?>"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors">
            <i class="fa fa-plus"></i> Tambah Pembayaran
        </a> -->
    </div>

    
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center">
                    <i class="fa fa-shopping-cart text-indigo-600 text-sm"></i>
                </span>
                <p class="text-xs text-gray-500 font-medium">Total PR</p>
            </div>
            <h2 class="text-2xl font-bold text-indigo-600"><?php echo e($totalPR); ?></h2>
            <p class="text-xs text-gray-400 mt-1">Rp <?php echo e(number_format($totalNominal, 0, ',', '.')); ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-blue-100 p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center">
                    <i class="fa fa-paper-plane text-blue-600 text-sm"></i>
                </span>
                <p class="text-xs text-gray-500 font-medium">Diajukan</p>
            </div>
            <h2 class="text-2xl font-bold text-blue-600"><?php echo e($totalDiajukan); ?></h2>
            <p class="text-xs text-gray-400 mt-1">Rp <?php echo e(number_format($nominalDiajukan, 0, ',', '.')); ?></p>
            <p class="text-[10px] text-gray-300 mt-0.5">item</p>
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
            <p class="text-[10px] text-gray-300 mt-0.5">item</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-100 p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <i class="fa fa-check-circle text-emerald-600 text-sm"></i>
                </span>
                <p class="text-xs text-gray-500 font-medium">Disetujui</p>
            </div>
            <h2 class="text-2xl font-bold text-emerald-600"><?php echo e($totalDisetujui); ?></h2>
            <p class="text-xs text-gray-400 mt-1">Rp <?php echo e(number_format($nominalDisetujui, 0, ',', '.')); ?></p>
            <p class="text-[10px] text-gray-300 mt-0.5">item</p>
        </div>
        <div class="bg-white rounded-2xl border border-red-100 p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center">
                    <i class="fa fa-times-circle text-red-600 text-sm"></i>
                </span>
                <p class="text-xs text-gray-500 font-medium">Ditolak</p>
            </div>
            <h2 class="text-2xl font-bold text-red-600"><?php echo e($totalDitolak); ?></h2>
            <p class="text-xs text-gray-400 mt-1">Rp <?php echo e(number_format($nominalDitolak, 0, ',', '.')); ?></p>
            <p class="text-[10px] text-gray-300 mt-0.5">item</p>
        </div>
    </div>

    
    <?php
        $deptList = collect(['Keuangan','Produksi','HRD','Purchase','Sales','Marketing','IT'])
            ->map(fn($d) => ['id' => $d, 'nama' => $d]);
    ?>
    <?php if (isset($component)) { $__componentOriginal1f52b9f47036049feb1cc8fcc04bab07 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'pembayaranChartFilter','defaultFilter' => 'year','showCustomRange' => true,'showCategoryFilter' => true,'categories' => $deptList]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'pembayaranChartFilter','defaultFilter' => 'year','showCustomRange' => true,'showCategoryFilter' => true,'categories' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($deptList)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'pembayaranChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status','pieId' => 'pembayaranPieChart','barTitle' => 'Nominal Pembayaran per Bulan','barId' => 'pembayaranBarChart','lineTitle' => 'Trend Nominal Pembayaran','lineId' => 'pembayaranLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'pembayaranChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status','pieId' => 'pembayaranPieChart','barTitle' => 'Nominal Pembayaran per Bulan','barId' => 'pembayaranBarChart','lineTitle' => 'Trend Nominal Pembayaran','lineId' => 'pembayaranLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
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
                <?php if($role === 'superadmin'): ?>
                    <?php $__currentLoopData = [
                        ['key'=>'semua',    'label'=>'Semua',     'icon'=>'bi bi-grid-3x3-gap','count'=>$totalPR,        'color'=>'blue'],
                        ['key'=>'Pending',   'label'=>'Pending',   'icon'=>'bi bi-hourglass-split',  'count'=>$totalPending,   'color'=>'yellow'],
                        ['key'=>'Diajukan',  'label'=>'Diajukan',  'icon'=>'bi bi-paper-plane',       'count'=>$totalDiajukan,  'color'=>'indigo'],
                        ['key'=>'Disetujui', 'label'=>'Disetujui', 'icon'=>'bi bi-check-circle-fill', 'count'=>$totalDisetujui, 'color'=>'green'],
                        ['key'=>'Ditolak',   'label'=>'Ditolak',   'icon'=>'bi bi-x-circle-fill',     'count'=>$totalDitolak,   'color'=>'red'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $isActive = $tab === $t['key']; ?>
                        <a href="<?php echo e(route('pembayaran.index', ['tab'=>$t['key'],'sort'=>$sort])); ?>"
                            class="flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 whitespace-nowrap transition-colors
                                <?php echo e($isActive ? 'border-blue-600 text-blue-600 bg-blue-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'); ?>">
                            <i class="<?php echo e($t['icon']); ?>"></i> <?php echo e($t['label']); ?>

                            <?php $bc = match($t['color']){'green'=>'bg-green-100 text-green-700','red'=>'bg-red-100 text-red-700','indigo'=>'bg-indigo-100 text-indigo-700','yellow'=>'bg-yellow-100 text-yellow-700','blue'=>'bg-blue-100 text-blue-700',default=>'bg-gray-100 text-gray-700'}; ?>
                            <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded-full <?php echo e($bc); ?>"><?php echo e($t['count']); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <?php $__currentLoopData = [
                        ['key'=>'semua',    'label'=>'Semua',    'icon'=>'bi bi-list-ul',           'count'=>$totalPR,        'badge'=>'bg-blue-100 text-blue-700'],
                        ['key'=>'Pending',  'label'=>'Pending',  'icon'=>'bi bi-hourglass-split',   'count'=>$totalPending,   'badge'=>'bg-yellow-100 text-yellow-700'],
                        ['key'=>'Diajukan', 'label'=>'Diajukan', 'icon'=>'bi bi-paper-plane',       'count'=>$totalDiajukan,  'badge'=>'bg-indigo-100 text-indigo-700'],
                        ['key'=>'Disetujui','label'=>'Disetujui','icon'=>'bi bi-check-circle-fill', 'count'=>$totalDisetujui, 'badge'=>'bg-green-100 text-green-700'],
                        ['key'=>'Ditolak',  'label'=>'Ditolak',  'icon'=>'bi bi-x-circle-fill',    'count'=>$totalDitolak,   'badge'=>'bg-red-100 text-red-700'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $isActive = $tab === $t['key']; ?>
                        <a href="<?php echo e(route('pembayaran.index', ['tab'=>$t['key'],'sort'=>$sort])); ?>"
                            class="flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 whitespace-nowrap transition-colors
                                <?php echo e($isActive ? 'border-blue-600 text-blue-600 bg-blue-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'); ?>">
                            <i class="<?php echo e($t['icon']); ?>"></i> <?php echo e($t['label']); ?>

                            <span class="ml-1 text-xs font-bold px-2 py-0.5 rounded-full <?php echo e($t['badge']); ?>"><?php echo e($t['count']); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </nav>
        </div>

        
        <div class="flex flex-col gap-3 px-5 py-3 border-b border-gray-100 bg-gray-50/50">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex-1 text-xs text-gray-500">
                    Menampilkan <span class="font-semibold text-gray-700"><?php echo e($data->total()); ?></span> data
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500 whitespace-nowrap">Urutkan:</span>
                    <a href="<?php echo e(route('pembayaran.index', array_merge(request()->except('sort'), ['sort'=>'terbaru']))); ?>"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors <?php echo e($sort==='terbaru' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'); ?>">
                        <i class="bi bi-sort-down"></i> Terbaru
                    </a>
                    <a href="<?php echo e(route('pembayaran.index', array_merge(request()->except('sort'), ['sort'=>'terlama']))); ?>"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors <?php echo e($sort==='terlama' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'); ?>">
                        <i class="bi bi-sort-up"></i> Terlama
                    </a>
                </div>
            </div>

            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="tab" value="<?php echo e($tab); ?>">
                <input type="hidden" name="sort" value="<?php echo e($sort); ?>">
                <input type="month" name="bulan" value="<?php echo e($bulan ?? ''); ?>"
                    class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                <?php if($role === 'superadmin'): ?>
                    <select name="departemen" class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        <option value="">Semua Departemen</option>
                        <?php $__currentLoopData = ['Keuangan','Produksi','HRD','Purchase','Sales','Marketing','IT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($dept); ?>" <?php echo e(($deptFilter??'') === $dept ? 'selected' : ''); ?>><?php echo e($dept); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                <?php endif; ?>
                <select name="source_type" class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">Semua Jenis</option>
                    <?php $__currentLoopData = $sourceTypes->keys(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st); ?>" <?php echo e(($sourceFilter??'') === $st ? 'selected' : ''); ?>>
                            <?php echo e(ucwords(str_replace('_', ' ', $st))); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="px-3 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                    <i class="fa fa-filter text-xs mr-1"></i> Filter
                </button>
                <?php if($bulan || $deptFilter || $sourceFilter): ?>
                    <a href="<?php echo e(route('pembayaran.index', ['tab'=>$tab,'sort'=>$sort])); ?>"
                        class="px-3 py-1.5 text-xs text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        
        <?php
            $grouped = $data->getCollection()->groupBy(function($d) {
                return $d->source_type ? ($d->source_type_name ?? ucwords(str_replace('_',' ',$d->source_type))) : 'Belanja';
            });

            $jenisConfig = [
                'Pajak Kendaraan'        => ['icon'=>'bi bi-card-checklist',     'color'=>'blue'],
                'Perpanjangan Pajak'     => ['icon'=>'bi bi-arrow-repeat',        'color'=>'blue'],
                'Asuransi Kendaraan'     => ['icon'=>'bi bi-shield-check',        'color'=>'purple'],
                'Perpanjangan Asuransi'  => ['icon'=>'bi bi-shield-plus',         'color'=>'purple'],
                'Service Part'           => ['icon'=>'bi bi-tools',               'color'=>'orange'],
                'Service Asuransi'       => ['icon'=>'bi bi-wrench-adjustable',   'color'=>'orange'],
                'GPS Kendaraan'          => ['icon'=>'bi bi-geo-alt-fill',        'color'=>'green'],
                'Perpanjangan GPS'       => ['icon'=>'bi bi-arrow-repeat',        'color'=>'green'],
                'KIR'                    => ['icon'=>'bi bi-patch-check',         'color'=>'teal'],
                'Perpanjangan KIR'       => ['icon'=>'bi bi-arrow-repeat',        'color'=>'teal'],
                'STNK'                   => ['icon'=>'bi bi-file-earmark-text',   'color'=>'indigo'],
                'Purchase Order'         => ['icon'=>'bi bi-bag-check',           'color'=>'cyan'],
                'Belanja'                => ['icon'=>'bi bi-cart3',               'color'=>'gray'],
            ];
            $colorMap = [
                'blue'   => ['bg'=>'bg-blue-50',   'border'=>'border-blue-200',   'text'=>'text-blue-700',   'badge'=>'bg-blue-100 text-blue-700',    'hdr'=>'bg-blue-50/40'],
                'purple' => ['bg'=>'bg-purple-50', 'border'=>'border-purple-200', 'text'=>'text-purple-700', 'badge'=>'bg-purple-100 text-purple-700', 'hdr'=>'bg-purple-50/40'],
                'orange' => ['bg'=>'bg-orange-50', 'border'=>'border-orange-200', 'text'=>'text-orange-700', 'badge'=>'bg-orange-100 text-orange-700', 'hdr'=>'bg-orange-50/40'],
                'green'  => ['bg'=>'bg-green-50',  'border'=>'border-green-200',  'text'=>'text-green-700',  'badge'=>'bg-green-100 text-green-700',   'hdr'=>'bg-green-50/40'],
                'teal'   => ['bg'=>'bg-teal-50',   'border'=>'border-teal-200',   'text'=>'text-teal-700',   'badge'=>'bg-teal-100 text-teal-700',     'hdr'=>'bg-teal-50/40'],
                'indigo' => ['bg'=>'bg-indigo-50', 'border'=>'border-indigo-200', 'text'=>'text-indigo-700', 'badge'=>'bg-indigo-100 text-indigo-700', 'hdr'=>'bg-indigo-50/40'],
                'cyan'   => ['bg'=>'bg-cyan-50',   'border'=>'border-cyan-200',   'text'=>'text-cyan-700',   'badge'=>'bg-cyan-100 text-cyan-700',     'hdr'=>'bg-cyan-50/40'],
                'gray'   => ['bg'=>'bg-gray-50',   'border'=>'border-gray-200',   'text'=>'text-gray-600',   'badge'=>'bg-gray-100 text-gray-600',     'hdr'=>'bg-gray-50/40'],
            ];
        ?>

        <?php if($data->isEmpty()): ?>
            <div class="text-center py-16 text-gray-400 text-sm">
                <i class="fa fa-inbox text-4xl mb-3 block text-gray-300"></i>
                Belum ada data Pembayaran
            </div>
        <?php else: ?>
            <div class="divide-y divide-gray-100">
            <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $cfg  = $jenisConfig[$jenis] ?? ['icon'=>'bi bi-wallet2','color'=>'gray'];
                    $clr  = $colorMap[$cfg['color']] ?? $colorMap['gray'];
                    $gIdx = $loop->index;
                    $pendingIds  = $items->where('status','Pending')->pluck('id')->values()->toArray();

                    // Hitung nominal & count per item (bukan per PR)
                    // GPS punya gps_items di source_data — hitung tiap sub-item
                    // Pembayaran belanja punya relasi items
                    $nominalApproved = 0;
                    $nominalRejected = 0;
                    $nominalPending  = 0;
                    $nominalDiajukan = 0;
                    $totalGrp    = 0;
                    $grpPending  = 0;
                    $grpDiajukan = 0;
                    $grpApproved = 0;
                    $grpRejected = 0;
                    foreach ($items as $_pr) {
                        $_sd       = $_pr->source_data ?? [];
                        $_gpsI     = $_sd['gps_items'] ?? [];
                        $_dec      = $_sd['item_decisions'] ?? [];
                        $_relItems = $_pr->items ?? collect([]);
                        $_srcType  = $_pr->source_type ?? '';

                        // ── Service Asuransi dengan item_decisions ──
                        if (in_array($_srcType, ['service_asuransi', 'service_part', 'service_incident']) && !empty($_dec)) {
                            $_allItems = [];
                            if ($_srcType === 'service_asuransi') {
                                $_allItems = $_sd['kejadians'] ?? [];
                            } else {
                                $_allItems = $_sd['parts'] ?? [];
                            }
                            foreach ($_dec as $_dIdx => $_d) {
                                $_iNom = (int)(($_allItems[(int)($_d['idx'] ?? $_dIdx)]['biaya'] ?? 0));
                                if (($_d['action'] ?? '') === 'approved') {
                                    $grpApproved++;
                                    $nominalApproved += $_iNom;
                                } else {
                                    $grpRejected++;
                                    $nominalRejected += $_iNom;
                                }
                            }
                        } elseif (!empty($_gpsI)) {
                            // GPS multi-item
                            if (!empty($_dec)) {
                                foreach ($_dec as $_dIdx => $_d) {
                                    $_iNom = (int)(($_gpsI[(int)($_d['idx'] ?? $_dIdx)]['biaya_sewa'] ?? 0));
                                    if (($_d['action'] ?? '') === 'approved') {
                                        $grpApproved++;
                                        $nominalApproved += $_iNom;
                                    } else {
                                        $grpRejected++;
                                        $nominalRejected += $_iNom;
                                    }
                                }
                                // Sisa belum diproses → ikut status PR
                                $processedIdx = array_column($_dec, 'idx');
                                foreach ($_gpsI as $_gi => $_gitem) {
                                    if (!in_array($_gi, $processedIdx)) {
                                        $_iNom = (int)($_gitem['biaya_sewa'] ?? 0);
                                        if ($_pr->status === 'Pending') {
                                            $grpPending++;
                                            $nominalPending += $_iNom;
                                        } elseif ($_pr->status === 'Diajukan') {
                                            $grpDiajukan++;
                                            $nominalDiajukan += $_iNom;
                                        }
                                    }
                                }
                            } else {
                                // Belum diproses
                                $_prNom = (int)($_pr->total_nominal ?? 0);
                                $cnt    = count($_gpsI);
                                if ($_pr->status === 'Pending') {
                                    $grpPending     += $cnt;
                                    $nominalPending += $_prNom;
                                } elseif ($_pr->status === 'Diajukan') {
                                    $grpDiajukan     += $cnt;
                                    $nominalDiajukan += $_prNom;
                                } elseif ($_pr->status === 'Disetujui') {
                                    $grpApproved     += $cnt;
                                    $nominalApproved += $_prNom;
                                } elseif ($_pr->status === 'Ditolak') {
                                    $grpRejected     += $cnt;
                                    $nominalRejected += $_prNom;
                                }
                            }
                        } elseif ($_relItems->count() > 0) {
                            // Belanja/service — relasi items, hitung subtotal per item
                            $_prNom  = (int)($_pr->total_nominal ?? 0);
                            $cnt     = $_relItems->count();
                            if ($_pr->status === 'Pending') {
                                $grpPending     += $cnt;
                                $nominalPending += $_prNom;
                            } elseif ($_pr->status === 'Diajukan') {
                                $grpDiajukan     += $cnt;
                                $nominalDiajukan += $_prNom;
                            } elseif ($_pr->status === 'Disetujui') {
                                $grpApproved     += $cnt;
                                $nominalApproved += $_prNom;
                            } elseif ($_pr->status === 'Ditolak') {
                                $grpRejected     += $cnt;
                                $nominalRejected += $_prNom;
                            }
                        } else {
                            // Fallback 1 PR = 1 item
                            $_prNom = (int)($_pr->total_nominal ?? 0);
                            if ($_pr->status === 'Pending') {
                                $grpPending++;
                                $nominalPending += $_prNom;
                            } elseif ($_pr->status === 'Diajukan') {
                                $grpDiajukan++;
                                $nominalDiajukan += $_prNom;
                            } elseif ($_pr->status === 'Disetujui') {
                                $grpApproved++;
                                $nominalApproved += $_prNom;
                            } elseif ($_pr->status === 'Ditolak') {
                                $grpRejected++;
                                $nominalRejected += $_prNom;
                            }
                        }
                    }
                    // totalGrp = approved + diajukan + pending (ditolak tidak masuk)
                    $totalGrp = $nominalApproved + $nominalDiajukan + $nominalPending;
                ?>

                
                <div>
                    <div class="w-full flex items-center gap-3 px-5 py-3.5 hover:bg-gray-50 transition-colors cursor-pointer <?php echo e($clr['hdr']); ?>"
                        onclick="toggleGroup(<?php echo e($gIdx); ?>)">

                        <i id="grp-chevron-<?php echo e($gIdx); ?>"
                            class="fa fa-chevron-right text-[11px] text-gray-400 transition-transform duration-200 flex-shrink-0"></i>

                        <span class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 <?php echo e($clr['bg']); ?> border <?php echo e($clr['border']); ?>">
                            <i class="<?php echo e($cfg['icon']); ?> <?php echo e($clr['text']); ?> text-sm"></i>
                        </span>

                        <span class="text-sm font-bold text-gray-800"><?php echo e($jenis); ?></span>

                        
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full"><?php echo e($items->count()); ?> PR</span>
                        
                        <?php if($role === 'superadmin' && $tab === 'Pending' && count($pendingIds) > 0): ?>
                            <div class="flex gap-1.5 flex-shrink-0 ml-auto" onclick="event.stopPropagation()">
                                <button type="button"
                                    onclick="openBulkApproveModal('<?php echo e(addslashes($jenis)); ?>', <?php echo json_encode($pendingIds); ?>)"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-semibold bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                                    <i class="fa fa-check text-[10px]"></i> Approve All
                                </button>
                                <button type="button"
                                    onclick="openBulkRejectModal('<?php echo e(addslashes($jenis)); ?>', <?php echo json_encode($pendingIds); ?>)"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-semibold bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                                    <i class="fa fa-times text-[10px]"></i> Reject All
                                </button>
                            </div>
                        <?php else: ?>
                            
                        <?php endif; ?>

                    </div>

                    
                    <div id="grp-body-<?php echo e($gIdx); ?>" class="hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50/80 border-b border-gray-100">
                                        <th class="w-6 px-2 py-2.5"></th>
                                        <th class="text-left text-[11px] font-semibold uppercase tracking-wide text-gray-400 px-3 py-2.5">No PR</th>
                                        <th class="text-left text-[11px] font-semibold uppercase tracking-wide text-gray-400 px-3 py-2.5">Tanggal</th>
                                        <th class="text-left text-[11px] font-semibold uppercase tracking-wide text-gray-400 px-3 py-2.5">Departemen</th>
                                        <th class="text-left text-[11px] font-semibold uppercase tracking-wide text-gray-400 px-3 py-2.5">Pemohon</th>
                                        <th class="text-left text-[11px] font-semibold uppercase tracking-wide text-gray-400 px-3 py-2.5">Items</th>
                                        <th class="text-right text-[11px] font-semibold uppercase tracking-wide text-gray-400 px-3 py-2.5">Nominal</th>
                                        <th class="text-left text-[11px] font-semibold uppercase tracking-wide text-gray-400 px-3 py-2.5">Status</th>

                                        <th class="text-center text-[11px] font-semibold uppercase tracking-wide text-gray-400 px-3 py-2.5">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $di => $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        // Hitung approved/rejected dari item_decisions (berlaku untuk semua tipe per-item)
                                        $_decRaw   = (is_array($d->source_data) ? $d->source_data : (json_decode($d->source_data, true) ?? []))['item_decisions'] ?? [];
                                        $_decColl  = collect($_decRaw);
                                        $approvedCount = $_decColl->where('action','approved')->count();
                                        $rejectedCount = $_decColl->where('action','rejected')->count();
                                        $totalDecCount = $approvedCount + $rejectedCount;
                                        $_prHasRejected = $rejectedCount > 0;

                                        // Status per tab — PR partial muncul di beberapa tab:
                                        // tampilkan status yang sesuai tab aktif, bukan selalu status PR
                                        $statusForDisplay = $d->status ?? '-';
                                        if (!empty($_decRaw)) {
                                            // PR partial: tentukan status badge berdasarkan tab aktif
                                            if (in_array($tab ?? '', ['Disetujui'])) {
                                                $statusForDisplay = 'Disetujui';
                                            } elseif (in_array($tab ?? '', ['Ditolak'])) {
                                                $statusForDisplay = 'Ditolak';
                                            } elseif (in_array($tab ?? '', ['Diajukan', 'Pending'])) {
                                                $statusForDisplay = $d->status ?? 'Diajukan';
                                            }
                                        }
                                        $statusColor = match($statusForDisplay) {
                                            'Disetujui' => 'bg-green-100 text-green-700',
                                            'Ditolak'   => 'bg-red-100 text-red-700',
                                            'Diajukan'  => 'bg-indigo-100 text-indigo-600',
                                            'Pending'   => 'bg-yellow-100 text-yellow-600',
                                            default     => 'bg-gray-100 text-gray-500',
                                        };
                                        $statusIcon = match($statusForDisplay) {
                                            'Disetujui' => 'fa-check-circle',
                                            'Ditolak'   => 'fa-times-circle',
                                            'Diajukan'  => 'fa-paper-plane',
                                            'Pending'   => 'fa-clock',
                                            default     => 'fa-circle',
                                        };
                                        $statusLabel = $statusForDisplay;

                                        $rowUid = 'r'.$gIdx.'i'.$di;
                                        $_sd_items = is_array($d->source_data) ? $d->source_data : (json_decode($d->source_data, true) ?? []);
                                        $_dec = $_sd_items['item_decisions'] ?? [];
                                        $_gpsItemsAll = $_sd_items['gps_items'] ?? [];
                                        $_sdParts  = $_sd_items['parts'] ?? [];
                                        $_sdKejad  = $_sd_items['kejadians'] ?? [];

                                        if (!empty($_gpsItemsAll)) {
                                            // GPS: hitung dari gps_items actual sesuai tab
                                            if (!empty($_dec)) {
                                                $_decMapCount = collect($_dec)->keyBy(fn($dec) => (int)($dec['idx'] ?? -1));
                                                if (in_array($tab ?? '', ['Disetujui'])) {
                                                    $itemCount = collect($_gpsItemsAll)
                                                        ->filter(fn($g, $i) => ($_decMapCount[(int)$i]['action'] ?? '') === 'approved')
                                                        ->count();
                                                } elseif (in_array($tab ?? '', ['Ditolak'])) {
                                                    $itemCount = collect($_gpsItemsAll)
                                                        ->filter(fn($g, $i) => ($_decMapCount[(int)$i]['action'] ?? '') !== 'approved' && $_decMapCount->has((int)$i))
                                                        ->count();
                                                } else {
                                                    $itemCount = count($_gpsItemsAll);
                                                }
                                            } else {
                                                $itemCount = count($_gpsItemsAll);
                                            }
                                        } elseif (in_array($d->source_type, ['service_part', 'service_incident']) && !empty($_sdParts)) {
                                            // Service part/incident: filter per tab jika ada item_decisions
                                            if (!empty($_dec)) {
                                                $_decMapCount = collect($_dec)->keyBy(fn($dec) => (int)($dec['idx'] ?? -1));
                                                if (in_array($tab ?? '', ['Disetujui'])) {
                                                    $itemCount = collect($_sdParts)
                                                        ->filter(fn($p, $i) => ($_decMapCount[(int)$i]['action'] ?? '') === 'approved')
                                                        ->count();
                                                } elseif (in_array($tab ?? '', ['Ditolak'])) {
                                                    $itemCount = collect($_sdParts)
                                                        ->filter(fn($p, $i) => ($_decMapCount[(int)$i]['action'] ?? '') === 'rejected')
                                                        ->count();
                                                } else {
                                                    $itemCount = count($_sdParts);
                                                }
                                            } else {
                                                $itemCount = count($_sdParts);
                                            }
                                        } elseif ($d->source_type === 'service_asuransi' && !empty($_sdKejad)) {
                                            // Service asuransi: filter per tab jika ada item_decisions
                                            if (!empty($_dec)) {
                                                $_decMapCount = collect($_dec)->keyBy(fn($dec) => (int)($dec['idx'] ?? -1));
                                                if (in_array($tab ?? '', ['Disetujui'])) {
                                                    $itemCount = collect($_sdKejad)
                                                        ->filter(fn($k, $i) => ($_decMapCount[(int)$i]['action'] ?? '') === 'approved')
                                                        ->count();
                                                } elseif (in_array($tab ?? '', ['Ditolak'])) {
                                                    $itemCount = collect($_sdKejad)
                                                        ->filter(fn($k, $i) => ($_decMapCount[(int)$i]['action'] ?? '') === 'rejected')
                                                        ->count();
                                                } elseif (in_array($tab ?? '', ['Diajukan'])) {
                                                    // Tab Diajukan PR partial: hanya item yang belum diputuskan (pending)
                                                    $itemCount = collect($_sdKejad)
                                                        ->filter(fn($k, $i) => !$_decMapCount->has((int)$i))
                                                        ->count();
                                                } else {
                                                    $itemCount = count($_sdKejad);
                                                }
                                            } else {
                                                $itemCount = count($_sdKejad);
                                            }
                                        } elseif ($d->items->count() > 0) {
                                            $itemCount = $d->items->count();
                                        } else {
                                            $itemCount = 1;
                                        }
                                    ?>

                                    <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50/40 hover:bg-blue-50/30 transition-colors cursor-pointer"
                                        onclick="toggleRowExpand('<?php echo e($rowUid); ?>')">

                                        <td class="px-2 py-3 text-center">
                                            <i id="rowchv-<?php echo e($rowUid); ?>"
                                                class="fa fa-chevron-right text-[10px] text-gray-300 transition-transform duration-200"></i>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="font-mono text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded"><?php echo e($d->no_pr); ?></span>
                                        </td>
                                        <td class="px-3 py-3 text-xs text-gray-500 whitespace-nowrap">
                                            <?php echo e($d->tanggal ? \Carbon\Carbon::parse($d->tanggal)->format('d M Y') : '-'); ?>

                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="text-xs font-semibold text-gray-700">
                                                <i class="fa fa-building text-blue-400 text-[10px] mr-1"></i><?php echo e($d->departemen ?? '-'); ?>

                                            </span>
                                        </td>
                                        <td class="px-3 py-3 text-xs text-gray-700">
                                            <?php $pemohonNama = $userNames[$d->pemohon] ?? null; ?>
                                            <?php if($pemohonNama): ?>
                                                <span class="font-medium text-gray-800"><?php echo e($pemohonNama); ?></span>
                                                <p class="text-[11px] text-gray-400 mt-0.5"><?php echo e($d->pemohon ?? '-'); ?></p>
                                            <?php else: ?>
                                                <?php echo e($d->pemohon ?? '-'); ?>

                                            <?php endif; ?>
                                        </td>
                                        <td class="px-3 py-3">
                                            <?php if(!empty($d->badge_stats)): ?>
                                                
                                                <div class="flex flex-col gap-1">
                                                    <?php if($d->badge_stats['approved'] > 0): ?>
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700">
                                                            <i class="fa fa-check text-[8px]"></i> <?php echo e($d->badge_stats['approved']); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if($d->badge_stats['pending'] > 0): ?>
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700">
                                                            <i class="fa fa-clock text-[8px]"></i> <?php echo e($d->badge_stats['pending']); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if($d->badge_stats['rejected'] > 0): ?>
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700">
                                                            <i class="fa fa-times text-[8px]"></i> <?php echo e($d->badge_stats['rejected']); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                
                                                <span class="inline-flex items-center gap-1 text-xs font-medium text-gray-600">
                                                    <i class="fa fa-boxes text-blue-400 text-[10px]"></i>
                                                    <?php echo e($itemCount); ?> item<?php echo e($itemCount > 1 ? 's' : ''); ?>

                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-3 py-3 text-right">
                                            <?php
                                                $_sd       = is_array($d->source_data) ? $d->source_data : (json_decode($d->source_data, true) ?? []);
                                                // PENTING: gunakan integer key agar filter index array konsisten
                                                $_decMap   = collect($_sd['item_decisions'] ?? [])->keyBy(fn($dec) => (int)($dec['idx'] ?? -1));
                                                $_srcType  = $d->source_type ?? '';

                                                // Helper: hitung total item berdasarkan source_type
                                                $_itemsTotal = match(true) {
                                                    $_srcType === 'service_part'
                                                        => collect($_sd['parts'] ?? [])->sum(fn($p) => $p['biaya'] ?? 0),
                                                    $_srcType === 'service_asuransi'
                                                        => collect($_sd['kejadians'] ?? [])->sum(fn($k) => $k['biaya'] ?? 0),
                                                    $_srcType === 'service_incident'
                                                        => collect($_sd['parts'] ?? [])->sum(fn($p) => $p['biaya'] ?? 0),
                                                    in_array($_srcType, ['gps', 'gps_perpanjang'])
                                                        => collect($_sd['gps_items'] ?? [])->sum(fn($g) => $g['biaya_sewa'] ?? 0),
                                                    // pajak, asuransi_kendaraan, kir, stnk: ambil dari field langsung di source_data
                                                    in_array($_srcType, ['pajak', 'pajak_perpanjang'])
                                                        => (int)($_sd['nominal'] ?? 0),
                                                    in_array($_srcType, ['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'])
                                                        => (int)($_sd['biaya'] ?? $_sd['premi'] ?? 0),
                                                    in_array($_srcType, ['kir', 'kir_perpanjang'])
                                                        => (int)($_sd['biaya'] ?? 0),
                                                    default => 0,
                                                };

                                                // Fallback bertingkat jika _itemsTotal masih 0:
                                                // 1. Coba nominal_approved + nominal_rejected dari source_data (tersimpan saat approval)
                                                // 2. Coba total_nominal accessor (yang mungkin juga 0 kalau DB sudah ditimpa)
                                                // 3. Coba kolom nominal di DB
                                                if ($_itemsTotal == 0) {
                                                    $_nomApp = (int)($_sd['nominal_approved'] ?? 0);
                                                    $_nomRej = (int)($_sd['nominal_rejected'] ?? 0);
                                                    if ($_nomApp + $_nomRej > 0) {
                                                        $_itemsTotal = $_nomApp + $_nomRej;
                                                    } else {
                                                        $_itemsTotal = (int)($d->total_nominal ?? $d->nominal ?? 0);
                                                    }
                                                }

                                                if (($tab ?? '') === 'semua') {
                                                    if (!$_decMap->isEmpty()) {
                                                        $_nomApprRow = (int) ($_sd['nominal_approved'] ?? 0);
                                                        $_nomRejRow  = (int) ($_sd['nominal_rejected'] ?? 0);
                                                        $_rowNominal = ($_nomApprRow + $_nomRejRow) > 0
                                                            ? $_nomApprRow + $_nomRejRow
                                                            : ($_itemsTotal > 0 ? $_itemsTotal : (int)($d->nominal ?? 0));
                                                    } else {
                                                        $_rowNominal = $_itemsTotal > 0 ? $_itemsTotal : (int)($d->nominal ?? 0);
                                                    }
                                                } else {
                                                    if (!$_decMap->isEmpty() && in_array($_srcType, ['gps', 'gps_perpanjang'])) {
                                                        // GPS dengan item_decisions: filter per approved/rejected/pending
                                                        $_nomApprRow = collect($_sd['gps_items'] ?? [])
                                                            ->filter(fn($g, $i) => ($_decMap[(int)$i]['action'] ?? '') === 'approved')
                                                            ->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                        $_nomRejRow  = collect($_sd['gps_items'] ?? [])
                                                            ->filter(fn($g, $i) => ($_decMap[(int)$i]['action'] ?? '') !== 'approved' && $_decMap->has((int)$i))
                                                            ->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                        // Item pending = belum ada entry di item_decisions
                                                        $_nomPendRow = collect($_sd['gps_items'] ?? [])
                                                            ->filter(fn($g, $i) => !$_decMap->has((int)$i))
                                                            ->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                        if (in_array($tab ?? '', ['Ditolak'])) {
                                                            $_rowNominal = $_nomRejRow;
                                                        } elseif (in_array($tab ?? '', ['Disetujui'])) {
                                                            $_rowNominal = $_nomApprRow;
                                                        } elseif (in_array($tab ?? '', ['Diajukan', 'Pending']) && $_nomPendRow > 0) {
                                                            // Tab Diajukan/Pending (PR partial GPS resubmit): hanya harga item pending
                                                            $_rowNominal = $_nomPendRow;
                                                        } else {
                                                            $_rowNominal = $_nomApprRow + $_nomRejRow + $_nomPendRow;
                                                        }
                                                        // Fallback: item_decisions mungkin tidak punya key 'idx' (data lama)
                                                        if ($_rowNominal == 0) {
                                                            $_rowNominal = $_itemsTotal > 0 ? $_itemsTotal : (int)($d->total_nominal ?? 0);
                                                        }
                                                    } else {
                                                        // service_part / service_incident / service_asuransi: filter per item_decisions
                                                        if (!$_decMap->isEmpty() && in_array($_srcType, ['service_part', 'service_incident'])) {
                                                            $_nomApprRow = collect($_sd['parts'] ?? [])
                                                                ->filter(fn($p, $i) => ($_decMap[(int)$i]['action'] ?? '') === 'approved')
                                                                ->sum(fn($p) => $p['biaya'] ?? 0);
                                                            $_nomRejRow = collect($_sd['parts'] ?? [])
                                                                ->filter(fn($p, $i) => ($_decMap[(int)$i]['action'] ?? '') === 'rejected')
                                                                ->sum(fn($p) => $p['biaya'] ?? 0);
                                                            $_nomPendRow = collect($_sd['parts'] ?? [])
                                                                ->filter(fn($p, $i) => !$_decMap->has((int)$i))
                                                                ->sum(fn($p) => $p['biaya'] ?? 0);
                                                            if (in_array($tab ?? '', ['Ditolak'])) {
                                                                $_rowNominal = $_nomRejRow ?: ($_itemsTotal > 0 ? $_itemsTotal : (int)($d->total_nominal ?? 0));
                                                            } elseif (in_array($tab ?? '', ['Disetujui'])) {
                                                                $_rowNominal = $_nomApprRow ?: ($_itemsTotal > 0 ? $_itemsTotal : (int)($d->total_nominal ?? 0));
                                                            } elseif (in_array($tab ?? '', ['Diajukan']) && $d->status === 'Diajukan' && $_nomPendRow > 0) {
                                                                // Tab Diajukan (PR partial resubmit): hanya harga item yang belum diputuskan (pending)
                                                                $_rowNominal = $_nomPendRow;
                                                            } else {
                                                                $_rowNominal = ($_nomApprRow + $_nomRejRow) > 0 ? ($_nomApprRow + $_nomRejRow) : ($_itemsTotal > 0 ? $_itemsTotal : (int)($d->nominal ?? 0));
                                                            }
                                                        } elseif (!$_decMap->isEmpty() && $_srcType === 'service_asuransi') {
                                                            $_nomApprRow = collect($_sd['kejadians'] ?? [])
                                                                ->filter(fn($k, $i) => ($_decMap[(int)$i]['action'] ?? '') === 'approved')
                                                                ->sum(fn($k) => $k['biaya'] ?? 0);
                                                            $_nomRejRow = collect($_sd['kejadians'] ?? [])
                                                                ->filter(fn($k, $i) => ($_decMap[(int)$i]['action'] ?? '') === 'rejected')
                                                                ->sum(fn($k) => $k['biaya'] ?? 0);
                                                            // Item pending = belum ada entry di item_decisions
                                                            $_nomPendRow = collect($_sd['kejadians'] ?? [])
                                                                ->filter(fn($k, $i) => !$_decMap->has((int)$i))
                                                                ->sum(fn($k) => $k['biaya'] ?? 0);
                                                            if (in_array($tab ?? '', ['Ditolak'])) {
                                                                $_rowNominal = $_nomRejRow ?: ($_itemsTotal > 0 ? $_itemsTotal : (int)($d->total_nominal ?? 0));
                                                            } elseif (in_array($tab ?? '', ['Disetujui'])) {
                                                                // Tab Disetujui: hanya harga item yang sudah approved
                                                                $_rowNominal = $_nomApprRow ?: ($_itemsTotal > 0 ? $_itemsTotal : (int)($d->total_nominal ?? 0));
                                                            } elseif (in_array($tab ?? '', ['Diajukan']) && $d->status === 'Diajukan' && $_nomPendRow > 0) {
                                                                // Tab Diajukan (PR partial): hanya harga item yang belum diputuskan
                                                                $_rowNominal = $_nomPendRow;
                                                            } else {
                                                                $_rowNominal = ($_nomApprRow + $_nomRejRow) > 0 ? ($_nomApprRow + $_nomRejRow) : ($_itemsTotal > 0 ? $_itemsTotal : (int)($d->nominal ?? 0));
                                                            }
                                                        } else {
                                                            // pajak, asuransi_kendaraan, kir, stnk, dll: pakai nominal langsung
                                                            $_rowNominal = $_itemsTotal > 0 ? $_itemsTotal : (int)($d->total_nominal ?? 0);
                                                        }
                                                    }
                                                }
                                            ?>
                                            <span class="<?php echo e(in_array($tab ?? '', ['Ditolak']) ? 'text-red-500' : 'text-emerald-600'); ?> text-xs font-semibold">
                                                Rp <?php echo e(number_format($_rowNominal, 0, ',', '.')); ?>

                                            </span>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium <?php echo e($statusColor); ?>">
                                                <i class="fa <?php echo e($statusIcon); ?> text-[8px]"></i> <?php echo e($statusLabel); ?>

                                            </span>
                                        </td>

                                        <td class="px-3 py-3" onclick="event.stopPropagation()">
                                            <div class="flex items-center justify-center gap-1 flex-wrap">

                                                <button type="button" onclick="event.stopPropagation(); openDetailModal(<?php echo e($d->id); ?>, '<?php echo e($tab); ?>')"
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 transition-colors">
                                                    <i class="fa fa-eye text-[10px]"></i> Detail
                                                </button>

                                                <?php if($role === 'superadmin'): ?>
                                                    <?php
                                                        // PR partial muncul di 2 tab. Di tab Disetujui, tombol Approve/Reject
                                                        // tidak ditampilkan karena tab itu menampilkan item yang sudah approved.
                                                        // Tombol Approve hanya relevan di tab Diajukan/Pending/semua.
                                                        $_showApproveBtn = in_array($d->status, ['Pending', 'Diajukan'])
                                                            && !in_array($tab ?? '', ['Disetujui', 'Ditolak']);
                                                    ?>
                                                    <?php if($_showApproveBtn): ?>
                                                        <?php if($d->source_type): ?>
                                                            <?php if(in_array($d->source_type, ['gps', 'gps_perpanjang', 'service_part', 'service_incident', 'service_asuransi'])): ?>
                                                                
                                                                <button type="button"
                                                                    onclick="openApprovalModal(<?php echo e($d->id); ?>)"
                                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 transition-colors">
                                                                    <i class="fa fa-check text-[10px]"></i> Aksi
                                                                </button>
                                                                <button type="button"
                                                                    onclick="openRejectModal(<?php echo e($d->id); ?>)"
                                                                    class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors">
                                                                    <i class="fa fa-times text-[10px]"></i> Reject kontoo
                                                                </button>
                                                            <?php else: ?>
                                                                <button type="button"
                                                                    onclick="openSingleApproveModal(<?php echo e($d->id); ?>, '<?php echo e($d->no_pr); ?>')"
                                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 transition-colors">
                                                                    <i class="fa fa-check text-[10px]"></i> Approve
                                                                </button>
                                                                <button type="button"
                                                                    onclick="openSingleRejectModal(<?php echo e($d->id); ?>, '<?php echo e($d->no_pr); ?>')"
                                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors">
                                                                    <i class="fa fa-times text-[10px]"></i> Reject
                                                                </button>
                                                            <?php endif; ?>
                                                        <?php else: ?>
                                                            <?php if($d->tipe_pembayaran === 'service'): ?>
                                                                <button type="button"
                                                                    onclick="openApproveServiceModal(<?php echo e($d->id); ?>, '<?php echo e($d->no_pr); ?>')"
                                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 transition-colors">
                                                                    <i class="fa fa-check text-[10px]"></i> Setujui
                                                                </button>
                                                            <?php else: ?>
                                                                <form action="<?php echo e(route('pembayaran.status', $d->id)); ?>" method="POST" class="inline">
                                                                    <?php echo csrf_field(); ?> <input type="hidden" name="status" value="Disetujui">
                                                                    <button type="submit"
                                                                        onclick="return confirm('Setujui pembayaran <?php echo e($d->no_pr); ?>?')"
                                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 transition-colors">
                                                                        <i class="fa fa-check text-[10px]"></i> Setujui
                                                                    </button>
                                                                </form>
                                                            <?php endif; ?>
                                                            <button type="button"
                                                                onclick="openTolakModal(<?php echo e($d->id); ?>, '<?php echo e($d->no_pr); ?>')"
                                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors">
                                                                <i class="fa fa-times text-[10px]"></i> Tolak
                                                            </button>
                                                        <?php endif; ?>
                                                    <?php elseif($d->status === 'Ditolak' && $d->source_type && $d->can_edit && !in_array($d->source_type, ['service_part', 'service_asuransi', 'service_incident', 'gps', 'gps_perpanjang'])): ?>
                                                        <?php
                                                            $useInlineModal = $d->source_type === 'service_incident';
                                                            $resubmitRoute = match($d->source_type) {
                                                                'pajak'              => route('pajak.index', ['highlight_pembayaran' => $d->id]),
                                                                'asuransi_kendaraan' => route('asuransi-kendaraan.index', ['highlight_pembayaran' => $d->id]),
                                                                'kir'                => route('kir.index', ['highlight_pembayaran' => $d->id]),
                                                                default              => route('pembayaran.edit-rejected', $d->id),
                                                            };
                                                        ?>
                                                        
                                                        <button type="button"
                                                            onclick="openResubmitPembayaranModal(<?php echo e($d->id); ?>, '<?php echo e($d->source_type); ?>')"
                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition-colors">
                                                            <i class="fa fa-rotate-right text-[10px]"></i> Edit & Ajukan Ulang
                                                        </button>
                                                    <?php elseif($tab === 'Ditolak' && $d->status === 'Disetujui' && $_prHasRejected && $d->can_edit && in_array($d->source_type, ['service_part','service_incident','service_asuransi','gps','gps_perpanjang'])): ?>
                                                        
                                                        <button type="button"
                                                            onclick="openResubmitRejectedModal(<?php echo e($d->id); ?>)"
                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition-colors">
                                                            <i class="fa fa-rotate-right text-[10px]"></i> Edit & Ajukan Ulang
                                                        </button>
                                                    <?php elseif($d->status === 'Ditolak' && in_array($d->source_type, ['service_part', 'service_asuransi', 'service_incident', 'gps', 'gps_perpanjang']) && $d->can_edit): ?>
                                                        
                                                        <button type="button"
                                                            onclick="openResubmitRejectedModal(<?php echo e($d->id); ?>)"
                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition-colors">
                                                            <i class="fa fa-rotate-right text-[10px]"></i> Edit & Ajukan Ulang
                                                        </button>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    
                                                    <?php
                                                        $_resubmitSupported = in_array($d->source_type, ['service_part', 'service_incident', 'service_asuransi']);
                                                    ?>

                                                    
                                                    <?php if($tab === 'Ditolak' && $d->status === 'Disetujui' && $_prHasRejected && $d->can_edit && in_array($d->source_type, ['service_part','service_incident','service_asuransi','gps','gps_perpanjang'])): ?>
                                                        <button type="button"
                                                            onclick="openResubmitRejectedModal(<?php echo e($d->id); ?>)"
                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition-colors">
                                                            <i class="fa fa-rotate-right text-[10px]"></i> Edit & Ajukan Ulang
                                                        </button>

                                                    
                                                    <?php elseif($d->status === 'Ditolak' && in_array($d->source_type, ['service_part', 'service_asuransi', 'gps', 'gps_perpanjang']) && $d->can_edit): ?>
                                                        <button type="button"
                                                            onclick="openResubmitRejectedModal(<?php echo e($d->id); ?>)"
                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition-colors">
                                                            <i class="fa fa-rotate-right text-[10px]"></i> Edit & Ajukan Ulang
                                                        </button>

                                                    <?php else: ?>
                                                        <?php if(!in_array($d->status, ['Diajukan','Disetujui'])): ?>
                                                            <a href="<?php echo e(route('pembayaran.edit', $d->id)); ?>"
                                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-yellow-50 text-yellow-700 hover:bg-yellow-100 border border-yellow-200 transition-colors">
                                                                <i class="fa fa-edit text-[10px]"></i> Edit
                                                            </a>
                                                            <button type="button"
                                                                data-action="<?php echo e(route('pembayaran.destroy', $d->id)); ?>"
                                                                data-name="<?php echo e($d->no_pr); ?>"
                                                                onclick="triggerDelete(this)"
                                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition-colors">
                                                                <i class="fa fa-trash text-[10px]"></i> Hapus
                                                            </button>
                                                        <?php endif; ?>
                                                        <?php if(in_array($d->status, ['Pending','Ditolak'])): ?>
                                                            <form action="<?php echo e(route('pembayaran.ajukan', $d->id)); ?>" method="POST" class="inline">
                                                                <?php echo csrf_field(); ?>
                                                                <button type="submit"
                                                                    onclick="return confirm('Ajukan pembayaran <?php echo e($d->no_pr); ?>?')"
                                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition-colors">
                                                                    <i class="fa fa-paper-plane text-[10px]"></i> Ajukan
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                            </div>
                                        </td>
                                    </tr>

                                    
                                    <tr id="rowexpand-<?php echo e($rowUid); ?>" class="hidden bg-blue-50/20">
                                        <td colspan="10" class="px-6 pb-4 pt-1">
                                            <?php $sd = $d->source_data ?? []; ?>
                                            <div class="rounded-xl border border-blue-100 bg-white overflow-hidden shadow-sm">

                                                <?php if($d->items->count() > 0): ?>
                                                    <div class="px-4 pt-3 pb-1">
                                                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-2">
                                                            <i class="fa fa-list-ul mr-1"></i> Detail Items (<?php echo e($d->items->count()); ?>)
                                                        </p>
                                                    </div>
                                                    <table class="w-full text-xs">
                                                        <thead><tr class="bg-gray-50 border-y border-gray-100">
                                                            <th class="text-left px-4 py-2 font-semibold text-gray-500">#</th>
                                                            <th class="text-left px-4 py-2 font-semibold text-gray-500">Nama Barang</th>
                                                            <th class="text-left px-4 py-2 font-semibold text-gray-500">Qty</th>
                                                            <th class="text-right px-4 py-2 font-semibold text-gray-500">Harga Satuan</th>
                                                            <th class="text-right px-4 py-2 font-semibold text-gray-500">Subtotal</th>
                                                            <th class="text-left px-4 py-2 font-semibold text-gray-500">Keterangan</th>
                                                        </tr></thead>
                                                        <tbody>
                                                        <?php $__currentLoopData = $d->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <tr class="border-t border-gray-50 <?php echo e($idx%2===0?'bg-white':'bg-gray-50/50'); ?>">
                                                                <td class="px-4 py-2 text-gray-400"><?php echo e($idx+1); ?></td>
                                                                <td class="px-4 py-2 font-medium text-gray-700"><?php echo e($item->nama_barang); ?></td>
                                                                <td class="px-4 py-2 text-gray-600"><?php echo e($item->qty); ?> <?php echo e($item->satuan); ?></td>
                                                                <td class="px-4 py-2 text-right text-gray-600"><?php echo e($item->harga_satuan ? 'Rp '.number_format($item->harga_satuan,0,',','.') : '-'); ?></td>
                                                                <td class="px-4 py-2 text-right font-semibold text-emerald-600"><?php echo e($item->subtotal ? 'Rp '.number_format($item->subtotal,0,',','.') : '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-400 max-w-[150px] truncate"><?php echo e($item->keterangan ?: '-'); ?></td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            <tr class="border-t-2 border-gray-200 bg-gray-50">
                                                                <td colspan="4" class="px-4 py-2 text-right text-xs font-semibold text-gray-500">Total</td>
                                                                <td class="px-4 py-2 text-right text-sm font-bold text-emerald-600">Rp <?php echo e(number_format($d->total_nominal,0,',','.')); ?></td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                <?php elseif($d->source_type): ?>
                                                    <div class="flex items-center justify-between px-4 pt-3 pb-2 border-b border-gray-100">
                                                        <p class="text-[10px] font-semibold text-purple-500 uppercase tracking-wider">
                                                            <i class="bi bi-wallet2 mr-1"></i> Detail — <?php echo e($d->source_type_name); ?>

                                                        </p>
                                                    </div>
                                                    <?php $kend = isset($sd['kendaraan_id']) ? \App\Models\Kendaraan::find($sd['kendaraan_id']) : null; ?>
                                                    
                                                    <?php if(in_array($d->source_type,['pajak','pajak_perpanjang'])): ?>
                                                    <?php
                                                        // Lampiran dari temp_files (baru) atau DB attachments (lama)
                                                        $pajakLampiran = $sd['temp_files']['attachments'] ?? [];
                                                        if (empty($pajakLampiran)) {
                                                            $pajakExistingId = $sd['existing_record_id'] ?? null;
                                                            if ($pajakExistingId) {
                                                                $pajakAttachments = \App\Models\Attachment::where('relation_type', 'pajak')
                                                                    ->where('relation_id', $pajakExistingId)->get();
                                                                foreach ($pajakAttachments as $att) {
                                                                    $pajakLampiran[] = [
                                                                        'original_name' => $att->file_name,
                                                                        'public_url'    => asset($att->file_path),
                                                                    ];
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                    
                                                    
                                                    <div class="px-4 py-3 bg-purple-50/50 border-b border-purple-100 text-xs">
                                                        <div class="flex items-center gap-6">
                                                            <div>
                                                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                                <p class="font-semibold text-gray-800"><?php echo e($kend ? $kend->nopol . ' — ' . $kend->merk : '-'); ?></p>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal Pembayaran</p>
                                                                <p class="text-gray-700"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : '-'); ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-gray-50 border-b border-gray-100">
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Jenis Pajak</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Bayar</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Jatuh Tempo</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Pemilik Rekening</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Bank</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">No. Rekening</th>
                                                                <th class="text-center px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                <th class="text-right px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nominal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="border-t border-gray-50">
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['jenis_pajak'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sd['jatuh_tempo']) ? \Carbon\Carbon::parse($sd['jatuh_tempo'])->format('d M Y') : '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['nama_rekening'] ?? $sd['nama_pemilik'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['nama_bank'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 font-mono text-gray-700"><?php echo e($sd['no_rekening'] ?? '-'); ?></td>
                                                                
                                                                
                                                                <td class="px-4 py-2 text-center">
                                                                    <?php if(!empty($pajakLampiran)): ?>
                                                                        <div class="flex flex-col gap-0.5 items-center">
                                                                        <?php $__currentLoopData = $pajakLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <?php
                                                                                $plfUrl = $plf['public_url'] ?? (isset($plf['path']) ? asset($plf['path']) : null);
                                                                                $plfExt = strtolower(pathinfo($plf['original_name'] ?? '', PATHINFO_EXTENSION));
                                                                                $plfIcon = in_array($plfExt, ['jpg','jpeg','png','gif']) ? 'fa-image text-blue-400'
                                                                                    : ($plfExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                            ?>
                                                                            <?php if($plfUrl): ?>
                                                                                <a href="<?php echo e($plfUrl); ?>" target="_blank"
                                                                                    class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline truncate max-w-[140px]"
                                                                                    title="<?php echo e($plf['original_name'] ?? ''); ?>">
                                                                                    <i class="fa <?php echo e($plfIcon); ?> text-[10px]"></i>
                                                                                    <span class="truncate"><?php echo e($plf['original_name'] ?? 'file'); ?></span>
                                                                                </a>
                                                                            <?php endif; ?>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300 text-[10px]">—</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                
                                                                <td class="px-4 py-2 text-right font-bold text-emerald-600">Rp <?php echo e(number_format($sd['nominal']??$d->nominal??0,0,',','.')); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                    <?php elseif(in_array($d->source_type,['asuransi_kendaraan','asuransi_kendaraan_perpanjang'])): ?>
                                                    <?php
                                                        $asr = isset($sd['asuransi_id']) ? \App\Models\Asuransi::find($sd['asuransi_id']) : null;
                                                        $jAsr = isset($sd['jenis_asuransi_id']) ? \App\Models\JenisAsuransi::find($sd['jenis_asuransi_id']) : null;
                                                        $asrLampiran = $sd['temp_files']['attachments'] ?? [];
                                                        if (empty($asrLampiran)) {
                                                            $asrExistingId = $sd['existing_record_id'] ?? null;
                                                            if ($asrExistingId) {
                                                                foreach (\App\Models\Attachment::where('relation_type','asuransi')->where('relation_id',$asrExistingId)->get() as $att) {
                                                                    $asrLampiran[] = ['original_name'=>$att->file_name,'public_url'=>asset($att->file_path)];
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                    
                                                    
                                                    <div class="px-4 py-3 bg-blue-50/50 border-b border-blue-100 text-xs">
                                                        <div class="flex items-center gap-6">
                                                            <div>
                                                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                                <p class="font-semibold text-gray-800"><?php echo e($kend ? $kend->nopol . ' — ' . $kend->merk : '-'); ?></p>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal Pembayaran</p>
                                                                <p class="text-gray-700"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : '-'); ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-gray-50 border-b border-gray-100">
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Perusahaan Asuransi</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Jenis Asuransi</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Mulai</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Berakhir</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Pemilik Rekening</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Bank</th>
                                                                <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">No. Rekening</th>
                                                                <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                <th class="text-right px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nominal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="border-t border-gray-50">
                                                                <td class="px-3 py-2 text-gray-700"><?php echo e($asr->nama_asuransi ?? '-'); ?></td>
                                                                <td class="px-3 py-2 text-gray-700"><?php echo e($jAsr->nama_jenis ?? '-'); ?></td>
                                                                <td class="px-3 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sd['tgl_mulai']) ? \Carbon\Carbon::parse($sd['tgl_mulai'])->format('d M Y') : '-'); ?></td>
                                                                <td class="px-3 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sd['tgl_berakhir']) ? \Carbon\Carbon::parse($sd['tgl_berakhir'])->format('d M Y') : '-'); ?></td>
                                                                <td class="px-3 py-2 text-gray-700"><?php echo e($sd['nama_rekening'] ?? $sd['nama_pemilik'] ?? '-'); ?></td>
                                                                <td class="px-3 py-2 text-gray-700"><?php echo e($sd['nama_bank'] ?? '-'); ?></td>
                                                                <td class="px-3 py-2 font-mono text-gray-700"><?php echo e($sd['no_rekening'] ?? '-'); ?></td>
                                                                
                                                                
                                                                <td class="px-3 py-2 text-center">
                                                                    <?php if(!empty($asrLampiran)): ?>
                                                                        <div class="flex flex-col gap-0.5 items-center">
                                                                        <?php $__currentLoopData = $asrLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <?php
                                                                                $alfUrl = $alf['public_url'] ?? (isset($alf['path']) ? asset($alf['path']) : null);
                                                                                $alfExt = strtolower(pathinfo($alf['original_name'] ?? '', PATHINFO_EXTENSION));
                                                                                $alfIcon = in_array($alfExt, ['jpg','jpeg','png','gif']) ? 'fa-image text-blue-400'
                                                                                    : ($alfExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                            ?>
                                                                            <?php if($alfUrl): ?>
                                                                                <a href="<?php echo e($alfUrl); ?>" target="_blank"
                                                                                    class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline truncate max-w-[140px]"
                                                                                    title="<?php echo e($alf['original_name'] ?? ''); ?>">
                                                                                    <i class="fa <?php echo e($alfIcon); ?> text-[10px]"></i>
                                                                                    <span class="truncate"><?php echo e($alf['original_name'] ?? 'file'); ?></span>
                                                                                </a>
                                                                            <?php endif; ?>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300 text-[10px]">—</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                
                                                                <td class="px-3 py-2 text-right font-bold text-emerald-600">Rp <?php echo e(number_format($sd['biaya']??$sd['premi']??$d->nominal??0,0,',','.')); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                    <?php elseif(in_array($d->source_type,['kir','kir_perpanjang'])): ?>
                                                    <?php
                                                        $kirLampiran = $sd['temp_files']['attachments'] ?? [];
                                                        if (empty($kirLampiran)) {
                                                            $kirExistingId = $sd['existing_record_id'] ?? null;
                                                            if ($kirExistingId) {
                                                                foreach (\App\Models\Attachment::where('relation_type','kir')->where('relation_id',$kirExistingId)->get() as $att) {
                                                                    $kirLampiran[] = ['original_name'=>$att->file_name,'public_url'=>asset($att->file_path)];
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                    
                                                    
                                                    <div class="px-4 py-3 bg-teal-50/50 border-b border-teal-100 text-xs">
                                                        <div class="flex items-center gap-6">
                                                            <div>
                                                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                                <p class="font-semibold text-gray-800"><?php echo e($kend ? $kend->nopol . ' — ' . $kend->merk : '-'); ?></p>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal Pembayaran</p>
                                                                <p class="text-gray-700"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : '-'); ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-gray-50 border-b border-gray-100">
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">No. KIR</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">No KTP</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama KTP</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lokasi Uji</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Tgl Bayar</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Masa Berlaku</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Penguji</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Status Uji</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">No Uji</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Pemilik Rekening</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Bank</th>
                                                                <th class="text-left px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">No. Rekening</th>
                                                                <th class="text-center px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                <th class="text-right px-4 py-2 text-[10px] font-semibold text-gray-500 uppercase">Biaya</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="border-t border-gray-50">
                                                                <td class="px-4 py-2 font-mono text-gray-700"><?php echo e($sd['no_kir'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 font-mono text-gray-700"><?php echo e($sd['no_ktp'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['nama_ktp'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['lokasi_uji'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-600 whitespace-nowrap"><?php echo e(isset($sd['masa_berlaku']) ? \Carbon\Carbon::parse($sd['masa_berlaku'])->format('d M Y') : '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['penguji'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['status_uji'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['no_uji'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['nama_rekening'] ?? $sd['nama_pemilik'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-700"><?php echo e($sd['nama_bank'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 font-mono text-gray-700"><?php echo e($sd['no_rekening'] ?? '-'); ?></td>
                                                                
                                                                
                                                                <td class="px-4 py-2 text-center">
                                                                    <?php if(!empty($kirLampiran)): ?>
                                                                        <div class="flex flex-col gap-0.5 items-center">
                                                                        <?php $__currentLoopData = $kirLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $klf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <?php
                                                                                $klfUrl = $klf['public_url'] ?? (isset($klf['path']) ? asset($klf['path']) : null);
                                                                                $klfExt = strtolower(pathinfo($klf['original_name'] ?? '', PATHINFO_EXTENSION));
                                                                                $klfIcon = in_array($klfExt, ['jpg','jpeg','png','gif']) ? 'fa-image text-blue-400'
                                                                                    : ($klfExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                            ?>
                                                                            <?php if($klfUrl): ?>
                                                                                <a href="<?php echo e($klfUrl); ?>" target="_blank"
                                                                                    class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline truncate max-w-[140px]"
                                                                                    title="<?php echo e($klf['original_name'] ?? ''); ?>">
                                                                                    <i class="fa <?php echo e($klfIcon); ?> text-[10px]"></i>
                                                                                    <span class="truncate"><?php echo e($klf['original_name'] ?? 'file'); ?></span>
                                                                                </a>
                                                                            <?php endif; ?>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300 text-[10px]">—</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                
                                                                <td class="px-4 py-2 text-right font-bold text-emerald-600">Rp <?php echo e(number_format($sd['biaya']??$d->nominal??0,0,',','.')); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                    <?php elseif($d->source_type === 'stnk'): ?>
                                                    <div class="px-4 py-3 grid grid-cols-2 md:grid-cols-4 gap-3">
                                                        <?php if(isset($sd['tahun_stnk'])): ?><div><p class="text-[10px] text-gray-400 uppercase">Tahun STNK</p><p class="text-xs font-semibold text-gray-700"><?php echo e($sd['tahun_stnk']); ?></p></div><?php endif; ?>
                                                        <?php if(isset($sd['tanggal_stnk'])): ?><div><p class="text-[10px] text-gray-400 uppercase">Tgl STNK</p><p class="text-xs text-gray-700"><?php echo e(\Carbon\Carbon::parse($sd['tanggal_stnk'])->format('d M Y')); ?></p></div><?php endif; ?>
                                                        <div><p class="text-[10px] text-gray-400 uppercase">Biaya</p><p class="text-xs font-bold text-emerald-600">Rp <?php echo e(number_format($sd['biaya']??$d->nominal??0,0,',','.')); ?></p></div>
                                                    </div>
                                                    <?php
                                                        $stnkLampiran = $sd['temp_files']['attachments'] ?? [];
                                                        if (empty($stnkLampiran)) {
                                                            $stnkExistingId = $sd['existing_record_id'] ?? null;
                                                            if ($stnkExistingId) {
                                                                foreach (\App\Models\Attachment::where('relation_type','stnk')->where('relation_id',$stnkExistingId)->get() as $att) {
                                                                    $stnkLampiran[] = ['original_name'=>$att->file_name,'public_url'=>asset($att->file_path)];
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                    <?php if(!empty($stnkLampiran)): ?>
                                                    <div class="px-4 pb-3 flex flex-wrap gap-2 border-t border-indigo-100 pt-2">
                                                        <p class="w-full text-[10px] font-semibold text-gray-400 uppercase mb-0.5"><i class="fa fa-paperclip mr-1"></i>Lampiran</p>
                                                        <?php $__currentLoopData = $stnkLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php $slfUrl = $slf['public_url'] ?? (isset($slf['path']) ? asset($slf['path']) : null); ?>
                                                            <?php if($slfUrl): ?><a href="<?php echo e($slfUrl); ?>" target="_blank" class="text-xs text-blue-600 hover:underline truncate max-w-[200px]" title="<?php echo e($slf['original_name']??''); ?>"><?php echo e($slf['original_name']??'file'); ?></a><?php endif; ?>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                    <?php endif; ?>
                                                    
                                                    <?php elseif(in_array($d->source_type, ['gps', 'gps_perpanjang'])): ?>
                                                    <?php
                                                        $gpsItems    = $sd['gps_items'] ?? [];
                                                        $itemDecMap  = collect($sd['item_decisions'] ?? [])->keyBy(fn($dec) => (int)($dec['idx'] ?? -1));
                                                        // Filter item sesuai tab: approved → tampil di Disetujui, rejected → Ditolak
                                                        // Jika belum ada keputusan, tampilkan semua
                                                        if ($itemDecMap->isNotEmpty()) {
                                                            if (in_array($tab ?? '', ['Disetujui'])) {
                                                                $filteredGpsItems = collect($gpsItems)
                                                                    ->filter(fn($g, $i) => ($itemDecMap[(int)$i]['action'] ?? '') === 'approved')
                                                                    ->all();
                                                            } elseif (in_array($tab ?? '', ['Ditolak'])) {
                                                                $filteredGpsItems = collect($gpsItems)
                                                                    ->filter(fn($g, $i) => ($itemDecMap[(int)$i]['action'] ?? '') !== 'approved' && $itemDecMap->has((int)$i))
                                                                    ->all();
                                                            } else {
                                                                // Tab Diajukan/Pending: hanya tampilkan item yang BELUM diputuskan
                                                                // Item yang sudah approved di item_decisions tidak boleh muncul di sini
                                                                $filteredGpsItems = collect($gpsItems)
                                                                    ->filter(fn($g, $i) => ($itemDecMap[(int)$i]['action'] ?? '') !== 'approved')
                                                                    ->all();
                                                            }
                                                        } else {
                                                            $filteredGpsItems = $gpsItems;
                                                        }
                                                        $totalFiltered = collect($filteredGpsItems)->sum(fn($g) => $g['biaya_sewa'] ?? 0);
                                                    ?>
                                                    
                                                    <div class="px-4 py-3 bg-green-50/50 border-b border-green-100 text-xs">
                                                        <div class="flex items-center gap-6">
                                                            <div>
                                                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>
                                                                <p class="font-semibold text-gray-800"><?php echo e($kend ? $kend->nopol . ' — ' . $kend->merk : '-'); ?></p>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tanggal Pembayaran</p>
                                                                <p class="text-gray-700"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : '-'); ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php if(count($filteredGpsItems) > 0): ?>
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-green-50/60 border-y border-green-100">
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">#</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">PR Number</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Type GPS</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Tgl Bayar</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Berlaku s/d</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Pemilik Rekening</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Nama Bank</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">No. Rekening</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Lampiran</th>
                                                                <th class="text-right px-4 py-2 font-semibold text-gray-500">Biaya Sewa</th>
                                                                <?php if($itemDecMap->isNotEmpty()): ?>
                                                                    <th class="text-center px-4 py-2 font-semibold text-gray-500">Status</th>
                                                                <?php endif; ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php $__currentLoopData = $filteredGpsItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gi => $gitem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php
                                                                $gps     = isset($gitem['gps_id']) ? \App\Models\Gps::find($gitem['gps_id']) : null;
                                                                $itemDec = $itemDecMap[$gi] ?? null;
                                                            ?>
                                                            <tr class="border-t border-gray-50 <?php echo e(($loop->index ?? 0)%2===0 ? 'bg-white' : 'bg-gray-50/40'); ?>">
                                                                <td class="px-4 py-2 text-gray-400"><?php echo e($loop->iteration); ?></td>
                                                                <td class="px-4 py-2">
                                                                    <?php $_gpsPrNum = $sd['item_pr_numbers'][$gi] ?? $d->no_pr; ?>
                                                                    <span class="font-mono text-[11px] bg-purple-50 text-purple-700 px-2 py-0.5 rounded border border-purple-100"><?php echo e($_gpsPrNum); ?></span>
                                                                </td>
                                                                <td class="px-4 py-2 font-medium text-gray-700">
                                                                    <?php if($gps): ?>
                                                                        <span class="font-semibold"><?php echo e($gps->nama_gps ?? '-'); ?></span>
                                                                        <span class="text-gray-400 ml-1">(<?php echo e($gitem['type'] ?? '-'); ?>)</span>
                                                                    <?php else: ?>
                                                                        <?php echo e($gitem['type'] ?? '-'); ?>

                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="px-4 py-2 text-gray-600">
                                                                    <?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : '-'); ?>

                                                                </td>
                                                                <td class="px-4 py-2 text-gray-600">
                                                                    <?php echo e(isset($sd['tanggal_habis']) ? \Carbon\Carbon::parse($sd['tanggal_habis'])->format('d M Y') : '-'); ?>

                                                                </td>
                                                                <td class="px-4 py-2 text-gray-600"><?php echo e($gitem['nama_pemilik'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-600"><?php echo e($gitem['nama_bank'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 font-mono text-gray-600"><?php echo e($gitem['no_rekening'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2">
                                                                    <?php
                                                                        $gpsLamp = $sd['temp_files']['gps_items'][$gi]['lampiran'] ?? [];
                                                                    ?>
                                                                    <?php if(!empty($gpsLamp)): ?>
                                                                        <div class="flex flex-col gap-0.5">
                                                                        <?php $__currentLoopData = $gpsLamp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <?php $gfUrl = isset($gf['path']) ? asset($gf['path']) : null; ?>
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
                                                                <td class="px-4 py-2 text-right font-semibold <?php echo e(in_array($tab ?? '', ['Ditolak']) ? 'text-red-500' : 'text-emerald-600'); ?>">
                                                                    Rp <?php echo e(number_format($gitem['biaya_sewa'] ?? 0, 0, ',', '.')); ?>

                                                                </td>
                                                                <?php if($itemDecMap->isNotEmpty()): ?>
                                                                    <td class="px-4 py-2 text-center">
                                                                        <?php if($itemDec && $itemDec['action'] === 'approved'): ?>
                                                                            <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700">
                                                                                <i class="fa fa-check text-[8px]"></i> Disetujui
                                                                            </span>
                                                                        <?php elseif($itemDec): ?>
                                                                            <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700">
                                                                                <i class="fa fa-times text-[8px]"></i> Ditolak
                                                                            </span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                <?php endif; ?>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            <tr class="border-t-2 border-gray-200 bg-gray-50">
                                                                <td colspan="<?php echo e($itemDecMap->isNotEmpty() ? 8 : 7); ?>" class="px-4 py-2 text-right text-xs font-semibold text-gray-500">Total</td>
                                                                <td class="px-4 py-2 text-right text-sm font-bold <?php echo e(in_array($tab ?? '', ['Ditolak']) ? 'text-red-500' : 'text-emerald-600'); ?>">
                                                                    Rp <?php echo e(number_format($totalFiltered, 0, ',', '.')); ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <?php else: ?>
                                                    <div class="px-4 py-3 grid grid-cols-2 gap-3">
                                                        <div><p class="text-[10px] text-gray-400 uppercase">Alasan</p><p class="text-xs text-gray-600"><?php echo e($d->alasan_permintaan ?: '-'); ?></p></div>
                                                        <div><p class="text-[10px] text-gray-400 uppercase">Total</p><p class="text-xs font-bold text-emerald-600">Rp <?php echo e(number_format($d->nominal??0,0,',','.')); ?></p></div>
                                                    </div>
                                                    <?php endif; ?>
                                                    
                                                    <?php elseif($d->source_type === 'service_part'): ?>
                                                    <?php
                                                        $spKendaraan = isset($sd['kendaraan_id']) ? \App\Models\Kendaraan::find($sd['kendaraan_id']) : null;
                                                        $spParts    = $sd['parts'] ?? [];
                                                        $spDecMap   = collect($sd['item_decisions'] ?? [])->keyBy(fn($dec) => (int)($dec['idx'] ?? -1));
                                                        if ($spDecMap->isNotEmpty()) {
                                                            if (in_array($tab ?? '', ['Disetujui'])) {
                                                                $filteredParts = collect($spParts)->filter(fn($p, $i) => ($spDecMap[(int)$i]['action'] ?? '') === 'approved')->values()->all();
                                                            } elseif (in_array($tab ?? '', ['Ditolak'])) {
                                                                $filteredParts = collect($spParts)->filter(fn($p, $i) => ($spDecMap[(int)$i]['action'] ?? '') !== 'approved' && $spDecMap->has((int)$i))->values()->all();
                                                            } else {
                                                                $filteredParts = $spParts;
                                                            }
                                                        } else {
                                                            $filteredParts = $spParts;
                                                        }
                                                        $spTotal = collect($filteredParts)->sum(fn($p) => $p['biaya'] ?? 0);
                                                    ?>
                                                    
                                                    <div class="px-4 py-3 bg-orange-50/40 border-b border-orange-100 text-xs">
                                                        <div class="flex items-center gap-6">
                                                            <div>
                                                                <p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Kendaraan</p>
                                                                <p class="font-semibold text-gray-800"><?php echo e($spKendaraan ? $spKendaraan->nopol . ' — ' . $spKendaraan->merk : '-'); ?></p>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Tanggal Pembayaran</p>
                                                                <p class="text-gray-700"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : (isset($sd['tanggal_service']) ? \Carbon\Carbon::parse($sd['tanggal_service'])->format('d M Y') : '-')); ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php if(count($filteredParts) > 0): ?>
                                                    <table class="w-full text-xs">
                                                        <thead>
                                                            <tr class="bg-orange-50/60 border-y border-orange-100">
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">#</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">PR Number</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Nama Part</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Kategori</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Kondisi</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Service</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Keterangan Limit</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Bank</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">No. Rekening</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Pemilik Rekening</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Lampiran</th>
                                                                <th class="text-left px-4 py-2 font-semibold text-gray-500">Bukti</th>
                                                                <th class="text-right px-4 py-2 font-semibold text-gray-500">Biaya</th>
                                                                <?php if($spDecMap->isNotEmpty()): ?>
                                                                    <th class="text-center px-4 py-2 font-semibold text-gray-500">Status</th>
                                                                <?php endif; ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
                                                            // Akumulasi biaya per kategori dalam satu Pembayaran ini
                                                            // untuk menghitung sisa limit kumulatif yang benar per item
                                                            $pembBatchBiayaPerCategory = [];
                                                        ?>
                                                        <?php $__currentLoopData = $filteredParts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spi => $spart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php
                                                                $spCat   = isset($spart['category_id']) ? \App\Models\ServiceCategory::find($spart['category_id']) : null;
                                                                $spCatNm = $spCat ? $spCat->nama : ($spart['nama_category_baru'] ?? '-');
                                                                $spDec   = $spDecMap[$spi] ?? null;
                                                                // Lampiran: file dari input part (temp_files)
                                                                $spLampiran = $sd['temp_files']['parts'][$spi]['bukti'] ?? [];
                                                                // Bukti: file yang diupload saat approve di halaman pembayaran
                                                                $spBukti = isset($spart['bukti_bayar_admin']) && $spart['bukti_bayar_admin']
                                                                    ? [$spart['bukti_bayar_admin']]
                                                                    : [];
                                                            ?>
                                                            <tr class="border-t border-gray-50 <?php echo e(($spi%2===0)?'bg-white':'bg-gray-50/40'); ?>">
                                                                <td class="px-4 py-2 text-gray-400"><?php echo e($spi + 1); ?></td>
                                                                <td class="px-4 py-2">
                                                                    <?php $_spPrNum = $sd['item_pr_numbers'][$spi] ?? $d->no_pr; ?>
                                                                    <span class="font-mono text-[11px] bg-purple-50 text-purple-700 px-2 py-0.5 rounded border border-purple-100"><?php echo e($_spPrNum); ?></span>
                                                                </td>
                                                                <td class="px-4 py-2 font-medium text-gray-700">
                                                                    <?php echo e($spart['nama_part'] ?? '-'); ?>

                                                                    <?php if(!empty($spart['part_number']) && $spart['part_number'] !== '-'): ?>
                                                                        <span class="text-gray-400 text-[10px] font-mono ml-1">(<?php echo e($spart['part_number']); ?>)</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="px-4 py-2">
                                                                    <span class="bg-orange-100 text-orange-700 px-1.5 py-0.5 rounded text-[10px] font-semibold"><?php echo e($spCatNm); ?></span>
                                                                </td>
                                                                <td class="px-4 py-2 text-gray-600"><?php echo e($spart['kondisi'] ?? '-'); ?></td>
                                                                
                                                                <?php $snap = $spart['limit_snapshot'] ?? null; ?>
                                                                <td class="px-4 py-2">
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
                                                                <td class="px-4 py-2 text-gray-500">
                                                                    <?php if(!empty($snap)): ?>
                                                                        <?php
                                                                            // Gunakan nilai dari snapshot yang tersimpan — sudah diperbaiki via
                                                                            // command limit:refresh-snapshot. Live recalculate dihapus karena
                                                                            // part dari pembayaran Diajukan bisa sudah masuk DB via jalur lain
                                                                            // sehingga kumulatif double-count dan hasilnya tidak akurat.
                                                                            $ketBiayaLewatLive = $snap['biaya_lewat'] ?? false;
                                                                            $ketBiayaSamaLive  = $snap['biaya_sama']  ?? false;

                                                                            // Render per dimensi secara terurut: Biaya → Jangka Waktu → KM
                                                                            $ketDimensi = [];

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
                                                                                if ($ketBiayaLewatLive) {
                                                                                    $ketDimensi[] = ['label' => 'Sudah melebihi limit biaya', 'color' => 'bg-red-100 text-red-700'];
                                                                                } elseif ($ketBiayaSamaLive) {
                                                                                    $ketDimensi[] = ['label' => 'Sudah mencapai batas limit biaya', 'color' => 'bg-yellow-100 text-yellow-700'];
                                                                                } else {
                                                                                    // Hitung biaya item sebelumnya sekategori dalam Pembayaran ini
                                                                                    $pembCatIdBiaya      = (int) ($spart['category_id'] ?? 0);
                                                                                    $pembBatchExtraBiaya = $pembCatIdBiaya ? (int) ($pembBatchBiayaPerCategory[$pembCatIdBiaya] ?? 0) : 0;

                                                                                    $sisaBiayaLabel = '';
                                                                                    // Prioritas 1: parse dari keterangan_limit yang sudah benar (data baru via Task 1)
                                                                                    $ketLimitStr    = $spart['keterangan_limit'] ?? '';
                                                                                    if (preg_match('/Belum mencapai limit biaya\s*(\([^)]+\))/i', $ketLimitStr, $m)) {
                                                                                        $sisaBiayaLabel = ' ' . $m[1];
                                                                                    } elseif (isset($snap['sisa_limit_biaya'])) {
                                                                                        // Fallback: sisa_limit_biaya dari snapshot (Task 1 sudah benar untuk data baru)
                                                                                        // Untuk data lama, kurangi manual dengan batch extra
                                                                                        $sisaSetelah = (int) $snap['sisa_limit_biaya'] - $pembBatchExtraBiaya;
                                                                                        if ($sisaSetelah >= 0) {
                                                                                            $sisaBiayaLabel = ' (sisa Rp ' . number_format($sisaSetelah, 0, ',', '.') . ')';
                                                                                        }
                                                                                    }
                                                                                    $ketDimensi[] = ['label' => 'Belum mencapai limit biaya' . $sisaBiayaLabel, 'color' => 'bg-green-100 text-green-700'];
                                                                                }
                                                                            }

                                                                            // 2. Jangka Waktu - HANYA TAMPIL JIKA ADA LIMIT LAIN
                                                                            $hasOtherLimit = !empty($snap['limit_biaya']) || !empty($snap['limit_km_target']) || !empty($snap['limit_jumlah']);
                                                                            if (!empty($snap['limit_interval_label']) && $hasOtherLimit) {
                                                                                if (!empty($snap['tanggal_lewat'])) {
                                                                                    $ketDimensi[] = ['label' => 'Sudah melebihi batas limit jangka waktu', 'color' => 'bg-red-100 text-red-700'];
                                                                                } elseif (!empty($snap['tanggal_sama'])) {
                                                                                    $ketDimensi[] = ['label' => 'Sudah mencapai batas limit jangka waktu', 'color' => 'bg-yellow-100 text-yellow-700'];
                                                                                } else {
                                                                                    $sisaWaktuLabel = '';
                                                                                    if (!empty($snap['tgl_limit_interval'])) {
                                                                                        $hariSisa = (int) \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($snap['tgl_limit_interval'])->startOfDay(), false);
                                                                                        if ($hariSisa > 0) $sisaWaktuLabel = ' (' . $fmtSisaWaktu($hariSisa) . ')';
                                                                                    }
                                                                                    $ketDimensi[] = ['label' => 'Belum mencapai limit jangka waktu' . $sisaWaktuLabel, 'color' => 'bg-green-100 text-green-700'];
                                                                                }
                                                                            }

                                                                            // 3. KM
                                                                            if (!empty($snap['limit_km_target'])) {
                                                                                if (!empty($snap['km_lewat'])) {
                                                                                    $ketDimensi[] = ['label' => 'Sudah melebihi batas limit KM', 'color' => 'bg-red-100 text-red-700'];
                                                                                } elseif (!empty($snap['km_sama'])) {
                                                                                    $ketDimensi[] = ['label' => 'Sudah mencapai batas limit KM', 'color' => 'bg-yellow-100 text-yellow-700'];
                                                                                } else {
                                                                                    $sisaKmLabel = isset($snap['sisa_limit_km']) ? ' (sisa ' . number_format($snap['sisa_limit_km'], 0, ',', '.') . ' km)' : '';
                                                                                    $ketDimensi[] = ['label' => 'Belum mencapai batas limit KM' . $sisaKmLabel, 'color' => 'bg-green-100 text-green-700'];
                                                                                }
                                                                            }

                                                                            // 4. Jumlah pasang
                                                                            if (!empty($snap['limit_jumlah'])) {
                                                                                if (!empty($snap['jumlah_lewat'])) {
                                                                                    $ketDimensi[] = ['label' => 'Sudah melebihi batas pemasangan part', 'color' => 'bg-red-100 text-red-700'];
                                                                                } elseif (!empty($snap['jumlah_sama'])) {
                                                                                    $ketDimensi[] = ['label' => 'Sudah mencapai batas pemasangan part', 'color' => 'bg-yellow-100 text-yellow-700'];
                                                                                } else {
                                                                                    $sisaPasangLabel = isset($snap['sisa_pasang']) ? ' (sisa ' . $snap['sisa_pasang'] . ' pcs)' : '';
                                                                                    $ketDimensi[] = ['label' => 'Belum mencapai batas pemasangan part' . $sisaPasangLabel, 'color' => 'bg-green-100 text-green-700'];
                                                                                }
                                                                            }

                                                                            // Jika tidak ada dimensi limit sama sekali, tampilkan "-"
                                                                            // (tidak menampilkan apapun jika tidak ada limit yang dikonfigurasi)
                                                                        ?>
                                                                        <?php if(!empty($ketDimensi)): ?>
                                                                        <div class="flex flex-col gap-0.5">
                                                                            <?php $__currentLoopData = $ketDimensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium <?php echo e($dim['color']); ?>"><?php echo e($dim['label']); ?></span>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                        <?php else: ?>
                                                                            <span class="text-gray-300">—</span>
                                                                        <?php endif; ?>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300">—</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="px-4 py-2 text-gray-600"><?php echo e($spart['nama_rekening'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 text-gray-600"><?php echo e($spart['nama_bank'] ?? '-'); ?></td>
                                                                <td class="px-4 py-2 font-mono text-gray-600"><?php echo e($spart['no_rekening'] ?? '-'); ?></td>

                                                                
                                                                <td class="px-4 py-2">
                                                                    <?php if(count($spLampiran) > 0): ?>
                                                                        <div class="flex flex-col gap-1">
                                                                            <?php $__currentLoopData = $spLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <?php
                                                                                    $bPath = $bf['path'] ?? '';
                                                                                    $bName = $bf['original_name'] ?? basename($bPath);
                                                                                    $bUrl  = asset('storage/' . $bPath);
                                                                                ?>
                                                                                <a href="<?php echo e($bUrl); ?>" target="_blank"
                                                                                    class="text-blue-500 hover:text-blue-700 hover:underline text-[11px] truncate max-w-[150px]"
                                                                                    title="<?php echo e($bName); ?>"><?php echo e($bName); ?></a>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300 text-[10px]">—</span>
                                                                    <?php endif; ?>
                                                                </td>

                                                                
                                                                <td class="px-4 py-2">
                                                                    <?php if(!empty($spBukti)): ?>
                                                                        <?php
                                                                            $buktiVal = $spBukti[0];
                                                                            if (is_array($buktiVal)) {
                                                                                $bPath = $buktiVal['path'] ?? '';
                                                                                $bName = $buktiVal['original_name'] ?? basename($bPath);
                                                                                $bExt  = strtolower($buktiVal['extension'] ?? pathinfo($bPath, PATHINFO_EXTENSION));
                                                                                $bUrl  = asset('storage/' . $bPath);
                                                                            } else {
                                                                                $bPath = $buktiVal;
                                                                                $bName = basename($bPath);
                                                                                $bExt  = strtolower(pathinfo($bPath, PATHINFO_EXTENSION));
                                                                                $bUrl  = asset($bPath);
                                                                            }
                                                                            $bIcon = in_array($bExt, ['jpg','jpeg','png','gif','webp'])
                                                                                ? 'fa-image'
                                                                                : ($bExt === 'pdf' ? 'fa-file-pdf' : 'fa-paperclip');
                                                                        ?>
                                                                        <a href="<?php echo e($bUrl); ?>" target="_blank"
                                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded border border-green-200 bg-green-50 text-green-700 hover:bg-green-100 text-[10px]"
                                                                            title="<?php echo e($bName); ?>">
                                                                            <i class="fa <?php echo e($bIcon); ?> text-[9px]"></i>
                                                                            <?php echo e(Str::limit($bName, 20)); ?>

                                                                        </a>
                                                                    <?php else: ?>
                                                                        <span class="text-gray-300 text-[10px]">—</span>
                                                                    <?php endif; ?>
                                                                </td>

                                                                <td class="px-4 py-2 text-right font-semibold <?php echo e(in_array($tab ?? '', ['Ditolak']) ? 'text-red-500' : 'text-emerald-600'); ?>">
                                                                    Rp <?php echo e(number_format($spart['biaya'] ?? 0, 0, ',', '.')); ?>

                                                                </td>
                                                                <?php if($spDecMap->isNotEmpty()): ?>
                                                                    <td class="px-4 py-2 text-center">
                                                                        <?php if($spDec && $spDec['action'] === 'approved'): ?>
                                                                            <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700"><i class="fa fa-check text-[8px]"></i> Disetujui</span>
                                                                        <?php elseif($spDec): ?>
                                                                            <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700"><i class="fa fa-times text-[8px]"></i> Ditolak</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                <?php endif; ?>
                                                            </tr>
                                                            <?php
                                                                // Akumulasikan biaya item ini untuk item berikutnya sekategori dalam batch yang sama
                                                                $pembCatIdAkum = (int) ($spart['category_id'] ?? 0);
                                                                if ($pembCatIdAkum) {
                                                                    $pembBatchBiayaPerCategory[$pembCatIdAkum] = ($pembBatchBiayaPerCategory[$pembCatIdAkum] ?? 0) + (int) ($spart['biaya'] ?? 0);
                                                                }
                                                            ?>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            <tr class="border-t-2 border-gray-200 bg-gray-50">
                                                                <td colspan="<?php echo e($spDecMap->isNotEmpty() ? 11 : 10); ?>" class="px-4 py-2 text-right text-xs font-semibold text-gray-500">Total</td>
                                                                <td class="px-4 py-2 text-right text-sm font-bold <?php echo e(in_array($tab ?? '', ['Ditolak']) ? 'text-red-500' : 'text-emerald-600'); ?>">
                                                                    Rp <?php echo e(number_format($spTotal, 0, ',', '.')); ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <?php else: ?>
                                                    <div class="px-4 py-3 text-xs text-gray-400 italic">Tidak ada part yang ditampilkan.</div>
                                                    <?php endif; ?>
                                                    
                                                    <?php elseif($d->source_type === 'service_asuransi'): ?>
                                                    <?php
                                                        $saAllKejadians = $sd['kejadians'] ?? [];
                                                        $saKeterangan = $sd['keterangan'] ?? $d->keterangan ?? null;
                                                        $saKend  = isset($sd['kendaraan_id']) ? \App\Models\Kendaraan::find($sd['kendaraan_id']) : null;
                                                        $saDecMap = collect($sd['item_decisions'] ?? [])->keyBy(fn($dec) => (int)($dec['idx'] ?? -1));

                                                        // Filter kejadian berdasarkan tab aktif — identik dengan pola service_part
                                                        // PENTING: jangan pakai ->values() agar original index dipertahankan
                                                        // sehingga lookup $saDecMap[$i] tetap akurat
                                                        if ($saDecMap->isNotEmpty()) {
                                                            if (in_array($tab ?? '', ['Disetujui'])) {
                                                                $saKejadians = collect($saAllKejadians)->filter(fn($k, $i) => ($saDecMap[(int)$i]['action'] ?? '') === 'approved')->all();
                                                            } elseif (in_array($tab ?? '', ['Ditolak'])) {
                                                                $saKejadians = collect($saAllKejadians)->filter(fn($k, $i) => ($saDecMap[(int)$i]['action'] ?? '') !== 'approved' && $saDecMap->has((int)$i))->all();
                                                            } elseif (in_array($tab ?? '', ['Diajukan'])) {
                                                                // Tab Diajukan PR partial: hanya kejadian yang belum diputuskan
                                                                $saKejadians = collect($saAllKejadians)->filter(fn($k, $i) => !$saDecMap->has((int)$i))->all();
                                                            } else {
                                                                $saKejadians = $saAllKejadians;
                                                            }
                                                        } else {
                                                            $saKejadians = $saAllKejadians;
                                                        }
                                                        $saTotal = collect($saKejadians)->sum(fn($k) => $k['biaya'] ?? 0);
                                                    ?>
                                                    <div class="px-4 py-3">
                                                        
                                                        <div class="flex items-center gap-6 mb-3 text-xs">
                                                            <div>
                                                                <p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Kendaraan</p>
                                                                <p class="font-semibold text-gray-800"><?php echo e($saKend ? $saKend->nopol . ' — ' . $saKend->merk : '-'); ?></p>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Tanggal Pembayaran</p>
                                                                <p class="text-gray-700"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : (isset($sd['tanggal_service']) ? \Carbon\Carbon::parse($sd['tanggal_service'])->format('d M Y') : '-')); ?></p>
                                                            </div>
                                                        </div>

                                                        
                                                        <?php
                                                            $saLampiran = [];
                                                            foreach (($saAllKejadians) as $kjIdx => $kj) {
                                                                foreach (($kj['lampiran'] ?? []) as $lf) {
                                                                    $saLampiran[] = array_merge($lf, ['_label' => $kj['nama_kejadian'] ?? '#'.($kjIdx+1)]);
                                                                }
                                                            }
                                                            foreach (($sd['temp_files']['attachments'] ?? []) as $af) {
                                                                $saLampiran[] = $af;
                                                            }
                                                        ?>
                                                        <?php if(!empty($saLampiran)): ?>
                                                        <div class="mb-3 flex flex-wrap gap-1.5">
                                                            <?php $__currentLoopData = $saLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php
                                                                    $lfPath = $lf['path'] ?? '';
                                                                    $lfName = $lf['original_name'] ?? basename($lfPath);
                                                                    $lfExt  = strtolower($lf['extension'] ?? pathinfo($lfPath, PATHINFO_EXTENSION));
                                                                    $lfIsImg = in_array($lfExt, ['jpg','jpeg','png','webp','gif']);
                                                                    $lfIcon  = $lfIsImg ? 'fa-image text-blue-400' : ($lfExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                    $lfUrl   = $lfPath ? asset($lfPath) : null;
                                                                ?>
                                                                <?php if($lfUrl): ?>
                                                                    <a href="<?php echo e($lfUrl); ?>" target="_blank"
                                                                        class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-medium bg-white border border-blue-200 text-blue-600 hover:bg-blue-50 rounded-lg"
                                                                        title="<?php echo e($lfName); ?>">
                                                                        <i class="fa <?php echo e($lfIcon); ?> text-[9px]"></i>
                                                                        <span class="truncate max-w-[140px]"><?php echo e(Str::limit($lfName, 20)); ?></span>
                                                                    </a>
                                                                <?php endif; ?>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                        <?php endif; ?>

                                                        
                                                        <?php
                                                            $saBukti = null;
                                                            $saApproval = $d->approvals->where('action','approved')->first();
                                                            if ($saApproval && !empty($saApproval->bukti_files)) {
                                                                $saBuktiFiles = is_array($saApproval->bukti_files) ? $saApproval->bukti_files : json_decode($saApproval->bukti_files, true);
                                                                $saBukti = $saBuktiFiles[0] ?? null;
                                                            }
                                                        ?>
                                                        <?php if($saBukti): ?>
                                                        <?php
                                                            $sbPath = $saBukti['path'] ?? '';
                                                            $sbName = $saBukti['original_name'] ?? basename($sbPath);
                                                            $sbUrl  = $sbPath ? asset($sbPath) : null;
                                                        ?>
                                                        <?php if($sbUrl): ?>
                                                        <div class="mb-3">
                                                            <p class="text-[10px] text-gray-400 uppercase font-semibold mb-1">Bukti Pembayaran</p>
                                                            <a href="<?php echo e($sbUrl); ?>" target="_blank"
                                                                class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100">
                                                                <i class="fa fa-paperclip text-[9px]"></i> <?php echo e(Str::limit($sbName, 25)); ?>

                                                            </a>
                                                        </div>
                                                        <?php endif; ?>
                                                        <?php endif; ?>

                                                        
                                                        <?php if(!empty($saKejadians)): ?>
                                                        <div class="rounded-xl border border-blue-100 overflow-hidden">
                                                            <table class="w-full text-xs">
                                                                <thead>
                                                                    <tr class="bg-blue-50 border-b border-blue-100">
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">#</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">PR Number</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Kejadian</th>
                                                                        <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                        <th class="text-right px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Biaya</th>
                                                                        <?php if($saDecMap->isNotEmpty()): ?>
                                                                            <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Bukti Bayar</th>
                                                                            <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Status</th>
                                                                        <?php endif; ?>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php $saKjCounter = 0; ?>
                                                                    <?php $__currentLoopData = $saKejadians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $saKjIdx => $saKj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <?php $saKjDec = $saDecMap[$saKjIdx] ?? null; $saKjCounter++; ?>
                                                                    <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50/40">
                                                                        <td class="px-3 py-2 text-gray-400"><?php echo e($saKjCounter); ?></td>
                                                                        <td class="px-3 py-2">
                                                                            <?php $_saPrNum = $sd['item_pr_numbers'][$saKjIdx] ?? $d->no_pr; ?>
                                                                            <span class="font-mono text-[11px] bg-purple-50 text-purple-700 px-2 py-0.5 rounded border border-purple-100"><?php echo e($_saPrNum); ?></span>
                                                                        </td>
                                                                        <td class="px-3 py-2 font-semibold text-gray-800"><?php echo e($saKj['nama_kejadian'] ?? '-'); ?></td>
                                                                        <td class="px-3 py-2 text-center">
                                                                            <?php $saKjLamp = $saKj['lampiran'] ?? []; ?>
                                                                            <?php if(!empty($saKjLamp)): ?>
                                                                                <div class="flex flex-wrap gap-0.5 justify-center">
                                                                                <?php $__currentLoopData = $saKjLamp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kjf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                    <?php
                                                                                        $kjfUrl  = isset($kjf['path']) ? asset($kjf['path']) : null;
                                                                                        $kjfExt  = strtolower($kjf['extension'] ?? pathinfo($kjf['path'] ?? '', PATHINFO_EXTENSION));
                                                                                        $kjfIcon = in_array($kjfExt, ['jpg','jpeg','png','gif']) ? 'fa-image text-blue-400' : ($kjfExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                                    ?>
                                                                                    <?php if($kjfUrl): ?>
                                                                                        <a href="<?php echo e($kjfUrl); ?>" target="_blank"
                                                                                            class="inline-flex items-center gap-0.5 text-[11px] text-blue-600 hover:underline truncate max-w-[120px]"
                                                                                            title="<?php echo e($kjf['original_name'] ?? ''); ?>">
                                                                                            <i class="fa <?php echo e($kjfIcon); ?> text-[9px]"></i>
                                                                                            <span class="truncate"><?php echo e(Str::limit($kjf['original_name'] ?? 'file', 16)); ?></span>
                                                                                        </a>
                                                                                    <?php endif; ?>
                                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                                </div>
                                                                            <?php else: ?>
                                                                                <span class="text-gray-300">—</span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td class="px-3 py-2 text-right font-bold <?php echo e(($saKjDec && ($saKjDec['action'] ?? '') === 'rejected') ? 'text-red-500' : 'text-emerald-600'); ?>">Rp <?php echo e(number_format($saKj['biaya'] ?? 0, 0, ',', '.')); ?></td>
                                                                        <?php if($saDecMap->isNotEmpty()): ?>
                                                                            
                                                                            <td class="px-3 py-2 text-center">
                                                                                <?php
                                                                                    $saKjBukti = $saKjDec['bukti'] ?? null;
                                                                                    $saKjBuktiUrl = null;
                                                                                    $saKjBuktiName = null;
                                                                                    $saKjBuktiExt = null;
                                                                                    if ($saKjBukti && isset($saKjBukti['path'])) {
                                                                                        $saKjBuktiUrl  = asset($saKjBukti['path']);
                                                                                        $saKjBuktiName = $saKjBukti['original_name'] ?? basename($saKjBukti['path']);
                                                                                        $saKjBuktiExt  = strtolower(pathinfo($saKjBukti['path'], PATHINFO_EXTENSION));
                                                                                    }
                                                                                ?>
                                                                                <?php if($saKjBuktiUrl): ?>
                                                                                    <?php
                                                                                        $bkIcon = in_array($saKjBuktiExt, ['jpg','jpeg','png','gif','webp'])
                                                                                            ? 'fa-image text-blue-400'
                                                                                            : ($saKjBuktiExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                                    ?>
                                                                                    <a href="<?php echo e($saKjBuktiUrl); ?>" target="_blank"
                                                                                        class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg hover:bg-emerald-100 transition-colors"
                                                                                        title="<?php echo e($saKjBuktiName); ?>">
                                                                                        <i class="fa <?php echo e($bkIcon); ?> text-[9px]"></i>
                                                                                        <span class="truncate max-w-[90px]"><?php echo e(Str::limit($saKjBuktiName, 14)); ?></span>
                                                                                    </a>
                                                                                <?php else: ?>
                                                                                    <span class="text-gray-300 text-[10px]">—</span>
                                                                                <?php endif; ?>
                                                                            </td>
                                                                            
                                                                            <td class="px-3 py-2 text-center">
                                                                                <?php if($saKjDec && ($saKjDec['action'] ?? '') === 'approved'): ?>
                                                                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700">
                                                                                        <i class="fa fa-check text-[8px]"></i> Disetujui
                                                                                    </span>
                                                                                <?php elseif($saKjDec): ?>
                                                                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700"
                                                                                        title="<?php echo e($saKjDec['catatan'] ?? ''); ?>">
                                                                                        <i class="fa fa-times text-[8px]"></i> Ditolak
                                                                                    </span>
                                                                                    <?php if(!empty($saKjDec['catatan'])): ?>
                                                                                        <p class="text-[9px] text-red-400 mt-0.5 truncate max-w-[100px]" title="<?php echo e($saKjDec['catatan']); ?>"><?php echo e(Str::limit($saKjDec['catatan'], 20)); ?></p>
                                                                                    <?php endif; ?>
                                                                                <?php else: ?>
                                                                                    <span class="text-gray-300 text-[10px]">—</span>
                                                                                <?php endif; ?>
                                                                            </td>
                                                                        <?php endif; ?>
                                                                    </tr>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    <tr class="border-t-2 border-blue-200 bg-blue-50/50">
                                                                        <td colspan="<?php echo e($saDecMap->isNotEmpty() ? 5 : 3); ?>" class="px-3 py-2 text-right text-xs font-semibold text-gray-600">Total</td>
                                                                        <td class="px-3 py-2 text-right text-sm font-bold <?php echo e(in_array($tab ?? '', ['Ditolak']) ? 'text-red-500' : 'text-emerald-600'); ?>">Rp <?php echo e(number_format($saTotal, 0, ',', '.')); ?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    
                                                    <?php elseif($d->source_type === 'service_incident'): ?>
                                                    <?php
                                                        $siAllParts   = $sd['parts'] ?? [];
                                                        $siKeterangan = $sd['keterangan'] ?? $d->keterangan ?? null;
                                                        $siKend       = isset($sd['kendaraan_id']) ? \App\Models\Kendaraan::find($sd['kendaraan_id']) : null;
                                                        $siDecMap     = collect($sd['item_decisions'] ?? [])->keyBy(fn($dec) => (int)($dec['idx'] ?? -1));

                                                        // Filter parts per tab aktif (sama dengan service_part)
                                                        if ($siDecMap->isNotEmpty()) {
                                                            if (in_array($tab ?? '', ['Disetujui'])) {
                                                                $siParts = collect($siAllParts)->filter(fn($p, $i) => ($siDecMap[(int)$i]['action'] ?? '') === 'approved')->all();
                                                            } elseif (in_array($tab ?? '', ['Ditolak'])) {
                                                                $siParts = collect($siAllParts)->filter(fn($p, $i) => ($siDecMap[(int)$i]['action'] ?? '') === 'rejected')->all();
                                                            } elseif (in_array($tab ?? '', ['Diajukan', 'Pending'])) {
                                                                // Hanya item yang belum diputuskan (pending / resubmit)
                                                                $siParts = collect($siAllParts)->filter(fn($p, $i) => !$siDecMap->has((int)$i))->all();
                                                            } else {
                                                                $siParts = $siAllParts;
                                                            }
                                                        } else {
                                                            $siParts = $siAllParts;
                                                        }
                                                        $siTotal = collect($siParts)->sum(fn($p) => $p['biaya'] ?? 0);
                                                    ?>
                                                    <div class="px-4 py-3">
                                                        
                                                        <div class="flex items-center gap-6 mb-3 text-xs">
                                                            <div>
                                                                <p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Kendaraan</p>
                                                                <p class="font-semibold text-gray-800"><?php echo e($siKend ? $siKend->nopol . ' — ' . $siKend->merk : '-'); ?></p>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Tanggal Pembayaran</p>
                                                                <p class="text-gray-700"><?php echo e(isset($sd['tanggal_bayar']) ? \Carbon\Carbon::parse($sd['tanggal_bayar'])->format('d M Y') : (isset($sd['tanggal_service']) ? \Carbon\Carbon::parse($sd['tanggal_service'])->format('d M Y') : '-')); ?></p>
                                                            </div>
                                                        </div>

                                                        
                                                        <?php if(!empty($sd['keluhan'])): ?>
                                                        <div class="mb-3 pb-3 border-b border-red-100">
                                                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Keluhan</p>
                                                            <p class="text-gray-700 text-sm"><?php echo e($sd['keluhan']); ?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        
                                                        <?php if(!empty($siParts)): ?>
                                                        <div class="rounded-xl border border-red-100 overflow-hidden">
                                                            <table class="w-full text-xs">
                                                                <thead>
                                                                    <tr class="bg-red-50 border-b border-red-100">
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">#</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">PR Number</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Part</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Posisi</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Serial Number</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Kategori</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Supplier</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Pemilik Rekening</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Nama Bank</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">No. Rekening</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Lampiran</th>
                                                                        <th class="text-left px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Bukti</th>
                                                                        <th class="text-right px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Biaya</th>
                                                                        <?php if($siDecMap->isNotEmpty()): ?>
                                                                            <th class="text-center px-3 py-2 text-[10px] font-semibold text-gray-500 uppercase">Status</th>
                                                                        <?php endif; ?>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php $__currentLoopData = $siParts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siPIdx => $siPart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <?php
                                                                        $siCat = isset($siPart['category_id']) ? \App\Models\ServiceCategory::find($siPart['category_id']) : null;
                                                                        // Lampiran: file yang diupload saat buat service incident
                                                                        $siPartLampiran = $sd['temp_files']['parts'][$siPIdx]['bukti'] ?? [];
                                                                        // Bukti bayar admin: diupload saat approve
                                                                        $siPartBukti = isset($siPart['bukti_bayar_admin']) && $siPart['bukti_bayar_admin']
                                                                            ? (is_array($siPart['bukti_bayar_admin']) ? $siPart['bukti_bayar_admin'] : [$siPart['bukti_bayar_admin']])
                                                                            : [];
                                                                        $siPartDec = $siDecMap->get((int)$siPIdx);
                                                                    ?>
                                                                    <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-50/40">
                                                                        <td class="px-3 py-2 text-gray-400"><?php echo e($siPIdx + 1); ?></td>
                                                                        <td class="px-3 py-2">
                                                                            <?php $_siPrNum = $sd['item_pr_numbers'][$siPIdx] ?? $d->no_pr; ?>
                                                                            <span class="font-mono text-[11px] bg-purple-50 text-purple-700 px-2 py-0.5 rounded border border-purple-100"><?php echo e($_siPrNum); ?></span>
                                                                        </td>
                                                                        <td class="px-3 py-2 font-semibold text-gray-800"><?php echo e($siPart['nama_part'] ?? '-'); ?></td>

                                                                        
                                                                        <td class="px-3 py-2 text-gray-600"><?php echo e($siPart['posisi'] ?? '-'); ?></td>

                                                                        
                                                                        <td class="px-3 py-2">
                                                                            <?php if(!empty($siPart['serial_number'])): ?>
                                                                                <span class="font-mono text-[11px] text-gray-700"><?php echo e($siPart['serial_number']); ?></span>
                                                                            <?php else: ?>
                                                                                <span class="text-gray-300 text-[10px]">—</span>
                                                                            <?php endif; ?>
                                                                        </td>

                                                                        <td class="px-3 py-2">
                                                                            <?php if($siCat): ?>
                                                                                <span class="bg-red-100 text-red-700 px-1.5 py-0.5 rounded text-[10px] font-semibold"><?php echo e($siCat->nama); ?></span>
                                                                            <?php elseif(!empty($siPart['category_nama'])): ?>
                                                                                <span class="bg-red-100 text-red-700 px-1.5 py-0.5 rounded text-[10px] font-semibold"><?php echo e($siPart['category_nama']); ?></span>
                                                                            <?php else: ?>
                                                                                <span class="text-gray-400">—</span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td class="px-3 py-2 text-gray-600">
                                                                            <?php
                                                                                $siSupplier = isset($siPart['supplier_id']) ? \App\Models\Supplier::find($siPart['supplier_id']) : null;
                                                                            ?>
                                                                            <?php echo e($siSupplier?->nama_supplier ?? '-'); ?>

                                                                        </td>
                                                                        <td class="px-3 py-2 text-gray-600"><?php echo e($siPart['nama_rekening'] ?? $siPart['nama_pemilik'] ?? '-'); ?></td>
                                                                        <td class="px-3 py-2 text-gray-600"><?php echo e($siPart['nama_bank'] ?? '-'); ?></td>
                                                                        <td class="px-3 py-2 font-mono text-gray-600"><?php echo e($siPart['no_rekening'] ?? '-'); ?></td>

                                                                        
                                                                        <td class="px-3 py-2">
                                                                            <?php if(count($siPartLampiran) > 0): ?>
                                                                                <div class="flex flex-col gap-1">
                                                                                    <?php $__currentLoopData = $siPartLampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siLf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                        <?php
                                                                                            $siLfPath = $siLf['path'] ?? '';
                                                                                            $siLfName = $siLf['original_name'] ?? basename($siLfPath);
                                                                                            $siLfExt  = strtolower($siLf['extension'] ?? pathinfo($siLfPath, PATHINFO_EXTENSION));
                                                                                            $siLfIsImg = in_array($siLfExt, ['jpg','jpeg','png','webp','gif']);
                                                                                            $siLfIcon  = $siLfIsImg ? 'fa-image text-blue-400' : ($siLfExt === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                                                                                            $siLfUrl   = $siLfPath ? asset('storage/' . $siLfPath) : null;
                                                                                        ?>
                                                                                        <?php if($siLfUrl): ?>
                                                                                            <a href="<?php echo e($siLfUrl); ?>" target="_blank"
                                                                                                class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:text-blue-800 hover:underline truncate max-w-[150px]"
                                                                                                title="<?php echo e($siLfName); ?>">
                                                                                                <i class="fa <?php echo e($siLfIcon); ?> text-[9px] flex-shrink-0"></i>
                                                                                                <span class="truncate"><?php echo e(Str::limit($siLfName, 18)); ?></span>
                                                                                            </a>
                                                                                        <?php endif; ?>
                                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                                </div>
                                                                            <?php else: ?>
                                                                                <span class="text-gray-300 text-[10px]">—</span>
                                                                            <?php endif; ?>
                                                                        </td>

                                                                        
                                                                        <td class="px-3 py-2">
                                                                            <?php if(!empty($siPartBukti)): ?>
                                                                                <?php
                                                                                    $siBVal = $siPartBukti[0];
                                                                                    $siBPath = is_array($siBVal) ? ($siBVal['path'] ?? '') : $siBVal;
                                                                                    $siBName = is_array($siBVal) ? ($siBVal['original_name'] ?? basename($siBPath)) : basename($siBPath);
                                                                                    $siBUrl  = $siBPath ? asset($siBPath) : null;
                                                                                ?>
                                                                                <?php if($siBUrl): ?>
                                                                                    <a href="<?php echo e($siBUrl); ?>" target="_blank"
                                                                                        class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg hover:bg-emerald-100 max-w-[150px]"
                                                                                        title="<?php echo e($siBName); ?>">
                                                                                        <i class="fa fa-paperclip text-[9px]"></i>
                                                                                        <span class="truncate"><?php echo e(Str::limit($siBName, 18)); ?></span>
                                                                                    </a>
                                                                                <?php endif; ?>
                                                                            <?php else: ?>
                                                                                <span class="text-gray-300 text-[10px]">—</span>
                                                                            <?php endif; ?>
                                                                        </td>

                                                                        <td class="px-3 py-2 text-right font-bold <?php echo e(in_array($tab ?? '', ['Ditolak']) ? 'text-red-500' : 'text-emerald-600'); ?>">
                                                                            Rp <?php echo e(number_format($siPart['biaya'] ?? 0, 0, ',', '.')); ?>

                                                                        </td>
                                                                        <?php if($siDecMap->isNotEmpty()): ?>
                                                                            <td class="px-3 py-2 text-center">
                                                                                <?php if($siPartDec && ($siPartDec['action'] ?? '') === 'approved'): ?>
                                                                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700">
                                                                                        <i class="fa fa-check text-[8px]"></i> Disetujui
                                                                                    </span>
                                                                                <?php elseif($siPartDec && ($siPartDec['action'] ?? '') === 'rejected'): ?>
                                                                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700">
                                                                                        <i class="fa fa-times text-[8px]"></i> Ditolak
                                                                                    </span>
                                                                                <?php else: ?>
                                                                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700">
                                                                                        <i class="fa fa-clock text-[8px]"></i> Diajukan
                                                                                    </span>
                                                                                <?php endif; ?>
                                                                            </td>
                                                                        <?php endif; ?>
                                                                    </tr>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    <tr class="border-t-2 border-red-200 bg-red-50/50">
                                                                        <td colspan="<?php echo e($siDecMap->isNotEmpty() ? 8 : 7); ?>" class="px-3 py-2 text-right text-xs font-semibold text-gray-600">Total</td>
                                                                        <td class="px-3 py-2 text-right text-sm font-bold <?php echo e(in_array($tab ?? '', ['Ditolak']) ? 'text-red-500' : 'text-emerald-600'); ?>">
                                                                            Rp <?php echo e(number_format($siTotal, 0, ',', '.')); ?>

                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    
                                                    <?php else: ?>
                                                    <div class="px-4 py-3 grid grid-cols-2 gap-3">
                                                        <div><p class="text-[10px] text-gray-400 uppercase">Alasan</p><p class="text-xs text-gray-600"><?php echo e($d->alasan_permintaan ?: '-'); ?></p></div>
                                                        <div><p class="text-[10px] text-gray-400 uppercase">Total</p><p class="text-xs font-bold text-emerald-600">Rp <?php echo e(number_format($d->nominal??0,0,',','.')); ?></p></div>
                                                    </div>
                                                    <?php endif; ?>

                                                <?php else: ?>
                                                    <div class="px-4 py-3 text-xs text-gray-500">
                                                        <span class="font-medium text-gray-700"><?php echo e($d->barang_jasa ?: '-'); ?></span>
                                                        <?php if($d->qty): ?> — <?php echo e($d->qty); ?> <?php echo e($d->satuan); ?> <?php endif; ?>
                                                        <?php if($d->nominal): ?> — <span class="font-semibold text-emerald-600">Rp <?php echo e(number_format($d->nominal,0,',','.')); ?></span> <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>

                                                
                                                
                                                <?php if(!in_array($d->source_type, ['service_part', 'service_incident', 'pajak', 'pajak_perpanjang', 'kir', 'kir_perpanjang', 'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'])): ?>
                                                <?php if($d->nama_bank || $d->no_rekening || $d->nama_rekening): ?>
                                                <div class="mx-4 mb-3 mt-2 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
                                                    <p class="text-[10px] font-semibold text-amber-600 uppercase tracking-wider mb-2"><i class="bi bi-bank mr-1"></i> Rekening Bank</p>
                                                    <div class="grid grid-cols-3 gap-3">
                                                        <?php if($d->nama_bank): ?><div><p class="text-[10px] text-amber-500 uppercase">Bank</p><p class="text-xs font-medium text-gray-700"><?php echo e($d->nama_bank); ?></p></div><?php endif; ?>
                                                        <?php if($d->no_rekening): ?><div><p class="text-[10px] text-amber-500 uppercase">No. Rek</p><p class="text-xs font-medium font-mono text-gray-700"><?php echo e($d->no_rekening); ?></p></div><?php endif; ?>
                                                        <?php if($d->nama_rekening): ?><div><p class="text-[10px] text-amber-500 uppercase">Atas Nama</p><p class="text-xs font-medium text-gray-700"><?php echo e($d->nama_rekening); ?></p></div><?php endif; ?>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
                                                <?php endif; ?>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        
        <div class="py-3 border-t border-gray-100">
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


<?php if($role === 'superadmin'): ?>
<div id="modalBulkApprove" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 overflow-auto" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4 my-6" style="animation:slideUp .2s ease">
        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-sm"><i class="fa fa-check"></i></span>
                    Approve Pembayaran
                </h2>
                <p id="bulkApproveSubtitle" class="text-xs text-gray-500 mt-1 ml-10">Pilih item yang ingin disetujui</p>
            </div>
            <button type="button" onclick="closeBulkApproveModal()"
                class="text-gray-400 hover:text-red-500 text-lg transition-colors"><i class="fa fa-times"></i></button>
        </div>

        <div class="px-6 py-4 space-y-4">
            
            <div class="flex items-center gap-3 p-3 bg-green-50 border border-green-200 rounded-xl">
                <input type="checkbox" id="approveSelectAll" class="rounded text-green-600 cursor-pointer"
                    onchange="toggleApproveAll(this)">
                <label for="approveSelectAll" class="text-sm font-semibold text-green-700 cursor-pointer flex-1">
                    Approve All — Setujui semua item
                </label>
                <span id="approveSelectedCount" class="text-xs font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">0 dipilih</span>
            </div>

            
            <div id="approveItemList" class="space-y-3 max-h-[28rem] overflow-y-auto pr-1">
                
            </div>

            
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan (opsional)</label>
                <textarea id="approveCatatan" rows="2" placeholder="Catatan persetujuan untuk semua item..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"></textarea>
            </div>
        </div>

        <div class="border-t border-gray-100 px-6 py-4 flex gap-2">
            <button type="button" onclick="closeBulkApproveModal()"
                class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">Batal</button>
            <button type="button" onclick="submitBulkApprove()"
                class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-green-600 hover:bg-green-700 rounded-xl py-2.5 transition-colors">
                <i class="fa fa-check-double"></i> Konfirmasi Approve
            </button>
        </div>
    </div>
</div>


<div id="modalBulkReject" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 overflow-auto" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 my-6" style="animation:slideUp .2s ease">
        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-sm"><i class="fa fa-times"></i></span>
                    Reject Pembayaran
                </h2>
                <p id="bulkRejectSubtitle" class="text-xs text-gray-500 mt-1 ml-10">Pilih item yang ingin ditolak beserta alasannya</p>
            </div>
            <button type="button" onclick="closeBulkRejectModal()"
                class="text-gray-400 hover:text-red-500 text-lg transition-colors"><i class="fa fa-times"></i></button>
        </div>

        <div class="px-6 py-4 space-y-4">
            
            <div class="p-3 bg-red-50 border border-red-200 rounded-xl space-y-2.5">
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="rejectSelectAll" class="rounded text-red-500 cursor-pointer"
                        onchange="toggleRejectAll(this)">
                    <label for="rejectSelectAll" class="text-sm font-semibold text-red-700 cursor-pointer flex-1">
                        Reject All — Tolak semua item
                    </label>
                    <span id="rejectSelectedCount" class="text-xs font-bold text-red-600 bg-red-100 px-2 py-0.5 rounded-full">0 dipilih</span>
                </div>
                <textarea id="rejectAllAlasan" rows="2" placeholder="Alasan penolakan untuk semua item..."
                    class="w-full border border-red-200 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-red-400 bg-white"
                    oninput="syncRejectAllAlasan(this.value)"></textarea>
            </div>

            
            <div id="rejectItemList" class="space-y-3 max-h-72 overflow-y-auto pr-1">
                
            </div>
        </div>

        <div class="border-t border-gray-100 px-6 py-4 flex gap-2">
            <button type="button" onclick="closeBulkRejectModal()"
                class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">Batal</button>
            <button type="button" onclick="submitBulkReject()"
                class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl py-2.5 transition-colors">
                <i class="fa fa-times-circle"></i> Konfirmasi Reject
            </button>
        </div>
    </div>
</div>


<div id="modalSingleApprove" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 overflow-auto" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 my-6" style="animation:slideUp .2s ease">
        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-sm"><i class="fa fa-check"></i></span>
                    Approve Pengeluaran
                </h2>
                <p id="singleApproveSubtitle" class="text-xs text-gray-500 mt-1 ml-10"></p>
            </div>
            <button type="button" onclick="closeSingleApproveModal()"
                class="text-gray-400 hover:text-red-500 text-lg transition-colors"><i class="fa fa-times"></i></button>
        </div>
        <form id="formSingleApprove" action="" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    Bukti Pembayaran <span class="text-red-500">*</span>
                    <span class="text-gray-400 font-normal">(jpg/png/pdf maks 5MB)</span>
                </label>
                <input type="file" name="bukti[]" multiple required
                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.zip"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm text-gray-600
                        file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0
                        file:text-xs file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan <span class="text-gray-400 font-normal">(opsional)</span></label>
                <textarea name="catatan" rows="2" placeholder="Catatan persetujuan (opsional)..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"></textarea>
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" onclick="closeSingleApproveModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-green-600 hover:bg-green-700 rounded-xl py-2.5 transition-colors">
                    <i class="fa fa-check"></i> Konfirmasi Approve
                </button>
            </div>
        </form>
    </div>
</div>


<div id="modalSingleReject" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 overflow-auto" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 my-6" style="animation:slideUp .2s ease">
        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-sm"><i class="fa fa-times"></i></span>
                    Reject Pengeluaran
                </h2>
                <p id="singleRejectSubtitle" class="text-xs text-gray-500 mt-1 ml-10"></p>
            </div>
            <button type="button" onclick="closeSingleRejectModal()"
                class="text-gray-400 hover:text-red-500 text-lg transition-colors"><i class="fa fa-times"></i></button>
        </div>
        <form id="formSingleReject" action="" method="POST" class="px-6 py-5 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    Alasan Penolakan <span class="text-red-500">*</span>
                </label>
                <textarea name="catatan" rows="4" required placeholder="Tuliskan alasan penolakan..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-red-400"></textarea>
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" onclick="closeSingleRejectModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl py-2.5 transition-colors">
                    <i class="fa fa-times-circle"></i> Konfirmasi Reject
                </button>
            </div>
        </form>
    </div>
</div>


<div id="approveServiceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4" style="animation:slideUp .2s ease">
        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-sm"><i class="fa fa-check"></i></span>
                    Setujui Pembayaran Service
                </h2>
                <p id="approveServiceSubtitle" class="text-xs text-gray-500 mt-1 ml-10"></p>
            </div>
            <button onclick="closeApproveServiceModal()" class="text-gray-400 hover:text-red-500 text-lg"><i class="fa fa-times"></i></button>
        </div>
        <form id="approveServiceForm" action="" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bukti Pembayaran <span class="text-gray-400 font-normal">(opsional)</span></label>
                <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Lampiran Tambahan <span class="text-gray-400 font-normal">(opsional)</span></label>
                <input type="file" name="lampiran_tambahan" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100">
            </div>
            <p class="text-xs text-amber-600 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                <i class="fa fa-info-circle mr-1"></i> Setelah disetujui, data service otomatis masuk ke riwayat service kendaraan.
            </p>
            <div class="flex gap-2 pt-1">
                <button type="button" onclick="closeApproveServiceModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-green-600 hover:bg-green-700 rounded-xl py-2.5 transition-colors">
                    <i class="fa fa-check"></i> Konfirmasi Setujui
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>


<?php if($role === 'superadmin'): ?>
<div id="tolakModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4" style="animation:slideUp .2s ease">
        <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-sm"><i class="fa fa-times"></i></span>
                    Tolak Pembayaran
                </h2>
                <p id="tolakSubtitle" class="text-xs text-gray-500 mt-1 ml-10"></p>
            </div>
            <button onclick="closeTolakModal()" class="text-gray-400 hover:text-red-500 text-lg"><i class="fa fa-times"></i></button>
        </div>
        <form id="tolakForm" action="" method="POST" class="px-6 py-5 space-y-4">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="status" value="Ditolak">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Penolakan <span class="text-red-500">*</span></label>
                <textarea name="catatan" id="catatanTolak" rows="4" required placeholder="Tuliskan alasan penolakan..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-red-400"></textarea>
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" onclick="closeTolakModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl py-2.5 transition-colors">
                    <i class="fa fa-times-circle"></i> Konfirmasi Tolak
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>


<div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl mx-4 max-h-[92vh] flex flex-col" style="animation:slideUp .2s ease">
        
        <div class="flex items-start justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa fa-file-invoice text-blue-500"></i> Detail Pembayaran
                </h2>
                <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                    <span id="d_no_pr" class="text-xs font-mono font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded"></span>
                    <span id="d_jenis_badge" class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded"></span>
                </div>
            </div>
            <button onclick="closeDetailModal()"
                class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition flex items-center justify-center flex-shrink-0">
                <i class="fa fa-xmark text-sm"></i>
            </button>
        </div>
        
        <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4" id="d_body">
            
            <div id="d_loading" class="flex items-center justify-center py-12 text-gray-400">
                <i class="fa fa-spinner fa-spin text-xl mr-2"></i> Memuat data...
            </div>
            
            <div id="d_content" class="hidden space-y-4"></div>
        </div>
        <div class="px-6 pb-4 flex-shrink-0">
            <button onclick="closeDetailModal()" class="w-full text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2 hover:bg-gray-50 transition-colors">Tutup</button>
        </div>
    </div>
</div>


<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40" style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4" style="animation:slideUp .2s ease">
        <div class="px-6 pt-6 pb-2 text-center">
            <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto text-red-500 text-2xl"><i class="fa fa-triangle-exclamation"></i></div>
            <h2 class="text-base font-bold text-gray-800 mt-4">Hapus Pembayaran?</h2>
            <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Kamu akan menghapus <strong id="deleteName" class="text-gray-700"></strong>. Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <form id="deleteForm" action="" method="POST" class="px-6 pb-6 pt-4 flex gap-2">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button type="button" onclick="closeDeleteModal()" class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50">Batal</button>
            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl py-2.5">
                <i class="fa fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>


<?php if(session('success') || session('error') || session('info') || session('warning') || $errors->any()): ?>
<div id="alertOverlay" class="fixed inset-0 z-[9999] flex items-start justify-center pt-6"
    style="background:rgba(0,0,0,0.18);opacity:0;transition:opacity 0.2s;pointer-events:none">
    <div id="alertBox" class="bg-white rounded-xl shadow-xl border border-gray-100 px-5 py-4 flex items-start gap-3 w-full max-w-md mx-4"
        style="transform:translateY(-16px);transition:transform 0.25s">
        <?php if(session('success')): ?>
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0 text-green-600 text-xl"><i class="fa fa-check-circle"></i></div>
            <div class="flex-1"><p class="text-sm font-bold text-gray-800">Berhasil!</p><p class="text-xs text-gray-500 mt-0.5"><?php echo e(session('success')); ?></p></div>
        <?php elseif(session('info')): ?>
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-blue-600 text-xl"><i class="fa fa-info-circle"></i></div>
            <div class="flex-1"><p class="text-sm font-bold text-gray-800">Info</p><p class="text-xs text-gray-500 mt-0.5"><?php echo e(session('info')); ?></p></div>
        <?php else: ?>
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl"><i class="fa fa-exclamation-circle"></i></div>
            <div class="flex-1"><p class="text-sm font-bold text-gray-800">Terjadi Kesalahan!</p>
            <ul class="text-xs text-gray-500 mt-0.5 list-disc ml-4 space-y-0.5">
                <?php if(session('error')): ?><li><?php echo e(session('error')); ?></li><?php endif; ?>
                <?php if(session('warning')): ?><li><?php echo e(session('warning')); ?></li><?php endif; ?>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul></div>
        <?php endif; ?>
        <button onclick="closeAlert()" class="text-gray-400 hover:text-gray-600 text-lg flex-shrink-0"><i class="fa fa-times"></i></button>
    </div>
</div>
<?php endif; ?>

<style>
@keyframes slideUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
</style>

<?php
    $allPendingJson = $data->getCollection()
        ->where('status','Pending')
        ->map(function($d) {
            return [
                'id'     => $d->id,
                'no_pr'  => $d->no_pr,
                'jenis'  => $d->source_type
                    ? ($d->source_type_name ?? $d->source_type)
                    : 'Belanja',
            ];
        })
        ->values();
?>


<div id="modalAjukanUlangSA" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-800">Ajukan Ulang — Service Asuransi</h3>
                <p class="text-sm text-gray-500 mt-0.5">PR: <span id="saAjukanPoNumber" class="font-mono font-semibold text-amber-600"></span></p>
            </div>
            <button onclick="closeAjukanUlangSAModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                <i class="fa fa-times"></i>
            </button>
        </div>

        
        <div id="saAjukanLoading" class="flex items-center justify-center py-16">
            <div class="flex flex-col items-center gap-2 text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl"></i>
                <p class="text-sm">Memuat data...</p>
            </div>
        </div>

        
        <div id="saAjukanBody" class="hidden flex-1 overflow-y-auto flex flex-col">
            <div class="px-6 pt-4 pb-2 space-y-2">
                <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-sm">
                    <p class="font-semibold text-gray-800" id="saAjukanKendaraan">-</p>
                    <p class="text-xs text-gray-500 mt-0.5" id="saAjukanNamaAsuransi"></p>
                </div>
                <div id="saAjukanCatatan" class="hidden bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-xs text-red-700"></div>
            </div>

            <form id="saAjukanForm" method="POST" enctype="multipart/form-data" class="flex-1 overflow-y-auto px-6 pb-4 space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="kendaraan_id"    id="saAjukanKendaraanId">
                <input type="hidden" name="nama_asuransi"   id="saAjukanNamaAsuransiHidden">
                <input type="hidden" name="tanggal_service" id="saAjukanTglService">
                <input type="hidden" name="periode_mulai"   id="saAjukanPeriodeMulai">
                <input type="hidden" name="periode_selesai" id="saAjukanPeriodeSelesai">
                <input type="hidden" name="kilometer"       id="saAjukanKilometer">

                
                <div class="flex items-center gap-3 px-3 py-2 bg-blue-50 border border-blue-100 rounded-xl text-xs text-gray-600">
                    Total Biaya (auto-sum dari kejadian):
                    <span id="saTotalBiaya" class="font-bold text-blue-700 ml-1">Rp 0</span>
                </div>

                
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-semibold text-gray-600">Daftar Kejadian</label>
                        <button type="button" onclick="addSaKejadian()"
                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fa fa-plus text-xs"></i> Tambah Kejadian
                        </button>
                    </div>
                    <div id="saAjukanKejadianContainer" class="space-y-3"></div>
                </div>
            </form>

            <div class="border-t border-gray-100 px-6 py-4 flex gap-2 flex-shrink-0">
                <button type="button" onclick="closeAjukanUlangSAModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="button" id="saAjukanSubmitBtn" onclick="submitAjukanUlangSA()"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-xl py-2.5 transition-colors">
                    <i class="fa fa-rotate-right"></i> Ajukan Ulang
                </button>
            </div>
        </div>
    </div>
</div>


<div id="resubmitRejectedModal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
     onclick="if(event.target===this) closeResubmitRejectedModal()">

    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 flex flex-col max-h-[90vh]">

        
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center">
                        <i class="fa fa-rotate-right text-amber-600 text-sm"></i>
                    </span>
                    Edit &amp; Ajukan Ulang Item Ditolak
                </h2>
                <p class="text-xs text-gray-400 mt-0.5 ml-10">
                    No PR: <span id="rrm-no-pr" class="font-mono font-semibold text-gray-600">—</span>
                </p>
            </div>
            <button type="button" onclick="closeResubmitRejectedModal()"
                class="text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-lg hover:bg-gray-100">
                <i class="fa fa-times text-lg"></i>
            </button>
        </div>

        
        <div id="rrm-loading" class="flex-1 flex items-center justify-center py-16">
            <div class="text-center text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl mb-3 block text-blue-400"></i>
                <p class="text-sm">Memuat data item...</p>
            </div>
        </div>

        
        <div id="rrm-error" class="hidden flex-1 flex items-center justify-center py-16 px-6">
            <div class="text-center text-red-500">
                <i class="fa fa-exclamation-triangle text-2xl mb-3 block"></i>
                <p class="text-sm" id="rrm-error-msg">Gagal memuat data.</p>
            </div>
        </div>

        
        <form id="rrm-form" method="POST" action="" class="hidden flex-1 flex flex-col overflow-hidden">
            <?php echo csrf_field(); ?>

            
            <div id="rrm-catatan-wrap" class="hidden px-6 pt-4 flex-shrink-0">
                <div class="flex items-start gap-2 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                    <i class="fa fa-exclamation-circle text-red-500 mt-0.5 flex-shrink-0"></i>
                    <div>
                        <p class="text-xs font-semibold text-red-700 mb-0.5">Catatan Penolakan Admin</p>
                        <p id="rrm-catatan-pr" class="text-xs text-red-600"></p>
                    </div>
                </div>
            </div>

            
            <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4" id="rrm-items-container">
                
            </div>

            
            <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50/50 flex-shrink-0 rounded-b-2xl">
                <div class="flex-1">
                    <p class="text-xs text-gray-500 font-medium">Total yang akan diajukan</p>
                    <p id="rrm-total-display" class="text-lg font-bold text-amber-600">Rp 0</p>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="closeResubmitRejectedModal()"
                        class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="rrm-submit-btn"
                        class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl transition-colors shadow-sm">
                        <i class="fa fa-paper-plane text-xs"></i>
                        Ajukan Ulang
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>


<div id="resubmitPembayaranModal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
     onclick="if(event.target===this) closeResubmitPembayaranModal()">

    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 flex flex-col max-h-[90vh]">

        
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center">
                        <i class="fa fa-rotate-right text-amber-600 text-sm"></i>
                    </span>
                    Edit &amp; Ajukan Ulang
                </h2>
                <p class="text-xs text-gray-400 mt-0.5 ml-10">
                    No PR: <span id="rpm-no-pr" class="font-mono font-semibold text-gray-600">—</span>
                </p>
            </div>
            <button type="button" onclick="closeResubmitPembayaranModal()"
                class="text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-lg hover:bg-gray-100">
                <i class="fa fa-times text-lg"></i>
            </button>
        </div>

        
        <div id="rpm-loading" class="flex-1 flex items-center justify-center py-16">
            <div class="text-center text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl mb-3 block text-blue-400"></i>
                <p class="text-sm">Memuat data...</p>
            </div>
        </div>

        
        <div id="rpm-error" class="hidden flex-1 flex items-center justify-center py-16 px-6">
            <div class="text-center text-red-500">
                <i class="fa fa-exclamation-triangle text-2xl mb-3 block"></i>
                <p class="text-sm" id="rpm-error-msg">Gagal memuat data.</p>
            </div>
        </div>

        
        <form id="rpm-form" method="POST" action="" enctype="multipart/form-data" class="hidden flex-1 flex flex-col overflow-hidden">
            <?php echo csrf_field(); ?>

            
            <div id="rpm-catatan-wrap" class="hidden px-6 pt-4 flex-shrink-0">
                <div class="flex items-start gap-2 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                    <i class="fa fa-exclamation-circle text-red-500 mt-0.5 flex-shrink-0"></i>
                    <div>
                        <p class="text-xs font-semibold text-red-700 mb-0.5">Catatan Penolakan</p>
                        <p id="rpm-catatan" class="text-xs text-red-600"></p>
                    </div>
                </div>
            </div>

            
            <div class="flex-1 overflow-y-auto px-6 py-4">
                <div id="rpm-form-fields" class="space-y-4">
                    
                </div>
            </div>

            
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50/50 flex-shrink-0 rounded-b-2xl">
                <button type="button" onclick="closeResubmitPembayaranModal()"
                    class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-xl transition-colors">
                    Batal
                </button>
                <button type="submit" id="rpm-submit-btn"
                    class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl transition-colors shadow-sm">
                    <i class="fa fa-paper-plane text-xs"></i>
                    Ajukan Ulang
                </button>
            </div>
        </form>

    </div>
</div>


<script>
window.__rrmSuppliers = <?php echo json_encode($suppliers->map(fn($s) => ['id' => $s->id, 'nama' => $s->nama_supplier]), 512) ?>;
</script>

<?php $__env->startPush('scripts'); ?>
<script>
// ══════════════════════════════════════════════════════════════
// ISOLATE PEMBAYARAN PAGE SCRIPTS TO PREVENT GLOBAL CONFLICTS
// Version: 1.0.1 - Fixed resubmit form and cache issue
// ══════════════════════════════════════════════════════════════
(function() {
'use strict';

// ── DATA PENDING (untuk modal bulk) ──────────────────────────
const ALL_PENDING = <?php echo json_encode($allPendingJson); ?>;

// ── ACCORDION GROUP ───────────────────────────────────────────
function toggleGroup(idx) {
    const body    = document.getElementById('grp-body-' + idx);
    const chevron = document.getElementById('grp-chevron-' + idx);
    if (!body) return;
    const hidden = body.classList.contains('hidden');
    body.classList.toggle('hidden', !hidden);
    chevron.style.transform = hidden ? 'rotate(90deg)' : '';
    chevron.classList.toggle('text-blue-500', hidden);
    chevron.classList.toggle('text-gray-400', !hidden);
}

// ── ROW EXPAND ────────────────────────────────────────────────
function toggleRowExpand(uid) {
    const row     = document.getElementById('rowexpand-' + uid);
    const chevron = document.getElementById('rowchv-' + uid);
    if (!row) return;
    const hidden = row.classList.contains('hidden');
    row.classList.toggle('hidden', !hidden);
    if (chevron) {
        chevron.style.transform = hidden ? 'rotate(90deg)' : '';
        chevron.classList.toggle('text-blue-500', hidden);
        chevron.classList.toggle('text-gray-300', !hidden);
    }
}

// ── CHECKBOX GROUP SELECT-ALL ─────────────────────────────────
function toggleGroupCheck(masterCb, gIdx) {
    document.querySelectorAll('.grp-' + gIdx + '-item').forEach(cb => {
        cb.checked = masterCb.checked;
    });
    updateApproveCount();
    updateRejectCount();
}

// ── BULK APPROVE MODAL ────────────────────────────────────────
let bulkApproveItems = []; // [{id, no_pr, jenis}]

function openBulkApproveModal(jenis, ids) {
    // jenis & ids optional — jika tidak ada, tampilkan semua pending
    if (ids && ids.length > 0) {
        bulkApproveItems = ALL_PENDING.filter(i => ids.includes(i.id));
        document.getElementById('bulkApproveSubtitle').textContent =
            jenis ? 'Jenis: ' + jenis + ' — ' + bulkApproveItems.length + ' pengajuan' : bulkApproveItems.length + ' pengajuan';
    } else {
        bulkApproveItems = [...ALL_PENDING];
        document.getElementById('bulkApproveSubtitle').textContent = 'Semua ' + bulkApproveItems.length + ' pengajuan pending';
    }

    renderApproveItemList();
    document.getElementById('approveSelectAll').checked = false;
    document.getElementById('approveCatatan').value = '';
    updateApproveCount();

    const m = document.getElementById('modalBulkApprove');
    m.classList.remove('hidden'); m.classList.add('flex');
}

function closeBulkApproveModal() {
    const m = document.getElementById('modalBulkApprove');
    m.classList.add('hidden'); m.classList.remove('flex');
}

function renderApproveItemList() {
    const list = document.getElementById('approveItemList');
    list.innerHTML = '';
    bulkApproveItems.forEach(item => {
        const div = document.createElement('div');
        div.className = 'border border-gray-200 rounded-xl overflow-hidden';
        div.innerHTML = `
            <div class="flex items-center gap-3 px-3 py-2.5 bg-gray-50 border-b border-gray-100">
                <input type="checkbox" class="approve-item-cb rounded text-green-600 cursor-pointer flex-shrink-0"
                    value="${item.id}" onchange="updateApproveCount()">
                <span class="font-mono text-xs font-semibold text-gray-700 flex-1">${item.no_pr}</span>
                <span class="text-[11px] text-gray-400">${item.jenis}</span>
            </div>
            <div class="px-3 py-2.5">
                <label class="block text-[11px] font-semibold text-gray-500 mb-1">
                    Bukti Pembayaran <span class="text-red-400">*</span>
                    <span class="text-gray-400 font-normal">(jpg/png/pdf maks 5MB)</span>
                </label>
                <input type="file" id="bukti-approve-${item.id}"
                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.zip"
                    class="approve-bukti-input w-full border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs text-gray-600
                        file:mr-2 file:py-1 file:px-2 file:rounded file:border-0
                        file:text-[11px] file:bg-green-50 file:text-green-700 hover:file:bg-green-100"
                    data-id="${item.id}">
            </div>`;
        list.appendChild(div);
    });
}

function toggleApproveAll(masterCb) {
    document.querySelectorAll('.approve-item-cb').forEach(cb => cb.checked = masterCb.checked);
    updateApproveCount();
}

function updateApproveCount() {
    const count = document.querySelectorAll('.approve-item-cb:checked').length;
    document.getElementById('approveSelectedCount').textContent = count + ' dipilih';
    const all = document.querySelectorAll('.approve-item-cb').length;
    document.getElementById('approveSelectAll').checked = count > 0 && count === all;
    document.getElementById('approveSelectAll').indeterminate = count > 0 && count < all;
}

function submitBulkApprove() {
    const checkedCbs = [...document.querySelectorAll('.approve-item-cb:checked')];
    if (checkedCbs.length === 0) { alert('Pilih minimal 1 item untuk disetujui.'); return; }

    // Validasi bukti per item
    let missing = false;
    checkedCbs.forEach(cb => {
        const fileInput = document.getElementById('bukti-approve-' + cb.value);
        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
            missing = true;
            if (fileInput) fileInput.classList.add('border-red-400', 'bg-red-50');
        } else {
            if (fileInput) fileInput.classList.remove('border-red-400', 'bg-red-50');
        }
    });
    if (missing) { alert('Bukti pembayaran wajib diupload untuk setiap item yang dipilih.'); return; }
    if (!confirm('Setujui ' + checkedCbs.length + ' pembayaran?')) return;

    const catatan = document.getElementById('approveCatatan').value;
    const ids     = checkedCbs.map(cb => cb.value);

    // Kirim semua sekaligus: FormData dengan bukti per item sebagai bukti_{id}
    const formData = new FormData();
    formData.append('_token', '<?php echo e(csrf_token()); ?>');
    ids.forEach(id => formData.append('ids[]', id));
    formData.append('catatan', catatan);

    // Tambahkan file per item dengan key bukti_{id}[]
    checkedCbs.forEach(cb => {
        const fileInput = document.getElementById('bukti-approve-' + cb.value);
        if (fileInput && fileInput.files.length > 0) {
            [...fileInput.files].forEach(f => formData.append('bukti_per_item[' + cb.value + '][]', f));
        }
    });

    // Fallback: juga kirim sebagai bukti[] untuk endpoint lama
    checkedCbs.forEach(cb => {
        const fileInput = document.getElementById('bukti-approve-' + cb.value);
        if (fileInput && fileInput.files.length > 0) {
            [...fileInput.files].forEach(f => formData.append('bukti[]', f));
        }
    });

    fetch('<?php echo e(route("pembayaran.bulk-approve")); ?>', { method: 'POST', body: formData })
        .then(r => { if (r.redirected) { window.location.href = r.url; } else { window.location.reload(); } })
        .catch(() => window.location.reload());
}

// ── BULK REJECT MODAL ─────────────────────────────────────────
let bulkRejectItems = [];

function openBulkRejectModal(jenis, ids) {
    if (ids && ids.length > 0) {
        bulkRejectItems = ALL_PENDING.filter(i => ids.includes(i.id));
        document.getElementById('bulkRejectSubtitle').textContent =
            jenis ? 'Jenis: ' + jenis + ' — ' + bulkRejectItems.length + ' pengajuan' : bulkRejectItems.length + ' pengajuan';
    } else {
        bulkRejectItems = [...ALL_PENDING];
        document.getElementById('bulkRejectSubtitle').textContent = 'Semua ' + bulkRejectItems.length + ' pengajuan pending';
    }

    renderRejectItemList();
    document.getElementById('rejectSelectAll').checked = false;
    document.getElementById('rejectAllAlasan').value = '';
    updateRejectCount();

    const m = document.getElementById('modalBulkReject');
    m.classList.remove('hidden'); m.classList.add('flex');
}

function closeBulkRejectModal() {
    const m = document.getElementById('modalBulkReject');
    m.classList.add('hidden'); m.classList.remove('flex');
}

function renderRejectItemList() {
    const list = document.getElementById('rejectItemList');
    list.innerHTML = '';
    bulkRejectItems.forEach(item => {
        const div = document.createElement('div');
        div.className = 'border border-gray-200 rounded-xl overflow-hidden';
        div.innerHTML = `
            <div class="flex items-center gap-3 px-3 py-2.5 bg-gray-50">
                <input type="checkbox" class="reject-item-cb rounded text-red-500 cursor-pointer flex-shrink-0"
                    value="${item.id}" data-idx="${item.id}" onchange="updateRejectCount()">
                <span class="font-mono text-xs font-semibold text-gray-700 flex-1">${item.no_pr}</span>
                <span class="text-[11px] text-gray-400">${item.jenis}</span>
            </div>
            <div class="px-3 pb-2.5 pt-1.5">
                <textarea class="reject-alasan-input w-full border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs resize-none focus:outline-none focus:ring-1 focus:ring-red-200"
                    rows="2" placeholder="Alasan penolakan untuk item ini *"
                    data-id="${item.id}"></textarea>
            </div>`;
        list.appendChild(div);
    });
}

function toggleRejectAll(masterCb) {
    document.querySelectorAll('.reject-item-cb').forEach(cb => cb.checked = masterCb.checked);
    updateRejectCount();
}

function syncRejectAllAlasan(val) {
    document.querySelectorAll('.reject-alasan-input').forEach(ta => ta.value = val);
}

function updateRejectCount() {
    const count = document.querySelectorAll('.reject-item-cb:checked').length;
    document.getElementById('rejectSelectedCount').textContent = count + ' dipilih';
    const all = document.querySelectorAll('.reject-item-cb').length;
    document.getElementById('rejectSelectAll').checked = count > 0 && count === all;
    document.getElementById('rejectSelectAll').indeterminate = count > 0 && count < all;
}

function submitBulkReject() {
    const checkedCbs = [...document.querySelectorAll('.reject-item-cb:checked')];
    if (checkedCbs.length === 0) { alert('Pilih minimal 1 item untuk ditolak.'); return; }

    // Validasi alasan per item
    let missing = false;
    checkedCbs.forEach(cb => {
        const ta = document.querySelector('.reject-alasan-input[data-id="' + cb.value + '"]');
        if (!ta || !ta.value.trim()) { missing = true; ta && ta.classList.add('border-red-400'); }
        else { ta && ta.classList.remove('border-red-400'); }
    });
    if (missing) { alert('Alasan penolakan wajib diisi untuk setiap item yang dipilih.'); return; }
    if (!confirm('Tolak ' + checkedCbs.length + ' pembayaran?')) return;

    // Kirim satu per satu menggunakan fetch (setiap item mungkin punya alasan beda)
    // Kita pakai endpoint bulk-reject dengan catatan global (ambil dari item pertama atau alasan global)
    const globalAlasan = document.getElementById('rejectAllAlasan').value.trim();
    const firstAlasan  = document.querySelector('.reject-alasan-input[data-id="' + checkedCbs[0].value + '"]')?.value.trim() || globalAlasan;
    const catatan = globalAlasan || firstAlasan;

    const formData = new FormData();
    formData.append('_token', '<?php echo e(csrf_token()); ?>');
    checkedCbs.forEach(cb => formData.append('ids[]', cb.value));
    formData.append('catatan', catatan || '-');

    fetch('<?php echo e(route("pembayaran.bulk-reject")); ?>', { method: 'POST', body: formData })
        .then(r => { if (r.redirected) { window.location.href = r.url; } else { window.location.reload(); } })
        .catch(() => window.location.reload());
}

// ── SINGLE APPROVE (pengeluaran kendaraan) ────────────────────
function openSingleApproveModal(id, noPr) {
    const form = document.getElementById('formSingleApprove');
    form.action = '/admin/pembayaran/' + id + '/approve';
    document.getElementById('singleApproveSubtitle').textContent = 'No PR: ' + noPr;
    form.reset();
    const m = document.getElementById('modalSingleApprove');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeSingleApproveModal() {
    const m = document.getElementById('modalSingleApprove');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.getElementById('modalSingleApprove')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeSingleApproveModal(); });

// ── SINGLE REJECT ─────────────────────────────────────────────
function openSingleRejectModal(id, noPr) {
    const form = document.getElementById('formSingleReject');
    form.action = '/admin/pembayaran/' + id + '/reject';
    document.getElementById('singleRejectSubtitle').textContent = 'No PR: ' + noPr;
    form.reset();
    const m = document.getElementById('modalSingleReject');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeSingleRejectModal() {
    const m = document.getElementById('modalSingleReject');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.getElementById('modalSingleReject')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeSingleRejectModal(); });

// ── APPROVE SERVICE ───────────────────────────────────────────
function openApproveServiceModal(id, noPr) {
    const form = document.getElementById('approveServiceForm');
    form.action = '/admin/pembayaran/' + id + '/approve-service';
    document.getElementById('approveServiceSubtitle').textContent = 'No PR: ' + noPr;
    form.reset();
    const m = document.getElementById('approveServiceModal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeApproveServiceModal() {
    const m = document.getElementById('approveServiceModal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.getElementById('approveServiceModal')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeApproveServiceModal(); });

// ── TOLAK MODAL ───────────────────────────────────────────────
function openTolakModal(id, noPr) {
    document.getElementById('tolakForm').action = '/admin/pembayaran/' + id + '/status';
    document.getElementById('tolakSubtitle').textContent = 'No PR: ' + noPr;
    document.getElementById('catatanTolak').value = '';
    const m = document.getElementById('tolakModal');
    m.classList.remove('hidden'); m.classList.add('flex');
    setTimeout(() => document.getElementById('catatanTolak').focus(), 100);
}
function closeTolakModal() {
    const m = document.getElementById('tolakModal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.getElementById('tolakModal')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeTolakModal(); });

// ── BULK MODAL: close on backdrop ─────────────────────────────
document.getElementById('modalBulkApprove')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeBulkApproveModal(); });
document.getElementById('modalBulkReject')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeBulkRejectModal(); });

// ── DETAIL MODAL ──────────────────────────────────────────────
function openDetailModal(id, currentTab) {
    const modal = document.getElementById('detailModal');
    modal.classList.remove('hidden');
    // Tambah delay kecil sebelum menambahkan flex untuk menghindari race condition dengan backdrop click
    setTimeout(() => modal.classList.add('flex'), 10);
    document.getElementById('d_no_pr').textContent = '';
    document.getElementById('d_jenis_badge').textContent = '';
    document.getElementById('d_loading').classList.remove('hidden');
    document.getElementById('d_content').classList.add('hidden');
    document.getElementById('d_content').innerHTML = '';

    fetch('/admin/pembayaran/' + id + '/details')
        .then(r => {
            console.log('Response status:', r.status);
            return r.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                // ✅ Cache full response untuk akses source_data di modal
                if (!window.pembayaranDetailCache) window.pembayaranDetailCache = {};
                window.pembayaranDetailCache[data.data.pembayaran.id] = data.data;
                
                populateDetailModal(data.data.pembayaran, currentTab || 'semua');
            } else {
                console.error('API returned success=false:', data);
                alert('Gagal memuat detail: ' + (data.message || 'Unknown error'));
                closeDetailModal();
            }
        })
        .catch(err => {
            console.error('Fetch error:', err);
            alert('Terjadi kesalahan saat memuat detail.');
            closeDetailModal();
        });
}

function populateDetailModal(pr, activeTab) {
    try {
        activeTab = activeTab || 'semua';
        document.getElementById('d_no_pr').textContent = pr.no_pr || '-';
        document.getElementById('d_jenis_badge').textContent = pr.source_type_name || 'Belanja';
        document.getElementById('d_loading').classList.add('hidden');

        const content = document.getElementById('d_content');
        content.classList.remove('hidden');
        
        // ✅ Ambil source_data dari response untuk data detail KIR/GPS/Pajak/Asuransi
        const sourceData = (window.pembayaranDetailCache || {})[pr.id] || {};

    // ── Helper: file chip ────────────────────────────────────
    function fileChip(url, name, colorClass) {
        colorClass = colorClass || 'bg-blue-50 border-blue-200 text-blue-700';
        if (!url) return '';
        const ext = (name || '').split('.').pop().toLowerCase();
        const isImg = ['jpg','jpeg','png','gif','webp'].includes(ext);
        const icon = isImg ? 'fa-image' : (ext === 'pdf' ? 'fa-file-pdf' : 'fa-paperclip');
        return '<a href="' + url + '" target="_blank" title="' + name + '"'
            + ' class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-medium hover:opacity-80 transition ' + colorClass + ' max-w-[180px]">'
            + '<i class="fa ' + icon + ' text-[10px] flex-shrink-0"></i>'
            + '<span class="truncate">' + (name || 'file') + '</span></a>';
    }

    // ── Helper: info row ──────────────────────────────────────
    function infoCell(label, value) {
        if (!value) return '';
        return '<div class="bg-gray-50 rounded-xl px-3 py-2.5">'
            + '<p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide mb-0.5">' + label + '</p>'
            + '<p class="text-sm font-medium text-gray-700">' + value + '</p>'
            + '</div>';
    }

    // ── Filter items berdasarkan activeTab + item_decisions ───
    function filterItemsByTab(items) {
        if (!items || !items.length) return items || [];
        // Cek apakah ada item yang punya status_item (dari item_decisions)
        const hasDecisions = items.some(function(it) { return it.status_item !== null && it.status_item !== undefined; });
        if (!hasDecisions) return items; // belum ada keputusan, tampilkan semua
        if (activeTab === 'Disetujui') {
            return items.filter(function(it) { return it.status_item === 'approved'; });
        }
        if (activeTab === 'Ditolak') {
            return items.filter(function(it) { return it.status_item === 'rejected'; });
        }
        if (activeTab === 'Diajukan' || activeTab === 'Pending') {
            // PR partial (ada item_decisions) yang muncul di tab Diajukan/Pending:
            // hanya tampilkan item yang BELUM diputuskan (status_item null/undefined).
            // Item yang sudah approved tidak boleh muncul di sini karena PR-nya masih
            // berstatus Diajukan (menunggu keputusan untuk item-item pending).
            return items.filter(function(it) { return it.status_item === null || it.status_item === undefined; });
        }
        return items; // tab 'semua' atau nilai lain → tampilkan semua
    }

    let html = '';

    // ── 1. Info utama PR ─────────────────────────────────────
    html += '<div class="grid grid-cols-2 sm:grid-cols-4 gap-3">'
        + infoCell('Tanggal', pr.tanggal_formatted)
        + infoCell('Pemohon', pr.pemohon_nama ? '<span class="font-semibold text-gray-800">' + pr.pemohon_nama + '</span><br><span class="text-[11px] text-gray-400">' + pr.pemohon + '</span>' : (pr.pemohon || '-'))
        + infoCell('Departemen', pr.departemen)
        + infoCell('Vendor', pr.vendor)
        + '</div>';
    // Tanggal ajukan sebagai baris terpisah (hanya jika ada)
    if (pr.terakhir_diajukan_formatted) {
        html += '<div class="grid grid-cols-1">' + infoCell('Tanggal Diajukan', pr.terakhir_diajukan_formatted) + '</div>';
    }

    // ── 2. Info Kendaraan & Service/GPS/Pajak/KIR/Asuransi (jika ada) ────
    if (pr.kendaraan || pr.service_info || pr.gps_info || pr.pajak_kir_asuransi_info) {
        const k = pr.kendaraan || {};
        const s = pr.service_info || {};
        const g = pr.gps_info || {};
        const p = pr.pajak_kir_asuransi_info || {};
        
        const isGps = pr.source_type === 'gps' || pr.source_type === 'gps_perpanjang';
        const isPajak = pr.source_type === 'pajak' || pr.source_type === 'pajak_perpanjang';
        const isKir = pr.source_type === 'kir' || pr.source_type === 'kir_perpanjang';
        const isAsuransiKendaraan = pr.source_type === 'asuransi_kendaraan' || pr.source_type === 'asuransi_kendaraan_perpanjang';
        const isServiceAsuransi = pr.source_type === 'service_asuransi';
        
        let color, icon, title;
        if (isGps) {
            color = 'green';
            icon = 'fa-satellite-dish';
            title = 'GPS Kendaraan';
        } else if (isPajak) {
            color = 'purple';
            icon = 'fa-file-invoice';
            title = 'Pajak Kendaraan';
        } else if (isKir) {
            color = 'teal';
            icon = 'fa-clipboard-check';
            title = 'KIR Kendaraan';
        } else if (isAsuransiKendaraan) {
            color = 'blue';
            icon = 'fa-shield-alt';
            title = 'Asuransi Kendaraan';
        } else if (isServiceAsuransi) {
            color = 'blue';
            icon = 'fa-car';
            title = 'Kendaraan & Service Asuransi';
        } else {
            color = 'orange';
            icon = 'fa-car';
            title = 'Kendaraan & Service';
        }
        
        html += '<div class="bg-' + color + '-50/50 border border-' + color + '-100 rounded-xl px-4 py-3">'
            + '<p class="text-[10px] font-bold text-' + color + '-600 uppercase tracking-wide mb-2">'
            + '<i class="fa ' + icon + ' mr-1"></i> ' + title + '</p>';
        
        if (isGps || isPajak || isKir || isAsuransiKendaraan) {
            // ── GPS/Pajak/KIR/Asuransi: Grid 3 kolom ──
            html += '<div class="grid grid-cols-3 gap-4 text-xs">';
            if (k.label) {
                html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Kendaraan</p>'
                    + '<p class="font-semibold text-gray-800">' + k.label + '</p></div>';
            }
            if (isGps) {
                if (g.tanggal_bayar) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tgl Bayar</p><p class="text-gray-700">' + g.tanggal_bayar + '</p></div>';
                if (g.berlaku_sd) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Berlaku s/d</p><p class="text-gray-700">' + g.berlaku_sd + '</p></div>';
            } else if (isAsuransiKendaraan) {
                // Asuransi: Grid khusus dengan Perusahaan & Jenis Asuransi
                if (p.perusahaan_asuransi) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Perusahaan</p><p class="text-gray-700">' + p.perusahaan_asuransi + '</p></div>';
                if (p.jenis_asuransi) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Jenis Asuransi</p><p class="text-gray-700">' + p.jenis_asuransi + '</p></div>';
                if (p.tgl_mulai) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tgl Mulai</p><p class="text-gray-700">' + p.tgl_mulai + '</p></div>';
            } else {
                // Pajak/KIR
                if (p.tanggal_bayar) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tgl Bayar</p><p class="text-gray-700">' + p.tanggal_bayar + '</p></div>';
                if (p.masa_berlaku) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Masa Berlaku</p><p class="text-gray-700">' + p.masa_berlaku + '</p></div>';
            }
            html += '</div>';
            
            // ── Grid baris ke-2 untuk Asuransi: Tgl Berakhir, Tgl Bayar, Masa Berlaku ──
            if (isAsuransiKendaraan && (p.tgl_berakhir || p.no_polis || p.tanggal_bayar || p.masa_berlaku)) {
                html += '<div class="grid grid-cols-3 gap-4 text-xs mt-2">';
                if (p.tgl_berakhir) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tgl Berakhir</p><p class="text-gray-700">' + p.tgl_berakhir + '</p></div>';
                if (p.no_polis) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">No. Polis</p><p class="text-gray-700">' + p.no_polis + '</p></div>';
                if (p.tanggal_bayar) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Tgl Bayar</p><p class="text-gray-700">' + p.tanggal_bayar + '</p></div>';
                if (p.masa_berlaku) html += '<div><p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Masa Berlaku</p><p class="text-gray-700">' + p.masa_berlaku + '</p></div>';
                html += '</div>';
            }
        } else {
            // ── Service: grid 2-4 columns ──
            html += '<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">';
            if (k.label)             html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Kendaraan</p><p class="font-semibold text-gray-800">' + k.label + '</p></div>';
            if (s.tanggal_service)   html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tgl Service</p><p class="text-gray-700">' + s.tanggal_service + '</p></div>';
            if (s.kilometer)         html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Kilometer</p><p class="text-gray-700">' + s.kilometer + ' km</p></div>';
            if (s.keluhan)           html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Keluhan</p><p class="text-gray-700">' + s.keluhan + '</p></div>';
            if (s.nama_asuransi)     html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Asuransi</p><p class="text-gray-700">' + s.nama_asuransi + '</p></div>';
            if (s.keterangan)        html += '<div class="col-span-2"><p class="text-[10px] text-gray-400 uppercase mb-0.5">Keterangan</p><p class="text-gray-700">' + s.keterangan + '</p></div>';
            html += '</div>';
        }
        
        html += '</div>';
    }

    // ── 3. Alasan & Keterangan ────────────────────────────────
    if (pr.alasan_permintaan && pr.alasan_permintaan !== '-') {
        html += '<div class="bg-blue-50 rounded-xl px-4 py-3 border border-blue-100">'
            + '<p class="text-[10px] text-blue-500 font-semibold uppercase tracking-wide mb-1">Alasan Permintaan</p>'
            + '<p class="text-sm text-blue-800">' + pr.alasan_permintaan + '</p></div>';
    }
    const allItems = pr.items || [];
    const items = filterItemsByTab(allItems);
    const isTabRejected = activeTab === 'Ditolak';
    if (items.length > 0) {
        // Hitung total dari items yang ditampilkan
        const visibleTotal = items.reduce(function(s, it) {
            return s + (parseInt((it.subtotal || '').toString().replace(/\D/g,'')) || 0);
        }, 0);
        const totalDisplay = visibleTotal > 0
            ? visibleTotal.toLocaleString('id-ID')
            : pr.total_nominal_formatted;
        
        // Header section
        html += '<div class="mb-3 flex items-center justify-between">'
            + '<p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">Detail Items (' + items.length + ')</p>'
            + '<p class="text-sm font-bold ' + (isTabRejected ? 'text-red-500' : 'text-emerald-600') + '">Total: Rp ' + totalDisplay + '</p>'
            + '</div>';

        items.forEach(function(item, idx) {
            const hasBank = item.nama_bank || item.no_rekening;
            const lampiranArr = item.lampiran || [];
            const bukti = item.bukti || null;
            const hasFiles = lampiranArr.length > 0 || bukti;
            const itemBiaya = parseInt((item.subtotal || '').toString().replace(/\D/g,'')) || 0;

            // Detect service type untuk conditional rendering
            const isServiceAsr = pr.source_type === 'service_asuransi';
            const isServicePart = pr.source_type === 'service_part';
            const isServiceIncident = pr.source_type === 'service_incident';
            const isGps = pr.source_type === 'gps' || pr.source_type === 'gps_perpanjang';
            const isKir = pr.source_type === 'kir' || pr.source_type === 'kir_perpanjang';
            const isPajak = pr.source_type === 'pajak' || pr.source_type === 'pajak_perpanjang';
            const isAsuransi = pr.source_type === 'asuransi_kendaraan' || pr.source_type === 'asuransi_kendaraan_perpanjang';

            // ✅ FASE 3: Mapping label berdasarkan source_type
            const labelConfig = {
                'service_part': { nama: 'Nama Part', kode: 'Part Number' },
                'service_incident': { nama: 'Nama Part', kode: 'Part Number' },
                'service_asuransi': { nama: 'Nama Kejadian', kode: null },
                'gps': { nama: 'Nama GPS', kode: 'Tipe GPS' },
                'gps_perpanjang': { nama: 'Nama GPS', kode: 'Tipe GPS' },
                'kir': { nama: 'Deskripsi', kode: 'No. Uji' },
                'kir_perpanjang': { nama: 'Deskripsi', kode: 'No. Uji' },
                'pajak': { nama: 'Jenis Pajak', kode: 'Tahun Pajak' },
                'pajak_perpanjang': { nama: 'Jenis Pajak', kode: 'Tahun Pajak' },
                'asuransi_kendaraan': { nama: 'Perusahaan Asuransi', kode: 'Jenis Asuransi' },
                'asuransi_kendaraan_perpanjang': { nama: 'Perusahaan Asuransi', kode: 'Jenis Asuransi' }
            };
            const labels = labelConfig[pr.source_type] || labelConfig['service_part'];

            // ✅ FASE 2 FIX: Bedakan single-item vs multi-item types untuk status badge
            const isSingleItemType = ['kir', 'kir_perpanjang', 'gps', 'gps_perpanjang', 
                                      'pajak', 'pajak_perpanjang', 'stnk', 
                                      'asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'].includes(pr.source_type);
            
            // Untuk single-item: gunakan PR-level status, bukan item-level
            let effectiveStatus = item.status_item;
            if (isSingleItemType) {
                // Map PR status ke format yang sama dengan item.status_item
                if (pr.status === 'Disetujui') effectiveStatus = 'approved';
                else if (pr.status === 'Ditolak') effectiveStatus = 'rejected';
                else if (pr.status === 'Diajukan') effectiveStatus = 'pending';
                else effectiveStatus = null; // tidak ada status
            }

            // Biaya color & card style sesuai status
            let biayaColor = 'text-emerald-600';
            let cardBorderColor = 'border-gray-200';
            let cardBgColor = 'bg-white';
            if (effectiveStatus === 'rejected') {
                biayaColor = 'text-red-500';
                cardBorderColor = 'border-red-200';
                cardBgColor = 'bg-red-50/30';
            } else if (effectiveStatus === 'pending' || !effectiveStatus) {
                biayaColor = 'text-yellow-600';
                cardBorderColor = 'border-yellow-200';
                cardBgColor = 'bg-yellow-50/30';
            } else if (effectiveStatus === 'approved') {
                cardBorderColor = 'border-green-200';
                cardBgColor = 'bg-green-50/30';
            }
            if (isTabRejected) biayaColor = 'text-red-500';

            // Card wrapper
            html += '<div class="' + (idx > 0 ? 'mt-3' : '') + ' border ' + cardBorderColor + ' rounded-xl overflow-hidden ' + cardBgColor + '">';
            
            // Header card: PR Number + Biaya
            html += '<div class="bg-gradient-to-r from-gray-50 to-gray-100 px-4 py-2.5 border-b ' + cardBorderColor + ' flex items-center justify-between">';
            
            // Left: PR Number + Status
            html += '<div class="flex items-center gap-2">';
            if (item.pr_number) {
                html += '<span class="text-[11px] font-mono font-bold px-2 py-1 rounded bg-purple-100 text-purple-700 border border-purple-200">' + item.pr_number + '</span>';
            } else {
                html += '<span class="text-[11px] font-semibold text-gray-500">Item #' + (idx + 1) + '</span>';
            }
            
            // Badge status - gunakan effectiveStatus
            if (effectiveStatus === 'approved') {
                html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-green-100 text-green-700"><i class="fa fa-check text-[8px]"></i> Disetujui</span>';
            } else if (effectiveStatus === 'rejected') {
                html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-red-100 text-red-700"><i class="fa fa-times text-[8px]"></i> Ditolak</span>';
            } else {
                html += '<span class="inline-flex items-center gap-0.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700"><i class="fa fa-clock text-[8px]"></i> Diajukan</span>';
            }
            html += '</div>';
            
            // Right: Biaya
            html += '<span class="text-sm font-bold ' + biayaColor + '">Rp ' + (item.subtotal_formatted || '0') + '</span>';
            html += '</div>';

            // Body card
            html += '<div class="px-4 py-3">';
            
            // ✅ FASE 4: Grid info sesuai jenis pembayaran
            html += '<div class="grid grid-cols-2 gap-x-4 gap-y-3 mb-3 text-xs">';
            
            // ==== KHUSUS KIR/Perpanjangan: Tampilkan field lengkap ====
            if (isKir) {
                // ✅ Ambil data dari source_data, bukan dari item
                const kirData = sourceData?.source_data || {};
                const kendaraanObj = sourceData?.related_data?.kendaraan || null;
                const kendaraanText = kendaraanObj 
                    ? (kendaraanObj.nopol || '-') + ' -- ' + (kendaraanObj.merk_kendaraan || '-')
                    : '-';
                
                // Kendaraan (full width)
                html += '<div class="col-span-2">';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-1">Kendaraan</p>';
                html += '<p class="text-gray-900 text-sm font-medium">';
                html += _escHtml(kendaraanText);
                html += '</p></div>';

                // No KTP & Nama KTP
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">No. KTP</p>';
                html += '<p class="font-mono text-gray-700 text-sm">' + _escHtml(kirData.no_ktp || '-') + '</p>';
                html += '</div>';
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Nama KTP</p>';
                html += '<p class="text-gray-700 text-sm">' + _escHtml(kirData.nama_ktp || '-') + '</p>';
                html += '</div>';

                // Lokasi Uji & Status Uji
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Lokasi Uji</p>';
                html += '<p class="text-gray-700 text-sm">' + _escHtml(kirData.lokasi_uji || '-') + '</p>';
                html += '</div>';
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Status Uji</p>';
                html += '<p class="text-gray-700 text-sm">' + _escHtml(kirData.status_uji || '-') + '</p>';
                html += '</div>';

                // No. Uji & Masa Berlaku
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">No. Uji</p>';
                html += '<p class="font-mono text-gray-700 text-sm">' + _escHtml(kirData.no_uji || '-') + '</p>';
                html += '</div>';
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Masa Berlaku</p>';
                html += '<p class="text-gray-700 text-sm">' + _escHtml(kirData.masa_berlaku || '-') + '</p>';
                html += '</div>';

                // Persetujuan & Status
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Persetujuan</p>';
                html += '<p class="text-gray-700 text-sm">' + _escHtml(kirData.persetujuan || pr.status || '-') + '</p>';
                html += '</div>';
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Status Aktif</p>';
                html += '<p class="text-gray-700 text-sm">' + _escHtml(kirData.status_aktif || kirData.status || '-') + '</p>';
                html += '</div>';

                // Info Bank (full width section)
                html += '<div class="col-span-2 border-t border-gray-200 pt-3 mt-2">';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-2">Informasi Rekening</p>';
                html += '<div class="grid grid-cols-3 gap-2">';
                html += '<div>';
                html += '<p class="text-[9px] text-gray-400 uppercase mb-0.5">Bank</p>';
                html += '<p class="text-gray-700 text-xs">' + _escHtml(kirData.nama_bank || item.nama_bank || '-') + '</p>';
                html += '</div>';
                html += '<div>';
                html += '<p class="text-[9px] text-gray-400 uppercase mb-0.5">No. Rekening</p>';
                html += '<p class="font-mono text-gray-700 text-xs">' + _escHtml(kirData.no_rekening || item.no_rekening || '-') + '</p>';
                html += '</div>';
                html += '<div>';
                html += '<p class="text-[9px] text-gray-400 uppercase mb-0.5">Nama Rekening</p>';
                html += '<p class="text-gray-700 text-xs">' + _escHtml(kirData.nama_rekening || item.nama_rekening || '-') + '</p>';
                html += '</div>';
                html += '</div></div>';

            } else {
                // ==== UNTUK NON-KIR: Tampilkan field default (Service Part/Asuransi/GPS/dll) ====
                // Nama Part / Nama Kejadian / dll (full width) - gunakan label yang sesuai
                html += '<div class="col-span-2">';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-1">' + labels.nama + '</p>';
                html += '<div class="flex items-center gap-1.5 flex-wrap">';
                if (item.kategori) {
                    html += '<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700">' + item.kategori + '</span>';
                }
                html += '<span class="text-sm font-semibold text-gray-800">' + (item.nama_barang || '-') + '</span>';
                html += '</div></div>';

                // Part Number / Tipe GPS / No. Uji / dll - gunakan label yang sesuai (hanya jika ada label kode)
                if (labels.kode) {
                    html += '<div>';
                    html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">' + labels.kode + '</p>';
                    html += '<p class="font-mono text-gray-700 text-sm">' + (item.part_number ? item.part_number : '-') + '</p>';
                    html += '</div>';
                }
            }

            // Tanggal Service (HANYA untuk Service Asuransi)
            if (isServiceAsr) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Tgl Service</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.tanggal_service ? item.tanggal_service : '-') + '</p>';
                html += '</div>';
            }

            // Periode Mulai (HANYA untuk Service Asuransi)
            if (isServiceAsr) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Periode Mulai</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.periode_mulai ? item.periode_mulai : '-') + '</p>';
                html += '</div>';
            }

            // Periode Selesai (HANYA untuk Service Asuransi)
            if (isServiceAsr) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Periode Selesai</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.periode_selesai ? item.periode_selesai : '-') + '</p>';
                html += '</div>';
            }

            // Posisi (untuk Service Parts & Service Incident, TIDAK untuk Service Asuransi)
            if (isServicePart || isServiceIncident) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Posisi</p>';
                html += '<p class="text-blue-700 font-medium text-sm">' + (item.posisi && item.posisi !== '-' ? item.posisi : '-') + '</p>';
                html += '</div>';
            }

            // Serial Number (untuk Service Parts & Service Incident, TIDAK untuk Service Asuransi)
            if (isServicePart || isServiceIncident) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Serial Number</p>';
                html += '<p class="font-mono text-gray-700 text-sm">' + (item.serial_number && item.serial_number !== '-' ? item.serial_number : '-') + '</p>';
                html += '</div>';
            }

            // Tanggal Pasang (untuk Service Parts & Service Incident, TIDAK untuk Service Asuransi)
            if (isServicePart || isServiceIncident) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Tgl Pasang</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.tanggal_pasang ? item.tanggal_pasang : '-') + '</p>';
                html += '</div>';
            }

            // Biaya (menampilkan biaya item)
            html += '<div>';
            html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Biaya (Rp)</p>';
            html += '<p class="font-bold text-emerald-600 text-sm">' + (item.subtotal_formatted || 'Rp 0') + '</p>';
            html += '</div>';

            // Supplier (untuk Service Parts & Service Incident, TIDAK untuk Service Asuransi)
            if (isServicePart || isServiceIncident) {
                html += '<div>';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Supplier</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.supplier && item.supplier !== '-' ? item.supplier : '-') + '</p>';
                html += '</div>';
            }

            // Keterangan Limit (HANYA untuk Service Parts, TIDAK untuk Service Incident & Service Asuransi)
            if (isServicePart) {
                html += '<div class="col-span-2">';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Keterangan Limit</p>';
                html += '<p class="text-gray-700 text-sm">' + (item.keterangan_limit && item.keterangan_limit !== '-' ? item.keterangan_limit : '-') + '</p>';
                html += '</div>';
            }

            html += '</div>'; // Close grid
            
            // Keterangan
            if (item.keterangan) {
                html += '<div class="mb-3 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg">';
                html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Keterangan</p>';
                html += '<p class="text-[11px] text-gray-700">' + item.keterangan + '</p>';
                html += '</div>';
            }

            // ── Keterangan Limit badges ──────────────────────────────
            const ketLimitStr = item.keterangan_limit || null;
            if (ketLimitStr && ketLimitStr !== '-') {
                const badges = ketLimitStr.split(',').map(function(s){ return s.trim(); }).filter(Boolean);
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

            // Info Supplier per item (jika ada)
            if (item.supplier) {
                html += '<div class="bg-indigo-50 border border-indigo-200 rounded-lg px-3 py-2 mb-3">';
                html += '<p class="text-[10px] font-semibold text-indigo-600 uppercase tracking-wide mb-0.5">Supplier</p>';
                html += '<p class="text-sm font-medium text-gray-700">' + item.supplier + '</p>';
                html += '</div>';
            }

            // Info Bank per item
            if (hasBank) {
                html += '<div class="bg-amber-50 border border-amber-200 rounded-lg px-3 py-2.5 mb-3">';
                html += '<p class="text-[10px] font-semibold text-amber-600 uppercase tracking-wide mb-2"><i class="fa fa-building mr-1"></i> Informasi Bank</p>';
                html += '<div class="grid grid-cols-2 gap-x-4 gap-y-2 text-xs">';
                
                if (item.nama_rekening) {
                    html += '<div>';
                    html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Pemilik Rekening</p>';
                    html += '<p class="font-medium text-gray-700">' + item.nama_rekening + '</p>';
                    html += '</div>';
                }
                
                if (item.nama_bank) {
                    html += '<div>';
                    html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">Nama Bank</p>';
                    html += '<p class="font-medium text-gray-700">' + item.nama_bank + '</p>';
                    html += '</div>';
                }
                
                if (item.no_rekening) {
                    html += '<div>';
                    html += '<p class="text-[10px] text-gray-400 uppercase font-semibold mb-0.5">No. Rekening</p>';
                    html += '<p class="font-mono font-medium text-gray-700">' + item.no_rekening + '</p>';
                    html += '</div>';
                }
                
                html += '</div></div>';
            }

            // Lampiran + Bukti per item
            if (hasFiles) {
                html += '<div class="bg-blue-50 border border-blue-200 rounded-lg px-3 py-2.5">';
                html += '<p class="text-[10px] font-semibold text-blue-600 uppercase tracking-wide mb-2"><i class="fa fa-paperclip mr-1"></i> Lampiran & Bukti</p>';
                html += '<div class="flex flex-wrap gap-1.5">';
                if (lampiranArr.length > 0) {
                    lampiranArr.forEach(function(f) {
                        html += fileChip(f.url, f.name, 'bg-white border-blue-300 text-blue-700');
                    });
                }
                if (bukti) {
                    html += fileChip(bukti.url, bukti.name, 'bg-white border-emerald-300 text-emerald-700');
                }
                html += '</div></div>';
            }
            
            html += '</div>'; // Close card body
            html += '</div>'; // Close card wrapper
        });

        // Total row
        html += '<div class="mt-3 bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-xl px-4 py-3 flex justify-between items-center">'
            + '<span class="text-sm font-semibold text-gray-600">Total Keseluruhan</span>'
            + '<span class="text-lg font-bold ' + (isTabRejected ? 'text-red-500' : 'text-emerald-600') + '">Rp ' + totalDisplay + '</span>'
            + '</div>';

    } else if (pr.barang_jasa) {
        html += '<div class="border border-gray-100 rounded-xl px-4 py-3">'
            + '<p class="text-[10px] text-gray-400 mb-0.5 uppercase">Barang/Jasa</p>'
            + '<p class="text-sm font-medium text-gray-700">' + pr.barang_jasa + '</p>'
            + (pr.nominal_formatted ? '<p class="text-sm font-bold text-emerald-600 mt-1">Rp ' + pr.nominal_formatted + '</p>' : '')
            + '</div>';
    }

    // ── 5. Info Rekening bank level PR (untuk non service_part/incident/pajak/kir/asuransi) ─
    if (!pr.source_type || !['service_part','service_incident','pajak','pajak_perpanjang','kir','kir_perpanjang','asuransi_kendaraan','asuransi_kendaraan_perpanjang'].includes(pr.source_type)) {
        if (pr.nama_bank || pr.no_rekening) {
            html += '<div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3">'
                + '<p class="text-[10px] font-semibold text-amber-600 uppercase tracking-wider mb-2"><i class="bi bi-bank mr-1"></i> Rekening Bank</p>'
                + '<div class="flex flex-wrap gap-x-6 gap-y-1 text-sm">';
            if (pr.nama_bank)     html += '<div><span class="text-[10px] text-gray-400 uppercase block">Bank</span><span class="font-medium text-gray-700">' + pr.nama_bank + '</span></div>';
            if (pr.no_rekening)   html += '<div><span class="text-[10px] text-gray-400 uppercase block">No. Rekening</span><span class="font-mono font-medium text-gray-700">' + pr.no_rekening + '</span></div>';
            if (pr.nama_rekening) html += '<div><span class="text-[10px] text-gray-400 uppercase block">Atas Nama</span><span class="font-medium text-gray-700">' + pr.nama_rekening + '</span></div>';
            html += '</div></div>';
        }
    }

    // ── 6. Info Approval ──────────────────────────────────────
    // ✅ Jangan tampilkan approval info jika PR masih Diajukan (belum ada approval)
    const isStillPending = pr.status === 'Diajukan' || pr.status === 'Pending';
    
    if (!isStillPending) {
        // Untuk partial approval: tampilkan approval info sesuai context
        const hasPartialApproval = items.some(it => it.status_item === 'approved') && 
                                   items.some(it => it.status_item === 'rejected');
        
        let approvalInfos = [];
        
        if (hasPartialApproval && activeTab !== 'semua') {
            // Partial approval: tampilkan approval sesuai tab
            const visibleItems = filterItemsByTab(allItems);
            const hasApprovedVisible = visibleItems.some(it => it.status_item === 'approved');
            const hasRejectedVisible = visibleItems.some(it => it.status_item === 'rejected');
            
            if (hasApprovedVisible && !hasRejectedVisible && pr.approval_approved) {
                // Tab Disetujui: tampilkan approval approved
                approvalInfos.push(pr.approval_approved);
            } else if (hasRejectedVisible && !hasApprovedVisible && pr.approval_rejected) {
                // Tab Ditolak: tampilkan approval rejected
                approvalInfos.push(pr.approval_rejected);
            }
        } else if (activeTab === 'semua' && hasPartialApproval) {
            // Tab Semua dengan partial approval: tampilkan kedua-duanya
            if (pr.approval_approved) approvalInfos.push(pr.approval_approved);
            if (pr.approval_rejected) approvalInfos.push(pr.approval_rejected);
        } else {
            // Non-partial atau single approval: tampilkan approval normal
            if (pr.approval) approvalInfos.push(pr.approval);
        }
        
        // Render approval info(s)
        approvalInfos.forEach(function(ap) {
            if (ap && (ap.oleh || ap.tanggal || ap.catatan)) {
                const isApproved = ap.action === 'approved';
                const apColor = isApproved ? 'green' : 'red';
                const apIcon  = isApproved ? 'fa-check-circle' : 'fa-times-circle';
                const apLabel = isApproved ? 'Disetujui' : 'Ditolak';
                html += '<div class="bg-' + apColor + '-50 border border-' + apColor + '-200 rounded-xl px-4 py-3">'
                    + '<p class="text-[10px] font-semibold text-' + apColor + '-600 uppercase tracking-wide mb-2">'
                    + '<i class="fa ' + apIcon + ' mr-1"></i> Info Approval — ' + apLabel + '</p>'
                    + '<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">';
                if (ap.oleh)    html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Oleh</p><p class="font-semibold text-gray-700">' + ap.oleh + '</p></div>';
                if (ap.tanggal) html += '<div><p class="text-[10px] text-gray-400 uppercase mb-0.5">Tanggal</p><p class="text-gray-700">' + ap.tanggal + '</p></div>';
                if (ap.catatan) html += '<div class="col-span-2 sm:col-span-3"><p class="text-[10px] text-gray-400 uppercase mb-0.5">Catatan</p><p class="text-gray-700">' + ap.catatan + '</p></div>';
                html += '</div></div>';
            }
        });
        
        // Fallback: jika tidak ada approval info tapi ada catatan di PR
        if (approvalInfos.length === 0 && pr.catatan) {
            html += '<div class="bg-red-50 border border-red-100 rounded-xl px-4 py-2.5">'
                + '<p class="text-[10px] text-red-400 font-semibold uppercase tracking-wide mb-0.5">Catatan</p>'
                + '<p class="text-sm text-red-700">' + pr.catatan + '</p></div>';
        }
    }

    content.innerHTML = html;
    } catch (error) {
        console.error('Error in populateDetailModal:', error);
        alert('Terjadi kesalahan saat menampilkan detail: ' + error.message);
        closeDetailModal();
    }
}

function closeDetailModal() {
    const m = document.getElementById('detailModal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.getElementById('detailModal')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeDetailModal(); });

// ── DELETE MODAL ──────────────────────────────────────────────
function triggerDelete(btn) {
    document.getElementById('deleteForm').action = btn.dataset.action;
    document.getElementById('deleteName').innerText = btn.dataset.name || 'ini';
    const m = document.getElementById('deleteModal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeDeleteModal() {
    const m = document.getElementById('deleteModal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.getElementById('deleteModal')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeDeleteModal(); });

// ── POPUP ALERT ───────────────────────────────────────────────
// ── Alert Close Function (Global) ─────────────────────────────
window.closeAlert = function() {
    const overlay = document.getElementById('alertOverlay');
    if (overlay) {
        overlay.style.opacity = '0';
        overlay.style.pointerEvents = 'none';
        const box = document.getElementById('alertBox');
        if (box) box.style.transform = 'translateY(-16px)';
    }
};

// ── Alert Auto-Show ───────────────────────────────────────────
(function() {
    const overlay = document.getElementById('alertOverlay');
    const box     = document.getElementById('alertBox');
    if (!overlay) return;
    setTimeout(() => { overlay.style.opacity='1'; overlay.style.pointerEvents='auto'; box.style.transform='translateY(0)'; }, 80);
    const timer = setTimeout(closeAlert, 4500);
    overlay.addEventListener('click', e => { if (e.target === overlay) closeAlert(); });
})();

// ── APPROVAL MODAL (component) ────────────────────────────────
function openApprovalModal(id) {
    window.dispatchEvent(new CustomEvent('open-approval-modal', { detail: { id } }));
}
function openRejectModal(id) {
    window.dispatchEvent(new CustomEvent('open-approval-modal', { detail: { id, action: 'reject' } }));
}

// ── RESUBMIT REJECTED MODAL (Stub - will be populated later) ──
window.openResubmitRejectedModal = function(id) {
    console.warn('openResubmitRejectedModal called but not yet initialized. Retrying...');
    setTimeout(() => {
        if (window._openResubmitRejectedModalReal) {
            window._openResubmitRejectedModalReal(id);
        } else {
            alert('Modal resubmit belum siap. Silakan refresh halaman.');
        }
    }, 100);
};
window.closeResubmitRejectedModal = function() {};
window.openPerItemApprovalModal = function(id) {
    console.warn('openPerItemApprovalModal called but not yet initialized.');
};

// ── CHARTS ────────────────────────────────────────────────────
const pembayaranChartManager = new ChartManager();
document.addEventListener('chartFilterChange', function(e) {
    if (e.detail.filterId === 'pembayaranChartFilter') {
        const filters = {
            filter_type:   e.detail.filterType,
            start_date:    e.detail.startDate,
            end_date:      e.detail.endDate,
            specific_year: e.detail.specificYear,
            departemen:    e.detail.categoryId ?? '',
        };
        if (!pembayaranChartManager.hasChart('pembayaranBarChart')) {
            initPembayaranCharts(filters);
        } else {
            updatePembayaranCharts(filters);
        }
    }
});
async function initPembayaranCharts(f) {
    try { await pembayaranChartManager.initChartsFromAPI('pembayaran', {pie:'pembayaranPieChart',bar:'pembayaranBarChart',line:'pembayaranLineChart'}, f); } catch(e) {}
}
async function updatePembayaranCharts(f) {
    try { await pembayaranChartManager.updateChartsFromAPI('pembayaran', {pie:'pembayaranPieChart',bar:'pembayaranBarChart',line:'pembayaranLineChart'}, f, {scrollable:f.filter_type==='custom'}); } catch(e) {}
}

// Prevent row click propagation from action buttons
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('td button, td form, td a').forEach(el => {
        el.addEventListener('click', e => e.stopPropagation());
    });
});

// ── AJUKAN ULANG SERVICE ASURANSI MODAL (dari halaman Pembayaran) ──
let _saAjukanId = null;

function openAjukanUlangSAModal(saId, noPr) {
    _saAjukanId = saId;
    document.getElementById('saAjukanPoNumber').textContent = noPr;
    document.getElementById('saAjukanLoading').classList.remove('hidden');
    document.getElementById('saAjukanBody').classList.add('hidden');
    const m = document.getElementById('modalAjukanUlangSA');
    m.classList.remove('hidden'); m.classList.add('flex');

    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    fetch('/admin/service-asuransi/' + saId + '/ajukan-ulang', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
    })
    .then(r => r.json())
    .then(function(data) {
        if (!data.success) throw new Error(data.message || 'Gagal memuat data');
        renderSaAjukanForm(data);
        document.getElementById('saAjukanLoading').classList.add('hidden');
        document.getElementById('saAjukanBody').classList.remove('hidden');
    })
    .catch(function(err) {
        document.getElementById('saAjukanLoading').innerHTML =
            '<div class="text-center text-red-500 py-8 px-6"><i class="fa fa-exclamation-triangle text-xl mb-2 block"></i><p class="text-sm">' + err.message + '</p></div>';
    });
}

function renderSaAjukanForm(data) {
    document.getElementById('saAjukanKendaraan').textContent = data.kendaraan || '-';
    document.getElementById('saAjukanNamaAsuransi').textContent = (data.nama_asuransi || '') + (data.tanggal_service ? ' • ' + data.tanggal_service : '');
    const catatanEl = document.getElementById('saAjukanCatatan');
    if (data.catatan_penolakan) {
        catatanEl.textContent = 'Alasan penolakan: ' + data.catatan_penolakan;
        catatanEl.classList.remove('hidden');
    } else {
        catatanEl.classList.add('hidden');
    }

    // Set hidden fields
    document.getElementById('saAjukanKendaraanId').value   = data.kendaraan_id   || '';
    document.getElementById('saAjukanTglService').value    = data.tanggal_service || '';
    document.getElementById('saAjukanKilometer').value     = data.kilometer       || '';
    document.getElementById('saAjukanPeriodeMulai').value  = data.periode_mulai   || '';
    document.getElementById('saAjukanPeriodeSelesai').value= data.periode_selesai || '';
    document.getElementById('saAjukanNamaAsuransiHidden').value = data.nama_asuransi || '';

    // Render kejadian
    const container = document.getElementById('saAjukanKejadianContainer');
    container.innerHTML = '';
    (data.kejadians || []).forEach(function(kej, idx) {
        renderSaKejadian(container, idx, kej);
    });
    updateSaTotalBiaya();
}

let _saKejCount = 0;
function renderSaKejadian(container, idx, kej) {
    const div = document.createElement('div');
    div.id = 'sa-kej-' + idx;
    div.className = 'bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3';

    // Lampiran lama — tampil read-only, kirim via hidden inputs
    const lampiranLama = kej.lampiran_existing || [];

    // Hidden inputs agar lampiran lama ikut terkirim ke server
    const hiddenLampiranInputs = lampiranLama.map(function(lf, li) {
        const path = lf.path || '';
        const name = (lf.original_name || path.split('/').pop()).replace(/"/g, '&quot;');
        const ext  = lf.extension || path.split('.').pop();
        const size = lf.size || 0;
        if (!path) return '';
        return '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][path]"          value="' + path.replace(/"/g, '&quot;') + '">'
             + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][original_name]" value="' + name + '">'
             + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][extension]"     value="' + ext + '">'
             + '<input type="hidden" name="kejadians[' + idx + '][lampiran_lama][' + li + '][size]"          value="' + size + '">';
    }).join('');

    let lampiranLamaHtml = '';
    if (lampiranLama.length > 0) {
        lampiranLamaHtml = '<div class="flex flex-wrap gap-1.5">'
            + lampiranLama.map(function(lf) {
                const path = lf.path || '';
                const name = lf.original_name || path.split('/').pop();
                const ext  = (lf.extension || '').toLowerCase();
                const isImg = ['jpg','jpeg','png','webp'].includes(ext);
                const icon  = isImg ? 'fa-image text-blue-400' : (ext === 'pdf' ? 'fa-file-pdf text-red-400' : 'fa-paperclip text-gray-400');
                const url   = path ? '/storage/' + path : null;
                if (!url) return '';
                return '<a href="' + url + '" target="_blank"'
                    + ' class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-white border border-gray-200 text-blue-600 hover:bg-blue-50"'
                    + ' title="' + name + '">'
                    + '<i class="fa ' + icon + ' text-[9px]"></i>'
                    + '<span class="truncate max-w-[160px]">' + name + '</span></a>';
            }).join('') + '</div>';
    } else {
        lampiranLamaHtml = '<p class="text-xs text-gray-400 italic">Tidak ada lampiran</p>';
    }

    div.innerHTML = `
        ${hiddenLampiranInputs}
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-600">Kejadian #${idx + 1}</span>
            <button type="button" onclick="removeSaKejadian(${idx})"
                class="w-6 h-6 rounded-lg bg-red-100 text-red-500 hover:bg-red-200 flex items-center justify-center text-xs">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="grid grid-cols-2 gap-3">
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
                    onchange="updateSaTotalBiaya()" oninput="updateSaTotalBiaya()"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 bg-white">
            </div>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-500 mb-1.5">
                <i class="fa fa-paperclip text-gray-400 mr-1"></i>Lampiran
            </p>
            ${lampiranLamaHtml}
        </div>
    `;
    container.appendChild(div);
}

function removeSaKejadian(idx) {
    document.getElementById('sa-kej-' + idx)?.remove();
    updateSaTotalBiaya();
}

function addSaKejadian() {
    const container = document.getElementById('saAjukanKejadianContainer');
    const idx = container.children.length + (_saKejCount++);
    renderSaKejadian(container, idx, {});
}

function updateSaTotalBiaya() {
    let total = 0;
    document.querySelectorAll('#saAjukanKejadianContainer [name$="[biaya]"]').forEach(function(inp) {
        total += parseInt(inp.value || 0);
    });
    const el = document.getElementById('saTotalBiaya');
    if (el) el.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function closeAjukanUlangSAModal() {
    document.getElementById('modalAjukanUlangSA').classList.add('hidden');
    document.getElementById('modalAjukanUlangSA').classList.remove('flex');
    _saAjukanId = null;
    _saKejCount = 0;
}

async function submitAjukanUlangSA() {
    if (!_saAjukanId) return;
    const btn   = document.getElementById('saAjukanSubmitBtn');
    const form  = document.getElementById('saAjukanForm');
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';

    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';

    const formData = new FormData(form);
    formData.append('_token', token);

    try {
        const res    = await fetch('/admin/service-asuransi/' + _saAjukanId + '/ajukan-ulang-submit', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
            closeAjukanUlangSAModal();
            window.location.reload();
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

document.getElementById('modalAjukanUlangSA')?.addEventListener('click', function(e) {
    if (e.target === this) closeAjukanUlangSAModal();
});

// ── RESUBMIT REJECTED ITEMS MODAL ────────────────────────────
// Digunakan untuk: service_part (Ditolak / Disetujui+rejected),
//                 service_incident (Disetujui+rejected),
//                 service_asuransi (Disetujui+rejected),
//                 gps / gps_perpanjang (Disetujui+rejected)

let _rrmPembayaranId = null;

function openResubmitRejectedModal(pembayaranId) {
    _rrmPembayaranId = pembayaranId;

    // Reset state modal
    document.getElementById('rrm-no-pr').textContent = '—';
    document.getElementById('rrm-loading').classList.remove('hidden');
    document.getElementById('rrm-error').classList.add('hidden');
    document.getElementById('rrm-form').classList.add('hidden');
    document.getElementById('rrm-catatan-wrap').classList.add('hidden');
    document.getElementById('rrm-items-container').innerHTML = '';

    // Buka modal
    const modal = document.getElementById('resubmitRejectedModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    // Fetch data item rejected
    fetch('/admin/pembayaran/' + pembayaranId + '/rejected-items', {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(function(data) {
        if (!data.success) throw new Error(data.message || 'Gagal memuat data.');

        // Set no_pr di header
        document.getElementById('rrm-no-pr').textContent = data.no_pr || '—';

        // Set form action
        const form = document.getElementById('rrm-form');
        form.action = '/admin/pembayaran/' + pembayaranId + '/resubmit-rejected-items';

        // Tampilkan catatan penolakan PR-level jika ada
        if (data.catatan_pr) {
            document.getElementById('rrm-catatan-pr').textContent = data.catatan_pr;
            document.getElementById('rrm-catatan-wrap').classList.remove('hidden');
        }

        // Render items
        const container = document.getElementById('rrm-items-container');
        const srcType   = data.source_type;
        const isServicePart     = srcType === 'service_part';
        const isServiceIncident = srcType === 'service_incident';
        const isGps             = srcType === 'gps' || srcType === 'gps_perpanjang';
        const hasBank           = isServicePart || isServiceIncident || isGps;

        data.items.forEach(function(item, i) {
            const div = document.createElement('div');
            div.className = 'border border-gray-200 rounded-xl overflow-hidden';

            // Item header
            let headerHtml = `
                <div class="flex items-center gap-2 px-4 py-3 bg-red-50/60 border-b border-red-100">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-100 text-red-700">
                        <i class="fa fa-times-circle text-[9px]"></i> Ditolak
                    </span>
                    <span class="text-sm font-semibold text-gray-800">${_escHtml(item.nama)}</span>
                </div>`;

            // Alasan tolak per item
            if (item.catatan_tolak) {
                headerHtml += `
                <div class="px-4 py-2 bg-yellow-50 border-b border-yellow-100 flex items-start gap-2">
                    <i class="fa fa-comment-dots text-yellow-500 text-xs mt-0.5 flex-shrink-0"></i>
                    <p class="text-xs text-yellow-700"><span class="font-semibold">Alasan:</span> ${_escHtml(item.catatan_tolak)}</p>
                </div>`;
            }

            // Form fields
            headerHtml += `<div class="px-4 py-3 grid grid-cols-1 gap-3">`;

            // ── INFO BOX: Mode Edit (tampilkan di item pertama) ──
            if (i === 0) {
                headerHtml += `
                <div class="bg-blue-50 border border-blue-200 rounded-lg px-3 py-2.5 mb-2">
                    <p class="text-xs text-blue-600 font-semibold mb-1"><i class="fa fa-info-circle"></i> Mode Edit — Ajukan Ulang</p>
                    <p class="text-xs text-gray-600">Hanya <strong>Biaya</strong> yang dapat diubah${isServicePart ? ' dan <strong>Supplier</strong>' : ''}. Data lainnya tetap sesuai pengajuan sebelumnya.</p>
                </div>`;
            }

            // Hidden idx
            headerHtml += `<input type="hidden" name="items[${i}][idx]" value="${item.idx}">`;

            // ── Hidden fields untuk bank (GPS & Service) ──────────────────────
            if (hasBank) {
                const atasNamaField = isGps ? 'nama_pemilik' : 'nama_rekening';
                const atasNamaValue = isGps ? (item.nama_pemilik || '') : (item.nama_rekening || '');
                headerHtml += `
                <input type="hidden" name="items[${i}][nama_bank]" value="${_escAttr(item.nama_bank || '')}">
                <input type="hidden" name="items[${i}][no_rekening]" value="${_escAttr(item.no_rekening || '')}">
                <input type="hidden" name="items[${i}][${atasNamaField}]" value="${_escAttr(atasNamaValue)}">`;
            }

            // Biaya — service_part juga tampilkan supplier di kolom kanan
            if (isServicePart) {
                // Supplier dropdown di kolom kanan biaya (EDITABLE untuk service_part)
                let supplierOptions = '<option value="">— Pilih Supplier —</option>';
                (window.__rrmSuppliers || []).forEach(function(s) {
                    const sel = s.id == item.supplier_id ? 'selected' : '';
                    supplierOptions += `<option value="${s.id}" ${sel}>${_escHtml(s.nama)}</option>`;
                });
                headerHtml += `
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Biaya (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="items[${i}][biaya]" value="${item.biaya}"
                            min="0" required
                            onchange="updateRRMTotal()" oninput="updateRRMTotal()"
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-amber-200 focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Supplier</label>
                        <select name="items[${i}][supplier_id]"
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-amber-200 focus:border-amber-400">
                            ${supplierOptions}
                        </select>
                    </div>
                </div>`;
            } else {
                // service_incident / service_asuransi / GPS — biaya saja (full width), SUPPLIER HIDDEN
                if (isServicePart === false && (item.supplier_id || item.supplier_id === 0)) {
                    headerHtml += `<input type="hidden" name="items[${i}][supplier_id]" value="${item.supplier_id}">`;
                }
                headerHtml += `
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Biaya (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="items[${i}][biaya]" value="${item.biaya}"
                        min="0" required
                        onchange="updateRRMTotal()" oninput="updateRRMTotal()"
                        class="w-full text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-amber-200 focus:border-amber-400">
                </div>`;
            }

            // Keterangan — hanya untuk service_part (service_incident & service_asuransi tidak), HIDDEN
            if (isServicePart) {
                headerHtml += `
                <input type="hidden" name="items[${i}][keterangan]" value="${_escAttr(item.keterangan || '')}">`;
            }

            headerHtml += `</div>`; // end grid
            div.innerHTML = headerHtml;
            container.appendChild(div);
        });

        // Tampilkan form, sembunyikan loading
        document.getElementById('rrm-loading').classList.add('hidden');
        document.getElementById('rrm-form').classList.remove('hidden');
        
        // Hitung dan tampilkan total dari items yang di-return (hanya item rejected)
        updateRRMTotal();
    })
    .catch(function(err) {
        document.getElementById('rrm-loading').classList.add('hidden');
        document.getElementById('rrm-error-msg').textContent = err.message || 'Terjadi kesalahan.';
        document.getElementById('rrm-error').classList.remove('hidden');
    });
}

function updateRRMTotal() {
    // Hitung total dari input biaya yang ada di form
    let total = 0;
    document.querySelectorAll('#rrm-items-container input[name$="[biaya]"]').forEach(function(inp) {
        total += parseInt(inp.value) || 0;
    });
    document.getElementById('rrm-total-display').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function closeResubmitRejectedModal() {
    const modal = document.getElementById('resubmitRejectedModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    _rrmPembayaranId = null;
}

// Handle submit: disable tombol saat loading
document.getElementById('rrm-form')?.addEventListener('submit', function(e) {
    const btn = document.getElementById('rrm-submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin text-xs"></i> Mengajukan...';
});

// Helper escape HTML
function _escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}
function _escAttr(str) {
    return String(str).replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

// ══════════════════════════════════════════════════════════════
// MODAL EDIT & AJUKAN ULANG PEMBAYARAN (PAJAK/KIR/ASURANSI)
// ══════════════════════════════════════════════════════════════

let _rpmPembayaranId = null;
let _rpmSourceType = null;

function openResubmitPembayaranModal(pembayaranId, sourceType) {
    _rpmPembayaranId = pembayaranId;
    _rpmSourceType = sourceType;

    // Reset state modal
    document.getElementById('rpm-no-pr').textContent = '—';
    document.getElementById('rpm-loading').classList.remove('hidden');
    document.getElementById('rpm-error').classList.add('hidden');
    document.getElementById('rpm-form').classList.add('hidden');
    document.getElementById('rpm-catatan-wrap').classList.add('hidden');
    document.getElementById('rpm-form-fields').innerHTML = '';

    // Buka modal
    const modal = document.getElementById('resubmitPembayaranModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    // Fetch data source record
    fetch('/admin/pembayaran/' + pembayaranId + '/source-data', {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(function(data) {
        if (!data.success) throw new Error(data.message || 'Gagal memuat data.');

        // Set no_pr di header
        document.getElementById('rpm-no-pr').textContent = data.no_pr || '—';

        // Set form action
        const form = document.getElementById('rpm-form');
        form.action = '/admin/pembayaran/' + pembayaranId + '/resubmit-rejected-items';

        // Tampilkan catatan penolakan jika ada
        if (data.catatan) {
            document.getElementById('rpm-catatan').textContent = data.catatan;
            document.getElementById('rpm-catatan-wrap').classList.remove('hidden');
        }

        // Render form fields berdasarkan tipe
        const container = document.getElementById('rpm-form-fields');
        const record = data.record;

        if (['pajak', 'pajak_perpanjang'].includes(sourceType)) {
            container.innerHTML = renderFormPajak(record, sourceType);
            // Trigger auto-calculate jatuh tempo setelah DOM ready
            setTimeout(function() {
                updateRpmJatuhTempo();
                console.log('Auto-calc triggered for Pajak');
            }, 100);
        } else if (['kir', 'kir_perpanjang'].includes(sourceType)) {
            container.innerHTML = renderFormKir(record, sourceType);
            // Trigger auto-calculate masa berlaku setelah DOM ready
            setTimeout(function() {
                updateRpmMasaBerlaku();
                console.log('Auto-calc triggered for KIR');
            }, 100);
        } else if (['asuransi_kendaraan', 'asuransi_kendaraan_perpanjang'].includes(sourceType)) {
            container.innerHTML = renderFormAsuransi(record, sourceType);
            // Trigger auto-calculate tgl berakhir setelah DOM ready
            setTimeout(function() {
                updateRpmTglBerakhir();
                console.log('Auto-calc triggered for Asuransi');
            }, 100);
        }

        // Tampilkan form, sembunyikan loading
        document.getElementById('rpm-loading').classList.add('hidden');
        document.getElementById('rpm-form').classList.remove('hidden');
    })
    .catch(function(err) {
        document.getElementById('rpm-loading').classList.add('hidden');
        document.getElementById('rpm-error-msg').textContent = err.message || 'Terjadi kesalahan.';
        document.getElementById('rpm-error').classList.remove('hidden');
    });
}

function renderFormPajak(record, sourceType = 'pajak') {
    return `
        <input type="hidden" name="source_type" value="${sourceType}">
        
        <!-- Hidden fields: data yang tidak boleh diubah saat edit -->
        <input type="hidden" name="nama_pemilik" value="${_escAttr(record.nama_pemilik || '')}">
        <input type="hidden" name="nama_bank" value="${_escAttr(record.nama_bank || '')}">
        <input type="hidden" name="no_rekening" value="${_escAttr(record.no_rekening || '')}">
        
        <!-- Info box: Mode Edit -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-4">
            <p class="text-xs text-blue-600 font-semibold mb-1"><i class="fa fa-info-circle"></i> Mode Edit — Ajukan Ulang</p>
            <p class="text-xs text-gray-600">Hanya <strong>Nominal</strong> dan <strong>Tanggal</strong> yang dapat diubah. Data rekening bank tetap sesuai pengajuan sebelumnya.</p>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Tanggal Ketentuan Bayar <span class="text-red-500">*</span></label>
                <input type="date" id="rpm_tanggal_bayar" name="tanggal_bayar" value="${record.tanggal_bayar || ''}" required
                    onchange="updateRpmJatuhTempo()"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Jatuh Tempo <span class="text-gray-400 font-normal">(auto +1 tahun)</span></label>
                <input type="date" id="rpm_jatuh_tempo" name="jatuh_tempo" value="${record.jatuh_tempo || ''}" readonly
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
            </div>
        </div>

        <div class="mt-4">
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nominal (Rp) <span class="text-red-500">*</span></label>
            <input type="number" name="nominal" value="${record.nominal || 0}" required min="0"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-200">
        </div>
    `;
}

function renderFormKir(record, sourceType = 'kir') {
    return `
        <input type="hidden" name="source_type" value="${sourceType}">
        
        <!-- Hidden fields: data yang tidak boleh diubah saat edit -->
        <input type="hidden" name="no_uji" value="${_escAttr(record.no_uji || record.no_kir || '')}">
        <input type="hidden" name="nama_bank" value="${_escAttr(record.nama_bank || '')}">
        <input type="hidden" name="no_rekening" value="${_escAttr(record.no_rekening || '')}">
        
        <!-- Info box: Mode Edit -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-4">
            <p class="text-xs text-blue-600 font-semibold mb-1"><i class="fa fa-info-circle"></i> Mode Edit — Ajukan Ulang</p>
            <p class="text-xs text-gray-600">Hanya <strong>Biaya</strong> dan <strong>Tanggal</strong> yang dapat diubah. Data rekening bank dan No. Uji tetap sesuai pengajuan sebelumnya.</p>
        </div>
        
        <!-- Info box: Preview Estimasi (akan di-update otomatis saat ubah tanggal) -->
        <div id="rpm_kir_preview_box" class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 mb-4">
            <p class="text-xs text-amber-700 font-semibold mb-2"><i class="fa fa-calendar-check"></i> Preview Hasil Perhitungan</p>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div>
                    <span class="text-gray-600">Tanggal Ketentuan Bayar:</span>
                    <p id="rpm_preview_tanggal_ketentuan" class="font-bold text-gray-800 mt-0.5">—</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Tanggal Bayar - 1 bulan</p>
                </div>
                <div>
                    <span class="text-gray-600">Masa Berlaku Baru:</span>
                    <p id="rpm_preview_masa_berlaku" class="font-bold text-gray-800 mt-0.5">—</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Tanggal Bayar + 6 bulan</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Tanggal Bayar <span class="text-red-500">*</span></label>
                <input type="date" id="rpm_tanggal_bayar_kir" name="tanggal_bayar" value="${record.tanggal_bayar || ''}" required
                    onchange="updateRpmMasaBerlaku()"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Masa Berlaku s/d <span class="text-gray-400 font-normal">(auto +6 bulan)</span></label>
                <input type="date" id="rpm_masa_berlaku" name="masa_berlaku" value="${record.masa_berlaku || ''}" readonly
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
            </div>
        </div>

        <div class="mt-4">
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Biaya (Rp) <span class="text-red-500">*</span></label>
            <input type="number" name="biaya" value="${record.biaya || 0}" required min="0"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-200">
        </div>
    `;
}

function renderFormAsuransi(record, sourceType = 'asuransi_kendaraan') {
    return `
        <input type="hidden" name="source_type" value="${sourceType}">
        
        <!-- Hidden fields: data yang tidak boleh diubah saat edit -->
        <input type="hidden" name="durasi_bulan" value="${record.durasi_bulan || ''}">
        <input type="hidden" name="nama_bank" value="${_escAttr(record.nama_bank || '')}">
        <input type="hidden" name="no_rekening" value="${_escAttr(record.no_rekening || '')}">
        <input type="hidden" name="nama_rekening" value="${_escAttr(record.nama_rekening || record.nama_pemilik || '')}">
        
        <!-- Info box: Mode Edit -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-4">
            <p class="text-xs text-blue-600 font-semibold mb-1"><i class="fa fa-info-circle"></i> Mode Edit — Ajukan Ulang</p>
            <p class="text-xs text-gray-600">Hanya <strong>Biaya</strong> dan <strong>Tanggal</strong> yang dapat diubah. Data rekening bank tetap sesuai pengajuan sebelumnya.</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Tgl Mulai <span class="text-red-500">*</span></label>
                <input type="date" id="rpm_tgl_mulai" name="tgl_mulai" value="${record.tgl_mulai || ''}" required
                    onchange="updateRpmTglBerakhir()"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Tgl Berakhir <span class="text-gray-400 font-normal">(auto +1 tahun)</span></label>
                <input type="date" id="rpm_tgl_berakhir" name="tgl_berakhir" value="${record.tgl_berakhir || ''}" readonly
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
            </div>
        </div>

        <div class="mt-4">
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Biaya (Rp) <span class="text-red-500">*</span></label>
            <input type="number" name="biaya" value="${record.biaya || record.premi || 0}" required min="0"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-200">
        </div>
    `;
}

function closeResubmitPembayaranModal() {
    const modal = document.getElementById('resubmitPembayaranModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    _rpmPembayaranId = null;
    _rpmSourceType = null;
}

// ── AUTO-CALCULATE FUNCTIONS (clone from PO resubmitSimpleModal) ──────────
// Auto-calculate Jatuh Tempo (Tanggal Bayar + 1 tahun) untuk Pajak
function updateRpmJatuhTempo() {
    const tglBayarEl   = document.getElementById('rpm_tanggal_bayar');
    const jatuhTempoEl = document.getElementById('rpm_jatuh_tempo');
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

// Auto-calculate Tgl Berakhir (Tgl Mulai + 1 tahun) untuk Asuransi Kendaraan
function updateRpmTglBerakhir() {
    const tglMulaiEl   = document.getElementById('rpm_tgl_mulai');
    const tglBerakhirEl = document.getElementById('rpm_tgl_berakhir');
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

// Auto-calculate Masa Berlaku (Tanggal Bayar + 6 bulan) untuk KIR
// + Update preview Tanggal Ketentuan Bayar dan Masa Berlaku
function updateRpmMasaBerlaku() {
    const tglBayarEl     = document.getElementById('rpm_tanggal_bayar_kir');
    const masaBerlakuEl  = document.getElementById('rpm_masa_berlaku');
    if (!tglBayarEl || !masaBerlakuEl) return;
    
    const tglBayar = tglBayarEl.value;
    if (!tglBayar) {
        masaBerlakuEl.value = '';
        // Clear preview
        const previewTglKetentuan = document.getElementById('rpm_preview_tanggal_ketentuan');
        const previewMasaBerlaku = document.getElementById('rpm_preview_masa_berlaku');
        if (previewTglKetentuan) previewTglKetentuan.textContent = '—';
        if (previewMasaBerlaku) previewMasaBerlaku.textContent = '—';
        return;
    }
    
    // Masa Berlaku = Tanggal Bayar + 6 bulan
    const dateMasaBerlaku = new Date(tglBayar);
    dateMasaBerlaku.setMonth(dateMasaBerlaku.getMonth() + 6);
    
    // Format YYYY-MM-DD for input
    const mb_yyyy = dateMasaBerlaku.getFullYear();
    const mb_mm   = String(dateMasaBerlaku.getMonth() + 1).padStart(2, '0');
    const mb_dd   = String(dateMasaBerlaku.getDate()).padStart(2, '0');
    masaBerlakuEl.value = mb_yyyy + '-' + mb_mm + '-' + mb_dd;
    
    // Tanggal Ketentuan Bayar = Tanggal Bayar - 1 bulan
    const dateTglKetentuan = new Date(tglBayar);
    dateTglKetentuan.setMonth(dateTglKetentuan.getMonth() - 1);
    
    // Update preview display (format DD/MM/YYYY)
    const previewTglKetentuan = document.getElementById('rpm_preview_tanggal_ketentuan');
    const previewMasaBerlaku = document.getElementById('rpm_preview_masa_berlaku');
    
    if (previewTglKetentuan) {
        const tk_dd = String(dateTglKetentuan.getDate()).padStart(2, '0');
        const tk_mm = String(dateTglKetentuan.getMonth() + 1).padStart(2, '0');
        const tk_yyyy = dateTglKetentuan.getFullYear();
        previewTglKetentuan.textContent = `${tk_dd}/${tk_mm}/${tk_yyyy}`;
    }
    
    if (previewMasaBerlaku) {
        previewMasaBerlaku.textContent = `${mb_dd}/${mb_mm}/${mb_yyyy}`;
    }
}

// Handle submit: disable tombol saat loading
document.getElementById('rpm-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('rpm-submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin text-xs"></i> Mengajukan...';
    
    // Submit via FormData untuk handle file upload
    const formData = new FormData(this);
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: { 
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('Berhasil mengajukan ulang!');
            closeResubmitPembayaranModal();
            location.reload(); // Refresh halaman untuk update tabel
        } else {
            alert('Gagal: ' + (data.message || 'Terjadi kesalahan'));
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-paper-plane text-xs"></i> Ajukan Ulang';
        }
    })
    .catch(err => {
        alert('Error: ' + err.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-paper-plane text-xs"></i> Ajukan Ulang';
    });
});

// Helper escape HTML
function _escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}
function _escAttr(str) {
    return String(str).replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

// ══════════════════════════════════════════════════════════════
// EXPOSE FUNCTIONS TO GLOBAL SCOPE (for inline onclick handlers)
// ══════════════════════════════════════════════════════════════
window.toggleGroup = toggleGroup;
window.toggleRowExpand = toggleRowExpand;
window.toggleGroupCheck = toggleGroupCheck;
window.openBulkApproveModal = openBulkApproveModal;
window.closeBulkApproveModal = closeBulkApproveModal;
window.toggleApproveAll = toggleApproveAll;
window.updateApproveCount = updateApproveCount;
window.submitBulkApprove = submitBulkApprove;
window.openBulkRejectModal = openBulkRejectModal;
window.closeBulkRejectModal = closeBulkRejectModal;
window.toggleRejectAll = toggleRejectAll;
window.syncRejectAllAlasan = syncRejectAllAlasan;
window.updateRejectCount = updateRejectCount;
window.submitBulkReject = submitBulkReject;
window.openSingleApproveModal = openSingleApproveModal;
window.closeSingleApproveModal = closeSingleApproveModal;
window.openSingleRejectModal = openSingleRejectModal;
window.closeSingleRejectModal = closeSingleRejectModal;
window.openApproveServiceModal = openApproveServiceModal;
window.closeApproveServiceModal = closeApproveServiceModal;
window.openTolakModal = openTolakModal;
window.closeTolakModal = closeTolakModal;
window.openDetailModal = openDetailModal;
window.closeDetailModal = closeDetailModal;
window.triggerDelete = triggerDelete;
window.closeDeleteModal = closeDeleteModal;
window.closeAlert = closeAlert;
window.openApprovalModal = openApprovalModal;
window.openRejectModal = openRejectModal;
window.openAjukanUlangSAModal = openAjukanUlangSAModal;
window.closeAjukanUlangSAModal = closeAjukanUlangSAModal;
window.addSaKejadian = addSaKejadian;
window.removeSaKejadian = removeSaKejadian;
window.updateSaTotalBiaya = updateSaTotalBiaya;
window.submitAjukanUlangSA = submitAjukanUlangSA;
window._openResubmitRejectedModalReal = openResubmitRejectedModal;
window.openResubmitRejectedModal = openResubmitRejectedModal;
window.closeResubmitRejectedModal = closeResubmitRejectedModal;
window.updateRRMTotal = updateRRMTotal;
window.openResubmitPembayaranModal = openResubmitPembayaranModal;
window.closeResubmitPembayaranModal = closeResubmitPembayaranModal;
window.updateRpmJatuhTempo = updateRpmJatuhTempo;
window.updateRpmTglBerakhir = updateRpmTglBerakhir;
window.updateRpmMasaBerlaku = updateRpmMasaBerlaku;
window.openPerItemApprovalModal = openPerItemApprovalModal;
window.closePerItemApprovalModal = closePerItemApprovalModal;
window.setPiaDecision = setPiaDecision;
window.updatePiaBuktiLabel = updatePiaBuktiLabel;
window.submitPerItemApproval = submitPerItemApproval;

// ══════════════════════════════════════════════════════════════
// END OF ISOLATED PEMBAYARAN SCRIPTS
// Version: 1.0.1 - Fixed cache issue, resubmit forms working
// ══════════════════════════════════════════════════════════════
})(); // End IIFE
</script>
<?php $__env->stopPush(); ?>


<div id="modalPerItemApproval" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-800">Approve / Reject Items</h3>
                <p class="text-sm text-gray-500 mt-0.5">PR: <span id="pia-no-pr" class="font-mono font-semibold text-blue-600"></span></p>
            </div>
            <button onclick="closePerItemApprovalModal()" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center">
                <i class="fa fa-times text-sm"></i>
            </button>
        </div>

        
        <div id="pia-loading" class="flex items-center justify-center py-16">
            <div class="flex flex-col items-center gap-2 text-gray-400">
                <i class="fa fa-spinner fa-spin text-2xl"></i>
                <p class="text-sm">Memuat data items...</p>
            </div>
        </div>

        
        <form id="pia-form" method="POST" enctype="multipart/form-data" class="hidden flex-1 overflow-y-auto flex flex-col">
            <?php echo csrf_field(); ?>
            <div class="px-6 pt-4 pb-2">
                <div class="bg-blue-50 border border-blue-200 rounded-xl px-4 py-2.5 text-xs text-blue-700 mb-3">
                    <i class="fa fa-info-circle mr-1"></i>
                    <span id="pia-kendaraan"></span>
                </div>
                <div id="pia-items-container" class="space-y-3"></div>
            </div>
            <div class="border-t border-gray-100 px-6 py-4 flex gap-2 flex-shrink-0">
                <button type="button" onclick="closePerItemApprovalModal()"
                    class="flex-1 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl py-2.5 hover:bg-gray-50">
                    Batal
                </button>
                <button type="button" id="pia-submit-btn" onclick="submitPerItemApproval()"
                    class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-green-600 hover:bg-green-700 rounded-xl py-2.5">
                    <i class="fa fa-check"></i> Konfirmasi Keputusan
                </button>
            </div>
        </form>

        <div id="pia-error" class="hidden px-6 py-8 text-center text-red-500 text-sm">
            <i class="fa fa-exclamation-triangle text-2xl mb-2 block"></i>
            <span id="pia-error-msg"></span>
        </div>
    </div>
</div>

<script>
let _piaPembayaranId = null;
let _piaItems = [];
let _piaDecisions = {}; // { idx: 'approved'|'rejected' }

function openApprovalModal(id) {
    _piaPembayaranId = id;
    _piaItems = [];
    _piaDecisions = {};

    document.getElementById('pia-no-pr').textContent = '—';
    document.getElementById('pia-loading').classList.remove('hidden');
    document.getElementById('pia-form').classList.add('hidden');
    document.getElementById('pia-error').classList.add('hidden');
    document.getElementById('pia-items-container').innerHTML = '';

    const m = document.getElementById('modalPerItemApproval');
    m.classList.remove('hidden'); m.classList.add('flex');

    fetch('/admin/pembayaran/' + id + '/approval-items', {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(function(data) {
        if (!data.success) throw new Error(data.message || 'Gagal memuat data.');

        document.getElementById('pia-no-pr').textContent = data.no_pr || '—';
        document.getElementById('pia-kendaraan').textContent = data.kendaraan || '-';

        // Set form action
        document.getElementById('pia-form').action = '/admin/pembayaran/' + id + '/approve-items';

        _piaItems = data.items || [];
        const isServicePart = ['service_part', 'service_incident'].includes(data.source_type);
        const container = document.getElementById('pia-items-container');

        _piaItems.forEach(function(item, i) {
            const idx = item.idx;
            _piaDecisions[idx] = 'approved'; // default: semua approved

            const card = document.createElement('div');
            card.id = 'pia-card-' + idx;
            card.className = 'border border-green-200 rounded-xl overflow-hidden bg-green-50/20';

            card.innerHTML = `
                <input type="hidden" name="items[${i}][idx]" value="${idx}">
                <input type="hidden" id="pia-action-${idx}" name="items[${i}][action]" value="approved">
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-semibold text-gray-800">${_escH(item.nama)}</span>
                            ${item.category ? '<span class="text-[10px] bg-orange-100 text-orange-700 px-1.5 py-0.5 rounded font-semibold">' + _escH(item.category) + '</span>' : ''}
                        </div>
                        <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-3">
                            <span class="font-semibold text-emerald-600">Rp ${parseInt(item.biaya).toLocaleString('id-ID')}</span>
                            ${item.nama_bank ? '<span>' + _escH(item.nama_bank) + ' · ' + _escH(item.no_rekening || '-') + '</span>' : ''}
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 flex-shrink-0 ml-3">
                        <button type="button" onclick="setPiaDecision(${idx}, 'approved')"
                            id="pia-btn-approve-${idx}"
                            class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-green-600 text-white">
                            <i class="fa fa-check text-[10px]"></i> Approve
                        </button>
                        <button type="button" onclick="setPiaDecision(${idx}, 'rejected')"
                            id="pia-btn-reject-${idx}"
                            class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-gray-100 text-gray-500 hover:bg-red-100 hover:text-red-600 border border-gray-200">
                            <i class="fa fa-times text-[10px]"></i> Reject
                        </button>
                    </div>
                </div>
                ${isServicePart ? `
                
                <div id="pia-bukti-wrap-${idx}" class="px-4 pb-3 pt-1 border-t border-green-100 bg-green-50/40">
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                        Bukti Pembayaran <span class="text-red-400">*</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer border border-dashed border-green-300 hover:border-green-400 bg-white rounded-lg px-3 py-2 transition-colors">
                        <i class="fa fa-paperclip text-green-500 text-sm"></i>
                        <span id="pia-bukti-label-${idx}" class="text-xs text-gray-500 flex-1">Klik untuk pilih file...</span>
                        <input type="file" name="items[${i}][bukti]" id="pia-bukti-input-${idx}"
                            accept="image/*,application/pdf" class="hidden"
                            onchange="updatePiaBuktiLabel(${idx})">
                    </label>
                </div>
                ` : ''}
                
                <div id="pia-reject-panel-${idx}" class="hidden px-4 pb-3 pt-1 border-t border-red-100 bg-red-50/30">
                    <label class="block text-[10px] font-semibold text-red-500 uppercase tracking-wide mb-1.5">
                        Alasan Penolakan <span class="text-red-400">*</span>
                    </label>
                    <textarea name="items[${i}][catatan]" id="pia-catatan-${idx}" rows="2"
                        placeholder="Tulis alasan penolakan..."
                        class="w-full text-xs px-3 py-2 border border-red-200 rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-red-100 bg-white"></textarea>
                </div>`;

            container.appendChild(card);
        });

        document.getElementById('pia-loading').classList.add('hidden');
        document.getElementById('pia-form').classList.remove('hidden');
    })
    .catch(function(err) {
        document.getElementById('pia-loading').classList.add('hidden');
        document.getElementById('pia-error-msg').textContent = err.message || 'Terjadi kesalahan.';
        document.getElementById('pia-error').classList.remove('hidden');
    });
}

function setPiaDecision(idx, action) {
    _piaDecisions[idx] = action;
    const card = document.getElementById('pia-card-' + idx);
    const actionInput = document.getElementById('pia-action-' + idx);
    const btnApprove = document.getElementById('pia-btn-approve-' + idx);
    const btnReject = document.getElementById('pia-btn-reject-' + idx);
    const buktiWrap = document.getElementById('pia-bukti-wrap-' + idx);
    const rejectPanel = document.getElementById('pia-reject-panel-' + idx);

    if (actionInput) actionInput.value = action;

    if (action === 'approved') {
        card.className = 'border border-green-200 rounded-xl overflow-hidden bg-green-50/20';
        btnApprove.className = 'inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-green-600 text-white';
        btnReject.className = 'inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-gray-100 text-gray-500 hover:bg-red-100 hover:text-red-600 border border-gray-200';
        if (buktiWrap) buktiWrap.classList.remove('hidden');
        if (rejectPanel) rejectPanel.classList.add('hidden');
    } else {
        card.className = 'border border-red-200 rounded-xl overflow-hidden bg-red-50/20';
        btnApprove.className = 'inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-gray-100 text-gray-500 hover:bg-green-100 hover:text-green-600 border border-gray-200';
        btnReject.className = 'inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-red-600 text-white';
        if (buktiWrap) buktiWrap.classList.add('hidden');
        if (rejectPanel) rejectPanel.classList.remove('hidden');
    }
}

function updatePiaBuktiLabel(idx) {
    const input = document.getElementById('pia-bukti-input-' + idx);
    const label = document.getElementById('pia-bukti-label-' + idx);
    if (input && input.files.length > 0) {
        label.textContent = '✓ ' + input.files[0].name;
        label.classList.add('text-green-700');
    }
}

async function submitPerItemApproval() {
    if (!_piaPembayaranId) return;

    // Validasi: approved harus ada bukti, rejected harus ada catatan
    let valid = true;
    for (const item of _piaItems) {
        const idx = item.idx;
        const action = _piaDecisions[idx];
        if (action === 'approved') {
            const buktiInput = document.getElementById('pia-bukti-input-' + idx);
            if (buktiInput && buktiInput.files.length === 0) {
                alert('Item "' + item.nama + '" disetujui tapi bukti pembayaran belum diupload.');
                valid = false; break;
            }
        } else {
            const catatanEl = document.getElementById('pia-catatan-' + idx);
            if (catatanEl && !catatanEl.value.trim()) {
                alert('Item "' + item.nama + '" ditolak tapi alasan penolakan belum diisi.');
                catatanEl.focus(); valid = false; break;
            }
        }
    }
    if (!valid) return;

    const btn = document.getElementById('pia-submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';

    const form = document.getElementById('pia-form');
    const formData = new FormData(form);

    try {
        const res = await fetch('/admin/pembayaran/' + _piaPembayaranId + '/approve-items', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });

        // Controller merespon dengan redirect — ikuti redirect
        if (res.redirected) {
            window.location.href = res.url;
            return;
        }

        // Coba parse sebagai JSON (jika ada error response)
        const contentType = res.headers.get('content-type') || '';
        if (contentType.includes('application/json')) {
            const result = await res.json();
            if (!result.success) {
                alert(result.message || 'Terjadi kesalahan.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Keputusan';
                return;
            }
        }

        // Jika response adalah HTML (redirect di-follow), reload
        window.location.reload();
    } catch(e) {
        alert('Terjadi kesalahan jaringan: ' + e.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Keputusan';
    }
}

function closePerItemApprovalModal() {
    const m = document.getElementById('modalPerItemApproval');
    m.classList.add('hidden'); m.classList.remove('flex');
    _piaPembayaranId = null;
}

document.getElementById('modalPerItemApproval')?.addEventListener('click', function(e) {
    if (e.target === this) closePerItemApprovalModal();
});

function _escH(str) {
    if (!str) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>

<?php $__env->stopSection(); ?>





<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/pembayaran/index.blade.php ENDPATH**/ ?>