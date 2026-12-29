<?php $__env->startSection('title'); ?><title>Footer Ad | <?php echo e(general()->title); ?> Admin</title><?php $__env->stopSection(); ?>

<?php $__env->startPush('css'); ?>
<style>
    /* Banner previews: wide for desktop, taller for mobile */
    .ad-upload img, .ad-upload .adm-upload__empty { aspect-ratio: 6 / 1; object-fit: contain; background: #F2F4F7; }
    .ad-upload--mobile img, .ad-upload--mobile .adm-upload__empty { aspect-ratio: 3 / 1; }
    .ad-upload img[hidden], .ad-upload .adm-upload__empty[hidden], [data-ad-panel][hidden] { display: none !important; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('contents'); ?>
<form method="post" action="<?php echo e(route('admin.footer-ad.save')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <div class="adm-page-head">
        <div>
            <ul class="adm-crumbs"><li><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li><li>Footer Ad</li></ul>
            <h1>Footer ad</h1>
            <p>A banner image or ad code (Google AdSense) shown just above the footer on every page of the website.</p>
        </div>
        <div class="adm-page-head__actions">
            <a href="<?php echo e(route('index')); ?>" target="_blank" class="adm-btn"><i class="fa-regular fa-eye"></i> View website</a>
            <button class="adm-btn adm-btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save ad</button>
        </div>
    </div>

    <?php echo $__env->make('admin.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="row">
        <div class="col-xl-8">
            <div class="adm-card">
                <div class="adm-card__head">
                    <strong>Banner</strong>
                    <label class="adm-switch"><input type="checkbox" name="show" value="1" <?php if(old('show', $ad['show'])): echo 'checked'; endif; ?>><span class="adm-switch__ui"></span> Show on website</label>
                </div>
                <div class="adm-card__body">
                    <div class="adm-field">
                        <label class="adm-label">Ad type</label>
                        <div class="d-flex flex-wrap gap-3">
                            <label class="adm-switch"><input type="radio" name="type" value="image" data-ad-type <?php if(old('type', $ad['type']) === 'image'): echo 'checked'; endif; ?>><span class="adm-switch__ui"></span> Banner image</label>
                            <label class="adm-switch"><input type="radio" name="type" value="code" data-ad-type <?php if(old('type', $ad['type']) === 'code'): echo 'checked'; endif; ?>><span class="adm-switch__ui"></span> Ad code (Google AdSense, etc.)</label>
                        </div>
                    </div>

                    <div class="adm-field mb-0" data-ad-panel="code">
                        <label class="adm-label">Ad code <span class="text-danger">*</span></label>
                        <textarea class="adm-textarea font-monospace" name="code" rows="10" maxlength="20000" spellcheck="false" placeholder="<script async src=&quot;https://pagead2.googlesyndication.com/...&quot;></script>&#10;<ins class=&quot;adsbygoogle&quot; ...></ins>"><?php echo e(old('code', $ad['code'])); ?></textarea>
                        <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="adm-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="adm-hint">Paste the full code from Google AdSense (or another ad network) exactly as given. It is placed above the footer on every page. Google may take a while to show ads, and shows nothing on localhost.</div>
                    </div>

                    <div data-ad-panel="image">
                    <div class="adm-field">
                        <label class="adm-label">Banner image (desktop) <span class="text-danger">*</span></label>
                        <label class="adm-upload ad-upload">
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="adImagePreview">
                            <?php if($ad['image']): ?>
                                <img src="<?php echo e(asset($ad['image'])); ?>" alt="" id="adImagePreview">
                            <?php else: ?>
                                <img src="" alt="" id="adImagePreview" hidden>
                                <span class="adm-upload__empty" data-empty-for="adImagePreview"><i class="fa-regular fa-image"></i> Click to upload</span>
                            <?php endif; ?>
                            <span class="adm-upload__change"><i class="fa-solid fa-camera"></i> <?php echo e($ad['image'] ? 'Change' : 'Upload'); ?></span>
                        </label>
                        <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="adm-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="adm-hint">JPG, PNG, WebP or GIF, up to 4MB. Best size: <strong>1320 × 220 px</strong> (a wide strip). It fills the page width.</div>
                        <?php if($ad['image']): ?>
                            <label class="adm-switch mt-2"><input type="checkbox" name="remove_image" value="1"><span class="adm-switch__ui"></span> Remove this image</label>
                        <?php endif; ?>
                    </div>

                    <div class="adm-field mb-0">
                        <label class="adm-label">Banner image (mobile) <span class="text-muted fw-normal">(optional)</span></label>
                        <label class="adm-upload ad-upload ad-upload--mobile">
                            <input type="file" name="image_mobile" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="adMobilePreview">
                            <?php if($ad['image_mobile']): ?>
                                <img src="<?php echo e(asset($ad['image_mobile'])); ?>" alt="" id="adMobilePreview">
                            <?php else: ?>
                                <img src="" alt="" id="adMobilePreview" hidden>
                                <span class="adm-upload__empty" data-empty-for="adMobilePreview"><i class="fa-regular fa-image"></i> Click to upload</span>
                            <?php endif; ?>
                            <span class="adm-upload__change"><i class="fa-solid fa-camera"></i> <?php echo e($ad['image_mobile'] ? 'Change' : 'Upload'); ?></span>
                        </label>
                        <?php $__errorArgs = ['image_mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="adm-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="adm-hint">Shown on phones instead of the desktop image. Best size: <strong>800 × 270 px</strong>. Leave empty to use the desktop image on phones too.</div>
                        <?php if($ad['image_mobile']): ?>
                            <label class="adm-switch mt-2"><input type="checkbox" name="remove_image_mobile" value="1"><span class="adm-switch__ui"></span> Remove this image</label>
                        <?php endif; ?>
                    </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="adm-card" data-ad-panel="image">
                <div class="adm-card__head"><strong>Link</strong></div>
                <div class="adm-card__body">
                    <div class="adm-field">
                        <label class="adm-label">Link (when the banner is clicked)</label>
                        <input type="text" class="adm-input" name="link" value="<?php echo e(old('link', $ad['link'])); ?>" maxlength="255" placeholder="/store or https://...">
                        <?php $__errorArgs = ['link'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="adm-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="adm-hint">Leave empty for a banner that is not clickable.</div>
                    </div>
                    <label class="adm-switch"><input type="checkbox" name="new_tab" value="1" <?php if(old('new_tab', $ad['new_tab'])): echo 'checked'; endif; ?>><span class="adm-switch__ui"></span> Open in a new tab</label>
                    <div class="adm-field mt-3 mb-0">
                        <label class="adm-label">Image description</label>
                        <input type="text" class="adm-input" name="alt" value="<?php echo e(old('alt', $ad['alt'])); ?>" maxlength="150" placeholder="e.g. SSC 2027 crash course: 30% off">
                        <?php $__errorArgs = ['alt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="adm-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="adm-hint">Read by screen readers and search engines.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script>
// Show only the fields of the chosen ad type
function showAdType() {
    var type = (document.querySelector('[data-ad-type]:checked') || {}).value || 'image';
    document.querySelectorAll('[data-ad-panel]').forEach(function (el) { el.hidden = el.getAttribute('data-ad-panel') !== type; });
}
document.querySelectorAll('[data-ad-type]').forEach(function (r) { r.addEventListener('change', showAdType); });
showAdType();

// Show the chosen image right away
document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
        var file = this.files && this.files[0];
        if (!file) { return; }
        var img = document.getElementById(this.getAttribute('data-preview'));
        var empty = document.querySelector('[data-empty-for="' + img.id + '"]');
        var reader = new FileReader();
        reader.onload = function (ev) { img.src = ev.target.result; img.hidden = false; if (empty) { empty.hidden = true; } };
        reader.readAsDataURL(file);
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/admin/home/footer-ad.blade.php ENDPATH**/ ?>