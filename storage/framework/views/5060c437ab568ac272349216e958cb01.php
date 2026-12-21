 <?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Comment Edit')); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style type="text/css"></style>
<?php $__env->stopPush(); ?> <?php $__env->startSection('contents'); ?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Comment Edit</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a></li>
                    <li class="breadcrumb-item active">Comment Edit</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.postsComments',[$comment->src_id])); ?>">BACK</a>
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.postsCommentsAll')); ?>">All Comments</a>
            <a class="btn btn-outline-primary reloadPage" href="javascript:void(0)">
                <i class="fa-solid fa-rotate"></i>
            </a>
        </div>
    </div>
</div>

<div class="content-body">
    <!-- Basic Elements start -->
    <section class="basic-elements">
        <?php echo $__env->make(adminTheme().'alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <form action="<?php echo e(route('admin.postsCommentsAction',['update',$comment->id])); ?>" method="post" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                            <h4 class="card-title">Comment Edit</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Comment Name*</label>
                                    <?php if($errors->has('name')): ?>
                                    <p style="color: red; margin: 0;"><?php echo e($errors->first('name')); ?></p>
                                    <?php endif; ?>
                                    <input type="text" name="name" value="<?php echo e($comment->name); ?>" class="form-control" placeholder="Enter Your Name" />
                                </div>
                                <div class="form-group">
                                    <label>Comment Email</label>
                                    <?php if($errors->has('email')): ?>
                                    <p style="color: red; margin: 0;"><?php echo e($errors->first('email')); ?></p>
                                    <?php endif; ?>
                                    <input type="email" name="email" value="<?php echo e($comment->email); ?>" class="form-control" placeholder="Enter Your Email" />
                                </div>
                                <div class="form-group">
                                    <label>Comment Website</label>
                                    <?php if($errors->has('website')): ?>
                                    <p style="color: red; margin: 0;"><?php echo e($errors->first('website')); ?></p>
                                    <?php endif; ?>
                                    <input type="text" name="website" value="<?php echo e($comment->website); ?>" class="form-control" placeholder="Enter Your Website" />
                                </div>
                                <div class="form-group">
                                    <label>Comment Content</label>
                                    <?php if($errors->has('content')): ?>
                                    <p style="color: red; margin: 0;"><?php echo e($errors->first('content')); ?></p>
                                    <?php endif; ?>
                                    <textarea name="content" rows="5" class="form-control" placeholder="Write Description"><?php echo $comment->content; ?></textarea>
                                </div>

                                <div class="row">
                                    <div class="form-group col-lg-6">
                                        <label>Comment Status</label>
                                        <div class="i-checks">
                                            <label style="cursor: pointer;"> <input name="status" type="checkbox" <?php echo e($comment->status=='active'?'checked':''); ?>> <i></i> Approved</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-6">
                                        <label>Comment Fetured</label>
                                        <div class="i-checks">
                                            <label style="cursor: pointer;"> <input name="fetured" type="checkbox" <?php echo e($comment->fetured?'checked':''); ?>> <i></i> Active</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Update</button>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
    <!-- Basic Inputs end -->
</div>

<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?>

<script>
    $(".summernote").summernote({
        placeholder: "Write Content Here...",
        tabsize: 2,
        height: 120,
        toolbar: [
            ["style", ["style"]],
            ["font", ["bold", "underline"]],
            ["color", ["color"]],
            ["para", ["ul", "ol", "paragraph"]],
            ["table", ["table"]],
            ["insert", ["link", "picture"]],
            ["view", ["fullscreen", "codeview"]],
        ],
    });
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make(adminTheme().'layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\posts\comments\CommentEdit.blade.php ENDPATH**/ ?>