<?php $__env->startSection('title', 'Detail Laporan Booking'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Laporan Booking</h1>
            <p class="text-sm text-gray-500 mt-1">Informasi lengkap laporan booking</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('laporan-booking.edit', $laporanBooking->id)); ?>" 
               class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                <i class="fa fa-edit"></i> Edit
            </a>
            <a href="<?php echo e(route('laporan-booking.index')); ?>" 
               class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    
    <?php if(session('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
            <i class="fa fa-check-circle mr-2"></i><?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fa fa-car"></i> Informasi Rental
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">No Rental</p>
                            <p class="text-sm font-bold text-blue-600"><?php echo e($laporanBooking->rental->no_rental ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Tanggal Laporan</p>
                            <p class="text-sm font-semibold text-gray-800"><?php echo e($laporanBooking->tanggal->format('d M Y')); ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Pelanggan</p>
                            <p class="text-sm font-semibold text-gray-800"><?php echo e($laporanBooking->rental->member->nama ?? 'N/A'); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($laporanBooking->rental->member->no_telepon ?? '-'); ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Kendaraan</p>
                            <p class="text-sm font-semibold text-gray-800"><?php echo e($laporanBooking->rental->kendaraan->nama ?? 'N/A'); ?></p>
                            <p class="text-xs text-blue-600 font-mono"><?php echo e($laporanBooking->rental->kendaraan->no_polisi ?? '-'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fa fa-file-alt"></i> Detail Laporan
                    </h2>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Jumlah Laporan</p>
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <p class="text-sm text-gray-700 whitespace-pre-wrap"><?php echo e($laporanBooking->jumlah_laporan); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            
            <?php if($laporanBooking->lampiran && count($laporanBooking->lampiran) > 0): ?>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            <i class="fa fa-paperclip"></i> Lampiran (<?php echo e(count($laporanBooking->lampiran)); ?> file)
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <?php $__currentLoopData = $laporanBooking->lampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $filePath = $file['path'] ?? '';
                                    $fileName = $file['name'] ?? 'File ' . ($index + 1);
                                    $fileType = $file['type'] ?? '';
                                    $isPdf = str_ends_with($fileType, 'pdf');
                                    $isImage = in_array($fileType, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    $fileExists = file_exists(public_path($filePath));
                                ?>
                                
                                <a href="<?php echo e(asset($filePath)); ?>" target="_blank" 
                                   class="flex items-center gap-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-lg p-3 transition-colors <?php echo e(!$fileExists ? 'opacity-50' : ''); ?>">
                                    <div class="w-10 h-10 rounded-lg <?php echo e($isPdf ? 'bg-red-100' : 'bg-blue-100'); ?> flex items-center justify-center flex-shrink-0">
                                        <i class="fa <?php echo e($isPdf ? 'fa-file-pdf text-red-500' : 'fa-file-image text-blue-500'); ?> text-lg"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 truncate"><?php echo e($fileName); ?></p>
                                        <p class="text-xs text-gray-500 uppercase"><?php echo e($fileType); ?></p>
                                    </div>
                                    <?php if($fileExists): ?>
                                        <i class="fa fa-external-link-alt text-gray-400 text-sm"></i>
                                    <?php else: ?>
                                        <span class="text-xs text-red-500">Not Found</span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="space-y-6">
            
            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fa fa-calculator text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide opacity-90">Ringkasan Biaya</p>
                        <p class="text-lg font-bold">Laporan Booking</p>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between py-2 border-b border-white/20">
                        <span class="text-sm opacity-90">Harga Sewa</span>
                        <span class="text-base font-bold">Rp <?php echo e(number_format($laporanBooking->harga_sewa, 0, ',', '.')); ?></span>
                    </div>
                    <div class="bg-white/10 rounded-lg px-4 py-3">
                        <p class="text-xs uppercase tracking-wide opacity-90 mb-1">Total Harga Sewa</p>
                        <p class="text-2xl font-black">Rp <?php echo e(number_format($laporanBooking->total_harga_sewa, 0, ',', '.')); ?></p>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                    <i class="fa fa-clock text-gray-400"></i> Informasi Waktu
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Dibuat</span>
                        <span class="text-gray-800 font-semibold"><?php echo e($laporanBooking->created_at->format('d M Y, H:i')); ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Diupdate</span>
                        <span class="text-gray-800 font-semibold"><?php echo e($laporanBooking->updated_at->format('d M Y, H:i')); ?></span>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                    <i class="fa fa-cog text-gray-400"></i> Aksi
                </h3>
                <div class="space-y-2">
                    <a href="<?php echo e(route('laporan-booking.edit', $laporanBooking->id)); ?>" 
                       class="w-full inline-flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                        <i class="fa fa-edit"></i> Edit Laporan
                    </a>
                    <form action="<?php echo e(route('laporan-booking.destroy', $laporanBooking->id)); ?>" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                            <i class="fa fa-trash"></i> Hapus Laporan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/laporan_booking/show.blade.php ENDPATH**/ ?>