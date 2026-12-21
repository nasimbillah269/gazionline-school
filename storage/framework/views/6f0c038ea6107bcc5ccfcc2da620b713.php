<ul>
  <?php $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subctg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <li>
    <div class="custom-control custom-checkbox">
       <input type="checkbox" class="custom-control-input" value="<?php echo e($subctg->id); ?>" id="category_<?php echo e($subctg->id); ?>" name="categoryid[]" <?php $__currentLoopData = $post->postCtgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $postctg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo e($postctg->reff_id==$subctg->id?'checked':''); ?>  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>  />
       <label class="custom-control-label" for="category_<?php echo e($subctg->id); ?>"><?php echo e($subctg->name); ?></label>
    </div>
  </li>
  <?php if($subctg->subCtgs->count() >0): ?>
  <?php echo $__env->make(adminTheme().'posts.includes.postsEditSubctg',['subcategories' => $subctg->subCtgs,'i'=>$i+1], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\posts\includes\postsEditSubctg.blade.php ENDPATH**/ ?>