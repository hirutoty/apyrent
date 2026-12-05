

<?php $__env->startSection('title', 'Data Penawaran Kendaraan'); ?>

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
                <h1 class="text-2xl font-bold text-gray-800">Data Penawaran Kendaraan</h1>
                <p class="text-sm text-gray-500 mt-0.5">Kelola seluruh penawaran kendaraan</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('penawaran.pdf')); ?>" target="_blank"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-red-500 text-red-500 rounded-lg bg-transparent hover:bg-red-500 hover:text-white transition-colors">
                    <i class="fa fa-file-pdf"></i> Export PDF
                </a>
                <a href="<?php echo e(route('penawaran.export.excel', request()->query())); ?>"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-green-600 text-green-600 rounded-lg bg-transparent hover:bg-green-600 hover:text-white transition-colors">
                    <i class="fa fa-file-excel"></i> Export Excel
                </a>
                <button type="button" id="btnTambah"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
                    <i class="fa fa-plus text-sm"></i> Tambah Penawaran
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-filter','data' => ['id' => 'penawaranChartFilter','defaultFilter' => 'month','showCustomRange' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'penawaranChartFilter','defaultFilter' => 'month','showCustomRange' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chart-container','data' => ['id' => 'penawaranChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status Penawaran','pieId' => 'penawaranPieChart','barTitle' => 'Jumlah Penawaran per Periode','barId' => 'penawaranBarChart','lineTitle' => 'Trend Penawaran','lineId' => 'penawaranLineChart','showStats' => true,'statsData' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chart-container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'penawaranChartContainer','layout' => 'stacked','pieTitle' => 'Distribusi Status Penawaran','pieId' => 'penawaranPieChart','barTitle' => 'Jumlah Penawaran per Periode','barId' => 'penawaranBarChart','lineTitle' => 'Trend Penawaran','lineId' => 'penawaranLineChart','showStats' => true,'statsData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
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
                <p class="text-sm text-gray-500">Total Penawaran</p>
                <h2 class="text-3xl font-bold text-blue-600 mt-2"><?php echo e($stats['total']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Approved</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2"><?php echo e($stats['approved']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Pending</p>
                <h2 class="text-3xl font-bold text-yellow-500 mt-2"><?php echo e($stats['pending']); ?></h2>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Expired / Rejected</p>
                <h2 class="text-3xl font-bold text-red-500 mt-2"><?php echo e($stats['expired']); ?></h2>
            </div>
        </div>

        
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">

        
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 py-3 border-b border-gray-100 bg-gray-50/50">
            <form method="GET" class="flex gap-2 flex-1 flex-wrap">
                <div class="relative flex-1 min-w-[180px]">
                    <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        placeholder="Cari nomor penawaran atau customer..."
                        class="w-full pl-8 pr-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <button class="bg-gray-800 text-white text-xs px-4 py-1.5 rounded-lg">Cari</button>
            </form>
            <div id="colToggleWrap" class="relative">
                <button type="button" onclick="toggleColDropdown()"
                    class="flex items-center gap-1.5 border border-gray-200 rounded-lg px-3 py-1.5 text-xs text-gray-600 bg-white hover:bg-gray-50 whitespace-nowrap">
                    <i class="bi bi-layout-three-columns"></i> Kolom <i class="bi bi-chevron-down text-[10px]"></i>
                </button>
                <div id="colDropdown"
                    class="hidden absolute right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 p-3 min-w-[160px] max-h-64 overflow-y-auto">
                    <p class="text-[10px] font-semibold text-gray-400 uppercase mb-2">Tampilkan Kolom</p>
                    <?php $__currentLoopData = ['col-nopenawaran'=>'No Penawaran','col-tanggal'=>'Tanggal','col-periode'=>'Periode','col-kendaraan'=>'Kendaraan','col-status'=>'Status','col-penawaran'=>'Approve','col-aksi'=>'Aksi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cid=>$clabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                        <th data-col="col-nopenawaran" class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No Penawaran</th>
                        <th data-col="col-tanggal"     class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tanggal</th>
                        <th data-col="col-periode"     class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Periode</th>
                        <th data-col="col-kendaraan"   class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Kendaraan</th>
                        <th data-col="col-status"      class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Status</th>
                        <th data-col="col-penawaran"   class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Approve</th>
                        <th data-col="col-aksi"        class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $penawarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-t border-gray-50 <?php echo e($p->isExpired ? 'bg-red-50 hover:bg-red-100' : 'hover:bg-gray-50'); ?> transition-colors">

                            <td class="px-4 py-3.5 text-gray-400 text-xs">
                                    <?php echo e($penawarans->firstItem() + $loop->index); ?>

                                </td>
                                <td class="px-4 py-3.5" data-col="col-nopenawaran">
                                    <span class="font-mono text-xs font-semibold text-blue-700"><?php echo e($p->no_penawaran); ?></span>
                                </td>
                                <td class="px-4 py-3.5 text-sm text-gray-600" data-col="col-tanggal">
                                    <?php echo e(optional($p->tanggal_penawaran)->format('d M Y')); ?>

                                </td>

                                <td class="px-4 py-3" data-col="col-periode">
                                    <?php echo e($p->periode); ?> <?php echo e($p->periode_satuan === 'hari' ? 'Hari' : 'Bulan'); ?>


                                    <?php if(!in_array($p->status, ['approved', 'rejected', 'expired'])): ?>
                                        <?php if($p->isExpired): ?>
                                            <div class="mt-1">
                                                <span
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-[10px] font-semibold">
                                                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                                    Expired <?php echo e(abs($p->sisaHari)); ?> hari
                                                </span>
                                            </div>
                                        <?php elseif($p->isSoon): ?>
                                            <div class="mt-1">
                                                <span
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700 text-[10px] font-semibold animate-pulse">
                                                    <span class="w-2 h-2 rounded-full bg-yellow-500"></span>

                                                    <?php if($p->sisaHari == 0): ?>
                                                        <?php if($p->sisaJam <= 0): ?>
                                                            Berakhir Hari Ini
                                                        <?php else: ?>
                                                            Berakhir dalam <?php echo e($p->sisaJam); ?> jam
                                                        <?php endif; ?>
                                                    <?php elseif($p->sisaHari == 1): ?>
                                                        <?php if($p->periode_satuan === 'hari'): ?>
                                                            Berakhir dalam <?php echo e($p->sisaJam); ?> jam
                                                        <?php else: ?>
                                                            Berakhir Besok
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        Berakhir dalam <?php echo e($p->sisaHari); ?> hari
                                                    <?php endif; ?>

                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>

                                <td class="px-4 py-3" data-col="col-kendaraan">
                                    <?php $__currentLoopData = $p->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div>
                                            • <?php echo e(optional($item->kendaraan)->merk); ?> -
                                            <?php echo e(optional($item->kendaraan)->nopol); ?>

                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>

                                <td class="px-4 py-3.5 text-center" data-col="col-status">
                                    <?php
                                        $sc = match($p->status) {
                                            'approved' => 'bg-green-100 text-green-700',
                                            'active'   => 'bg-blue-100 text-blue-700',
                                            'pending'  => 'bg-yellow-100 text-yellow-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            'expired'  => 'bg-gray-100 text-gray-600',
                                            default    => 'bg-gray-100 text-gray-600',
                                        };
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($sc); ?>">
                                        <?php echo e(strtoupper($p->status)); ?>

                                    </span>
                                </td>

                                <td class="px-4 py-3.5" data-col="col-penawaran">
                                    <div class="flex items-center justify-center gap-1.5 flex-wrap">

                                        

                                        
                                        <a href="<?php echo e(route('penawaran.print', $p->id)); ?>" target="_blank"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-purple-100 text-purple-700 hover:bg-purple-200 transition-colors">
                                            <i class="fa fa-print text-xs"></i> Print
                                        </a>

                                        <?php if(!in_array($p->status, ['approved', 'rejected', 'expired'])): ?>
                                            
                                            <button type="button"
                                                onclick="openApproveModal(<?php echo e($p->id); ?>, '<?php echo e($p->no_penawaran); ?>')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200 transition-colors">
                                                <i class="fa fa-check text-xs"></i> Approve
                                            </button>
                                            <form action="<?php echo e(route('penawaran.reject', $p->id)); ?>" method="POST"
                                                onsubmit="return confirm('⚠️ REJECT PENAWARAN?\n\nSemua rental booking dengan No Rental yang sama akan DIBATALKAN.\n\nLanjutkan?')" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors">
                                                    <i class="fa fa-times text-xs"></i> Reject
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400"><?php echo e(ucfirst($p->status)); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5" data-col="col-aksi">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button class="showBtn inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition-colors"
                                            data-id="<?php echo e($p->id); ?>">
                                            <i class="fa fa-eye text-xs"></i>
                                        </button>
                                        <button class="editBtn inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition-colors"
                                            data-id="<?php echo e($p->id); ?>">
                                            <i class="fa fa-edit text-xs"></i>
                                        </button>
                                        <form action="<?php echo e(route('penawaran.destroy', $p->id)); ?>" method="POST"
                                            onsubmit="return confirm('Hapus data?')" class="inline">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-600 hover:bg-red-200 transition-colors">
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
                                    Belum ada data penawaran
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
        <div class="py-3 border-t border-gray-100">
            <?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal41032d87daf360242eb88dbda6c75ed1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination','data' => ['paginator' => $penawarans]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($penawarans)]); ?>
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

    
    <div id="modalTambah" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-[95%] max-w-7xl max-h-[95vh] overflow-y-auto">
            <form id="formTambah" action="<?php echo e(route('penawaran.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="flex justify-between items-center border-b px-6 py-4">
                    <h2 class="text-lg font-bold">Tambah Penawaran</h2>
                    <button type="button" id="closeTambah" class="text-gray-500 hover:text-red-600">
                        <i class="fa fa-times text-xl"></i>
                    </button>
                </div>

                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="text-sm font-medium">Tanggal</label>
                            <input type="date" name="tanggal_penawaran" value="<?php echo e(date('Y-m-d')); ?>"
                                class="w-full border rounded-lg p-2 mt-1" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium">Dari Rental Booking <span class="text-xs text-red-500">(WAJIB)</span></label>
                            <select id="pilihNoRental" class="w-full border rounded-lg p-2 mt-1 bg-white" required>
                                <option value="">-- Pilih No Rental --</option>
                            </select>
                            <div class="bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mt-2">
                                <p class="text-xs text-amber-700">
                                    <i class="fa fa-exclamation-triangle mr-1"></i> <strong>PENTING:</strong> Penawaran HARUS dibuat dari Rental Booking yang sudah ada. 
                                    Buat Rental Booking terlebih dahulu di menu <a href="/admin/rental" class="underline font-semibold">Rental</a>, lalu pilih di sini.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
                        <div>
                            <label>Kepada <span class="text-red-500">*</span></label>
                            <input type="text" name="kepada" value="<?php echo e(old('kepada')); ?>"
                                placeholder="cth: PT. Maju Jaya Tbk."
                                class="w-full border rounded-lg p-2 mt-1" required>
                        </div>
                        <div>
                            <label>UP <span class="text-red-500">*</span></label>
                            <input type="text" name="up" value="<?php echo e(old('up')); ?>"
                                placeholder="cth: Bapak Budi Santoso"
                                class="w-full border rounded-lg p-2 mt-1" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label>Perihal <span class="text-red-500">*</span></label>
                        <input type="text" name="perihal" value="<?php echo e(old('perihal')); ?>"
                            placeholder="cth: Penawaran Jasa Sewa Kendaraan Operasional"
                            class="w-full border rounded-lg p-2 mt-1" required>
                    </div>

                    <hr class="my-6">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label>Staff <span class="text-red-500">*</span></label>
                            <select name="staff" class="w-full border rounded-lg p-2 mt-1" required>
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
                            <label>Nama Staff <span class="text-red-500">*</span></label>
                            <input type="text" name="name_staff"
                                placeholder="cth: Agus Pratama"
                                class="w-full border rounded-lg p-2 mt-1" required>
                        </div>
                    </div>

                    
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="text-sm font-medium">Gambar Tanda Tangan <span class="text-xs text-gray-400">(opsional)</span></label>
                            <input type="file" name="ttd_image" id="tambah_ttd_image" accept="image/*"
                                class="w-full border rounded-lg p-2 mt-1 text-sm"
                                onchange="previewTtd(this, 'tambah_ttd_preview')">
                            <div id="tambah_ttd_preview" class="mt-2 hidden">
                                <img src="" alt="Preview TTD" class="max-h-16 border rounded">
                            </div>
                        </div>
                        <div>
                            <label>Masa Penawaran <span class="text-red-500">*</span></label>
                            <div class="flex mt-1">
                                <input type="number" name="periode" placeholder="12"
                                    class="w-full border border-r-0 rounded-l-lg p-2" required min="1">
                                <select name="periode_satuan"
                                    class="border border-l-0 rounded-r-lg px-3 py-2 bg-gray-100 text-gray-700 focus:outline-none focus:ring-1 focus:ring-blue-400">
                                    <option value="bulan">Bulan</option>
                                    <option value="hari">Hari</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr class="my-6">

                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-bold">Kendaraan</h4>
                        <button type="button" id="btnTambahItem" class="bg-green-600 text-white px-4 py-2 rounded-lg">
                            <i class="fa fa-plus"></i> Tambah Kendaraan
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border p-2">No Rental</th>
                                    <th class="border p-2">Kendaraan</th>
                                    <th class="border p-2">Qty</th>
                                    <th class="border p-2">Tahun</th>
                                    <th class="border p-2">Rental Price</th>
                                    <th class="border p-2">Durasi</th>
                                    <th class="border p-2">Satuan</th>
                                    <th class="border p-2"></th>
                                </tr>
                            </thead>
                            <tbody id="itemContainer"></tbody>
                        </table>
                    </div>

                    <div class="mt-5 text-right">
                        <label class="font-semibold">Grand Total</label>
                        <input id="grandTotal" readonly class="border rounded-lg p-2 text-right font-bold w-64"
                            value="0">
                    </div>

                    <hr class="my-6">

                    
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <h4 class="font-bold text-gray-700">Ketentuan</h4>
                            <button type="button" onclick="resetKetentuanTambah()"
                                class="text-xs px-3 py-1.5 rounded-lg border border-gray-300 text-gray-500 hover:bg-gray-50">
                                <i class="fa fa-rotate-left"></i> Reset Default
                            </button>
                        </div>
                        <div class="text-xs text-gray-400 mb-2">
                            <i class="fa fa-info-circle"></i>
                            Baris baru = poin baru. Baris diawali <code class="bg-gray-100 px-1 rounded">-</code> = sub-item dari poin di atasnya.
                        </div>
                        <textarea
                            name="ketentuan_plain"
                            id="tambahKetentuanText"
                            placeholder="Tulis ketentuan di sini..."
                            class="w-full border rounded-lg p-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"
                            style="height:300px; resize:vertical; overflow-y:auto;"></textarea>
                    </div>

                </div>

                <div class="border-t px-6 py-4 flex justify-end gap-2">
                    <button type="button" id="closeTambah2" class="px-5 py-2 rounded-lg border">Batal</button>
                    <button class="bg-blue-600 text-white px-6 py-2 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    
    <div id="modalEdit" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-[95%] max-w-7xl max-h-[95vh] overflow-y-auto">
            <form id="formEdit" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="flex justify-between items-center border-b px-6 py-4">
                    <h2 class="text-lg font-bold">Edit Penawaran</h2>
                    <button type="button" id="closeEdit" class="text-gray-500 hover:text-red-600">
                        <i class="fa fa-times text-xl"></i>
                    </button>
                </div>

                <div class="p-6">

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label>Nomor Penawaran</label>
                            <input id="edit_no_penawaran" type="text" name="no_penawaran"
                                class="w-full border rounded-lg p-2 mt-1 bg-gray-50" readonly>
                        </div>
                        <div>
                            <label>Tanggal <span class="text-red-500">*</span></label>
                            <input id="edit_tanggal" type="date" name="tanggal_penawaran"
                                class="w-full border rounded-lg p-2 mt-1" required>
                        </div>

                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-5">
                        <div>
                            <label>Kepada <span class="text-red-500">*</span></label>
                            <input id="edit_kepada" type="text" name="kepada"
                                placeholder="cth: PT. Maju Jaya Tbk."
                                class="w-full border rounded-lg p-2 mt-1" required>
                        </div>
                        <div>
                            <label>UP <span class="text-red-500">*</span></label>
                            <input id="edit_up" type="text" name="up"
                                placeholder="cth: Bapak Budi Santoso"
                                class="w-full border rounded-lg p-2 mt-1" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label>Perihal <span class="text-red-500">*</span></label>
                        <input id="edit_perihal" type="text" name="perihal"
                            placeholder="cth: Penawaran Jasa Sewa Kendaraan Operasional"
                            class="w-full border rounded-lg p-2 mt-1" required>
                    </div>

                    <hr class="my-6">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label>Staff <span class="text-red-500">*</span></label>
                            <select id="edit_staff" name="staff" class="w-full border rounded-lg p-2 mt-1" required>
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
                            <label>Nama Staff <span class="text-red-500">*</span></label>
                            <input id="edit_name_staff" type="text" name="name_staff"
                                placeholder="cth: Agus Pratama"
                                class="w-full border rounded-lg p-2 mt-1" required>
                        </div>
                    </div>

                    
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="text-sm font-medium">Gambar Tanda Tangan <span class="text-xs text-gray-400">(opsional)</span></label>
                            <input type="file" name="ttd_image" id="edit_ttd_image" accept="image/*"
                                class="w-full border rounded-lg p-2 mt-1 text-sm"
                                onchange="previewTtd(this, 'edit_ttd_preview')">
                            <div id="edit_ttd_preview" class="mt-2">
                                <img id="edit_ttd_preview_img" src="" alt="TTD saat ini" class="max-h-16 border rounded hidden">
                                <p id="edit_ttd_preview_label" class="text-xs text-gray-400 mt-1 hidden">TTD tersimpan</p>
                            </div>
                        </div>
                        <div>
                            <label>Periode <span class="text-red-500">*</span></label>
                            <div class="flex mt-1">
                                <input id="edit_periode" type="number" name="periode"
                                    placeholder="cth: 12" required min="1"
                                    class="w-full border border-r-0 rounded-l-lg p-2">
                                <select id="edit_periode_satuan" name="periode_satuan"
                                    class="border border-l-0 rounded-r-lg px-3 py-2 bg-gray-100 text-gray-700 focus:outline-none focus:ring-1 focus:ring-blue-400">
                                    <option value="bulan">Bulan</option>
                                    <option value="hari">Hari</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr class="my-6">

                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-bold">Kendaraan</h4>
                        <button type="button" id="btnTambahItemEdit" class="bg-green-600 text-white px-4 py-2 rounded">
                            <i class="fa fa-plus"></i> Tambah
                        </button>
                    </div>

                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2">Kendaraan</th>
                                <th class="border p-2">Qty</th>
                                <th class="border p-2">Tahun</th>
                                <th class="border p-2">Harga</th>
                                <th class="border p-2">Durasi</th>
                                <th class="border p-2">Satuan</th>
                                <th class="border p-2"></th>
                            </tr>
                        </thead>
                        <tbody id="editItemContainer"></tbody>
                    </table>

                    <div class="mt-5 text-right">
                        <label class="font-semibold">Grand Total</label>
                        <input id="editGrandTotal" readonly class="border rounded-lg p-2 w-64 text-right font-bold">
                    </div>

                    <hr class="my-6">

                    
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <h4 class="font-bold text-gray-700">Ketentuan</h4>
                            <button type="button" onclick="resetKetentuanEdit()"
                                class="text-xs px-3 py-1.5 rounded-lg border border-gray-300 text-gray-500 hover:bg-gray-50">
                                <i class="fa fa-rotate-left"></i> Reset Default
                            </button>
                        </div>
                        <div class="text-xs text-gray-400 mb-2">
                            <i class="fa fa-info-circle"></i>
                            Baris baru = poin baru. Baris diawali <code class="bg-gray-100 px-1 rounded">-</code> = sub-item dari poin di atasnya.
                        </div>
                        <textarea
                            name="ketentuan_plain"
                            id="editKetentuanText"
                            placeholder="Tulis ketentuan di sini..."
                            class="w-full border rounded-lg p-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400"
                            style="height:300px; resize:vertical; overflow-y:auto;"></textarea>
                    </div>

                </div>

                <div class="border-t p-5 flex justify-end gap-2">
                    <button type="button" id="closeEdit2" class="border px-5 py-2 rounded">Batal</button>
                    <button class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>

    
    <div id="modalShow" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-[95%] max-w-7xl max-h-[95vh] overflow-y-auto">

            <div class="flex justify-between items-center border-b px-6 py-4">
                <h2 class="text-lg font-bold">Detail Penawaran</h2>
                <button type="button" id="closeShow" class="text-gray-500 hover:text-red-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>

            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nomor Penawaran</label>
                        <p id="show_no_penawaran" class="font-semibold text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Tanggal</label>
                        <p id="show_tanggal" class="font-semibold text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <p id="show_status" class="font-semibold text-gray-800 mt-1">-</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Kepada</label>
                        <p id="show_kepada" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">UP</label>
                        <p id="show_up" class="text-gray-800 mt-1">-</p>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="text-sm font-medium text-gray-500">Perihal</label>
                    <p id="show_perihal" class="text-gray-800 mt-1">-</p>
                </div>

                <hr class="my-6">

                
                <div class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Customer</label>
                        <p id="show_customer" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">No KTP</label>
                        <p id="show_no_ktp" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Contact Person</label>
                        <p id="show_contact" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email</label>
                        <p id="show_email" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Alamat</label>
                        <p id="show_alamat" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Jenis Pelanggan</label>
                        <p id="show_jenis_pelanggan" class="text-gray-800 mt-1">-</p>
                    </div>
                </div>

                <hr class="my-6">

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Pengirim</label>
                        <p id="show_pengirim" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Staff</label>
                        <p id="show_staff" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nama Staff</label>
                        <p id="show_name_staff" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Direktur</label>
                        <p id="show_direktur" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nama Direktur</label>
                        <p id="show_name_direktur" class="text-gray-800 mt-1">-</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Periode</label>
                        <p id="show_periode" class="text-gray-800 mt-1">-</p>
                    </div>
                </div>

                <hr class="my-6">
                </div>
                

                <h4 class="font-bold mb-3">Kendaraan</h4>

                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2 text-left">Kendaraan</th>
                                <th class="border p-2">Qty</th>
                                <th class="border p-2">Tahun</th>
                                <th class="border p-2 text-right">Harga</th>
                                <th class="border p-2">Durasi</th>
                                <th class="border p-2">Satuan</th>
                                <th class="border p-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="showItemContainer"></tbody>
                    </table>
                </div>

                <div class="mt-5 text-right">
                    <label class="font-semibold">Grand Total</label>
                    <input id="showGrandTotal" readonly class="border rounded-lg p-2 w-64 text-right font-bold bg-gray-50"
                        value="0">
                </div>

                
                <div id="show_file_penawaran_wrap" class="mt-6 pt-5 border-t border-gray-100 hidden">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">File Penawaran</p>
                    <div id="show_file_penawaran_link"></div>
                </div>

            </div>

            <div class="border-t p-5 flex justify-end">
    <button
        type="button"
        id="closeShow2"
        class="border border-red-600 bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded transition">
        Tutup
    </button>
</div>
        </div>
    </div>

    
    <template id="itemTemplate">
        <tr>
            <td class="border p-2">
                <input type="text" name="no_rental_display[]" class="no-rental-display w-full border rounded p-2 bg-gray-100 text-gray-500 text-xs" placeholder="—" readonly>
                <input type="hidden" name="rental_id[]" class="rental-id" value="">
            </td>
            <td class="border p-2">
                <select name="kendaraan_id[]" class="kendaraan w-full border rounded p-2" required
                    onchange="onTambahKendaraanChange(this)">
                    <option value="">Pilih Kendaraan</option>
                    <?php $__currentLoopData = $kendaraans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k->id); ?>"
                            data-tahun="<?php echo e($k->tahun_pembuatan ?? ''); ?>"
                            data-harga="<?php echo e((int)($k->harga_sewa_per_hari ?? 0)); ?>">
                            <?php echo e($k->merk); ?> - <?php echo e($k->nopol); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </td>
            <td class="border p-2">
                <input type="number" name="qty[]" value="1" min="1"
                    class="qty w-full border rounded p-2 bg-gray-50" readonly>
            </td>
            <td class="border p-2">
                <input type="number" name="tahun_unit[]" value="" placeholder="—" min="1900" max="2100"
                    class="tahun-unit w-full border rounded p-2 bg-gray-50" readonly>
            </td>
            <td class="border p-2">
                <input type="number" name="price[]" value="0"
                    class="price w-full border rounded p-2"
                    oninput="hitungTotal()">
            </td>
            <td class="border p-2">
                <input type="number" name="durasi[]" value="1" min="1"
                    class="durasi w-full border rounded p-2 bg-gray-50" readonly
                    oninput="onTambahDurasiChange(this)">
            </td>
            <td class="border p-2">
                <select name="satuan_durasi[]" class="satuan w-full border rounded p-2"
                    onchange="onTambahSatuanChange(this)">
                    <option value="Hari">Hari</option>
                    <option value="Bulan" selected>Bulan</option>
                    <option value="Tahun">Tahun</option>
                </select>
            </td>
            <td class="border p-2 text-center">
                <button type="button" class="hapusItem bg-red-600 text-white px-3 py-1 rounded"
                    onclick="refreshAllSelects(document.getElementById('itemContainer'))">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>
    </template>

    <?php $__env->startPush('scripts'); ?>
        <script>
        // ========================================
        // CHART INITIALIZATION — PENAWARAN
        // ========================================
        const penawaranChartManager = new ChartManager();

        document.addEventListener('DOMContentLoaded', function () {
            // Init chart saat pertama kali halaman dibuka
            initPenawaranCharts({ filter_type: 'year' });

            document.addEventListener('chartFilterChange', function (e) {
                if (e.detail.filterId === 'penawaranChartFilter') {
                    const filters = {
                        filter_type: e.detail.filterType,
                        start_date:  e.detail.startDate,
                        end_date:    e.detail.endDate,
                    };
                    if (e.detail.specificYear) filters.specific_year = e.detail.specificYear;
                    if (!penawaranChartManager.hasChart('penawaranBarChart')) {
                        initPenawaranCharts(filters);
                    } else {
                        updatePenawaranCharts(filters);
                    }
                }
            });
        });

        async function initPenawaranCharts(filters) {
            try {
                await penawaranChartManager.initChartsFromAPI('penawaran', {
                    pie:  'penawaranPieChart',
                    bar:  'penawaranBarChart',
                    line: 'penawaranLineChart',
                }, filters, { accentLine: true });
            } catch (error) {
                console.error('Error loading penawaran charts:', error);
            }
        }

        async function updatePenawaranCharts(filters) {
            try {
                const isScrollable = filters.filter_type === 'custom';
                await penawaranChartManager.updateChartsFromAPI('penawaran', {
                    pie:  'penawaranPieChart',
                    bar:  'penawaranBarChart',
                    line: 'penawaranLineChart',
                }, filters, { scrollable: isScrollable, accentLine: true }, { scrollable: isScrollable });
            } catch (error) {
                console.error('Error updating penawaran charts:', error);
            }
        }
        </script>

        <script>

            // ========================= TTD IMAGE PREVIEW =========================
            function previewTtd(input, previewDivId) {
                const div = document.getElementById(previewDivId);
                if (!div) return;
                const img = div.querySelector('img');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (img) {
                            img.src = e.target.result;
                            img.classList.remove('hidden');
                        } else {
                            div.innerHTML = `<img src="${e.target.result}" alt="Preview TTD" class="max-h-16 border rounded">`;
                        }
                        div.classList.remove('hidden');
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }
            // ========================= END TTD IMAGE PREVIEW =========================

            // ========================= KETENTUAN HELPERS (textarea) =========================
            const DEFAULT_KETENTUAN = [
                { teks: 'Harga sewa termasuk PPN 11%, diluar BBM, Tol dan Parkir', sub: [] },
                { teks: 'TOP (Term of payment) min. 2 minggu setelah pengiriman kendaraan dan invoice diterima', sub: [] },
                { teks: 'Pembatalan kontrak di kenakan penalty sebesar 25% dari sisa nilai kontrak sewa kendaraan', sub: [] },
                { teks: 'Klaim own risk untuk kerusakan kendaraan sebesar Rp. 350.000,- / kejadian', sub: [] },
                { teks: 'Klaim own risk untuk kehilangan kendaraan sebesar 10% dari nilai pertanggungan', sub: [] },
                { teks: 'Harga penawaran ini berlaku selama 2 (dua) minggu sejak tanggal penawaran', sub: [] },
                { teks: 'Pengiriman Kendaraan 4 (Empat) minggu setelah PO / SPK diterima', sub: [] },
                { teks: 'Harga sudah termasuk :', sub: [
                    'Perawatan kendaraan (Maintenance, Sparepart, & Penggantian ban bisa dilakukan di tahun ke-3)',
                    'Asuransi All Risk (TJH max. 10 jt)',
                    'Kendaraan pengganti sementara',
                    'Perpanjangan STNK dan KIR',
                ]},
            ];

            /**
             * Konversi array [{teks, sub[]}] ke string multi-baris untuk textarea.
             * Sub-item diawali "- ".
             */
            function ketentuanToText(items) {
                if (!Array.isArray(items)) return '';
                const lines = [];
                items.forEach(item => {
                    const teks = (typeof item === 'string') ? item : (item.teks ?? '');
                    const sub  = (typeof item === 'string') ? [] : (item.sub ?? []);
                    if (teks) lines.push(teks);
                    sub.forEach(s => { if (s) lines.push('- ' + s); });
                });
                return lines.join('\n');
            }

            /**
             * Isi textarea dengan data ketentuan (array).
             */
            function renderKetentuanToTextarea(textareaId, items) {
                const el = document.getElementById(textareaId);
                if (el) el.value = ketentuanToText(items);
            }

            function resetKetentuanTambah() { renderKetentuanToTextarea('tambahKetentuanText', DEFAULT_KETENTUAN); }
            function resetKetentuanEdit()   { renderKetentuanToTextarea('editKetentuanText',   DEFAULT_KETENTUAN); }
            // ========================= END KETENTUAN HELPERS =========================

            function toggleColDropdown() {
        document.getElementById('colDropdown').classList.toggle('hidden');
    }

    // Tutup dropdown kalau klik di luar area
    document.addEventListener('click', function(e) {
        const wrap = document.getElementById('colToggleWrap');
        if (wrap && !wrap.contains(e.target)) {
            document.getElementById('colDropdown').classList.add('hidden');
        }
    });

    // Toggle kolom (Hide/Show TH dan TD) berdasarkan data-col attribute
    function toggleColumn(colId, show) {
        document.querySelectorAll(`[data-col="${colId}"]`).forEach(el => {
            el.style.display = show ? '' : 'none';
        });
    }
            const kendaraanOptions = <?php echo json_encode($kendaraanJson, 15, 512) ?>;

            function buildKendaraanSelect(selectedId = '', excludeIds = [], excludeMerks = []) {
                let opts = '<option value="">Pilih Kendaraan</option>';
                kendaraanOptions.forEach(k => {
                    // Disable jika: id-nya sama dengan yang sudah dipilih di baris lain,
                    // ATAU merk-nya sama dengan merk yang sudah dipilih di baris lain
                    // (kecuali kalau ini adalah pilihan saat ini / selectedId)
                    const isSelf    = String(k.id) === String(selectedId);
                    const idUsed    = excludeIds.includes(String(k.id)) && !isSelf;
                    const merkUsed  = excludeMerks.includes(k.merk) && !isSelf;
                    const disabled  = idUsed || merkUsed;
                    opts += `<option value="${k.id}" data-tahun="${k.tahun}" data-harga="${k.harga}" ${isSelf ? 'selected' : ''} ${disabled ? 'disabled' : ''}>${k.nama}</option>`;
                });
                return opts;
            }

            // Hitung multiplier durasi → hari
            function getMultiplier(satuan, durasi) {
                const d = Number(durasi) || 0;
                if (satuan === 'Hari')  return d;
                if (satuan === 'Bulan') return d * 30;
                if (satuan === 'Tahun') return d * 365;
                return d;
            }

            // ✅ Kalkulasi harga TANPA dikali durasi (harga per satuan saja)
            function kalkulasiHarga(kendaraanId, durasi, satuan) {
                const kend = kendaraanOptions.find(k => String(k.id) === String(kendaraanId));
                if (!kend) return 0;

                const hargaPerHari = parseInt(kend.harga) || 0;
                const hargaPerBulan = parseInt(kend.harga_bulan) || 0; // dari field harga_sewa_per_jam (typo, sebenarnya per bulan)

                // ✅ Return harga per satuan, TIDAK dikali durasi
                switch(satuan) {
                    case 'Hari':
                        return hargaPerHari; // harga per hari
                    case 'Bulan':
                        return hargaPerBulan; // harga per bulan
                    case 'Tahun':
                        return hargaPerBulan * 12; // harga per tahun = harga bulan × 12
                    default:
                        return hargaPerBulan;
                }
            }

            // Kumpulkan semua kendaraan_id yang sudah dipakai di container (kecuali baris exceptRow)
            function getUsedIds(container, exceptRow = null) {
                const ids = [];
                container.querySelectorAll('tr').forEach(row => {
                    if (row === exceptRow) return;
                    const sel = row.querySelector('.kendaraan');
                    if (sel && sel.value) ids.push(String(sel.value));
                });
                return ids;
            }

            // Kumpulkan semua merk kendaraan yang sudah dipakai di container (kecuali baris exceptRow)
            function getUsedMerks(container, exceptRow = null) {
                const merks = [];
                container.querySelectorAll('tr').forEach(row => {
                    if (row === exceptRow) return;
                    const sel = row.querySelector('.kendaraan');
                    if (sel && sel.value) {
                        const found = kendaraanOptions.find(k => String(k.id) === String(sel.value));
                        if (found && found.merk) merks.push(found.merk);
                    }
                });
                return merks;
            }

            // Refresh semua select di container agar opsi duplikat (id & merk) di-disable
            function refreshAllSelects(container) {
                container.querySelectorAll('tr').forEach(row => {
                    const sel = row.querySelector('.kendaraan');
                    if (!sel) return;
                    const used      = getUsedIds(container, row);
                    const usedMerks = getUsedMerks(container, row);
                    const currentVal = sel.value;
                    sel.innerHTML = buildKendaraanSelect(currentVal, used, usedMerks);
                });
            }

            function buildSatuanSelect(selected = '') {
                return ['Hari', 'Bulan', 'Tahun'].map(s =>
                    `<option value="${s}" ${s === selected ? 'selected' : ''}>${s}</option>`
                ).join('');
            }

            function buildTahunSelect(selected = '') {
                const currentYear = new Date().getFullYear();
                let opts = '<option value="">-- Pilih Tahun --</option>';
                for (let y = currentYear; y >= 1980; y--) {
                    opts += `<option value="${y}" ${String(y) === String(selected) ? 'selected' : ''}>${y}</option>`;
                }
                return opts;
            }

            function buildEditRow(item = {}) {
                const kend = kendaraanOptions.find(k => String(k.id) === String(item.kendaraan_id ?? ''));
                const tahun = kend ? kend.tahun : (item.tahun_unit ?? '');
                const satuan = item.satuan_durasi ?? 'Bulan';
                const durasi = item.durasi ?? 1;
                // ✅ CHANGED: Use item.price directly (from penawaran item), not calculated
                const harga = item.price ?? 0;
                // ✅ FIX: Preserve rental_id from item
                const rentalId = item.rental_id ?? '';
                return `
            <tr>
                <td class="border p-2">
                    <select name="kendaraan_id[]" class="kendaraan w-full border rounded p-2" required onchange="onEditKendaraanChange(this)">
                        ${buildKendaraanSelect(item.kendaraan_id ?? '', [], [])}
                    </select>
                    <input type="hidden" name="rental_id[]" class="rental-id" value="${rentalId}">
                </td>
                <td class="border p-2">
                    <input type="number" name="qty[]" value="1" min="1" class="qty w-full border rounded p-2 bg-gray-50" readonly>
                </td>
                <td class="border p-2">
                    <input type="number" name="tahun_unit[]" value="${tahun}" min="1900" max="2100" class="tahun-unit w-full border rounded p-2 bg-gray-50" readonly>
                </td>
                <td class="border p-2">
                    <input type="number" name="price[]" value="${harga}" class="price w-full border rounded p-2" oninput="hitungEditTotal()">
                </td>
                <td class="border p-2">
                    <input type="number" name="durasi[]" value="${durasi}" min="1" class="durasi w-full border rounded p-2" oninput="onEditDurasiChange(this)">
                </td>
                <td class="border p-2">
                    <select name="satuan_durasi[]" class="satuan w-full border rounded p-2" onchange="onEditSatuanChange(this)">
                        ${buildSatuanSelect(satuan)}
                    </select>
                </td>
                <td class="border p-2 text-center">
                    <button type="button" class="hapusEdit bg-red-600 text-white px-3 py-1 rounded" onclick="refreshAllSelects(document.getElementById('editItemContainer'))">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
            }

            function onEditKendaraanChange(sel) {
                const row = sel.closest('tr');
                const container = document.getElementById('editItemContainer');
                const kend = kendaraanOptions.find(k => String(k.id) === sel.value);
                row.querySelector('.tahun-unit').value = kend ? kend.tahun : '';
                updateRowPrice(row);
                refreshAllSelects(container);
                hitungEditTotal();
            }

            function onEditDurasiChange(input) {
                const row = input.closest('tr');
                updateRowPrice(row);
                hitungEditTotal();
            }

            function onEditSatuanChange(sel) {
                const row = sel.closest('tr');
                updateRowPrice(row);
                hitungEditTotal();
            }

            function updateRowPrice(row) {
                const kendaraanId = row.querySelector('.kendaraan')?.value;
                const durasi  = row.querySelector('.durasi')?.value  || 1;
                const satuan  = row.querySelector('.satuan')?.value  || 'Hari';
                const price   = kalkulasiHarga(kendaraanId, durasi, satuan);
                const priceEl = row.querySelector('.price');
                if (priceEl) priceEl.value = price;
            }

            // ---- MODAL TAMBAH ----
            const modalTambah = document.getElementById('modalTambah');
            const itemContainer = document.getElementById('itemContainer');
            const template = document.getElementById('itemTemplate');

            document.getElementById('btnTambah').onclick = () => {
                modalTambah.classList.remove('hidden');
                modalTambah.classList.add('flex');
                // Init ketentuan default jika textarea masih kosong
                const kTextarea = document.getElementById('tambahKetentuanText');
                if (kTextarea && kTextarea.value.trim() === '') {
                    renderKetentuanToTextarea('tambahKetentuanText', DEFAULT_KETENTUAN);
                }
            };

            function closeTambah() {
                modalTambah.classList.add('hidden');
                modalTambah.classList.remove('flex');
            }
            document.getElementById('closeTambah').onclick = closeTambah;
            document.getElementById('closeTambah2').onclick = closeTambah;
            modalTambah.addEventListener('click', e => {
                if (e.target === modalTambah) closeTambah();
            });

            // Auto-reopen modal tambah on validation error
            <?php if($errors->any() && !session('success')): ?>
            document.addEventListener('DOMContentLoaded', function() {
                modalTambah.classList.remove('hidden');
                modalTambah.classList.add('flex');
            });
            <?php endif; ?>

            function tambahBaris() {
                itemContainer.appendChild(template.content.cloneNode(true));
                // Refresh disabled options setelah baris baru ditambahkan
                refreshAllSelects(itemContainer);
                hitungTotal();
            }
            document.getElementById('btnTambahItem').onclick = tambahBaris;

            // Tambah baris dari rental booking
            function tambahBarisFromRental(rental) {
                console.log('tambahBarisFromRental START:', rental);
                
                const newRow = template.content.cloneNode(true).querySelector('tr');
                console.log('Row cloned:', newRow);
                
                // Set no rental
                newRow.querySelector('.no-rental-display').value = rental.no_rental;
                newRow.querySelector('.rental-id').value = rental.id;
                
                // Set kendaraan (pilih option yang sesuai)
                const kendaraanSelect = newRow.querySelector('.kendaraan');
                kendaraanSelect.value = rental.kendaraan_id;
                console.log('Kendaraan set:', rental.kendaraan_id);
                
                // ✅ VISUAL ONLY: Disable select tapi tetap kirim value via CSS pointer-events
                kendaraanSelect.classList.add('bg-gray-50', 'cursor-not-allowed', 'pointer-events-none');
                kendaraanSelect.style.pointerEvents = 'none';
                
                // ✅ AMBIL TAHUN DARI DATA KENDARAAN (bukan dari rental)
                const kend = kendaraanOptions.find(k => String(k.id) === String(rental.kendaraan_id));
                if (kend) {
                    newRow.querySelector('.tahun-unit').value = kend.tahun || '';
                    console.log('Tahun set:', kend.tahun);
                } else {
                    newRow.querySelector('.tahun-unit').value = '';
                    console.log('Kendaraan not found in options!', rental.kendaraan_id);
                }
                
                // Set durasi sesuai dari rental
                const durasiInput = newRow.querySelector('.durasi');
                const satuanSelect = newRow.querySelector('.satuan');
                
                // ✅ AMBIL DURASI & SATUAN DARI RENTAL
                if (rental.durasi_tahun && parseInt(rental.durasi_tahun) > 0) {
                    durasiInput.value = rental.durasi_tahun;
                    satuanSelect.value = 'Tahun';
                } else if (rental.durasi_bulan && parseInt(rental.durasi_bulan) > 0) {
                    durasiInput.value = rental.durasi_bulan;
                    satuanSelect.value = 'Bulan';
                } else if (rental.durasi_hari && parseInt(rental.durasi_hari) > 0) {
                    durasiInput.value = rental.durasi_hari;
                    satuanSelect.value = 'Hari';
                } else {
                    durasiInput.value = 1;
                    satuanSelect.value = 'Bulan';
                }
                
                console.log('Durasi set:', durasiInput.value, satuanSelect.value);
                
                // ✅ VISUAL ONLY: Disable satuan select tapi tetap kirim value
                satuanSelect.classList.add('cursor-not-allowed', 'pointer-events-none');
                satuanSelect.style.pointerEvents = 'none';
                
                // ✅ NEW: Set harga dari rental.biaya_perkendaraan (editable)
                const priceInput = newRow.querySelector('.price');
                priceInput.value = rental.biaya_perkendaraan || 0;
                priceInput.classList.remove('bg-gray-50'); // Make editable
                priceInput.removeAttribute('readonly');
                console.log('Price set from rental.biaya_perkendaraan:', rental.biaya_perkendaraan);
                
                console.log('Before append - container children:', itemContainer.children.length);
                
                // Append row
                itemContainer.appendChild(newRow);
                
                console.log('After append - container children:', itemContainer.children.length);
                
                // Refresh dan hitung total
                refreshAllSelects(itemContainer);
                hitungTotal();
                
                console.log('tambahBarisFromRental END');
            }

            // Tambah modal: kendaraan change → auto-fill tahun & harga
            function onTambahKendaraanChange(sel) {
                const row = sel.closest('tr');
                const kend = kendaraanOptions.find(k => String(k.id) === String(sel.value));
                row.querySelector('.tahun-unit').value = kend ? kend.tahun : '';
                updateTambahRowPrice(row);
                refreshAllSelects(itemContainer);
                hitungTotal();
            }

            function onTambahDurasiChange(input) {
                const row = input.closest('tr');
                updateTambahRowPrice(row);
                hitungTotal();
            }

            function onTambahSatuanChange(sel) {
                const row = sel.closest('tr');
                updateTambahRowPrice(row);
                hitungTotal();
            }

            function updateTambahRowPrice(row) {
                const kendaraanId = row.querySelector('.kendaraan')?.value;
                const durasi  = row.querySelector('.durasi')?.value  || 1;
                const satuan  = row.querySelector('.satuan')?.value  || 'Bulan';
                const price   = kalkulasiHarga(kendaraanId, durasi, satuan);
                const priceEl = row.querySelector('.price');
                if (priceEl) priceEl.value = price;
            }

            itemContainer.addEventListener('click', function(e) {
                if (e.target.closest('.hapusItem')) {
                    e.target.closest('tr').remove();
                    refreshAllSelects(itemContainer);
                    hitungTotal();
                }
            });

            function hitungTotal() {
                let grandTotal = 0;
                document.querySelectorAll('#itemContainer tr').forEach(row => {
                    const qty = Number(row.querySelector('.qty')?.value ?? 1);
                    const price = Number(row.querySelector('.price')?.value ?? 0);
                    const durasi = Number(row.querySelector('.durasi')?.value ?? 1);
                    
                    // Grand Total = qty × price × durasi
                    grandTotal += (qty * price * durasi);
                });
                document.getElementById('grandTotal').value = grandTotal.toLocaleString('id-ID');
            }

            tambahBaris();
            // Initial refresh after first auto-added row
            refreshAllSelects(itemContainer);

            // Validasi: semua select kendaraan wajib dipilih sebelum submit
            function validateKendaraanItems(containerSelector, formEl) {
                if (!formEl) return true;
                formEl.addEventListener('submit', function(e) {
                    const selects = document.querySelectorAll(containerSelector + ' .kendaraan');
                    let hasEmpty = false;
                    selects.forEach(function(sel) {
                        if (!sel.value) {
                            sel.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                            hasEmpty = true;
                        } else {
                            sel.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                        }
                    });
                    if (hasEmpty) {
                        e.preventDefault();
                        alert('Pilih kendaraan untuk semua baris item terlebih dahulu.');
                    }
                });
            }
            validateKendaraanItems('#itemContainer', document.getElementById('formTambah'));
            validateKendaraanItems('#editItemContainer', document.getElementById('formEdit'));

            // Validasi manual form TAMBAH dengan highlight merah + alert
            document.getElementById('formTambah').addEventListener('submit', function(e) {
                const checks = [
                    { name: 'tanggal_penawaran', label: 'Tanggal' },
                    { name: 'kepada',            label: 'Kepada' },
                    { name: 'up',                label: 'UP' },
                    { name: 'perihal',           label: 'Perihal' },
                    { name: 'staff',             label: 'Staff' },
                    { name: 'name_staff',        label: 'Nama Staff' },
                    { name: 'periode',           label: 'Masa Penawaran' },
                ];
                let invalid = [];
                checks.forEach(function(c) {
                    const el = this.querySelector('[name="' + c.name + '"]');
                    if (!el) return;
                    if (!el.value.trim()) {
                        el.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                        invalid.push(c.label);
                    } else {
                        el.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                    }
                }, this);
                if (invalid.length > 0) {
                    e.preventDefault();
                    alert('Field berikut wajib diisi:\n• ' + invalid.join('\n• '));
                }
            });

            // ---- MODAL EDIT ----
            const modalEdit = document.getElementById('modalEdit');
            const formEdit = document.getElementById('formEdit');
            const editItemContainer = document.getElementById('editItemContainer');

            function closeEdit() {
                modalEdit.classList.add('hidden');
                modalEdit.classList.remove('flex');
            }
            document.getElementById('closeEdit').onclick = closeEdit;
            document.getElementById('closeEdit2').onclick = closeEdit;
            modalEdit.addEventListener('click', e => {
                if (e.target === modalEdit) closeEdit();
            });

            // Validasi manual form edit dengan highlight merah + alert
            formEdit.addEventListener('submit', function(e) {
                const checks = [
                    { id: 'edit_tanggal',       label: 'Tanggal' },
                    { id: 'edit_kepada',         label: 'Kepada' },
                    { id: 'edit_up',             label: 'UP' },
                    { id: 'edit_perihal',        label: 'Perihal' },
                    { id: 'edit_staff',          label: 'Staff' },
                    { id: 'edit_name_staff',     label: 'Nama Staff' },
                    { id: 'edit_periode',        label: 'Masa Penawaran' },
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

            // Reset border merah saat user mulai mengetik
            ['edit_tanggal','edit_kepada','edit_up','edit_perihal','edit_staff','edit_name_staff','edit_periode'].forEach(function(id) {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('input', function() {
                        this.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                    });
                    el.addEventListener('change', function() {
                        this.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                    });
                }
            });

            document.querySelectorAll('.editBtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    fetch("<?php echo e(url('admin/penawaran')); ?>/" + id + "/edit")
                        .then(res => res.json())
                        .then(data => {
                            modalEdit.classList.remove('hidden');
                            modalEdit.classList.add('flex');
                            formEdit.action = "<?php echo e(url('admin/penawaran')); ?>/" + id;

                            document.getElementById('edit_no_penawaran').value = data.no_penawaran ?? '';
                            document.getElementById('edit_tanggal').value = data.tanggal_penawaran ?? '';
                            document.getElementById('edit_kepada').value = data.kepada ?? '';
                            document.getElementById('edit_up').value = data.up ?? '';
                            document.getElementById('edit_perihal').value = data.perihal ?? '';
                            document.getElementById('edit_staff').value = data.staff ?? '';
                            document.getElementById('edit_name_staff').value = data.name_staff ?? '';
                            document.getElementById('edit_periode').value = data.periode ?? '';
                            document.getElementById('edit_periode_satuan').value = data.periode_satuan ?? 'bulan';

                            // Tampilkan preview TTD yang sudah tersimpan
                            const previewImg   = document.getElementById('edit_ttd_preview_img');
                            const previewLabel = document.getElementById('edit_ttd_preview_label');
                            if (data.ttd_image) {
                                previewImg.src = '/' + data.ttd_image;
                                previewImg.classList.remove('hidden');
                                previewLabel.classList.remove('hidden');
                            } else {
                                previewImg.src = '';
                                previewImg.classList.add('hidden');
                                previewLabel.classList.add('hidden');
                            }

                            loadEditItems(data.items ?? []);

                            // Load ketentuan ke textarea — pakai default jika kosong di DB
                            const ketentuanData = (data.ketentuan && data.ketentuan.length)
                                ? data.ketentuan
                                : DEFAULT_KETENTUAN;
                            renderKetentuanToTextarea('editKetentuanText', ketentuanData);
                        })
                        .catch(err => console.error('Gagal fetch data:', err));
                });
            });

            function loadEditItems(items) {
                editItemContainer.innerHTML = '';
                const rows = items.length ? items : [{}];
                rows.forEach(item => {
                    editItemContainer.innerHTML += buildEditRow(item);
                });
                // Setelah semua baris dimuat, refresh disabled state berdasarkan merk
                refreshAllSelects(editItemContainer);
                hitungEditTotal();
            }

            document.getElementById('btnTambahItemEdit').onclick = function() {
                editItemContainer.innerHTML += buildEditRow();
                refreshAllSelects(editItemContainer);
            };

            editItemContainer.addEventListener('click', function(e) {
                if (e.target.closest('.hapusEdit')) {
                    e.target.closest('tr').remove();
                    refreshAllSelects(editItemContainer);
                    hitungEditTotal();
                }
            });

            function hitungEditTotal() {
                let grandTotal = 0;
                document.querySelectorAll('#editItemContainer tr').forEach(row => {
                    const qty = Number(row.querySelector('.qty')?.value ?? 1);
                    const price = Number(row.querySelector('.price')?.value ?? 0);
                    const durasi = Number(row.querySelector('.durasi')?.value ?? 1);
                    
                    // Grand Total = qty × price × durasi
                    grandTotal += (qty * price * durasi);
                });
                document.getElementById('editGrandTotal').value = grandTotal.toLocaleString('id-ID');
            }

            // ---- MODAL SHOW ----
            const modalShow = document.getElementById('modalShow');
            const showItemContainer = document.getElementById('showItemContainer');

            function closeShow() {
                modalShow.classList.add('hidden');
                modalShow.classList.remove('flex');
            }
            document.getElementById('closeShow').onclick = closeShow;
            document.getElementById('closeShow2').onclick = closeShow;
            modalShow.addEventListener('click', e => {
                if (e.target === modalShow) closeShow();
            });

            function formatRupiah(angka) {
                return 'Rp ' + Number(angka ?? 0).toLocaleString('id-ID');
            }

            function getKendaraanName(id) {
                const found = kendaraanOptions.find(k => k.id == id);
                return found ? found.nama : '-';
            }

            function formatTanggal(tgl) {
                if (!tgl) return '-';
                const d = new Date(tgl);
                if (isNaN(d)) return tgl;
                return d.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
            }

            document.querySelectorAll('.showBtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    fetch("<?php echo e(url('admin/penawaran')); ?>/" + id + "/edit")
                        .then(res => res.json())
                        .then(data => {
                            modalShow.classList.remove('hidden');
                            modalShow.classList.add('flex');

                            document.getElementById('show_no_penawaran').textContent = data.no_penawaran ??
                                '-';
                            document.getElementById('show_tanggal').textContent = formatTanggal(data
                                .tanggal_penawaran);
                            document.getElementById('show_status').textContent = (data.status ?? '-')
                                .toString().toUpperCase();
                            document.getElementById('show_kepada').textContent = data.kepada ?? '-';
                            document.getElementById('show_up').textContent = data.up ?? '-';
                            document.getElementById('show_perihal').textContent = data.perihal ?? '-';
                            document.getElementById('show_customer').textContent = data.customer_name ??
                            '-';
                            document.getElementById('show_no_ktp').textContent = data.no_ktp ?? '-';
                            document.getElementById('show_contact').textContent = data.contact_person ??
                            '-';
                            document.getElementById('show_email').textContent = data.email_person ?? '-';
                            document.getElementById('show_alamat').textContent = data.alamat ?? '-';
                            document.getElementById('show_jenis_pelanggan').textContent = data.jenis_pelanggan ??
                                '-';
                            document.getElementById('show_pengirim').textContent = data.pengirim ?? '-';
                            document.getElementById('show_staff').textContent = data.staff ?? '-';
                            document.getElementById('show_name_staff').textContent = data.name_staff ?? '-';
                            document.getElementById('show_direktur').textContent = data.direktur ?? '-';
                            document.getElementById('show_name_direktur').textContent = data
                                .name_direktur ?? '-';
                            document.getElementById('show_periode').textContent = (data.periode ?? '-') +
                                ' Bulan';

                            loadShowItems(data.items ?? []);

                            // File penawaran — tampilkan hanya jika ada file
                            const fileWrap = document.getElementById('show_file_penawaran_wrap');
                            const fileLink = document.getElementById('show_file_penawaran_link');
                            if (data.file_penawaran) {
                                // Strip timestamp prefix dari nama file untuk tampilkan nama asli
                                const parts = data.file_penawaran.split('/');
                                const raw   = parts[parts.length - 1];
                                // Format: 1234567890_signed_NoPenawaran.pdf  atau  draft_NoPenawaran.pdf
                                const idx   = raw.indexOf('_');
                                const fname = (idx !== -1 && /^\d+_/.test(raw)) ? raw.substring(idx + 1) : raw;
                                const isApproved = data.status === 'approved';
                                const colorClass = isApproved
                                    ? 'bg-green-50 text-green-700 border-green-200'
                                    : 'bg-blue-50 text-blue-700 border-blue-200';
                                const label = isApproved ? 'File Penawaran (Signed)' : 'Draft Penawaran';
                                fileLink.innerHTML = `
                                    <p class="text-xs text-gray-400 mb-1">${label}</p>
                                    <a href="/${data.file_penawaran}" target="_blank"
                                       class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium ${colorClass} border transition-colors hover:opacity-80">
                                        <i class="fa fa-file-pdf text-xs flex-shrink-0"></i>
                                        <span class="truncate">${fname}</span>
                                    </a>`;
                                fileWrap.classList.remove('hidden');
                            } else {
                                fileLink.innerHTML = '';
                                fileWrap.classList.add('hidden');
                            }
                        })
                        .catch(err => console.error('Gagal fetch data:', err));
                });
            });

            function loadShowItems(items) {
                showItemContainer.innerHTML = '';
                let total = 0;

                if (!items.length) {
                    showItemContainer.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4 text-gray-500 border">Tidak ada kendaraan.</td>
            </tr>`;
                }

                items.forEach(item => {
                    const qty = Number(item.qty ?? 1);
                    const price = Number(item.price ?? 0);
                    const durasi = Number(item.durasi ?? 1);
                    const subtotal = qty * price * durasi; // Grand Total = qty × price × durasi
                    total += subtotal;

                    showItemContainer.innerHTML += `
            <tr>
                <td class="border p-2">${getKendaraanName(item.kendaraan_id)}</td>
                <td class="border p-2 text-center">${item.qty ?? 0}</td>
                <td class="border p-2 text-center">${item.tahun_unit ?? '-'}</td>
                <td class="border p-2 text-right">${formatRupiah(item.price)}</td>
                <td class="border p-2 text-center">${item.durasi ?? '-'}</td>
                <td class="border p-2 text-center">${item.satuan_durasi ?? '-'}</td>
                <td class="border p-2 text-right">${formatRupiah(subtotal)}</td>
            </tr>`;
                });

                document.getElementById('showGrandTotal').value = formatRupiah(total);
            }
        </script>

    
    <script>
        const customerSearchUrl = "<?php echo e(route('penawaran.customer-search')); ?>";
        let customerSearchTimer = null;

        function setupCustomerAutosuggest(inputEl, listEl, noKtpEl, alamatEl, jenisEl, emailEl, contactEl) {
            inputEl.addEventListener('input', function () {
                clearTimeout(customerSearchTimer);
                const q = this.value.trim();
                if (q.length < 1) { listEl.classList.add('hidden'); return; }
                customerSearchTimer = setTimeout(() => {
                    fetch(customerSearchUrl + '?q=' + encodeURIComponent(q))
                        .then(r => r.json())
                        .then(results => {
                            listEl.innerHTML = '';
                            if (!results.length) { listEl.classList.add('hidden'); return; }
                            results.forEach(member => {
                                const li = document.createElement('li');
                                li.className = 'px-3 py-2 cursor-pointer hover:bg-blue-50 text-gray-700';
                                li.textContent = member.nama_pelanggan;
                                li.addEventListener('mousedown', function (e) {
                                    e.preventDefault();
                                    inputEl.value = member.nama_pelanggan;
                                    if (noKtpEl)   noKtpEl.value   = member.no_ktp           ?? '';
                                    if (alamatEl)  alamatEl.value  = member.alamat            ?? '';
                                    if (jenisEl)   jenisEl.value   = member.jenis_pelanggan   ?? '';
                                    if (emailEl)   emailEl.value   = member.email_pelanggan   ?? '';
                                    if (contactEl) contactEl.value = member.kontak_pelanggan  ?? '';
                                    listEl.classList.add('hidden');
                                });
                                listEl.appendChild(li);
                            });
                            listEl.classList.remove('hidden');
                        })
                        .catch(() => listEl.classList.add('hidden'));
                }, 300);
            });
            inputEl.addEventListener('blur', function () {
                setTimeout(() => listEl.classList.add('hidden'), 200);
            });
            inputEl.addEventListener('focus', function () {
                if (this.value.trim().length > 0) this.dispatchEvent(new Event('input'));
            });
        }

        // Autosuggest customer diaktifkan di modal approve kontrak
    </script>

    
    <script>
        let rentalBookingsData = [];

        // Load rental bookings saat modal dibuka
        document.addEventListener('DOMContentLoaded', function() {
            const modalTambah = document.getElementById('modalTambah');
            const pilihNoRental = document.getElementById('pilihNoRental');

            // Observer untuk detect modal dibuka
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.attributeName === 'class') {
                        const isVisible = !modalTambah.classList.contains('hidden');
                        if (isVisible && rentalBookingsData.length === 0) {
                            loadRentalBookings();
                        }
                    }
                });
            });

            observer.observe(modalTambah, { attributes: true });

            // Event listener untuk dropdown change
            pilihNoRental.addEventListener('change', function() {
                if (this.value) {
                    autoFillFromRental(this.value);
                }
            });
        });

        function loadRentalBookings() {
            fetch('/admin/penawaran/rental-bookings')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        rentalBookingsData = data.data;
                        populateRentalDropdown(data.data);
                    }
                })
                .catch(err => console.error('Error loading rental bookings:', err));
        }

        function populateRentalDropdown(groupedRentals) {
            const select = document.getElementById('pilihNoRental');
            select.innerHTML = '<option value="">-- Pilih No Rental (Opsional) --</option>';
            
            // groupedRentals adalah object dengan key = no_rental, value = array of rentals
            Object.keys(groupedRentals).forEach(noRental => {
                const rentals = groupedRentals[noRental];
                const firstRental = rentals[0];
                const jumlahKendaraan = rentals.length;
                
                const option = document.createElement('option');
                option.value = noRental;
                option.textContent = `${noRental} - ${firstRental.member_name} (${jumlahKendaraan} kendaraan)`;
                select.appendChild(option);
            });
        }

        function autoFillFromRental(noRental) {
            if (!noRental) return;
            
            // Cari data rentals untuk no_rental ini (array of rentals)
            const rentals = rentalBookingsData[noRental];
            
            console.log('autoFillFromRental called:', {
                noRental: noRental,
                rentalBookingsData: rentalBookingsData,
                rentals: rentals
            });
            
            if (!rentals || rentals.length === 0) {
                console.error('Rental not found:', noRental);
                alert('Data rental tidak ditemukan');
                return;
            }

            console.log(`Found ${rentals.length} rentals for ${noRental}`);

            // Clear existing rows
            const itemContainer = document.getElementById('itemContainer');
            itemContainer.innerHTML = '';

            // Tambah row untuk SETIAP kendaraan dalam rental
            rentals.forEach((rental, index) => {
                console.log(`Adding row ${index + 1}:`, rental);
                tambahBarisFromRental(rental);
            });

            console.log(`Total rows added: ${itemContainer.querySelectorAll('tr').length}`);

            // Show notification
            showNotification(`${rentals.length} kendaraan berhasil diisi dari rental ${noRental}`, 'success');
        }

        function showNotification(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 ${type === 'success' ? 'bg-green-500' : 'bg-blue-500'} text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 z-50 animate-slide-in`;
            toast.innerHTML = `
                <i class="fa fa-${type === 'success' ? 'check-circle' : 'info-circle'} text-xl"></i>
                <span class="font-semibold">${message}</span>
            `;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Remove old modal code
        function openRentalBookingModal() { /* deprecated */ }
        function closeRentalBookingModal() { /* deprecated */ }
        function pilihRentalBooking() { /* deprecated */ }
    </script>

    <?php $__env->stopPush(); ?>


<div id="modalApprove" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800">Approve Penawaran</h2>
                <p id="approveModalSubtitle" class="text-xs text-gray-400 mt-0.5">Upload file yang sudah ditandatangani</p>
            </div>
            <button type="button" onclick="closeApproveModal()"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <form id="formApprove" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
            <?php echo csrf_field(); ?>
            <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-xs text-amber-700">
                <i class="fa fa-info-circle mr-1"></i>
                Pastikan file PDF penawaran sudah ditandatangani oleh kedua pihak sebelum di-approve.
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                    File Penawaran Ditandatangani <span class="text-red-500">*</span>
                </label>
                <input type="file" name="file_penawaran" accept=".pdf" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-100 focus:border-green-400">
                <p class="text-xs text-gray-400 mt-1">Format: PDF saja. Maks 10MB.</p>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                <button type="button" onclick="closeApproveModal()"
                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-colors">
                    <i class="fa fa-check text-xs"></i> Approve
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openApproveModal(id, noPenawaran) {
        document.getElementById('approveModalSubtitle').textContent = noPenawaran;
        document.getElementById('formApprove').action = '/admin/penawaran/' + id + '/approve';
        document.getElementById('modalApprove').classList.remove('hidden');
        document.getElementById('modalApprove').classList.add('flex');
    }
    function closeApproveModal() {
        document.getElementById('modalApprove').classList.add('hidden');
        document.getElementById('modalApprove').classList.remove('flex');
    }
    // Close on backdrop click
    document.getElementById('modalApprove').addEventListener('click', function(e) {
        if (e.target === this) closeApproveModal();
    });
</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/penawaran/index.blade.php ENDPATH**/ ?>