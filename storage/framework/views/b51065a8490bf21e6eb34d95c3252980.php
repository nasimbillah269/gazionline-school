<select class="form-control form-control-sm attributesItemAddId">
	<option value="">Select Items</option>
	<?php $__currentLoopData = $attri->subAttributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	<option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
<span class="btn btn-sm btn-primary rounded-0 attributesItemAdd"
data-url="<?php echo e(route('admin.productsUpdateAjax',['attributesItemAdd',$product->id])); ?>"
 style="width: 50px;padding: 8px;"><i class="fa fa-plus"></i> </span><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\products\includes\attritubeItems.blade.php ENDPATH**/ ?>