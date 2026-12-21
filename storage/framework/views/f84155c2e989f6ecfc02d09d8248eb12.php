 <?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Order Manage')); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style type="text/css"></style>
<?php $__env->stopPush(); ?> <?php $__env->startSection('contents'); ?>


<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Order Manage</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a></li>
                    <li class="breadcrumb-item active">Order Manage</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.orders')); ?>"><i class="fa fa-list"></i> Back</a>
            
            <a class="btn btn-success" href="<?php echo e(route('admin.invoice',$order->id)); ?>"><i class="fa fa-print"></i> Invoice</a>
            
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.ordersManage',$order->id)); ?>">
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
                        <h4 class="card-title">Customer Info</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                        	<div class="row">
                        		<div class="col-md-6">
                        		    <div class="table-responsive">
                        			<table class="table table-borderless">
                        			    <tr>
		                        			<th>INVOICE:</th>
		                        			<td><?php echo e($order->invoice); ?></td>
		                        		</tr>
		                        		
		                        		<tr>
		                        			<th>Name:</th>
		                        			<td><?php echo e($order->name); ?></td>
		                        		</tr>
		                        		<tr>
		                        			<th>Mobile:</th>
		                        			<td><?php echo e($order->mobile); ?></td>
		                        		</tr>
		                        		<tr>
		                        			<th>Email:</th>
		                        			<td><?php echo e($order->email); ?></td>
		                        		</tr>
		                        		<tr>
		                        			<th>Billing:</th>
		                        			<td><?php echo e($order->fullAddress()); ?></td>
		                        		</tr>
										<tr>
		                        			<th>Shipping:</th>
		                        			<td></td>
		                        		</tr>
		                        		<tr>
		                        			<th>Note:</th>
		                        			<td>
		                        			    <?php echo $order->note; ?>

		                        			    <button type="button" class="btn btn-sm btn-outline-primary" style="padding:2px 8px;" data-toggle="modal" data-target="#editNote">
		                        			        <i class="fa fa-edit"></i> Edit
		                        			    </button>
		                        			</td>
		                        		</tr>
		                        	</table>
		                        	</div>
                        		</div>
                        		<div class="col-md-6">
                        		    <div class="table-responsive">
                        			<table class="table table-borderless">
		                        		<tr>
		                        			<th>Grand Total:</th>
		                        			<td><?php echo e(priceFullFormat($order->grand_total)); ?>

											<?php if($order->return_amount>0): ?>
		                        			<span class="badge badge-success" style="background:#ff9800;">Refund</span> <?php echo e(priceFullFormat($order->return_amount)); ?>

		                        			<?php endif; ?>
											</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Paid:</th>
		                        			<td><?php echo e(priceFullFormat($order->paid_amount)); ?></td>
		                        		</tr>
		                        		<tr>
		                        			<th>Due:</th>
		                        			<td><?php echo e(priceFullFormat($order->due_amount)); ?></td>
		                        		</tr>
		                        		<?php if($order->extra_amount): ?>
		                        		<tr>
		                        			<th>Advence:</th>
		                        			<td><?php echo e(priceFullFormat($order->extra_amount)); ?> 
		                        			
		                        			</td>
		                        		</tr>
		                        		<?php endif; ?>
		                        		
		                        		<tr>
		                        			<th>Payment:</th>
		                        			<td>
		                        			    <?php if($order->payment_status=='partial'): ?>
								                <span class="badge badge-success" style="background:#ff9800;"><?php echo e(ucfirst($order->payment_status)); ?></span>
								                <?php elseif($order->payment_status=='paid'): ?>
								                <span class="badge badge-success" style="background:#673ab7;"><?php echo e(ucfirst($order->payment_status)); ?></span>
								                <?php else: ?>
								                <span class="badge badge-success" style="background:#f44336;"><?php echo e(ucfirst($order->payment_status)); ?></span>
								                <?php endif; ?>
		                        			</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Order Status:</th>
		                        			<td>
		                        			    <?php if($order->payment_method==null): ?>
									            <span class="badge badge-success" style="background:#ff5722;">Pending Payment</span>
									            <?php else: ?>
									            <?php if($order->order_status=='confirmed'): ?>
									            <span class="badge badge-success" style="background:#e91e63;"><?php echo e(ucfirst($order->order_status)); ?></span>
									            <?php elseif($order->order_status=='shipped'): ?>
									            <span class="badge badge-success" style="background:#673ab7;"><?php echo e(ucfirst($order->order_status)); ?></span>
									            <?php elseif($order->order_status=='delivered'): ?>
									            <span class="badge badge-success" style="background:#1c84c6;"><?php echo e(ucfirst($order->order_status)); ?></span>
									            <?php elseif($order->order_status=='cancelled'): ?>
									            <span class="badge badge-success" style="background:#f44336;"><?php echo e(ucfirst($order->order_status)); ?></span>
									            <?php else: ?>
									            <span class="badge badge-success" style="background:#ff9800;"><?php echo e(ucfirst($order->order_status)); ?></span>
									            <?php endif; ?>
									            <?php endif; ?>
		                        			    
		                        			</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Date:</th>
		                        			<td><?php echo e($order->created_at->format('d-m-Y')); ?></td>
		                        		</tr>
		                        		<tr>
		                        			<th>Total Items:</th>
		                        			<td> <?php echo e($order->items->count()); ?> Items</td>
		                        		</tr>
		                        	</table>
		                        	</div>
                        		</div>
                        	</div>
                        	
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Orders Item</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                        	<form class="form-inline" method="post" action="<?php echo e(route('admin.ordersAction',['update',$order->id])); ?>">
					                <?php echo csrf_field(); ?>
					                <div class="table-responsive m-t">
					                    <table class="table table-sm table-bordered table-striped">
					                        <thead>
					                            <tr>
					                                <th style="min-width: 50px;width:50px;padding: 8px 10px;">SL</th>
					                                <th style="min-width: 70px;width:50px">Image</th>
					                                <th style="min-width: 300px;">Items</th>
					                                <th style="min-width: 120px;">QTY/Price</th>
					                                <th style="width: 250px;">Total</th>
					                            </tr>
					                        </thead>
					                        <tbody>

					                            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					                            <tr>
					                                <td style="padding: 8px 10px;"><?php echo e($i+1); ?></td>
					                               
					                                <td>
					                                    <img src="<?php echo e(asset($item->image())); ?>" style="max-height: 40px;max-width: 100%;">
					                                </td>
					                                
					                                <td>
					                                  <div><strong><?php echo e($item->product_name); ?></strong></div>
					                                  <small>
					                                    ID:<?php echo e($item->product_id); ?>

					                                    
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
					                                    
					                                    
					                                    <?php if($item->sku_code): ?>
					                                    , SKU: <?php echo e($item->sku_code); ?> 
					                                    <?php endif; ?>
					                                    
					                                    <?php if($item->weight_unit && $item->weight_amount): ?>
					                                    , Weight: <?php echo e($item->weight_amount); ?> <?php echo e($item->weight_unit); ?> 
					                                    <?php endif; ?>
					                                    
					                                    <?php if($item->dimensions_unit && $item->dimensions_length || $item->dimensions_width  || $item->dimensions_height ): ?>
					                                    , Dimensions($item->dimensions_unit): L-<?php echo e($item->dimensions_length); ?> W-<?php echo e($item->dimensions_width); ?> H-<?php echo e($item->dimensions_height); ?>

					                                    <?php endif; ?>

					                                    
					                                    </small>
					                                    <?php if($item->returnItems->count() > 0): ?>
					                                    <?php if($item->return_type): ?>
					                                    <span class="badge badge-info" style="background: #ff9800;">Return</span>
					                                    <?php else: ?>
					                                    <span class="badge badge-primary" style="background: #ff5722;">Cancel</span>
					                                    <?php endif; ?>
					                                    <?php endif; ?>
					                                    <?php if($item->pre_order): ?>
                            							<br>
                            							<span style="padding: 0px 10px;display: inline-block;border-radius: 5px;background: #d9d910;">Pre-Order</span>
                            							<?php endif; ?>
					                                    <span ><b>Available Stock:</b><?php echo e($item->itemStock()); ?></span>
					                                    <?php if(in_array($order->order_status,['pending','temp'])): ?>
					                                    <br>
					                                    <button type="button" class="btn btn-sm btn-outline-primary" style="padding:2px 8px;margin-top:5px;" data-toggle="modal" data-target="#editItem<?php echo e($item->id); ?>">
					                                        <i class="fa fa-edit"></i> Edit Item
					                                    </button>
					                                    <?php endif; ?>
					                                </td>
					                                <td><?php echo e($item->quantity); ?> X <?php echo e(priceFormat($item->price)); ?></td>
					                                 <td>
					                                  <?php echo e(priceFullFormat($item->total_price)); ?>

					                                </td>
					                        </tr>
					                       
					                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


					                    </tbody>

					                    <thead>
					                        <tr>
					                            <th colspan="4"></th>
					                            <th>

					                            <div class="input-group input-group-sm">

					                              <select class="form-control" name="order_status" id="order_status" style="width: 250px;border: 2px solid #009688;height: 35px;">
												  	<option	option <?php echo e($order->order_status == 'pending' ? 'selected' : ''); ?> value="pending">Pending</option>
					                                <option <?php echo e($order->order_status == 'confirmed' ? 'selected' : ''); ?> value="confirmed">Confirmed</option>
					                                <option <?php echo e($order->order_status == 'shipped' ? 'selected' : ''); ?> value="shipped">Shipped</option>
					                                <option <?php echo e($order->order_status == 'delivered' ? 'selected' : ''); ?> value="delivered">Delivered</option>
					                                <option <?php echo e($order->order_status == 'cancelled' ? 'selected' : ''); ?> value="cancelled">Cancelled</option>   
					                            </select>
					                        </div>
					                         <div class="input-group input-group-sm" style="width: 250px;margin:5px 0;">
											<!--<?php if(general()->sms_status): ?>-->
					      <!--                      <label style="cursor: pointer;padding: 0 5px;"><input type="checkbox" name="mail_sms"> Send SMS</label>-->
					      <!--                  <?php endif; ?>-->
											<!--<?php if(general()->mail_status): ?>-->
											<!--	<label style="cursor: pointer;padding: 0 5px;"><input type="checkbox" name="mail_send"> Send Mail</label>-->
					      <!--              	<?php endif; ?>-->
											</div>
					                        <div class="form-group">
					                            <button class="btn btn-success" type="submit" style="width: 100%;background-color: #e91e63 !important;border-color: #e91e63;">
					                            <i class="fa fa-check"></i>
					                            Order Update
					                           </button>
					                        </div>
					                 
					                </th>
					            </tr>
					        </thead>
					    </table>
					</div><!-- /table-responsive -->
					</form>

					<?php if(in_array($order->order_status,['pending','temp'])): ?>
					<?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<div class="modal fade" id="editItem<?php echo e($item->id); ?>" tabindex="-1" role="dialog" aria-hidden="true">
					    <div class="modal-dialog" role="document">
					        <div class="modal-content">
					            <form method="post" action="<?php echo e(route('admin.orderItemUpdate',$item->id)); ?>">
					                <?php echo csrf_field(); ?>
					                <div class="modal-header">
					                    <h5 class="modal-title">Edit Item: <?php echo e($item->product_name); ?></h5>
					                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					                        <span aria-hidden="true">&times;</span>
					                    </button>
					                </div>
					                <div class="modal-body">
					                    <?php if($item->product && $item->product->productAttibutesVariationGroup()->count() > 0): ?>
					                    <?php $currentSku = json_decode($item->sku_id, true) ?: []; ?>
					                    <?php $__currentLoopData = $item->product->productAttibutesVariationGroup(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					                    <div class="form-group">
					                        <label><?php echo e($attri->name); ?></label>
					                        <select class="form-control" name="option[<?php echo e($attri->id); ?>]" required>
					                            <option value="">Select <?php echo e($attri->name); ?></option>
					                            <?php $__currentLoopData = $item->product->productVariationAttributeItemsList()->whereHas('attributeItem')->where('attribute_id',$attri->id)->select('attribute_item_id')->groupBy('attribute_item_id')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					                            <option value="<?php echo e($sku->attribute_item_id); ?>" <?php if(isset($currentSku[$attri->id]) && $currentSku[$attri->id]==$sku->attribute_item_id): ?> selected <?php endif; ?>>
					                                <?php echo e($sku->attributeItem->name); ?>

					                            </option>
					                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					                        </select>
					                    </div>
					                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					                    <?php endif; ?>
					                    <div class="form-group">
					                        <label>Quantity</label>
					                        <input type="number" class="form-control" name="quantity" min="1" value="<?php echo e($item->quantity); ?>" required>
					                    </div>
					                </div>
					                <div class="modal-footer">
					                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
					                    <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Update Item</button>
					                </div>
					            </form>
					        </div>
					    </div>
					</div>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					<?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;padding: 1rem;">
                        <div class="row">
                        	<div class="col-md-6">
                        		<h4 class="card-title" style="padding: 5px;">Order Payment</h4>
                        	</div>
                        	<div class="col-md-6">
                        		<div class="left-tools" style="text-align: right;">
                        			<button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#payment" style="padding: 8px 15px;border-radius: 0;"> <i class="fas fa-money"></i> payment</button>
                        		</div>
                        	</div>
                        </div>
                        
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                        	<h4>All Transactions:</h4>
                            <table class="table table-bordered">
                                <tr>
                                    <th style="min-width:150px;">Billing By</th>
                                    <th style="min-width:300px;">Billing Info</th>
                                    <th style="min-width:300px;">Note</th>
                                    <th style="min-width:150px;">Amount</th>
                                </tr>
                               <?php $__currentLoopData = $order->transactionsAll; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                               <tr>
                                <td>
                                    <b>TNX:</b> <?php echo e($transaction->transection_id); ?><br>
                                    <b>Method:</b> <?php echo e($transaction->method?$transaction->method->name:''); ?><br>
                                    
                                    <b>Date:</b> <?php echo e($transaction->created_at->format('Y-m-d h:i A')); ?>

                                </td>
                                <td>
                                    <b>Name:</b> <?php echo e($transaction->billing_name); ?> <br>
                                    <b>Mobile:</b> <?php echo e($transaction->billing_mobile); ?> <br>
                                    <b>E-mail:</b> <?php echo e($transaction->billing_email); ?> <br>
                                </td>
                                <td>
                                    <b>Type: </b><?php if($transaction->type==1): ?>
                                    <span class="badge badge-success" style="background:#00bcd4;">Recharge</span>
                                    <?php elseif($transaction->type==2): ?>
                                    <span class="badge badge-success" style="background:#ff9800;">Re-fund Order</span>
                                    <?php else: ?>
                                    <span class="badge badge-success" style="background:#8bc34a;">Order Payment</span>
                                    <?php endif; ?> <br>
                                    <b>Address:</b> <?php echo e($transaction->billing_address); ?><br>
                                    <b>Note:</b> <?php echo e($transaction->billing_note); ?>

                                </td>
                                <td><?php echo e($transaction->currency); ?> <?php echo e(number_format($transaction->amount,2)); ?>

                                    <br>
                                    <b>Status:</b> <?php echo e(ucfirst($transaction->status)); ?>

                                    <br>
                                    <a href="<?php echo e(route('admin.ordersAction',['payment-delete',$order->id,'transection_id'=>$transaction->id])); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are You Want To Delete?')">Delete</a>
                                </td>
                               </tr>
                               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                               <?php if($order->transactionsAll->count()==0): ?>
                               <tr>
                                   <td colspan="4" style="text-align:center;">
                                           <span>No Transaction</span>
                                   </td>
                               </tr>
                               <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
                
                
            </div>
        </div>
    </section>
</div>



 <!-- Edit Note Modal -->
 <div class="modal fade" id="editNote" tabindex="-1" role="dialog" aria-hidden="true">
   <div class="modal-dialog" role="document">
     <div class="modal-content">
       <form method="post" action="<?php echo e(route('admin.ordersAction',['note-update',$order->id])); ?>">
         <?php echo csrf_field(); ?>
         <div class="modal-header">
           <h5 class="modal-title">Edit Order Note</h5>
           <button type="button" class="close" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true">&times;</span>
           </button>
         </div>
         <div class="modal-body">
           <div class="form-group">
             <label>Note</label>
             <textarea class="form-control" name="note" rows="5" placeholder="Write Note.."><?php echo e($order->note); ?></textarea>
           </div>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Update Note</button>
         </div>
       </form>
     </div>
   </div>
 </div>
 <!-- Modal -->
 <div class="modal fade text-left" id="payment">
   <div class="modal-dialog" role="document">
	 <div class="modal-content">
	   <div class="modal-header">
		 <h4 class="modal-title">Payment</h4>
		 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		   <span aria-hidden="true">&times; </span>
		 </button>
	   </div>
	   <div class="modal-body">
	   		<ul class="nav nav-tabs" role="tablist" style="border-bottom: none;">
				<li class="nav-item">
					<a class="nav-link active" id="base-tab1" data-toggle="tab" aria-controls="tab1" href="#tab1" role="tab" aria-selected="true"> Received Payment</a>
				</li>
				<!--<li class="nav-item">-->
				<!--	<a class="nav-link" id="base-tab2" data-toggle="tab" aria-controls="tab2" href="#tab2" role="tab" aria-selected="false"> Refund Payment</a>-->
				<!--</li>-->
			</ul>
			<div class="tab-content px-1 pt-1" style="border: 1px solid #ddd;">
				<div class="tab-pane active" id="tab1" role="tabpanel" aria-labelledby="base-tab1">
				<form action="<?php echo e(route('admin.ordersAction',['payment',$order->id])); ?>" method="post">
					<?php echo csrf_field(); ?>
					<input type="hidden" value="0" name="transaction_type">
					<div class="form-group">
						<label>Amount</label>
						<input type="number" class="form-control PayAmount" step="any" name="amount" placeholder="Enter Amount" value="<?php echo e($order->due_amount?:''); ?>">
					</div>
					<div class="form-group">
						<label>Method</label>
						<div class="input-group">
						<select class="form-control" name="method" required="">
							<option value="">Select Method</option>
						<?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<option value="<?php echo e($method->id); ?>" ><?php echo e($method->name); ?></option>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</select>
						</div>
					</div>
					<div class="form-group">
						<label>Note</label>
						<textarea name="note" class="form-control" placeholder="Write Note.."></textarea>
					</div>
					<div class="input-group input-group-sm" style="width: 250px;margin:5px 0;">
					<?php if(general()->sms_status): ?>
						<label style="cursor: pointer;padding: 0 5px;"><input type="checkbox" name="mail_sms"> Send SMS</label>
					<?php endif; ?>
					<?php if(general()->mail_status): ?>
						<label style="cursor: pointer;padding: 0 5px;"><input type="checkbox" name="mail_send"> Send Mail</label>
					<?php endif; ?>
					</div>
					<button type="submit" class="btn btn-primary">Submit</button>
					<br>
				</form>
				</div>
				
				<!--<div class="tab-pane" id="tab2" role="tabpanel" aria-labelledby="base-tab2">-->
				<!--	<form action="<?php echo e(route('admin.ordersAction',['payment',$order->id])); ?>" method="post">-->
				<!--		<?php echo csrf_field(); ?>-->
				<!--		<input type="hidden" value="1" name="transaction_type">-->
				<!--		<div class="form-group">-->
				<!--			<label>Amount</label>-->
				<!--			<input type="number" class="form-control PayAmount" name="amount" placeholder="Enter Amount" value="<?php echo e($order->paid_amount); ?>">-->
				<!--		</div>-->
				<!--		<div class="form-group">-->
				<!--			<label>Method</label>-->
				<!--			<div class="input-group">-->
				<!--			<select class="form-control" name="method" required="">-->
				<!--				<option value="">Select Method</option>-->
				<!--			<?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
				<!--				<option value="<?php echo e($method->id); ?>"><?php echo e($method->name); ?></option>-->
				<!--			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
				<!--			</select>-->
				<!--			</div>-->
				<!--		</div>-->
				<!--		<div class="form-group">-->
				<!--			<label>Note</label>-->
				<!--			<textarea name="note" class="form-control" placeholder="Write Note.."></textarea>-->
				<!--		</div>-->
				<!--		<div class="input-group input-group-sm" style="width: 250px;margin:5px 0;">-->
				<!--			<?php if(general()->sms_status): ?>-->
				<!--				<label style="cursor: pointer;padding: 0 5px;"><input type="checkbox" name="mail_sms"> Send SMS</label>-->
				<!--			<?php endif; ?>-->
				<!--			<?php if(general()->mail_status): ?>-->
				<!--				<label style="cursor: pointer;padding: 0 5px;"><input type="checkbox" name="mail_send"> Send Mail</label>-->
				<!--			<?php endif; ?>-->
				<!--		</div>-->
				<!--		<button type="submit" class="btn btn-primary">Submit</button>-->
				<!--		<br>-->
				<!--	</form>-->
				<!--</div>-->
				
            </div>
	   </div>
	 </div>
   </div>
 </div>

<?php $__env->stopSection(); ?> 

<?php $__env->startPush('js'); ?>

<script>
    $(document).ready(function(){
        $('.paymentType').click(function(){
            var amount =$(this).data('amount');
            
            if(amount==0){
                amount='';
            }
            
            
            $('.PayAmount').val(amount);

        });
    });
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\orders\ordersManage.blade.php ENDPATH**/ ?>