<?php $__env->startSection('title', 'Rental - Multi Vehicle Booking'); ?>

<style>
    /* Override Flatpickr disabled dates */
    .flatpickr-calendar .flatpickr-day.disabled,
    .flatpickr-calendar .flatpickr-day.disabled:hover,
    .flatpickr-calendar .flatpickr-day.flatpickr-disabled,
    .flatpickr-calendar .flatpickr-day.flatpickr-disabled:hover {
        background: #fee2e2 !important;
        color: #dc2626 !important;
        cursor: not-allowed !important;
        text-decoration: line-through;
    }
</style>

<?php $__env->startSection('content'); ?>

<div class="space-y-6">

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Rental</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola transaksi rental kendaraan (multi-vehicle booking)</p>
        </div>
        <button onclick="openModal()"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors duration-150">
            <i class="fa fa-plus text-sm"></i>
            Tambah Booking
        </button>
    </div>

    
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Booking</p>
                    <h2 class="text-3xl font-bold text-blue-600 mt-2"><?php echo e($rentals->total()); ?></h2>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <i class="bi bi-receipt text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Kendaraan</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-2"><?php echo e($totalKendaraan ?? 0); ?></h2>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center">
                    <i class="bi bi-car-front text-2xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pendapatan</p>
                    <h2 class="text-2xl font-bold text-purple-600 mt-2">Rp <?php echo e(number_format($totalPendapatan ?? 0, 0, ',', '.')); ?></h2>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-purple-50 flex items-center justify-center">
                    <i class="bi bi-wallet2 text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        
        <div class="flex items-center gap-1 px-5 pt-4 border-b border-gray-100 overflow-x-auto">
            <?php
                $tabs = [
                    ['key' => '', 'label' => 'Semua'],
                    ['key' => 'Pending', 'label' => 'Pending'],
                    ['key' => 'booking', 'label' => 'Booking'],
                    ['key' => 'aktif', 'label' => 'Aktif'],
                    ['key' => 'selesai', 'label' => 'Selesai'],
                    ['key' => 'batal', 'label' => 'Batal'],
                ];
                $activeStatus = request('status', '');
            ?>

            <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(request()->fullUrlWithQuery(['status' => $tab['key'], 'page' => 1])); ?>"
                    class="flex items-center gap-1.5 px-4 py-2.5 text-xs font-semibold rounded-t-lg whitespace-nowrap transition-all duration-150 border-b-2 -mb-px
                    <?php echo e($activeStatus === $tab['key']
                        ? 'border-blue-500 text-blue-600 bg-blue-50/60'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50'); ?>">
                    <?php echo e($tab['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <form method="GET" action="<?php echo e(request()->url()); ?>"
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-3 bg-gray-50/50 border-b border-gray-100">

            <?php if(request('status')): ?> <input type="hidden" name="status" value="<?php echo e(request('status')); ?>"> <?php endif; ?>

            <div class="relative flex-1 max-w-xs">
                <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" placeholder="Cari No. Rental / Pelanggan..."
                    value="<?php echo e(request('search')); ?>"
                    class="w-full pl-8 pr-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fa fa-search text-xs"></i> Cari
                </button>
                <?php if(request()->hasAny(['search'])): ?>
                    <a href="<?php echo e(request()->fullUrlWithQuery(['search' => null, 'page' => 1])); ?>"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fa fa-rotate-left text-xs"></i> Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>

        
        <?php echo $__env->make('admin.rental._table_grouped', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="px-5 py-3 border-t border-gray-100">
            <p class="text-xs text-gray-400"><?php echo e($rentals->total()); ?> total booking</p>
        </div>

    </div>

</div>


<div id="modalRental" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 overflow-y-auto py-6"
    style="backdrop-filter:blur(2px)">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-4 my-auto max-h-[90vh] overflow-hidden flex flex-col">

        
        <div class="flex items-start justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-800">Tambah Booking Rental</h2>
                <p class="text-xs text-gray-500 mt-0.5">Multi-vehicle booking dalam 1 nomor rental</p>
            </div>
            <button onclick="closeModal()" type="button"
                class="text-gray-400 hover:text-red-500 transition-colors text-lg leading-none">
                <i class="fa fa-times"></i>
            </button>
        </div>

        
        <div class="flex-1 overflow-y-auto">
            <?php echo $__env->make('admin.rental._form_multi_vehicle', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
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
                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed"><?php echo session('success'); ?></p>
                </div>
            <?php else: ?>
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl">
                    <i class="fa fa-exclamation-circle"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800">Terjadi Kesalahan!</p>
                    <?php if(session('error')): ?>
                        <p class="text-xs text-gray-500 mt-0.5 leading-relaxed"><?php echo e(session('error')); ?></p>
                    <?php else: ?>
                        <ul class="text-xs text-gray-500 mt-0.5 leading-relaxed list-disc ml-4 space-y-0.5">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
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
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
// Modal functions
const modalRental = document.getElementById('modalRental');

function openModal() {
    modalRental?.classList.remove('hidden');
    modalRental?.classList.add('flex');
}

function closeModal() {
    modalRental?.classList.add('hidden');
    modalRental?.classList.remove('flex');
}

modalRental?.addEventListener('click', function(e) {
    if (e.target === modalRental) closeModal();
});

// Auto-reopen modal on validation error
<?php if($errors->any() && !session('success')): ?>
document.addEventListener('DOMContentLoaded', function() {
    if (modalRental) {
        modalRental.classList.remove('hidden');
        modalRental.classList.add('flex');
    }
});
<?php endif; ?>

// Alert popup
(function() {
    const overlay = document.getElementById('alertOverlay');
    const box = document.getElementById('alertBox');
    if (!overlay || !box) return;
    
    setTimeout(function() {
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'auto';
        box.style.transform = 'translateY(0)';
    }, 80);
    
    const timer = setTimeout(closeAlert, 5000);
    
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeAlert();
    });
    
    function closeAlert() {
        clearTimeout(timer);
        overlay.style.opacity = '0';
        overlay.style.pointerEvents = 'none';
        box.style.transform = 'translateY(-16px)';
    }
    
    window.closeAlert = closeAlert;
})();

// Member autocomplete
const members = <?php echo json_encode($pelangganJson ?? [], 15, 512) ?>;
const memberInput = document.getElementById('nama_pelanggan');
const memberResult = document.getElementById('member-result');

if (memberInput && memberResult) {
    memberInput.addEventListener('keyup', function() {
        const keyword = this.value.toLowerCase().trim();
        memberResult.innerHTML = '';
        const mid = document.getElementById('member_id');
        if (mid) mid.value = '';
        
        if (keyword.length < 2) {
            memberResult.classList.add('hidden');
            return;
        }
        
        const filtered = members.filter(function(m) {
            return m.nama_pelanggan && m.nama_pelanggan.toLowerCase().includes(keyword);
        });
        
        if (filtered.length === 0) {
            memberResult.innerHTML = '<div class="px-3 py-2 text-gray-500 text-xs">Pelanggan baru akan dibuat</div>';
            memberResult.classList.remove('hidden');
            return;
        }
        
        filtered.forEach(function(member) {
            const item = document.createElement('div');
            item.className = 'px-3 py-2 hover:bg-blue-50 cursor-pointer text-xs border-b border-gray-100';
            item.innerHTML = '<strong>' + member.nama_pelanggan + '</strong><br><small class="text-gray-500">' + (member.kontak_pelanggan ?? '') + '</small>';
            item.onclick = function() {
                document.getElementById('member_id').value = member.id;
                memberInput.value = member.nama_pelanggan;
                document.getElementById('kontak_pelanggan').value = member.kontak_pelanggan ?? '';
                document.getElementById('alamat_pelanggan').value = member.alamat ?? '';
                document.getElementById('email_pelanggan').value = member.email_pelanggan ?? '';
                document.getElementById('jenis_pelanggan').value = member.jenis_pelanggan ?? '';
                memberResult.classList.add('hidden');
            };
            memberResult.appendChild(item);
        });
        
        memberResult.classList.remove('hidden');
    });
    
    document.addEventListener('click', function(e) {
        if (!memberInput.contains(e.target) && !memberResult.contains(e.target)) {
            memberResult.classList.add('hidden');
        }
    });
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/rental/index_new.blade.php ENDPATH**/ ?>