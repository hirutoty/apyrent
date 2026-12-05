

<?php $__env->startSection('title', 'Data Pembayaran Invoice'); ?>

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

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Pembayaran</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola seluruh transaksi pembayaran invoice</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('payments.pdf', request()->query())); ?>" target="_blank"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-red-500 text-red-500 rounded-lg bg-transparent hover:bg-red-500 hover:text-white transition-colors">
                <i class="fa fa-file-pdf text-xs"></i> Export PDF
            </a>
            <a href="<?php echo e(route('payments.export.excel', request()->query())); ?>"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-green-600 text-green-600 rounded-lg bg-transparent hover:bg-green-600 hover:text-white transition-colors">
                <i class="fa fa-file-excel text-xs"></i> Export Excel
            </a>
            <button onclick="openModalTambah()"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-colors shadow-sm">
                <i class="fa fa-plus text-sm"></i> Tambah Pembayaran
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'paymentsChartFilter','defaultFilter' => 'year','showCustomRange' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'paymentsChartFilter','defaultFilter' => 'year','showCustomRange' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'paymentsChartContainer','layout' => 'stacked','pieTitle' => 'Status Pembayaran','pieId' => 'paymentsPieChart','barTitle' => 'Pembayaran per Bulan','barId' => 'paymentsBarChart','lineTitle' => 'Trend Pembayaran','lineId' => 'paymentsLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'paymentsChartContainer','layout' => 'stacked','pieTitle' => 'Status Pembayaran','pieId' => 'paymentsPieChart','barTitle' => 'Pembayaran per Bulan','barId' => 'paymentsBarChart','lineTitle' => 'Trend Pembayaran','lineId' => 'paymentsLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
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
            <p class="text-sm text-gray-500">Total Transaksi</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2"><?php echo e($stats['total']); ?></h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Verified</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2"><?php echo e($stats['verified']); ?></h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Pending</p>
            <h2 class="text-3xl font-bold text-yellow-500 mt-2"><?php echo e($stats['pending']); ?></h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Rejected</p>
            <h2 class="text-3xl font-bold text-red-500 mt-2"><?php echo e($stats['rejected']); ?></h2>
        </div>
    </div>

    
    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-3 border-b border-gray-100 bg-gray-50/50">
            <form method="GET" class="flex gap-2 flex-1 max-w-sm">
                <div class="relative flex-1">
                    <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari ID, metode, customer..."
                        class="w-full pl-8 pr-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <button class="bg-gray-800 text-white text-xs px-4 py-1.5 rounded-lg">Cari</button>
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
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-trxid', this.checked)" class="rounded"> Transaction ID
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-invoice', this.checked)" class="rounded"> Invoice
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-customer', this.checked)" class="rounded"> Customer
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-tanggal', this.checked)" class="rounded"> Tanggal
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-metode', this.checked)" class="rounded"> Metode
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-jumlah', this.checked)" class="rounded"> Jumlah
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-bukti', this.checked)" class="rounded"> Bukti
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-attachment', this.checked)" class="rounded"> Attachment
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-status', this.checked)" class="rounded"> Status
                    </label>
                    <label class="flex items-center gap-2 text-xs text-gray-700 py-1 cursor-pointer hover:text-gray-900">
                        <input type="checkbox" checked onchange="toggleColumn('col-aksi', this.checked)" class="rounded"> Aksi
                    </label>
                </div>
            </div>
        </div>

        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No</th>
                        <th data-col="col-trxid" class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Transaction ID</th>
                        <th data-col="col-invoice" class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Invoice</th>
                        <th data-col="col-customer" class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Customer</th>
                        <th data-col="col-tanggal" class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tanggal</th>
                        <th data-col="col-metode" class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Metode</th>
                        <th data-col="col-jumlah" class="text-right text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Jumlah</th>
                        <th data-col="col-bukti" class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Bukti</th>
                        <th data-col="col-attachment" class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Attachment</th>
                        <th data-col="col-status" class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Status</th>
                        <th data-col="col-aksi" class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $statusColor = match($pay->status) {
                                'Verified'  => 'bg-green-100 text-green-700',
                                'Pending'   => 'bg-yellow-100 text-yellow-700',
                                'Rejected'  => 'bg-red-100 text-red-700',
                                default     => 'bg-gray-100 text-gray-600',
                            };
                        ?>
                        <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-100 hover:bg-blue-50/50 transition-colors">
                            <td class="px-4 py-3.5 text-xs text-gray-400"><?php echo e($payments->firstItem() + $i); ?></td>
                            <td data-col="col-trxid" class="px-4 py-3.5">
                                <span class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">
                                    <?php echo e($pay->transaction_id); ?>

                                </span>
                            </td>
                            <td data-col="col-invoice" class="px-4 py-3.5 text-sm font-semibold text-gray-800">
                                <?php echo e(optional($pay->invoice)->invoice_no ?? '-'); ?>

                            </td>
                            <td data-col="col-customer" class="px-4 py-3.5 text-sm text-gray-700">
                                <?php echo e(optional($pay->invoice)->customer_name ?? '-'); ?>

                            </td>
                            <td data-col="col-tanggal" class="px-4 py-3.5 text-sm text-gray-600">
                                <?php echo e($pay->payment_date ? \Carbon\Carbon::parse($pay->payment_date)->format('d M Y') : '-'); ?>

                            </td>
                            <td data-col="col-metode" class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-1 rounded-full bg-gray-100 text-gray-700">
                                    <i class="fa fa-credit-card text-gray-400 text-[10px]"></i>
                                    <?php echo e($pay->method); ?>

                                </span>
                            </td>
                            <td data-col="col-jumlah" class="px-4 py-3.5 text-right">
                                <span class="text-sm font-bold text-green-700">
                                    Rp <?php echo e(number_format($pay->amount, 0, ',', '.')); ?>

                                </span>
                            </td>
                            <td data-col="col-bukti" class="px-4 py-3.5">
                                <?php if($pay->file_pembayaran): ?>
                                    <a href="<?php echo e(asset($pay->file_pembayaran)); ?>" target="_blank"
                                        class="inline-flex items-center gap-1.5 text-xs text-indigo-700 hover:underline max-w-[160px]">
                                        <i class="fa fa-file text-xs flex-shrink-0"></i>
                                        <span class="truncate"><?php echo e($pay->file_pembayaran_name ?? basename($pay->file_pembayaran)); ?></span>
                                    </a>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td data-col="col-attachment" class="px-4 py-3.5">
                                <?php
                                    $atts = $pay->attachment;
                                    if (is_string($atts)) $atts = json_decode($atts, true);
                                    if (is_string($atts)) $atts = json_decode($atts, true);
                                    $attsNorm = [];
                                    if (!empty($atts) && is_array($atts)) {
                                        foreach ($atts as $att) {
                                            $rawPath = $att['path'] ?? '';
                                            $cleanPath = str_replace('\\/', '/', $rawPath);
                                            $attsNorm[] = [
                                                'path' => asset($cleanPath),
                                                'name' => $att['name'] ?? basename($cleanPath),
                                            ];
                                        }
                                    }
                                ?>
                                <?php if(!empty($attsNorm)): ?>
                                    <div class="flex flex-col gap-1">
                                        <?php $__currentLoopData = $attsNorm; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e($att['path']); ?>" target="_blank"
                                                class="inline-flex items-center gap-1.5 text-xs text-blue-700 hover:underline max-w-[160px]">
                                                <i class="fa fa-file text-xs flex-shrink-0"></i>
                                                <span class="truncate"><?php echo e($att['name']); ?></span>
                                            </a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td data-col="col-status" class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($statusColor); ?>">
                                    <?php echo e($pay->status); ?>

                                </span>
                            </td>
                            <td data-col="col-aksi" class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button onclick="openModalEdit(<?php echo e($pay->id); ?>)"
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition-colors">
                                        <i class="fa fa-edit text-xs"></i> Edit
                                    </button>
                                    <form action="<?php echo e(route('payments.destroy', $pay->id)); ?>" method="POST"
                                        onsubmit="return confirm('Hapus data pembayaran ini?')" class="inline">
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
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="text-center py-12 text-gray-400 text-sm">
                                <i class="fa fa-inbox text-3xl mb-3 block text-gray-300"></i>
                                Belum ada data pembayaran
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <div class="py-3 border-t border-gray-100">
            <?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal41032d87daf360242eb88dbda6c75ed1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination','data' => ['paginator' => $payments]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($payments)]); ?>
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


<div id="modalTambah" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 overflow-auto"
    style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4 my-auto" style="animation:slideUp .2s ease">

        <form id="formTambah" method="POST" action="<?php echo e(route('payments.store')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            
            <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Tambah Pembayaran</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Catat transaksi pembayaran invoice baru</p>
                </div>
                <button type="button" onclick="closeModalTambah()"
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
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Informasi dasar</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Invoice <span class="text-red-500">*</span></label>
                            <select id="tambah_invoice_id" name="invoice_id" required
                                onchange="onTambahInvoiceChange(this)"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="">— Pilih Invoice —</option>
                                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $pi = $inv->_pi; ?>
                                    <option value="<?php echo e($inv->id); ?>"
                                        data-total="<?php echo e((int) $inv->total); ?>"
                                        data-sisa-amount="<?php echo e((int) $pi['sisa_amount']); ?>"
                                        data-total-periode="<?php echo e($pi['total_periode']); ?>"
                                        data-verified="<?php echo e($pi['verified']); ?>"
                                        data-sisa="<?php echo e($pi['sisa']); ?>"
                                        data-next-no="<?php echo e($pi['next_no']); ?>"
                                        data-awal-fmt="<?php echo e($pi['awal_fmt']); ?>"
                                        data-akhir-fmt="<?php echo e($pi['akhir_fmt']); ?>">
                                        <?php echo e($inv->invoice_no); ?> — <?php echo e($inv->customer_name); ?>

                                        <?php if($pi['sisa'] <= 0 && $pi['total_periode'] > 0): ?> (Lunas) <?php endif; ?>
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Pembayaran <span class="text-red-500">*</span></label>
                            <input type="date" name="payment_date" required
                                value="<?php echo e(date('Y-m-d')); ?>"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Metode Pembayaran <span class="text-red-500">*</span></label>
                            <input type="text" name="method" required
                                placeholder="Contoh: Transfer, Tunai, QRIS"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 text-[10px] font-bold">2</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Nominal & status</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah Pembayaran (Rp) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">Rp</span>
                                <input id="tambah_amount" type="number" name="amount" required min="1"
                                    placeholder="Pilih invoice terlebih dahulu"
                                    class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                            </div>
                            <p class="mt-1 text-xs text-gray-400">Otomatis dari sisa yang belum dibayar. Bisa diedit.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status <span class="text-red-500">*</span></label>
                            <select name="status" required
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="Pending">Pending</option>
                                <option value="Verified">Verified</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 text-[10px] font-bold">3</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Bukti pembayaran</h3>
                        <span class="text-red-500">*</span>
                    </div>

                    <div id="dropZoneTambah"
                        class="w-full border-2 border-dashed border-blue-300 bg-blue-50 rounded-xl p-6
                               flex flex-col items-center justify-center text-center cursor-pointer
                               hover:bg-blue-100 transition-colors">
                        <input type="file" name="file_pembayaran" id="fileTambah" class="hidden" required
                            accept=".pdf,.jpg,.jpeg,.png"
                            onchange="previewFilePembayaran(event,'previewTambah','dropZoneTambah')">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <i class="fa fa-cloud-upload-alt text-2xl text-blue-500"></i>
                        </div>
                        <p class="text-sm font-semibold text-blue-700">Upload bukti pembayaran</p>
                        <p class="text-xs text-gray-500 mt-1">atau <span class="font-semibold text-blue-600">klik di sini</span></p>
                        <p class="text-xs text-gray-400 mt-1">PDF, JPG, PNG (Maks 4MB)</p>
                    </div>
                    <div class="mt-3 flex justify-center">
                        <img id="previewTambah" class="hidden w-32 h-32 object-cover rounded-lg border border-blue-300" alt="Preview">
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-gray-500 text-[10px] font-bold">4</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Attachment tambahan</h3>
                        <span class="text-xs text-gray-400">(opsional, bisa lebih dari 1)</span>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer border border-dashed border-gray-300 hover:border-blue-400 bg-gray-50 hover:bg-blue-50/40 rounded-lg px-3 py-2.5 transition-colors group">
                        <i class="fa fa-paperclip text-gray-400 group-hover:text-blue-500 text-sm transition-colors"></i>
                        <span class="text-xs text-gray-500 group-hover:text-blue-600">Klik untuk pilih file attachment...</span>
                        <input type="file" id="attachmentTambah" name="attachment[]" multiple
                            class="hidden"
                            onchange="renderAttachmentList('attachmentTambah','attachmentListTambah')">
                    </label>
                    <div id="attachmentListTambah" class="mt-2 space-y-1"></div>
                </div>

            </div>

            
            <div class="border-t border-gray-100 px-6 py-4 flex justify-end gap-2">
                <button type="button" onclick="closeModalTambah()"
                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-colors">
                    <i class="fa fa-save text-sm"></i> Simpan Pembayaran
                </button>
            </div>

        </form>
    </div>
</div>


<div id="modalEdit" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 overflow-auto"
    style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4 my-auto" style="animation:slideUp .2s ease">

        <form id="formEdit" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Edit Pembayaran</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Perbarui data transaksi pembayaran</p>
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
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Informasi dasar</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Transaction ID</label>
                            <input id="edit_transaction_id" type="text" readonly
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-400 cursor-not-allowed font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Invoice <span class="text-red-500">*</span></label>
                            <select id="edit_invoice_id" name="invoice_id" required
                                onchange="onEditInvoiceChange(this)"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="">— Pilih Invoice —</option>
                                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($inv->id); ?>" data-total="<?php echo e((int) $inv->total); ?>">
                                        <?php echo e($inv->invoice_no); ?> — <?php echo e($inv->customer_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div id="edit_sisa_info" class="hidden mt-2 bg-blue-50 border border-blue-100 rounded-lg px-3 py-2 text-xs flex items-center justify-between gap-3">
                                <span class="text-gray-500">Total: <span id="edit_info_total" class="font-semibold text-gray-700">-</span></span>
                                <span class="text-gray-500">Dibayar: <span id="edit_info_paid" class="font-semibold text-yellow-600">-</span></span>
                                <span class="font-bold">Sisa: <span id="edit_info_remaining" class="text-blue-700 font-bold">-</span></span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Pembayaran <span class="text-red-500">*</span></label>
                            <input id="edit_payment_date" type="date" name="payment_date" required
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Metode Pembayaran <span class="text-red-500">*</span></label>
                            <input id="edit_method" type="text" name="method" required
                                placeholder="Contoh: Transfer, Tunai, QRIS"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 text-[10px] font-bold">2</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Nominal & status</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah Pembayaran (Rp) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">Rp</span>
                                <input id="edit_amount" type="number" name="amount" required min="1"
                                    readonly
                                    class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed focus:outline-none">
                            </div>
                            <p class="mt-1 text-xs text-gray-400">Otomatis dari total invoice</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status <span class="text-red-500">*</span></label>
                            <select id="edit_status" name="status" required
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="Pending">Pending</option>
                                <option value="Verified">Verified</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 text-[10px] font-bold">3</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Bukti pembayaran</h3>
                        <span class="text-xs text-gray-400">(opsional � kosongkan jika tidak diganti)</span>
                    </div>

                    
                    <div id="existingFile" class="hidden mb-3 flex items-center gap-3 bg-indigo-50 border border-indigo-100 rounded-lg px-4 py-3">
                        <i class="fa fa-file text-indigo-500"></i>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-indigo-700">File saat ini</p>
                            <a id="existingFileLink" href="#" target="_blank"
                                class="text-xs text-indigo-600 hover:underline truncate block">Lihat file</a>
                        </div>
                    </div>

                    <div id="dropZoneEdit"
                        class="w-full border-2 border-dashed border-blue-300 bg-blue-50 rounded-xl p-6
                               flex flex-col items-center justify-center text-center cursor-pointer
                               hover:bg-blue-100 transition-colors">
                        <input type="file" name="file_pembayaran" id="fileEdit" class="hidden"
                            accept=".pdf,.jpg,.jpeg,.png"
                            onchange="previewFilePembayaran(event,'previewEdit','dropZoneEdit')">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <i class="fa fa-cloud-upload-alt text-2xl text-blue-500"></i>
                        </div>
                        <p class="text-sm font-semibold text-blue-700">Upload file baru</p>
                        <p class="text-xs text-gray-500 mt-1">atau <span class="font-semibold text-blue-600">klik di sini</span></p>
                        <p class="text-xs text-gray-400 mt-1">PDF, JPG, PNG (Maks 4MB)</p>
                    </div>
                    <div class="mt-3 flex justify-center">
                        <img id="previewEdit" class="hidden w-32 h-32 object-cover rounded-lg border border-blue-300" alt="Preview">
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-gray-500 text-[10px] font-bold">4</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Attachment tambahan</h3>
                        <span class="text-xs text-gray-400">(opsional — kosongkan jika tidak diganti)</span>
                    </div>

                    
                    <div id="existingAttachmentWrap" class="hidden mb-3 space-y-1">
                        <p class="text-xs font-semibold text-gray-500 mb-1">Attachment saat ini:</p>
                        <div id="existingAttachmentList"></div>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer border border-dashed border-gray-300 hover:border-blue-400 bg-gray-50 hover:bg-blue-50/40 rounded-lg px-3 py-2.5 transition-colors group">
                        <i class="fa fa-paperclip text-gray-400 group-hover:text-blue-500 text-sm transition-colors"></i>
                        <span class="text-xs text-gray-500 group-hover:text-blue-600">Klik untuk pilih file baru (akan mengganti semua attachment lama)...</span>
                        <input type="file" id="attachmentEdit" name="attachment[]" multiple
                            class="hidden"
                            onchange="renderAttachmentList('attachmentEdit','attachmentListEdit')">
                    </label>
                    <div id="attachmentListEdit" class="mt-2 space-y-1"></div>
                </div>

            </div>

            
            <div class="border-t border-gray-100 px-6 py-4 flex justify-end gap-2">
                <button type="button" onclick="closeModalEdit()"
                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl odd:bg-white even:bg-gray-100 hover:bg-blue-50/50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-colors">
                    <i class="fa fa-save text-sm"></i> Update Pembayaran
                </button>
            </div>

        </form>
    </div>
</div>


<style>
    @keyframes slideUp {
        from { opacity:0; transform:translateY(16px); }
        to   { opacity:1; transform:translateY(0); }
    }
</style>

<?php $__env->startPush('scripts'); ?>
<script>
    /* -- Toggle Kolom -- */
    function toggleColDropdown() {
        document.getElementById('colDropdown').classList.toggle('hidden');
    }
    document.addEventListener('click', function(e) {
        const wrap = document.getElementById('colToggleWrap');
        if (wrap && !wrap.contains(e.target)) {
            document.getElementById('colDropdown').classList.add('hidden');
        }
    });
    function toggleColumn(colId, show) {
        document.querySelectorAll(`[data-col="${colId}"]`).forEach(el => {
            el.style.display = show ? '' : 'none';
        });
    }

    /* -- MODAL TAMBAH -- */
    const modalTambah = document.getElementById('modalTambah');
    const formTambah  = document.getElementById('formTambah');

    function onTambahInvoiceChange(sel) {
        const opt = sel.options[sel.selectedIndex];

        if (!opt || !opt.value) {
            document.getElementById('tambah_amount').value = '';
            return;
        }

        const totalInvoice = parseFloat(opt.dataset.total || 0);
        
        // Isi amount dengan TOTAL INVOICE (semua periode)
        document.getElementById('tambah_amount').value = totalInvoice > 0 ? Math.round(totalInvoice) : '';
    }

    function onEditInvoiceChange(sel) {
        const opt   = sel.options[sel.selectedIndex];
        const total = opt ? parseFloat(opt.dataset.total || 0) : 0;
        document.getElementById('edit_amount').value = total > 0 ? Math.round(total) : '';
    }

    function openModalTambah() {
        formTambah.reset();
        document.getElementById('previewTambah').classList.add('hidden');
        document.getElementById('tambah_amount').value = '';
        modalTambah.classList.remove('hidden');
        modalTambah.classList.add('flex');
    }

    function closeModalTambah() {
        modalTambah.classList.add('hidden');
        modalTambah.classList.remove('flex');
    }
    modalTambah.addEventListener('click', e => { if (e.target === modalTambah) closeModalTambah(); });

    // Validasi tambah pembayaran — border merah + alert
    formTambah.addEventListener('submit', function(e) {
        const checks = [
            { id: 'tambah_invoice_id', label: 'Invoice' },
            { name: 'payment_date',    label: 'Tanggal Pembayaran', form: formTambah },
            { name: 'method',          label: 'Metode Pembayaran',  form: formTambah },
            { id: 'tambah_amount',     label: 'Jumlah Pembayaran' },
            { id: 'fileTambah',        label: 'Bukti Pembayaran',   isFile: true },
        ];
        let invalid = [];
        checks.forEach(function(c) {
            const el = c.id
                ? document.getElementById(c.id)
                : (c.form ? c.form.querySelector('[name="' + c.name + '"]') : null);
            if (!el) return;
            const empty = c.isFile
                ? (!el.files || el.files.length === 0)
                : !el.value.trim();
            if (empty) {
                if (!c.isFile) {
                    el.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                } else {
                    // Highlight drop zone
                    const dz = document.getElementById('dropZoneTambah');
                    if (dz) dz.classList.add('border-red-500', 'bg-red-50');
                }
                invalid.push(c.label);
            } else {
                el.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                const dz = document.getElementById('dropZoneTambah');
                if (dz) dz.classList.remove('border-red-500', 'bg-red-50');
            }
        });
        if (invalid.length > 0) {
            e.preventDefault();
            alert('Field berikut wajib diisi:\n• ' + invalid.join('\n• '));
        }
    });

    // Reset border merah saat user berinteraksi
    ['tambah_invoice_id','tambah_amount'].forEach(function(id) {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', function() {
            this.classList.remove('border-red-500','ring-2','ring-red-200');
        });
    });
    // Reset input by name (payment_date, method) di form tambah
    ['payment_date','method'].forEach(function(name) {
        const el = document.querySelector('#formTambah [name="' + name + '"]');
        if (el) {
            el.addEventListener('input', function() {
                this.classList.remove('border-red-500','ring-2','ring-red-200');
            });
        }
    });
    document.getElementById('fileTambah')?.addEventListener('change', function() {
        const dz = document.getElementById('dropZoneTambah');
        if (dz) dz.classList.remove('border-red-500','bg-red-50');
    });

    /* -- MODAL EDIT -- */
    const modalEdit = document.getElementById('modalEdit');
    const formEdit  = document.getElementById('formEdit');

    function openModalEdit(id) {
        fetch("<?php echo e(url('admin/payments')); ?>/" + id + "/edit", {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(data => {
            formEdit.action = "<?php echo e(url('admin/payments')); ?>/" + id;

            document.getElementById('edit_transaction_id').value = data.transaction_id ?? '';
            document.getElementById('edit_invoice_id').value     = data.invoice_id ?? '';
            document.getElementById('edit_payment_date').value   = data.payment_date ?? '';
            document.getElementById('edit_method').value         = data.method ?? '';
            document.getElementById('edit_amount').value         = data.amount ?? '';
            document.getElementById('edit_status').value         = data.status ?? 'Pending';

            // Sync amount dari invoice total jika ada di options
            const editSel = document.getElementById('edit_invoice_id');
            const selectedOpt = editSel.options[editSel.selectedIndex];
            if (selectedOpt && selectedOpt.dataset.total > 0) {
                document.getElementById('edit_amount').value = Math.round(parseFloat(selectedOpt.dataset.total));
            }

            // File lama
            const existingBlock = document.getElementById('existingFile');
            const existingLink  = document.getElementById('existingFileLink');
            if (data.file_pembayaran) {
                existingBlock.classList.remove('hidden');
                existingLink.href        = '/' + data.file_pembayaran;
                existingLink.textContent = data.file_pembayaran_name || data.file_pembayaran.split('/').pop();
            } else {
                existingBlock.classList.add('hidden');
            }

            // Attachment lama
            const attWrap = document.getElementById('existingAttachmentWrap');
            const attList = document.getElementById('existingAttachmentList');
            let attachments = data.attachment;
            if (typeof attachments === 'string') {
                try { attachments = JSON.parse(attachments); } catch(e) { attachments = null; }
            }
            if (attachments && Array.isArray(attachments) && attachments.length > 0) {
                attWrap.classList.remove('hidden');
                attList.innerHTML = '';
                attachments.forEach(function(att) {
                    const a = document.createElement('a');
                    a.href   = '/' + att.path;
                    a.target = '_blank';
                    a.className = 'inline-flex items-center gap-1.5 text-xs text-blue-600 hover:underline max-w-full';
                    a.title = att.name || '';
                    a.innerHTML = '<i class="fa fa-paperclip text-[10px] flex-shrink-0"></i><span class="truncate">' + (att.name || att.path.split('/').pop()) + '</span>';
                    attList.appendChild(a);
                });
            } else {
                attWrap.classList.add('hidden');
                if (attList) attList.innerHTML = '';
            }

            // Reset preview upload baru
            document.getElementById('previewEdit').classList.add('hidden');
            document.getElementById('fileEdit').value = '';
            document.getElementById('attachmentListEdit').innerHTML = '';

            modalEdit.classList.remove('hidden');
            modalEdit.classList.add('flex');
        })
        .catch(err => {
            console.error('Gagal fetch data pembayaran:', err);
            alert('Gagal memuat data. Silakan coba lagi.');
        });
    }

    function closeModalEdit() {
        modalEdit.classList.add('hidden');
        modalEdit.classList.remove('flex');
    }
    modalEdit.addEventListener('click', e => { if (e.target === modalEdit) closeModalEdit(); });

    // Validasi edit pembayaran — border merah + alert
    formEdit.addEventListener('submit', function(e) {
        const checks = [
            { id: 'edit_invoice_id',    label: 'Invoice' },
            { id: 'edit_payment_date',  label: 'Tanggal Pembayaran' },
            { id: 'edit_method',        label: 'Metode Pembayaran' },
        ];
        let invalid = [];
        checks.forEach(function(c) {
            const el = document.getElementById(c.id);
            if (!el) return;
            if (!el.value.trim()) {
                el.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                invalid.push(c.label);
            } else {
                el.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
            }
        });
        if (invalid.length > 0) {
            e.preventDefault();
            alert('Field berikut wajib diisi:\n• ' + invalid.join('\n• '));
        }
    });

    // Reset border merah saat user berinteraksi di form edit
    ['edit_invoice_id','edit_payment_date','edit_method'].forEach(function(id) {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', function() {
                this.classList.remove('border-red-500','ring-2','ring-red-200');
            });
            el.addEventListener('change', function() {
                this.classList.remove('border-red-500','ring-2','ring-red-200');
            });
        }
    });

    function onEditInvoiceChange(sel) {
        const opt       = sel.options[sel.selectedIndex];
        const infoBox   = document.getElementById('edit_sisa_info');
        if (opt && opt.value) {
            const remaining = parseFloat(opt.dataset.remaining || 0);
            const total     = parseFloat(opt.dataset.total    || 0);
            const paid      = parseFloat(opt.dataset.paid     || 0);
            const fmt = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
            document.getElementById('edit_info_total').textContent    = fmt(total);
            document.getElementById('edit_info_paid').textContent     = fmt(paid);
            const sisaEl = document.getElementById('edit_info_remaining');
            sisaEl.textContent = fmt(remaining);
            sisaEl.className   = remaining <= 0 ? 'text-green-600 font-bold' : 'text-blue-700 font-bold';
            infoBox.classList.remove('hidden');
        } else {
            infoBox.classList.add('hidden');
        }
    }

    /* -- DRAG DROP & PREVIEW -- */
    function previewFilePembayaran(event, previewId, dropId) {
        const file    = event.target.files[0];
        const preview = document.getElementById(previewId);
        const drop    = document.getElementById(dropId);
        if (!file) return;

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('hidden');
            const label = drop.querySelector('p.text-sm');
            if (label) label.textContent = '✓ ' + file.name;
        }
    }

    /* -- Render daftar attachment yang dipilih -- */
    function renderAttachmentList(inputId, listId) {
        const input  = document.getElementById(inputId);
        const listEl = document.getElementById(listId);
        if (!input || !listEl) return;

        const files = Array.from(input.files);
        listEl.innerHTML = '';
        if (files.length === 0) return;

        files.forEach(function(file, idx) {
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

    function initDrop(dropId, inputId) {
        const drop  = document.getElementById(dropId);
        const input = document.getElementById(inputId);
        if (!drop || !input) return;
        drop.addEventListener('click', () => input.click());
        drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('opacity-80'); });
        drop.addEventListener('dragleave', () => drop.classList.remove('opacity-80'));
        drop.addEventListener('drop', e => {
            e.preventDefault();
            drop.classList.remove('opacity-80');
            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                input.dispatchEvent(new Event('change'));
            }
        });
    }

    initDrop('dropZoneTambah', 'fileTambah');
    initDrop('dropZoneEdit',   'fileEdit');

    // ================= CHART INITIALIZATION =================
    const paymentsChartManager = new ChartManager();

    document.addEventListener('DOMContentLoaded', function() {
        initPaymentsCharts({ filter_type: 'specific_year', specific_year: new Date().getFullYear() });

        document.addEventListener('chartFilterChange', function(e) {
            if (e.detail.filterId === 'paymentsChartFilter') {
                const filters = {
                    filter_type: e.detail.filterType,
                    start_date:  e.detail.startDate,
                    end_date:    e.detail.endDate,
                };
                if (e.detail.specificYear) filters.specific_year = e.detail.specificYear;
                updatePaymentsCharts(filters);
            }
        });
    });

    async function initPaymentsCharts(filters) {
        try {
            await paymentsChartManager.initChartsFromAPI('payments', {
                pie:  'paymentsPieChart',
                bar:  'paymentsBarChart',
                line: 'paymentsLineChart',
            }, filters, { accentLine: true });
        } catch (error) {
            console.error('Error loading payments charts:', error);
        }
    }

    async function updatePaymentsCharts(filters) {
        try {
            const isScrollable = filters.filter_type === 'custom';
            await paymentsChartManager.updateChartsFromAPI('payments', {
                pie:  'paymentsPieChart',
                bar:  'paymentsBarChart',
                line: 'paymentsLineChart',
            }, filters, { scrollable: isScrollable, accentLine: true }, { scrollable: isScrollable });
        } catch (error) {
            console.error('Error updating payments charts:', error);
        }
    }
</script>

<script>
function openPaymentAttachment(payId) {
    var imgs = (window.__payAtts || {})[payId];
    if (imgs && imgs.length) {
        openSlideshow(imgs, 0);
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/payments/index.blade.php ENDPATH**/ ?>