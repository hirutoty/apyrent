
<div>
    <nav class="inline-flex gap-1 bg-gray-100 rounded-xl p-1">
        <?php
            $navItems = [
                ['label' => 'Service History',  'url' => '/admin/service-history',    'icon' => 'bi bi-clock-history', 'role' => null],
                ['label' => 'Service Asuransi', 'url' => '/admin/service-asuransi',   'icon' => 'bi bi-shield-fill-check', 'role' => null],
                ['label' => 'Service Incident', 'url' => '/admin/service-incident',   'icon' => 'bi bi-exclamation-triangle-fill', 'role' => null],
                ['label' => 'Reminder Service', 'url' => '/admin/reminder-service',   'icon' => 'bi bi-bell-fill', 'role' => null],
                ['label' => 'Ceklist Kondisi',  'url' => '/admin/ceklist-kondisi',    'icon' => 'bi bi-clipboard-check-fill', 'role' => null],
                ['label' => 'Kategori Service', 'url' => '/admin/service-categories', 'icon' => 'bi bi-tags-fill', 'role' => 'superadmin'],
            ];
        ?>
        <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(!isset($item['role']) || (isset($item['role']) && auth()->user()->role === $item['role'])): ?>
                <?php 
                    $isActiveTab = request()->is(ltrim($item['url'], '/')) || request()->is(ltrim($item['url'], '/') . '/*');
                    // Override dengan parameter $activeTab jika ada
                    if (isset($activeTab)) {
                        $isActiveTab = match($activeTab) {
                            'history' => $item['url'] === '/admin/service-history',
                            'asuransi' => $item['url'] === '/admin/service-asuransi',
                            'incident' => $item['url'] === '/admin/service-incident',
                            'reminder' => $item['url'] === '/admin/reminder-service',
                            'ceklist' => $item['url'] === '/admin/ceklist-kondisi',
                            'categories' => $item['url'] === '/admin/service-categories',
                            default => $isActiveTab
                        };
                    }
                ?>
                <a href="<?php echo e($item['url']); ?>"
                    class="flex items-center gap-2 px-4 py-2 text-sm font-semibold whitespace-nowrap rounded-lg transition-all duration-150
                        <?php echo e($isActiveTab ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700 hover:bg-white/60'); ?>">
                    <i class="<?php echo e($item['icon']); ?>"></i> <?php echo e($item['label']); ?>

                </a>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
</div>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/admin/service/_nav_tabs.blade.php ENDPATH**/ ?>