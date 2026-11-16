<?php $__env->startSection('title', 'Tambah Laporan Booking'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Laporan Booking</h1>
            <p class="text-sm text-gray-500 mt-1">Rental: <span class="font-semibold text-blue-600"><?php echo e($rental->no_rental); ?></span> - <?php echo e($rental->member->nama ?? 'N/A'); ?></p>
        </div>
        <a href="<?php echo e(route('rental.laporan-booking', $rental->id)); ?>" 
           class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    
    <?php if($errors->any()): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
            <p class="font-semibold mb-2"><i class="fa fa-exclamation-circle mr-2"></i>Terjadi Kesalahan:</p>
            <ul class="list-disc ml-6 text-sm space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-md p-5 mb-4 text-white">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs opacity-90 mb-1">No Rental</p>
                <p class="text-lg font-bold"><?php echo e($rental->no_rental); ?></p>
            </div>
            <div>
                <p class="text-xs opacity-90 mb-1">Pelanggan</p>
                <p class="text-sm font-semibold"><?php echo e($rental->member->nama ?? 'N/A'); ?></p>
            </div>
            <div>
                <p class="text-xs opacity-90 mb-1">Kendaraan</p>
                <p class="text-sm font-semibold"><?php echo e($rental->kendaraan->no_polisi ?? 'N/A'); ?></p>
            </div>
            <div>
                <p class="text-xs opacity-90 mb-1">Durasi</p>
                <p class="text-sm font-semibold">
                    <?php if($rental->durasi_bulan): ?>
                        <?php echo e($rental->durasi_bulan); ?> Bulan
                    <?php elseif($rental->durasi_tahun): ?>
                        <?php echo e($rental->durasi_tahun); ?> Tahun
                    <?php else: ?>
                        <?php echo e($rental->durasi_hari); ?> Hari
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    
    <form action="<?php echo e(route('laporan-booking.store')); ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <?php echo csrf_field(); ?>
        
        
        <input type="hidden" name="rental_id" value="<?php echo e($rental->id); ?>">

        <div class="space-y-5">
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-calendar text-green-500"></i> Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal" value="<?php echo e(old('tanggal', date('Y-m-d'))); ?>" required
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>

            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-file-alt text-purple-500"></i> Jumlah Laporan <span class="text-red-500">*</span>
                </label>
                <textarea name="jumlah_laporan" rows="4" required
                          placeholder="Contoh: Sudah terisi 50 liter bensin untuk perjalanan Jakarta-Bandung"
                          class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 resize-none"><?php echo e(old('jumlah_laporan')); ?></textarea>
                <p class="text-xs text-gray-500 mt-1.5">Jelaskan detail laporan (bensin, tol, parkir, dll)</p>
            </div>

            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-money-bill-wave text-orange-500"></i> Harga Sewa <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                    <input type="number" name="harga_sewa" id="harga_sewa" value="<?php echo e(old('harga_sewa', 0)); ?>" required min="0" step="1000"
                           placeholder="0"
                           class="w-full border-2 border-gray-200 rounded-lg pl-12 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>

            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-calculator text-teal-500"></i> Total Harga Sewa <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 font-semibold">Rp</span>
                    <input type="number" name="total_harga_sewa" id="total_harga_sewa" value="<?php echo e(old('total_harga_sewa', 0)); ?>" required min="0" step="1000"
                           placeholder="0"
                           class="w-full border-2 border-gray-200 rounded-lg pl-12 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <p class="text-xs text-gray-500 mt-1.5">Total akumulasi harga sewa sampai saat ini</p>
            </div>

            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa fa-paperclip text-red-500"></i> Lampiran <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="file" name="lampiran[]" id="lampiran" multiple
                       accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                       class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                <p class="text-xs text-gray-500 mt-1.5">Format: JPG, PNG, PDF, DOC, DOCX. Max: 5MB per file. Bisa upload lebih dari 1 file.</p>
            </div>
        </div>

        
        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-200">
            <button type="submit" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-bold transition-colors">
                <i class="fa fa-save mr-2"></i>Simpan Laporan Booking
            </button>
            <a href="<?php echo e(route('rental.laporan-booking', $rental->id)); ?>" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg text-sm font-semibold transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/laporan_booking/create.blade.php ENDPATH**/ ?>