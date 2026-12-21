 <?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Media Update')); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style type="text/css">
    .imagediv img {
        max-width: 100%;
    }
</style>
<?php $__env->stopPush(); ?> <?php $__env->startSection('contents'); ?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Media Update</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a></li>
                    <li class="breadcrumb-item active">Media Update</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.medies')); ?>">Back Medias</a>
            <a class="btn btn-outline-primary" href="<?php echo e(route('admin.mediesEdit',$media->id)); ?>">
                <i class="fa-solid fa-rotate"></i>
            </a>
        </div>
    </div>
</div>

<?php echo $__env->make(adminTheme().'alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card">
    <div class="card-content">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="imagediv">
                        <img src="<?php echo e(asset($media->image())); ?>" />
                    </div>
                </div>
                <div class="col-md-8">
                    <h4>File Information:</h4>

                    <form action="<?php echo e(route('admin.mediesEdit',$media->id)); ?>" method="post">
                        <?php echo csrf_field(); ?>

                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">File Size: </label>
                            <div class="col-sm-8">
                                <?php echo e($media->file_size); ?> Bytes
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">File Url: </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control urlcopytext" id="myInput" value="<?php echo e(asset(assetPath($media->file_url))); ?>" />
                            </div>
                            <div class="col-sm-2">
                                <span class="btn btn-sm btn-success urlcopybtn" onclick="myFunction()">Copy</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">File Name:</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control <?php echo e($errors->has('file_name')?'error':''); ?>" placeholder="File Name " disabled="" name="file_name" value="<?php echo e($media->file_name); ?>" />
                                <?php if($errors->has('file_name')): ?>
                                <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('file_name')); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">File Alt Tag:</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control <?php echo e($errors->has('alt_text')?'error':''); ?>" placeholder="File Alt Tag " name="alt_text" value="<?php echo e($media->alt_text); ?>" />
                                <?php if($errors->has('alt_text')): ?>
                                <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('alt_text')); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">File Caption:</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control <?php echo e($errors->has('caption')?'error':''); ?>" placeholder="File Caption " name="caption" value="<?php echo e($media->caption); ?>" />
                                <?php if($errors->has('caption')): ?>
                                <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('caption')); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">File Description:</label>
                            <div class="col-sm-8">
                                <textarea rows="5" class="form-control <?php echo e($errors->has('description')?'error':''); ?>" placeholder="File Description " name="description"><?php echo $media->description; ?></textarea>
                                <?php if($errors->has('description')): ?>
                                <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('description')); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Author:</label>
                            <div class="col-sm-8">
                                <span>
                                    <?php if($user =App\Models\User::find($media->addedby_id)): ?> <?php echo e($user->name); ?> <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        <?php if(isset(json_decode(Auth::user()->permission->permission, true)['medies']['add'])): ?>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Action</label>
                            <div class="col-sm-8">
                                <button class="btn btn-primary" type="submit">Update</button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?>
<script type="text/javascript">
    function myFunction() {
        var copyText = document.getElementById("myInput");

        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make(adminTheme().'layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views\admin\medies\mediaImageEdit.blade.php ENDPATH**/ ?>