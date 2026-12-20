<?php
    $panel        = 'password';
    $panelTitle   = 'পাসওয়ার্ড পরিবর্তন';
    $panelTitleEn = 'Change password';
    $panelText    = 'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।';
    $panelTextEn  = 'Your new password needs at least 6 characters.';
?>

<?php $__env->startSection('title', 'Change password | ' . \App\Support\Storefront::site()['name']); ?>

<?php $__env->startSection('panel'); ?>
    <form class="dash-form" method="post" action="<?php echo e(route('customer.password')); ?>">
        <?php echo csrf_field(); ?>
        <label for="pwCurrent" data-i18n="pwCurrent">বর্তমান পাসওয়ার্ড</label>
        <input type="password" id="pwCurrent" name="current_password" required autocomplete="current-password" class="<?php $__errorArgs = ['current_password', 'password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <?php $__errorArgs = ['current_password', 'password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="dash-form__error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="pwNew" data-i18n="pwNew">নতুন পাসওয়ার্ড</label>
        <input type="password" id="pwNew" name="password" required minlength="6" autocomplete="new-password" class="<?php $__errorArgs = ['password', 'password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
        <?php $__errorArgs = ['password', 'password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="dash-form__error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="pwConfirm" data-i18n="pwConfirm">নতুন পাসওয়ার্ড আবার লেখো</label>
        <input type="password" id="pwConfirm" name="password_confirmation" required autocomplete="new-password">

        <button type="submit" class="gos-button"><i class="fa-solid fa-key" aria-hidden="true"></i><span data-i18n="pwSave">পাসওয়ার্ড পরিবর্তন করো</span></button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.account.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\gazionline-school\resources\views/frontend/account/password.blade.php ENDPATH**/ ?>