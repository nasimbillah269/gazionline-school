<div class="row">
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="<?php echo e($colName); ?> col-6">
        <?php echo $__env->make(welcomeTheme().'.products.includes.productCard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="paginationPart">
    <?php echo e($products->links('pagination')); ?>

</div><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\products\includes\productList.blade.php ENDPATH**/ ?>