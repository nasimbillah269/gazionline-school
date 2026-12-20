
<?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Products List')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('css'); ?>
<style type="text/css">
    .card .topBorderHeader{
        border-top: 3px solid #3d3196 !important;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('contents'); ?>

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
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.productsAction','create')); ?>">Add Product</a>
            <?php endif; ?>
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.products')); ?>">
                <i class="fa-solid fa-rotate"></i>
            </a>
        </div>
    </div>
</div>


<?php echo $__env->make('admin.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="card">
    <div class="card-content">
        <div id="accordion">
                <div
                    class="card-header collapsed"
                    data-toggle="collapse"
                    data-target="#collapseTwo"
                    aria-expanded="false"
                    aria-controls="collapseTwo"
                    id="headingTwo"
                    style="background:#009688;padding: 15px 20px; cursor: pointer;"
                >
                   <i class="fa fa-filter"></i> Search click Here..
                </div>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion" style="border: 1px solid #00b5b8; border-top: 0;">
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.products')); ?>">
                            <div class="row">
                                <div class="col-md-4 mb-1">
                                    <div class="input-group">
                                        <input type="date" name="startDate" value="<?php echo e($r->startDate?Carbon\Carbon::parse($r->startDate)->format('Y-m-d') :''); ?>" class="form-control <?php echo e($errors->has('startDate')?'error':''); ?>" />
                                        <input type="date" value="<?php echo e($r->endDate?Carbon\Carbon::parse($r->endDate)->format('Y-m-d') :''); ?>" name="endDate" class="form-control <?php echo e($errors->has('endDate')?'error':''); ?>" />
                                    </div>
                                </div>
                                <div class="col-md-3 mb-1">
                                    <select class="form-control" name="category_id">
                                     <option value="">All Category</option>
                                     <?php $__currentLoopData = App\Models\Attribute::where('type',0)->where('status','active')->where('parent_id',null)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ctg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                     <option value="<?php echo e($ctg->id); ?>" <?php echo e(request()->category_id==$ctg->id?'selected':''); ?>><?php echo e($ctg->name); ?></option>
                                        
                                        <?php $__currentLoopData = $ctg->subctgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sCtg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                     
                                            <option value="<?php echo e($sCtg->id); ?>" <?php echo e(request()->category_id==$sCtg->id?'selected':''); ?> > - <?php echo e($sCtg->name); ?></option>
                                            
                                            <?php $__currentLoopData = $sCtg->subctgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ssCtg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                         
                                                <option value="<?php echo e($ssCtg->id); ?>" <?php echo e(request()->category_id==$ssCtg->id?'selected':''); ?> > -- <?php echo e($ssCtg->name); ?></option>
                                         
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                     
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                 </select>
                                </div>
                                <div class="col-md-5 mb-1">
                                    <div class="input-group">
                                        <input type="text" name="search" value="<?php echo e($r->search?$r->search:''); ?>" placeholder="Product Name, Category Name" class="form-control <?php echo e($errors->has('search')?'error':''); ?>" />
                                        <button type="submit" class="btn btn-success rounded-0"><i class="fa fa-search"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </div>
</div>

<div class="card">
    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
        <h4 class="card-title">Products List</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <form action="<?php echo e(route('admin.products')); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <div class="input-group mb-1">
                            <select class="form-control form-control-sm rounded-0" name="action" required="">
                                <option value="">Select Action</option>
                                <option value="1">Products Active</option>
                                <option value="2">Products InActive</option>
                                <option value="3">Products Feature</option>
                                <option value="4">Products Unfeature</option>
                                <option value="5">Products Delete</option>
                            </select>
                            <button class="btn btn-sm btn-primary rounded-0" onclick="return confirm('Are You Want To Action?')">Action</button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <a href="<?php echo e(route('admin.reportsAll','products')); ?>" class="btn btn-md btn-success"><i class="fa fa-download"></i> Export</a>
                    </div>
                    <div class="col-md-6">
                        <ul class="statuslist">
                            <li><a href="<?php echo e(route('admin.products')); ?>">All (<?php echo e($totals->total); ?>)</a></li>
                            <li><a href="<?php echo e(route('admin.products',['status'=>'active'])); ?>">Active (<?php echo e($totals->active); ?>)</a></li>
                            <li><a href="<?php echo e(route('admin.products',['status'=>'inactive'])); ?>">Inactive (<?php echo e($totals->inactive); ?>)</a></li>
                            <li><a href="<?php echo e(route('admin.products',['status'=>'newarrival'])); ?>">New Arrival (<?php echo e($totals->newarrival); ?>)</a></li>
                            <li><a href="<?php echo e(route('admin.products',['status'=>'fetured'])); ?>">Featured (<?php echo e($totals->fetured); ?>)</a></li>
                            <li><a href="<?php echo e(route('admin.products',['status'=>'bestsale'])); ?>">Best Sale (<?php echo e($totals->bestsale); ?>)</a></li>
                        </ul>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="min-width: 60px;">
                                    <label style="cursor: pointer; margin-bottom: 0;"> <input class="checkbox" type="checkbox" class="form-control" id="checkall" /> All <span class="checkCounter"></span> </label>
                                </th>
                                <th style="min-width: 350px;">Product Name</th>
                                <th style="min-width: 80px;">Image</th>
                                <th style="min-width: 200px;">Catagory</th>
                                <th style="min-width: 80px;">Status</th>
                                <th style="min-width: 160px;">Action/Author</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <input class="checkbox" type="checkbox" name="checkid[]" value="<?php echo e($product->id); ?>" /><br />
                                    <?php echo e($products->currentpage()==1?$i+1:$i+($products->perpage()*($products->currentpage() - 1))+1); ?>

                                </td>
                                <td>
                                    <span><a href="<?php echo e(route('productView',$product->slug?:'no-slug')); ?>" target="_blank"><?php echo e($product->name); ?></a></span>
                                    <br/>
                                    <span style="color: #ccc;"><b style="color: #1ab394;"><?php echo e(general()->currency); ?></b> <?php echo e(priceFormat($product->offerPrice())); ?></span>

                                    <?php if($product->brand): ?>
                                    <span style="color: #ccc;"><b style="color: #1ab394;">Brand:</b> <?php echo e($product->brand->name); ?></span>
                                    <?php endif; ?>

                                    <?php if($product->fetured==true): ?>
                                    <span><i class="fa fa-star" style="color: #1ab394;"></i></span>
                                    <?php endif; ?>
                                    <?php if($product->new_arrival==true): ?>
                                    <span ><i class="fa-solid fa-bookmark" style="color: #ff864a;"></i></span>
                                    <?php endif; ?>
                                    <span style="color: #ccc;"><i class="fa fa-calendar" style="color: #1ab394;"></i> <?php echo e($product->created_at->format('d-m-Y')); ?></span>
        
                                </td>
                                <td style="padding: 5px; text-align: center;">
                                    <img src="<?php echo e(asset($product->image())); ?>" style="max-width: 70px; max-height: 50px;" />
                                </td>
                                <td>
                                    <?php $__currentLoopData = $product->productCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$ctg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                     <?php echo e($i==0?'':'-'); ?> <?php echo e($ctg->name); ?> 

                                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>
                                <td>
                                    <?php if($product->status=='active'): ?>
                                    <span class="badge badge-success">Active </span>
                                    <?php elseif($product->status=='inactive'): ?>
                                    <span class="badge badge-danger">Inactive </span>
                                    <?php else: ?>
                                    <span class="badge badge-danger">Draft </span>
                                    <?php endif; ?> 
                                </td>
                                <td style="padding: 5px;">
                                    <a href="<?php echo e(route('admin.productsAction',['edit',$product->id])); ?>" class="btn btn-sm btn-info">Edit</a>
                                    <?php if(isset(json_decode(Auth::user()->permission->permission, true)['products']['delete'])): ?>
                                    <a href="<?php echo e(route('admin.productsAction',['delete',$product->id])); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are You Want To Delete?')">Delete</a>
                                    <?php endif; ?>
                                    <!--<a href="<?php echo e(route('admin.productsAction',['duplicate',$product->id])); ?>" class="btn btn-sm" style="background-color: #ff864a;color: white;" onclick="return confirm('Are You Want To Deplicate?')"><i class="fa fa-copy"></i></a>-->
                                    <br />
                                    <span style="color: #ccc;">
                                        <i class="fa fa-user" style="color: #1ab394;"></i>
                                        <?php echo e(Str::limit($product->user?$product->user->name:'No Author',15)); ?>

                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>

                    <?php echo e($products->links('pagination')); ?>

                </div>
            </form>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>

<?php echo $__env->make(general()->adminTheme.'.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/admin/products/productsAll.blade.php ENDPATH**/ ?>