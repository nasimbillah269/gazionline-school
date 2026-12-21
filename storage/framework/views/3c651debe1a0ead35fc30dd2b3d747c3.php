
<?php if($menu): ?>
<span class="parentMenu" data-id="<?php echo e($menu->id); ?>" style="display: block;text-align: center;border-bottom: 1px solid #efefef;cursor: pointer;padding: 10px;">
<?php if($menu->parent_id): ?>
<span class="backMenus" data-id="<?php echo e($menu->parent_id); ?>"><span><i class="fa fa-arrow-left"></i> Back </span><?php echo e($menu->menuName()?:'No Found'); ?> </span>
<?php else: ?>
<?php echo e($menu->location); ?>

<?php endif; ?>
</span>
<form action="<?php echo e(route('admin.menusAction',['updateSerial',$menu->id])); ?>">
<table class="table">
    <tbody class="table sortable sortable-list">
    <?php $__currentLoopData = $menu->subMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuli): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr class="ui-sortable-handle">
        <td>
            <input type="hidden" name="menuids[]" value="<?php echo e($menuli->id); ?>" />
            <span><?php echo e($menuli->menuName()?:'No Found'); ?> <span style="font-size: 14px;color: #d3cece;">(Sub: <?php echo e($menuli->subMenus->count()); ?>)</span></span>
        </td>
        <td style="width: 20%;">
            <span class="addNewLabelMenu" data-id="<?php echo e($menuli->id); ?>" ><i class="fa fa-plus"></i></span> | 
            <span class="removeItem" data-id="<?php echo e($menuli->id); ?>" data-parent="<?php echo e($menuli->parent_id); ?>"><i class="fa fa-trash"></i></span>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<span style="text-align: center;display: block;cursor: pointer;border-top: 1px solid #efefef;padding: 10px;color: #009688;" data-id="<?php echo e($menu->id); ?>" class="addMenu"> <i class="fa fa-plus"></i> Add Menu..</span>
<button type="submit" class="btn btn-sm btn-success">Update Serial</button>
</form>
<?php else: ?>
<span style="text-align: center;display: block;cursor: pointer;border-top: 1px solid #efefef;padding: 10px;color: #009688;" class="addMenu"> <i class="fa fa-plus"></i> Add Menu..</span>
<?php endif; ?>

<script type="text/javascript">
  $( function() {
          $( ".sortable" ).sortable();
          $( ".sortable" ).disableSelection();
      } );

</script><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\menus\includes\menuSelection.blade.php ENDPATH**/ ?>