<?php if($paginator && method_exists($paginator, 'hasPages') && $paginator->hasPages()): ?>
    <?php
        $currentPage  = $paginator->currentPage();
        $lastPage     = $paginator->lastPage();
        $from         = $paginator->firstItem();
        $to           = $paginator->lastItem();
        $total        = $paginator->total();

        // Build window of page numbers around current page
        $window = 2; // pages on each side of current
        $pages  = [];
        for ($i = 1; $i <= $lastPage; $i++) {
            if ($i === 1 || $i === $lastPage || ($i >= $currentPage - $window && $i <= $currentPage + $window)) {
                $pages[] = $i;
            }
        }
    ?>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-3">
        
        <p class="text-xs text-gray-500">
            Menampilkan <span class="font-semibold text-gray-700"><?php echo e($from); ?></span>
            &ndash;
            <span class="font-semibold text-gray-700"><?php echo e($to); ?></span>
            dari
            <span class="font-semibold text-gray-700"><?php echo e($total); ?></span> data
        </p>

        
        <div class="flex items-center gap-1">

            
            <?php if($paginator->onFirstPage()): ?>
                <span class="inline-flex items-center justify-center w-8 h-8 text-xs rounded-lg border border-gray-200 text-gray-300 cursor-not-allowed select-none">
                    <i class="fa fa-chevron-left text-[10px]"></i>
                </span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>"
                   class="inline-flex items-center justify-center w-8 h-8 text-xs rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
                    <i class="fa fa-chevron-left text-[10px]"></i>
                </a>
            <?php endif; ?>

            
            <?php $prev = null; ?>
            <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($prev !== null && $page !== $prev + 1): ?>
                    <span class="px-1 text-xs text-gray-400 select-none">&hellip;</span>
                <?php endif; ?>

                <?php if($page === $currentPage): ?>
                    <span class="inline-flex items-center justify-center w-8 h-8 text-xs rounded-lg bg-blue-600 text-white font-semibold border border-blue-600 select-none">
                        <?php echo e($page); ?>

                    </span>
                <?php else: ?>
                    <a href="<?php echo e($paginator->url($page)); ?>"
                       class="inline-flex items-center justify-center w-8 h-8 text-xs rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
                        <?php echo e($page); ?>

                    </a>
                <?php endif; ?>

                <?php $prev = $page; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>"
                   class="inline-flex items-center justify-center w-8 h-8 text-xs rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
                    <i class="fa fa-chevron-right text-[10px]"></i>
                </a>
            <?php else: ?>
                <span class="inline-flex items-center justify-center w-8 h-8 text-xs rounded-lg border border-gray-200 text-gray-300 cursor-not-allowed select-none">
                    <i class="fa fa-chevron-right text-[10px]"></i>
                </span>
            <?php endif; ?>

        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/components/pagination.blade.php ENDPATH**/ ?>