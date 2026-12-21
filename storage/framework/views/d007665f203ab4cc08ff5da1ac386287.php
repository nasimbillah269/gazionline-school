<?php $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

<?php if($subCategory->id==$category->id): ?> 

<?php else: ?>
<option value="<?php echo e($subCategory->id); ?>" <?php echo e($subCategory->id==$category->parent_id?'selected':''); ?>><?php echo e(str_repeat('-',$i)); ?> <?php echo e($subCategory->name); ?></option>

<?php if($subCategory->subctgs->count() > 0): ?>
<?php echo $__env->make(adminTheme().'posts.includes.editSubcategory',['subcategories' =>$subCategory->subctgs,'i'=>$i+1], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>

<?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\posts\includes\editSubcategory.blade.php ENDPATH**/ ?>