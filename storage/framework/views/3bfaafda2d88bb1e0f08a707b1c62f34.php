<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => 'chartContainer',
    'period' => '',
    'pieTitle' => 'Distribusi',
    'pieId' => 'pieChart',
    'barTitle' => 'Perbandingan',
    'barId' => 'barChart',
    'lineTitle' => 'Trend',
    'lineId' => 'lineChart',
    'showStats' => true,
    'statsData' => [],
    'containerClass' => '',
    'layout' => 'grid',
    'showPie' => true,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'id' => 'chartContainer',
    'period' => '',
    'pieTitle' => 'Distribusi',
    'pieId' => 'pieChart',
    'barTitle' => 'Perbandingan',
    'barId' => 'barChart',
    'lineTitle' => 'Trend',
    'lineId' => 'lineChart',
    'showStats' => true,
    'statsData' => [],
    'containerClass' => '',
    'layout' => 'grid',
    'showPie' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div id="<?php echo e($id); ?>" class="<?php echo e($containerClass); ?>">

    <?php if($layout === 'stacked'): ?>
    

        
        <div class="chart-card chart-fade-in mb-4">
            <div class="chart-card-header">
                <div><h3 class="chart-card-title"><?php echo e($barTitle); ?></h3></div>
                <div class="chart-card-icon bg-green-50 text-green-600"><i class="fa fa-chart-bar"></i></div>
            </div>
            <div id="<?php echo e($barId); ?>_scrollOuter" class="chart-scroll-outer" style="overflow-x:auto;overflow-y:hidden;">
                <div id="<?php echo e($barId); ?>_scrollInner" style="min-width:100%;height:260px;position:relative;">
                    <canvas id="<?php echo e($barId); ?>" class="chart-canvas" style="height:260px;"></canvas>
                </div>
            </div>
        </div>

        
        <?php if($showPie): ?>
        <div class="chart-card chart-fade-in mb-4" style="animation-delay:0.1s">
            <div class="chart-card-header">
                <div><h3 class="chart-card-title"><?php echo e($pieTitle); ?></h3></div>
                <div class="chart-card-icon bg-blue-50 text-blue-600"><i class="fa fa-chart-pie"></i></div>
            </div>
            
            <div class="chart-canvas-wrapper--pie" style="max-width:380px;margin:0 auto;">
                <canvas id="<?php echo e($pieId); ?>" class="chart-canvas"></canvas>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="chart-card chart-fade-in mb-6" style="animation-delay:0.2s">
            <div class="chart-card-header">
                <div><h3 class="chart-card-title"><?php echo e($lineTitle); ?></h3></div>
                <div class="chart-card-icon bg-purple-50 text-purple-600"><i class="fa fa-chart-line"></i></div>
            </div>
            <div id="<?php echo e($lineId); ?>_scrollOuter" class="chart-scroll-outer" style="overflow-x:auto;overflow-y:hidden;">
                <div id="<?php echo e($lineId); ?>_scrollInner" style="min-width:100%;height:260px;position:relative;">
                    <canvas id="<?php echo e($lineId); ?>" class="chart-canvas" style="height:260px;"></canvas>
                </div>
            </div>
        </div>

    <?php elseif($layout === 'bar-top'): ?>
    

        
        <div class="chart-card chart-fade-in mb-4">
            <div class="chart-card-header">
                <div><h3 class="chart-card-title"><?php echo e($barTitle); ?></h3></div>
                <div class="chart-card-icon bg-green-50 text-green-600"><i class="fa fa-chart-bar"></i></div>
            </div>
            <div id="<?php echo e($barId); ?>_scrollOuter" class="chart-scroll-outer" style="overflow-x:auto;overflow-y:hidden;">
                <div id="<?php echo e($barId); ?>_scrollInner" style="min-width:100%;height:220px;position:relative;">
                    <canvas id="<?php echo e($barId); ?>" class="chart-canvas" style="height:220px;"></canvas>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-2 gap-4 mb-6">

            
            <?php if($showPie): ?>
            <div class="chart-card chart-fade-in" style="animation-delay:0.1s">
                <div class="chart-card-header">
                    <div><h3 class="chart-card-title"><?php echo e($pieTitle); ?></h3></div>
                    <div class="chart-card-icon bg-blue-50 text-blue-600"><i class="fa fa-chart-pie"></i></div>
                </div>
                <div class="chart-canvas-wrapper--pie" style="max-width:300px;margin:0 auto;">
                    <canvas id="<?php echo e($pieId); ?>" class="chart-canvas"></canvas>
                </div>
            </div>
            <?php endif; ?>

            
            <div class="chart-card chart-fade-in" style="animation-delay:0.2s">
                <div class="chart-card-header">
                    <div><h3 class="chart-card-title"><?php echo e($lineTitle); ?></h3></div>
                    <div class="chart-card-icon bg-purple-50 text-purple-600"><i class="fa fa-chart-line"></i></div>
                </div>
                <div class="chart-canvas-wrapper">
                    <canvas id="<?php echo e($lineId); ?>" class="chart-canvas"></canvas>
                </div>
            </div>

        </div>

    <?php else: ?>
    
    <div class="chart-grid grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        
        <?php if($showPie): ?>
        <div class="chart-card chart-fade-in">
            <div class="chart-card-header">
                <div><h3 class="chart-card-title"><?php echo e($pieTitle); ?></h3></div>
                <div class="chart-card-icon bg-blue-50 text-blue-600"><i class="fa fa-chart-pie"></i></div>
            </div>
            <div class="chart-canvas-wrapper--pie" style="max-width:300px;margin:0 auto;">
                <canvas id="<?php echo e($pieId); ?>" class="chart-canvas"></canvas>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="chart-card chart-fade-in" style="animation-delay:0.1s">
            <div class="chart-card-header">
                <div><h3 class="chart-card-title"><?php echo e($barTitle); ?></h3></div>
                <div class="chart-card-icon bg-green-50 text-green-600"><i class="fa fa-chart-bar"></i></div>
            </div>
            <div class="chart-canvas-wrapper">
                <canvas id="<?php echo e($barId); ?>" class="chart-canvas"></canvas>
            </div>
        </div>

        
        <div class="chart-card chart-fade-in" style="animation-delay:0.2s">
            <div class="chart-card-header">
                <div><h3 class="chart-card-title"><?php echo e($lineTitle); ?></h3></div>
                <div class="chart-card-icon bg-purple-50 text-purple-600"><i class="fa fa-chart-line"></i></div>
            </div>
            <div class="chart-canvas-wrapper">
                <canvas id="<?php echo e($lineId); ?>" class="chart-canvas"></canvas>
            </div>
        </div>

    </div>
    <?php endif; ?>

    
    <?php if($showStats && !empty($statsData)): ?>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php $__currentLoopData = $statsData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="chart-stat-card bg-white rounded-xl border border-gray-100 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <div class="flex-1">
                    <p class="text-xs text-gray-500 font-medium"><?php echo e($stat['label'] ?? 'Metric'); ?></p>
                    <p class="chart-stat-value text-2xl font-bold mt-1" style="color: <?php echo e($stat['color'] ?? '#4f6ef7'); ?>">
                        <?php echo e($stat['value'] ?? '0'); ?>

                    </p>
                </div>
                <?php if(isset($stat['icon'])): ?>
                <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                     style="background-color: <?php echo e($stat['iconBg'] ?? '#eef1ff'); ?>; color: <?php echo e($stat['color'] ?? '#4f6ef7'); ?>">
                    <i class="<?php echo e($stat['icon']); ?>"></i>
                </div>
                <?php endif; ?>
            </div>
            <?php if(isset($stat['trend'])): ?>
            <div class="flex items-center gap-2 mt-2">
                <span class="chart-trend <?php echo e($stat['trend'] > 0 ? 'chart-trend-up' : ($stat['trend'] < 0 ? 'chart-trend-down' : 'chart-trend-neutral')); ?>">
                    <?php if($stat['trend'] > 0): ?>
                        <i class="fa fa-arrow-up text-xs"></i> +<?php echo e(abs($stat['trend'])); ?>%
                    <?php elseif($stat['trend'] < 0): ?>
                        <i class="fa fa-arrow-down text-xs"></i> <?php echo e($stat['trend']); ?>%
                    <?php else: ?>
                        <i class="fa fa-minus text-xs"></i> 0%
                    <?php endif; ?>
                </span>
                <span class="text-xs text-gray-500">vs bulan lalu</span>
            </div>
            <?php endif; ?>
            <?php if(isset($stat['badge'])): ?>
            <div class="mt-2">
                <span class="chart-badge chart-badge-<?php echo e($stat['badgeType'] ?? 'info'); ?>">
                    <?php echo e($stat['badge']); ?>

                </span>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

</div>


<?php echo e($slot ?? ''); ?>

<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/components/chart-container.blade.php ENDPATH**/ ?>