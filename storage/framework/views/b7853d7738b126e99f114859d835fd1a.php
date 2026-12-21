
<div class="row" style="margin: 0;">
    
    <?php $__currentLoopData = $homedata->products(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product1): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
     <div class="col-md-2 col-6" style="padding:3px;">
         <div class="ProductGridSection">
             <?php if($homedata->product_type==1): ?>
             <label><input type="checkbox" name="delete[]" value="<?php echo e($product1->id); ?>"> <i class="fa fa-trash text-danger"></i></label>
             <?php endif; ?>
             <div class="ProductGrid">
                 <img src="<?php echo e(asset($product1->image())); ?>" >
             </div>
         </div>
     </div>
     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\theme-setting\includes\homeProducts.blade.php ENDPATH**/ ?>