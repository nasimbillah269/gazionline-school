<div class="row">
	<div class="form-group col-md-6">
		<select class="form-control form-control-sm attributesItemFilter" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['attributesItemFilter',$product->id])); ?>"
		>
			<option value="">Select Attribute</option>
			<?php $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			<option value="<?php echo e($attri->id); ?>"><?php echo e($attri->name); ?> - 
			<?php if($attri->view==2): ?>
        	(Color)
        	<?php elseif($attri->view==3): ?>
        	(Image)
        	<?php else: ?>
        	(Text)
        	<?php endif; ?>
			</option>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		</select>
	</div>
	<div class="form-group col-md-6">
		<div class="input-group AttributeItems">
			
		</div>
	</div>
	<div class="form-group col-md-12">
		<label>Attributes</label>
		
		<div class="AttributeItemsList table-responsive">
			<?php echo $__env->make('admin.products.includes.attributeItemsList', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
		</div>

	</div>
	<?php if(Auth::id()==1): ?>
	<div class="col-md-4">
		<label style="cursor:pointer;"
		><input type="checkbox" name="" class="priceVariationStatus"
		data-url="<?php echo e(route('admin.productsUpdateAjax',['priceVariationStatus',$product->id])); ?>"
		 <?php echo e($product->variation_status?'checked':''); ?>>
		 Variation Products</label>
	</div>
	<div class="col-md-12 priceVariationDiv">
		<?php echo $__env->make('admin.products.includes.productVariation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
	</div>
	<?php endif; ?>
</div><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\products\includes\productsDataAttributes.blade.php ENDPATH**/ ?>