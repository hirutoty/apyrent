

<?php $__env->startSection('title', 'Data Summary'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6 p-5">

        
        <?php if(session('success')): ?>
            <div
                class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <i class="fa fa-check-circle text-green-500"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <i class="fa fa-exclamation-circle text-red-500"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Summary Invoice</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    Rekap status pembayaran seluruh invoice
                </p>
            </div>

            
            <div class="flex flex-wrap items-center gap-2">

                <a href="<?php echo e(route('summary.pdf')); ?>" target="_blank"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-red-500 text-red-500 rounded-lg bg-transparent hover:bg-red-500 hover:text-white transition-colors">
                    <i class="fa fa-file-pdf"></i>
                    Export PDF
                </a>

                <a href="<?php echo e(route('summary.export.excel', request()->query())); ?>"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-green-600 text-green-600 rounded-lg bg-transparent hover:bg-green-600 hover:text-white transition-colors">
                    <i class="fa fa-file-excel"></i>
                    Export Excel
                </a>

                

            </div>

        </div>

        
        <div class="border-b border-gray-200">
            <nav class="flex gap-0 -mb-px overflow-x-auto">
                <?php
                    $navItems = [
                        ['label' => 'Summary', 'url' => '/admin/summary', 'icon' => 'bi bi-bar-chart-line'],
                        ['label' => 'Penawaran', 'url' => '/admin/penawaran', 'icon' => 'bi bi-file-earmark-richtext'],
                        ['label' => 'Kontrak', 'url' => '/admin/kontrak', 'icon' => 'bi bi-file-earmark-lock'],
                        ['label' => 'Invoice', 'url' => '/admin/invoices', 'icon' => 'bi bi-receipt-cutoff'],
                        ['label' => 'Payments', 'url' => '/admin/payments', 'icon' => 'bi bi-credit-card-2-front'],
                        ['label' => 'Reminders', 'url' => '/admin/reminders', 'icon' => 'bi bi-bell'],
                    ];
                ?>

                <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isActive =
                            request()->is(ltrim($item['url'], '/')) || request()->is(ltrim($item['url'], '/') . '/*');
                    ?>
                    <a href="<?php echo e($item['url']); ?>"
                        class="flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 whitespace-nowrap transition-colors
                            <?php echo e($isActive
                                ? 'border-blue-600 text-blue-600 bg-blue-50/50'
                                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'); ?>">
                        <i class="<?php echo e($item['icon']); ?>"></i>
                        <?php echo e($item['label']); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>









        
        <?php if (isset($component)) { $__componentOriginal1f52b9f47036049feb1cc8fcc04bab07 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f52b9f47036049feb1cc8fcc04bab07 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'summaryChartFilter','defaultFilter' => 'year','showCustomRange' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'summaryChartFilter','defaultFilter' => 'year','showCustomRange' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'summaryChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status Pembayaran','pieId' => 'summaryPieChart','barTitle' => 'Total Tagihan per Periode','barId' => 'summaryBarChart','lineTitle' => 'Trend Tagihan','lineId' => 'summaryLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'summaryChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status Pembayaran','pieId' => 'summaryPieChart','barTitle' => 'Total Tagihan per Periode','barId' => 'summaryBarChart','lineTitle' => 'Trend Tagihan','lineId' => 'summaryLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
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

        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Total Data</p>
                <h2 class="text-3xl font-bold text-blue-600 mt-2"><?php echo e($stats['total']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Paid</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2"><?php echo e($stats['paid']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Partial</p>
                <h2 class="text-3xl font-bold text-yellow-500 mt-2"><?php echo e($stats['partial']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Unpaid</p>
                <h2 class="text-3xl font-bold text-red-500 mt-2"><?php echo e($stats['unpaid']); ?></h2>
            </div>
        </div>

        
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">

            
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 py-3 border-b border-gray-100 bg-gray-50/50">
                <form method="GET" class="flex gap-2 flex-1 flex-wrap">
                    <div class="relative flex-1 min-w-[180px]">
                        <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="Cari invoice, customer, tipe..."
                            class="w-full pl-8 pr-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    
                    <select name="status"
                        class="border border-gray-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 bg-white">
                        <option value="">Semua Status</option>
                        <option value="Paid"    <?php echo e(request('status') === 'Paid'    ? 'selected' : ''); ?>>Paid</option>
                        <option value="Partial" <?php echo e(request('status') === 'Partial' ? 'selected' : ''); ?>>Partial</option>
                        <option value="Unpaid"  <?php echo e(request('status') === 'Unpaid'  ? 'selected' : ''); ?>>Unpaid</option>
                    </select>
                    <button class="bg-gray-800 text-white text-xs px-4 py-1.5 rounded-lg">Cari</button>
                    <?php if(request('search') || request('status')): ?>
                        <a href="<?php echo e(route('summary.index')); ?>"
                            class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50">
                            Reset
                        </a>
                    <?php endif; ?>
                </form>

                
                <div class="relative" id="colToggleWrap">
                    <button onclick="toggleColDropdown()"
                        class="flex items-center gap-1.5 border border-gray-200 rounded-lg px-3 py-1.5 text-xs text-gray-600 bg-white hover:bg-gray-50 whitespace-nowrap">
                        <i class="bi bi-layout-three-columns"></i> Kolom
                        <i class="bi bi-chevron-down text-[10px]"></i>
                    </button>
                    <div id="colDropdown"
                        class="hidden absolute right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 p-3 min-w-[160px] max-h-64 overflow-y-auto">
                        <p class="text-[10px] font-semibold text-gray-400 uppercase mb-2">Tampilkan Kolom</p>
                        <?php $__currentLoopData = [
                            'col-invoice'    => 'Invoice',
                            'col-penawaran'  => 'Penawaran',
                            'col-kontrak'    => 'Kontrak',
                            'col-kendaraan'  => 'Kendaraan',
                            'col-tipe'       => 'Tipe',
                            'col-total'      => 'Total',
                            'col-dibayar'    => 'Dibayar',
                            'col-status'     => 'Status',
                            'col-aksi'       => 'Aksi',
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colId => $colLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="flex items-center gap-2 py-1 cursor-pointer hover:text-blue-600 text-xs text-gray-700">
                            <input type="checkbox" class="col-toggle" data-col="<?php echo e($colId); ?>" checked
                                onchange="toggleColumn('<?php echo e($colId); ?>', this.checked)">
                            <?php echo e($colLabel); ?>

                        </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

            </div>

            
            <div class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $paginator; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kontrakKey => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $firstItem    = $items->first();
                        $kontrak      = $firstItem->kontrak;
                        $noKontrak    = $kontrak?->no_kontrak ?? 'Tanpa Kontrak';
                        $customer     = optional($firstItem->invoice)->customer_name ?? '-';
                        // Ambil total periode dari _total_periode yang sudah dikonversi di controller
                        $totalPeriode = $firstItem->_total_periode ?? $items->count();
                        $anyPartial   = $items->contains(fn($s) => strtolower($s->payment_status) === 'partial');
                        $allPaid      = $items->every(fn($s) => strtolower($s->payment_status) === 'paid');
                        $anyPaid      = $items->contains(fn($s) => strtolower($s->payment_status) === 'paid');
                        $kontrakStatus = $allPaid ? 'Paid' : ($anyPartial || $anyPaid ? 'Partial' : 'Unpaid');
                        $kontrakStatusColor = match($kontrakStatus) {
                            'Paid'    => 'bg-green-100 text-green-700',
                            'Partial' => 'bg-yellow-100 text-yellow-700',
                            default   => 'bg-red-100 text-red-700',
                        };
                        // ✅ FIX: Total kontrak = sum dari subtotal murni (tanpa PPN/PPH)
                        // Bukan dari _grand_total atau total_amount yang sudah include PPN
                        $grandTotal  = $items->sum(fn($s) => $s->_subtotal_amount ?? 0);
                        
                        // Fallback: jika _subtotal_amount tidak ada, gunakan _grand_total atau total_amount
                        if ($grandTotal <= 0) {
                            $grandTotal = $firstItem->_grand_total ?? $items->sum('total_amount');
                        }
                        
                        $grandPaid   = $items->sum('paid_amount');
                        $grandSisa   = max(0, $grandTotal - $grandPaid);  // ✅ Tidak boleh negatif
                        // paidCount = invoice yg sudah ada payment Verified (bukan harus fully paid)
                        $paidCount        = $firstItem->_paid_count ?? $items->filter(fn($s) => strtolower($s->payment_status) === 'paid')->count();
                        // paidPeriodes = total PERIODE yang sudah paid (bisa > paidCount jika multi-periode)
                        $paidPeriodes     = $firstItem->_paid_periodes ?? $items
                            ->filter(fn($s) => strtolower($s->payment_status) === 'paid')
                            ->sum(fn($s) => max((int)($s->periode_count ?? 1), 1));
                        $accordionId = 'acc_' . md5($kontrakKey);
                    ?>
                    <div class="bg-white">
                        
                        <div class="flex items-center justify-between px-5 py-4 hover:bg-gray-50 transition-colors">
                            
                            <button type="button" onclick="toggleAccordion('<?php echo e($accordionId); ?>')"
                                class="flex items-center gap-3 flex-wrap flex-1 text-left min-w-0">
                                <i id="<?php echo e($accordionId); ?>_icon" class="fa fa-chevron-right text-xs text-gray-400 transition-transform duration-200 flex-shrink-0"></i>
                                <span class="font-mono text-sm font-bold text-blue-700"><?php echo e($noKontrak); ?></span>
                                <span class="text-xs text-gray-500 truncate"><?php echo e($customer); ?></span>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full <?php echo e($kontrakStatusColor); ?>"><?php echo e($kontrakStatus); ?></span>
                                <span class="text-[10px] text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full whitespace-nowrap"><?php echo e($paidPeriodes); ?>/<?php echo e($totalPeriode); ?> periode lunas</span>
                            </button>

                            
                            <div class="flex items-center gap-4 flex-shrink-0 ml-4">
                                <div class="hidden sm:block text-right">
                                    <p class="text-[10px] text-gray-400">
                                        Total Tagihan
                                      
                                    </p>
                                    <p class="text-xs font-bold text-gray-800">Rp <?php echo e(number_format($grandTotal,0,',','.')); ?></p>
                                </div>
                                <div class="hidden sm:block text-right">
                                    <p class="text-[10px] text-gray-400">Dibayar</p>
                                    <p class="text-xs font-bold text-green-600">Rp <?php echo e(number_format($grandPaid,0,',','.')); ?></p>
                                </div>
                                <div class="hidden sm:block text-right">
                                    <p class="text-[10px] text-gray-400">Sisa Bayar</p>
                                    <p class="text-xs font-bold <?php echo e($grandSisa > 0 ? 'text-red-600' : 'text-green-600'); ?>">Rp <?php echo e(number_format($grandSisa,0,',','.')); ?></p>
                                </div>

                                
                                <?php if($kontrak): ?>
                                <button type="button"
                                    onclick="openDetailKontrak(<?php echo e($kontrak->id); ?>, '<?php echo e(addslashes($noKontrak)); ?>')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-blue-100 text-blue-600 hover:bg-blue-600 hover:text-white transition-colors">
                                    <i class="fa fa-chart-bar text-[10px]"></i>
                                    <span class="hidden sm:inline">Detail</span>
                                </button>
                                <form action="<?php echo e(route('summary.destroyByKontrak', $kontrak->id)); ?>"
                                    method="POST"
                                    onsubmit="return confirm('Hapus semua <?php echo e($totalPeriode); ?> data summary untuk kontrak <?php echo e($noKontrak); ?>?')"
                                    class="inline">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-600 hover:text-white transition-colors">
                                        <i class="fa fa-trash text-[10px]"></i>
                                        <span class="hidden sm:inline">Hapus Semua</span>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div id="<?php echo e($accordionId); ?>" class="hidden">
                            <div class="overflow-x-auto border-t border-gray-100">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                                            <th class="px-4 py-2 text-left">Invoice</th>
                                            <th class="px-4 py-2 text-left">Remark</th>
                                            <th class="px-4 py-2 text-center hidden">Bayar ke</th>
                                            <th class="px-4 py-2 text-center hidden">Sisa</th>
                                            <th class="px-4 py-2 text-right">Total</th>
                                            <th class="px-4 py-2 text-right">Dibayar</th>
                                            <th class="px-4 py-2 text-right">Sisa Bayar</th>
                                            <th class="px-4 py-2 text-left">Bukti</th>
                                            <th class="px-4 py-2 text-left">Attachment</th>
                                            <th class="px-4 py-2 text-center">Status</th>
                                            <th class="px-4 py-2 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $sc = match(strtolower($s->payment_status)) {
                                                    'paid'    => 'bg-green-100 text-green-700',
                                                    'partial' => 'bg-yellow-100 text-yellow-700',
                                                    'unpaid'  => 'bg-red-100 text-red-700',
                                                    default   => 'bg-gray-100 text-gray-600',
                                                };
                                                $sisaColor = $s->remaining_amount > 0 ? 'text-red-600 font-bold' : 'text-green-600';
                                                $isPaid    = strtolower($s->payment_status) === 'paid';
                                            ?>
                                            <tr class="border-t border-gray-50 <?php echo e($isPaid ? 'bg-green-50/30' : 'odd:bg-white even:bg-gray-50/40'); ?> hover:bg-blue-50/30 transition-colors">
                                                <td class="px-4 py-3">
                                                    <?php if($s->invoice): ?>
                                                        <p class="text-xs font-semibold <?php echo e($isPaid ? 'text-green-700' : 'text-blue-700'); ?>">
                                                            <?php echo e($s->invoice->invoice_no); ?>

                                                            <?php if($isPaid): ?><i class="fa fa-check-circle text-[10px] ml-1"></i><?php endif; ?>
                                                        </p>
                                                        <p class="text-[10px] text-gray-400"><?php echo e($s->invoice->customer_name); ?></p>
                                                    <?php else: ?>
                                                        <span class="text-xs text-gray-400">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-3 text-xs text-gray-600">
                                                    <?php
                                                        // Ambil remark dari relasi remaks->item_name
                                                        $remarks = [];
                                                        if ($s->invoice && $s->invoice->relationLoaded('remaks')) {
                                                            $remarks = $s->invoice->remaks->pluck('item_name')->filter()->toArray();
                                                        }
                                                    ?>
                                                    <?php if(count($remarks) > 0): ?>
                                                        <div class="text-xs space-y-0.5">
                                                            <?php $__currentLoopData = $remarks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $remark): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <div>- <?php echo e($remark); ?></div>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-gray-400">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-3 text-center hidden">
                                                    <?php if($s->_paid_count === 0 && !$s->_sudah_bayar): ?>
                                                        <span class="text-xs text-gray-400">-/<?php echo e($s->_total_periode); ?></span>
                                                    <?php elseif($s->_sudah_bayar): ?>
                                                        <span class="text-xs font-bold text-green-600">
                                                            <?php echo e($s->_pembayaran_ke); ?>/<?php echo e($s->_total_periode); ?>

                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-xs font-semibold text-blue-600">
                                                            <?php echo e($s->_pembayaran_ke); ?>/<?php echo e($s->_total_periode); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-3 text-center hidden">
                                                    <?php if($s->_sisa_kali <= 0): ?>
                                                        <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Lunas</span>
                                                    <?php elseif($s->_sisa_kali === 1): ?>
                                                        <span class="text-[10px] bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-semibold">1x lagi</span>
                                                    <?php else: ?>
                                                        <span class="text-[10px] bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full font-semibold"><?php echo e($s->_sisa_kali); ?>x lagi</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-3 text-right text-xs font-semibold text-gray-800">
                                                    Rp <?php echo e(number_format($s->_subtotal_amount ?? $s->total_amount, 0, ',', '.')); ?>

                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <div class="flex flex-col items-end gap-0.5">
                                                        <span class="text-xs font-semibold text-green-700">Rp <?php echo e(number_format($s->paid_amount,0,',','.')); ?></span>
                                                        <?php if($s->invoice): ?>
                                                            <span class="text-[10px] text-gray-500">
                                                                (PPN <?php echo e(number_format($s->invoice->ppn ?? 0, 2)); ?>%, PPh <?php echo e(number_format($s->invoice->pph ?? 0, 2)); ?>%)
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 text-right text-xs <?php echo e($sisaColor); ?>">Rp <?php echo e(number_format($s->remaining_amount,0,',','.')); ?></td>

                                                
                                                <?php
                                                    $invoicePayments = $s->invoice?->payments ?? collect();
                                                    // Ambil payment Verified terbaru, fallback ke payment terbaru apapun
                                                    $latestPayment = $invoicePayments->where('status', 'Verified')->sortByDesc('id')->first()
                                                        ?? $invoicePayments->sortByDesc('id')->first();
                                                    $payAtts = $latestPayment?->attachment;
                                                    if (is_string($payAtts)) $payAtts = json_decode($payAtts, true);
                                                ?>
                                                <td class="px-4 py-3">
                                                    <?php if($latestPayment?->file_pembayaran): ?>
                                                        <a href="<?php echo e(asset($latestPayment->file_pembayaran)); ?>" target="_blank"
                                                            class="inline-flex items-center gap-1.5 text-xs text-indigo-600 hover:underline max-w-[140px]"
                                                            title="<?php echo e($latestPayment->file_pembayaran_name ?? basename($latestPayment->file_pembayaran)); ?>">
                                                            <i class="fa fa-file text-[10px] flex-shrink-0"></i>
                                                            <span class="truncate"><?php echo e($latestPayment->file_pembayaran_name ?? basename($latestPayment->file_pembayaran)); ?></span>
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-xs text-gray-400">—</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <?php if(!empty($payAtts) && is_array($payAtts)): ?>
                                                        <div class="flex flex-col gap-0.5">
                                                            <?php $__currentLoopData = $payAtts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <a href="<?php echo e(asset($att['path'] ?? '')); ?>" target="_blank"
                                                                    class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:underline max-w-[140px]"
                                                                    title="<?php echo e($att['name'] ?? ''); ?>">
                                                                    <i class="fa fa-paperclip text-[10px] flex-shrink-0"></i>
                                                                    <span class="truncate"><?php echo e($att['name'] ?? basename($att['path'] ?? '')); ?></span>
                                                                </a>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-xs text-gray-400">—</span>
                                                    <?php endif; ?>
                                                </td>

                                                <td class="px-4 py-3 text-center">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold <?php echo e($sc); ?>"><?php echo e(ucfirst($s->payment_status)); ?></span>
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <div class="flex items-center justify-center gap-1">
                                                        <button onclick="openModalEdit(<?php echo e($s->id); ?>)"
                                                            class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-700 hover:bg-yellow-200">
                                                            <i class="fa fa-edit"></i>
                                                        </button>
                                                        <form action="<?php echo e(route('summary.destroy', $s->id)); ?>" method="POST" onsubmit="return confirm('Hapus?')" class="inline">
                                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                            <button type="submit" class="px-2 py-1 rounded text-xs bg-red-100 text-red-600 hover:bg-red-200">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="px-5 py-12 text-center text-gray-400 text-sm">
                        <i class="fa fa-inbox text-3xl mb-3 block text-gray-300"></i>
                        Belum ada data summary
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="py-3 border-t border-gray-100">
                <?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal41032d87daf360242eb88dbda6c75ed1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination','data' => ['paginator' => $paginator]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($paginator)]); ?>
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

    
    <div id="modalDetailKontrak" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        style="backdrop-filter:blur(3px)">
        <div class="bg-white w-full h-full flex flex-col overflow-hidden" style="animation:slideUp .2s ease">

            
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-white flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                        <i class="fa fa-chart-bar text-blue-600 text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800" id="detailModalTitle">Detail Kontrak</h2>
                        <p class="text-xs text-gray-400" id="detailModalSubtitle">Loading...</p>
                    </div>
                </div>
                <button type="button" onclick="closeDetailKontrak()"
                    class="text-gray-400 hover:text-red-500 transition-colors text-xl leading-none">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            
            <div class="flex-1 overflow-y-auto p-6 space-y-6" id="detailModalBody">

                
                <div id="detailLoadingState" class="flex items-center justify-center py-24">
                    <div class="text-center">
                        <i class="fa fa-spinner fa-spin text-3xl text-blue-400 mb-3 block"></i>
                        <p class="text-sm text-gray-500">Memuat data...</p>
                    </div>
                </div>

                
                <div id="detailContent" class="hidden space-y-6">

                    
                    <div class="bg-gray-50 rounded-xl border border-gray-100 p-5">
                        <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">
                            <i class="fa fa-file-contract mr-1"></i> Informasi Kontrak
                        </h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">No. Kontrak</p>
                                <p class="text-sm font-bold text-blue-700 mt-0.5" id="di_no_kontrak">-</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">Tgl. Kontrak</p>
                                <p class="text-sm font-semibold text-gray-700 mt-0.5" id="di_tanggal_kontrak">-</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">Tgl. Selesai</p>
                                <p class="text-sm font-semibold text-gray-700 mt-0.5" id="di_tanggal_selesai">-</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">Durasi</p>
                                <p class="text-sm font-semibold text-gray-700 mt-0.5" id="di_durasi">-</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">Pihak Pertama</p>
                                <p class="text-sm font-semibold text-gray-700 mt-0.5" id="di_pihak_pertama">-</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">Pihak Kedua</p>
                                <p class="text-sm font-semibold text-gray-700 mt-0.5" id="di_pihak_kedua">-</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">Status</p>
                                <p class="text-sm font-semibold mt-0.5" id="di_status_kontrak">-</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">Periode</p>
                                <p class="text-sm font-semibold text-gray-700 mt-0.5" id="di_periode">-</p>
                            </div>
                        </div>
                    </div>

                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white rounded-xl border border-gray-100 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-gray-500">Total Tagihan</p>
                                    <p class="text-xl font-bold text-blue-600 mt-1" id="di_grand_total">-</p>
                                </div>
                                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                                    <i class="fa fa-file-invoice text-blue-500 text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-100 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-gray-500">Sudah Dibayar</p>
                                    <p class="text-xl font-bold text-green-600 mt-1" id="di_total_paid">-</p>
                                </div>
                                <div class="w-10 h-10 rounded-lg bg-green-50 flex items-center justify-center">
                                    <i class="fa fa-check-circle text-green-500 text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-100 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-gray-500">Sisa Bayar</p>
                                    <p class="text-xl font-bold text-red-500 mt-1" id="di_total_remaining">-</p>
                                </div>
                                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center">
                                    <i class="fa fa-clock text-red-400 text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-100 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-gray-500">Status</p>
                                    <p class="text-xl font-bold mt-1" id="di_payment_status">-</p>
                                </div>
                                <div class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center">
                                    <i class="fa fa-tag text-gray-400 text-sm"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <h3 class="text-sm font-bold text-gray-700">
                                <i class="fa fa-chart-bar text-blue-500 mr-1"></i> Grafik Pembayaran
                            </h3>
                            
                            <div class="flex flex-wrap items-center gap-1.5">
                                
                                <?php $__currentLoopData = ['today' => 'Hari Ini', 'month' => 'Bulan', 'week' => 'Minggu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fv => $fl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button"
                                    onclick="changeDetailChartFilter('<?php echo e($fv); ?>')"
                                    data-detail-filter="<?php echo e($fv); ?>"
                                    class="detail-filter-btn px-3 py-1.5 rounded-lg text-xs font-medium transition-all
                                        bg-gray-100 text-gray-600 hover:bg-gray-200">
                                    <?php echo e($fl); ?>

                                </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                
                                <?php $detailCurrentYear = (int) date('Y'); ?>
                                <div class="relative flex items-center">
                                    <i class="fa fa-calendar text-gray-400 text-[10px] absolute left-2.5 pointer-events-none z-10"></i>
                                    <select
                                        id="detailYearSelect"
                                        onchange="changeDetailChartFilter('specific_year', this.value)"
                                        class="detail-filter-year pl-7 pr-6 py-1.5 rounded-lg text-xs font-medium border cursor-pointer appearance-none transition-all
                                            bg-blue-600 text-white border-blue-600"
                                        style="min-width:90px">
                                        <?php for($y = $detailCurrentYear; $y >= 2000; $y--): ?>
                                            <option value="<?php echo e($y); ?>" <?php echo e($y === $detailCurrentYear ? 'selected' : ''); ?>>
                                                <?php echo e($y); ?>

                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                    <i class="fa fa-chevron-down text-white text-[9px] absolute right-2 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>

                        
                        <div class="chart-card chart-fade-in mb-4">
                            <div class="chart-card-header">
                                <div>
                                    <h3 class="chart-card-title">Total Tagihan per Periode</h3>
                                </div>
                                <div class="chart-card-icon bg-green-50 text-green-600">
                                    <i class="fa fa-chart-bar"></i>
                                </div>
                            </div>
                            <div id="detailBarChart_scrollOuter" class="chart-scroll-outer" style="max-height: 260px; overflow-x: auto; overflow-y: hidden;">
                                <div id="detailBarChart_scrollInner" style="min-width: 100%; height: 260px; position: relative;">
                                    <canvas id="detailBarChart" class="chart-canvas" style="height: 260px;"></canvas>
                                </div>
                            </div>
                        </div>

                        
                        <div class="chart-card chart-fade-in mb-4" style="animation-delay: 0.1s">
                            <div class="chart-card-header">
                                <div>
                                    <h3 class="chart-card-title">Distribusi Status Pembayaran</h3>
                                </div>
                                <div class="chart-card-icon bg-blue-50 text-blue-600">
                                    <i class="fa fa-chart-pie"></i>
                                </div>
                            </div>
                            <div style="max-width: 380px; margin: 0 auto; height: 260px; overflow: hidden;">
                                <canvas id="detailPieChart" class="chart-canvas" style="height: 260px;"></canvas>
                            </div>
                        </div>

                        
                        <div class="chart-card chart-fade-in mb-4" style="animation-delay: 0.2s">
                            <div class="chart-card-header">
                                <div>
                                    <h3 class="chart-card-title">Trend Tagihan</h3>
                                </div>
                                <div class="chart-card-icon bg-purple-50 text-purple-600">
                                    <i class="fa fa-chart-line"></i>
                                </div>
                            </div>
                            <div id="detailLineChart_scrollOuter" class="chart-scroll-outer" style="max-height: 260px; overflow-x: auto; overflow-y: hidden;">
                                <div id="detailLineChart_scrollInner" style="min-width: 100%; height: 260px; position: relative;">
                                    <canvas id="detailLineChart" class="chart-canvas" style="height: 260px;"></canvas>
                                </div>
                            </div>
                        </div>

                    </div>

                    
                    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                <i class="fa fa-list mr-1"></i> Daftar Invoice Summary
                            </h3>
                            <span class="text-xs text-gray-400" id="di_invoice_count">0 invoice</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                                        <th class="px-4 py-2.5 text-left">Invoice</th>
                                        <th class="px-4 py-2.5 text-left">Customer</th>
                                        <th class="px-4 py-2.5 text-left">Kendaraan</th>
                                        <th class="px-4 py-2.5 text-center">Bayar ke</th>
                                        <th class="px-4 py-2.5 text-right">Total</th>
                                        <th class="px-4 py-2.5 text-right">Dibayar</th>
                                        <th class="px-4 py-2.5 text-right">Sisa</th>
                                        <th class="px-4 py-2.5 text-center">Status</th>
                                        <th class="px-4 py-2.5 text-center">Bukti</th>
                                    </tr>
                                </thead>
                                <tbody id="detailSummaryTableBody">
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    
    <div id="modalEdit" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40"
        style="backdrop-filter:blur(2px)">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4 my-auto" style="animation:slideUp .2s ease">

            <form id="formEdit" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
                    <div>
                        <h2 class="text-base font-bold text-gray-800">Edit Summary</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Perbarui data ringkasan pembayaran</p>
                    </div>
                    <button type="button" onclick="closeModalEdit()"
                        class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none mt-0.5">
                        <i class="fa fa-times"></i>
                    </button>
                </div>

                <div class="px-6 py-5 space-y-6">

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">1</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Relasi dokumen</h3>
                            <span class="text-xs text-gray-400">(opsional)</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Invoice</label>
                                <select id="edit_invoice_id" name="invoice_id"
                                    onchange="fetchInvoiceTotal(this.value)"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                    <option value="">� Tidak ada �</option>
                                    <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($inv->id); ?>" <?php echo e(old('invoice_id') == $inv->id ? 'selected' : ''); ?>><?php echo e($inv->invoice_no); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Penawaran</label>
                                <select id="edit_penawaran_id" name="penawaran_id"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                    <option value="">� Tidak ada �</option>
                                    <?php $__currentLoopData = $penawarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($p->id); ?>" <?php echo e(old('penawaran_id') == $p->id ? 'selected' : ''); ?>><?php echo e($p->no_penawaran); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kontrak</label>
                                <select id="edit_kontrak_id" name="kontrak_id"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                    <option value="">� Tidak ada �</option>
                                    <?php $__currentLoopData = $kontraks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($k->id); ?>" <?php echo e(old('kontrak_id') == $k->id ? 'selected' : ''); ?>><?php echo e($k->no_kontrak ?? '#' . $k->id); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">2</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Tipe & nominal</h3>
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipe <span
                                    class="text-red-500">*</span></label>
                            <select id="edit_type" name="type" required
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="">-- Pilih Tipe --</option>
                                <option value="Rental" <?php echo e(old('type') == 'Rental' ? 'selected' : ''); ?>>Rental</option>
                                <option value="Service" <?php echo e(old('type') == 'Service' ? 'selected' : ''); ?>>Service</option>
                                <option value="Leasing" <?php echo e(old('type') == 'Leasing' ? 'selected' : ''); ?>>Leasing</option>
                                <option value="Lainnya" <?php echo e(old('type') == 'Lainnya' ? 'selected' : ''); ?>>Lainnya</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Total Amount (Rp) <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">Rp</span>
                                    <input type="number" id="edit_total" name="total_amount" required min="0"
                                        oninput="hitungSisaEdit()"
                                        class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('total_amount')); ?>">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Sudah Dibayar (Rp) <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">Rp</span>
                                    <input type="number" id="edit_paid" name="paid_amount" required min="0"
                                        oninput="hitungSisaEdit()"
                                        class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('paid_amount')); ?>">
                                </div>
                            </div>
                        </div>

                        
                        <div class="mt-4 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="fa fa-calculator text-gray-400 text-xs"></i>
                                    <span class="text-xs font-semibold text-gray-500">Sisa tagihan (otomatis)</span>
                                    <span class="text-[10px] text-gray-400 bg-gray-200 px-1.5 py-0.5 rounded">read
                                        only</span>
                                </div>
                                <span id="edit_status_badge"
                                    class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-500">
                                    �
                                </span>
                            </div>
                            <div class="mt-2 flex items-baseline gap-1">
                                <span class="text-xs text-gray-400">Rp</span>
                                <span id="edit_sisa_display" class="text-2xl font-bold text-gray-800">0</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">= Total Amount - Sudah Dibayar</p>
                        </div>
                    </div>

                </div>

                
                <div class="border-t border-gray-100 px-6 py-4 flex justify-end gap-2">
                    <button type="button" onclick="closeModalEdit()"
                        class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl odd:bg-white even:bg-gray-100 hover:bg-blue-50/50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-colors">
                        <i class="fa fa-save text-sm"></i> Update Summary
                    </button>
                </div>

            </form>
        </div>
    </div>

    <style>
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <?php $__env->startPush('scripts'); ?>
        <script>
            /* --- Helpers --- */
            function fmt(n) {
                return Math.max(0, n).toLocaleString('id-ID');
            }

            function statusBadge(sisa, paid) {
                if (sisa <= 0) return {
                    label: 'Paid',
                    cls: 'bg-green-100 text-green-700'
                };
                if (paid == 0) return {
                    label: 'Unpaid',
                    cls: 'bg-red-100 text-red-700'
                };
                return {
                    label: 'Partial',
                    cls: 'bg-yellow-100 text-yellow-700'
                };
            }

            function updateSisaUI(sisa, paid, displayId, badgeId) {
                const s = statusBadge(sisa, paid);
                const display = document.getElementById(displayId);
                const badge = document.getElementById(badgeId);

                if (display) {
                    display.textContent = fmt(sisa);
                    display.className = 'text-2xl font-bold ' + (sisa > 0 ? 'text-red-600' : 'text-green-600');
                }
                if (badge) {
                    badge.textContent = s.label;
                    badge.className = 'text-xs font-semibold px-2.5 py-1 rounded-full ' + s.cls;
                }
            }

            /* --- Hitung sisa � modal tambah --- */
            function hitungSisaTambah() {
                const total = parseFloat(document.getElementById('tambah_total').value) || 0;
                const paid = parseFloat(document.getElementById('tambah_paid').value) || 0;
                const sisa = total - paid;
                updateSisaUI(sisa, paid, 'tambah_sisa_display', 'tambah_status_badge');
            }

            /* --- Hitung sisa � modal edit --- */
            function hitungSisaEdit() {
                const total = parseFloat(document.getElementById('edit_total').value) || 0;
                const paid = parseFloat(document.getElementById('edit_paid').value) || 0;
                const sisa = total - paid;
                updateSisaUI(sisa, paid, 'edit_sisa_display', 'edit_status_badge');
            }

            // Auto-fetch computeTotal() dari invoice yang dipilih → isi total_amount
            function fetchInvoiceTotal(invoiceId) {
                if (!invoiceId) return;
                fetch('/admin/invoices/' + invoiceId + '/compute-total', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.grand_total !== undefined) {
                        document.getElementById('edit_total').value = Math.round(data.grand_total);
                        hitungSisaEdit();
                    }
                })
                .catch(err => console.error('Gagal fetch invoice total:', err));
            }

            /* --- Task 4: Modal Tambah dihapus — summary dibuat otomatis dari Invoice --- */

            /* --- MODAL EDIT --- */
            const modalEdit = document.getElementById('modalEdit');
            const formEdit = document.getElementById('formEdit');

            function openModalEdit(id) {
                fetch("<?php echo e(url('admin/summary')); ?>/" + id + "/edit", {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(data => {
                        formEdit.action = "<?php echo e(url('admin/summary')); ?>/" + id;

                        document.getElementById('edit_invoice_id').value = data.invoice_id ?? '';
                        document.getElementById('edit_penawaran_id').value = data.penawaran_id ?? '';
                        document.getElementById('edit_kontrak_id').value = data.kontrak_id ?? '';
                        document.getElementById('edit_type').value = data.type ?? '';
                        document.getElementById('edit_total').value = data.total_amount ?? 0;
                        document.getElementById('edit_paid').value = data.paid_amount ?? 0;

                        hitungSisaEdit();

                        modalEdit.classList.remove('hidden');
                        modalEdit.classList.add('flex');
                    })
                    .catch(err => {
                        console.error('Gagal fetch data summary:', err);
                        alert('Gagal memuat data. Silakan coba lagi.');
                    });
            }

            function closeModalEdit() {
                modalEdit.classList.add('hidden');
                modalEdit.classList.remove('flex');
            }
            modalEdit.addEventListener('click', e => {
                if (e.target === modalEdit) closeModalEdit();
            });
        </script>

        
        <script>
            // Toggle dropdown
            function toggleColDropdown() {
                document.getElementById('colDropdown').classList.toggle('hidden');
            }

            // Tutup dropdown kalau klik di luar
            document.addEventListener('click', function(e) {
                const wrap = document.getElementById('colToggleWrap');
                if (wrap && !wrap.contains(e.target)) {
                    document.getElementById('colDropdown').classList.add('hidden');
                }
            });

            // Toggle kolom berdasarkan data-col attribute
            function toggleColumn(colId, show) {
                document.querySelectorAll(`[data-col="${colId}"]`).forEach(el => {
                    el.style.display = show ? '' : 'none';
                });
            }

            // Toggle accordion per kontrak
            function toggleAccordion(id) {
                const body = document.getElementById(id);
                const icon = document.getElementById(id + '_icon');
                if (!body) return;
                const isOpen = !body.classList.contains('hidden');
                body.classList.toggle('hidden', isOpen);
                if (icon) {
                    icon.style.transform = isOpen ? '' : 'rotate(90deg)';
                }
            }
        
        // Auto-reopen modal tambah on validation error — tidak diperlukan (Task 4)
        <?php if($errors->any() && !session('success')): ?>
        document.addEventListener('DOMContentLoaded', function() {
            // modal tambah sudah dihapus, tidak ada aksi
        });
        <?php endif; ?>

        // ── CHART SUMMARY ─────────────────────────────────────────────────────
        const summaryChartManager = new ChartManager();

        document.addEventListener('chartFilterChange', function (e) {
            if (e.detail.filterId === 'summaryChartFilter') {
                const filters = {
                    filter_type:   e.detail.filterType,
                    start_date:    e.detail.startDate,
                    end_date:      e.detail.endDate,
                    specific_year: e.detail.specificYear,
                };
                if (!summaryChartManager.hasChart('summaryBarChart')) {
                    initSummaryCharts(filters);
                } else {
                    updateSummaryCharts(filters);
                }
            }
        });

        async function initSummaryCharts(filters) {
            try {
                await summaryChartManager.initChartsFromAPI('summary', {
                    pie:  'summaryPieChart',
                    bar:  'summaryBarChart',
                    line: 'summaryLineChart',
                }, filters, { accentLine: true });
            } catch (error) {
                console.error('Error loading summary charts:', error);
            }
        }

        async function updateSummaryCharts(filters) {
            try {
                const isScrollable = filters.filter_type === 'custom';
                const barOptions  = { scrollable: isScrollable, accentLine: true };
                const lineOptions = { scrollable: isScrollable };
                await summaryChartManager.updateChartsFromAPI('summary', {
                    pie:  'summaryPieChart',
                    bar:  'summaryBarChart',
                    line: 'summaryLineChart',
                }, filters, barOptions, lineOptions);
            } catch (error) {
                console.error('Error updating summary charts:', error);
            }
        }

        // ── MODAL DETAIL KONTRAK ──────────────────────────────────────────────
        const modalDetailKontrak = document.getElementById('modalDetailKontrak');
        let detailChartManager   = null;
        let currentDetailKontrakId = null;

        function fmtRp(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        function openDetailKontrak(kontrakId, noKontrak) {
            currentDetailKontrakId = kontrakId;
            modalDetailKontrak.classList.remove('hidden');
            modalDetailKontrak.classList.add('flex');

            // Reset state
            document.getElementById('detailLoadingState').classList.remove('hidden');
            document.getElementById('detailContent').classList.add('hidden');
            document.getElementById('detailModalTitle').textContent = 'Detail Kontrak';
            document.getElementById('detailModalSubtitle').textContent = noKontrak || 'Loading...';

            // Destroy previous charts
            if (detailChartManager) {
                ['detailBarChart', 'detailPieChart', 'detailLineChart'].forEach(id => {
                    const c = document.getElementById(id);
                    if (c && c._chartInstance) {
                        c._chartInstance.destroy();
                        c._chartInstance = null;
                    }
                });
                detailChartManager = null;
            }

            // Fetch kontrak detail data
            fetch(`/admin/summary/kontrak/${kontrakId}/detail`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                renderDetailModal(data);
                // Init charts after DOM is ready
                setTimeout(() => initDetailCharts(kontrakId, 'year'), 100);
            })
            .catch(err => {
                console.error('Error loading detail:', err);
                document.getElementById('detailLoadingState').innerHTML =
                    '<p class="text-sm text-red-500"><i class="fa fa-exclamation-circle mr-1"></i> Gagal memuat data. Silakan coba lagi.</p>';
            });
        }

        function closeDetailKontrak() {
            modalDetailKontrak.classList.add('hidden');
            modalDetailKontrak.classList.remove('flex');
            currentDetailKontrakId = null;
        }

        modalDetailKontrak.addEventListener('click', function(e) {
            if (e.target === modalDetailKontrak) closeDetailKontrak();
        });

        function renderDetailModal(data) {
            const k = data.kontrak;
            const s = data.stats;

            // Info kontrak
            document.getElementById('detailModalTitle').textContent = 'Detail Kontrak — ' + k.no_kontrak;
            document.getElementById('detailModalSubtitle').textContent = k.pihak_kedua + ' · ' + k.durasi;
            document.getElementById('di_no_kontrak').textContent       = k.no_kontrak;
            document.getElementById('di_tanggal_kontrak').textContent  = k.tanggal_kontrak;
            document.getElementById('di_tanggal_selesai').textContent  = k.tanggal_selesai;
            document.getElementById('di_durasi').textContent           = k.durasi;
            document.getElementById('di_pihak_pertama').textContent    = k.pihak_pertama;
            document.getElementById('di_pihak_kedua').textContent      = k.pihak_kedua;
            document.getElementById('di_periode').textContent          = s.paid_periodes + '/' + s.total_periode + ' periode lunas';

            const statusEl = document.getElementById('di_status_kontrak');
            statusEl.textContent  = k.status;
            statusEl.className    = 'text-sm font-semibold mt-0.5 ' +
                (k.status === 'aktif' ? 'text-green-600' : k.status === 'selesai' ? 'text-blue-600' : 'text-gray-600');

            // Stats
            document.getElementById('di_grand_total').textContent     = fmtRp(s.grand_total);
            document.getElementById('di_total_paid').textContent      = fmtRp(s.total_paid);
            document.getElementById('di_total_remaining').textContent = fmtRp(s.total_remaining);
            document.getElementById('di_invoice_count').textContent   = s.invoice_count + ' invoice';

            const statusPay     = document.getElementById('di_payment_status');
            statusPay.textContent = s.status;
            statusPay.className   = 'text-xl font-bold mt-1 ' +
                (s.status === 'Paid' ? 'text-green-600' : s.status === 'Partial' ? 'text-yellow-500' : 'text-red-500');

            // Tabel
            const tbody = document.getElementById('detailSummaryTableBody');
            tbody.innerHTML = '';
            if (!data.summaries || data.summaries.length === 0) {
                tbody.innerHTML = '<tr><td colspan="9" class="text-center py-8 text-gray-400 text-xs">Belum ada data invoice</td></tr>';
            } else {
                data.summaries.forEach(row => {
                    const sc = row.payment_status === 'Paid'
                        ? 'bg-green-100 text-green-700'
                        : row.payment_status === 'Partial'
                            ? 'bg-yellow-100 text-yellow-700'
                            : 'bg-red-100 text-red-700';
                    const sisaColor = row.remaining_amount > 0 ? 'text-red-600 font-bold' : 'text-green-600';
                    const bukti = row.file_pembayaran
                        ? `<a href="/${row.file_pembayaran}" target="_blank"
                                class="inline-flex items-center gap-1 text-xs text-indigo-600 hover:underline max-w-[120px]"
                                title="${row.file_name || ''}">
                                <i class="fa fa-file text-[10px] flex-shrink-0"></i>
                                <span class="truncate">${row.file_name || 'Lihat'}</span>
                           </a>`
                        : '<span class="text-xs text-gray-400">—</span>';

                    // Format PPN/PPh untuk kolom Dibayar (selalu tampil)
                    const ppnVal = row.ppn || 0;
                    const pphVal = row.pph || 0;
                    const taxInfo = `<span class="text-[10px] text-gray-500">(PPN ${ppnVal.toFixed(2)}%, PPh ${pphVal.toFixed(2)}%)</span>`;

                    tbody.innerHTML += `
                        <tr class="border-t border-gray-50 hover:bg-blue-50/30 transition-colors">
                            <td class="px-4 py-3 text-xs font-semibold text-blue-700">${row.invoice_no}</td>
                            <td class="px-4 py-3 text-xs text-gray-600">${row.customer_name}</td>
                            <td class="px-4 py-3 text-xs text-gray-600">${row.kendaraan}</td>
                            <td class="px-4 py-3 text-center text-xs font-semibold text-blue-600">${row.pembayaran_ke}</td>
                            <td class="px-4 py-3 text-right text-xs font-semibold text-gray-800">${fmtRp(row.total_amount)}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex flex-col items-end gap-0.5">
                                    <span class="text-xs font-semibold text-green-700">${fmtRp(row.paid_amount)}</span>
                                    ${taxInfo}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right text-xs ${sisaColor}">${fmtRp(row.remaining_amount)}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold ${sc}">${row.payment_status}</span>
                            </td>
                            <td class="px-4 py-3">${bukti}</td>
                        </tr>`;
                });
            }

            // Show content
            document.getElementById('detailLoadingState').classList.add('hidden');
            document.getElementById('detailContent').classList.remove('hidden');
        }

        async function initDetailCharts(kontrakId, filterType) {
            try {
                detailChartManager = new ChartManager();
                const currentYear = new Date().getFullYear();
                await detailChartManager.initChartsFromAPI('summary', {
                    pie:  'detailPieChart',
                    bar:  'detailBarChart',
                    line: 'detailLineChart',
                }, { filter_type: 'specific_year', specific_year: currentYear, kontrak_id: kontrakId }, { accentLine: true });
            } catch (err) {
                console.error('Error loading detail charts:', err);
            }
        }

        async function changeDetailChartFilter(filterType, yearValue) {
            if (!currentDetailKontrakId) return;

            // Update button active state
            document.querySelectorAll('.detail-filter-btn').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white');
                btn.classList.add('bg-gray-100', 'text-gray-600', 'hover:bg-gray-200');
            });

            // Update year dropdown style
            const yearSel = document.getElementById('detailYearSelect');

            if (filterType === 'specific_year') {
                // Year dropdown aktif
                if (yearSel) {
                    yearSel.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
                    yearSel.classList.remove('bg-gray-100', 'text-gray-700', 'border-gray-200');
                    // Chevron tetap putih (sudah inline)
                }
            } else {
                // Tombol bulan/minggu aktif — reset year dropdown ke abu
                if (yearSel) {
                    yearSel.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
                    yearSel.classList.add('bg-gray-100', 'text-gray-700', 'border-gray-200');
                }
                // Aktifkan tombol yang diklik
                const activeBtn = document.querySelector(`.detail-filter-btn[data-detail-filter="${filterType}"]`);
                if (activeBtn) {
                    activeBtn.classList.remove('bg-gray-100', 'text-gray-600', 'hover:bg-gray-200');
                    activeBtn.classList.add('bg-blue-600', 'text-white');
                }
            }

            try {
                if (!detailChartManager) {
                    detailChartManager = new ChartManager();
                }

                const filters = { kontrak_id: currentDetailKontrakId };

                if (filterType === 'specific_year') {
                    filters.filter_type   = 'specific_year';
                    filters.specific_year = yearValue ?? (yearSel ? parseInt(yearSel.value) : new Date().getFullYear());
                } else {
                    filters.filter_type = filterType;
                }

                await detailChartManager.updateChartsFromAPI('summary', {
                    pie:  'detailPieChart',
                    bar:  'detailBarChart',
                    line: 'detailLineChart',
                }, filters, { accentLine: true });
            } catch (err) {
                console.error('Error updating detail charts:', err);
            }
        }
</script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/summary/index.blade.php ENDPATH**/ ?>