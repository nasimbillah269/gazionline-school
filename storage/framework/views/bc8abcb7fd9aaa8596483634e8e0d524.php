<div class="invoice-inner invoicePage PrintAreaContact">
    <div class="row">
        <div class="col-8">

            <div class="demo-info">
                <img src="<?php echo e(asset(general()->logo())); ?>" alt="company-logo" style="max-width:150px;">
                <h6><?php echo e(general()->title); ?></h6>
                <p><?php echo general()->address; ?></p>
                <p><b>Mobile:</b> <?php echo e(general()->mobile); ?></p>
                <p><b>Email:</b> <?php echo e(general()->email); ?></p>
                <p><b>BIN:</b> 3456</p>
                <p><b>Mushak:</b> 3578</p>
                <p><b>Sold By:</b> <?php echo e($order->posByuser?$order->posByuser->name:''); ?></p>
                <p><b>Remarks:</b> </p>
            </div>
        </div>
        <div class="col-4">
            <div class="invoice-info">
                <h6>Invoice</h6>
                <p>Invoice No: <b><?php echo e($order->invoice); ?></b></p>
                <p>Date: <?php echo e($order->created_at->format('d/m/Y')); ?></p>
                <p>Time: <?php echo e($order->created_at->format('h:i A')); ?></p>
                <p class="billingTo">Billing To</p>
                <h5><?php echo e($order->name?:'Guest'); ?></h5>
                <p><b>Mobile:</b> <?php echo e($order->mobile); ?></p>
                <p><b>Address:</b> <?php echo e($order->address); ?></p>
            </div>
        </div>
    </div>
    
    <div class="invoice-products">
        <table class="table remarkTable">
          <thead>
            <tr>
              <th style="width: 10%;">SL.</th>
              <th style="width: 35%; text-align: center;">Item</th>
              <th style="width: 15%;text-align: center;">Quantity</th>
              <th style="width: 20%;text-align: center;">Rate</th>
              <th style="text-align: end;">Total</th>
            </tr>
          </thead>
          <tbody>
          	<?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td><?php echo e($i+1); ?></td>
                  <td style="text-align: center;"><?php echo e($item->product_name); ?></td>
                  <td style="text-align: center;"><?php echo e($item->quantity); ?></td>
                  <td style="text-align: center;"><?php echo e(priceFormat($item->price)); ?></td>
                  <td style="text-align: end;"><?php echo e(priceFormat($item->total_price)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr>
            	<th colspan="4" style="text-align: end;border-color: white;">Subtotal</th>
            	<td style="text-align: end;border-color: white;"><?php echo e(priceFormat($order->total_price)); ?></td>
            </tr>
            <tr>
            	<th colspan="4" style="text-align: end;border-color: white;">Discount</th>
            	<td style="text-align: end;border-color: white;"><?php echo e(priceFormat($order->discount_price)); ?></td>
            </tr>
            <tr>
            	<th colspan="4" style="text-align: end;border-color: white;">Total Amount</th>
            	<td style="text-align: end;border-color: white;"><?php echo e(priceFormat($order->grand_total)); ?></td>
            </tr>
            <tr>
            	<th colspan="4" style="text-align: end;border-color: white;">Paid</th>
            	<td style="text-align: end;border-color: white;"><?php echo e(priceFormat($order->paid_amount)); ?></td>
            </tr>
            <tr>
            	<th colspan="4" style="text-align: end;border-color: white;">Due</th>
            	<td style="text-align: end;border-color: white;"><?php echo e(priceFormat($order->due_amount)); ?></td>
            </tr>
          </tbody>
        </table>
        
        <div class="payment-details">
            <span><b>Payment Method</b></span>
            <div class="row">
                <div class="col-8">
                    <table class="table remarkTable">
                      <thead>
                        <tr>
                          <th style="width: 10%;">SL.</th>
                          <th style="width: 40%; text-align: center;">Payment Method</th>
                          <th style="text-align: center;">Payment By</th>
                          <th style="text-align: end;width: 120px;">Amount</th>
                        </tr>
                      </thead>
                      <tbody>
                      	<?php $__currentLoopData = $order->transections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                          <td>1</td>
                          <td style="text-align: center;"><?php echo e($transection->method?$transection->method->name:'No Found'); ?></td>
                          <td style="text-align: center;"><?php echo e($transection->methodOption?$transection->methodOption->name:'-'); ?></td>
                          <td style="text-align: end;"><?php echo e(priceFullFormat($transection->amount)); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td colspan="3"><b>Total:</b></td>
                            <td style="text-align: end;"><?php echo e(priceFullFormat($order->transections->sum('amount'))); ?></td>
                        </tr>
                      </tbody>
                    </table>
                </div>
                <div class="col-4"></div>
            </div>
        </div>
        
        <div class="signature-part">
            <div class="row">
                <div class="col-6">
                    ------------------<br>
                    <span><b>Received By</b></span>
                </div>
                <div class="col-6" style="text-align: end;">
                    ------------------<br>
                    <span><b>Authorised By</b></span>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\orders\includes\invoices.blade.php ENDPATH**/ ?>