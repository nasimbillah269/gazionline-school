 <?php $__env->startSection('title'); ?>
<title>Account Transfer - <?php echo e(general()->title); ?><?php echo e(general()->title && general()->subtitle?' | ':''); ?><?php echo e(general()->subtitle); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style type="text/css"></style>
<?php $__env->stopPush(); ?> <?php $__env->startSection('contents'); ?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Account Transfer</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a></li>
                    <li class="breadcrumb-item active">Account Transfer</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
        
            <button class="btn btn-outline-primary" type="button" data-toggle="modal" data-target="#addTransfer">
                New Transfer
            </button>
            
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.accountsTransfer')); ?>">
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
                    <div class="card-content">
                        <div class="card-body">
                            <div id="accordion">
                                <div
                                    class="card-header collapsed"
                                    data-toggle="collapse"
                                    data-target="#collapseTwo"
                                    aria-expanded="false"
                                    aria-controls="collapseTwo"
                                    id="headingTwo"
                                    style="background: #f5f7fa; padding: 10px; cursor: pointer; border: 1px solid #00b5b8;"
                                >
                                    Search click Here..
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion" style="border: 1px solid #00b5b8; border-top: 0;">
                                    <div class="card-body">
                                        <form action="<?php echo e(route('admin.accountsTransfer')); ?>">
                                            <div class="row">
                                                <div class="col-md-6 mb-1">
                                                    <div class="input-group">
                                                        <input type="date" name="startDate" value="<?php echo e($r->startDate?Carbon\Carbon::parse($r->startDate)->format('Y-m-d') :''); ?>" class="form-control <?php echo e($errors->has('startDate')?'error':''); ?>" />
                                                        <input type="date" value="<?php echo e($r->endDate?Carbon\Carbon::parse($r->endDate)->format('Y-m-d') :''); ?>" name="endDate" class="form-control <?php echo e($errors->has('endDate')?'error':''); ?>" />
                                                    </div>
                                                </div>
        

                                                <div class="col-md-6 mb-1">
                                                    <div class="input-group">
                                                        <select class="form-control" name="method">
                                                            <option value="">Select Method</option>
                                                            <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($method->id); ?>" <?php echo e($r->method?$r->method==$method->id?'selected':'':''); ?>><?php echo e($method->name); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <button type="submit" class="btn btn-success rounded-0">Search</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Transfer Balance</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 170px;width: 170px;">Date</th>
                                            <th style="min-width: 150px;width: 150px;">From</th>
                                            <th style="min-width: 150px;width: 150px;">To</th>
                                            <th style="min-width: 120px;width: 120px;">Amount</th>
                                            <th style="min-width: 100px;">Note</th>
                                            <th style="min-width: 120px;width: 120px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $transfers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$transfer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <span><?php echo e($transfer->created_at->format('d-m-Y h:i A')); ?></span>
                                            </td>
                                            <td>
                                                <?php echo e($transfer->formmethod?$transfer->formmethod->name:''); ?>

                                            </td>
                                            <td>
                                                <?php echo e($transfer->method?$transfer->method->name:''); ?>

                                            </td>
                                            <td>
                                                <span><?php echo e(priceFullFormat($transfer->amount)); ?></span>
                                            </td>
                                            
                                            <td style="padding: 5px;">
                                                <?php echo e($transfer->billing_note); ?>

                                            </td>
                                            <td class="center">

                                                <button class="btn btn-sm btn-info" type="button" data-toggle="modal" data-target="#updateType<?php echo e($transfer->id); ?>">
                                                   Edit
                                                </button>

                                                <!-- Modal -->
                                                 <div class="modal fade text-left" id="updateType<?php echo e($transfer->id); ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                                                   <div class="modal-dialog" role="document">
                                                     <div class="modal-content">
                                                        <form action="<?php echo e(route('admin.accountsTransfer',['update',$transfer->id])); ?>" method="post">
                                                            <?php echo csrf_field(); ?>
                                                           <div class="modal-header">
                                                             <h4 class="modal-title" id="myModalLabel1">Update Type</h4>
                                                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                               <span aria-hidden="true">&times; </span>
                                                             </button>
                                                           </div>
                                                           <div class="modal-body">
                                                            <div class="form-group">
                                                                    <label>Date*</label>
                                                                    <input type="date" name="date" value="<?php echo e($transfer->created_at->format('Y-m-d')); ?>" class="form-control"required="">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Amount*</label>
                                                                <input type="number" value="<?php echo e($transfer->amount); ?>" name="amount" class="form-control" placeholder="0" required="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>From Method*</label>
                                                                <select class="form-control" name="frommethod" disabled="">
                                                                    <option><?php echo e($transfer->formmethod?$transfer->formmethod->name:''); ?></option>
                                                                </select>
                                                            </div>
                                            
                                                            <div class="form-group">
                                                                <label>To Method Type*</label>
                                                                <select class="form-control" name="tomethod" disabled="">
                                                                    <option><?php echo e($transfer->method?$transfer->method->name:''); ?></option>
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                    <label>Description</label>
                                                                    <textarea class="form-control" name="description" placeholder="Write Description"><?php echo e($method->billing_note); ?></textarea>
                                                            </div>
                                                       </div>
                                                           <div class="modal-footer">
                                                             <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close </button>
                                                             <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Update</button>
                                                           </div>
                                                       </form>
                                                     </div>
                                                   </div>
                                                 </div>

                                                <a href="<?php echo e(route('admin.accountsTransfer',['delete',$transfer->id])); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are You Want To Delete?')"><i class="fa fa-trash"></i></a>
                                               
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                                <?php echo e($transfers->links('pagination')); ?>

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
 <div class="modal fade text-left" id="addTransfer" >
   <div class="modal-dialog" role="document">
     <div class="modal-content">
        <form action="<?php echo e(route('admin.accountsTransfer','create')); ?>" method="post">
            <?php echo csrf_field(); ?>
           <div class="modal-header">
             <h4 class="modal-title" id="myModalLabel1">New Transfer</h4>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times; </span>
             </button>
           </div>
           <div class="modal-body">
                <div class="form-group">
                    <label>Date*</label>
                    <input type="date" name="date" value="<?php echo e(Carbon\Carbon::now()->format('Y-m-d')); ?>" class="form-control"required="">
                </div>
                <div class="form-group">
                    <label>Amount*</label>
                    <input type="number" name="amount" class="form-control" placeholder="0" required="">
                </div>
                <div class="form-group">
                    <label>From Method*</label>
                    <select class="form-control" name="frommethod" required="">
                        <option value="">Select Method</option>
                        <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($method->id); ?>" ><?php echo e($method->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>


                <div class="form-group">
                    <label>To Method *</label>
                    <select class="form-control" name="tomethod" required="">
                        <option value="">Select Method</option>
                        <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($method->id); ?>" ><?php echo e($method->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                
                <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="description" placeholder="Write Description"></textarea>
                </div>
           </div>
           <div class="modal-footer">
             <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close </button>
             <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Transfer</button>
           </div>
       </form>
     </div>
   </div>
</div>

<?php $__env->stopSection(); ?> 

<?php $__env->startPush('js'); ?> 
<script type="text/javascript">
    
    $(document).ready(function(){

        $(".paymentMethod2").on("change", function(){
            
            var id = $(this).val();
              if(id==''){
               $('.paymentOption2').empty().append();
              }
              var url ='<?php echo e(url('payments/filter')); ?>' + '/'+id;
              $.get(url,function(data){
                $('.paymentOption2').empty().append(data.paymentData);
              });

        });


    });

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\accounts\accountsTransfer.blade.php ENDPATH**/ ?>