

<?php $__env->startSection('title', 'Data Invoice'); ?>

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

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Invoice</h1>
                <p class="text-sm text-gray-500 mt-0.5">Kelola seluruh data invoice</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('invoices.export.excel', request()->query())); ?>"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-green-600 text-green-600 rounded-lg bg-transparent hover:bg-green-600 hover:text-white transition-colors">
                    <i class="fa fa-file-excel"></i> Export Excel
                </a>
                <button type="button" id="btnTambah"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
                    <i class="fa fa-plus text-sm"></i> Tambah Invoice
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'invoiceChartFilter','defaultFilter' => 'year','showCustomRange' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'invoiceChartFilter','defaultFilter' => 'year','showCustomRange' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'invoiceChartContainer','layout' => 'stacked','pieTitle' => 'Status Invoice','pieId' => 'invoicePieChart','barTitle' => 'Invoice per Bulan','barId' => 'invoiceBarChart','lineTitle' => 'Trend Invoice','lineId' => 'invoiceLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'invoiceChartContainer','layout' => 'stacked','pieTitle' => 'Status Invoice','pieId' => 'invoicePieChart','barTitle' => 'Invoice per Bulan','barId' => 'invoiceBarChart','lineTitle' => 'Trend Invoice','lineId' => 'invoiceLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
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
                <p class="text-sm text-gray-500">Total Invoice</p>
                <h2 class="text-3xl font-bold text-blue-600 mt-2"><?php echo e($stats['total']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Lunas</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2"><?php echo e($stats['lunas']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Partial</p>
                <h2 class="text-3xl font-bold text-yellow-500 mt-2"><?php echo e($stats['partial']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Overdue</p>
                <h2 class="text-3xl font-bold text-red-500 mt-2"><?php echo e($stats['overdue']); ?></h2>
            </div>
        </div>

        
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">

        
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 py-3 border-b border-gray-100 bg-gray-50/50">
            <form method="GET" class="flex gap-2 flex-1 flex-wrap">
                <div class="relative flex-1 min-w-[180px]">
                    <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari no invoice, customer, atau order..."
                        class="w-full pl-8 pr-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <button class="bg-gray-800 text-white text-xs px-4 py-1.5 rounded-lg">Cari</button>
            </form>
            <div class="relative" id="colToggleWrap">
                <button type="button" onclick="toggleColDropdown()"
                    class="flex items-center gap-1.5 border border-gray-200 rounded-lg px-3 py-1.5 text-xs text-gray-600 bg-white hover:bg-gray-50 whitespace-nowrap">
                    <i class="bi bi-layout-three-columns"></i> Kolom <i class="bi bi-chevron-down text-[10px]"></i>
                </button>
                <div id="colDropdown"
                    class="hidden absolute right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 p-3 min-w-[160px] max-h-64 overflow-y-auto">
                    <p class="text-[10px] font-semibold text-gray-400 uppercase mb-2">Tampilkan Kolom</p>
                    <?php $__currentLoopData = ['col-noinvoice'=>'No Invoice','col-tanggal'=>'Tanggal','col-customer'=>'Customer','col-penawaran'=>'Penawaran','col-kontrak'=>'Kontrak','col-kendaraan'=>'Kendaraan','col-status'=>'Status','col-pembayaran'=>'Pembayaran','col-reminder'=>'Terakhir Reminder','col-aksi'=>'Aksi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cid=>$clabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center gap-2 py-1 cursor-pointer hover:text-blue-600 text-xs text-gray-700">
                        <input type="checkbox" class="col-toggle" data-col="<?php echo e($cid); ?>" checked onchange="toggleColumn('<?php echo e($cid); ?>', this.checked)"> <?php echo e($clabel); ?>

                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No</th>
                        <th data-col="col-noinvoice"  class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No Invoice</th>
                        <th data-col="col-tanggal"    class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tanggal</th>
                        <th data-col="col-customer"   class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Customer</th>
                        <th data-col="col-penawaran"  class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Penawaran</th>
                        <th data-col="col-kontrak"    class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Kontrak</th>
                        <th data-col="col-kendaraan"  class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Remark</th>
                        <th data-col="col-status"     class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Status</th>
                        <th data-col="col-pembayaran" class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Pembayaran</th>
                        <th data-col="col-reminder"   class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Terakhir Reminder</th>
                        <th data-col="col-aksi"       class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $statusColor = match($inv->status) {
                                'lunas'   => 'bg-green-100 text-green-700',
                                'partial' => 'bg-yellow-100 text-yellow-700',
                                'overdue' => 'bg-red-100 text-red-700',
                                default   => 'bg-gray-100 text-gray-600',
                            };
                            $payColor = match($inv->payment_status) {
                                'paid'   => 'bg-green-100 text-green-700',
                                'unpaid' => 'bg-red-100 text-red-700',
                                default  => 'bg-gray-100 text-gray-600',
                            };
                        ?>
                        <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-100 hover:bg-blue-50/50 transition-colors">
                            <td class="px-4 py-3.5 text-xs text-gray-400"><?php echo e($invoices->firstItem() + $loop->index); ?></td>
                            <td data-col="col-noinvoice"  class="px-4 py-3.5"><span class="font-mono text-xs font-semibold text-blue-700"><?php echo e($inv->invoice_no); ?></span></td>
                            <td data-col="col-tanggal"    class="px-4 py-3.5 text-sm text-gray-600"><?php echo e(optional($inv->invoice_date)->format('d M Y')); ?></td>
                            <td data-col="col-customer"   class="px-4 py-3.5 text-sm font-semibold text-gray-800"><?php echo e($inv->customer_name); ?></td>
                            <td data-col="col-penawaran"  class="px-4 py-3.5 text-sm text-gray-600"><?php echo e(optional($inv->penawaran)->no_penawaran ?? '�'); ?></td>
                            <td data-col="col-kontrak"    class="px-4 py-3.5 text-sm text-gray-600"><?php echo e(optional($inv->kontrak)->no_kontrak ?? '�'); ?></td>
                            <td data-col="col-kendaraan" class="px-4 py-3.5 text-xs text-gray-600">
                                <?php
                                    // ✅ Ambil kendaraan dari REMAKS (invoice_remaks), bukan dari pivot kendaraans
                                    $remarksList = collect();
                                    foreach ($inv->periodes as $periode) {
                                        foreach ($periode->remaks as $remak) {
                                            // Hanya tambahkan jika belum ada (deduplicate by item_name)
                                            if (!$remarksList->contains('item_name', $remak->item_name)) {
                                                $remarksList->push($remak);
                                            }
                                        }
                                    }
                                    $isLunas = $inv->payment_status === 'paid' || $inv->status === 'lunas';
                                ?>
                                <?php if($remarksList->isEmpty()): ?>
                                    <span class="text-gray-400">-</span>
                                <?php else: ?>
                                    <div class="flex flex-col gap-1">
                                    <?php $__currentLoopData = $remarksList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kdNo => $remak): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-[10px] font-bold text-gray-400">-</span>
                                            <span class="font-medium text-gray-800"><?php echo e($remak->item_name); ?></span>
                                            <?php if($isLunas): ?>
                                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-green-100 text-green-700">Lunas</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td data-col="col-status" class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($statusColor); ?>">
                                    <?php echo e($inv->status ? strtoupper($inv->status) : '�'); ?>

                                </span>
                            </td>
                            <td data-col="col-pembayaran" class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($payColor); ?>">
                                    <?php echo e($inv->payment_status ? strtoupper($inv->payment_status) : '�'); ?>

                                </span>
                            </td>
                            <td data-col="col-reminder" class="px-4 py-3.5 text-center text-xs text-gray-500">
                                <?php echo e($inv->last_email_sent_at?->format('d M Y') ?? '�'); ?>

                            </td>
                            <td data-col="col-aksi" class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                    <?php if($inv->payment_status !== 'paid'): ?>
                                    
                                    <form action="<?php echo e(route('invoices.email', $inv->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200 transition-colors">
                                            <i class="fa fa-envelope text-xs"></i>
                                        </button>
                                    </form>
                                    
                                    <a href="<?php echo e(route('invoices.print', $inv->id)); ?>" target="_blank"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 transition-colors">
                                        <i class="fa fa-download text-xs"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    
                                    <a href="<?php echo e(route('invoices.show', $inv->id)); ?>"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition-colors">
                                        <i class="fa fa-eye text-xs"></i>
                                    </a>
                                    
                                    <?php if($inv->payment_status !== 'paid'): ?>
                                    
                                    <button type="button" class="editBtn inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition-colors"
                                        data-id="<?php echo e($inv->id); ?>" data-invoice_no="<?php echo e($inv->invoice_no); ?>"
                                        data-invoice_date="<?php echo e(optional($inv->invoice_date)->format('Y-m-d')); ?>"
                                        data-customer_name="<?php echo e($inv->customer_name); ?>" data-type="<?php echo e($inv->type); ?>"
                                        data-customer_address="<?php echo e($inv->customer_address); ?>" data-telephone="<?php echo e($inv->telephone); ?>"
                                        data-email="<?php echo e($inv->email); ?>" data-contact_person="<?php echo e($inv->contact_person); ?>"
                                        data-penawaran_id="<?php echo e($inv->penawaran_id); ?>" data-kontrak_id="<?php echo e($inv->kontrak_id); ?>"
                                        data-kendaraan_id="<?php echo e($inv->kendaraan_id); ?>" data-satuan="<?php echo e($inv->satuan); ?>"
                                        data-pengirim="<?php echo e($inv->pengirim); ?>" data-ppn="<?php echo e($inv->ppn); ?>"
                                        data-pph="<?php echo e($inv->pph); ?>" data-total="<?php echo e($inv->total); ?>"
                                        data-nama_bank_ppn="<?php echo e($inv->nama_bank_ppn); ?>" data-no_rekening_ppn="<?php echo e($inv->no_rekening_ppn); ?>" data-nama_pemilik_ppn="<?php echo e($inv->nama_pemilik_ppn); ?>"
                                        data-status="<?php echo e($inv->status); ?>" data-payment_status="<?php echo e($inv->payment_status); ?>"
                                        data-staff="<?php echo e($inv->staff); ?>" data-name_staff="<?php echo e($inv->name_staff); ?>"
                                        data-direktur="<?php echo e($inv->direktur); ?>" data-name_direktur="<?php echo e($inv->name_direktur); ?>"
                                        data-ttd_staff="<?php echo e($inv->ttd_staff); ?>" data-ttd_direktur="<?php echo e($inv->ttd_direktur); ?>">
                                        <i class="fa fa-edit text-xs"></i>
                                    </button>
                                    
                                    <form action="<?php echo e(route('invoices.destroy', $inv->id)); ?>" method="POST"
                                        onsubmit="return confirm('Hapus data invoice ini?')" class="inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors">
                                            <i class="fa fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="11" class="text-center py-12 text-gray-400 text-sm">
                                <i class="fa fa-inbox text-3xl mb-3 block text-gray-300"></i>
                                Belum ada data invoice
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <div class="py-3 border-t border-gray-100"><?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal41032d87daf360242eb88dbda6c75ed1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination','data' => ['paginator' => $invoices]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($invoices)]); ?>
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

    
    <div id="modalTambah" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl w-[95%] max-w-3xl max-h-[95vh] overflow-y-auto">

            
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex gap-0">
                    <button type="button" id="tambah_tab1_btn"
                        onclick="switchTambahTab(1)"
                        class="px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tl-lg">
                        <i class="fa fa-file-alt mr-1"></i> Data Invoice
                    </button>
                    <button type="button" id="tambah_tab2_btn"
                        onclick="switchTambahTab(2)"
                        class="px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-400 cursor-not-allowed rounded-tr-lg"
                        disabled>
                        <i class="fa fa-eye mr-1"></i> Preview Remark
                    </button>
                </div>
                <button type="button" id="closeTambah"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            
            <div id="tambah_tab1_content">
            <form id="formTambah" action="<?php echo e(route('invoices.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="px-6 py-5 space-y-6">

                    
                    <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-4">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-600 flex items-center justify-center flex-shrink-0">
                                <i class="fa fa-file-contract text-white text-[9px]"></i>
                            </div>
                            <h3 class="text-xs font-semibold text-blue-700 uppercase tracking-wide">No Kontrak</h3>
                            <span class="text-xs text-blue-400">— semua data terisi otomatis</span>
                        </div>

                        
                        <select id="tambah_no_kontrak_input"
                            class="w-full border border-blue-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-500 bg-white">
                            <option value="">-- Pilih No Kontrak --</option>
                            <?php $__currentLoopData = $kontraks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ktk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ktk->no_kontrak); ?>">
                                    <?php echo e($ktk->no_kontrak); ?>

                                    <?php if($ktk->penawaran): ?>— <?php echo e($ktk->penawaran->customer_name ?? $ktk->pihak_kedua); ?><?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>

                        
                        <div id="tambah_kontrak_status" class="mt-2 hidden">
                            <span id="tambah_kontrak_status_badge" class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full"></span>
                        </div>

                        
                        <input type="hidden" name="kontrak_ids[]"   id="tambah_hidden_kontrak_id">
                        <input type="hidden" name="penawaran_ids[]" id="tambah_hidden_penawaran_id">
                        <div id="tambah_hidden_kendaraan_container"></div>
                    </div>
                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">1</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Informasi dasar</h3>
                            <span class="text-xs text-gray-400 italic">— terisi otomatis dari kontrak</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">No invoice</label>
                                <input type="text" value="(otomatis dibuat sistem)" disabled class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-400 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal invoice <span class="text-red-500">*</span></label>
                                <input type="date" name="invoice_date" value="<?php echo e(date('Y-m-d')); ?>" min="<?php echo e(date('Y-m-d')); ?>" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama customer <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_name" id="tambah_customer_name" required readonly placeholder="Otomatis dari kontrak" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipe customer</label>
                                <input type="text" id="tambah_type_display" readonly placeholder="Otomatis dari kontrak" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                                <input type="hidden" name="type" id="tambah_type_hidden" value="perorangan">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat customer</label>
                                <textarea name="customer_address" id="tambah_customer_address" rows="2" readonly placeholder="Otomatis dari kontrak" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Telepon</label>
                                <input type="text" name="telephone" id="tambah_telephone" readonly placeholder="Otomatis dari kontrak" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5 mt-3">Email</label>
                                <input type="email" name="email" id="tambah_email" readonly placeholder="Otomatis dari kontrak" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                    <span class="text-blue-600 text-[10px] font-bold">2</span>
                                </div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Periode & Remark</h3>
                            </div>
                            <button type="button" onclick="openModalTambahPeriode()" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                                <i class="fa fa-plus text-[10px]"></i> Tambah Periode
                            </button>
                        </div>
                        
                        
                        <div id="tambah_periode_list" class="space-y-3"></div>
                        
                        
                        <div id="tambah_periode_empty" class="text-xs text-gray-400 italic px-3 py-4 border border-dashed border-gray-200 rounded-lg text-center">
                            <i class="fa fa-calendar-alt text-2xl text-gray-300 mb-2 block"></i>
                            Belum ada periode. Klik <strong>Tambah Periode</strong> untuk memulai.
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">3</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Informasi invoice</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                
                                <input hidden type="text" name="satuan" id="tambah_satuan" placeholder="Contoh: Car Rent/Day"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('satuan', 'Car Rent/Month')); ?>">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pengirim</label>
                                <input type="text" name="pengirim" id="tambah_pengirim" placeholder="Nama pengirim"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('pengirim')); ?>">
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4 mt-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                    PPN (%)
                                    <?php if(($setting->ppn_default ?? 0) > 0): ?>
                                        <span class="text-blue-400 font-normal">— dari setting</span>
                                    <?php endif; ?>
                                </label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="ppn" id="tambah_ppn" min="0"
                                        value="<?php echo e(old('ppn', $setting->ppn_default ?? 0)); ?>"
                                        oninput="recalcTambahTotal(); togglePpnRekeningSection()"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 pr-7 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">%</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                    PPH (%)
                                    <span class="text-gray-400 font-normal">— opsional</span>
                                    <?php if(($setting->pph_default ?? 0) > 0): ?>
                                        <span class="text-blue-400 font-normal">— dari setting</span>
                                    <?php endif; ?>
                                </label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="pph" id="tambah_pph" min="0"
                                        value="<?php echo e(old('pph', $setting->pph_default ?? 0)); ?>"
                                        oninput="recalcTambahTotal()"
                                        placeholder="0"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 pr-7 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">%</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                    Total (Rp)
                                    <span id="tambah_total_mode_label" class="text-blue-500 font-normal">— auto calculate</span>
                                    <button type="button" onclick="toggleTambahTotalMode()" 
                                        class="ml-2 text-xs text-blue-600 hover:text-blue-800 font-medium">
                                        <i id="tambah_total_mode_icon" class="fa fa-lock"></i>
                                        <span id="tambah_total_mode_text">Unlock untuk Edit Manual</span>
                                    </button>
                                </label>
                                <input type="number" step="0.01" name="total" id="tambah_total" value="0" min="0"
                                    readonly
                                    oninput="if(_tambahTotalManualMode) updateSummaryManualMode()"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed focus:outline-none">
                                <p id="tambah_periode_info" class="mt-1 text-xs text-indigo-500 font-medium hidden"></p>
                                <p id="tambah_total_warning" class="mt-1 text-xs text-orange-600 font-medium hidden">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    Mode manual aktif - nilai tidak akan auto-calculate
                                </p>
                                <!-- <p class="mt-1 text-xs text-blue-500 flex items-center gap-1">
                                    <i class="fa fa-info-circle"></i>
                                    Sudah termasuk PPN <?php echo e($setting->ppn_default ?? 0); ?>%
                                </p> -->
                            </div>
                        </div>

                        
                        <div id="ppn_rekening_section" class="mt-4 bg-green-50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fa fa-university text-green-600"></i>
                                <h4 class="text-xs font-semibold text-green-700 uppercase tracking-wide">Rekening pembayaran</h4>
                                <span class="text-xs text-gray-500 font-normal">(Data rekening untuk pembayaran pembayaran)</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                        Nama Bank <span class="text-gray-400 font-normal">(opsional)</span>
                                    </label>
                                    <input type="text" name="nama_bank_ppn" id="tambah_nama_bank_ppn" placeholder="Contoh: BCA, Mandiri, BNI"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"
                                        value="<?php echo e(old('nama_bank_ppn')); ?>">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                        No. Rekening <span class="text-gray-400 font-normal">(opsional)</span>
                                    </label>
                                    <input type="text" name="no_rekening_ppn" id="tambah_no_rekening_ppn" placeholder="Nomor rekening"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"
                                        value="<?php echo e(old('no_rekening_ppn')); ?>">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                        Nama Pemilik <span class="text-gray-400 font-normal">(opsional)</span>
                                    </label>
                                    <input type="text" name="nama_pemilik_ppn" id="tambah_nama_pemilik_ppn" placeholder="Nama pemilik rekening"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400"
                                        value="<?php echo e(old('nama_pemilik_ppn')); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <input type="hidden" name="status" id="tambah_status_hidden" value="draft">
                    <input type="hidden" name="payment_status" id="tambah_payment_status_hidden" value="unpaid">
                    <input type="hidden" id="tambah_jumlah_bayar" name="jumlah_dibayar" value="0">

                    <div class="border-t border-gray-100"></div>

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">4</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Penandatangan</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            
                            <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                                <p class="text-xs font-semibold text-gray-500"><i class="fa fa-user text-gray-400 mr-1"></i> Staff</p>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jabatan staff <span class="text-red-500">*</span></label>
                                    <select name="staff" id="tambah_staff" required
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                        <option value="">-- Pilih Jabatan Staf --</option>
                                        <option>Direktur Utama (CEO)</option>
                                        <option>Wakil Direktur (Vice President)</option>
                                        <option>Manajer Umum (General Manager)</option>
                                        <option>Manajer Operasional</option>
                                        <option>Manajer Keuangan</option>
                                        <option>Manajer Pemasaran</option>
                                        <option>Manajer SDM (HR Manager)</option>
                                        <option>Supervisor / Koordinator</option>
                                        <option>Staf Administrasi</option>
                                        <option>Staf Keuangan</option>
                                        <option>Staf Pemasaran</option>
                                        <option>Staf IT</option>
                                        <option>Customer Service</option>
                                        <option>Office Boy / Office Girl</option>
                                        <option>Security</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama staff <span class="text-red-500">*</span></label>
                                    <input type="text" name="name_staff" id="tambah_name_staff" placeholder="Nama lengkap" required
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('name_staff')); ?>">
                                </div>
                                
                                <input type="hidden" name="ttd_staff_path" id="tambah_staff_path">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanda Tangan Staff</label>
                                    <?php echo $__env->make('admin.invoice._ttd_picker', ['uid' => 'tambah_staff', 'field' => 'ttd_staff'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>

                            
                            <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                                <p class="text-xs font-semibold text-gray-500"><i class="fa fa-user-tie text-gray-400 mr-1"></i> Direktur</p>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jabatan direktur <span class="text-red-500">*</span></label>
                                    <select name="direktur" id="tambah_direktur" required
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                        <option value="">-- Pilih Jabatan Direktur --</option>
                                        <option>Direktur Utama (CEO)</option>
                                        <option>Wakil Direktur (Vice President)</option>
                                        <option>Manajer Umum (General Manager)</option>
                                        <option>Manajer Operasional</option>
                                        <option>Manajer Keuangan</option>
                                        <option>Manajer Pemasaran</option>
                                        <option>Manajer SDM (HR Manager)</option>
                                        <option>Supervisor / Koordinator</option>
                                        <option>Staf Administrasi</option>
                                        <option>Staf Keuangan</option>
                                        <option>Staf Pemasaran</option>
                                        <option>Staf IT</option>
                                        <option>Customer Service</option>
                                        <option>Office Boy / Office Girl</option>
                                        <option>Security</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama direktur <span class="text-red-500">*</span></label>
                                    <input type="text" name="name_direktur" id="tambah_name_direktur" placeholder="Nama lengkap" required
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('name_direktur')); ?>">
                                </div>
                                <input type="hidden" name="ttd_direktur_path" id="tambah_direktur_path">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanda Tangan Direktur</label>
                                    <?php echo $__env->make('admin.invoice._ttd_picker', ['uid' => 'tambah_direktur', 'field' => 'ttd_direktur'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="border-t border-gray-100 px-6 py-4 flex justify-end gap-2">
                    <button type="button" id="closeTambah2"
                        class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="button" id="btnSimpanTambah"
                        onclick="handleLanjutKePeriode()"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl">
                        <i class="fa fa-arrow-right text-sm"></i> Lanjut ke Preview Kendaraan
                    </button>
                </div>
            </form>
            </div>

            
            <div id="tambah_tab2_content" class="hidden">
                <div class="px-6 py-5">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-gray-800">Preview: Kendaraan & Periode</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Invoice: <span id="tambah_invoice_no_label_tab2" class="font-semibold text-blue-600">-</span></p>
                            <p class="text-xs text-gray-400 mt-0.5">Kontrak: <span id="tambah_kontrak_no_label_tab2" class="font-semibold text-gray-700">-</span></p>
                        </div>
                        <div class="text-xs text-gray-400 italic">
                            <i class="fa fa-info-circle"></i> Read-only preview
                        </div>
                    </div>
                    
                    
                    <div id="tambah_periode_list_readonly" class="space-y-3">
                        <!-- Periode cards will be rendered here (read-only) -->
                    </div>
                    
                    <div id="tambah_periode_empty_readonly" class="text-xs text-gray-400 italic px-3 py-10 border border-dashed border-gray-200 rounded-lg text-center">
                        <i class="fa fa-eye-slash text-3xl text-gray-300 mb-2 block"></i>
                        Belum ada data. Tambahkan Periode & Remark di <strong>Tab 1</strong> terlebih dahulu.
                    </div>

                    
                    <div class="mt-6 flex justify-end">
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-300 rounded-xl px-5 py-4 min-w-[320px]">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-bold text-gray-700">GRAND TOTAL</span>
                                <span id="tambah_grand_total_label" class="text-2xl font-bold text-blue-700">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-100 px-6 py-4 flex justify-between items-center">
                    <button type="button" onclick="switchTambahTab(1)"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                        <i class="fa fa-arrow-left text-xs"></i> Kembali
                    </button>
                    <button type="button" id="btnSelesaiTambah"
                        class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-xl">
                        <i class="fa fa-save"></i> Simpan Invoice
                    </button>
                </div>
            </div>

        </div>
    </div>

    
    <div id="modalShow" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl w-[95%] max-w-3xl max-h-[95vh] overflow-y-auto">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Detail Invoice</h2>
                    <p id="show_subtitle" class="text-xs text-gray-400 mt-0.5"></p>
                </div>
                <button type="button" id="closeShow"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50">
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
                            <p class="text-xs text-gray-400 mb-0.5">No Invoice</p>
                            <p id="show_invoice_no" class="text-sm font-semibold text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Tanggal Invoice</p>
                            <p id="show_invoice_date" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Nama Customer</p>
                            <p id="show_customer_name" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Tipe Customer</p>
                            <p id="show_type" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Alamat Customer</p>
                            <p id="show_customer_address" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Telepon</p>
                            <p id="show_telephone" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Email</p>
                            <p id="show_email" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Contact Person</p>
                            <p id="show_contact_person" class="text-sm text-gray-800">-</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 text-[10px] font-bold">2</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Relasi dokumen</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Penawaran</p>
                            <p id="show_penawaran" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Kontrak</p>
                            <p id="show_kontrak" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Kendaraan</p>
                            <p id="show_kendaraan" class="text-sm text-gray-800">-</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 text-[10px] font-bold">3</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Informasi invoice</h3>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Satuan</p>
                            <p id="show_satuan" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Pengirim</p>
                            <p id="show_pengirim" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">PPN (%)</p>
                            <p id="show_ppn" class="text-sm text-gray-800">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">PPH (%)</p>
                            <p id="show_pph" class="text-sm text-gray-800">-</p>
                        </div>
                    </div>
                    <div class="mt-4 bg-blue-50 rounded-xl px-5 py-4 flex items-center justify-between">
                        <span class="text-sm font-semibold text-blue-700">Total</span>
                        <span id="show_total" class="text-xl font-bold text-blue-700">Rp 0</span>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 text-[10px] font-bold">4</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</h3>
                    </div>
                    <div class="flex gap-4">
                        <div>
                            <p class="text-xs text-gray-400 mb-1.5">Status Invoice</p>
                            <span id="show_status" class="px-3 py-1 rounded-full text-xs font-semibold">-</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 mb-1.5">Status Pembayaran</p>
                            <span id="show_payment_status" class="px-3 py-1 rounded-full text-xs font-semibold">-</span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-blue-600 text-[10px] font-bold">5</span>
                        </div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Penandatangan</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                            <p class="text-xs font-semibold text-gray-500"><i class="fa fa-user text-gray-400 mr-1"></i>
                                Staff</p>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <p class="text-xs text-gray-400 mb-0.5">Jabatan</p>
                                    <p id="show_staff" class="text-sm text-gray-800">-</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 mb-0.5">Nama</p>
                                    <p id="show_name_staff" class="text-sm text-gray-800">-</p>
                                </div>
                            </div>
                            <div id="show_ttd_staff_wrap" class="hidden">
                                <p class="text-xs text-gray-400 mb-1">Tanda Tangan</p>
                                <img id="show_ttd_staff_img" src="" alt="TTD Staff" class="w-28 rounded border">
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                            <p class="text-xs font-semibold text-gray-500"><i
                                    class="fa fa-user-tie text-gray-400 mr-1"></i> Direktur</p>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <p class="text-xs text-gray-400 mb-0.5">Jabatan</p>
                                    <p id="show_direktur" class="text-sm text-gray-800">-</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 mb-0.5">Nama</p>
                                    <p id="show_name_direktur" class="text-sm text-gray-800">-</p>
                                </div>
                            </div>
                            <div id="show_ttd_direktur_wrap" class="hidden">
                                <p class="text-xs text-gray-400 mb-1">Tanda Tangan</p>
                                <img id="show_ttd_direktur_img" src="" alt="TTD Direktur"
                                    class="w-28 rounded border">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="border-t border-gray-100 px-6 py-4 flex justify-end">
                <button type="button" id="closeShow2"
                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    
    <div id="modalEdit" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl w-[95%] max-w-3xl max-h-[95vh] overflow-y-auto">

            
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <i class="fa fa-file-alt text-blue-600"></i>
                    <h2 class="text-base font-bold text-gray-800">Edit Invoice</h2>
                </div>
                <button type="button" id="closeEdit"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            
            <form id="formEdit" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="px-6 py-5 space-y-6">

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">1</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Informasi dasar</h3>
                            <span class="text-xs text-gray-400 italic">— readonly</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">No invoice</label>
                                <input id="edit_invoice_no" type="text" readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-100 text-gray-600 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal invoice</label>
                                <input id="edit_invoice_date" type="date" readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-100 text-gray-600 cursor-not-allowed">
                                <input type="hidden" name="invoice_date" id="edit_invoice_date_hidden">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama customer</label>
                                <input id="edit_customer_name" type="text" readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-100 text-gray-600 cursor-not-allowed">
                                <input type="hidden" name="customer_name" id="edit_customer_name_hidden">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipe customer</label>
                                <input id="edit_type_display" type="text" readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-100 text-gray-600 cursor-not-allowed">
                                <input type="hidden" name="type" id="edit_type_hidden">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat customer</label>
                                <textarea id="edit_customer_address" readonly rows="2"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-100 text-gray-600 cursor-not-allowed"></textarea>
                                <input type="hidden" name="customer_address" id="edit_customer_address_hidden">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Telepon</label>
                                <input id="edit_telephone" type="text" readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-100 text-gray-600 cursor-not-allowed">
                                <input type="hidden" name="telephone" id="edit_telephone_hidden">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                                <input id="edit_email" type="email" readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-100 text-gray-600 cursor-not-allowed">
                                <input type="hidden" name="email" id="edit_email_hidden">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Contact person</label>
                                <input id="edit_contact_person" type="text" readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-100 text-gray-600 cursor-not-allowed">
                                <input type="hidden" name="contact_person" id="edit_contact_person_hidden">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">2</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Preview & Periode</h3>
                            <span class="text-xs text-gray-400 italic">— readonly</span>
                        </div>
                        
                        
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-4 mb-4">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fa fa-file-invoice text-blue-600 text-sm"></i>
                                <h4 class="text-xs font-bold text-blue-800">Preview Invoice</h4>
                            </div>
                            <div class="grid grid-cols-2 gap-x-4 gap-y-1.5 text-xs">
                                <div>
                                    <span class="text-blue-500 font-medium">No Invoice:</span>
                                    <span id="preview_invoice_no" class="text-blue-900 font-semibold ml-1">-</span>
                                </div>
                                <div>
                                    <span class="text-blue-500 font-medium">Customer:</span>
                                    <span id="preview_customer_name" class="text-blue-900 font-semibold ml-1">-</span>
                                </div>
                                <div>
                                    <span class="text-blue-500 font-medium">Tanggal:</span>
                                    <span id="preview_invoice_date" class="text-blue-900 font-semibold ml-1">-</span>
                                </div>
                                <div>
                                    <span class="text-blue-500 font-medium">Total:</span>
                                    <span id="preview_total" class="text-blue-900 font-semibold ml-1">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    
                                    <h4 class="text-xs font-semibold text-gray-700">Remark</h4>
                                </div>
                                <button type="button" onclick="addEditPeriode()" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                                    <i class="fa fa-plus text-[10px]"></i> Tambah Periode
                                </button>
                            </div>
                            
                            
                            <div id="edit_periode_list" class="space-y-3"></div>
                            
                            
                            <div id="edit_periode_empty" class="text-xs text-gray-400 italic px-3 py-3 border border-dashed border-gray-200 rounded-lg text-center">
                                <i class="fa fa-calendar-alt text-xl text-gray-300 mb-1 block"></i>
                                Belum ada periode. Klik <strong>Tambah Periode</strong> untuk memulai.
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <div class="hidden">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">2</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Relasi dokumen</h3>
                            <span class="text-xs text-gray-400">(opsional, bisa lebih dari satu)</span>
                        </div>

                        
                        <div class="mb-3">
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-semibold text-gray-600">Penawaran</label>
                                <button type="button" onclick="addRelRow('edit','penawaran')"
                                    class="text-xs text-blue-600 hover:underline flex items-center gap-1">
                                    <i class="fa fa-plus text-[10px]"></i> Tambah
                                </button>
                            </div>
                            <div id="edit_penawaran_rows" class="space-y-2">
                                <div class="flex gap-2 items-center rel-row">
                                    <select name="penawaran_ids[]" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                        <option value="">� Tidak ada �</option>
                                        <?php $__currentLoopData = $penawarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($p->id); ?>" <?php echo e(old('penawaran_ids[]') == $p->id ? 'selected' : ''); ?>><?php echo e($p->no_penawaran); ?> � <?php echo e($p->customer_name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <button type="button" onclick="removeRelRow(this)" class="text-red-400 hover:text-red-600 text-sm px-1"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>

                        
                        <div class="mb-3">
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-semibold text-gray-600">Kontrak</label>
                                <button type="button" onclick="addRelRow('edit','kontrak')"
                                    class="text-xs text-blue-600 hover:underline flex items-center gap-1">
                                    <i class="fa fa-plus text-[10px]"></i> Tambah
                                </button>
                            </div>
                            <div id="edit_kontrak_rows" class="space-y-2">
                                <div class="flex gap-2 items-center rel-row">
                                    <select name="kontrak_ids[]" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                        <option value="">� Tidak ada �</option>
                                        <?php $__currentLoopData = $kontraks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($k->id); ?>" <?php echo e(old('kontrak_ids[]') == $k->id ? 'selected' : ''); ?>><?php echo e($k->no_kontrak ?? '#' . $k->id); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <button type="button" onclick="removeRelRow(this)" class="text-red-400 hover:text-red-600 text-sm px-1"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">3</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Informasi invoice</h3>
                            <span class="text-xs text-blue-500 italic">— dapat diedit</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Satuan</label>
                                <input id="edit_satuan" type="text" name="satuan"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('satuan')); ?>">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pengirim</label>
                                <input id="edit_pengirim" type="text" name="pengirim"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('pengirim')); ?>">
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4 mt-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">PPN (%)</label>
                                <input id="edit_ppn" type="number" step="0.01" name="ppn" min="0"
                                    oninput="recalcEditTotal(); toggleEditPpnRekeningSection()"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('ppn')); ?>">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">PPH (%) <span class="text-gray-400 font-normal">— opsional</span></label>
                                <input id="edit_pph" type="number" step="0.01" name="pph" min="0"
                                    placeholder="0"
                                    oninput="recalcEditTotal()"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('pph')); ?>">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Total (Rp)
                                    <span class="text-gray-400 font-normal">— otomatis</span>
                                </label>
                                <input id="edit_total" type="number" step="0.01" name="total" min="0"
                                    readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed focus:outline-none" value="<?php echo e(old('total')); ?>">
                                <p class="mt-1 text-xs text-blue-500 flex items-center gap-1">
                                    <i class="fa fa-info-circle"></i>
                                    Sudah termasuk PPN <?php echo e($setting->ppn_default ?? 0); ?>%
                                </p>
                            </div>
                        </div>

                        
                        <div id="edit_ppn_rekening_section" class="mt-4 <?php echo e(old('ppn', 0) > 0 ? '' : 'hidden'); ?>">
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                                <div class="flex items-center gap-2 mb-3">
                                    <i class="fa fa-university text-blue-600 text-sm"></i>
                                    <h4 class="text-xs font-bold text-blue-700 uppercase">Rekening PPN</h4>
                                    <span class="text-[10px] text-blue-500 italic">— opsional</span>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Bank</label>
                                        <input type="text" name="nama_bank_ppn" id="edit_nama_bank_ppn" placeholder="Contoh: BCA, Mandiri, BNI"
                                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('nama_bank_ppn')); ?>">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Rekening</label>
                                        <input type="text" name="no_rekening_ppn" id="edit_no_rekening_ppn" placeholder="Nomor rekening"
                                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('no_rekening_ppn')); ?>">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Pemilik</label>
                                        <input type="text" name="nama_pemilik_ppn" id="edit_nama_pemilik_ppn" placeholder="Nama pemilik rekening"
                                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('nama_pemilik_ppn')); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">4</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status invoice</label>
                                <select id="edit_status" name="status"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                    <option value="draft" <?php echo e(old('status') == 'draft' ? 'selected' : ''); ?>>Draft</option>
                                    <option value="partial" <?php echo e(old('status') == 'partial' ? 'selected' : ''); ?>>Partial</option>
                                    <option value="overdue" <?php echo e(old('status') == 'overdue' ? 'selected' : ''); ?>>Overdue</option>
                                    <option value="lunas" <?php echo e(old('status') == 'lunas' ? 'selected' : ''); ?>>Lunas</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status pembayaran</label>
                                <select id="edit_payment_status" name="payment_status"
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                    <option value="unpaid" <?php echo e(old('payment_status') == 'unpaid' ? 'selected' : ''); ?>>Unpaid</option>
                                    <option value="paid" <?php echo e(old('payment_status') == 'paid' ? 'selected' : ''); ?>>Paid</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-600 text-[10px] font-bold">5</span>
                            </div>
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Penandatangan</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                                <p class="text-xs font-semibold text-gray-500"><i
                                        class="fa fa-user text-gray-400 mr-1"></i> Staff</p>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jabatan staff</label>
                                    <select id="edit_staff" name="staff"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                        <option value="">-- Pilih Jabatan Staf --</option>
                                        <option>Direktur Utama (CEO)</option>
                                        <option>Wakil Direktur (Vice President)</option>
                                        <option>Manajer Umum (General Manager)</option>
                                        <option>Manajer Operasional</option>
                                        <option>Manajer Keuangan</option>
                                        <option>Manajer Pemasaran</option>
                                        <option>Manajer SDM (HR Manager)</option>
                                        <option>Supervisor / Koordinator</option>
                                        <option>Staf Administrasi</option>
                                        <option>Staf Keuangan</option>
                                        <option>Staf Pemasaran</option>
                                        <option>Staf IT</option>
                                        <option>Customer Service</option>
                                        <option>Office Boy / Office Girl</option>
                                        <option>Security</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama staff</label>
                                    <input id="edit_name_staff" type="text" name="name_staff"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('name_staff')); ?>">
                                </div>
                                <input type="hidden" name="ttd_staff_path" id="edit_staff_path">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanda Tangan Staff</label>
                                    <?php echo $__env->make('admin.invoice._ttd_picker', ['uid' => 'edit_staff', 'field' => 'ttd_staff'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                                <p class="text-xs font-semibold text-gray-500"><i
                                        class="fa fa-user-tie text-gray-400 mr-1"></i> Direktur</p>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jabatan direktur</label>
                                    <select id="edit_direktur" name="direktur"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                        <option value="">-- Pilih Jabatan Direktur --</option>
                                        <option>Direktur Utama (CEO)</option>
                                        <option>Wakil Direktur (Vice President)</option>
                                        <option>Manajer Umum (General Manager)</option>
                                        <option>Manajer Operasional</option>
                                        <option>Manajer Keuangan</option>
                                        <option>Manajer Pemasaran</option>
                                        <option>Manajer SDM (HR Manager)</option>
                                        <option>Supervisor / Koordinator</option>
                                        <option>Staf Administrasi</option>
                                        <option>Staf Keuangan</option>
                                        <option>Staf Pemasaran</option>
                                        <option>Staf IT</option>
                                        <option>Customer Service</option>
                                        <option>Office Boy / Office Girl</option>
                                        <option>Security</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama direktur</label>
                                    <input id="edit_name_direktur" type="text" name="name_direktur"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" value="<?php echo e(old('name_direktur')); ?>">
                                </div>
                                <input type="hidden" name="ttd_direktur_path" id="edit_direktur_path">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanda Tangan Direktur</label>
                                    <?php echo $__env->make('admin.invoice._ttd_picker', ['uid' => 'edit_direktur', 'field' => 'ttd_direktur'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="border-t border-gray-100 px-6 py-4 flex justify-end gap-2">
                    <button type="button" id="closeEdit2"
                        class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl">
                        <i class="fa fa-save text-sm"></i> Update Invoice
                    </button>
                </div>
            </form>

        </div>
    </div>

    
    <div id="modalTambahPeriode" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[60]">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 max-h-[90vh] flex flex-col">
            <div class="flex items-center justify-between px-6 py-4 border-b flex-shrink-0">
                <h3 class="text-sm font-semibold text-gray-800">Tambah Periode</h3>
                <button type="button" id="closeTambahPeriode" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none"><i class="fa fa-times"></i></button>
            </div>

            
            <div id="periodeCheckboxSection" class="hidden flex-1 overflow-y-auto">
                <div class="px-6 pt-4 pb-2">
                    <p class="text-xs text-gray-500 mb-3">
                        <i class="fa fa-info-circle text-blue-400 mr-1"></i>
                        Pilih satu atau lebih remak. Jika pilih &gt;1, periode awal diambil dari tanggal mulai remak pertama dan periode akhir dari tanggal selesai remak terakhir.
                    </p>
                    
                    <label class="flex items-center gap-2 px-3 py-2 rounded-lg bg-gray-50 border border-gray-200 cursor-pointer mb-3 hover:bg-blue-50 hover:border-blue-200">
                        <input type="checkbox" id="checkAllPeriode" class="w-4 h-4 rounded accent-blue-600">
                        <span class="text-xs font-semibold text-gray-600">Pilih Semua</span>
                    </label>
                    
                    <div id="periodeCheckboxList" class="space-y-2"></div>
                </div>
                
                <div id="periodeCheckboxPreview" class="hidden px-6 pb-4 pt-2">
                    <div class="bg-blue-50 border border-blue-200 rounded-xl px-4 py-3">
                        <p class="text-xs font-semibold text-blue-700 mb-1.5"><i class="fa fa-calendar-check mr-1"></i> Periode yang akan dibuat:</p>
                        <div class="flex items-center gap-3 flex-wrap">
                            <div>
                                <span class="text-[10px] text-blue-400 block">Tanggal Awal</span>
                                <span id="previewPeriodeAwal" class="text-xs font-bold text-blue-800">–</span>
                            </div>
                            <div class="text-blue-300 text-sm">→</div>
                            <div>
                                <span class="text-[10px] text-blue-400 block">Tanggal Akhir</span>
                                <span id="previewPeriodeAkhir" class="text-xs font-bold text-blue-800">–</span>
                            </div>
                            <div class="ml-auto">
                                <span class="text-[10px] text-blue-400 block text-right">Jumlah Remak</span>
                                <span id="previewJumlahRemak" class="text-xs font-bold text-blue-800 block text-right">0 item</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div id="periodeManualSection" class="px-6 py-5 space-y-4">
                <p class="text-xs text-gray-400 italic">
                    <i class="fa fa-pencil-alt mr-1"></i> Tidak ada data rental aktif. Isi tanggal secara manual.
                </p>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Awal <span class="text-red-500">*</span></label>
                    <input type="date" id="tambahPeriodeAwal" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Akhir</label>
                    <input type="date" id="tambahPeriodeAkhir" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>

            <div class="border-t px-6 py-4 flex justify-end gap-2 flex-shrink-0">
                <button type="button" id="closeTambahPeriode2" class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">Batal</button>
                <button type="button" id="saveTambahPeriode" class="px-5 py-2 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-xl">
                    <i class="fa fa-plus mr-1"></i> Simpan Periode
                </button>
            </div>
        </div>
    </div>

    
    <div id="modalTambahRemak" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[60]">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h3 class="text-sm font-semibold text-gray-800">Tambah Remak</h3>
                <button type="button" id="closeTambahRemak" class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none"><i class="fa fa-times"></i></button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan <span class="text-red-500">*</span></label>
                    <textarea id="tambahRemakText" rows="3" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400" placeholder="Contoh: Sewa Mobil Innova Reborn Nopol B 2471 SYM"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">QTY <span class="text-red-500">*</span></label>
                        <input type="number" id="tambahRemakQty" value="1" min="1" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" id="tambahRemakPrice" value="0" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    </div>
                </div>
            </div>
            <div class="border-t px-6 py-4 flex justify-end gap-2">
                <button type="button" id="closeTambahRemak2" class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">Batal</button>
                <button type="button" id="saveTambahRemak" class="px-5 py-2 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-xl">Simpan</button>
            </div>
        </div>
    </div>

    
    <script>
        function rpFmt(n) { return 'Rp ' + Number(n||0).toLocaleString('id-ID'); }

        function fmtDate(s) {
            if (!s) return '';
            const d = new Date(s);
            return d.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric' });
        }

        // Toggle PPN Rekening Section - Selalu tampil dengan warna penuh
        function togglePpnRekeningSection() {
            // Section rekening PPN selalu tampil, tidak ada perubahan visual
            // Fungsi ini tetap dipanggil untuk kompatibilitas, tapi tidak melakukan apa-apa
        }

        // Variable untuk track mode total (auto atau manual)
        let _tambahTotalManualMode = false;

        // Function untuk toggle mode edit total
        function toggleTambahTotalMode() {
            _tambahTotalManualMode = !_tambahTotalManualMode;
            const totalInput = document.getElementById('tambah_total');
            const modeLabel = document.getElementById('tambah_total_mode_label');
            const modeIcon = document.getElementById('tambah_total_mode_icon');
            const modeText = document.getElementById('tambah_total_mode_text');
            const warning = document.getElementById('tambah_total_warning');

            if (_tambahTotalManualMode) {
                // Mode MANUAL: bisa edit
                totalInput.removeAttribute('readonly');
                totalInput.classList.remove('bg-gray-50', 'text-gray-500', 'cursor-not-allowed');
                totalInput.classList.add('bg-white', 'text-gray-900', 'ring-2', 'ring-blue-200');
                modeLabel.textContent = '— manual edit';
                modeLabel.classList.remove('text-blue-500');
                modeLabel.classList.add('text-orange-500');
                modeIcon.classList.remove('fa-lock');
                modeIcon.classList.add('fa-unlock');
                modeText.textContent = 'Lock untuk Auto Calculate';
                warning.classList.remove('hidden');
                
                // Update summary display untuk mode manual
                updateSummaryManualMode();
            } else {
                // Mode AUTO: readonly, akan auto-calculate
                totalInput.setAttribute('readonly', 'readonly');
                totalInput.classList.remove('bg-white', 'text-gray-900', 'ring-2', 'ring-blue-200');
                totalInput.classList.add('bg-gray-50', 'text-gray-500', 'cursor-not-allowed');
                modeLabel.textContent = '— auto calculate';
                modeLabel.classList.remove('text-orange-500');
                modeLabel.classList.add('text-blue-500');
                modeIcon.classList.remove('fa-unlock');
                modeIcon.classList.add('fa-lock');
                modeText.textContent = 'Unlock untuk Edit Manual';
                warning.classList.add('hidden');
                // Trigger recalc untuk update nilai
                recalcTambahTotal();
            }
        }

        // Function untuk update summary saat mode manual
        function updateSummaryManualMode() {
            const totalManual = parseFloat(document.getElementById('tambah_total')?.value) || 0;
            const ppnLabel = document.getElementById('tambahSummaryPpnLabel');
            const ppnEl = document.getElementById('tambahSummaryPpn');
            const grandEl = document.getElementById('tambahSummaryGrand');
            const subTotalEl = document.getElementById('tambahSummarySubTotal');

            // Set PPN jadi 0 / tampilan aja
            if (ppnLabel) ppnLabel.textContent = 'PPN';
            if (ppnEl) ppnEl.textContent = '-';
            
            // SubTotal = Total Manual (karena ga ada PPN/PPH)
            if (subTotalEl) subTotalEl.textContent = rpFmt(totalManual);
            
            // Grand Total = Total Manual
            if (grandEl) grandEl.textContent = rpFmt(totalManual);
        }

        function recalcTambahTotal() {
            // Skip auto-calculate jika mode manual aktif
            if (_tambahTotalManualMode) {
                // Update summary berdasarkan nilai manual
                updateSummaryManualMode();
                return;
            }

            const ppnPct = parseFloat(document.getElementById('tambah_ppn')?.value) || 0;

            // ✨ PRIORITAS BARU: Hitung dari _periodeState.list (sistem baru) ✨
            let base = 0;
            if (window._periodeState && window._periodeState.list && window._periodeState.list.length > 0) {
                // Hitung total dari semua periode & remarks
                window._periodeState.list.forEach(periode => {
                    (periode.remaks || []).forEach(remak => {
                        base += remak.subtotal || 0;
                    });
                });
                console.log('💰 recalcTambahTotal: Calculated from _periodeState.list, base =', base);
            } else {
                // Fallback: Hitung dari rental_details (sistem lama)
                base = parseFloat(window._tambahSubTotalBase) || 0;
                if (!base) {
                    const details = window._tambahRentalDetails || [];
                    details.forEach(entry => {
                        (entry.remak_items || []).forEach(item => {
                            base += (parseFloat(item.qty) || 1) * (parseFloat(item.price) || 0);
                        });
                        if (entry.biaya_driver > 0) {
                            base += parseFloat(entry.biaya_driver) || 0;
                        }
                    });
                }
                console.log('💰 recalcTambahTotal: Calculated from rental_details (fallback), base =', base);
            }

            const ppnNom = Math.round(base * ppnPct / 100);
            const grand  = base + ppnNom;

            const ppnLabel = document.getElementById('tambahSummaryPpnLabel');
            const ppnEl    = document.getElementById('tambahSummaryPpn');
            const grandEl  = document.getElementById('tambahSummaryGrand');
            const subtotalEl = document.getElementById('tambahSummarySubTotal');
            
            if (ppnLabel) ppnLabel.textContent = ppnPct > 0 ? `PPN ${ppnPct}%` : 'PPN';
            if (ppnEl)    ppnEl.textContent    = ppnNom > 0 ? rpFmt(ppnNom) : '-';
            if (subtotalEl) subtotalEl.textContent = rpFmt(base); // ✨ Update subtotal display
            if (grandEl)  grandEl.textContent  = rpFmt(grand);

            const totalEl = document.getElementById('tambah_total');
            if (totalEl) totalEl.value = grand;
        }

        function toggleEditPpnRekeningSection() {
            const ppnValue = parseFloat(document.getElementById('edit_ppn')?.value) || 0;
            const section = document.getElementById('edit_ppn_rekening_section');
            if (!section) return;
            
            if (ppnValue > 0) {
                section.classList.remove('hidden');
            } else {
                section.classList.add('hidden');
            }
        }

        function recalcEditTotal() {
            const ppnPct = parseFloat(document.getElementById('edit_ppn')?.value) || 0;
            const pphPct = parseFloat(document.getElementById('edit_pph')?.value) || 0;
            const base   = parseFloat(window._editSubTotalBase || 0);
            
            // Hitung PPN
            const ppnNom = Math.round(base * ppnPct / 100);
            const afterPpn = base + ppnNom;
            
            // Hitung PPH (dari subtotal + PPN)
            const pphNom = Math.round(afterPpn * pphPct / 100);
            const grand  = afterPpn - pphNom;

            const totalEl = document.getElementById('edit_total');
            if (totalEl) totalEl.value = grand;
        }

        function switchTambahTab(tab) {
            const tab1Btn = document.getElementById('tambah_tab1_btn');
            const tab2Btn = document.getElementById('tambah_tab2_btn');
            const tab1Con = document.getElementById('tambah_tab1_content');
            const tab2Con = document.getElementById('tambah_tab2_content');
            if (!tab1Btn) return;
            if (tab === 1) {
                tab1Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tl-lg';
                tab2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-400 cursor-not-allowed rounded-tr-lg';
                tab1Con.classList.remove('hidden');
                tab2Con.classList.add('hidden');
            } else {
                // ✨ Remove blocking condition - allow Tab 2 even without invoice ID
                // if (!window._currentTambahInvoiceId) return;
                
                // ✨ Save snapshot before switching to Tab 2 ✨
                if (window._periodeState && window._periodeState.list) {
                    window._kendaraanInvoiceState.periodeSnapshot = JSON.parse(JSON.stringify(window._periodeState.list));
                    console.log('📸 Snapshot saved on tab switch to Tab 2:', window._kendaraanInvoiceState.periodeSnapshot.length, 'periodes');
                }
                
                tab1Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-blue-600 rounded-tl-lg';
                tab2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tr-lg';
                tab1Con.classList.add('hidden');
                tab2Con.classList.remove('hidden');
                
                // ✨ Populate Tab 2 from Tab 1 periode data ✨
                populateTab2FromPeriodeState();
                
                // ✅ Attach submit handler when Tab 2 becomes visible
                if (typeof attachSimpanInvoiceHandler === 'function') {
                    attachSimpanInvoiceHandler();
                }
                
                if (typeof loadPeriodesTambah === 'function') loadPeriodesTambah();
            }
        }

        function openTambahPeriodeModal() {
            // Reset input manual
            const elAwal  = document.getElementById('tambahPeriodeAwal');
            const elAkhir = document.getElementById('tambahPeriodeAkhir');
            if (elAwal)  elAwal.value  = '';
            if (elAkhir) elAkhir.value = '';

            const details = window._tambahRentalDetails || [];
            const checkboxSection = document.getElementById('periodeCheckboxSection');
            const manualSection   = document.getElementById('periodeManualSection');
            const listEl          = document.getElementById('periodeCheckboxList');
            const previewEl       = document.getElementById('periodeCheckboxPreview');
            const checkAll        = document.getElementById('checkAllPeriode');

            if (details.length > 0) {
                // Mode checkbox: tampilkan rental details
                checkboxSection.classList.remove('hidden');
                manualSection.classList.add('hidden');
                if (previewEl) previewEl.classList.add('hidden');
                if (checkAll)  checkAll.checked = false;

                // Render daftar checkbox dari rental_details
                listEl.innerHTML = details.map((entry, idx) => {
                    const labelAwal  = entry.tanggal_mulai
                        ? new Date(entry.tanggal_mulai).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' })
                        : '–';
                    const labelAkhir = entry.tanggal_selesai
                        ? new Date(entry.tanggal_selesai).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' })
                        : labelAwal;

                    // Hitung subtotal semua remak_items entry ini
                    const subTotal = (entry.remak_items || []).reduce((s, r) => s + (parseFloat(r.qty)||1) * (parseFloat(r.price)||0), 0)
                        + (parseFloat(entry.biaya_driver) || 0);

                    // Label kendaraan
                    const kendaraanLabels = (entry.remak_items || []).map(r => r.kendaraan || 'Item').join(', ');

                    return `<label class="periode-checkbox-row flex items-start gap-3 px-3 py-2.5 rounded-xl border border-gray-200 cursor-pointer hover:border-blue-300 hover:bg-blue-50/40 transition-all"
                                data-idx="${idx}"
                                data-awal="${entry.tanggal_mulai || ''}"
                                data-akhir="${entry.tanggal_selesai || entry.tanggal_mulai || ''}">
                        <input type="checkbox" class="periode-item-cb mt-0.5 w-4 h-4 rounded accent-blue-600 flex-shrink-0" data-idx="${idx}">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="text-xs font-semibold text-gray-800">${labelAwal} – ${labelAkhir}</span>
                                <span class="text-xs font-bold text-blue-700">${'Rp ' + Number(subTotal).toLocaleString('id-ID')}</span>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-0.5 truncate">${kendaraanLabels || '–'}</p>
                        </div>
                    </label>`;
                }).join('');

                // Bind perubahan checkbox → update preview
                listEl.querySelectorAll('.periode-item-cb').forEach(cb => {
                    cb.addEventListener('change', updatePeriodeCheckboxPreview);
                });

                // Bind "Pilih Semua"
                if (checkAll) {
                    checkAll.addEventListener('change', function() {
                        listEl.querySelectorAll('.periode-item-cb').forEach(cb => { cb.checked = this.checked; });
                        updatePeriodeCheckboxPreview();
                    });
                }

            } else {
                // Mode manual: tidak ada rental details
                checkboxSection.classList.add('hidden');
                manualSection.classList.remove('hidden');
            }

            const m = document.getElementById('modalTambahPeriode');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        }

        // Hitung tanggal periode dari checkbox yang dipilih dan tampilkan preview
        function updatePeriodeCheckboxPreview() {
            const selected = Array.from(document.querySelectorAll('.periode-item-cb:checked'));
            const previewEl = document.getElementById('periodeCheckboxPreview');
            if (!previewEl) return;

            // Sinkronisasi "Pilih Semua"
            const total   = document.querySelectorAll('.periode-item-cb').length;
            const checkAll = document.getElementById('checkAllPeriode');
            if (checkAll) checkAll.checked = (selected.length === total && total > 0);

            if (selected.length === 0) {
                previewEl.classList.add('hidden');
                return;
            }

            const details = window._tambahRentalDetails || [];

            // Kumpulkan semua tanggal dari yang dipilih
            let awalDates  = [];
            let akhirDates = [];
            selected.forEach(cb => {
                const idx   = parseInt(cb.dataset.idx);
                const entry = details[idx];
                if (!entry) return;
                if (entry.tanggal_mulai)   awalDates.push(new Date(entry.tanggal_mulai));
                if (entry.tanggal_selesai) akhirDates.push(new Date(entry.tanggal_selesai));
                else if (entry.tanggal_mulai) akhirDates.push(new Date(entry.tanggal_mulai));
            });

            const minAwal  = awalDates.length  ? new Date(Math.min(...awalDates))  : null;
            const maxAkhir = akhirDates.length ? new Date(Math.max(...akhirDates)) : null;

            const fmtPrev = d => d
                ? d.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric' })
                : '–';

            document.getElementById('previewPeriodeAwal').textContent  = fmtPrev(minAwal);
            document.getElementById('previewPeriodeAkhir').textContent = fmtPrev(maxAkhir);

            // Hitung total jumlah remak items dari yang dipilih
            let jumlahRemak = 0;
            selected.forEach(cb => {
                const idx   = parseInt(cb.dataset.idx);
                const entry = details[idx];
                if (!entry) return;
                jumlahRemak += (entry.remak_items || []).length;
                if ((entry.biaya_driver || 0) > 0) jumlahRemak += 1;
            });
            document.getElementById('previewJumlahRemak').textContent = jumlahRemak + ' item';

            previewEl.classList.remove('hidden');
        }
        window.updatePeriodeCheckboxPreview = updatePeriodeCheckboxPreview;

        function openTambahRemakModal(periodeId) {
            window._activeTambahPeriodeId = periodeId;
            ['tambahRemakText','tambahRemakQty','tambahRemakPrice'].forEach((id, i) => {
                const el = document.getElementById(id);
                if (el) el.value = i === 0 ? '' : (i === 1 ? 1 : 0);
            });
            const m = document.getElementById('modalTambahRemak');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        }

        async function deleteTambahPeriode(periodeId) {
            if (!confirm('Hapus periode ini beserta semua remaksnya?')) return;
            await fetch('/admin/invoices/' + window._currentTambahInvoiceId + '/periodes/' + periodeId, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '', 'Accept': 'application/json' }
            });
            if (typeof loadPeriodesTambah === 'function') loadPeriodesTambah();
        }

        async function deleteTambahRemak(invId, periodeId, remakId) {
            if (!confirm('Hapus remaks ini?')) return;
            await fetch('/admin/invoices/' + invId + '/periodes/' + periodeId + '/remaks/' + remakId, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '', 'Accept': 'application/json' }
            });
            if (typeof loadPeriodesTambah === 'function') loadPeriodesTambah();
        }

        function unlockTab2(invoiceId, invoiceNo) {
            window._currentTambahInvoiceId = invoiceId;
            // sync ke variabel lokal di DOMContentLoaded block 2
            if (typeof _setCurrentTambahInvoiceId === 'function') _setCurrentTambahInvoiceId(invoiceId);
            const tab2Btn = document.getElementById('tambah_tab2_btn');
            if (tab2Btn) {
                tab2Btn.disabled = false;
                tab2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-600 hover:text-blue-600 rounded-tr-lg cursor-pointer';
            }
            const label = document.getElementById('tambah_invoice_no_label');
            if (label) label.textContent = invoiceNo;
            
            // ✨ Sync invoice number to Tab 2 label
            const labelTab2 = document.getElementById('tambah_invoice_no_label_tab2');
            if (labelTab2) labelTab2.textContent = invoiceNo;
        }
    </script>

    <?php $__env->startPush('scripts'); ?>
        <script>
        // -- Toggle Kolom --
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
        // Bind semua checkbox col-toggle via JS (untuk yang tidak pakai onchange inline)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.col-toggle').forEach(function(cb) {
                cb.addEventListener('change', function() {
                    toggleColumn(this.dataset.col, this.checked);
                });
            });
        });

        // ===================== TTD PICKER =====================
        const TTD_LIBRARY_URL = '<?php echo e(route("invoices.ttd-library")); ?>';
        let ttdLibraryCache = null; // cache supaya tidak fetch berulang

        async function loadTtdLibrary() {
            if (ttdLibraryCache) return ttdLibraryCache;
            try {
                const res = await fetch(TTD_LIBRARY_URL, {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
                });
                ttdLibraryCache = await res.json();
            } catch (e) {
                ttdLibraryCache = [];
            }
            return ttdLibraryCache;
        }

        function initTtdPicker(picker) {
            const uid        = picker.dataset.uid;
            const field      = picker.dataset.field;
            const tabLib     = picker.querySelector('.ttd-tab-lib');
            const tabUpload  = picker.querySelector('.ttd-tab-upload');
            const panelLib   = picker.querySelector('.ttd-panel-lib');
            const panelUpload = picker.querySelector('.ttd-panel-upload');
            const grid       = picker.querySelector('.ttd-library-grid');
            const preview    = picker.querySelector('.ttd-preview');
            const previewImg = picker.querySelector('.ttd-preview-img');
            const clearBtn   = picker.querySelector('.ttd-clear');
            const fileInput  = picker.querySelector('.ttd-file-input');

            // Hidden input path (untuk pilih dari library)
            const hiddenPath = document.getElementById(uid + '_path');

            let libLoaded = false;

            // -- Tab switch ------------------------------
            tabLib.addEventListener('click', () => {
                tabLib.classList.replace('bg-white', 'bg-blue-600');
                tabLib.classList.replace('text-gray-500', 'text-white');
                tabUpload.classList.replace('bg-blue-600', 'bg-white');
                tabUpload.classList.replace('text-white', 'text-gray-500');
                panelLib.classList.remove('hidden');
                panelUpload.classList.add('hidden');
                // Nonaktifkan file input agar tidak ikut submit
                fileInput.disabled = true;
                if (!libLoaded) renderLibrary();
            });

            tabUpload.addEventListener('click', () => {
                tabUpload.classList.replace('bg-white', 'bg-blue-600');
                tabUpload.classList.replace('text-gray-500', 'text-white');
                tabLib.classList.replace('bg-blue-600', 'bg-white');
                tabLib.classList.replace('text-white', 'text-gray-500');
                panelUpload.classList.remove('hidden');
                panelLib.classList.add('hidden');
                fileInput.disabled = false;
                // Reset path jika beralih ke upload
                if (hiddenPath) hiddenPath.value = '';
                clearPreview();
            });

            // -- Render library --------------------------
            async function renderLibrary() {
                libLoaded = true;
                const files = await loadTtdLibrary();
                if (files.length === 0) {
                    grid.innerHTML = `<div class="col-span-3 text-center text-gray-400 text-xs py-4">
                        Belum ada TTD tersimpan.<br>Gunakan tab "Upload Baru" untuk menambah.
                    </div>`;
                    return;
                }
                grid.innerHTML = files.map(f => `
                    <div class="ttd-lib-item cursor-pointer rounded-lg border-2 border-transparent hover:border-blue-400 p-1 bg-white transition-all"
                        data-path="${f.path}" data-url="${f.url}">
                        <img src="${f.url}" class="w-full h-12 object-contain rounded" alt="TTD">
                    </div>
                `).join('');

                grid.querySelectorAll('.ttd-lib-item').forEach(item => {
                    item.addEventListener('click', () => {
                        // Highlight pilihan
                        grid.querySelectorAll('.ttd-lib-item').forEach(i => {
                            i.classList.remove('border-blue-500', 'bg-blue-50');
                            i.classList.add('border-transparent');
                        });
                        item.classList.add('border-blue-500', 'bg-blue-50');
                        item.classList.remove('border-transparent');

                        // Set hidden path & preview
                        if (hiddenPath) hiddenPath.value = item.dataset.path;
                        showPreview(item.dataset.url);
                        fileInput.disabled = true;
                    });
                });
            }

            // -- Preview file upload baru --------------
            fileInput.addEventListener('change', function () {
                if (this.files[0]) {
                    const url = URL.createObjectURL(this.files[0]);
                    showPreview(url);
                    if (hiddenPath) hiddenPath.value = '';
                } else {
                    clearPreview();
                }
            });

            // -- Preview helpers -----------------------
            function showPreview(url) {
                previewImg.src = url;
                preview.classList.remove('hidden');
            }
            function clearPreview() {
                previewImg.src = '';
                preview.classList.add('hidden');
            }

            clearBtn.addEventListener('click', () => {
                clearPreview();
                if (hiddenPath) hiddenPath.value = '';
                fileInput.value = '';
                grid.querySelectorAll('.ttd-lib-item').forEach(i => {
                    i.classList.remove('border-blue-500', 'bg-blue-50');
                    i.classList.add('border-transparent');
                });
            });

            // -- Set preview dari luar (saat edit) ------
            picker.setCurrentTtd = function (path, url) {
                if (!path) return;
                if (hiddenPath) hiddenPath.value = path;
                showPreview(url);
                // Pastikan di tab library
                tabLib.click();
                // Highlight item yang cocok setelah library render
                loadTtdLibrary().then(() => {
                    const item = grid.querySelector(`[data-path="${path}"]`);
                    if (item) {
                        grid.querySelectorAll('.ttd-lib-item').forEach(i => i.classList.remove('border-blue-500','bg-blue-50'));
                        item.classList.add('border-blue-500', 'bg-blue-50');
                    }
                });
            };

            // Default: mulai di tab library, file input disabled
            fileInput.disabled = true;
            renderLibrary();
        }

        // Init semua picker saat DOM ready
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.ttd-picker').forEach(initTtdPicker);
            // Invalidate cache setelah upload baru (supaya library fresh)
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', () => { ttdLibraryCache = null; });
            });
        });
        </script>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ===================== HELPER =====================
            function openModal(el) {
                el.classList.remove('hidden');
                el.classList.add('flex');
            }

            function closeModal(el) {
                el.classList.add('hidden');
                el.classList.remove('flex');
            }

            // Export ke global agar bisa dipakai dari DOMContentLoaded block lain
            window.openModal = openModal;
            window.closeModal = closeModal;

            // Init toggle PPN rekening section on page load
            togglePpnRekeningSection();

            function setVal(id, value) {
                const el = document.getElementById(id);
                if (el) el.value = value ?? '';
            }

            function setText(id, value) {
                const el = document.getElementById(id);
                if (el) el.textContent = value || '-';
            }

            function formatRupiah(num) {
                return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
            }

            // ===================== MODAL TAMBAH =====================
            const modalTambah = document.getElementById('modalTambah');
            document.getElementById('btnTambah').onclick = () => {
                // Reset tab ke 1 dan disable tab 2
                currentTambahInvoiceId = null;
                window._currentTambahInvoiceId = null;  // ✅ Reset global variable
                window._existingInvoiceCount = 0;        // ✅ Reset for new invoice
                window._coveredPeriodesCount = 0;        // ✅ Reset for new invoice
                window._selectedFuturePis = [];          // ✅ Reset checkbox selections
                console.log('🔄 Reset for NEW invoice: _currentTambahInvoiceId =', window._currentTambahInvoiceId);
                
                document.getElementById('tambah_tab1_btn').className = 'px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tl-lg';
                document.getElementById('tambah_tab2_btn').className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-400 cursor-not-allowed rounded-tr-lg';
                document.getElementById('tambah_tab2_btn').disabled = true;
                document.getElementById('tambah_tab1_content').classList.remove('hidden');
                document.getElementById('tambah_tab2_content').classList.add('hidden');
                document.getElementById('formTambah').reset();
                // Reset relasi rows ke satu baris kosong
                ['penawaran','kontrak','kendaraan'].forEach(type => {
                    const c = document.getElementById('tambah_' + type + '_rows');
                    if (c) { c.innerHTML = buildRelRow('tambah', type, ''); }
                });
                openModal(modalTambah);
            };
            // closeTambah binding ditangani oleh closeTambahModal di bawah

            // ===================== LOOKUP NO KONTRAK (dropdown) =====================
            const fmtRp = n => 'Rp ' + Number(n).toLocaleString('id-ID');

            // Total tagihan & rental details untuk auto-populate tab 2
            window._tambahRentalDetails = [];

            function resetTambahForm() {
                ['tambah_customer_name','tambah_telephone','tambah_email'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                const addr = document.getElementById('tambah_customer_address');
                if (addr) addr.value = '';
                const td = document.getElementById('tambah_type_display');
                if (td) td.value = '';
                document.getElementById('tambah_type_hidden').value = 'perorangan';
                document.getElementById('tambah_hidden_kontrak_id').value = '';
                document.getElementById('tambah_hidden_penawaran_id').value = '';
                document.getElementById('tambah_hidden_kendaraan_container').innerHTML = '';
                // ✨ tambah_kendaraan_display sudah dihapus, skip
                document.getElementById('tambah_kontrak_status').classList.add('hidden');
                // Reset rental details
                window._tambahRentalDetails  = [];
                window._lokalPeriodes        = [];
                window._invoiceDraft         = false;
                window._existingInvoiceCount = 0;
                window._paidPeriodesCount    = 0;
                window._coveredPeriodesCount = 0;
                window._selectedFuturePis    = [];
                
                // ✨ Reset periode state ✨
                if (window._periodeState) {
                    window._periodeState.list = [];
                    window._periodeState.nextTempId = -1;
                }
                // ✨ Clear snapshot on form reset ✨
                if (window._kendaraanInvoiceState) {
                    window._kendaraanInvoiceState.periodeSnapshot = [];
                    console.log('🔄 Form reset: snapshot cleared');
                }
                // Re-render empty state
                if (typeof renderPeriodeList === 'function') {
                    renderPeriodeList();
                }
                
                // ✨ Reset Tab 2 kendaraan list ✨
                const kendaraanTbody = document.getElementById('tambah_kendaraan_list_tbody');
                if (kendaraanTbody) {
                    kendaraanTbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-400 text-xs">
                                <i class="fa fa-car text-3xl mb-2 block text-gray-300"></i>
                                Belum ada kendaraan. Pilih kontrak di Tab 1 terlebih dahulu.
                            </td>
                        </tr>
                    `;
                }
                const totalKendaraanLabel = document.getElementById('tambah_total_kendaraan_label');
                if (totalKendaraanLabel) totalKendaraanLabel.textContent = '0';
                const subtotalSewaLabel = document.getElementById('tambah_subtotal_sewa_label');
                if (subtotalSewaLabel) subtotalSewaLabel.textContent = 'Rp 0';
                const totalSewaLabel = document.getElementById('tambah_total_sewa_label');
                if (totalSewaLabel) totalSewaLabel.textContent = 'Rp 0';
                const kontrakNoLabel = document.getElementById('tambah_kontrak_no_label_tab2');
                if (kontrakNoLabel) kontrakNoLabel.textContent = '-';
                
                // Reset seksi 3
                setVal('tambah_satuan', 'Car Rent/Day');
                setVal('tambah_pengirim', '');
                setVal('tambah_ppn', '<?php echo e($setting->ppn_default ?? 0); ?>');
                setVal('tambah_pph', '<?php echo e($setting->pph_default ?? 0); ?>');
                setVal('tambah_total', 0);
                window._tambahSubTotalBase = 0;
                const pi = document.getElementById('tambah_periode_info');
                if (pi) { pi.textContent = ''; pi.classList.add('hidden'); }
                // Reset seksi 4 (hidden)
                const jb = document.getElementById('tambah_jumlah_bayar');
                if (jb) jb.value = 0;
                setTambahStatus(0, 0);
                // Reset seksi 5
                setVal('tambah_staff', '');
                setVal('tambah_name_staff', '');
                setVal('tambah_direktur', '');
                setVal('tambah_name_direktur', '');
            }

            // ✨ FUNCTION: Populate Kendaraan List di Tab 2 (READ-ONLY) ✨
            function populateKendaraanListTab2(data) {
                const tbody = document.getElementById('tambah_kendaraan_list_tbody');
                const totalKendaraanLabel = document.getElementById('tambah_total_kendaraan_label');
                const subtotalSewaLabel = document.getElementById('tambah_subtotal_sewa_label');
                const totalSewaLabel = document.getElementById('tambah_total_sewa_label');
                const kontrakNoLabel = document.getElementById('tambah_kontrak_no_label_tab2');
                
                if (!tbody) return;

                // Update kontrak label
                if (kontrakNoLabel) {
                    kontrakNoLabel.textContent = data.no_kontrak || '-';
                }

                const kendaraans = data.kendaraans || [];
                
                if (kendaraans.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-400 text-xs">
                                <i class="fa fa-car text-3xl mb-2 block text-gray-300"></i>
                                Tidak ada kendaraan di kontrak ini.
                            </td>
                        </tr>
                    `;
                    if (totalKendaraanLabel) totalKendaraanLabel.textContent = '0';
                    if (subtotalSewaLabel) subtotalSewaLabel.textContent = 'Rp 0';
                    if (totalSewaLabel) totalSewaLabel.textContent = 'Rp 0';
                    return;
                }

                // Build table rows
                let subtotalSewa = 0;
                let html = '';
                
                kendaraans.forEach((k, idx) => {
                    const hargaSewa = parseFloat(k.harga_sewa) || 0;
                    subtotalSewa += hargaSewa;
                    
                    html += `
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-600">${idx + 1}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-semibold text-gray-800">${k.nama_kendaraan || '-'}</div>
                                ${k.merk ? `<div class="text-xs text-gray-500">${k.merk}</div>` : ''}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1 text-xs font-mono font-semibold px-2 py-1 rounded bg-blue-50 text-blue-700">
                                    <i class="fa fa-hashtag text-[10px]"></i> ${k.nopol || '-'}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">${k.jenis_kendaraan || '-'}</td>
                            <td class="px-4 py-3 text-right">
                                <span class="text-sm font-semibold text-gray-800">${fmtRp(hargaSewa)}</span>
                            </td>
                        </tr>
                    `;
                });

                tbody.innerHTML = html;

                // Update summary
                if (totalKendaraanLabel) {
                    totalKendaraanLabel.textContent = kendaraans.length;
                }
                if (subtotalSewaLabel) {
                    subtotalSewaLabel.textContent = fmtRp(subtotalSewa);
                }
                if (totalSewaLabel) {
                    totalSewaLabel.textContent = fmtRp(subtotalSewa);
                }
            }

            function setTambahStatus(dibayar, total) {
                const statusEl  = document.getElementById('tambah_status_display');
                const payEl     = document.getElementById('tambah_payment_status_display');
                const statusHid = document.getElementById('tambah_status_hidden');
                const payHid    = document.getElementById('tambah_payment_status_hidden');
                const sisaLbl   = document.getElementById('tambah_lbl_sisa');

                const sisa = Math.max(0, total - dibayar);
                if (sisaLbl) {
                    sisaLbl.textContent = fmtRp(sisa);
                    sisaLbl.className   = 'font-semibold ' + (sisa > 0 ? 'text-red-600' : 'text-green-600');
                }

                // Update hidden fields (selalu ada)
                if (statusHid && payHid) {
                    if (total <= 0 || dibayar <= 0) {
                        statusHid.value = 'draft';
                        payHid.value    = 'unpaid';
                    } else if (sisa <= 0) {
                        statusHid.value = 'lunas';
                        payHid.value    = 'paid';
                    } else {
                        statusHid.value = 'partial';
                        payHid.value    = 'unpaid';
                    }
                }

                // Update display elements (tidak selalu ada di UI)
                if (!statusEl || !payEl) return;

                if (total <= 0 || dibayar <= 0) {
                    statusEl.className   = 'inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold bg-gray-100 text-gray-500 w-full';
                    statusEl.textContent = 'Draft (belum ada pembayaran)';
                    payEl.className   = 'inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold bg-red-100 text-red-700 w-full';
                    payEl.textContent = 'Unpaid';
                } else if (sisa <= 0) {
                    statusEl.className   = 'inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold bg-green-100 text-green-700 w-full';
                    statusEl.textContent = 'Lunas';
                    payEl.className   = 'inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold bg-green-100 text-green-700 w-full';
                    payEl.textContent = 'Paid';
                } else {
                    statusEl.className   = 'inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold bg-yellow-100 text-yellow-700 w-full';
                    statusEl.textContent = 'Partial (' + fmtRp(sisa) + ' belum terbayar)';
                    payEl.className   = 'inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold bg-yellow-100 text-yellow-700 w-full';
                    payEl.textContent = 'Unpaid';
                }
            }

            function onTambahJumlahBayarChange(input) {
                const dibayar = parseFloat(input.value) || 0;
                const total   = parseFloat(document.getElementById('tambah_total')?.value) || 0;
                setTambahStatus(dibayar, total);
            }

            function onTambahJumlahBayarChange(input) {
                const dibayar = parseFloat(input.value) || 0;
                const total   = parseFloat(document.getElementById('tambah_total')?.value) || 0;
                setTambahStatus(dibayar, total);
            }

            function doLookupKontrak(no) {
                const statusWrap  = document.getElementById('tambah_kontrak_status');
                const statusBadge = document.getElementById('tambah_kontrak_status_badge');

                if (!no) { resetTambahForm(); return; }

                statusWrap.classList.remove('hidden');
                statusBadge.className = 'inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-gray-100 text-gray-500';
                statusBadge.innerHTML = '<i class="fa fa-spinner fa-spin text-[10px]"></i> Memuat...';

                fetch(`<?php echo e(route('invoices.lookup-kontrak')); ?>?no=${encodeURIComponent(no)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.found) {
                        resetTambahForm();
                        statusWrap.classList.remove('hidden');
                        statusBadge.className = 'inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-red-100 text-red-700';
                        statusBadge.innerHTML = '<i class="fa fa-times-circle text-[10px]"></i> Kontrak tidak ditemukan';
                        return;
                    }

                    statusBadge.className = 'inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-green-100 text-green-700';
                    statusBadge.innerHTML = `<i class="fa fa-check-circle text-[10px]"></i> ${data.no_kontrak} &mdash; ${data.customer_name}`;

                    // ✨ Update label kontrak di Tab 2 ✨
                    const kontrakLabelTab2 = document.getElementById('tambah_kontrak_no_label_tab2');
                    if (kontrakLabelTab2) {
                        kontrakLabelTab2.textContent = data.no_kontrak || '-';
                    }

                    // Fill info dasar
                    document.getElementById('tambah_customer_name').value    = data.customer_name    ?? '';
                    document.getElementById('tambah_type_display').value     = data.type ? (data.type.charAt(0).toUpperCase() + data.type.slice(1)) : '';
                    document.getElementById('tambah_type_hidden').value      = data.type             ?? 'perorangan';
                    document.getElementById('tambah_customer_address').value = data.customer_address ?? '';
                    document.getElementById('tambah_telephone').value        = data.telephone        ?? '';
                    document.getElementById('tambah_email').value            = data.email            ?? '';

                    // Hidden relasi
                    document.getElementById('tambah_hidden_kontrak_id').value   = data.kontrak_id   ?? '';
                    document.getElementById('tambah_hidden_penawaran_id').value = data.penawaran_id ?? '';

                    // Kendaraan (keep hidden inputs for form submission)
                    const kCont = document.getElementById('tambah_hidden_kendaraan_container');
                    kCont.innerHTML = '';
                    if (data.kendaraans && data.kendaraans.length > 0) {
                        data.kendaraans.forEach(k => {
                            const inp = document.createElement('input');
                            inp.type = 'hidden'; inp.name = 'kendaraan_ids[]'; inp.value = k.id;
                            kCont.appendChild(inp);
                        });
                    }

                    // Info cards dihapus — langsung ambil rental_details
                    window._tambahRentalDetails    = data.rental_details || [];
                    window._existingInvoiceCount   = data.existing_invoice_count ?? 0;
                    // Periode yang sudah PAID (dicoret hijau) — dari server
                    window._paidPeriodesCount      = data.paid_periodes_count ?? 0;
                    // Periode yang sudah ter-cover semua invoice paid+unpaid (dicoret biru)
                    window._coveredPeriodesCount   = data.covered_periodes_count ?? 0;

                    // Auto-fill Seksi 3: Informasi Invoice
                    setVal('tambah_satuan',  data.satuan  ?? 'Car Rent/Day');
                    setVal('tambah_pengirim', data.pengirim ?? '');
                    setVal('tambah_ppn',     data.ppn     ?? 0);
                    setVal('tambah_pph',     data.pph     ?? 0);

                    // Subtotal = total penawaran per bulan (tidak dikali jumlah periode)
                    const totalPerPeriode = parseFloat(data.total_per_periode) || 0;
                    const jumlahPeriode   = parseInt(data.jumlah_periode) || 1;
                    window._tambahSubTotalBase = totalPerPeriode;
                    recalcTambahTotal();

                    // Sembunyikan info periode (tidak perlu tampilkan perkalian)
                    const periodeInfoEl = document.getElementById('tambah_periode_info');
                    if (periodeInfoEl) periodeInfoEl.classList.add('hidden');

                    // Auto-fill Seksi 5: Penandatangan
                    setVal('tambah_staff',        data.staff         ?? '');
                    setVal('tambah_name_staff',   data.name_staff    ?? '');
                    setVal('tambah_direktur',     data.direktur      ?? '');
                    setVal('tambah_name_direktur', data.name_direktur ?? '');

                    // ✨ AUTO-POPULATE PERIODE & REMARK dari rental_details ✨
                    const rentalDetails = data.rental_details || [];
                    if (rentalDetails.length > 0 && window._periodeState) {
                        // Reset state
                        window._periodeState.list = [];
                        window._periodeState.nextTempId = -1;
                        
                        // ✨ Clear snapshot when new kontrak is selected ✨
                        if (window._kendaraanInvoiceState) {
                            window._kendaraanInvoiceState.periodeSnapshot = [];
                            console.log('🔄 New kontrak selected: snapshot cleared');
                        }

                        // Ambil periode PERTAMA (bulan pertama kontrak) sebagai default
                        const firstEntry = rentalDetails[0];
                        if (firstEntry && firstEntry.tanggal_mulai) {
                            // Build remaks dari kendaraan penawaran
                            const remaks = [];
                            
                            // Loop semua remak_items (kendaraan)
                            (firstEntry.remak_items || []).forEach(item => {
                                const subtotal = (item.qty || 1) * (item.price || 0);
                                remaks.push({
                                    id: window._periodeState.nextTempId--,
                                    name: item.kendaraan || 'Kendaraan',
                                    description: '',
                                    qty: item.qty || 1,
                                    price: item.price || 0,
                                    subtotal: subtotal
                                });
                            });

                            // Tambah biaya driver (jika ada)
                            if ((parseFloat(firstEntry.biaya_driver) || 0) > 0) {
                                const driverLabel = firstEntry.nama_driver ? `Driver: ${firstEntry.nama_driver}` : 'Biaya Driver';
                                const subtotalDriver = (firstEntry.durasi_nilai || 1) * (parseFloat(firstEntry.biaya_driver) || 0);
                                remaks.push({
                                    id: window._periodeState.nextTempId--,
                                    name: driverLabel,
                                    description: '',
                                    qty: firstEntry.durasi_nilai || 1,
                                    price: parseFloat(firstEntry.biaya_driver) || 0,
                                    subtotal: subtotalDriver
                                });
                            }

                            // Format tanggal untuk display
                            const startDate = firstEntry.tanggal_mulai;
                            const endDate = firstEntry.tanggal_selesai || firstEntry.tanggal_mulai;
                            
                            // Create periode pertama dengan remaks
                            window._periodeState.list.push({
                                id: window._periodeState.nextTempId--,
                                start: startDate,
                                end: endDate,
                                remaks: remaks
                            });

                            // Render periode list (akan tampil otomatis di UI)
                            if (typeof renderPeriodeList === 'function') {
                                renderPeriodeList();
                            }
                        }
                    }

                    // ✨ POPULATE TAB 2: DAFTAR KENDARAAN (READ-ONLY) ✨
                    // Save kendaraan data for Tab 2 grouping
                    if (window._kendaraanInvoiceState) {
                        window._kendaraanInvoiceState.kendaraansFromKontrak = data.kendaraans || [];
                    }
                    populateKendaraanListTab2(data);
                })
                .catch(() => {
                    statusBadge.className = 'inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-red-100 text-red-700';
                    statusBadge.innerHTML = '<i class="fa fa-exclamation-circle text-[10px]"></i> Gagal menghubungi server';
                });
            }

            // Trigger on dropdown change
            document.getElementById('tambah_no_kontrak_input').addEventListener('change', function() {
                doLookupKontrak(this.value);
            });

            // Reset form saat modal tambah ditutup — hook langsung ke tombol close & backdrop
            function closeTambahModal() {
                closeModal(modalTambah);
                resetTambahForm();
                document.getElementById('tambah_no_kontrak_input').value = '';
            }
            document.getElementById('closeTambah').onclick  = () => closeTambahModal();
            document.getElementById('closeTambah2').onclick = () => closeTambahModal();
            modalTambah.addEventListener('click', e => {
                if (e.target === modalTambah) closeTambahModal();
            });
            // ===================== END LOOKUP =====================

            // ===================== MODAL SHOW =====================
            const modalShow = document.getElementById('modalShow');
            document.getElementById('closeShow').onclick = () => closeModal(modalShow);
            document.getElementById('closeShow2').onclick = () => closeModal(modalShow);
            modalShow.addEventListener('click', e => {
                if (e.target === modalShow) closeModal(modalShow);
            });

            const statusColorMap = {
                lunas: 'bg-green-100 text-green-700',
                partial: 'bg-yellow-100 text-yellow-700',
                overdue: 'bg-red-100 text-red-700',
                draft: 'bg-gray-100 text-gray-700',
                paid: 'bg-green-100 text-green-700',
                unpaid: 'bg-red-100 text-red-700',
            };

            document.querySelectorAll('.showBtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const d = this.dataset;

                    // subtitle
                    document.getElementById('show_subtitle').textContent = d.invoice_no;

                    // Seksi 1
                    setText('show_invoice_no', d.invoice_no);
                    setText('show_invoice_date', d.invoice_date);
                    setText('show_customer_name', d.customer_name);
                    setText('show_type', d.type ? d.type.charAt(0).toUpperCase() + d.type.slice(1) : '-');
                    setText('show_customer_address', d.customer_address);
                    setText('show_telephone', d.telephone);
                    setText('show_email', d.email);
                    setText('show_contact_person', d.contact_person);

                    // Seksi 2
                    setText('show_penawaran', d.penawaran);
                    setText('show_kontrak', d.kontrak);
                    setText('show_kendaraan', d.kendaraan);

                    // Seksi 3
                    setText('show_satuan', d.satuan);
                    setText('show_pengirim', d.pengirim);
                    setText('show_ppn', (d.ppn || '0') + '%');
                    setText('show_pph', (d.pph || '0') + '%');
                    setText('show_total', formatRupiah(d.total));

                    // Seksi 4 � status badges
                    const statusEl = document.getElementById('show_status');
                    statusEl.textContent = d.status ? d.status.toUpperCase() : '-';
                    statusEl.className = 'px-3 py-1 rounded-full text-xs font-semibold ' + (statusColorMap[d
                        .status] ?? 'bg-gray-100 text-gray-700');

                    const payEl = document.getElementById('show_payment_status');
                    payEl.textContent = d.payment_status ? d.payment_status.toUpperCase() : '-';
                    payEl.className = 'px-3 py-1 rounded-full text-xs font-semibold ' + (statusColorMap[d
                        .payment_status] ?? 'bg-gray-100 text-gray-700');

                    // Seksi 5
                    setText('show_staff', d.staff);
                    setText('show_name_staff', d.name_staff);
                    setText('show_direktur', d.direktur);
                    setText('show_name_direktur', d.name_direktur);

                    const ttdStaffWrap = document.getElementById('show_ttd_staff_wrap');
                    if (d.ttd_staff) {
                        document.getElementById('show_ttd_staff_img').src = '/' + d.ttd_staff;
                        ttdStaffWrap.classList.remove('hidden');
                    } else {
                        ttdStaffWrap.classList.add('hidden');
                    }

                    const ttdDirWrap = document.getElementById('show_ttd_direktur_wrap');
                    if (d.ttd_direktur) {
                        document.getElementById('show_ttd_direktur_img').src = '/' + d.ttd_direktur;
                        ttdDirWrap.classList.remove('hidden');
                    } else {
                        ttdDirWrap.classList.add('hidden');
                    }

                    openModal(modalShow);
                });
            });

            // ===================== MODAL EDIT =====================
            const modalEdit = document.getElementById('modalEdit');
            const formEdit = document.getElementById('formEdit');
            document.getElementById('closeEdit').onclick = () => closeModal(modalEdit);
            document.getElementById('closeEdit2').onclick = () => closeModal(modalEdit);
            modalEdit.addEventListener('click', e => {
                if (e.target === modalEdit) closeModal(modalEdit);
            });

            // Helper: rebuild relasi rows untuk modal edit dari array IDs
            function rebuildRelRows(prefix, type, selectedIds) {
                const container = document.getElementById(prefix + '_' + type + '_rows');
                if (!container) return;
                // Gunakan window.buildRelRow agar bisa diakses lintas DOMContentLoaded block
                const _buildRelRow = window.buildRelRow || buildRelRow;
                const _addRelRow   = window.addRelRow   || addRelRow;
                // Reset ke satu row kosong
                container.innerHTML = _buildRelRow(prefix, type, '');
                // Populate baris pertama
                const firstSelect = container.querySelector('select');
                if (firstSelect && selectedIds.length > 0) firstSelect.value = selectedIds[0];
                // Tambah baris ekstra jika lebih dari 1
                for (let i = 1; i < selectedIds.length; i++) {
                    _addRelRow(prefix, type, selectedIds[i]);
                }
            }

            document.querySelectorAll('.editBtn').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const invId = this.dataset.id;
                    openEditInvoice(invId); // NEW: Call new function
                });
            });

            // ============= NEW: MODAL EDIT SINGLE TAB =============
            
            // Global state untuk edit
            window._editInvoiceId = null;
            window._editPeriodeState = [];

            // Open modal edit with data from DB
            async function openEditInvoice(invoiceId) {
                window._editInvoiceId = invoiceId;
                
                // Set form action
                formEdit.action = "<?php echo e(url('admin/invoices')); ?>/" + invoiceId;

                try {
                    // Fetch invoice data
                    const resp = await fetch("<?php echo e(url('admin/invoices')); ?>/" + invoiceId + "/edit", {
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
                    });
                    const json = await resp.json();
                    const inv = json.invoice || {};

                    // Tab 1: Populate readonly fields (display)
                    setVal('edit_invoice_no', inv.invoice_no);
                    setVal('edit_invoice_date', inv.invoice_date);
                    setVal('edit_customer_name', inv.customer_name);
                    document.getElementById('edit_type_display').value = inv.type ? (inv.type.charAt(0).toUpperCase() + inv.type.slice(1)) : '';
                    setVal('edit_customer_address', inv.customer_address);
                    setVal('edit_telephone', inv.telephone);
                    setVal('edit_email', inv.email);
                    setVal('edit_contact_person', inv.contact_person);

                    // Hidden inputs for form submission
                    setVal('edit_invoice_date_hidden', inv.invoice_date);
                    setVal('edit_customer_name_hidden', inv.customer_name);
                    setVal('edit_type_hidden', inv.type);
                    setVal('edit_customer_address_hidden', inv.customer_address);
                    setVal('edit_telephone_hidden', inv.telephone);
                    setVal('edit_email_hidden', inv.email);
                    setVal('edit_contact_person_hidden', inv.contact_person);

                    // Seksi 2: Relasi (editable) - no kendaraan, hanya penawaran & kontrak
                    rebuildRelRows('edit', 'penawaran', json.penawaran_ids ?? []);
                    rebuildRelRows('edit', 'kontrak',   json.kontrak_ids   ?? []);

                    // Seksi 3: Informasi invoice (editable)
                    setVal('edit_satuan', inv.satuan);
                    setVal('edit_pengirim', inv.pengirim);
                    setVal('edit_ppn', inv.ppn ?? 0);
                    setVal('edit_pph', inv.pph ?? 0);
                    setVal('edit_nama_bank_ppn', inv.nama_bank_ppn ?? '');
                    setVal('edit_no_rekening_ppn', inv.no_rekening_ppn ?? '');
                    setVal('edit_nama_pemilik_ppn', inv.nama_pemilik_ppn ?? '');
                    toggleEditPpnRekeningSection();

                    const editPpnPct = parseFloat(inv.ppn) || 0;
                    const editGrand  = parseFloat(inv.total) || 0;
                    window._editSubTotalBase = editPpnPct > 0
                        ? Math.round(editGrand / (1 + editPpnPct / 100))
                        : editGrand;
                    recalcEditTotal();

                    // Seksi 4: Status (editable)
                    setVal('edit_status', inv.status ?? 'draft');
                    setVal('edit_payment_status', inv.payment_status ?? 'unpaid');

                    // Seksi 5: TTD (editable)
                    setVal('edit_staff', inv.staff);
                    setVal('edit_name_staff', inv.name_staff);
                    setVal('edit_direktur', inv.direktur);
                    setVal('edit_name_direktur', inv.name_direktur);

                    const pickerStaff = document.querySelector('.ttd-picker[data-uid="edit_staff"]');
                    const pickerDir   = document.querySelector('.ttd-picker[data-uid="edit_direktur"]');
                    if (pickerStaff && inv.ttd_staff) pickerStaff.setCurrentTtd(inv.ttd_staff, '/storage/' + inv.ttd_staff);
                    if (pickerDir && inv.ttd_direktur) pickerDir.setCurrentTtd(inv.ttd_direktur, '/storage/' + inv.ttd_direktur);

                    // Tab 2: Preview
                    document.getElementById('preview_invoice_no').textContent = inv.invoice_no || '-';
                    document.getElementById('preview_customer_name').textContent = inv.customer_name || '-';
                    // Format tanggal tanpa timestamp
                    const invDate = inv.invoice_date ? inv.invoice_date.split('T')[0] : '-';
                    document.getElementById('preview_invoice_date').textContent = invDate;
                    document.getElementById('preview_total').textContent = formatRupiah(inv.total);

                    // Load periodes from DB
                    await loadEditPeriodes(invoiceId);

                    // Open modal
                    openModal(modalEdit);

                } catch(e) {
                    console.error('Error loading invoice:', e);
                    alert('Gagal memuat data invoice');
                }
            }
            window.openEditInvoice = openEditInvoice;

            // Load periodes from DB
            async function loadEditPeriodes(invoiceId) {
                try {
                    const resp = await fetch(`<?php echo e(url('admin/invoices')); ?>/${invoiceId}/periodes`, {
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
                    });
                    const data = await resp.json();
                    // Controller returns array directly, not {periodes: []}
                    window._editPeriodeState = Array.isArray(data) ? data : (data.periodes || []);
                    console.log('Loaded periodes:', window._editPeriodeState); // Debug
                    renderEditPeriodeList();
                    recalculateEditTotal(); // ✅ Recalculate after load
                } catch(e) {
                    console.error('Error loading periodes:', e);
                    window._editPeriodeState = [];
                    renderEditPeriodeList();
                    recalculateEditTotal(); // ✅ Recalculate even on error (will show Rp 0)
                }
            }
            window.loadEditPeriodes = loadEditPeriodes;

            // Render periode list (with CRUD action buttons) - TABLE FORMAT
            function renderEditPeriodeList() {
                const container = document.getElementById('edit_periode_list');
                const emptyState = document.getElementById('edit_periode_empty');
                
                if (!window._editPeriodeState || window._editPeriodeState.length === 0) {
                    container.innerHTML = '';
                    emptyState.classList.remove('hidden');
                    return;
                }

                emptyState.classList.add('hidden');
                
                // Helper: Format currency
                const rp = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num || 0);
                
                // Helper: Format date
                const formatDate = (dateStr) => {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr);
                    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
                };
                
                container.innerHTML = window._editPeriodeState.map((p, idx) => {
                    const isActive = idx === 0; // Periode pertama = aktif
                    const remaks = p.remaks || [];
                    
                    // Format tanggal
                    const startDate = p.start_date || p.periode_awal || '-';
                    const endDate = p.end_date || p.periode_akhir || '-';
                    const startFormatted = formatDate(startDate);
                    const endFormatted = formatDate(endDate);
                    const dateLabel = startFormatted + (endFormatted && endFormatted !== startFormatted ? ' – ' + endFormatted : '');
                    
                    // Generate periode name dari bulan
                    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    const monthDate = new Date(startDate);
                    const monthName = monthNames[monthDate.getMonth()] || 'Unknown';
                    const periodeName = `Periode ${monthName}`;
                    
                    // Calculate subtotal
                    const subtotal = remaks.reduce((sum, r) => sum + ((r.qty || 1) * (r.price || 0)), 0);
                    
                    // Render remak rows
                    const remakRows = remaks.length > 0 ? remaks.map((r, ridx) => {
                        const itemSubtotal = (r.qty || 1) * (r.price || 0);
                        const itemName = r.item_name || r.remaks || '-';
                        return `
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="px-3 py-2.5 text-xs text-gray-700">${itemName}</td>
                                <td class="px-3 py-2.5 text-center text-xs text-gray-600">${r.qty || 1}</td>
                                <td class="px-3 py-2.5 text-right text-xs text-gray-600">${rp(r.price || 0)}</td>
                                <td class="px-3 py-2.5 text-right text-xs font-semibold text-gray-800">${rp(itemSubtotal)}</td>
                                <td class="px-3 py-2.5 text-center">
                                    <div class="flex gap-1 justify-center">
                                        <button type="button" onclick="editEditRemak(${p.id}, ${r.id})" 
                                            class="text-yellow-500 hover:bg-yellow-50 px-2 py-1 text-xs rounded border border-yellow-200" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <button type="button" onclick="deleteEditRemak(${p.id}, ${r.id})" 
                                            class="text-red-500 hover:bg-red-50 px-2 py-1 text-xs rounded border border-red-200" title="Hapus">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('') : '<tr><td colspan="5" class="text-center py-3 text-gray-400 text-xs italic">Belum ada kendaraan</td></tr>';
                    
                    // Status badge
                    let statusBadge = '';
                    let headerBg = 'bg-blue-50';
                    let borderColor = 'border-gray-200';
                    
                    if (isActive) {
                        statusBadge = '<span class="text-xs font-semibold bg-blue-600 text-white px-2 py-0.5 rounded-full"><i class="fa fa-bolt text-[10px] mr-1"></i>Aktif</span>';
                        borderColor = 'border-blue-300';
                    }
                    
                    // Action buttons (periode level)
                    const actionButtons = `
                        <div class="flex gap-1 flex-shrink-0 ml-3">
                            <button type="button" onclick="addEditRemak(${p.id})" 
                                class="text-blue-600 hover:bg-blue-100 px-2 py-1 text-xs rounded font-semibold border border-blue-200">
                                <i class="fa fa-plus mr-1"></i>Remak
                            </button>
                            <button type="button" onclick="editEditPeriode(${p.id})" 
                                class="text-yellow-500 hover:bg-yellow-50 px-2 py-1 text-xs rounded border border-yellow-200" title="Edit Periode">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button type="button" onclick="deleteEditPeriode(${p.id})" 
                                class="text-red-500 hover:bg-red-50 px-2 py-1 text-xs rounded border border-red-200" title="Hapus Periode">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    `;
                    
                    return `
                        <div class="border ${borderColor} rounded-xl overflow-hidden mb-3">
                            <div class="${headerBg} px-4 py-3 flex items-center justify-between border-b ${borderColor}">
                                <div class="flex items-center gap-2">
                                    <i class="fa fa-calendar-alt text-blue-600 text-sm"></i>
                                    <span class="text-sm font-semibold text-gray-800">${periodeName}</span>
                                    <span class="text-xs text-gray-500">(${dateLabel})</span>
                                    ${statusBadge}
                                </div>
                                ${actionButtons}
                            </div>
                            <table class="w-full text-xs">
                                <thead class="bg-gray-50 border-b border-gray-100">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-[10px] font-semibold uppercase text-gray-500">Remark</th>
                                        <th class="px-3 py-2 text-center text-[10px] font-semibold uppercase text-gray-500 w-16">Qty</th>
                                        <th class="px-3 py-2 text-right text-[10px] font-semibold uppercase text-gray-500 w-28">Harga</th>
                                        <th class="px-3 py-2 text-right text-[10px] font-semibold uppercase text-gray-500 w-28">Subtotal</th>
                                        <th class="px-3 py-2 text-center text-[10px] font-semibold uppercase text-gray-500 w-20">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>${remakRows}</tbody>
                            </table>
                            <div class="bg-gray-50 px-4 py-2 flex justify-end border-t border-gray-100">
                                <span class="text-xs font-bold text-blue-700">Subtotal Periode: ${rp(subtotal)}</span>
                            </div>
                        </div>
                    `;
                }).join('');
            }
            window.renderEditPeriodeList = renderEditPeriodeList;

            // ============= RECALCULATE TOTAL (EDIT MODAL) =============
            
            function recalculateEditTotal() {
                if (!window._editPeriodeState || window._editPeriodeState.length === 0) {
                    // No periode, total = 0
                    const totalEl = document.getElementById('preview_total');
                    if (totalEl) totalEl.textContent = 'Rp 0';
                    
                    const totalInput = document.getElementById('edit_total');
                    if (totalInput) totalInput.value = '0';
                    return;
                }
                
                // Calculate subtotal from all remaks
                let subtotal = 0;
                window._editPeriodeState.forEach(periode => {
                    (periode.remaks || []).forEach(remak => {
                        const qty = parseFloat(remak.qty) || 1;
                        const price = parseFloat(remak.price) || 0;
                        subtotal += qty * price;
                    });
                });
                
                // Format currency
                const rp = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num || 0);
                
                // Update preview total (formatted Rupiah)
                const totalEl = document.getElementById('preview_total');
                if (totalEl) {
                    totalEl.textContent = rp(subtotal);
                }
                
                // Update input total (numeric value for form submission)
                const totalInput = document.getElementById('edit_total');
                if (totalInput) {
                    totalInput.value = subtotal.toFixed(2);
                }
                
                console.log('💰 Edit Modal Total recalculated:', subtotal);
            }
            window.recalculateEditTotal = recalculateEditTotal;

            // ============= CRUD PERIODE & REMAKS (REUSE MODAL FROM FORM TAMBAH) =============
            
            // Global untuk track mode (tambah atau edit)
            window._editPeriodeMode = 'add'; // 'add' atau 'edit'
            window._editPeriodeId = null;
            window._editRemakMode = 'add';
            window._editRemakPeriodeId = null;
            window._editRemakId = null;

            // Tambah Periode (Edit Invoice) - Open modal tambah periode
            window.addEditPeriode = function() {
                window._editPeriodeMode = 'add';
                window._editPeriodeId = null;
                // Clear form
                document.getElementById('tambahPeriodeAwal').value = '';
                document.getElementById('tambahPeriodeAkhir').value = '';
                
                // Show manual section, hide checkbox section
                const manualSection = document.getElementById('periodeManualSection');
                const checkboxSection = document.getElementById('periodeCheckboxSection');
                if (manualSection) {
                    manualSection.classList.remove('hidden');
                }
                if (checkboxSection) {
                    checkboxSection.classList.add('hidden');
                }
                
                // Open modal
                const m = document.getElementById('modalTambahPeriode');
                if (m) {
                    m.classList.remove('hidden');
                    m.classList.add('flex');
                }
            };

            // Edit Periode - Open modal dengan data existing
            window.editEditPeriode = function(periodeId) {
                const periode = window._editPeriodeState.find(p => p.id == periodeId);
                if (!periode) {
                    alert('Periode tidak ditemukan');
                    return;
                }
                
                window._editPeriodeMode = 'edit';
                window._editPeriodeId = periodeId;
                
                // Populate form
                document.getElementById('tambahPeriodeAwal').value = periode.start_date || periode.periode_awal || '';
                document.getElementById('tambahPeriodeAkhir').value = periode.end_date || periode.periode_akhir || '';
                
                // Show manual section, hide checkbox section
                const manualSection = document.getElementById('periodeManualSection');
                const checkboxSection = document.getElementById('periodeCheckboxSection');
                if (manualSection) {
                    manualSection.classList.remove('hidden');
                }
                if (checkboxSection) {
                    checkboxSection.classList.add('hidden');
                }
                
                // Open modal
                const m = document.getElementById('modalTambahPeriode');
                if (m) {
                    m.classList.remove('hidden');
                    m.classList.add('flex');
                }
            };

            // Delete Periode
            window.deleteEditPeriode = async function(periodeId) {
                if (!confirm('Hapus periode ini? Semua kendaraan di dalamnya akan ikut terhapus.')) return;
                try {
                    const resp = await fetch(`<?php echo e(url('admin/invoices')); ?>/${window._editInvoiceId}/periodes/${periodeId}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' }
                    });
                    if (resp.ok) {
                        // Reload data (will trigger recalculate automatically)
                        await loadEditPeriodes(window._editInvoiceId);
                    } else {
                        alert('Gagal menghapus periode');
                    }
                } catch(e) {
                    console.error(e);
                    alert('Error menghapus periode');
                }
            };

            // Tambah Remak (Edit Invoice) - Open modal tambah remak
            window.addEditRemak = function(periodeId) {
                window._editRemakMode = 'add';
                window._editRemakPeriodeId = periodeId;
                window._editRemakId = null;
                
                // Clear form
                document.getElementById('tambahRemakText').value = '';
                document.getElementById('tambahRemakQty').value = '1';
                document.getElementById('tambahRemakPrice').value = '0';
                
                // Open modal
                const m = document.getElementById('modalTambahRemak');
                if (m) {
                    m.classList.remove('hidden');
                    m.classList.add('flex');
                }
            };

            // Edit Remak - Open modal dengan data existing
            window.editEditRemak = function(periodeId, remakId) {
                const periode = window._editPeriodeState.find(p => p.id == periodeId);
                if (!periode) {
                    alert('Periode tidak ditemukan');
                    return;
                }
                const remak = periode.remaks?.find(r => r.id == remakId);
                if (!remak) {
                    alert('Kendaraan tidak ditemukan');
                    return;
                }
                
                window._editRemakMode = 'edit';
                window._editRemakPeriodeId = periodeId;
                window._editRemakId = remakId;
                
                // Populate form
                document.getElementById('tambahRemakText').value = remak.item_name || '';
                document.getElementById('tambahRemakQty').value = remak.quantity || 1;
                document.getElementById('tambahRemakPrice').value = remak.price || 0;
                
                // Open modal
                const m = document.getElementById('modalTambahRemak');
                if (m) {
                    m.classList.remove('hidden');
                    m.classList.add('flex');
                }
            };

            // Delete Remak
            window.deleteEditRemak = async function(periodeId, remakId) {
                if (!confirm('Hapus kendaraan ini?')) return;
                try {
                    const resp = await fetch(`<?php echo e(url('admin/invoices')); ?>/${window._editInvoiceId}/periodes/${periodeId}/remaks/${remakId}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' }
                    });
                    if (resp.ok) {
                        // Reload data (will trigger recalculate automatically)
                        await loadEditPeriodes(window._editInvoiceId);
                    } else {
                        alert('Gagal menghapus kendaraan');
                    }
                } catch(e) {
                    console.error(e);
                    alert('Error menghapus kendaraan');
                }
            };

            // Override save functions untuk handle mode edit
            // Ini akan dipanggil dari button save di modal existing
            window.saveEditPeriodeFromModal = async function() {
                const awal = document.getElementById('tambahPeriodeAwal').value;
                const akhir = document.getElementById('tambahPeriodeAkhir').value;
                
                if (!awal || !akhir) {
                    alert('Periode awal dan akhir harus diisi');
                    return;
                }

                const url = window._editPeriodeMode === 'edit'
                    ? `<?php echo e(url('admin/invoices')); ?>/${window._editInvoiceId}/periodes/${window._editPeriodeId}`
                    : `<?php echo e(url('admin/invoices')); ?>/${window._editInvoiceId}/periodes`;
                
                const method = window._editPeriodeMode === 'edit' ? 'PUT' : 'POST';

                try {
                    const resp = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            start_date: awal,
                            end_date: akhir,
                            periode_awal: awal,
                            periode_akhir: akhir
                        })
                    });

                    if (resp.ok) {
                        // Close modal
                        const m = document.getElementById('modalTambahPeriode');
                        if (m) {
                            m.classList.remove('flex');
                            m.classList.add('hidden');
                        }
                        // Reload data (will trigger recalculate automatically)
                        await loadEditPeriodes(window._editInvoiceId);
                    } else {
                        const error = await resp.json();
                        alert('Gagal menyimpan periode: ' + (error.message || 'Unknown error'));
                    }
                } catch(e) {
                    console.error(e);
                    alert('Error menyimpan periode');
                }
            };

            window.saveEditRemakFromModal = async function() {
                const itemName = document.getElementById('tambahRemakText').value;
                const qty = document.getElementById('tambahRemakQty').value;
                const price = document.getElementById('tambahRemakPrice').value;
                
                if (!itemName) {
                    alert('Keterangan harus diisi');
                    return;
                }

                const url = window._editRemakMode === 'edit'
                    ? `<?php echo e(url('admin/invoices')); ?>/${window._editInvoiceId}/periodes/${window._editRemakPeriodeId}/remaks/${window._editRemakId}`
                    : `<?php echo e(url('admin/invoices')); ?>/${window._editInvoiceId}/periodes/${window._editRemakPeriodeId}/remaks`;
                
                const method = window._editRemakMode === 'edit' ? 'PUT' : 'POST';

                try {
                    const resp = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            item_name: itemName,
                            qty: parseInt(qty) || 1,          // ✅ Fix: 'qty' bukan 'quantity'
                            price: parseFloat(price) || 0,     // ✅ Fix: ensure number
                            description: ''                     // Optional
                        })
                    });

                    if (resp.ok) {
                        // Close modal
                        const m = document.getElementById('modalTambahRemak');
                        if (m) {
                            m.classList.remove('flex');
                            m.classList.add('hidden');
                        }
                        // Reload data (will trigger recalculate automatically)
                        await loadEditPeriodes(window._editInvoiceId);
                    } else {
                        const error = await resp.json();
                        alert('Gagal menyimpan kendaraan: ' + (error.message || 'Unknown error'));
                    }
                } catch(e) {
                    console.error(e);
                    alert('Error menyimpan kendaraan');
                }
            };

            // ============= END EDIT MODAL =============

        }); // end DOMContentLoaded — script block 1
        </script>

        
        <script>
        // Data untuk opsi select (dari Blade ke JS)
        const PENAWARAN_OPTIONS = <?php echo json_encode($penawarans->map(fn($p) => ['id' => $p->id, 'label' => $p->no_penawaran . ' — ' . $p->customer_name]), 512) ?>;
        const KONTRAK_OPTIONS   = <?php echo json_encode($kontraks->map(fn($k) => ['id' => $k->id, 'label' => $k->no_kontrak ?? '#'.$k->id]), 512) ?>;
        const KENDARAAN_OPTIONS = <?php echo json_encode($kendaraans->map(fn($kd) => ['id' => $kd->id, 'label' => $kd->merk . ' — ' . $kd->nopol]), 512) ?>;

        // Global: dibagi antara script block 1 dan script block 2
        window._tambahRentalDetails = window._tambahRentalDetails || [];


        document.addEventListener('DOMContentLoaded', function () {

        function getOptions(type) {
            const map = { penawaran: PENAWARAN_OPTIONS, kontrak: KONTRAK_OPTIONS, kendaraan: KENDARAAN_OPTIONS };
            return map[type] || [];
        }

        function buildRelRow(prefix, type, selectedId = '') {
            const opts = getOptions(type);
            const optHtml = '<option value="">� Tidak ada �</option>' +
                opts.map(o => `<option value="${o.id}" ${String(o.id) === String(selectedId) ? 'selected' : ''}>${o.label}</option>`).join('');
            return `<div class="flex gap-2 items-center rel-row">
                <select name="${type}_ids[]" class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">${optHtml}</select>
                <button type="button" onclick="removeRelRow(this)" class="text-red-400 hover:text-red-600 text-sm px-1"><i class="fa fa-times"></i></button>
            </div>`;
        }

        function addRelRow(prefix, type, selectedId = '') {
            const container = document.getElementById(prefix + '_' + type + '_rows');
            if (!container) return;
            const div = document.createElement('div');
            div.innerHTML = buildRelRow(prefix, type, selectedId);
            container.appendChild(div.firstElementChild);
        }

        function removeRelRow(btn) {
            const row = btn.closest('.rel-row');
            const container = row.parentElement;
            // Jangan hapus kalau tinggal satu baris
            if (container.querySelectorAll('.rel-row').length <= 1) {
                row.querySelector('select').value = '';
                return;
            }
            row.remove();
        }

        // Expose ke window agar bisa diakses dari DOMContentLoaded block lain
        window.buildRelRow  = buildRelRow;
        window.addRelRow    = addRelRow;
        window.removeRelRow = removeRelRow;

        // ====== TAB SWITCH TAMBAH ======
        let currentTambahInvoiceId = null;
        window._currentTambahInvoiceId = null;
        // Setter dipanggil dari global unlockTab2
        window._setCurrentTambahInvoiceId = function(id) {
            currentTambahInvoiceId = id;
            window._currentTambahInvoiceId = id;
        };

        // Auto-populate periode & remak dari data penawaran kontrak
        async function autoPopulatePeriodeRemak(invoiceId) {
            console.log('[autoPopulate] invoiceId:', invoiceId, 'rentalDetails:', window._tambahRentalDetails);

            if (!window._tambahRentalDetails || window._tambahRentalDetails.length === 0) {
                console.warn('[autoPopulate] _tambahRentalDetails kosong, skip.');
                return;
            }

            const csrf = document.querySelector('meta[name=csrf-token]')?.content || '<?php echo e(csrf_token()); ?>';

            for (const entry of window._tambahRentalDetails) {
                if (!entry.tanggal_mulai) continue;

                // 1. Buat periode
                let periodeId = null;
                try {
                    const periodeResp = await fetch('/admin/invoices/' + invoiceId + '/periodes', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN':  csrf,
                            'Accept':        'application/json',
                            'Content-Type':  'application/json',
                        },
                        body: JSON.stringify({
                            periode_awal:  entry.tanggal_mulai,
                            periode_akhir: entry.tanggal_selesai || entry.tanggal_mulai,
                        }),
                    });
                    const periodeJson = await periodeResp.json();
                    console.log('[autoPopulate] periodeResp status:', periodeResp.status, 'json:', periodeJson);
                    periodeId = periodeJson.id ?? periodeJson.periode?.id ?? null;
                } catch (err) {
                    console.error('[autoPopulate] Gagal buat periode:', err);
                }

                if (!periodeId) {
                    console.warn('[autoPopulate] periodeId null, skip remaks.');
                    continue;
                }

                // 2. Remak per item kendaraan
                const remakItems = entry.remak_items || [];
                console.log('[autoPopulate] remak_items:', remakItems);
                for (const item of remakItems) {
                    try {
                        const remakResp = await fetch('/admin/invoices/' + invoiceId + '/periodes/' + periodeId + '/remaks', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN':  csrf,
                                'Accept':        'application/json',
                                'Content-Type':  'application/json',
                            },
                            body: JSON.stringify({
                                remaks: item.kendaraan || 'Item',
                                qty:    item.qty   || 1,
                                price:  item.price || 0,
                            }),
                        });
                        const remakJson = await remakResp.json();
                        console.log('[autoPopulate] remak response:', remakJson);
                    } catch (err) {
                        console.error('[autoPopulate] Gagal buat remak:', err);
                    }
                }

                // 3. Remak driver (jika ada)
                if (entry.biaya_driver > 0) {
                    const driverLabel = entry.nama_driver ? 'Driver: ' + entry.nama_driver : 'Biaya Driver';
                    try {
                        await fetch('/admin/invoices/' + invoiceId + '/periodes/' + periodeId + '/remaks', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN':  csrf,
                                'Accept':        'application/json',
                                'Content-Type':  'application/json',
                            },
                            body: JSON.stringify({
                                remaks: driverLabel,
                                qty:    entry.durasi_nilai ?? 1,
                                price:  entry.biaya_driver,
                            }),
                        });
                    } catch (err) {
                        console.error('[autoPopulate] Gagal buat remak driver:', err);
                    }
                }
            }
            console.log('[autoPopulate] selesai.');
        }

        // ====== TAB 1: LANJUT KE PERIODE (hanya validasi + pindah tab, BELUM simpan) ======
        function handleLanjutKePeriode() {
            const form = document.getElementById('formTambah');
            const requiredFields = form.querySelectorAll('[required]');
            let valid = true;
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.classList.add('border-red-400');
                    valid = false;
                } else {
                    field.classList.remove('border-red-400');
                }
            });
            if (!valid) {
                alert('Harap lengkapi semua field yang wajib diisi terlebih dahulu.');
                return;
            }

            // Aktifkan tab 2 tanpa invoice_id dulu (mode draft lokal)
            const tab2Btn = document.getElementById('tambah_tab2_btn');
            if (tab2Btn) {
                tab2Btn.disabled = false;
                tab2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-600 hover:text-blue-600 rounded-tr-lg cursor-pointer';
            }
            // Tandai bahwa kita di mode "belum disimpan"
            window._invoiceDraft = true;

            // ✨ STEP 4: Save snapshot of Tab 1 periode data before switching ✨
            if (window._periodeState && window._periodeState.list) {
                window._kendaraanInvoiceState.periodeSnapshot = JSON.parse(JSON.stringify(window._periodeState.list));
                console.log('📸 Snapshot saved before tab switch:', window._kendaraanInvoiceState.periodeSnapshot);
            } else {
                console.warn('⚠️ No _periodeState.list found, snapshot not saved');
            }

            // Tampilkan tab 2 (periodeListTambah kosong, user tambah manual)
            const tab1Btn = document.getElementById('tambah_tab1_btn');
            const tab1Con = document.getElementById('tambah_tab1_content');
            const tab2Con = document.getElementById('tambah_tab2_content');
            tab1Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-blue-600 rounded-tl-lg';
            tab2Btn.className = 'px-4 py-2 text-sm font-semibold border-b-2 border-blue-600 text-blue-600 bg-blue-50/50 rounded-tr-lg';
            tab1Con.classList.add('hidden');
            tab2Con.classList.remove('hidden');

            // Label invoice sementara
            const label = document.getElementById('tambah_invoice_no_label');
            if (label) label.textContent = '(akan dibuat setelah simpan)';
            
            // ✨ Sync to Tab 2 label
            const labelTab2 = document.getElementById('tambah_invoice_no_label_tab2');
            if (labelTab2) labelTab2.textContent = '(akan dibuat setelah simpan)';

            // Auto-populate _lokalPeriodes dari rental_details kontrak
            // Backend sudah generate periode per bulan yang benar, langsung pakai saja
            const rentalDetails = window._tambahRentalDetails || [];
            if (rentalDetails.length > 0 && window._lokalPeriodes.length === 0) {
                window._lokalPeriodes = rentalDetails
                    .filter(entry => entry.tanggal_mulai)
                    .map(entry => {
                        const remaks = (entry.remak_items || []).map(item => ({
                            text:  item.kendaraan || 'Item',
                            qty:   item.qty   || 1,
                            price: item.price || 0,
                        }));
                        if (entry.biaya_driver > 0) {
                            remaks.push({
                                text:  entry.nama_driver ? 'Driver: ' + entry.nama_driver : 'Biaya Driver',
                                qty:   entry.durasi_nilai ?? 1,
                                price: entry.biaya_driver,
                            });
                        }
                        // Langsung pakai tanggal dari backend — sudah benar per bulan full
                        return {
                            awal:   entry.tanggal_mulai,    // 2026-11-24, 2026-12-24, ...
                            akhir:  entry.tanggal_selesai,  // 2026-12-23, 2027-01-23, ... (full month)
                            remaks: remaks,
                        };
                    });
            }

            // ✨ NEW: Populate Tab 2 from _periodeState if available ✨
            if (typeof populateTab2FromPeriodeState === 'function') {
                populateTab2FromPeriodeState();
            }

            // Render daftar periode lokal (OLD SYSTEM - kept for backward compatibility)
            renderPeriodeListLokal();
        }
        // Expose ke global agar bisa dipanggil dari onclick inline
        window.handleLanjutKePeriode = handleLanjutKePeriode;

        // ====== TAB 2: SIMPAN INVOICE (AJAX store + periode lokal) ======
        // ✅ FIX: Wrap in function to be called after DOM ready OR on tab switch
        function attachSimpanInvoiceHandler() {
            const btnSelesai = document.getElementById('btnSelesaiTambah');
            console.log('🔍 Attaching handler, btnSelesaiTambah found:', btnSelesai);
            
            if (!btnSelesai) {
                console.warn('⚠️ btnSelesaiTambah not found yet, will retry on tab switch');
                return;
            }
            
            // Prevent duplicate listeners
            if (btnSelesai._hasInvoiceListener) {
                console.log('✅ Handler already attached, skipping');
                return;
            }
            btnSelesai._hasInvoiceListener = true;
            
            btnSelesai.addEventListener('click', async function() {
                console.log('🚀 BUTTON CLICKED! Starting invoice save process...');
                console.log('📊 Current _periodeState:', window._periodeState);
                console.log('📊 Current _periodeState.list:', window._periodeState?.list);
                
                const btn = this;
                btn.disabled = true;
                btn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...';

            const form      = document.getElementById('formTambah');
            const formData  = new FormData(form);

            // Inject grand total yang sudah mencakup semua periode terpilih
            // (tambah_total sudah di-sync oleh onFuturePeriodeCheck)
            const totalInput = document.getElementById('tambah_total');
            if (totalInput) formData.set('total', totalInput.value);

            // Hitung jumlah periode yang akan disimpan = aktif + future terpilih
            const coveredCntPre  = window._coveredPeriodesCount ?? 0;
            const selectedPisPre = window._selectedFuturePis || [];
            const periodeCountPre = 1 + selectedPisPre.length; // 1 = periode aktif + jumlah future
            formData.set('periode_count', periodeCountPre);

            try {
                // 1. Simpan invoice via AJAX
                const resp = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                });
                const json = await resp.json();

                if (!json.success) {
                    alert(json.message || 'Gagal menyimpan invoice.');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-save"></i> Simpan Invoice';
                    return;
                }

                const invoiceId = json.invoice_id;

                // 2. Tentukan periode mana yang perlu disimpan:
                //    - Selalu simpan periode AKTIF (index = verifiedCount)
                //    - Tambah future yang dipilih user via checkbox
                const csrf          = document.querySelector('meta[name=csrf-token]')?.content || '';
                
                // ✅ SYNC: Convert _periodeState.list to _lokalPeriodes format for backward compatibility
                const periodeStateList = window._periodeState?.list || [];
                const lokalPeriodes = periodeStateList.map(p => ({
                    awal: p.start,      // ✅ FIX: use 'start' not 'start_date'
                    akhir: p.end,       // ✅ FIX: use 'end' not 'end_date'
                    remaks: (p.remaks || []).map(item => ({  // ✅ FIX: use 'remaks' not 'items'
                        text: item.name || item.desc || '',  // ✅ FIX: use 'name'/'desc' not 'item_name'/'description'
                        qty: parseFloat(item.qty) || 1,
                        price: parseFloat(item.price) || 0
                    }))
                }));
                
                console.log('🔄 Synced periode data for submit:', lokalPeriodes);
                
                const verifiedCnt   = window._existingInvoiceCount ?? 0;
                const coveredCnt    = window._coveredPeriodesCount ?? verifiedCnt;
                
                console.log('🔍 Debug counts:', {
                    verifiedCnt,
                    coveredCnt,
                    _existingInvoiceCount: window._existingInvoiceCount,
                    _coveredPeriodesCount: window._coveredPeriodesCount,
                    _currentTambahInvoiceId: window._currentTambahInvoiceId
                });

                // Kumpulkan index future yang dipilih — dari global (bukan DOM agar tidak hilang saat re-render)
                const checkedFuturePis = window._selectedFuturePis || [];

                // ✅ FIX: Deteksi invoice BARU vs EDIT berdasarkan _currentTambahInvoiceId
                // Invoice BARU = belum punya ID invoice yang terdaftar
                // Invoice EDIT = sudah ada _currentTambahInvoiceId yang valid
                const isNewInvoice = !window._currentTambahInvoiceId || window._currentTambahInvoiceId === null;
                
                let periodesToSave;
                if (isNewInvoice && lokalPeriodes.length > 0) {
                    // Invoice baru: simpan semua periode yang ada di state
                    periodesToSave = lokalPeriodes;
                    console.log('📝 Invoice BARU (no existing ID): Saving ALL periodes:', periodesToSave.length);
                } else if (coveredCnt === 0 && lokalPeriodes.length > 0) {
                    // Invoice baru (fallback check): simpan semua periode
                    periodesToSave = lokalPeriodes;
                    console.log('📝 Invoice BARU (coveredCnt=0): Saving ALL periodes:', periodesToSave.length);
                } else {
                    // Invoice edit/lanjutan: simpan periode aktif + future terpilih
                    periodesToSave = lokalPeriodes.filter((p, idx) => {
                        if (idx === coveredCnt) return true;            // periode aktif wajib
                        return checkedFuturePis.includes(idx);          // future yang dipilih
                    });
                    console.log('📝 Invoice EDIT: Saving filtered periodes:', periodesToSave.length, 'from', lokalPeriodes.length);
                }

                for (const periode of periodesToSave) {
                    let periodeId = null;
                    try {
                        // ✅ Generate periode_name dari bulan start_date dengan prefix "Periode"
                        const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        const startDate = new Date(periode.awal);
                        const periodeName = 'Periode ' + monthNames[startDate.getMonth()];  // ✅ Add "Periode" prefix
                        
                        const periodeData = { 
                            start_date: periode.awal, 
                            end_date: periode.akhir,
                            periode_name: periodeName  // ✅ "Periode November", "Periode Desember", etc.
                        };
                        console.log('📤 Sending periode:', periodeData);
                        
                        const pr = await fetch('/admin/invoices/' + invoiceId + '/periodes', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                            body: JSON.stringify(periodeData),
                        });
                        const pj = await pr.json();
                        console.log('✅ Periode saved:', pj);
                        periodeId = pj.id ?? pj.periode?.id ?? null;
                    } catch(e) { console.error('❌ Gagal simpan periode:', e); }

                    if (!periodeId) continue;
                    for (const remak of (periode.remaks || [])) {
                        try {
                            const remakData = {
                                item_name: remak.text,
                                description: remak.text,
                                qty: remak.qty, 
                                price: remak.price
                            };
                            console.log('📤 Sending remak:', remakData);
                            
                            const remakResp = await fetch('/admin/invoices/' + invoiceId + '/periodes/' + periodeId + '/remaks', {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                                body: JSON.stringify(remakData),
                            });
                            const remakJson = await remakResp.json();
                            console.log('✅ Remak saved:', remakJson);
                        } catch(e) { console.error('❌ Gagal simpan remak:', e); }
                    }
                }

                // 3. Recalculate summary total setelah periodes/remaks tersimpan
                // Kirim juga jumlah periode yang disimpan agar periode_count tersimpan benar
                try {
                    await fetch('/admin/invoice/' + invoiceId + '/recalculate-summary', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                        body: JSON.stringify({ periode_count: periodesToSave.length }),
                    });
                } catch(e) { console.error('Gagal recalculate summary:', e); }

                // 4. Selesai — tutup modal & reload
                console.log('✅✅✅ ALL DONE! Invoice saved successfully!');
                console.log('📊 Summary:', {
                    invoiceId: invoiceId,
                    periodesSaved: periodesToSave.length,
                    totalRemaks: periodesToSave.reduce((sum, p) => sum + (p.remaks?.length || 0), 0)
                });
                
                window._lokalPeriodes = [];
                const modal = document.getElementById('modalTambah');
                if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
                
                // ✅ Re-enable auto-reload
                window.location.reload();

            } catch(err) {
                console.error('❌ Error during save:', err);
                alert('Terjadi kesalahan: ' + err.message);
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-save"></i> Simpan Invoice';
            }
        });
        }
        
        // ✅ Call on DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', attachSimpanInvoiceHandler);
        } else {
            attachSimpanInvoiceHandler();
        }
        
        // ✅ Expose globally so it can be called when switching to Tab 2
        window.attachSimpanInvoiceHandler = attachSimpanInvoiceHandler;

        // ====== PERIODE LOKAL (sebelum invoice disimpan) ======
        window._lokalPeriodes = []; // [{awal, akhir, remaks:[{text,qty,price}]}]

        function renderPeriodeListLokal() {
            const list = document.getElementById('periodeListTambah');
            if (!list) return;
            const periodes = window._lokalPeriodes;
            if (!periodes.length) {
                list.innerHTML = '<div class="py-10 text-center text-gray-400 text-xs"><i class="fa fa-calendar-alt text-2xl mb-2 block"></i>Belum ada periode. Klik "Tambah Periode".</div>';
                return;
            }

            // Periode aktif = index ke covered_periodes_count (sudah ter-cover invoice sebelumnya)
            // isPaid = sudah lunas (paid), isInvoiced = sudah diinvoice tapi belum lunas, isActive = aktif sekarang
            const paidCount      = window._paidPeriodesCount    ?? 0;   // dicoret hijau
            const coveredCount   = window._coveredPeriodesCount ?? paidCount; // dicoret biru (paid+unpaid)
            // verifiedCount tidak dipakai lagi untuk render — gunakan paidCount dan coveredCount

            list.innerHTML = periodes.map((p, pi) => {
                const awal   = fmtDate(p.awal);
                const akhir  = p.akhir && p.akhir !== p.awal ? fmtDate(p.akhir) : '';
                const label  = awal + (akhir ? ' – ' + akhir : '');
                const subtot = (p.remaks || []).reduce((s, r) => s + (r.qty || 1) * (r.price || 0), 0);

                const isPaid      = pi < paidCount;                    // lunas: centang hijau + coret hijau
                const isInvoiced  = pi >= paidCount && pi < coveredCount; // sudah diinvoice tapi belum lunas: coret abu
                const isActive    = pi === coveredCount;               // periode aktif saat ini
                const isFuture    = pi > coveredCount;                 // belum dibuat invoice

                // ── Sudah dibayar (lunas): centang hijau + coret hijau ──────────
                if (isPaid) {
                    return `<div class="px-4 py-3 flex items-center justify-between border-b border-gray-50 bg-green-50/40">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 flex items-center justify-center rounded-full bg-green-100 flex-shrink-0">
                                <i class="fa fa-check text-[10px] text-green-600"></i>
                            </span>
                            <span class="text-xs font-semibold text-green-700 line-through">${label}</span>
                            <span class="text-[10px] bg-green-100 text-green-700 px-1.5 py-0.5 rounded-full">Lunas</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-green-600 font-semibold">${rpFmt(subtot)}</span>
                            <button onclick="deleteLokalPeriode(${pi})" class="text-red-300 hover:text-red-500 text-xs px-1"><i class="fa fa-trash text-[10px]"></i></button>
                        </div>
                    </div>`;
                }

                // ── Sudah diinvoice tapi belum lunas: coret abu ──────────
                if (isInvoiced) {
                    return `<div class="px-4 py-3 flex items-center justify-between border-b border-gray-50 bg-blue-50/20">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 flex items-center justify-center rounded-full bg-blue-100 flex-shrink-0">
                                <i class="fa fa-file-invoice text-[10px] text-blue-500"></i>
                            </span>
                            <span class="text-xs font-medium text-blue-400 line-through">${label}</span>
                            <span class="text-[10px] bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded-full">Ditagih</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-blue-400">${rpFmt(subtot)}</span>
                            <button onclick="deleteLokalPeriode(${pi})" class="text-red-300 hover:text-red-500 text-xs px-1"><i class="fa fa-trash text-[10px]"></i></button>
                        </div>
                    </div>`;
                }

                // ── Belum saatnya: checkbox abu collapsed ─────────────
                if (isFuture) {
                    const isSelectedFuture = (window._selectedFuturePis || []).includes(pi);
                    return `<div class="periode-future-row px-4 py-3 flex items-center justify-between border-b border-gray-100 ${isSelectedFuture ? 'bg-blue-50/40' : 'bg-gray-50/60 hover:bg-gray-100/60'} transition-colors"
                        data-pi="${pi}" data-awal="${p.awal}" data-akhir="${p.akhir || p.awal}">
                        <label class="flex items-center gap-2 cursor-pointer flex-1 min-w-0">
                            <input type="checkbox" class="periode-future-cb w-4 h-4 rounded accent-blue-600 flex-shrink-0" data-pi="${pi}"
                                ${isSelectedFuture ? 'checked' : ''}
                                onchange="onFuturePeriodeCheck(this)">
                            <span class="text-xs ${isSelectedFuture ? 'text-blue-700 font-semibold' : 'text-gray-500 font-medium'} truncate">${label}</span>
                        </label>
                        <div class="flex items-center gap-2 flex-shrink-0 ml-2">
                            <span class="text-xs ${isSelectedFuture ? 'text-blue-600 font-semibold' : 'text-gray-400'}">${rpFmt(subtot)}</span>
                            <button onclick="deleteLokalPeriode(${pi})" class="text-red-300 hover:text-red-500 text-xs px-1"><i class="fa fa-trash text-[10px]"></i></button>
                        </div>
                    </div>`;
                }

                // ── Periode AKTIF: expanded, border biru — checkbox wajib tercentang ──
                const remakRows = (p.remaks || []).map((r, ri) => `
                    <div class="flex items-center justify-between bg-white rounded-lg px-3 py-2 text-xs border border-blue-100">
                        <span class="text-gray-700 flex-1">${r.text}</span>
                        <div class="flex items-center gap-3 flex-shrink-0 ml-2">
                            <span class="text-gray-400">${r.qty}x</span>
                            <span class="font-semibold text-gray-800">${rpFmt(r.price)}</span>
                            <button onclick="deleteLokalRemak(${pi},${ri})" class="text-red-400 hover:text-red-600"><i class="fa fa-times text-[10px]"></i></button>
                        </div>
                    </div>`).join('');

                return `<div class="border-l-4 border-blue-500 bg-blue-50/30">
                    <div class="px-4 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-2 flex-wrap">
                            <input type="checkbox" class="periode-aktif-cb w-4 h-4 rounded accent-blue-600 flex-shrink-0"
                                checked disabled title="Periode aktif selalu termasuk">
                            <span class="text-xs font-bold text-blue-800">${label}</span>
                            <span class="text-[10px] font-semibold bg-blue-600 text-white px-2 py-0.5 rounded-full animate-pulse">Aktif</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button onclick="openLokalRemakModal(${pi})" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                                <i class="fa fa-plus text-[10px]"></i> Remak
                            </button>
                            <button onclick="deleteLokalPeriode(${pi})" class="text-xs px-2 py-1 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">
                                <i class="fa fa-trash text-[10px]"></i>
                            </button>
                        </div>
                    </div>
                    <div class="px-4 pb-3 space-y-1">
                        ${remakRows || '<p class="text-xs text-gray-400 italic">Belum ada remak. Klik "+ Remak".</p>'}
                    </div>
                    <div class="px-4 pb-3 flex justify-end">
                        <span class="text-xs font-bold text-blue-700">Sub Total: ${rpFmt(subtot)}</span>
                    </div>
                </div>`;
            }).join('');

            // ── Panel preview multi-periode (muncul saat ada future checkbox yang dipilih) ──
            const listEl2 = document.getElementById('periodeListTambah');
            if (listEl2 && !listEl2.querySelector('#futurePeriodeBanner')) {
                listEl2.insertAdjacentHTML('beforeend',
                    `<div id="futurePeriodeBanner" class="hidden border-t border-blue-200 bg-blue-50/60 px-4 py-3">
                        <div class="flex items-start justify-between flex-wrap gap-3">
                            <div class="flex items-center gap-2 flex-wrap">
                                <i class="fa fa-layer-group text-blue-500 text-xs"></i>
                                <span class="text-xs font-semibold text-blue-700">Invoice mencakup:</span>
                                <span id="futureBannerAwal" class="text-xs text-blue-600 font-medium">–</span>
                                <span class="text-blue-300 text-xs">→</span>
                                <span id="futureBannerAkhir" class="text-xs text-blue-600 font-medium">–</span>
                                <span class="text-xs text-blue-400" id="futureBannerCount"></span>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center gap-2 text-xs text-blue-600">
                                    <span>Sub Total</span>
                                    <span id="futureBannerSubtotal" class="font-semibold">–</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-blue-500">
                                    <span id="futureBannerPpnLabel">PPN</span>
                                    <span id="futureBannerPpn">-</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs border-t border-blue-200 pt-1 mt-1">
                                    <span class="font-semibold text-blue-700">Grand Total</span>
                                    <span id="futureBannerTotal" class="font-bold text-blue-800">–</span>
                                </div>
                            </div>
                        </div>
                    </div>`
                );
            }

            // Update summary
            // Base = subtotal periode aktif (periode pertama yang belum ter-cover invoice)
            const paidCountLokal    = window._paidPeriodesCount    ?? 0;
            const coveredCountLokal = window._coveredPeriodesCount ?? paidCountLokal;
            const aktivIdx          = Math.min(coveredCountLokal, periodes.length - 1);
            let base = 0;
            if (periodes[aktivIdx]) {
                (periodes[aktivIdx].remaks || []).forEach(r => {
                    base += (r.qty || 1) * (r.price || 0);
                });
            }

            const jumlahPeriode  = periodes.length;
            const basePerPeriode = base; // subtotal periode aktif saja

            // Hitung TOTAL dari SEMUA periode yang dicek (aktif + future terpilih)
            let totalAllSelectedPeriodes = 0;
            const selectedFuturePis = window._selectedFuturePis || [];
            
            // Tambahkan periode aktif
            if (periodes[aktivIdx]) {
                (periodes[aktivIdx].remaks || []).forEach(r => {
                    totalAllSelectedPeriodes += (r.qty || 1) * (r.price || 0);
                });
            }
            
            // Tambahkan periode future yang terpilih
            selectedFuturePis.forEach(pi => {
                if (periodes[pi]) {
                    (periodes[pi].remaks || []).forEach(r => {
                        totalAllSelectedPeriodes += (r.qty || 1) * (r.price || 0);
                    });
                }
            });

            // Simpan base = total dari semua periode yang dicek
            window._tambahSubTotalBase = totalAllSelectedPeriodes;

            // Isi baris sub total per item kendaraan dari periode aktif
            const aktivPeriode = periodes[aktivIdx];
            const itemRowsEl   = document.getElementById('tambahSummaryItemRows');
            if (itemRowsEl && aktivPeriode) {
                itemRowsEl.innerHTML = (aktivPeriode.remaks || []).map(r => {
                    const subtotItem = (r.qty || 1) * (r.price || 0);
                    return `<tr>
                        <td class="text-gray-400 pr-8 py-0.5 text-xs">${r.text || '-'}</td>
                        <td class="text-right text-xs text-gray-600">${rpFmt(subtotItem)}</td>
                    </tr>`;
                }).join('');
            }

            // Isi kolom "Sub Total" = total dari semua periode yang dicek
            const elSubTotal = document.getElementById('tambahSummaryTotal');
            if (elSubTotal) elSubTotal.textContent = rpFmt(totalAllSelectedPeriodes);
            
            // Isi kolom "Jumlah Periode" = total dari semua periode yang dicek (sama dengan Sub Total)
            const elJumlah = document.getElementById('tambahSummarySubTotal');
            if (elJumlah) elJumlah.textContent = rpFmt(totalAllSelectedPeriodes);

            // "Bayar Ke X / N" — default 1 periode aktif
            if (typeof updateBayarKe === 'function') updateBayarKe(1);

            recalcTambahTotal();
        }
        window.renderPeriodeListLokal = renderPeriodeListLokal;

        function deleteLokalPeriode(pi) {
            if (!confirm('Hapus periode ini?')) return;
            window._lokalPeriodes.splice(pi, 1);
            renderPeriodeListLokal();
        }

        function deleteLokalRemak(pi, ri) {
            window._lokalPeriodes[pi].remaks.splice(ri, 1);
            renderPeriodeListLokal();
        }

        function openLokalRemakModal(pi) {
            window._aktivLokalPeriodeIdx = pi;
            ['tambahRemakText','tambahRemakQty','tambahRemakPrice'].forEach((id, i) => {
                const el = document.getElementById(id);
                if (el) el.value = i === 0 ? '' : (i === 1 ? 1 : 0);
            });
            const m = document.getElementById('modalTambahRemak');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        }
        window.deleteLokalPeriode  = deleteLokalPeriode;
        window.deleteLokalRemak    = deleteLokalRemak;
        window.openLokalRemakModal = openLokalRemakModal;

        // ====== HELPER: Update "Bayar Ke X/N" di summary ======
        function updateBayarKe(jumlahDipilih) {
            const paidCount    = window._paidPeriodesCount    ?? 0;
            const coveredCount = window._coveredPeriodesCount ?? paidCount;
            const totalPeriode = (window._lokalPeriodes || []).length;
            const bayarKeRow     = document.getElementById('bayarKeRow');
            const bayarKeEl      = document.getElementById('tambahSummaryBayarKe');
            const sisaRow        = document.getElementById('sisaRow');
            const sisaEl         = document.getElementById('tambahSummarySisa');
            if (!bayarKeEl) return;

            if (totalPeriode === 0) {
                if (bayarKeRow) bayarKeRow.classList.add('hidden');
                if (sisaRow)    sisaRow.classList.add('hidden');
                return;
            }

            // jumlahDipilih = berapa periode yang dicakup invoice ini (default 1 = periode aktif saja)
            const count    = jumlahDipilih || 1;
            const dariKe   = coveredCount + 1;
            const sampaiKe = Math.min(coveredCount + count, totalPeriode);

            // Sisa = total - sampaiKe (periode yang belum dibayar setelah invoice ini)
            const sisa = totalPeriode - sampaiKe;

            if (bayarKeRow) bayarKeRow.classList.remove('hidden');
            bayarKeEl.textContent = dariKe === sampaiKe
                ? `${dariKe} / ${totalPeriode}`
                : `${dariKe} – ${sampaiKe} / ${totalPeriode}`;

            if (sisaRow && sisaEl) {
                if (sisa > 0) {
                    sisaRow.classList.remove('hidden');
                    sisaEl.className = 'text-right text-[10px] font-medium text-orange-500';
                    sisaEl.textContent = sisa + 'x lagi';
                } else {
                    sisaRow.classList.remove('hidden');
                    sisaEl.className = 'text-right text-[10px] font-medium text-green-600';
                    sisaEl.textContent = 'Semua periode lunas';
                }
            }
        }
        window.updateBayarKe = updateBayarKe;
        // Menyimpan index (data-pi) dari checkbox terakhir yang diubah secara manual
        window._lastCheckedFuturePi = null;
        // Menyimpan daftar pi yang sedang dipilih user (persisten walau DOM di-render ulang)
        window._selectedFuturePis = [];

        function onFuturePeriodeCheck(changedCb) {
            const allCbs   = Array.from(document.querySelectorAll('.periode-future-cb'));
            const periodes = window._lokalPeriodes || [];

            // Ambil index posisi DOM dari semua checkbox future (urut DOM = urut tampilan)
            const domIndices = allCbs.map(cb => parseInt(cb.dataset.pi));

            const changedPi   = parseInt(changedCb.dataset.pi);
            const changedPos  = domIndices.indexOf(changedPi);
            const isNowChecked = changedCb.checked;

            if (isNowChecked) {
                // ── User mencentang sebuah periode ──────────────────────────
                // Cari checkbox pertama yang sudah tercentang sebelumnya (posisi paling kecil)
                const alreadyChecked = allCbs
                    .filter(cb => cb !== changedCb && cb.checked)
                    .map(cb => domIndices.indexOf(parseInt(cb.dataset.pi)));

                if (alreadyChecked.length > 0) {
                    const minPos = Math.min(...alreadyChecked);
                    const maxPos = Math.max(Math.max(...alreadyChecked), changedPos);

                    // Isi semua checkbox di antara minPos dan maxPos (fill range)
                    allCbs.forEach((cb, idx) => {
                        if (idx >= minPos && idx <= maxPos) {
                            cb.checked = true;
                        }
                    });
                }

                window._lastCheckedFuturePi = changedPi;

            } else {
                // ── User UN-centang sebuah periode ──────────────────────────
                // Harus jaga konsistensi: tidak boleh ada "lubang" di tengah range
                // Cari semua yang masih tercentang dan un-centang semua yang di luar range baru
                const stillChecked = allCbs
                    .filter(cb => cb.checked)
                    .map(cb => domIndices.indexOf(parseInt(cb.dataset.pi)));

                if (stillChecked.length > 0) {
                    const minStill = Math.min(...stillChecked);
                    const maxStill = Math.max(...stillChecked);
                    // Un-centang semua di luar range yang tersisa (hapus lubang)
                    allCbs.forEach((cb, idx) => {
                        if (idx < minStill || idx > maxStill) {
                            cb.checked = false;
                        }
                    });
                }

                window._lastCheckedFuturePi = null;
            }

            // ── Update banner preview ───────────────────────────────────────
            const banner  = document.getElementById('futurePeriodeBanner');
            if (!banner) return;

            const finalChecked = Array.from(document.querySelectorAll('.periode-future-cb:checked'));

            // Simpan ke global agar persisten saat DOM di-render ulang
            window._selectedFuturePis = finalChecked.map(cb => parseInt(cb.dataset.pi));

            if (finalChecked.length === 0) {
                banner.classList.add('hidden');
                // Kembalikan summary ke nilai periode aktif
                renderPeriodeListLokal();
                return;
            }

            const selectedPeriodes = finalChecked
                .map(cb => ({ pi: parseInt(cb.dataset.pi), p: periodes[parseInt(cb.dataset.pi)] }))
                .filter(x => x.p)
                .sort((a, b) => new Date(a.p.awal) - new Date(b.p.awal));

            const firstP = selectedPeriodes[0].p;
            const lastP  = selectedPeriodes[selectedPeriodes.length - 1].p;

            // Hitung subtotal: periode AKTIF (wajib) + semua future yang dipilih
            const verifiedCountCb = window._existingInvoiceCount ?? 0;
            const coveredCountCb  = window._coveredPeriodesCount ?? verifiedCountCb;
            const aktivPeriodeCb  = periodes[coveredCountCb];

            // Mulai dari periode aktif (selalu ada)
            let subtotalSel = 0;
            if (aktivPeriodeCb) {
                (aktivPeriodeCb.remaks || []).forEach(r => { subtotalSel += (r.qty || 1) * (r.price || 0); });
            }
            // Tambah semua future yang dipilih
            selectedPeriodes.forEach(({ p }) => {
                (p.remaks || []).forEach(r => { subtotalSel += (r.qty || 1) * (r.price || 0); });
            });

            // Banner menampilkan range: dari periode aktif s/d future terakhir yang dipilih
            const bannerFirstP = aktivPeriodeCb || firstP;
            const bannerLastP  = lastP;

            // Ambil PPN dari field tab 1
            const ppnPct    = parseFloat(document.getElementById('tambah_ppn')?.value) || 0;
            const ppnNom    = Math.round(subtotalSel * ppnPct / 100);
            const grandSel  = subtotalSel + ppnNom;

            document.getElementById('futureBannerAwal').textContent     = fmtDate(bannerFirstP.awal);
            document.getElementById('futureBannerAkhir').textContent    = fmtDate(bannerLastP.akhir || bannerLastP.awal);
            document.getElementById('futureBannerCount').textContent    = '(' + (finalChecked.length + 1) + ' periode)';
            document.getElementById('futureBannerSubtotal').textContent = rpFmt(subtotalSel);
            document.getElementById('futureBannerPpnLabel').textContent = ppnPct > 0 ? 'PPN ' + ppnPct + '%' : 'PPN';
            document.getElementById('futureBannerPpn').textContent      = ppnNom > 0 ? rpFmt(ppnNom) : '-';
            document.getElementById('futureBannerTotal').textContent    = rpFmt(grandSel);
            banner.classList.remove('hidden');

            // ── Sinkronkan summary bawah dengan nilai terpilih ─────────────
            // Item rows: tampilkan remaks dari periode AKTIF + semua future terpilih
            const itemRowsEl = document.getElementById('tambahSummaryItemRows');
            if (itemRowsEl) {
                const allRemaks = [];
                // Sertakan periode aktif dulu
                if (aktivPeriodeCb) {
                    (aktivPeriodeCb.remaks || []).forEach(r => allRemaks.push(r));
                }
                // Tambah future terpilih
                selectedPeriodes.forEach(({ p }) => {
                    (p.remaks || []).forEach(r => allRemaks.push(r));
                });
                // Gabungkan item dengan teks sama
                const grouped = {};
                allRemaks.forEach(r => {
                    const key = r.text || 'Item';
                    if (!grouped[key]) grouped[key] = 0;
                    grouped[key] += (r.qty || 1) * (r.price || 0);
                });
                itemRowsEl.innerHTML = Object.entries(grouped).map(([lbl, tot]) =>
                    `<tr>
                        <td class="text-gray-400 pr-8 py-0.5 text-xs">${lbl}</td>
                        <td class="text-right text-xs text-gray-600">${rpFmt(tot)}</td>
                    </tr>`
                ).join('');
            }

            // Update Sub Total, PPN, Grand Total, Jumlah Periode di summary bawah
            const elSubTotal   = document.getElementById('tambahSummaryTotal');
            const elPpnLabel   = document.getElementById('tambahSummaryPpnLabel');
            const elPpn        = document.getElementById('tambahSummaryPpn');
            const elJumlah     = document.getElementById('tambahSummarySubTotal');
            const elGrand      = document.getElementById('tambahSummaryGrand');
            const elTotalInput = document.getElementById('tambah_total');
            if (elSubTotal)   elSubTotal.textContent   = rpFmt(subtotalSel);
            if (elPpnLabel)   elPpnLabel.textContent   = ppnPct > 0 ? 'PPN ' + ppnPct + '%' : 'PPN';
            if (elPpn)        elPpn.textContent        = ppnNom > 0 ? rpFmt(ppnNom) : '-';
            if (elJumlah)     elJumlah.textContent     = finalChecked.length + ' periode terpilih';
            if (elGrand)      elGrand.textContent      = rpFmt(grandSel);
            if (elTotalInput) elTotalInput.value       = grandSel;

            // Simpan base agar recalcTambahTotal() konsisten
            window._tambahSubTotalBase = subtotalSel;

            // "Bayar Ke X – Y / N" sesuai jumlah periode yang dipilih
            // +1 karena periode aktif selalu ikut
            if (typeof updateBayarKe === 'function') updateBayarKe(finalChecked.length + 1);
        }
        window.onFuturePeriodeCheck = onFuturePeriodeCheck;

        // ====== PERIODE DI TAB 2 MODAL TAMBAH ======
        function rpFmt(n) { return 'Rp ' + Number(n||0).toLocaleString('id-ID'); }
        function fmtDate(s) {
            if (!s) return '';
            const d = new Date(s);
            return d.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric' });
        }

        async function loadPeriodesTambah() {
            if (!currentTambahInvoiceId) return;
            const url = '/admin/invoices/' + currentTambahInvoiceId + '/periodes';
            try {
                const resp = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const periodes = await resp.json();
                renderPeriodeListTambah(periodes);
            } catch(e) { console.error(e); }
        }
        // Expose ke global agar bisa dipanggil dari block lain
        window.loadPeriodesTambah = loadPeriodesTambah;

        function renderPeriodeListTambah(periodes) {
            const list = document.getElementById('periodeListTambah');
            if (!periodes.length) {
                list.innerHTML = '<div class="py-10 text-center text-gray-400 text-xs"><i class="fa fa-calendar-alt text-2xl mb-2 block"></i>Belum ada periode.</div>';
                document.getElementById('tambahSummaryTotal').textContent = rpFmt(0);
                document.getElementById('tambahSummaryPpn').textContent = '-';
                document.getElementById('tambahSummarySubTotal').textContent = rpFmt(0);
                document.getElementById('tambahSummaryGrand').textContent = rpFmt(0);
                document.getElementById('tambah_total').value = 0;
                return;
            }

            // Ambil PPN dari field di tab 1
            const ppnPct = parseFloat(document.getElementById('tambah_ppn')?.value) || 0;
            const pphPct = parseFloat(document.getElementById('tambah_pph')?.value) || 0;

            let total = 0;
            list.innerHTML = periodes.map(p => {
                const remaks = p.remaks || [];
                const sub = remaks.reduce((s,r) => s + (r.qty||1)*(r.price||0), 0);
                total += sub;
                const awal = fmtDate(p.periode_awal);
                const akhir = p.periode_akhir ? ' – ' + fmtDate(p.periode_akhir) : '';
                const rows = remaks.map(r => `
                    <tr>
                        <td class="px-3 py-1.5 text-xs text-gray-700">${r.remaks||''}</td>
                        <td class="px-3 py-1.5 text-xs text-center">${r.qty||1}</td>
                        <td class="px-3 py-1.5 text-xs text-right">${(r.price||0).toLocaleString('id-ID')}</td>
                        <td class="px-3 py-1.5 text-xs text-right">${((r.qty||1)*(r.price||0)).toLocaleString('id-ID')}</td>
                    </tr>`).join('') || '<tr><td colspan="4" class="text-center py-2 text-gray-400 text-xs">Belum ada remaks</td></tr>';
                return `<div class="px-4 py-3 border-b">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-gray-700">${awal}${akhir}</span>
                    </div>
                    <table class="w-full text-xs border border-gray-200 rounded">
                        <thead class="bg-gray-50"><tr>
                            <th class="px-3 py-1 text-left">Remaks</th>
                            <th class="px-3 py-1 text-center w-12">QTY</th>
                            <th class="px-3 py-1 text-right w-28">Harga</th>
                            <th class="px-3 py-1 text-right w-28">Sub Total</th>
                        </tr></thead>
                        <tbody>${rows}</tbody>
                    </table>
                </div>`;
            }).join('');

            // Simpan base agar recalcTambahTotal() bisa pakai saat PPN diubah realtime
            window._tambahSubTotalBase = total;

            // Hitung pajak
            const ppnNom    = Math.round(total * ppnPct / 100);
            const afterPpn  = total + ppnNom;
            const grandTotal = afterPpn; // PPh tidak mengurangi

            // Update summary
            document.getElementById('tambahSummaryTotal').textContent    = rpFmt(total);
            document.getElementById('tambahSummaryPpnLabel').textContent = ppnPct > 0 ? `PPN ${ppnPct}%` : 'PPN';
            document.getElementById('tambahSummaryPpn').textContent      = ppnNom > 0 ? rpFmt(ppnNom) : '-';
            document.getElementById('tambahSummarySubTotal').textContent = rpFmt(afterPpn);
            document.getElementById('tambahSummaryGrand').textContent    = rpFmt(grandTotal);

            // Sync field tambah_total (readonly) agar ikut tersimpan ke DB
            document.getElementById('tambah_total').value = grandTotal;
        }

        // ====== SIMPAN PERIODE (mode lokal: sebelum invoice disimpan) ======
        document.getElementById('saveTambahPeriode')?.addEventListener('click', function() {
            // ✨ CHECK: Jika dalam mode edit invoice, panggil fungsi edit
            if (window._editInvoiceId && window._editPeriodeMode) {
                window.saveEditPeriodeFromModal();
                return;
            }

            if (!window._lokalPeriodes) window._lokalPeriodes = [];

            const checkboxSection = document.getElementById('periodeCheckboxSection');
            const isCheckboxMode  = checkboxSection && !checkboxSection.classList.contains('hidden');

            if (isCheckboxMode) {
                // ── Mode Checkbox ──────────────────────────────────────────
                const selected = Array.from(document.querySelectorAll('.periode-item-cb:checked'));
                if (selected.length === 0) {
                    alert('Pilih minimal satu remak terlebih dahulu.');
                    return;
                }

                const details = window._tambahRentalDetails || [];

                // Kumpulkan semua entri yang dipilih
                const selectedEntries = selected.map(cb => details[parseInt(cb.dataset.idx)]).filter(Boolean);

                // Hitung periode_awal = min(tanggal_mulai), periode_akhir = max(tanggal_selesai)
                const awalDates  = selectedEntries.map(e => e.tanggal_mulai   ? new Date(e.tanggal_mulai)   : null).filter(Boolean);
                const akhirDates = selectedEntries.map(e => e.tanggal_selesai ? new Date(e.tanggal_selesai) : (e.tanggal_mulai ? new Date(e.tanggal_mulai) : null)).filter(Boolean);

                const minAwal  = awalDates.length  ? new Date(Math.min(...awalDates))  : null;
                const maxAkhir = akhirDates.length ? new Date(Math.max(...akhirDates)) : null;

                // Format ke YYYY-MM-DD untuk disimpan
                const toYMD = d => d ? d.toISOString().slice(0,10) : '';
                const awal  = toYMD(minAwal);
                const akhir = toYMD(maxAkhir);

                if (!awal) { alert('Tidak ada tanggal valid pada remak yang dipilih.'); return; }

                // Kumpulkan semua remak_items dari semua entri terpilih
                const remaks = [];
                selectedEntries.forEach(entry => {
                    (entry.remak_items || []).forEach(item => {
                        remaks.push({
                            text:  item.kendaraan || 'Item',
                            qty:   item.qty   || 1,
                            price: item.price || 0,
                        });
                    });
                    // Biaya driver (jika ada)
                    if ((parseFloat(entry.biaya_driver) || 0) > 0) {
                        remaks.push({
                            text:  entry.nama_driver ? 'Driver: ' + entry.nama_driver : 'Biaya Driver',
                            qty:   entry.durasi_nilai ?? 1,
                            price: parseFloat(entry.biaya_driver),
                        });
                    }
                });

                window._lokalPeriodes.push({ awal, akhir, remaks });

            } else {
                // ── Mode Manual ────────────────────────────────────────────
                const awal  = document.getElementById('tambahPeriodeAwal').value;
                if (!awal) { alert('Tanggal awal wajib diisi.'); return; }
                const akhir = document.getElementById('tambahPeriodeAkhir').value;
                window._lokalPeriodes.push({ awal, akhir: akhir || awal, remaks: [] });
            }

            closeModal(document.getElementById('modalTambahPeriode'));
            renderPeriodeListLokal();
        });

        // ====== SIMPAN REMAK (mode lokal) - DEPRECATED ======
        // ⚠️ TAB 2 SUDAH DIGANTI DENGAN SISTEM BARU (periode & remark global state)
        // Event listener ini di-disable untuk menghindari conflict dengan sistem baru
        
        /*
        document.getElementById('saveTambahRemak')?.addEventListener('click', function() {
            const text  = document.getElementById('tambahRemakText').value.trim();
            const qty   = parseInt(document.getElementById('tambahRemakQty').value) || 1;
            const price = parseFloat(document.getElementById('tambahRemakPrice').value) || 0;
            if (!text) { alert('Keterangan wajib diisi.'); return; }

            const pi = window._aktivLokalPeriodeIdx;
            if (pi === undefined || pi === null || !window._lokalPeriodes?.[pi]) {
                alert('Pilih periode terlebih dahulu.'); return;
            }
            window._lokalPeriodes[pi].remaks.push({ text, qty, price });

            closeModal(document.getElementById('modalTambahRemak'));
            renderPeriodeListLokal();
        });
        */

        // Close buttons untuk modal periode/remak tab 2
        ['closeTambahPeriode','closeTambahPeriode2'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.onclick = () => closeModal(document.getElementById('modalTambahPeriode'));
        });
        ['closeTambahRemak','closeTambahRemak2'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.onclick = () => closeModal(document.getElementById('modalTambahRemak'));
        });
        
        // Auto-reopen modal tambah on validation error
        <?php if($errors->any() && !session('success')): ?>
        if (typeof openModalTambah === 'function') openModalTambah();
        <?php endif; ?>

        }); // end DOMContentLoaded — script block 2
        </script>

        
        <script>
        (function () {
            const invoiceChartManager = new ChartManager();

            function initInvoiceCharts(filters) {
                return invoiceChartManager.initChartsFromAPI('invoice', {
                    pie:  'invoicePieChart',
                    bar:  'invoiceBarChart',
                    line: 'invoiceLineChart',
                }, filters, { accentLine: true });
            }

            function updateInvoiceCharts(filters) {
                const isScrollable = filters.filter_type === 'custom';
                return invoiceChartManager.updateChartsFromAPI('invoice', {
                    pie:  'invoicePieChart',
                    bar:  'invoiceBarChart',
                    line: 'invoiceLineChart',
                }, filters, { scrollable: isScrollable, accentLine: true }, { scrollable: isScrollable });
            }

            // Filter change handler — menangani init pertama DAN update berikutnya
            document.addEventListener('chartFilterChange', function (e) {
                if (e.detail.filterId !== 'invoiceChartFilter') return;
                const filters = { filter_type: e.detail.filterType };
                if (e.detail.filterType === 'custom') {
                    filters.start_date = e.detail.startDate;
                    filters.end_date   = e.detail.endDate;
                }
                if (e.detail.specificYear) filters.specific_year = e.detail.specificYear;
                if (!invoiceChartManager.hasChart('invoiceBarChart')) {
                    initInvoiceCharts(filters);
                } else {
                    updateInvoiceCharts(filters);
                }
            });
        })();
        </script>

        
        <script>
        // ✨ Helper: Format Rupiah ✨
        const fmtRp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
        
        // State management for Periode & Remark
        window._periodeState = {
            list: [],           // [{id, name, start, end, remaks: [{id, name, desc, qty, price, subtotal}]}]
            nextTempId: -1,     // Temporary ID for draft periodes
        };

        // ✨ NEW: State management for Kendaraan & Periode (Nested Structure) ✨
        window._kendaraanInvoiceState = {
            list: [],           // [{id, kendaraan_id, nama_kendaraan, nopol, periodes: [{id, start, end, items: [{id, name, qty, price, subtotal}]}]}]
            nextTempId: -1,     // Temporary ID counter
            kendaraansFromKontrak: [], // Data kendaraan from kontrak lookup
            periodeSnapshot: [] // ✨ Snapshot of _periodeState.list to prevent data loss
        };

        // ✨ Render nested kendaraan list (READ-ONLY) ✨
        function renderKendaraanNestedList() {
            const container = document.getElementById('tambah_kendaraan_nested_list');
            const empty     = document.getElementById('tambah_kendaraan_empty');
            if (!container || !empty) return;

            const kendaraans = window._kendaraanInvoiceState.list || [];

            if (kendaraans.length === 0) {
                empty.style.display = 'block';
                // Clear any existing kendaraan cards
                Array.from(container.children).forEach(child => {
                    if (child.id !== 'tambah_kendaraan_empty') {
                        child.remove();
                    }
                });
                updateGrandTotal();
                return;
            }

            empty.style.display = 'none';

            // Build HTML for each kendaraan card (READ-ONLY - No action buttons)
            let html = '';
            kendaraans.forEach((kendaraan, kIdx) => {
                const periodes = kendaraan.periodes || [];
                
                // Build periodes HTML
                let periodesHtml = '';
                periodes.forEach((periode, pIdx) => {
                    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    const startDate = new Date(periode.start);
                    const monthName = monthNames[startDate.getMonth()];
                    const periodeName = `Periode ${monthName}`;
                    const dateRange = `${periode.start} – ${periode.end}`;
                    
                    const items = periode.items || [];
                    let itemsHtml = '';
                    let periodeSubtotal = 0;
                    
                    items.forEach((item, iIdx) => {
                        periodeSubtotal += parseFloat(item.subtotal) || 0;
                        itemsHtml += `
                            <div class="flex items-center justify-between py-1.5 px-3 bg-white rounded">
                                <div class="flex-1">
                                    <span class="text-xs text-gray-700">• ${item.name || '-'}</span>
                                    <span class="text-xs text-gray-400 ml-2">${item.qty || 0} × ${fmtRp(item.price || 0)}</span>
                                </div>
                                <span class="text-xs font-semibold text-gray-700">${fmtRp(item.subtotal || 0)}</span>
                            </div>
                        `;
                    });
                    
                    periodesHtml += `
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <h5 class="text-sm font-semibold text-gray-800">${periodeName}</h5>
                                    <p class="text-[10px] text-gray-500">${dateRange}</p>
                                </div>
                            </div>
                            <div class="space-y-0.5">
                                ${itemsHtml || '<p class="text-xs text-gray-400 italic px-3 py-2">Tidak ada item</p>'}
                            </div>
                            <div class="border-t border-blue-300 mt-2 pt-2 px-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-600">Subtotal</span>
                                    <span class="text-sm font-bold text-blue-700">${fmtRp(periodeSubtotal)}</span>
                                </div>
                            </div>
                        </div>
                    `;
                });

                // Calculate kendaraan total
                let kendaraanTotal = 0;
                periodes.forEach(p => {
                    (p.items || []).forEach(item => {
                        kendaraanTotal += parseFloat(item.subtotal) || 0;
                    });
                });

                html += `
                    <div class="border-2 border-gray-300 rounded-xl p-4 bg-white">
                        <div class="flex items-start justify-between mb-3 pb-3 border-b border-gray-200">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">${kIdx + 1}</span>
                                    <h4 class="text-sm font-bold text-gray-800">${kendaraan.nama_kendaraan || 'Kendaraan'}</h4>
                                </div>
                                ${kendaraan.nopol ? `<p class="text-xs text-gray-500 ml-8"><i class="fa fa-hashtag text-[9px]"></i> ${kendaraan.nopol}</p>` : ''}
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">Total</p>
                                <p class="text-base font-bold text-gray-800">${fmtRp(kendaraanTotal)}</p>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            ${periodesHtml || '<p class="text-xs text-gray-400 italic px-3 py-4 border border-dashed border-gray-200 rounded text-center">Tidak ada periode</p>'}
                        </div>
                    </div>
                `;
            });

            // Update container (remove old cards and add new ones)
            Array.from(container.children).forEach(child => {
                if (child.id !== 'tambah_kendaraan_empty') {
                    child.remove();
                }
            });
            container.insertAdjacentHTML('beforeend', html);

            // Update grand total
            updateGrandTotal();
        }

        // Update grand total
        function updateGrandTotal() {
            let grandTotal = 0;
            const kendaraans = window._kendaraanInvoiceState.list || [];
            kendaraans.forEach(k => {
                (k.periodes || []).forEach(p => {
                    (p.items || []).forEach(item => {
                        grandTotal += parseFloat(item.subtotal) || 0;
                    });
                });
            });
            const label = document.getElementById('tambah_grand_total_label');
            if (label) label.textContent = fmtRp(grandTotal);
        }

        // ✨ STEP 2: Render periode list READ-ONLY (clone from Tab 1 without buttons) ✨
        function renderPeriodeListReadOnly() {
            const container = document.getElementById('tambah_periode_list_readonly');
            const empty     = document.getElementById('tambah_periode_empty_readonly');
            if (!container || !empty) return;

            // Use snapshot data (not live _periodeState.list)
            const periodes = window._kendaraanInvoiceState?.periodeSnapshot || [];
            
            console.log('📺 renderPeriodeListReadOnly called, snapshot length:', periodes.length);

            if (periodes.length === 0) {
                container.innerHTML = '';
                empty.style.display = 'block';
                // Reset grand total to 0
                const grandTotalLabel = document.getElementById('tambah_grand_total_label');
                if (grandTotalLabel) grandTotalLabel.textContent = 'Rp 0';
                return;
            }

            empty.style.display = 'none';
            container.innerHTML = periodes.map((per, idx) => {
                const dateLabel = per.start + (per.end && per.end !== per.start ? ' – ' + per.end : '');
                
                // Generate periode name dari bulan tanggal awal
                const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                const startDate = new Date(per.start);
                const monthName = monthNames[startDate.getMonth()];
                const periodeName = `Periode ${monthName}`;
                
                const remakRows = (per.remaks || []).map((rem, remIdx) => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 text-xs text-gray-700">${rem.name || '-'}</td>
                        <td class="px-3 py-2 text-xs text-center text-gray-600">${rem.qty || 1}</td>
                        <td class="px-3 py-2 text-xs text-right text-gray-600">${rpFmt(rem.price || 0)}</td>
                        <td class="px-3 py-2 text-xs text-right font-semibold text-gray-800">${rpFmt(rem.subtotal || 0)}</td>
                    </tr>
                `).join('') || '<tr><td colspan="4" class="text-center py-3 text-gray-400 text-xs italic">Belum ada remark</td></tr>';

                const periodeSubtotal = (per.remaks || []).reduce((s, r) => s + (r.subtotal || 0), 0);

                return `<div class="border border-gray-200 rounded-xl overflow-hidden bg-gray-50">
                    <div class="bg-blue-100 px-4 py-3 flex items-center justify-between border-b border-blue-200">
                        <div class="flex items-center gap-2">
                            <i class="fa fa-calendar-alt text-blue-700 text-sm"></i>
                            <span class="text-sm font-semibold text-gray-800">${periodeName}</span>
                            <span class="text-xs text-gray-500">(${dateLabel})</span>
                        </div>
                        <div class="text-xs text-blue-600 font-semibold">
                            <i class="fa fa-eye text-[10px] mr-1"></i> Read-Only
                        </div>
                    </div>
                    <table class="w-full text-xs">
                        <thead class="bg-gray-100 border-b border-gray-200">
                            <tr>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold uppercase text-gray-500">Remark</th>
                                <th class="px-3 py-2 text-center text-[10px] font-semibold uppercase text-gray-500 w-16">Qty</th>
                                <th class="px-3 py-2 text-right text-[10px] font-semibold uppercase text-gray-500 w-28">Harga</th>
                                <th class="px-3 py-2 text-right text-[10px] font-semibold uppercase text-gray-500 w-28">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">${remakRows}</tbody>
                    </table>
                    <div class="bg-gray-100 px-4 py-2 flex justify-end border-t border-gray-200">
                        <span class="text-xs font-bold text-blue-700">Subtotal Periode: ${rpFmt(periodeSubtotal)}</span>
                    </div>
                </div>`;
            }).join('');

            // ✨ Calculate and update grand total ✨
            let subtotalAll = 0;
            periodes.forEach(periode => {
                (periode.remaks || []).forEach(remak => {
                    subtotalAll += remak.subtotal || 0;
                });
            });

            // Get PPN from Tab 1 input
            const ppnPct = parseFloat(document.getElementById('tambah_ppn')?.value) || 0;
            const ppnNom = Math.round(subtotalAll * ppnPct / 100);
            const grandTotal = subtotalAll + ppnNom;

            // Update Grand Total Label in Tab 2
            const grandTotalLabel = document.getElementById('tambah_grand_total_label');
            if (grandTotalLabel) {
                grandTotalLabel.textContent = rpFmt(grandTotal);
            }

            console.log('💰 Tab 2 Grand Total updated:', grandTotal, '(subtotal:', subtotalAll, '+ PPN:', ppnNom, ')');
        }

        // ✨ STEP 3: Populate Tab 2 from Tab 1 snapshot ✨
        function populateTab2FromPeriodeState() {
            console.log('🔄 populateTab2FromPeriodeState called');
            console.log('📸 Snapshot data:', window._kendaraanInvoiceState?.periodeSnapshot || []);
            
            // ✨ Update label invoice & kontrak di Tab 2 ✨
            const invoiceLabel = document.getElementById('tambah_invoice_no_label_tab2');
            if (invoiceLabel) {
                invoiceLabel.textContent = '(akan dibuat setelah simpan)';
            }
            
            const kontrakLabel = document.getElementById('tambah_kontrak_no_label_tab2');
            const kontrakInput = document.getElementById('tambah_no_kontrak_input');
            if (kontrakLabel && kontrakInput) {
                const selectedKontrak = kontrakInput.options[kontrakInput.selectedIndex];
                kontrakLabel.textContent = selectedKontrak && selectedKontrak.value ? selectedKontrak.value : '-';
            }
            
            // ✨ Call read-only render function (Step 2)
            renderPeriodeListReadOnly();
        }

        // Render periode list
        function renderPeriodeList() {
            const container = document.getElementById('tambah_periode_list');
            const empty     = document.getElementById('tambah_periode_empty');
            if (!container || !empty) return;

            console.log('📸 renderPeriodeList() called, _periodeState.list length:', window._periodeState.list.length);

            if (window._periodeState.list.length === 0) {
                container.innerHTML = '';
                empty.style.display = 'block';
                // ⚠️ DON'T clear snapshot here - it should persist until form reset
                console.log('⚠️ Periode empty, but snapshot NOT cleared (keeping previous data)');
                return;
            }
            
            // ✨ Save snapshot for Tab 2 (deep clone to prevent reference issues)
            if (window._kendaraanInvoiceState) {
                window._kendaraanInvoiceState.periodeSnapshot = JSON.parse(JSON.stringify(window._periodeState.list));
                console.log('✅ Snapshot saved in renderPeriodeList():', window._kendaraanInvoiceState.periodeSnapshot.length, 'periodes');
            }

            empty.style.display = 'none';
            container.innerHTML = window._periodeState.list.map((per, idx) => {
                const dateLabel = per.start + (per.end && per.end !== per.start ? ' – ' + per.end : '');
                
                // ✨ Generate periode name dari bulan tanggal awal ✨
                const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                const startDate = new Date(per.start);
                const monthName = monthNames[startDate.getMonth()];
                const periodeName = `Periode ${monthName}`;
                
                const remakRows = (per.remaks || []).map((rem, remIdx) => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 text-xs text-gray-700">${rem.name || '-'}</td>
                        <td class="px-3 py-2 text-xs text-center text-gray-600">${rem.qty || 1}</td>
                        <td class="px-3 py-2 text-xs text-right text-gray-600">${rpFmt(rem.price || 0)}</td>
                        <td class="px-3 py-2 text-xs text-right font-semibold text-gray-800">${rpFmt(rem.subtotal || 0)}</td>
                        <td class="px-3 py-2 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <button type="button" onclick="editRemak(${idx}, ${remIdx})" class="text-blue-400 hover:text-blue-600" title="Edit">
                                    <i class="fa fa-edit text-xs"></i>
                                </button>
                                <button type="button" onclick="deleteRemak(${idx}, ${rem.id})" class="text-red-400 hover:text-red-600" title="Hapus">
                                    <i class="fa fa-times text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('') || '<tr><td colspan="5" class="text-center py-3 text-gray-400 text-xs italic">Belum ada remark</td></tr>';

                const periodeSubtotal = (per.remaks || []).reduce((s, r) => s + (r.subtotal || 0), 0);

                return `<div class="border border-gray-200 rounded-xl overflow-hidden">
                    <div class="bg-blue-50 px-4 py-3 flex items-center justify-between border-b border-gray-200">
                        <div class="flex items-center gap-2">
                            <i class="fa fa-calendar-alt text-blue-600 text-sm"></i>
                            <span class="text-sm font-semibold text-gray-800">${periodeName}</span>
                            <span class="text-xs text-gray-500">(${dateLabel})</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="openModalTambahRemak(${idx})" class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700">
                                <i class="fa fa-plus text-[10px]"></i> Remark
                            </button>
                            <button type="button" onclick="deletePeriode(${idx})" class="text-red-400 hover:text-red-600 px-2"><i class="fa fa-trash text-xs"></i></button>
                        </div>
                    </div>
                    <table class="w-full text-xs">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold uppercase text-gray-500">Remark</th>
                                <th class="px-3 py-2 text-center text-[10px] font-semibold uppercase text-gray-500 w-16">Qty</th>
                                <th class="px-3 py-2 text-right text-[10px] font-semibold uppercase text-gray-500 w-28">Harga</th>
                                <th class="px-3 py-2 text-right text-[10px] font-semibold uppercase text-gray-500 w-28">Subtotal</th>
                                <th class="px-3 py-2 text-center text-[10px] font-semibold uppercase text-gray-500 w-16">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>${remakRows}</tbody>
                    </table>
                    <div class="bg-gray-50 px-4 py-2 flex justify-end border-t border-gray-100">
                        <span class="text-xs font-bold text-blue-700">Subtotal Periode: ${rpFmt(periodeSubtotal)}</span>
                    </div>
                </div>`;
            }).join('');

            // Recalculate totals
            recalcTambahTotal();
        }

        // Open Modal Tambah Periode
        window.openModalTambahPeriode = function() {
            // Reset inputs
            document.getElementById('tambahPeriodeAwal').value = '';
            document.getElementById('tambahPeriodeAkhir').value = '';
            
            // ✨ Set min date = hari setelah periode terakhir ✨
            const periodes = window._periodeState.list || [];
            if (periodes.length > 0) {
                // Cari tanggal akhir paling besar (periode terakhir)
                const allEndDates = periodes.map(p => new Date(p.end || p.start)).filter(Boolean);
                const maxEndDate = new Date(Math.max(...allEndDates));
                
                // Min date = 1 hari setelah periode terakhir
                const nextDay = new Date(maxEndDate);
                nextDay.setDate(nextDay.getDate() + 1);
                
                // Format ke YYYY-MM-DD untuk input date
                const minDateStr = nextDay.toISOString().split('T')[0];
                document.getElementById('tambahPeriodeAwal').setAttribute('min', minDateStr);
                document.getElementById('tambahPeriodeAkhir').setAttribute('min', minDateStr);
            } else {
                // Tidak ada periode sebelumnya, min = hari ini
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('tambahPeriodeAwal').setAttribute('min', today);
                document.getElementById('tambahPeriodeAkhir').setAttribute('min', today);
            }
            
            // Show manual mode (no rental details auto-fill for now)
            document.getElementById('periodeCheckboxSection').classList.add('hidden');
            document.getElementById('periodeManualSection').classList.remove('hidden');

            const modal = document.getElementById('modalTambahPeriode');
            if (modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
        };

        // Save Periode (manual mode)
        document.getElementById('saveTambahPeriode')?.addEventListener('click', function() {
            const awal  = document.getElementById('tambahPeriodeAwal').value;
            if (!awal) { alert('Tanggal awal wajib diisi.'); return; }
            const akhir = document.getElementById('tambahPeriodeAkhir').value || awal;

            window._periodeState.list.push({
                id: window._periodeState.nextTempId--,
                start: awal,
                end: akhir,
                remaks: []
            });

            const modal = document.getElementById('modalTambahPeriode');
            if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
            renderPeriodeList();
            
            // ✨ Explicit snapshot save
            if (window._kendaraanInvoiceState) {
                window._kendaraanInvoiceState.periodeSnapshot = JSON.parse(JSON.stringify(window._periodeState.list));
                console.log('✅ Snapshot saved:', window._kendaraanInvoiceState.periodeSnapshot);
            }
        });

        // Close Modal Tambah Periode
        ['closeTambahPeriode', 'closeTambahPeriode2'].forEach(id => {
            document.getElementById(id)?.addEventListener('click', () => {
                const modal = document.getElementById('modalTambahPeriode');
                if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
            });
        });

        // Open Modal Tambah Remark
        window.openModalTambahRemak = function(periodeIdx) {
            // ✅ Validasi parameter
            if (periodeIdx === undefined || periodeIdx === null) {
                console.error('openModalTambahRemak: periodeIdx is undefined!');
                alert('Error: Tidak dapat membuka modal. Parameter periode tidak valid.');
                return;
            }
            
            window._activeRemakPeriodeIdx = periodeIdx;
            window._activeRemakEditIdx = undefined; // ✨ Reset edit mode ✨
            
            console.log('Opening modal for periode index:', periodeIdx);
            
            document.getElementById('tambahRemakText').value = '';
            document.getElementById('tambahRemakQty').value = 1;
            document.getElementById('tambahRemakPrice').value = 0;

            const modal = document.getElementById('modalTambahRemak');
            if (modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
        };

        // Save Remark
        document.getElementById('saveTambahRemak')?.addEventListener('click', function() {
            // ✨ CHECK: Jika dalam mode edit invoice, panggil fungsi edit
            if (window._editInvoiceId && window._editRemakMode) {
                window.saveEditRemakFromModal();
                return;
            }

            const idx = window._activeRemakPeriodeIdx;
            // ✅ Validasi: idx harus sudah diset dari openModalTambahRemak()
            if (idx === undefined || idx === null) {
                alert('Error: Periode index tidak valid.'); 
                return;
            }
            if (!window._periodeState.list[idx]) {
                alert('Error: Periode tidak ditemukan.');
                return;
            }

            const name  = document.getElementById('tambahRemakText').value.trim();
            const qty   = parseInt(document.getElementById('tambahRemakQty').value) || 1;
            const price = parseFloat(document.getElementById('tambahRemakPrice').value) || 0;
            if (!name) { alert('Keterangan remark wajib diisi.'); return; }

            const subtotal = qty * price;
            
            // ✨ Check if edit mode (editIdx exists) ✨
            const editIdx = window._activeRemakEditIdx;
            if (editIdx !== undefined && editIdx !== null) {
                // UPDATE existing remark
                window._periodeState.list[idx].remaks[editIdx] = {
                    id: window._periodeState.list[idx].remaks[editIdx].id, // Keep ID
                    name, qty, price, subtotal
                };
                // Clear edit mode flag
                window._activeRemakEditIdx = undefined;
            } else {
                // CREATE new remark
                window._periodeState.list[idx].remaks.push({
                    id: window._periodeState.nextTempId--,
                    name, qty, price, subtotal
                });
            }

            const modal = document.getElementById('modalTambahRemak');
            if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
            renderPeriodeList();
            
            // ✨ Explicit snapshot save
            if (window._kendaraanInvoiceState) {
                window._kendaraanInvoiceState.periodeSnapshot = JSON.parse(JSON.stringify(window._periodeState.list));
                console.log('✅ Snapshot saved after remark:', window._kendaraanInvoiceState.periodeSnapshot);
            }
        });

        // Close Modal Tambah Remark
        ['closeTambahRemak', 'closeTambahRemak2'].forEach(id => {
            document.getElementById(id)?.addEventListener('click', () => {
                const modal = document.getElementById('modalTambahRemak');
                if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
            });
        });

        // Delete Periode
        window.deletePeriode = function(idx) {
            if (!confirm('Hapus periode ini beserta semua remarknya?')) return;
            window._periodeState.list.splice(idx, 1);
            renderPeriodeList();
        };

        // Delete Remark
        window.deleteRemak = function(periodeIdx, remakId) {
            if (!confirm('Hapus remark ini?')) return;
            const per = window._periodeState.list[periodeIdx];
            if (!per) return;
            const remakIdx = per.remaks.findIndex(r => r.id === remakId);
            if (remakIdx > -1) per.remaks.splice(remakIdx, 1);
            renderPeriodeList();
        };

        // ✨ Edit Remark ✨
        window.editRemak = function(periodeIdx, remakIdx) {
            const per = window._periodeState.list[periodeIdx];
            if (!per || !per.remaks[remakIdx]) return;
            
            const rem = per.remaks[remakIdx];
            
            // Set active indices untuk save nanti
            window._activeRemakPeriodeIdx = periodeIdx;
            window._activeRemakEditIdx = remakIdx;
            
            // Fill modal dengan data existing
            document.getElementById('tambahRemakText').value = rem.name || '';
            document.getElementById('tambahRemakQty').value = rem.qty || 1;
            document.getElementById('tambahRemakPrice').value = rem.price || 0;
            
            // Open modal
            const modal = document.getElementById('modalTambahRemak');
            if (modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
        };

        // Helper: format rupiah
        function rpFmt(n) { return 'Rp ' + Number(n||0).toLocaleString('id-ID'); }
        </script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/invoice/index.blade.php ENDPATH**/ ?>