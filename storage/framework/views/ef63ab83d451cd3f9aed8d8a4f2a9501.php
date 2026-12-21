
<?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Comment Replay')); ?></title>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('css'); ?>
<style type="text/css">
  .commentauthor img{
    float: left;
    margin-right: 10px;
    margin-top: 1px;
    width: 40px;
  }
  .table-responsive table tr.inactive {
    background: #ffcece;
  }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('contents'); ?>


<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
     <h3 class="content-header-title mb-0">Comment Replay</h3>
     <div class="row breadcrumbs-top">
       <div class="breadcrumb-wrapper col-12">
         <ol class="breadcrumb">
           <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a>
           </li>
           <li class="breadcrumb-item active">Comment Replay</li>
         </ol>
       </div>
     </div>
   </div>
   <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
     <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
       	<a class="btn btn-outline-primary" href="<?php echo e(route('admin.postsComments',$comment->src_id)); ?>">BACK</a>
       	<a class="btn btn-outline-primary reloadPage" href="javascript:void(0)">
       		<i class="fa-solid fa-rotate"></i>
       	</a>
     </div>
   </div>
</div>
 
	

 <div class="content-body">
 	<!-- Basic Elements start -->
	 <section class="basic-elements">
	 	<?php echo $__env->make(general()->adminTheme.'.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
	     <div class="row">
	        <div class="col-md-6">
	         		
	            <div class="card">
	             	<div class="card-header " style="border-bottom: 1px solid #e3ebf3;">
					 	<h4 class="card-title">Comment Replay</h4>
				 	</div>
	                 <div class="card-content">
	                     <div class="card-body">
	                     	<table class="table table-bordered">
	                     		<tr>
	                     			<td class="commentauthor">
							            <?php if($comment->user): ?>
							            <span><img src="<?php echo e(asset($comment->user->image())); ?>"></span>
							            <?php else: ?>
							            <span><img src="<?php echo e(asset('medies/profile.png')); ?>"></span>
							            <?php endif; ?>

							            <?php if($comment->website==null): ?>
							            <span><?php echo e($comment->name); ?></span>
							            <?php else: ?>
							            <a href="//<?php echo e($comment->website); ?>" rel="nofollow" target="_blank"><?php echo e($comment->name); ?></a>
							            <?php endif; ?>       <br>     
							            <a href="mailto:<?php echo e($comment->email); ?>"><?php echo e($comment->email); ?></a>

							            </td>
	                     		</tr>
	                     		<tr>
	                     			<td><b>Comment:</b> <?php echo $comment->content; ?></td>
	                     		</tr>
	                     	</table>
                        	<form action="<?php echo e(route('admin.postsCommentsAction',['replay',$comment->id])); ?>" method="post" enctype="multipart/form-data">
				                  <?php echo csrf_field(); ?>
				                <div class="form-group">
				                  <label>Comment Name*</label>
				                  <?php if($errors->has('name')): ?>
				                    <p style="color: red;margin: 0;"><?php echo e($errors->first('name')); ?></p>
				                  <?php endif; ?>
				                  <input type="text" name="name" value="<?php echo e(Auth::user()->name); ?>" class="form-control" placeholder="Enter Your Name">
				                </div>
				                <div class="form-group">
				                  <label>Comment Email*</label>
				                  <?php if($errors->has('email')): ?>
				                    <p style="color: red;margin: 0;"><?php echo e($errors->first('email')); ?></p>
				                  <?php endif; ?>
				                  <input type="email" name="email" value="<?php echo e(Auth::user()->email); ?>" class="form-control" placeholder="Enter Your Email">
				                </div>
				                <div class="form-group">
				                  <label>Comment Website*</label>
				                  <?php if($errors->has('website')): ?>
				                    <p style="color: red;margin: 0;"><?php echo e($errors->first('website')); ?></p>
				                  <?php endif; ?>
				                  <input type="text" name="website" value="<?php echo e(route('index')); ?>" class="form-control" placeholder="Enter Your Website">
				                </div>
				                <div class="form-group">
				                  <label>Comment Content</label>
				                  <?php if($errors->has('content')): ?>
				                    <p style="color: red;margin: 0;"><?php echo e($errors->first('content')); ?></p>
				                  <?php endif; ?>
				                  <textarea name="content" rows="5" class="form-control" placeholder="Write Description"></textarea>
				                </div>

				                <div class="row">
				                    <div class="form-group col-lg-6">
				                        <label>Comment Status</label>
				                    <div class="i-checks"><label style="cursor: pointer;"> <input name="status"  type="checkbox"> <i></i> Active</label></div>
				                    </div>
				                    <div class="form-group col-lg-6">
				                        <label>Comment Fetured</label>
				                      <div class="i-checks"><label style="cursor: pointer;"> <input name="fetured"  type="checkbox"> <i></i> Active</label></div>
				                    </div>
				                </div>
				                
				                <div class="form-group">
				                  <button type="submit" class="btn btn-success">Update</button>
				                </div>
				                </form>
		                 </div>
		             </div>
		        </div>

			</div>
			<div class="col-md-6">
	         		
				<div class="card">
					<div class="card-header " style="border-bottom: 1px solid #e3ebf3;">
						<h4 class="card-title">Comment Replay List</h4>
					</div>
					<div class="card-content">
						<div class="card-body">
  							<table class="table table-bordered">
  								<tr>
								  	<th>Author</th>
  									<th>Comments</th>
								</tr>
								<?php $__currentLoopData = $comment->replays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<tr>
									<td>
										<b>Name:</b><?php echo e($reply->name); ?><br>
										<b>Email:</b><?php echo e($reply->email); ?><br>
									</td>
									<td><?php echo $reply->content; ?></td>
								</tr>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</table>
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
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
      $('.summernote').summernote({
        placeholder: 'Write Content Here..',
        tabsize: 2,
        height: 120,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline',]],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture',]],
          ['view', ['fullscreen', 'codeview']]
        ]
      });
    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make(general()->adminTheme.'.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\posts\comments\replay.blade.php ENDPATH**/ ?>