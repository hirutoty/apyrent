<?php $__env->startSection('title', 'Data Sopir'); ?>

<?php $__env->startSection('content'); ?>

    <div class="space-y-6">

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Sopir</h1>
                <p class="text-sm text-gray-500 mt-0.5">Kelola data sopir kendaraan</p>
            </div>
            <button onclick="openModal()"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl shadow-sm transition-colors duration-150">
                <i class="bi bi-plus-lg text-sm"></i>
                Tambah Sopir
            </button>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Sopir</p>
                        <h2 class="text-3xl font-bold text-blue-600 mt-2"><?php echo e($sopirs->total()); ?></h2>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center">
                        <i class="bi bi-person-badge text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Sopir Aktif</p>
                        <h2 class="text-3xl font-bold text-green-600 mt-2"><?php echo e($sopirs->getCollection()->where('status_aktif', 'aktif')->count()); ?></h2>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center">
                        <i class="bi bi-check-circle text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Belum Bayar</p>
                        <h2 class="text-3xl font-bold text-red-600 mt-2"><?php echo e($sopirs->getCollection()->where('status_bayar', 'belum')->count()); ?></h2>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center">
                        <i class="bi bi-exclamation-circle text-2xl text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-gray-100">
                <div>
                    <h2 class="font-semibold text-gray-800 text-base">Daftar Sopir</h2>
                    <p class="text-xs text-gray-400 mt-0.5"><?php echo e($sopirs->total()); ?> total sopir</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form method="GET" action="<?php echo e(route('sopir.index')); ?>" class="flex items-center gap-2 flex-wrap">
                        <select name="status_aktif"
                            class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            onchange="this.form.submit()">
                            <option value="">Semua Status Aktif</option>
                            <option value="aktif" <?php echo e(request('status_aktif') == 'aktif' ? 'selected' : ''); ?>>Aktif</option>
                            <option value="free"  <?php echo e(request('status_aktif') == 'free'  ? 'selected' : ''); ?>>Free</option>
                            <option value="nonaktif"  <?php echo e(request('status_aktif') == 'nonaktif'  ? 'selected' : ''); ?>>Nonaktif</option>
                        </select>
                        <select name="status_kerja"
                            class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            onchange="this.form.submit()">
                            <option value="">Semua Tipe Kerja</option>
                            <option value="on-call" <?php echo e(request('status_kerja') == 'on-call' ? 'selected' : ''); ?>>On-Call</option>
                            <option value="freelance" <?php echo e(request('status_kerja') == 'freelance' ? 'selected' : ''); ?>>Freelance</option>
                            <option value="probation" <?php echo e(request('status_kerja') == 'probation' ? 'selected' : ''); ?>>Probation</option>
                            <option value="permanent" <?php echo e(request('status_kerja') == 'permanent' ? 'selected' : ''); ?>>Permanent</option>
                            <option value="contract" <?php echo e(request('status_kerja') == 'contract' ? 'selected' : ''); ?>>Contract</option>
                        </select>
                        <select name="status_bayar"
                            class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            onchange="this.form.submit()">
                            <option value="">Semua Status Bayar</option>
                            <option value="lunas" <?php echo e(request('status_bayar') == 'lunas' ? 'selected' : ''); ?>>Lunas</option>
                            <option value="belum" <?php echo e(request('status_bayar') == 'belum' ? 'selected' : ''); ?>>Belum</option>
                        </select>
                        <input type="hidden" name="search" value="<?php echo e(request('search')); ?>">
                    </form>

                    <div class="relative">
                        <i class="fa fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" id="searchInput" placeholder="Cari sopir..."
                            class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 w-52">
                    </div>

                    <button onclick="window.location.reload()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg bg-white hover:bg-blue-50/50 transition-colors">
                        <i class="fa fa-sync text-xs"></i> Refresh
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Nama</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">No Telepon</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Alamat</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Bank / Rekening</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Status Aktif</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tipe Kerja</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Lampiran</th>
                            <th class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Tunggakan</th>
                            <th class="text-center text-xs font-semibold uppercase tracking-wide text-gray-500 px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="sopirTableBody">
                        <?php $__empty_1 = true; $__currentLoopData = $sopirs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sopir): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $sopirJson = json_encode([
                                    'id'                 => $sopir->id,
                                    'nama'               => $sopir->nama,
                                    'nik'                => $sopir->nik,
                                    'kk'                 => $sopir->kk,
                                    'jenis_kelamin'      => $sopir->jenis_kelamin,
                                    'tempat_lahir'       => $sopir->tempat_lahir,
                                    'tanggal_lahir'      => $sopir->tanggal_lahir?->format('Y-m-d'),
                                    'email'              => $sopir->email,
                                    'no_telepon'         => $sopir->no_telepon,
                                    'alamat'             => $sopir->alamat,
                                    'sim'                => $sopir->sim,
                                    'jenis_sim'          => $sopir->jenis_sim,
                                    'masa_berlaku_sim'   => $sopir->masa_berlaku_sim?->format('Y-m-d'),
                                    'tanggal_bergabung'  => $sopir->tanggal_bergabung?->format('Y-m-d'),
                                    'tarif'              => $sopir->tarif,
                                    'nama_bank'          => $sopir->nama_bank,
                                    'no_rekening'        => $sopir->no_rekening,
                                    'status_aktif'       => $sopir->status_aktif,
                                    'status_kerja'       => $sopir->status_kerja,
                                    'status_bayar'       => $sopir->status_bayar,
                                    'attachments'        => $sopir->file_attachments ?? [],
                                ]);
                            ?>
                            <tr class="border-t border-gray-50 odd:bg-white even:bg-gray-100 hover:bg-blue-50/50 transition-colors duration-100"
                                data-search="<?php echo e(strtolower($sopir->nama . ' ' . $sopir->no_telepon . ' ' . $sopir->alamat . ' ' . $sopir->nama_bank)); ?>">

                                <td class="px-4 py-3.5 text-xs text-gray-400 font-medium"><?php echo e($sopirs->firstItem() + $loop->index); ?></td>

                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                            <i class="bi bi-person-badge text-blue-400 text-xs"></i>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-800"><?php echo e($sopir->nama); ?></span>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5">
                                    <span class="font-mono text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded"><?php echo e($sopir->no_telepon); ?></span>
                                </td>

                                <td class="px-4 py-3.5 text-sm text-gray-700 max-w-[180px]">
                                    <?php echo e(Str::limit($sopir->alamat, 35) ?? '-'); ?>

                                </td>

                                <td class="px-4 py-3.5">
                                    <div class="text-xs">
                                        <div class="font-semibold text-gray-700"><?php echo e($sopir->nama_bank); ?></div>
                                        <div class="text-gray-500 font-mono"><?php echo e($sopir->no_rekening); ?></div>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5">
                                    <?php if($sopir->status_aktif == 'aktif'): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-green-100 text-green-700">
                                            <i class="bi bi-circle-fill text-[6px]"></i> Aktif
                                        </span>
                                    <?php elseif($sopir->status_aktif == 'free'): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-500">
                                            <i class="bi bi-circle text-[6px]"></i> Free
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-red-100 text-red-600">
                                            <i class="bi bi-x-circle text-[8px]"></i> Nonaktif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-4 py-3.5">
                                    <?php
                                        $statusKerjaLabels = [
                                            'on-call' => 'On-Call',
                                            'freelance' => 'Freelance',
                                            'probation' => 'Probation',
                                            'permanent' => 'Permanent',
                                            'contract' => 'Contract',
                                        ];
                                        $statusKerjaColors = [
                                            'on-call' => 'bg-blue-100 text-blue-700',
                                            'freelance' => 'bg-purple-100 text-purple-700',
                                            'probation' => 'bg-yellow-100 text-yellow-700',
                                            'permanent' => 'bg-green-100 text-green-700',
                                            'contract' => 'bg-orange-100 text-orange-700',
                                        ];
                                    ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold <?php echo e($statusKerjaColors[$sopir->status_kerja] ?? 'bg-gray-100 text-gray-600'); ?>">
                                        <?php echo e($statusKerjaLabels[$sopir->status_kerja] ?? ucfirst($sopir->status_kerja)); ?>

                                    </span>
                                </td>

                                <td class="px-4 py-3.5">
                                    <?php if(!empty($sopir->file_attachments) && count($sopir->file_attachments) > 0): ?>
                                        <div class="flex flex-col gap-1">
                                            <?php $__currentLoopData = $sopir->file_attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($index < 3): ?>
                                                    <a href="<?php echo e(asset('storage/sopir_attachments/' . $file)); ?>" target="_blank"
                                                        class="text-xs text-blue-600 hover:text-blue-800 hover:underline truncate max-w-[120px]"
                                                        title="<?php echo e($file); ?>">
                                                        <i class="fa fa-file-alt text-[10px] mr-1"></i><?php echo e(Str::limit($file, 15)); ?>

                                                    </a>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php if(count($sopir->file_attachments) > 3): ?>
                                                <span class="text-[10px] text-gray-400 italic">+<?php echo e(count($sopir->file_attachments) - 3); ?> lainnya</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-4 py-3.5">
                                    <?php if($sopir->status_bayar == 'lunas'): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-blue-100 text-blue-700">
                                            -
                                        </span>
                                    <?php else: ?>
                                        <form action="<?php echo e(route('sopir.updateStatusBayar', $sopir->id)); ?>" method="POST" style="display: inline;" 
                                              onsubmit="return confirm('Yakin tandai pembayaran sopir <?php echo e($sopir->nama); ?> sudah lunas?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>
                                            <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-red-100 text-red-600 hover:bg-red-200 cursor-pointer transition-colors">
                                                <i class="bi bi-exclamation-circle-fill text-xs"></i> Belum dibayar
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>

                                <td class="px-4 py-3.5">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="javascript:void(0)"
                                            onclick="showDetailModal(<?php echo e($sopir->id); ?>)"
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-purple-100 text-purple-600 hover:bg-purple-200 transition-colors">
                                            <i class="fa fa-eye text-xs"></i> Detail
                                        </a>
                                        <button
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition-colors"
                                            onclick='triggerEdit(<?php echo $sopirJson; ?>)'>
                                            <i class="fa fa-edit text-xs"></i> Edit
                                        </button>
                                        <form action="<?php echo e(route('sopir.destroy', $sopir->id)); ?>" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus sopir ini?')" class="inline">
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
                                <td colspan="10" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center">
                                            <i class="bi bi-person-badge text-2xl text-gray-300"></i>
                                        </div>
                                        <p class="text-sm font-medium text-gray-500">Belum ada data sopir</p>
                                        <p class="text-xs text-gray-400">Klik "Tambah Sopir" untuk menambahkan data baru</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="py-3 border-t border-gray-100">
                    <?php if (isset($component)) { $__componentOriginal41032d87daf360242eb88dbda6c75ed1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal41032d87daf360242eb88dbda6c75ed1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination','data' => ['paginator' => $sopirs]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sopirs)]); ?>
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


    
    <div id="sopirModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30"
        style="backdrop-filter:blur(2px)">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto"
            style="animation:slideUp .2s ease">

            <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
                <div>
                    <h2 id="modalTitle" class="text-base font-bold text-gray-800">Tambah Sopir</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Isi data sopir dengan lengkap</p>
                </div>
                <button onclick="closeModal()"
                    class="text-gray-400 hover:text-red-500 transition-colors text-xl leading-none mt-0.5">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <form id="sopirForm" action="<?php echo e(route('sopir.store')); ?>" method="POST"
                enctype="multipart/form-data" class="px-6 py-5 space-y-5" onsubmit="cleanupEmptyFiles(event)">
                <?php echo csrf_field(); ?>
                <div id="methodContainer"></div>

                
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                        <i class="fa fa-user text-blue-500"></i> Data Pribadi & Pekerjaan
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama" id="f_nama" required
                                placeholder="Nama lengkap sopir"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">NIK</label>
                            <input type="text" name="nik" id="f_nik"
                                placeholder="Nomor Induk Kependudukan"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. KK</label>
                            <input type="text" name="kk" id="f_kk"
                                placeholder="Nomor Kartu Keluarga"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="f_jenis_kelamin"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="f_tempat_lahir"
                                placeholder="Kota/Kabupaten"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="f_tanggal_lahir"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Bergabung</label>
                            <input type="date" name="tanggal_bergabung" id="f_tanggal_bergabung"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tarif (Rp)</label>
                            <input type="number" name="tarif" id="f_tarif" min="0" step="1000"
                                placeholder="0 (opsional)"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Status Aktif <span class="text-red-500">*</span>
                            </label>
                            <select name="status_aktif" id="f_status_aktif" required
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="free">Free</option>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Tipe Kerja <span class="text-red-500">*</span>
                            </label>
                            <select name="status_kerja" id="f_status_kerja" required
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="on-call">On-Call</option>
                                <option value="freelance">Freelance</option>
                                <option value="probation">Probation</option>
                                <option value="permanent">Permanent</option>
                                <option value="contract">Contract</option>
                            </select>
                        </div>
                    </div>
                </div>

                
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                        <i class="fa fa-phone text-green-500"></i> Kontak & Alamat
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                No Telepon <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="no_telepon" id="f_no_telepon" required
                                placeholder="08xx-xxxx-xxxx"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                            <input type="email" name="email" id="f_email"
                                placeholder="email@example.com (opsional)"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea name="alamat" id="f_alamat" rows="2" required
                                placeholder="Jl. Nama Jalan, RT/RW, Kelurahan, Kecamatan, Kota"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                        <i class="fa fa-id-card text-purple-500"></i> Data SIM
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. SIM</label>
                            <input type="text" name="sim" id="f_sim"
                                placeholder="Nomor SIM"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis SIM</label>
                            <select name="jenis_sim" id="f_jenis_sim"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                                <option value="">-- Pilih --</option>
                                <option value="A">A</option>
                                <option value="B1">B1</option>
                                <option value="B2">B2</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Masa Berlaku SIM</label>
                            <input type="date" name="masa_berlaku_sim" id="f_masa_berlaku_sim"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                    </div>
                </div>

                
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                    <h3 class="text-xs font-semibold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                        <i class="fa fa-university text-orange-500"></i> Data Bank
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Nama Bank <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama_bank" id="f_nama_bank" required
                                placeholder="Contoh: BCA, Mandiri, BRI"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                No Rekening <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="no_rekening" id="f_no_rekening" required
                                placeholder="Nomor rekening"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                        </div>
                    </div>
                </div>

                
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                        <i class="fa fa-paperclip text-red-500"></i> File Lampiran
                    </h3>
                    <input type="file" name="attachments[]" id="f_attachments" multiple
                        accept="image/*,.pdf,.doc,.docx"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1.5">Bisa upload lebih dari 1 file (KTP, KK, SIM, dll). Maks 5MB per file.</p>
                    <div id="currentAttachments" class="mt-2 space-y-1"></div>
                </div>

                
                <div class="border border-gray-200 rounded-lg p-4 bg-gradient-to-br from-green-50 to-blue-50">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                            <i class="fa fa-users text-green-500"></i> Data Keluarga (Opsional)
                        </h3>
                        <button type="button" onclick="tambahKeluargaRow()"
                            class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                            <i class="fa fa-plus text-xs"></i> Tambah Anggota
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mb-3">Anda bisa menambahkan data anggota keluarga langsung di sini</p>
                    
                    <div id="keluargaRowsContainer" class="space-y-3">
                        <!-- Dynamic rows akan ditambahkan di sini -->
                    </div>
                    
                    <div id="emptyKeluargaMessage" class="text-center py-4 text-xs text-gray-400">
                        Belum ada data keluarga. Klik "Tambah Anggota" untuk menambahkan.
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors duration-150 flex items-center justify-center gap-2">
                        <i class="fa fa-save text-sm"></i> Simpan Data Sopir
                    </button>
                </div>
            </form>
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
                        <p class="text-xs text-gray-500 mt-0.5"><?php echo e(session('success')); ?></p>
                    </div>
                <?php else: ?>
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 text-xl">
                        <i class="fa fa-exclamation-circle"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800">Terjadi Kesalahan!</p>
                        <?php if(session('error')): ?>
                            <p class="text-xs text-gray-500 mt-0.5"><?php echo e(session('error')); ?></p>
                        <?php else: ?>
                            <ul class="text-xs text-gray-500 mt-0.5 list-disc ml-4 space-y-0.5">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($e); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <button onclick="closeAlert()"
                    class="text-gray-400 hover:text-gray-600 text-lg leading-none mt-0.5 flex-shrink-0">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
    <?php endif; ?>


    
    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30"
        style="backdrop-filter:blur(2px)">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto"
            style="animation:slideUp .2s ease">

            <div class="flex items-start justify-between px-6 py-5 border-b border-gray-100 sticky top-0 bg-white z-10">
                <div>
                    <h2 class="text-base font-bold text-gray-800">Detail Sopir</h2>
                    <p class="text-xs text-gray-500 mt-0.5" id="detailSopirNama">-</p>
                </div>
                <button onclick="closeDetailModal()"
                    class="text-gray-400 hover:text-red-500 transition-colors text-xl leading-none mt-0.5">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4" id="detailContent">
                <div class="text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <p class="text-sm text-gray-500 mt-2">Memuat data...</p>
                </div>
            </div>

        </div>
    </div>

    <style>
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
    // ── CLEANUP EMPTY FILE INPUTS BEFORE SUBMIT ──────────────────
    function cleanupEmptyFiles(e) {
        // Hapus file input sopir yang kosong (hanya yang ID f_attachments)
        const sopirAttachments = document.getElementById('f_attachments');
        if (sopirAttachments && sopirAttachments.files.length === 0) {
            sopirAttachments.disabled = true; // Disable instead of removing name
        }

        // Hapus file input keluarga yang kosong
        const keluargaFileInputs = document.querySelectorAll('input[type="file"][name^="keluarga"]');
        keluargaFileInputs.forEach(input => {
            if (input.files.length === 0) {
                input.disabled = true; // Disable instead of removing name
            }
        });
    }

    // ── SOPIR MODAL ──────────────────────────────────────────────
    const sopirModal     = document.getElementById('sopirModal');
    const sopirForm      = document.getElementById('sopirForm');
    const methodContainer = document.getElementById('methodContainer');
    let keluargaRowCounter = 0;

    function openModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Sopir';
        sopirForm.action = '<?php echo e(route("sopir.store")); ?>';
        methodContainer.innerHTML = '';
        sopirForm.reset();
        document.getElementById('currentAttachments').innerHTML = '';
        
        // Re-enable all file inputs
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.disabled = false;
        });
        
        // Reset keluarga rows
        keluargaRowCounter = 0;
        document.getElementById('keluargaRowsContainer').innerHTML = '';
        document.getElementById('emptyKeluargaMessage').style.display = 'block';
        
        sopirModal.classList.remove('hidden');
        sopirModal.classList.add('flex');
    }

    function closeModal() {
        sopirModal.classList.add('hidden');
        sopirModal.classList.remove('flex');
    }

    sopirModal.addEventListener('click', function(e) {
        if (e.target === sopirModal) closeModal();
    });

    // ── DYNAMIC KELUARGA ROWS ──────────────────────────────────────
    function tambahKeluargaRow() {
        keluargaRowCounter++;
        const container = document.getElementById('keluargaRowsContainer');
        const emptyMsg = document.getElementById('emptyKeluargaMessage');
        
        const rowHtml = `
            <div class="keluarga-row border border-gray-300 rounded-lg p-3 bg-white relative" data-row="${keluargaRowCounter}">
                <button type="button" onclick="hapusKeluargaRow(${keluargaRowCounter})"
                    class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-sm">
                    <i class="fa fa-times-circle"></i>
                </button>
                
                <h4 class="text-xs font-bold text-gray-600 mb-2 flex items-center gap-1">
                    <i class="fa fa-user text-green-500 text-[10px]"></i> Anggota Keluarga #${keluargaRowCounter}
                </h4>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="keluarga[${keluargaRowCounter}][nama_keluarga]" required
                            placeholder="Nama lengkap"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Hubungan <span class="text-red-500">*</span>
                        </label>
                        <select name="keluarga[${keluargaRowCounter}][hubungan_keluarga]" required
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                            <option value="">-- Pilih --</option>
                            <option value="Suami">Suami</option>
                            <option value="Istri">Istri</option>
                            <option value="Anak Kandung">Anak Kandung</option>
                            <option value="Anak Tiri">Anak Tiri</option>
                            <option value="Ayah Kandung">Ayah Kandung</option>
                            <option value="Ibu Kandung">Ibu Kandung</option>
                            <option value="Ayah Tiri">Ayah Tiri</option>
                            <option value="Ibu Tiri">Ibu Tiri</option>
                            <option value="Kakak Kandung">Kakak Kandung</option>
                            <option value="Adik Kandung">Adik Kandung</option>
                            <option value="Kakak Tiri">Kakak Tiri</option>
                            <option value="Adik Tiri">Adik Tiri</option>
                            <option value="Mertua">Mertua</option>
                            <option value="Kakek">Kakek</option>
                            <option value="Nenek">Nenek</option>
                            <option value="Cucu">Cucu</option>
                            <option value="Keponakan">Keponakan</option>
                            <option value="Sepupu">Sepupu</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select name="keluarga[${keluargaRowCounter}][jk_keluarga]" required
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK</label>
                        <input type="text" name="keluarga[${keluargaRowCounter}][nik]"
                            placeholder="Nomor NIK"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label>
                        <input type="text" name="keluarga[${keluargaRowCounter}][no_hp]"
                            placeholder="08xx-xxxx-xxxx"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir</label>
                        <input type="text" name="keluarga[${keluargaRowCounter}][tempat_lahir]"
                            placeholder="Kota/Kabupaten"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Lahir</label>
                        <input type="date" name="keluarga[${keluargaRowCounter}][tanggal_lahir]"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat</label>
                        <textarea name="keluarga[${keluargaRowCounter}][alamat_keluarga]" rows="1"
                            placeholder="Alamat lengkap (opsional)"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200 resize-none"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">File Lampiran</label>
                        <input type="file" name="keluarga[${keluargaRowCounter}][attachments][]" multiple
                            accept="image/*,.pdf,.doc,.docx"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200 file:mr-2 file:py-0.5 file:px-2 file:rounded file:border-0 file:text-xs file:bg-green-50 file:text-green-600">
                        <p class="text-[10px] text-gray-400 mt-0.5">KTP, KK, dll. Maks 5MB per file.</p>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', rowHtml);
        emptyMsg.style.display = 'none';
    }

    function hapusKeluargaRow(rowId) {
        const row = document.querySelector(`[data-row="${rowId}"]`);
        if (row) {
            row.remove();
        }
        
        // Show empty message if no rows left
        const container = document.getElementById('keluargaRowsContainer');
        const emptyMsg = document.getElementById('emptyKeluargaMessage');
        if (container.children.length === 0) {
            emptyMsg.style.display = 'block';
        }
    }

    // sopir = plain JS object (dari json_encode di Blade, bukan PHP object)
    function triggerEdit(sopir) {
        document.getElementById('modalTitle').innerText = 'Edit Sopir';
        sopirForm.action = '/admin/sopir/' + sopir.id;
        methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

        // Re-enable all file inputs
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.disabled = false;
        });

        // Data Pribadi
        document.getElementById('f_nama').value          = sopir.nama          ?? '';
        document.getElementById('f_nik').value           = sopir.nik           ?? '';
        document.getElementById('f_kk').value            = sopir.kk            ?? '';
        document.getElementById('f_jenis_kelamin').value = sopir.jenis_kelamin ?? '';
        document.getElementById('f_tempat_lahir').value  = sopir.tempat_lahir  ?? '';
        document.getElementById('f_tanggal_lahir').value = sopir.tanggal_lahir ?? '';
        
        // Kontak
        document.getElementById('f_no_telepon').value    = sopir.no_telepon    ?? '';
        document.getElementById('f_email').value         = sopir.email         ?? '';
        document.getElementById('f_alamat').value        = sopir.alamat        ?? '';
        
        // SIM & Pekerjaan
        document.getElementById('f_sim').value               = sopir.sim               ?? '';
        document.getElementById('f_jenis_sim').value         = sopir.jenis_sim         ?? '';
        document.getElementById('f_masa_berlaku_sim').value  = sopir.masa_berlaku_sim  ?? '';
        document.getElementById('f_tanggal_bergabung').value = sopir.tanggal_bergabung ?? '';
        document.getElementById('f_tarif').value             = sopir.tarif             ?? '';
        
        // Bank & Status
        document.getElementById('f_nama_bank').value     = sopir.nama_bank     ?? '';
        document.getElementById('f_no_rekening').value   = sopir.no_rekening   ?? '';
        document.getElementById('f_status_aktif').value  = sopir.status_aktif  ?? 'free';
        document.getElementById('f_status_kerja').value  = sopir.status_kerja  ?? 'on-call';

        // Tampilkan file lampiran yang sudah ada
        const attEl = document.getElementById('currentAttachments');
        if (sopir.attachments && sopir.attachments.length > 0) {
            let html = '<p class="text-xs font-semibold text-gray-600 mb-1">File saat ini:</p>';
            sopir.attachments.forEach(function(att) {
                html += `
                    <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded px-2 py-1.5 text-xs mb-1">
                        <span class="text-gray-600 truncate mr-2">${att}</span>
                        <button type="button"
                            onclick="deleteAttachment(${sopir.id}, '${att}')"
                            class="text-red-500 hover:text-red-700 flex-shrink-0">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>`;
            });
            attEl.innerHTML = html;
        } else {
            attEl.innerHTML = '';
        }

        // Load data keluarga untuk edit
        loadKeluargaForEdit(sopir.id);

        sopirModal.classList.remove('hidden');
        sopirModal.classList.add('flex');
    }

    function loadKeluargaForEdit(sopirId) {
        // Reset keluarga rows
        keluargaRowCounter = 0;
        document.getElementById('keluargaRowsContainer').innerHTML = '';
        document.getElementById('emptyKeluargaMessage').style.display = 'block';

        // Fetch keluarga data
        fetch('/admin/sopir/' + sopirId + '/keluarga', {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                data.data.forEach(function(k) {
                    tambahKeluargaRowWithData(k);
                });
            }
        })
        .catch(() => console.log('Gagal memuat data keluarga'));
    }

    function tambahKeluargaRowWithData(keluargaData) {
        keluargaRowCounter++;
        const container = document.getElementById('keluargaRowsContainer');
        const emptyMsg = document.getElementById('emptyKeluargaMessage');
        
        const rowHtml = `
            <div class="keluarga-row border border-gray-300 rounded-lg p-3 bg-white relative" data-row="${keluargaRowCounter}">
                <input type="hidden" name="keluarga[${keluargaRowCounter}][id]" value="${keluargaData.id || ''}">
                <button type="button" onclick="hapusKeluargaRow(${keluargaRowCounter})"
                    class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-sm">
                    <i class="fa fa-times-circle"></i>
                </button>
                
                <h4 class="text-xs font-bold text-gray-600 mb-2 flex items-center gap-1">
                    <i class="fa fa-user text-green-500 text-[10px]"></i> Anggota Keluarga #${keluargaRowCounter}
                </h4>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="keluarga[${keluargaRowCounter}][nama_keluarga]" required
                            value="${keluargaData.nama_keluarga || ''}"
                            placeholder="Nama lengkap"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Hubungan <span class="text-red-500">*</span>
                        </label>
                        <select name="keluarga[${keluargaRowCounter}][hubungan_keluarga]" required
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                            <option value="">-- Pilih --</option>
                            ${getHubunganOptions(keluargaData.hubungan_keluarga)}
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select name="keluarga[${keluargaRowCounter}][jk_keluarga]" required
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" ${keluargaData.jk_keluarga === 'Laki-laki' ? 'selected' : ''}>Laki-laki</option>
                            <option value="Perempuan" ${keluargaData.jk_keluarga === 'Perempuan' ? 'selected' : ''}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK</label>
                        <input type="text" name="keluarga[${keluargaRowCounter}][nik]"
                            value="${keluargaData.nik || ''}"
                            placeholder="Nomor NIK"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label>
                        <input type="text" name="keluarga[${keluargaRowCounter}][no_hp]"
                            value="${keluargaData.no_hp || ''}"
                            placeholder="08xx-xxxx-xxxx"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir</label>
                        <input type="text" name="keluarga[${keluargaRowCounter}][tempat_lahir]"
                            value="${keluargaData.tempat_lahir || ''}"
                            placeholder="Kota/Kabupaten"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Lahir</label>
                        <input type="date" name="keluarga[${keluargaRowCounter}][tanggal_lahir]"
                            value="${keluargaData.tanggal_lahir || ''}"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat</label>
                        <textarea name="keluarga[${keluargaRowCounter}][alamat_keluarga]" rows="1"
                            placeholder="Alamat lengkap (opsional)"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200 resize-none">${keluargaData.alamat_keluarga || ''}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">File Lampiran</label>
                        ${keluargaData.file_attachments && keluargaData.file_attachments.length > 0 ? 
                            '<div class="mb-2 text-xs text-gray-600">File saat ini: ' + keluargaData.file_attachments.join(', ') + '</div>' : ''}
                        <input type="file" name="keluarga[${keluargaRowCounter}][attachments][]" multiple
                            accept="image/*,.pdf,.doc,.docx"
                            class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-200 file:mr-2 file:py-0.5 file:px-2 file:rounded file:border-0 file:text-xs file:bg-green-50 file:text-green-600">
                        <p class="text-[10px] text-gray-400 mt-0.5">Upload file baru jika ingin mengganti. Maks 5MB per file.</p>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', rowHtml);
        emptyMsg.style.display = 'none';
    }

    function getHubunganOptions(selected) {
        const options = [
            'Suami', 'Istri', 'Anak Kandung', 'Anak Tiri',
            'Ayah Kandung', 'Ibu Kandung', 'Ayah Tiri', 'Ibu Tiri',
            'Kakak Kandung', 'Adik Kandung', 'Kakak Tiri', 'Adik Tiri',
            'Mertua', 'Kakek', 'Nenek', 'Cucu', 'Keponakan', 'Sepupu', 'Lainnya'
        ];
        return options.map(opt => 
            `<option value="${opt}" ${selected === opt ? 'selected' : ''}>${opt}</option>`
        ).join('');
    }

    function deleteAttachment(sopirId, filename) {
        if (!confirm('Hapus file "' + filename + '"?')) return;
        fetch('/admin/sopir/' + sopirId + '/delete-attachment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ filename: filename })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menghapus file');
            }
        })
        .catch(() => alert('Gagal menghapus file'));
    }


    // ── SEARCH (client-side untuk current page) ──────────────────
    document.getElementById('searchInput').addEventListener('input', function() {
        const kw = this.value.toLowerCase();
        document.querySelectorAll('#sopirTableBody tr[data-search]').forEach(row => {
            row.style.display = row.dataset.search.includes(kw) ? '' : 'none';
        });
    });


    // ── POPUP ALERT ──────────────────────────────────────────────
    (function() {
        const overlay = document.getElementById('alertOverlay');
        const box     = document.getElementById('alertBox');
        if (!overlay) return;
        setTimeout(() => {
            overlay.style.opacity = '1';
            overlay.style.pointerEvents = 'auto';
            box.style.transform = 'translateY(0)';
        }, 80);
        const timer = setTimeout(closeAlert, 4500);
        overlay.addEventListener('click', e => { if (e.target === overlay) closeAlert(); });
        function closeAlert() {
            clearTimeout(timer);
            overlay.style.opacity = '0';
            overlay.style.pointerEvents = 'none';
            box.style.transform = 'translateY(-16px)';
        }
        window.closeAlert = closeAlert;
    })();

    // Auto-reopen modal tambah saat ada validation error
    <?php if($errors->any() && !session('success')): ?>
    document.addEventListener('DOMContentLoaded', openModal);
    <?php endif; ?>

    // ── DETAIL MODAL ──────────────────────────────────────────────
    const detailModal = document.getElementById('detailModal');

    function showDetailModal(sopirId) {
        detailModal.classList.remove('hidden');
        detailModal.classList.add('flex');
        
        // Fetch data sopir
        fetch('/admin/sopir/' + sopirId, {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                renderDetailContent(data.data);
            } else {
                document.getElementById('detailContent').innerHTML = `
                    <div class="text-center py-8">
                        <i class="fa fa-exclamation-circle text-4xl text-red-400"></i>
                        <p class="text-sm text-gray-500 mt-2">Gagal memuat data</p>
                    </div>`;
            }
        })
        .catch(() => {
            document.getElementById('detailContent').innerHTML = `
                <div class="text-center py-8">
                    <i class="fa fa-exclamation-circle text-4xl text-red-400"></i>
                    <p class="text-sm text-gray-500 mt-2">Terjadi kesalahan</p>
                </div>`;
        });
    }

    function closeDetailModal() {
        detailModal.classList.add('hidden');
        detailModal.classList.remove('flex');
    }

    detailModal.addEventListener('click', function(e) {
        if (e.target === detailModal) closeDetailModal();
    });

    function renderDetailContent(sopir) {
        document.getElementById('detailSopirNama').innerText = sopir.nama;
        
        const statusAktifBadge = sopir.status_aktif === 'aktif' 
            ? '<span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-green-100 text-green-700"><i class="bi bi-circle-fill text-[6px]"></i> Aktif</span>'
            : sopir.status_aktif === 'free'
            ? '<span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-500"><i class="bi bi-circle text-[6px]"></i> Free</span>'
            : '<span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-red-100 text-red-600"><i class="bi bi-x-circle text-[8px]"></i> Nonaktif</span>';

        const statusKerjaLabels = {
            'on-call': 'On-Call',
            'freelance': 'Freelance',
            'probation': 'Probation',
            'permanent': 'Permanent',
            'contract': 'Contract',
        };
        const statusKerjaColors = {
            'on-call': 'bg-blue-100 text-blue-700',
            'freelance': 'bg-purple-100 text-purple-700',
            'probation': 'bg-yellow-100 text-yellow-700',
            'permanent': 'bg-green-100 text-green-700',
            'contract': 'bg-orange-100 text-orange-700',
        };
        const statusKerjaBadge = `<span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold ${statusKerjaColors[sopir.status_aktif] || 'bg-gray-100 text-gray-600'}">${statusKerjaLabels[sopir.status_kerja] || sopir.status_kerja}</span>`;

        const html = `
            
            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-user text-blue-500"></i> Data Pribadi & Pekerjaan
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">NIK</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.nik || '-'}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">No. KK</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.kk || '-'}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Jenis Kelamin</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.jenis_kelamin || '-'}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Tempat, Tanggal Lahir</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.tempat_lahir || '-'}${sopir.tanggal_lahir ? ', ' + sopir.tanggal_lahir : ''}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">No Telepon</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.no_telepon}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Email</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.email || '-'}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Tanggal Bergabung</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.tanggal_bergabung || '-'}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Tarif</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.tarif || '-'}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Status</p>
                        <div class="flex gap-2 mt-1">
                            ${statusAktifBadge}
                            ${statusKerjaBadge}
                        </div>
                    </div>
                    <div class="md:col-span-3">
                        <p class="text-xs font-semibold text-gray-400 uppercase">Alamat</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.alamat}</p>
                    </div>
                </div>
            </div>

            
            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-id-card text-purple-500"></i> Data SIM
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">No. SIM</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.sim || '-'}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Jenis SIM</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.jenis_sim || '-'}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Masa Berlaku SIM</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.masa_berlaku_sim || '-'}</p>
                    </div>
                </div>
            </div>

            
            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-university text-orange-500"></i> Data Bank & Lampiran
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">Nama Bank</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.nama_bank}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase">No Rekening</p>
                        <p class="text-sm text-gray-700 mt-1">${sopir.no_rekening}</p>
                    </div>
                </div>
                
                ${sopir.attachments && sopir.attachments.length > 0 ? `
                    <div class="border-t border-gray-100 pt-3">
                        <p class="text-xs font-semibold text-gray-600 mb-2">File Lampiran Sopir</p>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                            ${sopir.attachments.map(file => {
                                const isImg = /\.(jpg|jpeg|png|gif|webp)$/i.test(file);
                                // Extract display name: try to remove timestamp_uniqid_ prefix, if not found use full name
                                let displayName = file;
                                const match = file.match(/^\d+_[a-f0-9]+_(.+)$/i);
                                if (match) {
                                    displayName = match[1]; // has original name
                                }
                                return isImg
                                    ? `<a href="/sopir/attachments/${file}" target="_blank" class="block border border-gray-200 rounded-lg overflow-hidden hover:border-blue-400 transition-colors" title="${displayName}">
                                        <img src="/sopir/attachments/${file}" alt="${displayName}" class="w-full h-24 object-cover">
                                        <div class="px-2 py-1 bg-gray-50 border-t border-gray-200">
                                            <p class="text-[10px] text-gray-600 truncate">${displayName}</p>
                                        </div>
                                    </a>`
                                    : `<a href="/sopir/attachments/${file}" target="_blank" class="flex flex-col gap-1 p-3 border border-gray-200 rounded-lg hover:border-blue-400 transition-colors" title="${displayName}">
                                        <i class="fa fa-file-alt text-blue-400 text-2xl mx-auto"></i>
                                        <span class="text-[10px] text-gray-600 text-center truncate">${displayName.length > 20 ? displayName.substring(0, 20) + '...' : displayName}</span>
                                    </a>`;
                            }).join('')}
                        </div>
                    </div>
                ` : ''}
            </div>

            
            <div class="border border-gray-200 rounded-lg p-4 bg-gradient-to-br from-green-50 to-blue-50">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                    <i class="fa fa-users text-green-500"></i> Data Keluarga
                </h3>

                ${sopir.keluargas && sopir.keluargas.length > 0 ? `
                    <div class="space-y-3">
                        ${sopir.keluargas.map(keluarga => `
                            <div class="border border-gray-300 rounded-lg p-3 bg-white">
                                <div class="flex items-start justify-between mb-2">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h4 class="font-semibold text-sm text-gray-800">${keluarga.nama_keluarga}</h4>
                                            <span class="text-xs px-2 py-0.5 rounded-lg bg-blue-100 text-blue-700">${keluarga.hubungan_keluarga}</span>
                                            <span class="text-xs px-2 py-0.5 rounded-lg bg-purple-100 text-purple-700">${keluarga.jk_keluarga}</span>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2 text-xs text-gray-600">
                                            ${keluarga.nik ? `<div><strong>NIK:</strong> ${keluarga.nik}</div>` : ''}
                                            ${keluarga.no_hp ? `<div><strong>HP:</strong> ${keluarga.no_hp}</div>` : ''}
                                            ${keluarga.tempat_lahir || keluarga.tanggal_lahir ? 
                                                `<div><strong>TTL:</strong> ${keluarga.tempat_lahir || ''}${keluarga.tanggal_lahir ? ', ' + keluarga.tanggal_lahir : ''}</div>` 
                                            : ''}
                                            ${keluarga.alamat_keluarga ? 
                                                `<div class="md:col-span-3"><strong>Alamat:</strong> ${keluarga.alamat_keluarga}</div>` 
                                            : ''}
                                        </div>
                                        
                                        ${keluarga.file_attachments && keluarga.file_attachments.length > 0 ? `
                                            <div class="mt-2 pt-2 border-t border-gray-100">
                                                <p class="text-xs font-semibold text-gray-500 mb-1">File Lampiran:</p>
                                                <div class="flex flex-wrap gap-1">
                                                    ${keluarga.file_attachments.map(file => {
                                                        // Extract display name
                                                        let displayName = file;
                                                        const match = file.match(/^\d+_[a-f0-9]+_(.+)$/i);
                                                        if (match) {
                                                            displayName = match[1];
                                                        }
                                                        return `<a href="/sopir/keluarga_attachments/${file}" target="_blank"
                                                            class="text-xs text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1"
                                                            title="${displayName}">
                                                            <i class="fa fa-file-alt text-[10px]"></i>${displayName.substring(0, 25)}${displayName.length > 25 ? '...' : ''}
                                                        </a>`;
                                                    }).join('')}
                                                </div>
                                            </div>
                                        ` : ''}
                                    </div>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                ` : `
                    <div class="text-center py-8">
                        <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-2">
                            <i class="fa fa-users text-xl text-gray-300"></i>
                        </div>
                        <p class="text-xs font-medium text-gray-500">Belum ada data keluarga</p>
                    </div>
                `}
            </div>
        `;
        
        document.getElementById('detailContent').innerHTML = html;
    }
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/sopir/index.blade.php ENDPATH**/ ?>