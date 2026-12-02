
<div class="overflow-x-auto">
    <table class="text-sm" style="min-width: 1200px; width: 100%;">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100">
                <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3" style="width: 100px;">No</th>
                <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3" style="width: 200px;">No. Rental</th>
                <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3" style="width: 250px;">Pelanggan</th>
                <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3" style="width: 180px;">Jumlah Kendaraan</th>
                <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3" style="width: 200px;">Total Biaya</th>
                <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3" style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                
                <tr class="main-row border-t border-gray-100 hover:bg-blue-50/50 transition-colors cursor-pointer"
                    data-no-rental="<?php echo e($group->no_rental); ?>"
                    onclick="toggleExpand(this)">
                    <td class="px-4 py-3" style="width: 100px;">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-semibold text-gray-600"><?php echo e($loop->iteration + ($rentals->currentPage() - 1) * $rentals->perPage()); ?></span>
                            <button type="button" class="expand-btn flex items-center gap-1 px-2 py-1 rounded-md text-xs font-medium text-gray-600 bg-gray-100 hover:bg-blue-100 hover:text-blue-600 transition-colors">
                                <i class="fa fa-chevron-right text-[10px]"></i>
                                
                            </button>
                        </div>
                    </td>
                    <td class="px-4 py-3" style="width: 200px;">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-purple-50 flex items-center justify-center flex-shrink-0">
                                <i class="fa fa-receipt text-purple-600 text-xs"></i>
                            </div>
                            <span class="font-mono text-sm font-semibold text-gray-800"><?php echo e($group->no_rental); ?></span>
                        </div>
                    </td>
                    <td class="px-4 py-3" style="width: 250px;">
                        <div>
                            <p class="text-sm font-semibold text-gray-800"><?php echo e($group->member->nama_pelanggan ?? '-'); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($group->member->kontak_pelanggan ?? '-'); ?></p>
                        </div>
                    </td>
                    <td class="px-4 py-3" style="width: 180px;">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                            <i class="fa fa-car text-[10px]"></i>
                            <?php echo e($group->total_kendaraan); ?> unit
                        </span>
                    </td>
                    <td class="px-4 py-3" style="width: 200px;">
                        <span class="text-sm font-bold text-green-600">Rp <?php echo e(number_format($group->total_biaya, 0, ',', '.')); ?></span>
                    </td>
                    <td class="px-4 py-3 text-center" style="width: 150px;" onclick="event.stopPropagation();">
                        <a href="<?php echo e(route('booking.show', $group->no_rental)); ?>" 
                           class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm hover:shadow-md transition-all">
                            <i class="fa fa-clipboard-list"></i>
                            Detail Booking
                        </a>
                    </td>
                </tr>

                
                <tr class="expand-row hidden" data-no-rental="<?php echo e($group->no_rental); ?>">
                    <td colspan="6" class="px-0 py-0">
                        <div class="bg-gray-50 border-t border-b border-gray-200">
                            <div class="px-6 py-4">
                                <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                                    <i class="fa fa-list text-blue-600"></i>
                                    Detail Kendaraan (<?php echo e($group->total_kendaraan); ?> unit)
                                </h4>
                                
                                <div class="space-y-0">
                                    <?php $__currentLoopData = $group->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="bg-white border-b border-gray-200 p-4 <?php if($loop->first): ?> border-t <?php endif; ?>">
                                            <div class="grid grid-cols-[50px_260px_160px_160px_130px_110px_240px_300px_140px_180px_140px] gap-0 items-center">
                                                
                                                <div class="border-r border-gray-200 pr-3">
                                                    <div class="flex items-center justify-center">
                                                        <span class="text-sm font-bold text-gray-700"><?php echo e($index + 1); ?></span>
                                                    </div>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Kendaraan</p>
                                                    <div class="flex items-center gap-2">
                                                        <div class="w-6 h-6 rounded bg-blue-50 flex items-center justify-center flex-shrink-0">
                                                            <i class="fa fa-car text-blue-600 text-[10px]"></i>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm font-semibold text-gray-800"><?php echo e($rental->kendaraan->merk ?? '-'); ?></p>
                                                            <span class="font-mono text-xs text-gray-500"><?php echo e($rental->kendaraan->nopol ?? '-'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Tgl Mulai</p>
                                                    <p class="text-xs font-medium text-gray-700">
                                                        <?php echo e(\Carbon\Carbon::parse($rental->tanggal_mulai)->format('d M Y')); ?>

                                                    </p>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Tgl Selesai</p>
                                                    <p class="text-xs font-medium text-gray-700">
                                                        <?php echo e(\Carbon\Carbon::parse($rental->tanggal_selesai)->format('d M Y')); ?>

                                                    </p>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Tipe</p>
                                                    <?php
                                                        if ($rental->durasi_hari) {
                                                            $tipe = 'Harian';
                                                            $badge = 'bg-green-100 text-green-700';
                                                        } elseif ($rental->durasi_bulan) {
                                                            $tipe = 'Bulanan';
                                                            $badge = 'bg-blue-100 text-blue-700';
                                                        } elseif ($rental->durasi_tahun) {
                                                            $tipe = 'Tahunan';
                                                            $badge = 'bg-amber-100 text-amber-700';
                                                        } else {
                                                            $tipe = '-';
                                                            $badge = 'bg-gray-100 text-gray-600';
                                                        }
                                                    ?>
                                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium <?php echo e($badge); ?>">
                                                        <?php echo e($tipe); ?>

                                                    </span>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Durasi</p>
                                                    <?php
                                                        if ($rental->durasi_hari) {
                                                            $durasi = $rental->durasi_hari . ' hari';
                                                        } elseif ($rental->durasi_bulan) {
                                                            $durasi = $rental->durasi_bulan . ' bln';
                                                        } elseif ($rental->durasi_tahun) {
                                                            $durasi = $rental->durasi_tahun . ' thn';
                                                        } else {
                                                            $durasi = '-';
                                                        }
                                                    ?>
                                                    <p class="text-xs font-semibold text-gray-800"><?php echo e($durasi); ?></p>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Driver</p>
                                                    <?php if($rental->sopir_id && $rental->sopir): ?>
                                                        <p class="mb-1">
                                                            <span class="inline-block px-1.5 py-0.5 bg-blue-100 text-blue-700 rounded text-[10px] font-semibold">Dengan Driver</span>
                                                        </p>
                                                        <p class="text-xs font-medium text-gray-700"><?php echo e($rental->sopir->nama); ?></p>
                                                        <p class="text-xs text-gray-500"><?php echo e($rental->sopir->no_telepon); ?></p>
                                                    <?php elseif($rental->nama_driver): ?>
                                                        <p class="mb-1">
                                                            <span class="inline-block px-1.5 py-0.5 bg-blue-100 text-blue-700 rounded text-[10px] font-semibold">Dengan Driver</span>
                                                        </p>
                                                        <p class="text-xs font-medium text-gray-700"><?php echo e($rental->nama_driver); ?></p>
                                                        <p class="text-xs text-gray-500"><?php echo e($rental->kontak_driver); ?></p>
                                                    <?php else: ?>
                                                        <p class="mb-1">
                                                            <span class="inline-block px-1.5 py-0.5 bg-blue-100 text-blue-700 rounded text-[10px] font-semibold">Tanpa Driver</span>
                                                        </p>
                                                    <?php endif; ?>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Tujuan & Lokasi</p>
                                                    <?php if($rental->tujuan_perjalanan || $rental->alamat_pengantaran || $rental->alamat_penjemputan): ?>
                                                        <div class="space-y-0.5">
                                                            <?php if($rental->tujuan_perjalanan): ?>
                                                                <p class="text-xs font-medium text-gray-700">
                                                                    <i class="fa fa-map-marker-alt text-blue-500 text-[10px]"></i>
                                                                    <?php echo e(ucwords(str_replace('_', ' ', $rental->tujuan_perjalanan))); ?>

                                                                </p>
                                                            <?php endif; ?>
                                                            <?php if($rental->alamat_pengantaran): ?>
                                                                <p class="text-xs text-gray-600">
                                                                    <i class="fa fa-arrow-right text-green-500 text-[9px]"></i>
                                                                    <?php echo e($rental->alamat_pengantaran); ?>

                                                                </p>
                                                            <?php endif; ?>
                                                            <?php if($rental->alamat_penjemputan): ?>
                                                                <p class="text-xs text-gray-600">
                                                                    <i class="fa fa-arrow-left text-orange-500 text-[9px]"></i>
                                                                    <?php echo e($rental->alamat_penjemputan); ?>

                                                                </p>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-xs text-gray-400 italic">-</span>
                                                    <?php endif; ?>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Status</p>
                                                    <?php if(in_array(strtolower($rental->status), ['selesai', 'batal'])): ?>
                                                        
                                                        <span class="px-2 py-0.5 rounded-full text-white text-xs font-semibold whitespace-nowrap
                                                            <?php if($rental->status == 'selesai'): ?> bg-gray-800
                                                            <?php else: ?> bg-red-500 <?php endif; ?>">
                                                            <?php echo e(strtoupper($rental->status)); ?>

                                                        </span>
                                                    <?php else: ?>
                                                        
                                                        <button disabled type="button" 
                                                                onclick="openStatusModal(<?php echo e($rental->id); ?>, '<?php echo e(strtolower($rental->status)); ?>')"
                                                                class="px-2 py-0.5 rounded-full text-white text-xs font-semibold whitespace-nowrap transition-all hover:shadow-md hover:scale-105 cursor-pointer
                                                                <?php if($rental->status == 'Pending'): ?> bg-gray-500 hover:bg-gray-600
                                                                <?php elseif($rental->status == 'booking'): ?> bg-blue-500 hover:bg-blue-600
                                                                <?php elseif($rental->status == 'aktif'): ?> bg-green-500 hover:bg-green-600
                                                                <?php endif; ?>">
                                                            <?php echo e(strtoupper($rental->status)); ?>

                                                        </button>
                                                    <?php endif; ?>
                                                </div>

                                                
                                                <div class="border-r border-gray-200 px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Total</p>
                                                    <p class="text-sm font-bold text-green-600">
                                                        Rp <?php echo e(number_format($rental->total_biaya, 0, ',', '.')); ?>

                                                    </p>
                                                </div>

                                                
                                                <div class="text-center px-3">
                                                    <p class="text-xs text-gray-500 mb-0.5">Aksi</p>
                                                    <a href="<?php echo e(route('rental.show', $rental->id)); ?>" 
                                                        class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition-colors">
                                                        <i class="fa fa-eye text-xs"></i>
                                                        <span>Detail</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fa fa-inbox text-2xl text-gray-300"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-500">Tidak ada data rental</p>
                            <p class="text-xs text-gray-400">Klik "Tambah Rental" untuk membuat booking baru</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<?php if($rentals->hasPages()): ?>
    <div class="px-5 py-3 border-t border-gray-100">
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
<?php endif; ?>

<script>
// Toggle expand row
function toggleExpand(row) {
    const noRental = row.getAttribute('data-no-rental');
    const expandRow = document.querySelector(`.expand-row[data-no-rental="${noRental}"]`);
    const expandBtn = row.querySelector('.expand-btn i');
    
    if (expandRow.classList.contains('hidden')) {
        // Collapse all other rows first
        document.querySelectorAll('.expand-row').forEach(r => {
            r.classList.add('hidden');
        });
        document.querySelectorAll('.expand-btn i').forEach(btn => {
            btn.classList.remove('fa-chevron-down');
            btn.classList.add('fa-chevron-right');
        });
        
        // Expand clicked row
        expandRow.classList.remove('hidden');
        expandBtn.classList.remove('fa-chevron-right');
        expandBtn.classList.add('fa-chevron-down');
    } else {
        // Collapse
        expandRow.classList.add('hidden');
        expandBtn.classList.remove('fa-chevron-down');
        expandBtn.classList.add('fa-chevron-right');
    }
}

// ══════════════════════════════════════════════════════════════
// STATUS WORKFLOW MODAL
// ══════════════════════════════════════════════════════════════
let currentRentalId = null;
let currentStatus = null;

function openStatusModal(rentalId, status) {
    currentRentalId = rentalId;
    currentStatus = status;
    
    // Show loading modal
    document.getElementById('statusModalOverlay').classList.remove('hidden');
    document.getElementById('statusModalLoading').classList.remove('hidden');
    document.getElementById('statusModalContent').classList.add('hidden');
    
    // Fetch available actions
    fetch(`/admin/rental/${rentalId}/status-actions`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderStatusModal(data);
            } else {
                alert(data.message);
                closeStatusModal();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memuat data');
            closeStatusModal();
        });
}

function renderStatusModal(data) {
    const modal = document.getElementById('statusModalContent');
    const { actions, rental, current_status } = data;
    
    // Render action buttons
    const actionsHtml = actions.next.map((nextStatus, index) => {
        const label = actions.labels[index];
        const color = actions.colors[index];
        const icon = actions.icons[index];
        
        return `
            <button type="button" 
                    onclick="handleStatusChange('${nextStatus}')"
                    class="flex-1 flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-semibold text-sm transition-all hover:shadow-lg
                           ${color === 'red' ? 'bg-red-500 hover:bg-red-600 text-white' : 
                             color === 'blue' ? 'bg-blue-500 hover:bg-blue-600 text-white' :
                             color === 'green' ? 'bg-green-500 hover:bg-green-600 text-white' :
                             'bg-indigo-500 hover:bg-indigo-600 text-white'}">
                <i class="fa fa-${icon}"></i>
                <span>${label}</span>
            </button>
        `;
    }).join('');
    
    // Update modal with full content
    modal.innerHTML = `
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Ubah Status Rental</h3>
                    <p class="text-xs text-gray-500">${rental.no_rental} - ${rental.kendaraan}</p>
                </div>
                <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="mb-6">
                <p class="text-xs text-gray-500 mb-2">Status Saat Ini:</p>
                <span class="inline-block px-3 py-1 rounded-full text-sm font-bold ${getStatusColor(current_status)}">${current_status.toUpperCase()}</span>
            </div>
            
            <div class="flex gap-3">
                ${actionsHtml}
            </div>
        </div>
    `;
    
    // Hide loading, show content
    document.getElementById('statusModalLoading').classList.add('hidden');
    modal.classList.remove('hidden');
}

function handleStatusChange(targetStatus) {
    // Get current status from rental data
    const currentStatusElement = document.querySelector('.inline-block.px-3.py-1.rounded-full.text-sm.font-bold');
    const currentStatusText = currentStatusElement ? currentStatusElement.textContent.trim().toLowerCase() : '';
    
    // Show processing state
    const modalContent = document.getElementById('statusModalContent');
    modalContent.innerHTML = `
        <div class="p-6 flex flex-col items-center justify-center gap-4">
            <i class="fa fa-spinner fa-spin text-4xl text-blue-500"></i>
            <span class="text-gray-600">Memvalidasi data...</span>
        </div>
    `;
    
    // ✅ VALIDASI HANYA untuk AKTIF → SELESAI
    if (currentStatusText === 'aktif' && targetStatus === 'selesai') {
        fetch(`/admin/rental/${currentRentalId}/validate-completion?target_status=${targetStatus}`)
            .then(response => response.json())
            .then(data => {
                if (data.valid) {
                    // Data lengkap, proceed to update status
                    confirmStatusChange(targetStatus);
                } else {
                    // Data tidak lengkap, tampilkan pesan error
                    showValidationErrors(data);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat validasi');
                closeStatusModal();
            });
    } else if (targetStatus === 'batal') {
        // Confirm for 'batal'
        modalContent.innerHTML = `
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Konfirmasi Pembatalan</h3>
                    <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <p class="text-sm text-gray-600 mb-6">Apakah Anda yakin ingin membatalkan rental ini?</p>
                <div class="flex gap-3">
                    <button onclick="closeStatusModal()" 
                            class="flex-1 px-4 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg transition-colors">
                        Tidak
                    </button>
                    <button onclick="confirmStatusChange('batal')" 
                            class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg transition-colors">
                        Ya, Batalkan
                    </button>
                </div>
            </div>
        `;
    } else {
        // Direct update for other transitions (pending→booking, booking→aktif)
        confirmStatusChange(targetStatus);
    }
}

function confirmStatusChange(targetStatus) {
    fetch(`/admin/rental/${currentRentalId}/update-status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ status: targetStatus })
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                console.error('Response not OK:', response.status, text);
                throw new Error(`HTTP ${response.status}: ${text.substring(0, 100)}`);
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            closeStatusModal();
            // Show success message
            showSuccessToast(data.message);
            // Reload page after 1 second
            setTimeout(() => window.location.reload(), 1000);
        } else {
            alert(data.message || 'Gagal mengubah status');
            closeStatusModal();
        }
    })
    .catch(error => {
        console.error('Error updating status:', error);
        alert('Terjadi kesalahan saat mengubah status: ' + error.message);
        closeStatusModal();
    });
}

function showValidationErrors(data) {
    const errorsHtml = `
        <div class="bg-red-50 border-2 border-red-200 rounded-xl p-4 mb-4">
            <div class="flex items-start gap-3 mb-3">
                <i class="fa fa-exclamation-triangle text-red-600 text-xl mt-0.5"></i>
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-red-800 mb-1">Data Belum Lengkap!</h4>
                    <p class="text-xs text-red-700">Lengkapi data berikut sebelum melanjutkan:</p>
                </div>
            </div>
            <ul class="space-y-1.5 mb-4">
                ${data.errors.map(err => `
                    <li class="flex items-start gap-2 text-xs text-red-700">
                        <i class="fa fa-times-circle mt-0.5"></i>
                        <span>${err.message}</span>
                    </li>
                `).join('')}
            </ul>
            <a href="${data.detail_url}" 
               class="block w-full text-center px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-colors">
                <i class="fa fa-external-link-alt mr-2"></i>
                Lengkapi di Halaman Detail
            </a>
        </div>
        <button type="button" onclick="closeStatusModal()"
                class="w-full px-4 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg transition-colors">
            Tutup
        </button>
    `;
    
    document.getElementById('statusModalContent').innerHTML = `
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800">Validasi Data</h3>
                <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            ${errorsHtml}
        </div>
    `;
}

function closeStatusModal() {
    document.getElementById('statusModalOverlay').classList.add('hidden');
    currentRentalId = null;
    currentStatus = null;
}

function getStatusColor(status) {
    const colors = {
        'pending': 'bg-gray-100 text-gray-700',
        'booking': 'bg-blue-100 text-blue-700',
        'aktif': 'bg-green-100 text-green-700',
        'selesai': 'bg-gray-800 text-white',
        'batal': 'bg-red-100 text-red-700'
    };
    return colors[status.toLowerCase()] || 'bg-gray-100 text-gray-600';
}

function showSuccessToast(message) {
    const toast = document.createElement('div');
    toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 z-50 animate-slide-in';
    toast.innerHTML = `
        <i class="fa fa-check-circle text-xl"></i>
        <span class="font-semibold">${message}</span>
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>


<div id="statusModalOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    
    <div id="statusModalLoading" class="bg-white rounded-2xl p-8 flex flex-col items-center gap-4">
        <i class="fa fa-spinner fa-spin text-4xl text-blue-500"></i>
        <p class="text-sm text-gray-600">Memuat data...</p>
    </div>
    
    
    <div id="statusModalContent" class="hidden bg-white rounded-2xl shadow-2xl max-w-md w-full"></div>
</div>

<style>
@keyframes slide-in {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
.animate-slide-in {
    animation: slide-in 0.3s ease-out;
}
</style>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/rental/_table_grouped.blade.php ENDPATH**/ ?>