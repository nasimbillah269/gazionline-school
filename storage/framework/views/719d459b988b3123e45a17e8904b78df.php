 <?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Invoice')); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>

<style type="text/css">
    .invoice-inner {
        /*box-shadow: 0px 0px 5px #ccc;*/
        padding: 10px 20px;
    }
    
    .invoice-header {
        padding: 20px 0px 35px;
    }

    
    .invoice-header h6{
        margin-top: 15px!important;
    }
    
    .invoice-header h6, p{
        margin: 0;
        line-height: 15px;
        font-size: 12px;
    }
    
    .invoice-inner h2{
        margin: 10px 0px;
        font-size: 41px;
        letter-spacing: 3px;
        color: #00549e;
    }
    
    .ordrinfotable {
        padding: 10px 12px;
        border: 1px solid #ccc;
    }
    
    table.tableOrderinfo.table {
        margin: 0;
        padding: 0;
    }
    
    .tableOrderinfo td{
        padding: 0;
        font-size: 13px;
        line-height: 17px;
        border: none;
    }
    
    .mainTable{
        margin: 30px 0;
    }
    
    .mainproducttable{
        margin: 0;
        padding: 0;
        width: 100%;
    }
    
    .mainproducttable td{
        padding: 5px 7px;
        font-size: 12px;
        border: 1px solid #ccc;
    }
    
    tr.headerTable {
        background-color: #e2e2e2;
    }
    
    tr.headerTable td{
        font-size: 13px;
        padding: 7px;
    }
    
    .boxFrozen {
        border: 1px solid #ccc;
        text-align: center;
        margin-bottom: 6px;
        border-bottom: 0px solid #ccc;
    }
    
    .boxFrozen h3{
        padding: 5px;
        color: #fff;
        margin: 0;
        background-color: #ff1414;
        font-size: 16px;
    }
    
    .boxFrozen p{
        font-size: 16px;
        padding: 5px 0px;
        border-bottom: 1px solid #ccc;
    }
    
    .footerInvoice{
        margin-top: 100px;
    }

    @media only screen and (max-width: 567px) {
        .invoice-inner {
            padding: 10px;
            margin: 10px 0px;
        }
        .invoiceContainer{
            padding:0;
        }
    }
</style>

<?php $__env->stopPush(); ?> <?php $__env->startSection('contents'); ?>


<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Invoice</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a></li>
                    <li class="breadcrumb-item active">Invoice</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">

            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.orders')); ?>">Back</a>
            
            <?php if(isset(json_decode(Auth::user()->permission->permission, true)['orders']['manage'])): ?>
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.ordersAction',['view',$order->id])); ?>">Manage</a>
            <?php endif; ?>
            <button class="btn btn-success" id="PrintAction" ><i class="fa fa-print"></i> Print</button>

            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.invoice',$order->id)); ?>">
                <i class="fa-solid fa-rotate"></i>
            </a>
        </div>
    </div>
</div>

<div class="content-body">
    <!-- Basic Elements start -->
    <section class="basic-elements">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-9">
                <div class="card">

            	   <div class="invoice-inner invoicePage PrintAreaContact">
                    
                    <div class="invoiceContainer">
	                    <div class="invoice-inner InnerInvoiePage" >
                			<div class="invoice-header">
                				<div class="row">
                					<div class="col-4">
                						<img src="<?php echo e(asset(general()->logo())); ?>" style="max-width: 120px;">
                					</div>
                					<div class="col-1"></div>
                					<div class="col-7" style="text-align: end;">
                						<h6>CONTACT INFORMATION:</h6>
                						<p><?php echo e(general()->address_one); ?></p>
                						<p><?php echo e(general()->mobile); ?></p>
                						<p><?php echo e(general()->email); ?></p>
                						<p><?php echo e(general()->website); ?></p>
                					</div>
                				</div>
                			</div>
                			<hr style="border: 2px solid #00549e; margin: 0;">
                			<h2 style="margin: 10px 0px;font-size: 41px;letter-spacing: 3px;color: #00549e;">INVOICE</h2>
                			<div class="orderInfo">
                				<div class="row" style="flex-wrap: wrap;">
                					<div class="col-3">
                						<p>
											<b>Order To:</b><br>
											<b>Name:</b> <?php echo e($order->name); ?><br>
											<b>Mobile:</b> <?php echo e($order->mobile); ?><br>
										
											<!--<b>Address:</b> <?php echo e($order->fullAddress()); ?>-->
											<b>Address:</b> <?php echo e(str_replace('Dhaka District, ', '', $order->fullAddress())); ?>, Dhaka District
											
										</p>
                					</div>
                					<div class="col-3">
                					</div>
                					<div class="col-6">
                						<div class="ordrinfotable">
                							<table class="tableOrderinfo table">
        									  <thead>
        									    <tr>
        									      <td style="width: 40%;">Invoice Number</td>
        									      <td>: <?php echo e($order->invoice); ?></td>
        									    </tr>
        									    <tr>
        									      <td style="width: 40%;">Invoice Date</td>
        									      <td>: <?php echo e($order->created_at->format('d-m-Y h:i A')); ?></td>
        									    </tr>
        									    <tr>
        									      <td style="width: 40%;">Order Status</td>
        									      <td>: <?php echo e(ucfirst($order->order_status)); ?></td>
        									    </tr>
        									    <tr>
        									      <td style="width: 40%;">Payment Method</td>
        									      <td>: <?php echo e(ucfirst($order->payment_method)); ?></td>
        									    </tr>
        									  </thead>
        									</table>
                						</div>							
                					</div>
                				</div>
                			</div>
                            
                            <div class="table-responsive">
                    			<div class="mainTable" style="margin: 30px 0;">
                    				<table class="table mainproducttable">
            						  <thead>
            						    <tr class="headerTable">
            						      <td style="min-width:300px;">Product Name & Description</td>
            						      <td style="width: 120px;min-width:120px; text-align: center;">Unit Price</td>
            						      <td style="width: 100px;min-width:100px; text-align: center;">Quantity</td>
            						      <td style="width: 120px;min-width:120px; text-align: center;">Total Price</td>
            						    </tr>
            						  </thead>
            						  <tbody>
            						      
            						    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            						    <tr>
            						      <td><?php echo e($item->product_name); ?>

            						      <?php if($item->itemAttributes()): ?>
                							<br>
                							<span style="font-size: 14px;">
                                                <?php $__currentLoopData = $item->itemAttributes(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attributeName => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <b><?php echo e($attributeName); ?></b>: <?php echo e($value); ?>

                                                    <?php if(!$loop->last): ?>
                                                        , 
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </span>
                							<?php endif; ?>
                							<?php if($item->warranty_note): ?>
                							<br>
                							 <small style="font-size: 12px;"><?php echo e($item->warranty_note); ?> -  <b><?php echo e($item->warranty_charge > 0?priceFullFormat($item->warranty_charge):'Free'); ?></b></small>
                							<?php endif; ?>
                							<?php if($item->pre_order): ?>
                							<br>
                							<!--<span style="padding: 0px 10px;display: inline-block;border-radius: 5px;background: #d9d910;">Pre-Order</span>-->
                							<?php endif; ?>
            						      </td>
            						      <td style="text-align: center;"><?php echo e(priceFormat($item->price)); ?></td>
            						      <td style="text-align: center;"><?php echo e($item->quantity); ?></td>
            						      <td style="text-align: center;"><?php echo e(priceFormat($item->final_price)); ?></td>
            						    </tr>
            						    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            						    
            						    <tr>
            						      <td colspan="3" style="text-align: end;">Subtotal</td>
            						      <td style="text-align: center;"><?php echo e(priceFormat($order->total_price)); ?></td>
            						    </tr>
            						    <tr>
            						      <td colspan="3" style="text-align: end;">Discount</td>
            						      <td style="text-align: center;"><?php echo e(priceFormat($order->coupon_discount + $order->items->sum('total_coupon_discount'))); ?></td>
            						    </tr>
            						    
            						    <?php if($order->getway_charge > 0): ?>
                                        <tr>
                                            <td colspan="3" style="text-align: end;">Gateway Charge:</td>
                                            <td style="text-align: center;"><?php echo e(priceFormat($order->getway_charge)); ?></td>
                                        </tr>
                                        <?php endif; ?>
            						    <tr>
            						      <td colspan="3" style="text-align: end;">Grand Total</td>
            						      <td style="text-align: center;"><?php echo e(priceFormat($order->grand_total)); ?></td>
            						    </tr>
            						  </tbody>
            						</table>
                    			</div>
                			</div>
        
                			<div class="frozenTable">
                				<div class="row" style="display:flex;">
                					<div class="col-md-12" style="">
                					    <?php if($order->payment_status=='paid'): ?>
                					    <div class="paidsStatus" style="text-align:right;">
                					        <img src="<?php echo e(asset('medies/paid.png')); ?>" style="max-width:80px;">
                					    </div>
                					     <?php endif; ?>
                					</div>
                					<?php if($order->note): ?>
                    				<div class="col-12">
                    				    <b>Order Note</b><br>
                    				    <p><?php echo $order->note; ?></p>
                    				</div>
                    				<?php endif; ?>
                    				
                				</div>
                			</div>
        
                			<div class="footerInvoice">
                				<div class="row" style="dispaly:flex;">
                				    
                					<div class="col-5" style="flex: 0 0 46%;max-width: 46%;">
                						<p>Thank you for shopping from <?php echo e(general()->website); ?></p>
                					</div>
                					
                					<div class="col-2">
                					     <img src="<?php echo e(asset('medies/qr.PNG')); ?>" style="max-width:80px;margin-top: -30px;">
                					</div>
                					
                					<div class="col-5" style="text-align: end;flex: 0 0 45%;max-width: 36%;">
                						------------------------
                						<p>Authorised Sign</p>
                					</div>
                				</div>
                			</div>
                		</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Basic Inputs end -->
</div>

<?php $__env->stopSection(); ?> 

<?php $__env->startPush('js'); ?> 


<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\orders\invoice.blade.php ENDPATH**/ ?>