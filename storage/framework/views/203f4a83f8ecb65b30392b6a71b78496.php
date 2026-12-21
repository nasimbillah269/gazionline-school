 <?php $__env->startSection('title'); ?>
<title>Accounts - <?php echo e(general()->title); ?><?php echo e(general()->title && general()->subtitle?' | ':''); ?><?php echo e(general()->subtitle); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style type="text/css">

</style>
<?php $__env->stopPush(); ?> <?php $__env->startSection('contents'); ?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Withdrawal List</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a></li>
                    <li class="breadcrumb-item active">Withdrawal List</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
            <button class="btn btn-outline-primary" type="button" data-toggle="modal" data-target="#WithdrawalDeposit">
              <i class="fa fa-plus"></i>  Withdrawal
            </button>
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.accountsWithdrawal')); ?>">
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
                <!--Search Transection Start-->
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
                                        <form action="<?php echo e(route('admin.accountsDeposit')); ?>">
                                            <div class="row">
                                                <div class="col-md-4 mb-0">
                                                    <div class="form-group">
                                                        <select class="form-control" name="method">
                                                            <option value="">Select Method</option>
                                                            <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($method->id); ?>" <?php echo e($r->method==$method->id?'selected':''); ?>><?php echo e($method->name); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-8 mb-0">
                                                    <div class="input-group">
                                                        <input type="date" name="startDate" value="<?php echo e($r->startDate?Carbon\Carbon::parse($r->startDate)->format('Y-m-d') :''); ?>" class="form-control <?php echo e($errors->has('startDate')?'error':''); ?>" />
                                                        <input type="date" value="<?php echo e($r->endDate?Carbon\Carbon::parse($r->endDate)->format('Y-m-d') :''); ?>" name="endDate" class="form-control <?php echo e($errors->has('endDate')?'error':''); ?>" />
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
                
                <!--Search Transection End-->
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Widtrawal</h4>
                    </div>
                    <div class="card-content">

                        <div class="card-body">
                            
                              <div class="table-responsive">
                                  <table class="table table-bordered">
                                      <tr>
                                          <th style="min-width:60px;width:60px;">SL</th>
                                          <th style="min-width:170px;width:170px;">Date</th>
                                          <th style="min-width:150px;width:150px;">Amount</th>
                                          <th style="min-width:150px;width:150px;">Method</th>
                                          <th style="min-width:200px;width:200px;">Note</th>
                                          <th style="min-width:100px;width:100px;">Action</th>
                                      </tr>
                                      <?php $__currentLoopData = $withdrawals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$deposit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                      <tr>
                                          <td>
                                              <?php echo e($withdrawals->currentpage()==1?$i+1:$i+($withdrawals->perpage()*($withdrawals->currentpage() - 1))+1); ?>

                                          </td>
                                          <td><span><?php echo e($deposit->created_at->format('d-m-Y h:i A')); ?></span></td>
                                          <td><span><?php echo e(priceFormat($deposit->amount)); ?></span></td>
                                          <td><span><?php echo e($deposit->method?$deposit->method->name:''); ?></span></td>
                                          <td><?php echo e($deposit->billing_note); ?></td>
                                          <td>
                                            <button class="btn btn-sm btn-info" type="button" data-toggle="modal" data-target="#updateWithdrawal<?php echo e($deposit->id); ?>">
                                                   Edit
                                            </button>
                                             <!-- Modal -->
                                                 <div class="modal fade text-left" id="updateWithdrawal<?php echo e($deposit->id); ?>" >
                                                   <div class="modal-dialog" role="document">
                                                     <div class="modal-content">
                                                        <form action="<?php echo e(route('admin.accountsWithdrawal',['update',$deposit->id])); ?>" method="post">
                                                            <?php echo csrf_field(); ?>
                                                           <div class="modal-header">
                                                             <h4 class="modal-title" id="myModalLabel1">Withdrawal</h4>
                                                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                               <span aria-hidden="true">&times; </span>
                                                             </button>
                                                           </div>
                                                           <div class="modal-body">
                                                
                                                                <div class="form-group">
                                                                        <label>Date*</label>
                                                                        <input type="date" name="date" value="<?php echo e($deposit->created_at->format('Y-m-d')); ?>" class="form-control"required="">
                                                                </div>
                                                
                                                                <div class="form-group">
                                                                    <label>Amount*</label>
                                                                    <input type="number" name="amount" class="form-control" value="<?php echo e($deposit->amount); ?>" placeholder="0" required="">
                                                                </div>
                                                
                                                
                                                                <div class="form-group">
                                                                    <label>Method*</label>
                                                                    <select class="form-control" name="method" required="">
                                                                        <option value="">Select Method</option>
                                                                        <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <option value="<?php echo e($method->id); ?>" <?php echo e($method->id==$deposit->method_id?'selected':''); ?>><?php echo e($method->name); ?></option>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    </select>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                        <label>Description</label>
                                                                        <textarea class="form-control" name="description" placeholder="Write Description"><?php echo e($deposit->billing_note); ?></textarea>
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
                                            <a href="<?php echo e(route('admin.accountsWithdrawal',['delete',$deposit->id])); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are You Want To Delete?')"><i class="fa fa-trash"></i></a>
                                          </td>
                                      </tr>
                                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  </table>
                                  <?php echo e($withdrawals->links('pagination')); ?>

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
 <div class="modal fade text-left" id="WithdrawalDeposit" >
   <div class="modal-dialog" role="document">
     <div class="modal-content">
        <form action="<?php echo e(route('admin.accountsWithdrawal','create')); ?>" method="post">
            <?php echo csrf_field(); ?>
           <div class="modal-header">
             <h4 class="modal-title" id="myModalLabel1">Withdrawal</h4>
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
                    <input type="number" name="amount" class="form-control" value="<?php echo e(old('amount')); ?>" placeholder="0" required="">
                </div>


                <div class="form-group">
                    <label>Method*</label>
                    <select class="form-control" name="method" required="">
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
             <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Submit</button>
           </div>
       </form>
     </div>
   </div>
 </div>


<?php $__env->stopSection(); ?> 

<?php $__env->startPush('js'); ?> 

<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\accounts\balanceWithdrawal.blade.php ENDPATH**/ ?>