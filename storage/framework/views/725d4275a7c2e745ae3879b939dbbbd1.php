<?php echo $attriMessage; ?>

<table class="table table-bordered areaChargeTable" style="margin:0;">
	<tr>
		<th style="width: 200px;min-width: 200px;">Attribute</th>
		<th style="width: 200px;min-width: 250px;">Items</th>
		<th style="width:100px;min-width: 100px;">Action</th>
	</tr>
	<tbody class="sortable">
	<?php $__currentLoopData = $product->productAttibutes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $productAttri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	<tr>
		<td style="cursor: all-scroll;">
			<?php if($productAttri->attribute): ?>
			<span><?php echo e($productAttri->attribute->name); ?></span>
			<?php if($productAttri->attribute->view==2): ?>
        	<small>(Color)</small>
        	<?php elseif($productAttri->attribute->view==3): ?>
        	<small>(Image)</small>
        	<?php else: ?>
        	<small>(Text)</small>
        	<?php endif; ?>
        	<?php endif; ?>
        	<input type="hidden" name="attributeSerial[]" value="<?php echo e($productAttri->id); ?>">
		</td>
		<th>
			<?php echo e($productAttri->attributeItem?$productAttri->attributeItem->name:'Not Found'); ?>


			<?php if($productAttri->attribute && $productAttri->attributeItem): ?>

    			<?php if($productAttri->attribute->view==2): ?>
            	<input type="color" class="attributesItemColor" 
            	data-id="<?php echo e($productAttri->id); ?>"
    			data-url="<?php echo e(route('admin.productsUpdateAjax',['attributesItemColor',$product->id])); ?>"
            	value="<?php echo e($productAttri->value_1?$productAttri->value_1:$productAttri->attributeItem->icon); ?>"
            	style="padding: 0;width: 100px;height: 18px;">
            	<?php elseif($productAttri->attribute->view==3): ?>
            	<small>
            		<img src="<?php echo e(asset($productAttri->imageFile?$productAttri->image():$productAttri->attributeItem->image())); ?>" style="max-width: 25px;">
            	</small>
            	<input type="file" class="attributesItemImage" 
            	data-id="<?php echo e($productAttri->id); ?>"
    			data-url="<?php echo e(route('admin.productsUpdateAjax',['attributesItemImage',$product->id])); ?>"
            	style="padding: 0;width: 200px;">
            	<?php endif; ?>
			<?php endif; ?>
		</th>
		<td>
		<a href="javascript:void(0)" class="btn btn-sm btn-danger attributesItemDelete" 
		data-id="<?php echo e($productAttri->id); ?>"
		data-url="<?php echo e(route('admin.productsUpdateAjax',['attributesItemDelete',$product->id])); ?>"
			><i class="fa fa-trash"></i></a>
		</td>
	</tr>
	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	</tbody>
</table><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\products\includes\attributeItemsList.blade.php ENDPATH**/ ?>