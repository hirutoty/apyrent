<?php if($paginator->hasPages()): ?>
<nav role="navigation" aria-label="Pagination Navigation">
    <div class="flex items-center justify-center gap-1 py-3">

        
        <?php if($paginator->onFirstPage()): ?>
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-300 cursor-not-allowed select-none">
                <i class="bi bi-chevron-left text-sm"></i>
            </span>
        <?php else: ?>
            <a href="<?php echo e($paginator->previousPageUrl()); ?>"
               class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 text-gray-500 hover:bg-purple-50 hover:border-purple-300 hover:text-purple-600 transition-colors">
                <i class="bi bi-chevron-left text-sm"></i>
            </a>
        <?php endif; ?>

        
        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            
            <?php if(is_string($element)): ?>
                <span class="inline-flex items-center justify-center w-8 h-8 text-sm text-gray-400 select-none">
                    &hellip;
                </span>
            <?php endif; ?>

            
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <span aria-current="page"
                              class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-purple-600 text-white text-sm font-semibold shadow-sm select-none">
                            <?php echo e($page); ?>

                        </span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 text-gray-600 text-sm hover:bg-purple-50 hover:border-purple-300 hover:text-purple-600 transition-colors">
                            <?php echo e($page); ?>

                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <?php if($paginator->hasMorePages()): ?>
            <a href="<?php echo e($paginator->nextPageUrl()); ?>"
               class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-gray-200 text-gray-500 hover:bg-purple-50 hover:border-purple-300 hover:text-purple-600 transition-colors">
                <i class="bi bi-chevron-right text-sm"></i>
            </a>
        <?php else: ?>
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-300 cursor-not-allowed select-none">
                <i class="bi bi-chevron-right text-sm"></i>
            </span>
        <?php endif; ?>

    </div>

    
    <p class="text-center text-xs text-gray-400 pb-1">
        Menampilkan
        <span class="font-medium text-gray-600"><?php echo e($paginator->firstItem()); ?></span>
        &ndash;
        <span class="font-medium text-gray-600"><?php echo e($paginator->lastItem()); ?></span>
        dari
        <span class="font-medium text-gray-600"><?php echo e($paginator->total()); ?></span>
        data
    </p>
</nav>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\apyrent2\resources\views/vendor/pagination/custom-purple.blade.php ENDPATH**/ ?>