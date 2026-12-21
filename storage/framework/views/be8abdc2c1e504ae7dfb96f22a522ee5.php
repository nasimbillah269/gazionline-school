<?php if($product->variation_status): ?>
<table class="table table-bordered areaChargeTable">
	<?php if($product->productAttibutes->count() > 0): ?>
	<tr>
		<?php $__currentLoopData = $product->productAttibutes->unique('reff_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pAttri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<?php if($pAttri->attribute): ?>
		<td>
			<select class="form-control form-control-sm variationItemsValue" name="variationItems[]">
				<option value="">Select <?php echo e(ucfirst($pAttri->attribute->name)); ?></option>
				<?php $__currentLoopData = $pAttri->attribute->attributeItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subAttri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<?php if($subAttri->attributeItem): ?>
				<option value="<?php echo e($subAttri->attributeItem->id); ?>"><?php echo e($subAttri->attributeItem->name); ?></option>
				<?php endif; ?>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</select>
		</td>
		<?php endif; ?>
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		<td style="width:100px;min-width: 100px;">
		<span href="" class="btn btn-primary btn-sm variationItemsAdd"
		data-url="<?php echo e(route('admin.productsUpdateAjax',['variationItemsAdd',$product->id])); ?>"
		 style="padding:8px 15px;"><i class="fa fa-plus"></i> Add</span>
		</td>
	</tr>
	
	<?php else: ?>
	<tr>
		<td style="text-align:center;color: red;">No Attribute. Please Add Attribute items</td>
	</tr>
	<?php endif; ?>
</table>

<h4>Variation SKU List</h4>
<?php echo $attriMessage; ?>

<table class="table table-bordered areaChargeTable">
	<tr>
		
		<th>Sku Name</th>
		<th style="width: 120px;">Price</th>
		<th style="width: 120px;">Qunatity</th>
		<th style="width: 100px;">Action</th>
	</tr>

	<?php $__currentLoopData = $product->productSkus->unique('sku_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	<tr>
		
		<th>
			<span>
			<?php $__currentLoopData = $sku->skuList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			 <?php echo e($i==0?'':'-'); ?> <?php echo e($list->attributeItem?$list->attributeItem->name:'Not Found'); ?>

			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</span>
		</th>
		<td>
			<input type="number" name="price" placeholder="Price" value="<?php echo e($sku->reguler_price); ?>" style="width: 120px;">
		</td>
		<td><input type="number" name="quantity" placeholder="Quantity" value="<?php echo e($sku->stock); ?>" style="width: 120px;"></td>
		<td>
			<a href="javascript:void(0)" class="btn btn-sm btn-danger variationItemsDelete"
			data-id="<?php echo e($sku->sku_id); ?>"
			data-url="<?php echo e(route('admin.productsUpdateAjax',['variationItemsDelete',$product->id])); ?>"
			><i class="fa fa-trash"></i></a>
		</td>
	</tr>
	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</table>

<?php endif; ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\products\includes\productVariation.blade.php ENDPATH**/ ?>