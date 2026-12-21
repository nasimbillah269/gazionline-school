 <?php $__env->startSection('title'); ?>
<title>Products List - <?php echo e(general()->title); ?> | <?php echo e(general()->subtitle); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style type="text/css">
    .card .card-header::before {
        content: '';
        width: 0;
        height: 0;
        border-top: 20px solid #37a000;
        border-right: 20px solid transparent;
        position: absolute;
        left: 0;
        top: 0;
    }
</style>
<?php $__env->stopPush(); ?> <?php $__env->startSection('contents'); ?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Products List</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a></li>
                    <li class="breadcrumb-item active">Products List</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
            <?php if(isset(json_decode(Auth::user()->permission->permission, true)['products']['add'])): ?>
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.products')); ?>">Back All</a>
            <a class="btn btn-outline-success" href="<?php echo e(route('admin.productsEdit',$product->id)); ?>">Edit</a>
            <?php endif; ?>
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.productsView',$product->id)); ?>">
                <i class="fa-solid fa-rotate"></i>
            </a>
        </div>
    </div>
</div>

<div class="content-body">
    <!-- Basic Elements start -->
    <section class="basic-elements">
        <div class="row">
            <div class="col-md-12">

                <?php echo $__env->make('admin.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Products View</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                           <div class="row">
                           	
	                           <div class="col-md-4">
	                           	<div class="productImage">
	                           		<img src="<?php echo e(asset($product->image())); ?>" style="max-width:100%;">
	                           	</div>
	                           </div>
	                           <div class="col-md-8">
	                           	   <table class="table table-bordered">
                                    <tr>
                                        <th style="min-width:250px;width:250px;">Name</th>
                                        <td><?php echo e($product->name); ?></td>
                                    </tr> 
                                    <tr>
                                        <th>Price</th>
                                        <td><?php echo e(general()->currency); ?> <?php echo e(priceFormat($product->final_price)); ?></td>
                                    </tr>  
                                    <tr>
                                        <th>Category </th>
                                        <td>
                                        <?php $__currentLoopData = $product->productCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$ctg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                         <?php echo e($i==0?'':'-'); ?> <?php echo e($ctg->name); ?> 
                                         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </td>
                                    </tr> 
                                    <tr>
                                        <th>Brand </th>
                                        <td><?php echo e($product->brand?$product->brand->name:''); ?></td>
                                    </tr> 
                                    <tr>
                                        <th>Stock </th>
                                        <td><?php echo e($product->quantity); ?> Qty : <b>Full Stock</b> <?php echo e($product->productFullStock()); ?> Qty</td>
                                    </tr>
                                    <tr>
                                        <th>Branch Stock </th>
                                        <td>
                                            <table class="table" style="margin:0;">
                                                <?php $__currentLoopData = $product->productBranchesStockList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Bstock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td style="padding: 1px 5px;width:50%;"><?php echo e($Bstock->branch?$Bstock->branch->name:'Not Found'); ?></td>
                                                    <td style="padding: 1px 5px;"><?php echo e($Bstock->stock); ?> Qty</td>
                                                </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>SKU </th>
                                        <td><?php echo e($product->sku_code); ?></td>
                                    </tr>  
                                    <tr>
                                        <th>Barcode </th>
                                        <td>
                                            <?php echo e($product->bar_code); ?> 
                                            <?php if($product->bar_code): ?>
                                            <a class="badge badge-sm badge-primary" style="color: white;padding: 5px 15px;" data-toggle="modal" data-target="#barcode">
                                                <i class="fa fa-barcode"></i> Barcode Print</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>   
                                   </table>
	                           </div>

                           </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Sales Report</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">     
                                <table class="table table-bordered">
                                    <tr>
                                        <th>SL</th>
                                        <th>Invoice</th>
                                        <th>Customer</th>
                                        <th>Quantity</th>
                                        <th>Sale Price</th>
                                        <th>Total</th>
                                        <th>Date</th>
                                    </tr>
                                    
                                    <?php $__currentLoopData = $product->salesAll()->latest()->limit(100)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($i+1); ?></td>
                                        <td>
                                            <?php if($sale->order): ?>
                                            
                                            <?php if($sale->order->order_type=='pos_order'): ?>
                                            <a href="<?php echo e(route('admin.invoice',$sale->order->id)); ?>" target="_blank">
                                            <?php else: ?>
                                            <a href="<?php echo e(route('admin.posOrdersInvoice',$sale->order->id)); ?>" target="_blank">
                                            <?php endif; ?>
                                                <?php echo e($sale->order->invoice); ?>

                                            </a>
                                            <?php else: ?>
                                            <span>No Found</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($sale->order?$sale->order->name?:'Guest':'Not Found'); ?></td>
                                        <td><?php echo e($sale->quantity); ?></td>
                                        <td><?php echo e($sale->price); ?></td>
                                        <td><?php echo e($sale->total_price); ?></td>
                                        <td><?php echo e($sale->order?$sale->order->created_at->format('d-m-Y'):''); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Purchase Report</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">     
                                <table class="table table-bordered">
                                    <tr>
                                        <th>SL</th>
                                        <th>Invoice</th>
                                        <th>Supplier</th>
                                        <th>Quantity</th>
                                        <th>Purchase Price</th>
                                        <th>Total</th>
                                        <th>Date</th>
                                    </tr>
                                    <?php $__currentLoopData = $product->purchases()->latest()->limit(100)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($i+1); ?></td>
                                        <td>
                                            <?php if($purchase->order): ?>
                                            <a href="<?php echo e(route('admin.purchaseProductsInvoice',$purchase->order->id)); ?>" target="_blank">
                                                <?php echo e($purchase->order->invoice); ?>

                                            </a>
                                            <?php else: ?>
                                            <span>No Found</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($purchase->order?$purchase->order->user?$purchase->order->user->name:'Not Found':'Not Found'); ?></td>
                                        <td><?php echo e($purchase->quantity); ?></td>
                                        <td><?php echo e($purchase->price); ?></td>
                                        <td><?php echo e($purchase->total_price); ?></td>
                                        <td><?php echo e($purchase->order?$purchase->order->created_at->format('d-m-Y'):''); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Transfers Report</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">     
                                <table class="table table-bordered">
                                    <tr>
                                        <th>SL</th>
                                        <th>Invoice</th>
                                        <th>Branch Name</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                        <th>Date</th>
                                    </tr>
                                    <?php $__currentLoopData = $product->transfers()->latest()->limit(100)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$transfer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($i+1); ?></td>
                                        <td>
                                            <?php if($transfer->order): ?>
                                            <a href="<?php echo e(route('admin.stockTransfersInvoice',$transfer->order->id)); ?>" target="_blank">
                                                <?php echo e($transfer->order->invoice); ?>

                                            </a>
                                            <?php else: ?>
                                            <span>No Found</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($transfer->branch?$transfer->branch->name:''); ?></td>
                                        <td><?php echo e($transfer->quantity); ?></td>
                                        <td><?php echo e($transfer->price); ?></td>
                                        <td><?php echo e($transfer->total_price); ?></td>
                                        <td><?php echo e($transfer->order?$transfer->order->created_at->format('d-m-Y'):''); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>
    <!-- Basic Inputs end -->
</div>


 <!-- Modal -->
 <div class="modal fade text-left" id="barcode" >
   <div class="modal-dialog modal-lg" role="document">
     <div class="modal-content">

       <div class="modal-header">
         <h4 class="modal-title" id="myModalLabel1">Barcode</h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times; </span>
         </button>
       </div>
       <div class="modal-body" style="max-height:300px;overflow: auto;">
        <?php if($product->bar_code): ?>
            <div class="printArea printable-content PrintAreaContact" >
                
               <div class="BarcodSection">
                <?php for($i=0;$i < 50;$i++): ?>
                <img id="barcode1"/>
                <script>
                var name ="<?php echo e($product->bar_code); ?>";
                JsBarcode("#barcode1", name ,{format:"CODE128",});
                </script>
                <?php endfor; ?>
               </div>

            </div>
        <?php else: ?>
        <p>No Barcode</p>
        <?php endif; ?>
       </div>
       <div class="modal-footer">
         <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close </button>
         <button type="submit" id="PrintAction" class="btn btn-primary"><i class="fa fa-print"></i> Print</button>
       </div>

     </div>
   </div>
 </div>

<?php $__env->stopSection(); ?> 

<?php $__env->startPush('js'); ?>



<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\products\productsView.blade.php ENDPATH**/ ?>